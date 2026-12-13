<?php require '../config.php';
exiger_admin();
// Tableau de bord des ventes (hors commandes annulees)
$ca   = q("SELECT COALESCE(SUM(total),0) FROM commandes WHERE statut<>'Annulee'")->fetchColumn();
$nbc  = q('SELECT COUNT(*) FROM commandes')->fetchColumn();
$nbu  = q("SELECT COUNT(*) FROM utilisateurs WHERE role='client'")->fetchColumn();
$top  = q("SELECT p.nom, SUM(l.quantite) AS vendus, SUM(l.quantite*l.prixUnitaire) AS montant
           FROM lignecommande l JOIN produits p ON p.idProduit=l.idProduit JOIN commandes c ON c.idCommande=l.idCommande
           WHERE c.statut<>'Annulee' GROUP BY p.idProduit, p.nom ORDER BY vendus DESC LIMIT 5")->fetchAll();
$bas  = q('SELECT nom, stock FROM produits WHERE actif=1 AND stock<=5 ORDER BY stock')->fetchAll();
require '../inc/header.php'; require 'menu.php'; ?>
<h1>Tableau de bord</h1>
<div class="stats">
  <div class="carte">Chiffre d'affaires<b><?= dt($ca) ?></b></div>
  <div class="carte">Commandes<b><?= $nbc ?></b></div>
  <div class="carte">Clients<b><?= $nbu ?></b></div>
</div>
<h2>Meilleures ventes</h2>
<div class="table"><table><tr><th>Produit</th><th>Quantite</th><th>Montant</th></tr>
<?php foreach ($top as $t): ?><tr><td><?= e($t['nom']) ?></td><td><?= $t['vendus'] ?></td><td><?= dt($t['montant']) ?></td></tr><?php endforeach ?>
</table></div>
<h2>Stocks faibles</h2>
<ul><?php foreach ($bas as $b): ?><li><?= e($b['nom']) ?> : <?= $b['stock'] ?></li><?php endforeach ?></ul>
<?php if (!$bas) echo '<p>Aucun.</p>'; require '../inc/footer.php';
