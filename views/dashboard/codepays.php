<?php $this->load->view('header'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard'); ?>
            <?php if ($this->session->flashdata("status_msg") != null){
                echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; 
            }?>
        </h1>
    </section>
    <section class="content">
        <div class="nav-tabs-custom">
        <?php $user_role = $user["role"]; ?>
        <?php $this->load->view("dashboard/navigation"); ?>
                <ul class="nav nav-tabs">
					<li><a href="<?php echo site_url("GroupeEtude/groupe_etude"); ?>" data-toggle="tab1"><?php echo trans('groupe'); ?></a></li>
					<li><a href="<?php echo site_url("dashboard/clients"); ?>" data-toggle="tab1"><?php echo trans('list_study'); ?></a></li>				
					<li><a href="<?php echo site_url("dashboard/nature_de_depense"); ?>" data-toggle="tab1"><?php echo trans('nature_of_expense'); ?></a></li>	
					<li class="active"><a href="<?php echo site_url("CodePays/code_pays"); ?>" data-toggle="tab"><?php echo trans('pays_code'); ?></a></li>
				</ul>
        <div class="tab-content">
            <div class="tab-pane <?php if(in_array($user_role, ["administrator","administratorpseudo"])){ echo "active"; } ?>" id="tab_1">
                <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                    <?php $this->load->view("dashboard/form-control"); ?>
                    <div style="margin-top:-10px; margin-bottom:10px;">
                        <a class="btn btn-primary btn-sm" id="btn-2" href="<?php echo site_url("CodePays/ajoutcodepays"); ?>"><i class="fa fa-plus"></i>&nbsp;&nbsp; <?php echo trans('create'); ?></a>
                    </div>
					<form id="global-checkboxes-form" method="post" action="">
						<input type="submit" id="Idform_submit" value="submit"class="hide"/>
						<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>	
							<table id="example" class="table table-striped">
                                <thead>
								
									<tr>
										<th  id=""><input type="checkbox" id="trigger-all-checkboxes" /></th>
										
										<!-- 2 -->
										<th id=""><?php echo trans('symboleRib'); ?></th>
										<!-- 3 -->
										<th id=""><?php echo trans('nombre_Rib'); ?></th>
										<!-- 4 -->
										<th id=""><?php echo trans('nombre_Bic'); ?></th>
										<!-- 5 -->
										<th id=""><?php echo trans('nombre_Phone'); ?></th>
										<!-- 6 -->
										<th id="" style="width: 8%;text-align: center;"><?php echo trans('action'); ?></th>

										
									</tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($codePay as $codePays) : ?>
                                        <tr>
                                            <td>
                                                <?php echo $codePays->id; ?> 
                                            </td>
                                            <td>
                                                <?php echo $codePays->symbole_RIB; ?>
                                            </td> 
                                            <td>
                                                <?php echo $codePays->nombre_RIB; ?>
                                            </td> 
                                            <td>
                                                <?php echo $codePays->nombre_BIC; ?>
                                            </td> 
                                            <td>
                                                <?php echo $codePays->nombre_Tel; ?>
                                            </td> 
                                            <td>
                                            <a type="button" class="btn btn-block btn-primary" 
                                                href="<?php echo site_url('codePays/modifiercodepays/' .$codePays->id); ?>">
                                                    <i class="fa fa-edit"></i> <?php echo trans('update'); ?>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
					</form>
                        </div>
						
                        <!-- /.box-body -->
                    </div>
					
                        <div id="dialogeexportFile" style="display: none;" align="center"  >
							<p><?php echo trans("patienter"); ?></p>
						</div>
                    <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
            </div>
            <!-- nav-tabs-custom -->
        </section>
</div>

<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
<script type="text/javascript">


function pagination_label() { 
    $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');
    $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
    $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');

    // Récupérer le texte généré par DataTables
    var info = $('.dataTables_info').text();

    // Vérification et ajustement du texte pour les cas "filtered from"
    if (info.includes("filtered from") || info.includes("filtrées sur")) {
        var infos = info.match(/\d+/g); // Extraire tous les nombres
        if (infos && infos.length >= 3) {
            var displayedStart = infos[0];
            var displayedEnd = infos[1];
            var filteredTotal = infos[2];
            var totalEntries = infos[3];

            $('.dataTables_info').html(
                '<?php echo trans('all_nature'); ?> : <strong>' + totalEntries + '</strong> | ' +
                '<?php echo trans('search_result'); ?> : <strong>' + filteredTotal + '</strong> | ' +
                '<?php echo trans('nature_affiche'); ?> : <strong>' + displayedStart + '</strong> <?php echo trans('jusqua'); ?> <strong>' +  displayedEnd+ '</strong>'
            );
        }
    } else {
        var infos = info.match(/\d+/g); // Extraire tous les nombres
        if (infos && infos.length >= 2) {
            var displayedStart = infos[0];
            var displayedEnd = infos[1];
            var totalEntries = infos[2];

            $('.dataTables_info').html(
                '<?php echo trans('all_nature'); ?> : <strong>' + totalEntries + '</strong> | ' +
                '<?php echo trans('nature_affiche'); ?> : <strong>' + displayedStart + '</strong> <?php echo trans('jusqua'); ?> <strong>' + displayedEnd + '</strong>'
            );
        }
    }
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
			if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_codepays'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('codepays_etude_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
			else { $('.dataTables_info').html('<?php echo trans('all_codepays'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('codepays_etude_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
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
									data_current= {'symboleRib': rowData[i][1],
													'nombre_Rib': rowData[i][2],
													'nombre_Bic': rowData[i][3],
													'nombre_Phone': rowData[i][4]
									}
								data.push(data_current);
								}
								var dem = JSON.stringify(data);
								$.ajax({
											type:'POST',
											url:"<?php echo site_url('codePays/extractExcel');?>",
											data:{'data':dem},
											dataType:'json',
											success:function(datas){ console.log(datas);
												if (datas.status) {
													setTimeout(function(){
															$('#dialogeexportFile').dialog("close");
													}, 2000);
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
							extend: 'pdfHtml5',
							footer: true,  
							exportOptions: { 
								columns: [ 1,2, 3,4], 
								modifier: { selected: true } 
							}, 
							orientation: 'landscape', 
							pageSize: 'LEGAL',
							customize: function (doc) {
								doc.content.splice(0, 1, {
									text: "<?php echo trans('adresse_pdf');?>",
									fontSize: 18,
									alignment: 'center',
									margin: [0, 0, 0, 12]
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
				columns:[1,2,3,4]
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



</script>
			
<?php $this->load->view('footer'); ?>