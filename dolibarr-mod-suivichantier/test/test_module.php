<?php
/**
 * Tests complets pour le module modSuivichantier
 * Peut s'exécuter sans Dolibarr installé (stubs intégrés)
 */

// --- Stubs Dolibarr si non présent ---
if (!class_exists('CommonObject')) {
    if (!defined('DOL_DOCUMENT_ROOT')) {
        define('DOL_DOCUMENT_ROOT', __DIR__ . '/stubs/dolibarr');
    }
    if (!defined('MAIN_DB_PREFIX')) {
        define('MAIN_DB_PREFIX', 'llx_');
    }

    if (!function_exists('dol_now')) {
        function dol_now()
        {
            return time();
        }
    }

    class User
    {
        public $id = 1;
    }

    class DoliDB
    {
        public $lastquery = '';
        public $results = [];
        public $queryIndex = 0;

        public function query($sql)
        {
            $this->lastquery = $sql;
            $this->queryIndex++;
            return true;
        }

        public function fetch_object($resql)
        {
            $idx = $this->queryIndex - 1;
            if (isset($this->results[$idx])) {
                $r = $this->results[$idx];
                unset($this->results[$idx]);
                return $r;
            }
            return false;
        }

        public function free($resql)
        {
        }

        public function lasterror()
        {
            return 'DB Error';
        }

        public function escape($str)
        {
            return str_replace("'", "\\'", $str);
        }

        public function idate($date)
        {
            return date('Y-m-d H:i:s', $date);
        }

        public function prefix()
        {
            return MAIN_DB_PREFIX;
        }
    }

    class DolibarrModules {
        protected function _init($sql, $options = '') { return 1; }
        protected function _remove($sql, $options = '') { return 1; }
    }

    class CommonObject
    {
        public $db;
        public $table_element;
        public $element;
        public $fields = [];
        public $error = '';
        public $rowid;

        public function createCommon($user, $notrigger = 0)
        {
            $this->rowid = 1;
            return 1;
        }

        public function updateCommon($user, $notrigger = 0)
        {
            return 1;
        }

        public function deleteCommon($user, $notrigger = 0)
        {
            return 1;
        }

        public function fetchCommon($id, $ref = null)
        {
            return 1;
        }
    }
}

// --- Chargement des classes du module ---
require_once __DIR__ . '/../class/chantierstep.class.php';
require_once __DIR__ . '/../core/modules/modSuivichantier.class.php';

$pass = 0;
$fail = 0;

function test($label, $condition)
{
    global $pass, $fail;
    if ($condition) {
        echo "  ✓ $label\n";
        $pass++;
    } else {
        echo "  ✗ $label\n";
        $fail++;
    }
}

echo "=== Tests Module Suivichantier ===\n\n";

// --- Test 1: Structure de la table chantier_step ---
echo "Test 1: Structure SQL de llx_chantier_step\n";
$modContent = file_get_contents(__DIR__ . '/../core/modules/modSuivichantier.class.php');
preg_match('/CREATE TABLE IF NOT EXISTS "\.MAIN_DB_PREFIX\."chantier_step \((.*?)\)\s*"/s', $modContent, $m);
$ddl = isset($m[1]) ? $m[1] : '';

test('Champ fk_project présent', stripos($ddl, 'fk_project') !== false);
test('Champ budget_alloue présent', stripos($ddl, 'budget_alloue') !== false);
test('Champ budget_consomme présent', stripos($ddl, 'budget_consomme') !== false);
test('Champ pourcentage_avancement présent', stripos($ddl, 'pourcentage_avancement') !== false);
test('Champ date_debut présent', stripos($ddl, 'date_debut') !== false);
test('Champ date_fin présent', stripos($ddl, 'date_fin') !== false);

// --- Test 2: Structure de la table chantier_budget ---
echo "\nTest 2: Structure SQL de llx_chantier_budget\n";
preg_match('/CREATE TABLE IF NOT EXISTS "\.MAIN_DB_PREFIX\."chantier_budget \((.*?)\)\s*"/s', $modContent, $m2);
$ddl2 = isset($m2[1]) ? $m2[1] : '';

test('Champ budget_previsionnel présent', stripos($ddl2, 'budget_previsionnel') !== false);
test('Champ budget_engages présent', stripos($ddl2, 'budget_engages') !== false);

// --- Test 3: Classe ChantierStep ---
echo "\nTest 3: Classe ChantierStep\n";
$db = new DoliDB();
$step = new ChantierStep($db);

test('Instance créée', $step instanceof ChantierStep);
test('table_element = chantier_step', $step->table_element === 'chantier_step');
test('Champ fk_project dans fields', isset($step->fields['fk_project']));
test('Champ budget_alloue dans fields', isset($step->fields['budget_alloue']));
test('Champ budget_consomme dans fields', isset($step->fields['budget_consomme']));
test('Champ pourcentage_avancement dans fields', isset($step->fields['pourcentage_avancement']));
test('Champ date_debut dans fields', isset($step->fields['date_debut']));
test('Champ date_fin dans fields', isset($step->fields['date_fin']));

// --- Test 4: Méthode create() ---
echo "\nTest 4: Méthode create()\n";
$user = new User();
$step = new ChantierStep($db);
$step->fk_project = 10;
$step->label = 'Test Step';
$step->budget_alloue = 1000;
$step->budget_consomme = 500;
$step->pourcentage_avancement = 25;
$res = $step->create($user);

test('create() retourne ID positif', $res > 0);
test('fk_user_creat défini', $step->fk_user_creat === $user->id);
test('datec défini', !empty($step->datec));

// --- Test 5: Méthode update() ---
echo "\nTest 5: Méthode update()\n";
$step2 = new ChantierStep($db);
$step2->rowid = 1;
$step2->label = 'Updated Step';
$res = $step2->update($user);

test('update() retourne 1', $res === 1);
test('tms mis à jour', !empty($step2->tms));

// --- Test 6: Méthode delete() ---
echo "\nTest 6: Méthode delete()\n";
$step3 = new ChantierStep($db);
$step3->rowid = 1;
$res = $step3->delete($user);

test('delete() retourne 1', $res === 1);

// --- Test 7: Méthode getBudgetForProject() ---
echo "\nTest 7: Méthode getBudgetForProject()\n";
$db2 = new DoliDB();
$db2->results = [(object) ['total_alloue' => 5000, 'total_consomme' => 2000, 'avg_avancement' => 45]];
$step4 = new ChantierStep($db2);
$budget = $step4->getBudgetForProject(42);

test('total_alloue correct', $budget['total_alloue'] == 5000);
test('total_consomme correct', $budget['total_consomme'] == 2000);
test('avg_avancement correct', $budget['avg_avancement'] == 45);
test('SQL contient fk_project = 42', stripos($db2->lastquery, 'fk_project = 42') !== false);
test('SQL filtre status = 1', stripos($db2->lastquery, 'status = 1') !== false);

// --- Test 8: Calcul d'avancement ---
echo "\nTest 8: Calcul d'avancement\n";
$step5 = new ChantierStep($db);
$step5->pourcentage_avancement = 75;
test('Pourcentage stocké correctement', $step5->pourcentage_avancement === 75);

// --- Test 9: Hook onglet projet ---
echo "\nTest 9: Hook onglet projet\n";
$mod = new modSuivichantier($db);
$tabsFound = false;
foreach ($mod->tabs as $tab) {
    if (strpos($tab[0], 'chantierstep') !== false && strpos($tab[0], 'EtapesAvancement') !== false) {
        $tabsFound = true;
        break;
    }
}

test('Onglet EtapesAvancement présent', $tabsFound);
test('Hook projectcard défini', in_array('projectcard', $mod->module_parts['hooks']));

// --- Test 10: Permissions ---
echo "\nTest 10: Permissions suivichantier\n";
$rights = array_column($mod->rights, 4);

test('Permission read présente', in_array('read', $rights));
test('Permission write présente', in_array('write', $rights));
test('Permission delete présente', in_array('delete', $rights));

echo "\n=== Résultats: $pass passés, $fail échoués ===\n";
exit($fail > 0 ? 1 : 0);
