<?php
/* Copyright (C) 2026  Suivi BTP Côte d'Ivoire
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

require_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

/**
 *  Description and activation class for module Suivichantier
 */
class modSuivichantier extends DolibarrModules
{
    /**
     * Constructor. Define names, constants, directories, boxes, permissions
     *
     * @param DoliDB $db Database handler
     */
    public function __construct($db)
    {
        global $langs, $conf;

        $this->db = $db;

        $this->numero = 600001;
        $this->rights_class = 'suivichantier';
        $this->family = "projects";
        $this->module_position = '90';
        $this->name = preg_replace('/^mod/i', '', get_class($this));
        $this->description = "Gestion des chantiers, budgets et étapes d'avancement";
        $this->descriptionlong = "Module de suivi de chantier BTP avec budgets engagés, étapes d'avancement et traçabilité.";
        $this->editor_name = 'Suivi BTP CI';
        $this->editor_url = 'https://example.com';
        $this->version = '1.0.0';
        $this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);
        $this->picto = 'project';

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

        $this->dirs = array("/suivichantier/temp");

        $this->config_page_url = array("setup.php@suivichantier");

        $this->depends = array("modProjet");
        $this->requiredby = array("modPointage", "modMateriaux", "modRapportsbtp");
        $this->conflictwith = array();
        $this->langfiles = array("suivichantier@suivichantier");
        $this->phpmin = array(8, 0);
        $this->need_dolibarr_version = array(23, 0);

        $this->const = array();

        $this->tabs = array();
        $this->tabs[] = array('project:+chantierstep:EtapesAvancement:suivichantier@suivichantier:$user->hasRight("suivichantier","read"):/suivichantier/chantierstep.php?id=__ID__');

        $this->dictionaries = array();

        $this->boxes = array(
            0 => array('file' => 'box_chantiers.php@suivichantier', 'note' => '', 'enabledbydefaulton' => 'Home'),
        );

        $this->rights = array();
        $this->rights_class = 'suivichantier';
        $r = 0;

        $this->rights[$r][0] = 600001;
        $this->rights[$r][1] = 'Lire les chantiers';
        $this->rights[$r][3] = 0;
        $this->rights[$r][4] = 'read';
        $r++;

        $this->rights[$r][0] = 600002;
        $this->rights[$r][1] = 'Créer/modifier les chantiers';
        $this->rights[$r][3] = 0;
        $this->rights[$r][4] = 'write';
        $r++;

        $this->rights[$r][0] = 600003;
        $this->rights[$r][1] = 'Supprimer les chantiers';
        $this->rights[$r][3] = 0;
        $this->rights[$r][4] = 'delete';
        $r++;

        $this->menu = array();
        $r = 0;

        $this->menu[$r] = array(
            'fk_menu' => 'fk_mainmenu=project',
            'type' => 'left',
            'titre' => 'SuiviChantier',
            'prefix' => '',
            'mainmenu' => 'project',
            'leftmenu' => 'suivichantier',
            'url' => '/suivichantier/chantier_list.php',
            'langs' => 'suivichantier@suivichantier',
            'position' => 100,
            'enabled' => '$conf->suivichantier->enabled',
            'perms' => '$user->hasRight("suivichantier", "read")',
            'target' => '',
            'user' => 2,
        );
        $r++;
    }

    /**
     * Function called when module is enabled.
     */
    public function init($options = '')
    {
        global $conf, $langs;

        $sql = array();
        $sql[] = "CREATE TABLE IF NOT EXISTS ".MAIN_DB_PREFIX."chantier_step (
            rowid SERIAL PRIMARY KEY,
            fk_project INTEGER NOT NULL,
            label VARCHAR(255) NOT NULL,
            date_debut DATE,
            date_fin DATE,
            budget_alloue DECIMAL(24,8) DEFAULT 0,
            budget_consomme DECIMAL(24,8) DEFAULT 0,
            pourcentage_avancement INTEGER DEFAULT 0,
            description TEXT,
            fk_user_creat INTEGER,
            datec TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status INTEGER DEFAULT 1
        )";

        $sql[] = "CREATE TABLE IF NOT EXISTS ".MAIN_DB_PREFIX."chantier_budget (
            rowid SERIAL PRIMARY KEY,
            fk_project INTEGER NOT NULL,
            budget_previsionnel DECIMAL(24,8) DEFAULT 0,
            budget_engages DECIMAL(24,8) DEFAULT 0,
            tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";

        return $this->_init($sql, $options);
    }

    /**
     * Function called when module is disabled.
     */
    public function remove($options = '')
    {
        $sql = array();
        $sql[] = "DROP TABLE IF EXISTS ".MAIN_DB_PREFIX."chantier_step";
        $sql[] = "DROP TABLE IF EXISTS ".MAIN_DB_PREFIX."chantier_budget";

        return $this->_remove($sql, $options);
    }
}
