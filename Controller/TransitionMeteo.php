<?php
/** Passages d'un sentiment à un autre, uniquement entre deux jours consécutifs. */
final class TransitionMeteo
{
    public const MINIMUM_POINTS = 4;
    public const MINIMUM_LIENS = 2;

    public static function matrice(array $entries): array
    {
        $points = array_values($entries);
        usort($points, fn($a, $b) => strcmp($a["jour"], $b["jour"]));
        $links = [];
        $names = [];
        $liens = 0;
        for ($i = 1; $i < count($points); $i++) {
            $prev = $points[$i - 1];
            $next = $points[$i];
            $expected = (new DateTimeImmutable($prev["jour"]))
                ->modify("+1 day")
                ->format("Y-m-d");
            if ($next["jour"] !== $expected) {
                continue;
            }
            $from =
                (string) ($prev["id_sentiment"] ??
                    ($prev["sentiment_nom"] ?? $prev["humeur"]));
            $to =
                (string) ($next["id_sentiment"] ??
                    ($next["sentiment_nom"] ?? $next["humeur"]));
            $names[$from] = $prev["sentiment_nom"] ?? "Ancien sentiment";
            $names[$to] = $next["sentiment_nom"] ?? "Ancien sentiment";
            $links[$from][$to] = ($links[$from][$to] ?? 0) + 1;
            $liens++;
        }
        $assez =
            count($points) >= self::MINIMUM_POINTS &&
            $liens >= self::MINIMUM_LIENS;
        $paires = [];
        $phrases = [];
        foreach ($links as $from => $tos) {
            foreach ($tos as $to => $fois) {
                $paires[] = [
                    "de" => $names[$from],
                    "vers" => $names[$to],
                    "fois" => $fois
                ];
            }
            if (!$assez) {
                continue;
            }
            if (array_sum($tos) < 2) {
                continue;
            }
            $max = max($tos);
            $gagnants = array_keys(
                array_filter($tos, fn($fois) => $fois === $max)
            );
            if (count($gagnants) !== 1) {
                continue;
            }
            $phrases[] =
                "Après « " .
                $names[$from] .
                " », vous choisissez le plus souvent « " .
                $names[$gagnants[0]] .
                " ».";
        }
        usort(
            $paires,
            fn($a, $b) => $b["fois"] <=> $a["fois"] ?:
            strcmp($a["de"] . $a["vers"], $b["de"] . $b["vers"])
        );
        return [
            "assez" => $assez,
            "points" => count($points),
            "liens" => $liens,
            "paires" => $assez ? $paires : [],
            "phrases" => $phrases
        ];
    }
}
