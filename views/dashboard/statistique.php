<?php $this->load->view('header'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?php echo trans('statistic'); ?><?php echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; ?>
        </h1>
    </section>
    <section class="content">
        <div class="nav-tabs-custom">
            <?php $user_role = $user["role"]; ?>
            <?php $this->load->view("dashboard/navigation"); ?>
            <div class="tab-content">
                <div class="tab-pane <?php if(in_array($user_role, ["administrator"])){ echo "active"; } ?>" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:auto; width: auto;">
                        <?php //$this->load->view("dashboard/form-control"); ?>
							<div class="form-group">
                                <div class="row">
								<div class="col-xs-6">
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
                                        <thead>
                                        <tr>
										 <th><input type="checkbox" id="trigger-all-checkboxes" /></th>
									<th align="center">Tous<input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
											<th>
                                                Patient
                                            </th>
											<th>
                                                <?php echo trans('nb_demande'); ?>
                                            </th>
											<th>
                                                <?php echo trans('nb_corrige'); ?>
                                            </th>
											<th>
                                                <?php echo trans('mois'); ?>
                                            </th>
											
                                            <th>
                                                <?php echo trans('annee'); ?>
                                            </th>
											<th>
                                                <?php echo trans('%erreur'); ?>
                                            </th>
                                           </tr>
                                        </thead>
										<tbody>
                                            <?php foreach($all as $stat): ?>
                                                <tr>
													<td>
													<input type="checkbox" class="checkboxes" name="checkbox[]" value="<!-?php echo $mods->id; ?>" />
													</td>
													<td>
                                                
                                            </td>
													<td>
													<?php 
													//echo $stat->id_patient;
													$ci = &get_instance();
													$ci->load->model('User');
													$usr = $ci->user->getById($stat->id_patient);
													echo $usr->nom." ".$usr->prenom;													
													?>
													</td>
													<td><?php echo $stat->nb_demande; ?></td>
													<td><?php echo $stat->nb_corrige;?></td>
													<td><?php 
													if ($stat->mois=='1') echo trans('janv');  
													 elseif ($stat->mois=='2') echo trans('fev'); 
													 elseif ($stat->mois=='3') echo trans('mars'); 
													 elseif ($stat->mois=='4') echo trans('avr');
													 elseif ($stat->mois=='5') echo trans('mai');
													 elseif ($stat->mois=='6') echo trans('juin');
													 elseif ($stat->mois=='7') echo trans('juil');
													 elseif ($stat->mois=='8') echo trans('aout');
													 elseif ($stat->mois=='9') echo trans('sept');
													 elseif ($stat->mois=='10') echo trans('oct');
													 elseif ($stat->mois=='11') echo trans('nov');
													 elseif ($stat->mois=='12') echo trans('dec');
													?></td>
													<td><?php echo $stat->annee; ?></td>
													<td><?php
													echo ($stat->nb_corrige * 100)/ $stat->nb_demande ;
													?></td>   
                                                </tr>
                                            <?php endforeach; ?>
										 </tbody>
                                
											</table>
                                <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                        <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
								<input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
						
                    </div>
                
				
				<div class="col-xs-6">
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example1" class="table table-striped">
                                        <thead>
                                        <tr>
										 <th><input type="checkbox" id="trigger-all-checkboxes" /></th>
									<th align="center">Tous<input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
                                    <th>
                                                <?php echo trans('verificator'); ?>
                                            </th>
											<th>
                                                <?php echo trans('nb_demande'); ?>
                                            </th>
											<th>
                                                <?php echo trans('nb_corrige'); ?>
                                            </th>
											<th>
                                                <?php echo trans('mois'); ?>
                                            </th>
											
                                            <th>
                                                <?php echo trans('annee'); ?>
                                            </th>
											<th>
                                                <?php echo trans('%erreur'); ?>
                                            </th>
                                           </tr>
                                        </thead>
										<tbody>
                                            <?php foreach($allV as $stat): ?>
                                                <tr>
													<td>
													<input type="checkbox" class="checkboxes" name="checkbox[]" value="<!-?php echo $mods->id; ?>" />
													</td>
													<td>
                                                
                                            </td>
													<td>
													<?php 
													//echo $stat->id_patient;
													$ci = &get_instance();
													$ci->load->model('User');
													$usr = $ci->user->getById($stat->id_verificateur);
													echo $usr->nom." ".$usr->prenom;													
													?>
													</td>
													<td><?php echo $stat->nb_demande; ?></td>
													<td><?php echo $stat->nb_corrige;?></td>
													<td><?php 
													if ($stat->mois=='1') echo trans('janv');  
													 elseif ($stat->mois=='2') echo trans('fev'); 
													 elseif ($stat->mois=='3') echo trans('mars'); 
													 elseif ($stat->mois=='4') echo trans('avr');
													 elseif ($stat->mois=='5') echo trans('mai');
													 elseif ($stat->mois=='6') echo trans('juin');
													 elseif ($stat->mois=='7') echo trans('juil');
													 elseif ($stat->mois=='8') echo trans('aout');
													 elseif ($stat->mois=='9') echo trans('sept');
													 elseif ($stat->mois=='10') echo trans('oct');
													 elseif ($stat->mois=='11') echo trans('nov');
													 elseif ($stat->mois=='12') echo trans('dec');
													?></td>
													<td><?php echo $stat->annee; ?></td>
													<td><?php
													echo ($stat->nb_corrige * 100)/ $stat->nb_demande ;
													?></td>   
                                                </tr>
                                            <?php endforeach; ?>
										 </tbody>
                                
											</table>
                                <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                        <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
								<input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
						
                    </div>
                </div>
				</div>
            </div>
        </div>
		</div>
            </div>
        </div>
    </section>
</div>
<!-- Datatable by Frederic smartelia -->
<script type="text/javascript">

    $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
    
    //- Ajout libelé et uniter de prix -//
    function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;">TOTAL : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".trans ("in_euros").")"; ?></span>');}

	//- Modifier libellé pagination -//
    function pagination_label() { 
        $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
        $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
        var info = $('.dataTables_info').text();
        var infos = info.split(" ");
        var nb_infos = infos.length ;
        if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
        else { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
    }

    //- Option du datatable -//
    var table = $('#example').DataTable( {
        lengthChange: false,
		pageLength: 50,
        buttons: ['excel', 'pdf'],
        buttons: [
            { extend: 'excelHtml5', exportOptions: { columns: ':visible'}}, 
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3,4,5,6], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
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
            columns:[2,3,4,5,6,7]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () { var api = this.api(); $( api.table().footer() ).html( '<tr><td colspan="7">'+ api.column( 5, {page:'current'} ).data().sum() ) +'</td></tr>' ; update_count(); pagination_label(); },
        columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [0,5,6] }, { type:"num" , targets: 1 }]
    } );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table.buttons().container().insertBefore( '#example');

    //- Ajouter un bouton pour le filre avancé -//
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>');
    
    //- Afficher les filtres après clic sur le bouton filtre avancé -//
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
    });

 $('#example').on('click', 'tr', function(e) {
    	
    	var dataselected = table.rows({selected:  true}).data();
		var data = table.row( this ).data();
		var dmd = data[2];
		//alert(dmd);
		var total = parseFloat("0.00");
	
		total = parseFloat(data[11]);
		
    	for (var i=0; i < dataselected.length;i++){
        	//alert(dataselected[i][2]);
        	if(dmd == dataselected[i][2]){
            	total = total - parseFloat(dataselected[i][11]);
        	}else{
        		total = total + parseFloat(dataselected[i][11]);
            }
         }
    	
    	
    	var span = document.getElementById("idtotal");
    	 span.textContent = total;
    	 document.getElementById("idtotalselected").value =total.toFixed(2);
    	 
  	}
    );
    

} );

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
<script type="text/javascript">

    $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
    
    //- Ajout libelé et uniter de prix -//
    function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;">TOTAL : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".trans ("in_euros").")"; ?></span>');}

	//- Modifier libellé pagination -//
    function pagination_label() { 
        $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
        $('#example1 tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
        var info = $('.dataTables_info').text();
        var infos = info.split(" ");
        var nb_infos = infos.length ;
        if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
        else { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
    }

    //- Option du datatable -//
    var table1 = $('#example1').DataTable( {
        lengthChange: false,
		pageLength: 50,
        buttons: ['excel', 'pdf'],
        buttons: [
            { extend: 'excelHtml5', exportOptions: { columns: ':visible'}}, 
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3,4,5,6], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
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
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () { var api = this.api(); $( api.table1().footer() ).html( '<tr><td colspan="7">'+ api.column( 5, {page:'current'} ).data().sum() ) +'</td></tr>' ; update_count(); pagination_label(); },
       columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [0,5,6] }, { type:"num" , targets: 1 }]
    } );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table1.buttons().container().insertBefore( '#example1');

    //- Ajouter un bouton pour le filre avancé -//
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>');
    
    //- Afficher les filtres après clic sur le bouton filtre avancé -//
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
    });

 $('#example1').on('click', 'tr', function(e) {
    	
    	var dataselected = table1.rows({selected:  true}).data();
		var data = table1.row( this ).data();
		var dmd = data[2];
		//alert(dmd);
		var total = parseFloat("0.00");
	
		total = parseFloat(data[11]);
		
    	for (var i=0; i < dataselected.length;i++){
        	//alert(dataselected[i][2]);
        	if(dmd == dataselected[i][2]){
            	total = total - parseFloat(dataselected[i][11]);
        	}else{
        		total = total + parseFloat(dataselected[i][11]);
            }
         }
    	
    	
    	var span = document.getElementById("idtotal");
    	 span.textContent = total;
    	 document.getElementById("idtotalselected").value =total.toFixed(2);
    	 
  	}
    );
    

} );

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
<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>