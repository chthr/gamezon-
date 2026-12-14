<?php
session_start();

// Page réservée aux joueurs connectés
if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);
mysqli_set_charset($connexion, "utf8mb4");

// L'identité du joueur vient de la session, jamais de l'URL
$idJoueur = $_SESSION["id"];

$message = "";
$erreur  = "";

// 1) Modification des informations personnelles
if (isset($_POST["modifier_profil"])) {

    // L'email est-il déjà utilisé par un autre joueur ?
    $sql = "SELECT id FROM {$prefixe}joueur WHERE email = ? AND id != ?";
    $stmt = $connexion->prepare($sql);
    $stmt->bind_param("si", $_POST["email"], $idJoueur);
    $stmt->execute();
    $autre = $stmt->get_result()->fetch_assoc();

    if ($autre) {
        $erreur = "Cet email est déjà utilisé.";
    } else {
        $sql = "UPDATE {$prefixe}joueur SET nom = ?, prenom = ?, email = ? WHERE id = ?";
        $stmt = $connexion->prepare($sql);
        $stmt->bind_param("sssi", $_POST["nom"], $_POST["prenom"], $_POST["email"], $idJoueur);
        $stmt->execute();

        // On met à jour la session pour que le reste du site soit à jour
        $_SESSION["nom"]    = $_POST["nom"];
        $_SESSION["prenom"] = $_POST["prenom"];
        $_SESSION["email"] = $_POST["email"];

        $message = "Informations modifiées.";
    }
}

// 2) Modification du mot de passe (toujours hashé)
if (isset($_POST["modifier_mdp"])) {
    $hash = password_hash($_POST["nouveau_mdp"], PASSWORD_DEFAULT);

    $sql = "UPDATE {$prefixe}joueur SET mdp = ? WHERE id = ?";
    $stmt = $connexion->prepare($sql);
    $stmt->bind_param("si", $hash, $idJoueur);
    $stmt->execute();

    $message = "Mot de passe modifié.";
}

// Message après une désinscription (venant de desinscription.php)
if (isset($_GET["message"]) && $_GET["message"] == "desinscrit") {
    $message = "Inscription supprimée.";
}

// 3) Informations du joueur connecté
$sql = "SELECT id, nom, prenom, email FROM {$prefixe}joueur WHERE id = ?";
$stmt = $connexion->prepare($sql);
$stmt->bind_param("i", $idJoueur);
$stmt->execute();
$joueur = $stmt->get_result()->fetch_assoc();

// 4) Tournois auxquels le joueur est inscrit
$sql = "SELECT t.id, t.nom, t.date, j.nom AS jeu
        FROM {$prefixe}inscrire i
        INNER JOIN {$prefixe}tournoi t ON i.tournoi_id = t.id
        INNER JOIN {$prefixe}jeu j ON t.jeu_id = j.id
        WHERE i.joueur_id = ?
        ORDER BY t.date";
$stmt = $connexion->prepare($sql);
$stmt->bind_param("i", $idJoueur);
$stmt->execute();
$tournois = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>GameZone - Mon profil</title>
</head>
<body>

<?php include("menu.php"); ?>

<h1>Mon profil</h1>

<?php if ($message != "") { ?>
    <p class="message-ok"><?php echo $message; ?></p>
<?php } ?>
<?php if ($erreur != "") { ?>
    <p class="message-erreur"><?php echo $erreur; ?></p>
<?php } ?>

<h2>Mes informations</h2>

<form method="POST" action="profil.php">
    <label>Nom :</label>
    <input type="text" name="nom" value="<?php echo htmlspecialchars($joueur["nom"]); ?>" required>

    <label>Prénom :</label>
    <input type="text" name="prenom" value="<?php echo htmlspecialchars($joueur["prenom"]); ?>" required>

    <label>Email :</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($joueur["email"]); ?>" required>

    <input type="submit" name="modifier_profil" value="Enregistrer">
</form>

<h2>Changer mon mot de passe</h2>

<form method="POST" action="profil.php">
    <label>Nouveau mot de passe :</label>
    <input type="password" name="nouveau_mdp" required>

    <input type="submit" name="modifier_mdp" value="Changer le mot de passe">
</form>

<h2>Mes tournois</h2>

<?php if (mysqli_num_rows($tournois) == 0) { ?>

    <p class="message-erreur">Vous n'êtes inscrit à aucun tournoi.</p>

<?php } else { ?>

<table>
    <tr>
        <th>nom</th>
        <th>date</th>
        <th>jeu</th>
        <th>action</th>
    </tr>
<?php
    while ($tournoi = mysqli_fetch_assoc($tournois)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($tournoi["nom"]) . "</td>";
        echo "<td>" . date("d/m/Y", strtotime($tournoi["date"])) . "</td>";
        echo "<td>" . htmlspecialchars($tournoi["jeu"]) . "</td>";
        echo "<td>";
        // Désinscription en POST (l'identifiant du joueur vient de la session)
        echo "<form method='POST' action='desinscription.php' class='form-inline' onsubmit=\"return confirm('Se désinscrire de ce tournoi ?');\">";
        echo "<input type='hidden' name='tournoi_id' value='" . (int)$tournoi["id"] . "'>";
        echo "<button type='submit' class='lien'>Se désinscrire</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }
?>
</table>

<?php } ?>

</body>
</html>
