<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/LoginLog.php';

/** Contrôleur du journal des connexions (une ligne par tentative). */
class LoginLogController
{
    public function add(LoginLog $log): void
    {
        $db = config::getConnexion();
        $sql = 'INSERT INTO login_log (id_user, email_saisi, ip, succes) VALUES (?, ?, ?, ?)';
        $db->prepare($sql)->execute([
            $log->getIdUser(),
            mb_substr($log->getEmailSaisi(), 0, 100),
            $log->getIp(),
            (int)$log->isSucces(),
        ]);
    }

    public function latest(int $limit = 100): array
    {
        $db = config::getConnexion();
        return $db->query('SELECT * FROM login_log ORDER BY id_log DESC LIMIT ' . (int)$limit)->fetchAll();
    }

    /** Dernières connexions d'un utilisateur (fiche admin + export de ses données) */
    public function forUser(int $idUser, int $limit = 20): array
    {
        $db = config::getConnexion();
        $st = $db->prepare('SELECT date_log, ip, succes FROM login_log WHERE id_user = ? ORDER BY id_log DESC LIMIT ' . (int)$limit);
        $st->execute([$idUser]);
        return $st->fetchAll();
    }
}
