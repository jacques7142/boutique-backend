<?php
// app/Http/Controllers/Api/SaleController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Liste toutes les ventes
     */
    public function index(Request $request)
    {
        $query = Sale::with(['user', 'items.product']);

        // Filtrage par date
        if ($request->has('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }

        // Filtrage par vendeur
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filtrage par statut
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filtrage par méthode de paiement
        if ($request->has('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'sale_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $sales = $query->paginate($perPage);

        return response()->json($sales);
    }

    /**
     * Afficher une vente spécifique
     */
    public function show($id)
    {
        $sale = Sale::with(['user', 'items.product.category'])->findOrFail($id);

        return response()->json([
            'sale' => $sale
        ]);
    }

    /**
     * Créer une nouvelle vente
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:especes,carte,mobile',
        ]);

        DB::beginTransaction();

        try {
            // Vérifier la disponibilité du stock
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                if ($product->quantity < $item['quantity']) {
                    return response()->json([
                        'message' => "Stock insuffisant pour le produit: {$product->name}",
                        'available_quantity' => $product->quantity
                    ], 422);
                }
            }

            // Calculer le total
            $totalAmount = 0;
            $saleItems = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subtotal = $product->price * $item['quantity'];
                $totalAmount += $subtotal;

                $saleItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            // Ajouter taxes et soustraire réductions
            $taxAmount = $request->tax_amount ?? 0;
            $discountAmount = $request->discount_amount ?? 0;
            $totalAmount = $totalAmount + $taxAmount - $discountAmount;

            // Créer la vente
            $sale = Sale::create([
                'sale_number' => Sale::generateSaleNumber(),
                'user_id' => $request->user()->id,
                'total_amount' => $totalAmount,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'payment_method' => $request->payment_method,
                'status' => 'completed',
                'sale_date' => now(),
            ]);

            // Créer les items et mettre à jour le stock
            foreach ($saleItems as $itemData) {
                $sale->items()->create($itemData);

                $product = Product::find($itemData['product_id']);
                $product->decrementStock($itemData['quantity']);

                // Enregistrer le mouvement de stock
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'movement_type' => 'sortie',
                    'quantity' => $itemData['quantity'],
                    'reference' => $sale->sale_number,
                    'notes' => 'Vente',
                    'movement_date' => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Vente enregistrée avec succès',
                'sale' => $sale->load(['items.product', 'user'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erreur lors de l\'enregistrement de la vente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Annuler une vente
     */
    public function cancel($id, Request $request)
    {
        $sale = Sale::findOrFail($id);

        if ($sale->status === 'cancelled') {
            return response()->json([
                'message' => 'Cette vente est déjà annulée'
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Remettre les produits en stock
            foreach ($sale->items as $item) {
                $product = Product::find($item->product_id);
                $product->incrementStock($item->quantity);

                // Enregistrer le mouvement de stock
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'movement_type' => 'entree',
                    'quantity' => $item->quantity,
                    'reference' => $sale->sale_number,
                    'notes' => 'Annulation de vente',
                    'movement_date' => now(),
                ]);
            }

            $sale->update(['status' => 'cancelled']);

            DB::commit();

            return response()->json([
                'message' => 'Vente annulée avec succès',
                'sale' => $sale->load(['items.product', 'user'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erreur lors de l\'annulation de la vente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Statistiques des ventes
     */
    public function statistics(Request $request)
    {
        $query = Sale::where('status', 'completed');

        // Filtrer par période
        if ($request->has('period')) {
            switch ($request->period) {
                case 'today':
                    $query->whereDate('sale_date', today());
                    break;
                case 'week':
                    $query->whereBetween('sale_date', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('sale_date', now()->month);
                    break;
                case 'year':
                    $query->whereYear('sale_date', now()->year);
                    break;
            }
        }

        $totalSales = $query->count();
        $totalRevenue = $query->sum('total_amount');
        $averageSale = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

        // Ventes par méthode de paiement
        $paymentMethods = Sale::where('status', 'completed')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('payment_method')
            ->get();

        return response()->json([
            'total_sales' => $totalSales,
            'total_revenue' => $totalRevenue,
            'average_sale' => round($averageSale, 2),
            'payment_methods' => $paymentMethods,
        ]);
    }

    /**
     * Ventes récentes
     */
    public function recent()
    {
        $sales = Sale::with(['user', 'items.product'])
            ->orderBy('sale_date', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'sales' => $sales
        ]);
    }
}