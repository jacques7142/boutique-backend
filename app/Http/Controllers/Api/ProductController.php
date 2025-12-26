<?php
// app/Http/Controllers/Api/ProductController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Liste tous les produits avec pagination
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Filtrage par catégorie
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Recherche par nom ou code-barres
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        // Filtrer les produits en stock faible
        if ($request->has('low_stock') && $request->low_stock) {
            $query->whereRaw('quantity <= min_stock_alert');
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $products = $query->paginate($perPage);

        return response()->json($products);
    }

    /**
     * Afficher un produit spécifique
     */
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return response()->json([
            'product' => $product
        ]);
    }

    /**
     * Rechercher un produit par code-barres
     */
    public function searchByBarcode($barcode)
    {
        $product = Product::with('category')
            ->where('barcode', $barcode)
            ->first();

        if (!$product) {
            return response()->json([
                'message' => 'Produit non trouvé'
            ], 404);
        }

        return response()->json([
            'product' => $product
        ]);
    }

    /**
     * Créer un nouveau produit
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'barcode' => 'nullable|string|unique:products,barcode',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'category_id' => 'required|exists:categories,id',
            'min_stock_alert' => 'required|integer|min:0',
        ]);

        $data = $request->all();

        // Gestion de l'image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product = Product::create($data);

        return response()->json([
            'message' => 'Produit créé avec succès',
            'product' => $product->load('category')
        ], 201);
    }

    /**
     * Mettre à jour un produit
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'quantity' => 'sometimes|integer|min:0',
            'barcode' => 'nullable|string|unique:products,barcode,' . $id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'category_id' => 'sometimes|exists:categories,id',
            'min_stock_alert' => 'sometimes|integer|min:0',
        ]);

        $data = $request->all();

        // Gestion de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product->update($data);

        return response()->json([
            'message' => 'Produit mis à jour avec succès',
            'product' => $product->load('category')
        ]);
    }

    /**
     * Supprimer un produit
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Supprimer l'image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json([
            'message' => 'Produit supprimé avec succès'
        ]);
    }

    /**
     * Obtenir les produits en stock faible
     */
    public function lowStock()
    {
        $products = Product::with('category')
            ->whereRaw('quantity <= min_stock_alert')
            ->orderBy('quantity', 'asc')
            ->get();

        return response()->json([
            'products' => $products,
            'count' => $products->count()
        ]);
    }

    /**
     * Obtenir les statistiques des produits
     */
    public function statistics()
    {
        $totalProducts = Product::count();
        $totalValue = Product::sum(\DB::raw('price * quantity'));
        $lowStockCount = Product::whereRaw('quantity <= min_stock_alert')->count();
        $outOfStockCount = Product::where('quantity', 0)->count();

        return response()->json([
            'total_products' => $totalProducts,
            'total_inventory_value' => $totalValue,
            'low_stock_count' => $lowStockCount,
            'out_of_stock_count' => $outOfStockCount,
        ]);
    }
}