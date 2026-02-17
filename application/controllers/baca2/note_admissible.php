<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require('pdf.php');

class Note_admissible extends CI_Controller{

    private $data = array();
    public function __construct(){

        parent::__construct();
        $this->load->model('baca2_mod_candidat', 'baca2_mod_candidat');
        $this->load->model('baca2_mod_matrice', 'baca2_mod_matrice');
        $this->load->model('mod_parametre', 'mod_parametre');
        $this->compteur = 0;
        $this->pdf = new PDF('L', 'mm', 'A4');
        $this->pdf->SetMargins(6, 1, 1);
        $this->pdf->SetTitle('Notes admissibles BAC A2');
        $this->date_deliberation = null;
        $this->data['candidats'] = $this->baca2_mod_candidat->obtenir_candidats()->result();

    }

    public function index(){
        $num_admissible = $this->baca2_mod_matrice->obtenir_candidat_admissible()->num_rows();
        $this->data['parametre'] = $this->mod_parametre->obtenir_parametre()->row();

        if ($this->data['candidats'] == null){redirect('baca2/erreur');}

        for($cpt=0;$cpt<ceil($num_admissible / 15);$cpt++){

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
            $this->pdf->Cell(0, 30, 'NOTES SPECIFIQUE DES ADMISSIBLES BAC A2', 0, 1, 'C');

            $this->pdf->SetFont('Helvetica', 'B', 11);
            $this->pdf->SetFillColor(150, 150, 150);
            $this->pdf->Cell(25, 7, '', 0, 0, 'C');
            $this->pdf->Cell(40, 7, 'NUMERO DE TABLE', 1, 0, 'C', true);
            $this->pdf->Cell(30, 7, 'MATRICULE', 1, 0, 'C', true);
            $this->pdf->Cell(100, 7, 'NOM ET PRENOMS', 1, 0, 'C', true);
            $this->pdf->Cell(15, 7, 'PHILO', 1, 0, 'C', true);
            $this->pdf->Cell(15, 7, 'FRAE', 1, 0, 'C', true);
            $this->pdf->Cell(15, 7, 'FRAO', 1, 0, 'C', true);
            $this->pdf->Cell(15, 7, 'LV1E', 1, 0, 'C', true);
            $this->pdf->Cell(15, 7, 'LV1O', 1, 1, 'C', true);

            $this->data['admissible'] = $this->baca2_mod_matrice->obtenir_candidat_admissible_15($this->compteur)->result();
            $this->pdf->SetFont('Helvetica', '', 11);

            foreach ($this->data['admissible'] as $data){
                $this->pdf->Cell(25, 7, '', 0, 0, 'C');
                $this->pdf->Cell(40, 7, $data->num_table_candidat, 1, 0, 'C');
                $this->pdf->Cell(30, 7, $data->matricule_candidat, 1, 0, 'C');
                $this->pdf->Cell(100, 7, $data->nom_candidat.' '.$data->prenoms_candidat, 1, 0, '');
                $this->pdf->Cell(15, 7, $data->philo, 1, 0, 'C');
                $this->pdf->Cell(15, 7, $data->frae, 1, 0, 'C');
                $this->pdf->Cell(15, 7, $data->frao, 1, 0, 'C');
                $this->pdf->Cell(15, 7, $data->lv1e, 1, 0, 'C');
                $this->pdf->Cell(15, 7, $data->lv1o, 1, 1, 'C');

                $this->compteur++;
            }
        }

        $this->pdf->OutPut();

    }
}