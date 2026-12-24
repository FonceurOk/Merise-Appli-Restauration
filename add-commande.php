<?php
session_start();
$session['id'] = $_SESSION['id'];
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'navbar.php';

if(!isset($session['id']) || !isset($_SESSION["panier"])) {
    header("Location: login.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUser = trim($_POST['id_user']);
    $date = date(DATE_ATOM);
    $montant = trim($_POST['montant_total']);
    if (empty($idUser) || empty($montant)) {
        echo "❌ Le champ ne peut pas etre vide.";
    } else {
        $sql = $pdo->prepare("INSERT INTO");
    }
}
?>