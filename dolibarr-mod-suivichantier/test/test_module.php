<?php
/**
 * Tests de base pour le module modSuivichantier
 * À exécuter dans un environnement Dolibarr configuré
 */

// Simulation d'un test basique pour vérifier la structure
echo "=== Tests Module Suivichantier ===\n\n";

// Test 1: Vérifier l'existence des fichiers
echo "Test 1: Vérification des fichiers...\n";
$required_files = [
    'core/modules/modSuivichantier.class.php',
    'class/chantierstep.class.php',
    'langs/fr_FR/suivichantier.lang',
];

foreach ($required_files as $file) {
    $path = __DIR__ . '/../' . $file;
    if (file_exists($path)) {
        echo "  ✓ $file existe\n";
    } else {
        echo "  ✗ $file MANQUANT\n";
    }
}

// Test 2: Vérifier la syntaxe PHP
echo "\nTest 2: Vérification syntaxique...\n";
foreach ($required_files as $file) {
    $path = __DIR__ . '/../' . $file;
    if (file_exists($path)) {
        $output = [];
        $return = 0;
        exec("php -l " . escapeshellarg($path) . " 2>&1", $output, $return);
        if ($return === 0) {
            echo "  ✓ $file - Syntaxe OK\n";
        } else {
            echo "  ✗ $file - ERREUR SYNTAXE\n";
            foreach ($output as $line) {
                echo "    $line\n";
            }
        }
    }
}

// Test 3: Vérifier la structure de la classe
echo "\nTest 3: Vérification de la classe modSuivichantier...\n";
if (file_exists(__DIR__ . '/../core/modules/modSuivichantier.class.php')) {
    $content = file_get_contents(__DIR__ . '/../core/modules/modSuivichantier.class.php');
    
    $checks = [
        'class modSuivichantier' => 'Classe définie',
        'numero = 600001' => 'Numéro de module',
        'rights_class' => 'Droits définis',
        'init(' => 'Méthode init()',
        'remove(' => 'Méthode remove()',
        'chantier_step' => 'Table chantier_step',
        'chantier_budget' => 'Table chantier_budget',
    ];
    
    foreach ($checks as $pattern => $label) {
        if (strpos($content, $pattern) !== false) {
            echo "  ✓ $label présent\n";
        } else {
            echo "  ✗ $label MANQUANT\n";
        }
    }
}

// Test 4: Vérifier la classe ChantierStep
echo "\nTest 4: Vérification de la classe ChantierStep...\n";
if (file_exists(__DIR__ . '/../class/chantierstep.class.php')) {
    $content = file_get_contents(__DIR__ . '/../class/chantierstep.class.php');
    
    $checks = [
        'class ChantierStep' => 'Classe définie',
        'table_element' => 'Table élément',
        'create(' => 'Méthode create()',
        'fetch(' => 'Méthode fetch()',
        'update(' => 'Méthode update()',
        'delete(' => 'Méthode delete()',
        'getBudgetForProject' => 'Méthode getBudgetForProject()',
    ];
    
    foreach ($checks as $pattern => $label) {
        if (strpos($content, $pattern) !== false) {
            echo "  ✓ $label présent\n";
        } else {
            echo "  ✗ $label MANQUANT\n";
        }
    }
}

echo "\n=== Tests terminés ===\n";
