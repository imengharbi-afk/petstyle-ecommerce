<?php require '../config.php';
exiger_admin();
$statuts = ['En attente', 'Confirmee', 'Expediee', 'Livree', 'Annulee'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['statut'], $statuts, true)) {
    $id = (int)$_POST['id']; $s = $_POST['statut'];
    $c = q('SELECT c.*, u.email FROM commandes c JOIN utilisateurs u ON u.idUtilisateur=c.idUtilisateur WHERE idCommande=?', [$id])->fetch();
    if ($c && $c['statut'] !== 'Annulee' && $c['statut'] !== $s) {
        q('UPDATE commandes SET statut=? WHERE idCommande=?', [$s, $id]);
        $liv = ['Expediee' => 'En cours', 'Livree' => 'Livree', 'Annulee' => 'Annulee'][$s] ?? 'En preparation';
        q('UPDATE livraison SET statut=?, dateLivraison=? WHERE idCommande=?', [$liv, $s === 'Livree' ? date('Y-m-d') : null, $id]);
        if ($s === 'Annulee')                       // remise en stock
            foreach (q('SELECT * FROM lignecommande WHERE idCommande=?', [$id])->fetchAll() as $l)
                q('UPDATE produits SET stock=stock+? WHERE idProduit=?', [$l['quantite'], $l['idProduit']]);
        if ($s === 'Livree' && !q('SELECT 1 FROM paiement WHERE idCommande=?', [$id])->fetchColumn())
            q('INSERT INTO paiement (datePaiement,montant,methode,idCommande) VALUES (?,?,?,?)', [date('Y-m-d'), $c['total'], 'A la livraison', $id]);
        notifier($c['email'], "Commande #$id", "Nouveau statut : $s");
        flash('Statut mis a jour.');
    }
    redirect('admin/commandes.php');
}
$cmds = q('SELECT c.*, u.nom, l.adresseLivraison, p.methode FROM commandes c JOIN utilisateurs u ON u.idUtilisateur=c.idUtilisateur
           LEFT JOIN livraison l ON l.idCommande=c.idCommande LEFT JOIN paiement p ON p.idCommande=c.idCommande ORDER BY c.idCommande DESC')->fetchAll();
require '../inc/header.php'; require 'menu.php'; ?>
<h1>Commandes et livraisons</h1>
<div class="table"><table><tr><th>#</th><th>Client</th><th>Adresse</th><th>Total</th><th>Paiement</th><th>Statut</th></tr>
<?php foreach ($cmds as $c): ?>
<tr><td><?= $c['idCommande'] ?></td><td><?= e($c['nom']) ?></td><td><?= e($c['adresseLivraison']) ?></td><td><?= dt($c['total']) ?></td>
<td><?= e($c['methode'] ?? 'Non paye') ?></td>
<td><form method="post"><?= champ_jeton() ?><input type="hidden" name="id" value="<?= $c['idCommande'] ?>">
<select name="statut"><?php foreach ($statuts as $s): ?><option <?= $s === $c['statut'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select>
<button>OK</button></form></td></tr>
<?php endforeach ?></table></div>
<?php require '../inc/footer.php';
