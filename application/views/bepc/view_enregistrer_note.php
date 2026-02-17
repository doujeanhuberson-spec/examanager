<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Enregistrer note BEPC</title>
        <link rel="stylesheet" href="<?= base_url().'assets/css/bootstrap.min.css'; ?>">
    </head>
    <body>
        <script type="text/javascript" language="javascript">
            var tot;
            var res;
            var moy;
            function statut_non_dispense(){
                if (tot < 140){
                    res="REFUSE";
                }else if (tot < 180){
                    res="ADMISSIBLE";
                }else{
                    res="ADMIS";
                }

                return res;
            }
            
            function statut_dispense(){
                if (tot < 140){
                    res="REFUSE";
                }else if (tot < 170){
                    res="ADMISSIBLE";
                }else{
                    res="ADMIS";
                }

                return res;
            }
             
        </script>
        <!-- DEBUT MENU -->

        <!-- FIN MENU -->
        
        <div style="max-width: 1200px; margin: 0 auto; padding: 10px;">
            <div class="container">
                <div class="row" style="margin-top: 60px;">

                    <h1>Saisir notes candidat BEPC</h1>
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            IMPORTER LES NOTES DES CANDIDATS
                        </div>
                        <div class="panel-body" style="background-color: beige;">
                            <form action="<?= base_url().'bepc/matrice/enregistrer_notes_csv'; ?>" method="post" class="form-inline" enctype="multipart/form-data">
                                <div class="form-group">
                                    <!--<input type="text" name="prefix" id="" class="form-control" placeholder="PREFIX NUMERO TABLE">-->
                                    <input type="file" name="file" class="form-control">
                                </div>
                                <button class="btn btn-success" type="submit" name="submit"><span class="glyphicon glyphicon-upload"></span> Importer les notes</buttosn>
                                <!--<a href="matrice_bepc.php" class="btn btn-success"><span class="glyphicon glyphicon-download"></span> Télécharger le modèle</a>-->
                            </form>
                        </div>
                    </div>
                    <form action="<?= base_url().'bepc/matrice/enregistrement_note'; ?>" method="post" class="">
                        <?php foreach ($candidats as $candidat): $cpt++;?>
                            <div class="panel panel-primary">

                                <div class="panel-heading">
                                    <?= $candidat->nom.' '.$candidat->prenoms.' : '.$candidat->numero_table.' TOTAL : <span id="tot'.$cpt.'">0</span>'.' MOYENNE : <span id="moy'.$cpt.'">0</span>'.' STATUT : <span id="res'.$cpt.'">REFUSE</span>'; ?>

                                </div>
                                
                                <?php
                                    if ($candidat->dispense_eps == 'OUI'){
                                        $tot_coef = $coefficients[0]->coef_cf
                                                    + $coefficients[0]->coef_orth
                                                    + $coefficients[0]->coef_math
                                                    + $coefficients[0]->coef_pc
                                                    + $coefficients[0]->coef_svt
                                                    + $coefficients[0]->coef_ange
                                                    + $coefficients[0]->coef_ango
                                                    + $coefficients[0]->coef_lv2
                                                    + $coefficients[0]->coef_hg
                                                    + $coefficients[0]->coef_edhc;
                                    } else {
                                        $tot_coef = $coefficients[0]->coef_cf
                                                    + $coefficients[0]->coef_orth
                                                    + $coefficients[0]->coef_math
                                                    + $coefficients[0]->coef_pc
                                                    + $coefficients[0]->coef_svt
                                                    + $coefficients[0]->coef_ange
                                                    + $coefficients[0]->coef_ango
                                                    + $coefficients[0]->coef_lv2
                                                    + $coefficients[0]->coef_hg
                                                    + $coefficients[0]->coef_edhc
                                                    + $coefficients[0]->coef_eps;
                                    }
                                
                                ?>

                                <div class="panel-body" style="background-color: beige;">

                                    <div class="container col-lg-3">
                                        <input type="hidden" name="id_candidat[]" value="<?= $notes[$cpt-1]->id_candidat ?>"  />
                                        <div class="form-group">
                                            <label for="cfra">CFRA</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="cfra[]" id="cfra<?= $cpt; ?>" value="<?= $notes[$cpt-1]->cfra ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">ORTH</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="orth[]" id="orth<?= $cpt; ?>" value="<?= $notes[$cpt-1]->orth ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">MATH</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="math[]" id="math<?= $cpt; ?>" value="<?= $notes[$cpt-1]->math ?>">
                                        </div>

                                    </div>
                                    <div class="container col-lg-3">
                                        <div class="form-group">
                                            <label for="">PHCH</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="phch[]" id="phch<?= $cpt; ?>" value="<?= $notes[$cpt-1]->phch ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">SVT</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="svt[]" id="svt<?= $cpt; ?>" value="<?= $notes[$cpt-1]->svt ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">ANGE</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="ange[]" id="ange<?= $cpt; ?>" value="<?= $notes[$cpt-1]->ange ?>">
                                        </div>
                                    </div>
                                    <div class="container col-lg-3">
                                        <div class="form-group">
                                            <label for="">ANGO</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="ango[]" id="ango<?= $cpt; ?>" value="<?= $notes[$cpt-1]->ango ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">LV2</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="lv2[]" id="lv2<?= $cpt; ?>" value="<?= $notes[$cpt-1]->lv2 ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">HGEO</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="hgeo[]" id="hgeo<?= $cpt; ?>" value="<?= $notes[$cpt-1]->hgeo ?>">
                                        </div>
                                    </div>
                                    <div class="container col-lg-3">
                                        <div class="form-group">
                                            <label for="">EDHC</label>
                                            <input dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="edhc[]" id="edhc<?= $cpt; ?>" value="<?= $notes[$cpt-1]->edhc ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">EPS</label>
                                            <input <?php if ($candidat->dispense_eps == 'OUI'){echo 'disabled';} ?> dir="rtl" max="20" step="any" class="form-control" type="number" size="3" name="eps[]" id="eps<?= $cpt; ?>" value="<?= $notes[$cpt-1]->eps ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="">PRESENT</label>
                                            <!--<select class="form-control" name="present[]" >
                                                <option value="1" <?php if ($notes[$cpt-1]->present == '1') echo 'selected'; ?>>OUI</option>
                                                <option value="0" <?php if ($notes[$cpt-1]->present == '0') echo 'selected'; ?>>NON</option>
                                            </select>-->
                                            <select class="form-control" name="present[]" onchange="if (this.value == 'NON'){document.getElementById('cfra<?= $cpt; ?>').value
                                                                                                                            = document.getElementById('orth<?= $cpt; ?>').value
                                                                                                                            = document.getElementById('math<?= $cpt; ?>').value
                                                                                                                            = document.getElementById('phch<?= $cpt; ?>').value
                                                                                                                            = document.getElementById('svt<?= $cpt; ?>').value
                                                                                                                            = document.getElementById('ange<?= $cpt; ?>').value
                                                                                                                            = document.getElementById('ango<?= $cpt; ?>').value
                                                                                                                            = document.getElementById('lv2<?= $cpt; ?>').value
                                                                                                                            = document.getElementById('edhc<?= $cpt; ?>').value
                                                                                                                            = document.getElementById('hgeo<?= $cpt; ?>').value
                                                                                                                            = document.getElementById('edhc<?= $cpt; ?>').value
                                                                                                                            = document.getElementById('eps<?= $cpt; ?>').value
                                                                                                                            = 0;}">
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
                                              = parseInt(document.getElementById('cfra<?= $cpt; ?>').value*<?= $coefficients[0]->coef_cf; ?>)
                                              + parseInt(document.getElementById('orth<?= $cpt; ?>').value*<?= $coefficients[0]->coef_orth; ?>)
                                              + parseInt(document.getElementById('math<?= $cpt; ?>').value*<?= $coefficients[0]->coef_math; ?>)
                                              + parseInt(document.getElementById('phch<?= $cpt; ?>').value*<?= $coefficients[0]->coef_pc; ?>)
                                              + parseInt(document.getElementById('svt<?= $cpt; ?>').value*<?= $coefficients[0]->coef_svt; ?>)
                                              + parseInt(document.getElementById('ange<?= $cpt; ?>').value*<?= $coefficients[0]->coef_ange; ?>)
                                              + parseInt(document.getElementById('ango<?= $cpt; ?>').value*<?= $coefficients[0]->coef_ango; ?>)
                                              + parseInt(document.getElementById('lv2<?= $cpt; ?>').value*<?= $coefficients[0]->coef_lv2; ?>)
                                              + parseInt(document.getElementById('hgeo<?= $cpt; ?>').value*<?= $coefficients[0]->coef_hg; ?>)
                                              + parseInt(document.getElementById('edhc<?= $cpt; ?>').value*<?= $coefficients[0]->coef_edhc; ?>)
                                              + parseInt(document.getElementById('eps<?= $cpt; ?>').value*<?= $coefficients[0]->coef_eps; ?>);
                                              tot = parseInt(document.getElementById('cfra<?= $cpt; ?>').value*<?= $coefficients[0]->coef_cf; ?>)
                                              + parseInt(document.getElementById('orth<?= $cpt; ?>').value*<?= $coefficients[0]->coef_orth; ?>)
                                              + parseInt(document.getElementById('math<?= $cpt; ?>').value*<?= $coefficients[0]->coef_math; ?>)
                                              + parseInt(document.getElementById('phch<?= $cpt; ?>').value*<?= $coefficients[0]->coef_pc; ?>)
                                              + parseInt(document.getElementById('svt<?= $cpt; ?>').value*<?= $coefficients[0]->coef_svt; ?>)
                                              + parseInt(document.getElementById('ange<?= $cpt; ?>').value*<?= $coefficients[0]->coef_ange; ?>)
                                              + parseInt(document.getElementById('ango<?= $cpt; ?>').value*<?= $coefficients[0]->coef_ango; ?>)
                                              + parseInt(document.getElementById('lv2<?= $cpt; ?>').value*<?= $coefficients[0]->coef_lv2; ?>)
                                              + parseInt(document.getElementById('hgeo<?= $cpt; ?>').value*<?= $coefficients[0]->coef_hg; ?>)
                                              + parseInt(document.getElementById('edhc<?= $cpt; ?>').value*<?= $coefficients[0]->coef_edhc; ?>)
                                              + parseInt(document.getElementById('eps<?= $cpt; ?>').value*<?= $coefficients[0]->coef_eps; ?>);
                                              document.getElementById('moy<?= $cpt; ?>').innerHTML = (parseFloat(tot/<?= $tot_coef; ?>)).toFixed(2);
                                              <?php if ($candidat->dispense_eps == 'OUI'){echo 'statut_dispense()';}else{echo 'statut_non_dispense()';} ?>; document.getElementById('res<?= $cpt; ?>').innerHTML=res;
                                              document.getElementById('total<?= $cpt; ?>').value=tot;
                                              document.getElementById('moyenne<?= $cpt; ?>').value=moy;
                                              document.getElementById('resultat<?= $cpt; ?>').value=res;" />
                                        </div>
                                    </div>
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

