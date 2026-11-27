<?php
// app/Views/eleves/index.php
// Liste des élèves. Reçoit $lignes, $total, $filtres, $niveaux, $page, $pages.

$lien = fn(array $surcharge): string => url('/eleves') . '?'
      . http_build_query(array_merge($filtres, ['page' => $page], $surcharge));

$lienTri = function (string $cle) use ($filtres, $lien): string {
    $sens = ($filtres['tri'] === $cle && $filtres['sens'] === 'asc') ? 'desc' : 'asc';
    return $lien(['tri' => $cle, 'sens' => $sens, 'page' => 1]);
};
$fleche = fn(string $cle): string =>
    $filtres['tri'] === $cle ? ($filtres['sens'] === 'asc' ? ' ▲' : ' ▼') : '';

$libellesStatut = ['actif' => 'Actif', 'en_pause' => 'En pause', 'archive' => 'Archivé'];
?>
<h1>Élèves</h1>

<form class="carte filtres" method="get" action="<?= e(url('/eleves')) ?>">
    <input type="search" name="q" value="<?= e($filtres['q']) ?>" placeholder="Rechercher un prénom ou un nom">

    <select name="niveau">
        <option value="0">Tous les niveaux</option>
        <?php foreach ($niveaux as $n): ?>
            <option value="<?= (int) $n['id_niveau'] ?>" <?= $filtres['niveau'] === (int) $n['id_niveau'] ? 'selected' : '' ?>>
                <?= e($n['libelle']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="statut">
        <option value="">Actifs et en pause</option>
        <option value="actif"    <?= $filtres['statut'] === 'actif' ? 'selected' : '' ?>>Actifs</option>
        <option value="en_pause" <?= $filtres['statut'] === 'en_pause' ? 'selected' : '' ?>>En pause</option>
        <option value="archive"  <?= $filtres['statut'] === 'archive' ? 'selected' : '' ?>>Archivés</option>
    </select>

    <input type="hidden" name="tri" value="<?= e($filtres['tri']) ?>">
    <input type="hidden" name="sens" value="<?= e($filtres['sens']) ?>">

    <button class="btn" type="submit">Filtrer</button>
    <a class="btn btn--secondaire" href="<?= e(url('/eleves')) ?>">Réinitialiser</a>
</form>

<div class="carte">
    <p class="resume"><?= (int) $total ?> élève(s) trouvé(s)</p>

    <?php if ($lignes === []): ?>
        <p>Aucun élève ne correspond à ces critères.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th><a href="<?= e($lienTri('nom')) ?>">Nom<?= $fleche('nom') ?></a></th>
                    <th><a href="<?= e($lienTri('niveau')) ?>">Niveau<?= $fleche('niveau') ?></a></th>
                    <th>Matières</th>
                    <th>Responsable</th>
                    <th><a href="<?= e($lienTri('tarif')) ?>">Tarif<?= $fleche('tarif') ?></a></th>
                    <th><a href="<?= e($lienTri('statut')) ?>">Statut<?= $fleche('statut') ?></a></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($lignes as $l): ?>
                <tr>
                    <td><?= e($l['prenom'] . ' ' . $l['nom']) ?></td>
                    <td><?= e($l['niveau']) ?></td>
                    <td><?= e($l['matieres'] ?? '') ?></td>
                    <td><?= e($l['responsable'] ?? '') ?></td>
                    <td><?= e(number_format((float) $l['tarif_horaire'], 2, ',', ' ')) ?> €/h</td>
                    <td><span class="badge badge--<?= e($l['statut']) ?>"><?= e($libellesStatut[$l['statut']] ?? $l['statut']) ?></span></td>
                    <td>
                    <?php if ($l['statut'] === 'archive'): ?>
                        <form class="form-inline" method="post" action="<?= e(url('/eleves/restaurer')) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $l['id_eleve'] ?>">
                            <button class="btn btn--petit" type="submit">Restaurer</button>
                        </form>
                    <?php else: ?>
                        <form class="form-inline" method="post" action="<?= e(url('/eleves/archiver')) ?>"
                              onsubmit="return confirm('Archiver cet élève ? Son historique sera conservé.');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $l['id_eleve'] ?>">
                            <button class="btn btn--petit btn--secondaire" type="submit">Archiver</button>
                        </form>
                    <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
    <nav class="pagination" aria-label="Pagination">
        <?php if ($page > 1): ?>
            <a href="<?= e($lien(['page' => $page - 1])) ?>">‹ Précédent</a>
        <?php endif; ?>
        <?php for ($p = 1; $p <= $pages; $p++): ?>
            <a href="<?= e($lien(['page' => $p])) ?>" class="<?= $p === $page ? 'actif' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
        <?php if ($page < $pages): ?>
            <a href="<?= e($lien(['page' => $page + 1])) ?>">Suivant ›</a>
        <?php endif; ?>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
</div>