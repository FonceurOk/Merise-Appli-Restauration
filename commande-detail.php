<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';
include 'navbar.php';
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "client")
{
header("Location: login.php");
exit;
}
$id_user = $_SESSION["user"]["id_user"];

$sql = "SELECT * FROM commande WHERE id_commande = :id_commande AND id_user = :id_user";
$stmt = $pdo->prepare($sql);
$stmt->execute([
"id_commande" => $id_commande,
"id_user" => $id_user]);
$commande = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$commande) {
// soit commande inexistante, soit n’appartient pas à ce user
header("Location: panier.php");
exit;
}
?>