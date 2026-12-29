<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../model/LoginLog.php';
require_once __DIR__ . '/../model/PasswordReset.php';
require_once __DIR__ . '/../helpers/validation.php';
require_once __DIR__ . '/../helpers/Mailer.php';
require_once __DIR__ . '/LoginLogController.php';
require_once __DIR__ . '/PasswordResetController.php';

/**
 * Contrôleur de la table user : lecture, CRUD, profil et actions d'administration.
 * Toutes les requêtes SQL sont ici (comme produitC dans le projet d'exemple).
 */
class UserController
{
    // =================================================================
    //  LECTURE
    // =================================================================
    public function findByEmail(string $email): ?array
    {
        $db = config::getConnexion();
        $st = $db->prepare('SELECT *, (verrouille_jusqua IS NOT NULL AND verrouille_jusqua > NOW()) AS est_verrouille
                            FROM user WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $db = config::getConnexion();
        $st = $db->prepare('SELECT * FROM user WHERE id_user = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function emailExists(string $email, int $exceptId = 0): bool
    {
        $db = config::getConnexion();
        $st = $db->prepare('SELECT COUNT(*) FROM user WHERE email = ? AND id_user <> ?');
        $st->execute([$email, $exceptId]);
        return (bool)$st->fetchColumn();
    }

    public function pseudoExists(string $pseudo, int $exceptId = 0): bool
    {
        $db = config::getConnexion();
        $st = $db->prepare('SELECT COUNT(*) FROM user WHERE pseudo = ? AND id_user <> ?');
        $st->execute([$pseudo, $exceptId]);
        return (bool)$st->fetchColumn();
    }

    public function all(string $search = '', string $role = ''): array
    {
        $db = config::getConnexion();
        $sql = 'SELECT * FROM user WHERE 1'; $p = [];
        if ($search !== '') {
            $sql .= ' AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR pseudo LIKE ?)';
            $p = ["%$search%", "%$search%", "%$search%", "%$search%"];
        }
        if ($role !== '') { $sql .= ' AND role = ?'; $p[] = $role; }
        $st = $db->prepare($sql . ' ORDER BY id_user DESC');
        $st->execute($p);
        return $st->fetchAll();
    }

    /** Recherche paginée (back office). Retourne [lignes, total] */
    public function search(string $search, string $role, int $page, int $perPage = 10): array
    {
        $db = config::getConnexion();
        $where = ' WHERE 1'; $p = [];
        if ($search !== '') { $where .= ' AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR pseudo LIKE ?)'; $p = array_fill(0, 4, "%$search%"); }
        if ($role !== '')   { $where .= ' AND role = ?'; $p[] = $role; }
        $c = $db->prepare('SELECT COUNT(*) FROM user' . $where); $c->execute($p);
        $total = (int)$c->fetchColumn();
        $off = max(0, ($page - 1) * $perPage);
        $st = $db->prepare('SELECT *, (verrouille_jusqua IS NOT NULL AND verrouille_jusqua > NOW()) AS est_verrouille FROM user' . $where . ' ORDER BY id_user DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$off);
        $st->execute($p);
        return [$st->fetchAll(), $total];
    }

    public function stats(): array
    {
        return config::getConnexion()->query(
            "SELECT COUNT(*) total,
                    COALESCE(SUM(role='utilisateur'),0) utilisateurs, COALESCE(SUM(role='medecin' AND statut='actif'),0) medecins,
                    COALESCE(SUM(role='admin'),0) admins, COALESCE(SUM(statut='en_attente'),0) en_attente,
                    COALESCE(SUM(statut='bloque'),0) bloques,
                    COALESCE(SUM(statut='desactive'),0) desactives, COALESCE(SUM(statut='refuse'),0) refuses FROM user")->fetch();
    }

    public function countAdmins(): int
    {
        return (int)config::getConnexion()->query('SELECT COUNT(*) FROM user WHERE role = "admin"')->fetchColumn();
    }

    /** Données personnelles d'un utilisateur (export RGPD) : jamais le hash du mot de passe */
    public function personalData(int $id): ?array
    {
        $u = $this->findById($id);
        if (!$u) return null;
        foreach (['mot_de_passe', 'tentatives_echec', 'verrouille_jusqua', 'motif_refus'] as $k) unset($u[$k]);
        return $u;
    }

    // =================================================================
    //  ÉCRITURE (le modèle User transporte les données)
    // =================================================================
    private function values(User $u): array
    {
        return [
            'nom'             => $u->getNom(),
            'prenom'          => $u->getPrenom(),
            'pseudo'          => $u->getPseudo(),
            'email'           => $u->getEmail(),
            'telephone'       => $u->getTelephone(),
            'date_naissance'  => $u->getDateNaissance(),
            'sexe'            => $u->getSexe(),
            'specialite'      => $u->getSpecialite(),
            'num_ordre'       => $u->getNumOrdre(),
            'contact_urgence' => $u->getContactUrgence(),
        ];
    }

    public function add(User $u): int
    {
        $db = config::getConnexion();
        $cols = array_merge(User::FIELDS, ['mot_de_passe', 'role', 'statut']);
        $vals = [];
        foreach ($this->values($u) as $v) $vals[] = ($v ?? '') !== '' ? $v : null;   // '' -> NULL (pseudo unique)
        $vals[] = password_hash($u->getMotDePasse(), PASSWORD_DEFAULT);
        $vals[] = $u->getRole();
        $vals[] = $u->getStatut();
        $st = $db->prepare('INSERT INTO user (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')');
        $st->execute($vals);
        return (int)$db->lastInsertId();
    }

    public function update(User $u): void
    {
        $db = config::getConnexion();
        $set = implode(',', array_map(fn($f) => "$f = ?", User::FIELDS));
        $vals = [];
        foreach ($this->values($u) as $v) $vals[] = ($v ?? '') !== '' ? $v : null;
        $vals[] = $u->getIdUser();
        $db->prepare("UPDATE user SET $set WHERE id_user = ?")->execute($vals);
    }

    /** Met à jour uniquement les coordonnées saisies dans le formulaire de rendez-vous. */
    public function updateAppointmentContact(int $id, string $nom, string $prenom, string $email, string $telephone): void
    {
        $st = config::getConnexion()->prepare('UPDATE user SET nom=?, prenom=?, email=?, telephone=? WHERE id_user=?');
        $st->execute([$nom, $prenom, $email, $telephone !== '' ? $telephone : null, $id]);
    }

    public function updateRoleStatut(int $id, string $role, string $statut): void
    {
        $db = config::getConnexion();
        if ($this->hasColumn('motif_refus')) {
            $db->prepare("UPDATE user SET role=?, statut=?, motif_refus = CASE WHEN ? = 'refuse' THEN motif_refus ELSE NULL END WHERE id_user=?")
               ->execute([$role, $statut, $statut, $id]);
        } else {
            $db->prepare('UPDATE user SET role=?, statut=? WHERE id_user=?')->execute([$role, $statut, $id]);
        }
    }

    public function setStatut(int $id, string $statut): void
    {
        config::getConnexion()->prepare('UPDATE user SET statut=? WHERE id_user=?')->execute([$statut, $id]);
    }

    public function setPhoto(int $id, ?string $file): void
    {
        config::getConnexion()->prepare('UPDATE user SET photo=? WHERE id_user=?')->execute([$file, $id]);
    }

    public function updatePassword(int $id, string $plain): void
    {
        config::getConnexion()->prepare('UPDATE user SET mot_de_passe=? WHERE id_user=?')
            ->execute([password_hash($plain, PASSWORD_DEFAULT), $id]);
    }

    public function delete(int $id): void
    {
        $u = $this->findById($id);
        config::getConnexion()->prepare('DELETE FROM user WHERE id_user = ?')->execute([$id]);
        if ($u) $this->rememberDeleted($u['email']);      // pour dire « compte supprimé » à la prochaine connexion
    }

    /** Admin : refuse l'inscription d'un médecin, avec un motif */
    public function refuse(int $id, string $motif): void
    {
        $db = config::getConnexion();
        if ($this->hasColumn('motif_refus')) {
            $db->prepare('UPDATE user SET statut = "refuse", motif_refus = ? WHERE id_user = ?')->execute([$motif, $id]);
        } else {
            $db->prepare('UPDATE user SET statut = "refuse" WHERE id_user = ?')->execute([$id]);
            error_log('TheQuietStorm: colonne user.motif_refus absente; exécuter sql/migration_v2.sql.');
        }
    }

    // =================================================================
    //  AUTHENTIFICATION : verrouillage après échecs
    // =================================================================
    public function touchLogin(int $id): void
    {
        config::getConnexion()->prepare('UPDATE user SET derniere_connexion = NOW(), tentatives_echec = 0, verrouille_jusqua = NULL WHERE id_user = ?')->execute([$id]);
    }

    public function recordFailure(int $id): void
    {
        $db = config::getConnexion();
        $db->prepare('UPDATE user SET tentatives_echec = tentatives_echec + 1 WHERE id_user = ?')->execute([$id]);
        $db->prepare('UPDATE user SET verrouille_jusqua = DATE_ADD(NOW(), INTERVAL 15 MINUTE), tentatives_echec = 0
                      WHERE id_user = ? AND tentatives_echec >= 5')->execute([$id]);
    }

    public function unlock(int $id): void
    {
        config::getConnexion()->prepare('UPDATE user SET tentatives_echec = 0, verrouille_jusqua = NULL WHERE id_user = ?')->execute([$id]);
    }

    public function resetFailures(int $id): void { $this->unlock($id); }

    // =================================================================
    //  COMPTES SUPPRIMÉS (empreinte SHA-256 de l'e-mail uniquement)
    // =================================================================
    private function emailHash(string $email): string { return hash('sha256', mb_strtolower(trim($email))); }

    private function ensureDeletedTable(): void
    {
        static $done = false;
        if ($done) return;
        config::getConnexion()->exec('CREATE TABLE IF NOT EXISTS compte_supprime (
            email_hash CHAR(64) NOT NULL PRIMARY KEY,
            supprime_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB');
        $done = true;
    }

    private function rememberDeleted(string $email): void
    {
        try {
            $this->ensureDeletedTable();
            config::getConnexion()->prepare('INSERT INTO compte_supprime (email_hash) VALUES (?) ON DUPLICATE KEY UPDATE supprime_le = NOW()')
                ->execute([$this->emailHash($email)]);
        } catch (Throwable $e) { error_log('TheQuietStorm: compte_supprime : ' . $e->getMessage()); }
    }

    public function wasDeleted(string $email): bool
    {
        try {
            $this->ensureDeletedTable();
            $st = config::getConnexion()->prepare('SELECT COUNT(*) FROM compte_supprime WHERE email_hash = ?');
            $st->execute([$this->emailHash($email)]);
            return (bool)$st->fetchColumn();
        } catch (Throwable $e) { error_log('TheQuietStorm: compte_supprime : ' . $e->getMessage()); return false; }
    }

    /** Compatibilité avec les anciennes bases : vérifie une colonne sans provoquer d'erreur SQL. */
    private function hasColumn(string $column): bool
    {
        static $cache = [];
        if (array_key_exists($column, $cache)) return $cache[$column];
        $st = config::getConnexion()->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
        $st->execute(['user', $column]);
        return $cache[$column] = ((int)$st->fetchColumn() > 0);
    }

    // =================================================================
    //  PROFIL (front)
    // =================================================================
    public function updateProfile(array $post): void
    {
        requireLogin(); checkCsrf();
        $id = currentUser()['id'];
        $cur = $this->findById($id);
        $d = postUserData($post);
        $d['role'] = $cur['role'];                         // le rôle ne peut pas être modifié ici
        $err = validateUserData($d, $id, false, $this);

        $new = (string)($post['nouveau_mdp'] ?? '');
        if ($new !== '') {
            if (!password_verify((string)($post['ancien_mdp'] ?? ''), $cur['mot_de_passe'])) $err[] = 'Ancien mot de passe incorrect.';
            if (!passwordStrong($new)) $err[] = 'Nouveau ' . lcfirst(PASSWORD_RULE_MSG);
        }
        if ($err) { flashErrors($err); redirect('view/front/profile.php'); }

        $u = User::fromArray($d);
        $u->setIdUser((int)$id);
        $this->update($u);
        if ($new !== '') $this->updatePassword((int)$id, $new);

        $_SESSION['user'] = array_merge($_SESSION['user'], [
            'nom' => $d['nom'], 'prenom' => $d['prenom'], 'email' => $d['email'],
            'pseudo' => $d['pseudo'] ?: null,
        ]);
        flash('success', 'Profil mis à jour.');
        redirect('view/front/profile.php');
    }

    public function updatePhoto(?array $f): void
    {
        requireLogin(); checkCsrf();
        if (!$f || $f['error'] !== UPLOAD_ERR_OK) { flash('error', 'Aucun fichier reçu.'); redirect('view/front/profile.php'); }
        if ($f['size'] > 2 * 1024 * 1024)         { flash('error', 'Image trop lourde (2 Mo max).'); redirect('view/front/profile.php'); }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if (!$ext)                                 { flash('error', 'Format accepté : JPG, PNG, WEBP.'); redirect('view/front/profile.php'); }

        $id = currentUser()['id']; $cur = $this->findById($id);
        $name = bin2hex(random_bytes(12)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/../assets/uploads/' . $name)) {
            flash('error', 'Impossible d\'enregistrer la photo.'); redirect('view/front/profile.php');
        }
        $this->deletePhotoFile($cur['photo']);
        $this->setPhoto((int)$id, $name);
        flash('success', 'Photo mise à jour.');
        redirect('view/front/profile.php');
    }

    public function deleteAccount(array $post): void
    {
        requireLogin(); checkCsrf();
        $id = currentUser()['id']; $cur = $this->findById($id);
        if ($cur['role'] === 'admin') { flash('error', 'Un administrateur ne peut pas supprimer son compte ici.'); redirect('view/front/profile.php'); }
        if (!password_verify((string)($post['mot_de_passe'] ?? ''), $cur['mot_de_passe'])) {
            flash('error', 'Mot de passe incorrect.'); redirect('view/front/profile.php');
        }
        $this->deletePhotoFile($cur['photo']);
        $this->delete((int)$id);
        logoutUser('Votre compte a été supprimé.');
        redirect('view/front/login.php');
    }

    /** Désactivation temporaire : se reconnecter avec son mot de passe réactive le compte. */
    public function deactivate(array $post): void
    {
        requireLogin(); checkCsrf();
        $id = currentUser()['id']; $cur = $this->findById($id);
        if ($cur['role'] === 'admin') { flash('error', 'Un administrateur ne peut pas désactiver son compte.'); redirect('view/front/profile.php'); }
        if (!password_verify((string)($post['mot_de_passe'] ?? ''), $cur['mot_de_passe'])) {
            flash('error', 'Mot de passe incorrect.'); redirect('view/front/profile.php');
        }
        $this->setStatut((int)$id, 'desactive');
        logoutUser('Votre compte est désactivé. Reconnectez-vous quand vous le souhaitez : il sera réactivé.');
        redirect('view/front/login.php');
    }

    public function exportMyData(int $id): never
    {
        requireLogin(); checkCsrf();
        $data = ['export_le' => date('c'), 'compte' => $this->personalData($id), 'connexions_recentes' => (new LoginLogController())->forUser($id, 50)];
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="mes_donnees_thequietstorm_' . date('Ymd') . '.json"');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    // =================================================================
    //  ADMIN : export CSV
    // =================================================================
    public function exportCsv(string $search, string $role): never
    {
        requireAdmin();
        $rows = $this->all($search, $role);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="utilisateurs_' . date('Ymd') . '.csv"');
        $out = fopen('php://output', 'w'); fwrite($out, "\xEF\xBB\xBF");
        // Les cellules qui commencent par = + - @ sont neutralisées (injection de formules Excel)
        $safe = fn($v) => is_string($v) && $v !== '' && strpos("=+-@\t\r", $v[0]) !== false ? "'" . $v : $v;
        fputcsv($out, ['ID','Nom','Prénom','Pseudo','Email','Téléphone','Rôle','Statut','Inscription','Dernière connexion'], ';');
        foreach ($rows as $r) fputcsv($out, array_map($safe, [$r['id_user'],$r['nom'],$r['prenom'],$r['pseudo'],$r['email'],$r['telephone'],$r['role'],$r['statut'],$r['date_inscription'],$r['derniere_connexion']]), ';');
        exit;
    }

    // =================================================================
    //  ADMIN : ajout / modification (user_form.php)
    // =================================================================
    public function save(array $post, int $id): void
    {
        requireAdmin(); checkCsrf();
        $me = currentUser()['id'];
        $d = postUserData($post);

        if ($id > 0) {
            $target = $this->findById($id);
            if (!$target) { flash('error', 'Utilisateur introuvable.'); redirect('view/back/users.php'); }

            $role = (string)($post['role'] ?? '');
            $statut = (string)($post['statut'] ?? '');
            $d['role'] = $role;
            $err = validateUserData($d, $id, false, $this);
            if (!validStatut($statut)) $err[] = 'Statut invalide.';
            if ($id === $me && ($role !== 'admin' || $statut !== 'actif')) $err[] = 'Vous ne pouvez pas modifier votre propre rôle ou statut.';
            $new = (string)($post['nouveau_mdp'] ?? '');
            if ($new !== '' && !passwordStrong($new)) $err[] = 'Nouveau ' . lcfirst(PASSWORD_RULE_MSG);
            if ($err) { flashErrors($err); redirect('view/back/user_form.php?id=' . $id); }

            $u = User::fromArray($d);
            $u->setIdUser($id);
            $this->update($u);
            $this->updateRoleStatut($id, $role, $statut);
            if ($new !== '') $this->updatePassword($id, $new);
            flash('success', 'Utilisateur modifié.');
        } else {
            $d['statut'] = (string)($post['statut'] ?? 'actif');
            $err = validateUserData($d, 0, true, $this);
            if (!validStatut($d['statut'])) $err[] = 'Statut invalide.';
            if ($err) { rememberOld($d); flashErrors($err); redirect('view/back/user_form.php'); }

            $this->add(User::fromArray($d));
            flash('success', 'Utilisateur ajouté.');
        }
        redirect('view/back/users.php');
    }

    // =================================================================
    //  ADMIN : actions depuis la liste / la fiche
    // =================================================================
    public function adminAction(string $action, array $post): void
    {
        requireAdmin();
        checkCsrf();
        $me = currentUser()['id'];
        $id = (int)($post['id_user'] ?? 0);
        $target = $id ? $this->findById($id) : null;
        if (!$target) { flash('error', 'Utilisateur introuvable.'); redirect('view/back/users.php'); }

        if ($action === 'delete') {
            if ($id === $me) flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            else {
                $this->deletePhotoFile($target['photo']);
                $this->delete($id);
                flash('success', 'Utilisateur supprimé.');
            }
        } elseif ($action === 'toggle') {
            if ($id === $me) flash('error', 'Vous ne pouvez pas bloquer votre propre compte.');
            elseif (!in_array($target['statut'], ['actif', 'bloque'], true)) flash('error', 'Seuls les comptes actifs peuvent être bloqués ou débloqués. Utilisez Réactiver pour un compte désactivé.');
            else {
                $this->setStatut($id, $target['statut'] === 'bloque' ? 'actif' : 'bloque');
                flash('success', $target['statut'] === 'bloque' ? 'Compte débloqué.' : 'Compte bloqué.');
            }
        } elseif ($action === 'approve') {
            if ($target['statut'] !== 'en_attente') flash('error', 'Ce compte n\'est pas en attente de validation.');
            else {
                $this->setStatut($id, 'actif');
                Mailer::send($target['email'], 'The Quiet Storm — Compte validé',
                    '<p>Bonjour ' . e($target['prenom']) . ',</p><p>Votre compte professionnel a été validé. Vous pouvez maintenant vous connecter.</p>');
                flash('success', 'Compte médecin validé.');
            }
        } elseif ($action === 'refuse') {
            $motif = trim((string)($post['motif'] ?? ''));
            $len = mb_strlen($motif);
            if ($target['statut'] !== 'en_attente') flash('error', 'Ce compte n\'est pas en attente de validation.');
            elseif ($len < 5 || $len > 255)         flash('error', 'Le motif du refus doit contenir de 5 à 255 caractères.');
            else {
                $this->refuse($id, $motif);
                Mailer::send($target['email'], 'The Quiet Storm — Inscription refusée',
                    '<p>Bonjour ' . e($target['prenom']) . ',</p><p>Votre inscription n\'a pas pu être validée.</p><p>Motif : ' . e($motif) . '</p>');
                flash('success', 'Inscription refusée, le médecin a été informé.');
            }
        } elseif ($action === 'unlock') {
            $this->unlock($id);
            flash('success', 'Compte déverrouillé : l\'utilisateur peut se reconnecter.');
        } elseif ($action === 'reactivate') {
            if ($id === $me) flash('error', 'Vous ne pouvez pas modifier le statut de votre propre compte ici.');
            elseif ($target['statut'] !== 'desactive') flash('error', 'Ce compte n\'est pas désactivé.');
            else { $this->setStatut($id, 'actif'); flash('success', 'Compte réactivé : l\'utilisateur peut se connecter.'); }
        } elseif ($action === 'sendReset') {
            if (in_array($target['statut'], ['bloque', 'refuse'], true)) flash('error', 'Impossible d\'envoyer un lien à un compte bloqué ou refusé.');
            else {
                $lien = (new PasswordResetController())->issue($target, 'admin');
                if ($lien === null) {
                    flash('error', 'Limite de 3 demandes par heure atteinte ou compte non autorisé.');
                } else {
                    flash('success', 'Lien de réinitialisation généré pour ' . $target['email'] . ' (valable ' . RESET_TOKEN_MINUTES . ' minutes).');
                }
            }
        } else {
            flash('error', 'Action inconnue.');
        }

        // Les boutons de la fiche détaillée renvoient vers la fiche, ceux de la liste vers la liste
        if (($post['back'] ?? '') === 'view' && $action !== 'delete') redirect('view/back/user_view.php?id=' . $id);
        redirect('view/back/users.php');
    }

    private function deletePhotoFile(?string $name): void
    {
        if ($name && is_file(__DIR__ . '/../assets/uploads/' . basename($name))) {
            @unlink(__DIR__ . '/../assets/uploads/' . basename($name));
        }
    }
}
