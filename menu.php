<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="main-nav">
    <div class="nav-links">
        <a href="index.php" class="nav-link">Accueil</a>
        <a href="tournois.php" class="nav-link">Tournois</a>

        <?php if (!isset($_SESSION["id"])) { ?>
            <a href="inscription.php" class="nav-link">Inscription</a>
        <?php } else { ?>
            <a href="jeux.php" class="nav-link">Jeux</a>
            <a href="profil.php" class="nav-link">Mon profil</a>

            <?php if ($_SESSION["type"] == 1) { ?>
                <a href="joueurs.php" class="nav-link">Joueurs</a>
            <?php } ?>

            <a href="deconnexion.php" class="nav-link">Déconnexion</a>
        <?php } ?>
    </div>
</nav>
