<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movement;
use App\Models\Product;

class MovementController extends Controller
{
    public function index()
    {
        $userId = auth()->id(); // ID de l'utilisateur connecté
        $movements = Movement::where('user_id', $userId)->with('product')->latest()->get();
        // Afficher UNIQUEMENT les produits du client connecté
        $products = Product::where('user_id', $userId)->where('active', true)->orderBy('name')->get();
        return view('movements.index', compact('movements', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:entree,sortie,inventaire,ajustement',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'note' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id(); // Ajouter l'ID de l'utilisateur connecté

        // Créer le mouvement
        Movement::create($validated);

        // Mettre à jour le stock du produit
        $product = Product::find($validated['product_id']);
        if ($validated['type'] === 'entree' || $validated['type'] === 'inventaire') {
            $product->quantity += $validated['quantity'];
        } elseif ($validated['type'] === 'sortie') {
            $product->quantity -= $validated['quantity'];
        }
        $product->save();

        return redirect()->route('movements.index')->with('success', 'Mouvement enregistré avec succès!');
    }
}
