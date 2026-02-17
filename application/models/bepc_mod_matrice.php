<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class BEPC_MOD_Matrice extends CI_Model{
    
    private $table_matrice = 'matrice_bepc';
    private $table_coefficient = 'coef_matiere_bepc';
    
    public function __construct(){
        parent::__construct();
        $this->load->database();
    }

    public function obtenir_coefficient_matiere(){
        return $this->db->get($this->table_coefficient);
    }

    public function modifier_matrice($matrice = []){

        $this->db->where('id_candidat', $matrice['id_candidat']);
        $this->db->update($this->table_matrice, $matrice);

    }

    
    public function modifier_note($note){
        //$this->db->set('id_candidat', $note['id_candidat']);
        $this->db->set('cfra', $note['cfra']);
        $this->db->set('orth', $note['orth']);
        $this->db->set('math', $note['math']);
        $this->db->set('phch', $note['phch']);
        $this->db->set('svt', $note['svt']);
        $this->db->set('ange', $note['ange']);
        $this->db->set('ango', $note['ango']);
        $this->db->set('lv2', $note['lv2']);
        $this->db->set('hgeo', $note['hgeo']);
        $this->db->set('edhc', $note['edhc']);
        $this->db->set('eps', $note['eps']);
        $this->db->set('present', $note['present']);
        $this->db->set('total', $note['total']);
        $this->db->set('moyenne', $note['moyenne']);
        $this->db->set('resultat', $note['resultat']);
        $this->db->set('mention', $note['mention']);

        $this->db->where('id_candidat', $note['id_candidat']);
        $this->db->update($this->table_matrice, $note);

        /*$cfra = $note['cfra'];
        $orth = $note['orth'];
        $math = $note['math'];
        $phch = $note['phch'];
        $svt = $note['svt'];
        $ange = $note['ange'];
        $ango = $note['ango'];
        $lv2 = $note['lv2'];
        $hgeo = $note['hgeo'];
        $edhc = $note['edhc'];
        $eps = $note['eps'];
        $present = $note['present'];
        $total = $note['total'];
        $moyenne = $note['moyenne'];
        $resultat = $note['resultat'];
        $mention = $note['mention'];
        $id = $note['id_candidat'];

        $this->db->query("update matrice_bepc
                          set cfra = $cfra,
                              orth = $orth,
                              math = $math,
                              phch = $phch,
                              svt = $svt,
                              ange = $ange,
                              ango = $ango,
                              lv2 = $lv2,
                              hgeo = $hgeo,
                              edhc = $edhc,
                              eps = $eps,
                              present = '$present',
                              total = $total,
                              moyenne = $moyenne,
                              resultat = '$resultat',
                              mention = '$mention'
                          where id_candidat = $id; ");*/
    }

    public function modifier_coeff_bepc($coefficients){
        $this->db->set('coef_cf', $coefficients['cfra']);
        $this->db->set('coef_orth', $coefficients['orth']);
        $this->db->set('coef_math', $coefficients['math']);
        $this->db->set('coef_pc', $coefficients['phch']);
        $this->db->set('coef_svt', $coefficients['svt']);
        $this->db->set('coef_ange', $coefficients['ange']);
        $this->db->set('coef_ango', $coefficients['ango']);
        $this->db->set('coef_lv2', $coefficients['lv2']);
        $this->db->set('coef_hg', $coefficients['hgeo']);
        $this->db->set('coef_edhc', $coefficients['edhc']);
        $this->db->set('coef_eps', $coefficients['eps']);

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

    public function note_superieur_x_cfra($num, $genre){
        return $this->db->where($data = array('cfra >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_orth($num, $genre){
        return $this->db->where($data = array('orth >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_math($num, $genre){
        return $this->db->where($data = array('math >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_phch($num, $genre){
        return $this->db->where($data = array('phch >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_svt($num, $genre){
        return $this->db->where($data = array('svt >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_ange($num, $genre){
        return $this->db->where($data = array('ange >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_ango($num, $genre){
        return $this->db->where($data = array('ango >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_lv2($num, $genre){
        return $this->db->where($data = array('lv2 >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_hgeo($num, $genre){
        return $this->db->where($data = array('hgeo >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_edhc($num, $genre){
        return $this->db->where($data = array('edhc >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_superieur_x_eps($num, $genre){
        return $this->db->where($data = array('eps >='=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_cfra($num1, $num2, $genre){
        return $this->db->where($data = array('cfra <='=>$num1, 'cfra >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_orth($num1, $num2, $genre){
        return $this->db->where($data = array('orth <='=>$num1, 'orth >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_math($num1, $num2, $genre){
        return $this->db->where($data = array('math <='=>$num1, 'math >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_phch($num1, $num2, $genre){
        return $this->db->where($data = array('phch <='=>$num1, 'phch >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_svt($num1, $num2, $genre){
        return $this->db->where($data = array('svt <='=>$num1, 'svt >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_ange($num1, $num2, $genre){
        return $this->db->where($data = array('ange <='=>$num1, 'ange >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_ango($num1, $num2, $genre){
        return $this->db->where($data = array('ango <='=>$num1, 'ango >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_lv2($num1, $num2, $genre){
        return $this->db->where($data = array('lv2 <='=>$num1, 'lv2 >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_hgeo($num1, $num2, $genre){
        return $this->db->where($data = array('hgeo <='=>$num1, 'hgeo >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_edhc($num1, $num2, $genre){
        return $this->db->where($data = array('edhc <='=>$num1, 'edhc >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_entre_eps($num1, $num2, $genre){
        return $this->db->where($data = array('eps <='=>$num1, 'eps >='=>$num2, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_cfra($num, $genre){
        return $this->db->where($data = array('cfra <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_orth($num, $genre){
        return $this->db->where($data = array('orth <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_math($num, $genre){
        return $this->db->where($data = array('math <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_phch($num, $genre){
        return $this->db->where($data = array('phch <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_svt($num, $genre){
        return $this->db->where($data = array('svt <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_ange($num, $genre){
        return $this->db->where($data = array('ange <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_ango($num, $genre){
        return $this->db->where($data = array('ango <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_lv2($num, $genre){
        return $this->db->where($data = array('lv2 <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_hgeo($num, $genre){
        return $this->db->where($data = array('hgeo <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
    }

    public function note_inferieur_edhc($num, $genre){
        return $this->db->where($data = array('edhc <'=>$num, 'genre_candidat'=>$genre))->get($this->table_matrice);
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

    public function obtenir_notes_classe_limit_15($limit, $classe){
        $this->db->limit(15, $limit);
        $this->db->where('classe_candidat', $classe);
        return $this->db->get($this->table_matrice);
    }

    public function obtenir_notes_classe($classe){
        return $this->db->where('classe_candidat', $classe)->get($this->table_matrice);
    }

    public function obtenir_classe(){
        return $this->db->query("SELECT DISTINCT classe_candidat FROM matrice_bepc");
        // return $this->db->distinct()->get($this->table_matrice);
    }

    public function zero_fill($count, $nom_candidat, $prenoms_candidat, $num_table_candidat, $matricule_candidat, $classe_candidat, $genre_candidat, $code_candidat){
        $this->db->set('id_matrice', $count);
        $this->db->set('id_candidat', $count);
        $this->db->set('cfra', 0);
        $this->db->set('orth', 0);
        $this->db->set('math', 0);
        $this->db->set('phch', 0);
        $this->db->set('svt', 0);
        $this->db->set('ange', 0);
        $this->db->set('ango', 0);
        $this->db->set('lv2', 0);
        $this->db->set('hgeo', 0);
        $this->db->set('edhc', 0);
        $this->db->set('eps', 0);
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

    public function ajouter_notes_zero($id_candidat, $nom_candidat, $prenoms_candidat,$num_table_candidat, $matricule_candidat, $classe_candidat, $genre_candidat, $code_candidat){
        $this->db->set('id_matrice', $id_candidat);
        $this->db->set('id_candidat', $id_candidat);
        $this->db->set('cfra', 0);
        $this->db->set('orth', 0);
        $this->db->set('math', 0);
        $this->db->set('phch', 0);
        $this->db->set('svt', 0);
        $this->db->set('ange', 0);
        $this->db->set('ango', 0);
        $this->db->set('lv2', 0);
        $this->db->set('hgeo', 0);
        $this->db->set('edhc', 0);
        $this->db->set('eps', 0);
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
