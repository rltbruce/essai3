<?php $this->load->view('header'); ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>
                <?php echo trans('dashboard'); ?>
            </h1>
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Custom Tabs -->
            <div class="nav-tabs-custom">
                <!-- User role -->
                <?php $user_role = $user["role"]; ?>
                <!-- End User role --> 

                <!-- Navigation -->
                <?php $this->load->view("dashboard/navigation"); ?>
                <!-- End Navigation -->


                <div class="tab-content">
                    <!-- fiche 130 -->
                    <!-- <div class="tab-pane < ?php if (in_array($user_role, ["administrator", "checker", "validator", "labo"])) {echo "active";} ?>" id="tab_1"> -->
                    <div class="tab-pane <?php if (in_array($user_role, ["administrator", "administratorpseudo"])) {echo "active";} ?>" id="tab_1">
                        <!-- /.box-header -->
                        <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">
                            <!-- Form control -->
                            <?php $this->load->view("dashboard/form-control"); ?>
                            <!-- End Form control -->
						<form id="global-checkboxes-form" method="post" action="">
						<?php
                            
								$this->load->view("dashboard/multiple-checkbox");
							?>
                            <div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
                                <!--?php if ("labo" === $user_role): ?>-->
                                    <thead>
									<tr>
                                        <th><input type="checkbox" id="trigger-all-checkboxes" /></th>
									<th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
                                    <th> <?php echo trans('study'); ?> </th>
                                        <th>
                                            <!--?php filter_like_excel(trans('study'), "code", "codeEtude", $rejected_demands, $all_demands); ?>-->
                                        <?php echo "Labo"; ?>
										</th>
										
									 
										<!--<th>Etude <?php sort_icon("code"); ?></th>-->
                                        <!--<th>Initiales <?php sort_icon("initialesPatient"); ?></th>-->
                                        <!--<th>N° Patient <?php sort_icon("noPatient"); ?></th>-->
                                        <!--<th>N° Centre <?php sort_icon("noCentre"); ?></th>-->
                                        <!--<th>Patient <?php sort_icon("nom"); ?></th>-->
                                        <!--<th>Date de la visite <?php sort_icon("date"); ?></th>-->
                                        <!--<th>Nature de la dépense <?php sort_icon("nature"); ?></th>-->
                                        <!--<th>Montant <?php sort_icon("cout"); ?></th>-->
                                        <!--<th>Statut</th>-->
                                        <!--<th>Date de réception</th>-->
                                        <!--<th>Date de refus</th>-->
                                        <!--<th style="width: 40px">Action</th>-->
                                    </tr>
                                <!--?php else: ?>-->
                                   </thead>
								<tbody>
								

                                <?php
                                $arr_montant = array();
								//if(!empty($all_the_demands)) : foreach($all_the_demands as $dem):
                                
                                if(!empty($alletude)) : foreach($alletude as $etude):
                                //array_push($arr_montant, $dem->cout);
                                    ?>

                                    <?php
                                    if (isset($_GET["query"])) {
                                        $etude->code = highlight($etude->code, $_GET["query"]);
                                        
                                    }
                                    ?>

                                    <tr>
                                        <td>
                                                <input type="checkbox" class="checkboxes" name="checkbox[]"
                                                       value="<?php echo $etude->id; ?>"/>
                                            </td>
                                            <!-- 1 prime -->
											<td>
                                                
                                            </td>
                                        <?php $euros = "labo" === $user_role ? " (".trans('in_euros').")" : " (en euros TTC)" ?>
                                        <td>
										<?php echo $etude->code; ?>
										</td>
										<td>
										
                                           <?php echo $etude->labo; ?>
                                        </td>
                                        
									
                                    </tr>
                                <?php endforeach; endif; ?>
								
								</tbody>
                            
                                   <?php 
							 $colplus = 0;
							 if ($user_role == "checker"): 
							 $colplus = 0; 
							 elseif ($user_role == "labo"): 
							 $colplus = 0;
							 elseif ($user_role == "administrator"):
							 $colplus = 0;
                             /* fiche 130 */
							 elseif ($user_role == "administratorpseudo"):
							 $colplus = 0;
							 elseif ($user_role == "validator"):
							 $colplus = 0;
							 endif;?>
                            <tfoot>
                                        <tr>
                                            <?php for ($i = 0; $i < 4+$colplus; $i++) { echo "<td></td>";} ?>
                                        </tr>
                            </tfoot>
							</table>
							<input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
						</form>
                        </div>
                        <!-- /.box-body -->
                    </div>
                    <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
            </div>
            <!-- nav-tabs-custom -->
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
        if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_study'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('study_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
        else { $('.dataTables_info').html('<?php echo trans('all_study'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('study_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
    }

    //- Option du datatable -//
    var table = $('#example').DataTable( {
        lengthChange: false,
		pageLength: 50,
        buttons: ['excel', 'pdf'],
        buttons: [
            { extend: 'excelHtml5', exportOptions: { columns: ':visible'}}, 
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
            'colvis'
        ],
        searchHighlight: true,
        searchPane: {
            container: '.searchPanes',
            threshold: 0,
			columns: [ 2, 3]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () { var api = this.api(); $( api.table().footer() ) ; pagination_label(); },
        columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [-1,2,3] }, { type:"num" , targets: 1 }]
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
<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>