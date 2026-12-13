<?php require 'config.php';
$panier = $_SESSION['panier'] ?? [];          // [idProduit => quantite]
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id  = (int)$_POST['id'];
    $qte = (int)($_POST['qte'] ?? 0);
    $stock = (int)q('SELECT stock FROM produits WHERE idProduit=? AND actif=1', [$id])->fetchColumn();
    if ($_POST['action'] === 'ajouter') $qte = ($panier[$id] ?? 0) + max(1, $qte);
    if ($_POST['action'] === 'retirer') $qte = 0;
    $qte = min($qte, $stock);
    if ($qte > 0) $panier[$id] = $qte; else unset($panier[$id]);
    $_SESSION['panier'] = $panier; redirect('panier.php');
}
$lignes = []; $total = 0;
foreach ($panier as $id => $qte) {
    $pr = q('SELECT * FROM produits WHERE idProduit=? AND actif=1', [$id])->fetch();
    if (!$pr) continue;
    $pr['qte'] = $qte; $total += prix_final($pr) * $qte; $lignes[] = $pr;
}
require 'inc/header.php'; ?>
<h1>Panier d'achat</h1>
<?php if (!$lignes): ?><p>Votre panier est vide.</p><?php else: ?>
<div class="table"><table>
<tr><th>Produit</th><th>Prix</th><th>Quantite</th><th>Sous-total</th><th></th></tr>
<?php foreach ($lignes as $l): ?>
<tr><td><?= e($l['nom']) ?></td><td><?= dt(prix_final($l)) ?></td>
<td><form method="post"><?= champ_jeton() ?><input type="hidden" name="id" value="<?= $l['idProduit'] ?>"><input type="hidden" name="action" value="modifier">
<input type="number" name="qte" value="<?= $l['qte'] ?>" min="1" max="<?= $l['stock'] ?>"> <button>OK</button></form></td>
<td><?= dt(prix_final($l) * $l['qte']) ?></td>
<td><form method="post"><?= champ_jeton() ?><input type="hidden" name="id" value="<?= $l['idProduit'] ?>"><input type="hidden" name="action" value="retirer"><button class="danger">Retirer</button></form></td></tr>
<?php endforeach ?>
</table></div>
<h2>Total : <?= dt($total) ?></h2>
<a class="btn" href="commande.php">Passer la commande</a>
<?php endif; require 'inc/footer.php';
