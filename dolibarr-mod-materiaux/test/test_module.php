<?php
/**
 * Tests de base pour le module modMateriaux
 */

echo "=== Tests Module Materiaux ===\n\n";

$required_files = [
    'core/modules/modMateriaux.class.php',
    'class/materiaulot.class.php',
    'langs/fr_FR/materiaux.lang',
];

foreach ($required_files as $file) {
    $path = __DIR__ . '/../' . $file;
    echo (file_exists($path) ? "  ✓" : "  ✗") . " $file\n";
}

echo "\nVérification classe modMateriaux...\n";
if (file_exists(__DIR__ . '/../core/modules/modMateriaux.class.php')) {
    $content = file_get_contents(__DIR__ . '/../core/modules/modMateriaux.class.php');
    $checks = [
        'class modMateriaux' => 'Classe',
        'numero = 600003' => 'Numéro',
        'materiau_lot' => 'Table materiau_lot',
        'materiau_conso' => 'Table materiau_conso',
        'consommer' => 'Méthode consommer',
    ];
    foreach ($checks as $pattern => $label) {
        echo (strpos($content, $pattern) !== false ? "  ✓" : "  ✗") . " $label\n";
    }
}

echo "\n=== Tests terminés ===\n";
