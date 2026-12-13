<?php require 'config.php';
exiger_connexion();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    q('UPDATE utilisateurs SET nom=?, adresse=? WHERE idUtilisateur=?', [trim($_POST['nom']), trim($_POST['adresse']), user()['id']]);
    if (strlen($_POST['mdp']) >= 8)
        q('UPDATE utilisateurs SET motDePasse=? WHERE idUtilisateur=?', [password_hash($_POST['mdp'], PASSWORD_DEFAULT), user()['id']]);
    flash('Profil mis a jour.'); redirect('profil.php');
}
$u = q('SELECT * FROM utilisateurs WHERE idUtilisateur=?', [user()['id']])->fetch();
require 'inc/header.php'; ?>
<h1>Mon profil</h1>
<form method="post" class="colonne"><?= champ_jeton() ?>
  <input name="nom" value="<?= e($u['nom']) ?>" required>
  <input value="<?= e($u['email']) ?>" disabled>
  <input name="adresse" value="<?= e($u['adresse']) ?>" placeholder="Adresse">
  <input type="password" name="mdp" placeholder="Nouveau mot de passe (facultatif, 8 min.)">
  <button>Enregistrer</button>
</form>
<?php require 'inc/footer.php';
