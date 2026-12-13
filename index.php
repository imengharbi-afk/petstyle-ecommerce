<?php require 'config.php';
// Catalogue avec recherche et filtre
$rech = trim($_GET['q'] ?? '');
$cat  = $_GET['categorie'] ?? '';
$sql  = 'SELECT * FROM produits WHERE actif=1'; $p = [];
if ($rech !== '') { $sql .= ' AND (nom LIKE ? OR description LIKE ?)'; $p[] = "%$rech%"; $p[] = "%$rech%"; }
if ($cat !== '')  { $sql .= ' AND categorie=?'; $p[] = $cat; }
$produits = q($sql . ' ORDER BY idProduit DESC', $p)->fetchAll();
$cats = q('SELECT DISTINCT categorie FROM produits WHERE actif=1')->fetchAll(PDO::FETCH_COLUMN);
require 'inc/header.php'; ?>
<h1>L'elegance au service de vos compagnons</h1>
<form class="filtres">
  <input name="q" placeholder="Rechercher un produit" value="<?= e($rech) ?>">
  <select name="categorie">
    <option value="">Toutes les categories</option>
    <?php foreach ($cats as $c): ?><option <?= $c === $cat ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach ?>
  </select>
  <button>Rechercher</button>
</form>
<div class="grille">
<?php foreach ($produits as $pr): ?>
  <article class="carte">
    <a href="produit.php?id=<?= $pr['idProduit'] ?>"><img src="<?= e(image($pr)) ?>" alt="<?= e($pr['nom']) ?>"></a>
    <h3><?= e($pr['nom']) ?></h3>
    <p><?php if ($pr['promo']): ?><span class="barre"><?= dt($pr['prix']) ?></span><?php endif ?><b><?= dt(prix_final($pr)) ?></b></p>
    <a class="btn" href="produit.php?id=<?= $pr['idProduit'] ?>">Voir</a>
  </article>
<?php endforeach ?>
</div>
<?php if (!$produits) echo '<p>Aucun produit trouve.</p>'; require 'inc/footer.php';
