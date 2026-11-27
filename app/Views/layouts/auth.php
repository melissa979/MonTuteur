<?php
// app/Views/layouts/auth.php
// Mise en page sans menu, pour la page de connexion. Reçoit $titre et $contenu.
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · MonTuteur</title>
    <link rel="stylesheet" href="<?= e(url('/assets/css/app.css')) ?>">
</head>
<body class="login-page">
    <div class="login-carte">
        <p class="logo">MonTuteur</p>
        <p class="slogan">Organise, accompagne, réussis.</p>

        <?php foreach (flash_get() as $message): ?>
            <div class="alerte alerte--<?= e($message['type']) ?>"><?= e($message['texte']) ?></div>
        <?php endforeach; ?>

        <?= $contenu ?>
    </div>
    <script src="<?= e(url('/assets/js/login.js')) ?>"></script>
</body>
</html>