<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerer candidat BAC D</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url().'/assets/css/bootstrap.min.css'; ?>">
</head>
<body>
    <!-- DEBUT MENU -->

    <!-- FIN MENU -->
    <div style="max-width: 1200px; margin: 0 auto; padding: 10px;">
        <div class="container">
            
            <div class="row" style="margin-top: 60px;">
                <?php
                    include("menu_principal.php");
                ?>
                <h1>Gérer les candidats BAC D</h1>
                 <div class="panel panel-primary">
                    <div class="panel-heading">RECHERCHE</div>
                    <div class="panel-body">
                        <form action="" method="post" class="form-inline">
                            <div class="form-group">
                                <input type="text" name="numero_table" id="" placeholder="NUMERO DE TABLE" class="form-control" value="" autocomplete="off">
                            </div>
                            <button class="btn btn-success" type="submit" name="rechercher"><span class="glyphicon glyphicon-search"></span></button>
                        </form>
                    </div>
                </div>
                <div class="panel panel-primary">
                    <div class="panel-heading">LISTE DES CANDIDATS</div>
                    <div class="panel-body">
                        <table class="table table-striped table-condensed table-hover">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>NOM ET PRENOMS</th>
                                    <th>MATRICULE</th>
                                    <th>NUMERO TABLE</th>
                                    <!--<th>DATE NAISSANCE</th> -->
                                    <!--<th>LIEU NAISSANCE</th>-->
                                    <th>CLASSE</th>
                                    <th>GENRE</th>
                                    <th>DISPENSE</th>
                                    <!--<th>CODE</th>-->
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($candidats as $candidat): $cpt++; ?>
                                    <tr>
                                        <td><?= '<strong>'.$cpt.'</strong>'; ?></td>

                                        <td><?=$candidat->nom." ".$candidat->prenoms; ?></td>
                                        <td><?=$candidat->matricule; ?></td>
                                        <td><?=$candidat->numero_table; ?></td>
                                        <!--<td><?= date('d/m/Y', strtotime($candidat->date_naissance)); ?></td>-->
                                        <!--<td><?=$candidat->lieu_naissance; ?></td>-->
                                        <td><?=$candidat->classe; ?></td>
                                        <td><?=$candidat->genre; ?></td>
                                        <td><?=$candidat->dispense_eps; ?></td>
                                        <!--<td><?=$candidat->code; ?></td>-->
                                        <td>
                                            <a href="<?=base_url().'bacd/candidat/modifier_candidat/'.$candidat->id_candidat; ?>" class="btn btn-success"><span class="glyphicon glyphicon-pencil"></span></a>
                                            <a onClick="return confirm('Etes vous sûr de vouloir supprimer le candidat <?= $candidat->nom.' '.$candidat->prenoms; ?> ?');" href="<?=base_url().'bacd/candidat/supprimer_candidat/'.$candidat->id_candidat; ?>" class="btn btn-danger"><span class="glyphicon glyphicon-trash"></span></a>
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