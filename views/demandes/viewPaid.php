<?php
$this->load->view('header');

$demand_payment_type = $demande->typePaiement;
$pseudonymize_demand = $auth_user_is_pseudonymized && strtolower($demand_payment_type) === "patient";
$pseudonymize_demander = $auth_user_is_pseudonymized && $demande->type_user === "P"; // @Mahery 109

?>

<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
<script>
function jb(){

        /* fiche 170 */ 
        var ribObligatoire = "<?php echo (int)$demande->ribObligatoire; ?>";
        console.log("ribObligatoire:", ribObligatoire);

        if (ribObligatoire == "1") {
            $("#riboligatoire").show();
        } else {
            $("#riboligatoire").hide();
        }

    var screenWidth = screen.width;
    var screenHeight = screen.height;
    var dynamicLinkpj = document.getElementById("dynamicLinkpj");
    var url= "<?php echo site_url('showFilePjIm');?>";
    if (dynamicLinkpj) {
        dynamicLinkpj.href = url+"?wi="+screenWidth+"&hi="+screenHeight+"&file="+"<?php echo $demande->justificatif ."&demand_id=" . $demande->id;?>";
    }
    
    var dynamicLinkpjpdf = document.getElementById("dynamicLinkpjpdf");
    var urlpdf= "<?php echo site_url('showFilePjPd?file=' . $demande->justificatif ."&demand_id=" . $demande->id);?>";
    if (dynamicLinkpjpdf) {
    dynamicLinkpjpdf.href = urlpdf;
    }

    var dynamicLinkrib = document.getElementById("dynamicLinkrib");
    var urlRib= "<?php echo site_url('showFileRibIm');?>";
    if (dynamicLinkrib) {
        dynamicLinkrib.href = urlRib+"?wi="+screenWidth+"&hi="+screenHeight+"&file="+"<?php echo $demande->ribUpload ."&demand_id=" . $demande->id;?>";
    }
    
    var dynamicLinkribpdf = document.getElementById("dynamicLinkribpdf");
    var urlribpdf= "<?php echo site_url('showFileRibPd?file=' . $demande->ribUpload ."&demand_id=" . $demande->id);?>";
    if (dynamicLinkribpdf) {
        dynamicLinkribpdf.href = urlribpdf;
    }
}
window.onload = jb;
</script>
<?php $user_role = $user["role"]; ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>

            <?php echo ("labo" === $user_role ? trans('refund_request')  : trans('refund_request') ) ; ?>
			

        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tab_1" data-toggle="tab"><?php echo ("labo" === $user_role ? sprintf(trans('mnum_application') , $demande->id) : trans('demand')  ." ". "N° $demande->id") ; ?></a></li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                    <?php if (in_array($demande->idEtude, ["138", "155", "149", "158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308", "332", "152", "172", "173", "174", "177", "178", "179", "182", "184", "185", "186", "187", "188", "192", "193", "194", "195", "197", "198", "202", "203", "204", "205", "206", "207", "208", "211", "212", "213", "214", "222", "223", "224", "225", "226", "227", "228", "231", "233", "236", "239", "242", "243", "257", "259", "264", "268", "269", "274", "287", "289", "301", "304", "315", "345", "347", "360"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165", "187", "2492", "568", "1105"])) { ?>
                    <?php }else{ ?>   
                    <form action="" method="post" id="frmDemande" enctype="multipart/form-data">
						<?php if(!empty($demande->statut)): ?>
                                <div class="form-group">
                                    <label><b><?php echo trans('status_demand') ; ?> : </b></label>
									<?php 
                                        switch ($demande->statut) {
                                            case 'NEW':
                                                echo trans('new_demande') ;
                                                break;
											case 'CORRECTED':
                                                echo trans('CORRECTED') ;
                                                break;
                                            case 'CHECKED':
                                                echo "<span> Vérifié par <strong> ". "Vérificateur" ." </strong> </span> le <strong> ". $demande->dateTreatment ."</strong>";
                                                break;
                                            case 'VALIDATED_PS':
                                                
                                                echo "Validé par <strong> Validateur </strong> le<strong> ". $demande->dateTreatment2 ."</strong>";
                                                break;
                                            case 'PENDING_LABO': 
                                                echo trans('pend_valid_labo') ;
                                                break;
                                            case 'VALIDATED_LABO' : 
                                                echo trans('validated_by_labo')  ;
                                                break;
                                            case 'PAID' : 
                                                echo trans('PAID')  ;
                                                break;
                                            case 'REJECTED' : 
                                                echo trans('rejected_demand')  ;
                                                break;
                                            /*  fiche 041 */
                                            case 'EN_ATTENT_VERIF':
                                                echo trans('EN_ATTENT_VERIF');
                                                break;
                                            case 'EN_ATTENT_VALID':
                                                echo trans('EN_ATTENT_VALID');
                                                break;
                                        }
                                    ?>
                                </div> 
                            <?php endif; ?>

                            <?php if(!empty($demande->statut)): ?>
                                <div class="form-group">
                                    <label><b><?php echo trans('receipt_date_demand') ; ?>  : </b></label>
									<?php 
                                        echo $demande->dateReception;?>
                                </div> 
                            <?php endif; ?>
                        </br>
					   <?php if($user_role !== "labo"): ?>
                           <div class="col-xs-6">
						<U><b><?php echo trans('demandeur') ; ?></b></U></br>
						<div class="form-group">
                              <label><b><?php echo trans('name'); ?> : </b></label><?= $pseudonymize_demander ? pseudonymizeName($demande->nomDemandeur, "") : $demande->nomDemandeur; ?>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('firstname') ; ?> : </b></label><?= $pseudonymize_demander ? pseudonymizeName("", $demande->prenomDemandeur) : $demande->prenomDemandeur; ?>
                        </div></div>
						<div class="col-xs-6">
						<U><b><?php echo "Patient"; ?></b></U></br>
						<div class="form-group">
                              <label><b><?php echo trans('name'); ?> : </b></label><?= $auth_user_is_pseudonymized ? pseudonymizeName($demande->nom, "") : $demande->nom; ?>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('firstname') ; ?> : </b></label><?= $auth_user_is_pseudonymized ? pseudonymizeName( "", $demande->prenom) : $demande->prenom; ?>
                        </div></div>
						</br>
						
                            
                            <U><b><?php echo trans('beneficiaire'). "/".trans('paiement') ; ?></b></U></br>
						
                                <div class="form-group">
                                    <label><b><?php echo trans('type_paiement') ; ?> : </b></label><?php echo $demande->typePaiement; ?>
                                </div> 
                            
                                <div class="form-group">
                                    <label><b><?php echo trans('payment_name') ; ?> : </b></label><?= $pseudonymize_demand ? pseudonymizeBeneficiaryName($demande->nomPaiement) : $demande->nomPaiement ?>
                                </div> 
                            
                                <div class="form-group">
                                    <label><b>Email : </b></label><?= $pseudonymize_demand ? pseudonymizeEmail($demande->emailPaiement, $demande->nom, $demande->prenom) : $demande->emailPaiement; ?>
                                </div> 
                           
                                <div class="form-group">
                                    <label><b><?php echo trans('phone') ; ?> : </b></label><?= $pseudonymize_demand ? pseudonymizePhone($demande->telephonePaiement) : $demande->telephonePaiement; ?>
                                </div> 
                           
                                <div class="form-group">
                                    <label><b><?php echo trans('address') ; ?> : </b></label>
                                   <?php
                                    $AdressePatient = $demande->adressePatient;
                                    $AdresseTier = $demande->adresseTier;
                                    if(!empty($AdressePatient)) {
                                        echo $pseudonymize_demand ? pseudonymizeAddress($AdressePatient) : $AdressePatient;
                                    }else {
                                        echo $pseudonymize_demand ? pseudonymizeAddress($AdresseTier) : $AdresseTier;
                                    }
                                   ?>
                                               
                                </div> 
						</br>
						
							 <?php if(!empty($demande->statusRib)): ?>
                                <div class="form-group">
                                    <label><b><?php echo trans('rib_status') ; ?> : </b></label>
									<?php 
													if ($demande->statusRIB=='first_demand') echo trans('first_demand') ;  
													 elseif ($demande->statusRIB=='new_rib') echo trans('new_rib') ; 
													 elseif ($demande->statusRIB=='returning_patient') echo trans('returning_patient') ;
													 elseif ($demande->statusRIB=='returning_tier') echo trans('returning_tier') ;
							?>
                                </div>
                            <?php endif; ?>
							<?php if(!empty($demande->ribPaiement)): ?>
                                <div class="form-group">
                                    <!-- fiche 145 --> 
                                    <label><b>RIB : </b></label><?= $demande->symbole_RIB; ?><?= $pseudonymize_demand ? pseudonymizeRib($demande->ribPaiement)  : $demande->ribPaiement; ?>
                                </div>
                            <?php endif; ?>
							</br>
                            
                        <?php endif; ?>
                       <div class="form-group">
                            <label><b><?php echo trans('nature_of_expense') ; ?> : </b></label>
							<select disabled class="form-control" name="nature" <?php echo $disabled; ?>>
                                <?php foreach($nature as $nd => $value) : ?>
                                    <option <?php if($value["id"] == $demande->idNature) : ?>selected="selected"<?php endif; ?> value="<?php echo $value["id"]; ?>"><?php echo trans($value["code"]) ; ?></option>
                                <?php endforeach; ?>
							</select>
                        </div>

						<?php if (!empty($demande->nomVisite)) : ?>
                            <div class="form-group">
                                <label><b><?php echo trans('type_visite'); ?> : </b></label> 
                                <?php echo $demande->nomVisite; ?> 
                            </div>
                        <?php endif; ?>
                        
                        <div class="input-group" style="width:100%"> 
                            <?php  $accompagnateur = "";
                                if ($demande->accompagnateur == 1 ){
                                    $accompagnateur="checked";
                                }?>
                            <input type="checkbox" class="checkboxes" <?php echo $accompagnateur;?>  name="accompagnateur" disabled /><b><?php  echo "  ". trans('accompagnateur') ;?></b> 
        				</div>
						<div class="form-group">
                            <label><b><?php echo trans('date_visit') ; ?> : </b></label> <?php echo $demande->date; ?> 
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('total_cost_including_tax') ; ?> : </b></label> <?php echo $demande->cout. "€"; ?> 
                        </div>
                        <!--
                        <div class="form-group">
                            <label><b>Visite : </b><?php //echo $demande->visite; ?></label>
                        </div>
						-->
                        <fieldset>
                            <div class="form-group">
                                <div class="row">
								    <?php if(in_array($user_role, ["administrator", "checker", "validator"])): ?>
                                        <div class="col-xs-3" style="width:51%" id="riboligatoire">
                                            <legend><?php echo trans('uploaded_rib') ; ?></legend>
                                            <div>
                                                <?php 
                                                    $filename = site_url('documents/rib/' . $demande->ribUpload);
                                                    $file = explode(".", $filename);
                                                    $file_extension = end($file);
                                                    
                                                    if($file_extension=="pdf")
                                                    {
                                                        ?>
                                                            <iframe 
                                                            src="<?php echo site_url('ViewFile/showfilePdf?file='. $demande->ribUpload.'&file2=folder_name_rib'); ?>" 
                                                            width="150" 
                                                            height="150" 
                                                            title="" 
                                                            border-width:2px
                                                            draggable="false"
                                                            style="pointer-events: none;"></iframe><br/>
                                                            <a id="dynamicLinkribpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                            <img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage?file='. $demande->ribUpload.'&file2=folder_name_rib'); ?>" style="width: 150px; height: 150px;" oncontextmenu="return false;"/><br/>
                                                            <a id="dynamicLinkrib" href="" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                        <?php
                                                    } 
                                                ?>
                                                    
                                            </div> 
                                        </div>
                                        <div class="col-xs-3">
                                        <legend><?php echo trans('proof_sent') ; ?></legend>
                                            <div>
                                                <?php 
                                                    $filename = site_url('documents/' . $demande->justificatif);
                                                    $file = explode(".", $filename);
                                                    $file_extension = end($file);

                                                    if($file_extension=="pdf")
                                                    {
                                                        ?>
                                                            <iframe 
                                                            src="<?php echo site_url('ViewFile/showfilePdf?file='. $demande->justificatif.'&file2=folder_name_justificatif'); ?>" 
                                                            width="150" 
                                                            height="150" 
                                                            title="" 
                                                            border-width:2px
                                                            draggable="false"
                                                            style="pointer-events: none;"></iframe> <br/>
                                                            <a id="dynamicLinkpjpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
                                                        
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                            <img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage?file='. $demande->justificatif.'&file2=folder_name_justificatif'); ?>" style="width: 150px; height: 150px;" oncontextmenu="return false;"/><br/>
                                                            <a id="dynamicLinkpj" href="" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                        <?php
                                                    } 
                                                ?>
                                            </div> 
                                        </div>
									<?php endif; ?>
                                </div>
                            </div>
                            
                            
                            <div class="box-body no-padding">
                        </br>
                        <?php if($detailsAudit!= null){ ?>
							<legend><?php echo trans('story_change') ; ?></legend>
                                <table class="table table-striped">
                                        <tr>
											
											<th>
                                                Action
                                            </th>
											<th>
                                                <?php echo trans('detail_action') ; ?>
                                            </th>
											<th>
                                                <?php echo trans('commentary') ; ?>
                                            </th>
											<th>
                                                <?php echo trans('date_action') ; ?>
                                            </th>
											
                                            <th>
                                                <?php echo trans('user') ; ?>
                                            </th>
                                           
										</tr>
                                        
                                            <?php foreach($detailsAudit as $audit): ?>
                                                <tr>
													
													<td>
													 <?php if ($audit->action=='CHECK_REQUEST') echo trans('CHECK_REQUEST') ;  
													 elseif ($audit->action=='VALIDATE_REQUEST') echo trans('VALIDATE_REQUEST') ; 
													 elseif ($audit->action=='VALIDATE_LABO_REQUEST') echo trans('VALIDATE_LABO_REQUEST') ;
													 elseif ($audit->action=='REFUSE_REQUEST') echo trans('REFUSE_REQUEST') ;
													 elseif ($audit->action=='MODIFY_NEW_REQUEST') echo trans('MODIFY_NEW_REQUEST') ;
													 elseif ($audit->action=='MODIFY_VALID_REQUEST') echo trans('MODIFY_VALID_REQUEST') ;
													 elseif ($audit->action=='SEND_LABO_REQUEST') echo trans('SEND_LABO_REQUEST') ;
													 elseif ($audit->action=='ACCEPT_REMB_REQUEST') echo trans('ACCEPT_REMB_REQUEST') ;
													 elseif ($audit->action=='REFUSE_REMB_REQUEST') echo trans('REFUSE_REMB_REQUEST') ;
													 elseif ($audit->action=='REFUSE_CHECKED_REQUEST') echo trans('REFUSE_CHECKED_REQUEST') ;
													 elseif ($audit->action=='REFUSE_AFTER_CHECKED_REQUEST') echo trans('REFUSE_AFTER_CHECKED_REQUEST') ;
													 elseif ($audit->action=='WAITING_REQUEST') echo trans('WAITING_REQUEST') ;
													 elseif ($audit->action=='VALIDATE_MASSE_NEW_REQUEST') echo trans('VALIDATE_MASSE_NEW_REQUEST') ;
													 elseif ($audit->action=='REFUSE_MASSE_NEW_REQUEST') echo trans('REFUSE_MASSE_NEW_REQUEST') ;
													 elseif ($audit->action=='UPDATE_MASSE_WAITING_REQUEST') echo trans('UPDATE_MASSE_WAITING_REQUEST') ;
													 elseif ($audit->action=='FOR_LABO_COMMENT') echo trans('FOR_LABO_COMMENT') ;
                                                     /* fiche 041 */
                                                     elseif ($audit->action == 'EN_ATTENT_VERIF') echo trans('EN_ATTENT_VERIF');
                                                     elseif ($audit->action == 'EN_ATTENT_VALID') echo trans('EN_ATTENT_VALID');
                                                     elseif ($audit->action == 'EN_ATTENT_VERIFVERIF') echo trans('EN_ATTENT_VERIFVERIF');
                                                     elseif ($audit->action == 'EN_ATTENT_VALIDVALID') echo trans('EN_ATTENT_VALIDVALID');
													?>
													</td>
													<td>
                                                        <?php if($pseudonymize_demand) : ?>
                                                            <div><?php
                                                                $detailModif = [];
                                                                if ($audit->detail_modif) {
                                                                    $detailModif = json_decode(pseudonymizeDetail_modifAuditrail(json_decode($audit->detail_modif), [
                                                                        "name" => $demande->nom,
                                                                        "firstname" => $demande->prenom,
                                                                        "beneficiary_name" => $demande->nomPaiement,
                                                                        "rib" => $demande->ribPaiement,
                                                                        "bic" => $demande->bicPaiement,
                                                                        "address" => $demande->adressePaiement,
                                                                        "email" => $demande->emailPaiement,
                                                                        "phone" => $demande->telephonePaiement,
                                                                        "bank" => $demande->name_bankPaiement
                                                                    ]));
                                                                } ?>
                                                                <?php foreach($detailModif as $detail){ ?>
                                                                    <span>-<?= trans($detail->label1) ?>: <b><?php echo trans($detail->oldVal) ?></b> <?php echo trans($detail->label2) ?> <b><?php echo trans($detail->newVal) ?></b></span><br>
                                                                <?php } ?>
                                                            </div>
                                                        <?php else : ?>
                                                            <div><?php
                                                                $detailModif = [];
                                                                if ($audit->detail_modif) {
                                                                    $detailModif = json_decode(pseudonymizeDetail_modifAuditrail(json_decode($audit->detail_modif), [
                                                                        "name" => $demande->nom,
                                                                        "firstname" => $demande->prenom
                                                                    ]));
                                                                } ?>
                                                                <?php foreach($detailModif as $detail){ ?>
                                                                    <span>-<?php echo trans($detail->label1) ?>: <b><?php echo trans($detail->oldVal) ?></b> <?php echo trans($detail->label2) ?> <b><?php echo trans($detail->newVal) ?></b></span><br>
                                                                <?php } ?>
                                                            </div>
                                                        <?php endif ?>
                                                    </td>
													<td><?php echo $audit->verificatorComment." ".$audit->validatorLaboComment." ".$audit->validatorComment." ".$audit->payerComment." ".$audit->adminComment; ?></td>
													<td><?php 
                                                        $dates       = new DateTime($audit->date_modif);
                                                        $resultNow   = $dates->format('d-m-Y H:i:s');
                                                        echo $resultNow; 
														?>
													</td>
													<td>
													<?php
													$ci = &get_instance();
													$ci->load->model('User');
													$usr = $ci->user->getById($audit->id_user);
													?>
													<?= ($auth_user_is_pseudonymized && $usr->type_user =="P") ? pseudonymizeName($usr->nom, $usr->prenom) : $usr->nom." ".$usr->prenom;  ?></td>
                                                    
                                                </tr>
                                            <?php endforeach; ?>
											</table>
                                <?php } ?>
							</div></br>
							<div class="form-group">
                     <legend><?php echo trans('commentary') ; ?></legend>
                             <table style="border-collapse : separate; border-spacing : 18px;" >
                         <tr>
							<td><b><?php echo trans('verificator') ?></b></td>
							<td><input type="text" style="width:100%" disabled value ="Pharmaspecific"> </td>
                          </tr> 
                           <tr>
							<td><b><?php echo trans('Date_of_verification') ?></b></td>
							<td><input type="text" style="width:100%" disabled value ="<?php if($demande->date_verif == '00/00/0000') {
							    echo "";
                                    } else {
                                        echo $demande->date_verif; 
                                    }
                                    
                                ?>"> 
                            
                            </td>
                          </tr>
                           <tr>
							<td style="vertical-align: top;"><b><?php echo trans('commentary_verificator') ?></b></td>
							<td><textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->verificatorComment ; ?></textarea></td>
                          </tr>
                           <tr>
							<td><b><?php echo trans('Date_of_validation') ?></b></td>
							<td><input type="text" style="width:100%" disabled value ="<?php if($demande->date_valid == '00/00/0000') {
                                      echo "";
                                    } else {
                                        echo $demande->date_valid ; 
                                    }?>">
							</td>
                          </tr>
                           <tr>
							<td style="vertical-align: top;"><b><?php echo trans('Validator_comment') ; ?></b></td>
							<td><textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->validatorComment ; ?></textarea></td>
                          </tr> 
                           <tr>
							<td><b><?php echo trans('Laboratory_validation_date') ; ?></b></td>
							<td><input type="text" style="width:100%" disabled value ="<?php if($demande->date_valid_labo== '00/00/0000') {
                                        echo "";
                                    } else {
                                        echo $demande->date_valid_labo; 
                                    }  
                                ?>"> </td>
                          </tr>
                          <tr>
							<td style="vertical-align: top;"><b><?php echo trans('Laboratory_comment') ; ?></b></td>
							<td><textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->validatorLaboComment ; ?></textarea></td>
                          </tr>
                         <tr>
							<td><b><?php echo trans('date_saisi_payment') ; ?></b></td>
							<td><input type="text" style="width:100%" disabled value ="<?php 
                            if($demande->date_paiement == '00/00/0000') {
                                 echo "";
                             } else {
                                 echo $demande->date_paiement;
                             }
                              ?>"></td>
                          </tr>
                          <!-- Ajout Date réelle de paiement by Bruce 17112021-->
                         
                                 <tr>
                                    <td><b><?php echo trans('date_reelle_paiement') ; ?></b></td>
                                    <td><input type="text" style="width:100%" disabled value ="<?php
                                    if($demande->date_reelle_paiement == '00/00/0000') {
                                         echo "";
                                     } else {
                                         echo $demande->date_reelle_paiement;
                                     }
                                      ?>"></td>
                                  </tr>
                         
                          <tr>	
                          	<td style="vertical-align: top;"><b><?php echo trans('commentary') ." ". trans('payer') ; ?></b></td>
                        	<td><textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->payerComment ; ?></textarea></td>
                   		</tr>
                   		 <!--  <tr>	
                          	<td><b><?php echo trans('refund_date'); ?></b></td>
                        	<td><input type="text" style="width:100%" disabled value ="<?php 
                            if($demande->date_refus == '00/00/0000') {
                                 echo "N/A";
                             } else {
                                 echo $demande->date_refus;
                             }?>"></td>
                   		</tr>
                   		-->
                       </table>
                       </div>
							<!-- @Mahery 109 -->
                            <?php if(!in_array($user_role, ["labo"])): ?>
                                <div class="form-group">
                                        <legend><?php echo trans('status_payment') ; ?></legend>

                                    <div class="input-group">
                                        <label><?php echo trans('demand_repaied') ; ?></label>
                                    </div>
                                </div>
                        	<?php endif; ?>
                        </fieldset>
                        
                        <div class="form-group">
                            <a href="<?php echo site_url('dashboard/paid') ?>" class="btn btn-primary"><?php echo ("labo" === $user_role ? trans('back')  : trans('back') ) ; ?></a>
                        </div>
                    </form>
                    <?php } ?>
                    </div>
                </div>
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab_3">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                </div>
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab_4">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                </div>
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab_5">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                </div>
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab_6">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                </div>
                <!- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
        </div>
        <!-- nav-tabs-custom -->
    </section>
</div>

<?php $this->load->view('footer'); ?>