<?php
// Mission 5 : ajout d'un jeu avec upload du logo (administrateur uniquement)
session_start();
if (!isset($_SESSION["id"]) || $_SESSION["type"] != 1) {
    header("Location: index.php");
    exit;
}

include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd, $port);
mysqli_set_charset($connexion, "utf8mb4");

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom         = trim($_POST["nom"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $typesAutorises = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];

    if ($nom === "") {
        $erreur = "Le nom du jeu est obligatoire.";
    } elseif (!isset($_FILES["logo"]) || $_FILES["logo"]["error"] !== UPLOAD_ERR_OK) {
        $erreur = "Erreur lors de l'envoi du fichier.";
    } elseif ($_FILES["logo"]["size"] > 2 * 1024 * 1024) {
        $erreur = "Image trop volumineuse (2 Mo maximum).";
    } else {
        // Type réel du fichier (on ne fait pas confiance à l'extension)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $type  = finfo_file($finfo, $_FILES["logo"]["tmp_name"]);
        finfo_close($finfo);

        if (!isset($typesAutorises[$type])) {
            $erreur = "Format d'image non autorisé (JPG, PNG ou WEBP).";
        } else {
            // Nom généré : jamais le nom fourni par l'utilisateur
            $nomFichier = uniqid("jeu_", true) . "." . $typesAutorises[$type];

            if (!move_uploaded_file($_FILES["logo"]["tmp_name"], __DIR__ . "/images/jeux/" . $nomFichier)) {
                $erreur = "Impossible d'enregistrer l'image.";
            } else {
                // Le champ logo stocke le nom du fichier ; jeux.php ajoute images/jeux/ devant
                $stmt = $connexion->prepare(
                    "INSERT INTO {$prefixe}jeu (nom, description, logo) VALUES (?, ?, ?)"
                );
                $stmt->bind_param("sss", $nom, $description, $nomFichier);
                $stmt->execute();

                header("Location: jeux.php?message=ajoute");
                exit;
            }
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
    <title>GameZone - Ajouter un jeu</title>
</head>
<body>

<?php include("menu.php"); ?>

<h1>Ajouter un jeu</h1>

<?php if ($erreur != "") { ?>
    <p class="message-erreur"><?php echo $erreur; ?></p>
<?php } ?>

<form method="POST" action="ajouter_jeu.php" enctype="multipart/form-data">
    <label>Nom du jeu :</label>
    <input type="text" name="nom" maxlength="50" required>
    <label>Description :</label>
    <textarea name="description"></textarea>
    <label>Logo (JPG, PNG ou WEBP, 2 Mo max) :</label>
    <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" required>
    <input type="submit" value="Ajouter le jeu">
</form>

<a href="jeux.php" class="retour">Retour aux jeux</a>

</body>
</html>
