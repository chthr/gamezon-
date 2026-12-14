<?php
// Mission 2 : vérification des identifiants
session_start();
include("_conf.php");
$connexion = mysqli_connect($serveur, $user, $mdp, $nomBdd, $port);
mysqli_set_charset($connexion, "utf8mb4");

if (!isset($_POST["email"], $_POST["mdp"])) {
    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM {$prefixe}joueur WHERE email = ?";
$stmt = $connexion->prepare($sql);
$stmt->bind_param("s", $_POST["email"]);
$stmt->execute();
$joueur = $stmt->get_result()->fetch_assoc();

if ($joueur && password_verify($_POST["mdp"], $joueur["mdp"])) {
    session_regenerate_id(true); // évite la fixation de session
    $_SESSION["id"]     = $joueur["id"];
    $_SESSION["type"]   = $joueur["type"];
    $_SESSION["nom"]    = $joueur["nom"];
    $_SESSION["prenom"] = $joueur["prenom"];
    $_SESSION["email"]  = $joueur["email"];
    header("Location: index.php");
} else {
    // Message volontairement vague : on ne dit pas si l'email existe
    header("Location: index.php?erreur=1");
}
exit;
