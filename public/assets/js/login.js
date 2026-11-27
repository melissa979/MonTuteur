// Affiche ou masque le mot de passe sur la page de connexion.
document.addEventListener('DOMContentLoaded', function () {
  var champ = document.getElementById('mot_de_passe');
  var bouton = document.getElementById('mdp-bascule');
  if (!champ || !bouton) return;

  bouton.addEventListener('click', function () {
    var visible = champ.type === 'text';
    champ.type = visible ? 'password' : 'text';
    bouton.textContent = visible ? 'Afficher' : 'Masquer';
  });
});