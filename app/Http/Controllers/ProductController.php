<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $clientId = auth()->user()->client_id; // ID de l'entreprise du client connecté
        // Afficher UNIQUEMENT les produits de l'entreprise du client connecté
        $products = Product::where('client_id', $clientId)
            ->where('active', true)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'cost_price' => 'nullable|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category' => 'required|string|max:255',
        ]);

        // Ajouter l'ID de l'utilisateur ET de l'entreprise
        $validated['user_id'] = auth()->id();
        $validated['client_id'] = auth()->user()->client_id;
        $validated['active'] = true;
        $validated['min_quantity'] = $validated['min_quantity'] ?? 5;

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Produit ajouté avec succès!');
    }
}
