<?php
/** Connexion minimale : sert uniquement à distinguer l'utilisateur de l'administrateur. */
final class Account
{
    public function authenticate(string $email, string $password): ?array
    {
        $q = config::getConnexion()->prepare('SELECT id_user, role, mot_de_passe FROM user WHERE email = ?');
        $q->execute([$email]);
        $user = $q->fetch();
        return $user && password_verify($password, $user['mot_de_passe']) ? $user : null;
    }
}
