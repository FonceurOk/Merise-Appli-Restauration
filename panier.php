<?php
session_start();
echo $_SESSION['prenom'];
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'navbar.php';
?>

<?php

// Reécup les data du panier

if (!isset($_SESSION['panier'])) {
    header("Location: index.php");
}

$panier_items = $_SESSION["panier"];

function getData($item) {
    $item_id = $item["id"];
    include 'db.php';
    $sql = $pdo->prepare("SELECT * FROM plat WHERE id_plat = :id_plat");
    $sql->bindValue(":id_plat", $item_id);
    $sql->execute();
    $results = $sql->fetchAll(PDO::FETCH_ASSOC);
    
    $item_data = $results[0];

   return [
    "id" =>  $item_id,
    "quantity" => $item["quantity"],
    "nom" => $item_data["nom"],
    "image" => $item_data["image"],
    "prix" => $item_data["prix"],
    "montant_total" => floatval($item_data["prix"]) * intval($item["quantity"]) ,
   ];
   
}

$panier_items_with_data = array_map('getData', $panier_items);

?>


<body>
<table>
        <thead>
            <tr>
                <th>Nom du plat</th>
                <th>Image</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Montant total</th>
            </tr>
        </thead>
        <?php
        foreach ($panier_items_with_data as $row) {
                    echo "<tr>" .
                        "<td>" . $row['nom'] . "</td>" .
                        "<td>" . $row['image'] . "</td>" .
                        "<td>" . $row['quantity'] . "</td>" .
                        "<td>" . $row['prix'] . "</td>" .
                        "<td>" . $row['montant_total'] . "</td>" .
                        "</tr>";
            }
            ?>
    </table>

    <?php if (!empty($_SESSION["panier"])) : ?>
<form method="POST" action="add-commande.php">
<button type="submit">Commander</button>
</form>
<?php endif; ?>
</body>