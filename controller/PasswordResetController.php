<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/PasswordReset.php';
require_once __DIR__ . '/../helpers/Mailer.php';

/** Contrôleur des demandes de réinitialisation de mot de passe. */
class PasswordResetController
{
    /** Compatibilité avec les bases créées avant l'ajout de la colonne origine. */
    private function hasOriginColumn(): bool
    {
        static $has = null;
        if ($has !== null) return $has;
        $st = config::getConnexion()->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'password_reset' AND COLUMN_NAME = 'origine'");
        return $has = ((int)$st->fetchColumn() > 0);
    }

    /** Membre 3 : limite globale par compte (demandes utilisateur et admin). */
    public function countRecent(int $idUser): int
    {
        $st = config::getConnexion()->prepare('SELECT COUNT(*) FROM password_reset WHERE id_user = ? AND date_creation >= DATE_SUB(NOW(), INTERVAL 1 HOUR)');
        $st->execute([$idUser]);
        return (int)$st->fetchColumn();
    }

    public function invalidateUser(int $idUser): void
    {
        config::getConnexion()->prepare('UPDATE password_reset SET utilise = 1 WHERE id_user = ? AND utilise = 0')->execute([$idUser]);
    }

    public function create(PasswordReset $reset): void
    {
        $db = config::getConnexion();
        if ($this->hasOriginColumn()) {
            $db->prepare('INSERT INTO password_reset (id_user, token_hash, origine, expire_le) VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL ' . (int)RESET_TOKEN_MINUTES . ' MINUTE))')
               ->execute([$reset->getIdUser(), $reset->getTokenHash(), $reset->getOrigine() === 'admin' ? 'admin' : 'user']);
        } else {
            $db->prepare('INSERT INTO password_reset (id_user, token_hash, expire_le) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ' . (int)RESET_TOKEN_MINUTES . ' MINUTE))')
               ->execute([$reset->getIdUser(), $reset->getTokenHash()]);
            error_log('TheQuietStorm: colonne password_reset.origine absente; exécuter sql/migration_v2.sql.');
        }
    }

    /** Crée un jeton à usage unique, stocke uniquement son hash et envoie le lien. */
    public function issue(array $u, string $origine = 'user'): ?string
    {
        $id = (int)$u['id_user'];
        $db = config::getConnexion();
        $token = bin2hex(random_bytes(32));
        try {
            $db->beginTransaction();
            // Même verrou que lors de la consommation : pas de deux demandes actives concurrentes.
            $st = $db->prepare('SELECT statut FROM user WHERE id_user = ? FOR UPDATE');
            $st->execute([$id]);
            $statut = $st->fetchColumn();
            if ($statut === false || in_array($statut, ['bloque', 'refuse'], true)
                || $this->countRecent($id) >= 3) {
                $db->rollBack();
                return null;
            }
            $this->invalidateUser($id);
            $this->create(new PasswordReset(null, $id, hash('sha256', $token), null, false, $origine));
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            throw $e;
        }

        $link = absoluteUrl('view/front/reset_password.php?token=' . $token);
        $intro = $origine === 'admin'
            ? 'Un administrateur a demandé la réinitialisation de votre mot de passe.'
            : 'Vous avez demandé la réinitialisation de votre mot de passe.';
        $sent = Mailer::send($u['email'], 'The Quiet Storm — Réinitialisation du mot de passe',
            '<p>Bonjour ' . e($u['prenom']) . ',</p><p>' . $intro . ' Pour choisir un nouveau mot de passe (lien valable '
            . RESET_TOKEN_MINUTES . ' minutes) : <a href="' . e($link) . '">' . e($link) . '</a></p>'
            . "<p>Si vous n'êtes pas à l'origine de cette demande, ignorez ce message.</p>");
        if (MAIL_MODE === 'log') $_SESSION['dev_link'] = $link;
        if (!$sent) error_log('TheQuietStorm: échec envoi/log du mail de réinitialisation pour ' . $u['email']);
        return $link;
    }

    /** Un compte désactivé peut réinitialiser son mot de passe ; seuls bloqué/refusé sont exclus. */
    public function findValid(string $tokenHash): ?array
    {
        $st = config::getConnexion()->prepare('SELECT r.* FROM password_reset r JOIN user u ON u.id_user = r.id_user
                                   WHERE r.token_hash = ? AND r.utilise = 0 AND r.expire_le > NOW()
                                   AND u.statut NOT IN ("bloque", "refuse")');
        $st->execute([$tokenHash]);
        return $st->fetch() ?: null;
    }

    /** Le jeton doit être valide au moment exact où il est consommé. */
    public function markUsed(int $idReset): bool
    {
        $st = config::getConnexion()->prepare('UPDATE password_reset SET utilise = 1 WHERE id_reset = ? AND utilise = 0 AND expire_le > NOW()');
        $st->execute([$idReset]);
        return $st->rowCount() === 1;
    }

    /** Historique des demandes : fonctionne aussi sur les anciennes bases sans origine. */
    public function latest(int $limit = 100): array
    {
        $origin = $this->hasOriginColumn() ? 'r.origine' : "'user' AS origine";
        return config::getConnexion()->query('SELECT r.id_reset, r.id_user, ' . $origin . ', r.utilise, r.date_creation, r.expire_le,
                                         (r.utilise = 0 AND r.expire_le > NOW()) AS en_cours, u.nom, u.prenom, u.email
                                  FROM password_reset r JOIN user u ON u.id_user = r.id_user
                                  ORDER BY r.id_reset DESC LIMIT ' . (int)$limit)->fetchAll();
    }
}
