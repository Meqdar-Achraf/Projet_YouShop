<?php 
require __DIR__ . '/../database.php';
$produitSql = 'SELECT produits.*, categories.nom AS categorie, GROUP_CONCAT(tags.nom SEPARATOR ", ") AS tags 
FROM produits
left JOIN categories ON produits.id_categorie = categories.id
left JOIN produit_tag ON produits.id = produit_tag.id_produit
left JOIN tags ON tags.id = produit_tag.id_tag
GROUp BY produits.id';
$produits = $pdo->query($produitSql)->fetchAll();

?>