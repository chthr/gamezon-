<?php
// Mission 2 : déconnexion
session_start();
session_unset();
session_destroy();
header("Location: index.php?message=deconnecte");
exit;
