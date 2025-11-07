<html>
	<head>
		<title> Export demandes </title>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css"/>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
	</head>
	<body>
		<div class="container box">
			<h3 align="center">Bienvenue dans votre Tableau de bord <?php echo $utilisateur->pseudo ; ?></h3>
			<br>
			<div align="center">
				<form method="post" action="<?php echo base_url(); ?>excel_export/tous_les_demandes">
					<input type="submit" name="export" class="btn-primary" value="Export excel">
				</form>
			</div>
			<br>
			<div class="table-responsive">
				<table class="table table-striped">
					<tr>
						<th>ID</th>
						<th>Numero Patient</th>
						<th>Nom</th>
						<th>Prenom</th>
						<th>Date de demande</th>
						<th>Nature</th>
					</tr>
					<?php
						foreach ($demandes_data as $row) {
							echo '
							<tr>
								<td>'.$row->id.'</td>
								<td>'.$row->noPatient.'</td>
								<td>'.$row->nom.'</td>
								<td>'.$row->prenom.'</td>
								<td>'.$row->date .'</td>
								<td>'.$row->nature.'</td>
							</tr>
							' ;
						}
					?>
				</table>
				<!-- bouton export ici -->
				<br>
				<br>
			</div>
		</div>
	</body>
</html>