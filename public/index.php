<?php
// public/index.php
// Point d'entrée unique de l'application.
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$router = new Router();

// Routes publiques (le 3e paramètre « true » les exempte de la connexion)
$router->get('/login',   [AuthController::class, 'formulaire'], true);
$router->post('/login',  [AuthController::class, 'connexion'], true);
$router->post('/logout', [AuthController::class, 'deconnexion'], true);

// Routes protégées (administratrice connectée obligatoire)
$router->get('/', [AccueilController::class, 'index']);

$router->get('/eleves', [EleveController::class, 'index']);
$router->post('/eleves/archiver', [EleveController::class, 'archiver']);
$router->post('/eleves/restaurer', [EleveController::class, 'restaurer']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);