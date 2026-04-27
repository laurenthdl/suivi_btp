<?php
/* Copyright (C) 2026  Suivi BTP Côte d'Ivoire */

require_once DOL_DOCUMENT_ROOT."/core/class/commonobject.class.php";

class MateriauLot extends CommonObject
{
    public $table_element = 'materiau_lot';
    public $element = 'materiau_lot';
    public $picto = 'product';

    public $fields = array(
        'rowid' => array('type'=>'integer', 'label'=>'TechnicalID', 'enabled'=>1, 'visible'=>-1, 'notnull'=>1, 'index'=>1, 'position'=>1),
        'ref' => array('type'=>'varchar(128)', 'label'=>'RefLot', 'enabled'=>1, 'visible'=>1, 'notnull'=>1, 'position'=>20, 'searchall'=>1),
        'fk_product' => array('type'=>'integer:Product:product/class/product.class.php', 'label'=>'Product', 'enabled'=>1, 'visible'=>1, 'notnull'=>1, 'position'=>30),
        'fk_soc' => array('type'=>'integer:Societe:societe/class/societe.class.php', 'label'=>'Supplier', 'enabled'=>1, 'visible'=>1, 'position'=>40),
        'date_reception' => array('type'=>'date', 'label'=>'DateReception', 'enabled'=>1, 'visible'=>1, 'position'=>50),
        'quantite_initiale' => array('type'=>'real', 'label'=>'QuantiteInitiale', 'enabled'=>1, 'visible'=>1, 'position'=>60),
        'quantite_restante' => array('type'=>'real', 'label'=>'QuantiteRestante', 'enabled'=>1, 'visible'=>1, 'position'=>70),
        'dlc' => array('type'=>'date', 'label'=>'DLC', 'enabled'=>1, 'visible'=>1, 'position'=>80),
        'fk_user_creat' => array('type'=>'integer', 'label'=>'UserAuthor', 'enabled'=>1, 'visible'=>-1, 'position'=>90),
        'datec' => array('type'=>'datetime', 'label'=>'DateCreation', 'enabled'=>1, 'visible'=>-2, 'position'=>100),
        'tms' => array('type'=>'timestamp', 'label'=>'DateModification', 'enabled'=>1, 'visible'=>-2, 'position'=>110),
        'status' => array('type'=>'integer', 'label'=>'Status', 'enabled'=>1, 'visible'=>1, 'position'=>500),
    );

    public $rowid;
    public $ref;
    public $fk_product;
    public $fk_soc;
    public $date_reception;
    public $quantite_initiale;
    public $quantite_restante;
    public $dlc;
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
        $this->quantite_restante = $this->quantite_initiale;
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

    public function consommer($quantite, $fk_project, $fk_user, $date_conso, $description = '')
    {
        if ($quantite > $this->quantite_restante) {
            $this->error = 'Quantité insuffisante en stock pour ce lot';
            return -1;
        }

        $sql = "INSERT INTO ".MAIN_DB_PREFIX."materiau_conso (fk_lot, fk_project, date_conso, quantite_consommee, fk_user, description, fk_user_creat, datec, tms, status)";
        $sql .= " VALUES (".(int)$this->rowid.", ".(int)$fk_project.", '";
        $sql .= $this->db->idate($date_conso)."', ".$quantite.", ".(int)$fk_user.", '";
        $sql .= $this->db->escape($description)."', ".(int)$fk_user.", '";
        $sql .= $this->db->idate(dol_now())."', '".$this->db->idate(dol_now())."', 1)";

        $resql = $this->db->query($sql);
        if (!$resql) {
            $this->error = $this->db->lasterror();
            return -1;
        }

        $this->quantite_restante -= $quantite;
        $userUpdate = new User();
        $userUpdate->id = (int) $fk_user;
        return $this->update($userUpdate);
    }
}
