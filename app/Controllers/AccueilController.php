<?php
// app/Controllers/AccueilController.php
// Tableau de bord : récupère les élèves actifs et affiche la vue.
declare(strict_types=1);

final class AccueilController extends Controller
{
    public function index(): void
    {
        $eleves = (new Eleve())->actifs();

        $this->render('accueil', ['eleves' => $eleves, 'actif' => 'accueil'], 'Tableau de bord');
    }
}