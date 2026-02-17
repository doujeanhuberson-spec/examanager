<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Connexion extends CI_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model('mod_connexion');
        $this->load->library('form_validation');
        $this->load->dbforge();
        $this->load->dbutil();

//        if ($this->dbutil->database_exists('my_user')){
//            $this->dbforge->create_database('my_users');
//        }else{
//            echo "BD existe deja";
//            exit();
//        }

        
    }

    public function index(){
//        $this->load->view('view_connexion');
        
        $login = $this->input->post('login');
        $mdp = $this->input->post('mdp');

        $nb_utilisateur = $this->mod_connexion->verifier_utilisateur(array('login'=>$login, 'mdp'=>$mdp));
        if ($nb_utilisateur == 1){
            $this->session->set_userdata('login', $login);
            redirect(base_url('accueil'));
//            $this->load->view('accueil');
        }else{
            $this->load->view('view_connexion');
        }
    }
//    public function se_connecter(){
//        $login = $this->input->post('login');
//        $mdp = $this->input->post('mdp');
//
//        $nb_utilisateur = $this->mod_utilisateur->verifier_utilisateur(array('login'=>$login, 'mdp'=>$mdp));
//        if ($nb_utilisateur == 1){
//            $this->session->set_userdata('login', $login);
//            $this->load->view('view_accueil');
//        }else{
//            $this->load->view('view_connexion');
//        }
//    }
}