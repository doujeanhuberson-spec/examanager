<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aucun candidat BAC A1</title>
    <link rel="stylesheet" href="<?= base_url().'assets/css/bootstrap.min.css'; ?>">
</head>
<body>
    <div class="container">
        <div class="jumbotron" style="margin-top: 25px;">
            <h1>Action non traité</h1>
            <p>Il est impossible de traiter cette action car aucun candidat n'est inscrit. Veuillez <a href="<?=base_url().'baca1/candidat'; ?>">cliquer ici</a> pour inscrire des candidats.</p>
        </div>
    </div>

    <script src="<?= base_url().'assets/js/jquery-3.7.1.min.js'; ?>"></script>
    <script src="<?= base_url().'assets/js/bootstrap.min.js'; ?>"></script>
</body>
</html>