<?php
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/CategorieC.php';
exigerAdmin();

$format = $_GET['format'] ?? '';
if (!in_array($format, ['csv', 'pdf'], true)) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Format d’export invalide.';
    exit;
}

$categories = (new CategorieC())->listeCategories();

if ($format === 'csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="categories.csv"');
    header('Cache-Control: no-store, no-cache, must-revalidate');

    $output = fopen('php://output', 'wb');
    if ($output === false) {
        throw new RuntimeException('Impossible de créer le fichier CSV.');
    }

    fwrite($output, "\xEF\xBB\xBF");
    fputcsv($output, ['Icône', 'Catégorie', 'Description', 'Nombre d’exercices'], ';', '"', '\\');
    $safeCsv = static function ($value) {
        $value = (string) $value;
        return preg_match('/^[\t\r ]*[=+\-@]/', $value) ? "'" . $value : $value;
    };
    foreach ($categories as $categorie) {
        fputcsv($output, [
            $safeCsv($categorie['icone'] ?? ''),
            $safeCsv($categorie['nom_categorie']),
            $safeCsv($categorie['description'] ?? ''),
            (int) $categorie['nb_exercices']
        ], ';', '"', '\\');
    }
    fclose($output);
    exit;
}

function categoryPdfText($text)
{
    $encoded = iconv('UTF-8', 'Windows-1252//TRANSLIT', $text);
    if ($encoded === false) {
        throw new RuntimeException('Impossible d’encoder le texte pour le PDF.');
    }
    return $encoded;
}

function categoryPdfEscape($text)
{
    return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
}

$lines = [
    ['text' => 'Liste des categories - THE QUIET STORM', 'size' => 18],
    ['text' => 'Export du ' . date('d/m/Y H:i'), 'size' => 10],
    ['text' => '', 'size' => 10],
    ['text' => 'Categorie | Nombre d exercices | Description', 'size' => 12]
];

foreach ($categories as $categorie) {
    $nom = trim(preg_replace('/\s+/', ' ', $categorie['nom_categorie']));
    $description = trim(preg_replace('/\s+/', ' ', $categorie['description'] ?? ''));
    $entete = categoryPdfText($nom . ' | ' . (int) $categorie['nb_exercices'] . ' exercice(s)');
    foreach (explode("\n", wordwrap($entete, 88, "\n", true)) as $ligne) {
        $lines[] = ['text' => $ligne, 'size' => 11];
    }
    if ($description !== '') {
        $texteDescription = categoryPdfText('Description: ' . $description);
        foreach (explode("\n", wordwrap($texteDescription, 88, "\n", true)) as $ligne) {
            $lines[] = ['text' => $ligne, 'size' => 10];
        }
    }
    $lines[] = ['text' => '', 'size' => 10];
}

$pages = [[]];
foreach ($lines as $line) {
    $lastPage = count($pages) - 1;
    if (count($pages[$lastPage]) >= 48) {
        $pages[] = [
            ['text' => 'Liste des categories (suite)', 'size' => 14],
            ['text' => '', 'size' => 10]
        ];
        $lastPage++;
    }
    $pages[$lastPage][] = $line;
}

$objects = [
    1 => '<< /Type /Catalog /Pages 2 0 R >>'
];
$pageReferences = [];
$fontId = 3 + count($pages) * 2;

foreach ($pages as $index => $pageLines) {
    $pageId = 3 + $index * 2;
    $contentId = $pageId + 1;
    $pageReferences[] = $pageId . ' 0 R';

    $content = '';
    $y = 790;
    foreach ($pageLines as $line) {
        $content .= 'BT /F1 ' . $line['size'] . ' Tf 50 ' . $y . ' Td ('
            . categoryPdfEscape($line['text']) . ") Tj ET\n";
        $y -= 15;
    }

    $objects[$pageId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] '
        . '/Resources << /Font << /F1 ' . $fontId . ' 0 R >> >> /Contents ' . $contentId . ' 0 R >>';
    $objects[$contentId] = '<< /Length ' . strlen($content) . " >>\nstream\n"
        . $content . "endstream";
}

$objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $pageReferences)
    . '] /Count ' . count($pages) . ' >>';
$objects[$fontId] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
ksort($objects);

$pdf = "%PDF-1.4\n";
$offsets = [0];
foreach ($objects as $id => $object) {
    $offsets[$id] = strlen($pdf);
    $pdf .= $id . " 0 obj\n" . $object . "\nendobj\n";
}

$xrefOffset = strlen($pdf);
$objectCount = max(array_keys($objects));
$pdf .= "xref\n0 " . ($objectCount + 1) . "\n0000000000 65535 f \n";
for ($id = 1; $id <= $objectCount; $id++) {
    $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
}
$pdf .= 'trailer << /Size ' . ($objectCount + 1) . " /Root 1 0 R >>\n"
    . "startxref\n" . $xrefOffset . "\n%%EOF";

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="categories.pdf"');
header('Content-Length: ' . strlen($pdf));
header('Cache-Control: no-store, no-cache, must-revalidate');
echo $pdf;
