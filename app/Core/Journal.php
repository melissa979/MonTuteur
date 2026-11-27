<?php
// app/Core/Journal.php
// Journalise les opérations importantes dans la table journal_audit.
declare(strict_types=1);

final class Journal
{
    public static function ecrire(string $action, string $entite, ?int $idEntite = null, ?string $details = null): void
    {
        try {
            $config = require BASE_PATH . '/config/config.php';
            $pdo    = Database::connection($config);

            $stmt = $pdo->prepare(
                'INSERT INTO journal_audit (id_utilisateur, action, entite, id_entite, details, adresse_ip)
                 VALUES (:u, :a, :e, :i, :d, :ip)'
            );
            $stmt->execute([
                ':u'  => $_SESSION['user']['id'] ?? null,
                ':a'  => $action,
                ':e'  => $entite,
                ':i'  => $idEntite,
                ':d'  => $details,
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } catch (PDOException $e) {
            error_log('Journal : ' . $e->getMessage());   // ne jamais bloquer l'application
        }
    }
}