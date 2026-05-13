<html>
	<head>
		<title> Export demandes </title>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css"/>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
	</head>
	<body>
	<?php $this->load->view('header'); ?>
		<div class="container box" style="border-radius: 0 !important; margin-bottom : 0 !important ; border : none !important;">
			<h3 align="left">Tableau de bord <?php echo $utilisateur["nom"] /*." ".$utilisateur["pseudo"]*/ ; ?></h3>
			<br>
			<div align="left">
				<form method="post" action="<?php echo base_url(); ?>dashboard/tous_les_demandes">
					<input type="submit" name="export" class="btn-primary" value="Export excel">
				</form>
			</div>
			<br>
			<div class="container">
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
		</div>
	<?php $this->load->view('footer'); ?>
	</body>
</html>