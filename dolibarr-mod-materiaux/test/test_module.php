<?php
/**
 * Tests complets pour le module modMateriaux
 * Exécute du code PHP réel avec simulation des dépendances Dolibarr
 */

// ============================================
// STUBS DOLIBARR MINIMALES
// ============================================
if (!defined('DOL_DOCUMENT_ROOT')) {
    define('DOL_DOCUMENT_ROOT', __DIR__ . '/stubs/dolibarr');
}
@mkdir(__DIR__ . '/stubs/dolibarr/core/modules', 0777, true);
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
        $this->rowid = 1;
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

if (!function_exists('dol_now')) {
    function dol_now() {
        return time();
    }
}

// ============================================
// CHARGEMENT DES FICHIERS DU MODULE
// ============================================
$moduleFile = __DIR__ . '/../core/modules/modMateriaux.class.php';
$classFile = __DIR__ . '/../class/materiaulot.class.php';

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

echo "=== Tests Complets Module Materiaux ===\n\n";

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

assert_true(class_exists('modMateriaux'), 'Classe modMateriaux chargée');
assert_true(class_exists('MateriauLot'), 'Classe MateriauLot chargée');

// Test 4: Structure modMateriaux
// ------------------------------
echo "\nTest 4: Structure du module modMateriaux...\n";
$reflection = new ReflectionClass('modMateriaux');
assert_true($reflection->hasProperty('numero'), 'Propriété numero existe');
assert_true($reflection->hasMethod('init'), 'Méthode init() existe');
assert_true($reflection->hasMethod('remove'), 'Méthode remove() existe');

// Test 5: Vérification des tables SQL dans init()
// ------------------------------------------------
echo "\nTest 5: Vérification des tables SQL dans init()...\n";
$source = file_get_contents($moduleFile);

// Table llx_materiau_lot
assert_true(
    strpos($source, 'CREATE TABLE IF NOT EXISTS ".MAIN_DB_PREFIX."materiau_lot') !== false ||
    strpos($source, 'CREATE TABLE IF NOT EXISTS '.MAIN_DB_PREFIX.'materiau_lot') !== false,
    'Table llx_materiau_lot définie dans init()'
);

// ref UNIQUE
assert_true(
    preg_match('/ref\s+VARCHAR\(\d+\)\s+NOT\s+NULL\s+UNIQUE/', $source),
    'materiau_lot : ref UNIQUE présent'
);

// quantite_initiale DECIMAL(24,8)
assert_true(
    preg_match('/quantite_initiale\s+DECIMAL\(24,8\)/', $source),
    'materiau_lot : quantite_initiale DECIMAL(24,8) présent'
);

// quantite_restante DECIMAL(24,8)
assert_true(
    preg_match('/quantite_restante\s+DECIMAL\(24,8\)/', $source),
    'materiau_lot : quantite_restante DECIMAL(24,8) présent'
);

// dlc DATE
assert_true(
    preg_match('/dlc\s+DATE/', $source),
    'materiau_lot : dlc DATE présent'
);

// Table llx_materiau_conso
assert_true(
    strpos($source, 'CREATE TABLE IF NOT EXISTS ".MAIN_DB_PREFIX."materiau_conso') !== false ||
    strpos($source, 'CREATE TABLE IF NOT EXISTS '.MAIN_DB_PREFIX.'materiau_conso') !== false,
    'Table llx_materiau_conso définie dans init()'
);

// fk_lot
assert_true(
    preg_match('/fk_lot\s+INTEGER\s+NOT\s+NULL/', $source),
    'materiau_conso : fk_lot INTEGER NOT NULL présent'
);

// fk_project
assert_true(
    preg_match('/fk_project\s+INTEGER\s+NOT\s+NULL/', $source),
    'materiau_conso : fk_project INTEGER NOT NULL présent'
);

// quantite_consommee DECIMAL(24,8)
assert_true(
    preg_match('/quantite_consommee\s+DECIMAL\(24,8\)/', $source),
    'materiau_conso : quantite_consommee DECIMAL(24,8) présent'
);

// Test 6: Permissions materiaux
// ------------------------------
echo "\nTest 6: Vérification des permissions materiaux...\n";
$moduleObj = new modMateriaux(null);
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
assert_true($found_read, 'Permission read (materiaux) présente');
assert_true($found_write, 'Permission write (materiaux) présente');
assert_true($found_delete, 'Permission delete (materiaux) présente');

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

// Test 8: Classe MateriauLot - logique métier
// --------------------------------------------
echo "\nTest 8: Tests de la classe MateriauLot...\n";

class FakeDoliDBMateriau {
    public $lastquery = '';

    public function query($sql) {
        $this->lastquery = $sql;
        return true;
    }
    public function lasterror() { return 'Fake error'; }
    public function idate($date) { return date('Y-m-d', is_numeric($date) ? $date : strtotime($date)); }
    public function escape($str) { return str_replace("'", "''", $str); }
}

$db = new FakeDoliDBMateriau();
$lot = new MateriauLot($db);
$user = new User();

// Test 8a: create()
$lot->ref = 'LOT-001';
$lot->fk_product = 10;
$lot->quantite_initiale = 500.00;
$res = $lot->create($user);
assert_true($res > 0, 'MateriauLot::create() retourne un ID > 0');
assert_true($lot->quantite_restante === $lot->quantite_initiale, 'create() initialise quantite_restante = quantite_initiale');
assert_true($lot->fk_user_creat === $user->id, 'create() affecte fk_user_creat');

// Test 8b: Structure des champs
assert_true(array_key_exists('ref', $lot->fields), 'Champ ref dans fields');
assert_true(array_key_exists('quantite_initiale', $lot->fields), 'Champ quantite_initiale dans fields');
assert_true(array_key_exists('quantite_restante', $lot->fields), 'Champ quantite_restante dans fields');
assert_true(array_key_exists('dlc', $lot->fields), 'Champ dlc dans fields');

// Test 8c: consommer() - succès
$lot->rowid = 1;
$lot->quantite_restante = 100.00;
$res = $lot->consommer(25.00, 99, 1, time(), 'Test consommation');
assert_true($res > 0, 'consommer(25) retourne > 0 quand stock suffisant');
assert_true($lot->quantite_restante === 75.00, 'quantite_restante mise à jour = 75.00');

// Vérifier la requête SQL générée
assert_true(
    strpos($db->lastquery, 'INSERT INTO '.MAIN_DB_PREFIX.'materiau_conso') !== false,
    'consommer() insère dans llx_materiau_conso'
);
assert_true(
    strpos($db->lastquery, "VALUES (1, 99,") !== false,
    'Requête SQL contient fk_lot=1 et fk_project=99'
);
assert_true(
    strpos($db->lastquery, "25") !== false,
    'Requête SQL contient quantite_consommee=25'
);

// Test 8d: consommer() - refus quand quantite > quantite_restante
$lot2 = new MateriauLot($db);
$lot2->rowid = 2;
$lot2->quantite_restante = 10.00;
$res = $lot2->consommer(50.00, 99, 1, time(), 'Trop gros');
assert_true($res < 0, 'consommer(50) retourne < 0 quand stock insuffisant (10)');
assert_true(
    stripos($lot2->error, 'insuffisante') !== false || stripos($lot2->error, 'stock') !== false,
    'Message d\'erreur mentionne stock insuffisant'
);
assert_true($lot2->quantite_restante === 10.00, 'quantite_restante inchangée après refus');

// Test 8e: consommer() avec quantite exacte
$lot3 = new MateriauLot($db);
$lot3->rowid = 3;
$lot3->quantite_restante = 30.00;
$res = $lot3->consommer(30.00, 99, 1, time(), 'Vider le lot');
assert_true($res > 0, 'consommer(30) retourne > 0 quand quantite = stock exact');
assert_true($lot3->quantite_restante === 0.00, 'quantite_restante = 0 après consommation totale');

// Test 8f: consommer() = 0
$lot4 = new MateriauLot($db);
$lot4->rowid = 4;
$lot4->quantite_restante = 100.00;
$res = $lot4->consommer(0, 99, 1, time(), 'Zéro');
assert_true($res > 0, 'consommer(0) retourne > 0');
assert_true($lot4->quantite_restante === 100.00, 'quantite_restante inchangée après consommation 0');

// Test 8g: Vérification update() et delete()
$lot5 = new MateriauLot($db);
$lot5->ref = 'LOT-UPD';
$res = $lot5->update($user);
assert_true($res > 0, 'MateriauLot::update() retourne > 0');

$res = $lot5->delete($user);
assert_true($res > 0, 'MateriauLot::delete() retourne > 0');

// Test 8h: table_element et element
assert_true($lot->table_element === 'materiau_lot', 'table_element = materiau_lot');
assert_true($lot->element === 'materiau_lot', 'element = materiau_lot');

// Test 8i: Test séquentiel: create + consommer
$lotSeq = new MateriauLot($db);
$lotSeq->ref = 'LOT-SEQ-001';
$lotSeq->fk_product = 5;
$lotSeq->quantite_initiale = 200.00;
$lotSeq->create($user);
$lotSeq->rowid = $lotSeq->id;

// Consommation partielle 1
$lotSeq->consommer(50.00, 10, 1, time(), 'Chantier A');
assert_true($lotSeq->quantite_restante === 150.00, 'Séquentiel: après conso 50, restant = 150');

// Consommation partielle 2
$lotSeq->consommer(75.00, 10, 1, time(), 'Chantier A suite');
assert_true($lotSeq->quantite_restante === 75.00, 'Séquentiel: après conso 75, restant = 75');

// Consommation excessive
$res = $lotSeq->consommer(100.00, 10, 1, time(), 'Trop');
assert_true($res < 0, 'Séquentiel: conso 100 refusée (reste 75)');
assert_true($lotSeq->quantite_restante === 75.00, 'Séquentiel: restant toujours 75 après refus');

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
