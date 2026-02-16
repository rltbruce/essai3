<?php $this->load->view('header'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<div id="dialogeexportFileForm" style="display: none;">
            <div class="form-group">
				<br>
                <form action="" id="questionRib">
                        <label class="annee">
						<?php
							// Variable qui ajoutera l'attribut selected de la liste déroulante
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
								<option value="toutes">Toutes</option>
                            </select>
                        </label><br>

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
                <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator","labo", "administratorpseudo", "checkerpseudo", "validatorpseudo"])){ echo "active"; } ?>" id="tab_1">
                    <!-- /.box-header -->
                    <!-- /modified by Samuel 07/09/2021 -->
                     <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                     <!--<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">-->
                        <!-- Form control -->
                        <?php $this->load->view("dashboard/form-control"); ?>
                        <!-- End Form control -->
                         <div id="loader"></div>
                           <div style="display:none;" id="myDiv" class="animate-bottom">
						<form id="global-checkboxes-form" method="post" action="">
						<input type="text" id="myInput" name ="myInput" value="<?php echo $InfoPage["query"];?>" class="hide"/>
						 <input type="submit" id="Idform_submit" value="submit"class="hide"/>
						 <input type="hidden" id="Idstatut" name="Idstatut">
						 <input type="hidden" id="nb_row" name="nb_row">
						 
						<div id="filtre-avance" class="searchPanes" style="display : none ;">
						</div>
						
						<table id="example" class="table table-striped">
                            <!--?php if ("labo" === $user_role): ?>-->
                                <thead>
									<tr style="background-color:darkmagenta;">
										<th colspan="9" style="background-color:darkmagenta;font-size:16;color:white"></th>
										<th colspan="7" style="background-color:darkmagenta;font-size:16;color:darkmagenta;">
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
                                        <!-- 1 prime -->
									
                                    <th> <?php echo trans('num_demand'); ?> </th>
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
                                       <?php }?>
                                    <th>
                                        <?php echo trans('initials'); ?>
									</th>

                                    <th>
                                       <?php echo trans('num_patient'); ?>
									</th>

                                    <th>
                                       <?php echo trans('num_center'); ?>
									</th>
									<?php if($user_role != "labo") { ?>
                                   	<th>
                                        <?php echo trans('beneficiaire'); ?>
                                    </th>
									<?php } ?>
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
									<?php if (in_array($user_role, ["administrator","administratorpseudo", "labo"])): ?>
									<th>
										<?php echo trans('submission_date');?>
									</th>
									<th>
										<?php echo trans('date_of_raise');?> 
									</th>
									<th>
										<?php echo trans('validation_date');?> labo
									</th><?php endif; ?>
									<th>
                                   		<?php echo trans('date_saisi_payment'); ?>
									</th>
                                    <th>
                                   		<?php echo trans('date_reelle_paiement'); ?>
									</th>
									<?php if (in_array($user_role, ["administrator","administratorpseudo", "labo"])): ?>
									<th style="width: 75px;"><?php echo trans('commentary'). " Labo"; ?></th>
									<?php if(!in_array($user_role, ["labo"]))
                                        { ?>
										<th style="width: 75px;"><?php echo trans('commentary')." ". trans('payer'); ?></th>
									<?php }?>
									<?php endif; ?>
									
									
									
                                    <?php
                                        if(!in_array($user_role, ["labo"]))
                                        { ?>
                                        <th ><?php echo trans('num_fact'); ?></th>
                                        <?php } ?>
                                         <th style="width: 75px;"><?php echo trans('commentary_for_labo'); ?></th> 
                                         <?php if(!in_array($user_role, ["labo"])){ ?>
                                    <th style="width: 40px"><?php echo trans('action'); ?></th>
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
                                    <!--<th>Date de paiement</th>-->
                                    <!--<th>RIB</th>-->
                                    <!--<th>N° Chèque</th>-->
                                    <!--<th style="width: 40px">Action</th>-->									
    								<th><?php echo trans('type_paiement'); ?></th>
                                </tr>
                            <!--?php else: ?>-->
                                
								</thead>
								<tbody>
                            <!--?php endif; ?>-->


                            <?php 
                            $arr_montant = array();
                            if(!empty($paid_demands)) : foreach($paid_demands as $dem): 
                                array_push($arr_montant, $dem->cout);

                                $num_dmd =$dem->id;
                                $demand_payment_type = $dem->typePaiement; // @Mahery 109
                                $pseudonymize_demand = $auth_user_is_pseudonymized && strtolower($demand_payment_type) === "patient"; // @Mahery 109

                                $pseudonymize_demander = $auth_user_is_pseudonymized && $dem->type_user === "P"; // @Mahery 109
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
                                $dem->date_valid_labo = highlight($dem->date_valid_labo, $InfoPage["query"]);
                                $dem->date_refus = highlight($dem->date_refus, $InfoPage["query"]);
                                $dem->date_envoi = highlight($dem->date_envoi, $InfoPage["query"]);
                                $dem->nature = highlight($dem->nature, $InfoPage["query"]);
                                
                                
                                
                            }
                                    ?>
                               <?php if (in_array($dem->idEtude, ["138", "155", "149","158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308","332","152","172","173","174","177","178","179","182","184","185","186","187","188","192","193","194","195","197","198","202","203","204","205","206","207","208","211","212","213","214","222","223","224","225","226","227","228","231","233","236","239","242","243","257","259","264","268","269","274","287","289","301","304","315","345","347","360"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165","187", "2492", "568", "1105"])) { ?>
                                <?php }else{ ?>     	
                            <tr>
								
                                <!-- 1 -->
									<td>
                                                <!--input type="checkbox" class="checkboxes" name="checkbox[]"
                                                       value="<//?php echo $dem->id; ?>"/-->
                                            </td>
                                            <!-- 1 prime -->
											<td>
                                            <input   type="checkbox" class="checkboxes" id="checkbox_<?php echo $idcheck; ?>" name="checkbox[]" value="<?php echo $idcheck; ?>"/>
										
                                            </td>
                                <?php $euros = "labo" === $user_role ? " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" : " (en euros TTC)" ?>
                                <td>
										<?php echo $dem->id; ?>
									</td>
								<td>
                                    <?php echo $dem->codeEtude; ?>
                                </td>
								<?php if($user_role != "labo") { ?>
								<td>
                                    <?= $pseudonymize_demander ? pseudonymizeName($dem->nomDemandeur, $dem->prenomDemandeur) : ($dem->nomDemandeur . ' ' . $dem->prenomDemandeur); ?>
                                </td>
								<td>
                                    <?= $auth_user_is_pseudonymized ? pseudonymizeName($dem->nom, $dem->prenom) : ($dem->nom . ' ' . $dem->prenom); ?>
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
                                <?php if($user_role != "labo") { ?>
                               <td>
                                   <?= $pseudonymize_demand ? pseudonymizeBeneficiaryName($dem->nomPaiement) : $dem->nomPaiement ?>
                               </td>
                                <?php }?>
                                <!-- fiche 104 -->
                                <td style="float : center ;">
								    <?php echo $dem->nomVisite; ?>
                                </td>
                                <!-- fiche 104 -->
                                <td>
                                	<?php echo $dem->date; ?>
                                </td>
                               
                                <td>
                                    <?php
                                          
                                           
                                           $nature =trans($dem->nature);
                                                $nature_GESRP = $dem->nature_GESRP;
                                                if($nature_GESRP != ""){
                                                    $nature = utf8_encode($nature_GESRP)." (GESRP) <br>" .$nature;
                                                }
                                                
                                                if (!empty($InfoPage["query"])) {
                                                    echo highlight($nature, $InfoPage["query"]);
                                                }else{
                                                    echo $nature ;
                                                }
                                           ?>
                                           <?php  // nature de depense des accompagnateur (code ER)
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
													elseif ($dem->statut=='VALIDATED_PS') echo highlight(trans('VALIDATED_PS'), $InfoPage["query"]);
													elseif ($dem->statut=='PENDING_LABO') echo highlight(trans('PENDING_LABO'), $InfoPage["query"]);
													elseif ($dem->statut=='VALIDATED_LABO') echo highlight(trans('VALIDATED_LABO'), $InfoPage["query"]);
													elseif ($dem->statut=='PAID') echo highlight(trans('PAID'), $InfoPage["query"]);
													elseif ($dem->statut=='REJECTED') echo highlight(trans('REJECTED'), $InfoPage["query"]);
                                            }else{
                                                if ($dem->statut=='CHECK_REQUEST') echo trans('CHECK_REQUEST');
                                                elseif ($dem->statut=='NEW') echo trans('NEW');
                                                elseif ($dem->statut=='CORRECTED') echo trans('CORRECTED');
                                                elseif ($dem->statut=='CHECKED') echo trans('CHECKED');
                                                elseif ($dem->statut=='VALIDATED_PS') echo trans('VALIDATED_PS');
                                                elseif ($dem->statut=='PENDING_LABO') echo trans('PENDING_LABO');
                                                elseif ($dem->statut=='VALIDATED_LABO') echo trans('VALIDATED_LABO');
                                                elseif ($dem->statut=='PAID') echo trans('PAID');
                                                elseif ($dem->statut=='REJECTED') echo trans('REJECTED');
                                            }
												?>
                                </td>
                                 <td>
                                    <?php echo $dem->dateReception; ?>
                                </td>
                                <?php if (in_array($user_role, ["administrator","administratorpseudo", "labo"])): ?>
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
												if (in_array($user_role, ["administrator","administratorpseudo", "labo"])):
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
                                                    <a href="<?php echo site_url('index.php/demandes/historiqueRelance/' . $num_dmd); ?>"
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
										<?php 
										
										 echo $dem->date_valid_labo;
										 ?>
									</td>
									<?php endif; ?>
								
                                <td>
                                   <?php 
										
										 echo $dem->date_paiement;
										 ?>
                                </td><!--ajout date reelle de paiement by Bruce 17112021 -->
                                <td>
                                   <?php 
										
										 echo $dem->date_reelle_paiement;
										 ?>
                                </td>
								<?php if (in_array($user_role, ["administrator","administratorpseudo", "labo"])): ?>
                                                <td>
                                                	<textarea disabled name="validatorLaboComment" id="comment_validation" rows="5" cols="12" onchange="document.getElementById('Idcomment').value =this.value;"><?php echo   $dem->validatorLaboComment ?></textarea>
												</td>
											<?php if(!in_array($user_role, ["labo"]))
                                        { ?>
                                                <td>
                                                	<textarea disabled name="validatorLaboComment" id="comment_validation" rows="5" cols="12" onchange="document.getElementById('Idcomment').value =this.value;"><?php echo   $dem->payerComment ?></textarea>
												</td>
												<?php }?>
											<?php endif; ?>
											<?php
                                        if(!in_array($user_role, ["labo"]))
                                        { ?>
											<td>
                                         <?php echo $dem->numero_cheque; ?>
                                    </td>
                                    <?php } ?>
									<td>
                                         <?php echo $dem->forLaboComment; ?>
                                    </td>
                                    <?php  if(!in_array($user_role, ["labo"]))
                                        { ?>
                                   <td>
                                    
                                    <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/voirp/' . $num_dmd); ?>">
                                        <i class="fa fa-edit"></i> <?php echo trans('show'); ?>
                                    </a>
                                </td>
                                 <?php } ?>
								
								<!--
								<td>
									RIB
								</td>
								-->
								<td><?php if($dem->typePaiement=="PATIENT"){echo "Patient";}else{echo "Tiers";}; ?></td>
                            </tr>
							<?php } ?> 
                            <?php endforeach; endif; ?>
							</tbody>
                            <tr>
								<!-- fiche 104 -->
                                   <!-- <td colspan="24" style="text-align:center; color:darkmagenta"><b>< ?php echo trans('total_amount_select');?> :</b> -->
								   <td colspan="25" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
                                <!-- fiche 104 --> 
                                        <b><span id="idtotal">0.00</span>  <?php echo str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?></b></td>
                                  </tr>
                          <?php 
							 $colplus = 0;
							 $colType = 0;
							 /* fiche 104 */
							 //$colCout = 12;
							 $colCout = 13;
							 /* fiche 104 */
							 $colfiltre = 0;
							 $coldate="10,14,15,16";
							 if ($user_role == "checker" || $user_role == "checkerpseudo"){
							 $colplus = 1;
							$pdf = "16,17,18,19,21";
							$colfiltre = "16";							
							 $colType = 21;							
							 }elseif ($user_role == "labo"){
							 $colplus = 0;
							 /* fiche 104 */
							 //$colCout = 9;
							 $colCout = 10;
							 /* fiche 104 */
							 $pdf = "16,17,18,19";
							 $colfiltre = "16";							
							 $colType = 20;	
							 }
							 elseif ($user_role == "administrator" || $user_role == "administratorpseudo"){
							 $colplus = 3;
							 $pdf = "17,18,19,20,21,22,23,24,26";
							 $colfiltre = "16,17,18,19";
							 $coldate="10,14,15,16,17,18,19,20";
							 $colType = 26;
							 }elseif ($user_role == "validator" || $user_role == "validatorpseudo"){
							 $colplus = 1;
							 $pdf = "16,17,18,19,21";
							 $colfiltre = "16";							
							 $colType = 21;
							 }?>
                        <tfoot>
                                        <tr>
                                            <?php for ($i = 0; $i < 17+$colplus; $i++) { echo "<td></td>";} ?>
                                        </tr>
                            </tfoot>
						</table>
						<input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                        <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
                       <div id="paginnation_bdd" align="centre">
							<nav aria-label="Page navigation example mt-5">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php if($InfoPage["page"] <= 1){ echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] <= 1){ echo site_url("dashboard/paid/1?query=".$InfoPage["query"]); } else { echo  site_url("dashboard/paid/". $InfoPage["prev"]."?query=".$InfoPage["query"]); } ?>"><?php echo trans("previous"); ?></a>
                
        </li>

        <?php 
        $sRech =""; //$InfoPage["query"];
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
            <a class="page-link" href="<?php echo site_url("dashboard/paid/".$i."?query=".$InfoPage["query"]);?>"> <?php echo $str_page;?></a>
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
	<a id="dowload_excelPaid" href="" download="" style="display:none;"></a>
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
    $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
 
//- Ajout libelé et uniter de prix -//
function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?> : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php $total = ($InfoPage["totalMontant"] == 0) ? '0' : number_format($InfoPage["totalMontant"], 2, '.', ''); echo $total . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}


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
					var user="<?php if (in_array($user_role, ["administrator","administratorpseudo",])) {
                        		echo "administrator";
								}elseif(in_array($user_role, ["labo"])){
									echo "labo";
								}elseif(in_array($user_role, ["checker","checkerpseudo"])){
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
                        //var attention_l=rowData[i][18];
                        var attention_l=rowData[i][19];
						/* fiche 104 */
                        var attention_l=rowData[i][18];
						var attention_labo=attention_l;

						var co=rowData[i][3].replace(/(<span class="highlighted">)/g, '');
						var code=co.replace(/(<\/span>)/g, '');
						var typePaiement=rowData[i][21];

							data_demande_current= {'id': rowData[i][2],
												'codeEtude': code,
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
												'date_saisie_p': rowData[i][16],
												'date_reelle_p': rowData[i][17],
												'num_facture': rowData[i][18],
												/* fiche 104 */
												'attention_labo': attention_labo,
												'typePaiement': typePaiement};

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
								
								/* fiche 104 */
								//var commentL=rowData[i][17].split(/[<\>]/);
								var commentL=rowData[i][18].split(/[<\>]/);
								/* fiche 104 */
								var commentLabo=commentL[2];
								var da=rowData[i][13].split(/[<\>]/);
								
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
								/* fiche 104 */
								//var attention_l=rowData[i][18];
								var attention_l=rowData[i][19];
								/* fiche 104 */
								var attention_labo=attention_l;

								var co=rowData[i][3].replace(/(<span class="highlighted">)/g, '');
								var code=co.replace(/(<\/span>)/g, '');

									data_demande_current= {'id': rowData[i][2],
														'codeEtude': code,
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
														'date_saisie_p': rowData[i][16],
														'date_reelle_p': rowData[i][17],
														'commentaire_labo': commentLabo,
														/* fiche 104 */
														'attention_labo': attention_labo};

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
						//var attention_l=rowData[i][18];
						var attention_l=rowData[i][19];
						/* fiche 104 */
						var attention_labo=attention_l;

						var co=rowData[i][3].replace(/(<span class="highlighted">)/g, '');
						var code=co.replace(/(<\/span>)/g, '');
						var typePaiement=rowData[i][21];
							data_demande_current= {'id': rowData[i][2],
												'codeEtude': code,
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
												'date_saisie_p': rowData[i][16],
												'date_reelle_p': rowData[i][17],
												'num_facture': rowData[i][18],
												/* fiche 104 */
												'attention_labo': attention_labo,
												'typePaiement': typePaiement};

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
									//var commentL=rowData[i][20].split(/[<\>]/);
									var commentL=rowData[i][21].split(/[<\>]/);
									/* fiche 104 */
									var commentLabo=commentL[2];
                                    /* fiche 104 */
									//var commentP=rowData[i][21].split(/[<\>]/);
									var commentP=rowData[i][22].split(/[<\>]/);
									/* fiche 104 */
									var commentPayeur=commentP[2];
									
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
									/*var attention_l=rowData[i][22].split(/[<\>]/);
									var attention_labo=attention_l[2];*/
									/* fiche 104 */
									//var attention_l=rowData[i][23];
									var attention_l=rowData[i][24];
									/* fiche 104 */
									var attention_labo=attention_l;

									var co=rowData[i][3].replace(/(<span class="highlighted">)/g, '');
									var code=co.replace(/(<\/span>)/g, '');
									var typePaiement=rowData[i][26];
										data_demande_current= {'id': rowData[i][2],
															'codeEtude': code,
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
                                                            'date_saisie_p': rowData[i][19],
                                                            'date_reelle_p': rowData[i][20],
															'commentaire_labo': commentLabo,
															'commentaire_p': commentPayeur,
															'num_facture': rowData[i][23],
															/* fiche 104 */
															'attention_labo': attention_labo,
															'typePaiement': typePaiement};

									data_demande.push(data_demande_current);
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
						url:"<?php echo site_url('exportExcel/extractExcelPaid');?>",
						data:{'data':JSON.stringify(data_demande),'user':JSON.stringify(user)}, 
     					//dataType:'json',
						success:function(datas){
							var d= String(datas);
							var url = "<?php echo site_url();?>"+"export_paid/excel/"+d;
						    document.getElementById('dowload_excelPaid').href = url;
							document.getElementById('dowload_excelPaid').download = d;
							document.getElementById("dowload_excelPaid").click();
							setTimeout(function(){
								$('#dialogeexportFile').dialog("close");
							}, 2000);
											
						}
					});
                }
            }, 
            {extend: 'pdfHtml5',
				exportOptions: {
					/* fiche 104 */
					//columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, < ?php echo $pdf;?>],
					columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, <?= isset($pdf) ? $pdf : "";?>],
					/* fiche 104 */
					modifier: { 
						selected: true 
					} 
				},
				orientation: 'landscape',
				pageSize: 'A3',
				customize: function(doc) {
					doc.defaultStyle.fontSize = 8;
					doc.styles.tableHeader.fontSize = 8;
					// Customize further if needed
				}
},
            'colvis'
        ],
		select:false,
		select: {
            style: 'multi'
        },
        searching:true,
        ordering: true,
        searchHighlight: true,
        searchPane: {
            container: '.searchPanes',
		threshold: 0,
			columns: [2,3,4,5,6,7,8,9,10,11,12,13,14,15, <?php echo $colfiltre;?>]
        },

        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo $sRech; ?>",lengthMenu: "<?php echo trans('display'); ?> _MENU_ <?php echo trans('entries'); ?>"},
        
        paging : true,
       	drawCallback: function () { var api = this.api();
			var som = 0;
			if (api.row().length!=0) {
				som = parseFloat(api.column(<?php echo $colCout;?>, {page:'current'} ).data().sum()).toFixed(2)
			}else{
				som="0";
			}
			 $( api.table().footer() ).html( '<tr><td colspan="25">'+ som ) +'</td></tr>' ; update_count(); pagination_label(); },
            


            columnDefs: [ { visible: false , targets : [0,<?php echo $colType; ?>] }, { type : 'date-eu' , targets : [<?php echo $coldate?>] }, { type:"num" , targets: 1 }],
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
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?>
								</a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:modalExportDemandeTous();">&nbsp;<?php echo trans('export_excel_tous'); ?>
								</a>&nbsp;&nbsp;&nbsp;<span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg');?></i></b></span>' );
    $('.myInput').on('change', function() {
 	   table.search( this.value ).draw();
    } );
  // #myInput is a <input type="text"> element
     $('.dataTables_filter input').keyup(function(event){
    	 if(table.rows.Count>0) {
      		table.search( this.value ).draw();
     	}
      	
      } );
    $('.dataTables_filter input').keypress(function(event){
      	
       		var keycode = (event.keyCode ? event.keyCode : event.which);
       		//alert('key');
       	    if(keycode == '13'){
       	    	//alert('INPUT '+$('.dataTables_filter input').val());
       	       document.getElementById('myInput').value = $('.dataTables_filter input').val();
       	    // $('.dataTables_filter input').val('');
       	      // alert( document.getElementById('myInput').value);
       	       document.getElementById('Idform_submit').click();
       	    }
              
              
          } );
       	$(document).keypress(function(event){

       	   var keycode = (event.keyCode ? event.keyCode : event.which);
       	 //alert('keydoc');
       	  if(keycode == '13'){
      	       // alert('DOCUMENT. '+$('.dataTables_filter input').val());
      	       document.getElementById('myInput').value = $('.dataTables_filter input').val();
      	     // $('.dataTables_filter input').val('');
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
            
            var j =<?php echo $colCout;?>;
            total = parseFloat(data[j]);
            
            for (var i=0; i < dataselected.length;i++){
                //alert(dataselected[i][2]);
                if(dmd == dataselected[i][2]){
                    total = total - parseFloat(dataselected[i][j]);
                }else{
                    total = total + parseFloat(dataselected[i][j]);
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
    var colcout = 13;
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
       		//total = datas.column(9).data().sum().toFixed(2);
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
	/*var tables = $('.dataTable').DataTable()
	var cases = document.getElementById("trigger1-all-checkboxes");

	
	var total = parseFloat("0.00");
	
	if (cases.checked == true){

		
		tables.rows().select();
		total = tables.column(<?php echo $colCout;?>).data().sum().toFixed(2);//11
	}else{
		tables.rows().deselect();
		
		
	}
	
	
	var span = document.getElementById("idtotal");
    	 span.textContent = total.toFixed(2);
    	 document.getElementById("idtotalselected").value =total;*/
}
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
                       // $( ".ui-dialog-buttonpane" ).append( "<span id='resultQuestionRib-error' style='color:red'></span>" );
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
								}else{
									echo "validator";
								} ?>";
								var annee = $("#annee").val();
								setTimeout(function(){						
									ExportDemandeTous(user,annee);
								}, 1000);
                            
                        },'<?php echo trans("fermer");?>': function() { 
							$( "#dialogeexportFileForm" ).dialog( "close" );                            
                        }
                    },create : function() {
                        $(window).resize(function() {
                                $("#dialogeF").parent().position({ 
                                    my: "center top",
                                    at: "center top",
                                    of: ".content-wrapper"
                                });
                            });
                            $(window).scroll(function(){
                                $("#myDialog").parent().position({
                                    my: "center top",
                                    at: "center top",
                                    of: ".content-wrapper"
                                });
                            });
                    },							
                });
}
function ExportDemandeTous(user,annee)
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
		url:"<?php echo site_url('exportExcel/extractExcelToutesDemandeRembourse');?>",
		data:{'user':JSON.stringify(user),'email':JSON.stringify(usermail),'annee':JSON.stringify(annee)},
		success:function(datas){
			var d= String(datas);
			var url = "<?php echo site_url();?>"+"export_paid/excel/"+d;
		    document.getElementById('dowload_excelPaid').href = url;
			document.getElementById('dowload_excelPaid').download = d;
			document.getElementById("dowload_excelPaid").click();
			console.log(String(datas));
			setTimeout(function(){
				$('#dialogeexportFile').dialog("close");
			}, 2000);
							
		}
	});
}

</script>
<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>