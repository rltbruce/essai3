<?php $this->load->view('header'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard') ; ?>
            <?php if ($this->session->flashdata("status_msg") != null){
                echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; 
            }?>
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
                <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator", "labo","administratorpseudo", "checkerpseudo", "validatorpseudo",])){ echo "active"; } ?>" id="tab_1">
                    <!-- /.box-header -->
                    <!-- /modified by Samuel 07/09/2021 -->
                     <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                     <!--<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">--
                        <!-- Form control -->
                        <?php $this->load->view("dashboard/form-control"); ?>
                        <!-- End Form control -->
						
						<!-- Multiple checkbox -->
						<!-- End Multiple checkbox -->
						<form id="global-checkboxes-form" method="post" action="">
                                                    <?php
							if($user_role != "labo")
							{
								$this->load->view("dashboard/multiple-checkbox");
							}
                                                    ?>
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
							<thead>
								<tr>
									<!-- 1 -->
									 <th><input type="checkbox" id="trigger-all-checkboxes" /></th>
									<th align="center"><?php echo trans('tous') ; ?><input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
                                        <!-- 1 prime -->
									<th><?php echo trans('num_demand') ; ?></th>
									<!-- 2 -->
									<th>
										<?php echo trans('study') ; ?>
									</th>
									<!-- 3 -->
									
									<?php if(!in_array($user_role, ["labo"])) { ?>
									<th>
                                            <?php echo trans('demandeur') ; ?>
                                    </th>
									<th>
                                            <?php echo trans('patient') ; ?> 
                                    </th>
										 <?php  } ?>
									<th>
                                       <?php echo trans('initials') ; ?>
									</th>
									<!-- 4 -->
									<th>
										<?php echo trans('num_patient') ; ?>
									</th>
									<!-- 5 -->
									<th>
										<?php echo trans('num_center') ; ?>
									</th>
									<!-- 6 -->
									<?php if(!in_array($user_role, ["labo"])) { ?>
										<th>
											<?php echo trans('beneficiaire'); ?>
										</th>
                                    <?php  } ?>
									<!-- 7 -->
                                    <!-- fiche 104 -->
                                    <th>
                                        <?php echo trans('type_visite'); ?>
                                    </th> 
                                    <!-- fiche 104 -->
									<th>
										<?php echo trans('date_visit') ; ?>
									</th>
									<!-- 8 -->
                                    <th>
										<?php echo trans('nature_of_expense') ; ?>
									</th>
									<!-- 9 -->
                                    
									<!-- 10 -->
                                    <th>
										<?php echo trans('amount') ." (". str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ).")" ; ?>
									</th>
									<!-- 11 -->
                                    <th>
										<?php echo trans('status') ; ?>
									</th>
									<!-- 12 -->
                                    <th>
										<?php echo trans('creation_date') ; ?>
									</th>
									<th>
										
										<?php echo trans('submission_date') ;?>
									</th>
									<th>
										<?php echo trans('date_of_raise') ;?> 
									</th>
									<!-- 13 -->
									<th>
										<?php echo trans('validation_date') ;?> labo
									</th>
									<th style="width: 75px;"><?php echo trans('commentary') . " Labo"; ?></th>
									<?php if($user_role != "labo") : ?>
									<th ><?php echo trans('num_fact') ; ?></th>
									<?php endif;?>
									<th style="width: 75px;"><?php echo trans('commentary_for_labo') ; ?></th> 
									<?php if(!in_array($user_role, ["labo"]))
                                    { ?>
										 <th class="text-center" colspanxxx="<!?php echo 2; ?>">
											<?php echo trans('action') ; ?>
										</th>
									<?php } ?>
									
									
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
                                                                if(!empty($validated_labo_demands)) : foreach($validated_labo_demands as $dem): 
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
										$dem->cout = highlight($dem->cout, $_GET["query"]);
									}
								?>
									<?php if (in_array($dem->idEtude, ["138", "155", "149","158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308","332","152","172","173","174","177","178","179","182","184","185","186","187","188","192","193","194","195","197","198","202","203","204","205","206","207","208","211","212","213","214","222","223","224","225","226","227","228","231","233","236","239","242","243","257","259","264","268","269","274","287","289","301","304","315","345","347","360"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165","187", "2492", "568", "1105"])) { ?>
                                	<?php }else{ ?>
								<tr>
									<!-- 1 -->
									<td></td>
									<td>
                                            <?php if (in_array($user_role, ["administrator" ,"labo","administratorpseudo" ])){ ?>
                                                   <input   type="checkbox" class="checkboxes" id="checkbox_<?php echo $dem->id; ?>" name="checkbox[]" value="<?php echo $dem->id; ?>"/>
										<?php }?>    
                                            </td>
                                            <!-- 1 prime -->
											<td>
											
										<?php echo $dem->id; ?>
                                            </td>
                                           
										
									
									<!-- 2 -->
									<td>
										<?php echo $dem->codeEtude; ?>
									</td>
									<!-- 3 -->
									
									 <?php
                                        if(!in_array($user_role, ["labo"])) { ?>
                                    <td>
                                        <?php echo $dem->nomDemandeur . ' ' . $dem->prenomDemandeur;?>
                                    </td>
									<td>
                                        <?php echo $dem->nom . ' ' . $dem->prenom;  ?>
                                    </td>
                                        <?php } ?>
									<td>
										<?php 
										if($user_role == "labo") {
										    if ($dem->affiche_patient=='1'){
										      echo $dem->initialesPatient; 
                                            }
										}else{
										    if ($dem->affiche_patient=='1'){
										        echo $dem->initialesPatient;
										    }else{?>
										      
										      <span class="infobulle" aria-label="<?php echo trans("notify_extract") ;?>" ><?php echo $dem->initialesPatient; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa fa-eye-slash" style="color:darkmagenta;"></i></span>
                                            
										  <?php }
										}
										?>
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
									<?php
                                        if(!in_array($user_role, ["labo"])) { ?>
                                    <td>
                                         <?php echo $dem->nomPaiement; ?>
                                    </td>
                                        <?php } ?>
									<!-- 7 -->
                                    <!-- fiche 104 -->
                                    <td style="float : center ;">
									    <?php echo $dem->nomVisite; ?>
                                    </td>
                                    <!-- fiche 104 -->
									<td>
										<?php 
											echo $dem->date;
										?>
									</td>
									<!-- 8 -->
                                    <td>
										<?php
                                                $nature = trans($dem->nature) ;
                                                $nature_GESRP = trans($dem->nature_GESRP);
                                                if($nature_GESRP != ""){
                                                    $nature = utf8_encode($nature_GESRP)." (GESRP)";
                                                }
                                                echo $nature ;
                                                ?>
                                                <?php  
                                                         if ($dem->accompagnateur == 1 ){?>
                                                        <span style="float : right ;" class="infobulle" aria-label="<?php echo trans("accompagnateur") ;?>" >&nbsp;&nbsp;&nbsp;&nbsp;<img 
     src="<?php echo site_url('assets/images/accompagnateur.png'); ?>"
     alt="Grapefruit slice atop a pile of other slices"></span>
                                                 
                                                        <?php  }?>	
									</td>
									<!-- 9 -->
                                    
									<!-- 10 -->
                                    <td>
										<?php echo $dem->cout/*." (en euros TTC)"*/; ?>
									</td>
									<!-- 11 -->
                                    <td>
										<?php 
													
													if ($dem->statut=='CHECK_REQUEST') echo trans('CHECK_REQUEST') ;  
													 elseif ($dem->statut=='NEW') echo trans('NEW') ; 
													 elseif ($dem->statut=='CORRECTED') echo trans('CORRECTED') ; 
													 elseif ($dem->statut=='CHECKED') echo trans('CHECKED') ;
													 elseif ($dem->statut=='VALIDATED_PS') echo trans('VALIDATED_PS') ;
													 elseif ($dem->statut=='PENDING_LABO') echo trans('PENDING_LABO') ;
													 elseif ($dem->statut=='VALIDATED_LABO') echo trans('VALIDATED_LABO') ;
													 elseif ($dem->statut=='PAID') echo trans('PAID') ;
													 elseif ($dem->statut=='REJECTED') echo trans('REJECTED') ;  
													 ?>
									</td>
									<!-- 12 -->
                                    <td>
									<?php echo $dem->dateReception; ?>
									</td>
									<!-- 13 -->
									<td>
									<?php 
										
										echo $dem->date_envoi;
										 ?>
									</td>
									<td>
										<?php
                                                $ci = &get_instance();
												$ci->load->model('historiqueRelance');
												$mods = $ci->historiqueRelance->getHistoriqueRelanceById($dem->id);
												if (in_array($user_role, ["administrator", "labo"])):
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
                                                    <a href="<?php echo site_url('index.php/demandes/historiqueRelance/' . $dem->id); ?>">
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
										<?php 
										
										 echo $dem->date_valid_labo;
										 ?>
									</td>
									 <td>
                                              <textarea class="comment" disabled name="validatorLaboComment" id="comment_validation" rows="5" cols="12" onchange="document.getElementById('Idcomment').value =this.value;"><?php echo $dem->validatorLaboComment ?></textarea>
                                    </td>
                                    <?php if($user_role != "labo") : ?>
									<td>
                                         <?php echo $dem->numero_cheque; ?>
                                    </td>
                                    <?php endif; ?>
								<!-- 14 -->
									<td>
                                         <?php echo $dem->forLaboComment; ?>
                                    </td>
                                                                       
								
									<?php if(!in_array($user_role, ["labo"]))
                                         { ?>
									<td>
																
										<a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/payer/' . $dem->id); ?>">
											<!-- fiche 129 --> 
											<!-- < ?php if(in_array($user_role, ["administratorpseudo", "checkerpseudo", "validatorpseudo",])){?>
												< ?php if(isset($dem->edition) && $dem->edition=="edit"){ ?>
														<i class="fa fa-edit"></i>
														< ?php echo trans('rembourser');
															echo (!empty($dem->verificatorComment) || !empty($dem->validatorComment) ||  !empty($dem->validatorLaboComment) ||  !empty($dem->payerComment))? "<span style='font-weight:bold!important;'> </span>":"";
											
													}else{ echo trans('voir'); } ;?> 
													< ?php }else{ ;?> -->
												<i class="fa fa-edit"></i> <?php echo trans('rembourser') ; ?> <?php echo (!empty($dem->verificatorComment) || !empty($dem->validatorComment) ||  !empty($dem->validatorLaboComment) ||  !empty($dem->payerComment))? "<span style='font-weight:bold!important;'> </span>":"";  ?>
											
											<!-- < ?php } ;?> -->  
											 
										</a>
								
								
										<!--a class="btn btn-block btn-primary btn-sm" href="< ?php //echo site_url('dashboard/annuler_validation/' . $dem->id); ?>">
											<i class="fa fa-edit"></i> < ?php //echo trans('cancel') ; ?> < ?php //echo (!empty($dem->verificatorComment) || !empty($dem->validatorComment) ||  !empty($dem->validatorLaboComment) ||  !empty($dem->payerComment))? "<span style='font-weight:bold!important;'>*</span>":"";  ?>
										</a-->
										
									</td>
									<?php } ?>
								</tr>	
									<?php } ?>
                                <?php endforeach; endif; ?> 
                                
                                							
							</tbody>
							<tr>
                                   	<!-- fiche 104 -->
                                    <!-- <td colspan="21" style="text-align:center; color:darkmagenta"><b>< ?php echo trans('total_amount_select');?> :</b> -->
									<td colspan="22" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
                                    <!-- fiche 104 -->  
                                        <b><span id="idtotal">0.00</span>  <?php echo str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') );?></b></td>
                                  </tr>
                                  <?php 
							 $colplus = 0;
							 /* fiche 104 */
							 //$colMontant=12;
							 $colMontant=13;
							 /* fiche 104 */
							 $colfiltre = 0;
							 $coldate="10,14,15,16,17";
							 if ($user_role == "checker" || $user_role == "checkerpseudo"): 
							 $colplus = -1;
							$pdf = "15,16,17,18";
							$colfiltre = "15,17";	
							$coldate="10,14,15,16,17";
							 elseif ($user_role == "labo"): 
							 $colplus = -6;
							 /* fiche 104 */
							 //$colMontant = 9;
							 $colMontant = 10;
							 /* fiche 104 */
							 $pdf = "";
							  $colfiltre = "";
							  $coldate="7,11,12,13,14";
							 elseif ($user_role == "administrator"|| $user_role == "administratorpseudo"):
							 $colplus = 0;
							 $pdf = "16,17,18";
							 $colfiltre = "15,17";
							 elseif ($user_role == "validator" || $user_role == "validatorpseudo"):
							 $colplus = -1;
							 $pdf = "16,17,18";
							 $colfiltre = "15,17";
							 $coldate="10,14,15,16,17";
							 endif;?>
							<tfoot>
								<tr>
									<?php for ($i = 0; $i < 21+$colplus; $i++) { echo "<td></td>";} ?>
								</tr>
							</tfoot>
							</table>
							
							<input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
                            <!--  <div align="centre">
							<nav aria-label="Page navigation example mt-5">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php if($InfoPage["page"] <= 1){ echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] <= 1){ echo site_url("dashboard/validated_labo/1"); } else { echo  site_url("dashboard/checked/". $InfoPage["prev"]); } ?>"><?php echo trans("previous"); ?></a>
                
        </li>

        <?php 
        $j=1;
        for($i = $InfoPage["page"]; $i <= $InfoPage["nbpage"]; $i++ ){ 
            
            if ($j <= 30){?>
        <li class="page-item <?php if($InfoPage["page"] == $i) {echo "active"; } ?>">
            <a class="page-link" href="<?php echo site_url("dashboard/validated_labo/".$i);?>"> <?= $i; ?> </a>
        </li>
       
         <?php
         }
         $j++;
        }
        
        ?>

        <li class="page-item <?php if($InfoPage["page"] >= $InfoPage["nbpage"]) { echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] >= $InfoPage["nbpage"]){echo site_url("dashboard/validated_labo/1"); } else {echo  site_url("dashboard/validated_labo/". $InfoPage["next"]);} ?>"><?php echo trans("next"); ?></a>
        </li>
    </ul>
</nav></div>-->
						</form>
                    </div>
					<div id="dialogeexportFile" style="display: none;" align="center"  >
						<p><?php echo trans("patienter")  ?></p>
					</div>
                    <!-- /.box-body -->
                </div>
                <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
        </div>
        <!-- nav-tabs-custom -->
    </section>
	<a id="dowload_excelValedated_labo" href="" download="" style="display:none;"></a>
</div>

<!-- Datatable by Frederic smartelia -->
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
<script type="text/javascript">
function myFunction() {
}
    $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
	var targ_date=[10,14,15,17];
	var targ_daterelance=16;
    var targ_centre = [7,8];
	var column_excel=[2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20];
    var user="<?php if (in_array($user_role, ["administrator"])) {
                        echo "administrator";
            }elseif(in_array($user_role, ["labo"])){
                echo "labo";
            }elseif(in_array($user_role, ["checker"])){
                echo "checker";
            }else{
                echo "validator";
            } ?>";
     if(user=="labo"){
		targ_date=[7,11,12,14];
		targ_daterelance=13;
        targ_centre=[5,6];
		column_excel=[2,3,4,5,6,7,8,9,10,11,12,13,14,15,16];
    }
    
  //- Ajout libelé et uniter de prix -//// POUR LES NB LINGE plus  de 100000
 /*   function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?> : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php echo $InfoPage["totalMontant"] . " (".trans('in_euros').")" ?></span>');}

	//- Modifier libellé pagination -//
  function pagination_label() { 
      
      $('.dataTables_paginate a.previous').html('');  
      $('.dataTables_paginate a.next').html('');
      
      $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
      $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong><?php echo $InfoPage["nbtotalpage"];?></strong> | <?php echo trans('demand_affiche'); ?> : <strong><?php echo $InfoPage["debut"];?></strong> <?php echo trans('jusqua'); ?> <strong><?php echo $InfoPage["fin"]?></strong>' ); 
      
  }
  */
//- Ajout libelé et uniter de prix -// POUR LES NB LINGE Moins  de 100000
  function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total') ; ?>: </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount') ;?> :&nbsp;<?php $total = (array_sum($arr_montant) == 0) ? '0' : number_format(array_sum($arr_montant), 2, '.', ''); echo $total . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ).")" ?></span>');}

  //- Modifier libell� pagination -//
  function pagination_label() { 
   $('.dataTables_paginate a.previous').html('<?php echo trans('previous') ; ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next') ; ?>');
   $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found') ; ?>');
   var info = $('.dataTables_info').text();
   var infos = info.split(" ");
   var nb_infos = infos.length ;
   if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_demand') ; ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('demand_affiche') ; ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua') ; ?> <strong> '+ infos[3] +'</strong>' ); }
   else { $('.dataTables_info').html('<?php echo trans('all_demand') ; ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result') ; ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('demand_affiche') ; ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua') ; ?> <strong>'+ infos[3] +'</strong>' ); }
  }

    //- Option du datatable -//
    var table = $('#example').DataTable( {
    	stateSave: true,
    	lengthChange: true,
    	lengthMenu:  [ [10, 25, 50,100,250,500,1000,-1], [10, 25, 50,100,250,500,1000, "All"] ],
		pageLength: 50,
        buttons: ['excel', 'pdf'],
        buttons: [
            { //extend: 'excelHtml5', exportOptions: { columns: ':visible', modifier: { selected: true } }
			text: 'Excel',
                action: function () {
					var user="<?php if (in_array($user_role, ["administrator"])) {
                        		echo "administrator";
								}elseif(in_array($user_role, ["labo"])){
									echo "labo";
								}elseif(in_array($user_role, ["checker"])){
									echo "checker";
								}else{
									echo "validator";
								} ?>";
					var data_demande=[];
					var rowData = table.rows( { selected: true } ).data();
					if (user=="validator") {						
						for (var i=0; i < rowData.length;i++){
							var data_demande_current={};
						var cherch=rowData[i][6].search('span');
						var initialPatient = "";
						if (cherch==-1) {
								initialPatient=rowData[i][6];
						}else{
							var initialspan= rowData[i][6].split(/[<\>]/);
							var initial=initialspan[2].split('&');
							initialPatient=initial[0];
						}
						
						var cherch_benef=rowData[i][9].search('input');
						var benefPatient = "";
						if (cherch_benef==-1) {
								benefPatient=rowData[i][9];
						}else{
							var benefspan= rowData[i][9].split(/[<\>]/);                           
							var benef=benefspan[0].replace(/(\t)/g, '');
							benefPatient=benef;
						}
						/* fiche 104 */
						//var commentL=rowData[i][18].split(/[<\>]/);
						var commentL=rowData[i][19].split(/[<\>]/);
						/* fiche 104 */
						var commentLabo=commentL[2];
						/* fiche 104 */
						//var attention_l=rowData[i][20];
						var attention_l=rowData[i][21];
						/* fiche 104 */
						var attention_labo=attention_l;
						/*var attention_l=rowData[i][20].split(/[<\>]/);
						var attention_labo=attention_l[2];
						console.log(commentLabo);*/
						
						var cherch_date_rel=rowData[i][16].search('</a>');
						var date_relance = "";
						if (cherch_date_rel==-1) {
							/* fiche 104 */
							//date_relance=rowData[i][16];
							date_relance=rowData[i][17];
							/* fiche 104 */
						}else{
							var date_relancespan= rowData[i][16].split(/[<>]/);                           
							var date_relanceval=date_relancespan[2].replace(/\n|\t/g, '');
							date_relance=date_relanceval;
							
						}
							data_demande_current= {'id': rowData[i][2],
												'codeEtude': rowData[i][3],
												'nomDemandeur': rowData[i][4],
												'nomPatient': rowData[i][5],
												'initialPatient': initialPatient,
												'numPatient':rowData[i][7],
												'numCentre': rowData[i][8],
												'nomBeneficiaire': benefPatient,
												/* fiche 104 */
												'typevisite': rowData[i][10],
												'dateVisite': rowData[i][11],
												'natureDepense': rowData[i][12],
												'montant': rowData[i][13],
												'statut': rowData[i][14],
												'creation_date': rowData[i][15],
												'date_soumission': rowData[i][16],
												'date_relance': date_relance,
												'date_validation_labo': rowData[i][18],
												'commentaire_labo': commentLabo,
												'num_facture': rowData[i][20],
												/* fiche 104 */
												'attention_labo': attention_labo};

						data_demande.push(data_demande_current);
						}
					}else{
						if (user=="labo") {
							for (var i=0; i < rowData.length;i++){
								var data_demande_current={};
								var cherch=rowData[i][4].search('span');
								var initialPatient = "";
								if (cherch==-1) {
										initialPatient=rowData[i][4];
								}else{
									var initialspan= rowData[i][4].split(/[<\>]/);
									var initial=initialspan[2].split('&');
									initialPatient="";
								}
							/*var attention_l=rowData[i][16].split(/[<\>]/);
							var attention_labo=attention_l[2];*/	
							/* fiche 104 */
							//var attention_l=rowData[i][16];	
							var attention_l=rowData[i][17];	
							/* fiche 104 */
							var attention_labo=attention_l;	
							/* fiche 104 */
							//var commentL=rowData[i][15].split(/[<\>]/);
							var commentL=rowData[i][16].split(/[<\>]/);
							/* fiche 104 */
							var commentLabo=commentL[2];
							/* fiche 104 */
							//var da=rowData[i][13].split(/[<\>]/);
							var da=rowData[i][14].split(/[<\>]/);
							/* fiche 104 */
							var datearray=[]
							if (da) {
								da.forEach(function(item){
									var resultrelance = item.match("[0-9]{2}-[0-9]{2}-[0-9]{4} [0-9]{2}:[0-9]{2}:[0-9]{2}");
									if (resultrelance) {
										var dat=resultrelance[0];
										datearray.push(dat);
									}
								});
							}
									data_demande_current= {'id': rowData[i][2],
														'codeEtude': rowData[i][3],
														'initialPatient': initialPatient,
														'numPatient':rowData[i][5],
														'numCentre': rowData[i][6],
														/* fiche 104 */
														'typevisite': rowData[i][7],
														'dateVisite': rowData[i][8],
														'natureDepense': rowData[i][9],
														'montant': rowData[i][10],
														'statut': rowData[i][11],
														'creation_date': rowData[i][12],
														'date_soumission': rowData[i][13],
														'date_relance': datearray,
														'date_validation_labo': rowData[i][15],
														'commentaire_labo': commentLabo,
														'attention_labo': attention_labo
														/* fiche 104 */};

								data_demande.push(data_demande_current);
							}
						}else if(user=="checker"){
							for (var i=0; i < rowData.length;i++){
							var data_demande_current={};
						var cherch=rowData[i][6].search('span');
						var initialPatient = "";
						if (cherch==-1) {
								initialPatient=rowData[i][6];
						}else{
							var initialspan= rowData[i][6].split(/[<\>]/);
							var initial=initialspan[2].split('&');
							initialPatient=initial[0];
						}
						
						var cherch_benef=rowData[i][9].search('input');
						var benefPatient = "";
						if (cherch_benef==-1) {
								benefPatient=rowData[i][9];
						}else{
							var benefspan= rowData[i][9].split(/[<\>]/);                           
							var benef=benefspan[0].replace(/(\t)/g, '');
							benefPatient=benef;
						}
						/* fiche 104 */
						//var commentL=rowData[i][18].split(/[<\>]/);
						var commentL=rowData[i][19].split(/[<\>]/);
						/* fiche 104 */
						var commentLabo=commentL[2];
						//console.log(commentL);
						/*var attention_l=rowData[i][19].split(/[<\>]/);
						var attention_labo=attention_l[2];*/
						/* fiche 104 */
						//var attention_l=rowData[i][20];
						var attention_l=rowData[i][21];
						/* fiche 104 */
						var attention_labo=attention_l;
						/*var attention_l=rowData[i][19].split(/[<>]/);
						var attention_labo=attention_l[2];
						console.log(attention_labo);*/
						
							data_demande_current= {'id': rowData[i][2],
												'codeEtude': rowData[i][3],
												'nomDemandeur': rowData[i][4],
												'nomPatient': rowData[i][5],
												'initialPatient': initialPatient,
												'numPatient':rowData[i][7],
												'numCentre': rowData[i][8],
												'nomBeneficiaire': benefPatient,
												/* fiche 104 */
												'typevisite': rowData[i][10],
												'dateVisite': rowData[i][11],
												'natureDepense': rowData[i][12],
												'montant': rowData[i][13],
												'statut': rowData[i][14],
												'creation_date': rowData[i][15],
												'date_soumission': rowData[i][16],
												'date_validation_labo': rowData[i][17],
												'commentaire_labo': commentLabo,
												'num_facture': rowData[i][20],
												/* fiche 104 */
												'attention_labo': attention_labo};

						data_demande.push(data_demande_current);
						}
						}else{
								
								for (var i=0; i < rowData.length;i++){
									var data_demande_current={};
									var cherch=rowData[i][6].search('span');
									var initialPatient = "";
									if (cherch==-1) {
											initialPatient=rowData[i][6];
									}else{
										var initialspan= rowData[i][6].split(/[<\>]/);
										var initial=initialspan[2].split('&');
										initialPatient=initial[0];
									}
									
									var cherch_benef=rowData[i][9].search('input');
									var benefPatient = "";
									if (cherch_benef==-1) {
											benefPatient=rowData[i][9];
									}else{
										var benefspan= rowData[i][9].split(/[<\>]/);                           
										var benef=benefspan[0].replace(/(\t)/g, '');
										benefPatient=benef;
									}
									/* fiche 104 */
									//var commentL=rowData[i][18].split(/[<\>]/);
									var commentL=rowData[i][19].split(/[<\>]/);
									/* fiche 104 */
									var commentLabo=commentL[2];
									/* fiche 104 */
									//var attention_l=rowData[i][20];
									var attention_l=rowData[i][21];
									/* fiche 104 */
									var attention_labo=attention_l;
									/*var attention_l=rowData[i][20].split(/[<\>]/);
									var attention_labo=attention_l[2];
									console.log(commentLabo);*/
									
									/* fiche 104 */
									//var da=rowData[i][16].split(/[<\>]/);
									
									var da=rowData[i][17].split(/[<\>]/);
									/* fiche 104 */
									var datearray=[]
									if (da) {
										da.forEach(function(item){
											var resultrelance = item.match("[0-9]{2}-[0-9]{2}-[0-9]{4} [0-9]{2}:[0-9]{2}:[0-9]{2}");
											if (resultrelance) {
												var dat=resultrelance[0];
												datearray.push(dat);
											}
										});
									}
										data_demande_current= {'id': rowData[i][2],
															'codeEtude': rowData[i][3],
															'nomDemandeur': rowData[i][4],
															'nomPatient': rowData[i][5],
															'initialPatient': initialPatient,
															'numPatient':rowData[i][7],
															'numCentre': rowData[i][8],
															'nomBeneficiaire': benefPatient,
															/* fiche 104 */
															'typevisite': rowData[i][10],
															'dateVisite': rowData[i][11],
															'natureDepense': rowData[i][12],
															'montant': rowData[i][13],
															'statut': rowData[i][14],
															'creation_date': rowData[i][15],
															'date_soumission': rowData[i][16],
															'date_relance': datearray,
															'date_validation_labo': rowData[i][18],
															'commentaire_labo': commentLabo,
															'num_facture': rowData[i][20],
															/* fiche 104 */
															'attention_labo': attention_labo};

									data_demande.push(data_demande_current);
								}
							
						}
						
					}
					//console.log(data_demande);
					var dem = JSON.stringify(data_demande);
					$("#dialogeexportFile").dialog({
						closeOnEscape: false,
							modal: true,
							title: "<?php echo trans('traitement_fichier') ;?>",
							minHeight: 50,
							open: function(event, ui) {
								$(".ui-dialog-titlebar").hide();
								$(".ui-dialog-titlebar-close").hide();
							}							
						});
					$.ajax({
						type:'POST', 
						url:"<?php echo site_url('exportExcel/extractExcelValedated_labo');?>",
						data:{'data':JSON.stringify(data_demande),'user':JSON.stringify(user)}, 
     					//dataType:'json',
						success:function(datas){
							var d= String(datas);
							var url = "<?php echo site_url();?>"+"export_valedated_labo/excel/"+d;
						    document.getElementById('dowload_excelValedated_labo').href = url;
							document.getElementById('dowload_excelValedated_labo').download = d;
							document.getElementById("dowload_excelValedated_labo").click();
							setTimeout(function(){
								$('#dialogeexportFile').dialog("close");
							}, 2000);
											
						}
					});
                }
			}, 
			/* fiche 104 */
            //{ extend: 'pdfHtml5', exportOptions: { columns: [2,3,4,5,6,7,8,9,10,11,12,13,14,15, < ?php echo $pdf;?>], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
            { extend: 'pdfHtml5', exportOptions: { columns: [2,3,4,5,6,7,8,9,10,11,12,13,14,15,16, <?php echo $pdf;?>], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
			/* fiche 104 */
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
			columns: [3,4,5,6,7,8,9,10,11,12,14, <?php echo $colfiltre;?>]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search') ; ?>",lengthMenu: "<?php echo trans('display'); ?> _MENU_ <?php echo trans('entries'); ?>"},
        paging : true,
        drawCallback: function () { 
			var api = this.api();
			var som = 0;
			if (api.row().length!=0) {
				som = parseFloat(api.column(<?php echo $colMontant;?>, {page:'current'} ).data().sum()).toFixed(2)
			}else{
				som="0";
			} 
			$( api.table().footer() ).html( '<tr><td colspan="22">'+ som ) +'</td></tr>' ; update_count(); pagination_label(); },
        
        //columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [<?php echo $coldate?>] }, { type:"num" , targets: 1 }]
		columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : targ_date }, { type:"num" , targets: 1 },{ type:"stringnum" , targets: targ_centre },{ type : 'date-rel' , targets : targ_daterelance }],
		createdRow: function( row, data, dataIndex ) {
			setTimeout(() => {
					 $(row).find('input[type="checkbox"]').prop('checked', false);
					 $("#trigger-all-checkboxes").prop('checked', false);
				}, 1000);
            }
	} );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table.buttons().container().insertBefore( '#example');

  //- Ajouter un bouton pour le filre avancé -//
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance') ; ?>
								</a>&nbsp;&nbsp;&nbsp;<span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg') ;?></i></b></span>' );
    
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
		if (data) {
			
			var dmd = data[2];
			//alert(dmd);
			var check = document.getElementById("checkbox_"+dmd);
			
			if (check.checked == true){
				check.checked = false;
			}else{
				check.checked = true;
			}
			var total = parseFloat("0.00");
		
			total = parseFloat(data[<?php echo $colMontant;?>]);
			
			for (var i=0; i < dataselected.length;i++){
				//alert(dataselected[i][2]);
				if(dmd == dataselected[i][2]){
					total = total - parseFloat(dataselected[i][<?php echo $colMontant;?>]);
				}else{
					total = total + parseFloat(dataselected[i][<?php echo $colMontant;?>]);
				}
			}
			
			
			var span = document.getElementById("idtotal");
			span.textContent = total.toFixed(2);
			//document.getElementById("idtotalselected").value =total;
		}
    	 
  	}
    );
    

} );

function selectAll(){ 
	/* fiche 104 */
	//var colcout = 13;
	var colcout = 13;
	/* fiche 104 */
    var user="<?php if (in_array($user_role, ["administrator"])) {
                        echo "administrator";
            }elseif(in_array($user_role, ["labo"])){
                echo "labo";
            }elseif(in_array($user_role, ["checker"])){
                echo "checker";
            }else{
                echo "validator";
            } ?>";
     if(user=="labo"){
		colcout = 9;
    }
	var tables = $('.dataTable').DataTable();
       	var cases = document.getElementById("trigger1-all-checkboxes");
       	var nb_datarow = tables.rows().count();
       	var nb_datasearch = tables.rows({filter: 'applied'}).count();
       	
       	var allPages = tables.cells({filter: 'applied'}).nodes( );
       	 
       	datarow = tables.rows({ page: 'all' });
       	if  (nb_datarow != nb_datasearch){
       		datarow = tables.rows({filter: 'applied', page: 'all'});
       	}
       	var total = parseFloat("0.00");
       	
       	var dataselected = datarow.data();
       	
       	if (cases.checked == true){
       		datarow.select();
       		//datas = table.rows({selected:  true}).data();
       		//total = datas.column(13).data().sum().toFixed(2);
       		//alert(datarow.count());
       		for (var i=0; i < datarow.count() ;i++){
       			dmd = dataselected[i][2];
       			/*if (i> 50){
       				alert(dataselected[i][2]);
       			}*/
       			//document.getElementById("checkbox_"+dmd).checked = true;
       			total = total + parseFloat(dataselected[i][colcout]);
       		}
       		
       		$(allPages).find('input[type="checkbox"]').prop('checked', true);
       		$(this).toggleClass('allChecked');

       		
       		
       		//alert(total);		
       	}else{
       		datarow.deselect();
       		
       		
       		$(allPages).find('input[type="checkbox"]').prop('checked', false);
       		$(this).toggleClass('allChecked');
       		
       		
       	}
       	
       	var span = document.getElementById("idtotal");
          	span.textContent = total.toFixed(2);
           //document.getElementById("idtotalselected").value =total;
}

</script>
<!-- End Datatable by Frederic smartelia -->

<?php $this->load->view('footer'); ?>