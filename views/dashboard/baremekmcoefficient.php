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
			<!--ul class="nav nav-tabs">
				<li class="active"><a href="<?php echo site_url("baremekm/baremekmcoefficient"); ?>"><?php echo trans('baremekmcoefficient'); ?></a></li>
                <li><a href="<?php echo site_url("baremekm/baremekmcv"); ?>" ><?php echo trans('baremekmcv'); ?></a></li>
            </ul-->
			<div class="tab-content">
				<div class="tab-pane <?php if(in_array($user_role, ["administrator","administratorpseudo"])){ echo "active"; } ?>" id="tab">
                	<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                    	<?php $this->load->view("dashboard/form-control"); ?>
						<div style="margin-top:-10px; margin-bottom:10px;">
                        	<a class="btn btn-primary btn-sm" href="<?php echo site_url("baremekm/createbaremekmcoefficient"); ?>"><i class="fa fa-plus"></i>&nbsp;&nbsp; <?php echo trans('create'); ?></a>
                    	</div>
						<form id="global-checkboxes-form" method="post" action="">
							<input type="submit" id="Idform_submit" value="submit"class="hide"/>
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
								<thead>
									<tr>
										<th><?php echo trans('tous'); ?> &nbsp<input type="checkbox" id="trigger-all-checkboxes" /></th>										
										
										<th><?php echo trans('annee'); ?></th>
										<!-- 2 -->	
										<th><?php echo trans('nombre_cheveaux'); ?></th>
										<!-- 3 -->
										<th><?php echo trans('km_5000'); ?></th>
										<th><?php echo trans('km_5000_addition'); ?></th>
										<th><?php echo trans('km_5000_20000'); ?></th>
										<th><?php echo trans('km_5000_20000_addition'); ?></th>
										<th><?php echo trans('km_20000'); ?></th>
										<th><?php echo trans('km_20000_addition'); ?></th>
										<th style="width:10%"><?php echo trans('action'); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php $i=0; foreach($baremekmcoefficient as $cv=>$value){ ?>
										<tr>
											<td align="center">
                                                <input   type="checkbox" class="checkboxes" id="checkbox_<?php echo $value->id; ?>" name="checkbox[]" value="<?php echo $value->id; ?>"/>                                            
											</td>
											<td>
                                                <?php echo $value->annee;?>
                                            </td>
											<td>
                                                <?php echo $value->nombre_cheveaux;?>
                                            </td>
											<td>
                                                <?php echo $value->km_5000;?>
                                            </td>
											<td>
                                                <?php echo $value->km_5000_addition;?>
                                            </td>
											<td>
                                                <?php echo $value->km_5000_20000;?>
                                            </td>
											<td>
                                                <?php echo $value->km_5000_20000_addition;?>
                                            </td>
											<td>
                                                <?php echo $value->km_20000;?>
                                            </td>
											<td>
                                                <?php echo $value->km_20000_addition;?>
                                            </td>
											<td>
                                                <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('baremekm/editbaremekmcoefficient/' . $value->id); ?>">
                                                    <i class="fa fa-edit"></i> <?php echo trans('button_modifier');?>
                                                </a>
												<!--button class="btn btn-block btn-danger btn-sm" onclick="javascript:confirmationSuppression();">
												<i class="fa fa-trash"></i>&nbsp<?php echo trans('button_supprimer');?>
												</button>                        
												<div style="display:none">													
													<a id="buttonSuppreCv" class="btn btn-block btn-danger btn-sm" href="<?php echo site_url('baremekm/supprimerbaremekmcoefficient/' . $value->id); ?>">
														<i class="fa fa-trash"></i> <?php echo trans('button_supprimer');?>
													</a>
												</div-->
																									
												<!--a id="buttonSuppreCv" class="btn btn-block btn-danger btn-sm" href="<?php echo site_url('baremekm/supprimerbaremekmcoefficient/' . $value->id); ?>" onclick="return confirmationSuppression()">
														<i class="fa fa-trash"></i> <?php echo trans('button_supprimer');?>
												</a-->
                                            </td>	
										</tr>
										
									<?php $i=$i+1; } ?>
								</tbody>
								<tfoot>
								</tfoot>
							</table>							
						</form>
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

    $(document).ready(function() {		
		var usr = $('#usr-role').text() ;
		//- Modifier libellé pagination -//
		function pagination_label() { 
			$('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
			$('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found_standart'); ?>');
			var info = $('.dataTables_info').text();
			var infos = info.split(" ");
			var nb_infos = infos.length ;
			if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_baremekm'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('baremekm_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
			else { $('.dataTables_info').html('<?php echo trans('all_baremekm'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('baremekm_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
		}
		var tbl = $('#example');
		//- Option du datatable -//
		var table = $('#example').DataTable( {
		
			lengthChange: false,
			pageLength: 30,
			buttons: ['excel', 'pdf'],
			buttons: [{ extend: 'excel', exportOptions: { columns: [ 1, 2],modifier: {
                    order: 'current',
                    page: 'all',
                    selected: true,
                } }, orientation: 'landscape', pageSize: 'LEGAL'
			},{ extend: 'pdfHtml5', exportOptions: { columns: [ 1, 2],modifier: {
                    order: 'current',
                    page: 'all',
                    selected: true,
                } }, orientation: 'landscape', pageSize: 'LEGAL'
			},'colvis'],
			select:true,
			select: {
				style: 'multi'
			},
			searchHighlight: true,
			searchPane: {
				container: '.searchPanes',
				threshold: 0,
				columns:[1,2]
			},
			language: {
                select: {
                rows: {
                _: "%d <?php echo trans('selected_rows'); ?>"
                }
            },
"lengthMenu": "<?php echo trans('display'); ?> _MENU_ <?php echo trans('entries'); ?>",  sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
			paging : true,
			drawCallback: function () { 
				var api = this.api(); 
				pagination_label(); 
			},
			//columnDefs: [ { visible: false , targets : 0 }]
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
				var id=dmd.split("\"");
				//console.log(d);
				var check = document.getElementById(id[5]);
		
				if (check.checked == true){
					check.checked = false;
				}else{
					check.checked = true;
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
		
	}
	function myFunction () {
		
	}
	function confirmationSuppression(){
		var message = "Etes-vous sûr de vouloir supprimer?"
		var resu = confirm(message);
		console.log(resu);
		/*if (resu==true) {
			document.getElementById('buttonSuppreCv').click(); 
		}*/
		return resu;
	}
</script>
<?php $this->load->view('footer'); ?>