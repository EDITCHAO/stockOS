<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DeletedClient;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,manager,employee',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['approved'] = true; // Auto-approve users added by admin
        $validated['blocked'] = false;

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'Utilisateur ajouté avec succès!');
    }

    public function destroy(User $user)
    {
        // Si l'utilisateur est le seul de son entreprise, supprimer toute l'entreprise (soft delete)
        $clientId = $user->client_id;
        
        if ($clientId) {
            $client = \App\Models\Client::find($clientId);
            $usersCount = User::where('client_id', $clientId)->count();
            
            // Si c'est le dernier utilisateur de l'entreprise, supprimer l'entreprise complète
            if ($usersCount <= 1 && $client) {
                // Soft delete : les données vont dans la corbeille
                // Tous les utilisateurs de ce client seront aussi soft deleted
                User::where('client_id', $clientId)->delete();
                $client->delete();
                
                return redirect()->route('users.index')->with('success', 'Client déplacé dans la corbeille. Vous pouvez le restaurer depuis la corbeille.');
            }
        }
        
        // Sinon, supprimer uniquement l'utilisateur (soft delete)
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur déplacé dans la corbeille.');
    }
}
