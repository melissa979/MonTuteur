<?php
// app/Models/Utilisateur.php
// Requêtes concernant les comptes utilisateurs.
declare(strict_types=1);

final class Utilisateur
{
    private PDO $pdo;

    public function __construct()
    {
        $config    = require BASE_PATH . '/config/config.php';
        $this->pdo = Database::connection($config);
    }

    public function trouverParLogin(string $login): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT u.id_utilisateur, u.email, u.mot_de_passe_hash, u.actif, r.code AS role
             FROM utilisateur u
             JOIN `role` r ON r.id_role = u.id_role
             WHERE u.email = :l1 OR u.identifiant = :l2
             LIMIT 1'
        );
        $stmt->execute([':l1' => $login, ':l2' => $login]);

        return $stmt->fetch() ?: null;
    }

    public function noterConnexion(int $id): void
    {
        $stmt = $this->pdo->prepare('UPDATE utilisateur SET derniere_connexion = NOW() WHERE id_utilisateur = :id');
        $stmt->execute([':id' => $id]);
    }
}