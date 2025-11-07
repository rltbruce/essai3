
<?php $this->load->view('header'); ?>
<?php $user_role = $user["role"]; 

$disabled = "";
if($demande->statut !== "REJECTED"):
$disabled = "disabled='disabled'";
endif;
?>
<script>
 function get_lat_and_long(input_id, input_target){
            var the_input = document.getElementById(input_id);
            autocomplete = new google.maps.places.Autocomplete(the_input);
            google.maps.event.addListener(autocomplete, "place_changed", function(){
                var place = autocomplete.getPlace();
            });
        }

</script>
<!--?php echo '<pre>' . var_export($demandeinfo, true) . '</pre>'; ?-->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('suivi'); ?>  <?php echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; ?>
        </h1>
    </section>
    
     <section class="content">
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tab_1" data-toggle="tab"><?php echo trans('demand'); ?> N°<?php echo $demande->id; ?></a></li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                    <form action="" method="post" id="frmDemande" enctype="multipart/form-data">
                        <div class="form-group">
						 <div class="form-group">
                            <label><b><?php echo trans('registration_study_code'); ?> : </b></label><?php echo $demande->codeEtude; ?>
                        </div>
                            <label><b><?php echo trans('status'); ?> : </b></label><?php echo trans($demande->statut); 
						if($demande->correction == "1"):
						echo " (".trans('CORRECTED')." ".trans('by')." ". trans('demandeur') ." "."</strong> </span>".trans('le')." <strong> ". $demande->dateTreatment ."</strong>".")";
						endif;
						?>   
                        </div></br>
						<b><?php echo trans('demandeur'). "/"."Patient"; ?></b></br>
						<div class="form-group">
                            <label><b><?php echo trans('name'); ?></b></label>
							<input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)" 
							name="nom" value="<?php echo $demande->nom; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div>
                        
			<div class="form-group">
                            <label><b><?php echo trans('firstname'); ?></b></label>
                            <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
							name="prenom" value="<?php echo $demande->prenom; ?>" class="form-control"  <?php echo $disabled; ?>/>
                        </div>
						
			<div class="form-group">
                            <label><b><?php echo trans('num_center'); ?></b></label>
							<input type="text" onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)"
                        name="noCentre" value="<?php echo $demande->noCentre; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div>
						
			<div class="form-group">
                            <label><b><?php echo trans('num_patient'); ?></b></label>
							<input type="text" onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)"
                        name="noPatient" value="<?php echo $demande->noPatient; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div></br>
						<b><?php echo utf8_encode(trans('beneficiaire')). "/".trans('paiement'); ?></b></br>
						
						
			<div class="form-group">
                            <label><b><?php echo trans('type_paiement'); ?></b></label>
                            <select class="form-control" name="typePaiement" required <?php echo $disabled; ?>>
                                    <option value="PATIENT" <?php if($demande->typePaiement == "PATIENT"){ echo "selected"; } ?>>Patient</option>
                                    <option value="TIER" <?php if($demande->typePaiement == "TIER"){ echo "selected"; } ?>><?php echo trans('tiers'); ?></option>
                            </select>
                        </div>
						
			<div class="form-group">
                            <label><b><?php echo trans('payment_name'); ?></b></label>
                            <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
							name="nomPaiement" value="<?php echo $demande->nomPaiement; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div>
									
			<div class="form-group">
                            <label><b><?php echo trans('payment_email'); ?></b></label>
                            <input type="email" name="emailPaiement" value="<?php echo $demande->emailPaiement; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div>
						
			<div class="form-group">
                            <label><b><?php echo trans('payment_phone'); ?></b></label>
                            <input type="text" maxlength="10" onkeypress="return (event.charCode > 47 && event.charCode < 58)" 
							name="telephonePaiement" value="<?php echo $demande->telephonePaiement; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div>
						
			<div class="form-group">
                            <label><b><?php echo trans('payment_address'); ?></b></label>
                            <input type="text" onclick="javascript:get_lat_and_long('adressePaiement', '');"
							name="adressePaiement" id="adressePaiement" value="<?php echo $demande->adressePaiement;
                                                ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div></br>			
			<div class="form-group">
                            <label><b><?php echo trans('nature_of_expense'); ?></b></label>
                           <select class="form-control" name="nature" required <?php echo $disabled; ?>>
                                    <?php foreach($nature as $nd => $value) : ?>
                                    <option <?php if($value["id"] == $demande->idNature) : ?>selected="selected"<?php endif; ?> value="<?php echo $value["id"]; ?>"><?php echo trans($value["code"]); ?></option>
                                    <?php endforeach; ?>
                            </select>
                        </div>
                        
			<div class="form-group">
                            <label><b><?php echo trans('date_visit'); ?></b></label>
                            <div class="input-group date" >
                            <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                            </div>
							<input type="text" name="date" value="<?php echo $demande->date; ?>" class="form-control pull-right datepicker" <?php echo $disabled; ?>/>
                        
                        </div>            
			<div class="form-group">
                            <label><b><?php echo trans('total_cost_including_tax'); ?></b></label>
                            <input type="number" step=".01" name="cout" value="<?php echo $demande->cout; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div>
			<div class="form-group">
                            <label><b>RIB : <?php echo trans($this->rib_status[$demande->statusRIB]); ?></b></label>
                            <!--<input type="text" name="statusRIB" value="" class="form-control" />-->
                        </div>
						
			<div class="form-group">
                            <label><b><?php echo trans('num_rib'); ?></b></label>
                            <input type="text" maxlength="25" onkeypress="return (event.charCode > 47 && event.charCode < 58)"
							name="ribPaiement" value="<?php echo $demande->ribPaiement; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div></br>	
			<div class="form-group">
                           <fieldset>
                            <div class="form-group">
                                <div class="row">
                                   <div class="col-xs-3">
                                        <legend><?php echo trans('uploaded_rib'); ?></legend>
                                        <div>
											<?php 
												$filename = site_url('documents/rib/' . $demande->ribUpload);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf")
												{
													?>
														<iframe src="<?php echo site_url('documents/rib/' . $demande->ribUpload); ?>" width="150" height="150" align="middle" border-width:2px></iframe> <br/> <br/>
												        <p><a href="<?php echo site_url('documents/rib/' . $demande->ribUpload); ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
													<?php
												}
												else
												{
													?>
														<!--<img class="fit-image" id="zoom" alt="" src="<?php echo site_url('documents/rib/' . $demande->ribUpload); ?>" />-->
														<img class="fit-image" alt="" src="<?php echo site_url('documents/rib/' . $demande->ribUpload); ?>" />
													    <a href="<?php echo site_url('documents/rib/' . $demande->ribUpload); ?>" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                    <?php
												} 
											?>
												
				                        </div> 
										<div class="form-group">
                                        <label id="label-upload-rib-patient"><?php echo trans('upload_copie_RIB');?> </label>
                                        <input type="file" name="ribToDropboxPatient" id="rib-to-dropbox-patient" style="display:none" <?php echo $disabled; ?> />
										<input type="text" id="selectedfile" />
										<input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfile()" />
										</div>
                                    </div>
                                    <div class="col-xs-3">
                                        <legend><?php echo trans('proof_sent'); ?></legend>
                                        <div>
											<?php 
												$filename = site_url('documents/' . $demande->justificatif);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf")
												{
													?>
														<iframe src="<?php echo site_url('documents/' . $demande->justificatif); ?>" width="150" height="150" align="middle" border-width:2px></iframe> <br/> <br/><br/> <br/>
												        <p><a href="<?php echo site_url('documents/' . $demande->justificatif); ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
													<?php
												}
												else
												{
													?>
														<!--<img class="fit-image" id="zoom" alt="" src="<?php echo site_url('documents/' . $demande->justificatif); ?>" />-->
														<img class="fit-image" alt="" src="<?php echo site_url('documents/' . $demande->justificatif); ?>" />
													    <a href="<?php echo site_url('documents/' . $demande->justificatif); ?>" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                    <?php
												} 
											?>
											<div class="form-group">
                                                                    <!--<label for="justificatif-<?php //echo $cnt; ?>" id="label-justificatif-<?php //echo $cnt; ?>">Justificatif</label>-->
                                                                    <label for="justificatif" id="label-justificatif"><?php echo trans('proof');?></label>
                                                                    <!--<input class="justificatif" id="justificatif-<?php //echo $cnt; ?>" type="file" name="depenses_justificatif_<?php //echo $cnt; ?>" required>-->
                                                                    <input class="justificatif" id="justificatif" type="file" name="depenses_justificatif" style="display:none" <?php echo $disabled; ?>>
                                                                    <input type="text" id="selectedfiles" />
																	<input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfiles()" />
                                            </div>
				                        </div> 
                                    </div>
								</div>
                               
                            </div>
							</fieldset></br>
							
							<legend><?php echo trans('story_change'); ?></legend>
                                <table class="table table-striped">
                                        <tr>
											
											<th>
                                                Action
                                            </th>
											<th>
                                                <?php echo trans('detail_action'); ?>
                                            </th>
											<th>
                                                <?php echo trans('commentary'); ?>
                                            </th>
											<th>
                                                <?php echo trans('date_action'); ?>
                                            </th>
											
                                            <th>
                                                <?php echo trans('user'); ?>
                                            </th>
                                           
										</tr>
                                        
                                            <?php foreach($detailsAudit as $audit): ?>
                                                <tr>
													
													<td>
													 <?php if ($audit->action=='CHECK_REQUEST') echo trans('CHECK_REQUEST');  
													 elseif ($audit->action=='VALIDATE_REQUEST') echo trans('VALIDATE_REQUEST'); 
													 elseif ($audit->action=='REFUSE_REQUEST') echo trans('REFUSE_REQUEST');
													 elseif ($audit->action=='MODIFY_NEW_REQUEST') echo trans('MODIFY_NEW_REQUEST');
													 elseif ($audit->action=='MODIFY_VALID_REQUEST') echo trans('MODIFY_VALID_REQUEST');
													 elseif ($audit->action=='SEND_LABO_REQUEST') echo trans('SEND_LABO_REQUEST');
													 elseif ($audit->action=='ACCEPT_REMB_REQUEST') echo trans('ACCEPT_REMB_REQUEST');
													 elseif ($audit->action=='REFUSE_REMB_REQUEST') echo trans('REFUSE_REMB_REQUEST');
													 elseif ($audit->action=='REFUSE_CHECKED_REQUEST') echo trans('REFUSE_CHECKED_REQUEST');
													 elseif ($audit->action=='REFUSE_AFTER_CHECKED_REQUEST') echo trans('REFUSE_AFTER_CHECKED_REQUEST');
													 elseif ($audit->action=='WAITING_REQUEST') echo trans('WAITING_REQUEST');
													 elseif ($audit->action=='VALIDATE_MASSE_NEW_REQUEST') echo trans('VALIDATE_MASSE_NEW_REQUEST');
													 elseif ($audit->action=='REFUSE_MASSE_NEW_REQUEST') echo trans('REFUSE_MASSE_NEW_REQUEST');
													 elseif ($audit->action=='UPDATE_MASSE_WAITING_REQUEST') echo trans('UPDATE_MASSE_WAITING_REQUEST');
													?>
													</td>
													<td><?php echo $audit->description; ?></td>
													<td><?php echo $audit->verificatorComment." ".$audit->validatorLaboComment." ".$audit->validatorComment." ".$audit->payerComment; ?></td>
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
													<?php echo $usr->nom." ".$usr->prenom;  ?></td>
                                                  
                                                    <!--td><?php //echo $audit->description;  ?></td-->
                                                    
                                                </tr>
                                            <?php endforeach; ?>
											</table>
                            </div></br>
						<!--?php if(empty($demandeinfo['description'])): ?>	-->
						<div class="form-group">
                    <!-- Identifian du vérificateur -->
                    <label class="control-label col-sm-2"><?php echo trans('verificator').":"?></label>
                    <div class="col-sm-10">
                            <span class="form-control">
                                   Pharmaspecific <!--?php echo $demandeinfo['verificateur']; ?>-->
                            </span>
                    </div>
                </div>
				
                <div class="form-group">
                    <!-- Date de vérification -->
                    <label class="control-label col-sm-2"><?php echo trans('Date_of_verification').":"?></label>
                    <div class="col-sm-10">
                            <span class="form-control">
                                <?php 
                               
                                $date = new DateTime($demandeinfo['date_verification']);
                                $dateheure = explode(" ", $demandeinfo['date_verification']) ; 
                                if($demandeinfo['date_verification'] == '') {
                                        echo "Demande en attente de vérification";
                                    } else {
                                        echo $date->format('d/m/Y H:m:s'); 
                                    }
                                    
                                ?> 
                            </span>
                    </div>
                </div>   

                <div class="form-group">
                    <!-- Commentaire du vérificateur -->
                    <label class="control-label col-sm-2"><?php echo trans('commentary_verificator').":"?></label>
                    <div class="col-sm-10">
                            <span class="form-control">
                                <?php 
                                // $comment = strip_tags($demandeinfo['comment_verification']) ; $comment = substr($comment, 0, strpos($comment, "----------")); echo $comment ;  
                                echo $demande->verificatorComment ; ?>
                            </span>
                    </div>
                </div>
                   <div class="form-group">
                    <!-- Date de vérification -->
                    <label class="control-label col-sm-2"><?php echo trans('Date_of_validation').":"?></label>
                    <div class="col-sm-10">
                            <span class="form-control">
                                
                                  <?php 
                               
                                $date = new DateTime($demandeinfo['date_validation']);
                                $dateheure = explode(" ", $demandeinfo['date_validation']) ; 
                                if($demandeinfo['date_validation'] == '') {
                                        echo "Demande en attente de Validation";
                                    } else {
                                        echo $date->format('d/m/Y H:m:s'); 
                                    }
                                    
                                ?> 
                             </span>
                    </div>
                </div>   
                    
                    <div class="form-group">
                        <label class="control-label col-sm-2"><?php echo trans('Validator_comment'); ?> :</label>
                        <div class="col-sm-10">
                            <span class="form-control">
                                <?php echo $demande->validatorComment ; ?>
                            </span>
                        </div>
                    </div>
                    <div class="form-group">
                    <!-- Date de vérification -->
                    <label class="control-label col-sm-2"><?php echo trans('Laboratory_validation_date'); ?> :</label>
                    <div class="col-sm-10">
                            <span class="form-control">
                                 
                                  <?php 
                               
                                $date = new DateTime($demandeinfo['date_labo']);
                                $dateheure = explode(" ", $demandeinfo['date_labo']) ; 
                                if($demandeinfo['date_labo'] == '') {
                                        echo "Demande en attente de Validation du Laboratoire";
                                    } else {
                                        echo $date->format('d/m/Y H:m:s'); 
                                    }
                                    
                                ?> 
                             </span>
                    </div>
                </div>
                    <div class="form-group">
                        <label class="control-label col-sm-2"><?php echo trans('Laboratory_comment'); ?> :</label>
                        <div class="col-sm-10">          
                            <span class="form-control">
                                <?php echo $demande->validatorLaboComment ; ?>
                            </span>
                        </div>
						</div>
					 <div class="form-group">
                        <label class="control-label col-sm-2"><?php echo trans('payement_date'); ?> :</label>
                        <div class="col-sm-10">
                            <span class="form-control">
                             <?php 
										
                            echo $demande->dateTreatment;
							
							  
                             ?>
                    </div>
					</div>
						<div class="form-group">
                        <label class="control-label col-sm-2"><?php echo trans('commentary')." ". trans('payer'); ?> :</label>
                        <div class="col-sm-10">          
                            <span class="form-control">
                                <?php echo $demande->payerComment ; ?>
                            </span>
                        </div>
						</div>
						<!--?php endif;?>-->
						<!--?php
													$ci = &get_instance();
													$ci->load->model('Demande');
													$mods = $ci->demande->getById($demande->id);
												?>-->
			
                        <div class="form-group">
                            <?php if($demande->statut == "REJECTED"):?>
                                <a href="<?php echo site_url('dashboard') ?>" class="btn btn-primary"><?php echo trans('cancel'); ?></a>
                                <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('edit'); ?>" />
                            <?php else: ?>
                                <a href="<?php echo site_url('dashboard') ?>" class="btn btn-primary"><?php echo trans('back'); ?></a>
							<a href="<?php echo site_url('/demandes/pdf_demande/'.$demandeinfo['id']); ?>" class="btn btn-primary" target="_blank"><?php echo "Formulaire Demande PDF "; ?></a>
                            <?php endif; ?>
                        </div>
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
<script>
function getfile(){
    document.getElementById('rib-to-dropbox-patient').click();
    //document.getElementById('selectedfile').value=document.getElementById('rib-to-dropbox-patient').value
}
function getfiles(){
    document.getElementById('justificatif').click();
    //document.getElementById('selectedfiles').value=document.getElementById('justificatif').value
}
</script>
<?php $this->load->view('footer'); ?>