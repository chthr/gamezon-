<?php
// Mission 4 : administration d'un tournoi (inscrits, modification, suppression)
session_start();
if (!isset($_SESSION["id"]) || $_SESSION["type"] != 1) {
    header("Location: index.php");
    exit;
}

include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd, $port);
mysqli_set_charset($connexion, "utf8mb4");

$idTournoi = (int)($_POST["id"] ?? ($_GET["id"] ?? 0));
$message = "";
$erreur  = "";

// Modifier le tournoi (nom, date, jeu)
if (isset($_POST["modifier"])) {
    $nom  = trim($_POST["nom"] ?? "");
    $date = $_POST["date"] ?? "";
    if ($nom === "" || $date === "" || empty($_POST["jeu_id"])) {
        $erreur = "Tous les champs sont obligatoires.";
    } else {
        $stmt = $connexion->prepare("UPDATE {$prefixe}tournoi SET nom = ?, date = ?, jeu_id = ? WHERE id = ?");
        $stmt->bind_param("ssii", $nom, $date, $_POST["jeu_id"], $idTournoi);
        $stmt->execute();
        $message = "Tournoi modifié.";
    }
}

// Supprimer l'inscription d'un joueur à ce tournoi
if (isset($_POST["supprimer_inscription"])) {
    $stmt = $connexion->prepare("DELETE FROM {$prefixe}inscrire WHERE joueur_id = ? AND tournoi_id = ?");
    $stmt->bind_param("ii", $_POST["joueur_id"], $idTournoi);
    $stmt->execute();
    $message = "Inscription supprimée.";
}

// Supprimer le tournoi : d'abord ses inscriptions, puis le tournoi
if (isset($_POST["supprimer_tournoi"])) {
    $stmt = $connexion->prepare("DELETE FROM {$prefixe}inscrire WHERE tournoi_id = ?");
    $stmt->bind_param("i", $idTournoi);
    $stmt->execute();

    $stmt = $connexion->prepare("DELETE FROM {$prefixe}tournoi WHERE id = ?");
    $stmt->bind_param("i", $idTournoi);
    $stmt->execute();

    header("Location: tournois.php?message=supprime");
    exit;
}

// Le tournoi
$stmt = $connexion->prepare("SELECT * FROM {$prefixe}tournoi WHERE id = ?");
$stmt->bind_param("i", $idTournoi);
$stmt->execute();
$tournoi = $stmt->get_result()->fetch_assoc();

if (!$tournoi) {
    header("Location: tournois.php");
    exit;
}

// Les joueurs inscrits
$stmt = $connexion->prepare(
    "SELECT j.id, j.nom, j.prenom, j.email
     FROM {$prefixe}inscrire i
     INNER JOIN {$prefixe}joueur j ON i.joueur_id = j.id
     WHERE i.tournoi_id = ?
     ORDER BY j.nom"
);
$stmt->bind_param("i", $idTournoi);
$stmt->execute();
$inscrits = $stmt->get_result();

$jeux = mysqli_query($connexion, "SELECT id, nom FROM {$prefixe}jeu ORDER BY nom");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>GameZone - Gérer le tournoi</title>
</head>
<body>

<?php include("menu.php"); ?>

<h1>Gérer : <?php echo htmlspecialchars($tournoi["nom"]); ?></h1>

<?php if ($message != "") { ?><p class="message-ok"><?php echo $message; ?></p><?php } ?>
<?php if ($erreur != "") { ?><p class="message-erreur"><?php echo $erreur; ?></p><?php } ?>

<h2>Joueurs inscrits</h2>

<?php if ($inscrits->num_rows == 0) { ?>
    <p class="message-erreur">Aucun joueur inscrit.</p>
<?php } else { ?>
<table>
    <tr><th>nom</th><th>prénom</th><th>email</th><th>action</th></tr>
<?php
    while ($j = $inscrits->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($j["nom"]) . "</td>";
        echo "<td>" . htmlspecialchars($j["prenom"]) . "</td>";
        echo "<td>" . htmlspecialchars($j["email"]) . "</td>";
        echo "<td>";
        echo "<form method='POST' action='tournoi_admin.php' class='form-inline' onsubmit=\"return confirm('Supprimer cette inscription ?');\">";
        echo "<input type='hidden' name='id' value='" . $idTournoi . "'>";
        echo "<input type='hidden' name='joueur_id' value='" . (int)$j["id"] . "'>";
        echo "<button type='submit' name='supprimer_inscription' class='lien'>Supprimer</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
?>
</table>
<?php } ?>

<h2>Modifier le tournoi</h2>
<form method="POST" action="tournoi_admin.php">
    <input type="hidden" name="id" value="<?php echo $idTournoi; ?>">
    <label>Nom :</label>
    <input type="text" name="nom" maxlength="100" value="<?php echo htmlspecialchars($tournoi["nom"]); ?>" required>
    <label>Date :</label>
    <input type="date" name="date" value="<?php echo htmlspecialchars($tournoi["date"]); ?>" required>
    <label>Jeu :</label>
    <select name="jeu_id" required>
        <?php while ($jeu = mysqli_fetch_assoc($jeux)) { ?>
            <option value="<?php echo (int)$jeu["id"]; ?>" <?php if ($jeu["id"] == $tournoi["jeu_id"]) echo "selected"; ?>>
                <?php echo htmlspecialchars($jeu["nom"]); ?>
            </option>
        <?php } ?>
    </select>
    <input type="submit" name="modifier" value="Enregistrer">
</form>

<h2>Supprimer le tournoi</h2>
<form method="POST" action="tournoi_admin.php" onsubmit="return confirm('Supprimer ce tournoi et toutes ses inscriptions ?');">
    <input type="hidden" name="id" value="<?php echo $idTournoi; ?>">
    <input type="submit" name="supprimer_tournoi" value="Supprimer le tournoi">
</form>

<a href="tournois.php" class="retour">Retour aux tournois</a>

</body>
</html>
