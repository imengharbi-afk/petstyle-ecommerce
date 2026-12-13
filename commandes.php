<?php require 'config.php';
exiger_connexion();
$cmds = q('SELECT c.*, l.statut AS livraison, l.dateLivraison FROM commandes c LEFT JOIN livraison l ON l.idCommande=c.idCommande
           WHERE c.idUtilisateur=? ORDER BY c.idCommande DESC', [user()['id']])->fetchAll();
require 'inc/header.php'; ?>
<h1>Suivi de mes commandes</h1>
<?php if (!$cmds): ?><p>Aucune commande.</p><?php endif ?>
<?php foreach ($cmds as $c):
  $lignes = q('SELECT l.*, p.nom FROM lignecommande l JOIN produits p ON p.idProduit=l.idProduit WHERE idCommande=?', [$c['idCommande']])->fetchAll(); ?>
<div class="carte">
  <h3>Commande #<?= $c['idCommande'] ?> du <?= e($c['dateCommande']) ?></h3>
  <p>Statut : <b><?= e($c['statut']) ?></b> &middot; Livraison : <?= e($c['livraison']) ?> <?= e($c['dateLivraison']) ?></p>
  <ul><?php foreach ($lignes as $l): ?><li><?= (int)$l['quantite'] ?> x <?= e($l['nom']) ?> (<?= dt($l['prixUnitaire']) ?>)</li><?php endforeach ?></ul>
  <p>Total : <?= dt($c['total']) ?></p>
</div><br>
<?php endforeach; require 'inc/footer.php';
