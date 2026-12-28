<?php
if (PHP_SAPI !== "cli") {
    exit();
}
require_once __DIR__ . "/../Controller/BilanMeteo.php";
require_once __DIR__ . "/../Controller/EvolutionMeteo.php";
require_once __DIR__ . "/../Controller/QuestionMeteo.php";
require_once __DIR__ . "/../Controller/TransitionMeteo.php";
require_once __DIR__ . "/../Controller/LectureSentiment.php";
function expect(bool $condition, string $label): void
{
    if (!$condition) {
        throw new RuntimeException("Échec : " . $label);
    }
}
expect(
    QuestionMeteo::pour("ensoleille") !== QuestionMeteo::pour("orageux"),
    "question adaptée à chaque type de météo"
);
$today = new DateTimeImmutable("2026-01-02");
$entry = fn($date, $code) => [
    "jour" => $date,
    "humeur" => $code,
    "sentiment_nom" => "Test"
];
$entries = [
    $entry("2025-12-31", "pluvieux"),
    $entry("2026-01-01", "pluvieux"),
    $entry("2026-01-02", "ensoleille")
];
$b = BilanMeteo::calculer($entries, $today);
expect(
    $b["total"] === 3 &&
        $b["dominant"] === ["pluvieux"] &&
        $b["streak"] === 3 &&
        $b["badge"] !== null,
    "bilan et badge au changement d’année"
);
$b = BilanMeteo::calculer(
    [$entry("2026-01-02", "pluvieux"), $entry("2025-12-31", "ensoleille")],
    $today
);
expect(
    $b["streak"] === 1 && $b["badge"] === null && $b["dominant"] === [],
    "jour manquant et moins de 3 points"
);
$b = BilanMeteo::calculer(
    [
        $entry("2026-01-01", "pluvieux"),
        $entry("2025-12-31", "ensoleille"),
        $entry("2025-12-30", "brumeux")
    ],
    $today
);
expect(
    $b["streak"] === 3 && count($b["dominant"]) === 3,
    "hier poursuit la série et égalité explicite"
);
$b = BilanMeteo::calculer(
    [
        $entry("2025-12-31", "pluvieux"),
        $entry("2025-12-20", "pluvieux"),
        $entry("2026-01-03", "pluvieux")
    ],
    $today
);
expect(
    $b["total"] === 1 && $b["streak"] === 0,
    "dates hors période exclues et série expirée"
);
$week = [];
for ($i = 0; $i < 7; $i++) {
    $week[] = $entry(
        $today->modify("-" . $i . " days")->format("Y-m-d"),
        "nuageux"
    );
}
expect(
    BilanMeteo::calculer($week, $today)["badge"] === "Semaine complète",
    "badge 7 jours"
);
array_pop($week);
expect(
    BilanMeteo::calculer($week, $today)["badge"] ===
        "Trois jours de régularité",
    "badge recalculé après suppression"
);
echo "OK : bilan 7 jours, seuil, égalités, séries et recalcul des badges\n";
$catalogue = [
    ["id_sentiment" => 1, "nom" => "Joyeux", "actif" => 1],
    ["id_sentiment" => 2, "nom" => "Triste", "actif" => 1],
    ["id_sentiment" => 3, "nom" => "Calme", "actif" => 1]
];
$points = [
    [
        "jour" => "2026-01-02",
        "humeur" => "ensoleille",
        "id_sentiment" => 1,
        "sentiment_nom" => "Joyeux"
    ],
    [
        "jour" => "2026-01-01",
        "humeur" => "nuageux",
        "id_sentiment" => 1,
        "sentiment_nom" => "Joyeux"
    ],
    [
        "jour" => "2025-12-31",
        "humeur" => "pluvieux",
        "id_sentiment" => 2,
        "sentiment_nom" => "Triste"
    ],
    [
        "jour" => "2025-12-01",
        "humeur" => "orageux",
        "id_sentiment" => 2,
        "sentiment_nom" => "Triste"
    ]
];
$b = BilanMeteo::calculer($points, $today, $catalogue);
$feels = array_column($b["feelings"], null, "id");
expect(
    $feels[1]["count"] === 2 &&
        $feels[1]["percent"] === 66.7 &&
        $feels[2]["count"] === 1 &&
        $feels[3]["count"] === 0,
    "statistiques par sentiment, même si les images diffèrent"
);
$catalogue[0]["actif"] = 0;
$b = BilanMeteo::calculer($points, $today, $catalogue);
$feels = array_column($b["feelings"], null, "id");
expect(
    $feels[1]["count"] === 2,
    "sentiment retiré conservé dans les statistiques"
);
expect(
    BilanMeteo::calculer([], $today, $catalogue)["total"] === 0,
    "semaine vide"
);
$current = $points[0];
$past = $points;
expect(
    EvolutionMeteo::describe($current, $past)["kind"] === "continuity",
    "continuité sentiment malgré autre image"
);
$current["id_sentiment"] = 2;
$current["sentiment_nom"] = "Triste";
expect(
    EvolutionMeteo::describe($current, $past)["kind"] === "change",
    "changement entre jours consécutifs"
);
expect(
    EvolutionMeteo::describe($current, [$past[2]])["kind"] === "return",
    "pas de diagnostic de changement après un trou"
);
expect(
    EvolutionMeteo::describe($current, [])["kind"] === "first",
    "premier point"
);
echo "OK : fréquences par sentiment, archivage, pourcentages et récit émotionnel\n";
$jourReprise = new DateTimeImmutable("2026-01-10");
$point = fn($date, $id, $nom) => [
    "jour" => $date,
    "humeur" => "nuageux",
    "id_sentiment" => $id,
    "sentiment_nom" => $nom
];
expect(
    EvolutionMeteo::reprise([], $jourReprise) === null,
    "pas de message sans point"
);
expect(
    EvolutionMeteo::reprise(
        [$point("2026-01-10", 1, "Calme")],
        $jourReprise
    ) === null,
    "pas de message si le dernier point est aujourd’hui"
);
expect(
    EvolutionMeteo::reprise(
        [$point("2026-01-09", 1, "Calme")],
        $jourReprise
    ) === null,
    "hier reste un fil, pas une reprise"
);
expect(
    EvolutionMeteo::reprise(
        [$point("2026-01-08", 1, "Calme")],
        $jourReprise
    ) === null,
    "deux jours ne déclenchent pas le message"
);
$reprise = EvolutionMeteo::reprise(
    [$point("2026-01-07", 1, "Calme")],
    $jourReprise
);
expect(
    $reprise &&
        $reprise["kind"] === "return" &&
        $reprise["jours"] === 3 &&
        $reprise["title"] === "Bon retour dans votre carnet",
    "message neutre à partir de trois jours"
);
$sentimentsDemo = [
    ["id_sentiment" => 1, "nom" => "Calme", "actif" => 1],
    ["id_sentiment" => 2, "nom" => "Triste", "actif" => 1]
];
$deuxSemaines = [
    $point("2026-01-10", 1, "Calme"),
    $point("2026-01-09", 1, "Calme"),
    $point("2026-01-08", 1, "Calme"),
    $point("2026-01-02", 1, "Calme"),
    $point("2026-01-01", 2, "Triste"),
    $point("2025-12-20", 2, "Triste")
];
$cmp = BilanMeteo::comparer($deuxSemaines, $jourReprise, $sentimentsDemo);
$parNom = array_column($cmp["lignes"], null, "nom");
expect(
    $cmp["courant"]["start"] === "2026-01-04" &&
        $cmp["precedente"]["end"] === "2026-01-03",
    "les deux semaines se suivent sans se chevaucher"
);
expect(
    $parNom["Calme"]["courant"] === 3 &&
        $parNom["Calme"]["avant"] === 1 &&
        $parNom["Calme"]["delta"] === 2,
    "Calme : 3 fois cette semaine, 1 fois la semaine dernière"
);
expect(
    $parNom["Calme"]["phrase"] ===
        "Calme : 3 fois cette semaine, 1 fois la semaine dernière",
    "phrase de comparaison"
);
expect(
    $parNom["Triste"]["courant"] === 0 && $parNom["Triste"]["avant"] === 1,
    "la semaine précédente garde son sentiment"
);
expect(
    !isset($parNom["Inexistant"]),
    "un sentiment jamais choisi sur les deux semaines n’apparaît pas"
);
$suite = [
    $point("2026-01-01", 2, "Triste"),
    $point("2026-01-02", 1, "Calme"),
    $point("2026-01-03", 2, "Triste"),
    $point("2026-01-04", 1, "Calme"),
    $point("2026-01-05", 1, "Calme")
];
$matrice = TransitionMeteo::matrice($suite);
expect(
    $matrice["assez"] &&
        $matrice["liens"] === 4 &&
        in_array(
            "Après « Triste », vous choisissez le plus souvent « Calme ».",
            $matrice["phrases"],
            true
        ),
    "passage le plus fréquent après Triste"
);
expect(
    !in_array(
        "Après « Calme », vous choisissez le plus souvent « Calme ».",
        $matrice["phrases"],
        true
    ),
    "une égalité ne produit pas de phrase"
);
$trouee = [
    $point("2026-01-01", 2, "Triste"),
    $point("2026-01-03", 1, "Calme"),
    $point("2026-01-04", 1, "Calme"),
    $point("2026-01-05", 1, "Calme")
];
expect(
    TransitionMeteo::matrice($trouee)["liens"] === 2 &&
        TransitionMeteo::matrice([
            $point("2026-01-01", 1, "Calme"),
            $point("2026-01-02", 1, "Calme"),
            $point("2026-01-03", 1, "Calme")
        ])["assez"] === false,
    "jour manquant ignoré et seuil de points respecté"
);
echo "OK : reprise, comparaison des semaines et matrice de transitions\n";
$lecture = LectureSentiment::annoter([
    ["nom" => "Calme", "actif" => 1, "cartes_actives" => 1, "mes_choix" => 3],
    ["nom" => "Triste", "actif" => 1, "cartes_actives" => 1, "mes_choix" => 1],
    ["nom" => "Vide", "actif" => 1, "cartes_actives" => 0, "mes_choix" => 0],
    ["nom" => "Ancien", "actif" => 0, "cartes_actives" => 0, "mes_choix" => 1]
]);
$parNom = array_column($lecture, null, "nom");
expect(
    $parNom["Calme"]["principal"] === true &&
        $parNom["Calme"]["repere"] === "Le plus présent dans mon carnet",
    "un sentiment choisi au moins deux fois et plus que les autres est marqué"
);
expect(
    $parNom["Triste"]["repere"] === "Déjà dans mon carnet" &&
        $parNom["Vide"]["repere"] === "Pas encore illustré" &&
        $parNom["Ancien"]["repere"] === "Retiré des nouveaux choix",
    "les autres repères restent simples"
);
$egalite = LectureSentiment::annoter([
    ["nom" => "Calme", "actif" => 1, "cartes_actives" => 1, "mes_choix" => 2],
    ["nom" => "Triste", "actif" => 1, "cartes_actives" => 1, "mes_choix" => 2]
]);
expect(
    $egalite[0]["principal"] === false && $egalite[1]["principal"] === false,
    "une égalité ne désigne aucun sentiment"
);
$uneFois = LectureSentiment::annoter([
    ["nom" => "Calme", "actif" => 1, "cartes_actives" => 1, "mes_choix" => 1]
]);
expect(
    $uneFois[0]["principal"] === false &&
        $uneFois[0]["repere"] === "Déjà dans mon carnet",
    "un seul choix ne suffit pas à marquer le plus présent"
);
echo "OK : table sentiment, compteur personnel et repère unique\n";
