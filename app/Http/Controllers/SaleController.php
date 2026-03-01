<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;

class SaleController extends Controller
{
    public function index()
    {
        $clientId = auth()->user()->client_id; // ID de l'entreprise du client connecté
        $sales = Sale::where('client_id', $clientId)->with('product')->latest()->get();
        // Afficher UNIQUEMENT les produits de l'entreprise du client connecté
        $products = Product::where('client_id', $clientId)->where('active', true)->where('quantity', '>', 0)->get();
        return view('sales.index', compact('sales', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $validated['total'] = $validated['quantity'] * $validated['unit_price'];
        $validated['user_id'] = auth()->id(); // Utilisateur qui a fait la vente
        $validated['client_id'] = auth()->user()->client_id; // Entreprise du client

        // Créer la vente
        Sale::create($validated);

        // Réduire le stock
        $product = Product::find($validated['product_id']);
        $product->quantity -= $validated['quantity'];
        $product->save();

        return redirect()->route('sales.index')->with('success', 'Vente enregistrée avec succès!');
    }
}
