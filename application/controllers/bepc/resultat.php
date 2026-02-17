<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require('pdf.php');



class Resultat extends CI_Controller{

    private $data = array();
    private $fpdf;
    private $date_deliberation;
    private $date_naissance;
    private $total_coefficient;
    private $total;
    private $moyenne;
    private $resultat;
    private $mention;
    private $sous_total;
    private $compteur;




    private function resultat(){
        if ($this->total < 140){
            $this->resultat = "REFUSE";
        } elseif ($this->total < 180){
            $this->resultat = "ADMISSIBLE";
        } else {
            $this->resultat = "ADMIS";
        }
    }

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


    public function __construct(){

        parent::__construct();
        $this->load->model('bepc_mod_candidat', 'bepc_mod_candidat');
        $this->load->model('bepc_mod_matrice', 'bepc_mod_matrice');
        $this->load->model('mod_parametre', 'mod_parametre');
        $this->compteur = 0;
        $this->pdf = new PDF('L', 'mm', 'A4');
        $this->pdf->SetMargins(6, 1, 1);
        $this->pdf->SetTitle('Résultats BEPC');
        $this->date_deliberation = null;
        $this->data['candidats'] = null;
    }

    public function index(){
        $num_candidat = $this->bepc_mod_candidat->obtenir_candidats()->num_rows();
        $this->data['parametre'] = $this->mod_parametre->obtenir_parametre()->row();
        //$this->data['candidats'] = $this->bepc_mod_candidat->obtenir_candidats()->result();

        if ($num_candidat == null){

            redirect('bepc/erreur');
        }


        for($cpt=0;$cpt<ceil($num_candidat / 15);$cpt++){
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
            $this->pdf->Cell(0, 30, 'RESULTAT DU BEPC BLANC SESSION FEVRIER 2026', 0, 1, 'C');

            $this->pdf->SetFont('Helvetica', 'B', 11);
            $this->pdf->Cell(10, 7, 'ID', 1, 0, 'C');
            $this->pdf->Cell(70, 7, 'NOM ET PRENOMS', 1, 0, 'C');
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
            $this->pdf->Cell(14, 7, 'EPS', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'TOT.', 1, 0, 'C');
            $this->pdf->Cell(14, 7, 'MOY.', 1, 0, 'C');
            $this->pdf->Cell(25, 7, 'RES.', 1, 1, 'C');
            //$this->pdf->Cell(27, 7, 'MENT.', 1, 1, 'C');

            $this->data['notes'] = $this->bepc_mod_matrice->obtenir_notes_limit_15($this->compteur)->result();
            // $num_notes = $this->bepc_mod_matrice->obtenir_notes_limit_15($this->compteur)->num_rows();
            $this->pdf->SetFont('Helvetica', '', 11);
            foreach ($this->data['notes'] as $data){
                $this->pdf->Cell(10, 7, $data->id_candidat, 1, 0, 'C');
                $prenoms = explode(' ', $data->prenoms_candidat);
                $this->pdf->Cell(70, 7, $data->nom_candidat.' '.$prenoms[0].' '.$prenoms[1].' '.$prenoms[2], 1, 0, '');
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
                $this->pdf->Cell(14, 7, $data->eps, 1, 0, 'C');
                $this->pdf->Cell(14, 7, $data->total, 1, 0, 'C');
                $this->pdf->Cell(14, 7, round($data->moyenne, 2), 1, 0, 'C');
                $this->pdf->Cell(25, 7, $data->resultat, 1, 1, '');
                //$this->pdf->Cell(27, 7, $data->mention, 1, 1, '');

                $this->compteur++;
            }
        }


        $this->pdf->OutPut();
    }
}

