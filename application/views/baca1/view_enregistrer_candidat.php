<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Enregistrer candidat BAC A1</title>
        <link rel="stylesheet" href="<?= base_url().'assets/css/bootstrap.min.css'; ?>">
    </head>
    <body>
        <!-- DEBUT MENU -->
        
        <!-- FIN MENU -->
        <div style="max-width: 1200px; margin: 0 auto; padding: 10px;">
            <div class="container"> 
                <div class="row" style="margin-top: 60px;"> 
                    <h1>Ajouter un candidat BAC A1</h1>
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            IMPORTER LE FICHIER CANDIDAT 
                        </div>
                        <div class="panel-body" style="background-color: beige;">
                            <form action="<?= base_url().'baca1/candidat/enregistrer_candidat_csv'; ?>" method="post" class="form-inline" enctype="multipart/form-data">
                                <div class="form-group">
                                    <!-- <input type="text" name="prefix" id="" class="form-control" placeholder="PREFIX NUMERO TABLE"> -->
                                    <input type="file" name="file" class="form-control">
                                </div>
                                <button class="btn btn-success" type="submit" name="enregistrer_csv"><span class="glyphicon glyphicon-upload"></span> Importer les candidats</button>
                                <!--<a href="info_candidat_bepc.csv" class="btn btn-success"><span class="glyphicon glyphicon-download"></span> Télécharger le modèle</a>-->
                            </form>
                        </div>
                    </div>
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            SAISIR LES INFORMATIONS SUR LE CANDIDAT   
                        </div>
                        <div class="panel-body" style="background-color: beige;">
                            <?php echo form_open('baca1/candidat/enregistrement_candidat_form'); ?>
                                <!--<form action="" method="post" class="form-horizontal col-lg-6">-->
                                <div class="row">
                                    <div class="container col-lg-4">
                                        
                                    
                                    
                                        
                                        <input type="text" class="form-control" id="nom" name="nom" placeholder="NOM" autocompleted="off" required autofocus autocomplete="off" accesskey="1">
                                    
                                    
                                        
                                        <input style="margin-top: 10px;" type="text" class="form-control" id="prenoms" name="prenoms" placeholder="PRENOMS" required  autocomplete="off" accesskey="2">
                                    
                                    
                                        
                                        <input style="margin-top: 10px;" type="text" class="form-control" id="matricule" name="matricule" placeholder="MATRICULE" required  autocomplete="off" accesskey="3">
                                    
                                    
                                        
                                        <input style="margin-top: 10px;" type="text" class="form-control" id="numero_table" name="numero_table" placeholder="NUMERO DE TABLE" required autofocus autocomplete="off" accesskey="4">
                                        
                                        <input type="date" style="margin-top: 10px;" class="form-control" id="date_naissance" name="date_naissance" placeholder="DATE DE NAISSANCE" required autofocus autocomplete="off" accesskey="5">
                                        <!--<input style="margin-top: 10px;" class="btn btn-success form-control" type="reset" value="Effacer">-->

                                        <input type="text" style="margin-top: 10px;" class="form-control" id="lieu_naissance" name="lieu_naissance" required  placeholder="LIEU DE NAISSANCE" autocomplete="off" accesskey="6">

                                    
                                    </div>
                                    <div class="container col-lg-4">
                                    
                                        

                                    
                                    
                                        
                                        <select  class="form-control" id="genre" name="genre" required  autocomplete="off" accesskey="7">
                                            <option value="m">MASCULIN</option>
                                            <option value="f">FEMININ</option>
                                        </select>
                                        
                                        <input style="margin-top: 10px;" type="text" class="form-control" id="classe" name="classe" placeholder="CLASSE" required autocomplete="off" accesskey="8">
                                    
                                         <select style="margin-top: 10px;" type="text" class="form-control" id="lv1" name="lv1"  required autocomplete="off" accesskey="9">
                                            <option value="all">ALLEMAND</option>
                                            <option valuue="esp" selected>ESPAGNOL</option>
                                            <option valuue="ang" selected>ANGLAIS</option>
                                        </select>
                                        
                                        <select style="margin-top: 10px;" type="text" class="form-control" id="lv2" name="lv2"  required autocomplete="off" accesskey="10">
                                            <option value="all">ALLEMAND</option>
                                            <option valuue="esp" selected>ESPAGNOL</option>
                                            <option valuue="ang" selected>ANGLAIS</option>
                                        </select>
                                        <select style="margin-top: 10px;" class="form-control" id="dispense" name="dispense" required autocomplete="off" accesskey="11">
                                            
                                            <option value="n" selected>NON DISPENSE</option>
                                            <option value="o">DISPENSE</option>
                                        </select>
                                        <select style="margin-top: 10px;" class="form-control" id="code" name="code" required autocomplete="off" accesskey="11">

                                            <option value="033281" selected>033281</option>
                                            <option value="000659">000659</option>
                                            <option value="071079">071079</option>
                                            <option value="000659">039513</option>
                                        </select>
                                        <!--<button class="btn btn-success form-control" style="margin-top: 10px;" type="submit" name="enregistrer_csv"><span class="glyphicon glyphicon-save"></span> Enregistrer</button>-->
                                        <button class="btn btn-success form-control" style="margin-top: 10px;" type="submit" name="enregistrer_csv"><span class="glyphicon glyphicon-save"></span> Enregistrer</button>
                                    </div>
                                </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <script src="<?= base_url().'assets/js/jquery-3.7.1.min.js'; ?>"></script>  
        <script src="<?= base_url().'assets/js/bootstrap.min.js'; ?>"></script>  
    </body>
</html>