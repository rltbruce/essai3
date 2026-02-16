<?php $this->load->view('header'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard'); ?><?php echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; ?>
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
                <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator"])){ echo "active"; } ?>" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">
                        <!-- Form control -->
                        <?php $this->load->view("dashboard/form-control"); ?>
                        <!-- End Form control -->
						
						<!-- Multiple checkbox -->
						<!-- End Multiple checkbox -->
						<form id="global-checkboxes-form" method="post" action="">
						<input type="hidden" id="Idcomment" name="Idcomment">
                        <input type="hidden" id="Idstatut" name="Idstatut">
                        <input type="hidden" id="Iddemande" name="Iddemande">
                        <input type="hidden" id="ListIddemande" name="ListIddemande">
                        <input type="submit" id="Idform_submit" value="submit"class="hide"/>
                                                 <?php
							if($user_role != "checker")
							{
								$this->load->view("dashboard/multiple-checkbox");
							}
                                                    ?>
							<div id="filtre-avance" class="searchPanes" style="display : none ;">
							</div>
							
							
							<table id="example" class="table table-striped">
							<thead>
								<tr>
									<!-- 1 -->
									
									<th align="center">  
                           			<input  type="checkbox" id="trigger-all-checkboxes" onchange="selectAll();" />
									</th>
									 
									
                                    <th><?php echo trans('num_demand'); ?></th>
									<!-- 2 -->
									<th>
										<!--?php filter_like_excel("Etude", "code", "codeEtude", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('study'); ?>
									</th>
									
									<th>
                                            <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo trans('demandeur' ); ?>
                                    </th>
									<th>
                                            <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo trans('patient' ); ?> 
                                    </th>
									<!-- 3 -->
									<th>
                                        <!--?php filter_like_excel("Initiales", "initialesPatient", "initialesPatient", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('initials'); ?>
									</th>
									<!-- 4 -->
									<th>
										<!--?php filter_like_excel("N° Patient", "noPatient", "noPatient", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('num_patient'); ?>
									</th>
									<!-- 5 -->
									<th>
										<!--?php filter_like_excel("N° Centre", "noCentre", "noCentre", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('num_center'); ?>
									</th>
									<!-- 6 -->
									<th>
                                            <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo utf8_encode (trans('beneficiaire' )); ?>
                                        </th>
									<!-- 7 -->
									<th>
										<!--?php filter_like_excel("Date de la visite", "date", "date", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('date_visit'); ?>
									</th>
									<!-- 8 -->
                                    <th>
										<!--?php filter_like_excel("Nature de la dépense", "nature", "nature", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('nature_of_expense'); ?>
									</th>
									<!-- 9 -->
                                   
									<!-- 10 -->
                                    <th>
										<!--?php filter_like_excel("Montant", "cout", "cout", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('amount').' '. '('.trans ('in_euros').')'; ?>
									</th>
									<!-- 11 -->
                                    <th>
										<!--?php filter_like_excel("Statut", "statut", "statut", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('status'); ?>
									</th>
									<!-- 12 -->
                                    <th>
										<!--?php filter_like_excel("Date de réception", "dateReception", "dateReception", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('creation_date'); ?>
									</th>
									<!-- 13 -->
									<th>
										<!--?php filter_like_excel("Date de validation", "dateTreatment", "dateTreatment", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('validation_date'); ?>
									</th>
									<!-- 14 -->
									<!--th class="text-center" colspan="<?php //echo (in_array($user_role,["checker","administrator"]))?3:2; ?>"-->
									<th class="text-center">
									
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
									<!--<th>Date de réception</th>-->
									<!--<th>Date de validation</th>-->
									<!--<th class="text-center" colspan="2">Action</th>-->
								</tr>
								</thead>
								<tbody>
								
								<?php 
                                                                $arr_montant = array();
                                                                if(!empty($validated_ps_demands)) : foreach($validated_ps_demands as $dem): 
                                                                    array_push($arr_montant, $dem->cout);
                                                                ?>

								<?php
									if(isset($_GET["query"]))
									{
										$dem->codeEtude = highlight($dem->codeEtude, $_GET["query"]);
										$dem->initialesPatient = highlight($dem->initialesPatient, $_GET["query"]);
										$dem->noPatient = highlight($dem->noPatient, $_GET["query"]);
										$dem->noCentre = highlight($dem->noCentre, $_GET["query"]);
										$dem->nom = highlight($dem->nom, $_GET["query"]);
										$dem->prenom = highlight($dem->prenom, $_GET["query"]);
										$date = highlight($dem->date, $_GET["query"]);
										$dem->nature = highlight($dem->nature, $_GET["query"]);
										$dem->adressePatient = highlight($dem->adressePatient, $_GET["query"]);
										$dem->cout = highlight($dem->cout, $_GET["query"]);
									}
								?>

								<tr>
									<!-- 1 -->
									<td align="center">
										
										<input   type="checkbox" class="checkboxes" id="checkbox_<?php echo $dem->id; ?>" name="checkbox[]" value="<?php echo $dem->id; ?>"/>
										
										</td>
										
									<td>
										<?php echo $dem->id; ?>
									</td>
									<!-- 2 -->
									<td>
										<?php echo $dem->codeEtude; ?>
									</td>
									
									 <td>
                                                <?php echo $dem->nomDemandeur . ' ' . $dem->prenomDemandeur; ?>
                                            </td>
											<td>
                                                <?php echo $dem->nom . ' ' . $dem->prenom; ?>
                                            </td>
									<!-- 3 -->
									<td>
										<?php echo $dem->initialesPatient; ?>
									</td>
									<!-- 4 -->
									<td>
										<?php echo $dem->noPatient; ?>
									</td>
									<!-- 5 -->
									<td>
										<?php echo $dem->noCentre; ?>
									</td>
									<!-- 6 -->
									<td>
											
                                                <?php echo $dem->nomPaiement; ?>
                                            </td>
									<!-- 7 -->
									<td>
										<?php echo $dem->date; ?>
									</td>
									<!-- 8 -->
                                    <td>
										<?php
                                                $nature = trans($dem->nature);
                                                $nature_GESRP = trans($dem->nature_GESRP);
                                                if($nature_GESRP != ""){
                                                    $nature .= "<br>".utf8_encode($nature_GESRP)." (GESRP)";
                                                }
                                                echo $nature ;
                                                ?>
									</td>
									<!-- 9 -->
                                   
									<!-- 10 -->
                                    <td>
										<?php echo $dem->cout/*." (en euros TTC)"*/; ?>
									</td>
									<!-- 11 -->
                                    <td>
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
									<!-- 12 -->
                                    <td>
										<?php echo $dem->dateReception; ?>
									</td>
									<!-- 13 -->
									<td>
										<?php 
										echo $dem->dateTreatment2;
                                         ?>
									</td>
									<!-- 14 -->
									<td>
									
                                    <?php $msgConfirm_send = sprintf(trans('if_send_request'), $dem->id); ?>
									<?php $msgConfirm_reject = sprintf(trans('if_reject_request'), $dem->id); ?>
						       	    
                                                   
                                                   
                                         <span class="btn btn-block <?php echo $dem->laboStatus == "checked" ? "btn-danger" : "btn-primary" ?> btn-sm"
										onclick="javascript:labo_action(<?php echo $dem->id; ?>,'send','<?php echo $msgConfirm_send; ?>');">
											<i class="fa fa-edit"></i> <?php echo trans('send'); ?>
										</span>          
										<span class="btn btn-block <?php echo $dem->laboStatus == "checked" ? "btn-danger" : "btn-primary" ?> btn-sm"
										onclick="javascript:labo_action(<?php echo $dem->id; ?>,'refused','<?php echo $msgConfirm_reject; ?>');">
											<i class="fa fa-edit"></i> <?php echo trans('reject'); ?>
										</span>
									</td>
                                                                        <?php /*if(in_array($user_role,["checker","administrator"])): ?>
									<td>
										<a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/relancer/' . $dem->id); ?>">
											<i class="fa fa-edit"></i> Relancer
										</a>
									</td>
                                                                        <?php endif;*/ ?>
								</tr>
								<?php endforeach; endif; ?>
                                                                <!--tr>
                                                                    <td colspan="8" style="text-align:right"><b>Total : </b></td>
                                                                    <td colspan="4" style="text-align:left"><b><!?php echo array_sum($arr_montant)." (en euros TTC)"; ?></b></td>
                                                                </tr-->
							</tbody>
							<tr>
							       <td colspan="3" style="text-align:center; color:darkmagenta"><span  class="btn btn-block  btn-primary btn-sm" style="width: 70%!important;"
										onclick="javascript:labo_action(0,'send','<?php echo trans('if_allsend_request'); ?>');">
											<i class="fa fa-edit"></i> <?php echo trans('all_send'); ?>
										</span> </td>
                                   <td colspan="16" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
                                        
                                            <b><span id="idtotal">0.00</span>  <?php echo trans('in_euros');?></b></td>
                                              
                                  </tr>
							<tfoot>
								<tr>
									<?php for ($i = 0; $i < 16; $i++) { echo "<td></td>";} ?>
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
function labo_action(validation_id,validation_status,mess)
{
	document.getElementById('Idstatut').value = validation_status;
	if (validation_id == 0){
		ListIdDemande ="";
		var tables = $('.dataTable').DataTable();
		var dataselected = tables.rows({selected:  null}).data();
		
		for (var i=0; i < dataselected.length;i++){
			
			dmd = dataselected[i][1];
			//alert(dmd);
			check = document.getElementById("checkbox_"+dmd);
			if (check.checked == true){
				if (ListIdDemande ==""){
					ListIdDemande = dmd;
				}else{ 
					ListIdDemande =ListIdDemande+","+dmd;
				}
			}
		}
		//alert(ListIdDemande);
		 document.getElementById('ListIddemande').value = ListIdDemande;
    }else{
		
	    document.getElementById('Iddemande').value = validation_id;
	}
	
   	//alert('labo_action '+validation_id+' / '+validation_status+' / '+document.getElementById('Idcomment').value);
    if(mess != ''){
        OnSub = confirm(mess);
        if (OnSub  == true){
        	document.getElementById('Idform_submit').click();
        }
	}else{
		document.getElementById('Idform_submit').click();
	}
    
		
}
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
		pageLength: 10,
        buttons: ['excel', 'pdf'],
        buttons: [
            { extend: 'excelHtml5', exportOptions: { columns: ':visible', modifier: { selected: true } }}, 
            { extend: 'pdfHtml5', exportOptions: { columns: [1,2, 3,4,5,6,7,8,9,10,11,12,13,14], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
            'colvis'
        ],
		select:true,
		select: {
            style: 'multi'
        },
        searchHighlight: true,
        searchPane: {
            container: '.searchPanes',
            threshold: 0.001,
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () { var api = this.api(); $( api.table().footer() ).html( '<tr><td colspan="17">'+ api.column( 11, {page:'current'} ).data().sum().toFixed(2) ) +'</td></tr>' ; update_count(); pagination_label(); },
        columnDefs: [ { visible: true , targets : 0 }, { type : 'date-eu' , targets : [9,13,14] }, { type:"num" , targets: 1 }]
    } );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table.buttons().container().insertBefore( '#example');

  //- Ajouter un bouton pour le filre avancé -//
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>&nbsp;&nbsp;&nbsp;<span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg')?></i></b></span>' );
   
  //- Afficher les filtres après clic sur le bouton filtre avancé -// 
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
           //alert(table.rows('.selected').data()[1]);
           
          /* var dataselected = table.rows({selected:  true}).data();
           alert('row selected '+data.length);
           for (var i=0; i < data.length ;i++){
              alert("Cout: " + data[i][13] );
           }
            */
            
    });
    $('#example').on('click', 'tr', function(e) {
    	
    	var dataselected = table.rows({selected:  true}).data();
		var data = table.row( this ).data();
		var dmd = data[1];
		//alert(dmd);
		//check box
		var check = document.getElementById("checkbox_"+dmd);
		
		if (check.checked == true){
			check.checked = false;
		}else{
			check.checked = true;
		}
		//total 
		var total = parseFloat("0.00");
	
		total = parseFloat(data[11]);
		
    	for (var i=0; i < dataselected.length;i++){
    		
        	if(dmd == dataselected[i][1]){
            	
            	total = total - parseFloat(dataselected[i][11]);
            	
            	
        	}else{
        		total = total + parseFloat(dataselected[i][11]);
        		
        		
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
	var cases = document.getElementById("trigger-all-checkboxes");

	
	var total = parseFloat("0.00");
	
	if (cases.checked == true){

		
		tables.rows().select();
		total = tables.column(10).data().sum();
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