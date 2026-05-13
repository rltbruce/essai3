<?php $this->load->view('header'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard'); ?>
            <!--?php if ($this->session->flashdata("status_msg") != null){
                echo "<span style='color:green;'>" . json_encode($this->session->flashdata("status_msg")). "</span>"; 
            }?-->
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
                <li ><a href="<?php echo site_url("budget/budgetAvance"); ?>"><?php echo trans('budget_avance'); ?></a></li>
				<li class="active"><a href="<?php echo site_url("budget/budget_facture"); ?>"><?php echo trans('budget_facture'); ?></a></li>
            </ul>
			<div class="tab-content">
				<div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator","administratorpseudo", "checkerpseudo", "validatorpseudo"])){ echo "active"; } ?>" id="tab1">
                	<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                    	<?php $this->load->view("dashboard/form-control"); ?>
						<div id="loader"></div>
						<div style="display:none;" id="myDiv" class="animate-bottom">
							<form id="global-checkboxes-form" method="post" action="">
								<input type="submit" id="Idform_submit" value="submit"class="hide"/>
								<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
								<table id="example" class="table table-striped">
									<thead>
									<tr style="background-color:darkmagenta;">
										<th colspan="5" style="background-color:darkmagenta;font-size:16;color:white"></th>
										<th colspan="7" style="background-color:darkmagenta;font-size:16;color:darkmagenta;">
											<select id="idEtude" name="idEtude" required onChange="javascript:document.getElementById('Idform_submit').click();" >
											<?php if($etude_Encours == 0) {?>
													<option value="0"><?php  echo "Veuillez choisir l'étude";?></option>
											<?php } ?>
													<?php
																
														foreach($etudes as $key => $value){
															
													?>
													<option value="<?php echo $value->id; ?>"  <?php if ($value->id == $etude_Encours) {echo "selected";}?>><?php echo $value->code.'  -  '.$value->nomEtude.'  -  '.$value->labo; ?></option>
													<?php
														}
													?>
											</select>
										</th>
										
									</tr>
										<tr>
																				
											<!-- 3 -->
											<th id=""><?php echo trans('study'); ?></th>
											<!-- 4 -->
											<th id=""><?php echo trans('title'); ?></th>
											<!-- 4 -->
											<th id=""><?php echo trans('libelle'); ?></th>
											<!-- 5 -->
											<th id=""><?php echo trans('numero_facture'); ?></th>
											<!-- 6 -->
											<th id=""><?php echo trans('montant_ttc_facture'); ?></th>
											<!-- 7 -->
											<th id=""><?php echo trans('date_envoie_facture'); ?></th>
											<!-- 8 -->
											<th id=""><?php echo trans('montant_recu'); ?></th>
											<th id=""><?php echo trans('montant_reel_recu_ttc'); ?></th>
											<!-- 9 -->
											<th id=""><?php echo trans('ecart'); ?></th>
											<!-- 10 -->
											<th id=""><?php echo trans('date_reception_montant'); ?></th>
											<th id=""><?php echo trans('montant_ht_facture'); ?></th>
											<th id=""><?php echo trans('action'); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php $i=0; foreach($responsee as $bg=>$value){ ?>
											<tr>
												
												<td><?php echo $value['nomEtude'];?></td>
												<td><?php echo $value['title'];?></td>
												<td><?php echo $value['libelle'];?></td>
												<td><?php echo $value['full_invoice_ref'];?></td>
												<td><?php echo $value['total_with_vat'];?></td>
												
												<td>
													<?php
															$dates       = new DateTime($value['invoiced_on']);
															$resultNow   = $dates->format('d/m/Y');
															echo $resultNow;
															?>
												</td>
												<td><?php echo $value['montant_recu'];?></td>
												<td><?php echo $value['montant_reel_recu']; ?></td>
												<td><?php echo $value['ecart'];?></td>
												<td>
													<?php 	if ($value['paid_on']) {
															$dates       = new DateTime($value['paid_on']);
															$resultNow   = $dates->format('d/m/Y');
															echo $resultNow;
														}else{
															echo '';
														}
															?>
												</td>
												<td><?php echo $value['total'];?></td>
												<td>
													<a type="button" class="btn btn-block btn-primary" href="<?php echo site_url('budget/editPrestation/' . $value['id']); ?>"><i class="fa fa-edit"></i> <?php echo trans('edit'); ?></a>
													<?php if($value["attachment_url"]): ?>
														<a type="button" target="_blank" class="btn btn-block btn-primary" href="<?= $value["attachment_url"] ?>"><i class="fa fa-eye"></i> <?= trans('show')." ".trans('pj'); ?></a>
													<?php endif ?>
												</td>
												
											</tr>
											
										<?php $i=$i+1; } ?>
									</tbody>
									<tfoot>
											<tr style="background-color:darkmagenta;">
												<td colspan="4" style="background-color:darkmagenta;font-size:16;color:white;"><span style="font-weight: bold;float: left !important"><?php echo trans('somme_total_facture_recu') ?>: <?php echo $somme_facture_recu ?></span>
												
												</td>
												<td colspan="8" style="background-color:darkmagenta;font-size:16;color:white;"><span style="font-weight: bold;float: left !important"><?php echo trans('somm_total_fact_prest') ?>: <?php echo $somm_total_fact_prest ?></span>
												
												</td>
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
	<a id="dowload_excel_budget" href="" download="" style="display:none;"></a>
	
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
        if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_facture'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('facture_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
        else { $('.dataTables_info').html('<?php echo trans('all_facture'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('facture_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
    }
	var tbl = $('#example');
    //- Option du datatable -//
    var table = $('#example').DataTable( {
		responsive: true,
		autoWidth: false,
        lengthChange: false,
		pageLength: 30,
        buttons: ['excel', 'pdf'],
        buttons: [
					{
						text:"Excel",
						action: function(){
							//var prestation ='<?//php echo json_encode($responsee);?>';
							var somme_facture_recu='<?php echo $somme_facture_recu ?>';
							var somm_total_fact_prest='<?php echo $somm_total_fact_prest ?>';
							var etude = $("#idEtude").val();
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
							//console.log(prestation);
							$.ajax({
										type:'POST',
										url:"<?php echo site_url('ExportBudget/extractExcelBudget_facture');?>", 
										data:{
											'idEtude':etude,
											'somme_facture_recu':somme_facture_recu,
											'somm_total_fact_prest':somm_total_fact_prest},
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
					text:"PDF",
						action: function(){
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
							var somme_facture_recu='<?php echo $somme_facture_recu ?>';
							var somm_total_fact_prest='<?php echo $somm_total_fact_prest ?>';
							var etude = $("#idEtude").val();
							console.log(etude);
							$.ajax({
										type:'POST', 
										url:"<?php echo site_url('ExportBudget/pdf_budget_facture');?>", 
										data:{'idEtude':etude,'somme_facture_recu':somme_facture_recu,'somm_total_fact_prest':somm_total_fact_prest},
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
            columns:[0,1,2,3,4,5,6,7,8]
        },
        language: {
select: {
rows: {
_: "%d <?php echo trans('selected_rows') ?>"
}
},
"lengthMenu": "<?php echo trans('display') ?> _MENU_ <?php echo trans('entries') ?>",  sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () {
			var api = this.api();
			pagination_label();
		},
        columnDefs: [{ type:"stringnum" , targets: [1,2] },{ type:"num" , targets: [3,5,6,8] },{ type:"date-eu" , targets: [4,7] }]
    } );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table.buttons().container().insertBefore( '#example');

    //- Ajouter un bouton pour le filre avancé -//
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>');
    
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
				var total = parseFloat("0.00");
			
				total = parseFloat(data[7]);
				
				for (var i=0; i < dataselected.length;i++){
					//alert(dataselected[i][2]);
					if(dmd == dataselected[i][0]){
						total = total - parseFloat(dataselected[i][7]);
					}else{
						total = total + parseFloat(dataselected[i][7]);
					}
				}
			}
		});
} );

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