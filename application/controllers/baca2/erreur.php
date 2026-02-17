<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Erreur extends CI_Controller{

    public function __construct(){
        parent::__construct();
    }

    public function index(){
        $this->load->view('baca2/view_erreur');
    }


}