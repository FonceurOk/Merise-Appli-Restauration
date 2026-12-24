<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $motDePasse = trim($_POST['mot_de_passe']);
    if (empty($email) || empty($motDePasse)) {
        echo "❌ Le champ ne peut pas etre vide.";
    } else {
        $sql = $pdo->prepare("SELECT id_user, prenom, email, mot_de_passe, role FROM user WHERE email = :email AND mot_de_passe = :mot_de_passe;");
        $sql->bindValue(':email', $email);
        $sql->bindValue(':mot_de_passe', $motDePasse);
        $sql->execute();
        $row = $sql->fetch(PDO::FETCH_ASSOC);
        if ($row['email'] != '' && $row['mot_de_passe'] != '')
        {
            session_start();
            $_SESSION['id'] = $row['id_user'];
            $_SESSION['prenom'] = $row['prenom'];
            $_SESSION['email'] = $row['email'];
            if ($row['role'] == 'admin')
            {
                $_SESSION['role'] = $row['role'];
                header("Location: admin-dashboard.php");
            }
            else
                header("Location: index.php");
        }
        else
            header("Location: login.php");
        exit();
    }
}
?>