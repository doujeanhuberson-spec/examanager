<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerer candidat BEPC</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url().'/assets/css/bootstrap.min.css'; ?>">
</head>
<body>
    <!-- DEBUT MENU -->
    <?php $this->load->view('include/view_menu') ?>
    <!-- FIN MENU -->
    <div style="max-width: 1200px; margin: 0 auto; padding: 10px;">
        <div class="container">
            
            <div class="row" style="margin-top: 60px;">
                <?php
                    include("menu_principal.php");
                ?>
                <h1>Gerer les notes BEPC</h1>
                 
                <div class="panel panel-primary">
                    <div class="panel-heading">NOTES DES CANDIDATS</div>
                    <div class="panel-body">
                        <table class="table table-striped table-condensed table-hover">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>CFRA</th>
                                    <th>ORTH</th>
                                    <th>MATH</th>
                                    <th>PHCH</th>
                                    <th>SVT</th>
                                    <th>ANGE</th>
                                    <th>ANGO</th>
                                    <th>LV2</th>
                                    <th>HGEO</th>
                                    <th>EDHC</th>
                                    <th>EPS</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($notess as $note): $cpt++; ?>
                                    <tr>
                                        <td><?= '<strong>'.$cpt.'</strong>'; ?></td>
                                        <td><?=$note->cfra; ?></td>
                                        <td><?=$note->orth; ?></td>
                                        <td><?=$note->math; ?></td>
                                        <td><?=$note->phch; ?></td>
                                        <td><?=$note->svt; ?></td>
                                        <td><?=$note->ange; ?></td>
                                        <td><?=$note->ango; ?></td>
                                        <td><?=$note->lv2; ?></td>
                                        <td><?=$note->hgeo; ?></td>
                                        <td><?=$note->edhc; ?></td>
                                        <td><?=$note->eps; ?></td>
                                        <td>
                                            <a href="<?=base_url().'bepc/matrice/modifier_note/'.$candidat->id_candidat; ?>" class="btn btn-success"><span class="glyphicon glyphicon-pencil"></span></a>
                                            
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="<?= base_url().'assets/js/jquery-3.7.1.min.js'; ?>"></script>  
    <script src="<?= base_url().'assets/js/bootstrap.min.js'; ?>"></script>
</body>
</html>