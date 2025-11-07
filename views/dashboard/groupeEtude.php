<?php $this->load->view('header'); ?>
<style>
#filtreEtude{
	background-color:darkmagenta;
	font-size:16;
	color:white

}
#filtreEtude2{
	background-color:darkmagenta;
	font-size:16;
	color:darkmagenta;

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
                <li class="active"><a href="<?php echo site_url("GroupeEtude/groupe_etude"); ?>" data-toggle="tab"><?php echo trans('groupe'); ?></a></li>
				<li><a href="<?php echo site_url("dashboard/clients"); ?>" data-toggle="tab1"><?php echo trans('list_study'); ?></a></li>				
				<li><a href="<?php echo site_url("dashboard/nature_de_depense"); ?>" data-toggle="tab1"><?php echo trans('nature_of_expense'); ?></a></li>
            </ul>
			<div class="tab-content">
				<div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator","administratorpseudo", "checkerpseudo", "validatorpseudo"])){ echo "active"; } ?>" id="tab">
                	<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                    	<?php $this->load->view("dashboard/form-control"); ?>
						<div id="loader"></div>
						<div style="display:none;" id="myDiv" class="animate-bottom">
						<div style="margin-top:-10px; margin-bottom:10px; float: left;">
                            <a class="btn btn-primary btn-sm" id="btn-2" href="<?php echo site_url("GroupeEtude/ajoutGroupe_etude"); ?>"><i class="fa fa-plus"></i>&nbsp;&nbsp; <?php echo trans('create'); ?></a>
                        </div>
						<form id="global-checkboxes-form" method="post" action="">
							<input type="submit" id="Idform_submit" value="submit"class="hide"/>
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
								<thead>
								
									<tr>
										<th  id=""><input type="checkbox" id="trigger-all-checkboxes" /></th>
										
										<!-- 2 -->
										<th id=""><?php echo trans('nom_groupe'); ?></th>
										<!-- 3 -->
										<th id=""><?php echo trans('study'); ?></th>
										<!-- 4 -->
										<th id=""><?php echo trans('liste_objet_avance'); ?></th>
										<!-- 5 -->
										<th id="" style="width: 8%;text-align: center;"><?php echo trans('action'); ?></th>

										
									</tr>
								</thead>
								<tbody>
									<?php foreach($groupe as $key=>$value){ ?>
										<tr>
											<td><?php echo $value['id']; ?></td>
											<td><?php echo $value['nom'];?></td>
											<td>
												<?php foreach($value['etudes'] as $valuEtude){ ?>
													<span> <?php echo "- ".$valuEtude['code'] ?> </span><br>
												<?php } ?>
											</td>
											<td>
												<?php foreach($value['objetAvance'] as $valuobjetAvance){ ?>
													<span> <?php echo "- ".$valuobjetAvance['objet'] ?> </span><br>
												<?php } ?>
											</td>
											<td><a type="button" class="btn btn-block btn-primary" href="<?php echo site_url('GroupeEtude/editGroupe_etude/' . $value['id']); ?>"><i class="fa fa-edit"></i> <?php echo trans('edit'); ?></a></td>
											
											
										</tr>
										
									<?php } ?>
								</tbody>
								<tfoot>
									
								</tfoot>
							</table>
						</form>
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
	<a id="dowload_excel_budget" href="" download="" style="display:none;"> <span></span></a>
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
			//console.log(nb_infos);
			if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_groupe_etude'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('groupe_etude_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
			else { $('.dataTables_info').html('<?php echo trans('all_groupe_etude'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('groupe_etude_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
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
								var data=[];
								var rowData = table.rows( { selected: true } ).data();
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
								var data_current={};
								for (var i=0; i < rowData.length;i++){
									const code = [...rowData[i][2].matchAll(/<span>(.*?)<\/span>/g)];
									const codeEtude = code.map(match => match[1].trim()).join(' ');
									const objet = [...rowData[i][3].matchAll(/<span>(.*?)<\/span>/g)];
									const objetavance = objet.map(match => match[1].trim()).join(' ');
									data_current= {'nomGroupe': rowData[i][1],
													'codeEtude': codeEtude,
													'objet': objetavance
									}
								data.push(data_current);
								}
								var dem = JSON.stringify(data);
								$.ajax({
											type:'POST',
											url:"<?php echo site_url('groupeEtude/extractExcel');?>",
											data:{'data':dem},
											dataType:'json',
											success:function(datas){ //console.log(datas);
												if (datas.status) {
													setTimeout(function(){
															$('#dialogeexportFile').dialog("close");
													}, 2000);console.log('true');
													var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(datas.name)+'&filePathParent='+encodeURIComponent(datas.filePathParent)+'&filePathChild='+encodeURIComponent(datas.filePathChild);
													window.location.href = downloadUrl;
												}else{
													setTimeout(function(){
															$('#dialogeexportFile').dialog("close");
													}, 2000);
												}
																
											}
										});
							}
						},
						{
							text:"PDF",
							action: function(){
								
								var data=[];
								var rowData = table.rows( { selected: true } ).data();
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
								var data_current={};
								for (var i=0; i < rowData.length;i++){
									const code = [...rowData[i][2].matchAll(/<span>(.*?)<\/span>/g)];
									const codeEtude = code.map(match => match[1].trim()).join(' ');
									const objet = [...rowData[i][3].matchAll(/<span>(.*?)<\/span>/g)];
									const objetavance = objet.map(match => match[1].trim()).join(' ');
									data_current= {'nomGroupe': rowData[i][1],
													'codeEtude': codeEtude,
													'objet': objetavance
									}
								data.push(data_current);
								}
								var dem = JSON.stringify(data);
								$.ajax({
											type:'POST',
											url:"<?php echo site_url('groupeEtude/extractPdf');?>",
											data:{'data':dem},
											dataType:'json',
											success:function(datas){ //console.log(datas);
												if (datas.status) {
													setTimeout(function(){
															$('#dialogeexportFile').dialog("close");
													}, 2000);console.log('true');
													var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(datas.name)+'&filePathParent='+encodeURIComponent(datas.filePathParent)+'&filePathChild='+encodeURIComponent(datas.filePathChild);
													window.location.href = downloadUrl;
												}else{
													setTimeout(function(){
															$('#dialogeexportFile').dialog("close");
													}, 2000);
												}
																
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
				columns:[1,2,3]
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
			columnDefs: [ { visible: false , targets : 0 },{ type:"stringnum" , targets: [2,3] }]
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
	//- Calcule somme remboursé si mois or année change-//
	
</script>
<?php $this->load->view('footer'); ?>
