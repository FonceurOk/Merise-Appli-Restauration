<?php
session_start();
$session['id'] = $_SESSION['id'];
$session['role'] = $_SESSION['role'];
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';
include 'navbar.php';
if (!isset($session['id']))
   header("Location: login.php");
$sql = $pdo->prepare("SELECT id_plat, plat.nom AS nom, description, prix, image, categorie.nom AS categorie, pays_origine.nom AS pays_origine FROM plat JOIN categorie ON plat.id_categorie = categorie.id_categorie JOIN pays_origine ON plat.id_pays_origine = pays_origine.id_pays_origine");
$sql->execute();
?>

    <h2>Liste des plats</h2>
    <table>
        <thead>
            <tr>
                <th>ID Plat</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Image</th>
                <th>Catégorie</th>
                <th>Pays d'origine</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $rows = $sql->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                    echo "<tr>" .
                        "<td>" . $row['id_plat'] . "</td>" .
                        "<td>" . $row['nom'] . "</td>" .
                        "<td>" . $row['description'] . "</td>" .
                        "<td>" . $row['prix'] . "</td>" .
                        "<td>" . $row['image'] . "</td>" .
                        "<td>" . $row['categorie'] . "</td>" .
                        "<td>" . $row['pays_origine'] . "</td>" .
                        "<td>" .
                        '<form action="ajouter-panier.php" method="post">' .
                        '<input type="hidden" name="id_plat" value= ' . $row['id_plat'] . '>' .
                        '<input type="number" name="plat_quantity" />' . 
                        '<button type="submit">Enregistrer</button>' .
                        '</form>' .
                        "</td>" .
                        "</tr>";
            }
            ?>
        </tbody>
        <table>


<?php
$sql = null;
?>