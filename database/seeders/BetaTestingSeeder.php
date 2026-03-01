<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AppVersion;

class BetaTestingSeeder extends Seeder
{
    public function run(): void
    {
        // Activer bawi-studio comme beta tester
        $bawiStudio = User::where('username', 'bawi-studio')->first();
        if ($bawiStudio) {
            $bawiStudio->update([
                'is_beta_tester' => true,
                'app_version' => '1.0.0',
            ]);
            $this->command->info('✅ bawi-studio activé comme beta tester');
        } else {
            $this->command->warn('⚠️  Utilisateur bawi-studio non trouvé');
        }

        // Créer la version stable actuelle
        AppVersion::create([
            'version' => '1.0.0',
            'name' => 'Version Initiale',
            'description' => 'Version stable initiale de StockOS avec toutes les fonctionnalités de base.',
            'features' => [
                'Gestion des produits',
                'Gestion des ventes',
                'Gestion des approvisionnements',
                'Mouvements de stock',
                'Dashboard en temps réel',
                'Historique et rapports PDF/Excel',
                'Installation PWA',
                'Mode hors ligne',
            ],
            'fixes' => [],
            'is_beta' => false,
            'is_current_stable' => true,
            'is_current_beta' => false,
            'released_at' => now(),
        ]);

        $this->command->info('✅ Version 1.0.0 créée comme version stable actuelle');
    }
}
