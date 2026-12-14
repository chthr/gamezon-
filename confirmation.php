<?php
// Mission 3 (+ Mission 1) : insertion du joueur puis email de confirmation
session_start();
include("_conf.php");
include("mailer.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd, $port);
mysqli_set_charset($connexion, "utf8mb4");

$succes  = false;
$message = "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: inscription.php");
    exit;
}

$nom    = trim($_POST["nom"] ?? "");
$prenom = trim($_POST["prenom"] ?? "");
$email  = trim($_POST["email"] ?? "");
$mdpSaisi  = $_POST["mdp"] ?? "";
$mdpSaisi2 = $_POST["mdp2"] ?? "";

if ($nom === "" || $prenom === "" || $email === "" || $mdpSaisi === "") {
    $message = "Tous les champs sont obligatoires.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = "L'adresse email n'est pas valide.";
} elseif (strlen($mdpSaisi) < 8) {
    $message = "Le mot de passe doit faire au moins 8 caractères.";
} elseif ($mdpSaisi !== $mdpSaisi2) {
    $message = "Les deux mots de passe ne sont pas identiques.";
} else {
    // Email déjà utilisé ?
    $stmt = $connexion->prepare("SELECT id FROM {$prefixe}joueur WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    if ($stmt->get_result()->fetch_assoc()) {
        $message = "Cet email est déjà utilisé.";
    } else {
        // Le mot de passe est toujours stocké hashé
        $hash = password_hash($mdpSaisi, PASSWORD_DEFAULT);
        $stmt = $connexion->prepare(
            "INSERT INTO {$prefixe}joueur (nom, prenom, email, mdp) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nom, $prenom, $email, $hash);

        // L'inscription n'est réussie que si l'INSERT a réussi
        if ($stmt->execute()) {
            $succes  = true;
            $message = "Inscription enregistrée ! Bienvenue " . htmlspecialchars($prenom) . ".";

            $corps = "<h2>Bienvenue sur GameZone, " . htmlspecialchars($prenom) . " !</h2>"
                   . "<p>Votre compte a bien été créé. Vous pouvez maintenant vous connecter "
                   . "et vous inscrire aux tournois.</p>";
            if (envoyerMail($email, "Confirmation de votre inscription GameZone", $corps)) {
                $message .= " Un email de confirmation vous a été envoyé.";
            } else {
                $message .= " (L'email de confirmation n'a pas pu être envoyé.)";
            }
        } else {
            $message = "Erreur lors de l'inscription.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>GameZone - <?php echo $succes ? "Inscription réussie" : "Erreur d'inscription"; ?></title>
</head>
<body>

<?php include("menu.php"); ?>

<p class="<?php echo $succes ? 'message-ok' : 'message-erreur'; ?>"><?php echo $message; ?></p>

<?php if ($succes) { ?>
    <a href="index.php" class="retour">Se connecter</a>
<?php } else { ?>
    <a href="inscription.php" class="retour">Retour à l'inscription</a>
<?php } ?>

</body>
</html>
