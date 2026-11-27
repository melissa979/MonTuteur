<?php
// app/Views/auth/login.php
// Reçoit $identifiant et $erreur.
?>
<h1>Connexion</h1>

<?php if ($erreur !== null): ?>
    <div class="alerte alerte--erreur" role="alert"><?= e($erreur) ?></div>
<?php endif; ?>

<form method="post" action="<?= e(url('/login')) ?>">
    <?= csrf_field() ?>

    <div class="champ">
        <label for="identifiant">E-mail ou identifiant</label>
        <input id="identifiant" name="identifiant" type="text" value="<?= e($identifiant) ?>"
               required autofocus autocomplete="username">
    </div>

    <div class="champ">
        <label for="mot_de_passe">Mot de passe</label>
        <div class="mdp-wrap">
            <input id="mot_de_passe" name="mot_de_passe" type="password" required autocomplete="current-password">
            <button type="button" class="mdp-bascule" id="mdp-bascule"
                    aria-label="Afficher ou masquer le mot de passe">Afficher</button>
        </div>
    </div>

    <button class="btn btn--plein" type="submit">Se connecter</button>
</form>