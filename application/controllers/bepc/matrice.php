<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once('pdf.php');

class Matrice extends CI_Controller{
    private $coef;
    private $total;
    private $moyenne;
    private $resultat;
    private $total_coefficient;
    private $total_coef_init;
    private $note;
    private $pdf;
    private $data;
    private $candidat_statut_eps;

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

    /*private function resultat(){
        switch ($this->candidat_statut_eps){
            case 'OUI': {$this->note['resultat'] = $this->resultat_dispense(); break;}
            case 'NON': {$this->note['resultat'] = $this->resultat_non_dispense(); break;}
            default: break;
        }
    }*/

    public function resultat(){
        if ($this->candidat_statut_eps == 'OUI'){
            $resultat = $this->resultat_dispense();
        }else {
            $resultat = $this->resultat_non_dispense();
        } 
        return $resultat;
    }

    private function resultat_non_dispense(){
        if ($this->total < 140){
            $this->resultat = "REFUSE";
        } elseif ($this->total < 180){
            $this->resultat = "ADMISSIBLE";
        } else {
            $this->resultat = "ADMIS";
        }

        return $this->resultat;
    }

    private function resultat_dispense(){
        if ($this->total < 140){
            $this->resultat = "REFUSE";
        } elseif ($this->total < 170){
            $this->resultat = "ADMISSIBLE";
        } else {
            $this->resultat = "ADMIS";
        }

        return $this->resultat;
    }
/**
 * 
 */
    public function __construct() {
        parent::__construct();
        $this->load->model('bepc_mod_candidat', 'bepc_mod_candidat');
        $this->load->model('bepc_mod_matrice', 'bepc_mod_matrice');
        $this->load->model('mod_parametre', 'parametre');
        $this->load->helper('form');
        $this->pdf = new PDF('L', 'mm', 'A4');
        $this->pdf->SetMargins(6, 1, 1);
        $this->data['cpt'] = 0;
        $this->data['coefficients'] = $this->bepc_mod_matrice->obtenir_coefficient_matiere()->result();
        $this->data['candidats'] = $this->bepc_mod_candidat->obtenir_candidats()->result();
        $this->data['notes'] = $this->bepc_mod_matrice->obtenir_notes()->result();
    }

    public function index(){
        if ($this->data['candidats'] == null){redirect('bepc/erreur');}
        $this->data['notes'] = $this->bepc_mod_matrice->obtenir_notes()->result();
        $this->load->view('bepc/view_enregistrer_note', $this->data);
    }

    public function enregistrement_note(){

        $this->total_coefficient = $this->data['coefficients'][0]->coef_cf
                                + $this->data['coefficients'][0]->coef_orth
                                + $this->data['coefficients'][0]->coef_math
                                + $this->data['coefficients'][0]->coef_pc
                                + $this->data['coefficients'][0]->coef_svt
                                + $this->data['coefficients'][0]->coef_ange
                                + $this->data['coefficients'][0]->coef_ango
                                + $this->data['coefficients'][0]->coef_lv2
                                + $this->data['coefficients'][0]->coef_hg
                                + $this->data['coefficients'][0]->coef_edhc
                                + $this->data['coefficients'][0]->coef_eps;

        $this->total_coef_init = $this->total_coefficient;



        $num = $this->bepc_mod_matrice->obtenir_notes()->num_rows();

        for($cpt=0;$cpt<=$num;$cpt++){
            $this->note['id_candidat'] = (int)$_POST['id_candidat'][$cpt];
            $this->note['cfra'] = (float)$_POST['cfra'][$cpt];
            $this->note['orth'] = (float)$_POST['orth'][$cpt];
            $this->note['math'] = (float)$_POST['math'][$cpt];
            $this->note['phch'] = (float)$_POST['phch'][$cpt];
            $this->note['svt'] = (float)$_POST['svt'][$cpt];
            $this->note['ange'] = (float)$_POST['ange'][$cpt];
            $this->note['ango'] = (float)$_POST['ango'][$cpt];
            $this->note['lv2'] = (float)$_POST['lv2'][$cpt];
            $this->note['hgeo'] = (float)$_POST['hgeo'][$cpt];
            $this->note['edhc'] = (float)$_POST['edhc'][$cpt];
            $this->note['eps'] = (float)$_POST['eps'][$cpt];
            $this->note['present'] = $_POST['present'][$cpt];



            $this->total = $this->note['cfra'] * (int)$this->data['coefficients'][0]->coef_cf
                    +  $this->note['orth'] * (int)$this->data['coefficients'][0]->coef_orth
                    +  $this->note['math'] * (int)$this->data['coefficients'][0]->coef_math
                    +  $this->note['phch'] * (int)$this->data['coefficients'][0]->coef_pc
                    +  $this->note['svt'] * (int)$this->data['coefficients'][0]->coef_svt
                    +  $this->note['ange'] * (int)$this->data['coefficients'][0]->coef_ange
                    +  $this->note['ango'] * (int)$this->data['coefficients'][0]->coef_ango
                    +  $this->note['lv2'] * (int)$this->data['coefficients'][0]->coef_lv2
                    +  $this->note['hgeo'] * (int)$this->data['coefficients'][0]->coef_hg
                    +  $this->note['edhc'] * (int)$this->data['coefficients'][0]->coef_edhc
                    +  $this->note['eps'] * (int)$this->data['coefficients'][0]->coef_eps;


            $candidat = $this->bepc_mod_candidat->obtenir_candidat($this->note['id_candidat'])->result_array();
            $this->candidat_statut_eps = $candidat[$cpt]['dispense_eps'];

            if ($this->candidat_statut_eps == 'OUI'){
                $this->total_coefficient -= 1;
            }

            $this->moyenne = ((float)$this->total / (int)$this->total_coefficient);



            $this->note['total'] = $this->total;
            $this->note['moyenne'] = $this->moyenne;
            $this->note['resultat'] = $this->resultat();
            $this->note['mention'] = $this->mention();

            $this->bepc_mod_matrice->modifier_note($this->note);

            $this->total_coefficient = $this->total_coef_init;



        }

        $this->data['notes'] = $this->bepc_mod_matrice->obtenir_notes()->result();
        $this->load->view('bepc/view_enregistrer_note', $this->data);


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
                $note['cfra'] = $csv[1];
                $note['orth'] = $csv[2];
                $note['math'] = $csv[3];
                $note['phch'] = $csv[4];
                $note['svt'] = $csv[5];
                $note['ange'] = $csv[6];
                $note['ango'] = $csv[7];
                $note['lv2'] = $csv[8];
                $note['hgeo'] = $csv[9];
                $note['edhc'] = $csv[10];
                $note['eps'] = $csv[11];
                $note['present'] = $csv[12];

                if($count == 1) continue; //skips inserting titles.

                $this->bepc_mod_matrice->modifier_note($note);

                //$this->load->view('bepc/view_enregistrer_note', $data);
            }

            fclose($file_open);

        }
        $this->data['notes'] = $this->bepc_mod_matrice->obtenir_notes()->result();
        $this->load->view('bepc/view_enregistrer_note', $this->data);
    }
/** Afficher la matrice de la classe
 * 
 * @param type $classe
 */
    public function afficher_matrice_classe($classe){
        $classe = str_replace('%20', ' ', $classe);
        $num_notes = $this->bepc_mod_matrice->obtenir_notes_classe($classe)->num_rows();
        $this->data['parametre'] = $this->parametre->obtenir_parametre()->row();
        $this->pdf->SetTitle('Matrice '.$classe);

        for($cpt=0;$cpt<ceil($num_notes / 15);$cpt++){
            $this->pdf->AddPage();
            $this->pdf->Image('images/armoirie.png', 262, 10, 16, 16);
            $this->pdf->SetFont('Helvetica', '', 9);
            $this->pdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
            $this->pdf->Cell(160, 7, '', 0, 0, 'C');
            $this->pdf->SetFont('Helvetica', '', 7);
            $this->pdf->Cell(80, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'C');
            $this->pdf->SetFont('Helvetica', '', 9);
            $this->pdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
            $this->pdf->Cell(125, 7, '', 0, 1, 'C');
            $this->pdf->Cell(65, 7, '----------------', 0, 0, 'C');
            $this->pdf->Cell(125, 7, '', 0, 1, 'C');
            $this->pdf->Cell(65, 7, $this->data['parametre']->nom_centre, 0, 0, 'C');
            $this->pdf->Cell(125, 7, '', 0, 1, 'C');
            $this->pdf->SetFont('Helvetica', 'B', 24);
            $this->pdf->Cell(0, 30, 'MATRICE CLASSE DE '.$classe, 0, 1, 'C');

            $this->pdf->SetFont('Helvetica', 'B', 11);
            $this->pdf->Cell(35, 7, 'NUMERO TABLE', 1, 0, 'C');
            $this->pdf->Cell(95, 7, 'NOM ET PRENOMS', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'CFRA', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'ORTH', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'MATH', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'PHCH', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'SVT', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'ANG e', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'ANG o', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'LV2', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'HGEO', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'EDHC', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'EPS', 1, 1, 'C');

            $this->data['notes'] = $this->bepc_mod_matrice->obtenir_notes_classe_limit_15($this->compteur, $classe)->result();
            // $num_notes = $this->bepc_mod_matrice->obtenir_notes_limit_15($this->compteur)->num_rows();
            $this->pdf->SetFont('Helvetica', '', 11);
            foreach ($this->data['notes'] as $data){
                $this->pdf->Cell(35, 7, $data->num_table_candidat, 1, 0, 'C');
                //$prenoms = explode(' ', $data->prenoms_candidat);
                $this->pdf->Cell(95, 7, $data->nom_candidat.' '.$data->prenoms_candidat, 1, 0, '');
                $this->pdf->Cell(14, 7, $data->cfra, 1, 0, 'C');
                $this->pdf->Cell(14, 7, $data->orth, 1, 0, 'C');
                $this->pdf->Cell(14, 7, $data->math, 1, 0, 'C');
                $this->pdf->Cell(14, 7, $data->phch, 1, 0, 'C');
                $this->pdf->Cell(14, 7, $data->svt, 1, 0, 'C');
                $this->pdf->Cell(14, 7, $data->ange, 1, 0, 'C');
                $this->pdf->Cell(14, 7, $data->ango, 1, 0, 'C');
                $this->pdf->Cell(14, 7, $data->lv2, 1, 0, 'C');
                $this->pdf->Cell(14, 7, $data->hgeo, 1, 0, 'C');
                $this->pdf->Cell(14, 7, $data->edhc, 1, 0, 'C');
                $this->pdf->Cell(14, 7, $data->eps, 1, 1, 'C');

                $this->compteur++;
            }
        }

        $this->pdf->OutPut();

    }

    public function telecharger_note_csv(){
        if ($this->data['candidats'] == null){redirect('bepc/erreur');}

        header('Content-type:application/csv');
        header('Content-disposition:attachment;filename="notes_bepc.csv"');
        $fp = fopen('php://output', 'w');
        $entete = array('id_candidat', 'cfra', 'orth', 'math', 'phch', 'svt', 'ange', 'ango', 'lv2', 'hgeo', 'edhc', 'eps', 'present', 'numero_table', 'matricule', 'genre', 'total', 'moyenne', 'resultat', 'mention', 'code');
        fputcsv($fp, $entete, ';');
        $notes = $this->bepc_mod_matrice->obtenir_notes()->result();
        foreach ($notes as $note){
            $ligne = array($note->id_candidat, $note->cfra, $note->orth, $note->math, $note->phch, $note->svt, $note->ange, $note->ango, $note->lv2, $note->hgeo, $note->edhc, $note->eps, $note->present, $note->num_table_candidat, $note->matricule_candidat, $note->genre_candidat, $note->total, round($note->moyenne, 2), $note->resultat, $note->mention, $note->code);
            fputcsv($fp, $ligne, ';');
        }
        fclose($fp);


    }

}