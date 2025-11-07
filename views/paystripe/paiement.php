<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Paiement</title>

    </head>
    
    <body>
    	<form method="post">
			<div id="errors"></div><!-- Contiendra les message d'erreurs de paiement -->
			<input id="cardholder-name" type="text" placeholder="Titulaire de la carte">
			<div id="card-element"></div><!-- contiendra le formulaire de sasie des information de carte -->
			<div id="card-errors" role="alert"></div><!-- contiendra les erreurs relitives à la carte -->
			<button id="card-button" type="button" data-secret="<?= $intent['client_secret'] ?>">Valider le paiement</button>
		</form>
		<script src="https://js.stripe.com/v3/"></script>
		<script src="js/scripts_paiement.js"></script>
        <script src="<?php echo site_url('assets/js/scripts.js'); ?>"></script>
    </body>
</html>