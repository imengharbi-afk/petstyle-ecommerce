<?php require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']); $email = strtolower(trim($_POST['email'])); $mdp = $_POST['mdp'];
    if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($mdp) < 8) {
        flash('Nom, e-mail valide et mot de passe de 8 caracteres minimum.'); redirect('register.php');
    }
    if (q('SELECT 1 FROM utilisateurs WHERE email=?', [$email])->fetchColumn()) {
        flash('Cet e-mail est deja utilise.'); redirect('register.php');
    }
    q('INSERT INTO utilisateurs (nom,email,motDePasse,adresse) VALUES (?,?,?,?)',
      [$nom, $email, password_hash($mdp, PASSWORD_DEFAULT), trim($_POST['adresse'])]);
    notifier($email, 'Bienvenue chez Pet Style', "Bonjour $nom, votre compte est cree.");
    flash('Compte cree, connectez-vous.'); redirect('login.php');
}
require 'inc/header.php'; ?>
<h1>Inscription</h1>
<form method="post" class="colonne"><?= champ_jeton() ?>
  <input name="nom" placeholder="Nom" required>
  <input type="email" name="email" placeholder="E-mail" required>
  <input type="password" name="mdp" placeholder="Mot de passe (8 caracteres min.)" minlength="8" required>
  <input name="adresse" placeholder="Adresse">
  <button>Creer mon compte</button>
</form>
<?php require 'inc/footer.php';
