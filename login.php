<?php
session_start();
include 'navbar.php';
echo '<h1>hey login</h1>';
?>

<form method="post" action="login_traitement.php">
    <label for="email">Email</label>
    <input
      type="text"
      id="email"
      name="email" />
    <label for="mot_de_passe">Mot de passe</label>
    <input
      type="text"
      id="mot_de_passe"
      name="mot_de_passe" />
    <button type="submit">Enregistrer</button>
</form>
</body>
</html>