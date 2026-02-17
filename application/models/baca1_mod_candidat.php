<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BACA1_MOD_Candidat extends CI_Model{

    private $table_candidat = 'candidat_baca1';

    public function __construct(){
        parent::__construct();
        $this->load->database();
    }

    public function enregistrer_candidat($candidat = array()){
        $this->db->set('nom', $candidat['nom']);
        $this->db->set('prenoms', $candidat['prenoms']);
        $this->db->set('matricule', $candidat['matricule']);
        $this->db->set('numero_table', $candidat['numero_table']);
        $this->db->set('date_naissance', $candidat['date_naissance']);
        $this->db->set('lieu_naissance', $candidat['lieu_naissance']);
        $this->db->set('classe', $candidat['classe']);
        $this->db->set('lv1', $candidat['lv1']);
        $this->db->set('lv2', $candidat['lv2']);
        $this->db->set('genre', $candidat['genre']);
        $this->db->set('dispense_eps', $candidat['dispense_eps']);
        $this->db->set('code', $candidat['code']);
        
        $this->db->insert($this->table_candidat);
    }

    public function obtenir_candidats(){
        return $this->db->order_by('id_candidat', 'ASC')->get($this->table_candidat);

    }

    public function obtenir_candidats_02(){
        return $this->db->get($this->table_candidat);
    }

    public function obtenir_candidats_ordonne(){
        return $this->db->order_by('nom', 'ASC')->get($this->table_candidat);

    } 
    
    public function rechercher_candidats($numero_table){
        return $this->db->like('numero_table', $numero_table)->get($this->table_candidat);
    }
    
    public function obtenir_candidat($id){
        return $this->db->where('id_candidat', $id)->get($this->table_candidat);
    }

    public function obtenir_candidats_limit_15($limit){
        $this->db->limit(15, $limit);
        return $this->db->get($this->table_candidat);
    }


    public function obtenir_candidats_limit_30($limit){
        $this->db->limit(30, $limit);
        return $this->db->get($this->table_candidat);
    }
/** Modifier les informations du candidat dans la base de donnée
 * 
 * @param type $candidat
 */    
    public function modifier_candidat($candidat = []){
        
        $this->db->where('id_candidat', $candidat['id_candidat']);
        $this->db->update($this->table_candidat, $candidat);

    }
    
    public function supprimer_candidat($id_candidat){
        $this->db->where('id_candidat', $id_candidat);
        $this->db->delete($this->table_candidat);
    }
}