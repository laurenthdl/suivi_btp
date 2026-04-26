<?php
/* Copyright (C) 2026  Suivi BTP Côte d'Ivoire */

require_once DOL_DOCUMENT_ROOT."/core/class/commonobject.class.php";

class Pointage extends CommonObject
{
    public $table_element = 'pointage';
    public $element = 'pointage';
    public $picto = 'user';

    public $fields = array(
        'rowid' => array('type'=>'integer', 'label'=>'TechnicalID', 'enabled'=>1, 'visible'=>-1, 'notnull'=>1, 'index'=>1, 'position'=>1),
        'fk_project' => array('type'=>'integer:Project:projet/class/project.class.php', 'label'=>'Project', 'enabled'=>1, 'visible'=>1, 'notnull'=>1, 'position'=>20),
        'fk_user' => array('type'=>'integer:User:user/class/user.class.php', 'label'=>'User', 'enabled'=>1, 'visible'=>1, 'notnull'=>1, 'position'=>30),
        'date_pointage' => array('type'=>'date', 'label'=>'DatePointage', 'enabled'=>1, 'visible'=>1, 'notnull'=>1, 'position'=>40),
        'type_pointage' => array('type'=>'varchar(20)', 'label'=>'TypePointage', 'enabled'=>1, 'visible'=>1, 'notnull'=>1, 'position'=>50),
        'presence' => array('type'=>'integer', 'label'=>'Presence', 'enabled'=>1, 'visible'=>1, 'position'=>60, 'arrayofkeyval'=>array('0'=>'Absent', '1'=>'Présent')),
        'latitude' => array('type'=>'varchar(20)', 'label'=>'Latitude', 'enabled'=>1, 'visible'=>1, 'position'=>70),
        'longitude' => array('type'=>'varchar(20)', 'label'=>'Longitude', 'enabled'=>1, 'visible'=>1, 'position'=>80),
        'photo' => array('type'=>'varchar(255)', 'label'=>'Photo', 'enabled'=>1, 'visible'=>1, 'position'=>90),
        'device_id' => array('type'=>'varchar(128)', 'label'=>'DeviceId', 'enabled'=>1, 'visible'=>-1, 'position'=>100),
        'fk_user_creat' => array('type'=>'integer', 'label'=>'UserAuthor', 'enabled'=>1, 'visible'=>-1, 'position'=>110),
        'datec' => array('type'=>'datetime', 'label'=>'DateCreation', 'enabled'=>1, 'visible'=>-2, 'position'=>120),
        'tms' => array('type'=>'timestamp', 'label'=>'DateModification', 'enabled'=>1, 'visible'=>-2, 'position'=>130),
        'status' => array('type'=>'integer', 'label'=>'Status', 'enabled'=>1, 'visible'=>1, 'position'=>500),
    );

    public $rowid;
    public $fk_project;
    public $fk_user;
    public $date_pointage;
    public $type_pointage;
    public $presence;
    public $latitude;
    public $longitude;
    public $photo;
    public $device_id;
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

    public function checkHorsPerimetre($chantier_lat, $chantier_lng, $tolerance_meters = 500)
    {
        if (empty($this->latitude) || empty($this->longitude)) {
            return false;
        }
        $R = 6371000;
        $lat1 = deg2rad((float)$chantier_lat);
        $lat2 = deg2rad((float)$this->latitude);
        $delta_lat = deg2rad((float)$this->latitude - (float)$chantier_lat);
        $delta_lng = deg2rad((float)$this->longitude - (float)$chantier_lng);

        $a = sin($delta_lat/2) * sin($delta_lat/2) +
             cos($lat1) * cos($lat2) *
             sin($delta_lng/2) * sin($delta_lng/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $R * $c;

        return $distance > $tolerance_meters;
    }
}
