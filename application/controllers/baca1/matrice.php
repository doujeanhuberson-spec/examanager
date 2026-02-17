<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Matrice extends CI_Controller{
    private $fichier;
    public $cpt;
    private $coef;
    private $data;
    private $total;
    private $moyenne;
    private $resultat;
    private $total_coefficient;

    private $note = array(
        'id_candidat'=>null,
        'frae'=>null,
        'frao'=>null,
        'math'=>null,
        'philo'=>null,
        'lv1'=>null,
        'lv2'=>null,
        'hgeo'=>null,
        'lv2'=>null,
        'hgeo'=>null,
        'eps'=>null,
        'fac1'=>null,
        'fac2'=>null,
        'present'=>null,
        'total'=>null,
        'moyenne'=>null,
        'resultat'=>null,
        'mention'=>null
    );

    private function mention(){
        $this->moyenne = $this->total / $this->total_coefficient;

        if ($this->moyenne < 5){
            $this->mention = "TRES-FAIBLE";
        } elseif ($this->moyenne < 7){
            $this->mention = "FAIBLE";
        } elseif ($this->moyenne < 10){
            $this->mention = "MEDIOCRE";
        } elseif ($this->moyenne < 12){
            $this->mention = "PASSABLE";
        } elseif ($this->moyenne < 14){
            $this->mention = "ASSEZ-BIEN";
        } elseif ($this->moyenne < 16){
            $this->mention = "BIEN";
        } else {
            $this->mention = "TRES-BIEN";
        }

        return $this->mention;
    }

    private function resultat(){
        if ($this->total < 160){
            $this->resultat = "REFUSE";
        } elseif ($this->total < 200){
            $this->resultat = "ADMISSIBLE";
        } else {
            $this->resultat = "ADMIS";
        }

        return $this->resultat;
    }

    public function __construct() {
        parent::__construct();
        $this->load->model('baca1_mod_candidat', 'baca1_mod_candidat');
        $this->load->model('baca1_mod_matrice', 'baca1_mod_matrice');
        $this->load->helper('form');
//        $this->fichier = __DIR__ . DIRECTORY_SEPARATOR . 'baca1_curseur.txt';
        $this->fichier = 'C:\wamp64\www\exam\baca1_curseur.txt';
        $this->cpt = 0;
        $this->data = null;
        $this->data['coefficients'] = $this->baca1_mod_matrice->obtenir_coefficient_matiere()->result();
        $this->data['candidats'] = $this->baca1_mod_candidat->obtenir_candidats()->result();
        $this->data['notes'] = $this->baca1_mod_matrice->obtenir_notes()->result();
    }

    public function index(){
        if ($this->data['candidats'] == null){redirect('baca1/erreur');}
        $this->data['notes'] = $this->baca1_mod_matrice->obtenir_notes()->result();
        $this->load->view('baca1/view_enregistrer_note', $this->data);
    }

    public function enregistrement_note(){

        

        $this->total_coefficient = $this->data['coefficients'][0]->coef_fe
                                + $this->data['coefficients'][0]->coef_fo
                                + $this->data['coefficients'][0]->coef_math
                                + $this->data['coefficients'][0]->coef_philo
                                + $this->data['coefficients'][0]->coef_hg
                                + $this->data['coefficients'][0]->coef_lv1
                                + $this->data['coefficients'][0]->coef_lv2;

        $num = $this->baca1_mod_matrice->obtenir_notes()->num_rows();

        for($cpt=0;$cpt<=$num;$cpt++){
            $this->note['id_candidat'] = $_POST['id_candidat'][$cpt];
            $this->note['frae'] = $_POST['frae'][$cpt];
            $this->note['frao'] = $_POST['frao'][$cpt];
            $this->note['math'] = $_POST['math'][$cpt];
            $this->note['philo'] = $_POST['philo'][$cpt];
            $this->note['lv1'] = $_POST['lv1'][$cpt];
            $this->note['lv2'] = $_POST['lv2'][$cpt];
            $this->note['hgeo'] = $_POST['hgeo'][$cpt];
            $this->note['eps'] = $_POST['eps'][$cpt];
            $this->note['fac1'] = $_POST['fac1'][$cpt];
            $this->note['fac2'] = $_POST['fac2'][$cpt];
            $this->note['present'] = $_POST['present'][$cpt];

            $this->total = $this->note['frae'] * $this->data['coefficients'][0]->coef_fe
                    +  $this->note['frao'] * $this->data['coefficients'][0]->coef_fo
                    +  $this->note['math'] * $this->data['coefficients'][0]->coef_math
                    +  $this->note['philo'] * $this->data['coefficients'][0]->coef_philo
                    +  $this->note['lv1'] * $this->data['coefficients'][0]->coef_lv1
                    +  $this->note['lv2'] * $this->data['coefficients'][0]->coef_lv2
                    +  $this->note['hgeo'] * $this->data['coefficients'][0]->coef_hg
                    +  $this->note['eps']
                    +  $this->note['fac1']
                    +  $this->note['fac2'];

            $this->moyenne = ($this->total / $this->total_coefficient);

            $this->note['total'] = $this->total;
            $this->note['moyenne'] = $this->moyenne;
            $this->note['resultat'] = $this->resultat();
            $this->note['mention'] = $this->mention();

            $this->baca1_mod_matrice->modifier_note($this->note);
        }

        $this->data['notes'] = $this->baca1_mod_matrice->obtenir_notes()->result();
        $this->load->view('baca1/view_enregistrer_note', $this->data);
    }

    public function enregistrer_notes_csv(){
        $mimes =  array('application/vnd.ms-excel','text/plain','text/csv','text/tsv');

        if(in_array($_FILES["file"]["type"],$mimes)){

            $file = $_FILES["file"]["tmp_name"];

            $count = 0;

            $file_open = fopen($file, "r");

            while (($csv = fgetcsv($file_open, 1000, ";")) !== false)
            {
                $count++;

                $note['id_candidat'] = $csv[0];
                $note['frae'] = $csv[1];
                $note['frao'] = $csv[2];
                $note['math'] = $csv[3];
                $note['philo'] = $csv[4];
                $note['lv1'] = $csv[5];
                $note['lv2'] = $csv[6];
                $note['hgeo'] = $csv[7];
                $note['eps'] = $csv[8];
                $note['fac1'] = $csv[9];
                $note['fac2'] = $csv[10];
                $note['present'] = $csv[11];

                if($count == 1) continue; //skips inserting titles.

                $this->baca1_mod_matrice->modifier_note($note);
                $this->data['notes'] = $this->baca1_mod_matrice->obtenir_notes()->result();
                //$this->load->view('baca1/view_enregistrer_note', $data);
            }

            fclose($file_open);

        }
        $this->load->view('baca1/view_enregistrer_note', $this->data);
    }

    public function telecharger_note_csv(){
        if ($this->data['candidats'] == null){redirect('baca1/erreur');}

        header('Content-type:application/csv');
        header('Content-disposition:attachment;filename="notes_baca1.csv"');
        $fp = fopen('php://output', 'w');
        $entete = array('id_candidat', 'frae', 'frao', 'math', 'philo', 'lv1e', 'lv2o', 'hgeo', 'eps', 'fac1', 'fac2', 'present', 'numero_table', 'matricule', 'genre', 'total', 'moyenne', 'resultat', 'mention', 'code');
        fputcsv($fp, $entete, ';');
        $notes = $this->baca1_mod_matrice->obtenir_notes()->result();
        foreach ($notes as $note){
            $ligne = array($note->id_candidat, $note->frae, $note->frao, $note->math, $note->philo, $note->lv1, $note->lv2, $note->hgeo, $note->eps, $note->fac1, $note->fac2, $note->present, $note->num_table_candidat, $note->matricule_candidat, $note->genre_candidat, $note->total, $note->moyenne, $note->resultat, $note->mention, $note->code);
            fputcsv($fp, $ligne, ';');
        }
        fclose($fp);


    }

}