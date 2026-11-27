<?php
// app/Models/Eleve.php
// Requêtes concernant les élèves. Seul endroit où l'on écrit du SQL pour eux.
declare(strict_types=1);

final class Eleve
{
    private PDO $pdo;

    // Colonnes de tri autorisées (liste blanche : jamais de texte libre dans ORDER BY)
    private const TRIS = [
        'nom'    => ['e.nom', 'e.prenom'],
        'niveau' => ['n.ordre', 'e.nom'],
        'tarif'  => ['e.tarif_horaire', 'e.nom'],
        'statut' => ['e.statut', 'e.nom'],
    ];

    public function __construct()
    {
        $config    = require BASE_PATH . '/config/config.php';
        $this->pdo = Database::connection($config);
    }

    /** Élèves actifs, avec le libellé de leur niveau (tableau de bord). */
    public function actifs(): array
    {
        $sql = "SELECT e.id_eleve, e.prenom, e.nom, n.libelle AS niveau
                FROM eleve e
                JOIN niveau n ON n.id_niveau = e.id_niveau
                WHERE e.statut = 'actif'
                ORDER BY e.nom, e.prenom";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function niveaux(): array
    {
        return $this->pdo->query('SELECT id_niveau, libelle FROM niveau ORDER BY ordre')->fetchAll();
    }

    /**
     * Recherche paginée. $f = ['q','niveau','statut','tri','sens'].
     * Retourne ['lignes' => [...], 'total' => int].
     */
    public function rechercher(array $f, int $page, int $parPage): array
    {
        $where  = [];
        $params = [];

        if ($f['q'] !== '') {
            $like = '%' . addcslashes($f['q'], '%_\\') . '%';
            $where[] = '(e.prenom LIKE :q1 OR e.nom LIKE :q2)';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
        }
        if ($f['niveau'] > 0) {
            $where[] = 'e.id_niveau = :niveau';
            $params[':niveau'] = $f['niveau'];
        }
        if ($f['statut'] === '') {
            $where[] = "e.statut <> 'archive'";      // par défaut : on cache les archivés
        } else {
            $where[] = 'e.statut = :statut';
            $params[':statut'] = $f['statut'];
        }
        $clause = 'WHERE ' . implode(' AND ', $where);

        // Total (pour la pagination)
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM eleve e JOIN niveau n ON n.id_niveau = e.id_niveau $clause"
        );
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();

        // Tri (valeurs déjà validées par liste blanche)
        $sens   = $f['sens'] === 'desc' ? 'DESC' : 'ASC';
        $colonnes = self::TRIS[$f['tri']] ?? self::TRIS['nom'];
        $orderBy  = implode(', ', array_map(fn(string $c) => "$c $sens", $colonnes));

        $limite = max(1, $parPage);
        $offset = max(0, ($page - 1) * $limite);

        $sql = "SELECT e.id_eleve, e.prenom, e.nom, n.libelle AS niveau,
                       e.tarif_horaire, e.statut,
                       (SELECT GROUP_CONCAT(m.libelle ORDER BY m.libelle SEPARATOR ', ')
                          FROM eleve_matiere em
                          JOIN matiere m ON m.id_matiere = em.id_matiere
                         WHERE em.id_eleve = e.id_eleve AND em.actif = 1) AS matieres,
                       (SELECT CONCAT(r.prenom, ' ', r.nom)
                          FROM responsable_eleve re
                          JOIN responsable r ON r.id_responsable = re.id_responsable
                         WHERE re.id_eleve = e.id_eleve
                         ORDER BY re.est_contact_principal DESC, r.id_responsable
                         LIMIT 1) AS responsable
                FROM eleve e
                JOIN niveau n ON n.id_niveau = e.id_niveau
                $clause
                ORDER BY $orderBy
                LIMIT $limite OFFSET $offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return ['lignes' => $stmt->fetchAll(), 'total' => $total];
    }

    /** Archive ou restaure un élève. Jamais de DELETE. */
    public function changerStatut(int $id, string $statut): bool
    {
        if (!in_array($statut, ['actif', 'archive'], true)) {
            return false;
        }
        $sql = $statut === 'archive'
            ? "UPDATE eleve SET statut = 'archive', date_archivage = CURDATE() WHERE id_eleve = :id AND statut <> 'archive'"
            : "UPDATE eleve SET statut = 'actif', date_archivage = NULL WHERE id_eleve = :id AND statut = 'archive'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}