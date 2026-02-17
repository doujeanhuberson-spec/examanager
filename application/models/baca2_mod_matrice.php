<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class BACA2_MOD_Matrice extends CI_Model{
    
    private $table_matrice = 'matrice_baca2';
    private $table_coefficient = 'coef_matiere_baca2';

    public function __construct(){
        parent::__construct();
        $this->load->database();
    }
    
    public function obtenir_coefficient_matiere(){
        return $this->db->get($this->table_coefficient);
    }

    
    public function modifier_note($note){
        $this->db->set('id_candidat', $note['id_candidat']);
        $this->db->set('frae', $note['frae']);
        $this->db->set('frao', $note['frao']);
        $this->db->set('math', $note['math']);
        $this->db->set('philo', $note['philo']);
        $this->db->set('lv1e', $note['lv1e']);
        $this->db->set('lv1o', $note['lv1o']);
        $this->db->set('lv2e', $note['lv2e']);
        $this->db->set('lv2o', $note['lv2o']);
        $this->db->set('hgeo', $note['hgeo']);
        $this->db->set('eps', $note['eps']);
        $this->db->set('fac1', $note['fac1']);
        $this->db->set('fac2', $note['fac2']);
        $this->db->set('present', $note['present']);
        $this->db->set('total', $note['total']);
        $this->db->set('moyenne', $note['moyenne']);
        $this->db->set('resultat', $note['resultat']);
        $this->db->set('mention', $note['mention']);
        
        $this->db->where('id_candidat', $note['id_candidat']);
        $this->db->update($this->table_matrice, $note);
    }

    public function modifier_coeff_baca2($coefficients){
        $this->db->set('coef_fe', $coefficients['frae']);
        $this->db->set('coef_fo', $coefficients['frao']);
        $this->db->set('coef_math', $coefficients['math']);
        $this->db->set('coef_philo', $coefficients['philo']);
        $this->db->set('coef_hg', $coefficients['hgeo']);
        $this->db->set('coef_lv1e', $coefficients['lv1e']);
        $this->db->set('coef_lv2e', $coefficients['lv2e']);
        $this->db->set('coef_lv1o', $coefficients['lv1o']);
        $this->db->set('coef_lv2o', $coefficients['lv2o']);

        $this->db->update($this->table_coefficient, $coefficients);
    }
    
    public function obtenir_notes(){
        return $this->db->get($this->table_matrice);
    }

    public function obtenir_fille_inscrit(){
        return $this->db->where('genre_candidat', 'F')->get($this->table_matrice);
    }

    public function obtenir_fille_present(){
        return $this->db->where($data = array('genre_candidat'=>'F', 'present'=>'OUI'))->get($this->table_matrice);
    }

    public function obtenir_fille_abscent(){
        return $this->db->where($data = array('genre_candidat'=>'F', 'present'=>'NON'))->get($this->table_matrice);
    }

    public function obtenir_fille_refuse(){
        return $this->db->where($data = array('genre_candidat'=>'F', 'resultat'=>'REFUSE'))->get($this->table_matrice);
    }

    public function obtenir_fille_admissible(){
        return $this->db->where($data = array('genre_candidat'=>'F', 'resultat'=>'ADMISSIBLE'))->get($this->table_matrice);
    }

    public function obtenir_fille_admis(){
        return $this->db->where($data = array('genre_candidat'=>'F', 'resultat'=>'ADMIS'))->get($this->table_matrice);
    }

    public function obtenir_garcon_inscrit(){
        return $this->db->where('genre_candidat', 'M')->get($this->table_matrice);
    }

    public function obtenir_garcon_present(){
        return $this->db->where($data = array('genre_candidat'=>'M', 'present'=>'OUI'))->get($this->table_matrice);
    }

    public function obtenir_garcon_abscent(){
        return $this->db->where($data = array('genre_candidat'=>'M', 'present'=>'NON'))->get($this->table_matrice);
    }

    public function obtenir_garcon_refuse(){
        return $this->db->where($data = array('genre_candidat'=>'M', 'resultat'=>'REFUSE'))->get($this->table_matrice);
    }

    public function obtenir_garcon_admissible(){
        return $this->db->where($data = array('genre_candidat'=>'M', 'resultat'=>'ADMISSIBLE'))->get($this->table_matrice);
    }

    public function obtenir_garcon_admis(){
        return $this->db->where($data = array('genre_candidat'=>'M', 'resultat'=>'ADMIS'))->get($this->table_matrice);
    }

    public function obtenir_candidat_admis_15($limit){
        return $this->db->order_by('total', 'DESC')->limit(15, $limit)->where('resultat', 'ADMIS')->get($this->table_matrice);
    }

    public function obtenir_candidat_admissible_15($limit){
        return $this->db->order_by('total', 'DESC')->limit(15, $limit)->where('resultat', 'ADMISSIBLE')->get($this->table_matrice);
    }

    public function obtenir_candidat_admis(){
        return $this->db->where('resultat', 'ADMIS')->get($this->table_matrice);
    }

    public function obtenir_candidat_admissible(){
        return $this->db->where('resultat', 'ADMISSIBLE')->get($this->table_matrice);
    }

    public function obtenir_note_matiere($matiere, $note){
        return $this->db->where($matiere, $note)->get($this->table_matrice);
    }

    public function note_superieur_x_frae($num, $genre){
        return $this->db->where($data = array('frae >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_frao($num, $genre){
        return $this->db->where($data = array('frao >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_math($num, $genre){
        return $this->db->where($data = array('math >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_philo($num, $genre){
        return $this->db->where($data = array('philo >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_lv1($num, $genre){
        return $this->db->where($data = array('lv1 >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_lv2($num, $genre){
        return $this->db->where($data = array('lv2 >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_fac1($num, $genre){
        return $this->db->where($data = array('fac1 >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_fac2($num, $genre){
        return $this->db->where($data = array('fac2 >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_hgeo($num, $genre){
        return $this->db->where($data = array('hgeo >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_eps($num, $genre){
        return $this->db->where($data = array('eps >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_frae($num1, $num2, $genre){
        return $this->db->where($data = array('frae <='=>$num1, 'frae >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_frao($num1, $num2, $genre){
        return $this->db->where($data = array('frao <='=>$num1, 'frao >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_math($num1, $num2, $genre){
        return $this->db->where($data = array('math <='=>$num1, 'math >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_philo($num1, $num2, $genre){
        return $this->db->where($data = array('philo <='=>$num1, 'philo >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_lv1($num1, $num2, $genre){
        return $this->db->where($data = array('lv1 <='=>$num1, 'lv1 >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_lv2($num1, $num2, $genre){
        return $this->db->where($data = array('lv2 <='=>$num1, 'lv2 >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_fac1($num1, $num2, $genre){
        return $this->db->where($data = array('fac1 <='=>$num1, 'fac1 >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_fac2($num1, $num2, $genre){
        return $this->db->where($data = array('fac2 <='=>$num1, 'fac2 >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_hgeo($num1, $num2, $genre){
        return $this->db->where($data = array('hgeo <='=>$num1, 'hgeo >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_eps($num1, $num2, $genre){
        return $this->db->where($data = array('eps <='=>$num1, 'eps >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_frae($num, $genre){
        return $this->db->where($data = array('frae <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_frao($num, $genre){
        return $this->db->where($data = array('frao <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_math($num, $genre){
        return $this->db->where($data = array('math <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_philo($num, $genre){
        return $this->db->where($data = array('philo <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_lv1($num, $genre){
        return $this->db->where($data = array('lv1 <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_lv2($num, $genre){
        return $this->db->where($data = array('lv2 <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_fac1($num, $genre){
        return $this->db->where($data = array('fac1 <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_fac2($num, $genre){
        return $this->db->where($data = array('fac2 <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_hgeo($num, $genre){
        return $this->db->where($data = array('hgeo <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_eps($num, $genre){
        return $this->db->where($data = array('eps <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function moyenne_sup($num, $genre){
        return $this->db->where($data = array('moyenne >'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function moyenne_inf($num, $genre){
        return $this->db->where($data = array('moyenne <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function moyenne_entre($num1, $num2, $genre){
        return $this->db->where($data = array('moyenne >='=>$num1, 'moyenne <='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function obtenir_notes_limit_15($limit){
        $this->db->limit(15, $limit);
        return $this->db->get($this->table_matrice);
    }

    public function obtenir_classe(){
        return $this->db->query("SELECT DISTINCT classe_candidat FROM matrice_baca2");
        // return $this->db->distinct()->get($this->table_matrice);
    }

    public function zero_fill($count, $nom_candidat, $prenoms_candidat, $num_table_candidat, $matricule_candidat, $classe_candidat, $genre_candidat, $code_candidat){
        $this->db->set('id_matrice', $count);
        $this->db->set('id_candidat', $count);
        $this->db->set('frae', 0);
        $this->db->set('frao', 0);
        $this->db->set('math', 0);
        $this->db->set('philo', 0);
        $this->db->set('lv1e', 0);
        $this->db->set('lv1o', 0);
        $this->db->set('lv2e', 0);
        $this->db->set('lv2o', 0);
        $this->db->set('hgeo', 0);
        $this->db->set('eps', 0);
        $this->db->set('fac1', 0);
        $this->db->set('fac2', 0);
        $this->db->set('present', 'OUI');
        $this->db->set('total', 0);
        $this->db->set('moyenne', 0);
        $this->db->set('resultat', 'REFUSE');
        $this->db->set('nom_candidat', $nom_candidat);
        $this->db->set('prenoms_candidat', $prenoms_candidat);
        $this->db->set('num_table_candidat', $num_table_candidat);
        $this->db->set('matricule_candidat', $matricule_candidat);
        $this->db->set('classe_candidat', $classe_candidat);
        $this->db->set('genre_candidat', $genre_candidat);
        $this->db->set('code', $code_candidat);

        $this->db->insert($this->table_matrice);
    }

    public function supprimer_notes($id_candidat){
        $this->db->where('id_candidat', $id_candidat);
        $this->db->delete($this->table_matrice);
    }

   /* public function modifier_id_candidat($note){
        $this->db->set('id_candidat', $note->id_matrice);

        $this->db->where('id_matrice', $note->id_matrice);
        $this->db->update($this->table_matrice, $note);
    }*/

    public function ajouter_notes_zero($count, $nom_candidat, $prenoms_candidat, $num_table_candidat, $matricule_candidat, $classe_candidat, $genre_candidat, $code_candidat){
        $this->db->set('id_matrice', $id_candidat);
        $this->db->set('id_candidat', $id_candidat);
        $this->db->set('frae', 0);
        $this->db->set('frao', 0);
        $this->db->set('math', 0);
        $this->db->set('philo', 0);
        $this->db->set('lv1e', 0);
        $this->db->set('lv1o', 0);
        $this->db->set('lv2e', 0);
        $this->db->set('lv2_o', 0);
        $this->db->set('hgeo', 0);
        $this->db->set('eps', 0);
        $this->db->set('fac1', 0);
        $this->db->set('fac2', 0);
        $this->db->set('present', 'OUI');
        $this->db->set('total', 0);
        $this->db->set('moyenne', 0);
        $this->db->set('resultat', 'REFUSE');
        $this->db->set('nom_candidat', $nom_candidat);
        $this->db->set('prenoms_candidat', $prenoms_candidat);
        $this->db->set('num_table_candidat', $num_table_candidat);
        $this->db->set('matricule_candidat', $matricule_candidat);
        $this->db->set('classe_candidat', $classe_candidat);
        $this->db->set('genre_candidat', $genre_candidat);
        $this->db->set('code', $code_candidat);

        $this->db->insert($this->table_matrice);
    }

}
