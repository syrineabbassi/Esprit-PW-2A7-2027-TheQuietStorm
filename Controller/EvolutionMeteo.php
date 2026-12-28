<?php
/** Récit du choix, sans hiérarchie entre sentiments et sans diagnostic. */
final class EvolutionMeteo
{
    public static function describe(array $current, array $entries): array
    {
        $past = array_values(
            array_filter($entries, fn($e) => $e["jour"] < $current["jour"])
        );
        usort($past, fn($a, $b) => strcmp($b["jour"], $a["jour"]));
        $previous = $past[0] ?? null;
        if (!$previous) {
            return [
                "kind" => "first",
                "title" => "Un premier repère",
                "text" =>
                    "Ce point ouvre votre carnet émotionnel. Il servira de repère pour vos prochains choix.",
                "previous" => null,
                "run" => 1
            ];
        }
        $yesterday = (new DateTimeImmutable($current["jour"]))
            ->modify("-1 day")
            ->format("Y-m-d");
        if ($previous["jour"] !== $yesterday) {
            return [
                "kind" => "return",
                "title" => "Un nouveau départ après une pause",
                "text" =>
                    "Votre dernier point date du " .
                    $previous["jour"] .
                    ". Aucun changement quotidien n’est déduit des journées sans point.",
                "previous" => $previous,
                "run" => 1
            ];
        }
        if (
            (int) $previous["id_sentiment"] !== (int) $current["id_sentiment"]
        ) {
            return [
                "kind" => "change",
                "title" => "Un autre sentiment aujourd’hui",
                "text" =>
                    "Vous passez de « " .
                    ($previous["sentiment_nom"] ?? "ancien sentiment") .
                    " » à « " .
                    ($current["sentiment_nom"] ?? "votre nouveau choix") .
                    " ». Ce changement décrit vos choix, sans les juger.",
                "previous" => $previous,
                "run" => 1
            ];
        }
        $run = 1;
        $cursor = $yesterday;
        foreach ($past as $entry) {
            if (
                $entry["jour"] !== $cursor ||
                (int) $entry["id_sentiment"] !== (int) $current["id_sentiment"]
            ) {
                break;
            }
            $run++;
            $cursor = (new DateTimeImmutable($cursor))
                ->modify("-1 day")
                ->format("Y-m-d");
        }
        return [
            "kind" => "continuity",
            "title" =>
                $run >= 3
                    ? "Un sentiment qui se répète"
                    : "Dans la continuité d’hier",
            "text" =>
                "Vous avez choisi ce même sentiment pendant " .
                $run .
                " jours consécutifs. Votre note peut préciser ce qui reste semblable ou ce qui change.",
            "previous" => $previous,
            "run" => $run
        ];
    }

    /** Message d'accueil si le dernier point date d'au moins 3 jours. Réutilise le cas « return ». */
    public static function reprise(
        array $entries,
        ?DateTimeImmutable $today = null
    ): ?array {
        $today = ($today ?? new DateTimeImmutable("today"))->setTime(0, 0);
        $jours = array_column($entries, "jour");
        if (!$jours) {
            return null;
        }
        rsort($jours);
        if ($jours[0] >= $today->format("Y-m-d")) {
            return null;
        }
        $story = self::describe(
            [
                "jour" => $today->format("Y-m-d"),
                "id_sentiment" => 0,
                "sentiment_nom" => ""
            ],
            $entries
        );
        if (
            ($story["kind"] ?? "") !== "return" ||
            empty($story["previous"]["jour"])
        ) {
            return null;
        }
        $gap = (int) $today->diff(
            new DateTimeImmutable($story["previous"]["jour"])
        )->days;
        if ($gap < 3) {
            return null;
        }
        return [
            "kind" => "return",
            "title" => "Bon retour dans votre carnet",
            "text" =>
                "Votre dernier point date du " .
                $story["previous"]["jour"] .
                ". Vous pouvez choisir une image pour aujourd’hui, simplement si vous le souhaitez. Les jours sans point ne sont pas interprétés.",
            "previous" => $story["previous"],
            "jours" => $gap
        ];
    }
}
