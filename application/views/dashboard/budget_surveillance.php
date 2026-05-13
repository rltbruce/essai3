<?php $this->load->view('header'); ?>

<style>
	.dataTables_scrollHead{
		margin-top:3px;
		padding-top: 0px !important;
		/*overflow: visible !important;*/
	}
	div.dt-searchPanes div.pane div.title {
		min-height:96px !important;
	}
	
	div.dt-searchPanes div.pane div.scroller {
		top:106px !important;
	}
	.dataTables_filter {
      display: flex;
      align-items: flex-end; /* Aligner verticalement en bas */
    }
    .datepicker-wrapper {
      margin-left: 15px;
	  margin-bottom:5px
    }
    .datepicker-wrapper label {
     /*margin-right: 5px;*/
	  display: flex;
      align-items: flex-start;
    }
    .datepicker-wrapper .input-group {
      max-width: 250px;
    }
	.input-group-addon {
      margin: 0 !important;  /* Supprimer la marge */
    }
	#date {
      margin: 0 !important;  /* Supprimer la marge */
    }
	#date_picker_menu{
		background-color: white;
		padding:10px;
		border-radius:5px;
	}
	
	#label_date{
		color:rgb(133, 123, 121);
		font-weight: bolder !important;
	}
	.custom-checkbox input[type="checkbox"] {
		display: none;
	}

	.custom-checkbox span {
		display: inline-flex;
		width: 14px;
		height: 14px;
		background-color: #fff;
		border: 1px solid #000;
		position: relative;
		cursor: not-allowed;
		justify-content: center;
		align-items: center;
		border-radius: 2px;
		box-sizing: border-box;
		transition: background-color 0.3s, border-color 0.3s;
	}
	.custom-checkbox input[type="checkbox"]:disabled + span {
		opacity: 1;
	}
	.custom-checkbox input[type="checkbox"]:checked + span {
		background-color: #007bff;
		border-color: #007bff;
	}
	
	.custom-checkbox input[type="checkbox"]:checked + span::after {
		content: '\2714';
		font-size: 12px;
		color: white;
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
	}
	.custom-checkbox input[type="checkbox"]:disabled:checked + span::after {
		content: '\2714';
		font-size: 10px;
		color: white;
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
	}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard'); ?>
            <?php if ($this->session->flashdata("status_msg") != null){
                echo "<span style='color:green;'>" . json_encode($this->session->flashdata("status_msg")). "</span>"; 
            }?>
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
			<div class="tab-content">
				<div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator", "administratorpseudo","checkerpseudo", "validatorpseudo"])){ echo "active"; } ?>" id="tab_1">
                	<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                    	<?php $this->load->view("dashboard/form-control"); ?>
						<div id="loader"></div>
						<div style="display:none;" id="myDiv" class="animate-bottom">
							<form id="global-checkboxes-form" method="post" action="">
								<input type="submit" id="Idform_submit" value="submit"class="hide"/>
								<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							
								<table id="example" class="table table-striped">
									<thead>
										<tr>
											<th></th>
											<th><?php echo trans('registration_study_code'); ?></th>
											<th><?php echo trans('registration_study_name'); ?></th>
											<th><?php echo trans('som_totale_avance_reçu'); ?></th>
											<th><?php echo trans('som_totale_prestation_reçu'); ?></th>
											<th><?php echo trans('som_restante_avant_limite_to'); ?></th>
											<th><?php echo trans('avance_fond_appele'); ?></th>
											<th><?php echo trans('som_facture_faite'); ?></th>
											<th><?php echo trans('montant_contrat'); ?></th>
											<th><?php echo trans('fond_restant_commande'); ?></th>
											<th><?php echo trans('demande_co'); ?></th>
											<th><?php echo trans('tresorie_jourj'); ?></th>
											<th><?php echo trans('tresorie_futur'); ?></th>
											<th><?php echo trans('date_modification'); ?></th>
											<th><?php echo trans('demande_fond_nonpaye'); ?></th>
											<th><?php echo trans('retard_fond'); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php $i=0; foreach($data_budget_surveillance as $bg=>$value){ ?>
											<tr>
												<td>
													<label class="custom-checkbox">
														<input type="checkbox" class="checkboxes" id="checkbox_<?php echo $value['id']; ?>" name="checkbox[]" value="<?php echo $value['id']; ?>" disabled style="opacity: 1 !important; background-color: #fff !important; border: 1px solid #000 !important;"/>
														<span>&nbsp</span>
													</label>
												</td>
												<td><?php echo $value['code'];?></td>
												<td><?php echo $value['nomEtude'];?></td>
												<td><?php echo number_format($value['sum_montant_reel_recu'], 2, '.', '');?></td>
												<td><?php echo number_format($value['sum_montant_reel_recu_p'], 2, '.', '');?></td>
												<td><?php echo number_format($value['som_restante_avant_limite_to'], 2, '.', '');?></td>
												<td><?php echo number_format($value['sum_avance'], 2, '.', '');?></td>
												<td><?php echo number_format($value['sum_prestation'], 2, '.', '');?></td>
												<td><?php echo number_format($value['montant_contrat'], 2, '.', '');?></td>
												<?php if ($value['fond_restant_contrat'] < ($value['sum_previ_rembourse_5mois'] / 2)) { ?>
													<td style="font-weight:bold;"><?php echo number_format($value['fond_restant_contrat'], 2, '.', '');?></td>
												<?php } else{ ?>
													<td><?php echo number_format($value['fond_restant_contrat'], 2, '.', '');?></td>
												<?php }?>
													<?php
													if ($value['fond_restant_contrat']< ($value['sum_previ_rembourse_5mois']/2)) {?>
														
														<td style="font-weight:bold"><?php echo 'URGENT';?></td>
														<?php } elseif ($value['fond_restant_contrat']<$value['sum_previ_rembourse_5mois']) { ?>
															<td><?php echo 'OUI';?></td>
														<?php } else { ?>
														<td><?php echo 'NON';?></td>
													<?php } ?>
												
												<td><?php echo number_format($value['tresorerie_j'], 2, '.', '');?></td>
												<td><?php echo number_format($value['tresorerie_f'], 2, '.', '');?></td>
												<td><?php echo $value['date_maj_budget']; ?></td>
												<td><?php echo number_format($value['fond_non_payer'], 2, '.', '');?> </td>
												<td><?php echo $value['nbr_retard']." ".trans('jour')?> </td>
												
											</tr>
										<?php $i=$i+1; } ?>
									</tbody>
								</table>
							</form>
						</div>
					</div>
					
					<div id="dialogeexportFile" style="display: none;" align="center"  >
							<p><?php echo trans("patienter") ?></p>
					</div>
				</div>
			</div>
		</div>
		<!-- Fin Custom Tabs -->
	</section>
	<!-- Debut Main content -->
	<a id="dowload_excelBudget_surveillance" href="" download="" style="display:none;"></a>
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
		
    var usr = $('#usr-role').text() ;
    
	//- Modifier libellé pagination -//
    function pagination_label() { 
        $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
        $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found_standart'); ?>');
        var info = $('.dataTables_info').text();
        var infos = info.split(" ");
        var nb_infos = infos.length ;
        if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_study'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('study_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
        else { $('.dataTables_info').html('<?php echo trans('all_study'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('facture_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
    }
	var tbl = $('#example');
    //- Option du datatable -//
    var table = $('#example').DataTable( {
	    
        responsive: true, // Activer le mode responsive
        lengthChange: false,
        autoWidth: false,
		pageLength: 30,
        buttons: [
            { //extend: 'excelHtml5', exportOptions: { columns: ':visible' },
			text: 'Excel',
                action: function () {
					var data_etude=[];
					var rowData = table.rows( { selected: true } ).data();
					for (var i=0; i < rowData.length;i++){
						var data_etude_current={};
					    data_etude_current= {'codeEtude': rowData[i][1],
											'nomEtude': rowData[i][2],
											'som_totale_avance_reçu': rowData[i][3],
											'som_totale_prestation_reçu': rowData[i][4],
						  					'som_restante_avant_limite_to': rowData[i][5],
											'avance_appel_fond': rowData[i][6],
											'facturation_faite': rowData[i][7],
						  					'montant_contrat': rowData[i][8],
						  					'fond_restant_commande':rowData[i][9],
											'demande_co': rowData[i][10],
											'tresorie_j': rowData[i][11],
											'tresorie_f': rowData[i][12],
											'date_modification': rowData[i][13],
											'demande_fond_nonp': rowData[i][14],
											'retard_demande_fond': rowData[i][15]};

					   data_etude.push(data_etude_current);
					}
					var dem = JSON.stringify(data_etude);
					$("#dialogeexportFile").dialog({
						closeOnEscape: false,
							modal: true,
							title: "<?php echo trans('traitement_fichier');?>",
							minHeight: 50,
							open: function(event, ui) {
								$(".ui-dialog-titlebar").hide();
								$(".ui-dialog-titlebar-close").hide();
							}
						});
					$.ajax({
						type:'POST',
						url:"<?php echo site_url('ExportBudget/extractExcelBudget_surveillance');?>",
						data:{'data':JSON.stringify(data_etude)},
     					dataType:'json',
						success:function(data){
							setTimeout(function(){
								$('#dialogeexportFile').dialog("close");
							}, 2000);
							var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(data.name)+'&filePathParent='+encodeURIComponent(data.filePathParent)+'&filePathChild='+encodeURIComponent(data.filePathChild);
							window.location.href = downloadUrl;
											
						}
					});
                }
    		},
            {
				text: 'PDF',
                action: function () {
					var data_etude=[];
					var rowData = table.rows( { selected: true } ).data();
					for (var i=0; i < rowData.length;i++){
						var data_etude_current={};
					    data_etude_current= {'codeEtude': rowData[i][1],
											'nomEtude': rowData[i][2],
											'som_totale_avance_reçu': rowData[i][3],
											'som_totale_prestation_reçu': rowData[i][4],
						  					'som_restante_avant_limite_to': rowData[i][5],
											'avance_appel_fond': rowData[i][6],
											'facturation_faite': rowData[i][7],
						  					'montant_contrat': rowData[i][8],
						  					'fond_restant_commande':rowData[i][9],
											'demande_co': rowData[i][10],
											'tresorie_j': rowData[i][11],
											'tresorie_f': rowData[i][12],
											'date_modification': rowData[i][13],
											'demande_fond_nonp': rowData[i][14],
											'retard_demande_fond': rowData[i][15]};

					   data_etude.push(data_etude_current);
					}
					var dem = JSON.stringify(data_etude);
					$("#dialogeexportFile").dialog({
						closeOnEscape: false,
							modal: true,
							title: "<?php echo trans('traitement_fichier');?>",
							minHeight: 50,
							open: function(event, ui) {
								$(".ui-dialog-titlebar").hide();
								$(".ui-dialog-titlebar-close").hide();
							}
						});
					$.ajax({
						type:'POST',
						url:"<?php echo site_url('ExportBudget/extractPdfBudget_surveillance');?>",
						data:{'data':JSON.stringify(data_etude)},
     					dataType:'json',
						success:function(data){
							setTimeout(function(){
								$('#dialogeexportFile').dialog("close");
							}, 2000);
							var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(data.name)+'&filePathParent='+encodeURIComponent(data.filePathParent)+'&filePathChild='+encodeURIComponent(data.filePathChild);
							window.location.href = downloadUrl;
											
						}
					});
                }
			},
            'colvis'
        ],
		select:true,
		select: {
            style: 'multi'
        },
        searchHighlight: true,
        searchPane: {
            container: '.searchPanes',
            threshold: 0,
			columns: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15]
        },
        language: {
			select: {
				rows: {
				_: "%d <?php echo trans('selected_rows') ?>"
				}
			},
			"lengthMenu": "<?php echo trans('display') ?> _MENU_ <?php echo trans('entries') ?>",  sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" ></i>', searchPlaceholder: "<?php echo trans('search'); ?>"
		},
        paging : true,
        drawCallback: function () {
			var api = this.api();
			pagination_label();
		},
		"order": [],
        columnDefs: [ { "orderable": false, "targets": 0 } ,{ type:"stringnum" , targets: [1,2] },{ type:"num" , targets: [3,4,5,6,7,8,9,11,12,14] },{ type:"date-tim" , targets: 13 }]
    } );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    //table.buttons().container().insertBefore( '#boutontbl');
   
   	const referenceDiv = document.querySelector('.fg-toolbar');
	const newDiv = document.createElement('div');
	newDiv.id = 'boutontbl';
	referenceDiv.insertAdjacentElement('afterend', newDiv);
    table.buttons().container().appendTo('#boutontbl');
	$("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" ></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>');
	
    //- Ajouter un bouton pour le filre avancé -//
    //- Afficher les filtres après clic sur le bouton filtre avancé -//
    $('#btn-filtre-avance').click(function(){
        $('#filtre-avance').slideToggle('fast');
    });

	//- Selection ligne après clic -//
	$('#example').on('click', 'tr', function(e) {
			
		var dataselected = table.rows({selected:  true}).data();
		var data = table.row( this ).data();
		if (data) {
			var dmd = data[0];
			var checkbox = $(this).find('.checkboxes');
			checkbox.prop('checked', !checkbox.prop('checked'));
		}
			
	});
	var datepickerHtml = `
    <div class="datepicker-wrapper" id="date_picker_menu">
		<div>
			<label for="datePurchaseOrder" id="label_date"><?php echo trans('date_etat_budgetaire');?></label>
        </div>
      <div class="input-group date" style="width: auto;">
        <div class="input-group-addon">
          <i class="fa fa-calendar"></i>
        </div>
        <input type="text" value="<?php echo $dateBudget;?>" data-date-format="dd/mm/yyyy" class="form-control pull-right datepicker" id="date" name="date" autocomplete="on" required="required" readonly>
      </div>
    </div>
  `;
	$('.dataTables_filter').append(datepickerHtml);

	function getCurrentDate() {
        var today = new Date();
        var day = String(today.getDate()).padStart(2, '0');
        var month = String(today.getMonth() + 1).padStart(2, '0'); // Les mois commencent à 0 en JavaScript
        var year = today.getFullYear();
        return day + '/' + month + '/' + year;
    }
	$('#date').on('blur', function() {
        if ($(this).val() === '') {
            $(this).val(getCurrentDate());
			document.getElementById('Idform_submit').click();
        }
    });
	
	$('#date').on('change', function() {
		document.getElementById('Idform_submit').click();
    });

		
});
	//- Selection toutes les ligne après clic sur case à cocher toutes-//
	function selectAll(){
		var tables = $('.dataTable').DataTable()
		var cases = document.getElementById("trigger1-all-checkboxes");
		var total = parseFloat("0.00");
		if (cases.checked == true){
			tables.rows().select();
			total = tables.column(11).data().sum();
		}else{
			tables.rows().deselect();
		}
		var span = document.getElementById("idtotal");
			span.textContent = total;
			document.getElementById("idtotalselected").value =total;
	}
</script>
<?php $this->load->view('footer'); ?>