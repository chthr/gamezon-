<?php
session_start();

// Page réservée aux utilisateurs connectés
if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);
mysqli_set_charset($connexion, "utf8mb4");

// Est-ce un administrateur ?
$estAdmin = $_SESSION["type"] == 1;

$requete  = "SELECT * FROM {$prefixe}jeu ORDER BY nom";
$resultat = mysqli_query($connexion, $requete);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>GameZone - Jeux</title>
</head>
<body>

<?php include("menu.php"); ?>

<h1>GAMEZONE - Jeux</h1>

<?php if (isset($_GET["message"]) && $_GET["message"] == "ajoute") { ?>
    <p class="message-ok">Jeu ajouté.</p>
<?php } ?>

<?php if ($estAdmin) { ?>
    <a href="ajouter_jeu.php" class="retour">+ Ajouter un jeu</a>
    <br>
<?php } ?>

<table>
    <tr>
        <th>id</th>
        <th>nom</th>
        <th>description</th>
        <th>logo</th>
    </tr>
<?php
while ($donnees = mysqli_fetch_assoc($resultat)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($donnees['id']) . "</td>";
    echo "<td>" . htmlspecialchars($donnees['nom']) . "</td>";
    echo "<td>" . htmlspecialchars($donnees['description']) . "</td>";
    echo "<td><img src='images/jeux/" . htmlspecialchars($donnees['logo']) . "' alt='Logo du jeu' width='150'></td>";
    echo "</tr>";
}
?>
</table>

</body>
</html>
