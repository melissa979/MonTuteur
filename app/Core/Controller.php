<?php
// app/Core/Controller.php
// Classe de base de tous les contrôleurs : sait afficher une vue dans un layout.
declare(strict_types=1);

abstract class Controller
{
    protected function render(string $vue, array $donnees = [], string $titre = 'MonTuteur', string $layout = 'main'): void
    {
        // Sécurité : noms de vue et de layout limités à lettres, chiffres, _ et /
        if (!preg_match('#^[A-Za-z0-9_/]+$#', $vue) || !preg_match('#^[A-Za-z0-9_]+$#', $layout)) {
            throw new InvalidArgumentException('Nom de vue invalide.');
        }

        extract($donnees, EXTR_SKIP);

        ob_start();
        require BASE_PATH . "/app/Views/$vue.php";
        $contenu = ob_get_clean();

        require BASE_PATH . "/app/Views/layouts/$layout.php";
    }
}