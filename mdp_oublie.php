<?php
/*
 * Mission 3 : mot de passe oublié
 * Solution retenue : lien de réinitialisation avec token temporaire.
 * - Envoyer un nouveau mot de passe par email l'exposerait en clair dans la boîte mail
 *   et n'importe qui pourrait déclencher le changement du mot de passe d'un autre joueur.
 * - Le token est aléatoire (random_bytes), valable 30 min, utilisable une seule fois,
 *   et c'est le joueur lui-même qui choisit son nouveau mot de passe.
 */
session_start();
include("_conf.php");
include("mailer.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd, $port);
mysqli_set_charset($connexion, "utf8mb4");

$message  = "";
$lienTest = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["email"])) {
    $stmt = $connexion->prepare("SELECT id FROM {$prefixe}joueur WHERE email = ?");
    $stmt->bind_param("s", $_POST["email"]);
    $stmt->execute();
    $joueur = $stmt->get_result()->fetch_assoc();

    if ($joueur) {
        $token      = bin2hex(random_bytes(32));

        // Expiration calculée par MySQL (même horloge que la vérification) : 30 minutes
        $stmt = $connexion->prepare(
            "INSERT INTO {$prefixe}reset_password (joueur_id, token, expiration)
             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))"
        );
        $stmt->bind_param("is", $joueur["id"], $token);
        $stmt->execute();

        $lien  = $urlSite . "/reinitialisation.php?token=" . urlencode($token);
        $corps = "<p>Vous avez demandé à réinitialiser votre mot de passe GameZone.</p>"
               . "<p><a href=\"$lien\">Choisir un nouveau mot de passe</a> (lien valable 30 minutes).</p>"
               . "<p>Si vous n'êtes pas à l'origine de cette demande, ignorez cet email.</p>";

        if (!envoyerMail($_POST["email"], "Réinitialisation de votre mot de passe", $corps) && $env === "local") {
            $lienTest = $lien; // uniquement en local, pour tester sans PHPMailer
        }
    }
    // Même message dans tous les cas : on ne révèle pas si l'email existe
    $message = "Si cette adresse correspond à un compte, un email de réinitialisation a été envoyé.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>GameZone - Mot de passe oublié</title>
</head>
<body>

<?php include("menu.php"); ?>

<h1>Mot de passe oublié</h1>

<?php if ($message != "") { ?>
    <p class="message-ok"><?php echo $message; ?></p>
<?php } ?>
<?php if ($lienTest != "") { ?>
    <p class="message-erreur">Mode local, email non envoyé. Lien de test :
        <a href="<?php echo htmlspecialchars($lienTest); ?>">réinitialiser</a></p>
<?php } ?>

<form method="POST" action="mdp_oublie.php">
    <label>Votre email :</label>
    <input type="email" name="email" required>
    <input type="submit" value="Recevoir un lien">
</form>

</body>
</html>
