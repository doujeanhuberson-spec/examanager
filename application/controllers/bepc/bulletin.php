<?php
defined('BASEPATH') OR exit('No direct script access allowed');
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

    /*private function resultat(){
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
    }*/

    public function __construct(){
        parent::__construct();
        //$this->data = null;
        $this->load->model('bepc_mod_candidat', 'bepc_mod_candidat');
        $this->load->model('bepc_mod_matrice', 'bepc_mod_matrice');
        $this->load->model('mod_parametre', 'mod_parametre');
        $this->fpdf = new FPDF('P', 'mm', 'A4');
        $this->fpdf->SetTitle('Bulletins BEPC');
        $this->fpdf->SetLineWidth(0.05);
        $this->date_deliberation = null;
        $this->date_naissance = null;
    }

    public function index(){
        $data['candidats'] = $this->bepc_mod_candidat->obtenir_candidats_02()->result();
        if ($data['candidats'] == null){redirect('bepc/erreur');}
        $data['notes'] = $this->bepc_mod_matrice->obtenir_notes()->result();
        $data['coefficients'] = $this->bepc_mod_matrice->obtenir_coefficient_matiere()->result();
        $data['parametre'] = $this->mod_parametre->obtenir_parametre()->row();
        $num_candidats = $this->bepc_mod_candidat->obtenir_candidats()->num_rows();
        $this->date_deliberation = date('d/m/Y', strtotime($data['parametre']->date_deliberation));

        $this->total_coefficient = $data['coefficients'][0]->coef_cf
                                + $data['coefficients'][0]->coef_orth
                                + $data['coefficients'][0]->coef_math
                                + $data['coefficients'][0]->coef_pc
                                + $data['coefficients'][0]->coef_svt
                                + $data['coefficients'][0]->coef_ange
                                + $data['coefficients'][0]->coef_ango
                                + $data['coefficients'][0]->coef_lv2
                                + $data['coefficients'][0]->coef_hg
                                + $data['coefficients'][0]->coef_edhc
                                + $data['coefficients'][0]->coef_eps;

        for($cpt = 0; $cpt < $num_candidats; $cpt++){

            $this->date_naissance = date('d/m/Y', strtotime($data['candidats'][$cpt]->date_naissance));

            $this->sous_total = $data['notes'][$cpt]->cfra
                            +   $data['notes'][$cpt]->orth
                            +   $data['notes'][$cpt]->math
                            +   $data['notes'][$cpt]->phch
                            +   $data['notes'][$cpt]->svt
                            +   $data['notes'][$cpt]->ange
                            +   $data['notes'][$cpt]->ango
                            +   $data['notes'][$cpt]->lv2
                            +   $data['notes'][$cpt]->hgeo
                            +   $data['notes'][$cpt]->edhc
                            +   $data['notes'][$cpt]->eps;

            $this->total = $data['notes'][$cpt]->cfra * $data['coefficients'][0]->coef_cf
                        +  $data['notes'][$cpt]->orth * $data['coefficients'][0]->coef_orth
                        +  $data['notes'][$cpt]->math * $data['coefficients'][0]->coef_math
                        +  $data['notes'][$cpt]->phch * $data['coefficients'][0]->coef_pc
                        +  $data['notes'][$cpt]->svt * $data['coefficients'][0]->coef_svt
                        +  $data['notes'][$cpt]->ange * $data['coefficients'][0]->coef_ange
                        +  $data['notes'][$cpt]->ango * $data['coefficients'][0]->coef_ango
                        +  $data['notes'][$cpt]->lv2 * $data['coefficients'][0]->coef_lv2
                        +  $data['notes'][$cpt]->hgeo * $data['coefficients'][0]->coef_hg
                        +  $data['notes'][$cpt]->edhc * $data['coefficients'][0]->coef_edhc
                        +  $data['notes'][$cpt]->eps * $data['coefficients'][0]->coef_eps;


            //$this->resultat();


            $this->fpdf->AddPage();
            $this->fpdf->Image('images/armoirie.png', 160, 15, 16, 16);
            $this->fpdf->SetFont('Arial', '', 9);
            $this->fpdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
            $this->fpdf->Cell(60, 7, '', 0, 0, 'C');
            $this->fpdf->SetFont('Arial', '', 7);
            $this->fpdf->Cell(65, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'C');
            $this->fpdf->SetFont('Arial', '', 9);
            $this->fpdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, '----------------', 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->Cell(65, 7, $data['parametre']->dren, 0, 0, 'C');
            $this->fpdf->Cell(125, 7, '', 0, 1, 'C');
            $this->fpdf->SetFont('Arial', 'B', 12);
            $this->fpdf->Cell(0, 7, 'SESSION : FEVRIER 2026', 0, 1, 'C');
            $this->fpdf->SetFont('Arial', 'B', 20);
            $this->fpdf->SetFillColor(0, 200, 0);
            $this->fpdf->Cell(0, 10, 'BEPC          BLANC          REGIONAL', 0, 1, 'C', true);
            $this->fpdf->SetFont('Arial', 'B', 36);
            $this->fpdf->Cell(0, 18, 'RELEVE DE NOTES', 0, 1, 'C');
            $this->fpdf->SetFont('Arial', '', 11);
            //$this->fpdf->Cell(0, 3, '', 0, 1, '');
            $this->fpdf->Write(5, "Vu le procès-verbal de délibération en date du ".$this->date_deliberation." de l'examen blanc régional, le Chef de centre de composition ".$data['parametre']->nom_centre." certifie que l'élève :\n");
            $this->fpdf->Cell(30, 7, 'Nom et prénoms : ', 0, 0, '');
            $this->fpdf->SetFont('Arial', 'B', 11);
            $this->fpdf->Cell(80, 7, '  '.$data['candidats'][$cpt]->nom.' '.$data['candidats'][$cpt]->prenoms, 0, 0, '');
            $this->fpdf->SetFont('Arial', '', 11);
            $this->fpdf->Cell(15, 7, 'Né(e) le ', 0, 0, '');
            $this->fpdf->SetFont('Arial', 'B', 11);
            $this->fpdf->Cell(21, 7, $this->date_naissance , 0, 0, '');
            $this->fpdf->SetFont('Arial', '', 11);
            $this->fpdf->Cell(3, 7, 'à', 0, 0, '');
            $this->fpdf->SetFont('Arial', 'B', 11);
            $this->fpdf->Cell(21, 7, $data['candidats'][$cpt]->lieu_naissance , 0, 1, '');
            $this->fpdf->SetFont('Arial', '', 11);
            $this->fpdf->Cell(15, 7, 'Genre :', 0, 0, '');
            $this->fpdf->SetFont('Arial', 'B', 11);
            $this->fpdf->Cell(15, 7, $data['candidats'][$cpt]->genre , 0, 0, '');
            $this->fpdf->SetFont('Arial', '', 11);
            $this->fpdf->Cell(19, 7, 'Matricule :', 0, 0, '');
            $this->fpdf->SetFont('Arial', 'B', 11);
            $this->fpdf->Cell(30, 7, $data['candidats'][$cpt]->matricule , 0, 0, '');
            $this->fpdf->SetFont('Arial', '', 11);
            $this->fpdf->Cell(19, 7, 'N° Table :', 0, 0, '');
            $this->fpdf->SetFont('Arial', 'B', 11);
            $this->fpdf->Cell(30, 7, $data['candidats'][$cpt]->numero_table , 0, 0, '');
            $this->fpdf->SetFont('Arial', '', 11);
            $this->fpdf->Cell(15, 7, 'Classe :', 0, 0, '');
            $this->fpdf->SetFont('Arial', 'B', 11);
            $this->fpdf->Cell(30, 7, $data['candidats'][$cpt]->classe , 0, 1, '');
            $this->fpdf->SetFont('Arial', '', 11);
            $this->fpdf->Cell(31, 7, 'A été déclaré(e) :' , 0, 0, '');
            $this->fpdf->SetFont('Arial', 'B', 11);
            //$this->fpdf->Cell(60, 7, $this->resultat  , 0, 0, '');
            $this->fpdf->Cell(60, 7, $data['notes'][$cpt]->resultat  , 0, 0, '');
            $this->fpdf->SetFont('Arial', '', 11);
            $this->fpdf->Cell(17, 7, 'Mention :' , 0, 0, '');
            $this->fpdf->SetFont('Arial', 'B', 11);
            //$this->fpdf->Cell(30, 7, $this->mention() , 0, 1, 'L');
            $this->fpdf->Cell(30, 7, $data['notes'][$cpt]->mention , 0, 1, 'L');
            $this->fpdf->SetFont('Arial', '', 11);
            $this->fpdf->Cell(0, 10,'Avec les notes suivantes :' , 0, 1, 'C');
            $this->fpdf->SetFont('Arial', 'B', 11);

            $this->fpdf->Cell(110, 10,'EPREUVES' , 1, 0, 'C');
            $this->fpdf->Cell(20, 10,'NOTES' , 1, 0, 'C');
            $this->fpdf->Cell(20, 10,'COEFF' , 1, 0, 'C');
            $this->fpdf->Cell(40, 10,'NOTE x COEFF' , 1, 1, 'C');

            $this->fpdf->SetFont('Arial', '', 11);
            $this->fpdf->Cell(110, 10,'Composition française ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->cfra , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_cf , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->cfra * $data['coefficients'][0]->coef_cf.' /40' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Orthographe ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->orth , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_orth , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->orth * $data['coefficients'][0]->coef_orth.' /40' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Mathématiques ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->math , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_math , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->math * $data['coefficients'][0]->coef_math.' /60' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Physique-Chimie ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->phch , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_pc , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->phch * $data['coefficients'][0]->coef_pc.' /40' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Sciences de la Vie et de la Terre ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->svt , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_svt , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->svt * $data['coefficients'][0]->coef_svt.' /40' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Anglais Ecrit ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->ange , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_ange , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->ange * $data['coefficients'][0]->coef_ange.' /20' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Anglais Orale ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->ango , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_ango , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->ango * $data['coefficients'][0]->coef_ango.' /20' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'LV2 ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->lv2 , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_lv2 , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->lv2 * $data['coefficients'][0]->coef_lv2.' /20' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'EDHC ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->edhc , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_edhc , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->edhc * $data['coefficients'][0]->coef_edhc.' /20' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Histoire-Géographie ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->hgeo , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_hg , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->hgeo * $data['coefficients'][0]->coef_hg.' /40' , 1, 1, 'C');

            $this->fpdf->Cell(110, 10,'Epreuves Physique et Sportives ' , 1, 0, '');
            $this->fpdf->Cell(20, 10, $data['notes'][$cpt]->eps , 1, 0, 'C');
            $this->fpdf->Cell(20, 10, $data['coefficients'][0]->coef_eps , 1, 0, 'C');
            $this->fpdf->Cell(40, 10, $data['notes'][$cpt]->eps * $data['coefficients'][0]->coef_eps.' /20' , 1, 1, 'C');

            $this->fpdf->SetFont('Arial', 'B', 18);
            $this->fpdf->SetFillColor(0, 0, 250);
            $this->fpdf->Cell(110, 18,'TOTAL GENERAL' , 1, 0, 'C', true);
            $this->fpdf->Cell(20, 18,$this->sous_total , 1, 0, 'C', true);
            $this->fpdf->Cell(20, 18, $this->total_coefficient , 1, 0, 'C', true);
            $this->fpdf->Cell(40, 18, $this->total.' /360' , 1, 1, 'C', true);

            $this->fpdf->SetFont('Arial', '', 11);
            $this->fpdf->Cell(110, 20,'Délibération faite à '.$data['parametre']->localite.' le '.$this->date_deliberation , 0, 0, 'C');
            $this->fpdf->SetFont('Arial', 'B', 11);
            $this->fpdf->Cell(80, 20,'CHEF DE CENTRE DE COMPOSITION' , 0, 0, 'C');
        }

        $this->fpdf->Output('', '', true);
    }
}
