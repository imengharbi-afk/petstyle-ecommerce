-- Pet Style : base de donnees (importer dans phpMyAdmin)
CREATE DATABASE IF NOT EXISTS db_boutique CHARACTER SET utf8mb4;
USE db_boutique;

CREATE TABLE utilisateurs (
  idUtilisateur INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  motDePasse VARCHAR(255) NOT NULL,
  adresse VARCHAR(255),
  role VARCHAR(20) NOT NULL DEFAULT 'client'
);
CREATE TABLE produits (
  idProduit INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(150) NOT NULL,
  description VARCHAR(500),
  categorie VARCHAR(50) NOT NULL,
  prix DECIMAL(10,3) NOT NULL,
  promo INT NOT NULL DEFAULT 0,
  stock INT NOT NULL,
  taille VARCHAR(50),
  couleur VARCHAR(50),
  imageURL VARCHAR(255),
  actif INT NOT NULL DEFAULT 1
);
CREATE TABLE commandes (
  idCommande INT AUTO_INCREMENT PRIMARY KEY,
  dateCommande DATE NOT NULL,
  statut VARCHAR(50) NOT NULL,
  total DECIMAL(10,3) NOT NULL,
  idUtilisateur INT NOT NULL,
  FOREIGN KEY (idUtilisateur) REFERENCES utilisateurs(idUtilisateur)
);
CREATE TABLE lignecommande (
  idLigne INT AUTO_INCREMENT PRIMARY KEY,
  quantite INT NOT NULL,
  prixUnitaire DECIMAL(10,3) NOT NULL,
  idCommande INT NOT NULL,
  idProduit INT NOT NULL,
  FOREIGN KEY (idCommande) REFERENCES commandes(idCommande) ON DELETE CASCADE,
  FOREIGN KEY (idProduit) REFERENCES produits(idProduit)
);
CREATE TABLE paiement (
  idPaiement INT AUTO_INCREMENT PRIMARY KEY,
  datePaiement DATE NOT NULL,
  montant DECIMAL(10,3) NOT NULL,
  methode VARCHAR(50) NOT NULL,
  idCommande INT NOT NULL,
  FOREIGN KEY (idCommande) REFERENCES commandes(idCommande) ON DELETE CASCADE
);
CREATE TABLE livraison (
  idLivraison INT AUTO_INCREMENT PRIMARY KEY,
  adresseLivraison VARCHAR(255) NOT NULL,
  statut VARCHAR(50) NOT NULL,
  dateLivraison DATE,
  idCommande INT NOT NULL,
  FOREIGN KEY (idCommande) REFERENCES commandes(idCommande) ON DELETE CASCADE
);
CREATE TABLE avis (
  idAvis INT AUTO_INCREMENT PRIMARY KEY,
  note INT NOT NULL,
  commentaire VARCHAR(500),
  idUtilisateur INT NOT NULL,
  idProduit INT NOT NULL,
  FOREIGN KEY (idUtilisateur) REFERENCES utilisateurs(idUtilisateur) ON DELETE CASCADE,
  FOREIGN KEY (idProduit) REFERENCES produits(idProduit) ON DELETE CASCADE
);

INSERT INTO utilisateurs (nom,email,motDePasse,adresse,role) VALUES
('Admin','admin@petstyle.tn','$2y$10$vVEg0pfZ/Qwvgyq6xQrBVu8n/B4dB8Z8A0XPm2AsiZ8nzm2GaewqS','Sousse','admin');
INSERT INTO produits (nom,description,categorie,prix,promo,stock,taille,couleur,imageURL) VALUES
('Pull en laine beige','Pull doux et chaud pour chien.','Vetements',65,0,25,'M','Beige',''),
('Manteau a carreaux','Manteau d''hiver avec boutons.','Vetements',85,10,18,'L','Marron',''),
('Harnais doux avec laisse','Harnais confortable et reglable.','Accessoires',55,0,30,'S','Creme',''),
('Collier en cuir','Collier resistant avec boucle metal.','Accessoires',40,0,40,'M','Marron',''),
('Noeud papillon beige','Accessoire elegant pour les sorties.','Accessoires',20,0,50,'S','Beige','');
