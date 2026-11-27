<?php
// tools/creer_admin.php
// Crée le compte administratrice (ou réinitialise son mot de passe).
// À lancer UNIQUEMENT en ligne de commande : jamais accessible depuis le navigateur.
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit('Script réservé à la ligne de commande.');
}

$config = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
$pdo = Database::connection($config);

function lire(string $question): string
{
    echo $question;
    return trim((string) fgets(STDIN));
}

$email = lire('E-mail de connexion : ');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("E-mail invalide.\n");
}

$motDePasse = lire('Mot de passe (12 caractères minimum) : ');
if (mb_strlen($motDePasse) < 12) {
    exit("Mot de passe trop court.\n");
}
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'SELECT u.id_utilisateur, r.code FROM utilisateur u
     JOIN `role` r ON r.id_role = u.id_role WHERE u.email = :e'
);
$stmt->execute([':e' => $email]);
$existant = $stmt->fetch();

if ($existant) {
    if ($existant['code'] !== 'admin') {
        exit("Cet e-mail appartient à un compte non administrateur.\n");
    }
    $maj = $pdo->prepare('UPDATE utilisateur SET mot_de_passe_hash = :h, actif = 1 WHERE id_utilisateur = :id');
    $maj->execute([':h' => $hash, ':id' => $existant['id_utilisateur']]);
    exit("Mot de passe réinitialisé.\n");
}

$nb = (int) $pdo->query(
    "SELECT COUNT(*) FROM utilisateur u JOIN `role` r ON r.id_role = u.id_role WHERE r.code = 'admin'"
)->fetchColumn();
if ($nb > 0) {
    exit("Un compte administratrice existe déjà avec un autre e-mail.\n");
}

$idRole = (int) $pdo->query("SELECT id_role FROM `role` WHERE code = 'admin'")->fetchColumn();
$ins = $pdo->prepare(
    'INSERT INTO utilisateur (id_role, email, mot_de_passe_hash, mdp_provisoire, actif)
     VALUES (:r, :e, :h, 0, 1)'
);
$ins->execute([':r' => $idRole, ':e' => $email, ':h' => $hash]);

echo "Compte administratrice créé.\n";