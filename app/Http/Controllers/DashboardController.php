<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats générales
        $totalProduits   = Product::count();
        $totalClients    = Client::count();
        $totalFactures   = Invoice::count();
        $facturesImpayees = Invoice::where('status', 'emise')->count();

        // CA du mois en cours
        $caMois = Invoice::where('status', 'payee')
                         ->whereMonth('issued_at', now()->month)
                         ->whereYear('issued_at', now()->year)
                         ->sum('total_ttc');

        // CA total
        $caTotal = Invoice::where('status', 'payee')->sum('total_ttc');

        // Produits en stock critique
        $stockCritique = Product::whereColumn('stock_quantity', '<=', 'stock_alert')
                                ->with('category')
                                ->get();

        // Dernières factures
        $dernieresFactures = Invoice::with('client')
                                    ->latest()
                                    ->take(5)
                                    ->get();

        // Panier de l'utilisateur connecté
        $cartCount = CartItem::where('user_id', Auth::id())->sum('quantity');

        return view('dashboard.index', compact(
            'totalProduits',
            'totalClients',
            'totalFactures',
            'facturesImpayees',
            'caMois',
            'caTotal',
            'stockCritique',
            'dernieresFactures',
            'cartCount'
        ));
    }
}