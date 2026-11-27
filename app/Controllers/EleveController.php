<?php
// app/Controllers/EleveController.php
// Liste des élèves, archivage et restauration.
declare(strict_types=1);

final class EleveController extends Controller
{
    private const PAR_PAGE = 10;

    public function index(): void
    {
        $statut = $this->texte('statut');
        $tri    = $this->texte('tri');

        $filtres = [
            'q'      => $this->texte('q'),
            'niveau' => (int) $this->texte('niveau'),
            'statut' => in_array($statut, ['actif', 'en_pause', 'archive'], true) ? $statut : '',
            'tri'    => in_array($tri, ['nom', 'niveau', 'tarif', 'statut'], true) ? $tri : 'nom',
            'sens'   => $this->texte('sens') === 'desc' ? 'desc' : 'asc',
        ];

        $modele = new Eleve();
        $page   = max(1, (int) $this->texte('page'));

        $resultat = $modele->rechercher($filtres, $page, self::PAR_PAGE);
        $pages    = max(1, (int) ceil($resultat['total'] / self::PAR_PAGE));

        if ($page > $pages) {                    // page demandée trop grande
            $page     = $pages;
            $resultat = $modele->rechercher($filtres, $page, self::PAR_PAGE);
        }

        $this->render('eleves/index', [
            'lignes'  => $resultat['lignes'],
            'total'   => $resultat['total'],
            'filtres' => $filtres,
            'niveaux' => $modele->niveaux(),
            'page'    => $page,
            'pages'   => $pages,
            'actif'   => 'eleves',
        ], 'Élèves');
    }

       public function archiver(): void
    {
        csrf_verify();
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0 && (new Eleve())->changerStatut($id, 'archive')) {
            Journal::ecrire('archivage', 'eleve', $id);
            flash('succes', 'Élève archivé. Son historique est conservé.');
        } else {
            flash('erreur', 'Action impossible.');
        }
        redirect('/eleves');
    }

    public function restaurer(): void
    {
        csrf_verify();
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0 && (new Eleve())->changerStatut($id, 'actif')) {
            Journal::ecrire('restauration', 'eleve', $id);
            flash('succes', 'Élève restauré.');
        } else {
            flash('erreur', 'Action impossible.');
        }
        redirect('/eleves?statut=archive');
    }
    // Lit un paramètre GET en texte simple (ignore les tableaux)
    private function texte(string $cle): string
    {
        $valeur = $_GET[$cle] ?? '';
        return is_string($valeur) ? trim($valeur) : '';
    }
}