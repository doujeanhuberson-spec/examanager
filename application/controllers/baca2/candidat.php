<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Candidat extends CI_Controller{
    private $candidat = array(
        'nom'=>null,
        'prenoms'=>null,
        'matricule'=>null,
        'numero_table'=>null,
        'date_naissance'=>null,
        'lieu_naissance'=>null,
        'classe'=>null,
        'lv1'=>null,
        'lv2'=>null,
        'genre'=>null

    );

    private $data;
    
    private $numero_table;
    
    public function __construct(){
        parent::__construct();
        $this->load->model('baca2_mod_candidat', 'baca2_mod_candidat');
        $this->load->model('baca2_mod_matrice', 'baca2_mod_matrice');
        $this->data['candidats'] = $this->baca2_mod_candidat->obtenir_candidats()->result();
        $this->numero_table = '';
    }
    
    public function index(){
        $this->load->view('baca2/view_enregistrer_candidat');
    }
    
    private function _enregistrer_candidat($candidat = array()){
        $this->baca2_mod_candidat->enregistrer_candidat($candidat);
    }

    public function gestion_candidat(){

        if ($this->data['candidats'] == null){redirect('baca2/erreur');}
        if (isset($_POST['rechercher'])){
            $this->numero_table = $this->input->post('numero_table');
            $data['candidats'] = $this->baca2_mod_candidat->rechercher_candidats($this->numero_table)->result();
            $this->load->view('baca2/view_gerer_candidat', $data);
        } else {
            $data['candidats'] = $this->baca2_mod_candidat->obtenir_candidats_ordonne()->result();
            $this->load->view('baca2/view_gerer_candidat', $data);
        }
    }

    public function enregistrement_candidat_form(){
        $this->candidat['nom'] = strtoupper($this->input->post('nom'));
        $this->candidat['prenoms'] = strtoupper($this->input->post('prenoms'));
        $this->candidat['matricule'] = strtoupper($this->input->post('matricule'));
        $this->candidat['numero_table'] = strtoupper($this->input->post('numero_table'));
        $this->candidat['date_naissance'] = strtoupper($this->input->post('date_naissance'));
        $this->candidat['lieu_naissance'] = strtoupper($this->input->post('lieu_naissance'));
        $this->candidat['classe'] = strtoupper($this->input->post('classe'));
        $this->candidat['lv1'] = strtoupper($this->input->post('lv1'));
        $this->candidat['lv2'] = strtoupper($this->input->post('lv2'));
        $this->candidat['genre'] = strtoupper($this->input->post('genre'));
        $this->candidat['dispense_eps'] = strtoupper($this->input->post('dispense'));
        $this->candidat['code'] = $this->input->post('code');

        $this->baca2_mod_candidat->enregistrer_candidat($this->candidat);
        $data['candidat'] = $this->baca2_mod_candidat->obtenir_candidats()->last_row();

        $this->baca2_mod_matrice->ajouter_notes_zero($data['candidat']->id_candidat, $data['candidat']->nom_candidat, $data['candidat']->prenoms_candidat, $data['candidat']->num_table_candidat, $data['candidat']->matricule_candidat, $data['candidat']->classe_candidat, $data['candidat']->genre_candidat);
        $this->load->view('baca2/view_enregistrer_candidat');
    }

    public function enregistrer_candidat_csv(){
        $mimes =  array('application/vnd.ms-excel','text/plain','text/csv','text/tsv');

        if(in_array($_FILES["file"]["type"],$mimes)){

            $file = $_FILES["file"]["tmp_name"];

            $count = 0;

            $file_open = fopen($file, "r");

            while (($csv = fgetcsv($file_open, 1000, ";")) !== false)
            {
                $count++;
                $this->cpt++;
                
                $this->candidat['nom'] = strtoupper($csv[0]);
                $this->candidat['prenoms'] = strtoupper($csv[1]);
                $this->candidat['matricule'] = strtoupper($csv[2]);
                $this->candidat['numero_table'] = strtoupper($csv[3]);
                //$this->candidat['date_naissance'] = date("Y-m-d", strtotime($csv[4]));
                $this->candidat['date_naissance'] = date("Y-m-d", strtotime(strtr($csv[4], '/', '-')));
                //$this->candidat['date_naissance'] = $csv[4];
                $this->candidat['lieu_naissance'] = strtoupper($csv[5]);
                $this->candidat['classe'] = strtoupper($csv[6]);
                $this->candidat['lv1'] = strtoupper($csv[7]);
                $this->candidat['lv2'] = strtoupper($csv[8]);
                $this->candidat['genre'] = strtoupper($csv[9]);
                $this->candidat['dispense_eps'] = strtoupper($csv[10]);
                $this->candidat['code'] = strtoupper($csv[11]);

                if($count == 1) continue; //skips inserting titles.

                $this->baca2_mod_candidat->enregistrer_candidat($this->candidat);
                $this->baca2_mod_matrice->zero_fill($count - 1, $csv[0], $csv[1], $csv[3], $csv[2], $csv[6], $csv[9], $csv[11]);
                // $this->load->view('baca2/view_enregistrer_candidat');
            }

            fclose($file_open); 
            
        }
        $this->load->view('baca2/view_enregistrer_candidat');
    }
    
    public function modifier_candidat($id){
        
        if (isset($_POST['modifier'])){
            
            $this->candidat['nom'] = strtoupper($this->input->post('nom'));
            $this->candidat['prenoms'] = strtoupper($this->input->post('prenoms'));
            $this->candidat['matricule'] = strtoupper($this->input->post('matricule'));
            $this->candidat['numero_table'] = strtoupper($this->input->post('numero_table'));
            $this->candidat['date_naissance'] = $this->input->post('date_naissance');
            $this->candidat['lieu_naissance'] = strtoupper($this->input->post('lieu_naissance'));
            $this->candidat['classe'] = strtoupper($this->input->post('classe'));
            $this->candidat['lv1'] = strtoupper($this->input->post('lv1'));
            $this->candidat['lv2'] = strtoupper($this->input->post('lv2'));
            $this->candidat['genre'] = strtoupper($this->input->post('genre'));
            $this->candidat['dispense_eps'] = strtoupper($this->input->post('dispense'));
            $this->candidat['id_candidat'] = $this->input->post('id_candidat');
            
            $this->baca2_mod_candidat->modifier_candidat($this->candidat);
//            $this->load->view('baca2/view_gerer_candidat');
            redirect("baca2/candidat/gestion_candidat");
        }

        $data['candidat'] = $this->baca2_mod_candidat->obtenir_candidat($id)->result();
        $data['id_candidat'] = $id;
        $this->load->view('baca2/view_modifier_candidat', $data);
    }
    
    public function supprimer_candidat($id){
        $this->baca2_mod_candidat->supprimer_candidat($id);
        $this->baca2_mod_matrice->supprimer_notes($id);
        redirect("baca2/candidat/gestion_candidat");
    }

    public function telecharger_liste(){
        if ($this->data['candidats'] == null){redirect('baca2/erreur');}

        header('Content-type:application/csv');
        header('Content-disposition:attachment;filename="candidats_baca2.csv"');
        $fp = fopen('php://output', 'w');
        $entete = array('nom', 'prenoms', 'matricule', 'numero_table', 'date_naissance', 'lieu_naissance', 'classe', 'lv1', 'lv2', 'genre', 'dispense', 'code');
        fputcsv($fp, $entete, ';');
        $candidats = $this->baca2_mod_candidat->obtenir_candidats()->result();
        foreach ($candidats as $candidat){
            $ligne = array($candidat->nom, $candidat->prenoms, $candidat->matricule, $candidat->numero_table, $candidat->date_naissance, $candidat->lieu_naissance, $candidat->classe, $candidat->lv1, $candidat->lv2, $candidat->genre, $candidat->dispense_eps, $candidat->code);
            fputcsv($fp, $ligne, ';');
        }
        fclose($fp);


    }

    

}