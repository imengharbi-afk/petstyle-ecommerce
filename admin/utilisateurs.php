<?php require '../config.php';
exiger_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    if ($id !== (int)user()['id']) {   // un admin ne peut pas retirer son propre role
        q('UPDATE utilisateurs SET role=? WHERE idUtilisateur=?', [$_POST['role'] === 'admin' ? 'admin' : 'client', $id]);
        flash('Role mis a jour.');
    }
    redirect('admin/utilisateurs.php');
}
$liste = q('SELECT idUtilisateur,nom,email,role FROM utilisateurs ORDER BY idUtilisateur')->fetchAll();
require '../inc/header.php'; require 'menu.php'; ?>
<h1>Utilisateurs et roles</h1>
<div class="table"><table><tr><th>Nom</th><th>E-mail</th><th>Role</th></tr>
<?php foreach ($liste as $u): ?>
<tr><td><?= e($u['nom']) ?></td><td><?= e($u['email']) ?></td>
<td><form method="post"><?= champ_jeton() ?><input type="hidden" name="id" value="<?= $u['idUtilisateur'] ?>">
<select name="role"><option>client</option><option <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option></select> <button>OK</button></form></td></tr>
<?php endforeach ?></table></div>
<?php require '../inc/footer.php';
