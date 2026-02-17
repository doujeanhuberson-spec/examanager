<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres</title>
    <link rel="stylesheet" href="<?= base_url().'assets/css/bootstrap.min.css'; ?>">
</head>
<body>
    <!-- DEBUT MENU -->
    <?php //$this->load->view('include/view_menu') ?>
    <!-- FIN MENU -->
    <div style="max-width: 1200px; margin: 0 auto; padding: 10px;">
        <div class="container">
            <div class="row" style="margin-top: 60px;">
                <h1>Paramètres</h1>

                <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h1 class="panel-title">CENTRE DE COMPOSITION</h1>
                            </div>
                            <div class="panel-body" style="background-color: beige;">
                                <div class="container col-lg-6">
                                    <form action="<?= base_url().'parametre/enregistrer_info'; ?>" method="post" class="">
                                        <div class="form-group">
                                            <label class="" for="nom">Nom</label>
                                            <input class="form-control" type="text" name="nom" value="<?= $parametre->nom_centre; ?>" autocomplete="off">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="localite">Localité</label>
                                            <input class="form-control" type="text" name="localite"  value="<?= $parametre->localite; ?>" autocomplete="off">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="dren">DREN</label>
                                            <input class="form-control" type="text" name="dren"  value="<?= $parametre->dren; ?>" autocomplete="off">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="date">Date de délibération</label>
                                            <input class="form-control" type="date" name="date"  value="<?= $parametre->date_deliberation; ?>" autocomplete="off">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="lieu">Lieu de délibération</label>
                                            <input class="form-control" type="text" name="lieu"  value="<?= $parametre->lieu_deliberation; ?>" autocomplete="off">
                                        </div>

                                        <button class="btn btn-success" type="submit" name="enregistrer_info"><span class="glyphicon glyphicon-upload"></span> Enregistrer</button>

                                    </form>
                                </div>
                            </div>
                        </div>



                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h1 class="panel-title">COEFFICIENTS DES MATIERES BEPC</h1>
                    </div>
                    <div class="panel-body" style="background-color: beige;">
                        <div class="container col-lg-6">
                            <form action="<?= base_url().'parametre/enregistrer_coeff_bepc'; ?>" method="post" class="">
                                <div class="form-group">
                                    <label class="" for="cfra">Composition française</label>
                                    <input class="form-control" type="number" name="cfra" value="<?= $coefficients_bepc->coef_cf; ?>" dir="rtl">
                                </div>
                                <div class="form-group">
                                    <label class="" for="orth">Otrhogrape</label>
                                    <input class="form-control" type="number" name="orth" value="<?= $coefficients_bepc->coef_orth; ?>" dir="rtl">
                                </div>
                                <div class="form-group">
                                    <label class="" for="math">Mathématique</label>
                                    <input class="form-control" type="number" name="math" value="<?= $coefficients_bepc->coef_math; ?>" dir="rtl">
                                </div>
                                <div class="form-group">
                                    <label class="" for="phch">Physique-Chimie</label>
                                    <input class="form-control" type="number" name="phch" value="<?= $coefficients_bepc->coef_pc; ?>" dir="rtl">
                                </div>
                                <div class="form-group">
                                    <label class="" for="svt">Sciences de la Vie et de la Terre</label>
                                    <input class="form-control" type="number" name="svt" value="<?= $coefficients_bepc->coef_svt; ?>" dir="rtl">
                                </div>
                                <div class="form-group">
                                    <label class="" for="ange">Anglais écrit</label>
                                    <input class="form-control" type="number" name="ange" value="<?= $coefficients_bepc->coef_ange; ?>" dir="rtl">
                                </div>
                                <div class="form-group">
                                    <label class="" for="ango">Anglais oral</label>
                                    <input class="form-control" type="number" name="ango" value="<?= $coefficients_bepc->coef_ango; ?>" dir="rtl">
                                </div>
                                <div class="form-group">
                                    <label class="" for="lv2">LV2</label>
                                    <input class="form-control" type="number" name="lv2" value="<?= $coefficients_bepc->coef_lv2; ?>" dir="rtl">
                                </div>
                                <div class="form-group">
                                    <label class="" for="hgeo">Histoire-Géographie</label>
                                    <input class="form-control" type="number" name="hgeo" value="<?= $coefficients_bepc->coef_hg; ?>" dir="rtl">
                                </div>
                                <div class="form-group">
                                    <label class="" for="edhc">EDHC</label>
                                    <input class="form-control" type="number" name="edhc" value="<?= $coefficients_bepc->coef_edhc; ?>" dir="rtl">
                                </div>
                                <div class="form-group">
                                    <label class="" for="eps">Epreuves Physiques et Sportives</label>
                                    <input class="form-control" type="number" name="eps" value="<?= $coefficients_bepc->coef_eps; ?>" dir="rtl">
                                </div>

                                <button class="btn btn-success" type="submit" name="enregistrer_coeff_bepc"><span class="glyphicon glyphicon-upload"></span> Enregistrer</button>

                            </form>
                        </div>

                    </div>
                </div>






                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h1 class="panel-title">COEFFICIENTS MATIERES BAC A1</h1>
                            </div>
                            <div class="panel-body" style="background-color: beige;">
                                <div class="container col-lg-6">
                                    <form action="<?= base_url().'parametre/enregistrer_coeff_baca1'; ?>" method="post" class="">
                                        <div class="form-group">
                                            <label class="" for="philo">Philosophie</label>
                                            <input class="form-control" type="number" name="philo" value="<?= $coefficients_baca1->coef_philo; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="fra_e">Français écrit</label>
                                            <input class="form-control" type="number" name="frae" value="<?= $coefficients_baca1->coef_fe; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="fra_o">Français oral</label>
                                            <input class="form-control" type="number" name="frao" value="<?= $coefficients_baca1->coef_fo; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="lv1_e">LV1 écrit</label>
                                            <input class="form-control" type="number" name="lv1" value="<?= $coefficients_baca1->coef_lv1; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="lv2_o">LV2 oral</label>
                                            <input class="form-control" type="number" name="lv2" value="<?= $coefficients_baca1->coef_lv2; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="math">Mathématiques</label>
                                            <input class="form-control" type="number" name="math" value="<?= $coefficients_baca1->coef_math; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="hg">Histoire-Géographie</label>
                                            <input class="form-control" type="number" name="hgeo" value="<?= $coefficients_baca1->coef_hg; ?>" dir="rtl">
                                        </div>

                                        <button class="btn btn-success" type="submit" name="enregistrer_coeff_baca1"><span class="glyphicon glyphicon-upload"></span> Enregistrer</button>
                                    </form>
                                </div>

                            </div>
                        </div>


                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h1 class="panel-title">COEFFICIENTS DES MATIERES BAC A2</h1>
                            </div>
                            <div class="panel-body" style="background-color: beige;">
                                <div class="container col-lg-6">
                                    <form action="<?= base_url().'parametre/enregistrer_coeff_baca2'; ?>" method="post" class="">
                                        <div class="form-group">
                                            <label class="" for="philo">Philosophie</label>
                                            <input class="form-control" type="number" name="philo" value="<?= $coefficients_baca2->coef_philo; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="fra_e">Français écrit</label>
                                            <input class="form-control" type="number" name="frae" value="<?= $coefficients_baca2->coef_fe; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="fra_o">Français oral</label>
                                            <input class="form-control" type="number" name="frao" value="<?= $coefficients_baca2->coef_fo; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="lv1_e">LV1 écrit</label>
                                            <input class="form-control" type="number" name="lv1e" value="<?= $coefficients_baca2->coef_lv1e; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="lv1_o">LV1 oral</label>
                                            <input class="form-control" type="number" name="lv1o" value="<?= $coefficients_baca2->coef_lv1o; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="lv2_e">LV2 écrit</label>
                                            <input class="form-control" type="number" name="lv2e" value="<?= $coefficients_baca2->coef_lv2e; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="lv2_o">LV2 oral</label>
                                            <input class="form-control" type="number" name="lv2o" value="<?= $coefficients_baca2->coef_lv2o; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="math">Mathématiques</label>
                                            <input class="form-control" type="number" name="math" value="<?= $coefficients_baca2->coef_math; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="hgeo">Histoire-Géographie</label>
                                            <input class="form-control" type="number" name="hgeo" value="<?= $coefficients_baca2->coef_hg; ?>" dir="rtl">
                                        </div>

                                        <button class="btn btn-success" type="submit" name="enregistrer_coeff_baca2"><span class="glyphicon glyphicon-upload"></span> Enregistrer</button>
                                    </form>
                                </div>

                            </div>

                        </div>
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h1 class="panel-title">COEFFICIENTS DES MATIERES BAC C</h1>
                            </div>
                            <div class="panel-body" style="background-color: beige;">
                                <div class="container col-lg-6">
                                    <form action="<?= base_url().'parametre/enregistrer_coeff_bacc'; ?>" method="post" class="">
                                        <div class="form-group">
                                            <label class="" for="math">Mathématique</label>
                                            <input class="form-control" type="number" name="math" value="<?= $coefficients_bacc->coef_math; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="phch">Physique-Chimie</label>
                                            <input class="form-control" type="number" name="phch" value="<?= $coefficients_bacc->coef_pc; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="svt">Sciences de la Vie et de la Terre</label>
                                            <input class="form-control" type="number" name="svt" value="<?= $coefficients_bacc->coef_svt; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="fra_e">Français écrit</label>
                                            <input class="form-control" type="number" name="frae" value="<?= $coefficients_bacc->coef_fe; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="fra_o">Français oral</label>
                                            <input class="form-control" type="number" name="frao" value="<?= $coefficients_bacc->coef_fo; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="ango">Anglais oral</label>
                                            <input class="form-control" type="number" name="ango" value="<?= $coefficients_bacc->coef_ango; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="philo">Philosophie</label>
                                            <input class="form-control" type="number" name="philo" value="<?= $coefficients_bacc->coef_philo; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="hgeo">Histoire-Géographie</label>
                                            <input class="form-control" type="number" name="hgeo" value="<?= $coefficients_bacc->coef_hg; ?>" dir="rtl">
                                        </div>


                                        <button class="btn btn-success" type="submit" name="enregistrer_coeff_bacc"><span class="glyphicon glyphicon-upload"></span> Enregistrer</button>
                                    </form>
                                </div>

                            </div>
                        </div>


                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h1 class="panel-title">COEFFICIENTS DES MATIERES BAC D</h1>
                            </div>
                            <div class="panel-body" style="background-color: beige;">
                                <div class="container col-lg-6">
                                    <form action="<?= base_url().'parametre/enregistrer_coeff_bacd'; ?>" method="post" class="">
                                        <div class="form-group">
                                            <label class="" for="math">Mathématique</label>
                                            <input class="form-control" type="number" name="math" value="<?= $coefficients_bacd->coef_math; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="phch">Physique-Chimie</label>
                                            <input class="form-control" type="number" name="phch" value="<?= $coefficients_bacd->coef_pc; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="svt">Sciences de la Vie et de la Terre</label>
                                            <input class="form-control" type="number" name="svt" value="<?= $coefficients_bacd->coef_svt; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="fra_e">Français écrit</label>
                                            <input class="form-control" type="number" name="frae" value="<?= $coefficients_bacd->coef_fe; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="fra_o">Français oral</label>
                                            <input class="form-control" type="number" name="frao" value="<?= $coefficients_bacd->coef_fo; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="ango">Anglais oral</label>
                                            <input class="form-control" type="number" name="ango" value="<?= $coefficients_bacd->coef_ango; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="philo">Philosophie</label>
                                            <input class="form-control" type="number" name="philo" value="<?= $coefficients_bacd->coef_philo; ?>" dir="rtl">
                                        </div>
                                        <div class="form-group">
                                            <label class="" for="hgeo">Histoire-Géographie</label>
                                            <input class="form-control" type="number" name="hgeo" value="<?= $coefficients_bacd->coef_hg; ?>" dir="rtl">
                                        </div>

                                        <button class="btn btn-success" type="submit" name="enregistrer_coeff_bacd"><span class="glyphicon glyphicon-upload"></span> Enregistrer</button>
                                    </form>
                                </div>

                            </div>
                        </div>





            </div>
        </div>


    </div>
    <script src="<?= base_url().'assets/js/jquery-3.7.1.min.js'; ?>"></script>
    <script src="<?= base_url().'assets/js/bootstrap.min.js'; ?>"></script>
</body>
</html>