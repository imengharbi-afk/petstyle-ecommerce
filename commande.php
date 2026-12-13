<?php require 'config.php';
exiger_connexion();
$panier = $_SESSION['panier'] ?? [];
if (!$panier) redirect('panier.php');
$u = q('SELECT * FROM utilisateurs WHERE idUtilisateur=?', [user()['id']])->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adresse = trim($_POST['adresse']);
    $methode = $_POST['methode'] === 'carte' ? 'Carte (simulation)' : 'A la livraison';
    if ($adresse === '') { flash('Adresse obligatoire.'); redirect('commande.php'); }
    try {
        $pdo->beginTransaction();           // tout ou rien
        q('INSERT INTO commandes (dateCommande,statut,total,idUtilisateur) VALUES (?,?,0,?)',
          [date('Y-m-d'), 'En attente', $u['idUtilisateur']]);
        $idc = $pdo->lastInsertId(); $total = 0;
        foreach ($panier as $idp => $qte) {
            $pr = q('SELECT * FROM produits WHERE idProduit=? AND actif=1', [$idp])->fetch();
            // diminue le stock seulement s'il est suffisant
            $ok = q('UPDATE produits SET stock=stock-? WHERE idProduit=? AND stock>=? AND actif=1', [$qte, $idp, $qte]);
            if (!$pr || !$ok->rowCount()) throw new RuntimeException('Stock insuffisant pour un produit du panier.');
            $pu = prix_final($pr); $total += $pu * $qte;
            q('INSERT INTO lignecommande (quantite,prixUnitaire,idCommande,idProduit) VALUES (?,?,?,?)', [$qte, $pu, $idc, $idp]);
        }
        q('UPDATE commandes SET total=? WHERE idCommande=?', [$total, $idc]);
        if ($methode === 'Carte (simulation)')   // aucune donnee bancaire n'est demandee
            q('INSERT INTO paiement (datePaiement,montant,methode,idCommande) VALUES (?,?,?,?)', [date('Y-m-d'), $total, $methode, $idc]);
        q('INSERT INTO livraison (adresseLivraison,statut,idCommande) VALUES (?,?,?)', [$adresse, 'En preparation', $idc]);
        $pdo->commit();
    } catch (RuntimeException $ex) {
        $pdo->rollBack(); flash($ex->getMessage()); redirect('panier.php');
    }
    unset($_SESSION['panier']);
    notifier($u['email'], "Commande #$idc confirmee", 'Total : ' . dt($total) . " - $methode");
    flash("Commande #$idc enregistree."); redirect('commandes.php');
}
require 'inc/header.php'; ?>
<h1>Validation de la commande</h1>
<form method="post" class="colonne"><?= champ_jeton() ?>
  <label>Adresse de livraison</label><input name="adresse" value="<?= e($u['adresse']) ?>" required>
  <label>Paiement</label>
  <select name="methode"><option value="livraison">A la livraison</option><option value="carte">Carte bancaire (simulation)</option></select>
  <button>Confirmer</button>
</form>
<?php require 'inc/footer.php';
