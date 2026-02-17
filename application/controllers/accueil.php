<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Accueil extends CI_Controller{

    private $data;
    public function __construct(){
        parent::__construct();


        $this->load->model('bepc_mod_matrice', 'bepc_mod_matrice');
        $this->load->model('baca1_mod_matrice', 'baca1_mod_matrice');
        $this->load->model('baca2_mod_matrice', 'baca2_mod_matrice');
        $this->load->model('bacc_mod_matrice', 'bacc_mod_matrice');
        $this->load->model('bacd_mod_matrice', 'bacd_mod_matrice');

    }

    public function index(){

        $this->data['classes_bepc'] = $this->bepc_mod_matrice->obtenir_classe()->result();
        $this->data['classes_baca1'] = $this->baca1_mod_matrice->obtenir_classe()->result();
        $this->data['classes_baca2'] = $this->baca2_mod_matrice->obtenir_classe()->result();
        $this->data['classes_bacc'] = $this->bacc_mod_matrice->obtenir_classe()->result();

        // bepc
        $this->data['fille_inscrit_bepc'] = $this->bepc_mod_matrice->obtenir_fille_inscrit()->num_rows();
        $this->data['fille_present_bepc'] = $this->bepc_mod_matrice->obtenir_fille_present()->num_rows();
        $this->data['fille_abscent_bepc'] = $this->bepc_mod_matrice->obtenir_fille_abscent()->num_rows();
        $this->data['fille_refuse_bepc'] = $this->bepc_mod_matrice->obtenir_fille_refuse()->num_rows();
        $this->data['fille_admissible_bepc'] = $this->bepc_mod_matrice->obtenir_fille_admissible()->num_rows();
        $this->data['fille_admis_bepc'] = $this->bepc_mod_matrice->obtenir_fille_admis()->num_rows();

        $this->data['garcon_inscrit_bepc'] = $this->bepc_mod_matrice->obtenir_garcon_inscrit()->num_rows();
        $this->data['garcon_present_bepc'] = $this->bepc_mod_matrice->obtenir_garcon_present()->num_rows();
        $this->data['garcon_abscent_bepc'] = $this->bepc_mod_matrice->obtenir_garcon_abscent()->num_rows();
        $this->data['garcon_refuse_bepc'] = $this->bepc_mod_matrice->obtenir_garcon_refuse()->num_rows();
        $this->data['garcon_admissible_bepc'] = $this->bepc_mod_matrice->obtenir_garcon_admissible()->num_rows();
        $this->data['garcon_admis_bepc'] = $this->bepc_mod_matrice->obtenir_garcon_admis()->num_rows();

        // bac a1
        $this->data['fille_inscrit_baca1'] = $this->baca1_mod_matrice->obtenir_fille_inscrit()->num_rows();
        $this->data['fille_present_baca1'] = $this->baca1_mod_matrice->obtenir_fille_present()->num_rows();
        $this->data['fille_abscent_baca1'] = $this->baca1_mod_matrice->obtenir_fille_abscent()->num_rows();
        $this->data['fille_refuse_baca1'] = $this->baca1_mod_matrice->obtenir_fille_refuse()->num_rows();
        $this->data['fille_admissible_baca1'] = $this->baca1_mod_matrice->obtenir_fille_admissible()->num_rows();
        $this->data['fille_admis_baca1'] = $this->baca1_mod_matrice->obtenir_fille_admis()->num_rows();

        $this->data['garcon_inscrit_baca1'] = $this->baca1_mod_matrice->obtenir_garcon_inscrit()->num_rows();
        $this->data['garcon_present_baca1'] = $this->baca1_mod_matrice->obtenir_garcon_present()->num_rows();
        $this->data['garcon_abscent_baca1'] = $this->baca1_mod_matrice->obtenir_garcon_abscent()->num_rows();
        $this->data['garcon_refuse_baca1'] = $this->baca1_mod_matrice->obtenir_garcon_refuse()->num_rows();
        $this->data['garcon_admissible_baca1'] = $this->baca1_mod_matrice->obtenir_garcon_admissible()->num_rows();
        $this->data['garcon_admis_baca1'] = $this->baca1_mod_matrice->obtenir_garcon_admis()->num_rows();

        // bac a2
        $this->data['fille_inscrit_baca2'] = $this->baca2_mod_matrice->obtenir_fille_inscrit()->num_rows();
        $this->data['fille_present_baca2'] = $this->baca2_mod_matrice->obtenir_fille_present()->num_rows();
        $this->data['fille_abscent_baca2'] = $this->baca2_mod_matrice->obtenir_fille_abscent()->num_rows();
        $this->data['fille_refuse_baca2'] = $this->baca2_mod_matrice->obtenir_fille_refuse()->num_rows();
        $this->data['fille_admissible_baca2'] = $this->baca2_mod_matrice->obtenir_fille_admissible()->num_rows();
        $this->data['fille_admis_baca2'] = $this->baca2_mod_matrice->obtenir_fille_admis()->num_rows();

        $this->data['garcon_inscrit_baca2'] = $this->baca2_mod_matrice->obtenir_garcon_inscrit()->num_rows();
        $this->data['garcon_present_baca2'] = $this->baca2_mod_matrice->obtenir_garcon_present()->num_rows();
        $this->data['garcon_abscent_baca2'] = $this->baca2_mod_matrice->obtenir_garcon_abscent()->num_rows();
        $this->data['garcon_refuse_baca2'] = $this->baca2_mod_matrice->obtenir_garcon_refuse()->num_rows();
        $this->data['garcon_admissible_baca2'] = $this->baca2_mod_matrice->obtenir_garcon_admissible()->num_rows();
        $this->data['garcon_admis_baca2'] = $this->baca2_mod_matrice->obtenir_garcon_admis()->num_rows();

        // bac c
        $this->data['fille_inscrit_bacc'] = $this->bacc_mod_matrice->obtenir_fille_inscrit()->num_rows();
        $this->data['fille_present_bacc'] = $this->bacc_mod_matrice->obtenir_fille_present()->num_rows();
        $this->data['fille_abscent_bacc'] = $this->bacc_mod_matrice->obtenir_fille_abscent()->num_rows();
        $this->data['fille_refuse_bacc'] = $this->bacc_mod_matrice->obtenir_fille_refuse()->num_rows();
        $this->data['fille_admissible_bacc'] = $this->bacc_mod_matrice->obtenir_fille_admissible()->num_rows();
        $this->data['fille_admis_bacc'] = $this->bacc_mod_matrice->obtenir_fille_admis()->num_rows();

        $this->data['garcon_inscrit_bacc'] = $this->bacc_mod_matrice->obtenir_garcon_inscrit()->num_rows();
        $this->data['garcon_present_bacc'] = $this->bacc_mod_matrice->obtenir_garcon_present()->num_rows();
        $this->data['garcon_abscent_bacc'] = $this->bacc_mod_matrice->obtenir_garcon_abscent()->num_rows();
        $this->data['garcon_refuse_bacc'] = $this->bacc_mod_matrice->obtenir_garcon_refuse()->num_rows();
        $this->data['garcon_admissible_bacc'] = $this->bacc_mod_matrice->obtenir_garcon_admissible()->num_rows();
        $this->data['garcon_admis_bacc'] = $this->bacc_mod_matrice->obtenir_garcon_admis()->num_rows();

        // bac d
        $this->data['fille_inscrit_bacd'] = $this->bacd_mod_matrice->obtenir_fille_inscrit()->num_rows();
        $this->data['fille_present_bacd'] = $this->bacd_mod_matrice->obtenir_fille_present()->num_rows();
        $this->data['fille_abscent_bacd'] = $this->bacd_mod_matrice->obtenir_fille_abscent()->num_rows();
        $this->data['fille_refuse_bacd'] = $this->bacd_mod_matrice->obtenir_fille_refuse()->num_rows();
        $this->data['fille_admissible_bacd'] = $this->bacd_mod_matrice->obtenir_fille_admissible()->num_rows();
        $this->data['fille_admis_bacd'] = $this->bacd_mod_matrice->obtenir_fille_admis()->num_rows();

        $this->data['garcon_inscrit_bacd'] = $this->bacd_mod_matrice->obtenir_garcon_inscrit()->num_rows();
        $this->data['garcon_present_bacd'] = $this->bacd_mod_matrice->obtenir_garcon_present()->num_rows();
        $this->data['garcon_abscent_bacd'] = $this->bacd_mod_matrice->obtenir_garcon_abscent()->num_rows();
        $this->data['garcon_refuse_bacd'] = $this->bacd_mod_matrice->obtenir_garcon_refuse()->num_rows();
        $this->data['garcon_admissible_bacd'] = $this->bacd_mod_matrice->obtenir_garcon_admissible()->num_rows();
        $this->data['garcon_admis_bacd'] = $this->bacd_mod_matrice->obtenir_garcon_admis()->num_rows();

        $this->load->view('view_accueil', $this->data);
    }
}