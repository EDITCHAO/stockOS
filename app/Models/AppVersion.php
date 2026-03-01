<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppVersion extends Model
{
    protected $fillable = [
        'version',
        'name',
        'description',
        'features',
        'fixes',
        'is_beta',
        'is_current_stable',
        'is_current_beta',
        'released_at',
    ];

    protected $casts = [
        'features' => 'array',
        'fixes' => 'array',
        'is_beta' => 'boolean',
        'is_current_stable' => 'boolean',
        'is_current_beta' => 'boolean',
        'released_at' => 'datetime',
    ];

    // Obtenir la version stable actuelle
    public static function getCurrentStable()
    {
        return self::where('is_current_stable', true)->first();
    }

    // Obtenir la version beta actuelle
    public static function getCurrentBeta()
    {
        return self::where('is_current_beta', true)->first();
    }

    // Vérifier si une mise à jour est disponible pour un utilisateur
    public static function hasUpdateFor($user)
    {
        $currentVersion = $user->app_version;
        
        if ($user->is_beta_tester) {
            $latestVersion = self::getCurrentBeta();
        } else {
            $latestVersion = self::getCurrentStable();
        }

        if (!$latestVersion) {
            return false;
        }

        return version_compare($latestVersion->version, $currentVersion, '>');
    }

    // Obtenir la dernière version pour un utilisateur
    public static function getLatestFor($user)
    {
        if ($user->is_beta_tester) {
            return self::getCurrentBeta();
        } else {
            return self::getCurrentStable();
        }
    }
}
