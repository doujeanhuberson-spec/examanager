<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require('tcpdf/tcpdf.php');
require('fpdf/fpdf.php');

class Bulletin extends CI_Controller{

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

        if ($this->moyenne < 4){
            $this->mention = "TRES-FAIBLE";
        } elseif ($this->moyenne < 6){
            $this->mention = "FAIBLE";
        } elseif ($this->moyenne < 8){
            $this->mention = "MEDIOCRE";
        } elseif ($this->moyenne < 10){
            $this->mention = "INSUFFISANT";
        } elseif ($this->moyenne < 12){
            $this->mention = "PASSABLE";
        } elseif ($this->moyenne < 14){
            $this->mention = "ASSEZ-BIEN";
        } elseif ($this->mention < 16) {
            $this->mention = "BIEN";
        } elseif ($this->mention < 18){
            $this->mention = "TRES-BIEN";
        } else{
            $this->mention = "EXELLENT";
        }

        return $this->mention;
    }

    public function __construct(){
        parent::__construct();
        //$this->data = null;
        $this->load->model('baca2_mod_candidat', 'baca2_mod_candidat');
        $this->load->model('baca2_mod_matrice', 'baca2_mod_matrice');
        $this->load->model('mod_parametre', 'mod_parametre');
        $this->fpdf = new FPDF();
        //$this->fpdf->setPrintHeader(false);
        //$this->fpdf->setPrintFooter(false);
        $this->fpdf->SetTitle('Bulletins BAC A2');
        $this->fpdf->SetLineWidth(0.05);
        $this->date_deliberation = null;
        $this->date_naissance = null;
    }

    public function index(){
        $data['candidats'] = $this->baca2_mod_candidat->obtenir_candidats_02()->result();
        if ($data['candidats'] == null){redirect('baca2/erreur');}
        $data['notes'] = $this->baca2_mod_matrice->obtenir_notes()->result();
        $data['coefficients'] = $this->baca2_mod_matrice->obtenir_coefficient_matiere()->result();
        $data['parametre'] = $this->mod_parametre->obtenir_parametre()->row();
        $num_candidats = $this->baca2_mod_candidat->obtenir_candidats()->num_rows();
        $this->date_deliberation = date('d/m/Y', strtotime($data['parametre']->date_deliberation));

        $this->total_coefficient = $data['coefficients'][0]->coef_fe
                                + $data['coefficients'][0]->coef_fo
                                + $data['coefficients'][0]->coef_math
                                + $data['coefficients'][0]->coef_philo
                                + $data['coefficients'][0]->coef_hg
                                + $data['coefficients'][0]->coef_lv1e
                                + $data['coefficients'][0]->coef_lv2e
                                + $data['coefficients'][0]->coef_lv1o
                                + $data['coefficients'][0]->coef_lv2o;

        for($cpt = 0; $cpt < $num_candidats; $cpt++){

            $this->date_naissance = date('d/m/Y', strtotime($data['candidats'][$cpt]->date_naissance));

            $this->sous_total = $data['notes'][$cpt]->frae
                            +   $data['notes'][$cpt]->frao
                            +   $data['notes'][$cpt]->math
                            +   $data['notes'][$cpt]->philo
                            +   $data['notes'][$cpt]->lv1e
                            +   $data['notes'][$cpt]->lv2e
                            +   $data['notes'][$cpt]->lv1o
                            +   $data['notes'][$cpt]->lv2o
                            +   $data['notes'][$cpt]->hgeo
                            +   $data['notes'][$cpt]->eps
                            +   $data['notes'][$cpt]->fac1
                            +   $data['notes'][$cpt]->fac2;

            $this->total = $data['notes'][$cpt]->frae * $data['coefficients'][0]->coef_fe
                        +  $data['notes'][$cpt]->frao * $data['coefficients'][0]->coef_fo
                        +  $data['notes'][$cpt]->math * $data['coefficients'][0]->coef_math
                        +  $data['notes'][$cpt]->philo * $data['coefficients'][0]->coef_philo
                        +  $data['notes'][$cpt]->lv1e * $data['coefficients'][0]->coef_lv1e
                        +  $data['notes'][$cpt]->lv2e * $data['coefficients'][0]->coef_lv2e
                        +  $data['notes'][$cpt]->lv1o * $data['coefficients'][0]->coef_lv1o
                        +  $data['notes'][$cpt]->lv2o * $data['coefficients'][0]->coef_lv2o
                        +  $data['notes'][$cpt]->hgeo * $data['coefficients'][0]->coef_hg
                        +  $data['notes'][$cpt]->eps
                        +  $data['notes'][$cpt]->fac1
                        +  $data['notes'][$cpt]->fac2;


            $this->resultat();


            $this->fpdf->AddPage('P', 'A4');
            $this->fpdf->Image('images/armoirie.png', 160, 15, 16, 16);
            //$this->fpdf->Image('photos/baca2/'.$data['candidats'][$cpt]->matricule.'.jpg', 180, 60, 16, 16);
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
            $this->fpdf->Cell(60, 7, '', 0, 0, 'C');
            $this->fpdf->SetFont('Helvetica', '', 7);
            $this->fpdf->Cell(65, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', '', 9);
            $this->fpdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, '----------------', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, 'DIRECTION REGIONALE ADZOPE', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', 'B', 12);
            $this->fpdf->Cell(0, 7, 'SESSION : FEVRIER 2026', 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', 'B', 20);
            $this->fpdf->SetFillColor(0, 200, 0);
            $this->fpdf->Cell(0, 10, 'BACCALAUREAT          BLANC          REGIONAL', 0, 1, 'C', true);
            $this->fpdf->SetFont('Helvetica', 'B', 36);
            $this->fpdf->Cell(0, 2, '', 0, 1, 'C');
            $this->fpdf->Cell(18, 18, 'A2', 1, 0, 'C');
            $this->fpdf->Cell(150, 18, 'RELEVE DE NOTES', 0, 1, 'C');
            $this->fpdf->Cell(0, 7, '', 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', '', 11);
            //$this->fpdf->Cell(0, 3, '', 0, 1, '');
            $this->fpdf->Write(5, "Vu le procès-verbal de délibération en date du ".$this->date_deliberation." de l'examen blanc régional, le Chef de centre de composition ".$data['parametre']->nom_centre." certifie que l'élève :\n");
            $this->fpdf->Cell(30, 7, 'Nom et prénoms : ', 0, 0, '');
            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(80, 7, '  '.$data['candidats'][$cpt]->nom.' '.$data['candidats'][$cpt]->prenoms, 0, 0, '');
            $this->fpdf->SetFont('Helvetica', '', 11);
            $this->fpdf->Cell(15, 7, 'Né(e) le ', 0, 0, '');
            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(21, 7, $this->date_naissance , 0, 0, '');
            $this->fpdf->SetFont('Helvetica', '', 11);
            $this->fpdf->Cell(3, 7, 'à', 0, 0, '');
            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(21, 7, $data['candidats'][$cpt]->lieu_naissance , 0, 1, '');
            $this->fpdf->SetFont('Helvetica', '', 11);
            $this->fpdf->Cell(15, 7, 'Genre :', 0, 0, '');
            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(15, 7, $data['candidats'][$cpt]->genre , 0, 0, '');
            $this->fpdf->SetFont('Helvetica', '', 11);
            $this->fpdf->Cell(19, 7, 'Matricule :', 0, 0, '');
            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(30, 7, $data['candidats'][$cpt]->matricule , 0, 0, '');
            $this->fpdf->SetFont('Helvetica', '', 11);
            $this->fpdf->Cell(19, 7, 'N° Table :', 0, 0, '');
            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(30, 7, $data['candidats'][$cpt]->numero_table , 0, 0, '');
            $this->fpdf->SetFont('Helvetica', '', 11);
            $this->fpdf->Cell(15, 7, 'Classe :', 0, 0, '');
            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(30, 7, $data['candidats'][$cpt]->classe , 0, 1, '');
            $this->fpdf->SetFont('Helvetica', '', 11);
            $this->fpdf->Cell(31, 7, 'A été déclaré(e) :' , 0, 0, '');
            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(60, 7, $this->resultat  , 0, 0, '');
            $this->fpdf->SetFont('Helvetica', '', 11);
            $this->fpdf->Cell(17, 7, 'Mention :' , 0, 0, '');
            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(30, 7, $this->mention() , 0, 1, 'L');
            $this->fpdf->SetFont('Helvetica', '', 11);
            $this->fpdf->Cell(0, 10,'Avec les notes suivantes :' , 0, 1, 'C');
            $this->fpdf->SetFont('Helvetica', 'B', 11);

            $this->fpdf->Cell(110, 10,'EPREUVES' , 1, 0, 'C');
            $this->fpdf->Cell(20, 10,'NOTES' , 1, 0, 'C');
            $this->fpdf->Cell(20, 10,'COEFF' , 1, 0, 'C');
            $this->fpdf->Cell(40, 10,'NOTE x COEFF' , 1, 1, 'C');

            $this->fpdf->SetFont('Helvetica', '', 11);
            $this->fpdf->Cell(110, 10,'Philosophie ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->philo , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_philo , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->philo * $data['coefficients'][0]->coef_philo.' /100' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Français Ecrit ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->frae , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_fe , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->frae * $data['coefficients'][0]->coef_fe.' /60' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Français Oral ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->frao , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_fo , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->frao * $data['coefficients'][0]->coef_fo.' /20' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'LV1 Ecrit ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->lv1e , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_lv1e , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->lv1e * $data['coefficients'][0]->coef_lv1e.' /80' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'LV1 Oral ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->lv1o , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_lv1o , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->lv1o * $data['coefficients'][0]->coef_lv1o.' /80' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'LV2 Ecrit ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->lv2e , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_lv2e , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->lv2e * $data['coefficients'][0]->coef_lv2e.' /20' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'LV2 Oral ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->lv2o , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_lv2o , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->lv2o * $data['coefficients'][0]->coef_lv2o.' /20' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Mathematique ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->math , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_math , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->math * $data['coefficients'][0]->coef_math.' /60' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Histoire-géographie ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->hgeo , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_hg , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->hgeo * $data['coefficients'][0]->coef_hg.' /60' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Education physique et sportives ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, '+'.$data['notes'][$cpt]->eps , 1, 0, 'C');
            $this->fpdf->SetFillColor(150, 150, 150);
            $this->fpdf->Cell(20, 10, '' , 1, 0, 'C', true);
            $this->fpdf->Cell(40, 10, '' , 1, 1, 'C', true);

            $this->fpdf->Cell(110, 10,'Epreuve facultative 1 ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, '+'.$data['notes'][$cpt]->fac1 , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, '' , 1, 0, 'C', true);
            $this->fpdf->Cell(40, 10, '' , 1, 1, 'C', true);

            $this->fpdf->Cell(110, 10,'Epreuve facultative 2 ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, '+'.$data['notes'][$cpt]->fac2 , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, '' , 1, 0, 'C', true);
            $this->fpdf->Cell(40, 10, '' , 1, 1, 'C', true);

            $this->fpdf->SetFont('Helvetica', 'B', 18);
            $this->fpdf->SetFillColor(0, 0, 250);
            $this->fpdf->Cell(110, 10,'TOTAL GENERAL' , 1, 0, 'C', true);
            $this->fpdf->Cell(20, 10,$this->sous_total , 1, 0, 'C', true);
            $this->fpdf->Cell(20, 10, $this->total_coefficient , 1, 0, 'C', true);
            $this->fpdf->Cell(40, 10, $this->total.' /400' , 1, 1, 'C', true);

            $this->fpdf->SetFont('Helvetica', '', 11);
            $this->fpdf->Cell(110, 10,'Délibération faite à '.$data['parametre']->localite.' le '.$this->date_deliberation , 0, 0, 'L');
            $this->fpdf->SetFont('Helvetica', 'B', 11);
            $this->fpdf->Cell(80, 10,'CHEF DE CENTRE DE COMPOSITION' , 0, 0, 'R');
        }

        $this->fpdf->Output();
    }
}
