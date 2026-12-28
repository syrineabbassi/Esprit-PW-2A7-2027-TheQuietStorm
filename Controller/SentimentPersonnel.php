<?php
/** Fiche personnelle calculée uniquement depuis le journal de son propriétaire. */
final class SentimentPersonnel
{
    public static function resume(
        int $id,
        array $entries,
        ?DateTimeImmutable $today = null
    ): array {
        $today = ($today ?? new DateTimeImmutable("today"))->setTime(0, 0);
        $end = $today->format("Y-m-d");
        $start = $today->modify("-6 days")->format("Y-m-d");
        $own = array_values(
            array_filter(
                $entries,
                fn($e) => (int) $e["id_sentiment"] === $id && $e["jour"] <= $end
            )
        );
        usort($own, fn($a, $b) => strcmp($b["jour"], $a["jour"]));
        $week = array_filter($own, fn($e) => $e["jour"] >= $start);
        return [
            "total" => count($own),
            "semaine" => count($week),
            "derniere" => $own[0]["jour"] ?? null,
            "entries" => $own
        ];
    }
}
