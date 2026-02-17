<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easy Exam</title>
    <link rel="stylesheet" href="<?= base_url().'assets/css/bootstrap.min.css'; ?>">
    <style>
        td {
            border: 1px dotted;
            padding: 5px;
            text-align: center;
            width: 40px;
        }

        table {
            margin: 5px 0;
            /* width: 700px; */
        }
    </style>
</head>
<body>
    <!-- DEBUT MENU -->
    <?php $this->load->view('include/view_menu') ?>
    <!-- FIN MENU -->
    <div style="max-width: 1200px; margin: 0 auto; padding: 10px;">
        <div class="container" id="infos">
            <div class="row" style="margin-top: 60px;">
                <h1>Accueil</h1>
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h1 class="panel-title">BEPC</h1>
                    </div>
                    <div class="panel-body" style="background-color: beige;">
                        <div class="row">
                            <div class="col-lg-6">
                                <p>INSCRITS : &nbsp;&nbsp; <span class="badge"><?= $fille_inscrit_bepc + $garcon_inscrit_bepc; ?></span></p>
                                <p>PRESENTS : <span class="badge"><?= $fille_present_bepc + $garcon_present_bepc; ?></span></p>
                                <p>ABSCENTS : <span class="badge"><?= $fille_abscent_bepc + $garcon_abscent_bepc; ?></span></p>
                             </div>
                            <div class="col-lg-6">

                                <p>ADMIS : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span class="badge"><?= $fille_admis_bepc + $garcon_admis_bepc; ?></span>   <span class="badge"><?php if ($fille_admis_bepc == 0 ){ echo '0%';}else{ echo floor((($fille_admis_bepc + $garcon_admis_bepc)/($fille_present_bepc + $garcon_present_bepc))*100).'%';}  ?></span></p>
                                <p>ADMISSIBLES : <span class="badge"><?= $fille_admissible_bepc + $garcon_admissible_bepc; ?></span>   <span class="badge"><?php if ($fille_admissible_bepc == 0 ){ echo '0%';}else{ echo floor((($fille_admissible_bepc + $garcon_admissible_bepc)/($fille_present_bepc + $garcon_present_bepc))*100).'%';}  ?></span></p>
                                <p>REFUSES : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span class="badge"><?= $fille_refuse_bepc + $garcon_refuse_bepc; ?></span>   <span class="badge"><?php if ($fille_refuse_bepc == 0 ){ echo '0%';}else{ echo floor((($fille_refuse_bepc + $garcon_refuse_bepc)/($fille_present_bepc + $garcon_present_bepc))*100).'%';}  ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h1 class="panel-title">BAC A1</h1>
                    </div>
                    <div class="panel-body" style="background-color: beige;">
                        <div class="row" id="baca1">
                            <div class="col-lg-6">
                                <p>INSCRITS : &nbsp;&nbsp; <span class="badge"><?= $fille_inscrit_baca1 + $garcon_inscrit_baca1; ?></span></p>
                                <p>PRESENTS : <span class="badge"><?= $fille_present_baca1 + $garcon_present_baca1; ?></span></p>
                                <p>ABSCENTS : <span class="badge"><?= $fille_abscent_baca1 + $garcon_abscent_baca1; ?></span></p>
                             </div>
                            <div class="col-lg-6">

                                <p>ADMIS : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span class="badge"><?= $fille_admis_baca1 + $garcon_admis_baca1; ?></span>   <span class="badge"><?php if ($fille_admis_baca1 == 0 ){ echo '0%';}else{ echo floor((($fille_admis_baca1 + $garcon_admis_baca1)/($fille_present_baca1 + $garcon_present_baca1))*100).'%';}  ?></span></p>
                                <p>ADMISSIBLES : <span class="badge"><?= $fille_admissible_baca1 + $garcon_admissible_baca1; ?></span>   <span class="badge"><?php if ($fille_admissible_baca1 == 0 ){ echo '0%';}else{ echo floor((($fille_admissible_baca1 + $garcon_admissible_baca1)/($fille_present_baca1 + $garcon_present_baca1))*100).'%';}  ?></span></p>
                                <p>REFUSES : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span class="badge"><?= $fille_refuse_baca1 + $garcon_refuse_baca1; ?></span>   <span class="badge"><?php if ($fille_refuse_baca1 == 0 ){ echo '0%';}else{ echo floor((($fille_refuse_baca1 + $garcon_refuse_baca1)/($fille_present_baca1 + $garcon_present_baca1))*100).'%';}  ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h1 class="panel-title">BAC A2</h1>
                    </div>
                    <div class="panel-body" style="background-color: beige;">
                        <div class="row">
                            <div class="col-lg-6">
                                <p>INSCRITS : &nbsp;&nbsp; <span class="badge"><?= $fille_inscrit_baca2 + $garcon_inscrit_baca2; ?></span></p>
                                <p>PRESENTS : <span class="badge"><?= $fille_present_baca2 + $garcon_present_baca2; ?></span></p>
                                <p>ABSCENTS : <span class="badge"><?= $fille_abscent_baca2 + $garcon_abscent_baca2; ?></span></p>
                             </div>
                            <div class="col-lg-6">

                                <p>ADMIS : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span class="badge"><?= $fille_admis_baca2 + $garcon_admis_baca2; ?></span>   <span class="badge"><?php if ($fille_admis_baca2 == 0 ){ echo '0%';}else{ echo floor((($fille_admis_baca2 + $garcon_admis_baca2)/($fille_present_baca2 + $garcon_present_baca2))*100).'%';}  ?></span></p>
                                <p>ADMISSIBLES : <span class="badge"><?= $fille_admissible_baca2 + $garcon_admissible_baca2; ?></span>   <span class="badge"><?php if ($fille_admissible_baca2 == 0 ){ echo '0%';}else{ echo floor((($fille_admissible_baca2 + $garcon_admissible_baca2)/($fille_present_baca2 + $garcon_present_baca2))*100).'%';}  ?></span></p>
                                <p>REFUSES : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span class="badge"><?= $fille_refuse_baca2 + $garcon_refuse_baca2; ?></span>   <span class="badge"><?php if ($fille_refuse_baca2 == 0 ){ echo '0%';}else{ echo floor((($fille_refuse_baca2 + $garcon_refuse_baca2)/($fille_present_baca2 + $garcon_present_baca2))*100).'%';}  ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h1 class="panel-title">BAC C</h1>
                    </div>
                    <div class="panel-body" style="background-color: beige;">
                        <div class="row">
                            <div class="col-lg-6">
                                <p>INSCRITS : &nbsp;&nbsp; <span class="badge"><?= $fille_inscrit_bacc + $garcon_inscrit_bacc; ?></span></p>
                                <p>PRESENTS : <span class="badge"><?= $fille_present_bacc + $garcon_present_bacc; ?></span></p>
                                <p>ABSCENTS : <span class="badge"><?= $fille_abscent_bacc + $garcon_abscent_bacc; ?></span></p>
                             </div>
                            <div class="col-lg-6">

                                <p>ADMIS : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span class="badge"><?= $fille_admis_bacc + $garcon_admis_bacc; ?></span>   <span class="badge"><?php if ($fille_admis_bacc == 0 ){ echo '0%';}else{ echo floor((($fille_admis_bacc + $garcon_admis_bacc)/($fille_present_bacc + $garcon_present_bacc))*100).'%';}  ?></span></p>
                                <p>ADMISSIBLES : <span class="badge"><?= $fille_admissible_bacc + $garcon_admissible_bacc; ?></span>   <span class="badge"><?php if ($fille_admissible_bacc == 0 ){ echo '0%';}else{ echo floor((($fille_admissible_bacc + $garcon_admissible_bacc)/($fille_present_bacc + $garcon_present_bacc))*100).'%';}  ?></span></p>
                                <p>REFUSES : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span class="badge"><?= $fille_refuse_bacc + $garcon_refuse_bacc; ?></span>   <span class="badge"><?php if ($fille_refuse_bacc == 0 ){ echo '0%';}else{ echo floor((($fille_refuse_bacc + $garcon_refuse_bacc)/($fille_present_bacc + $garcon_present_bacc))*100).'%';}  ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h1 class="panel-title">BAC D</h1>
                    </div>
                    <div class="panel-body" style="background-color: beige;">
                        <div class="row">
                            <div class="col-lg-6">
                                <p>INSCRITS : &nbsp;&nbsp; <span class="badge"><?= $fille_inscrit_bacd + $garcon_inscrit_bacd; ?></span></p>
                                <p>PRESENTS : <span class="badge"><?= $fille_present_bacd + $garcon_present_bacd; ?></span></p>
                                <p>ABSCENTS : <span class="badge"><?= $fille_abscent_bacd + $garcon_abscent_bacd; ?></span></p>
                             </div>
                            <div class="col-lg-6">

                                <p>ADMIS : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span class="badge"><?= $fille_admis_bacd + $garcon_admis_bacd; ?></span>   <span class="badge"><?php if ($fille_admis_bacd == 0 ){ echo '0%';}else{ echo floor((($fille_admis_bacd + $garcon_admis_bacd)/($fille_present_bacd + $garcon_present_bacd))*100).'%';}  ?></span></p>
                                <p>ADMISSIBLES : <span class="badge"><?= $fille_admissible_bacd + $garcon_admissible_bacd; ?></span>   <span class="badge"><?php if ($fille_admissible_bacd == 0 ){ echo '0%';}else{ echo floor((($fille_admissible_bacd + $garcon_admissible_bacd)/($fille_present_bacd + $garcon_present_bacd))*100).'%';}  ?></span></p>
                                <p>REFUSES : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span class="badge"><?= $fille_refuse_bacd + $garcon_refuse_bacd; ?></span>   <span class="badge"><?php if ($fille_refuse_bacd == 0 ){ echo '0%';}else{ echo floor((($fille_refuse_bacd + $garcon_refuse_bacd)/($fille_present_bacd + $garcon_present_bacd))*100).'%';}  ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>       
        </div>
    </div>
    <script src="<?= base_url().'assets/js/jquery-3.7.1.min.js'; ?>"></script>  
    <script src="<?= base_url().'assets/js/bootstrap.min.js'; ?>"></script> 
    <!-- <script>
        setInterval('infos()', 500);
        function infos() {
            $('infos').load('<?= base_url().'accueil.php'; ?>')
        }
    </script> -->
</body>
</html>