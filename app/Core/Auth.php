<?php
// app/Core/Auth.php
// Connexion, déconnexion, session et contrôle d'accès.
declare(strict_types=1);

final class Auth
{
    private const INACTIVITE_SECONDES = 7200;   // déconnexion après 2 h sans activité
    private const MAX_ECHECS          = 5;      // échecs tolérés...
    private const FENETRE_MINUTES     = 15;     // ...sur cette durée, par adresse IP

    /** Utilisateur connecté, ou null. */
    public static function utilisateur(): ?array
    {
        $u = $_SESSION['user'] ?? null;
        if (!is_array($u)) {
            return null;
        }
        if (time() - (int) ($_SESSION['derniere_activite'] ?? 0) > self::INACTIVITE_SECONDES) {
            self::reinitialiserSession();
            return null;
        }
        $_SESSION['derniere_activite'] = time();

        return $u;
    }

    /** À appeler avant toute page réservée à l'administratrice. */
    public static function exigerAdmin(): void
    {
        $u = self::utilisateur();
        if ($u === null) {
            redirect('/login');
        }
        if ($u['role'] !== 'admin') {
            http_response_code(403);
            exit('Accès refusé.');
        }
    }

    /** Retourne un message d'erreur, ou null si la connexion a réussi. */
    public static function connecter(string $identifiant, string $motDePasse): ?string
    {
        $pdo = self::pdo();
        $ip  = (string) ($_SERVER['REMOTE_ADDR'] ?? '');

        if (self::tropDEchecs($pdo, $ip)) {
            return 'Trop de tentatives. Réessayez dans quelques minutes.';
        }

        $u = (new Utilisateur())->trouverParLogin($identifiant);

        // Un hash factice garde un temps de réponse similaire si le compte n'existe pas
        $hash   = $u['mot_de_passe_hash'] ?? password_hash('factice', PASSWORD_DEFAULT);
        $valide = password_verify($motDePasse, $hash) && $u !== null && (int) $u['actif'] === 1;

        self::noterTentative($pdo, $identifiant, $ip, $valide);

        if (!$valide) {
            return 'Identifiant ou mot de passe incorrect.';
        }

        session_regenerate_id(true);       // protège contre la fixation de session
        unset($_SESSION['csrf']);          // nouveau jeton CSRF pour la nouvelle session
        $_SESSION['user'] = [
            'id'    => (int) $u['id_utilisateur'],
            'email' => $u['email'],
            'role'  => $u['role'],
        ];
        $_SESSION['derniere_activite'] = time();

        (new Utilisateur())->noterConnexion((int) $u['id_utilisateur']);
        Journal::ecrire('connexion', 'utilisateur', (int) $u['id_utilisateur']);

        return null;
    }

    public static function deconnecter(): void
    {
        if (isset($_SESSION['user']['id'])) {
            Journal::ecrire('deconnexion', 'utilisateur', (int) $_SESSION['user']['id']);
        }
        self::reinitialiserSession();
    }

    private static function reinitialiserSession(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    private static function pdo(): PDO
    {
        $config = require BASE_PATH . '/config/config.php';
        return Database::connection($config);
    }

    private static function tropDEchecs(PDO $pdo, string $ip): bool
    {
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM tentative_connexion
             WHERE adresse_ip = :ip AND reussie = 0
               AND tentee_le > (NOW() - INTERVAL ' . self::FENETRE_MINUTES . ' MINUTE)'
        );
        $stmt->execute([':ip' => $ip]);

        return (int) $stmt->fetchColumn() >= self::MAX_ECHECS;
    }

    private static function noterTentative(PDO $pdo, string $identifiant, string $ip, bool $reussie): void
    {
        $stmt = $pdo->prepare(
            'INSERT INTO tentative_connexion (identifiant_saisi, adresse_ip, reussie)
             VALUES (:i, :ip, :r)'
        );
        $stmt->execute([
            ':i'  => mb_substr($identifiant, 0, 190),
            ':ip' => $ip,
            ':r'  => $reussie ? 1 : 0,
        ]);
    }
}