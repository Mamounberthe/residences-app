<?php

// Configuration PostgreSQL pour la production
return [
    'driver' => 'pgsql',
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '5432'),
    'database' => env('DB_DATABASE', 'residences_app'),
    'username' => env('DB_USERNAME', 'postgres'),
    'password' => env('DB_PASSWORD', ''),
    'charset' => 'utf8',
    'prefix' => '',
    'prefix_indexes' => true,
    'search_path' => 'public',
    'sslmode' => 'prefer',
];

// Instructions pour la migration vers PostgreSQL:
// 1. Installer PostgreSQL: apt-get install postgresql postgresql-contrib
// 2. Créer la base: createdb residences_app
// 3. Créer l'utilisateur: createuser --interactive
// 4. Mettre à jour .env:
//    DB_CONNECTION=pgsql
//    DB_HOST=localhost
//    DB_PORT=5432
//    DB_DATABASE=residences_app
//    DB_USERNAME=postgres
//    DB_PASSWORD=votre_mot_de_passe
// 5. Installer l'extension PHP: apt-get install php-pgsql
// 6. Relancer le serveur web
