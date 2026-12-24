<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $prix = trim($_POST['prix']);
    $image = trim($_POST['image']);
    $categorie = trim($_POST['id_categorie']);
    $pays_origine = trim($_POST['id_pays_origine']);
    if (empty($nom) || empty($description) || empty($prix) || empty($image) || empty($categorie) || empty($pays_origine)) {
        echo "❌ Le champ ne peut pas etre vide.";
    } else {
        header("Location: index.php");
        $sql = $pdo->prepare("INSERT INTO plat (nom, description, prix, image, id_categorie, id_pays_origine) VALUES (:nom, :description, :prix, :image, :categorie, :pays_origine);");
        $sql->bindValue(':nom', $nom);
        $sql->bindValue(':description', $description);
        $sql->bindValue(':prix', $prix);
        $sql->bindValue(':image', $image);
        $sql->bindValue(':categorie', $categorie);
        $sql->bindValue(':pays_origine', $pays_origine);
        $sql->execute();
        exit();
    }
}
?>