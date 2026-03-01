<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supply;
use App\Models\Product;

class SupplyController extends Controller
{
    public function index()
    {
        $clientId = auth()->user()->client_id; // ID de l'entreprise du client connecté
        $supplies = Supply::where('client_id', $clientId)->with('product')->latest()->get();
        // Afficher UNIQUEMENT les produits de l'entreprise du client connecté
        $products = Product::where('client_id', $clientId)->where('active', true)->get();
        return view('supplies.index', compact('supplies', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
        ]);

        $validated['total'] = $validated['quantity'] * $validated['unit_cost'];
        $validated['user_id'] = auth()->id(); // Utilisateur qui a fait l'approvisionnement
        $validated['client_id'] = auth()->user()->client_id; // Entreprise du client

        // Créer l'approvisionnement
        Supply::create($validated);

        // Augmenter le stock
        $product = Product::find($validated['product_id']);
        $product->quantity += $validated['quantity'];
        $product->save();

        return redirect()->route('supplies.index')->with('success', 'Approvisionnement enregistré avec succès!');
    }
}
