<?php
/* Copyright (C) 2026  Suivi BTP Côte d'Ivoire */

require_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

class modPointage extends DolibarrModules
{
    public $numero;
    public function __construct($db)
    {
        global $langs, $conf;

        $this->db = $db;
        $this->numero = 600002;
        $this->rights_class = 'pointage';
        $this->family = "projects";
        $this->module_position = '91';
        $this->name = preg_replace('/^mod/i', '', get_class($this));
        $this->description = "Pointage binaire avec géolocalisation et photo";
        $this->descriptionlong = "Module de pointage des intervenants sur les chantiers : matin/après-midi, GPS, photo, alertes hors périmètre.";
        $this->editor_name = 'Suivi BTP CI';
        $this->editor_url = 'https://example.com';
        $this->version = '1.0.0';
        $this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);
        $this->picto = 'user';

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

        $this->dirs = array("/pointage/temp");
        $this->config_page_url = array("setup.php@pointage");
        $this->depends = array("modProjet", "modResource", "modSuivichantier");
        $this->requiredby = array();
        $this->conflictwith = array();
        $this->langfiles = array("pointage@pointage");
        $this->phpmin = array(8, 0);
        $this->need_dolibarr_version = array(23, 0);
        $this->const = array();

        $this->tabs = array();
        $this->tabs[] = array('project:+pointage:Pointage:pointage@pointage:$user->hasRight("pointage","read"):/pointage/pointage.php?id=__ID__');

        $this->dictionaries = array();
        $this->boxes = array();

        $this->rights = array();
        $this->rights_class = 'pointage';
        $r = 0;

        $this->rights[$r][0] = 600010;
        $this->rights[$r][1] = 'Lire les pointages';
        $this->rights[$r][3] = 0;
        $this->rights[$r][4] = 'read';
        $r++;

        $this->rights[$r][0] = 600011;
        $this->rights[$r][1] = 'Créer/modifier les pointages';
        $this->rights[$r][3] = 0;
        $this->rights[$r][4] = 'write';
        $r++;

        $this->rights[$r][0] = 600012;
        $this->rights[$r][1] = 'Supprimer les pointages';
        $this->rights[$r][3] = 0;
        $this->rights[$r][4] = 'delete';
        $r++;

        $this->menu = array();
    }

    public function init($options = '')
    {
        $sql = array();
        $sql[] = "CREATE TABLE IF NOT EXISTS ".MAIN_DB_PREFIX."pointage (
            rowid SERIAL PRIMARY KEY,
            fk_project INTEGER NOT NULL,
            fk_user INTEGER NOT NULL,
            date_pointage DATE NOT NULL,
            type_pointage VARCHAR(20) NOT NULL CHECK (type_pointage IN ('matin','apresmidi')),
            presence INTEGER DEFAULT 0,
            latitude DECIMAL(10,8),
            longitude DECIMAL(11,8),
            photo VARCHAR(255),
            device_id VARCHAR(128),
            fk_user_creat INTEGER,
            datec TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status INTEGER DEFAULT 1,
            UNIQUE(fk_project, fk_user, date_pointage, type_pointage)
        )";

        return $this->_init($sql, $options);
    }

    public function remove($options = '')
    {
        $sql = array();
        $sql[] = "DROP TABLE IF EXISTS ".MAIN_DB_PREFIX."pointage";
        return $this->_remove($sql, $options);
    }
}
