<?php

require_once __DIR__ . '/../membre3_bootstrap.php';

class Mailer
{
    // Fonction generale d'envoi
    public static function send($email, $subject, $message)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Simulation de l'envoi en local
        if (MAIL_MODE === 'log') {

            $content = "\n============================\n";
            $content .= "Date : " . date('Y-m-d H:i:s') . "\n";
            $content .= "Destinataire : " . $email . "\n";
            $content .= "Objet : " . $subject . "\n";
            $content .= "Message :\n" . $message . "\n";
            $content .= "============================\n";

            return file_put_contents(
                MAIL_LOG,
                $content,
                FILE_APPEND | LOCK_EX
            ) !== false;
        }

        // Envoi reel si le serveur mail est configure
        $headers = "From: noreply@thequietstorm.example\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        return mail(
            $email,
            $subject,
            $message,
            $headers
        );
    }

    // Envoyer le lien de reinitialisation
    public static function sendResetLink($email, $token)
    {
        $link = BASE_URL
            . "/Controller/AuthController.php?action=reset&token="
            . urlencode($token);

        $subject = "The Quiet Storm - Reinitialisation du mot de passe";

        $message = "Bonjour,\n\n";

        $message .= "Vous avez demande la reinitialisation "
            . "de votre mot de passe.\n\n";

        $message .= "Cliquez sur le lien suivant :\n";

        $message .= $link . "\n\n";

        $message .= "Ce lien expire apres 30 minutes "
            . "et ne peut etre utilise qu'une seule fois.\n\n";

        $message .= "Si vous n'etes pas a l'origine de cette "
            . "demande, ignorez cet email.\n\n";

        $message .= "L'equipe The Quiet Storm";

        return self::send(
            $email,
            $subject,
            $message
        );
    }

    // Envoyer une confirmation apres modification
    public static function sendConfirmation($email)
    {
        $subject = "The Quiet Storm - Mot de passe modifie";

        $message = "Bonjour,\n\n";

        $message .= "Votre mot de passe a ete modifie "
            . "avec succes.\n\n";

        $message .= "Si vous n'etes pas a l'origine de cette "
            . "modification, contactez notre equipe.\n\n";

        $message .= "L'equipe The Quiet Storm";

        return self::send(
            $email,
            $subject,
            $message
        );
    }
}