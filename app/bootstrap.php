<?php
// app/bootstrap.php
// Démarrage commun à toutes les pages : à inclure en première ligne.
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

// 1. Configuration
$config = require BASE_PATH . '/config/config.php';
date_default_timezone_set($config['app']['timezone']);

// 2. Erreurs : détaillées en développement, cachées en démonstration
error_reporting(E_ALL);
ini_set('display_errors', $config['app']['debug'] ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/storage/logs/php-errors.log');

// 3. Session sécurisée
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,        // inaccessible au JavaScript
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

// 4. Chargement automatique des classes
spl_autoload_register(function (string $class): void {
    if (!preg_match('/^\w+$/', $class)) {
        return;
    }
    foreach (['Core', 'Controllers', 'Models'] as $dossier) {
        $fichier = BASE_PATH . "/app/$dossier/$class.php";
        if (is_file($fichier)) {
            require $fichier;
            return;
        }
    }
});

// 5. Fonctions utilitaires

// Affichage sécurisé de tout texte venant de la base ou d'un formulaire
function e(?string $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Adresse correcte quel que soit le dossier du site
function url(string $chemin = '/'): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return $base . '/' . ltrim($chemin, '/');
}

function redirect(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

// Messages affichés une seule fois après une action
function flash(string $type, string $texte): void
{
    $_SESSION['flash'][] = ['type' => $type, 'texte' => $texte];
}

function flash_get(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

// Protection CSRF : un jeton secret dans chaque formulaire POST
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $envoye = $_POST['csrf'] ?? '';
    if (!is_string($envoye) || !hash_equals(csrf_token(), $envoye)) {
        http_response_code(403);
        exit('Requête refusée (jeton de sécurité invalide).');
    }
}