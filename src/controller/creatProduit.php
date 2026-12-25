<?php
require __DIR__ . '/../../config/database.php';

$ProduitNom = $_POST['nom'];
$ProduitReference = $_POST['reference'];
$ProduitDescription = $_POST['description'];
$ProduitQuantite = $_POST['quantite'];
$ProduitPrix = $_POST['prix'];
$ProduitCategorie = $_POST['categorie'];
$ProduitTags = $_POST['tags'];

if (!$_POST['id']){
    var_dump($_POST['nom']);
}
if($_POST['id']){
    var_dump($_POST['id']);
}

$sqlUpdate = "UPDATE produits
SET reference = ?,nom = ?, description = ?, quantite = ?, prix = ?, id_categorie = ?
WHERE id = ?";
$findCategorieID = "SELECT id FROM categories where nom = :categriename";
$sqlNewObjet = "INSERT INTO produits(reference, nom, description, quantite, prix, id_categorie)
VALUES (? ,? , ?, ?, ?, ?)";
$sqlPoduit_tag = "INSERT into produit_tag(id_produit, id_tag)
SELECT p.id, t.id
FROM produits p
CROSS JOIN tags t
WHERE p.nom = :produit
  AND t.nom = :tag";

try{

$stmt = $pdo->prepare($findCategorieID);
$stmt->bindParam(':categriename', $ProduitCategorie, PDO::PARAM_STR);
$stmt->execute();
$idCategorie = $stmt ->fetch(PDO::FETCH_ASSOC);


if (!$_POST['id']){
    echo('add');
    $Prodstmt = $pdo->prepare($sqlNewObjet);
    $Prodstmt->execute([$ProduitReference, $ProduitNom, $ProduitDescription, $ProduitQuantite, $ProduitPrix, $idCategorie['id']]);
}

if($_POST['id']){
       $Prodstmt = $pdo->prepare($sqlUpdate);
       $Prodstmt->execute([$ProduitReference, $ProduitNom, $ProduitDescription, $ProduitQuantite, $ProduitPrix, $idCategorie['id'],$_POST['id']]);
}


foreach($ProduitTags as $tag){
$Pro_tag = $pdo->prepare($sqlPoduit_tag);
$Pro_tag->bindParam(':produit', $ProduitNom , PDO::PARAM_STR);
$Pro_tag->bindParam(':tag', $tag , PDO::PARAM_STR);
$Pro_tag->execute();
}


header('location: /../../index.php');
}catch (PDOException $e){
    http_response_code(500);
    exit($e);
} 
?>