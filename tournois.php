<?php
// Mission 4 : liste des tournois, inscription d'un joueur, ajout par un admin
session_start();
include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd, $port);
mysqli_set_charset($connexion, "utf8mb4");

$connecte = isset($_SESSION["id"]);
$estAdmin = $connecte && $_SESSION["type"] == 1;
$message  = (isset($_GET["message"]) && $_GET["message"] == "supprime") ? "Tournoi supprimé." : "";
$erreur   = "";

// Inscription du joueur connecté (son id vient de la session)
if ($connecte && isset($_POST["inscrire"])) {
    $stmt = $connexion->prepare(
        "INSERT IGNORE INTO {$prefixe}inscrire (joueur_id, tournoi_id) VALUES (?, ?)"
    );
    $stmt->bind_param("ii", $_SESSION["id"], $_POST["tournoi_id"]);
    $stmt->execute();
    $message = ($stmt->affected_rows == 1) ? "Inscription au tournoi enregistrée." : "Vous êtes déjà inscrit à ce tournoi.";
}

// Ajout d'un tournoi : administrateur uniquement (vérifié côté serveur)
if ($estAdmin && isset($_POST["ajouter"])) {
    $nom  = trim($_POST["nom"] ?? "");
    $date = $_POST["date"] ?? "";
    if ($nom === "" || $date === "" || empty($_POST["jeu_id"])) {
        $erreur = "Tous les champs sont obligatoires.";
    } else {
        $stmt = $connexion->prepare("INSERT INTO {$prefixe}tournoi (nom, date, jeu_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $nom, $date, $_POST["jeu_id"]);
        $stmt->execute();
        $message = "Tournoi ajouté.";
    }
}

// Tous les tournois + nombre d'inscrits + inscription du joueur connecté
$idJoueur = $connecte ? (int)$_SESSION["id"] : 0;
$stmt = $connexion->prepare(
    "SELECT t.id, t.nom, t.date, j.nom AS jeu,
            COUNT(i.joueur_id) AS nb_inscrits,
            SUM(i.joueur_id = ?) AS deja_inscrit
     FROM {$prefixe}tournoi t
     INNER JOIN {$prefixe}jeu j ON t.jeu_id = j.id
     LEFT JOIN {$prefixe}inscrire i ON i.tournoi_id = t.id
     GROUP BY t.id
     ORDER BY t.date"
);
$stmt->bind_param("i", $idJoueur);
$stmt->execute();
$tournois = $stmt->get_result();

$jeux = mysqli_query($connexion, "SELECT id, nom FROM {$prefixe}jeu ORDER BY nom");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>GameZone - Tournois</title>
</head>
<body>

<?php include("menu.php"); ?>

<h1>Tournois</h1>

<?php if ($message != "") { ?><p class="message-ok"><?php echo $message; ?></p><?php } ?>
<?php if ($erreur != "") { ?><p class="message-erreur"><?php echo $erreur; ?></p><?php } ?>

<table>
    <tr><th>tournoi</th><th>date</th><th>jeu</th><th>inscrits</th><th>action</th></tr>
<?php
while ($t = $tournois->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($t["nom"]) . "</td>";
    echo "<td>" . date("d/m/Y", strtotime($t["date"])) . "</td>";
    echo "<td>" . htmlspecialchars($t["jeu"]) . "</td>";
    echo "<td>" . (int)$t["nb_inscrits"] . "</td>";
    echo "<td>";
    if (!$connecte) {
        echo "<a href='index.php'>Se connecter</a>";
    } elseif ($t["deja_inscrit"] > 0) {
        echo "Inscrit (<a href='profil.php'>gérer</a>)";
    } else {
        echo "<form method='POST' action='tournois.php' class='form-inline'>";
        echo "<input type='hidden' name='tournoi_id' value='" . (int)$t["id"] . "'>";
        echo "<button type='submit' name='inscrire' class='lien'>S'inscrire</button>";
        echo "</form>";
    }
    if ($estAdmin) {
        echo " | <a href='tournoi_admin.php?id=" . (int)$t["id"] . "'>Gérer</a>";
    }
    echo "</td>";
    echo "</tr>";
}
?>
</table>

<?php if ($estAdmin) { ?>
    <h2>Ajouter un tournoi</h2>
    <form method="POST" action="tournois.php">
        <label>Nom :</label>
        <input type="text" name="nom" maxlength="100" required>
        <label>Date :</label>
        <input type="date" name="date" required>
        <label>Jeu :</label>
        <select name="jeu_id" required>
            <?php while ($jeu = mysqli_fetch_assoc($jeux)) { ?>
                <option value="<?php echo (int)$jeu["id"]; ?>"><?php echo htmlspecialchars($jeu["nom"]); ?></option>
            <?php } ?>
        </select>
        <input type="submit" name="ajouter" value="Ajouter le tournoi">
    </form>
<?php } ?>

</body>
</html>
