<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $clientId = auth()->user()->client_id; // ID de l'entreprise du client connecté
        
        // Statistiques des produits (UNIQUEMENT ceux de l'entreprise)
        $produitsStats = Product::where('client_id', $clientId)
            ->where('active', true)
            ->selectRaw('COUNT(*) as count, SUM(quantity) as total_quantity, SUM(quantity * cost_price) as total_value')
            ->first();
        
        // Statistiques des ventes (UNIQUEMENT celles de l'entreprise)
        $ventesStats = Sale::where('client_id', $clientId)
            ->selectRaw('SUM(total) as chiffre_affaires, SUM(quantity * (unit_price - (SELECT cost_price FROM products WHERE id = sales.product_id))) as revenus_nets')
            ->first();

        $produitsActifs = $produitsStats->count ?? 0;
        $unitesStock = $produitsStats->total_quantity ?? 0;
        $valeurStock = $produitsStats->total_value ?? 0;
        $chiffreAffaires = $ventesStats->chiffre_affaires ?? 0;
        $revenusNets = $ventesStats->revenus_nets ?? $chiffreAffaires;

        return view('dashboard', compact(
            'produitsActifs',
            'unitesStock',
            'valeurStock',
            'chiffreAffaires',
            'revenusNets'
        ));
    }
}
