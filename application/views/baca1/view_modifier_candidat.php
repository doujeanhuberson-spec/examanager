<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Modifier candidat BAC A1</title>
        <link rel="stylesheet" href="<?= base_url().'assets/css/bootstrap.min.css'; ?>">
    </head>
    <body>
        <!-- DEBUT MENU -->

        <!-- FIN MENU -->
        <div style="max-width: 1200px; margin: 0 auto; padding: 10px;">
            <div class="container"> 
                <div class="row" style="margin-top: 60px;"> 
                    <h1>Modifier un candidat BAC A1</h1>
                    
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            MODIFIER LES INFORMATIONS SUR LE CANDIDAT   
                        </div>
                        <div class="panel-body" style="background-color: beige;">
                            
                                <form action="" method="post">
                                <div class="row">
                                    <div class="container col-lg-4">
                                        
                                    
                                        <input type="hidden" name="id_candidat" value="<?= $candidat[0]->id_candidat; ?>">
                                        
                                        <input type="text" class="form-control" id="nom" name="nom" value="<?= $candidat[0]->nom; ?>" autocompleted="off" required autofocus>
                                    
                                    
                                        
                                        <input style="margin-top: 10px;" type="text" class="form-control" id="prenoms" name="prenoms" value="<?= $candidat[0]->prenoms; ?>" autocompleted="off" required>
                                    
                                    
                                        
                                        <input style="margin-top: 10px;" type="text" class="form-control" id="matricule" name="matricule" value="<?= $candidat[0]->matricule; ?>" autocompleted="off" required>
                                    
                                    
                                        
                                        <input style="margin-top: 10px;" type="text" class="form-control" id="numero_table" name="numero_table" value="<?= $candidat[0]->numero_table; ?>" autocompleted="off" required >
                                        
                                        <input type="date" style="margin-top: 10px;" class="form-control" id="date_naissance" name="date_naissance" value="<?= $candidat[0]->date_naissance; ?>" autocompleted="off" required>
                                        <!--<input style="margin-top: 10px;" class="btn btn-success form-control" type="reset" value="Effacer">-->
                                        <input type="text" style="margin-top: 10px;" class="form-control" id="lieu_naissance" name="lieu_naissance" value="<?= $candidat[0]->lieu_naissance; ?>"  autocompleted="off" required autofocus placeholder="LIEU DE NAISSANCE">
                                    
                                    </div>
                                    <div class="container col-lg-4">
                                    
                                        

                                    
                                    
                                        
                                        <select  class="form-control" id="genre" name="genre" value="<?= $candidat[0]->genre; ?>" autocompleted="off" required autofocus>
                                            <option value="M" <?php if ($candidat[0]->genre == 'M') echo 'selected'; ?>>MASCULIN</option>
                                            <option value="F" <?php if ($candidat[0]->genre == 'F') echo 'selected'; ?>>FEMININ</option>
                                        </select>
                                        
                                        <input style="margin-top: 10px;" type="text" class="form-control" id="classe" name="classe" value="<?= $candidat[0]->classe; ?>" placeholder="CLASSE" autocompleted="off" required autofocus>

                                        <select style="margin-top: 10px;" class="form-control" id="lv1" name="lv1" value="<?= $candidat[0]->lv1; ?>" autocompleted="off" required>
                                            <option value="ALL" <?php if ($candidat[0]->lv1 == 'ALL') echo 'selected'; ?>>ALLEMAND</option>
                                            <option value="ESP" <?php if ($candidat[0]->lv1 == 'ESP') echo 'selected'; ?>>ESPAGNOL</option>
                                            <option value="ANG" <?php if ($candidat[0]->lv1 == 'ANG') echo 'selected'; ?>>ANGLAIS</option>
                                        </select>
                                    
                                        
                                        <select style="margin-top: 10px;" class="form-control" id="lv2" name="lv2" value="<?= $candidat[0]->lv2; ?>" autocompleted="off" required>
                                            <option value="ALL" <?php if ($candidat[0]->lv2 == 'ALL') echo 'selected'; ?>>ALLEMAND</option>
                                            <option value="ESP" <?php if ($candidat[0]->lv2 == 'ESP') echo 'selected'; ?>>ESPAGNOL</option>
                                            <option value="ANG" <?php if ($candidat[0]->lv2 == 'ANG') echo 'selected'; ?>>ANGLAIS</option>
                                        </select>
                                        <select style="margin-top: 10px;" class="form-control" id="dispense" name="dispense" value="<?= $candidat[0]->dispense_eps; ?>" autocompleted="off" required autofocus>
                                            
                                            <option value="NON" <?php if ($candidat[0]->dispense_eps == 'NON') echo 'selected'; ?>>NON DISPENSE</option>
                                            <option value="OUI" <?php if ($candidat[0]->dispense_eps == 'OUI') echo 'selected'; ?>>DISPENSE</option>
                                        </select>
                                        <select style="margin-top: 10px;" class="form-control" id="code" name="code" value="<?= $candidat[0]->code; ?>" autocompleted="off" required autofocus>

                                            <option value="033281" <?php if ($candidat[0]->code == '033281') echo 'selected'; ?>>033281</option>
                                            <option value="000695" <?php if ($candidat[0]->code == '000659') echo 'selected'; ?>>000659</option>
                                            <option value="071079" <?php if ($candidat[0]->code == '071079') echo 'selected'; ?>>071079</option>
                                            <option value="039513" <?php if ($candidat[0]->code == '039513') echo 'selected'; ?>>039513</option>
                                        </select>
                                        <button class="btn btn-success form-control" style="margin-top: 10px;" type="submit" name="modifier"><span class="glyphicon glyphicon-save"></span> Modifier</button>
                                    </div>
                                </div>
                                </form>
                            
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <script src="<?= base_url().'assets/js/jquery-3.7.1.min.js'; ?>"></script>  
        <script src="<?= base_url().'assets/js/bootstrap.min.js'; ?>"></script>  
    </body>
</html>