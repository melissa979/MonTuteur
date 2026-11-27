<?php
// app/Core/Router.php
// Associe une adresse (ex. /eleves) à une action. Toute route est protégée
// (administratrice connectée) sauf si elle est déclarée publique.
declare(strict_types=1);

final class Router
{
    private array $routes = [];

    public function get(string $chemin, callable|array $action, bool $public = false): void
    {
        $this->routes['GET'][$chemin] = ['action' => $action, 'public' => $public];
    }

    public function post(string $chemin, callable|array $action, bool $public = false): void
    {
        $this->routes['POST'][$chemin] = ['action' => $action, 'public' => $public];
    }

    public function dispatch(string $methodeHttp, string $uri): void
    {
        $chemin = $this->cheminDemande($uri);
        $route  = $this->routes[$methodeHttp][$chemin] ?? null;

        if ($route === null) {
            http_response_code(404);
            echo 'Page introuvable';
            return;
        }

        if (!$route['public']) {
            Auth::exigerAdmin();
        }

        $action = $route['action'];
        if (is_array($action)) {
            [$classe, $methode] = $action;
            (new $classe())->$methode();
        } else {
            $action();
        }
    }

    // Retire le dossier du site (/montuteur/public) pour ne garder que /eleves, /, etc.
    private function cheminDemande(string $uri): string
    {
        $chemin = parse_url($uri, PHP_URL_PATH) ?: '/';
        $base   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

        if ($base !== '' && str_starts_with($chemin, $base)) {
            $chemin = substr($chemin, strlen($base));
        }
        $chemin = preg_replace('#^/index\.php#', '', $chemin);

        return '/' . trim($chemin, '/');
    }
}