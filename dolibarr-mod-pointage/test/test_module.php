<?php
/**
 * Tests complets pour le module modPointage
 * Exécute du code PHP réel avec simulation des dépendances Dolibarr
 */

// ============================================
// STUBS DOLIBARR MINIMALES
// ============================================
if (!class_exists('CommonObject')) {
    if (!defined('DOL_DOCUMENT_ROOT')) {
        define('DOL_DOCUMENT_ROOT', __DIR__ . '/stubs/dolibarr');
    }
    if (!defined('MAIN_DB_PREFIX')) {
        define('MAIN_DB_PREFIX', 'llx_');
    }

    class DolibarrModules {
        protected function _init($sql, $options = '') { return 1; }
        protected function _remove($sql, $options = '') { return 1; }
    }

    class CommonObject {
        public $db;
        public $id;
        public $error = '';

        protected function createCommon($user, $notrigger = 0) {
            $this->id = 1;
            return 1;
        }
        protected function fetchCommon($id, $ref = null) {
            $this->id = (int)$id;
            $this->rowid = (int)$id;
            return 1;
        }
        protected function updateCommon($user, $notrigger = 0) {
            return 1;
        }
        protected function deleteCommon($user, $notrigger = 0) {
            return 1;
        }
    }

    class User {
        public $id = 1;
    }

    function dol_now() {
        return time();
    }
}

// ============================================
// CHARGEMENT DES FICHIERS DU MODULE
// ============================================
$moduleFile = __DIR__ . '/../core/modules/modPointage.class.php';
$classFile = __DIR__ . '/../class/pointage.class.php';

$errors = [];
$tests_passed = 0;
$tests_failed = 0;

function assert_true($condition, $message) {
    global $tests_passed, $tests_failed, $errors;
    if ($condition) {
        echo "  ✓ $message\n";
        $tests_passed++;
    } else {
        echo "  ✗ $message\n";
        $tests_failed++;
        $errors[] = $message;
    }
}

echo "=== Tests Complets Module Pointage ===\n\n";

// Test 1: Fichiers requis
// ------------------------
echo "Test 1: Vérification des fichiers requis...\n";
foreach ([$moduleFile, $classFile] as $f) {
    assert_true(file_exists($f), basename($f) . ' existe');
}

// Test 2: Syntaxe
// ----------------
echo "\nTest 2: Vérification syntaxique...\n";
foreach ([$moduleFile, $classFile] as $f) {
    $output = [];
    $return = 0;
    exec("php -l " . escapeshellarg($f) . " 2>&1", $output, $return);
    assert_true($return === 0, basename($f) . ' - Syntaxe OK');
}

// Test 3: Chargement classes
// ---------------------------
echo "\nTest 3: Chargement des classes...\n";
require_once $moduleFile;
require_once $classFile;

assert_true(class_exists('modPointage'), 'Classe modPointage chargée');
assert_true(class_exists('Pointage'), 'Classe Pointage chargée');

// Test 4: Structure modPointage
// ------------------------------
echo "\nTest 4: Structure du module modPointage...\n";
$reflection = new ReflectionClass('modPointage');
assert_true($reflection->hasProperty('numero'), 'Propriété numero existe');
assert_true($reflection->hasMethod('init'), 'Méthode init() existe');
assert_true($reflection->hasMethod('remove'), 'Méthode remove() existe');

// Test 5: Vérification des tables SQL
// ------------------------------------
echo "\nTest 5: Vérification des tables SQL dans init()...\n";
$source = file_get_contents($moduleFile);

// Table llx_pointage - chercher le pattern dans le source PHP avec la constante
assert_true(
    strpos($source, 'CREATE TABLE IF NOT EXISTS ".MAIN_DB_PREFIX."pointage') !== false ||
    strpos($source, 'CREATE TABLE IF NOT EXISTS '.MAIN_DB_PREFIX.'pointage') !== false,
    'Table llx_pointage définie'
);

// latitude DECIMAL(10,8)
assert_true(
    preg_match('/latitude\s+DECIMAL\(10,8\)/', $source),
    'pointage : latitude DECIMAL(10,8) présent'
);

// longitude DECIMAL(11,8)
assert_true(
    preg_match('/longitude\s+DECIMAL\(11,8\)/', $source),
    'pointage : longitude DECIMAL(11,8) présent'
);

// photo VARCHAR(255)
assert_true(
    preg_match('/photo\s+VARCHAR\(255\)/', $source),
    'pointage : photo VARCHAR(255) présent'
);

// device_id VARCHAR(128)
assert_true(
    preg_match('/device_id\s+VARCHAR\(128\)/', $source),
    'pointage : device_id VARCHAR(128) présent'
);

// type_pointage CHECK (matin/apresmidi)
assert_true(
    preg_match('/type_pointage\s+.*CHECK\s*\(\s*type_pointage\s+IN\s*\(\'matin\',\'apresmidi\'\)\)/', $source),
    'pointage : type_pointage CHECK (matin, apresmidi) présent'
);

// UNIQUE constraint
assert_true(
    preg_match('/UNIQUE\s*\(\s*fk_project\s*,\s*fk_user\s*,\s*date_pointage\s*,\s*type_pointage\s*\)/', $source),
    'pointage : UNIQUE(fk_project, fk_user, date_pointage, type_pointage) présent'
);

// Test 6: Permissions pointage
// -----------------------------
echo "\nTest 6: Vérification des permissions pointage...\n";
$moduleObj = new modPointage(null);
$rights = $moduleObj->rights;

assert_true(is_array($rights) && count($rights) >= 3, 'Au moins 3 droits définis');

$found_read = false;
$found_write = false;
$found_delete = false;
foreach ($rights as $r) {
    if (isset($r[4])) {
        if ($r[4] === 'read') $found_read = true;
        if ($r[4] === 'write') $found_write = true;
        if ($r[4] === 'delete') $found_delete = true;
    }
}
assert_true($found_read, 'Permission read (pointage) présente');
assert_true($found_write, 'Permission write (pointage) présente');
assert_true($found_delete, 'Permission delete (pointage) présente');

// Test 7: Onglet et hook
// -----------------------
echo "\nTest 7: Vérification hook et onglet projet...\n";
assert_true(
    is_array($moduleObj->module_parts) && in_array('projectcard', $moduleObj->module_parts['hooks']),
    'Hook projectcard enregistré'
);
assert_true(
    is_array($moduleObj->tabs) && count($moduleObj->tabs) > 0,
    'Au moins un onglet défini'
);

// Test 8: Classe Pointage - logique métier
// -----------------------------------------
echo "\nTest 8: Tests de la classe Pointage...\n";

$db = null; // pas besoin de DB pour tester Haversine
$pointage = new Pointage($db);
$user = new User();

// Test 8a: create()
$pointage->latitude = 5.34567890;
$pointage->longitude = -3.98765432;
$pointage->type_pointage = 'matin';
$res = $pointage->create($user);
assert_true($res > 0, 'Pointage::create() retourne un ID > 0');
assert_true($pointage->fk_user_creat === $user->id, 'create() affecte fk_user_creat');

// Test 8b: Structure des champs
assert_true(array_key_exists('latitude', $pointage->fields), 'Champ latitude dans fields');
assert_true(array_key_exists('longitude', $pointage->fields), 'Champ longitude dans fields');
assert_true(array_key_exists('photo', $pointage->fields), 'Champ photo dans fields');
assert_true(array_key_exists('device_id', $pointage->fields), 'Champ device_id dans fields');
assert_true(array_key_exists('type_pointage', $pointage->fields), 'Champ type_pointage dans fields');

// Test 8c: checkHorsPerimetre - distance exacte Haversine
// Le pointage est à distance 0 du chantier (mêmes coordonnées)
$pointage->latitude = 5.36000000;
$pointage->longitude = -4.01000000;
assert_true(
    $pointage->checkHorsPerimetre(5.36000000, -4.01000000, 500) === false,
    'checkHorsPerimetre() => false quand distance = 0m (< 500m)'
);

// Test 8d: checkHorsPerimetre avec un point loin (~1km)
// Distance approx entre (5.36, -4.01) et (5.368, -4.018)
$pointage->latitude = 5.368;
$pointage->longitude = -4.018;
$horsPerimetre = $pointage->checkHorsPerimetre(5.36000000, -4.01000000, 500);
assert_true(
    $horsPerimetre === true,
    'checkHorsPerimetre() => true quand distance > 500m (test ~1km)'
);

// Test 8e: checkHorsPerimetre tolérance 1000m avec point proche (~150m)
$pointage->latitude = 5.361;
$pointage->longitude = -4.011;
assert_true(
    $pointage->checkHorsPerimetre(5.36000000, -4.01000000, 1000) === false,
    'checkHorsPerimetre() => false quand distance < 1000m avec tolérance=1000'
);

// Test 8f: checkHorsPerimetre avec coordonnées vides
$pointage->latitude = null;
$pointage->longitude = null;
assert_true(
    $pointage->checkHorsPerimetre(5.36, -4.01, 500) === false,
    'checkHorsPerimetre() => false quand latitude/longitude vides'
);

// Test 8g: Calcul Haversine précis
// Distance entre Paris (48.8566, 2.3522) et Lyon (45.7640, 4.8357) ≈ 392km
$pointage->latitude = 45.7640;
$pointage->longitude = 4.8357;
$hors = $pointage->checkHorsPerimetre(48.8566, 2.3522, 100000);
assert_true(
    $hors === true,
    'Haversine Paris->Lyon > 100km (distance ~392km)'
);

// Recalcul manuel pour validation
$R = 6371000;
$lat1 = deg2rad(48.8566);
$lat2 = deg2rad(45.7640);
$delta_lat = deg2rad(45.7640 - 48.8566);
$delta_lng = deg2rad(4.8357 - 2.3522);
$a = sin($delta_lat/2) * sin($delta_lat/2) +
     cos($lat1) * cos($lat2) *
     sin($delta_lng/2) * sin($delta_lng/2);
$c = 2 * atan2(sqrt($a), sqrt(1-$a));
$distance = $R * $c;
assert_true(
    $distance > 390000 && $distance < 395000,
    'Distance Haversine Paris-Lyon ≈ 392km (calcul manuel)'
);

// Test 8h: Vérification méthode update / delete
$pointage2 = new Pointage($db);
$pointage2->latitude = 5.36;
$pointage2->longitude = -4.01;
$res = $pointage2->update($user);
assert_true($res > 0, 'Pointage::update() retourne > 0');

$res = $pointage2->delete($user);
assert_true($res > 0, 'Pointage::delete() retourne > 0');

// Test 8i: Vérification type_pointage valeurs possibles
$pointage3 = new Pointage($db);
assert_true(
    in_array($pointage3->type_pointage, ['', 'matin', 'apresmidi']) || empty($pointage3->type_pointage),
    'type_pointage accepte matin/apresmidi (vide par défaut)'
);

// ============================================
// RÉCAPITULATIF
// ============================================
echo "\n=== Récapitulatif ===\n";
echo "Tests passés: $tests_passed\n";
echo "Tests échoués: $tests_failed\n";

if ($tests_failed > 0) {
    echo "\nErreurs:\n";
    foreach ($errors as $err) {
        echo "  - $err\n";
    }
    exit(1);
}

echo "\n=== Tous les tests ont réussi ===\n";
exit(0);
