<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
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
    
    <!-- FIN MENU -->
    <div style="max-width: 1200px; margin: 0 auto; padding: 10px;">
        <div class="container">
            <div class="row" style="margin-top: 60px;">
                <h1>Statistiques BEPC</h1>  
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h1 class="panel-title">EFFECTIF ET TAUX PAR MATIERE</h1>
                    </div>
                    <div class="panel-body" style="background-color: beige;">
                        <div class="row">
                            <div class="col-lg-6">
                                <table>
                                    <tr>
                                        <td rowspan="3" style="text-align: center;">Genre</td>
                                        <td colspan="9" style="text-align: center;">Composition francaise</td>
                                    </tr>
                                    <tr>
                                        <td rowspan="2">Inscrits</td>
                                        <td rowspan="2">Presents</td>
                                        <td rowspan="2">Abscents</td>
                                        <td colspan="2">M < 8</td>
                                        <td colspan="2">8 <= M <= 8</td>
                                        <td colspan="2">M > 10</td>
                                    </tr>
                                    <tr>
                                        <td>Effectif</td>
                                        <td>%</td>
                                        <td>Effectif</td>
                                        <td>%</td>
                                        <td>Effectif</td>
                                        <td>%</td>
                                    </tr>
                                    <tr>
                                        <td>Filles</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Garcons</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Total</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-lg-6">
                                <table>
                                    <tr>
                                        <td rowspan="3" style="text-align: center;">Genre</td>
                                        <td colspan="9" style="text-align: center;">Composition francaise</td>
                                    </tr>
                                    <tr>
                                        <td rowspan="2">Inscrits</td>
                                        <td rowspan="2">Presents</td>
                                        <td rowspan="2">Abscents</td>
                                        <td colspan="2">M < 8</td>
                                        <td colspan="2">8 <= M <= 8</td>
                                        <td colspan="2">M > 10</td>
                                    </tr>
                                    <tr>
                                        <td>Effectif</td>
                                        <td>%</td>
                                        <td>Effectif</td>
                                        <td>%</td>
                                        <td>Effectif</td>
                                        <td>%</td>
                                    </tr>
                                    <tr>
                                        <td>Filles</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Garcons</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Total</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <table>
                                    <tr>
                                        <td rowspan="3" style="text-align: center;">genre</td>
                                        <td colspan="9" style="text-align: center;">Composition francaise</td>
                                    </tr>
                                    <tr>
                                        <td rowspan="2">inscription</td>
                                        <td rowspan="2">present</td>
                                        <td rowspan="2">abscent</td>
                                        <td colspan="2">M < 8</td>
                                        <td colspan="2">8 <= M <= 8</td>
                                        <td colspan="2">M > 10</td>
                                    </tr>
                                    <tr>
                                        <td>effectif</td>
                                        <td>%</td>
                                        <td>effectif</td>
                                        <td>%</td>
                                        <td>effectif</td>
                                        <td>%</td>
                                    </tr>
                                
                                </table>
                            </div>
                            <div class="col-lg-6">
                                <table>
                                    <tr>
                                        <td rowspan="3" style="text-align: center;">genre</td>
                                        <td colspan="9" style="text-align: center;">Composition francaise</td>
                                    </tr>
                                    <tr>
                                        <td rowspan="2">inscription</td>
                                        <td rowspan="2">present</td>
                                        <td rowspan="2">abscent</td>
                                        <td colspan="2">M < 8</td>
                                        <td colspan="2">8 <= M <= 8</td>
                                        <td colspan="2">M > 10</td>
                                    </tr>
                                    <tr>
                                        <td>effectif</td>
                                        <td>%</td>
                                        <td>effectif</td>
                                        <td>%</td>
                                        <td>effectif</td>
                                        <td>%</td>
                                    </tr>
                                
                                </table>
                            </div>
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