<?php $this->load->view('header'); ?>

<style>
input[type="number"]{
border:none;
background-color : darkmagenta !important; 
font-size: 16px !important;

}

div.dt-buttons {
	display: flex;
}

.pagination-wrapper {
    padding: 10px;
    text-align: center;
    margin-top: 20px;
}

.pagination-wrapper a {
    padding: 8px 6px;
    background-color: white;
    color: #000000;
    text-decoration: none;
    border-radius: 5px;
    border: 1px solid #e9e9e9;
    margin-right: 2px !important;
    transition: background-color 0.3s ease;
}

.pagination-wrapper a.active {
    background-color: #3c8dbc !important;
    color: white;
}

.pagination-wrapper a.disabled {
    background-color: #f1f1f1;
    color: #ccc;
    cursor: not-allowed;
    border-color: #ddd;
}

.pagination-wrapper a:hover:not(.disabled) {
    background-color: #ddd;
}




</style>
<?php if($is_allowed_to_pay): ?>
<input type="hidden" id="pay-trans" value="<?= trans("pay_with_bridge") ?>">
<?php endif ?>
<?php
    global $LANG;
?>
<input type="hidden" id="translations" value='<?= htmlspecialchars(json_encode($LANG->language), ENT_QUOTES, 'UTF-8') ?>'>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard'); ?>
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
                <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator", "labo","administratorpseudo", "checkerpseudo", "validatorpseudo"])){ echo "active"; } ?>" id="tab_1">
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
                        <input type="hidden" id="payment_status" name="payment_status">
                        <input type="hidden" id="Iddemande" name="Iddemande">
                        <input type="hidden" id="ListIddemande" name="ListIddemande">
                        <input type="submit" id="Idform_submit" value="submit"class="hide"/>
                        
                                                               
                                                    <?php
							if($user_role != "labo")
							{
								$this->load->view("dashboard/multiple-checkbox");
							}
                                                    ?>
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
							<thead>
							<tr style="background-color:darkmagenta;">
							<th colspan="9" style="background-color:darkmagenta;font-size:16;color:white"></th>
                			<th colspan="6" style="background-color:darkmagenta;font-size:14;color:darkmagenta;">
                				<select id="codeEtude" name="codeEtude" required onChange="javascript:document.getElementById('payment_status').value='';document.getElementById('Idform_submit').click();" >
                				<?php if($etude_Encours == 0) {?>
                        				<option value="0"><?php  echo trans('please_make_choice');?></option>
                        		<?php } ?>
                        				<?php
                        							
                        					foreach($etudes as $key => $value){
                        					    
                        				?>
                        				<option value="<?php echo $value["id"]; ?>"  <?php if ($value["id"] == $etude_Encours) {echo "selected";}?>><?php echo $value["code"].'  -  '.$value["nomEtude"].'  -  '.$value["labo"]; ?></option>
                        				<?php
                        					}
                        				?>
                        		</select>
                			</th>
                 		 <th  colspan="7" style="background-color:darkmagenta;font-size:16;color:white;text-align:right">
                 		  
                         </th>
 						</tr>
								<tr>
									<!-- 1 -->
									 <th><div style="display : none ;"><input type="checkbox" id="trigger1-all-checkboxes" /></div></th>
									<th align="center">Tous<input type="checkbox" id="trigger-all-checkboxes" onchange="selectAll();"/></th>
                                        <!-- 1 prime -->
									<th><?php echo trans('num_demand'); ?></th>
									<!-- 2 -->
									<th>
										<!--?php filter_like_excel("Etude", "code", "codeEtude", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('study'); ?>
									</th>
									<!-- 3 -->
									
									<?php if(!in_array($user_role, ["labo"]))
                                         { ?>
									<th>
                                            <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo trans('demandeur'); ?>
                                    </th>
									<th>
                                            <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo trans('patient'); ?> 
                                    </th>
										 <?php  } ?>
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
									<?php if(!in_array($user_role, ["labo"]))
                                         { ?>
									<th>
											<?php echo trans('beneficiary_category'); ?>
										</th>
										<th>
                                            <?php echo trans('beneficiary_name'); ?>
                                        </th>
                                        <?php  } ?>
									<!-- fiche 104 -->
									<th>
										<?php echo trans('type_visite'); ?>
									</th> 
									<!-- fiche 104 -->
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
										<?php echo trans('amount')." (". str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ; ?>
									</th>
									<!-- 11 -->
                                    <th style="text-align:center";>
										<!--?php filter_like_excel("Statut", "statut", "statut", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('rib');?>
									</th>
									<!-- 12 -->
                                    <th>
										<!--?php filter_like_excel("Date de réception", "dateReception", "dateReception", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('bicPaiement'); ?>
									</th>
									<!-- 12 -->
                                    <th>
										<!--?php filter_like_excel("Date de réception", "dateReception", "dateReception", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('pays'); ?>
									</th>
									<!-- 12 -->
                                    <th>
										<!--?php filter_like_excel("Date de réception", "dateReception", "dateReception", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('comment_payment'); ?>
									</th>

                                    <th>
										<!--?php filter_like_excel("Date de réception", "dateReception", "dateReception", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('date_reelle_paiement'); ?>
									</th>
									<!-- 13 -->
									<th>
										<!--?php filter_like_excel("Date de validation", "dateTreatment", "dateTreatment", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('validation_date');?> labo
									</th>
									
									<th ><?php echo trans('num_fact'); ?></th>
									<th style="width: 75px;"><?php echo trans('commentary'). " Labo"; ?></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
									<!-- 14 -->
									<!--th class="text-center" colspan="<?php //echo (in_array($user_role,["checker","administrator"]))?3:2; ?>"-->
									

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
									$numePatient= $dem->noPatient;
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
									<td>
                                                
                                            </td>
									<td>
											
                                                   <input   type="checkbox" class="checkboxes" id="checkbox_<?php echo $dem->id; ?>" name="checkbox[]" value="<?php echo $dem->id; ?>"/>
										
                                            </td>
									<td>
										<?php echo $dem->id; ?>
									</td>
									<!-- 2 -->
									<td>
										<?php echo $dem->codeEtude; ?>
									</td>
									<!-- 3 -->
									
									 <?php
                                        if(!in_array($user_role, ["labo"]))
                                        { ?>
                                    <td>
                                        <?php echo utf8_encode($dem->nomDemandeur) . ' ' . utf8_encode($dem->prenomDemandeur);?>
                                    </td>
									<td>
                                        <?php echo utf8_encode($dem->nom) . ' ' . utf8_encode($dem->prenom);  ?>
                                    </td>
                                        <?php } ?>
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
									<?php
                                        if(!in_array($user_role, ["labo"]))
                                        { ?>
                                    <td>
											<?php echo $dem->beneficiary_category; ?>
										</td>
										<td>
                                        <?php
                                            echo utf8_encode($dem->nomPaiement);
                                        ?>
                                    </td>
                                        <?php } ?>
									<!-- fiche 104 -->
									<td style="float : center ;">
										<?php echo $dem->nomVisite; ?>
									</td>
									<!-- fiche 104 -->	
									<!-- 7 -->
									<td>
										<?php
											echo $dem->date;
                                        ?>
									</td>
									<!-- 8 -->
                                    <td>
										<?php echo trans($dem->nature); ?>
										<?php  
                                            if ($dem->accompagnateur == 1 ){?>
                                                <span style="float : right ;" class="infobulle" aria-label="<?php echo trans("accompagnateur");?>" >&nbsp;&nbsp;&nbsp;&nbsp;<img 
													src="<?php echo site_url('assets/images/accompagnateur.png'); ?>"
													alt="Grapefruit slice atop a pile of other slices">
												</span>
                                                 
                                        <?php  }?>
									</td>
									<!-- 9 -->
                                    
									<!-- 10 -->
                                    <td style="text-align:right;">
										<?php echo $dem->cout/*." (en euros TTC)"*/; ?>
									</td>
									<!-- 11 -->
                                    <td><?php echo $dem->ribPaiement;?>
										
									</td>
									<!-- 11 -->
                                    <td><?php echo $dem->bicPaiement;?>
										
									</td>
									<!-- 11 -->
                                    <td><?php echo utf8_encode($dem->paysPaiement);?>
										
									</td>
									<!-- 12 -->
                                    <td>
                                              <textarea class="comment"  name="<?php echo 'payerComment_'.$dem->id;?>" id="<?php echo 'payerComment_'.$dem->id;?>" rows="2" cols="10" ><?php echo   $dem->payerComment ?></textarea>
                                    </td>
									<!-- 13 -->
									<td>
											<div class="input-group">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input type="text" value="" data-date-format="dd/mm/yyyy"  class="pull-right datepicker" id="<?php echo 'date_reelle_paiement_'.$dem->id;?>" name="<?php echo 'date_reelle_paiement_'.$dem->id;?>" autocomplete="on">
                                                                
                                            </div>
									
									</td>
									<td>
										<?php echo $dem->date_valid_labo;?>
									</td>
									
									<td>
                                         <?php echo $dem->numero_cheque; ?>
                                    </td>
									<!-- 15 -->
                                    <td>
                                 				<textarea disabled name="validatorLaboComment" id="comment_validation" rows="2" cols="10" onchange="document.getElementById('Idcomment').value =this.value;"><?php echo   $dem->validatorLaboComment ?></textarea>
											</td>
									<!-- 16 -->
									<td>
										<?php echo $numePatient;?>
									</td>
									<!-- 23 -->
									<td>
										<?php echo $dem->nomPaiementnonPseudo; ;?>
									</td>
									<!-- 24 -->
									<td>
										<?php echo $dem->ribPaiementnonPseudo; ;?>
									</td>
									
									<td>
										<input type="hidden" id="<?php echo 'edition_'.$dem->id;?>" value="<?php echo $dem->edition; ;?>">
									</td>
                                  
								</tr>
								<?php } ?>
								<?php endforeach; endif; ?>
                                                                
							</tbody>
							<tr>
                                   	<!-- fiche 104 -->
									<!-- <td colspan="21" style="text-align:center; color:darkmagenta"><b>< ?php echo trans('total_amount_select');?> :</b> -->
									<td colspan="21" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
									<!-- fiche 104 --> 
                                        <b><span id="idtotal">0.00</span>  <?php echo str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?></b></td>
                                  </tr>
                                  <?php 
							 $colplus = 0;
							 /* fiche 104 */
							 //$colMontant=12;
							 $colMontant=13;
							 /* fiche 104 */
							 if ($user_role == "checker" || $user_role == "checkerpseudo"): 
							 $colplus = 0; 
							 elseif ($user_role == "labo"): 
							 $colplus = -6;
							 /* fiche 104 */
							 //$colMontant=9;
							 $colMontant = 10;
							 /* fiche 104 */
							 elseif ($user_role == "administrator" || $user_role == "administratorpseudo"):
							 $colplus = 0;
							 elseif ($user_role == "validator" || $user_role == "validator"):
							 $colplus = 0;
							 endif;?>
							<tfoot>
								<tr>
									<?php for ($i = 0; $i < 19+$colplus; $i++) { echo "<td></td>";} ?>
								</tr>
							</tfoot>
							</table>
							<!-- fiche 165 -->
							<!-- Pagination -->
							<div class="pagination-wrapper" style="text-align: center; margin-top: 20px;">
								<!-- Bouton Précédent, désactivé si on est à la première page -->
								<a href="<?php echo ($page > 1) ? site_url('accolades/accolade/' . ($page - 1)) : '#'; ?>" class="prev <?php echo ($page == 1) ? 'disabled' : ''; ?>">
									<?php echo trans('previous'); ?>
								</a>

								<!-- Pagination des pages -->
								<?php for ($i = 1; $i <= $totalPages; $i++): ?>
									<a href="<?php echo site_url('accolades/accolade/' . $i); ?>" class="page <?php echo ($i == $page) ? 'active' : ''; ?>">
										<?php echo ($i - 1) * 100 + 1 . ' - ' . min($i * 100, $total); ?>
									</a>
								<?php endfor; ?>

								<!-- Bouton Suivant, désactivé si on est à la dernière page -->
								<a href="<?php echo ($page < $totalPages) ? site_url('accolades/accolade/' . ($page + 1)) : '#'; ?>" class="next <?php echo ($page == $totalPages) ? 'disabled' : ''; ?>">
									<?php echo trans('next'); ?>
								</a>
							</div>

							<input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
                           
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
	<!--iframe id="dowload_excel_accolade" style="display:none;"></iframe-->	
	<a id="dowload_excel_accolade" href="" download="" style="display:none;"></a>
</div>

<!-- Datatable by Frederic smartelia -->
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
<script type="text/javascript">
function myFunction() {
  
}
function labo_action(validation_idgroup,validation_status,mess)
{
	var ListIdDemande ="";
	//alert(validation_idgroup);
	var listid = validation_idgroup.split(",");
	
	document.getElementById('payment_status').value = validation_status;
	
	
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
		hors_accolade = false;
		/* fiche 129 */ 
		//var demande_pseudo = false;
		var date_p = true;
		$(allPages).find('input[type="checkbox"]').each(function(){
			
				 if(this.checked){
					 dmd=this.value;
					 //alert(dmd);
					var hasId = listid.includes(dmd);
					if (hasId ==true){
						var date_reelle_p = $("#date_reelle_paiement_"+dmd).val();
						if (date_reelle_p=="") {
							date_p = false;
						}
    					if (ListIdDemande ==""){
    							ListIdDemande = dmd;
    					}else{
    						
    							ListIdDemande = ListIdDemande+","+dmd;
    							document.getElementById('ListIddemande').value = ListIdDemande;
    							
    					}
					 }else{
						// dmd non incul dan sl'acollade
						 alert ("La demande "+dmd+" est hors accolade.Veuillez recocher les demandes pour cet accolade");
						 hors_accolade =true;
					 }
				}
			
		 });
            
       
		document.getElementById('ListIddemande').value = ListIdDemande;
	//alert(document.getElementById('ListIddemande').value);
	if (hors_accolade == false){
		if (ListIdDemande ==""){
			alert("<?php  echo trans('msg_not_checkbox');?>");
			return false;
		}else{
		   if (date_p==false) {
				alert("<?php  echo trans('renseigner_date_reelle_paiement');?>");
				return false;
			}else{
					if(mess != ''){
						OnSub = confirm(mess);
						if (OnSub  == true){												
							document.getElementById('Idform_submit').click();						
						}
					}else{
						//document.getElementById('Idform_submit').click();
						if (demande_pseudo==true) {
								alert("<?php  echo trans('error_msg_demande_pseudo');?>");
							}else{							
								document.getElementById('Idform_submit').click();
							}
					}
				}else{
					alert("< ?php  echo trans('error_msg_demande_pseudo');?>");
				} */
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
	}else{
		
		return false;
	}
	
 
}


    $(document).ready(function() {
		/* fiche 165 */
		$('#example').on('click', 'textarea, input, select, button, a, .ui-datepicker, .ui-datepicker-header, .ui-datepicker-calendar, #rangePagerInner, #rangePagerInner .rangeBtn', function (e) {
			e.stopPropagation();
		});
		
		$(document).on("change", ".datepicker", function() {	
			var id = $(this).attr("id");
			$("#" +id).val($(this).val());
		});
		
    	//Ajout libel� et uniter de prix -//
    	function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;">Sous Total : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php $total = (array_sum($arr_montant) == 0) ? '0' : number_format(array_sum($arr_montant), 2, '.', ''); echo $total . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}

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
        var table = $('#example').DataTable( {
			/* fiche 104 */
        	//columnDefs: [ { visible: false , targets : [0,21] },{ type: 'date-eu', 'targets': [10,18] },{ type:"num" , 'targets': [1,12] },{ type:"stringnum" , 'targets': [7,8] },{ type:"dateinput" , 'targets': [17] }],
			columnDefs: [ { visible: false , targets : [0,22,23,24,25] },{ type: 'date-eu', 'targets': [10,18] },{ type:"num" , 'targets': [1,12] },{ type:"stringnum" , 'targets': [7,8] },{ type:"dateinput" , 'targets': [17] }],
			/* fiche 104 */
			createdRow: function( row, data, dataIndex ) {
				setTimeout(() => {
					 $(row).find('input[type="checkbox"]').prop('checked', false);
					 $("#trigger-all-checkboxes").prop('checked', false);
				}, 1000);
				},
        	lengthChange: false,
    		pageLength: 25,
    		buttons: ['excel','pdf'],
            buttons: [{
                text: 'Excel',
                action: function () {
                    var beneficiaire=[];
					var iddemande=[];
					var arraynumepatient=[];
					var arrayrib=[];
					
					var data_demande=[];
					var rowData = table.rows( { selected: true } ).data();
					var user="<?php if (in_array($user_role, ["administrator","administratorpseudo"])) {
                        		echo "administrator";
								}elseif(in_array($user_role, ["labo"])){
									echo "labo";
								}elseif(in_array($user_role, ["checker","checkerpseudo"])){
									echo "checker";
								}else{
									echo "validator";
								} ?>";
					
					for (var i=0; i < rowData.length;i++){
						
						var data_demande_current={};
						if (beneficiaire.includes(rowData[i][23])==false) {
							beneficiaire.push(rowData[i][23]);
						}
						/* fiche 104 */
						//if (arraynumepatient.includes(rowData[i][21])==false) {
						//	arraynumepatient.push(rowData[i][21]);
						if (arraynumepatient.includes(rowData[i][22])==false) {
							arraynumepatient.push(rowData[i][22]);
						}
						//if (arrayrib.includes(rowData[i][13])==false) {
						//	arrayrib.push(rowData[i][13]);
						if (arrayrib.includes(rowData[i][24])==false) {
							arrayrib.push(rowData[i][24]);
						}
						
						/* fiche 104 */
						iddemande.push(rowData[i][2]);
						
					   var cherch=rowData[i][6].search('span');
					   var initialPatient = "";
					   if (cherch==-1) {
							initialPatient=rowData[i][6];
					   }else{
					   	var initialspan= rowData[i][6].split(/[<\>]/);
					   	var initial=initialspan[2].split('&');
						   if (user=="labo") {
                            initialPatient="";
                        }else{
                            initialPatient=initial[0];
                        }
						
					   }
					   /* fiche 104 */
					   //var natur =rowData[i][11];
					   var natur =rowData[i][12];
					   /* fiche 104 */
					   var regexnature =/<span\b[^>]*>[\s\S]*?<\/span>/gi;
					   //var nature1 = natur.replace(new RegExp("[\t]", 'g'),""); 
					   var naturef = natur.replace(regexnature, '');
					   naturef=naturef.replace(/\s+/g, ' ').trim();
					   /* fiche 104 */
					   //var commentairePaiement= rowData[i][16].split(/[<\>]/);
					   //var commentaireLabo= rowData[i][20].split(/[<\>]/);
					   var commentairePaiement= rowData[i][17].split(/[<\>]/);
					   var commentaireLabo= rowData[i][21].split(/[<\>]/);
					   /* fiche 104 */
					   
					   var regexDate = /value="(\d{2}\/\d{2}\/\d{4})"/;
					   var match = rowData[i][18].match(regexDate);
					   var date_reelle_paiement= null;
					   if (match) {
							date_reelle_paiement = match[1];
						}
					  data_demande_current= {'id': rowData[i][2],
											'codeEtude': rowData[i][3],
											'nomDemandeur': rowData[i][4],
											'nomPatient': rowData[i][5],
						  					'initialPatient': initialPatient,
						  					'numPatient':rowData[i][7],
											'numCentre': rowData[i][8],
											'nomBeneficiaire': rowData[i][9],
											'nomBeneficiairenonpseudo': rowData[i][23],
											/* fiche 104 */
											'typevisite': rowData[i][10],
											'dateVisite': rowData[i][11],
											'natureDepense': naturef,
											'montant': rowData[i][13],
											'rib': rowData[i][14],
											'ribnonpseudo': rowData[i][24],
											'bic': rowData[i][15],
											'pays': rowData[i][16],
											'commentairePaiement': commentairePaiement[2],
											'date_reelle_paiement': date_reelle_paiement,
											'dateValidationLabo': rowData[i][19],
											'numFacture': rowData[i][20],
											'commentaireLabo': commentaireLabo[2]
											/* fiche 104 */};

					   data_demande.push(data_demande_current);
					}
					var dem = JSON.stringify(data_demande);
					var id_etude= $("#codeEtude").val();
					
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
						url:"<?php echo site_url('dashboard/extractExcelAccolade');?>",
						//data:{'data':JSON.stringify(data_demande),'beneficiaire':beneficiaire}, 
						data:{'data':JSON.stringify(data_demande),'beneficiaire':JSON.stringify(beneficiaire),'arraynumepatient':JSON.stringify(arraynumepatient),'arrayrib':JSON.stringify(arrayrib),'devise':"<?php echo str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')); ?>",'id_etude':id_etude}, 
     					dataType:'json',
						success:function(data){
							//var data = JSON.parse(datas);
							
							if (data.status==false) {
								var error = [];
								if (data.statuspasBic==true) {
									error.push("<?php echo trans('exportErrorpasdebic'); ?>");
								}
								if (data.statuspluRib==true) {
									error.push("<?php echo trans('exportErrorplsRib'); ?>");
								}
								if (data.ribIncorrect==true) {
									error.push("<?php echo trans('exportErrorribincorrect'); ?>");
								}
								
									let maPremierePromesse = new Promise((resolve, reject) => {
										var msgerror= "";
										if (error.length>1) {
											msgerror="<?php echo trans('exportError'); ?>"+" : ";
											error.forEach(element => {
												msgerror = msgerror+ "\n"+"-"+element;
											});
										}else{
											msgerror="<?php echo trans('exportError'); ?>"+" : "+error[0];
										}
										setTimeout(function(){
											$('#dialogeexportFile').dialog("close");
											resolve(msgerror);
										}, 2000);
									})

									maPremierePromesse.then((messageReussite) => {
										
										setTimeout(function(){
												alert (messageReussite);
											}, 500);
									});
								
							}else{
								setTimeout(function(){
										$('#dialogeexportFile').dialog("close");
								}, 2000);
								var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(data.name)+'&filePathParent='+encodeURIComponent(data.filePathParent)+'&filePathChild='+encodeURIComponent(data.filePathChild);
                    			window.location.href = downloadUrl;
							}
							
											
						},
					error: function (request, status, error) {
						
					}
						});
                }
            },
			{
                text: 'PDF',
                action: function () {
                    var beneficiaire=[];
					var iddemande=[];
					var arraynumepatient=[];
					var arrayrib=[];
					var user="administrator";
					var data_demande=[];
					var rowData = table.rows( { selected: true } ).data();
					
						
					for (var i=0; i < rowData.length;i++){
						
						var data_demande_current={};
						if (beneficiaire.includes(rowData[i][23])==false) {
							beneficiaire.push(rowData[i][23]);
						}
						if (arraynumepatient.includes(rowData[i][22])==false) {
							arraynumepatient.push(rowData[i][22]);
						}
						if (arrayrib.includes(rowData[i][24])==false) {
							arrayrib.push(rowData[i][24]);
						}
						iddemande.push(rowData[i][2]);
						
						var cherch=rowData[i][6].search('span');
					   var initialPatient = "";
					   if (cherch==-1) {
							initialPatient=rowData[i][6];
					   }else{
					   	var initialspan= rowData[i][6].split(/[<\>]/);
					   	var initial=initialspan[2].split('&');
						   if (user=="labo") {
                            initialPatient="";
                        }else{
                            initialPatient=initial[0];
                        }
						
					   }
					   /* fiche 104 */
					   //var natur =rowData[i][11];
					   var natur =rowData[i][12];
					   /* fiche 104 */
					   natur = natur.replace(new RegExp("<span.*>(.*)<\/span>", 'g'),"");
					   natur = natur.replace(new RegExp("[\t]", 'g'),"");
					   var commentairePaiement= rowData[i][16].split(/[<\>]/);
					   var commentaireLabo= rowData[i][20].split(/[<\>]/);
					   /* fiche 104 */
					   //var commentairePaiement= rowData[i][16].split(/[<\>]/);
					   //var commentaireLabo= rowData[i][20].split(/[<\>]/);
					   var commentairePaiement= rowData[i][17].split(/[<\>]/);
					   var commentaireLabo= rowData[i][21].split(/[<\>]/);
					   /* fiche 104 */
					   var regexDate = /value="(\d{2}\/\d{2}\/\d{4})"/;
					   var match = rowData[i][18].match(regexDate);
					   var date_reelle_paiement= null;
					   if (match) {
							date_reelle_paiement = match[1];
						}
					  data_demande_current= {'id': rowData[i][2],
											'codeEtude': rowData[i][3],
											'nomDemandeur': rowData[i][4],
											'nomPatient': rowData[i][5],
						  					'initialPatient': initialPatient,
						  					'numPatient':rowData[i][7],
											'numCentre': rowData[i][8],
											'nomBeneficiaire': rowData[i][9],
											'nomBeneficiairenonpseudo': rowData[i][23],
											/* fiche 104 */
											'typevisite': rowData[i][10],
											'dateVisite': rowData[i][11],
											'natureDepense': natur,
											'montant': rowData[i][13],
											'rib': rowData[i][14],
											'ribnonpseudo': rowData[i][24],
											'bic': rowData[i][15],
											'pays': rowData[i][16],
											'commentairePaiement': commentairePaiement[2],
											'date_reelle_paiement': date_reelle_paiement,
											'dateValidationLabo': rowData[i][19],
											'numFacture': rowData[i][20],
											'commentaireLabo': commentaireLabo[2]
											/* fiche 104 */};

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
						url:"<?php echo site_url('dashboard/extractPdfAccolade');?>",
						//data:{'data':JSON.stringify(data_demande),'beneficiaire':beneficiaire},
						data:{'data':JSON.stringify(data_demande),'beneficiaire':JSON.stringify(beneficiaire),'arraynumepatient':JSON.stringify(arraynumepatient),'arrayrib':JSON.stringify(arrayrib),'devise':"<?php echo str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')); ?>"}, 
     					//dataType:'json',
						success:function(datas){
							var d= String(datas);
							var url = "<?php echo site_url();?>"+"export_accolade/pdf/"+d;
							document.getElementById('dowload_excel_accolade').href = url;
							document.getElementById('dowload_excel_accolade').download = d;
							document.getElementById("dowload_excel_accolade").click();
							setTimeout(function(){
								$('#dialogeexportFile').dialog("close");
										
							}, 2000);
						}
					});
                }
            },
			<?php if($this->session->userdata('iddevise')==1){ ?>
			{
                text: 'XML',
                action: function () {
                    					
					var data_demande=[];
					var beneficiaire=[];
					var arraynumepatient=[];
					var arrayrib=[];
					var rowData = table.rows( { selected: true } ).data();
					var idDevise="<?php echo $this->session->userdata('iddevise'); ?>";
					
					for (var i=0; i < rowData.length;i++){
						
						var data_demande_current={};
						if (beneficiaire.includes(rowData[i][23])==false) {
							beneficiaire.push(rowData[i][23]);
						}
						if (arraynumepatient.includes(rowData[i][22])==false) {
							arraynumepatient.push(rowData[i][22]);
						}
						if (arrayrib.includes(rowData[i][24])==false) {
							arrayrib.push(rowData[i][24]);
						}
						var natur =rowData[i][12];
					   	natur = natur.replace(new RegExp("<span.*>(.*)<\/span>", 'g'),"");
					   	natur = natur.replace(new RegExp("[\t]", 'g'),"");
						   var cherch=rowData[i][6].search('span');
					   var initialPatient = "";
					   if (cherch==-1) {
							initialPatient=rowData[i][6];
					   }else{
					   	var initialspan= rowData[i][6].split(/[<\>]/);
					   	var initial=initialspan[2].split('&');
						initialPatient=initial[0];
						
					   }
					  	data_demande_current= {'id': rowData[i][2],
											'codeEtude': rowData[i][3],
											'nomDemandeur': rowData[i][4],
											'nomPatient': rowData[i][5],
											'initialPatient': initialPatient,
						  					'numPatient':rowData[i][7],
											'numCentre': rowData[i][8],
											'nomBeneficiaire': rowData[i][23],
											//'dateVisite': rowData[i][11],
											//'natureDepense': natur,
											'montant': parseFloat(rowData[i][13]),
											'rib': rowData[i][24],
											//'dateValidationLabo': rowData[i][19],
											'numFacture': rowData[i][20]};

					   data_demande.push(data_demande_current);
					}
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
						url:"<?php echo site_url('dashboard/extractXmlAccolade');?>",
						//data:{'data':JSON.stringify(data_demande),'beneficiaire':beneficiaire}, 
						data:{'data':JSON.stringify(data_demande),'devise':JSON.stringify(idDevise),'beneficiaire':JSON.stringify(beneficiaire),'arraynumepatient':JSON.stringify(arraynumepatient),'arrayrib':JSON.stringify(arrayrib)}, 
     					//dataType:'json',
						success:function(datas){
							var data = JSON.parse(datas);
							if (data.demandePseudo==true) {
								let maPremierePromesse = new Promise((resolve, reject) => {
									
									msgerror="<?php echo trans('error_msg_demande_pseudo'); ?>";
									
									setTimeout(function(){
										$('#dialogeexportFile').dialog("close");
										resolve(msgerror);
									}, 2000);
								})

								maPremierePromesse.then((messageReussite) => {											
									setTimeout(function(){
										alert (messageReussite);
									}, 500);
								});
							}else{
								
								if (data.status==false) {
									var error = [];
									if (data.statuspasBic==true) {
										error.push("<?php echo trans('exportErrorpasdebic'); ?>");
									}
									if (data.statuspluRib==true) {
										error.push("<?php echo trans('exportErrorplsRib'); ?>");
									}
									if (data.ribIncorrect==true) {
										error.push("<?php echo trans('exportErrorribincorrect'); ?>");
									}
									
										let maPremierePromesse = new Promise((resolve, reject) => {
											var msgerror= "";
											if (error.length>1) {
												msgerror="<?php echo trans('exportError'); ?>"+" : ";
												error.forEach(element => {
													msgerror = msgerror+ "\n"+"-"+element;
												});
											}else{
												msgerror="<?php echo trans('exportError'); ?>"+" : "+error[0];
											}
											setTimeout(function(){
												$('#dialogeexportFile').dialog("close");
												resolve(msgerror);
											}, 2000);
										})

										maPremierePromesse.then((messageReussite) => {
											
											setTimeout(function(){
													alert (messageReussite);
												}, 500);
										});
									
								}else{
									setTimeout(function(){
											$('#dialogeexportFile').dialog("close");
									}, 2000);
									var d= String(data.name);
									var url = "<?php echo site_url();?>"+"export_accolade/xml/"+d;

									document.getElementById('dowload_excel_accolade').href = url;
									document.getElementById('dowload_excel_accolade').download = d;
									document.getElementById("dowload_excel_accolade").click();
								}
							}
						}
					});
                }
            },
			<?php }else{ ?>	
				{
                text: 'XML',
                action: function () {
                    					
					var data_demande=[];
					var beneficiaire=[];
					var rowData = table.rows( { selected: true } ).data();
					var idDevise="<?php echo $this->session->userdata('iddevise'); ?>";
					
					for (var i=0; i < rowData.length;i++){
						
						var data_demande_current={};
						if (beneficiaire.includes(rowData[i][9])==false) {
							beneficiaire.push(rowData[i][9]);
						}
						
					  data_demande_current= {'id': rowData[i][2],
											'codeEtude': rowData[i][3],
											'nomDemandeur': rowData[i][4],
											'nomPatient': rowData[i][5],
						  					'numPatient':rowData[i][7],
											'numCentre': rowData[i][8],
											'nomBeneficiaire': rowData[i][9],
											'dateVisite': rowData[i][10],
											'natureDepense': rowData[i][11],
											'montant': parseFloat(rowData[i][12]),
											'rib': rowData[i][13],
											'dateValidationLabo': rowData[i][17],
											'numFacture': rowData[i][18]};

					   data_demande.push(data_demande_current);
					}
					$.ajax({
						type:'POST', 
						url:"<?php echo site_url('dashboard/extractXmlAccoladeDevise');?>",
						//data:{'data':JSON.stringify(data_demande),'beneficiaire':beneficiaire}, 
						data:{'data':JSON.stringify(data_demande),'devise':JSON.stringify(idDevise),'beneficiaire':JSON.stringify(beneficiaire)}, 
     					//dataType:'json',
						success:function(datas){
							var d= String(datas);
							//var url = JSON.stringify("http://localhost/remboursement/export_accolade/excel/"+d);
							var url = "<?php echo site_url();?>"+"export_accolade/xml/"+d;
							
						//window.open(url);
						//document.getElementById('dowload_excel_accolade').src = url2;
						//document.getElementById('dowload_excel_accolade').click();
						document.getElementById('dowload_excel_accolade').href = url;
							document.getElementById('dowload_excel_accolade').download = d;
							document.getElementById("dowload_excel_accolade").click();
											
						}
					});
                }
            },
			<?php } ?>,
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
                
                columns:[3,6,7,8 ,9,18]
            },
            language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
            paging : true,
            ordering : true,
            
            
    	order: [[9, 'asc']],
        rowGroup: {
        	 
        	 startRender:null,
 	        
            endRender: function ( rows, group,level ) {
                var salaryAvg = rows.data().pluck(13).reduce( function (a, b) {
                    return a + b*1;
                }, 0) ;
                
                var listid = rows.data().pluck(2).reduce( function (a, b) {
					return a+','+b;
				}) ;
			var listide = listid.split(",");
			var nomBenefUniq = rows.data().pluck(9).reduce( function (a, b) {
					return a;
				}) ;
			var ribPaieUniq = rows.data().pluck(14).reduce( function (a, b) {
					return a;
				}) ;
				
			var somSelect = rows.data().filter( function (r) {
						var check = document.getElementById("checkbox_"+r[2]);
					
					return check.checked==true? true : false;
        
    					} )
                    
					/* fiche 104 */
                    //.pluck(12)
                    .pluck(13)
					/* fiche 104 */
                    .reduce( function (a, b) {
						
                    return a + b*1;
                }, 0) ;
				
				var rowNodes = rows.nodes();
				var checkboxesSelected = $('input[type="checkbox"]:checked', rowNodes); 
				var nblevel=0;								
				if (level==0) {
					return $('<tr/>')
					.append( '<td colspan="7" style="background-color:darkmagenta;font-size:16;color:white"><b><?php echo trans('beneficiaire');?> : </b><i>'+nomBenefUniq+'</i></td>' )
					.append( '<td colspan="6" style="background-color:darkmagenta;font-size:16;color:white"><b><?php echo trans('amount_of_expense_selected').' '. str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?> :</b> <span><input type="number" id='+supprimeAccent(group)+' value='+somSelect.toFixed(2)+' disabled="disabled" style="background:transparent;border:hidden"/></span></td>' )
					.append( '<td colspan="5" style="background-color:darkmagenta;font-size:16;color:white;  text-align:right"><b><?php echo trans('amount_of_expense').' '. str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?> :</b></td>' )
					.append( '<td  style="background-color:darkmagenta;font-size:16;color:white;text-align:right">'+salaryAvg.toFixed(2)+'</td>' )
					
					.append( '<td  style="background-color:darkmagenta;font-size:16;color:white;text-align:center"><a class="btn btn-block btn-primary btn-sm" href="javascript:labo_action('+"'"+listid+"'"+','+"'paid'"+",'<?php echo trans('if_allpayer_request'); ?>');"+'"style="width:100%;"><i class="fa fa-money"></i> <?php echo trans('rembourser'); ?></a></td>' )
					.append( '<td  colspan="4"style="background-color:darkmagenta;font-size:16;color:white;text-align:right"></td>' )
				}else{
					
					if(level==1){
					return $('<tr/>')
						.append( '<td colspan="8" style="background-color:rgb(177, 208, 240);font-size:16;color:black">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b><?php echo trans('num_patient');?> : </b><i>'+group+'</i></td>' )
						.append( '<td colspan="10" style="background-color:rgb(177, 208, 240);font-size:16;color:black;  text-align:right"><b><?php echo trans('amount_of_expense').' '. str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?> :</b></td>' )
						.append( '<td  style="background-color:rgb(177, 208, 240);font-size:16;color:black;text-align:right">'+salaryAvg.toFixed(2)+'</td>' )
						.append( '<td  colspan="4"style="background-color:rgb(177, 208, 240);font-size:16;color:black;text-align:right"></td>' )
					}else{
						return $('<tr/>')
						.append( '<td colspan="17" style="background-color:rgb(218, 233, 247);font-size:16;color:black">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b><?php echo trans('rib');?> : </b><i>'+ribPaieUniq+'</i></td>' )
						.append( '<td  colspan="4"style="background-color:rgb(218, 233, 247);font-size:16;color:black;text-align:right"></td>' )
					}
					
				}
                   
            },
            dataSrc: [23,22,24]
        } ,
        drawCallback: function () { 
            var api = this.api(); 
			var som = 0;
			if (api.row().length!=0) {
				som = parseFloat(api.column(<?php echo $colMontant;?>, {page:'current'} ).data().sum()).toFixed(2)
			}else{
				som="0";
			}
            $( api.table().footer() ).html( '<tr><td colspan="21">'+ som ) +'</td></tr>' ;
             update_count(); 
             pagination_label(); 
			 $('.datepicker').datepicker({
				format: 'dd/mm/yyyy',
				autoclose: true
			});
        },
            
        
         
    } );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table.buttons().container().insertBefore( '#example');

  //- Ajouter un bouton pour le filre avanc� -//
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_accolade'); ?></a>&nbsp;&nbsp;&nbsp;<span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg');?></i></b></span>' );
    
    //- Afficher les filtres apr�s clic sur le bouton filtre avanc� -// 
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
          
            
    });
	$('#example').on('change', '.datepicker', function() {
		var id = $(this).attr('id');
		var demandeId = id.split('_')[3];
		var newDate = $(this).val();
		
		var table = $('#example').DataTable();
		var row = table.row(function(idx, data, node) {
			return data[2] == demandeId;
		});

		if (row.any()) {
			var rowData = row.data();
			
			var htmlContent = '<div class="input-group">'
                            + '<div class="input-group-addon"><i class="fa fa-calendar"></i></div>'
                            + '<input type="text" value="' + newDate + '" data-date-format="dd/mm/yyyy" '
                            + 'class="pull-right datepicker" id="date_reelle_paiement_' + demandeId + '" '
                            + 'name="date_reelle_paiement_' + demandeId + '" autocomplete="on">'
                            + '</div>';
			rowData[18] = htmlContent;
			
			//row.data(rowData).invalidate().draw(false);
		}
    });
    // Order by the grouping
    $('#example tbody').on( 'click', 'tr.group', function () {
        var currentOrder = table.order()[0];
      
		
        if ( currentOrder[0] === groupColumn && currentOrder[1] === 'asc' ) {
            table.order( [ groupColumn, 'desc' ] ).draw();
        }
        else {
            table.order( [ groupColumn, 'asc' ] ).draw();
        }


    } );
    
    /* fiche 165 */
    //$('#example').on('click', 'tr', function(e) {
	$('#example').on('click', 'tbody tr', function(e) {
    	if ($(e.target).closest('input, textarea, select, option, button, a, .ui-datepicker, .ui-datepicker-header, .ui-datepicker-calendar').length) {
        return;
    	}
    	var dataselected = table.rows({selected:  true}).data();
		var data = table.row( this ).data();
		if (data) {
			var dmd = data[2];
			//alert(dmd);
			var check = document.getElementById("checkbox_"+dmd);
			var nomBenef = supprimeAccent(data[23]);
			var value_encours = parseFloat(data[13]);
			var AllMontantselected=parseFloat(document.getElementById(nomBenef).value);
			var montantSelectedGroup=0;
			if (check.checked == true){
				montantSelectedGroup = AllMontantselected-value_encours ;
				//alert(value_encours);
				check.checked = false;
			}else{
				
				montantSelectedGroup =  AllMontantselected + value_encours;
				check.checked = true;
			}
			
			var total = parseFloat("0.00");
		
			total = parseFloat(data[<?php echo $colMontant;?>]);
			
			for (var i=0; i < dataselected.length;i++){
				
				if(dmd == dataselected[i][2]){
					total = total - parseFloat(dataselected[i][<?php echo $colMontant;?>]);
				}else{
					total = total + parseFloat(dataselected[i][<?php echo $colMontant;?>]);
				}
			}
			//alert(total);
			
			document.getElementById(nomBenef).value= montantSelectedGroup.toFixed(2);
			var span = document.getElementById("idtotal");
			span.textContent = total.toFixed(2);
			
		}
   	// document.getElementById("idtotalselected").value =total;
    	 
  	}
    );



} );
function supprimeAccent(s){
                        var r=s.toLowerCase();
                        r = r.replace(new RegExp(" ", 'g'),"");
                        r = r.replace(new RegExp("\\s", 'g'),"");
                        r = r.replace(new RegExp("[àáâãäå]", 'g'),"a");
                        r = r.replace(new RegExp("æ", 'g'),"ae");
                        r = r.replace(new RegExp("ç", 'g'),"c");
                        r = r.replace(new RegExp("[èéêë]", 'g'),"e");
                        r = r.replace(new RegExp("[ìíîï]", 'g'),"i");
                        r = r.replace(new RegExp("ñ", 'g'),"n");                            
                        r = r.replace(new RegExp("[òóôõö]", 'g'),"o");
                        r = r.replace(new RegExp("œ", 'g'),"oe");
                        r = r.replace(new RegExp("[ùúûü]", 'g'),"u");
                        r = r.replace(new RegExp("[ýÿ]", 'g'),"y");
                        r = r.replace(new RegExp("\\W", 'g'),"");
                        return r;
                };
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
			
    		for (var i=0; i < datarow.count() ;i++){
    			dmd = dataselected[i][2];
				var value_encours = parseFloat(dataselected[i][13]);
				var nomBenef = supprimeAccent(dataselected[i][23]);
				var va=$("#"+nomBenef).val();
				if(va!=undefined){
						
				var AllMontantselected=parseFloat(document.getElementById(nomBenef).value);
				var valueselect=AllMontantselected+value_encours;
				document.getElementById(nomBenef).value= valueselect.toFixed(2);
				}
				
    			total = total + parseFloat(dataselected[i][13]);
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
     
function selectAlls(){
	var tables = $('.dataTable').DataTable()
	var cases = document.getElementById("trigger1-all-checkboxes");

	alert(cases.checked);
	var total = parseFloat("0.00");
	
	if (cases.checked == true){

		
		tables.rows().select();
		total = tables.column(<?php echo $colMontant;?>).data().sum();
	}else{
		tables.rows().deselect();
		
		
	}
	
	
	var span = document.getElementById("idtotal");
    	 span.textContent = total.toFixed(2);
    	// document.getElementById("idtotalselected").value =total.ToFixed(2);


}

</script>
<!-- End Datatable by Frederic smartelia -->
<script type="module" src="<?= site_url('assets/js/domain/acollade/index.js') ?>"></script>
<?php $this->load->view('footer'); ?>