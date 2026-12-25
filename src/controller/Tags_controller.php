<?php
require __DIR__ . '/../../config/database.php';
try{
    session_start();

echo '<pre>';
var_dump($_SERVER['REQUEST_METHOD']);
echo '</pre>';


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if($_POST['id']){
    $tagTomodify = findTag($pdo, $_POST['id']);
    $_SESSION['tag'] = $tagTomodify['nom'];
    echo($_SESSION['tag']);
};
if(!$_POST['id']){
    creatTag($pdo, $_POST['nom']);

};
};

if($_SERVER['REQUEST_METHOD'] == 'GET'){
deleteTag($pdo, $_GET['id']);
}

}catch(PDOException $e){
    http_response_code(500);
    exit('Connexion failed');
};
function creatTag(PDO $pdo, $nom){
    $sql='INSERT INTO tags(nom) VALUES (?)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom]);
}
function deleteTag(PDO $pdo, $id){
    $sql='DELETE FROM  tags where id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
}

function updateTag(PDO $pdo, $id, $nom){
    $sql='UPDATE tags SET nom = ? where id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $id]);
}
function findTag(PDO $pdo, $id){
    $sql='SELECT nom FROM  tags where id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $tag = $stmt->fetch();
    return $tag;
}
header('location: /../../index.php#tags');

