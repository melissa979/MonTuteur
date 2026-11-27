<?php
// app/Controllers/AuthController.php
// Page de connexion et déconnexion.
declare(strict_types=1);

final class AuthController extends Controller
{
    public function formulaire(): void
    {
        if (Auth::utilisateur() !== null) {
            redirect('/');
        }
        $this->render('auth/login', ['identifiant' => '', 'erreur' => null], 'Connexion', 'auth');
    }

    public function connexion(): void
    {
        csrf_verify();

        $identifiant = is_string($_POST['identifiant'] ?? null) ? trim($_POST['identifiant']) : '';
        $motDePasse  = is_string($_POST['mot_de_passe'] ?? null) ? $_POST['mot_de_passe'] : '';

        if ($identifiant === '' || $motDePasse === '') {
            $erreur = 'Renseignez votre identifiant et votre mot de passe.';
        } else {
            $erreur = Auth::connecter($identifiant, $motDePasse);
        }

        if ($erreur !== null) {
            $this->render('auth/login', ['identifiant' => $identifiant, 'erreur' => $erreur], 'Connexion', 'auth');
            return;
        }
        redirect('/');
    }

    public function deconnexion(): void
    {
        csrf_verify();
        Auth::deconnecter();
        flash('succes', 'Vous êtes déconnectée.');
        redirect('/login');
    }
}