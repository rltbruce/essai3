<?php $this->load->view('header'); ?>
<style>
	#filtreEtude {
		background-color: darkmagenta;
		font-size: 16;
		color: white
	}

	#filtreEtude2 {
		background-color: darkmagenta;
		font-size: 16;
		color: darkmagenta;

	}

	#loadbutton {

		/*left: 20%;
    top: 20%;*/
		z-index: 1;
		width: 20px;
		height: 20px;
		border: 5px solid #f3f3f3;
		border-radius: 50%;
		border-top: 5px solid #157095;
		border-bottom: 5px solid #157095;
		-webkit-animation: spin 2s linear infinite;
		animation: spin 2s linear infinite;
	}

	#loadbutton @-webkit-keyframes spin {
		0% {
			-webkit-transform: rotate(0deg);
		}

		50% {
			-webkit-transform: rotate(360deg);
		}
	}

	#loadbutton @keyframes spin {
		0% {
			transform: rotate(0deg);
		}

		50% {
			transform: rotate(360deg);
		}
	}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			<?php echo trans('dashboard'); ?>
		</h1>
	</section>
	<!-- Debut Main content -->
	<section class="content">
		<!-- Debut Custom Tabs -->
		<div class="nav-tabs-custom">
			<!-- User role -->
			<?php $user_role = $user["role"]; ?>
			<!-- End User role -->

			<!-- Navigation -->
			<?php $this->load->view("dashboard/navigation"); ?>
			<!-- End Navigation -->
			<ul class="nav nav-tabs">
				<li class="active"><a href="<?php echo site_url("budget/budget"); ?>" data-toggle="tab"><?php echo trans('budget_avance'); ?></a></li>
				<li><a href="<?php echo site_url("budget/budget_facture"); ?>" data-toggle="tab1"><?php echo trans('budget_facture'); ?></a></li>
			</ul>
			<div class="tab-content">
				<div class="tab-pane <?php if (in_array($user_role, ["administrator", "checker", "validator","administratorpseudo", "checkerpseudo", "validatorpseudo"])) {
											echo "active";
										} ?>" id="tab">
					<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
						<?php $this->load->view("dashboard/form-control"); ?>
						<div id="loader"></div>
						<div style="display:none;" id="myDiv" class="animate-bottom">
							<form id="global-checkboxes-form" method="post" action="">
								<input type="submit" id="Idform_submit" value="submit" class="hide" />
								<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
								<table id="example" class="table table-striped">
									<thead>
										<tr style="background-color:darkmagenta;">
											<th colspan="5" id="filtreEtude"></th>
											<th colspan="7" id="filtreEtude2">
												<select id="idGroupe" name="idGroupe" required onChange="javascript:document.getElementById('Idform_submit').click();" style="min-width:200px !important">
													<?php if ($groupe_Encours == 0) { ?>
														<option value="0"><?php echo trans('choisir_groupe'); ?></option>
													<?php } ?>
													<?php

													foreach ($groupe as $key => $value) {

													?>
														<option value="<?php echo $value->id; ?>" <?php if ($value->id == $groupe_Encours) {
																										echo "selected";
																									} ?>><?php echo $value->nom; ?></option>
													<?php
													}
													?>
												</select>
											</th>
										</tr>
										<tr>
											<th id=""><input type="checkbox" id="trigger-all-checkboxes" /></th>

											<!-- 3 -->
											<th id=""><?php echo trans('groupe'); ?></th>
											<!-- 4 -->
											<th id=""><?php echo trans('title'); ?></th>
											<!-- 5 -->
											<th id=""><?php echo trans('libelle'); ?></th>
											<!-- 6 -->
											<th id=""><?php echo trans('numero_avance'); ?></th>
											<!-- 7 -->
											<th id=""><?php echo trans('montant_avance'); ?></th>

											<!-- 8 -->
											<th id=""><?php echo trans('date_envoie_facture'); ?></th>
											<!-- 9 -->
											<th id=""><?php echo trans('montant_recu'); ?></th>
											<!-- 10 -->
											<th id=""><?php echo trans('montant_reel_recu_ttc'); ?></th>
											<!-- 11 -->
											<th id=""><?php echo trans('ecart'); ?></th>
											<!-- 12 -->
											<th id=""><?php echo trans('date_reception_avance'); ?></th>
											<th id=""><?php echo trans('action'); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php $i = 0;
										foreach ($responsee as $bg => $value) { ?>
											<tr>
												<td><?php echo $bg; ?></td>
												<td><?php echo $value['nomGroupe']; ?></td>
												<td><?php echo $value['title']; ?></td>
												<td><?php echo $value['libelle']; ?></td>
												<td><?php echo $value['full_invoice_ref']; ?></td>
												<td><?php echo number_format($value['total_with_vat'], 2, '.', ''); ?></td>

												<td>
													<?php
													$dates       = new DateTime($value['invoiced_on']);
													$resultNow   = $dates->format('d/m/Y');
													echo $resultNow;
													?>
												</td>
												<td><?php echo number_format($value['montant_recu'], 2, '.', ''); ?></td>
												<td><?php echo number_format($value['montant_reel_recu'], 2, '.', ''); ?></td>
												<td><?php echo number_format($value['ecart'], 2, '.', ''); ?></td>
												<td>
													<?php if ($value['paid_on']) {
														$dates       = new DateTime($value['paid_on']);
														$resultNow   = $dates->format('d/m/Y');
														echo $resultNow;
													} else {
														echo '';
													}
													?>
												</td>
												<td>
													<a type="button" class="btn btn-block btn-primary" href="<?php echo site_url('budget/editavance/' . $value['id']); ?>"><i class="fa fa-edit"></i> <?php echo trans('edit'); ?></a>
													<?php if($value["attachment_url"]): ?>
														<a type="button" target="_blank" class="btn btn-block btn-primary" href="<?= $value["attachment_url"] ?>"><i class="fa fa-eye"></i> <?= trans('show')." ".trans('pj'); ?></a>
													<?php endif ?>
												</td>

											</tr>

										<?php $i = $i + 1;
										} ?>
									</tbody>
									<tfoot>
										<tr style="background-color:darkmagenta;">
											<td colspan="12" style="background-color:darkmagenta;font-size:16;color:white;"><span style="font-weight: bold;float: left !important"><?php echo trans('somme_total_avance_recu') ?>: <?php echo number_format($somme_avance_recu, 2, '.', '') ?></span>

											</td>
										</tr>
										<tr>

											<td style="background-color:rgb(166, 0, 166);font-size:16;color:white;text-align:left !important"><?php echo trans('somme_avance_recu') ?></td>
											<td style="background-color:rgb(166, 0, 166);font-size:16;color:white;text-align:left !important"> <?php echo trans('somme_total_remboursement_effectue') ?> </td>

											<td colspan="3" style="background-color:rgb(166, 0, 166);font-size:16;color:white;text-align:left !important; color:darkmagenta;"> <span style="color:white"><?php echo trans('somme_total_remboursement_effectue') ?> &nbsp&nbsp</span>
												<?php
												//$months = array("01","02","03","04","05","06","07","08","09","10","11","12");
												$months = [
													"01" => trans("janv"),
													"02" => trans("fev"),
													"03" => trans("mars"),
													"04" => trans("avr"),
													"05" => trans("mai"),
													"06" => trans("juin"),
													"07" => trans("juil"),
													"08" => trans("aout"),
													"09" => trans("sept"),
													"10" => trans("oct"),
													"11" => trans("nov"),
													"12" => trans("dec")
												];
												?>
												<select name="mois" id="mois" style="height: 30px;" required onchange="javascript:change_sum_rembourse()">
													<?php foreach ($months as $key => $name) { ?>
														<option value="<?php echo $key; ?>" <?php if ($key == $selection["m"]) echo "selected"; ?>>
															<?php echo $name; ?>
														</option>
													<?php } ?>
												</select>
												<?php
												// Variable qui ajoutera l'attribut selected de la liste déroulante
												$selected = '';

												// Parcours du tableau
												echo '<select name="annees" id="annees" style="height: 30px;" onchange="javascript:change_sum_rembourse()">', "\n";
												for ($i = 2010; $i <= 2040; $i++) {
													// L'année est-elle l'année courante ?

													if ($i == $selection["an"]) {
														$selected = ' selected="selected"';
													}
													// Affichage de la ligne
													echo "\t", '<option value="', $i, '"', $selected, '>', $i, '</option>', "\n";
													// Remise à zéro de $selected
													$selected = '';
												}
												echo '</select>', "\n";
												?>
											</td>
											<td style="background-color:rgb(166, 0, 166);font-size:16;color:white;text-align:left !important"> <?php echo trans('Somme_rembourse_20_mois') ?> </td>
											<td style="background-color:rgb(166, 0, 166);font-size:16;color:white;text-align:left !important"> <?php echo trans('ecart_remboursement_restant') ?> </td>
											<td style="background-color:rgb(166, 0, 166);font-size:16;color:white;text-align:left !important"> <?php echo trans('somme_moyenne_rembourse_mois') ?> </td>
											<td style="background-color:rgb(166, 0, 166);font-size:16;color:white;text-align:left !important"> <?php echo trans('somme_previsionnelle_rembourser_5mois') ?> </td>
											<td style="background-color:rgb(166, 0, 166);font-size:16;color:white;text-align:left !important"> <?php echo trans('fond_restant') ?> </td>
											<td colspan="2" style="background-color:rgb(166, 0, 166);font-size:16;color:white;text-align:left !important"> <?php echo trans('fond_restant_tresorie_futur') ?> </td>
										</tr>
										<tr>
											<td style="text-align:center !important;"> <?php echo number_format($somme_avance_recu, 2, '.', '') ?></td>
											<td style="text-align:center !important;"> <?php echo number_format($sum_rembourse_total, 2, '.', '') ?></td>
											<td colspan="3" style="text-align:center !important;" id="value_sum_rembourse_mois">
												<div class="row flex-row"><span id="value_sum_rembourse_moisload" class="col-xs-6">
														<div id="loadbutton" class="d-inline-block" style="margin-right:4px;align-items: flex-end;display:none"></div>
													</span><span class="col-xs-6" id="value_sum_rembourse_moisvalue" style="text-align:start !important;"><?php echo number_format($sum_rembourse, 2, '.', '') ?></span></div>
											</td>
											<td style="text-align:center !important;"> <?php echo $sumTolalARembourse20mois ?></td>
											<td style="text-align:center !important;"> <?php echo number_format($ecart_remboursement, 2, '.', '') ?></td>
											<td style="text-align:center !important;"> <?php echo number_format(floatval($sum_moyenne_rembourse_mois), 2, '.', ''); ?></td>
											<td style="text-align:center !important;"> <?php echo number_format(floatval($sum_previ_rembourse_5mois), 2, '.', '') ?></td>
											<td style="text-align:center !important;"> <?php $fond_restant = floatval($somme_avance_recu) - floatval($sum_rembourse_total);
																						echo number_format($fond_restant, 2, '.', ''); ?></td>
											<td colspan="2" style="text-align:center !important;"> <?php $fond_tresorie = floatval($somme_avance_recu) - floatval($sum_rembourse_total) - floatval($ecart_remboursement);
																									echo number_format($fond_tresorie, 2, '.', ''); ?></td>
										</tr>
									</tfoot>
								</table>
							</form>
						</div>
					</div>
					<div id="dialogeexportFile" style="display: none;">
						<p><?php echo trans("patienter") ?></p>
					</div>
				</div>
			</div>
		</div>
		<!-- Fin Custom Tabs -->
	</section>
	<!-- Debut Main content -->
	<a id="dowload_excel_budget" href="" download="" style="display:none;"> &nbsp</a>
</div>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
<script type="text/javascript">
	var myVar;

	function myFunction() {
		myVar = setTimeout(showPage, 3000);
	}

	function showPage() {
		document.getElementById("loader").style.display = "none";
		document.getElementById("myDiv").style.display = "block";
		//$('#example').DataTable().columns.adjust().responsive.recalc();
	}
	$(document).ready(function() {
		var usr = $('#usr-role').text();
		//- Modifier libellé pagination -//
		function pagination_label() {
			$('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');
			$('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
			$('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found_standart'); ?>');
			var info = $('.dataTables_info').text();
			var infos = info.split(" ");
			var nb_infos = infos.length;
			if (nb_infos == 7) {
				$('.dataTables_info').html('<?php echo trans('all_facture'); ?> : <strong>' + infos[5] + '</strong> | <?php echo trans('facture_affiche'); ?> : <strong>' + infos[1] + '</strong> <?php echo trans('jusqua'); ?> <strong> ' + infos[3] + '</strong>');
			} else {
				$('.dataTables_info').html('<?php echo trans('all_facture'); ?> : <strong>' + infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>' + infos[5] + ' </strong>| <?php echo trans('facture_affiche'); ?> : <strong>' + infos[1] + '</strong> <?php echo trans('jusqua'); ?> <strong>' + infos[3] + '</strong>');
			}
		}
		var tbl = $('#example');
		//- Option du datatable -//
		var table = $('#example').DataTable({
			responsive: true,
			autoWidth: false,
			lengthChange: false,
			pageLength: 30,
			buttons: ['excel', 'pdf'],
			buttons: [{
					text: "Excel",
					action: function() {
						var idGroupe = $("#idGroupe").val();
						//var avance ='<? //php echo json_encode($responsee);?>';
						var somme_avance_recu = '<?php echo $somme_avance_recu; ?>';
						var sum_rembourse_total = '<?php echo $sum_rembourse_total; ?>';
						var value_sum_rembourse_mois = $("#value_sum_rembourse_mois").text();
						var sumTolalARembourse20mois = '<?php echo $sumTolalARembourse20mois; ?>';
						var ecart_remboursement = '<?php echo $ecart_remboursement; ?>';
						var sum_moyenne_rembourse_mois = '<?php echo $sum_moyenne_rembourse_mois; ?>';
						var sum_previ_rembourse_5mois = '<?php echo $sum_previ_rembourse_5mois; ?>';
						var mois = $("#mois").val();
						var annees = $("#annees").val();
						
						var fond_restant = parseFloat(somme_avance_recu) - parseFloat(sum_rembourse_total);
						var fond_tresorie = parseFloat(somme_avance_recu) - parseFloat(sum_rembourse_total) - parseFloat(ecart_remboursement);
						$("#dialogeexportFile").dialog({
							closeOnEscape: false,
							modal: true,
							title: "<?php echo trans('traitement_fichier'); ?>",
							minHeight: 50,
							open: function(event, ui) {
								$(".ui-dialog-titlebar").hide();
								$(".ui-dialog-titlebar-close").hide();
							}
						});
						$.ajax({
							type: 'POST',
							url: "<?php echo site_url('ExportBudget/extractExcelBudget'); ?>",
							//data:{'demande':JSON.stringify(data_demande),'beneficiaire':beneficiaire},
							data: {
								'idGroupe': idGroupe,
								'somme_avance_recu': somme_avance_recu,
								'sum_rembourse_total': sum_rembourse_total,
								'value_sum_rembourse_mois': value_sum_rembourse_mois,
								'mois': JSON.stringify(mois),
								'annees': annees,
								'sumTolalARembourse20mois': sumTolalARembourse20mois,
								'ecart_remboursement': ecart_remboursement,
								'sum_moyenne_rembourse_mois': sum_moyenne_rembourse_mois,
								'sum_previ_rembourse_5mois': sum_previ_rembourse_5mois,
								'fond_restant': fond_restant,
								'fond_tresorie': fond_tresorie
							},
							dataType: 'json',
							success: function(data) {

								setTimeout(function() {
									$('#dialogeexportFile').dialog("close");
								}, 2000);
								var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(data.name) + '&filePathParent=' + encodeURIComponent(data.filePathParent) + '&filePathChild=' + encodeURIComponent(data.filePathChild);
								window.location.href = downloadUrl;

							}
						});
					}
				},
				{
					text: "PDF",
					action: function() {
						$("#dialogeexportFile").dialog({
							closeOnEscape: false,
							modal: true,
							title: "<?php echo trans('traitement_fichier'); ?>",
							minHeight: 50,
							open: function(event, ui) {
								$(".ui-dialog-titlebar").hide();
								$(".ui-dialog-titlebar-close").hide();
							}
						})
						var idGroupe = $("#idGroupe").val();
						var somme_avance_recu = '<?php echo $somme_avance_recu; ?>';
						var sum_rembourse_total = '<?php echo $sum_rembourse_total; ?>';
						var value_sum_rembourse_mois = $("#value_sum_rembourse_mois").text();
						var sumTolalARembourse20mois = '<?php echo $sumTolalARembourse20mois; ?>';
						var ecart_remboursement = '<?php echo $ecart_remboursement; ?>';
						var sum_moyenne_rembourse_mois = '<?php echo $sum_moyenne_rembourse_mois; ?>';
						var sum_previ_rembourse_5mois = '<?php echo $sum_previ_rembourse_5mois; ?>';
						var fond_restant = parseFloat(somme_avance_recu) - parseFloat(sum_rembourse_total);
						var fond_tresorie = parseFloat(somme_avance_recu) - parseFloat(sum_rembourse_total) - parseFloat(ecart_remboursement);
						var mois = $("#mois").val();
						console.log(mois);
						var annees = $("#annees").val();
						$.ajax({
							type: 'POST',
							url: "<?php echo site_url('ExportBudget/pdf_budget'); ?>",
							//data:{'demande':JSON.stringify(data_demande),'beneficiaire':beneficiaire},
							data: {
								'idGroupe': idGroupe,
								'somme_avance_recu': somme_avance_recu,
								'sum_rembourse_total': sum_rembourse_total,
								'value_sum_rembourse_mois': value_sum_rembourse_mois,
								'mois': JSON.stringify(mois),
								'annees': annees,
								'sumTolalARembourse20mois': sumTolalARembourse20mois,
								'ecart_remboursement': ecart_remboursement,
								'sum_moyenne_rembourse_mois': sum_moyenne_rembourse_mois,
								'sum_previ_rembourse_5mois': sum_previ_rembourse_5mois,
								'fond_restant': fond_restant,
								'fond_tresorie': fond_tresorie
							},
							dataType: 'json',
							success: function(data) {
								//var d= String(datas);
								setTimeout(function() {
									$('#dialogeexportFile').dialog("close");
								}, 2000);
								var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(data.name) + '&filePathParent=' + encodeURIComponent(data.filePathParent) + '&filePathChild=' + encodeURIComponent(data.filePathChild);
								window.location.href = downloadUrl;

							}
						});
					}
				},
				'colvis'
			],
			select: true,
			select: {
				style: 'multi'
			},
			searchHighlight: true,
			searchPane: {
				container: '.searchPanes',
				threshold: 0,
				columns: [1, 2, 3, 4, 5, 6, 7, 8, 9]
			},
			language: {
				select: {
					rows: {
						_: "%d <?php echo trans('selected_rows') ?>"
					}
				},
				"lengthMenu": "<?php echo trans('display') ?> _MENU_ <?php echo trans('entries') ?>",
				sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>',
				searchPlaceholder: "<?php echo trans('search'); ?>"
			},
			paging: true,
			drawCallback: function() {
				var api = this.api();
				pagination_label();
			},
			columnDefs: [{
				visible: false,
				targets: 0
			}, {
				type: "stringnum",
				targets: [2, 3]
			}, {
				type: "num",
				targets: 4
			}, {
				type: "date-eu",
				targets: [5, 8]
			}]
		});

		//- Mise en place du conteneur des controles pour le datatable -//
		table.buttons().container().insertBefore('#example');

		//- Ajouter un bouton pour le filre avancé -//
		$("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>');

		//- Afficher les filtres après clic sur le bouton filtre avancé -//
		$('#btn-filtre-avance').click(function() {
			console.log(document.querySelector("#filtre-avance"))
			$('#filtre-avance').slideToggle('fast');
		});

		//- Selection ligne après clic -//
		$('#example').on('click', 'tr', function(e) {

			var dataselected = table.rows({
				selected: true
			}).data();
			var data = table.row(this).data();
			if (data) {
				var dmd = data[0];
				var total = parseFloat("0.00");

				total = parseFloat(data[7]);

				for (var i = 0; i < dataselected.length; i++) {
					//alert(dataselected[i][2]);
					if (dmd == dataselected[i][0]) {
						total = total - parseFloat(dataselected[i][7]);
					} else {
						total = total + parseFloat(dataselected[i][7]);
					}
				}

			}

		});

	});

	//- Selection toutes les ligne après clic sur case à cocher toutes-//
	function selectAll() {
		var tables = $('.dataTable').DataTable()
		var cases = document.getElementById("trigger1-all-checkboxes");
		var total = parseFloat("0.00");
		if (cases.checked == true) {
			tables.rows().select();
			total = tables.column(11).data().sum();
		} else {
			tables.rows().deselect();
		}
		var span = document.getElementById("idtotal");
		span.textContent = total;
		document.getElementById("idtotalselected").value = total;
	}
	//- Calcule somme remboursé si mois or année change-//
	function change_sum_rembourse() {
		$("#loadbutton").css("display", "block");
		var mois = $("#mois").val();
		var annees = $("#annees").val();
		var idGroupe = $("#idGroupe").val();
		if (mois < 10) {
			mois = '0' + parseInt(mois);
		}
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('budget/getSomRemboursebyMoiAnnee'); ?>",
			data: {
				'mois': mois,
				'annees': annees,
				'idGroupe': idGroupe
			},

			success: function(resul) {
				result = JSON.parse(resul);
				var sum_rembourse = 0;
				if (result.length != 0) {
					if (result[0].cout_rembourse != null) {
						sum_rembourse = parseInt(result[0].cout_rembourse);
					}
				}
				setTimeout(() => {
					$('#value_sum_rembourse_moisvalue').html(parseFloat(sum_rembourse).toFixed(2));
					$("#loadbutton").css("display", "none");
				}, 3000);
			}
		});
	}
</script>
<?php $this->load->view('footer'); ?>