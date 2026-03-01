<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\User;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Supply;
use App\Models\Movement;

class AssignExistingDataToClientsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un client par défaut pour chaque utilisateur existant qui n'a pas de client_id
        $usersWithoutClient = User::whereNull('client_id')->get();

        foreach ($usersWithoutClient as $user) {
            // Créer un client pour cet utilisateur
            $client = Client::create([
                'name' => $user->name . ' - Entreprise',
                'business_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'app_version' => $user->app_version ?? '1.0.0',
                'is_beta_tester' => $user->is_beta_tester ?? false,
                'active' => true,
            ]);

            // Assigner l'utilisateur à ce client
            $user->update(['client_id' => $client->id]);

            // Assigner tous les produits de cet utilisateur à ce client
            Product::where('user_id', $user->id)
                ->whereNull('client_id')
                ->update(['client_id' => $client->id]);

            // Assigner toutes les ventes de cet utilisateur à ce client
            Sale::where('user_id', $user->id)
                ->whereNull('client_id')
                ->update(['client_id' => $client->id]);

            // Assigner tous les approvisionnements de cet utilisateur à ce client
            Supply::where('user_id', $user->id)
                ->whereNull('client_id')
                ->update(['client_id' => $client->id]);

            // Assigner tous les mouvements de cet utilisateur à ce client
            Movement::where('user_id', $user->id)
                ->whereNull('client_id')
                ->update(['client_id' => $client->id]);

            $this->command->info("Client créé pour {$user->name} (ID: {$client->id})");
        }

        $this->command->info('Tous les utilisateurs existants ont été assignés à des clients !');
    }
}
