<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class MOD_Parametre extends CI_Model{

    private $table_parametre = 'parametre';

    public function __construct(){
        parent::__construct();
        $this->load->database();
    }

    public function obtenir_parametre(){
        return $this->db->get($this->table_parametre);
    }

    public function modifier_parametre($parametre){
        $this->db->set('nom_centre', $parametre['nom_centre']);
        $this->db->set('localite', $parametre['localite']);
        $this->db->set('dren', $parametre['dren']);
        $this->db->set('date_deliberation', $parametre['date_deliberation']);
        $this->db->set('lieu_deliberation', $parametre['lieu_deliberation']);

        $this->db->update($this->table_parametre, $parametre);
    }
}