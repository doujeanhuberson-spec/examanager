<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require('pdf.php');


class Statistique extends CI_Controller {
    private $pdf;
    public function __construct(){
        parent::__construct();
        $this->pdf = new PDF('L', 'mm', 'A4');
        $this->pdf->SetMargins(6, 1, 1);
        $this->pdf->SetTitle('Statistiques BAC C');
        $this->load->model('bacc_mod_candidat', 'bacc_mod_candidat');
        $this->load->model('bacc_mod_matrice', 'bacc_mod_matrice');
        $this->load->model('mod_parametre', 'parametre');
    }

    public function index(){
        $num_fille_inscrit = $this->bacc_mod_matrice->obtenir_fille_inscrit()->num_rows();
        $data['parametre'] = $this->parametre->obtenir_parametre()->row();

        if ($num_fille_inscrit == null){

            redirect('baca1/erreur');
        }

        $num_fille_present = $this->bacc_mod_matrice->obtenir_fille_present()->num_rows();
        $num_fille_abscent = $this->bacc_mod_matrice->obtenir_fille_abscent()->num_rows();
        $num_fille_refuse = $this->bacc_mod_matrice->obtenir_fille_refuse()->num_rows();
        $num_fille_admissible = $this->bacc_mod_matrice->obtenir_fille_admissible()->num_rows();
        $num_fille_admis = $this->bacc_mod_matrice->obtenir_fille_admis()->num_rows();

        $num_garcon_inscrit = $this->bacc_mod_matrice->obtenir_garcon_inscrit()->num_rows();
        $num_garcon_present = $this->bacc_mod_matrice->obtenir_garcon_present()->num_rows();
        $num_garcon_abscent = $this->bacc_mod_matrice->obtenir_garcon_abscent()->num_rows();
        $num_garcon_refuse = $this->bacc_mod_matrice->obtenir_garcon_refuse()->num_rows();
        $num_garcon_admissible = $this->bacc_mod_matrice->obtenir_garcon_admissible()->num_rows();
        $num_garcon_admis = $this->bacc_mod_matrice->obtenir_garcon_admis()->num_rows();

        $num_frae_0 = $this->bacc_mod_matrice->obtenir_note_matiere('frae', 0)->num_rows();
        $num_frao_0 = $this->bacc_mod_matrice->obtenir_note_matiere('frao', 0)->num_rows();
        $num_math_0 = $this->bacc_mod_matrice->obtenir_note_matiere('math', 0)->num_rows();

        $this->pdf->AddPage();
        $this->pdf->Image('images/armoirie.png', 262, 10, 16, 16);
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
        $this->pdf->Cell(160, 7, '', 0, 0, 'C');
        $this->pdf->SetFont('Helvetica', '', 7);
        $this->pdf->Cell(80, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, '----------------', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, $data['parametre']->nom_centre, 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', 'B', 24);
        $this->pdf->Cell(0, 30, 'RESULTATS ET TAUX DU BAC C BLANC SESSION FEVRIER 2026', 0, 1, 'C');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(2, 7, '', 0, 0, 'C');
        $this->pdf->Cell(35, 7, 'GENRE', 1, 0, 'C');
        $this->pdf->Cell(35, 7, 'INSCRITS', 1, 0, 'C');
        $this->pdf->Cell(35, 7, 'PRESENTS', 1, 0, 'C');
        $this->pdf->Cell(35, 7, 'ABSCENTS', 1, 0, 'C');
        $this->pdf->Cell(35, 7, 'REFUSES', 1, 0, 'C');
        $this->pdf->Cell(15, 7, '%', 1, 0, 'C');
        $this->pdf->Cell(35, 7, 'ADMISSIBLES', 1, 0, 'C');
        $this->pdf->Cell(15, 7, '%', 1, 0, 'C');
        $this->pdf->Cell(27, 7, 'ADMIS', 1, 0, 'C');
        $this->pdf->Cell(15, 7, '%', 1, 1, 'C');
        //$this->pdf->Cell(50, 7, 'ADMIS + ADMISSIBLES', 1, 1, 'C');

        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(2, 7, '', 0, 0, 'C');
        $this->pdf->Cell(35, 7, 'Fille', 1, 0, 'L');
        $this->pdf->Cell(35, 7, $num_fille_inscrit, 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_fille_present, 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_fille_abscent, 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_fille_refuse, 1, 0, 'R');
        $this->pdf->Cell(15, 7, floor(($num_fille_refuse / $num_fille_present)*100).'%', 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_fille_admissible, 1, 0, 'R');
        $this->pdf->Cell(15, 7, floor(($num_fille_admissible / $num_fille_present)*100).'%', 1, 0, 'R');
        $this->pdf->Cell(27, 7, $num_fille_admis, 1, 0, 'R');
        $this->pdf->Cell(15, 7, floor(($num_fille_admis / $num_fille_present)*100).'%', 1, 1, 'R');
        //$this->pdf->Cell(50, 7, ($num_fille_admissible + $num_fille_admis), 1, 1, 'R');

        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(2, 7, '', 0, 0, 'C');
        $this->pdf->Cell(35, 7, 'Garçon', 1, 0, 'LI');
        $this->pdf->Cell(35, 7, $num_garcon_inscrit, 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_garcon_present, 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_garcon_abscent, 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_garcon_refuse, 1, 0, 'R');
        $this->pdf->Cell(15, 7, floor(($num_garcon_refuse / $num_garcon_present)*100).'%', 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_garcon_admissible, 1, 0, 'R');
        $this->pdf->Cell(15, 7, floor(($num_garcon_admissible / $num_garcon_present)*100).'%', 1, 0, 'R');
        $this->pdf->Cell(27, 7, $num_garcon_admis, 1, 0, 'R');
        $this->pdf->Cell(15, 7, floor(($num_garcon_admis / $num_garcon_present)*100).'%', 1, 1, 'R');
        //$this->pdf->Cell(50, 7, ($num_garcon_admissible + $num_fille_admis), 1, 1, 'R');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(2, 7, '', 0, 0, 'C');
        $this->pdf->Cell(35, 7, 'Total', 1, 0, 'L');
        $this->pdf->Cell(35, 7, $num_garcon_inscrit+$num_fille_inscrit, 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_garcon_present+$num_fille_present, 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_garcon_abscent+$num_fille_abscent, 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_garcon_refuse+$num_fille_refuse, 1, 0, 'R');
        $this->pdf->Cell(15, 7, floor((($num_garcon_refuse+$num_fille_refuse) / ($num_garcon_present+$num_fille_present))*100).'%', 1, 0, 'R');
        $this->pdf->Cell(35, 7, $num_garcon_admissible+$num_fille_admissible, 1, 0, 'R');
        $this->pdf->Cell(15, 7, floor((($num_garcon_admissible+$num_fille_admissible) / ($num_garcon_present+$num_fille_present))*100).'%', 1, 0, 'R');
        $this->pdf->Cell(27, 7, $num_garcon_admis+$num_fille_admis, 1, 0, 'R');
        $this->pdf->Cell(15, 7, floor((($num_garcon_admis+$num_fille_admis) / ($num_garcon_present+$num_fille_present))*100).'%', 1, 1, 'R');
        //$this->pdf->Cell(50, 7, ($num_garcon_admissible +$num_fille_admissible + $num_fille_admis + $num_garcon_admis), 1, 1, 'R');

        /*$this->pdf->AddPage();
        $this->pdf->Image('images/armoirie.png', 264, 10, 16, 16);
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
        $this->pdf->Cell(160, 7, '', 0, 0, 'C');
        $this->pdf->SetFont('Helvetica', '', 7);
        $this->pdf->Cell(80, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, '----------------', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, 'DIRECTION REGIONALE ADZOPE', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', 'B', 24);
        $this->pdf->Cell(0, 30, 'RECAPITULATIF DES NOTES DU BEPC BLANC SESSION FEVRIER 2026', 0, 1, 'C');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(17, 7, '', 0, 0, 'C');
        $this->pdf->Cell(20, 7, 'NOTE', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'frae', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'frao', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'MATH', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'PHCH', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'SVT', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'ANG e', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'ANG o', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'LV2', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'HGEO', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'EDHC', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'EPS', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'TOTAL', 1, 1, 'C');

        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(17, 7, '', 0, 0, 'C');
        $this->pdf->Cell(20, 7, '0', 1, 0, 'C');
        $this->pdf->Cell(20, 7, $num_frae_0, 1, 0, 'C');
        $this->pdf->Cell(20, 7, $num_frao_0, 1, 0, 'C');
        $this->pdf->Cell(20, 7, $num_math_0, 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'PHCH', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'SVT', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'ANG e', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'ANG o', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'LV2', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'HGEO', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'EDHC', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'EPS', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'TOTAL', 1, 1, 'C');*/

        // bilan des moyennes
        $moyenne_fille_sup_10 = $this->bacc_mod_matrice->moyenne_sup(10, 'F')->num_rows();
        $moyenne_garcon_sup_10 = $this->bacc_mod_matrice->moyenne_sup(10, 'M')->num_rows();

        $moyenne_fille_entre = $this->bacc_mod_matrice->moyenne_entre(8.5, 10, 'F')->num_rows();
        $moyenne_garcon_entre = $this->bacc_mod_matrice->moyenne_entre(8.5, 10, 'M')->num_rows();

        $moyenne_fille_inf = $this->bacc_mod_matrice->moyenne_inf(8.5, 'F')->num_rows();
        $moyenne_garcon_inf = $this->bacc_mod_matrice->moyenne_inf(8.5, 'M')->num_rows();

        $this->pdf->AddPage();
        $this->pdf->Image('images/armoirie.png', 262, 10, 16, 16);
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
        $this->pdf->Cell(160, 7, '', 0, 0, 'C');
        $this->pdf->SetFont('Helvetica', '', 7);
        $this->pdf->Cell(80, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, '----------------', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, $data['parametre']->nom_centre, 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', 'B', 24);
        $this->pdf->Cell(0, 30, 'BILAN DES MOYENNES DU BAC C BLANC SESSION FEVRIER 2026', 0, 1, 'C');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(7, 7, ' ', 0, 0, 'C');
        $this->pdf->Cell(90, 7, 'MOYENNE >= 10', 1, 0, 'C');
        $this->pdf->Cell(90, 7, '8.5 <= MOYENNE < 10', 1, 0, 'C');
        $this->pdf->Cell(90, 7, 'MOYENNE < 8.5', 1, 1, 'C');
        $this->pdf->Cell(7, 7, ' ', 0, 0, 'C');
        $this->pdf->Cell(30, 7, 'Fille', 1, 0, 'C');
        $this->pdf->Cell(30, 7, 'Garçon', 1, 0, 'C');
        $this->pdf->Cell(30, 7, 'Total', 1, 0, 'C');
        $this->pdf->Cell(30, 7, 'Fille', 1, 0, 'C');
        $this->pdf->Cell(30, 7, 'Garçon', 1, 0, 'C');
        $this->pdf->Cell(30, 7, 'Total', 1, 0, 'C');
        $this->pdf->Cell(30, 7, 'Fille', 1, 0, 'C');
        $this->pdf->Cell(30, 7, 'Garçon', 1, 0, 'C');
        $this->pdf->Cell(30, 7, 'Total', 1, 1, 'C');

        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(7, 7, ' ', 0, 0, 'C');
        $this->pdf->Cell(30, 7, $moyenne_fille_sup_10, 1, 0, 'R');
        $this->pdf->Cell(30, 7, $moyenne_garcon_sup_10, 1, 0, 'R');
        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(30, 7, $moyenne_fille_sup_10 + $moyenne_garcon_sup_10, 1, 0, 'R');
        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(30, 7, $moyenne_fille_entre, 1, 0, 'R');
        $this->pdf->Cell(30, 7, $moyenne_garcon_entre, 1, 0, 'R');
        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(30, 7, $moyenne_fille_entre + $moyenne_garcon_entre, 1, 0, 'R');
        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(30, 7, $moyenne_fille_inf, 1, 0, 'R');
        $this->pdf->Cell(30, 7, $moyenne_garcon_inf, 1, 0, 'R');
        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(30, 7, $moyenne_fille_inf + $moyenne_garcon_inf, 1, 1, 'R');
        $this->pdf->SetFont('Helvetica', '', 14);

        $this->pdf->Cell(7, 7, ' ', 0, 0, 'C');
        $this->pdf->Cell(30, 7, floor(($moyenne_fille_sup_10 / $num_fille_present)*100).'%', 1, 0, 'R');
        $this->pdf->Cell(30, 7, floor(($moyenne_garcon_sup_10 / $num_garcon_present)*100).'%', 1, 0, 'R');
        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(30, 7, floor((($moyenne_fille_sup_10 + $moyenne_garcon_sup_10)/($num_fille_present + $num_garcon_present))*100).'%', 1, 0, 'R');
        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(30, 7, floor(($moyenne_fille_entre / $num_fille_present)*100).'%', 1, 0, 'R');
        $this->pdf->Cell(30, 7, floor(($moyenne_garcon_entre / $num_garcon_present)*100).'%', 1, 0, 'R');
        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(30, 7, floor((($moyenne_fille_entre + $moyenne_garcon_entre)/($num_fille_present + $num_garcon_present))*100).'%', 1, 0, 'R');
        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(30, 7, floor(($moyenne_fille_inf / $num_fille_present)*100).'%', 1, 0, 'R');
        $this->pdf->Cell(30, 7, floor(($moyenne_garcon_inf / $num_garcon_present)*100).'%', 1, 0, 'R');
        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(30, 7, floor((($moyenne_fille_inf + $moyenne_garcon_inf)/($num_fille_present + $num_garcon_present))*100).'%', 1, 1, 'R');
        // notes superieur a 10

        $this->pdf->AddPage();
        $this->pdf->Image('images/armoirie.png', 262, 10, 16, 16);
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
        $this->pdf->Cell(160, 7, '', 0, 0, 'C');
        $this->pdf->SetFont('Helvetica', '', 7);
        $this->pdf->Cell(80, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, '----------------', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, $data['parametre']->nom_centre, 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', 'B', 24);
        $this->pdf->Cell(0, 30, 'NOTES SUPERIEUR OU EGALE A 10', 0, 1, 'C');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'GENRE', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FRAE', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FRAO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'MATH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'PHCH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'SVT', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'PHILO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ANGO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'HGEO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'EPS', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FAC 1', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FAC 2', 1, 1, 'C');
        //$this->pdf->Cell(20, 7, 'TOTAL', 1, 1, 'C');

        $num_fille_frae_10 = $this->bacc_mod_matrice->note_superieur_x_frae(10, 'F')->num_rows();
        $num_garcon_frae_10 = $this->bacc_mod_matrice->note_superieur_x_frae(10, 'M')->num_rows();

        $num_fille_frao_10 = $this->bacc_mod_matrice->note_superieur_x_frao(10, 'F')->num_rows();
        $num_garcon_frao_10 = $this->bacc_mod_matrice->note_superieur_x_frao(10, 'M')->num_rows();

        $num_fille_math_10 = $this->bacc_mod_matrice->note_superieur_x_math(10, 'F')->num_rows();
        $num_garcon_math_10 = $this->bacc_mod_matrice->note_superieur_x_math(10, 'M')->num_rows();

        $num_fille_phch_10 = $this->bacc_mod_matrice->note_superieur_x_phch(10, 'F')->num_rows();
        $num_garcon_phch_10 = $this->bacc_mod_matrice->note_superieur_x_phch(10, 'M')->num_rows();

        $num_fille_svt_10 = $this->bacc_mod_matrice->note_superieur_x_svt(10, 'F')->num_rows();
        $num_garcon_svt_10 = $this->bacc_mod_matrice->note_superieur_x_svt(10, 'M')->num_rows();

        $num_fille_philo_10 = $this->bacc_mod_matrice->note_superieur_x_philo(10, 'F')->num_rows();
        $num_garcon_philo_10 = $this->bacc_mod_matrice->note_superieur_x_philo(10, 'M')->num_rows();

        $num_fille_ango_10 = $this->bacc_mod_matrice->note_superieur_x_ango(10, 'F')->num_rows();
        $num_garcon_ango_10 = $this->bacc_mod_matrice->note_superieur_x_ango(10, 'M')->num_rows();

        $num_fille_fac1_10 = $this->bacc_mod_matrice->note_superieur_x_fac1(10, 'F')->num_rows();
        $num_garcon_fac1_10 = $this->bacc_mod_matrice->note_superieur_x_fac1(10, 'M')->num_rows();

        $num_fille_hgeo_10 = $this->bacc_mod_matrice->note_superieur_x_hgeo(10, 'F')->num_rows();
        $num_garcon_hgeo_10 = $this->bacc_mod_matrice->note_superieur_x_hgeo(10, 'M')->num_rows();

        $num_fille_fac2_10 = $this->bacc_mod_matrice->note_superieur_x_fac2(10, 'F')->num_rows();
        $num_garcon_fac2_10 = $this->bacc_mod_matrice->note_superieur_x_fac2(10, 'M')->num_rows();

        $num_fille_eps_10 = $this->bacc_mod_matrice->note_superieur_x_eps(10, 'F')->num_rows();
        $num_garcon_eps_10 = $this->bacc_mod_matrice->note_superieur_x_eps(10, 'M')->num_rows();

        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Fille', 1, 0, '');
        $this->pdf->Cell(23, 7, $num_fille_frae_10, 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_frao_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_math_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_phch_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_svt_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_philo_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_ango_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_fac1_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_hgeo_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_fac2_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_eps_10 , 1, 1, 'R');

        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Garçon', 1, 0, '');
        $this->pdf->Cell(23, 7,$num_garcon_frae_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_frao_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_math_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_phch_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_svt_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_philo_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_ango_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_fac1_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_hgeo_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_fac2_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_eps_10 , 1, 1, 'R');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, '');
        $this->pdf->Cell(23, 7, 'Total', 1, 0, '');
        $this->pdf->Cell(23, 7,$num_garcon_frae_10 + $num_fille_frae_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_frao_10 + $num_fille_frao_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_math_10 + $num_fille_math_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_phch_10 + $num_fille_phch_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_svt_10 + $num_fille_svt_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_philo_10 + $num_fille_philo_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_ango_10 + $num_fille_ango_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_fac1_10 + $num_fille_fac1_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_hgeo_10 + $num_fille_hgeo_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_fac2_10 + $num_fille_fac2_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_eps_10 + $num_fille_eps_10 , 1, 1, 'R');

        // notes comprises entre 8.5 et 10

        $num_fille_entre_frae = $this->bacc_mod_matrice->note_entre_frae(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_frae = $this->bacc_mod_matrice->note_entre_frae(10, 8.5, 'M')->num_rows();

        $num_fille_entre_frao = $this->bacc_mod_matrice->note_entre_frao(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_frao = $this->bacc_mod_matrice->note_entre_frao(10, 8.5, 'M')->num_rows();

        $num_fille_entre_math = $this->bacc_mod_matrice->note_entre_math(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_math = $this->bacc_mod_matrice->note_entre_math(10, 8.5, 'M')->num_rows();

        $num_fille_entre_phch = $this->bacc_mod_matrice->note_entre_phch(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_phch = $this->bacc_mod_matrice->note_entre_phch(10, 8.5, 'M')->num_rows();

        $num_fille_entre_svt = $this->bacc_mod_matrice->note_entre_svt(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_svt = $this->bacc_mod_matrice->note_entre_svt(10, 8.5, 'M')->num_rows();

        $num_fille_entre_philo = $this->bacc_mod_matrice->note_entre_philo(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_philo = $this->bacc_mod_matrice->note_entre_philo(10, 8.5, 'M')->num_rows();

        $num_fille_entre_ango = $this->bacc_mod_matrice->note_entre_ango(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_ango = $this->bacc_mod_matrice->note_entre_ango(10, 8.5, 'M')->num_rows();

        $num_fille_entre_fac1 = $this->bacc_mod_matrice->note_entre_fac1(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_fac1 = $this->bacc_mod_matrice->note_entre_fac1(10, 8.5, 'M')->num_rows();

        $num_fille_entre_hgeo = $this->bacc_mod_matrice->note_entre_hgeo(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_hgeo = $this->bacc_mod_matrice->note_entre_hgeo(10, 8.5, 'M')->num_rows();

        $num_fille_entre_fac2 = $this->bacc_mod_matrice->note_entre_fac2(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_fac2 = $this->bacc_mod_matrice->note_entre_fac2(10, 8.5, 'M')->num_rows();

        $num_fille_entre_eps = $this->bacc_mod_matrice->note_entre_eps(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_eps = $this->bacc_mod_matrice->note_entre_eps(10, 8.5, 'M')->num_rows();

        $this->pdf->AddPage();
        $this->pdf->Image('images/armoirie.png', 262, 10, 16, 16);
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
        $this->pdf->Cell(160, 7, '', 0, 0, 'C');
        $this->pdf->SetFont('Helvetica', '', 7);
        $this->pdf->Cell(80, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, '----------------', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, $data['parametre']->nom_centre, 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', 'B', 24);
        $this->pdf->Cell(0, 30, 'NOTES COMPRISES ENTRE 8.5 ET 10', 0, 1, 'C');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'GENRE', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FRAE', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FRAO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'MATH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'PHCH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'SVT', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ANGO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'PHILO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'HGEO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'EPS', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FAC 1', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FAC 2', 1, 1, 'C');

        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Fille', 1, 0, '');
        $this->pdf->Cell(23, 7, $num_fille_entre_frae, 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_frao , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_svt , 1, 0, 'R');

        $this->pdf->Cell(23, 7,$num_fille_entre_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_philo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_hgeo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_eps , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_fac1 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_fac2 , 1, 1, 'R');

        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Garçon', 1, 0, '');
        $this->pdf->Cell(23, 7,$num_garcon_entre_frae , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_frao , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_svt , 1, 0, 'R');

        $this->pdf->Cell(23, 7,$num_garcon_entre_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_philo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_hgeo , 1, 0, 'R');

        $this->pdf->Cell(23, 7,$num_garcon_entre_eps , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_fac1 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_fac2 , 1, 1, 'R');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, '');
        $this->pdf->Cell(23, 7, 'Total', 1, 0, '');
        $this->pdf->Cell(23, 7,$num_garcon_entre_frae + $num_fille_entre_frae , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_frao + $num_fille_entre_frao , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_math + $num_fille_entre_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_phch + $num_fille_entre_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_svt + $num_fille_entre_svt , 1, 0, 'R');

        $this->pdf->Cell(23, 7,$num_garcon_entre_ango + $num_fille_entre_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_philo + $num_fille_entre_philo , 1, 0, 'R');

        $this->pdf->Cell(23, 7,$num_garcon_entre_hgeo + $num_fille_entre_hgeo , 1, 0, 'R');

        $this->pdf->Cell(23, 7,$num_garcon_entre_eps + $num_fille_entre_eps , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_fac1 + $num_fille_entre_fac1 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_fac2 + $num_fille_entre_fac2 , 1, 1, 'R');


        // notes inferieur a 8.5
        $num_fille_inf_frae = $this->bacc_mod_matrice->note_inferieur_frae(8.5, 'F')->num_rows();
        $num_fille_inf_frao = $this->bacc_mod_matrice->note_inferieur_frao(8.5, 'F')->num_rows();
        $num_fille_inf_math = $this->bacc_mod_matrice->note_inferieur_math(8.5, 'F')->num_rows();
        $num_fille_inf_phch = $this->bacc_mod_matrice->note_inferieur_phch(8.5, 'F')->num_rows();
        $num_fille_inf_svt = $this->bacc_mod_matrice->note_inferieur_svt(8.5, 'F')->num_rows();
        $num_fille_inf_philo = $this->bacc_mod_matrice->note_inferieur_philo(8.5, 'F')->num_rows();
        $num_fille_inf_ango = $this->bacc_mod_matrice->note_inferieur_ango(8.5, 'F')->num_rows();
        $num_fille_inf_fac1 = $this->bacc_mod_matrice->note_inferieur_fac1(8.5, 'F')->num_rows();
        $num_fille_inf_hgeo = $this->bacc_mod_matrice->note_inferieur_hgeo(8.5, 'F')->num_rows();
        $num_fille_inf_fac2 = $this->bacc_mod_matrice->note_inferieur_fac2(8.5, 'F')->num_rows();
        $num_fille_inf_eps = $this->bacc_mod_matrice->note_inferieur_eps(8.5, 'F')->num_rows();

        $num_garcon_inf_frae = $this->bacc_mod_matrice->note_inferieur_frae(8.5, 'M')->num_rows();
        $num_garcon_inf_frao = $this->bacc_mod_matrice->note_inferieur_frao(8.5, 'M')->num_rows();
        $num_garcon_inf_math = $this->bacc_mod_matrice->note_inferieur_math(8.5, 'M')->num_rows();
        $num_garcon_inf_phch = $this->bacc_mod_matrice->note_inferieur_phch(8.5, 'M')->num_rows();
        $num_garcon_inf_svt = $this->bacc_mod_matrice->note_inferieur_svt(8.5, 'M')->num_rows();
        $num_garcon_inf_philo = $this->bacc_mod_matrice->note_inferieur_philo(8.5, 'M')->num_rows();
        $num_garcon_inf_ango = $this->bacc_mod_matrice->note_inferieur_ango(8.5, 'M')->num_rows();
        $num_garcon_inf_fac1 = $this->bacc_mod_matrice->note_inferieur_fac1(8.5, 'M')->num_rows();
        $num_garcon_inf_hgeo = $this->bacc_mod_matrice->note_inferieur_hgeo(8.5, 'M')->num_rows();
        $num_garcon_inf_fac2 = $this->bacc_mod_matrice->note_inferieur_fac2(8.5, 'M')->num_rows();
        $num_garcon_inf_eps = $this->bacc_mod_matrice->note_inferieur_eps(8.5, 'M')->num_rows();

        $this->pdf->AddPage();
        $this->pdf->Image('images/armoirie.png', 262, 10, 16, 16);
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'MINISTERE DE L\'EDUCATION NATIONALE', 0, 0, 'C');
        $this->pdf->Cell(160, 7, '', 0, 0, 'C');
        $this->pdf->SetFont('Helvetica', '', 7);
        $this->pdf->Cell(80, 7, 'UNION-DISCIPLINE-TRAVAIL', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', '', 9);
        $this->pdf->Cell(65, 7, 'ET DE L\'ALPHABETISATION', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, '----------------', 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->Cell(65, 7, $data['parametre']->nom_centre, 0, 0, 'C');
        $this->pdf->Cell(155, 7, '', 0, 1, 'C');
        $this->pdf->SetFont('Helvetica', 'B', 24);
        $this->pdf->Cell(0, 30, 'NOTES INFERIEUR A 8.5', 0, 1, 'C');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'GENRE', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FRAE', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FRAO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'MATH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'PHCH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'SVT', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ANGO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'PHILO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'HGEO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'EPS', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FAC 1', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'FAC 2', 1, 1, 'C');

        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Fille', 1, 0, '');
        $this->pdf->Cell(23, 7, $num_fille_inf_frae, 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_frao , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_svt , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_philo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_hgeo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_eps , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_fac1 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_fac2 , 1, 1, 'R');

        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Garçon', 1, 0, '');
        $this->pdf->Cell(23, 7, $num_garcon_inf_frae, 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_frao , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_svt , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_philo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_hgeo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_eps , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_fac1 , 1, 0, 'R');

        $this->pdf->Cell(23, 7,$num_garcon_inf_fac2 , 1, 1, 'R');


        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, '');
        $this->pdf->Cell(23, 7, 'Total', 1, 0, '');
        $this->pdf->Cell(23, 7,$num_garcon_inf_frae + $num_fille_inf_frae , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_frao + $num_fille_inf_frao , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_math + $num_fille_inf_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_phch + $num_fille_inf_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_svt + $num_fille_inf_svt , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_ango + $num_fille_inf_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_philo + $num_fille_inf_philo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_hgeo + $num_fille_inf_hgeo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_eps + $num_fille_inf_eps , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_fac2 + $num_fille_inf_fac1 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_fac2 + $num_fille_inf_fac2 , 1, 1, 'R');




        $this->pdf->OutPut();
    }
}
