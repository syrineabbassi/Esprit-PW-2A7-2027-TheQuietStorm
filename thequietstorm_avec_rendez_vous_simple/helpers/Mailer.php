<?php
require_once __DIR__ . '/../config.php';

/**
 * Envoi d'e-mails SANS dépendance (pas besoin de Composer / PHPMailer) : client SMTP natif.
 *
 * MAIL_MODE = 'log'  : développement. Le mail est écrit dans storage/mail.log (et le lien s'affiche à l'écran).
 * MAIL_MODE = 'smtp' : envoi réel (Gmail : smtp.gmail.com, 587, 'tls', mot de passe d'application).
 *                      Si le SMTP échoue, le mail est quand même écrit dans storage/mail.log avec la cause de l'erreur.
 */
class Mailer {
    public static function send(string $to, string $subject, string $html): bool {
        $to      = str_replace(["\r", "\n"], '', $to);          // anti injection d'en-têtes
        $subject = str_replace(["\r", "\n"], '', $subject);
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) return false;

        if (MAIL_MODE === 'smtp') {
            try { return self::smtp($to, $subject, $html); }
            catch (Throwable $e) {
                error_log('Mailer: ' . $e->getMessage());
                self::log($to, $subject, $html, 'ERREUR SMTP : ' . $e->getMessage());
                return false;
            }
        }
        return self::log($to, $subject, $html);
    }

    private static function log(string $to, string $subject, string $html, string $note = ''): bool {
        $dir = __DIR__ . '/../storage';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $line = '[' . date('Y-m-d H:i:s') . "] TO: $to | SUBJECT: $subject" . ($note ? " | $note" : '') . "\n"
              . strip_tags(str_replace(['</p>', '<br>'], "\n", $html), '<a>') . "\n" . str_repeat('-', 60) . "\n";
        return @file_put_contents($dir . '/mail.log', $line, FILE_APPEND | LOCK_EX) !== false;
    }

    private static function smtp(string $to, string $subject, string $html): bool {
        $secure = SMTP_SECURE;                                    // 'tls' (STARTTLS) | 'ssl' | 'none'
        $ctx = stream_context_create(['ssl' => [
            'verify_peer' => SMTP_VERIFY_PEER, 'verify_peer_name' => SMTP_VERIFY_PEER, 'peer_name' => SMTP_HOST,
        ]]);
        $fp = @stream_socket_client(($secure === 'ssl' ? 'ssl://' : 'tcp://') . SMTP_HOST . ':' . SMTP_PORT,
                                    $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);
        if (!$fp) throw new RuntimeException("connexion à " . SMTP_HOST . ':' . SMTP_PORT . " impossible ($errstr)");
        stream_set_timeout($fp, 15);

        $read = function () use ($fp): string {
            $out = '';
            while (($l = fgets($fp, 1024)) !== false) { $out .= $l; if (strlen($l) < 4 || $l[3] === ' ') break; }
            return $out;
        };
        $cmd = function (string $c, array $ok) use ($fp, $read): string {
            if ($c !== '') fwrite($fp, $c . "\r\n");
            $r = $read();
            if (!in_array((int)substr($r, 0, 3), $ok, true)) throw new RuntimeException('réponse SMTP inattendue : ' . trim($r));
            return $r;
        };

        try {
            $cmd('', [220]);
            $me = preg_replace('/[^A-Za-z0-9.\-]/', '', $_SERVER['SERVER_NAME'] ?? 'localhost') ?: 'localhost';
            $cmd("EHLO $me", [250]);
            if ($secure === 'tls') {
                $cmd('STARTTLS', [220]);
                if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new RuntimeException('négociation TLS refusée');
                $cmd("EHLO $me", [250]);
            }
            if (SMTP_USER !== '') {
                $cmd('AUTH LOGIN', [334]);
                $cmd(base64_encode(SMTP_USER), [334]);
                $cmd(base64_encode(SMTP_PASS), [235]);
            }
            $cmd('MAIL FROM:<' . MAIL_FROM . '>', [250]);
            $cmd('RCPT TO:<' . $to . '>', [250, 251]);
            $cmd('DATA', [354]);

            $enc = fn(string $s) => '=?UTF-8?B?' . base64_encode($s) . '?=';
            $headers = [
                'Date: ' . date('r'),
                'From: ' . $enc('The Quiet Storm') . ' <' . MAIL_FROM . '>',
                'To: <' . $to . '>',
                'Subject: ' . $enc($subject),
                'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $me . '>',
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
            ];
            // base64 : aucune ligne ne peut commencer par "." (pas besoin de dot-stuffing)
            fwrite($fp, implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($html), 76, "\r\n") . "\r\n.\r\n");
            $r = $read();
            if ((int)substr($r, 0, 3) !== 250) throw new RuntimeException('message refusé : ' . trim($r));
            @fwrite($fp, "QUIT\r\n");
            return true;
        } finally {
            if (is_resource($fp)) fclose($fp);
        }
    }
}
