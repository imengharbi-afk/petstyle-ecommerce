# Pet Style - Plateforme e-commerce (PHP / MySQL)

Boutique en ligne de vetements et accessoires pour chiens.
Projet academique, **version redeveloppee** a partir du cahier des charges (le code initial n'a pas ete conserve).

## Fonctionnalites
- Inscription et connexion (mots de passe hashes), roles client / admin
- Catalogue, recherche et filtre par categorie, avis clients
- Panier, commande, suivi des commandes et des livraisons
- Administration : produits (CRUD), stocks, promotions, commandes, utilisateurs, statistiques
- Paiement : simulation (aucune donnee bancaire) ou a la livraison
- Notifications e-mail (tracees dans `emails.log` sans serveur mail)

## Installation (XAMPP)
1. Copier le dossier `petstyle` dans `C:\xampp\htdocs`.
2. Demarrer Apache et MySQL.
3. Ouvrir http://localhost/phpmyadmin, onglet **Importer**, choisir `petstyle.sql`.
4. Ouvrir http://localhost/petstyle

Compte admin de demonstration (local) : `admin@petstyle.tn` / `Admin123!`

## Manuel
**Client :** s'inscrire, chercher un produit, l'ajouter au panier, confirmer la commande, suivre son statut dans "Mes commandes".

**Admin :** se connecter, menu "Administration" : gerer les produits et stocks, changer le statut des commandes, gerer les roles.
