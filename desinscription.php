<?php
session_start();

// Il faut être connecté
if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

// Il faut un tournoi envoyé par le formulaire (POST)
if (!isset($_POST["tournoi_id"])) {
    header("Location: profil.php");
    exit;
}

include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd);
mysqli_set_charset($connexion, "utf8mb4");

// On supprime uniquement l'inscription du joueur connecté
$sql = "DELETE FROM {$prefixe}inscrire WHERE joueur_id = ? AND tournoi_id = ?";
$stmt = $connexion->prepare($sql);
$stmt->bind_param("ii", $_SESSION["id"], $_POST["tournoi_id"]);
$stmt->execute();

header("Location: profil.php?message=desinscrit");
exit;
