<?php
/* Copyright (C) 2026  Suivi BTP Côte d'Ivoire */

require_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

class modMateriaux extends DolibarrModules
{
    public $numero;
    public function __construct($db)
    {
        global $langs, $conf;

        $this->db = $db;
        $this->numero = 600003;
        $this->rights_class = 'materiaux';
        $this->family = "products";
        $this->module_position = '92';
        $this->name = preg_replace('/^mod/i', '', get_class($this));
        $this->description = "Traçabilité lot par lot des matières premières";
        $this->descriptionlong = "Suivi des lots de matériaux : entrées, sorties par chantier, traçabilité complète.";
        $this->editor_name = 'Suivi BTP CI';
        $this->editor_url = 'https://example.com';
        $this->version = '1.0.0';
        $this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);
        $this->picto = 'product';

        $this->module_parts = array(
            'triggers' => 0,
            'login' => 0,
            'substitutions' => 0,
            'menus' => 0,
            'theme' => 0,
            'tpl' => 0,
            'barcode' => 0,
            'models' => 0,
            'css' => array(),
            'js' => array(),
            'hooks' => array('projectcard'),
            'moduleforexternal' => 0,
        );

        $this->dirs = array("/materiaux/temp");
        $this->config_page_url = array("setup.php@materiaux");
        $this->depends = array("modProduit", "modStock", "modFournisseur", "modSuivichantier");
        $this->requiredby = array();
        $this->conflictwith = array();
        $this->langfiles = array("materiaux@materiaux");
        $this->phpmin = array(8, 0);
        $this->need_dolibarr_version = array(23, 0);
        $this->const = array();

        $this->tabs = array();
        $this->tabs[] = array('project:+materiaux:Matériaux:materiaux@materiaux:$user->hasRight("materiaux","read"):/materiaux/materiaux.php?id=__ID__');

        $this->dictionaries = array();
        $this->boxes = array();

        $this->rights = array();
        $this->rights_class = 'materiaux';
        $r = 0;

        $this->rights[$r][0] = 600020;
        $this->rights[$r][1] = 'Lire les matériaux';
        $this->rights[$r][3] = 0;
        $this->rights[$r][4] = 'read';
        $r++;

        $this->rights[$r][0] = 600021;
        $this->rights[$r][1] = 'Créer/modifier les matériaux';
        $this->rights[$r][3] = 0;
        $this->rights[$r][4] = 'write';
        $r++;

        $this->rights[$r][0] = 600022;
        $this->rights[$r][1] = 'Supprimer les matériaux';
        $this->rights[$r][3] = 0;
        $this->rights[$r][4] = 'delete';
        $r++;

        $this->menu = array();
    }

    public function init($options = '')
    {
        $sql = array();
        $sql[] = "CREATE TABLE IF NOT EXISTS ".MAIN_DB_PREFIX."materiau_lot (
            rowid SERIAL PRIMARY KEY,
            ref VARCHAR(128) NOT NULL UNIQUE,
            fk_product INTEGER NOT NULL,
            fk_soc INTEGER,
            date_reception DATE,
            quantite_initiale DECIMAL(24,8) DEFAULT 0,
            quantite_restante DECIMAL(24,8) DEFAULT 0,
            dlc DATE,
            fk_user_creat INTEGER,
            datec TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status INTEGER DEFAULT 1
        )";

        $sql[] = "CREATE TABLE IF NOT EXISTS ".MAIN_DB_PREFIX."materiau_conso (
            rowid SERIAL PRIMARY KEY,
            fk_lot INTEGER NOT NULL,
            fk_project INTEGER NOT NULL,
            date_conso DATE NOT NULL,
            quantite_consommee DECIMAL(24,8) DEFAULT 0,
            fk_user INTEGER,
            description TEXT,
            fk_user_creat INTEGER,
            datec TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status INTEGER DEFAULT 1
        )";

        return $this->_init($sql, $options);
    }

    public function remove($options = '')
    {
        $sql = array();
        $sql[] = "DROP TABLE IF EXISTS ".MAIN_DB_PREFIX."materiau_conso";
        $sql[] = "DROP TABLE IF EXISTS ".MAIN_DB_PREFIX."materiau_lot";
        return $this->_remove($sql, $options);
    }
}
