<?php
require __DIR__ . '/../database.php';
$cat_sql = 'SELECT categories.*, COUNT(produits.id) AS total_produits
FROM categories
LEFT JOIN produits ON produits.id_categorie = categories.id
GROUP BY categories.id';
$categories = $pdo->query($cat_sql)->fetchAll();


