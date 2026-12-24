<?php

session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_plat = $_POST["id_plat"];
    $plat_quantity = $_POST["plat_quantity"];

    var_dump($id_plat);
    var_dump($plat_quantity);
 //   var_dump('f');

    // Check si un panier existe déja , sinon on le crée
    if(!isset($_SESSION["panier"])) {
        $_SESSION["panier"] = [];
    }

    if(isset($_SESSION["panier"][$id_plat])) {
        $_SESSION["panier"][$id_plat] = ["id" => $id_plat, "quantity" => $plat_quantity];
    } else {
        $_SESSION["panier"][$id_plat] = ["id" => $id_plat, "quantity" => $plat_quantity];
    }

   
    header("Location: panier.php");

   // var_dump($_SESSION["panier"]);
}