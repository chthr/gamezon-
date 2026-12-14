<?php
session_start();
include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd, $port);
mysqli_set_charset($connexion, "utf8mb4");

// Prochains tournois (visibles par tout le monde)
$sql = "SELECT t.nom, t.date, j.nom AS jeu
        FROM {$prefixe}tournoi t
        INNER JOIN {$prefixe}jeu j ON t.jeu_id = j.id
        WHERE t.date >= CURDATE()
        ORDER BY t.date LIMIT 5";
$prochains = mysqli_query($connexion, $sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>GameZone - Accueil</title>
</head>
<body>

<?php include("menu.php"); ?>

<h1>🎮 GAMEZONE</h1>

<?php if (isset($_GET["message"]) && $_GET["message"] == "deconnecte") { ?>
    <p class="message-ok">Vous êtes déconnecté.</p>
<?php } ?>
<?php if (isset($_GET["message"]) && $_GET["message"] == "mdp_modifie") { ?>
    <p class="message-ok">Mot de passe modifié, vous pouvez vous connecter.</p>
<?php } ?>
<?php if (isset($_GET["erreur"])) { ?>
    <p class="message-erreur">Email ou mot de passe incorrect.</p>
<?php } ?>

<?php if (!isset($_SESSION["id"])) { ?>

    <!-- Mission 2 : formulaire de connexion -->
    <form method="POST" action="traitement_connexion.php">
        <h2>Connexion</h2>
        <label>Email :</label>
        <input type="email" name="email" required>
        <label>Mot de passe :</label>
        <input type="password" name="mdp" required>
        <input type="submit" value="Se connecter">
        <p><a href="mdp_oublie.php">Mot de passe oublié ?</a> — <a href="inscription.php">Créer un compte</a></p>
    </form>

<?php } else { ?>

    <p class="message-ok">Bienvenue <?php echo htmlspecialchars($_SESSION["prenom"]); ?> !</p>

<?php } ?>

<h2>Prochains tournois</h2>
<table>
    <tr><th>tournoi</th><th>date</th><th>jeu</th></tr>
<?php
while ($t = mysqli_fetch_assoc($prochains)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($t["nom"]) . "</td>";
    echo "<td>" . date("d/m/Y", strtotime($t["date"])) . "</td>";
    echo "<td>" . htmlspecialchars($t["jeu"]) . "</td>";
    echo "</tr>";
}
?>
</table>
<a href="tournois.php" class="retour">Voir tous les tournois</a>

</body>
</html>
