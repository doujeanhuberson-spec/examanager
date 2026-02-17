<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require('pdf.php');


class Statistique extends CI_Controller {
    private $pdf;
    public function __construct(){
        parent::__construct();
        $this->pdf = new PDF('L', 'mm', 'A4');
        $this->pdf->SetMargins(6, 1, 1);
        $this->pdf->SetTitle('Statistiques BEPC');
        $this->load->model('bepc_mod_candidat', 'bepc_mod_candidat');
        $this->load->model('bepc_mod_matrice', 'bepc_mod_matrice');
        $this->load->model('mod_parametre', 'parametre');
    }

    public function index(){
        $num_fille_inscrit = $this->bepc_mod_matrice->obtenir_fille_inscrit()->num_rows();
        $data['parametre'] = $this->parametre->obtenir_parametre()->row();

        if ($num_fille_inscrit == null){

            redirect('bepc/erreur');
        }
        $num_fille_present = $this->bepc_mod_matrice->obtenir_fille_present()->num_rows();
        $num_fille_abscent = $this->bepc_mod_matrice->obtenir_fille_abscent()->num_rows();
        $num_fille_refuse = $this->bepc_mod_matrice->obtenir_fille_refuse()->num_rows();
        $num_fille_admissible = $this->bepc_mod_matrice->obtenir_fille_admissible()->num_rows();
        $num_fille_admis = $this->bepc_mod_matrice->obtenir_fille_admis()->num_rows();

        $num_garcon_inscrit = $this->bepc_mod_matrice->obtenir_garcon_inscrit()->num_rows();
        $num_garcon_present = $this->bepc_mod_matrice->obtenir_garcon_present()->num_rows();
        $num_garcon_abscent = $this->bepc_mod_matrice->obtenir_garcon_abscent()->num_rows();
        $num_garcon_refuse = $this->bepc_mod_matrice->obtenir_garcon_refuse()->num_rows();
        $num_garcon_admissible = $this->bepc_mod_matrice->obtenir_garcon_admissible()->num_rows();
        $num_garcon_admis = $this->bepc_mod_matrice->obtenir_garcon_admis()->num_rows();

        $num_cfra_0 = $this->bepc_mod_matrice->obtenir_note_matiere('cfra', 0)->num_rows();
        $num_orth_0 = $this->bepc_mod_matrice->obtenir_note_matiere('orth', 0)->num_rows();
        $num_math_0 = $this->bepc_mod_matrice->obtenir_note_matiere('math', 0)->num_rows();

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
        $this->pdf->Cell(0, 30, 'RESULTATS ET TAUX DU BEPC BLANC SESSION FEVRIER 2026', 0, 1, 'C');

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
        $this->pdf->Cell(20, 7, 'CFRA', 1, 0, 'C');
        $this->pdf->Cell(20, 7, 'ORTH', 1, 0, 'C');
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
        $this->pdf->Cell(20, 7, $num_cfra_0, 1, 0, 'C');
        $this->pdf->Cell(20, 7, $num_orth_0, 1, 0, 'C');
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
        $moyenne_fille_sup_10 = $this->bepc_mod_matrice->moyenne_sup(10, 'F')->num_rows();
        $moyenne_garcon_sup_10 = $this->bepc_mod_matrice->moyenne_sup(10, 'M')->num_rows();

        $moyenne_fille_entre = $this->bepc_mod_matrice->moyenne_entre(8.5, 10, 'F')->num_rows();
        $moyenne_garcon_entre = $this->bepc_mod_matrice->moyenne_entre(8.5, 10, 'M')->num_rows();

        $moyenne_fille_inf = $this->bepc_mod_matrice->moyenne_inf(8.5, 'F')->num_rows();
        $moyenne_garcon_inf = $this->bepc_mod_matrice->moyenne_inf(8.5, 'M')->num_rows();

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
        $this->pdf->Cell(0, 30, 'BILAN DES MOYENNES DU BEPC BLANC SESSION FEVRIER 2026', 0, 1, 'C');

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
        $this->pdf->Cell(23, 7, 'CFRA', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ORTH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'MATH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'PHCH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'SVT', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ANG e', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ANG o', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'LV2', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'HGEO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'EDHC', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'EPS', 1, 1, 'C');
        //$this->pdf->Cell(20, 7, 'TOTAL', 1, 1, 'C');

        $num_fille_cfra_10 = $this->bepc_mod_matrice->note_superieur_x_cfra(10, 'F')->num_rows();
        $num_garcon_cfra_10 = $this->bepc_mod_matrice->note_superieur_x_cfra(10, 'M')->num_rows();

        $num_fille_orth_10 = $this->bepc_mod_matrice->note_superieur_x_orth(10, 'F')->num_rows();
        $num_garcon_orth_10 = $this->bepc_mod_matrice->note_superieur_x_orth(10, 'M')->num_rows();

        $num_fille_math_10 = $this->bepc_mod_matrice->note_superieur_x_math(10, 'F')->num_rows();
        $num_garcon_math_10 = $this->bepc_mod_matrice->note_superieur_x_math(10, 'M')->num_rows();

        $num_fille_phch_10 = $this->bepc_mod_matrice->note_superieur_x_phch(10, 'F')->num_rows();
        $num_garcon_phch_10 = $this->bepc_mod_matrice->note_superieur_x_phch(10, 'M')->num_rows();

        $num_fille_svt_10 = $this->bepc_mod_matrice->note_superieur_x_svt(10, 'F')->num_rows();
        $num_garcon_svt_10 = $this->bepc_mod_matrice->note_superieur_x_svt(10, 'M')->num_rows();

        $num_fille_ange_10 = $this->bepc_mod_matrice->note_superieur_x_ange(10, 'F')->num_rows();
        $num_garcon_ange_10 = $this->bepc_mod_matrice->note_superieur_x_ange(10, 'M')->num_rows();

        $num_fille_ango_10 = $this->bepc_mod_matrice->note_superieur_x_ango(10, 'F')->num_rows();
        $num_garcon_ango_10 = $this->bepc_mod_matrice->note_superieur_x_ango(10, 'M')->num_rows();

        $num_fille_lv2_10 = $this->bepc_mod_matrice->note_superieur_x_lv2(10, 'F')->num_rows();
        $num_garcon_lv2_10 = $this->bepc_mod_matrice->note_superieur_x_lv2(10, 'M')->num_rows();

        $num_fille_hgeo_10 = $this->bepc_mod_matrice->note_superieur_x_hgeo(10, 'F')->num_rows();
        $num_garcon_hgeo_10 = $this->bepc_mod_matrice->note_superieur_x_hgeo(10, 'M')->num_rows();

        $num_fille_edhc_10 = $this->bepc_mod_matrice->note_superieur_x_edhc(10, 'F')->num_rows();
        $num_garcon_edhc_10 = $this->bepc_mod_matrice->note_superieur_x_edhc(10, 'M')->num_rows();

        $num_fille_eps_10 = $this->bepc_mod_matrice->note_superieur_x_eps(10, 'F')->num_rows();
        $num_garcon_eps_10 = $this->bepc_mod_matrice->note_superieur_x_eps(10, 'M')->num_rows();

        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Fille', 1, 0, '');
        $this->pdf->Cell(23, 7, $num_fille_cfra_10, 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_orth_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_math_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_phch_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_svt_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_ange_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_ango_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_lv2_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_hgeo_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_edhc_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_eps_10 , 1, 1, 'R');

        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Garçon', 1, 0, '');
        $this->pdf->Cell(23, 7,$num_garcon_cfra_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_orth_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_math_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_phch_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_svt_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_ange_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_ango_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_lv2_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_hgeo_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_edhc_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_eps_10 , 1, 1, 'R');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, '');
        $this->pdf->Cell(23, 7, 'Total', 1, 0, '');
        $this->pdf->Cell(23, 7,$num_garcon_cfra_10 + $num_fille_cfra_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_orth_10 + $num_fille_orth_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_math_10 + $num_fille_math_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_phch_10 + $num_fille_phch_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_svt_10 + $num_fille_svt_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_ange_10 + $num_fille_ange_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_ango_10 + $num_fille_ango_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_lv2_10 + $num_fille_lv2_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_hgeo_10 + $num_fille_hgeo_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_edhc_10 + $num_fille_edhc_10 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_eps_10 + $num_fille_eps_10 , 1, 1, 'R');

        // notes comprises entre 8.5 et 10

        $num_fille_entre_cfra = $this->bepc_mod_matrice->note_entre_cfra(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_cfra = $this->bepc_mod_matrice->note_entre_cfra(10, 8.5, 'M')->num_rows();

        $num_fille_entre_orth = $this->bepc_mod_matrice->note_entre_orth(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_orth = $this->bepc_mod_matrice->note_entre_orth(10, 8.5, 'M')->num_rows();

        $num_fille_entre_math = $this->bepc_mod_matrice->note_entre_math(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_math = $this->bepc_mod_matrice->note_entre_math(10, 8.5, 'M')->num_rows();

        $num_fille_entre_phch = $this->bepc_mod_matrice->note_entre_phch(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_phch = $this->bepc_mod_matrice->note_entre_phch(10, 8.5, 'M')->num_rows();

        $num_fille_entre_svt = $this->bepc_mod_matrice->note_entre_svt(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_svt = $this->bepc_mod_matrice->note_entre_svt(10, 8.5, 'M')->num_rows();

        $num_fille_entre_ange = $this->bepc_mod_matrice->note_entre_ange(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_ange = $this->bepc_mod_matrice->note_entre_ange(10, 8.5, 'M')->num_rows();

        $num_fille_entre_ango = $this->bepc_mod_matrice->note_entre_ango(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_ango = $this->bepc_mod_matrice->note_entre_ango(10, 8.5, 'M')->num_rows();

        $num_fille_entre_lv2 = $this->bepc_mod_matrice->note_entre_lv2(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_lv2 = $this->bepc_mod_matrice->note_entre_lv2(10, 8.5, 'M')->num_rows();

        $num_fille_entre_hgeo = $this->bepc_mod_matrice->note_entre_hgeo(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_hgeo = $this->bepc_mod_matrice->note_entre_hgeo(10, 8.5, 'M')->num_rows();

        $num_fille_entre_edhc = $this->bepc_mod_matrice->note_entre_edhc(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_edhc = $this->bepc_mod_matrice->note_entre_edhc(10, 8.5, 'M')->num_rows();

        $num_fille_entre_eps = $this->bepc_mod_matrice->note_entre_eps(10, 8.5, 'F')->num_rows();
        $num_garcon_entre_eps = $this->bepc_mod_matrice->note_entre_eps(10, 8.5, 'M')->num_rows();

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
        $this->pdf->Cell(23, 7, 'CFRA', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ORTH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'MATH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'PHCH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'SVT', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ANG e', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ANG o', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'LV2', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'HGEO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'EDHC', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'EPS', 1, 1, 'C');

        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Fille', 1, 0, '');
        $this->pdf->Cell(23, 7, $num_fille_entre_cfra, 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_orth , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_svt , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_ange , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_lv2 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_hgeo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_edhc , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_entre_eps , 1, 1, 'R');

        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Garçon', 1, 0, '');
        $this->pdf->Cell(23, 7,$num_garcon_entre_cfra , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_orth , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_svt , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_ange , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_lv2 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_hgeo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_edhc , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_eps , 1, 1, 'R');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, '');
        $this->pdf->Cell(23, 7, 'Total', 1, 0, '');
        $this->pdf->Cell(23, 7,$num_garcon_entre_cfra + $num_fille_entre_cfra , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_orth + $num_fille_entre_orth , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_math + $num_fille_entre_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_phch + $num_fille_entre_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_svt + $num_fille_entre_svt , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_ange + $num_fille_entre_ange , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_ango + $num_fille_entre_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_lv2 + $num_fille_entre_lv2 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_hgeo + $num_fille_entre_hgeo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_edhc + $num_fille_entre_edhc , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_entre_eps + $num_fille_entre_eps , 1, 1, 'R');


        // notes inferieur a 8.5
        $num_fille_inf_cfra = $this->bepc_mod_matrice->note_inferieur_cfra(8.5, 'F')->num_rows();
        $num_fille_inf_orth = $this->bepc_mod_matrice->note_inferieur_orth(8.5, 'F')->num_rows();
        $num_fille_inf_math = $this->bepc_mod_matrice->note_inferieur_math(8.5, 'F')->num_rows();
        $num_fille_inf_phch = $this->bepc_mod_matrice->note_inferieur_phch(8.5, 'F')->num_rows();
        $num_fille_inf_svt = $this->bepc_mod_matrice->note_inferieur_svt(8.5, 'F')->num_rows();
        $num_fille_inf_ange = $this->bepc_mod_matrice->note_inferieur_ange(8.5, 'F')->num_rows();
        $num_fille_inf_ango = $this->bepc_mod_matrice->note_inferieur_ango(8.5, 'F')->num_rows();
        $num_fille_inf_lv2 = $this->bepc_mod_matrice->note_inferieur_lv2(8.5, 'F')->num_rows();
        $num_fille_inf_hgeo = $this->bepc_mod_matrice->note_inferieur_hgeo(8.5, 'F')->num_rows();
        $num_fille_inf_edhc = $this->bepc_mod_matrice->note_inferieur_edhc(8.5, 'F')->num_rows();
        $num_fille_inf_eps = $this->bepc_mod_matrice->note_inferieur_eps(8.5, 'F')->num_rows();

        $num_garcon_inf_cfra = $this->bepc_mod_matrice->note_inferieur_cfra(8.5, 'M')->num_rows();
        $num_garcon_inf_orth = $this->bepc_mod_matrice->note_inferieur_orth(8.5, 'M')->num_rows();
        $num_garcon_inf_math = $this->bepc_mod_matrice->note_inferieur_math(8.5, 'M')->num_rows();
        $num_garcon_inf_phch = $this->bepc_mod_matrice->note_inferieur_phch(8.5, 'M')->num_rows();
        $num_garcon_inf_svt = $this->bepc_mod_matrice->note_inferieur_svt(8.5, 'M')->num_rows();
        $num_garcon_inf_ange = $this->bepc_mod_matrice->note_inferieur_ange(8.5, 'M')->num_rows();
        $num_garcon_inf_ango = $this->bepc_mod_matrice->note_inferieur_ango(8.5, 'M')->num_rows();
        $num_garcon_inf_lv2 = $this->bepc_mod_matrice->note_inferieur_lv2(8.5, 'M')->num_rows();
        $num_garcon_inf_hgeo = $this->bepc_mod_matrice->note_inferieur_hgeo(8.5, 'M')->num_rows();
        $num_garcon_inf_edhc = $this->bepc_mod_matrice->note_inferieur_edhc(8.5, 'M')->num_rows();
        $num_garcon_inf_eps = $this->bepc_mod_matrice->note_inferieur_eps(8.5, 'M')->num_rows();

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
        $this->pdf->Cell(23, 7, 'CFRA', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ORTH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'MATH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'PHCH', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'SVT', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ANG e', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'ANG o', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'LV2', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'HGEO', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'EDHC', 1, 0, 'C');
        $this->pdf->Cell(23, 7, 'EPS', 1, 1, 'C');

        $this->pdf->SetFont('Helvetica', '', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Fille', 1, 0, '');
        $this->pdf->Cell(23, 7, $num_fille_inf_cfra, 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_orth , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_svt , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_ange , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_lv2 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_hgeo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_edhc , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_fille_inf_eps , 1, 1, 'R');

        $this->pdf->Cell(8, 7, '', 0, 0, 'C');
        $this->pdf->Cell(23, 7, 'Garçon', 1, 0, '');
        $this->pdf->Cell(23, 7, $num_garcon_inf_cfra, 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_orth , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_svt , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_ange , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_lv2 , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_hgeo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_edhc , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_eps , 1, 1, 'R');

        $this->pdf->SetFont('Helvetica', 'B', 14);
        $this->pdf->Cell(8, 7, '', 0, 0, '');
        $this->pdf->Cell(23, 7, 'Total', 1, 0, '');
        $this->pdf->Cell(23, 7,$num_garcon_inf_cfra + $num_fille_inf_cfra , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_orth + $num_fille_inf_orth , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_math + $num_fille_inf_math , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_phch + $num_fille_inf_phch , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_svt + $num_fille_inf_svt , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_ange + $num_fille_inf_ange , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_ange + $num_fille_inf_ange , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_ango + $num_fille_inf_ango , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_hgeo + $num_fille_inf_hgeo , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_edhc + $num_fille_inf_edhc , 1, 0, 'R');
        $this->pdf->Cell(23, 7,$num_garcon_inf_eps + $num_fille_inf_eps , 1, 1, 'R');



        $this->pdf->OutPut();
    }
}
