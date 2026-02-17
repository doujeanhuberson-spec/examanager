<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Enregistrer note BAC A2</title>
        <link rel="stylesheet" href="<?= base_url().'assets/css/bootstrap.min.css'; ?>">
    </head>
    <body>
        <script type="text/javascript" language="javascript">

            var tot;
            var res;
            var moy;
            function statut(){
                if (tot < 160){
                    res="REFUSE";
                }else if (tot < 200){
                    res="ADMISSIBLE";
                }else{
                    res="ADMIS";
                }

                return res;
            }
        </script>
        <!-- DEBUT MENU -->
        
        <!-- FIN MENU -->
        <?php
            $tot_coef = $coefficients[0]->coef_fe
                       + $coefficients[0]->coef_fo
                       + $coefficients[0]->coef_math
                       + $coefficients[0]->coef_philo
                       + $coefficients[0]->coef_hg
                       + $coefficients[0]->coef_lv1e
                       + $coefficients[0]->coef_lv2e
                       + $coefficients[0]->coef_lv1o
                       + $coefficients[0]->coef_lv2o;
        ?>
        <div style="max-width: 1200px; margin: 0 auto; padding: 10px;">
            <div class="container">
                <div class="row" style="margin-top: 60px;">

                    <h1>Saisir notes candidat BAC A2</h1>
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            IMPORTER LES NOTES DES CANDIDATS
                        </div>
                        <div class="panel-body" style="background-color: beige;">
                            <form action="<?= base_url().'baca2/matrice/enregistrer_notes_csv'; ?>" method="post" class="form-inline" enctype="multipart/form-data">
                                <div class="form-group">
                                    <!--<input type="text" name="prefix" id="" class="form-control" placeholder="PREFIX NUMERO TABLE">-->
                                    <input type="file" name="file" class="form-control">
                                </div>
                                <button class="btn btn-success" type="submit" name="submit"><span class="glyphicon glyphicon-upload"></span> Importer les notes</buttosn>
                                <!--<a href="matrice_bepc.php" class="btn btn-success"><span class="glyphicon glyphicon-download"></span> Télécharger le modèle</a>-->
                            </form>
                        </div>
                    </div>
                    <form action="<?= base_url().'baca2/matrice/enregistrement_note'; ?>" method="post" class="">
                        <?php foreach ($candidats as $candidat): $cpt++; ?>

                            <div class="panel panel-primary">

                                <div class="panel-heading">
                                    <?= $candidat->nom.' '.$candidat->prenoms.' : '.$candidat->numero_table.' TOTAL : <span id="tot'.$cpt.'">0</span>'.' MOYENNE : <span id="moy'.$cpt.'">0</span>'.' STATUT : <span id="res'.$cpt.'">REFUSE</span>'; ?>

                                </div>

                                <div class="panel-body" style="background-color: beige;">

                                    <div class="container col-lg-3">
                                        <input type="hidden" name="id_candidat[]" value="<?= $notes[$cpt-1]->id_candidat ?>"  />
                                        <div class="form-group">
                                            <label for="frae">FRA Or</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="frae[]" id="frae<?= $cpt; ?>" value="<?= $notes[$cpt-1]->frae ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">FRA Ec</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="frao[]" id="frao<?= $cpt; ?>" value="<?= $notes[$cpt-1]->frao ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">MATH</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="math[]" id="math<?= $cpt; ?>" value="<?= $notes[$cpt-1]->math ?>">
                                        </div>

                                        <div class="form-group">
                                            <label for="">PHILO</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="philo[]" id="philo<?= $cpt; ?>" value="<?= $notes[$cpt-1]->philo ?>">
                                        </div>

                                    </div>
                                    <div class="container col-lg-3">

                                        <div class="form-group">
                                            <label for="">LV1 Ec</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="lv1e[]" id="lv1e<?= $cpt; ?>" value="<?= $notes[$cpt-1]->lv1e ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">LV1 Or</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="lv1o[]" id="lv1o<?= $cpt; ?>" value="<?= $notes[$cpt-1]->lv1o ?>">
                                        </div>

                                        <div class="form-group">
                                            <label for="">LV2 Ec</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="lv2e[]" id="lv2e<?= $cpt; ?>" value="<?= $notes[$cpt-1]->lv2e ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">LV2 Or</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="lv2o[]" id="lv2o<?= $cpt; ?>" value="<?= $notes[$cpt-1]->lv2o ?>">
                                        </div>
                                    </div>
                                    <div class="container col-lg-3">

                                        <div class="form-group">
                                            <label for="">HGEO</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="hgeo[]" id="hgeo<?= $cpt; ?>" value="<?= $notes[$cpt-1]->hgeo ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">FAC 1</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="fac1[]" id="fac1<?= $cpt; ?>" value="<?= $notes[$cpt-1]->fac1 ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">FAC 2</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="fac2[]" id="fac2<?= $cpt; ?>" value="<?= $notes[$cpt-1]->fac2 ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">EPS</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="eps[]" id="eps<?= $cpt; ?>" value="<?= $notes[$cpt-1]->eps ?>">
                                        </div>

                                    </div>
                                    <div class="container col-lg-3">

                                        <div class="form-group">
                                            <label for="">PRESENT</label>
                                            <select class="form-control" name="present[]" >
                                                <option value="OUI" <?php if ($notes[$cpt-1]->present == 'OUI') echo 'selected'; ?>>OUI</option>
                                                <option value="NON" <?php if ($notes[$cpt-1]->present == 'NON') echo 'selected'; ?>>NON</option>
                                            </select>

                                        </div>
                                        <input type="hidden" name="total[]" id="total<?= $cpt; ?>" />
                                        <input type="hidden" name="moyenne[]" id="moyenne<?= $cpt; ?>" />
                                        <input type="hidden" name="resultat[]" id="resultat<?= $cpt; ?>" />
                                        <div style="margin-top: 15px;">
                                            <input style="float: right;" type="button" class="btn btn-success" value="RESULTAT"
                                              onclick="javascript: document.getElementById('tot<?= $cpt; ?>').innerHTML
                                              = parseInt(document.getElementById('frae<?= $cpt; ?>').value*<?= $coefficients[0]->coef_fe; ?>)
                                              + parseInt(document.getElementById('frao<?= $cpt; ?>').value*<?= $coefficients[0]->coef_fo; ?>)
                                              + parseInt(document.getElementById('math<?= $cpt; ?>').value*<?= $coefficients[0]->coef_math; ?>)
                                              + parseInt(document.getElementById('philo<?= $cpt; ?>').value*<?= $coefficients[0]->coef_philo; ?>)
                                              + parseInt(document.getElementById('hgeo<?= $cpt; ?>').value*<?= $coefficients[0]->coef_hg; ?>)
                                              + parseInt(document.getElementById('lv1e<?= $cpt; ?>').value*<?= $coefficients[0]->coef_lv1e; ?>)
                                              + parseInt(document.getElementById('lv2e<?= $cpt; ?>').value*<?= $coefficients[0]->coef_lv2e; ?>)
                                              + parseInt(document.getElementById('lv1o<?= $cpt; ?>').value*<?= $coefficients[0]->coef_lv1o; ?>)
                                              + parseInt(document.getElementById('lv2o<?= $cpt; ?>').value*<?= $coefficients[0]->coef_lv2o; ?>)
                                              + parseInt(document.getElementById('fac1<?= $cpt; ?>').value)
                                              + parseInt(document.getElementById('fac2<?= $cpt; ?>').value)
                                              + parseInt(document.getElementById('eps<?= $cpt; ?>').value);
                                              tot = parseInt(document.getElementById('frae<?= $cpt; ?>').value*<?= $coefficients[0]->coef_fe; ?>)
                                              + parseInt(document.getElementById('frao<?= $cpt; ?>').value*<?= $coefficients[0]->coef_fo; ?>)
                                              + parseInt(document.getElementById('math<?= $cpt; ?>').value*<?= $coefficients[0]->coef_math; ?>)
                                              + parseInt(document.getElementById('philo<?= $cpt; ?>').value*<?= $coefficients[0]->coef_philo; ?>)
                                              + parseInt(document.getElementById('hgeo<?= $cpt; ?>').value*<?= $coefficients[0]->coef_hg; ?>)
                                              + parseInt(document.getElementById('lv1e<?= $cpt; ?>').value*<?= $coefficients[0]->coef_lv1e; ?>)
                                              + parseInt(document.getElementById('lv2e<?= $cpt; ?>').value*<?= $coefficients[0]->coef_lv2e; ?>)
                                              + parseInt(document.getElementById('lv1o<?= $cpt; ?>').value*<?= $coefficients[0]->coef_lv1o; ?>)
                                              + parseInt(document.getElementById('lv2o<?= $cpt; ?>').value*<?= $coefficients[0]->coef_lv2o; ?>)
                                              + parseInt(document.getElementById('fac1<?= $cpt; ?>').value)
                                              + parseInt(document.getElementById('fac2<?= $cpt; ?>').value)
                                              + parseInt(document.getElementById('eps<?= $cpt; ?>').value);
                                              document.getElementById('moy<?= $cpt; ?>').innerHTML = (parseFloat(tot/<?= $tot_coef; ?>)).toFixed(2);
                                              statut(); document.getElementById('res<?= $cpt; ?>').innerHTML=res;
                                              document.getElementById('total<?= $cpt; ?>').value=tot;
                                              document.getElementById('moyenne<?= $cpt; ?>').value=moy;
                                              document.getElementById('resultat<?= $cpt; ?>').value=res;" />
                                        </div>
                                    </div>





                                        <!-- <button onClick="javascript: document.getElementById('tot<?= $cpt; ?>').innerHTML=(parseInt(document.getElementById('cfra<?= $cpt; ?>').value)+parseInt(document.getElementById('orth<?= $cpt; ?>').value)+parseInt(document.getElementById('math<?= $cpt; ?>').value)+parseInt(document.getElementById('phch<?= $cpt; ?>').value)+parseInt(document.getElementById('svt<?= $cpt; ?>').value)+parseInt(document.getElementById('ange<?= $cpt; ?>').value)+parseInt(document.getElementById('ango<?= $cpt; ?>').value)+parseInt(document.getElementById('lv2<?= $cpt; ?>').value)+parseInt(document.getElementById('hgeo<?= $cpt; ?>').value)+parseInt(document.getElementById('edhc<?= $cpt; ?>').value)+parseInt(document.getElementById('eps<?= $cpt; ?>').value);"  class="btn btn-success"><span class="glyphicon glyphicon-pencil"></span></button> -->

                            </div>
                        </div>

                        <?php endforeach; ?>
                        <button class="btn btn-success form-control col-lg-5" type="submit" name="enregistrer"><span class="glyphicon glyphicon-save"></span> Enregistrer</button>
                    </form>
                </div>
            </div>
        </div>
        
        <script src="<?= base_url().'assets/js/jquery-3.7.1.min.js'; ?>"></script>  
        <script src="<?= base_url().'assets/js/bootstrap.min.js'; ?>"></script>
    </body>
</html>

