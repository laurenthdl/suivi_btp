<?php
/* Copyright (C) 2026  Suivi BTP Côte d'Ivoire */

require_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

class modRapportsbtp extends DolibarrModules
{
    public function __construct($db)
    {
        global $langs, $conf;

        $this->db = $db;
        $this->numero = 600004;
        $this->rights_class = 'rapportsbtp';
        $this->family = "projects";
        $this->module_position = '93';
        $this->name = preg_replace('/^mod/i', '', get_class($this));
        $this->description = "Rapports BTP : avancement, présence, matériaux";
        $this->descriptionlong = "Génération de rapports et exports CSV/PDF pour le suivi BTP.";
        $this->editor_name = 'Suivi BTP CI';
        $this->editor_url = 'https://example.com';
        $this->version = '1.0.0';
        $this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);
        $this->picto = 'generic';

        $this->module_parts = array(
            'triggers' => 0,
            'login' => 0,
            'substitutions' => 0,
            'menus' => 0,
            'theme' => 0,
            'tpl' => 0,
            'barcode' => 0,
            'models' => 1,
            'css' => array(),
            'js' => array(),
            'hooks' => array(),
            'moduleforexternal' => 0,
        );

        $this->dirs = array("/rapportsbtp/temp");
        $this->config_page_url = array("setup.php@rapportsbtp");
        $this->depends = array("modSuivichantier", "modPointage", "modMateriaux");
        $this->requiredby = array();
        $this->conflictwith = array();
        $this->langfiles = array("rapportsbtp@rapportsbtp");
        $this->phpmin = array(8, 0);
        $this->need_dolibarr_version = array(23, 0);
        $this->const = array();
        $this->tabs = array();
        $this->dictionaries = array();
        $this->boxes = array();

        $this->rights = array();
        $this->rights_class = 'rapportsbtp';
        $r = 0;

        $this->rights[$r][0] = 600030;
        $this->rights[$r][1] = 'Lire les rapports';
        $this->rights[$r][3] = 0;
        $this->rights[$r][4] = 'read';
        $r++;

        $this->rights[$r][0] = 600031;
        $this->rights[$r][1] = 'Exporter les rapports';
        $this->rights[$r][3] = 0;
        $this->rights[$r][4] = 'export';
        $r++;

        $this->menu = array();
        $r = 0;

        $this->menu[$r] = array(
            'fk_menu' => 'fk_mainmenu=project',
            'type' => 'left',
            'titre' => 'RapportsBTP',
            'prefix' => '',
            'mainmenu' => 'project',
            'leftmenu' => 'rapportsbtp',
            'url' => '/rapportsbtp/rapport.php',
            'langs' => 'rapportsbtp@rapportsbtp',
            'position' => 200,
            'enabled' => '$conf->rapportsbtp->enabled',
            'perms' => '$user->hasRight("rapportsbtp", "read")',
            'target' => '',
            'user' => 2,
        );
        $r++;
    }

    public function init($options = '')
    {
        $sql = array();
        return $this->_init($sql, $options);
    }

    public function remove($options = '')
    {
        $sql = array();
        return $this->_remove($sql, $options);
    }
}
