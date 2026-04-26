<?php
/* Copyright (C) 2026  Suivi BTP Côte d'Ivoire */

require_once DOL_DOCUMENT_ROOT."/core/class/commonobject.class.php";

class ChantierStep extends CommonObject
{
    public $table_element = 'chantier_step';
    public $element = 'chantier_step';
    public $picto = 'project';

    public $fields = array(
        'rowid' => array('type'=>'integer', 'label'=>'TechnicalID', 'enabled'=>1, 'visible'=>-1, 'notnull'=>1, 'index'=>1, 'position'=>1, 'comment'=>'Id'),
        'fk_project' => array('type'=>'integer:Project:projet/class/project.class.php', 'label'=>'Project', 'enabled'=>1, 'visible'=>1, 'notnull'=>1, 'position'=>20),
        'label' => array('type'=>'varchar(255)', 'label'=>'Label', 'enabled'=>1, 'visible'=>1, 'position'=>30, 'searchall'=>1, 'css'=>'minwidth200', 'showoncombobox'=>1),
        'date_debut' => array('type'=>'date', 'label'=>'DateDebut', 'enabled'=>1, 'visible'=>1, 'position'=>40),
        'date_fin' => array('type'=>'date', 'label'=>'DateFin', 'enabled'=>1, 'visible'=>1, 'position'=>50),
        'budget_alloue' => array('type'=>'price', 'label'=>'BudgetAlloue', 'enabled'=>1, 'visible'=>1, 'position'=>60, 'isameasure'=>1),
        'budget_consomme' => array('type'=>'price', 'label'=>'BudgetConsomme', 'enabled'=>1, 'visible'=>1, 'position'=>70, 'isameasure'=>1),
        'pourcentage_avancement' => array('type'=>'integer', 'label'=>'PourcentageAvancement', 'enabled'=>1, 'visible'=>1, 'position'=>80, 'default'=>0),
        'description' => array('type'=>'text', 'label'=>'Description', 'enabled'=>1, 'visible'=>3, 'position'=>90),
        'fk_user_creat' => array('type'=>'integer:user:...', 'label'=>'UserAuthor', 'enabled'=>1, 'visible'=>-1, 'notnull'=>1, 'position'=>100),
        'datec' => array('type'=>'datetime', 'label'=>'DateCreation', 'enabled'=>1, 'visible'=>-2, 'position'=>110),
        'tms' => array('type'=>'timestamp', 'label'=>'DateModification', 'enabled'=>1, 'visible'=>-2, 'notnull'=>1, 'position'=>120),
        'status' => array('type'=>'integer', 'label'=>'Status', 'enabled'=>1, 'visible'=>1, 'position'=>500, 'arrayofkeyval'=>array('0'=>'Draft', '1'=>'Validated', '-1'=>'Canceled')),
    );

    public $rowid;
    public $fk_project;
    public $label;
    public $date_debut;
    public $date_fin;
    public $budget_alloue;
    public $budget_consomme;
    public $pourcentage_avancement;
    public $description;
    public $fk_user_creat;
    public $datec;
    public $tms;
    public $status;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create(User $user, $notrigger = 0)
    {
        $this->fk_user_creat = $user->id;
        $this->datec = dol_now();
        $this->tms = dol_now();
        return $this->createCommon($user, $notrigger);
    }

    public function fetch($id, $ref = null)
    {
        return $this->fetchCommon($id, $ref);
    }

    public function update(User $user, $notrigger = 0)
    {
        $this->tms = dol_now();
        return $this->updateCommon($user, $notrigger);
    }

    public function delete(User $user, $notrigger = 0)
    {
        return $this->deleteCommon($user, $notrigger);
    }

    public function getBudgetForProject($projectid)
    {
        $sql = "SELECT SUM(budget_alloue) as total_alloue, SUM(budget_consomme) as total_consomme, AVG(pourcentage_avancement) as avg_avancement";
        $sql .= " FROM ".MAIN_DB_PREFIX."chantier_step";
        $sql .= " WHERE fk_project = ".(int) $projectid;
        $sql .= " AND status = 1";

        $resql = $this->db->query($sql);
        if ($resql) {
            $obj = $this->db->fetch_object($resql);
            $this->db->free($resql);
            return array(
                'total_alloue' => (float) $obj->total_alloue,
                'total_consomme' => (float) $obj->total_consomme,
                'avg_avancement' => (float) $obj->avg_avancement,
            );
        }
        return array('total_alloue' => 0, 'total_consomme' => 0, 'avg_avancement' => 0);
    }
}
