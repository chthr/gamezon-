<?php
// Mission 3 : choix du nouveau mot de passe à partir du token
include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd, $port);
mysqli_set_charset($connexion, "utf8mb4");

$token  = $_POST["token"] ?? ($_GET["token"] ?? "");
$erreur = "";

// Le token doit exister, ne pas être utilisé et ne pas être expiré
$stmt = $connexion->prepare(
    "SELECT * FROM {$prefixe}reset_password
     WHERE token = ? AND utilise = 0 AND expiration > NOW()"
);
$stmt->bind_param("s", $token);
$stmt->execute();
$reset = $stmt->get_result()->fetch_assoc();

if ($reset && $_SERVER["REQUEST_METHOD"] === "POST") {
    if (strlen($_POST["mdp"]) < 8) {
        $erreur = "Le mot de passe doit faire au moins 8 caractères.";
    } elseif ($_POST["mdp"] !== $_POST["mdp2"]) {
        $erreur = "Les deux mots de passe ne sont pas identiques.";
    } else {
        $hash = password_hash($_POST["mdp"], PASSWORD_DEFAULT);
        $stmt = $connexion->prepare("UPDATE {$prefixe}joueur SET mdp = ? WHERE id = ?");
        $stmt->bind_param("si", $hash, $reset["joueur_id"]);
        $stmt->execute();

        // Le token ne peut plus être réutilisé
        $stmt = $connexion->prepare("UPDATE {$prefixe}reset_password SET utilise = 1 WHERE id = ?");
        $stmt->bind_param("i", $reset["id"]);
        $stmt->execute();

        header("Location: index.php?message=mdp_modifie");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>GameZone - Nouveau mot de passe</title>
</head>
<body>

<?php include("menu.php"); ?>

<h1>Nouveau mot de passe</h1>

<?php if (!$reset) { ?>

    <p class="message-erreur">Ce lien est invalide, expiré ou déjà utilisé.</p>
    <a href="mdp_oublie.php" class="retour">Refaire une demande</a>

<?php } else { ?>

    <?php if ($erreur != "") { ?>
        <p class="message-erreur"><?php echo $erreur; ?></p>
    <?php } ?>

    <form method="POST" action="reinitialisation.php">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <label>Nouveau mot de passe :</label>
        <input type="password" name="mdp" minlength="8" required>
        <label>Confirmer :</label>
        <input type="password" name="mdp2" minlength="8" required>
        <input type="submit" value="Valider">
    </form>

<?php } ?>

</body>
</html>
