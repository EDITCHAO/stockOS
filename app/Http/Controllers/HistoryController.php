<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Supply;
use App\Models\Movement;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $clientId = auth()->user()->client_id; // ID de l'entreprise
        $month = $request->get('month', now()->format('Y-m'));
        
        // Récupérer toutes les opérations du mois sélectionné
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = Carbon::parse($month . '-01')->endOfMonth();
        
        // Ventes du mois (de l'entreprise uniquement)
        $sales = Sale::where('client_id', $clientId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Approvisionnements du mois (de l'entreprise uniquement)
        $supplies = Supply::where('client_id', $clientId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Mouvements du mois (de l'entreprise uniquement)
        $movements = Movement::where('client_id', $clientId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Statistiques du mois
        $totalVentes = $sales->sum('total');
        $totalApprovisionnements = $supplies->sum('total');
        
        // Calculer le bénéfice net réel (prix de vente - coût d'achat)
        $beneficeNet = 0;
        foreach ($sales as $sale) {
            if ($sale->product) {
                $coutAchat = $sale->product->cost_price ?? 0;
                $beneficeNet += ($sale->unit_price - $coutAchat) * $sale->quantity;
            }
        }
        
        $nombreVentes = $sales->count();
        $nombreApprovisionnements = $supplies->count();
        $nombreMouvements = $movements->count();
        
        // Liste des mois disponibles (12 derniers mois)
        $availableMonths = [];
        for ($i = 0; $i < 12; $i++) {
            $date = now()->subMonths($i);
            $availableMonths[] = [
                'value' => $date->format('Y-m'),
                'label' => $date->locale('fr')->isoFormat('MMMM YYYY')
            ];
        }
        
        return view('history.index', compact(
            'sales',
            'supplies',
            'movements',
            'totalVentes',
            'totalApprovisionnements',
            'beneficeNet',
            'nombreVentes',
            'nombreApprovisionnements',
            'nombreMouvements',
            'month',
            'availableMonths'
        ));
    }
    
    public function downloadPdf(Request $request)
    {
        $clientId = auth()->user()->client_id; // ID de l'entreprise
        $month = $request->get('month', now()->format('Y-m'));
        
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = Carbon::parse($month . '-01')->endOfMonth();
        
        // Récupérer les données (de l'entreprise uniquement)
        $sales = Sale::where('client_id', $clientId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $supplies = Supply::where('client_id', $clientId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $movements = Movement::where('client_id', $clientId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $totalVentes = $sales->sum('total');
        $totalApprovisionnements = $supplies->sum('total');
        
        $monthLabel = Carbon::parse($month)->locale('fr')->isoFormat('MMMM YYYY');
        $userName = auth()->user()->name; // Nom de l'entreprise/utilisateur
        
        $pdf = Pdf::loadView('history.pdf', compact(
            'sales',
            'supplies',
            'movements',
            'totalVentes',
            'totalApprovisionnements',
            'monthLabel',
            'userName'
        ));
        
        return $pdf->download('rapport-stockOS-' . $month . '.pdf');
    }
    
    public function downloadExcel(Request $request)
    {
        $clientId = auth()->user()->client_id; // ID de l'entreprise
        $month = $request->get('month', now()->format('Y-m'));
        
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = Carbon::parse($month . '-01')->endOfMonth();
        
        // Récupérer les données (de l'entreprise uniquement)
        $sales = Sale::where('client_id', $clientId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $supplies = Supply::where('client_id', $clientId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $movements = Movement::where('client_id', $clientId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Créer le contenu CSV
        $csv = "Rapport Mensuel - " . Carbon::parse($month)->locale('fr')->isoFormat('MMMM YYYY') . "\n\n";
        
        // Ventes
        $csv .= "VENTES\n";
        $csv .= "Date,Produit,Quantité,Prix Unitaire,Total\n";
        foreach ($sales as $sale) {
            $csv .= $sale->created_at->format('d/m/Y H:i') . ',';
            $csv .= '"' . ($sale->product->name ?? 'N/A') . '",';
            $csv .= $sale->quantity . ',';
            $csv .= $sale->unit_price . ',';
            $csv .= $sale->total . "\n";
        }
        $csv .= "Total Ventes:," . $sales->sum('total') . " FCFA\n\n";
        
        // Approvisionnements
        $csv .= "APPROVISIONNEMENTS\n";
        $csv .= "Date,Produit,Quantité,Coût Unitaire,Total,Fournisseur\n";
        foreach ($supplies as $supply) {
            $csv .= $supply->created_at->format('d/m/Y H:i') . ',';
            $csv .= '"' . ($supply->product->name ?? 'N/A') . '",';
            $csv .= $supply->quantity . ',';
            $csv .= $supply->unit_cost . ',';
            $csv .= $supply->total . ',';
            $csv .= '"' . ($supply->supplier ?? 'N/A') . '"' . "\n";
        }
        $csv .= "Total Approvisionnements:," . $supplies->sum('total') . " FCFA\n\n";
        
        // Mouvements
        $csv .= "MOUVEMENTS DE STOCK\n";
        $csv .= "Date,Produit,Type,Quantité,Note\n";
        foreach ($movements as $movement) {
            $csv .= $movement->created_at->format('d/m/Y H:i') . ',';
            $csv .= '"' . ($movement->product->name ?? 'N/A') . '",';
            $csv .= $movement->type . ',';
            $csv .= $movement->quantity . ',';
            $csv .= '"' . ($movement->note ?? '') . '"' . "\n";
        }
        
        $filename = 'rapport-' . $month . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
