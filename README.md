# 🎮 GameZone Tournament

Site web de gestion de tournois de jeux vidéo, réalisé en BTS SIO option SLAM (atelier de professionnalisation AP3, Lycée Paul Lapie).

**Démo en ligne :** https://www.siolapie.com/27_GNORO/gamezone

## Fonctionnalités

**Visiteur / joueur**
- Consulter la liste des tournois
- Créer un compte (email de confirmation) et se connecter
- Mot de passe oublié : lien de réinitialisation avec token temporaire
- S'inscrire à un tournoi, voir ses tournois et se désinscrire
- Modifier son profil et son mot de passe

**Administrateur**
- Voir la liste des joueurs
- Ajouter un jeu avec téléversement de son logo
- Créer, modifier et supprimer un tournoi ; voir et supprimer les inscriptions

## Technologies
PHP, MySQL, HTML, CSS — PHPMailer pour l'envoi des emails — MAMP en local, Hostinger en ligne.

## Sécurité
- Mots de passe hachés (`password_hash` / `password_verify`)
- Requêtes préparées contre l'injection SQL
- `htmlspecialchars` contre les failles XSS
- Droits vérifiés côté serveur avec les sessions
- Upload contrôlé (taille, vrai type MIME, nom de fichier généré)

## Base de données
Tables préfixées `AP3_` : `joueur`, `jeu`, `tournoi`, `inscrire` (table d'association joueur ↔ tournoi), `reset_password`.

## Installation
1. Copier le dossier dans `htdocs` (MAMP / XAMPP).
2. Créer une base `gamezone` et exécuter `install.sql` dans phpMyAdmin.
3. Compléter `_conf.php` (base de données et compte email d'envoi).
