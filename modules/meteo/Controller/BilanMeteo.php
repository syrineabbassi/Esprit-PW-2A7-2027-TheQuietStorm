<?php
/** Calculs métier purs : aucune écriture et aucune interprétation médicale. */
final class BilanMeteo
{
    public static function calculer(
        array $entries,
        ?DateTimeImmutable $today = null,
        array $sentiments = []
    ): array {
        $today = ($today ?? new DateTimeImmutable("today"))->setTime(0, 0);
        $start = $today->modify("-6 days")->format("Y-m-d");
        $end = $today->format("Y-m-d");
        $byDay = [];
        foreach ($entries as $entry) {
            if ($entry["jour"] >= $start && $entry["jour"] <= $end) {
                $byDay[$entry["jour"]] = $entry;
            }
        }
        ksort($byDay);
        $counts = [];
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $today->modify("-" . (6 - $i) . " days")->format("Y-m-d");
            $entry = $byDay[$date] ?? null;
            $days[] = ["date" => $date, "entry" => $entry];
            if ($entry) {
                $code = $entry["humeur"];
                $counts[$code] = ($counts[$code] ?? 0) + 1;
            }
        }
        $total = count($byDay);
        $dominant = [];
        if ($total >= 3) {
            $max = max($counts);
            foreach ($counts as $code => $count) {
                if ($count === $max) {
                    $dominant[] = $code;
                }
            }
        }
        // Une série reste en cours si le dernier point date d'hier et que celui d'aujourd'hui manque.
        $cursor = isset($byDay[$end]) ? $today : $today->modify("-1 day");
        $streak = 0;
        while (
            $cursor->format("Y-m-d") >= $start &&
            isset($byDay[$cursor->format("Y-m-d")])
        ) {
            $streak++;
            $cursor = $cursor->modify("-1 day");
        }
        $badge =
            $streak >= 7
                ? "Semaine complète"
                : ($streak >= 3
                    ? "Trois jours de régularité"
                    : null);
        // Grouper sur le sentiment enregistré, jamais sur celui actuellement associé à l'image.
        $feelings = [];
        foreach ($sentiments as $sentiment) {
            if ($sentiment["actif"]) {
                $feelings[(string) $sentiment["id_sentiment"]] = [
                    "id" => $sentiment["id_sentiment"],
                    "nom" => $sentiment["nom"],
                    "count" => 0
                ];
            }
        }
        foreach ($byDay as $entry) {
            $key =
                (string) ($entry["id_sentiment"] ??
                    ($entry["sentiment_nom"] ?? $entry["humeur"]));
            if (!isset($feelings[$key])) {
                $feelings[$key] = [
                    "id" => $entry["id_sentiment"] ?? 0,
                    "nom" => $entry["sentiment_nom"] ?? "Ancien sentiment",
                    "count" => 0
                ];
            }
            $feelings[$key]["count"]++;
        }
        foreach ($feelings as &$feeling) {
            $feeling["percent"] = $total
                ? round((100 * $feeling["count"]) / $total, 1)
                : 0;
        }
        unset($feeling);
        uasort(
            $feelings,
            fn($a, $b) => $b["count"] <=> $a["count"] ?:
            strcmp($a["nom"], $b["nom"])
        );
        return [
            "start" => $start,
            "end" => $end,
            "days" => $days,
            "total" => $total,
            "counts" => $counts,
            "dominant" => $dominant,
            "streak" => $streak,
            "badge" => $badge,
            "feelings" => array_values($feelings)
        ];
    }

    /** Deux appels à calculer : les 7 jours courants, puis les 7 jours juste avant. */
    public static function comparer(
        array $entries,
        ?DateTimeImmutable $today = null,
        array $sentiments = []
    ): array {
        $today = ($today ?? new DateTimeImmutable("today"))->setTime(0, 0);
        $current = self::calculer($entries, $today, $sentiments);
        $previous = self::calculer(
            $entries,
            $today->modify("-7 days"),
            $sentiments
        );
        $rows = [];
        foreach (
            ["avant" => $previous, "courant" => $current]
            as $slot => $bilan
        ) {
            foreach ($bilan["feelings"] as $feeling) {
                $id =
                    (string) ($feeling["id"] !== 0 && $feeling["id"] !== "0"
                        ? $feeling["id"]
                        : $feeling["nom"]);
                if (!isset($rows[$id])) {
                    $rows[$id] = [
                        "id" => $feeling["id"],
                        "nom" => $feeling["nom"],
                        "avant" => 0,
                        "courant" => 0
                    ];
                }
                $rows[$id][$slot] = (int) $feeling["count"];
                if (
                    ($feeling["nom"] ?? "") !== "" &&
                    $feeling["nom"] !== "Ancien sentiment"
                ) {
                    $rows[$id]["nom"] = $feeling["nom"];
                }
            }
        }
        $lignes = array_values(
            array_filter(
                $rows,
                fn($row) => $row["avant"] > 0 || $row["courant"] > 0
            )
        );
        usort(
            $lignes,
            fn($a, $b) => $b["courant"] <=> $a["courant"] ?:
            $b["avant"] <=> $a["avant"] ?:
            strcmp($a["nom"], $b["nom"])
        );
        foreach ($lignes as &$row) {
            $row["delta"] = $row["courant"] - $row["avant"];
            $row["phrase"] =
                $row["nom"] .
                " : " .
                $row["courant"] .
                " fois cette semaine, " .
                $row["avant"] .
                " fois la semaine dernière";
        }
        unset($row);
        return [
            "courant" => [
                "start" => $current["start"],
                "end" => $current["end"],
                "total" => $current["total"]
            ],
            "precedente" => [
                "start" => $previous["start"],
                "end" => $previous["end"],
                "total" => $previous["total"]
            ],
            "lignes" => $lignes
        ];
    }
}
