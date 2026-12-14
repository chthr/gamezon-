<?php
session_start();

// Mission 2 : page réservée aux administrateurs (vérifié côté serveur)
if (!isset($_SESSION["id"]) || $_SESSION["type"] != 1) {
    header("Location: index.php");
    exit;
}

include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd, $port);
mysqli_set_charset($connexion, "utf8mb4");

$sql = "SELECT j.id, j.nom, j.prenom, j.email, j.type, COUNT(i.tournoi_id) AS nb_tournois
        FROM {$prefixe}joueur j
        LEFT JOIN {$prefixe}inscrire i ON i.joueur_id = j.id
        GROUP BY j.id
        ORDER BY j.nom";
$resultat = mysqli_query($connexion, $sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>GameZone - Joueurs</title>
</head>
<body>

<?php include("menu.php"); ?>

<h1>Joueurs inscrits</h1>

<table>
    <tr><th>id</th><th>nom</th><th>prénom</th><th>email</th><th>rôle</th><th>tournois</th></tr>
<?php
while ($j = mysqli_fetch_assoc($resultat)) {
    echo "<tr>";
    echo "<td>" . (int)$j["id"] . "</td>";
    echo "<td>" . htmlspecialchars($j["nom"]) . "</td>";
    echo "<td>" . htmlspecialchars($j["prenom"]) . "</td>";
    echo "<td>" . htmlspecialchars($j["email"]) . "</td>";
    echo "<td>" . ($j["type"] == 1 ? "admin" : "joueur") . "</td>";
    echo "<td>" . (int)$j["nb_tournois"] . "</td>";
    echo "</tr>";
}
?>
</table>

</body>
</html>
