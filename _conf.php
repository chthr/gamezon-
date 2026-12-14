<?php
// ====== CONFIGURATION ======
// Détection automatique : "local" sur ton PC (MAMP), "web" sur Hostinger
$env = in_array($_SERVER["SERVER_NAME"] ?? "localhost", ["localhost", "127.0.0.1"]) ? "local" : "web";

if ($env === "web") {
    // --- WEB (Hostinger) ---
    $serveur = "localhost";
    $user    = "VOTRE_UTILISATEUR";
    $mdp     = "VOTRE_MOT_DE_PASSE";
    $nomBdd  = "VOTRE_BASE";
    $port    = 3306;
} else {
    // --- LOCAL ---
    $serveur = "localhost";
    $user    = "root";
    $mdp     = "root";      // MAMP Windows : root / root
    $nomBdd  = "gamezone";   // nom de ta base dans phpMyAdmin
    $port    = 3306;        // Sous MAMP (Mac), essaie 8889
}

// Préfixe des tables (Mission 1)
$prefixe = "AP3_";

// ====== EMAIL (PHPMailer) ======
// À remplir avec ta boîte d'envoi (Gmail : utiliser un "mot de passe d'application")
$mailHote   = "smtp.gmail.com";
$mailPort   = 587;
$mailUser   = "votre.adresse@gmail.com";
$mailMdp    = "mot_de_passe_application";
$mailNom    = "GameZone Tournament";

// Adresse du site (pour les liens envoyés par email)
$urlSite = ($env === "web") ? "https://www.siolapie.com/27_GNORO/gamezone" : "http://localhost/gamezone";
?>
