<?php
final class UserC
{
    public function verifierConnexion(string $email, string $password): ?array
    {
        $requete = db()->prepare(
            "SELECT id_user,role,mot_de_passe 
                FROM user 
                WHERE email=?"
        );
        $requete->execute([$email]);
        $user = $requete->fetch();
        return $user && password_verify($password, $user["mot_de_passe"])
            ? $user
            : null;
    }
}
