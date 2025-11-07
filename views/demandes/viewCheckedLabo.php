<?php $this->load->view('header'); ?>

<?php $user_role = $user["role"]; ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo ("checker" === $user_role ? trans('tab_pend_valid_labo') : trans('tab_pend_valid_labo')) ; ?>

        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tab_1" data-toggle="tab"><?php echo trans('demand'); ?> N°<?php echo $demande->id; ?></a></li>
            <!--<li><a href="#tab_2" data-toggle="tab">A envoyer aux Labos</a></li>
                <li><a href="#tab_3" data-toggle="tab">En attente validation Labos</a></li>
                <li><a href="#tab_4" data-toggle="tab">A payer</a></li>
                <li><a href="#tab_5" data-toggle="tab">Traités</a></li>
                <li><a href="#tab_6" data-toggle="tab">Refusé</a></li>-->
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                    <form action="" method="post" id="frmDemande" enctype="multipart/form-data">
                         <?php if(!empty($demande->statut)): ?>
                                <div class="form-group">
                                    <label><b><?php echo trans('status_demand'); ?> : </b></label>
									<?php 
                                        switch ($demande->statut) {
                                            case 'NEW':
                                                echo trans('new_demande');
                                                break;
											case 'CORRECTED':
                                                echo trans('CORRECTED');
                                                break;
                                            case 'CHECKED':
                                                echo "<span> Vérifié par <strong> ". "Vérificateur" ." </strong> </span> le <strong> ". $demande->dateTreatment ."</strong>";
                                                break;
                                            case 'VALIDATED_PS':
                                                
                                                echo "Validé par <strong> Validateur </strong> le<strong> ". $demande->dateTreatment2 ."</strong>";
                                                break;
                                            case 'PENDING_LABO': 
                                                echo trans('pend_verif_labo');
                                                break;
                                            case 'CHECKED_LABO': 
                                                echo trans('pend_valid_labo');
                                                break;
                                            case 'VALIDATED_LABO' : 
                                                echo trans('validated_by_labo') ;
                                                break;
                                            case 'PAID' : 
                                                echo trans('paied_by_labo') ;
                                                break;
                                            case 'REJECTED' : 
                                                echo trans('rejected_demand') ;
                                                break;
                                        }
                                    ?>
                                </div> 
                            <?php endif; ?>

                            <?php if(!empty($demande->statut)): ?>
                                <div class="form-group">
                                    <label><b><?php echo trans('receipt_date_demand'); ?>  : </b></label>
									<?php 
										
									echo $demande->dateTreatment;
									 ?>
                                </div> 
                            <?php endif; ?>
                        </br>
						<?php if(!in_array($user_role, ["labo"])){  ?>
                            <div class="col-xs-6">
						<U><b><?php echo trans('demandeur'); ?></b></U></br>
						<div class="form-group">
                              <label><b><?php echo utf8_encode(trans('name')); ?> : </b></label><?php echo $demande->nomDemandeur; ?>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('firstname'); ?> : </b></label><?php echo $demande->prenomDemandeur; ?>
                        </div></div>
						<div class="col-xs-6">
						<U><b><?php echo "Patient"; ?></b></U></br>
						<div class="form-group">
                              <label><b><?php echo utf8_encode(trans('name')); ?> : </b></label><?php echo $demande->nom; ?>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('firstname'); ?> : </b></label><?php echo $demande->prenom; ?>
                        </div></div>
                           
</br>
						<U><b><?php echo utf8_encode(trans('beneficiaire')). "/".trans('paiement'); ?></b></U></br>
							
                                <div class="form-group">
                                    <label><b><?php echo trans('type_paiement'); ?> : </b></label><?php echo $demande->typePaiement; ?>
                                </div> 
                            
                                <div class="form-group">
                                    <label><b><?php echo trans('payment_name'); ?> : </b></label><?php echo $demande->nomPaiement; ?>
                                </div> 
                            
                                <div class="form-group">
                                    <label><b>Email : </b></label><?php echo $demande->emailPaiement; ?>
                                </div> 
                          
                                <div class="form-group">
                                    <label><b><?php echo trans('phone'); ?> : </b></label><?php echo $demande->telephonePaiement; ?>
                                </div> 
                            
                                <div class="form-group">
                                    <label><b><?php echo trans('address'); ?> : </b></label>
                                   <?php
                                                $AdressePatient = $demande->adressePatient;
                                                $AdresseTier = $demande->adresseTier;
                                                echo !empty($AdressePatient) ? $AdressePatient: $AdresseTier;
                                                ?>
                                               
                                </div> 
                            
						</br>
							 
                                <div class="form-group">
                                    <label><b><?php echo trans('rib_status'); ?> : </b></label>
									<?php 
													if ($demande->statusRIB=='first_demand') echo trans('first_demand');  
													 elseif ($demande->statusRIB=='new_rib') echo trans('new_rib'); 
													 elseif ($demande->statusRIB=='returning_patient') echo trans('returning_patient');
													 elseif ($demande->statusRIB=='returning_tier') echo trans('returning_tier');
							?>
                                </div>
                           
                                <div class="form-group">
                                    <label><b>RIB : </b></label><?php echo $demande->ribPaiement; ?>
                                </div>
                            
							</br>
                            

                            
                        
						
                        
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
													    <a href="<?php echo site_url('documents/rib' . $demande->ribUpload); ?>" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                    <?php
												} 
											?>
												
				                        </div> 
                                    </div>
                                    <div class="col-xs-3">
                                        <legend><?php echo ("checker" === $user_role ? trans('sent_proof') : trans('sent_proof')) ; ?></legend>
                                        <div>
                                        	<?php 
												$filename = site_url('documents/' . $demande->justificatif);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf")
												{
													?>
														<iframe src="<?php echo site_url('documents/' . $demande->justificatif); ?>" width="600" height="500" align="middle" border-width:2px></iframe> <br/> <br/>
														 <p><a href="<?php echo site_url('documents/' . $demande->justificatif); ?>" class="btn btn-primary" target="_blank"><?php echo ("labo" === $user_role ? trans('view_real_sieze') : trans('view_real_sieze')) ; ?></a></p>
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
                                        </div>
                                    </div>
									
                                </div>
                            </div>
							<?php }  ?>
							<div class="form-group">
                                    <label><b><?php echo trans('nature_of_expense'); ?> : </b></label>
									<select disabled class="form-control" name="nature" <?php echo $disabled; ?>>
                                    <?php foreach($nature as $nd => $value) : ?>
                                    <option <?php if($value["id"] == $demande->idNature) : ?>selected="selected"<?php endif; ?> value="<?php echo $value["id"]; ?>"><?php echo trans($value["code"]); ?></option>
                                    <?php endforeach; ?>
									</select>
                        </div>
						<div class="form-group">
                                    <label><b><?php echo trans('date_visit'); ?> : </b></label><?php echo $demande->date; ?> 
                        </div>
						<div class="form-group">
                                    <label><b><?php echo trans('total_cost_including_tax'); ?> : </b></label><?php echo $demande->cout. "€"; ?> 
                        </div>
                            <div class="box-body no-padding">
                       </br>
                        <?php if($detailsAudit != null){ ?>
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
													 elseif ($audit->action=='VALIDATE_LABO_REQUEST') echo trans('VALIDATE_LABO_REQUEST');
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
													 elseif ($audit->action=='FOR_LABO_COMMENT') echo trans('FOR_LABO_COMMENT');
													?>
													</td>
													<td><div><?php echo $audit->description; ?></div><br>
                                                        <div><?php 
                                                                $detailModif=array();
                                                                if ($audit->detail_modif) {
                                                                    $detailModif= json_decode($audit->detail_modif);
                                                                } ?>
                                                            <?php foreach($detailModif as $detail){ ?>
                                                                <span>-<?php echo trans($detail->label1) ?> <b><?php echo trans($detail->oldVal) ?></b> <?php echo trans($detail->label2) ?> <b><?php echo trans($detail->newVal) ?></b></span><br>
                                                            <?php } ?>
                                                        </div>
                                                    </td>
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
                               <?php } ?>
							</div></br>
                            <?php if(!in_array($user_role, ["checker"])): ?>
                                <div class="form-group">
                                    <legend><?php echo trans('status_demand'); ?></legend>
								</div>
                                
                        	<?php endif; ?>
                        </fieldset>
                        
                        <div class="form-group">
                            <a href="<?php echo site_url('dashboard/checked_labo') ?>" class="btn btn-primary"><?php echo ("checker" === $user_role ? trans('back') : trans('back')) ; ?></a>
                        </div>
                    </form>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.tab-pane
                <div class="tab-pane" id="tab_2">
                    The European languages are members of the same family. Their separate existence is a myth. For science, music, sport, etc, Europe uses the same vocabulary. The languages only differ in their grammar, their pronunciation and their most common words. Everyone realizes why a new common language would be desirable: one could refuse to pay expensive translators. To achieve this, it would be necessary to have uniform grammar, pronunciation and more common words. If several languages coalesce, the grammar of the resulting language is more simple and regular than that of the individual languages.
                </div>
                <!-- /.tab-pane -->
                
                </div>
            <!-- /.tab-content -->
        </div>
        <!-- nav-tabs-custom -->
    </section>
</div>

<?php $this->load->view('footer'); ?>