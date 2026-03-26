<?php $this->load->view('header'); ?>
<style>
body {font-family: Arial, Helvetica, sans-serif;}
.reqError{
				color: #ff0000; /*Red Color*/
				font-weight: bold;
			}

</style>
</head>
<body>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard'); ?>
            <?php if ($this->session->flashdata("status_msg") != null){
                echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; 
            }?>
			<!-- Msg si PJ ET RIB non anvoyer ajouter by Bruce 12112021 -->
            <?php if ($this->session->flashdata("status_file_msg") != null){
				if(isset($this->session->flashdata("status_file_msg")["msg_rib"])){
					echo "<span style='color:red;font-size: 15px;'>" . $this->session->flashdata("status_file_msg")["msg_rib"] . "</span>";
				}
            }?>
            <?php if ($this->session->flashdata("status_file_msg") != null){
				if(isset($this->session->flashdata("status_file_msg")["msg_pj"])){
                	echo "<span style='color:red;font-size: 15px;'>" . $this->session->flashdata("status_file_msg")["msg_pj"] . "</span>";
				} 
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
                <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator", "administratorpseudo", "checkerpseudo", "validatorpseudo"])){ echo "active"; } ?>" id="tab_1">
                    <!-- /.box-header -->
                    <!-- /modified by Samuel 07/09/2021 -->
                     <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                     <!--<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">-->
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
						<!-- Ajout ListMotif 27072021 -->
						<input type="hidden" id="ListMotif" name="ListMotif">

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
									
									<th align="center"><?php echo trans('tous'); ?>  
                           			<input  type="checkbox" id="trigger-all-checkboxes" onchange="selectAll();" />
									</th>
									 
									
                                    <th><?php echo trans('num_demand'); ?></th>
									<!-- 2 -->
									<th>
										<?php echo trans('study'); ?>
									</th>
									
									<th>
                                        <?php echo trans('demandeur' ); ?>
                                    </th>
									<th>
                                        <?php echo trans('patient' ); ?> 
                                    </th>
									<!-- 3 -->
									<th>
                                        <?php echo trans('initials'); ?>
									</th>
									<!-- 4 -->
									<th>
										<?php echo trans('num_patient'); ?>
									</th>
									<!-- 5 -->
									<th>
										<?php echo trans('num_center'); ?>
									</th>
									<!-- 6 -->
									<th>
                                        <?php echo trans('beneficiaire' ); ?>
                                    </th>
                                    <!-- fiche 104 -->
                                    <th>
                                        <?php echo trans('type_visite'); ?>
                                    </th> 
                                    <!-- fiche 104 -->
									<!-- 7 -->
									<th>
										<?php echo trans('date_visit'); ?>
									</th>
									<!-- 8 -->
                                    <th>
										<?php echo trans('nature_of_expense'); ?>
									</th>
									<!-- 9 -->
                                   
									<!-- 10 -->
                                    <th>
										<?php echo trans('amount')." (". str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ; ?>
									
									</th>
									<!-- 11 -->
                                    <th>
										<?php echo trans('status'); ?>
									</th>
									<!-- 12 -->
                                    <th>
										<?php echo trans('creation_date'); ?>
									</th>
									<!-- 13 -->
									<th>
										<?php echo trans('validation_date'); ?>
									</th>
									<th>
										<?php echo trans('comm_refus'); ?>
									</th>
									<!-- 14 -->
									<th class="text-center">
									
										<?php echo trans('action'); ?>
									</th>
								</tr>
								</thead>
								<tbody>
								
								<?php 
                                    $arr_montant = array();
                                    if(!empty($validated_ps_demands)) {
                                        foreach($validated_ps_demands as $dem){
                                        array_push($arr_montant, $dem->cout);
                                        $demand_payment_type = $dem->typePaiement;
                                        $pseudonymize_demand = $auth_user_is_pseudonymized && strtolower($demand_payment_type) === "patient"; // @Mahery 109
                                        $pseudonymize_demander = $auth_user_is_pseudonymized && $dem->typeUser === "P"; // @Mahery 109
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
								
								<?php if (in_array($dem->idEtude, ["138", "155", "149","158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308","332","152","172","173","174","177","178","179","182","184","185","186","187","188","192","193","194","195","197","198","202","203","204","205","206","207","208","211","212","213","214","222","223","224","225","226","227","228","231","233","236","239","242","243","257","259","264","268","269","274","287","289","301","304","315","345","347","360"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165","187", "2492", "568", "1105"])) { ?>
                                <?php }else{ ?>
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
                                         <?= $pseudonymize_demander ? pseudonymizeName($dem->nomDemandeur, $dem->prenomDemandeur) : ($dem->nomDemandeur . ' ' . $dem->prenomDemandeur); ?>
                                     </td>
                                    <td>
                                        <?= $auth_user_is_pseudonymized ? pseudonymizeName($dem->nom, $dem->prenom) : ($dem->nom . ' ' . $dem->prenom); ?>
                                    </td>
									<!-- 3 -->
									<td>
										<?php if ($dem->affiche_patient=='1'){
										      	 echo $dem->initialesPatient;
                                           }else{?>
										      
										      <span class="infobulle" aria-label="<?php echo trans("notify_extract");?>" ><?php echo $dem->initialesPatient; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa fa-eye-slash" style="color:darkmagenta;"></i></span>
                                            
										  <?php }?>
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
                                        <?= $pseudonymize_demand ? 
											($dem->payment_lastname === null 
                                                ? pseudonymizeBeneficiaryName($dem->nomPaiement) 
                                                : pseudonymizeName($dem->payment_lastname, $dem->payment_firstname)) 
                                            : ($dem->payment_lastname === null ? $dem->nomPaiement : $dem->payment_firstname . " " . $dem->payment_lastname) 
										?>
                                    </td>
                                    <!-- fiche 104 -->
                                    <td style="float : center ;">
									    <?php echo $dem->nomVisite; ?>
                                    </td>
                                    <!-- fiche 104 -->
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
                                                    $nature = utf8_encode($nature_GESRP)." (GESRP)";
                                                }
                                                echo $nature ;
                                                ?>
                                                <?php  
                                                         if ($dem->accompagnateur == 1 ){?>
                                                        <span style="float : right ;" class="infobulle" aria-label="<?php echo trans("accompagnateur");?>" >&nbsp;&nbsp;&nbsp;&nbsp;<img 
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
										echo $dem->date_valid;
                                         ?>
									</td>
									<td>
										<textarea class="comment" name="<?php echo 'raisonRefus_'.$dem->id;?>" id="<?php echo 'raisonRefus_'.$dem->id;?>" rows="5" cols="15" onchange="document.getElementById('Idcomment').value =this.value;" ></textarea>
                                        <!-- Ajout emailPaiement by Lalaina 27072021 -->
										<input type="hidden"  name="<?php echo 'emailPaiement_'.$dem->id;?>" value="<?= $pseudonymize_demand ? pseudonymizeEmail(
											$dem->emailPaiement, 
											$dem->nom, 
											$dem->prenom
										) : $dem->emailPaiement ?>">
												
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
										onclick="javascript:labo_actions(<?php echo $dem->id; ?>,'refused','<?php echo $msgConfirm_reject; ?>');">
											<i class="fa fa-edit"></i> <?php echo trans('reject'); ?>
										</span>
									</td>
								</tr>
								<?php } } }?>
                           </tbody>
							<tr>
							      		<!-- fiche 104 -->
                                        <!-- <td colspan="17" style="text-align:center; color:darkmagenta"><b>< ?php echo trans('total_amount_select');?> :</b> -->
										<td colspan="18" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
                                        <!-- fiche 104 -->
                                            <b><span id="idtotal">0.00</span>  <?php echo str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?></b></td>
                                              
                                  </tr>
							<tfoot>
								<tr>
									<?php for ($i = 0; $i < 17; $i++) { echo "<td></td>";} ?>
								</tr>
							</tfoot>
							</table>
							
							<input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
                           <!-- <div align="centre">
							<nav aria-label="Page navigation example mt-5">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php if($InfoPage["page"] <= 1){ echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] <= 1){ echo site_url("dashboard/validated_ps/1"); } else { echo  site_url("dashboard/validated_ps/". $InfoPage["prev"]); } ?>"><?php echo trans("previous"); ?></a>
                
        </li>

        <?php 
        $j=1;
        for($i = $InfoPage["page"]; $i <= $InfoPage["nbpage"]; $i++ ){ 
            
            if ($j <= 30){?>
        <li class="page-item <?php if($InfoPage["page"] == $i) {echo "active"; } ?>">
            <a class="page-link" href="<?php echo site_url("dashboard/validated_ps/".$i);?>"> <?= $i; ?> </a>
        </li>
       
         <?php
         }
         $j++;
        }
        
        ?>

        <li class="page-item <?php if($InfoPage["page"] >= $InfoPage["nbpage"]) { echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] >= $InfoPage["nbpage"]){echo site_url("dashboard/validated_ps/1"); } else {echo  site_url("dashboard/validated_ps/". $InfoPage["next"]);} ?>"><?php echo trans("next"); ?></a>
        </li>
    </ul>
</nav></div>-->
						</form>
                    </div>
					
					<div id="dialogeexportFile" style="display: none;" align="center"  >
							<p><?php echo trans("patienter"); ?></p>
						</div>
                    <!-- /.box-body -->
                </div>
                <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
        </div>
        <!-- nav-tabs-custom -->
    </section>
	
	<a id="dowload_excelValidated_ps" href="" download="" style="display:none;"></a>
</div>

<!-- Datatable by Frederic smartelia -->

<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
<script type="text/javascript">
function labo_action(validation_id,validation_status,mess)
{
	
var ListIdDemande ="";
	
	document.getElementById('Idstatut').value = validation_status;
	if (validation_id == 0){
		var tables = $('.dataTable').DataTable()
		var nb_datarow = tables.rows().count();
		var nb_datasearch = tables.rows({filter: 'applied', page: 'all'}).count();
		var allPages = tables.cells( ).nodes( );
		 
		datarow = tables.rows({ page: 'all' });
		if  (nb_datarow != nb_datasearch){
			datarow = tables.rows({filter: 'applied', page: 'all'});
		}
		
		var dataselected = datarow.data();
		//alert(datarow.count());
		//initialisation motif refus vide 27072021
		vide = false;
		$(allPages).find('input[type="checkbox"]').each(function(){
			
				 if(this.checked){
					 dmd=this.value;
					 //Si motif vide et statut refus� by Lalaina 27072021
					 if(validation_status=='refused'){
						 var motif = document.getElementById('raisonRefus_'+dmd).value;
						 if (motif ==""){
							 vide = true;
							}
						 }
					 if (ListIdDemande ==""){
							ListIdDemande = dmd;
							ListMotif = motif;
					}else{ 
							ListIdDemande = ListIdDemande+","+dmd;
							document.getElementById('ListIddemande').value = ListIdDemande;
							ListMotif = ListMotif+","+motif;
							document.getElementById('ListMotif').value = ListMotif;
					}
				}
			
		 });
            
           	//Champ "motif refus" obligatoire quand on refuse by Lalaina 27072021
    	if(validation_status=='refused'){
        var array = ListMotif;
    	var motif = document.getElementById('raisonRefus_'+dmd).value;
    		if (motif ==""){
    		vide = true;
    		}	
    	if(vide == true){
    		alert("<?php  echo trans('raison_refus');?>");
    		return false;
    		}
    	}	
		
	}else{
    	ListIdDemande =validation_id;
	    document.getElementById('Iddemande').value = validation_id;
	  
	}


	//alert("ListIdDemande"+ListIdDemande);
	document.getElementById('ListIddemande').value = ListIdDemande;
	if (ListIdDemande ==""){
		alert("<?php  echo trans('msg_not_checkbox');?>");
		return false;
	}else{
   	
		
	    
			if(mess != ''){
				OnSub = confirm(mess);
				if (OnSub  == true){
					document.getElementById('Idform_submit').click();
				}
			}else{
				document.getElementById('Idform_submit').click();
			
			}
		
			return true;
			
		
	}
	
    
		
}

//ajout fonction labo_actions by Lalaina 27072021
function labo_actions(validation_id,validation_status,mess)
{
	
var ListIdDemande ="";
	
	document.getElementById('Idstatut').value = validation_status;
	if (validation_id == 0){
		var tables = $('.dataTable').DataTable()
		var nb_datarow = tables.rows().count();
		var nb_datasearch = tables.rows({filter: 'applied', page: 'all'}).count();
		var allPages = tables.cells( ).nodes( );
		 
		datarow = tables.rows({ page: 'all' });
		if  (nb_datarow != nb_datasearch){
			datarow = tables.rows({filter: 'applied', page: 'all'});
		}
		
		var dataselected = datarow.data();
		//alert(datarow.count());
		
		$(allPages).find('input[type="checkbox"]').each(function(){
			
				 if(this.checked){
					 dmd=this.value;
					 //alert(dmd);
					 if (ListIdDemande ==""){
							ListIdDemande = dmd;
					}else{ 
							ListIdDemande = ListIdDemande+","+dmd;
							document.getElementById('ListIddemande').value = ListIdDemande;
							
					}
				}
			
		 });
            
       
		
	}else{
    	ListIdDemande =validation_id;
	    document.getElementById('Iddemande').value = validation_id;
	}
	//Champ "motif refus" obligatoire quand on refuse by Lalaina 27072021
	if(validation_status=='refused'){
	var com=document.getElementById("Idcomment").value;
	//alert(name);
	if (com == ''){
		alert("<?php  echo trans('raison_refus');?>");
		return false;
	}else{
   	//alert('verif_action '+validation_id+' / '+validation_status+' / '+document.getElementById('Idcomment').value);
        if(mess != ''){
            OnSub = confirm(mess);
            if (OnSub  == true){
            	document.getElementById('Idform_submit').click();
            }
    	}else{
    		document.getElementById('Idform_submit').click();
    	}
	}
	}else{
			if(mess != ''){
            OnSub = confirm(mess);
            if (OnSub  == true){
            	document.getElementById('Idform_submit').click();
            }
    	}else{
    		document.getElementById('Idform_submit').click();
    	}
			
		}
		
    
		
}
function verif_action(validation_id,validation_status,mess)
{
	var ListIdDemande ="";
	
	document.getElementById('Idstatut').value = validation_status;
	if (validation_id == 0){
		var tables = $('.dataTable').DataTable()
		var nb_datarow = tables.rows().count();
		var nb_datasearch = tables.rows({filter: 'applied', page: 'all'}).count();
		var allPages = tables.cells( ).nodes( );
		 
		datarow = tables.rows({ page: 'all' });
		if  (nb_datarow != nb_datasearch){
			datarow = tables.rows({filter: 'applied', page: 'all'});
		}
		
		var dataselected = datarow.data();
		//alert(datarow.count());
		
		$(allPages).find('input[type="checkbox"]').each(function(){
			
				 if(this.checked){
					 dmd=this.value;
					 //alert(dmd);
					 if (ListIdDemande ==""){
							ListIdDemande = dmd;
					}else{ 
							ListIdDemande = ListIdDemande+","+dmd;
							document.getElementById('ListIddemande').value = ListIdDemande;
							
					}
				}
			
		 });
            
       
		
	}else{
    	ListIdDemande =validation_id;
	    document.getElementById('Iddemande').value = validation_id;
	}
	//alert("ListIdDemande"+ListIdDemande);
	if (ListIdDemande ==""){
		alert("<?php  echo trans('msg_not_checkbox');?>");
		return false;
	}else{
   	//alert('verif_action '+validation_id+' / '+validation_status+' / '+document.getElementById('Idcomment').value);
        if(validation_status=='validate'){
			if(mess != ''){
				OnSub = confirm(mess);
				if (OnSub  == true){
					document.getElementById('Idform_submit').click();
				}
			}else{
				document.getElementById('Idform_submit').click();
			
			}
		}else{
			return true;
			
		}
	}
	
		
}
    $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
    var targ_date=[9,13,14];
    var targ_centre = [6,7];
    var targ_motif = 15;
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
        targ_date=[7,11,12,13];
        targ_centre=[5,6];
		targ_motif = 14;
    }
  //- Ajout libel� et uniter de prix -// POUR LES NB LINGE Moins  de 100000
 /*   function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?> : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php echo $InfoPage["totalMontant"] . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}

	//- Modifier libell� pagination -//
  function pagination_label() { 
      
      $('.dataTables_paginate a.previous').html('');  
      $('.dataTables_paginate a.next').html('');
      
      $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
      $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong><?php echo $InfoPage["nbtotalpage"];?></strong> | <?php echo trans('demand_affiche'); ?> : <strong><?php echo $InfoPage["debut"];?></strong> <?php echo trans('jusqua'); ?> <strong><?php echo $InfoPage["fin"]?></strong>' ); 
      
  }*/

//- Ajout libel� et uniter de prix -// POUR LES NB LINGE Moins  de 100000
  function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?>: </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php $total = (array_sum($arr_montant) == 0) ? '0' : number_format(array_sum($arr_montant), 2, '.', '');echo $total . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}

  //- Modifier libell� pagination -//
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
    // $.fn.dataTable.moment('DD/MM/YY');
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
					var data_demande=[];
					var rowData = table.rows( { selected: true } ).data();
					var user="<?php if (in_array($user_role, ["administrator"])) {
                        		echo "administrator";
								}elseif(in_array($user_role, ["labo"])){
									echo "labo";
								}elseif(in_array($user_role, ["checker"])){
									echo "checker";
								}else{
									echo "validator";
								} ?>";
					for (var i=0; i < rowData.length;i++){
						var data_demande_current={};
						var cherch=rowData[i][5].search('span');
						var initialPatient = "";
						var showinitialPatient = 0;
						if (cherch==-1) {
								initialPatient=rowData[i][5];
								showinitialPatient=1;
						}else{
					   	var initialspan= rowData[i][5].split(/[<\>]/);
					   	var initial=initialspan[2].split('&');
						initialPatient=initial[0];
						if (user=="labo") {                            
                            showinitialPatient=0;
                        }else{
                            showinitialPatient=1;
                        }
					   }
					   
                       var cherch_benef=rowData[i][8].search('input');
					   var benefPatient = "";
					   if (cherch_benef==-1) {
							benefPatient=rowData[i][8];
					   }else{
					   	var benefspan= rowData[i][8].split(/[<\>]/);                           
					   	var benef=benefspan[0].replace(/(\t)/g, '');
						benefPatient=benef;
					   }
					    data_demande_current= {'id': rowData[i][1],
											'codeEtude': rowData[i][2],
											'nomDemandeur': rowData[i][3],
											'nomPatient': rowData[i][4],
						  					'initialPatient': initialPatient,
						  					'numPatient':rowData[i][6],
											'numCentre': rowData[i][7],
											'nomBeneficiaire': benefPatient,
											/* fiche 104 */
											'typevisite': rowData[i][9],
											'dateVisite': rowData[i][10],
											'natureDepense': rowData[i][11],
											'montant': rowData[i][12],
											'statut': rowData[i][13],
											'creation_date': rowData[i][14],
											'date_valid': rowData[i][15],
											/* fiche 104 */
											'showinitialPatient': showinitialPatient};

					   data_demande.push(data_demande_current);
					}
					var dem = JSON.stringify(data_demande);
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
					$.ajax({
						type:'POST', 
						url:"<?php echo site_url('exportExcel/extractExcelValidated_ps');?>",
						data:{'data':JSON.stringify(data_demande)}, 
     					//dataType:'json',
						success:function(datas){
							var d= String(datas);
							var url = "<?php echo site_url();?>"+"export_validated_ps/excel/"+d;
						    document.getElementById('dowload_excelValidated_ps').href = url;
							document.getElementById('dowload_excelValidated_ps').download = d;
							document.getElementById("dowload_excelValidated_ps").click();
							setTimeout(function(){
								$('#dialogeexportFile').dialog("close");
							}, 2000);
											
						}
					});
                }
			},
			/* fiche 104 */
            //{ extend: 'pdfHtml5', exportOptions: { columns: [1,2, 3,4,5,6,7,8,9,10,11,12,13,14], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
		    { extend: 'pdfHtml5', exportOptions: { columns: [1,2, 3,4,5,6,7,8,9,10,11,12,13,14,15], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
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
            threshold: 0.001,
            columns: [ 1,2,3,4,5,6,7,8,9,10,11,13,15,16,17]
        },
        language: {
"paginate": {
        "next":       "<?php echo trans('prev'); ?>",
        "previous":   "<?php echo trans('next'); ?>"
    },

"infoFiltered": "(<?php echo trans('from_entries'); ?> _MAX_ <?php echo trans('total_entries'); ?>)",
select: {
rows: {
_: "%d <?php echo trans('selected_rows'); ?>"
}
},
"lengthMenu": "<?php echo trans('display'); ?> _MENU_ <?php echo trans('entries'); ?>", 
sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        ordering : true,
		//modifier by Bruce 07012022
        //drawCallback: function () { var api = this.api(); $( api.table().footer() ).html( '<tr><td colspan="18">'+ parseFloat(api.column( 11, {page:'current'} ).data().sum()).toFixed(2) ) +'</td></tr>' ; update_count(); pagination_label(); },
drawCallback: function () {
		var api = this.api(); 
 		var info = $('.dataTables_info').text();

var infos = info.split(" ");
    var infos1 = infos[1] ;

    var infos3 = infos[3] ;
    var infos5 = infos[5] ;
    if ( infos1 == 1 && infos3 == 1 && infos5 == 1) {$('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
    else if ( infos1 == 0 && infos3 == 0 && infos5 == 0){ $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); };
   
		var som = 0;
		if (api.row().length!=0) {
			som = parseFloat(api.column(12, {page:'current'} ).data().sum()).toFixed(2)
		}else{
			som="0";
		}
		$( api.table().footer() ).html( '<tr><td colspan="18">'+ som ) +'</td></tr>' ; 
		update_count(); 
		pagination_label(); 
	},        
columnDefs: [ { visible: true , targets : 0 }, { type : 'date-eu' , targets : targ_date }, { type:"num" , targets: 1 },{ type:"stringnum" , targets: targ_centre },{ type:"textarea" , targets: targ_motif }],
createdRow: function( row, data, dataIndex ) {
	setTimeout(() => {
					 $(row).find('input[type="checkbox"]').prop('checked', false);
					 $("#trigger-all-checkboxes").prop('checked', false);
				}, 1000);
            }     
    } );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table.buttons().container().insertBefore( '#example');

  //- Ajouter un bouton pour le filre avanc� -//
$("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:labo_action(0,'+"'send','<?php echo trans('if_allsend_request'); ?>'"+');"><i class="fa fa-edit"></i>&nbsp;<?php echo trans('all_send'); ?></a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter" href="javascript:labo_action(0,'+"'refused','<?php echo trans('if_allreject_request'); ?>'"+');"><i class="fa fa-edit"></i>&nbsp;<?php echo trans('all_refused'); ?></a><span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg');?></i></b></span>' );
   	
  //- Afficher les filtres apr�s clic sur le bouton filtre avanc� -// 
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
			/* fiche 104 */
			//total = parseFloat(data[11]);
			total = parseFloat(data[12]);
			/* fiche 104 */
			
			for (var i=0; i < dataselected.length;i++){
				
				if(dmd == dataselected[i][1]){
					/* fiche 104 */
					//total = total - parseFloat(dataselected[i][11]);
					total = total + parseFloat(dataselected[i][12]);
					/* fiche 104 */
				}else{
					/* fiche 104 */
					//total = total - parseFloat(dataselected[i][11]);
					total = total + parseFloat(dataselected[i][13]);
					/* fiche 104 */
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

    	
    	var tables = $('.dataTable').DataTable()
    	var cases = document.getElementById("trigger-all-checkboxes");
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
				//modifier by Bruce 07012022
    			dmd = dataselected[i][1];
    			/*if (i> 50){
    				alert(dataselected[i][2]);
    			}*/
    			//document.getElementById("checkbox_"+dmd).checked = true;
				//modifier by Bruce 07012022
				/* fiche 104 */
    			//total = total + parseFloat(dataselected[i][11]);
    			total = total + parseFloat(dataselected[i][13]);
				/* fiche 104 */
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
       // document.getElementById("idtotalselected").value =total;
        	
    }
	function myFunction(){
		
	}
</script>
<!-- End Datatable by Frederic smartelia -->

<?php $this->load->view('footer'); ?>