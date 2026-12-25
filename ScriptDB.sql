CREATE DATABASE IF NOT EXISTS YouShop;
USE YouShop;
ALTER DATABASE YouShop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS tags(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS produits(
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(100) NOT NULL UNIQUE,
    nom VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    quantite INT NOT NULL CHECK (quantite >= 0),
    prix DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
    id_categorie INT NOT NULL,
    FOREIGN KEY (id_categorie) REFERENCES categories(id)
    
);

CREATE TABLE if NOT EXISTS produit_tag(
    id_produit INT NOT NULL,
    id_tag INT NOT NULL,
    PRIMARY KEY(id_produit,id_tag),
    FOREIGN KEY (id_produit) REFERENCES produits(id),
    FOREIGN KEY (id_tag) REFERENCES tags(id)
);


INSERT IGNORE INTO categories(nom, description) 
VALUES
  ("Informatique", "Ordinateurs et composants" ),
  ("Périphériques", "Claviers, souris, écrans et imprimantes" ),
  ("Réseau", "Matériel de connexion et câblage" ),
  ("Stockage", "Disques, clés USB et cartes mémoire" ),
  ("Accessoires", "Sacs, supports et alimentation" );

INSERT IGNORE INTO tags(nom)
VALUES
  ("Nouveau" ),
  ("Promo" ),
  ("Populaire" ),
  ("Sans fil" ),
  ("Gaming" ),
  ("Bureautique" );

INSERT IGNORE INTO produits(reference, nom, description, quantite, prix, id_categorie)
VALUES
  ( "INF-001", "PC portable 15", "Core i5, 8 Go RAM, SSD 512 Go", 12, 6500, 1),
  ( "INF-002", "PC de bureau", "Core i7, 16 Go RAM", 5, 8200, 1),
  ( "INF-003", "Barrette RAM 8 Go", "DDR4 3200 MHz", 30, 280, 1),
  ( "INF-004", "Carte graphique", "8 Go GDDR6", 4, 3900, 1),
  ( "PER-001", "Souris sans fil", "Souris optique 1600 DPI", 45, 120, 2),
  ( "PER-002", "Clavier mécanique", "Rétroéclairé, disposition AZERTY", 18, 450, 2),
  ( "PER-003", "Écran 24", "Full HD IPS", 9, 1300, 2),
  ( "PER-004", "Imprimante laser", "Monochrome avec Wi-Fi", 6, 1750, 2),
  ( "RES-001", "Routeur Wi-Fi 6", "Double bande", 14, 700, 3),
  ( "RES-002", "Switch 8 ports", "Gigabit Ethernet", 11, 250, 3),
  ( "RES-003", "Câble RJ45 5 m", "Catégorie 6", 80, 40, 3),
  ( "RES-004", "Répéteur Wi-Fi", "Extension de couverture", 0, 220, 3),
  ( "STO-001", "SSD 1 To", "NVMe M.2", 22, 850, 4),
  ( "STO-002", "Disque externe 2 To", "USB 3.0", 16, 750, 4),
  ( "STO-003", "Clé USB 64 Go", "USB 3.2", 60, 70, 4),
  ( "STO-004", "Carte microSD 128 Go", "Classe 10", 35, 130, 4),
  ( "ACC-001", "Sac pour portable", "Compatible 15,6 pouces", 25, 190, 5),
  ( "ACC-002", "Support ventilé", "Refroidissement pour portable", 13, 160, 5),
  ( "ACC-003", "Onduleur 850 VA", "Protection contre les coupures", 3, 900, 5),
  ( "ACC-004", "Casque Bluetooth", "Avec micro intégré", 20, 350, 5);

INSERT IGNORE INTO produit_tag(id_produit, id_tag)
VALUES
    (1,3), (1,6), (2,6), (3,3), (4,1), (4,5), (5,3), (5,4), 
    (6,5), (7,6), (8,4), (8,6), (9,1), (9,4), (10,6), (11,2), 
    (12,4), (13,3), (14,2), (15,2), (15,3), (16,1), (17,6), 
    (18,5), (19,6), (20,1), (20,4);



SELECT produits.*, categories.nom AS categorie, GROUP_CONCAT(tags.nom SEPARATOR ', ') AS tags 
FROM produits
JOIN categories ON produits.id_categorie = categories.id
JOIN produit_tag ON produits.id = produit_tag.id_produit
JOIN tags ON tags.id = produit_tag.id_tag
GROUp BY produits.id;

SELECT tags.*, GROUP_CONCAT(produits.nom SEPARATOR ', ') as produits from tags 
JOIN produit_tag ON tags.id = produit_tag.id_tag
JOIN produits ON produit_tag.id_produit = produits.id
group by tags.id;

SELECT categories.*, GROUP_CONCAT(produits.nom SEPARATOR ', ') as produits from categories 
JOIN produits ON categories.id = produits.id_categorie
group by categories.id;

ALTER TABLE produits ADD PHOTO BINARY;

SELECT produits,categories
FROM produits
full JOIN categories;




ALTER TABLE produit_tag ADD constraint on_delUpd_cascade FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE CASCADE ON UPDATE CASCADE; 
ALTER TABLE produit_tag ADD constraint on_delUpd_cascade_TAG FOREIGN KEY (id_tag) REFERENCES tags(id) ON DELETE CASCADE ON UPDATE CASCADE; 



insert into produit_tag(id_produit, id_tag)
SELECT p.id, t.id
FROM produits p
CROSS JOIN tags t
WHERE p.nom = 'Illum dicta nesciun'
  AND t.nom = 'Nouveau';
