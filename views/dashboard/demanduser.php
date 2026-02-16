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
                                    <th> <?php echo trans('num_demand'); ?> </th>
                                       <th>
                                              <?php echo trans('demandeur'); ?>
                                    </th>
									<th>
                                             <?php echo trans('patient'); ?> 
                                    </th>
										<th>
											<?php echo trans('initials'); ?>
										</th>
                                        <th>
											<?php echo trans('num_patient'); ?>
										</th>

                                        <th>
                                            <!--?php filter_like_excel(trans('num_center'), "noCentre", "noCentre", $rejected_demands, $all_demands); ?>-->
                                        <?php echo trans('num_center'); ?>
										</th>
                                        <?php
                                        //if (!in_array($user_role, ["labo"])) :  ?>
                                           <th>
                                            <!-- fiche 130 -->
                                             <?php echo (trans('beneficiaire' )); ?>
                                        </th>
                                        <?php //endif; ?>

                                        <th>
                                            <?php echo trans('date_visit'); ?>
										</th>

                                        <th>
                                           <?php echo trans('nature_of_expense'); ?>
										</th>

                                        <th>
                                            <?php echo trans('amount').' '. '('.trans ('in_euros').')'; ?>
										</th>

                                        <th>
                                            <?php echo trans('status'); ?>
										</th>
										<th>
                                            <?php echo trans('creation_date'); ?>
										</th>
                                        <!-- fiche 130 -->
									<?php if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])): ?>
									<th>
										<?php echo trans('submission_date');?>
									</th>
									<th>
										<?php echo trans('date_of_raise');?> 
									</th>
									<th>
										<?php echo trans('validation_date');?> labo
									</th>
									<th>
                                  <?php echo trans('payement_date'); ?>
									</th>
									<th>
                                  <?php echo trans('refund_date'); ?>
									</th>
									<?php endif; ?><th>
                                            <?php echo trans('statut_date'); ?>
										</th>
                                        <!-- fiche 130 -->
                                        <?php if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])): ?>
									<th style="width: 75px;"><?php echo trans('commentary'). " Labo"; ?></th>
									<th style="width: 75px;"><?php echo trans('commentary')." ". trans('payer'); ?></th>
									<?php endif; ?>
                                    <?php
                                        if(!in_array($user_role, ["labo"]))
                                        { ?>
                                    <th style="width: 40px"><?php echo trans('action'); ?></th>
										<?php } ?><!--<th>Etude <?php sort_icon("code"); ?></th>-->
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
                                if(!empty($alluser)) : foreach($alluser as $dem):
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
                                    <?php if (in_array($dem->idEtude, ["138", "155", "149","158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308","332","152","172","173","174","177","178","179","182","184","185","186","187","188","192","193","194","195","197","198","202","203","204","205","206","207","208","211","212","213","214","222","223","224","225","226","227","228","231","233","236","239","242","243","257","259","264","268","269","274","287","289","301","304","315","345","347","360"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165","187", "2492", "568", "1105"])) { ?>
                                 <?php }else{ ?>
                                    <tr>
                                        <td>
                                                <input type="checkbox" class="checkboxes" name="checkbox[]"
                                                       value="<?php echo $dem->id; ?>"/>
                                            </td>
                                            <!-- 1 prime -->
											<td>
                                                 
                                            </td>
                                        <?php $euros = "labo" === $user_role ? " (".trans('in_euros').")" : " (en euros TTC)" ?>
                                        <td>
										<?php echo $dem->id; ?>
										</td>
                                        <!-- fiche 130 -->
                                        <?php
										    $fullnameDemandeur = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $dem->typeUser === "P")
											? pseudonymizeName($dem->nomDemandeur, $dem->prenomDemandeur)
											: $dem->nomDemandeur . ' ' . $dem->prenomDemandeur;
                                        ?>
										<td>
                                            <?php 
										        echo $fullnameDemandeur; 
                                            ?>
                                        </td>
                                        <!-- fiche 109 -->
                                            <?php
                                                $fullnamePatient = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]))
                                                    ? pseudonymizeName($dem->nom, $dem->prenom)
                                                    : $dem->nom . ' ' . $dem->prenom;
                                            ?>
                                        <td>
                                            <?php 
                                                echo $fullnamePatient; 
                                            ?>
                                        </td>
                                        <td>
                                            <?php echo $dem->initialesPatient; ?>
                                        </td>
								
                                        <td>
                                            <?php echo $dem->noPatient; ?>
                                        </td>
                                        <td>
                                            <?php echo $dem->noCentre; ?>
                                        </td>
                                        <!-- fiche 109 -->
                                            <?php
                                                $fullnameBeneficiar = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $dem->typeUser != "T" && $dem->typePaiement == "PATIENT")
                                                    ? pseudonymizeBeneficiaryName($dem->nomPaiement)
                                                    : $dem->nomPaiement;
                                            ?>
                                        <td>
                                            <?php 
                                                echo $fullnameBeneficiar; 
                                            ?>
                                            <input type="hidden"  name="<?php echo 'emailPaiement_'.$dem->id;?>" value=" <?php echo   $dem->emailPaiement; ?>">    
                                        </td>
                                        <td>
                                             <?php 
                                           
                                            
                                           echo $dem->date;
                                        ?> 
                                        <br>
                                           
                                        
                                        </td>
                                       
                                        <td>
                                           <?php echo trans($dem->nature); ?>
                                        </td>
                                        <td>
                                            <?php echo $dem->cout; ?>
                                        </td>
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
										 <td>
                                            <?php echo $dem->dateReception; ?>
                                        </td>
                                        <!-- fiche 130 -->
                                        <?php if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])): ?>
									<td>
										<?php echo $dem->date_envoi; ?>
									</td>
									<td>
										<?php
                                                $ci = &get_instance();
												$ci->load->model('historiqueRelance');
												$mods = $ci->historiqueRelance->getHistoriqueRelanceById($dem->id);
                                                /* fiche 130 */
												if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])):
                                                foreach($mods as $rlc) : ?>
												<a href="<?php echo site_url('index.php/demandes/historiqueRelance/' . $dem->id); ?>"class="">
												<?php 
												$date       = new DateTime($rlc->dtrelance);
												$resultdt   = $date->format('d-m-Y H:i:s');
												echo '. '. $resultdt .'</br>';
												endforeach;
												elseif (in_array($user_role, ["validator"])): 
												if (!empty($mods)) {
                                                    ?>
                                                    <a href="<?php echo site_url('index.php/demandes/historiqueRelance/' . $dem->id); ?>"
                                                       class="">
                                                        <?php
                                                        $date = new DateTime($mods[0]->dtrelance);
                                                        $resultdt = $date->format('d-m-Y H:i:s');
                                                        echo $resultdt;
                                                        ?>
                                                    </a>
                                                <?php } ?>
											<?php endif; ?>
									</td>
									<td>
										<?php $dem->date_valid_labo;?>
									</td>
									
								
                                <td>
                                   <?php $dem->date_paiement;?>
                                </td>
								<td> <?php $dem->date_refus; ?>
                                    
                                </td>
								<?php endif; ?>
								<td>
                                    <?php $dem->dateTreatment; ?>
                                </td>
                                <!-- fiche 130 -->
								<?php if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])): ?>
                                                <td>
                                                	<textarea disabled name="validatorLaboComment" id="comment_validation" rows="5" cols="12" onchange="document.getElementById('Idcomment').value =this.value;">
                                                <?php echo   $dem->validatorLaboComment ?>
                                                        </textarea>
												</td>
											
                                                <td>
                                                	<textarea disabled name="validatorLaboComment" id="comment_validation" rows="5" cols="12" onchange="document.getElementById('Idcomment').value =this.value;">
                                                <?php echo   $dem->payerComment ?>
                                                        </textarea>
												</td>
											<?php endif; ?>
								
                                       <?php
                                        if(!in_array($user_role, ["labo"]))
                                        { ?><td>
                                           <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/maj/' . $dem->id); ?>">
                                        <i class="fa fa-edit"></i>
                                        <?php
                                           if($user_role == "checker" || $user_role == "validator" )
                                            {
                                                echo trans('show');
                                            }
                                            else
                                            {
                                                echo trans('update');
                                            }
                                        ?>
                                    </a>
                                        </td>
<?php } ?>
                                    </tr>
                                    <?php } ?>
                                <?php endforeach; endif; ?>
								</tbody>
                                <tr>
                                   <td colspan="23" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
                                        
                                            <b><span id="idtotal">0.00</span>  <?php echo trans('in_euros');?></b></td>
                                  </tr>
                                   <?php 
							 $colplus = 0;
							 $colCout =11;
							 if ($user_role == "checker"): 
							 $colplus = 1; 
							 $pdf = "19";
							 elseif ($user_role == "labo"): 
							 $colplus = 3;//7
							 $colCout = 9;
							 $pdf = ""; 
							 elseif ($user_role == "administrator"):
							 $colplus = 8;
							 $pdf = "19,20,21";
                             /* fiche 130 */
							 elseif ($user_role == "administratorpseudo"):
							 $colplus = 8;
							 $pdf = "19,20,21";
							 elseif ($user_role == "validator"):
							 $colplus = 1;
							 $pdf = "19";
							 endif;?>
                            <tfoot>
                                        <tr>
                                            <?php for ($i = 0; $i < 15+$colplus; $i++) { echo "<td></td>";} ?>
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
    function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?> : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".trans ("in_euros").")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php echo array_sum($arr_montant) . " (".trans('in_euros').")" ?></span>');}
    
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
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18, <?php echo $pdf;?>], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL', customize: function(table) {table.defaultStyle.fontSize = 8; table.styles.tableHeader.fontSize = 8;}},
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
			columns: [3,4,5,6,7,8,9,10,11,13,14,16,17,18]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () { var api = this.api(); $( api.table().footer() ).html( '<tr><td colspan="22">'+ api.column(<?php echo $colCout;?>, {page:'current'} ).data().sum().toFixed(2) ) +'</td></tr>' ; update_count(); pagination_label(); },
        columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [<?php echo 8+$colplus?>,<?php echo 13+$colplus?>,<?php echo 14+$colplus?>] }, { type:"num" , targets: 1 }]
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
		var dmd = data[2];
		//alert(dmd);
		var total = parseFloat("0.00");
	
		total = parseFloat(data[<?php echo $colCout;?>]);
		
    	for (var i=0; i < dataselected.length;i++){
        	//alert(dataselected[i][2]);
        	if(dmd == dataselected[i][2]){
            	total = total - parseFloat(dataselected[i][<?php echo $colCout;?>]);
        	}else{
        		total = total + parseFloat(dataselected[i][<?php echo $colCout;?>]);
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
		total = tables.column(<?php echo $colCout;?>).data().sum();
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