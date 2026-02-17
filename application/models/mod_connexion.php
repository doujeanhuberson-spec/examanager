<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MOD_Connexion extends CI_Model{
    private $table = 'utilisateur';
    
    public function verifier_utilisateur($infos = array()){
        return  $this->db->where($infos)->count_all_results($this->table);
    }
}