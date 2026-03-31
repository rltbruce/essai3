<?php $this->load->view('header'); ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
		<div id="dialogeexportFileForm" style="display: none;">
            <div class="form-group">
				<br>
                <form action="" id="questionRib">
					<!-- Modal export by bimestre -->
					<div class="">
						<label class="annee">
							<?php
								$selected = '';
								$liste_annee = [];
								$annee_encour= date('Y');
								for($i=2015; $i<=intval(date('Y')); $i++)
								{
									array_push($liste_annee, $i);
								}
								?>
							<select class="form-control" id="annee" name="annee" >
								<?php foreach($liste_annee as $value) : ?>
									<option <?php if($value == $annee_encour) : ?>selected="selected" <?php endif; ?> value="<?php echo $value; ?>"><?php echo trans($value); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<label class="bimestre">
							<?php
								$selected = '';
								$liste_annee = [];
								$annee_encour= date('Y');
								for($i=2015; $i<=intval(date('Y')); $i++)
								{
									array_push($liste_annee, $i);
								}
								?>
							<select class="form-control" id="bimestre" name="bimestre" >
								<option value="1" selected="selected"><?php echo trans('janv'); ?> - <?php echo trans('fev'); ?></option>
								<option value="2"><?php echo trans('mars'); ?> - <?php echo trans('avr'); ?></option>
								<option value="3"><?php echo trans('mai'); ?> - <?php echo trans('juin'); ?></option>
								<option value="4"><?php echo trans('juil'); ?> - <?php echo trans('aout'); ?></option>
								<option value="5"><?php echo trans('sept'); ?> - <?php echo trans('oct'); ?></option>
								<option value="6"><?php echo trans('nov'); ?> - <?php echo trans('dec'); ?></option>
							</select>
						</label><br>
					</div>

                </form>
            </div>
		</div>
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
                    <div class="tab-pane <?php if (in_array($user_role, ["administrator", "checker", "validator", "labo","administratorpseudo", "checkerpseudo", "validatorpseudo"])) {echo "active";} ?>" id="tab_1">
                        <!-- /.box-header -->
                    <!-- /modified by Samuel 07/09/2021 -->
                     <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                     <!--<div class="box-body no-padding " style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">-->
                            <!-- Form control -->
                            <?php $this->load->view("dashboard/form-control"); ?>
                            <!-- End Form control -->
                            <div id="loader"></div>
                           <div style="display:none;" id="myDiv" class="animate-bottom">
						<form id="global-checkboxes-form" method="post" action="">
						 <input type="text" id="myInput" name ="myInput" value="<?php $InfoPage["query"]?>" class="hide"/>
						 <input type="submit" id="Idform_submit" value="submit"class="hide"/>
						 <input type="reset" id="Idform_reset" value="reset" class="hide"/>
						 <input type="hidden" id="Idstatut" name="Idstatut">
						<input type="hidden" id="nb_row" name="nb_row">
						<?php
                            
								$this->load->view("dashboard/multiple-checkbox");
							?>
                            <div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
                            
							<table id="example" class="table table-striped">
                                <!--?php if ("labo" === $user_role): ?>-->
                                    <thead>

									<tr style="background-color:darkmagenta;">
										<th colspan="9" style="background-color:darkmagenta;font-size:16;color:white"></th>
										<th colspan="9" style="background-color:darkmagenta;font-size:16;color:darkmagenta;">
											<select name="idEtude" required onChange="javascript:document.getElementById('Idform_submit').click();" style="min-width:50%">
											
													<?php
																
														foreach($etudes as $key => $value){
															
													?>
													<option value="<?php echo $value["id"]; ?>"  <?php if ($value["id"] == $etude_Encours) {echo "selected";}?>><?php if (in_array($user_role, ["labo"])) {echo $value["code"];}else{echo $value["code"].'  -  '.$value["nomEtude"].'  -  '.$value["labo"];} ?></option>
													<?php
														}
													?>
											</select>
										</th>
										<th  colspan="10" style="background-color:darkmagenta;font-size:16;color:white;text-align:right">
											<span style="color:black;">
											</span>
										</th>
									</tr>

									<tr>
                                        <th><input type="checkbox" id="trigger-all-checkboxes" /></th>
									<th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
                                    <th> <?php echo trans('num_demand'); ?> </th>
                                        <th>
                                            <?php echo trans('study'); ?>
										</th>
									<?php
                                        if (!in_array($user_role, ["labo"])) :  ?>	
									 <th>
                                            <?php echo trans('demandeur'); ?>
                                    </th>
									<th>
                                            <?php echo trans('patient'); ?> 
                                    </th>
                                        <?php endif; ?>
										<th>
                                        <?php echo trans('initials'); ?>
										</th>
                                        <th>
                                            <?php echo trans('num_patient'); ?>
										</th>

                                        <th>
                                            <?php echo trans('num_center'); ?>
										</th>
                                        <?php
                                        if (!in_array($user_role, ["labo"])) :  ?>
                                        <th>
                                        	<?php echo trans('beneficiary_category'); ?>
                                    	</th>
                                        <th>
                                            <?php echo trans('beneficiary_name'); ?>
                                        </th>
                                        <?php endif; ?>
										<!-- fiche 104 -->
										<th>
											<?php echo trans('type_visite'); ?>
										</th> 
										<!-- fiche 104 -->

                                        <th>
                                            <?php echo trans('date_visit'); ?>
										</th>

                                        <th>
                                            <?php echo trans('nature_of_expense'); ?>
										</th>

                                        <th>
                                            <?php echo trans('amount')." (". str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ; ?>
									
										</th>

                                        <th>
                                            <?php echo trans('status'); ?>
										</th>
										<th>
                                            <?php echo trans('creation_date'); ?>
										</th>
									<?php if (in_array($user_role, ["administrator", "labo", "validator","checker","administratorpseudo", "validatorpseudo","checkerpseudo"])){ ?>
    									<th><?php echo trans('submission_date');?></th>


										<!-- Ajouter par Faniry 13042023 debut-->
										<?php if (!in_array($user_role, ["labo"])){ ?>
    									    <th ><?php echo trans('num_fact'); ?></th>
                                        <?php }?>
										<!-- Ajouter par Faniry 13042023 fin-->


    									<th><?php echo trans('date_of_raise');?></th>
    									<th><?php echo trans('Laboratory_validation_date');?> </th>
    									<th><?php echo trans('date_saisi_payment'); ?></th>
    									<th><?php echo trans('date_reelle_paiement'); ?></th>
    									<th><?php echo trans('refund_date'); ?></th>
    									<th><?php echo trans('statut_date'); ?></th>
    								<?php }?>
    								<?php if (in_array($user_role, ["administrator", "labo", "validator","administratorpseudo", "validatorpseudo"])){ ?>
    									<th style="width: 75px;"><?php echo trans('commentary'). " Labo"; ?></th>
    									<th style="width: 75px;"><?php echo trans('commentary')." ". trans('payer'); ?></th>
    								<?php }?>
    								<?php if (in_array($user_role, ["administrator", "labo", "validator","checker","administratorpseudo", "validatorpseudo","checkerpseudo"])){ ?>
    									<th style="width: 75px;"><?php echo trans('commentary_for_labo'); ?></th>
    									
    								<?php }?>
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
    									<th><?php echo trans('type_paiement'); ?></th>
                                    </tr>
                                <!--?php else: ?>-->
                                   </thead>
								<tbody>
								

                                <?php
                                $arr_montant = array();
                                if(!empty($all_the_demands)) : foreach($all_the_demands as $dem):
                                array_push($arr_montant, $dem->cout);
                                $num_dmd =$dem->id;
                                    ?>

                                   
                                    
                                   
                                    <?php
									
									$idcheck = $dem->id;
                                    if  (!empty($InfoPage["query"])){
                                        //if (isset($_GET["query"]) && !empty($_GET["query"])) {
                                        $dem->id = highlight($dem->id, $InfoPage["query"]);
                                        $dem->codeEtude = highlight($dem->codeEtude, $InfoPage["query"]);
                                        $dem->noPatient = highlight($dem->noPatient, $InfoPage["query"]);
                                        $dem->noCentre = highlight($dem->noCentre, $InfoPage["query"]);
                                        $dem->date = highlight($dem->date, $InfoPage["query"]);
                                        $dem->nature_GESRP = highlight(trans($dem->nature_GESRP), $InfoPage["query"]);
                                        $dem->cout = highlight($dem->cout, $InfoPage["query"]);
                                        $dem->nomDemandeur = highlight($dem->nomDemandeur, $InfoPage["query"]);
                                        $dem->prenomDemandeur = highlight($dem->prenomDemandeur, $InfoPage["query"]);
                                        $dem->nom = highlight($dem->nom, $InfoPage["query"]);
                                        $dem->prenom = highlight($dem->prenom, $InfoPage["query"]);
                                        $dem->initialesPatient = highlight($dem->initialesPatient, $InfoPage["query"]);
                                        $dem->nomPaiement = highlight($dem->nomPaiement, $InfoPage["query"]);
                                        $dem->date_valid_labo = highlight($dem->date_valid_labo, $InfoPage["query"]);
                                        $dem->date_paiement = highlight($dem->date_paiement, $InfoPage["query"]);
                                        $dem->date_reelle_paiement = highlight($dem->date_reelle_paiement, $InfoPage["query"]);
                                        $dem->date_valid_labo = highlight($dem->date_valid_labo, $InfoPage["query"]);
                                        $dem->date_refus = highlight($dem->date_refus, $InfoPage["query"]);
                                        $dem->date_envoi = highlight($dem->date_envoi, $InfoPage["query"]);
                                        $dem->nature = highlight(trans($dem->nature), $InfoPage["query"]);
                                        
                                        
                                        
                                    }
                                    
                                    ?>
								<?php if (in_array($dem->idEtude, ["138", "155", "149","158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308","332","152","172","173","174","177","178","179","182","184","185","186","187","188","192","193","194","195","197","198","202","203","204","205","206","207","208","211","212","213","214","222","223","224","225","226","227","228","231","233","236","239","242","243","257","259","264","268","269","274","287","289","301","304","315","345","347","360"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165","187", "2492", "568", "1105"])) { ?>
                                <?php }else{ ?>

                                    <tr>
                                        <td>
                                                <!--input type="checkbox" class="checkboxes" name="checkbox[]"
                                                       value="<//?php echo $dem->id; ?>"/-->
                                            </td>
                                            <!-- 1 prime -->
											<td>
                                            <input   type="checkbox" class="checkboxes" id="checkbox_<?php echo $idcheck; ?>" name="checkbox[]" value="<?php echo $idcheck; ?>"/>
                                           
                                            </td>
                                        
                                        <td>
										<?php echo $dem->id; ?>
										</td>
										<td>
                                            <?php echo $dem->codeEtude; ?>
                                        </td>
                                         <?php
                                        if (!in_array($user_role, ["labo"])) : ?>
										<td>
									<?php echo $dem->nomDemandeur . ' ' . $dem->prenomDemandeur; ?>
                                </td>
								<td>
									<?php echo $dem->nom . ' ' . $dem->prenom; ?>
                                </td>
                                         <?php endif; ?>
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
								
                                        <td>
                                            <?php echo $dem->noPatient; ?>
                                        </td>
                                        <td>
                                            <?php echo $dem->noCentre; ?>
                                        </td>
                                        <?php
                                        if (!in_array($user_role, ["labo"])) : ?>
											<td>
												<?php echo $dem->beneficiary_category; ?>
											</td>
                                            <td>
												<?php echo $dem->nomPaiement; ?>
                                            </td>
										<?php endif; ?>
										<!-- fiche 104 -->
										<td style="float : center ;">
											<?php echo $dem->nomVisite; ?>
										</td>
										<!-- fiche 104 -->
                                        <td>
											<?php  echo $dem->date;?> 
                                        </td>
                                       
                                        <td>
                                           <?php
                                          
										   $nature = $dem->nature;
                                                $nature_GESRP = $dem->nature_GESRP;
                                                if($nature_GESRP != ""){
                                                    $nature = utf8_encode($nature_GESRP)." (GESRP) <br>" .$nature;
                                                }
                                                
                                                if (!empty($InfoPage["query"])) {
                                                    echo highlight($nature, $InfoPage["query"]);
                                                }else{
                                                    echo trans($dem->nature);
                                                }
                                           ?>
                                           <?php  
                                                         if ($dem->accompagnateur == 1 ){?>
                                                        <span style="float : right ;" class="infobulle" aria-label="<?php echo trans("accompagnateur");?>" >&nbsp;&nbsp;&nbsp;&nbsp;<img 
     src="<?php echo site_url('assets/images/accompagnateur.png'); ?>"
     alt="Grapefruit slice atop a pile of other slices"></span>
                                                 
                                                        <?php  }?>
                                           
                                        </td>
                                        <td>
                                            <?php echo $dem->cout; ?>
                                        </td>
                                        <td>
                                             <?php 
                                            if (!empty($InfoPage["query"]) ) {
                                                    if ($dem->statut=='CHECK_REQUEST') echo highlight(trans('CHECK_REQUEST'), $InfoPage["query"]);
													elseif ($dem->statut=='NEW') echo highlight(trans('NEW'), $InfoPage["query"]);
													elseif ($dem->statut=='CORRECTED') echo highlight(trans('CORRECTED'), $InfoPage["query"]);
													elseif ($dem->statut=='CHECKED') echo highlight(trans('CHECKED'), $InfoPage["query"]);
													elseif ($dem->statut=='VALIDATED_PS' && $dem->no_labo_validation == '1') echo highlight(trans('validated_without_labo'), $InfoPage["query"]);
													elseif ($dem->statut=='VALIDATED_PS') echo highlight(trans('VALIDATED_PS'), $InfoPage["query"]);
													elseif ($dem->statut=='PENDING_LABO') echo highlight(trans('PENDING_LABO'), $InfoPage["query"]);
													elseif ($dem->statut=='VALIDATED_LABO') echo highlight(trans('VALIDATED_LABO'), $InfoPage["query"]);
													elseif ($dem->statut=='PAID') echo highlight(trans('PAID'), $InfoPage["query"]);
													elseif ($dem->statut=='REJECTED') echo highlight(trans('REJECTED'), $InfoPage["query"]);
                                                    /* fiche 041 */
													elseif ($dem->statut=='EN_ATTENT_VERIF') echo trans('EN_ATTENT_VERIF', $InfoPage["query"]);
													elseif ($dem->statut=='EN_ATTENT_VALID') echo trans('EN_ATTENT_VALID', $InfoPage["query"]); 
											}else{
                                                if ($dem->statut=='CHECK_REQUEST') echo trans('CHECK_REQUEST');  
													 elseif ($dem->statut=='NEW') echo trans('NEW'); 
													 elseif ($dem->statut=='CORRECTED') echo trans('CORRECTED'); 
													 elseif ($dem->statut=='CHECKED') echo trans('CHECKED');
													 elseif ($dem->statut=='VALIDATED_PS' && $dem->no_labo_validation == '1') echo trans('validated_without_labo');
													 elseif ($dem->statut=='VALIDATED_PS') echo trans('VALIDATED_PS');
													 elseif ($dem->statut=='PENDING_LABO') echo trans('PENDING_LABO');
													 elseif ($dem->statut=='VALIDATED_LABO') echo trans('VALIDATED_LABO');
													 elseif ($dem->statut=='PAID') echo trans('PAID');
													 
													 if ($dem->statut=='REJECTED'){
													     
													     
													     $quiARefuse ="Pharmaspecific";
													     switch ($dem->role_refus) {
													         
													         case 'administrator':
													             if (!in_array($user_role, ["patients", "labo"])){
													                 $quiARefuse = $dem->nom_refus.' ('.trans('administrator').')';
													             }
													             break;
													         case 'checker':
													             if (!in_array($user_role, ["patients", "labo"])){
													                 $quiARefuse = $dem->nom_refus.' ('.trans('verificator').')';
													             }
													             break;
													             
													         case 'validator':
													             if (!in_array($user_role, ["patients", "labo"])){
													                 $quiARefuse = $dem->nom_refus.' ('.trans('validator').')';
													             }
													             break;
															case 'administratorpseudo':
																if (!in_array($user_role, ["patients", "labo"])){
																	$quiARefuse = $dem->nom_refus.' ('.trans('administrator').')';
																}
																break;
															case 'checkerpseudo':
																if (!in_array($user_role, ["patients", "labo"])){
																	$quiARefuse = $dem->nom_refus.' ('.trans('verificator').')';
																}
																break;
																	
															case 'validatorpseudo':
																if (!in_array($user_role, ["patients", "labo"])){
																	$quiARefuse = $dem->nom_refus.' ('.trans('validator').')';
																}
																break;																	
																	
													             
													         case 'labo':
													             
													             $quiARefuse = $dem->nom_refus.' ('.$dem->role_refus.')';
													             
													             break;
													     }
													     
													     echo trans('REJECTED').' '.trans('by').' '.$quiARefuse;
													     
													 }
                                                    /* fiche 041 */
													elseif ($dem->statut=='EN_ATTENT_VERIF') echo trans('EN_ATTENT_VERIF');
													elseif ($dem->statut=='EN_ATTENT_VALID') echo trans('EN_ATTENT_VALID'); 
                                            }
												?>
                                        </td>
										 <td>
                                            <?php echo $dem->dateReception; ?>
                                        </td>
                                        
                                       <?php if (in_array($user_role, ["administrator", "labo", "validator","checker","administratorpseudo", "validatorpseudo","checkerpseudo"])){ ?>
											<td><?php echo $dem->date_envoi; ?></td>


											<!-- Ajouter par Faniry 13042023 debut-->
											<?php if (!in_array($user_role, [ "labo"])){ ?>
													<td><?php echo $dem->numero_cheque; ?></td>
												<?php }?>
												<!-- Ajouter par Faniry 13042023 fin-->

												
											<td>
											<?php
                                                $ci = &get_instance();
												$ci->load->model('historiqueRelance');
												$mods = $ci->historiqueRelance->getHistoriqueRelanceById($dem->id);
												
                                                foreach($mods as $rlc) : ?>												
												<?php 
												$date       = new DateTime($rlc->dtrelance);
												$resultdt   = $date->format('d/m/Y');
												echo '- '. $resultdt .'</br>';
												endforeach;
												?>
												
											</td>
											<td><?php echo $dem->date_valid_labo;?></td>
											<td><?php echo $dem->date_paiement;?></td>
											<td><?php echo $dem->date_reelle_paiement;?></td>
                                			<td><?php echo $dem->date_refus;?></td>
											<td><?php echo $dem->dateTreatment;?></td>
											<?php }?>
    										<?php if (in_array($user_role, ["administrator", "labo", "validator","administratorpseudo", "validatorpseudo"])){ ?>
                                 			<td>
                                 				<textarea disabled name="validatorLaboComment" id="comment_validation" rows="5" cols="12" onchange="document.getElementById('Idcomment').value =this.value;"><?php echo htmlentities($dem->validatorLaboComment, ENT_COMPAT,'ISO-8859-1', true) ?></textarea>
											</td>
											<td>
                                                <textarea disabled name="validatorLaboComment" id="comment_validation" rows="5" cols="12" onchange="document.getElementById('Idcomment').value =this.value;"><?php echo html_entity_decode($dem->payerComment, ENT_QUOTES,'UTF-8') ?></textarea>
											</td>
											<?php }?>
											<?php if (in_array($user_role, ["administrator", "labo", "validator","checker","administratorpseudo", "validatorpseudo","checkerpseudo"])){ ?>
											<td><?php echo htmlentities($dem->forLaboComment, ENT_COMPAT,'ISO-8859-1', true); ?></td>
											<?php }?>
										
											<?php
												if(!in_array($user_role, ["labo"]))
												{ ?>
												<td>
													<a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/maj/' . $num_dmd); ?>">
														<i class="fa fa-edit"></i>
														<?php
														if($user_role == "checker" || $user_role == "validator" || $user_role == "checkerpseudo" || $user_role == "validatorpseudo")
															{
																echo trans('show');
															}
															else
															{	
																/* fiche 129 */ 
																/* if ($user_role == "administratorpseudo") {
																	if ($dem->edition=="edit") {																						
																		echo trans('update');
																	}else{																						
																		echo trans('voir');
																	}					
																}else{ */
																	echo trans('update');
																}
														
														?>
													</a>
												</td>
											<?php } ?>
											<td><?php if($dem->typePaiement=="PATIENT"){echo "Patient";}else{echo "Tiers";}; ?></td>
                                    </tr>
									<?php } ?>
                                <?php endforeach; endif; ?>
								</tbody>
                                <tr>
									<!-- fiche 104 -->
                                   <!-- <td colspan="26" style="text-align:center; color:darkmagenta"><b>< ?php echo trans('total_amount_select');?> :</b> -->
								   <td colspan="27" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
								   <!-- fiche 104 -->  
                                            <b><span id="idtotal">0.00</span>  <?php echo str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?></b></td>
                                  </tr>
                                  
                                  
                                   <?php 
                            //modification colonne ? afficher lors de l'exportation pdf by Lalaina 30/07/2021
							 $colplus = 0;
							 /* fiche 104 */
							 //$colCout = 12;
							 $colCout = 13;
							 $colType = 0;
							 /* fiche 104 */
							 $colfiltre = 0;
							 if ($user_role == "checker" || $user_role == "checkerpseudo"): 
							 $colplus = 7; 
							/* faniry numfacture *///$pdf = "17,18,19,20,21";
							 $pdf = "16,17,18,19,20,21,22,23,24,26"; /* faniry numfacture */
							 $colfiltre = "18,19,20";							
							 $colType = 26;
							 elseif ($user_role == "labo"): 
							 $colplus = 2;//7
							 /* fiche 104 */
							 //$colCout = 9;
							 $colCout = 10;
							 /* fiche 104 */
							 $pdf = "18,19,20,21";
							 $colfiltre = "16";
							 elseif ($user_role == "administrator" || $user_role == "administratorpseudo"):
							 $colplus = 8;							 							
							 $colType = 29;	
							 /* faniry numfacture *///$pdf = "18,19,20,21,22,23";
							 $pdf = "16,18,19,20,21,22,23,24,25,26,28,29";/* faniry numfacture */
							 $colfiltre = "18,19,20";
							 elseif ($user_role == "validator" || $user_role == "validatorpseudo"):
							 $colplus = 8;							
							 $colType = 29;	
							 /* faniry numfacture *///$pdf = "16,17,18,19,20,21,22";
							 $pdf = "16,17,18,19,20,21,22,23,24,25,26,29";/* faniry numfacture */
							 $colfiltre = "18,19,20";
							 endif;?>
                            <tfoot>
                                        <tr>
                                            <?php for ($i = 0; $i < 15+$colplus; $i++) { echo "<td></td>";} ?>
                                        
                                        
                                        </tr>
                                        
                                        

                            </tfoot>
                            
							</table>
							<div id="paginnation_bdd" align="centre">
							<nav aria-label="Page navigation example mt-5">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php if($InfoPage["page"] <= 1){ echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] <= 1){ echo site_url("dashboard/demands/1?query=".$InfoPage["query"]); } else { echo  site_url("dashboard/demands/". $InfoPage["prev"]."?query=".$InfoPage["query"]); } ?>"><?php echo trans("previous"); ?></a>
                
        </li>

        <?php 
        $sRech =$InfoPage["query"];
        if ($sRech == ""){
            $sRech = trans('search_valid');
        }
        
        
        
        $j=1;
        for($i = $InfoPage["page"]; $i <= $InfoPage["nbpage"]; $i++ ){ 
            
            if ($j <= 30){
                
                $prev = (($i-1)* $InfoPage["limit"])+1;
                $suiv= ($prev-1) + $InfoPage["limit"];
                if ($suiv > $InfoPage["nbtotalpage"]){
                    $suiv=$InfoPage["nbtotalpage"];
                }
                $str_page = $prev." - ".$suiv;?>
                
        <li class="page-item <?php if($InfoPage["page"] == $i) {echo "active"; } ?>">
            <a class="page-link" href="<?php echo site_url("dashboard/demands/".$i."?query=".$InfoPage["query"]);?>"> <?php echo $str_page;?></a>
        </li>
       
         <?php
         }
         $j++;
        }
        
        ?>

        <li class="page-item <?php if($InfoPage["page"] >= $InfoPage["nbpage"]) { echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] >= $InfoPage["nbpage"]){echo site_url("dashboard/demands/1?query=".$InfoPage["query"]); } else {echo  site_url("dashboard/demands/". $InfoPage["next"]."?query=".$InfoPage["query"]);} ?>"><?php echo trans("next"); ?></a>
        </li>
    </ul>
</nav>
</div>
							<input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
						</form>
						</div>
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
	    <a id="dowload_excelToutes" href="" download="" style="display:none;"></a>
    </div>
<!-- Datatable by Frederic smartelia -->
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
<script type="text/javascript">
var myVar;

function myFunction() {
  myVar = setTimeout(showPage, 3000);
}

function showPage() {
  document.getElementById("loader").style.display = "none";
  document.getElementById("myDiv").style.display = "block";
}
function export_all(validation_id,validation_status,mess)
{
var ListIdDemande ="";
	
	document.getElementById('Idstatut').value = validation_status;
	if (validation_id == 0){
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
    var targ_date=[11,15,16,19,20,21,22,23];
    var targ_date_relance=18;
    var targ_centre = [7,8];
    var user="<?php if (in_array($user_role, ["administrator","administratorpseudo"])) {
                        echo "administrator";
            }elseif(in_array($user_role, ["labo"])){
                echo "labo";
            }elseif(in_array($user_role, ["checker","checkerpseudo"])){
                echo "checker";
            }else{
                echo "validator";
            } ?>";
     if(user=="labo"){
        targ_date=[8,12,13,15,16,17,18,19];
        targ_centre=[5,6];
		targ_date_relance=14;
    }
	if(user=="checker" || user=="checkerpseudo"){
        targ_date=[11,15,16,19,20,21,22,23];
		targ_date_relance=18;
    }
   
  //- Ajout libelé et uniter de prix -//
    function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?> : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php $total = ($InfoPage["totalMontant"] == 0) ? '0' : number_format($InfoPage["totalMontant"], 2, '.', ''); echo $total . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}

	//- Modifier libellé pagination -//
   /* function pagination_label() { 
        
        $('.dataTables_paginate a.previous').html('');  
        $('.dataTables_paginate a.next').html('');
        
        $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
		$('.dataTables_info').html('< ?php echo trans('all_demand'); ?> : <strong>< ?php echo $InfoPage["nbtotalpage"];?></strong> | < ?php echo trans('demand_affiche'); ?> : <strong>< ?php echo $InfoPage["debut"];?></strong> < ?php echo trans('jusqua'); ?> <strong>< ?php echo $InfoPage["fin"]?></strong>' ); 
        
    }*/
    function pagination_label() { 
   	 $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
   	 $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
   	 var info = $('.dataTables_info').text();
   	 var infos = info.split(" ");
   	 var nb_infos = infos.length ;
   	 document.getElementById("nb_row").value = infos[5];
   	 if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong><?php echo $InfoPage["nbtotalpage"];?></strong> | <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
   	 else { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong><?php echo $InfoPage["nbtotalpage"];?></strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
   	}
   	

  //- Modifier libell� pagination -//
  
    //- Option du datatable -//
    var table = $('#example').DataTable( {
    	stateSave: false,
    	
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
											
					for (var i=0; i < rowData.length;i++){							
						var hide=rowData[i][2].replace(/(<span class="highlighted">)/g, '');
						var hid=hide.replace(/(<\/span>)/g, '');
                        data_demande_current= {'id': hid};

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
						url:"<?php echo site_url('exportExcel/extractExcelToutes');?>",
						data:{'data':JSON.stringify(data_demande)}, 
     					dataType:'json',
						success:function(data){
							setTimeout(function() {
									$('#dialogeexportFile').dialog("close");
								}, 2000);
							var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(data.name) + '&filePathParent=' + encodeURIComponent(data.filePathParent) + '&filePathChild=' + encodeURIComponent(data.filePathChild);
							window.location.href = downloadUrl;
											
						}
					});
					
                }
            },
			/* fiche 104 */
            //{ extend: 'pdfHtml5', exportOptions: { columns: [ 2,3,4,5,6,7,8,9,10,11,12,13,14,15, < ?php echo $pdf;?>], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'A3', customize: function(table) {table.defaultStyle.fontSize = 8; table.styles.tableHeader.fontSize = 8;}},
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2,3,4,5,6,7,8,9,10,11,12,13,14,15,16, <?php echo $pdf;?>], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'A3', customize: function(table) {table.defaultStyle.fontSize = 8; table.styles.tableHeader.fontSize = 8;}},
            /* fiche 104 */
			'colvis'
        ],
		select:true,
		select: {
            style: 'multi'
        },
        searching:true,
        ordering: true,
        searchHighlight: true,
        searchPane: {
            container: '.searchPanes',
            threshold: 0,
			columns: [3,4,5,6,7,8,9,10,11,12,13,14,15, <?php echo $colfiltre;?>]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo $sRech; ?>",lengthMenu: "<?php echo trans('display'); ?> _MENU_ <?php echo trans('entries'); ?>"},
        paging : true,
        drawCallback: function () { 
			var api = this.api();
			var som = 0;
			if (api.row().length!=0) {
				som = parseFloat(api.column(<?php echo $colCout;?>, {page:'current'} ).data().sum()).toFixed(2)
			}else{
				som="0";
			} 
			$( api.table().footer() ).html( '<tr><td colspan="27">'+ som ) +'</td></tr>' ; update_count(); pagination_label(); },
       // columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [<?php echo 8+$colplus?>,<?php echo 13+$colplus?>,<?php echo 14+$colplus?>] }, { type:"num" , targets: 1 }]
       columnDefs: [ { visible: false , targets : [0,<?php echo $colType;?>] }, { type : 'date-eu' , targets : targ_date }, { type:"num" , targets: 1 },{ type:"stringnum" , targets: targ_centre },{ type:"date-etu" , targets: targ_date_relance }],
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
  //$("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;< ?php echo trans('filtre_avance'); ?></a>&nbsp;&nbsp;&nbsp;<span class="blink" style="color:darkmagenta; "><b><i>< ?php echo trans('selection_row_msg')?></i></b></span>' );
 
 // $("a.buttons-colvis").after('<a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:export_all(0,'+"'export','< ?php echo trans('if_allexport'); ?>'"+');">&nbsp;< ?php echo trans('all_export'); ?></a><a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;< ?php echo trans('filtre_avance'); ?></a><span class="blink" style="color:darkmagenta; "><b><i>< ?php echo trans('selection_row_msg')?></i></b></span>' );
  
   $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:modalExportDemandeTous();">&nbsp;<?php echo trans('export_excel_tous'); ?></a>&nbsp;&nbsp;&nbsp;<span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg');?></i></b></span>' );

  
   
 // #myInput is a <input type="text"> element
    $('.dataTables_filter input').keyup(function(event){
    	if(table.rows.Count>0) {
     		table.search( this.value ).draw();
    	}
     	
     	
     } );
   $('.dataTables_filter input').keypress(function(event){
     	
      		var keycode = (event.keyCode ? event.keyCode : event.which);
      		
      	    if(keycode == '13'){
      	       // alert('You pressed a "enter" key in textbox');
      	       document.getElementById('myInput').value = $('.dataTables_filter input').val();
      	      // alert( document.getElementById('myInput').value);
      	      
            // Clear Search input.
            //table.search('').draw(); // Rebind all data.
       		 document.getElementById('Idform_submit').click();
      	    
      	    }
             
             
         } );
      	$(document).keypress(function(event){

      	   var keycode = (event.keyCode ? event.keyCode : event.which);
      	  if(keycode == '13'){
     	       // alert('You pressed a "enter" key in textbox');
     	       document.getElementById('myInput').value = $('.dataTables_filter input').val();
     	      // alert( document.getElementById('myInput').value);
     	   
     	       document.getElementById('Idform_submit').click();
     	      
     	    }
      	});
    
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
			var id1=dmd.replace(/(<span class="highlighted">)/g, '');
			var id=id1.replace(/(<\/span>)/g, '');
            //alert(dmd);
			var check = document.getElementById("checkbox_"+id);
            
            if (check.checked == true){
                check.checked = false;
            }else{
                check.checked = true;
            }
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
            span.textContent = total.toFixed(2);
           // document.getElementById("idtotalselected").value =total.toFixed(2);
        }
    	 
  	}
    );
    

} );

function selectAll(){
	var colcout = 13;
    var user="<?php if (in_array($user_role, ["administrator","administratorpseudo"])) {
                        echo "administrator";
            }elseif(in_array($user_role, ["labo"])){
                echo "labo";
            }elseif(in_array($user_role, ["checker","checkerpseudo"])){
                echo "checker";
            }else{
                echo "validator";
            } ?>";
     if(user=="labo"){
		colcout = 10;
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

/**
* Modal export 
* @author Bruce
* @version 2.0.1
*/
function modalExportDemandeTous()
{
	$("#dialogeexportFileForm").dialog({
                    closeOnEscape: false,
                    modal: true,
                    dialogClass: 'myTitleClass',
                    title: "<?php echo trans('formulaire_extraction_toutes');?>",
                    minWidth: 500,
                    minHeight: 200,
                    //maxHeight: 600,
                    position: { my: "center top", at: "center top",of: ".content-wrapper" },
                    show: {
                        effect: "blind",
                        duration: 1000
                    },
                    hide: { effect: "blind", duration: 1000 },
                    open: function(event, ui) {
                        //$(".ui-dialog-titlebar").hide();
                        $(".ui-dialog-titlebar-close").hide();
                       // $( ".ui-dialog-buttonpane" ).append("<span id='resultQuestionRib-error' style='color:red'></span>");
                        $( "button" ).addClass( "btn btn-primary" );
                        $('.ui-dialog').focus();
                        
                    },
                    buttons:
                    {
                        '<?php echo trans("exporter");?>': function() {
								
								$( "#dialogeexportFileForm" ).dialog( "close" );
								var user="<?php if (in_array($user_role, ["administrator"])) {
                        		echo "administrator";
								}elseif(in_array($user_role, ["labo"])){
									echo "labo";
								}elseif(in_array($user_role, ["checker"])){
									echo "checker";
								}elseif(in_array($user_role, ["validator"])){
									echo "validator";
								}elseif(in_array($user_role, ["administratorpseudo"])){
									echo "administratorpseudo";
								}elseif(in_array($user_role, ["checkerpseudo"])){
									echo "checkerpseudo";
								}else{
									echo "validatorpseudo";
								} ?>";
								var annee = $("#annee").val();
								var bimestre = $("#bimestre").val();
								setTimeout(function(){
									ExportDemandeTous(user,annee,bimestre);
								}, 1000);
                            
                        },'<?php echo trans("fermer");?>': function() {
							$( "#dialogeexportFileForm" ).dialog( "close" );
                        }
                    },create : function() {
                        $(window).resize(function() {
                                $("#dialogeexportFileForm").parent().position({ 
                                    my: "center top",
                                    at: "center top",
                                    of: ".content-wrapper"
                                });
                            });
                            $(window).scroll(function(){
                                $("#dialogeexportFileForm").parent().position({
                                    my: "center top",
                                    at: "center top",
                                    of: ".content-wrapper"
                                });
                            });
                    },
                });
}

/**
* Traitement export 
* @author Bruce
* @version 2.0.1
*/
function ExportDemandeTous(user,annee,bimestre)
{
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
	var usermail= "<?php echo $user['email'];?>";
	$.ajax({
		type:'POST',
		url:"<?php echo site_url('exportExcel/extractExcelToutesDemande');?>",
		data:{'user':JSON.stringify(user),'email':JSON.stringify(usermail),'annee':JSON.stringify(annee),'bimestre':JSON.stringify(bimestre)},
		success:function(data){ //console.log(datas);$('#dialogeexportFile').dialog("close");
			/*var d= String(datas);
			var url = "<?php echo site_url();?>"+"export_toutes/excel/"+d;
		    document.getElementById('dowload_excelToutes').href = url;
			document.getElementById('dowload_excelToutes').download = d;
			document.getElementById("dowload_excelToutes").click();
			console.log(String(datas));
			setTimeout(function(){
				$('#dialogeexportFile').dialog("close");
			}, 2000);*/
			setTimeout(function(){
				$('#dialogeexportFile').dialog("close");
			}, 2000);
			var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(data.name)+'&filePathParent='+encodeURIComponent(data.filePathParent)+'&filePathChild='+encodeURIComponent(data.filePathChild);
            window.location.href = downloadUrl;
							
		}
	});
}

</script>
<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>