<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Parametre extends CI_Controller{


    public function __construct(){
        parent::__construct();
        $this->load->model('mod_parametre', 'parametre');
        $this->load->model('bepc_mod_matrice', 'bepc_mod_matrice');
        $this->load->model('baca2_mod_matrice', 'baca2_mod_matrice');
        $this->load->model('baca1_mod_matrice', 'baca1_mod_matrice');
        $this->load->model('bacc_mod_matrice', 'bacc_mod_matrice');
        $this->load->model('bacd_mod_matrice', 'bacd_mod_matrice');

    }


    public function index(){

        $data['parametre'] = $this->parametre->obtenir_parametre()->row();
        $data['coefficients_bepc'] = $this->bepc_mod_matrice->obtenir_coefficient_matiere()->row();
        $data['coefficients_baca1'] = $this->baca1_mod_matrice->obtenir_coefficient_matiere()->row();
        $data['coefficients_baca2'] = $this->baca2_mod_matrice->obtenir_coefficient_matiere()->row();
        $data['coefficients_bacc'] = $this->bacc_mod_matrice->obtenir_coefficient_matiere()->row();
        $data['coefficients_bacd'] = $this->bacd_mod_matrice->obtenir_coefficient_matiere()->row();
        $this->load->view('view_parametre', $data);
    }

    public function enregistrer_info(){
        $data['nom_centre'] = strtoupper($_POST['nom']);
        $data['localite'] = strtoupper($_POST['localite']);
        $data['dren'] = strtoupper($_POST['dren']);
        $data['date_deliberation'] = $_POST['date'];
        $data['lieu_deliberation'] = strtoupper($_POST['lieu']);

        $this->parametre->modifier_parametre($data);

        /*$data['coefficients'] = $this->mod_matrice->obtenir_coefficient_matiere()->row();
        $data['parametre'] = $this->parametre->obtenir_parametre()->row();
        $this->load->view('view_parametre', $data);*/

        $this->index();
    }

    public function enregistrer_coeff_bepc(){
        $data['coef_cf'] = $_POST['cfra'];
        $data['coef_orth'] = $_POST['orth'];
        $data['coef_math'] = $_POST['math'];
        $data['coef_pc'] = $_POST['phch'];
        $data['coef_svt'] = $_POST['svt'];
        $data['coef_ange'] = $_POST['ange'];
        $data['coef_ango'] = $_POST['ango'];
        $data['coef_lv2'] = $_POST['lv2'];
        $data['coef_hg'] = $_POST['hgeo'];
        $data['coef_edhc'] = $_POST['edhc'];
        $data['coef_eps'] = $_POST['eps'];

        $this->bepc_mod_matrice->modifier_coeff_bepc($data);

        /*$data['coefficients'] = $this->mod_matrice->obtenir_coefficient_matiere()->row();
        $data['parametre'] = $this->parametre->obtenir_parametre()->row();
        $this->load->view('view_parametre', $data);*/

        $this->index();
    }

    public function enregistrer_coeff_baca1(){
        $data['coef_fe'] = $_POST['frae'];
        $data['coef_fo'] = $_POST['frao'];
        $data['coef_math'] = $_POST['math'];
        $data['coef_philo'] = $_POST['philo'];
        $data['coef_lv1'] = $_POST['lv1'];
        $data['coef_lv2'] = $_POST['lv2'];
        $data['coef_hg'] = $_POST['hgeo'];

        $this->baca1_mod_matrice->modifier_coeff_baca1($data);
        $this->index();
    }

    public function enregistrer_coeff_baca2(){
        $data['coef_fe'] = $_POST['frae'];
        $data['coef_fo'] = $_POST['frao'];
        $data['coef_math'] = $_POST['math'];
        $data['coef_philo'] = $_POST['philo'];
        $data['coef_lv1e'] = $_POST['lv1e'];
        $data['coef_lv2e'] = $_POST['lv2e'];
        $data['coef_lv1o'] = $_POST['lv1o'];
        $data['coef_lv2o'] = $_POST['lv2o'];
        $data['coef_hg'] = $_POST['hgeo'];

        $this->baca2_mod_matrice->modifier_coeff_baca2($data);
        $this->index();
    }

    public function enregistrer_coeff_bacc(){
        $data['coef_fe'] = $_POST['frae'];
        $data['coef_fo'] = $_POST['frao'];
        $data['coef_math'] = $_POST['math'];
        $data['coef_pc'] = $_POST['phch'];
        $data['coef_svt'] = $_POST['svt'];
        $data['coef_philo'] = $_POST['philo'];
        $data['coef_ango'] = $_POST['ango'];
        $data['coef_hg'] = $_POST['hgeo'];

        $this->bacc_mod_matrice->modifier_coeff_bacc($data);
        $this->index();
    }

    public function enregistrer_coeff_bacd(){
        $data['coef_fe'] = $_POST['frae'];
        $data['coef_fo'] = $_POST['frao'];
        $data['coef_math'] = $_POST['math'];
        $data['coef_pc'] = $_POST['phch'];
        $data['coef_svt'] = $_POST['svt'];
        $data['coef_philo'] = $_POST['philo'];
        $data['coef_ango'] = $_POST['ango'];
        $data['coef_hg'] = $_POST['hgeo'];

        $this->bacd_mod_matrice->modifier_coeff_bacd($data);
        $this->index();
    }

}