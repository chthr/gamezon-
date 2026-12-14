<?php
session_start();
// Déjà connecté : pas besoin de s'inscrire
if (isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>GameZone - Inscription</title>
</head>
<body>

<?php include("menu.php"); ?>

<h1>Créer un compte</h1>

<!-- Mission 3 : inscription au site, traitée par confirmation.php -->
<form method="POST" action="confirmation.php">
    <label>Nom :</label>
    <input type="text" name="nom" maxlength="50" required>
    <label>Prénom :</label>
    <input type="text" name="prenom" maxlength="50" required>
    <label>Email :</label>
    <input type="email" name="email" maxlength="100" required>
    <label>Mot de passe (8 caractères minimum) :</label>
    <input type="password" name="mdp" minlength="8" required>
    <label>Confirmer le mot de passe :</label>
    <input type="password" name="mdp2" minlength="8" required>
    <input type="submit" value="S'inscrire">
</form>

</body>
</html>
