<?php $this->load->view('header'); ?>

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
				<!-- fiche 109 -->
			<div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator", "labo", "administratorpseudo", "validatorpseudo", "checkerpseudo"])){ echo "active"; } ?>" id="tab_1">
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
						<!-- Ajout ListMotif refus 27/07/2021 -->
						<input type="hidden" id="ListMotif" name="ListMotif">
                        <input type="submit" id="Idform_submit" value="submit"class="hide"/>
                                                               
                            <?php
							/* fiche 109 */
								if($user_role != "validator" && $user_role != "checker" && $user_role != "labo" && $user_role != "validatorpseudo" && $user_role != "checkerpseudo")
								{
									$this->load->view("dashboard/multiple-checkbox");
								}
                                                    ?>
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped"  >
							<thead>
							<?php if($user_role != "labo"){ ?>
							<tr style="background-color:darkmagenta;">
							<th colspan="8" style="background-color:darkmagenta;font-size:16;color:white"></th>
                			<th colspan="6" style="background-color:darkmagenta;color:black;font-size:10 !important;">
							
							<!--//version 1.1.4B 057 Bruce (filtre par étude) -->
                				<select name="id_etude" required onChange="javascript:document.getElementById('Idform_submit').click();" class="selectHeader">
                				<?php if($etude_Encours == 0) {?>
                        				<option value="0"><?php  echo trans('please_make_choice');?></option>
                        		<?php } ?>
                        				<?php
                        							
                        					foreach($etudes as $key => $value){
                        					    
                        				?>
                        				<option value="<?php echo $value["id"]; ?>"  <?php if ($value["id"] == $etude_Encours) {echo "selected";}?>>
											<span><?php echo $value["code"]?></span>
											<span><?php echo ' -  '.htmlentities($value["nomEtude"], ENT_COMPAT,'ISO-8859-15', false).'  -  '.$value["labo"]; ?></span>
										</option>
                        				<?php
                        					}
                        				?>
                        		</select>
                			</th>
                 		 <th  colspan="8" style="background-color:darkmagenta;font-size:16;color:white;text-align:right">
                 		  
                         </th>
 						</tr>
						 <?php } ?>





								<tr>
									<!-- 1 -->
									<th><input type="checkbox" id="trigger-all-checkboxes" /></th>
									<th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger-all-checkboxes" onchange="selectAll();"/></th>
                                    <th><?php echo trans('num_demand'); ?></th>
									<!-- 2 -->
									<th>
										<?php echo trans('study'); ?>
									</th>
									<?php if($user_role != "labo") { ?>
									<th>
                                           <?php echo trans('demandeur'); ?>
                                    </th>
									<th>
                                            <?php echo trans('patient'); ?> 
                                    </th>
									<?php } ?>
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
									<?php if($user_role != "labo") { ?>
									<th>
                                        <?php echo trans('beneficiaire' ); ?>
                                    </th>
                                     <?php } ?>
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
									<!-- 9 
                                    <th>
                                        <!--?php filter_like_excel("Adresse", "adressePatient", "adressePatient", $validated_ps_demands, $all_demands); ?-->
										<!--?php echo trans('address'); ?>
									</th>-->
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
                                        <?php echo trans('submission_date'); ?>
                                    </th>
									<!-- fiche 109 -->
									<?php if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])): ?>
									
                                    <th>
                                        <?php echo trans('date_of_raise');?>
																				
										 </th>
									<?php endif; ?>	 
									<!-- fiche 109 -->
									<?php if (in_array($user_role, ["validator", "validatorpseudo"])): ?>
									
                                    <th>
                                        <?php echo trans('date_of_last_raise');?>
																				
										 </th>
									<?php endif; ?>	 
									
									<!-- fiche 109 -->
									<?php if (in_array($user_role, ["administrator", "labo", "validator", "administratorpseudo", "validatorpseudo"])): ?>

                                    <th style="width: 75px;"><?php echo trans('labo_comment'); ?></th>
                                   
									<?php endif; ?>
									<?php if($user_role != "labo") : ?>
									<th >
										<?php echo trans('num_fact'); ?>
									</th>
									<?php endif; ?>
                                    <th style="width: 75px;">
										<?php echo trans('commentary_for_labo'); ?>
									</th>   
                                    <th class="text-center">
										<?php echo trans('action'); ?>
									</th>
                                </tr>
								</thead>
								<tbody>
								
								<?php 
                                                                $arr_montant = array();
                                                                if(!empty($pending_labo_demands)) : foreach($pending_labo_demands as $dem): 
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
										$dem->laboStatus = highlight($dem->laboStatus, $_GET["query"]);
                                        $dem->validatorLaboComment = highlight($dem->validatorLaboComment, $_GET["query"]);
                                        
									}
								?>
								<?php if (in_array($dem->idEtude, ["138", "155", "149","158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308","332","152","172","173","174","177","178","179","182","184","185","186","187","188","192","193","194","195","197","198","202","203","204","205","206","207","208","211","212","213","214","222","223","224","225","226","227","228","231","233","236","239","242","243","257","259","264","268","269","274","287","289","301","304","315","345","347","360"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165","187", "2492", "568", "1105"])) { ?>
                                <?php }else{ ?>
								<tr>
									<!-- 1 : OK -->
                                            <td>
                                                
                                            </td>
                                            <!-- 1 prime -->
											<td>
											<!-- fiche 109 -->
											<?php if (in_array($user_role, ["administrator" ,"labo", "validator", "administratorpseudo", "validatorpseudo"])){ ?>
                                                <input   type="checkbox" class="checkboxes" id="checkbox_<?php echo $dem->id; ?>" name="checkbox[]" value="<?php echo $dem->id; ?>"/>
										<?php }?>
                                            </td>
									<td>
										<?php echo $dem->id; ?>
									</td>
									<!-- 2 -->
									<td>
										<?php echo $dem->codeEtude; ?>
									</td>
									<?php if($user_role != "labo") { ?>
									<!-- fiche 109 -->
									 <?php
										$fullnameDemandeur = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $dem->typeUser == "P")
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
										<?php echo $fullnamePatient; ?>
                                    </td>
									<?php } ?>
									<!-- 3 -->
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
										      
										      <span class="infobulle" aria-label="<?php echo trans("notify_extract");?>" ><?php echo $dem->initialesPatient; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa fa-eye-slash" style="color:darkmagenta;"></i></span>
                                            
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
									
									<?php if($user_role != "labo") { ?> 
										<!-- fiche 109 -->
									<?php
										$fullnameBeneficiar = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $dem->typeUser != "T" && $dem->typePaiement == "PATIENT")
											? pseudonymizeBeneficiaryName($dem->nomPaiement)
											: $dem->nomPaiement;
									?>
									<td>
										<?php echo $fullnameBeneficiar; ?>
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
                                       echo $dem->date;?>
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
									<!-- 9 
                                    <td>
										<!--?php echo !empty($dem->adressePatient) ?$dem->adressePatient:$dem->adresseTier; ?>
									</td>-->
									<!-- 10 -->
                                    <td style="text-align: right">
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
													   ?>									</td>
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
									<!-- < ?php if (in_array($user_role, ["administrator", "labo"])): ?> -->
									<?php if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])): ?>
									<td>
                                                <?php
                                                $ci = &get_instance();
												$ci->load->model('historiqueRelance');
												$mods = $ci->historiqueRelance->getHistoriqueRelanceById($dem->id);
												
                                                foreach($mods as $rlc) : ?>
												<a href="<?php echo site_url('index.php/demandes/historiqueRelance/' . $dem->id); ?>"class="">
												<?php 
												$date       = new DateTime($rlc->dtrelance);
												$resultdt   = $date->format('d/m/Y');
												echo '- '. $resultdt .'</br>';
												endforeach;
												?>
									</td>
									<?php endif; ?>
									<!-- fiche 109 -->	
									<?php if (in_array($user_role, ["validator", "validatorpseudo"])): ?>
									<td>		<?php 
												 $ci = &get_instance();
												$ci->load->model('historiqueRelance');
												$mods = $ci->historiqueRelance->getHistoriqueRelanceById($dem->id);
												if (!empty($mods)) {
                                                    ?>
                                                    <a href="<?php echo site_url('index.php/demandes/historiqueRelance/' . $dem->id); ?>"
                                                       class="">
                                                        <?php
                                                        $date = new DateTime($mods[0]->dtrelance);
                                                        $resultdt = $date->format('d/m/Y');
                                                        echo $resultdt;
                                                        ?>
                                                    </a>
                                                <?php } ?>
											
                                    </td>
									<?php endif; ?>
									<!-- 14 -->
									
                                            <?php 
                                            $desactive="";
											/* fiche 109 */
											if (in_array($user_role, ["validator", "validatorpseudo"])){ 
                                                $desactive="disabled";
                                            }
											/* fiche 109 */
                                            if (in_array($user_role, ["administrator", "labo","validator", "validatorpseudo", "administratorpseudo"])): ?>
                                                <td>
                                                	<textarea <?php echo $desactive;?> class="comment" name="<?php echo 'validatorLaboComment_'.$dem->id;?>" id="<?php echo 'validatorLaboComment_'.$dem->id;?>" rows="5" cols="15" onchange="document.getElementById('Idcomment').value =this.value;" ><?php echo   $dem->validatorLaboComment ?></textarea>
                                                <input type="hidden"  name="<?php echo 'emailPaiement_'.$dem->id;?>" value=" <?php echo   $dem->emailPaiement; ?>">    
												</td>
											<?php endif; ?>	
											<?php if($user_role != "labo") : ?>	
												<td>
                                         <?php echo $dem->numero_cheque; ?>
                                    </td>
                                    
                                    <?php  endif; ?>
									<!-- fiche 109 -->
                                    <td>
										<?php  if (in_array($user_role, ["administrator", "validator", "validatorpseudo", "administratorpseudo"])){ ?>
											<textarea  class="comment" name="<?php echo 'forLaboComment_'.$dem->id;?>" id="<?php echo 'forLaboComment_'.$dem->id;?>" rows="5" cols="15" onchange="document.getElementById('Idcomment').value =this.value;" ><?php echo   $dem->forLaboComment; ?></textarea>
													
										<?php }else{
											echo   $dem->forLaboComment;
										}
										?>  
                                    </td>
									<!-- fiche 109 -->
                                    <td>
										<?php if (in_array($user_role, ["checker", "checkerpseudo"])): ?>
										<a class="btn btn-block btn-primary btn-sm"
                                        	href="<?php echo site_url('demandes/voir_enAttente_labo/' . $dem->id); ?>">
                                                <i class="fa fa-edit"></i>
                                                <?php echo trans('show'); ?> 
                                        </a>
										<?php elseif (in_array($user_role, ["validator","validatorpseudo"])): ?>
                                        <?php $msgConfirm_send = sprintf(trans('if_send_comment'), $dem->id); ?>
                                            <span class="btn btn-block btn-primary btn-sm"
												onclick="javascript:labo_action(<?php echo $dem->id; ?>,'send','<?php echo $msgConfirm_send; ?>');">
												<i class="fa fa-edit"></i> <?php echo trans('relaunch'); ?>
											</span> 																					
											
										<?php elseif (in_array($user_role, ["administrator","administratorpseudo"])): ?>
											<?php $msgConfirm_validate = sprintf(trans('if_valid_request'), $dem->id); ?>
											<?php $msgConfirm_reject = sprintf(trans('if_reject_request'), $dem->id); ?>
											<?php $msgConfirm_wait = sprintf(trans('if_wait_request'), $dem->id); ?>
											<?php $msgConfirm_send = sprintf(trans('if_send_comment'), $dem->id); ?>
												<span class="btn btn-block btn-primary btn-sm"
													onclick="javascript:labo_action(<?php echo $dem->id; ?>,'send','<?php echo $msgConfirm_send; ?>');">
													<i class="fa fa-edit"></i> <?php echo trans('relaunch'); ?>
												</span>       
												<span class="btn btn-block <?php echo $dem->laboStatus == "pending" ? "btn-danger" : "btn-primary" ?> btn-sm"
													onclick="javascript:labo_action(<?php echo $dem->id; ?>,'validate','<?php echo $msgConfirm_validate; ?>');" ><i
													class="fa fa-edit"></i> <?php echo trans('with_valid'); ?></span>
												<span class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/refuser/' . $dem->id); ?>"
													onclick="javascript:labo_actions(<?php echo $dem->id; ?>,'refused','<?php echo $msgConfirm_reject; ?>');">
													<i class="fa fa-edit"></i> 
													<?php echo trans('reject'); ?>
												</span>
											<?php 
												$classBt = "btn btn-block btn-primary  -sm";
												if ($dem->laboStatus=='WAITING_REQUEST'):
												$classBt = "btn btn-block btn-danger btn-sm;";
												endif; ?>
													<?php $msgConfirm_wait = sprintf(trans('if_wait_request'), $dem->id); ?>
													<span class="<?php echo $classBt;?>"
														onclick="javascript:labo_action(<?php echo $dem->id; ?>,'pending','<?php echo $msgConfirm_wait; ?>');"><i
														class="fa fa-edit"></i> <?php echo trans('with_waiting'); ?>
													</span>

										<?php elseif(in_array($user_role, ["labo"])): ?>		 
											<?php $msgConfirm_validate = sprintf(trans('if_valid_request'), $dem->id); ?>
											<?php $msgConfirm_reject = sprintf(trans('if_reject_request'), $dem->id); ?>
											<?php $msgConfirm_wait = sprintf(trans('if_wait_request'), $dem->id); ?>
												<span class="btn btn-block <?php echo $dem->laboStatus == "pending" ? "btn-danger" : "btn-primary" ?> btn-sm"
													onclick="javascript:labo_action(<?php echo $dem->id; ?>,'validate','<?php echo $msgConfirm_validate; ?>');" ><i
																class="fa fa-edit"></i> <?php echo trans('with_valid'); ?>
												</span> 
												<span class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/refuser/' . $dem->id); ?>"
													onclick="javascript:labo_actions(<?php echo $dem->id; ?>,'refused','<?php echo $msgConfirm_reject; ?>');">
													<i class="fa fa-edit"></i>
													<?php echo trans('reject'); ?>
												</span>
												<?php 
													$classBt = "btn btn-block btn-primary  -sm";
													if ($dem->laboStatus=='WAITING_REQUEST'):
													$classBt = "btn btn-block btn-danger btn-sm;";
													endif; ?>
													<span class="<?php echo $classBt;?>"
														onclick="javascript:labo_action(<?php echo $dem->id; ?>,'pending','<?php echo $msgConfirm_wait; ?>');"><i
														class="fa fa-edit"></i> <?php echo trans('with_waiting'); ?></span>
                                        <?php endif; ?>
                                        </td>
										</tr>
										<?php } ?>
                                    <?php endforeach; endif; ?>
                                        
							</tbody>
							<tr>
								<!-- fiche 104 -->
                                <td colspan="22" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
                                <!-- fiche 104 -->
                                <b><span id="idtotal">0.00</span>  <?php echo str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?></b></td>
                                    </tr>
							 <?php 
							 $colplus = 0;
							 /* fiche 104 */
							 //$colCout = 12;
							 $colCout = 13;
							 /* fiche 104 */
							 $colfiltre = 0;
							 $coldate="10,14,15,16";
							 /* fiche 109 */
							 if (in_array($user_role, [ "checker", "checkerpseudo"])){
							     $colplus = 2;
								$pdf = "15";	
								$colfiltre = "14,15";								
							 }elseif ($user_role == "labo"){
							     $colplus = 0;
								 /* fiche 104 */
							     //$colCout = 9;
							     $colCout = 10;
								 /* fiche 104 */
								 $pdf = "";	
								 $colfiltre = "";
								 $coldate="7,11,12,13";
								 /* fiche 109 */
								}elseif (in_array($user_role, [ "administrator", "administratorpseudo"])){
							     $colplus = 4;
								 $pdf = "15,16,17";
								 $colfiltre = "14,15,16";
								 /* fiche 109 */
								}elseif (in_array($user_role, [ "validator", "validatorpseudo"])){
							     $colplus = 4;
								 $pdf = "15,16";
								 $colfiltre = "14,15";
							 }?>
							<tfoot>
								<tr>
									<?php for ($i = 0; $i < 16+$colplus; $i++) { echo "<td></td>";} ?>
								</tr>
							</tfoot>
							</table>
							
							<input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
                          <!--    <div align="centre">
							<nav aria-label="Page navigation example mt-5">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php if($InfoPage["page"] <= 1){ echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] <= 1){ echo site_url("dashboard/pending_labo/1"); } else { echo  site_url("dashboard/pending_labo/". $InfoPage["prev"]); } ?>"><?php echo trans("previous"); ?></a>
                
        </li>

        <?php 
        $j=1;
        for($i = $InfoPage["page"]; $i <= $InfoPage["nbpage"]; $i++ ){ 
            
            if ($j <= 30){?>
        <li class="page-item <?php if($InfoPage["page"] == $i) {echo "active"; } ?>">
            <a class="page-link" href="<?php echo site_url("dashboard/pending_labo/".$i);?>"> <?= $i; ?> </a>
        </li>
       
         <?php
         }
         $j++;
        }
        
        ?>

        <li class="page-item <?php if($InfoPage["page"] >= $InfoPage["nbpage"]) { echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] >= $InfoPage["nbpage"]){echo site_url("dashboard/pending_labo/1"); } else {echo  site_url("dashboard/pending_labo/". $InfoPage["next"]);} ?>"><?php echo trans("next"); ?></a>
        </li>
    </ul>
</nav></div>-->
						</form>
                    </div>
					<div id="dialogeexportFile" style="display: none;" align="center"  >
						<p><?php echo trans("patienter"); ?></p>
					</div>
                    </div>
                </div>
                <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
        </div>
        <!-- nav-tabs-custom -->
    </section>
	<a id="dowload_excelPending_labo" href="" download="" style="display:none;"></a>
</div>

<!-- Datatable by Frederic smartelia -->
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
<script type="text/javascript">
//Labo validation

function labo_action(validation_id,validation_status,mess)
{
var ListIdDemande ="";
	
	document.getElementById('Idstatut').value = validation_status;
	//alert("validation_status  "+validation_status);
	var bSend= true;
	var bPending =true;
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
		//initialisation motif refus vide 27/07/2021
		vide = false;
		$(allPages).find('input[type="checkbox"]').each(function(){
			
				 if(this.checked){
					 dmd=this.value;
					 //alert(dmd);
					  //Si motif vide et statut refus� by Lalaina 27072021
					  if(validation_status=='refused'){
						 var motif = document.getElementById('validatorLaboComment_'+dmd).value;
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
						
					if (validation_status == "send"){
						if (document.getElementById('forLaboComment_'+dmd).value == ""){
								bSend =false;
					   }
					}
					if (validation_status == "pending"){
						if (document.getElementById('validatorLaboComment_'+dmd).value == ""){
							bPending= false;
						}
					}
				}
			
		 });

    	//Champ "motif refus" obligatoire quand on refuse by Lalaina 27072021
    	if(validation_status=='refused'){
    		var array = ListMotif;
    		var motif = document.getElementById('validatorLaboComment_'+dmd).value;
    			if (motif ==""){
    			vide = true;
    			}	
    	if(vide == true){
    		alert("<?php  echo trans('raison_refus').' ('.trans('labo_comment').')';?>");
    		return false;
    		}
    	} 

           
	}else{
    	ListIdDemande =validation_id;
    	document.getElementById('Iddemande').value = validation_id;
    	
    	if (validation_status == "send"){
			if (document.getElementById('forLaboComment_'+validation_id).value == ""){
					bSend =false;
		   }
		}
		if (validation_status == "pending"){
			if (document.getElementById('validatorLaboComment_'+validation_id).value == ""){
				bPending= false;
			}
		}
		
	}

	/*if (bSend == false){
		
		alert("<?php  echo "A l'attention du Labo manquant";?>");
		return false;
	}*/
	
	if (bPending == false){
		
		alert("<?php  echo "Commentaire Labo manquant";?>");
		return false;
		
	}
    

	//alert("ListIdDemande=="+ListIdDemande);
	//Si s�lectionner une seule ligne pour valider/refuser les demandes Correction par Elia 11082021
	   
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
		alert("<?php  echo trans('raison_refus').' ('.trans('labo_comment').')';?>");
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


    $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
    var targ_date=[10,14,15];
    var targ_centre = [7,8];
	var targ_motif = 17;
	var targ_daterelance=16;
	/* fiche 109 */
    var user="<?php if (in_array($user_role, ["administrator", "administratorpseudo"])) {
                        echo "administrator";
            }elseif(in_array($user_role, ["labo"])){
                echo "labo";
			/* fiche 109 */
            }elseif(in_array($user_role, ["checker", "checkerpseudo"])){
                echo "checker";
            }else{
                echo "validator";
            } ?>";
     if(user=="labo"){
        targ_date=[7,11,12];
        targ_centre=[5,6];
		targ_motif = 14;
		targ_daterelance=13;
    }
  //- Ajout libelé et uniter de prix -//// POUR LES NB LINGE plus  de 100000
 /*   function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;">< ?php echo trans('sous_total'); ?> : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php echo $InfoPage["totalMontant"] . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}

	//- Modifier libellé pagination -//
  function pagination_label() { 
      
      $('.dataTables_paginate a.previous').html('');  
      $('.dataTables_paginate a.next').html('');
      
      $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
      $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong><?php echo $InfoPage["nbtotalpage"];?></strong> | <?php echo trans('demand_affiche'); ?> : <strong><?php echo $InfoPage["debut"];?></strong> <?php echo trans('jusqua'); ?> <strong><?php echo $InfoPage["fin"]?></strong>' ); 
      
  }
*/
//- Ajout libelé et uniter de prix -// POUR LES NB LINGE Moins  de 100000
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
					/* fiche 109 */
					var user="<?php if (in_array($user_role, ["administrator", "administratorpseudo"])) {
                        		echo "administrator";
								}elseif(in_array($user_role, ["labo"])){
									echo "labo";
									/* fiche 109 */
								}elseif(in_array($user_role, ["checker", "checkerpseudo"])){
									echo "checker";
								}else{
									echo "validator";
								} ?>";
					var data_demande=[];
					var rowData = table.rows( { selected: true } ).data();
						/* fiche 109 */
					if (user=="validator" || user == "validatorpseudo") {						
						for (var i=0; i < rowData.length;i++){
							var data_demande_current={};
						var cherch=rowData[i][6].search('span');
						var initialPatient = "";
                       	var showinitialPatient = 0;
						if (cherch==-1) {
								initialPatient=rowData[i][6];
								showinitialPatient=1;
						}else{
							var initialspan= rowData[i][6].split(/[<\>]/);
							var initial=initialspan[2].split('&');
							initialPatient=initial[0];
							showinitialPatient=1;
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
						//var commentL=rowData[i][17].split(/[<\>]/);
						var commentL=rowData[i][18].split(/[<\>]/);
						/* fiche 104 */
						var commentLabo=commentL[2];
						
						/* fiche 104 */
						//var attention_l=rowData[i][19].split(/[<\>]/);
						var attention_l=rowData[i][20].split(/[<\>]/);
						/* fiche 104 */
						var attention_labo=attention_l[2];						
						
						var cherch_date_rel=rowData[i][16].search('</a>');
						var date_relance = "";
						if (cherch_date_rel==-1) {
							/* fiche 104 */
							//date_relance=rowData[i][16];
							date_relance=rowData[i][17];
							/* fiche 104 */
						}else{
							/* fiche 104 */
							//var date_relancespan= rowData[i][16].split(/[<>]/); 
							var date_relancespan= rowData[i][17].split(/[<>]/);   
							/* fiche 104 */                            
							var date_relanceval=date_relancespan[2].replace(/\n|\t| /g, '');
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
												'commentaire_labo': commentLabo,
												'num_facture': rowData[i][19],
												'attention_labo': attention_labo,
												/* fiche 104 */
												'showinitialPatient': showinitialPatient};

						data_demande.push(data_demande_current);
						}
					}else{
						if (user=="labo") {
							for (var i=0; i < rowData.length;i++){
								var data_demande_current={};
								var cherch=rowData[i][4].search('span');
								var initialPatient = "";
                       			var showinitialPatient = 0;
								if (cherch==-1) {
										initialPatient=rowData[i][4];
										showinitialPatient = 1;
								}else{
									var initialspan= rowData[i][4].split(/[<\>]/);
									var initial=initialspan[2].split('&');
									initialPatient=initial[0];
									showinitialPatient = 0;
								}	
								/* fiche 104 */
								//var commentL=rowData[i][14].split(/[<\>]/);
								var commentL=rowData[i][15].split(/[<\>]/);
								/* fiche 104 */
								var commentLabo=commentL[2];
								/* fiche 104 */
								//var da=rowData[i][13].split(/[<\>]/);
								var da=rowData[i][14].split(/[<\>]/);
								/* fiche 104 */
								var datearray=[]
								if (da) {
									da.forEach(function(item){
										var resultrelance = item.match("[0-9]{2}/[0-9]{2}/[0-9]{4}");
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
														'commentaire_labo': commentLabo,
														'attention_labo': rowData[i][16],
														/* fiche 104 */
														'showinitialPatient': showinitialPatient};

								data_demande.push(data_demande_current);
							}
						}else{
							/* fiche 109 */
							if (user == "checker" || user == "checkerpseudo") {
								for (var i=0; i < rowData.length;i++){
								var data_demande_current={};
								var cherch=rowData[i][6].search('span');
								var initialPatient = "";
                       			var showinitialPatient = 0;
								if (cherch==-1) {
										initialPatient=rowData[i][6];
										showinitialPatient = 1;
								}else{
									var initialspan= rowData[i][6].split(/[<\>]/);
									var initial=initialspan[2].split('&');
									initialPatient=initial[0];
									showinitialPatient = 1;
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
														'num_facture': rowData[i][17],
														'attention_labo': rowData[i][18],
														/* fiche 104 */
														'showinitialPatient': showinitialPatient};

								data_demande.push(data_demande_current);
								}
							} else {
								
								for (var i=0; i < rowData.length;i++){
									var data_demande_current={};
									var cherch=rowData[i][6].search('span');
									var initialPatient = "";
                       				var showinitialPatient = 0;
									if (cherch==-1) {
											initialPatient=rowData[i][6];
											showinitialPatient = 1;
									}else{
										var initialspan= rowData[i][6].split(/[<\>]/);
										var initial=initialspan[2].split('&');
										initialPatient=initial[0];
										showinitialPatient = 1;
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
									//var commentL=rowData[i][17].split(/[<\>]/);
									var commentL=rowData[i][18].split(/[<\>]/);
									/* fiche 104 */
									var commentLabo=commentL[2];
									
									/* fiche 104 */
									//var attention_l=rowData[i][19].split(/[<\>]/);
									var attention_l=rowData[i][20].split(/[<\>]/);
									/* fiche 104 */
									var attention_labo=attention_l[2];
									
									
									/* fiche 104 */
									//var da=rowData[i][16].split(/[<\>]/);
									var da=rowData[i][17].split(/[<\>]/);
									/* fiche 104 */
									var datearray=[]
									if (da) {
										da.forEach(function(item){
											var resultrelance = item.match("[0-9]{2}/[0-9]{2}/[0-9]{4}");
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
															'commentaire_labo': commentLabo,
															'num_facture': rowData[i][19],
															'attention_labo': attention_labo,
															/* fiche 104 */
															'showinitialPatient': showinitialPatient};

									data_demande.push(data_demande_current);
								}
							}
						}
						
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
						url:"<?php echo site_url('exportExcel/extractExcelPending_labo');?>",
						data:{'data':JSON.stringify(data_demande),'user':JSON.stringify(user)}, 
     					//dataType:'json',
						success:function(datas){
							var d= String(datas);
							var url = "<?php echo site_url();?>"+"export_pending_labo/excel/"+d;
						    document.getElementById('dowload_excelPending_labo').href = url;
							document.getElementById('dowload_excelPending_labo').download = d;
							document.getElementById("dowload_excelPending_labo").click();
							setTimeout(function(){
								$('#dialogeexportFile').dialog("close");
							}, 2000);
											
						}
					});
                }
			}, 
			/* fiche 104 */
            //{ extend: 'pdfHtml5', exportOptions: { columns: [2,3,4,5,6,7,8,9,10,11,12,13,14, < ?php echo $pdf;?>], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
            { extend: 'pdfHtml5', exportOptions: { columns: [2,3,4,5,6,7,8,9,10,11,12,13,14,15, <?php echo $pdf;?>], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
			/* fiche 104 */'colvis'
        ],
		select:true,
		select: {
            style: 'multi'
        },
        searchHighlight: true,
        searchPane: {
            container: '.searchPanes',
            threshold: 0,
			columns: [3,4,5,6,7,8,9,10,11,12, <?php echo $colfiltre;?>]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>",lengthMenu: "<?php echo trans('display'); ?> _MENU_ <?php echo trans('entries'); ?>"},
        paging : true,
        ordering : true,
        drawCallback: function () { 
			var api = this.api();
			var som = 0;
			if (api.row().length!=0) {
				som = parseFloat(api.column(<?php echo $colCout;?>, {page:'current'} ).data().sum()).toFixed(2)
			}else{
				som="0";
			} 
			$( api.table().footer() ).html( '<tr><td colspan="21">'+ som ) +'</td></tr>' ; update_count(); pagination_label(); },
        //columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [<?php echo $coldate?>] }, { type:"num" , targets: 1 }]
		columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : targ_date }, { type:"num" , targets: 1 },{ type:"stringnum" , targets: targ_centre },{ type:"textarea" , targets:targ_motif},{ type : 'date-rel' , targets : targ_daterelance}],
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
    
    // si admin if (in_array($user_role, ["administrator" ])){
	/* fiche 109 */
	<?php if (in_array($user_role, ["administrator", "administratorpseudo"])){ ?>
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?>
								</a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:labo_action(0,'+"'validate','<?php echo trans('if_allvalidate_request'); ?>'"+');"><i class="fa fa-edit"></i>&nbsp;<?php echo trans('all_validate'); ?>
								</a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:labo_action(0,'+"'refused','<?php echo trans('if_allreject_request'); ?>'"+');"><i class="fa fa-edit"></i>&nbsp;<?php echo trans('all_refused'); ?>
								</a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:labo_action(0,'+"'send','<?php echo trans('if_allsend_comment'); ?>'"+');"><i class="fa fa-edit"></i>&nbsp;<?php echo trans('all_send_comment'); ?>
								</a><span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg');?></i></b></span>' );
   <?php }?>
     //si labo if (in_array($user_role, ["labo"])){
     <?php if (in_array($user_role, ["labo"])){ ?>
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?>
								</a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:labo_action(0,'+"'validate','<?php echo trans('if_allvalidate_request'); ?>'"+');"><i class="fa fa-edit"></i>&nbsp;<?php echo trans('all_validate'); ?>
								</a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:labo_action(0,'+"'refused','<?php echo trans('if_allreject_request'); ?>'"+');"><i class="fa fa-edit"></i>&nbsp;<?php echo trans('all_refused'); ?>
								</a><span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg');?></i></b></span>' );
   <?php }?>
     //si validateur if (in_array($user_role, ["validator"])){
	/* fiche 109 */
	<?php if (in_array($user_role, ["validator", "validatorpseudo"])){ ?>
   $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?>
   								</a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:labo_action(0,'+"'send','<?php echo trans('if_allsend_comment'); ?>'"+');"><i class="fa fa-edit"></i>&nbsp;<?php echo trans('all_send_comment'); ?>
								</a><span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg');?></i></b></span>' );
   <?php }?> 
      //si autres if (!in_array($user_role, ["administrator" ,"labo","validator"])){
    
	/* fiche 109 */  
	<?php if (!in_array($user_role, ["administrator" ,"labo","validator", "validatorpseudo", "administratorpseudo"])){ ?> 
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?>
								</a><span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg');?></i></b></span>' );
    <?php }?>
    
    //- Afficher les filtres après clic sur le bouton filtre avancé -//
  //- Afficher les filtres après clic sur le bouton filtre avancé -// 
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
           //alert(table.rows('.selected').data()[1]);
           
         /*  var dataselected = table.rows({selected:  true}).data();
           alert('row selected '+data.length);
           for (var i=0; i < data.length ;i++){
              alert("Cout: " + data[i][11] );
           }
            */
            
    });
    $('#example').on('click', 'tr', function(e) {
    	
    	var dataselected = table.rows({selected:  true}).data();
		var data = table.row( this ).data();
		if (data) {
			
			var dmd = data[2];
	
			//alert(dmd);
			//check box
			var check = document.getElementById("checkbox_"+dmd);
			
			if (check.checked == true){
				check.checked = false;
			}else{
				check.checked = true;
			}
			var total = parseFloat("0.00");
			//alert(data[<?php echo $colCout;?>]);
			total = parseFloat(data[<?php echo $colCout;?>]);
			
			for (var i=0; i < dataselected.length;i++){
				//alert(dataselected[i][<?php echo $colCout;?>]);
				if(dmd == dataselected[i][2]){
					total = total - parseFloat(dataselected[i][<?php echo $colCout;?>]);
				}else{
					total = total + parseFloat(dataselected[i][<?php echo $colCout;?>]);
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
       			dmd = dataselected[i][2];
       			/*if (i> 50){
       				alert(dataselected[i][2]);
       			}*/
       			//document.getElementById("checkbox_"+dmd).checked = true;
       			total = total + parseFloat(dataselected[i][<?php echo $colCout;?>]);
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


<?php $this->load->view('footer'); ?>