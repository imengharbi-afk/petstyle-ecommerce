<?php require 'config.php';
$id = (int)($_GET['id'] ?? 0);
$pr = q('SELECT * FROM produits WHERE idProduit=? AND actif=1', [$id])->fetch();
if (!$pr) { flash('Produit introuvable.'); redirect('index.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // laisser un avis
    exiger_connexion();
    $note = max(1, min(5, (int)$_POST['note']));
    q('INSERT INTO avis (note,commentaire,idUtilisateur,idProduit) VALUES (?,?,?,?)',
      [$note, mb_substr(trim($_POST['commentaire']), 0, 500), user()['id'], $id]);
    flash('Merci pour votre avis.'); redirect("produit.php?id=$id");
}
$avis = q('SELECT a.*, u.nom FROM avis a JOIN utilisateurs u ON u.idUtilisateur=a.idUtilisateur WHERE idProduit=? ORDER BY idAvis DESC', [$id])->fetchAll();
require 'inc/header.php'; ?>
<div class="fiche">
  <img src="<?= e(image($pr)) ?>" alt="<?= e($pr['nom']) ?>">
  <div>
    <h1><?= e($pr['nom']) ?></h1>
    <p><?= e($pr['description']) ?></p>
    <p>Taille : <?= e($pr['taille']) ?> &middot; Couleur : <?= e($pr['couleur']) ?></p>
    <h2><?= dt(prix_final($pr)) ?></h2>
    <?php if ($pr['stock'] > 0): ?>
      <form method="post" action="panier.php"><?= champ_jeton() ?>
        <input type="hidden" name="action" value="ajouter"><input type="hidden" name="id" value="<?= $id ?>">
        <input type="number" name="qte" value="1" min="1" max="<?= $pr['stock'] ?>">
        <button>Ajouter au panier</button>
      </form>
    <?php else: ?><p><b>Rupture de stock</b></p><?php endif ?>
  </div>
</div>
<h2>Avis des clients</h2>
<?php foreach ($avis as $a): ?><p><b><?= e($a['nom']) ?></b> (<?= (int)$a['note'] ?>/5) : <?= e($a['commentaire']) ?></p><?php endforeach ?>
<?php if (user()): ?>
<form method="post" class="colonne"><?= champ_jeton() ?>
  <select name="note"><?php for ($i = 5; $i; $i--) echo "<option>$i</option>" ?></select>
  <textarea name="commentaire" placeholder="Votre commentaire" maxlength="500" required></textarea>
  <button>Publier</button>
</form>
<?php endif; require 'inc/footer.php';
