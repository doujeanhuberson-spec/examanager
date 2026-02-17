<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Candidat extends CI_Controller{
    private $candidat;
    private $data;
    public $cpt;
    private $matrice;
    
    private $numero_table;

    private function verifier_internet($sCheckHost = 'www.mena-desps.org'){
        return @fsockopen($sCheckHost, 80);
    }

    public function __construct(){
        parent::__construct();
        $this->load->model('bepc_mod_candidat', 'bepc_mod_candidat');
        $this->load->model('bepc_mod_matrice', 'bepc_mod_matrice');
        $this->data['candidats'] = $this->bepc_mod_candidat->obtenir_candidats()->result();
        $this->numero_table = '';
        $this->cpt = 0;
    }
    
    public function index(){
        $connecte = $this->verifier_internet();

        if ($connecte){
            $this->data['connecte'] = false;
        } else {
            $this->data['connecte'] = true;
        }

        $this->load->view('bepc/view_enregistrer_candidat', $this->data);
    }
    
    private function _enregistrer_candidat($candidat = array()){
        $this->bepc_mod_candidat->enregistrer_candidat($candidat);
    }

    

    public function gestion_candidat(){

        if ($this->data['candidats'] == null){redirect('bepc/erreur');}
        if (isset($_POST['rechercher'])){
            $this->numero_table = $this->input->post('numero_table');
            $data['candidats'] = $this->bepc_mod_candidat->rechercher_candidats($this->numero_table)->result();
            $this->load->view('bepc/view_gerer_candidat', $data);
        } else {
            $data['candidats'] = $this->bepc_mod_candidat->obtenir_candidats_ordonne()->result();
            $this->load->view('bepc/view_gerer_candidat', $data);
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
        $this->candidat['lv2'] = strtoupper($this->input->post('lv2'));
        $this->candidat['genre'] = strtoupper($this->input->post('genre'));
        $this->candidat['dispense'] = strtoupper($this->input->post('dispense'));
        $this->candidat['code'] = $this->input->post('code');

        $this->bepc_mod_candidat->enregistrer_candidat($this->candidat);

        /*$options = array(
                        "ssl"=> array(
                                    "verify_peer"=>false,
                                    "verify_peer_name"=>false,
                                ),
                    );
        $photo = file_get_contents("https://agfne.sigfne.net/vas/picture-prod/".$this->candidat['matricule'], false, stream_context_create($options));
        file_put_contents('photos/bepc/'.$this->candidat['matricule'].'.jpg', $photo);*/

        $data['candidat'] = $this->bepc_mod_candidat->obtenir_candidats()->last_row();

        $this->bepc_mod_matrice->ajouter_notes_zero($data['candidat']->id_candidat, $data['candidat']->nom_candidat, $data['candidat']->prenoms_candidat, $data['candidat']->num_table_candidat, $data['candidat']->matricule_candidat, $data['candidat']->classe_candidat, $data['candidat']->genre_candidat, $data['candidat']->code);
        $this->load->view('bepc/view_enregistrer_candidat');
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
                $this->candidat['lv2'] = strtoupper($csv[7]);
                $this->candidat['genre'] = strtoupper($csv[8]);
                $this->candidat['dispense_eps'] = strtoupper($csv[9]);
                $this->candidat['code'] = $csv[10];

                if($count == 1) continue; //skips inserting titles.

                $this->bepc_mod_candidat->enregistrer_candidat($this->candidat);
                $this->bepc_mod_matrice->zero_fill($count - 1, $csv[0], $csv[1], $csv[3], $csv[2], $csv[6], $csv[8], $csv[10]);


                // $this->load->view('bepc/view_enregistrer_candidat');
            }

            fclose($file_open);

            /*$candidats = $this->bepc_mod_candidat->obtenir_photo_candidat()->result();
            $options = array(
                        "ssl"=> array(
                                    "verify_peer"=>false,
                                    "verify_peer_name"=>false,
                                ),
                    );

            foreach ($candidats as $candidat){
                $photo = file_get_contents("https://agfne.sigfne.net/vas/picture-prod/".$candidat->matricule, false, stream_context_create($options));
                //$photo = file_get_contents("https://agfne.sigfne.net/vas/picture-prod/".$candidat->matricule);
                file_put_contents('photos/bepc/'.$candidat->matricule.'.jpg', $photo);
            }*/
            
        }
        $this->load->view('bepc/view_enregistrer_candidat', $this->data);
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
            $this->candidat['lv2'] = strtoupper($this->input->post('lv2'));
            $this->candidat['genre'] = strtoupper($this->input->post('genre'));
            $this->candidat['dispense_eps'] = strtoupper($this->input->post('dispense'));
            $this->candidat['id_candidat'] = $this->input->post('id_candidat');
            $this->candidat['code'] = $this->input->post('code');

            $this->matrice['nom_candidat'] = strtoupper($this->input->post('nom'));
            $this->matrice['prenoms_candidat'] = strtoupper($this->input->post('prenoms'));
            $this->matrice['matricule_candidat'] = strtoupper($this->input->post('matricule'));
            $this->matrice['num_table_candidat'] = strtoupper($this->input->post('numero_table'));
            //$this->candidat['date_naissance'] = $this->input->post('date_naissance');
            //$this->candidat['lieu_naissance'] = strtoupper($this->input->post('lieu_naissance'));
            $this->matrice['classe_candidat'] = strtoupper($this->input->post('classe'));
            //$this->candidat['lv2'] = strtoupper($this->input->post('lv2'));
            $this->matrice['genre_candidat'] = strtoupper($this->input->post('genre'));
            //$this->candidat['dispense_eps'] = strtoupper($this->input->post('dispense'));
            $this->matrice['id_candidat'] = $this->input->post('id_candidat');
            $this->matrice['code'] = $this->input->post('code');
            
            $this->bepc_mod_candidat->modifier_candidat($this->candidat);
            $this->bepc_mod_matrice->modifier_matrice($this->matrice);
//            $this->load->view('bepc/view_gerer_candidat');
            redirect("bepc/candidat/gestion_candidat");
        }
        
        $data['candidat'] = $this->bepc_mod_candidat->obtenir_candidat($id)->result();
        $data['id_candidat'] = $id;
        $this->load->view('bepc/view_modifier_candidat', $data);
    }
    
    public function supprimer_candidat($id){
        $this->bepc_mod_candidat->supprimer_candidat($id);
        $this->bepc_mod_matrice->supprimer_notes($id);
        redirect("bepc/candidat/gestion_candidat");
    }

    public function telecharger_liste(){
        //if ($this->data['candidats'] == null){redirect('bepc/erreur');}

        header('Content-type:application/csv');
        header('Content-disposition:attachment;filename="candidats_bepc.csv"');
        $fp = fopen('php://output', 'w');
        $entete = array('nom', 'prenoms', 'matricule', 'numero_table', 'date_naissance', 'lieu_naissance', 'classe', 'lv2', 'genre', 'dispense', 'code');
        fputcsv($fp, $entete, ';');
        $candidats = $this->bepc_mod_candidat->obtenir_candidats()->result();
        foreach ($candidats as $candidat){
            $ligne = array($candidat->nom, $candidat->prenoms, $candidat->matricule, $candidat->numero_table, $candidat->date_naissance, $candidat->lieu_naissance, $candidat->classe, $candidat->lv2, $candidat->genre, $candidat->dispense_eps, $candidat->code);
            fputcsv($fp, $ligne, ';');
        }
        fclose($fp);


    }

    

}