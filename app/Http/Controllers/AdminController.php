<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Client;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pendingUsers = User::where('approved', false)
            ->withCount(['sales', 'supplies', 'movements'])
            ->latest()
            ->get();
            
        $approvedUsers = User::where('approved', true)
            ->withCount(['sales', 'supplies', 'movements'])
            ->latest()
            ->get();
        
        // Récupérer les clients supprimés (corbeille)
        $deletedClients = Client::onlyTrashed()
            ->with(['users' => function($query) {
                $query->withTrashed();
            }])
            ->orderBy('deleted_at', 'desc')
            ->get();
        
        return view('admin.dashboard', compact('pendingUsers', 'approvedUsers', 'deletedClients'));
    }

    public function approve(User $user)
    {
        $user->update(['approved' => true]);
        return back()->with('success', 'Utilisateur approuvé avec succès!');
    }

    public function reject(User $user)
    {
        $user->delete();
        return back()->with('success', 'Utilisateur rejeté et supprimé.');
    }

    public function block(User $user)
    {
        $user->update(['blocked' => true]);
        return back()->with('success', 'Compte bloqué avec succès!');
    }

    public function unblock(User $user)
    {
        $user->update(['blocked' => false]);
        return back()->with('success', 'Compte débloqué avec succès!');
    }
}
