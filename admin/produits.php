<?php require '../config.php';
exiger_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if (isset($_POST['supprimer'])) {           // suppression logique : l'historique reste intact
        q('UPDATE produits SET actif=0 WHERE idProduit=?', [$id]);
        flash('Produit supprime.'); redirect('admin/produits.php');
    }
    $d = [trim($_POST['nom']), trim($_POST['description']), trim($_POST['categorie']), max(0, (float)$_POST['prix']),
          max(0, min(90, (int)$_POST['promo'])), max(0, (int)$_POST['stock']), trim($_POST['taille']), trim($_POST['couleur'])];
    if ($id) q('UPDATE produits SET nom=?,description=?,categorie=?,prix=?,promo=?,stock=?,taille=?,couleur=? WHERE idProduit=?', [...$d, $id]);
    else { q('INSERT INTO produits (nom,description,categorie,prix,promo,stock,taille,couleur) VALUES (?,?,?,?,?,?,?,?)', $d); $id = $pdo->lastInsertId(); }
    // Image : seuls les vrais fichiers JPG/PNG/WEBP sont acceptes
    if (!empty($_FILES['image']['tmp_name'])) {
        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        $info = getimagesize($_FILES['image']['tmp_name']);
        if ($info && isset($types[$info[2]])) {
            $nom = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
            if (move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../' . $nom))
                q('UPDATE produits SET imageURL=? WHERE idProduit=?', [$nom, $id]);
        }
    }
    flash('Produit enregistre.'); redirect('admin/produits.php');
}
$edit = q('SELECT * FROM produits WHERE idProduit=?', [(int)($_GET['id'] ?? 0)])->fetch() ?: [];
$liste = q('SELECT * FROM produits WHERE actif=1 ORDER BY idProduit DESC')->fetchAll();
require '../inc/header.php'; require 'menu.php';
$v = fn($k, $d = '') => e($edit[$k] ?? $d); ?>
<h1><?= $edit ? 'Modifier' : 'Ajouter' ?> un produit</h1>
<form method="post" enctype="multipart/form-data" class="colonne"><?= champ_jeton() ?>
  <input type="hidden" name="id" value="<?= $v('idProduit', 0) ?>">
  <input name="nom" placeholder="Nom" value="<?= $v('nom') ?>" required>
  <textarea name="description" placeholder="Description" maxlength="500"><?= $v('description') ?></textarea>
  <input name="categorie" placeholder="Categorie" value="<?= $v('categorie') ?>" required>
  <label>Prix (DT)</label><input type="number" step="0.001" min="0" name="prix" value="<?= $v('prix') ?>" required>
  <label>Promotion (%)</label><input type="number" min="0" max="90" name="promo" value="<?= $v('promo', 0) ?>">
  <label>Stock</label><input type="number" min="0" name="stock" value="<?= $v('stock', 0) ?>" required>
  <input name="taille" placeholder="Taille" value="<?= $v('taille') ?>">
  <input name="couleur" placeholder="Couleur" value="<?= $v('couleur') ?>">
  <label>Image</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp">
  <button>Enregistrer</button>
</form>
<h2>Catalogue</h2>
<div class="table"><table><tr><th>Nom</th><th>Prix</th><th>Stock</th><th>Actions</th></tr>
<?php foreach ($liste as $p): ?>
<tr><td><?= e($p['nom']) ?></td><td><?= dt($p['prix']) ?></td><td><?= $p['stock'] ?></td>
<td><a class="btn" href="?id=<?= $p['idProduit'] ?>">Modifier</a>
<form method="post" style="display:inline"><?= champ_jeton() ?><input type="hidden" name="id" value="<?= $p['idProduit'] ?>">
<button class="danger" name="supprimer" value="1" data-confirm="Supprimer ce produit ?">Supprimer</button></form></td></tr>
<?php endforeach ?></table></div>
<?php require '../inc/footer.php';
