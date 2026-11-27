<?php
// app/Views/layouts/main.php
// Structure commune à toutes les pages. Reçoit $titre, $contenu et, en option, $actif.
$actif = $actif ?? '';

// chemin = null : la page n'existe pas encore (entrée grisée)
$menu = [
    ['cle' => 'accueil',        'libelle' => 'Tableau de bord',   'chemin' => '/'],
    ['cle' => 'eleves',         'libelle' => 'Élèves',            'chemin' => '/eleves'],
    ['cle' => 'calendrier',     'libelle' => 'Calendrier',        'chemin' => null],
    ['cle' => 'seances',        'libelle' => 'Séances',           'chemin' => null],
    ['cle' => 'paiements',      'libelle' => 'Paiements',         'chemin' => null],
    ['cle' => 'suivi',          'libelle' => 'Suivi pédagogique', 'chemin' => null],
    ['cle' => 'ressources',     'libelle' => 'Ressources',        'chemin' => null],
    ['cle' => 'disponibilites', 'libelle' => 'Disponibilités',    'chemin' => null],
    ['cle' => 'trajets',        'libelle' => 'Trajets',           'chemin' => null],
    ['cle' => 'assistant',      'libelle' => 'Assistant',         'chemin' => null],
    ['cle' => 'parametres',     'libelle' => 'Paramètres',        'chemin' => null],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · MonTuteur</title>
    <link rel="stylesheet" href="<?= e(url('/assets/css/app.css')) ?>">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <p class="logo">MonTuteur</p>
        <p class="slogan">Organise, accompagne, réussis.</p>
        <nav>
            <ul class="menu">
            <?php foreach ($menu as $item): ?>
                <li>
                <?php if ($item['chemin'] === null): ?>
                    <span class="menu-item menu-item--bientot"><?= e($item['libelle']) ?></span>
                <?php else: ?>
                    <a class="menu-item<?= $item['cle'] === $actif ? ' menu-item--actif' : '' ?>"
                       href="<?= e(url($item['chemin'])) ?>"><?= e($item['libelle']) ?></a>
                <?php endif; ?>
                </li>
            <?php endforeach; ?>
            </ul>
        </nav>
                <?php $utilisateur = Auth::utilisateur(); if ($utilisateur !== null): ?>
        <div class="sidebar-pied">
            <p class="sidebar-user"><?= e($utilisateur['email']) ?></p>
            <form method="post" action="<?= e(url('/logout')) ?>">
                <?= csrf_field() ?>
                <button class="btn btn--petit btn--secondaire" type="submit">Se déconnecter</button>
            </form>
        </div>
        <?php endif; ?>
    </aside>

    <main class="contenu">
        <?php foreach (flash_get() as $message): ?>
            <div class="alerte alerte--<?= e($message['type']) ?>"><?= e($message['texte']) ?></div>
        <?php endforeach; ?>

        <?= $contenu ?>
    </main>
</div>
</body>
</html>