<?php
// app/Views/accueil.php
// Vue : affiche seulement. Reçoit $eleves du contrôleur.
?>
<h1>Tableau de bord</h1>

<div class="grille-indicateurs">
    <div class="carte indicateur">
        <div class="valeur"><?= count($eleves) ?></div>
        <div class="legende">Élèves actifs</div>
    </div>
</div>

<div class="carte">
    <h2>Mes élèves</h2>
    <ul class="liste-simple">
    <?php foreach ($eleves as $eleve): ?>
        <li><?= e($eleve['prenom'] . ' ' . $eleve['nom']) ?> · <?= e($eleve['niveau']) ?></li>
    <?php endforeach; ?>
    </ul>
</div>