CREATE DATABASE IF NOT EXISTS YouShop;
USE YouShop;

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