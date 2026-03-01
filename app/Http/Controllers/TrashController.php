<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\User;
use App\Models\DeletedClient;

class TrashController extends Controller
{
    // Afficher la corbeille
    public function index()
    {
        // Récupérer tous les clients supprimés (soft deleted)
        $deletedClients = Client::onlyTrashed()
            ->with(['users' => function($query) {
                $query->withTrashed();
            }])
            ->orderBy('deleted_at', 'desc')
            ->get();
        
        return view('admin.trash', compact('deletedClients'));
    }

    // Restaurer un client
    public function restore($id)
    {
        $client = Client::onlyTrashed()->findOrFail($id);
        
        // Restaurer le client
        $client->restore();
        
        // Restaurer tous les utilisateurs de ce client
        User::onlyTrashed()
            ->where('client_id', $client->id)
            ->restore();
        
        // Retirer l'email de la liste des emails bloqués
        DeletedClient::where('email', $client->email)->delete();
        
        return redirect()->route('admin.trash')->with('success', 'Client restauré avec succès!');
    }

    // Supprimer définitivement un client
    public function forceDelete($id)
    {
        $client = Client::onlyTrashed()->findOrFail($id);
        
        // Enregistrer l'email dans deleted_clients pour bloquer définitivement
        DeletedClient::firstOrCreate(
            ['email' => $client->email],
            [
                'name' => $client->name,
                'reason' => 'Supprimé définitivement de la corbeille',
                'deleted_at' => now(),
            ]
        );
        
        // Supprimer définitivement tous les utilisateurs
        User::onlyTrashed()
            ->where('client_id', $client->id)
            ->forceDelete();
        
        // Supprimer définitivement le client et toutes ses données (cascade)
        $client->forceDelete();
        
        return redirect()->route('admin.trash')->with('success', 'Client supprimé définitivement! L\'email est maintenant bloqué.');
    }

    // Vider toute la corbeille
    public function empty()
    {
        $deletedClients = Client::onlyTrashed()->get();
        
        foreach ($deletedClients as $client) {
            // Enregistrer l'email dans deleted_clients
            DeletedClient::firstOrCreate(
                ['email' => $client->email],
                [
                    'name' => $client->name,
                    'reason' => 'Corbeille vidée',
                    'deleted_at' => now(),
                ]
            );
            
            // Supprimer définitivement les utilisateurs
            User::onlyTrashed()
                ->where('client_id', $client->id)
                ->forceDelete();
            
            // Supprimer définitivement le client
            $client->forceDelete();
        }
        
        return redirect()->route('admin.trash')->with('success', 'Corbeille vidée avec succès!');
    }
}
