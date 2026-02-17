<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once('pdf.php');

class Matrice extends CI_Controller{
    private $coef;
    private $total;
    private $moyenne;
    private $resultat;
    private $total_coefficient;
    private $note;
    private $pdf;
    private $data;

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
        $this->load->model('bacd_mod_candidat', 'bacd_mod_candidat');
        $this->load->model('bacd_mod_matrice', 'bacd_mod_matrice');
        $this->load->model('mod_parametre', 'parametre');
        $this->load->helper('form');
        $this->pdf = new PDF('L', 'mm', 'A4');
        $this->pdf->SetMargins(6, 1, 1);
//        $this->fichier = __DIR__ . DIRECTORY_SEPARATOR . 'bepc_curseur.txt';
        $this->fichier = 'C:\wamp64\www\exam\bepc_curseur.txt';
        $this->cpt = 0;
        $this->data = null;
        $this->data['coefficients'] = $this->bacd_mod_matrice->obtenir_coefficient_matiere()->result();
        $this->data['candidats'] = $this->bacd_mod_candidat->obtenir_candidats()->result();
        $this->data['notes'] = $this->bacd_mod_matrice->obtenir_notes()->result();

    }

    public function index(){
        if ($this->data['candidats'] == null){redirect('bacd/erreur');}
        $this->data['notes'] = $this->bacd_mod_matrice->obtenir_notes()->result();
        $this->load->view('bacd/view_enregistrer_note', $this->data);
    }
    public function enregistrement_note(){

        $this->total_coefficient = $this->data['coefficients'][0]->coef_fe
                            + $this->data['coefficients'][0]->coef_fo
                            + $this->data['coefficients'][0]->coef_math
                            + $this->data['coefficients'][0]->coef_pc
                            + $this->data['coefficients'][0]->coef_svt
                            + $this->data['coefficients'][0]->coef_ango
                            + $this->data['coefficients'][0]->coef_philo
                            + $this->data['coefficients'][0]->coef_hg;

        $num = $this->bacd_mod_matrice->obtenir_notes()->num_rows();

        for($cpt=0;$cpt<=$num;$cpt++){
            $this->note['id_candidat'] = $_POST['id_candidat'][$cpt];
            $this->note['frae'] = $_POST['frae'][$cpt];
            $this->note['frao'] = $_POST['frao'][$cpt];
            $this->note['math'] = $_POST['math'][$cpt];
            $this->note['phch'] = $_POST['phch'][$cpt];
            $this->note['svt'] = $_POST['svt'][$cpt];
            $this->note['ango'] = $_POST['ango'][$cpt];
            $this->note['philo'] = $_POST['philo'][$cpt];
            $this->note['hgeo'] = $_POST['hgeo'][$cpt];
            $this->note['fac1'] = $_POST['fac1'][$cpt];
            $this->note['fac2'] = $_POST['fac2'][$cpt];
            $this->note['eps'] = $_POST['eps'][$cpt];
            $this->note['present'] = $_POST['present'][$cpt];

            $this->total = $this->note['frae'] * $this->data['coefficients'][0]->coef_fe
                    +  $this->note['frao'] * $this->data['coefficients'][0]->coef_fo
                    +  $this->note['math'] * $this->data['coefficients'][0]->coef_math
                    +  $this->note['phch'] * $this->data['coefficients'][0]->coef_pc
                    +  $this->note['svt'] * $this->data['coefficients'][0]->coef_svt
                    +  $this->note['ango'] * $this->data['coefficients'][0]->coef_ango
                    +  $this->note['philo'] * $this->data['coefficients'][0]->coef_philo
                    +  $this->note['hgeo'] * $this->data['coefficients'][0]->coef_hg
                    +  $this->note['fac1']
                    +  $this->note['fac2']
                    +  $this->note['eps'];

            $this->moyenne = ($this->total / $this->total_coefficient);



            $this->note['total'] = $this->total;
            $this->note['moyenne'] = $this->moyenne;
            $this->note['resultat'] = $this->resultat();
            $this->note['mention'] = $this->mention();



            $this->bacd_mod_matrice->modifier_note($this->note);
        }


        $this->data['notes'] = $this->bacd_mod_matrice->obtenir_notes()->result();
        $this->load->view('bacd/view_enregistrer_note', $this->data);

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
                $note['phch'] = $csv[4];
                $note['svt'] = $csv[5];
                $note['ango'] = $csv[6];
                $note['philo'] = $csv[7];
                $note['hgeo'] = $csv[8];
                $note['eps'] = $csv[9];
                $note['fac1'] = $csv[10];
                $note['fac2'] = $csv[11];
                $note['present'] = $csv[12];

                if($count == 1) continue; //skips inserting titles.

                $this->bacd_mod_matrice->modifier_note($note);
                $this->data['notes'] = $this->bacd_mod_matrice->obtenir_notes()->result();
                //$this->load->view('bepc/view_enregistrer_note', $data);
            }

            fclose($file_open);

        }
        $this->load->view('bacd/view_enregistrer_note', $this->data);
    }

    public function afficher_matrice_classe($classe){
        $classe = str_replace('%20', ' ', $classe);
        $num_notes = $this->bacd_mod_matrice->obtenir_notes_classe($classe)->num_rows();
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

            $this->data['notes'] = $this->bacd_mod_matrice->obtenir_notes_classe_limit_15($this->compteur, $classe)->result();
            // $num_notes = $this->bacd_mod_matrice->obtenir_notes_limit_15($this->compteur)->num_rows();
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
        if ($this->data['candidats'] == null){redirect('bacd/erreur');}

        header('Content-type:application/csv');
        header('Content-disposition:attachment;filename="notes_bacd.csv"');
        $fp = fopen('php://output', 'w');
        $entete = array('id_candidat', 'frae', 'frao', 'math', 'phch', 'svt', 'ango', 'philo', 'hgeo', 'fac1', 'fac2', 'eps', 'present', 'numero_table', 'matricule', 'genre', 'total', 'moyenne', 'resultat', 'mention', 'code');
        fputcsv($fp, $entete, ';');
        $notes = $this->bacd_mod_matrice->obtenir_notes()->result();
        foreach ($notes as $note){
            $ligne = array($note->id_candidat, $note->frae, $note->frao, $note->math, $note->phch, $note->svt, $note->ango, $note->philo, $note->hgeo, $note->fac1, $note->fac2, $note->eps, $note->present, $note->num_table_candidat, $note->matricule_candidat, $note->genre_candidat, $note->total, $note->moyenne, $note->resultat, $note->mention, $note->code);
            fputcsv($fp, $ligne, ';');
        }
        fclose($fp);


    }

}