<?php
/* Copyright (C) 2026  Suivi BTP Côte d'Ivoire */

require '../../main.inc.php';
require_once DOL_DOCUMENT_ROOT.'/projet/class/project.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/project.lib.php';
require_once __DIR__.'/../class/chantierstep.class.php';

$langs->load("projects");
$langs->load("suivichantier@suivichantier");

$id = GETPOST('id', 'int');
$ref = GETPOST('ref', 'alpha');

$object = new Project($db);
if ($id > 0 || !empty($ref)) {
    $ret = $object->fetch($id, $ref);
    if ($ret > 0) {
        $id = $object->id;
    }
}

$title = $langs->trans("EtapesAvancement");
llxHeader("", $title);

$head = project_prepare_head($object);
print dol_get_fiche_head($head, 'chantierstep', $langs->trans("Project"), -1, 'project');

print '<div class="fichecenter">';
print '<div class="underbanner clearboth"></div>';

$step = new ChantierStep($db);
$steps = $step->fetchAll('ASC', 'date_debut', 0, 0, array('fk_project' => $id, 'status' => 1));

print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<td>'.$langs->trans("Label").'</td>';
print '<td>'.$langs->trans("DateDebut").'</td>';
print '<td>'.$langs->trans("DateFin").'</td>';
print '<td class="right">'.$langs->trans("BudgetAlloue").'</td>';
print '<td class="right">'.$langs->trans("BudgetConsomme").'</td>';
print '<td class="right">'.$langs->trans("PourcentageAvancement").'</td>';
print '<td>'.$langs->trans("Status").'</td>';
print '</tr>';

if (is_array($steps) && count($steps) > 0) {
    foreach ($steps as $obj) {
        print '<tr class="oddeven">';
        print '<td>'.dol_escape_htmltag($obj->label).'</td>';
        print '<td>'.dol_print_date($obj->date_debut, 'day').'</td>';
        print '<td>'.dol_print_date($obj->date_fin, 'day').'</td>';
        print '<td class="right">'.price($obj->budget_alloue).'</td>';
        print '<td class="right">'.price($obj->budget_consomme).'</td>';
        print '<td class="right">'.$obj->pourcentage_avancement.' %</td>';
        print '<td>'.$step->getLibStatut(1).'</td>';
        print '</tr>';
    }
} else {
    print '<tr><td colspan="7" class="opacitymedium">'.$langs->trans("None").'</td></tr>';
}

print '</table>';

$budgets = $step->getBudgetForProject($id);
print '<br><div class="info">';
print $langs->trans("BudgetPrevisionnel").' : <strong>'.price($budgets['total_alloue']).'</strong> &nbsp; ';
print $langs->trans("BudgetEngages").' : <strong>'.price($budgets['total_consomme']).'</strong> &nbsp; ';
print $langs->trans("PourcentageAvancement").' : <strong>'.round($budgets['avg_avancement'], 2).' %</strong>';
print '</div>';

print '</div>';

llxFooter();
$db->close();
