<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Limite d'Espace de Stockage
    |--------------------------------------------------------------------------
    |
    | Définit la limite d'espace de stockage pour le projet en octets.
    | 3 Go = 3 * 1024 * 1024 * 1024 = 3221225472 octets
    |
    */

    'max_storage' => env('MAX_STORAGE_BYTES', 3221225472), // 3 Go par défaut

    /*
    |--------------------------------------------------------------------------
    | Limite par Utilisateur
    |--------------------------------------------------------------------------
    |
    | Définit la limite d'espace par utilisateur en octets.
    | 100 Mo = 100 * 1024 * 1024 = 104857600 octets
    |
    */

    'max_per_user' => env('MAX_STORAGE_PER_USER', 104857600), // 100 Mo par utilisateur

    /*
    |--------------------------------------------------------------------------
    | Taille Maximale des Fichiers
    |--------------------------------------------------------------------------
    |
    | Définit la taille maximale d'un fichier uploadé en octets.
    | 10 Mo = 10 * 1024 * 1024 = 10485760 octets
    |
    */

    'max_file_size' => env('MAX_FILE_SIZE', 10485760), // 10 Mo par fichier
];
