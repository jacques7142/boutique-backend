<?php
// app/Http/Controllers/Api/CategoryController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Liste toutes les catégories
     */
    public function index()
    {
        $categories = Category::withCount('products')->get();

        return response()->json([
            'categories' => $categories
        ]);
    }

    /**
     * Afficher une catégorie
     */
    public function show($id)
    {
        $category = Category::with('products')->findOrFail($id);

        return response()->json([
            'category' => $category
        ]);
    }

    /**
     * Créer une catégorie
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);

        $category = Category::create($request->all());

        return response()->json([
            'message' => 'Catégorie créée avec succès',
            'category' => $category
        ], 201);
    }

    /**
     * Mettre à jour une catégorie
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
        ]);

        $category->update($request->all());

        return response()->json([
            'message' => 'Catégorie mise à jour avec succès',
            'category' => $category
        ]);
    }

    /**
     * Supprimer une catégorie
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->count() > 0) {
            return response()->json([
                'message' => 'Impossible de supprimer cette catégorie car elle contient des produits'
            ], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'Catégorie supprimée avec succès'
        ]);
    }
}

// ===================================================================
// app/Http/Controllers/Api/DashboardController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Tableau de bord général
     */
    public function index(Request $request)
    {
        // KPIs principaux
        $totalProducts = Product::count();
        $lowStockCount = Product::whereRaw('quantity <= min_stock_alert')->count();
        $totalUsers = User::where('is_active', true)->count();

        // Ventes aujourd'hui
        $todaySales = Sale::where('status', 'completed')
            ->whereDate('sale_date', today())
            ->count();

        $todayRevenue = Sale::where('status', 'completed')
            ->whereDate('sale_date', today())
            ->sum('total_amount');

        // Ventes cette semaine
        $weekSales = Sale::where('status', 'completed')
            ->whereBetween('sale_date', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        $weekRevenue = Sale::where('status', 'completed')
            ->whereBetween('sale_date', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('total_amount');

        // Ventes ce mois
        $monthSales = Sale::where('status', 'completed')
            ->whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->count();

        $monthRevenue = Sale::where('status', 'completed')
            ->whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->sum('total_amount');

        // Produits les plus vendus (top 5)
        $topProducts = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', 'completed')
            ->select('products.id', 'products.name', DB::raw('SUM(sale_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // Ventes des 7 derniers jours
        $salesChart = Sale::where('status', 'completed')
            ->whereBetween('sale_date', [now()->subDays(6), now()])
            ->selectRaw('DATE(sale_date) as date, COUNT(*) as count, SUM(total_amount) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Alertes de stock faible
        $lowStockProducts = Product::with('category')
            ->whereRaw('quantity <= min_stock_alert')
            ->orderBy('quantity', 'asc')
            ->limit(5)
            ->get();

        // Dernières ventes
        $recentSales = Sale::with(['user', 'items.product'])
            ->orderBy('sale_date', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'kpis' => [
                'total_products' => $totalProducts,
                'low_stock_count' => $lowStockCount,
                'total_users' => $totalUsers,
                'today_sales' => $todaySales,
                'today_revenue' => $todayRevenue,
                'week_sales' => $weekSales,
                'week_revenue' => $weekRevenue,
                'month_sales' => $monthSales,
                'month_revenue' => $monthRevenue,
            ],
            'top_products' => $topProducts,
            'sales_chart' => $salesChart,
            'low_stock_products' => $lowStockProducts,
            'recent_sales' => $recentSales,
        ]);
    }

    /**
     * Statistiques pour propriétaire
     */
    public function ownerStats()
    {
        // Chiffre d'affaires total
        $totalRevenue = Sale::where('status', 'completed')->sum('total_amount');

        // Valeur totale du stock
        $inventoryValue = Product::sum(DB::raw('price * quantity'));

        // Nombre total de ventes
        $totalSales = Sale::where('status', 'completed')->count();

        // Vendeur le plus performant
        $topSeller = User::where('role', 'vendeur')
            ->withCount(['sales as total_sales' => function($query) {
                $query->where('status', 'completed');
            }])
            ->withSum(['sales as total_revenue' => function($query) {
                $query->where('status', 'completed');
            }], 'total_amount')
            ->orderByDesc('total_revenue')
            ->first();

        // Évolution mensuelle (6 derniers mois)
        $monthlyTrend = Sale::where('status', 'completed')
            ->whereBetween('sale_date', [now()->subMonths(5)->startOfMonth(), now()->endOfMonth()])
            ->selectRaw('YEAR(sale_date) as year, MONTH(sale_date) as month, COUNT(*) as count, SUM(total_amount) as revenue')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return response()->json([
            'total_revenue' => $totalRevenue,
            'inventory_value' => $inventoryValue,
            'total_sales' => $totalSales,
            'top_seller' => $topSeller,
            'monthly_trend' => $monthlyTrend,
        ]);
    }
}

// ===================================================================
// app/Http/Controllers/Api/UserController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Liste tous les utilisateurs
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();

        return response()->json([
            'users' => $users
        ]);
    }

    /**
     * Afficher un utilisateur
     */
    public function show($id)
    {
        $user = User::withCount('sales')->findOrFail($id);

        return response()->json([
            'user' => $user
        ]);
    }

    /**
     * Créer un utilisateur
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:proprietaire,gerant,vendeur',
            'phone' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'user' => $user
        ], 201);
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
            'role' => 'sometimes|in:proprietaire,gerant,vendeur',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'sometimes|boolean',
        ]);

        $data = $request->except(['password']);
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'message' => 'Utilisateur mis à jour avec succès',
            'user' => $user
        ]);
    }

    /**
     * Activer/Désactiver un utilisateur
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'activé' : 'désactivé';

        return response()->json([
            'message' => "Utilisateur {$status} avec succès",
            'user' => $user
        ]);
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Empêcher la suppression si l'utilisateur a des ventes
        if ($user->sales()->count() > 0) {
            return response()->json([
                'message' => 'Impossible de supprimer cet utilisateur car il a des ventes enregistrées'
            ], 422);
        }

        $user->delete();

        return response()->json([
            'message' => 'Utilisateur supprimé avec succès'
        ]);
    }
}