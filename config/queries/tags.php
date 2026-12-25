<?php
require __DIR__ . '/../database.php';
$tag_sql = 'SELECT tags.*, COUNT(produits.id) AS total_produits
FROM tags
LEFT JOIN produit_tag ON produit_tag.id_tag = tags.id
LEFT JOIN produits ON produit_tag.id_produit = produits.id
GROUP BY tags.id';
$tags = $pdo->query($tag_sql)->fetchAll();

