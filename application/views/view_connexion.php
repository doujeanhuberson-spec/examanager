<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="<?= base_url().'assets/css/bootstrap.min.css'; ?>">
</head>
<body>
    <div style="max-width: 1200px; margin: 0 auto; padding: 10px;">
		<div class="container col-lg-4 col-lg-offset-4">  
                    <div class="panel panel-primary" style="margin-top: 100px;">
                
				<div class="panel-heading">
					CONNEXION
				</div>
				<div class="panel-body" style="background-color: beige;">
					<form action="<?= base_url('connexion'); ?>" method="post">
						<div class="form-group">
							<input type="text" name="login" placeholder="Login" class="form-control" autocomplete="off" autofocus <?= set_value('login'); ?>>
						</div>
						<div class="form-group">
							<input type="password" name="mdp" placeholder="Mot de passe" class="form-control" autocomplete="off">
						</div>
						<button type="submit" class="btn btn-success" name="connexion"><span class="glyphicon glyphicon-log-in"></span> Se connecter</button>
                                                &nbsp;&nbsp;&nbsp;<a>Activer son compte</a>
					</form>
				</div>
			</div>
    	</div>
	</div>
    
    <script src="<?= base_url().'assets/js/jquery-3.7.1.min.js'; ?>"></script>  
    <script src="<?= base_url().'assets/js/bootstrap.min.js'; ?>"></script> 
</body>
</html>