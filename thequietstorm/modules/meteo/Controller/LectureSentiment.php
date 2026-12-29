<?php
/** Lecture du catalogue sentiment pour l'utilisateur : compteur personnel et un seul repère. */
final class LectureSentiment
{
    public static function annoter(array $lignes): array
    {
        $max = 0;
        $leaders = 0;
        foreach ($lignes as $ligne) {
            $n = (int) $ligne["mes_choix"];
            if ($n > $max) {
                $max = $n;
                $leaders = 1;
            } elseif ($n === $max && $n > 0) {
                $leaders++;
            }
        }
        $dominant = $max >= 2 && $leaders === 1;
        foreach ($lignes as &$ligne) {
            $n = (int) $ligne["mes_choix"];
            $ligne["principal"] = $dominant && $n === $max;
            $ligne["repere"] = self::repere($ligne, $n);
        }
        unset($ligne);
        return $lignes;
    }

    private static function repere(array $ligne, int $n): string
    {
        if (!(int) $ligne["actif"]) {
            return "Retiré des nouveaux choix";
        }
        if ((int) $ligne["cartes_actives"] < 1) {
            return "Pas encore illustré";
        }
        if (!empty($ligne["principal"])) {
            return "Le plus présent dans mon carnet";
        }
        if ($n === 0) {
            return "Pas encore choisi";
        }
        return "Déjà dans mon carnet";
    }
}
