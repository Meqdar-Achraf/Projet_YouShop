<?php
require __DIR__ . '/../../config/database.php';

$produitId = $_GET['id'];
$sqldeleteprod = 'DELETE FROM  produits where id = :id';
$stmt = $pdo->prepare($sqldeleteprod);
$stmt->bindParam(':id', $produitId, PDO::PARAM_STR);
$stmt->execute();
header('location: /../../index.php');
