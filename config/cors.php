<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration CORS pour ton API Laravel 12 + Sanctum
    |
    */

    // Applique CORS à toutes les routes API et au cookie CSRF de Sanctum
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // Autorise toutes les méthodes HTTP
    'allowed_methods' => ['*'],

    // En développement : autorise toutes les origines
    // En production : remplace '*' par tes domaines exacts
    'allowed_origins' => ['*'],

    // Patterns alternatifs (rarement utilisé)
    'allowed_origins_patterns' => [],

    // Autorise tous les headers (Content-Type, Authorization, X-Requested-With, etc.)
    'allowed_headers' => ['*'],

    // Headers que tu veux exposer au frontend (ex: pour pagination)
    'exposed_headers' => [],

    // Durée de vie du préflight (OPTIONS) en cache
    'max_age' => 0,

    // TRÈS IMPORTANT POUR SANCTUM : true si tu utilises des cookies ou credentials
    // Pour une appli mobile avec token Bearer → tu peux laisser false
    // Pour un frontend web (React/Vue sur un autre domaine) avec cookies Sanctum → true
    'supports_credentials' => true,  // Recommandé : true pour plus de flexibilité
];