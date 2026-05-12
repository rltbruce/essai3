<?php $this->load->view('header'); ?>

<script>
function init(){ 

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
window.onload = init;
</script>
<?php $user_role = $user["role"]; ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo ("labo" === $user_role ? trans('request_refused')  : trans('request_refused') ) ; ?>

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
                                                echo trans('paied_by_labo')  ;
                                                break;
                                            case 'REJECTED' :
                                                $role = "";
                                                if ($demande->role_refus=='administrator'){
                                                    $role = 'administrator'; 
                                                }elseif ($demande->role_refus=='checker'){
                                                    $role = 'verificator';
                                                }elseif ($demande->role_refus=='validator'){
                                                    $role = 'validator';
                                                }elseif ($demande->role_refus=='patients'){
                                                    $role = 'patient';
                                                }elseif ($demande->role_refus=='labo'){
                                                    $role = 'Labo';
                                                }
                                                echo trans('rejected_demand') .' '.trans('by') .' '. $demandeinfo['nom_refus'].' - '. trans($role).' '."Pharmaspecific";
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
									<?php echo $demande->dateTreatment; ?>
									
                                </div> 
                            <?php endif; ?>
                        </br>
						<?php if(!in_array($user_role, ["labo"])){  ?>
                           <div class="col-xs-6">
						<U><b><?php echo trans('demandeur') ; ?></b></U></br>
						<div class="form-group">
                            <label><b><?php echo (trans('name') ); ?> : </b></label>
                                <!-- fiche 109 -->
                                <?php
                                    $nomnameDemandeur = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $demande->type_user === "P")
                                        ? pseudonymizeName($demande->nomDemandeur, '')
                                        :  $demande->nomDemandeur;
                                ?>
                                    <?php echo $nomnameDemandeur; 
                                ?>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('firstname') ; ?> : </b></label>
                                <!-- fiche 109 -->
                                <?php
                                    $prenomnameDemandeur = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $demande->type_user === "P")
                                        ? pseudonymizeName('', $demande->prenomDemandeur)
                                        :  $demande->prenomDemandeur;
                                ?>
                                <?php echo $prenomnameDemandeur; ?>
                        </div></div>
						<div class="col-xs-6">
						<U><b><?php echo "Patient"; ?></b></U></br>
						<div class="form-group">
                              <label><b><?php echo (trans('name') ); ?> : </b></label>
                                <!-- fiche 109 -->
                                <?php
                                    $nomDemandeur = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]))
                                        ? pseudonymizeName($demande->nom, '')
                                        :  $demande->nom;
                                ?>
                                <?php echo $nomDemandeur; ?>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('firstname') ; ?> : </b></label>
                                <!-- fiche 109 -->
                                <?php
                                    $prenomDemandeur = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]))
                                        ? pseudonymizeName('', $demande->prenom)
                                        :  $demande->prenom;
                                ?>
                                <?php echo $prenomDemandeur; ?>
                        </div></div>
						</br>
						
						<U><b><?php echo (trans('beneficiaire') ). "/".trans('paiement') ; ?></b></U></br>
						
                                <div class="form-group">
                                    <label><b><?php echo trans('type_paiement') ; ?> : </b></label><?php echo $demande->typePaiement; ?>
                                </div> 
                                    <?php $this->load->view('components/demand/form-step-2/beneficiary-category-select', [
                                        'id' => 'tier_beneficiary_category',
                                        'name' => "beneficiary_category",
                                        'selected' => $demande->beneficiary_category,
                                        "style" => "style='width:49%'",
                                        "disabled" => "disabled"
                                    ]); ?>
                                    <?php if ($demande->beneficiary_category === "personne") : ?>
                                        <?php $this->load->view('components/demand/form-step-2/person-name', [
                                            'classPrefix' => 'tier_beneficiary_category',
                                            'style' => "style='width:49%'",
                                            'firstname' => $payment_firstname,
                                            'lastname' => $payment_lastname,
                                            "lastnameName" => "tierName",
                                            "firstnameName" => "tierFirstName",
                                            "disabled" => "disabled",
                                            "beneficiary" => "p"
                                        ]);
                                        $this->load->view('components/demand/form-step-2/company-name', [
                                            'classPrefix' => 'tier_beneficiary_category',
                                            'name' => "tierCompanyName",
                                            "value" => $demande->payment_lastname === null ? $demande->nomPaiement : $demande->payment_lastname,
                                            "style" => "style='display:none;width:49%'",
                                        ]);
                                        ?>
                                    <?php else : ?>
                                        <?php $this->load->view('components/demand/form-step-2/person-name', [
                                            'classPrefix' => 'tier_beneficiary_category',
                                            'style' => "style='display:none;width:49%'",
                                            'firstname' => $payment_firstname,
                                            'lastname' => $payment_lastname,
                                            "lastnameName" => "tierName",
                                            "firstnameName" => "tierFirstName",
                                            "beneficiary" => "tier"
                                        ]);
                                        $this->load->view('components/demand/form-step-2/company-name', [
                                            'classPrefix' => 'tier_beneficiary_category',
                                            'name' => "tierCompanyName",
                                            "value" => $demande->payment_lastname === null ? $demande->nomPaiement : $demande->payment_lastname,
                                            "style" => "style='width:49%'",
                                        ]); ?>
                                    <?php endif; ?>
                            
                                <div class="form-group">
                                    <label><b>Email : </b></label>
                                        <!-- fiche 109 -->
                                            <?php
                                                $fullemailPaiement = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $demande->type_user != "T" && $demande->typePaiement == "PATIENT")
                                                    ? pseudonymizeEmail($demande->emailPaiement, $demande->nom, $demande->prenom)
                                                    : $demande->emailPaiement;
                                            ?>
                                    <?php echo $fullemailPaiement; ?>
                                </div> 
                           
                                <div class="form-group">
                                    <label><b><?php echo trans('phone') ; ?> : </b></label>
                                        <!-- fiche 109 -->
                                        <?php
                                            $fulltelephonPaiement = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $demande->type_user != "T" && $demande->typePaiement == "PATIENT")
                                                ? pseudonymizePhone($demande->telephonePaiement)
                                                : $demande->telephonePaiement;
                                        ?>
                                    <?php echo $fulltelephonPaiement; ?>
                                </div> 
                           
                                <div class="form-group">
                                    <label><b><?php echo trans('address') ; ?> : </b></label>
                                        <!-- fiche 109 -->
                                        <?php
                                        $AdressePatient = $demande->adressePatient;
                                        $AdresseTier = $demande->adresseTier;
                                        $adresseComplete = !empty($AdressePatient) ? $AdressePatient : $AdresseTier;

                                        if (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $demande->type_user != "T" && $demande->typePaiement == "PATIENT") {
                                            $adresseParts = explode(' ', $demande->adressePaiement);

                                            $ville = count($adresseParts) > 1 ? $adresseParts[count($adresseParts) - 2] : '';
                                            $pays = count($adresseParts) > 1 ? $adresseParts[count($adresseParts) - 1] : '';

                                            
                                            $adresseAffichee = $ville . ' ' . $pays;

                                            echo $adresseAffichee;
                                        } else {
                                            echo $adresseComplete;
                                        }
                                        ?>    
                                </div>
						</br>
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
                                    <label><b>RIB : </b></label>
                                    <!-- fiche 109 -->
                                        <?php
                                            $fullribPaiement = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $demande->type_user != "T" && $demande->typePaiement == "PATIENT" )
                                                ? pseudonymizeRib($demande->ribPaiement)
                                                : $demande->ribPaiement;
                                        ?>
                                        <!-- fiche 145 --> 
                                        <!-- < ?php echo $fullribPaiement; ?> -->
                                        <?= $demande->symbole_RIB; ?><?php echo $fullribPaiement; ?>
                                </div>
                            <?php endif; ?>
							</br>
                            
                        <?php }  ?>
						<div class="form-group">
                                    <label><b><?php echo trans('nature_of_expense'); ?> : </b></label>
                                    <select disabled class="form-control" name="nature">
                                        <?php foreach ($nature as $nd => $value) : ?>
                                            <option <?php if ($value["id"] == $demande->idNature) : ?>selected="selected" <?php endif; ?> value="<?php echo $value["id"]; ?>"><?php echo trans($value["code"]); ?></option>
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
                            <label><b><?php echo trans('date_visit') ; ?> : </b></label><?php echo $demande->date; ?> 
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('total_cost_including_tax') ; ?> : </b></label><?php echo $demande->cout. "€"; ?> 
                        </div>
                        <fieldset>
                           <div class="form-group">
                                <div class="row">
                                    <!-- fiche 170 --> 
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
														<!-- fiche 109 -->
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
                                        <legend><?php echo ("labo" === $user_role ? trans('sent_proof')  : trans('sent_proof') ) ; ?></legend>
                                        <div>
											<?php 

                                                if (!empty($demande->justificatif)) {
                                                    $filename = site_url('documents/' . $demande->justificatif);
                                                    $file = explode(".", $filename);
                                                    $file_extension = end($file);
                                                    
                                                    if($file_extension=="pdf")
                                                    {
                                                        ?>
                                                            <!-- fiche 109 -->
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
                                                } 
											?>
				                        </div> 
                                    </div>
									
                                </div>
                            </div>
                            
                            
                               <div class="box-body no-padding">
                        </br>
                        <?php if($detailsAudit != null) {?>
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
													 elseif ($audit->action=='REFUSE_LABO_REQUEST') echo trans('REFUSE_AFTER_VALIDATED_REQUEST_LABO') ;
													 elseif ($audit->action=='REFUSE_REQUEST') echo trans('REFUSE_AFTER_CHECKED_REQUEST') ;
													 elseif ($audit->action=='MODIFY_NEW_REQUEST') echo trans('MODIFY_NEW_REQUEST') ;
													 elseif ($audit->action=='MODIFY_VALID_REQUEST') echo trans('MODIFY_VALID_REQUEST') ;
													 elseif ($audit->action=='SEND_LABO_REQUEST') echo trans('SEND_LABO_REQUEST') ;
													 elseif ($audit->action=='ACCEPT_REMB_REQUEST') echo trans('ACCEPT_REMB_REQUEST') ;
													 elseif ($audit->action=='REFUSE_REMB_REQUEST') echo trans('REFUSE_REMB_REQUEST') ;
													 elseif ($audit->action=='REFUSE_CHECKED_REQUEST') echo trans('REFUSE_AFTER_VALIDATED_REQUEST') ;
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
                                                        <div>
                                                            <?php 
                                                                /* fiche 109 */
                                                                
                                                                $detailModif=array();
                                                                    if ($audit->detail_modif) {
                                                                        if (in_array($user_role, ["administratorpseudo", "validatorpseudo", "checkerpseudo"]) ) {
                                                                             $data_to_pseudoynmize = [

                                                                                 "firstname" => $demande->prenom,
                                                                                 "name" => $demande->nom,
                                                                                 "beneficiary_name" => "",
                                                                                 "rib" => "",
                                                                                 "bic" => "",
                                                                                 "rue" => "",
                                                                                 "email" => "",
                                                                                 "bank" => "",
                                                                                 "address" => "",
                                                                                 "phone" => ""

                                                                            ];
                                                                            if ($demande->typePaiement == "PATIENT") {

                                                                                $data_to_pseudoynmize = [
                                                                                    "firstname" => $demande->prenom,
                                                                                    "name" => $demande->nom,
                                                                                    "beneficiary_name" =>  $demande->nomPaiement,          
                                                                                    "rib" => $demande->ribPaiement,
                                                                                    "bic" => $demande->bicPaiement,
                                                                                    "rue" => $demande->ruePaiement,
                                                                                    "email" => $demande->emailPaiement,
                                                                                    "bank" => $demande->name_bankPaiement,
                                                                                    "address" =>  $demande->adressePaiement,
                                                                                    "phone" => $demande->telephonePaiement
                                                                                ];
                                                                             }
                                                                            $detailModif= json_decode(pseudonymizeDetail_modifAuditrail(json_decode($audit->detail_modif), $data_to_pseudoynmize));
                                                                        }else{
                                                                            $detailModif= json_decode($audit->detail_modif);
                                                                        }
                                                            } ?> 
                                                            <?php 
                                                                foreach($detailModif as $detail){ ?>
                                                                <span>-<?php echo trans($detail->label1) ?>: <b>
                                                                    <?php echo trans($detail->oldVal) ?></b> 
                                                                    <?php echo trans($detail->label2) ?> <b>
                                                                    <?php echo trans($detail->newVal) ?></b>
                                                                </span><br>
                                                            <?php } ?>
                                                        </div>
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
                                                            
                                                            $nomPseudonymise = ($audit->role == "patients")
                                                            ? pseudonymizeName($usr->nom, $usr->prenom)
                                                            : $usr->nom . " " . $usr->prenom;

                                                        ?>
                                                    
                                                        <?php echo $nomPseudonymise; ?>
                                                    </td>
                                                    
                                                </tr>
                                            <?php endforeach; ?>
											</table>
                               <?php }?>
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
							<td><b><?php echo trans('payement_date') ; ?></b></td>
							<td><input type="text" style="width:100%" disabled value ="<?php 
                            if($demande->date_paiement == '00/00/0000') {
                                 echo "";
                             } else {
                                 echo $demande->date_paiement;
                             }
                              ?>"></td>
                          </tr>
                          <tr>	
                          	<td style="vertical-align: top;"><b><?php echo trans('commentary') ." ". trans('payer') ; ?></b></td>
                        	<td><textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->payerComment ; ?></textarea></td>
                   		</tr>
                   		   <tr>	
                          	<td><b><?php echo trans('refund_date') ; ?></b></td>
                        	<td><input type="text" style="width:100%" disabled value ="<?php 
                            if($demande->date_refus == '00/00/0000') {
                                 echo "N/A";
                             } else {
                                 echo $demande->date_refus;
                             }?>"></td>
                   		</tr>
                   		
                       </table>
                            <?php if(!in_array($user_role, ["labo"])): ?>
                                <div class="form-group">
                                    <legend><?php echo trans('status_payment') ; ?></legend>

                                    <div class="input-group">
                                        <label><?php echo trans('demand_refused') ; ?></label>
										<?php if ($demandeinfo['coderefus']=='REFUSE_AFTER_CHECKED_REQUEST') echo "(".trans('REFUSE_AFTER_CHECKED_REQUEST') .")";  
											 elseif ($demandeinfo['coderefus']=='REFUSE_REMB_REQUEST') echo "(".trans('REFUSE_REMB_REQUEST') .")";
											elseif ($demandeinfo['coderefus']=='REFUSE_CHECKED_REQUEST') echo "(".trans('REFUSE_AFTER_VALIDATED_REQUEST') .")";
											 elseif ($demandeinfo['coderefus']=='REFUSE_REQUEST') echo "(".trans('REFUSE_AFTER_CHECKED_REQUEST') .")";
											 elseif ($demandeinfo['coderefus']=='REFUSE_MASSE_NEW_REQUEST') echo "(".trans('REFUSE_MASSE_NEW_REQUEST') .")";
											 elseif ($demandeinfo['coderefus']=='REFUSE_LABO_REQUEST') echo "(".trans('REFUSE_AFTER_VALIDATED_REQUEST_LABO') .")";
										?>
                                    </div>
                                </div>
                                
                        	<?php endif; ?>
                        </fieldset>
                        <label><?php echo ("labo" === $user_role ? trans('refund_date')  : trans('refund_date') ) ; ?></label>
                        <?php echo $demande->dateTreatment; ?>
                                        
                        <div class="form-group">
                            <a href="<?php echo site_url('dashboard/rejected') ?>" class="btn btn-primary"><?php echo ("labo" === $user_role ? trans('back')  : trans('back') ) ; ?></a>
                        </div>
                    </form>
                    <?php } ?>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.tab-pane
                <div class="tab-pane" id="tab_2">
                    The European languages are members of the same family. Their separate existence is a myth. For science, music, sport, etc, Europe uses the same vocabulary. The languages only differ in their grammar, their pronunciation and their most common words. Everyone realizes why a new common language would be desirable: one could refuse to pay expensive translators. To achieve this, it would be necessary to have uniform grammar, pronunciation and more common words. If several languages coalesce, the grammar of the resulting language is more simple and regular than that of the individual languages.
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