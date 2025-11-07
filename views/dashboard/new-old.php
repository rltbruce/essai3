<?php $this->load->view('header'); ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>
                <?php echo trans('title_dashboard'); ?> <?php echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; ?>
            </h1>
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Custom Tabs -->
            <div class="nav-tabs-custom">
                <!-- User role -->
                <?php $user_role = $user["role"]; ?>
                <p id="usr-role" style="display: none;"><?php echo $user_role ; ?></p>
                <!-- End User role -->

                <!-- Navigation -->
                <?php $this->load->view("dashboard/navigation"); ?>
                <!-- End Navigation -->


                <div class="tab-content">
                    <div class="tab-pane <?php if (in_array($user_role, ["administrator", "checker", "patients"])) {
                        echo "active";
                    } ?>" id="tab_1">
                        <!-- /.box-header -->
                        <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">
                            <!-- Form control -->
                            <?php
                            $data['user_role'] = $user_role;

                            $this->load->view("dashboard/form-control", $data);

                            ?>

                            <!-- End Form control -->

                            <!-- Multiple checkbox -->

                            <!-- End Multiple checkbox -->

                            <form id="global-checkboxes-form" method="post" action="">
                                <?php
                                /*if ($user_role != "patients") { - By frederic smartelia*/
                                    $this->load->view("dashboard/multiple-checkbox");
                                /*}*/
                                ?>

                                <div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
                                <table id="example" class="table table-striped">
                                     <thead>
                                     <tr>
                                        <!-- 1. checkbox in head -->
                                        <th><input type="checkbox" id="trigger-all-checkboxes" /></th>
										<th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
                                        <!-- 1 prime -->
                                        <th ><?php echo trans('num_demand'); ?></th>

                                        <!-- 2. Code etudes -->
                                        <th>
                                            <?php /*filter_like_excel(trans('study'), "code", "codeEtude", $new_demands, $all_demands); */?>
                                            <?php echo trans('study' ); ?>
                                        </th>
                                       
                                        <!-- 3. Initiales patient -->
										<th>
                                           <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo trans('patient' ); ?> / <?php echo trans('demandeur' ); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('initials' ); ?>
                                        </th>
                                        
                                        <!-- 4 Numero patient -->
                                        <th>
                                            <?php /*filter_like_excel(trans('num_patient'), "noPatient", "noPatient", $new_demands, $all_demands);*/ ?>
                                            <?php echo trans('num_patient' ); ?>
                                        </th>
                                        
                                        <!-- 5 Numero centre -->
                                        <th>
                                            <?php /*filter_like_excel(trans('num_center'), "noCentre", "noCentre", $new_demands, $all_demands); */?>
                                            <?php echo trans('num_center' ); ?>
                                        </th>

                                        <!-- 6 Nom patient -->
                                        <th>
                                            <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo utf8_encode (trans('beneficiaire' )); ?>
                                        </th>

                                        <!-- 7 Date visite -->
                                        <th>
                                            <?php /*filter_like_excel(trans('date_visit'), "date", "date", $new_demands, $all_demands); */?>
                                            <?php echo trans('date_visit' ); ?>
                                        </th>
                                        
                                        <!-- 8 Nature de dépense -->
                                        <th>
                                            <?php /*filter_like_excel(trans('nature_of_expense'), "nature", "nature", $new_demands, $all_demands); */?>
                                            <?php echo trans('nature_of_expense' ); ?>
                                        </th>
                                        
                                        <!-- 9 Adresse -->
                                        <th>
                                            <?php /*filter_like_excel(trans('address'), "adressePatient", "adressePatient", $new_demands, $all_demands);*/ ?>
                                            <?php echo trans('address' ); ?>
                                        </th>
                                        
                                        <!-- 10 Montant -->
                                        <th>
                                            <?php /*filter_like_excel(trans('amount'), "cout", "cout", $new_demands, $all_demands);*/ ?>
                                            <?php echo trans('amount')." (". trans('in_euros').")" ; ?>
                                        </th>
                                        
                                        <!-- 11 Statut -->
                                        <th>
                                            <?php /*filter_like_excel(trans('status'), "statut", "statut", $new_demands, $all_demands);*/ ?>
                                           <?php echo trans('status' ); ?>
                                        </th>

                                        <!-- 12 Date de creation -->
                                        <th>
                                            <?php /*filter_like_excel(trans('creation_date'), "dateTreatment", "dateTreatment", $new_demands, $all_demands);*/ ?>
                                            <?php echo trans('creation_date' ); ?>
                                        </th>
                                        
                                        <!-- 13 Champs conditionnel -->
                                        
                                            <th style="width: 40px">
                                                Action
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
                                        <!--<th>Date de création</th>-->
                                        <!--<th style="width: 40px">Action</th>-->
                                    </tr>
                                    </thead>
                                    <tbody>  
                                    <?php
                                    $arr_montant = array();
                                    /*var_dump($new_demands);*/
                                    if (!empty($new_demands)) : foreach ($new_demands as $dem):
                                        array_push($arr_montant, $dem->cout);

                                        ?>

                                        <?php
                                        if (isset($_GET["query"])) {
                                            $dem->codeEtude = highlight($dem->codeEtude, $_GET["query"]);
                                            $dem->initialesPatient = highlight($dem->initialesPatient, $_GET["query"]);
                                            $dem->noPatient = highlight($dem->noPatient, $_GET["query"]);
                                            $dem->noCentre = highlight($dem->noCentre, $_GET["query"]);
                                            $dem->nom = highlight($dem->nom, $_GET["query"]);
                                            $dem->prenom = highlight($dem->prenom, $_GET["query"]);
                                            $date = highlight($dem->date, $_GET["query"]);
                                            $dem->nature = highlight($dem->nature, $_GET["query"]);
                                            $dem->cout = highlight($dem->cout, $_GET["query"]);
                                        }
                                        ?>
                                        <tr>
                                            <!-- 1 : OK -->
                                            <td>
                                                <input type="checkbox" class="checkboxes" name="checkbox[]"
                                                       value="<?php echo $dem->id; ?>"/>
                                            </td>
                                            <!-- 1 prime -->
											<td>
                                                
                                            </td>
                                            <td> 
                                                <?php echo $dem->id; ?>
                                            </td>
                                            <!-- 2: OK -->
                                            <td>
                                                <?php echo $dem->codeEtude; ?>
                                            </td>
                                            
                                            <!-- 3 : OK -->
											<td>
                                                <?php echo $dem->nomDemandeur . ' ' . $dem->prenomDemandeur . '/ ' .$dem->nom . ' ' . $dem->prenom ; ?>
                                            </td>
                                            <td>
                                                <?php echo $dem->initialesPatient; ?>
                                            </td>
                                            <!-- 4 : OK -->
                                            <td>
                                                <?php echo $dem->noPatient; ?>
                                            </td>
                                            <!-- 5 : OK -->
                                            <td>
                                                <?php echo $dem->noCentre; ?>
                                            </td>
                                            <!-- 6 :  OK -->
                                            <td>
											<?php
													$ci = &get_instance();
													$ci->load->model('Demande');
													$mods = $ci->demande->getById($dem->id);
												?>
                                                <?php echo $mods->nomPaiement; ?>
                                            </td>
                                            <!-- 7 : OK -->
                                            <td style="float : center ;">
                                                <?php echo $dem->date; ?>
                                            </td>
                                            <!-- 8 : OK -->
                                            <td>
                                                <?php echo trans($dem->nature); ?>
                                            </td>
                                            <!-- 9 : OK -->
                                            <td>
                                                <?php
                                                $AdressePatient = $dem->adressePatient;
                                                $AdresseTier = $dem->adresseTier;
                                                echo !empty($AdressePatient) ? $AdressePatient: $AdresseTier;
                                                ?>
                                               
                                                
                                            </td>
                                            <!-- 10 : OK -->
                                            <td style="float : right ;">
                                                <?php echo $dem->cout /*. " (en euros TTC)"*/; ?>
                                            </td>
                                            <!-- 11 : OK -->
                                            <td style="float : center ;">
                                                <?php 
													
													if ($dem->statut=='CHECK_REQUEST') echo trans('CHECK_REQUEST');  
													 elseif ($dem->statut=='NEW') echo trans('NEW'); 
													 elseif ($dem->statut=='CORRECTED') echo trans('CORRECTED'); 
													 elseif ($dem->statut=='CHECKED') echo trans('CHECKED');
													 elseif ($dem->statut=='VALIDATED_PS') echo trans('VALIDATED_PS');
													 elseif ($dem->statut=='PENDING_LABO') echo trans('PENDING_LABO');
													 elseif ($dem->statut=='VALIDATED_LABO') echo trans('VALIDATED_LABO');
													 elseif ($dem->statut=='PAID') echo trans('PAID');
													 elseif ($dem->statut=='REJECTED') echo trans('REJECTED');  
													 ?>
                                            </td>
                                            <!-- 12 : OK -->
                                            <td style="float : center ;">
                                                <?php 
										
										
										
                                                echo $dem->dateReception; ?>
                                            </td>
                                            <!-- 13 : OK -->
                                            <?php if ($user_role !== "patients"): ?>
                                                <td>
                                                    <a class="btn btn-block btn-primary btn-sm"
                                                       href="<?php echo site_url('demandes/verifier/' . $dem->id); ?>">
                                                        <i class="fa fa-edit"></i> <?php echo trans('with_check');?>
                                                    </a>
                                                </td>
                                            <?php else: ?>
                                                <td>
                                                    <a class="btn btn-block btn-primary btn-sm"
                                                       href="<?php echo site_url('demandes/viewcomment/' . $dem->id); ?>">
                                                        <i class="fa fa-edit"></i> <?php echo trans('show'); ?>
                                                    </a>
                                                </td>
                                            <?php endif; ?>
                                        </tr><!--</tbody>-->
                                    <?php endforeach; endif; ?>
                                    </tbody>
                                   
                                    <tr>
                                        <td colspan="16" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
                                        
                                            <b><span id="idtotal">0.00</span>  <?php echo trans('in_euros');?></b></td>
                                    </tr>
                                    
                                    <tfoot>
                                        <tr>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
											<td><?php echo"";?></td>
											
                                        </tr>
                                    </tfoot>
                                </table>
                                <!-- commented by Frederic
                                    <p class="by-frederic"><b><!?php echo array_sum($arr_montant) . " (".trans('in_euros').")" ?></b></p>
                                -->
								<input type="hidden" id="idtotalselected"  value="0.00"/>
                                <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value=""/>
                                <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value=""/>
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
    function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;">Sous Total : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".trans ("in_euros").")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php echo array_sum($arr_montant) . " (".trans('in_euros').")" ?></span>');}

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
            { extend: 'excelHtml5', exportOptions: { columns: ':visible', modifier: { selected: true } }}, 
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3,4,5,6,7,8,9,10,11,12,13,14], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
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
            columns: [ 2, 3,4,5,6,7,8,9,10,11,12,13,14]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () { var api = this.api(); $( api.table().footer() ).html( '<tr><td colspan="15">'+ api.column( 12, {page:'current'} ).data().sum().toFixed(2) ) +'</td></tr>' ; update_count(); pagination_label(); },
        columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [9,14,15] }, { type:"num" , targets: 1 }]
    } );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table.buttons().container().insertBefore( '#example');

  //- Ajouter un bouton pour le filre avancé -//
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>&nbsp;&nbsp;&nbsp;<span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg')?></i></b></span>' );
    
    //- Afficher les filtres après clic sur le bouton filtre avancé -// 
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
           //alert(table.rows('.selected').data()[1]);
           
           var dataselected = table.rows({selected:  true}).data();
           alert('row selected '+data.length);
           for (var i=0; i < data.length ;i++){
              alert("Cout: " + data[i][13] );
           }
            
            
    });
    $('#example').on('click', 'tr', function(e) {
    	
    	var dataselected = table.rows({selected:  true}).data();
		var data = table.row( this ).data();
		var dmd = data[2];
		//alert(dmd);
		var total = parseFloat("0.00");
	
		total = parseFloat(data[12]);
		
    	for (var i=0; i < dataselected.length;i++){
        	//alert(dataselected[i][2]);
        	if(dmd == dataselected[i][2]){
            	total = total - parseFloat(dataselected[i][12]);
        	}else{
        		total = total + parseFloat(dataselected[i][12]);
            }
         }
    	
    	
    	var span = document.getElementById("idtotal");
    	 span.textContent = total;
    	 document.getElementById("idtotalselected").value =total;
    	 
  	}
    );
    

} );

    function selectAll(){
    	var tables = $('.dataTable').DataTable()
    	var cases = document.getElementById("trigger1-all-checkboxes");

    	
    	var total = parseFloat("0.00");
    	
    	if (cases.checked == true){

    		
    		tables.rows().select();
    		total = tables.column(12).data().sum();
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
