<?php
// config/config.php
// Réglages de l'application MonTuteur.
// Ce fichier ne contient que des réglages : aucune logique.

return [
    'db' => [
        'host'    => '127.0.0.1',
        'name'    => 'montuteur',
        'user'    => 'root',
        'pass'    => '',          // XAMPP : mot de passe vide par défaut
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'     => 'MonTuteur',
        'timezone' => 'Europe/Paris',
        'debug'    => true,       // true en développement, false en démonstration
    ],
];