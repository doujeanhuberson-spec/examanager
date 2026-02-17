<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require('fpdf/fpdf.php');
require('tcpdf/tcpdf.php');

class Fiche extends CI_Controller{

    private $fpdf;
    private $candidats;
    private $num_candidats;
    private $compteur;
    private $hauteur;
    private $hauteur_qrcode;
    private $cpt;
    private $cpt1;
    private $cpt2;

    public function __construct(){
        parent::__construct();
        $this->fpdf = new TCPDF();
        $this->fpdf->SetMargins(6, 1, 6);
        $this->fpdf->SetTitle('Fiches de table BAC D');
        $this->fpdf->setPrintHeader(false);
        $this->fpdf->setPrintFooter(false);
        $this->load->model('bacd_mod_candidat', 'bacd_mod_candidat');
        $this->load->model('mod_parametre', 'mod_parametre');
        $this->num_candidats = $this->bacd_mod_candidat->obtenir_candidats()->num_rows();
        $this->candidats = $this->bacd_mod_candidat->obtenir_candidats_02()->result_array();
        /*print_r($this->candidats);
        die();*/
        $this->compteur = 0;
        $this->cpt;


    }

    public function index(){
        $parametre = $this->mod_parametre->obtenir_parametre()->row();

        if ($this->candidats == null){redirect('bacd/erreur');}

        for($cpt=0;$cpt<ceil($this->num_candidats / 4);$cpt++){
            $this->fpdf->AddPage('P','mm', 'A4');
            $this->hauteur = 20;
            $this->hauteur_qrcode = 20;

            for($cpt1=$this->compteur;$cpt1 < ($this->compteur + 3);$cpt1++){

                $this->fpdf->SetFont('Helvetica', '', 9);
                $this->fpdf->Cell(65, 7, $parametre->nom_centre, 0, 1, 'L');
                //$this->pdf->Cell(125, 7, '', 0, 1, 'C');
                //$this->fpdf->Cell(65, 7, '----------------', 0, 1, 'C');
               // $this->pdf->Cell(125, 7, '', 0, 1, 'C');
                $this->fpdf->Cell(0, 7, 'BAC BLANC SESSION FEVRIER 2026', 0, 1, 'C');

                $this->fpdf->SetFont('Helvetica', 'B', 16);
                $this->fpdf->Cell(0, 24, 'FICHE DE TABLE BAC D', 1, 1, 'C');



                $this->fpdf->SetFont('Helvetica', '', 11);
                $this->fpdf->Cell(40, 7, 'NUMERO DE TABLE :', 0, 0, 'L');
                $this->fpdf->SetFont('Helvetica', 'B', 11);
                $this->fpdf->Cell(60, 7, ' '.$this->candidats[$cpt1]['numero_table'], 0, 0 , 'L');
                $this->fpdf->SetFont('Helvetica', '', 11);
                $this->fpdf->Cell(42, 7, 'LIEU DE NAISSANCE :', 0, 0, 'L');
                $this->fpdf->SetFont('Helvetica', 'B', 11);
                $this->fpdf->Cell(30, 7, ' '.$this->candidats[$cpt1]['lieu_naissance'], 0, 1 , 'L');

                $this->fpdf->SetFont('Helvetica', '', 11);
                $this->fpdf->Cell(25, 7, 'MATRICULE :', 0, 0, 'L');
                $this->fpdf->SetFont('Helvetica', 'B', 11);
                $this->fpdf->Cell(75, 7, ' '.$this->candidats[$cpt1]['matricule'], 0, 0 , 'L');
                $this->fpdf->SetFont('Helvetica', '', 11);
                $this->fpdf->Cell(43, 7, 'DATE DE NAISSANCE :', 0, 0, 'L');
                $this->fpdf->SetFont('Helvetica', 'B', 11);
                if ($this->candidats[$cpt1]['date_naissance'] == null){
                    $date_naissance = ' ';
                } else {
                    $date_naissance = date("d/m/Y", strtotime(strtr($this->candidats[$cpt1]['date_naissance'], '-', '/')));
                }

                $this->fpdf->Cell(50, 7, ' '.$date_naissance, 0, 1 , 'L');

                $this->fpdf->SetFont('Helvetica', '', 11);
                $this->fpdf->Cell(40, 7, 'NOM ET PRENOMS :', 0, 0, 'L');
                $this->fpdf->SetFont('Helvetica', 'B', 11);
                $this->fpdf->Cell(50, 7, ' '.$this->candidats[$cpt1]['nom'].' '.$this->candidats[$cpt1]['prenoms'], 0, 1 , 'L');
                $this->fpdf->SetFont('Helvetica', '', 11);
                $this->fpdf->Cell(17, 7, 'GENRE :', 0, 0, 'L');
                $this->fpdf->SetFont('Helvetica', 'B', 11);
                $this->fpdf->Cell(50, 7, ' '.$this->candidats[$cpt1]['genre'], 0, 1 , 'L');

                $this->fpdf->Image('photos/bacd/'.$this->candidats[$cpt1]['matricule'].'.jpg', 180, $this->hauteur, 16, 16);
                $this->fpdf->Image('images/qrcode.png', 10, $this->hauteur_qrcode, 14, 14);

                /*$this->fpdf->SetFont('Helvetica', '', 11);
                $this->fpdf->Cell(25, 7, 'PRENOMS :', 0, 0, 'L');
                $this->fpdf->SetFont('Helvetica', 'B', 11);
                $this->fpdf->Cell(50, 7, ' '.$this->candidats[$cpt1]['prenoms'], 0, 1 , 'L');*/

                $this->fpdf->Ln();
                $this->fpdf->Ln();
                $this->fpdf->Ln();
                $this->fpdf->Ln();
                $this->fpdf->Ln();
                $this->hauteur += 100;
                $this->hauteur_qrcode += 100;



            }
            $this->compteur += 4;



        }
        $this->fpdf->OutPut();
    }

    public function emargement(){

        if ($this->candidats == null){redirect('bacd/erreur');}
        //$candidats = $this->bacd_mod_candidat->obtenir_candidats()->result();
        $parametre = $this->mod_parametre->obtenir_parametre()->row();
        // $num_candidats = $this->bacd_mod_candidat->obtenir_candidats()->num_rows();

        for($cpt=0;$cpt<ceil($this->num_candidats / 15);$cpt++){
            $this->fpdf->SetTitle('Fiches emargement BAC D');
            $this->fpdf->AddPage('L', 'A4');
            $this->fpdf->Image('images/armoirie.png', 262, 10, 16, 16);
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
            $this->fpdf->Cell(160, 7, '', 0, 0, 'C');
            $this->fpdf->SetFont('Helvetica', '', 7);
            $this->fpdf->Cell(80, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, '----------------', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, $parametre->nom_centre, 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', 'B', 24);
            $this->fpdf->Cell(0, 30, 'FICHE EMARGEMENT BAC D', 0, 1, 'C');

            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(25, 7, 'NUMERO', 1, 0, 'C');
            //$this->fpdf->Cell(30, 7, 'MATRICULE', 1, 0, 'C');
            $this->fpdf->Cell(97, 7, 'NOM ET PRENOMS', 1, 0, 'C');
            //$this->fpdf->Cell(20, 7, 'GENRE', 1, 0, 'C');
            $this->fpdf->Cell(18, 7, 'FRAE', 1, 0, 'C');
            //$this->fpdf->Cell(18, 7, 'FRAO', 1, 0, 'C');
            $this->fpdf->Cell(18, 7, 'MATH', 1, 0, 'C');
            $this->fpdf->Cell(18, 7, 'PHCH', 1, 0, 'C');
            $this->fpdf->Cell(18, 7, 'SVT', 1, 0, 'C');
            $this->fpdf->Cell(18, 7, 'ANG', 1, 0, 'C');
            $this->fpdf->Cell(18, 7, 'PHILO', 1, 0, 'C');
            $this->fpdf->Cell(18, 7, 'HGEO', 1, 0, 'C');
            $this->fpdf->Cell(18, 7, 'FAC 1', 1, 0, 'C');
            $this->fpdf->Cell(18, 7, 'FAC 2', 1, 1, 'C');

            $candidats = $this->bacd_mod_candidat->obtenir_candidats_limit_15($this->cpt)->result();
            $this->fpdf->SetFont('Helvetica', '', 11);
            foreach ($candidats as $candidat){

                $this->fpdf->Cell(25, 7, $candidat->numero_table, 1, 0, 'C');
                //$this->fpdf->Cell(30, 7, 'MATRICULE', 1, 0, 'C');
                $prenoms = explode(' ', $candidat->prenoms);
                //$this->fpdf->Cell(97, 7, $candidat->nom.' '.$prenoms[0].' '.$prenoms[1], 1, 0, 'L');
                $this->fpdf->Cell(97, 7, $candidat->nom.' '.$candidat->prenoms, 1, 0, 'L');
                //$this->fpdf->Cell(20, 7, 'GENRE', 1, 0, 'C');
                $this->fpdf->Cell(18, 7, '', 1, 0, 'C');
                $this->fpdf->Cell(18, 7, '', 1, 0, 'C');
                //$this->fpdf->Cell(18, 7, '', 1, 0, 'C');
                $this->fpdf->Cell(18, 7, '', 1, 0, 'C');
                $this->fpdf->Cell(18, 7, '', 1, 0, 'C');
                $this->fpdf->Cell(18, 7, '', 1, 0, 'C');
                $this->fpdf->Cell(18, 7, '', 1, 0, 'C');
                $this->fpdf->Cell(18, 7, '', 1, 0, 'C');
                $this->fpdf->Cell(18, 7, '', 1, 0, 'C');
                $this->fpdf->Cell(18, 7, '', 1, 1, 'C');

                $this->cpt++;
            }

        }

        $this->fpdf->OutPut();
    }

    public function note_oral_fra(){

        if ($this->candidats == null){redirect('bacd/erreur');}

        $parametre = $this->mod_parametre->obtenir_parametre()->row();

        for($cpt=0;$cpt<ceil($this->num_candidats / 30);$cpt++){
            $this->fpdf->SetTitle('Fiches oral BAC D');
            $this->fpdf->AddPage('P','mm', 'A4');
            $this->fpdf->Image('images/armoirie.png', 175, 7, 16, 16);
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
            $this->fpdf->Cell(60, 7, '', 0, 0, 'C');
            $this->fpdf->SetFont('Helvetica', '', 7);
            $this->fpdf->Cell(70, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'R');
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, '----------------', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, $parametre->dren, 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', 'B', 24);
            $this->fpdf->Cell(0, 18, 'FICHE DE NOTES ORAL FRANCAIS BAC D', 0, 1, 'C');

            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(9, 7, ' ', 0, 0, 'C');
            $this->fpdf->Cell(30, 7, 'NUMERO', 1, 0, 'C');
            $this->fpdf->Cell(30, 7, 'MATRICULE', 1, 0, 'C');
            //$this->fpdf->Cell(30, 7, 'MATRICULE', 1, 0, 'C');
            $this->fpdf->Cell(80, 7, 'NOM ET PRENOMS', 1, 0, 'C');
            //$this->fpdf->Cell(20, 7, 'GENRE', 1, 0, 'C');
            $this->fpdf->Cell(15, 7, 'NOTE', 1, 0, 'C');
            $this->fpdf->Cell(25, 7, 'EMARG.', 1, 1, 'C');

            $candidats = $this->bacd_mod_candidat->obtenir_candidats_limit_30($this->cpt1)->result();

            $this->fpdf->SetFont('Helvetica', '', 11);
            foreach ($candidats as $candidat){

                $this->fpdf->Cell(9, 7, ' ', 0, 0, 'C');
                $this->fpdf->Cell(30, 7, $candidat->numero_table, 1, 0, 'C');
                $this->fpdf->Cell(30, 7, $candidat->matricule, 1, 0, 'C');
                $prenoms = explode(' ', $candidat->prenoms);
                $this->fpdf->Cell(80, 7, $candidat->nom.' '.$prenoms[0].' '.$prenoms[1].' '.$prenoms[2], 1, 0, 'L');
                $this->fpdf->Cell(15, 7, ' ', 1, 0, 'C');
                $this->fpdf->Cell(25, 7, '', 1, 1, 'C');

                $this->cpt1++;
            }



        }

        $this->fpdf->OutPut();

    }

    public function note_oral_ang(){

        if ($this->candidats == null){redirect('bacd/erreur');}

        $parametre = $this->mod_parametre->obtenir_parametre()->row();

        for($cpt=0;$cpt<ceil($this->num_candidats / 30);$cpt++){
            $this->fpdf->SetTitle('Fiches oral BAC D');
            $this->fpdf->AddPage('P','mm', 'A4');
            $this->fpdf->Image('images/armoirie.png', 175, 7, 16, 16);
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
            $this->fpdf->Cell(60, 7, '', 0, 0, 'C');
            $this->fpdf->SetFont('Helvetica', '', 7);
            $this->fpdf->Cell(70, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'R');
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, '----------------', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, $parametre->dren, 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', 'B', 24);
            $this->fpdf->Cell(0, 18, 'FICHE DE NOTES ORAL ANGLAIS BAC D', 0, 1, 'C');

            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(9, 7, ' ', 0, 0, 'C');
            $this->fpdf->Cell(30, 7, 'NUMERO', 1, 0, 'C');
            $this->fpdf->Cell(30, 7, 'MATRICULE', 1, 0, 'C');
            //$this->fpdf->Cell(30, 7, 'MATRICULE', 1, 0, 'C');
            $this->fpdf->Cell(80, 7, 'NOM ET PRENOMS', 1, 0, 'C');
            //$this->fpdf->Cell(20, 7, 'GENRE', 1, 0, 'C');
            $this->fpdf->Cell(15, 7, 'NOTE', 1, 0, 'C');
            $this->fpdf->Cell(25, 7, 'EMARG.', 1, 1, 'C');

            $candidats = $this->bacd_mod_candidat->obtenir_candidats_limit_30($this->cpt1)->result();

            $this->fpdf->SetFont('Helvetica', '', 11);
            foreach ($candidats as $candidat){

                $this->fpdf->Cell(9, 7, ' ', 0, 0, 'C');
                $this->fpdf->Cell(30, 7, $candidat->numero_table, 1, 0, 'C');
                $this->fpdf->Cell(30, 7, $candidat->matricule, 1, 0, 'C');
                $prenoms = explode(' ', $candidat->prenoms);
                $this->fpdf->Cell(80, 7, $candidat->nom.' '.$prenoms[0].' '.$prenoms[1].' '.$prenoms[2], 1, 0, 'L');
                $this->fpdf->Cell(15, 7, ' ', 1, 0, 'C');
                $this->fpdf->Cell(25, 7, '', 1, 1, 'C');

                $this->cpt1++;
            }



        }

        $this->fpdf->OutPut();

    }

    public function note_eps(){
        if ($this->candidats == null){redirect('bacd/erreur');}

        $parametre = $this->mod_parametre->obtenir_parametre()->row();

        for($cpt=0;$cpt<ceil($this->num_candidats / 30);$cpt++){
            $this->fpdf->SetTitle('Fiches eps BAC D');
            $this->fpdf->AddPage('P','mm', 'A4');
            $this->fpdf->Image('images/armoirie.png', 175, 7, 16, 16);
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
            $this->fpdf->Cell(60, 7, '', 0, 0, 'C');
            $this->fpdf->SetFont('Helvetica', '', 7);
            $this->fpdf->Cell(70, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'R');
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, '----------------', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, $parametre->dren, 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', 'B', 24);
            $this->fpdf->Cell(0, 18, 'FICHE DE NOTES EPS BAC D', 0, 1, 'C');

            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(9, 7, ' ', 0, 0, 'C');
            $this->fpdf->Cell(30, 7, 'NUMERO', 1, 0, 'C');
            $this->fpdf->Cell(30, 7, 'MATRICULE', 1, 0, 'C');
            //$this->fpdf->Cell(30, 7, 'MATRICULE', 1, 0, 'C');
            $this->fpdf->Cell(80, 7, 'NOM ET PRENOMS', 1, 0, 'C');
            //$this->fpdf->Cell(20, 7, 'GENRE', 1, 0, 'C');
            $this->fpdf->Cell(15, 7, 'NOTE', 1, 0, 'C');
            $this->fpdf->Cell(25, 7, 'EMARG.', 1, 1, 'C');

            $candidats = $this->bacd_mod_candidat->obtenir_candidats_limit_30($this->cpt2)->result();

            $this->fpdf->SetFont('Helvetica', '', 11);
            foreach ($candidats as $candidat){

                $this->fpdf->Cell(9, 7, ' ', 0, 0, 'C');
                $this->fpdf->Cell(30, 7, $candidat->numero_table, 1, 0, 'C');
                $this->fpdf->Cell(30, 7, $candidat->matricule, 1, 0, 'C');
                $prenoms = explode(' ', $candidat->prenoms);
                $this->fpdf->Cell(80, 7, $candidat->nom.' '.$prenoms[0].' '.$prenoms[1].' '.$prenoms[2], 1, 0, 'L');
                $this->fpdf->Cell(15, 7, ' ', 1, 0, 'C');
                $this->fpdf->Cell(25, 7, '', 1, 1, 'C');

                $this->cpt2++;
            }

        }

        $this->fpdf->OutPut();

    }
}