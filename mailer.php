<?php
// Envoi d'email avec PHPMailer (Missions 1 et 3)
// La bibliothèque doit être dans le dossier PHPMailer/ (avec son sous-dossier src/)
include_once("_conf.php");

function envoyerMail($destinataire, $sujet, $messageHtml)
{
    global $mailHote, $mailPort, $mailUser, $mailMdp, $mailNom;

    if (!file_exists(__DIR__ . "/PHPMailer/src/PHPMailer.php")) {
        return false; // PHPMailer pas encore installé
    }
    require_once __DIR__ . "/PHPMailer/src/Exception.php";
    require_once __DIR__ . "/PHPMailer/src/PHPMailer.php";
    require_once __DIR__ . "/PHPMailer/src/SMTP.php";

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $mailHote;
        $mail->SMTPAuth   = true;
        $mail->Username   = $mailUser;
        $mail->Password   = $mailMdp;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $mailPort;
        $mail->CharSet    = "UTF-8";

        $mail->setFrom($mailUser, $mailNom);
        $mail->addAddress($destinataire);
        $mail->isHTML(true);
        $mail->Subject = $sujet;
        $mail->Body    = $messageHtml;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
