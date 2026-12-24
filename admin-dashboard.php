<?php
session_start();
$session['role'] = $_SESSION['role'];
if (!isset($session['role']))
    header("Location: login.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';
include 'navbar.php';
$sql = $pdo->prepare("SELECT * FROM commande");
$sql->execute();
?>

<form method="post" action="handle-create-plat.php">
    <h2>Liste des commandes</h2>
    <table>
        <thead>
            <tr>
                <th>ID Commande</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Montant</th>
                <th>ID User</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $rows = $sql->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                    echo "<tr>" .
                        "<td>" . $row['id_commande'] . "</td>" .
                        "<td>" . $row['date'] . "</td>" .
                        "<td>" . $row['statut'] . "</td>" .
                        "<td>" . $row['montant_total'] . "</td>" .
                        "<td>" . $row['id_user'] . "</td>" .
                        "</tr>";
            }
            ?>
        </tbody>
        <table>
        <div class="cards">
    <label for="nom">Nom</label>
    <input
      type="text"
      id="nom"
      name="nom" />
    <label for="description">Description</label>
    <input
      type="text"
      id="description"
      name="description" />
    <label for="prix">Prix</label>
    <input
      type="text"
      id="prix"
      name="prix" />
    <label for="image">Image</label>
    <input
      type="text"
      id="image"
      name="image" />
    <label for="id_categorie">Catégorie</label>
    <select id="id_categorie" name="id_categorie">
        <option value="">Selectionner</option>
        <option value="1">Entrée</option>
        <option value="2">Plat principal</option>
        <option value="3">Dessert</option>
        <option value="4">Boisson</option>
    </select>
    <label for="id_pays_origine">Pays d'origine</label>
    <select id="id_pays_origine" name="id_pays_origine">
        <option value="">Selectionner</option>
        <option value="1">France</option>
        <option value="2">Italie</option>
        <option value="3">Japon</option>
        <option value="4">Mexique</option>
        <option value="4">Inde</option>
    </select>
    <button type="submit">Enregistrer</button>
    </div>
</form>

<?php
$sql = null;
?>