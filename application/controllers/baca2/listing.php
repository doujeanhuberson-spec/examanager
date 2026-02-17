<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require('fpdf/fpdf.php');

class Listing extends CI_Controller{

    private $data = array();
    public function __construct(){

        parent::__construct();
        $this->load->model('baca2_mod_candidat', 'baca2_mod_candidat');
        $this->load->model('mod_parametre', 'mod_parametre');
        $this->compteur = 0;
        $this->fpdf = new FPDF('P', 'mm', 'A4');
        $this->fpdf->SetMargins(6, 1, 1);
        $this->fpdf->SetTitle('Listing BAC A2');
        $this->date_deliberation = null;
        $this->data['candidats'] = $this->baca2_mod_candidat->obtenir_candidats()->result();
    }

    public function index(){
        $num_candidats = $this->baca2_mod_candidat->obtenir_candidats()->num_rows();
        $this->data['parametre'] = $this->mod_parametre->obtenir_parametre()->row();

        if ($this->data['candidats'] == null){redirect('baca2/erreur');}

        for($cpt=0;$cpt<ceil($num_candidats / 30);$cpt++){

            $this->fpdf->AddPage();
            $this->fpdf->Image('images/armoirie.png', 160, 9, 16, 16);
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
            $this->fpdf->Cell(60, 7, '', 0, 0, 'C');
            $this->fpdf->SetFont('Helvetica', '', 7);
            $this->fpdf->Cell(75, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, '----------------', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, $this->data['parametre']->nom_centre, 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', 'B', 24);
            $this->fpdf->Cell(0, 20, 'BAC A2 - LISTING DE SALLE 0'.$cpt+1, 0, 1, 'C');

            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->SetFillColor(150, 150, 150);
            //$this->fpdf->Cell(25, 7, '', 0, 0, 'C');
            $this->fpdf->Cell(10, 7, 'N.', 1, 0, 'C', true);
            $this->fpdf->Cell(35, 7, 'NUMERO TABLE', 1, 0, 'C', true);
            $this->fpdf->Cell(30, 7, 'MATRICULE', 1, 0, 'C', true);
            $this->fpdf->Cell(68, 7, 'NOM ET PRENOMS', 1, 0, 'C', true);
            $this->fpdf->Cell(15, 7, 'GENRE', 1, 0, 'C', true);
            $this->fpdf->Cell(40, 7, 'DATE NAISSANCE', 1, 1, 'C', true);

            $this->data['candidats'] = $this->baca2_mod_candidat->obtenir_candidats_limit_30($this->compteur)->result();
            $this->fpdf->SetFont('Helvetica', '', 11);

            foreach ($this->data['candidats'] as $data){
                //$this->fpdf->Cell(25, 7, '', 0, 0, 'C');
                $this->fpdf->Cell(10, 7, $data->id_candidat, 1, 0, 'C');
                $this->fpdf->Cell(35, 7, $data->numero_table, 1, 0, 'C');
                $this->fpdf->Cell(30, 7, $data->matricule, 1, 0, 'C');
                $prenoms = explode(' ', $data->prenoms);
                $this->fpdf->Cell(68, 7, $data->nom.' '.$prenoms[0].' '.$prenoms[1].' '.$prenoms[2], 1, 0, '');
                $this->fpdf->Cell(15, 7, $data->genre, 1, 0, 'C');
                if ($data->date_naissance == '1970-01-01'){
                    $date = ' ';
                } else {
                    $date = date('d/m/Y', strtotime($data->date_naissance));
                }
                $this->fpdf->Cell(40, 7, $date, 1, 1, 'C');

                $this->compteur++;
            }
        }

        $this->fpdf->OutPut();

    }

}