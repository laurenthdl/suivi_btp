<?php
/**
 * Tests de base pour le module modPointage
 */

echo "=== Tests Module Pointage ===\n\n";

$required_files = [
    'core/modules/modPointage.class.php',
    'class/pointage.class.php',
    'langs/fr_FR/pointage.lang',
];

foreach ($required_files as $file) {
    $path = __DIR__ . '/../' . $file;
    if (file_exists($path)) {
        echo "  ✓ $file existe\n";
    } else {
        echo "  ✗ $file MANQUANT\n";
    }
}

echo "\nTest syntaxique...\n";
foreach ($required_files as $file) {
    $path = __DIR__ . '/../' . $file;
    if (file_exists($path)) {
        $output = [];
        $return = 0;
        exec("php -l " . escapeshellarg($path) . " 2>&1", $output, $return);
        if ($return === 0) {
            echo "  ✓ $file - OK\n";
        } else {
            echo "  ✗ $file - ERREUR\n";
        }
    }
}

echo "\nVérification classe modPointage...\n";
if (file_exists(__DIR__ . '/../core/modules/modPointage.class.php')) {
    $content = file_get_contents(__DIR__ . '/../core/modules/modPointage.class.php');
    $checks = [
        'class modPointage' => 'Classe',
        'numero = 600002' => 'Numéro',
        'pointage' => 'Table pointage',
        'latitude' => 'Champ latitude',
        'longitude' => 'Champ longitude',
        'photo' => 'Champ photo',
    ];
    foreach ($checks as $pattern => $label) {
        echo (strpos($content, $pattern) !== false ? "  ✓" : "  ✗") . " $label\n";
    }
}

echo "\nVérification classe Pointage...\n";
if (file_exists(__DIR__ . '/../class/pointage.class.php')) {
    $content = file_get_contents(__DIR__ . '/../class/pointage.class.php');
    $checks = [
        'class Pointage' => 'Classe',
        'checkHorsPerimetre' => 'Méthode checkHorsPerimetre()',
    ];
    foreach ($checks as $pattern => $label) {
        echo (strpos($content, $pattern) !== false ? "  ✓" : "  ✗") . " $label\n";
    }
}

echo "\n=== Tests terminés ===\n";
