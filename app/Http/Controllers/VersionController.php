<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppVersion;
use App\Models\User;

class VersionController extends Controller
{
    // Vérifier si une mise à jour est disponible
    public function checkUpdate(Request $request)
    {
        $user = auth()->user();
        $hasUpdate = AppVersion::hasUpdateFor($user);
        $latestVersion = AppVersion::getLatestFor($user);

        return response()->json([
            'has_update' => $hasUpdate,
            'current_version' => $user->app_version,
            'latest_version' => $latestVersion ? [
                'version' => $latestVersion->version,
                'name' => $latestVersion->name,
                'description' => $latestVersion->description,
                'features' => $latestVersion->features,
                'fixes' => $latestVersion->fixes,
                'is_beta' => $latestVersion->is_beta,
                'released_at' => $latestVersion->released_at?->format('d/m/Y'),
            ] : null,
        ]);
    }

    // Mettre à jour la version de l'utilisateur
    public function updateVersion(Request $request)
    {
        $user = auth()->user();
        $latestVersion = AppVersion::getLatestFor($user);

        if ($latestVersion) {
            $user->update(['app_version' => $latestVersion->version]);
            
            return response()->json([
                'success' => true,
                'message' => 'Application mise à jour avec succès !',
                'version' => $latestVersion->version,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Aucune mise à jour disponible',
        ], 404);
    }

    // Page de gestion des versions (admin)
    public function index()
    {
        $versions = AppVersion::orderBy('released_at', 'desc')->get();
        $betaTesters = User::where('is_beta_tester', true)->get();
        
        return view('admin.versions', compact('versions', 'betaTesters'));
    }

    // Créer une nouvelle version
    public function store(Request $request)
    {
        $request->validate([
            'version' => 'required|string',
            'name' => 'required|string',
            'description' => 'required|string',
            'features' => 'nullable|array',
            'fixes' => 'nullable|array',
            'is_beta' => 'boolean',
        ]);

        // Si c'est une version stable, retirer le flag des autres versions stables
        if (!$request->is_beta) {
            AppVersion::where('is_current_stable', true)->update(['is_current_stable' => false]);
        } else {
            // Si c'est une version beta, retirer le flag des autres versions beta
            AppVersion::where('is_current_beta', true)->update(['is_current_beta' => false]);
        }

        $version = AppVersion::create([
            'version' => $request->version,
            'name' => $request->name,
            'description' => $request->description,
            'features' => $request->features,
            'fixes' => $request->fixes,
            'is_beta' => $request->is_beta ?? false,
            'is_current_stable' => !$request->is_beta,
            'is_current_beta' => $request->is_beta,
            'released_at' => now(),
        ]);

        return back()->with('success', 'Version créée avec succès !');
    }

    // Activer/Désactiver le beta testing pour un utilisateur
    public function toggleBetaTester(User $user)
    {
        $user->update(['is_beta_tester' => !$user->is_beta_tester]);
        
        $status = $user->is_beta_tester ? 'activé' : 'désactivé';
        return back()->with('success', "Beta testing {$status} pour {$user->name}");
    }
}
