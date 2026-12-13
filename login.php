<?php require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q('SELECT * FROM utilisateurs WHERE email=?', [strtolower(trim($_POST['email']))])->fetch();
    if ($u && password_verify($_POST['mdp'], $u['motDePasse'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['idUtilisateur'], 'nom' => $u['nom'], 'role' => $u['role']];
        flash('Bienvenue ' . $u['nom']); redirect($u['role'] === 'admin' ? 'admin/index.php' : 'index.php');
    }
    flash('E-mail ou mot de passe incorrect.'); redirect('login.php');
}
require 'inc/header.php'; ?>
<h1>Connexion</h1>
<form method="post" class="colonne"><?= champ_jeton() ?>
  <input type="email" name="email" placeholder="E-mail" required>
  <input type="password" name="mdp" placeholder="Mot de passe" required>
  <button>Se connecter</button>
</form>
<?php require 'inc/footer.php';
