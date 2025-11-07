<?php $this->load->view('header'); ?>

<?php $user_role = $user["role"]; ?>
<!-- Tell the browser to be responsive to screen width -->
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<!-- Bootstrap 3.3.7 -->
<link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>">
<!-- Font Awesome -->
<link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/font-awesome/css/font-awesome.min.css'); ?>">
<!-- Ionicons -->
<link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/Ionicons/css/ionicons.min.css'); ?>">
<!-- Theme style -->
<link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/dist/css/AdminLTE.min.css'); ?>">
<!-- iCheck -->
<link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/plugins/iCheck/square/blue.css'); ?>">
<!-- bootstrap datepicker -->
<link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css'); ?>">
<!-- PS -->
<link rel="stylesheet" href="<?php echo site_url('assets/css/style.css'); ?>">

<link rel="shortcut icon" href="https://pharmaspecific.com/wp-content/uploads/2015/10/PS_logo_chromo_4coul_300.png"/>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

<!-- jQuery 3 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
<!-- iCheck -->
<script src="<?php echo site_url('assets/admin-lte/plugins/iCheck/icheck.min.js'); ?>"></script>
<!-- bootstrap datepicker -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
<!-- Google Map library -->
<!--script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDq-69rw96aKWAprlPNDjKpdJ-tYEZne4s&libraries=places,geometry"></script-->

  <!-- Dialog library -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRA&libraries=places,geometry&sensor=true" async defer></script>
<!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRAS&libraries=places&sensor=true" async defer></script>-->
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/jquery-ui.js" type="text/javascript"></script>
<link href="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/themes/blitzer/jquery-ui.css"
rel="stylesheet" type="text/css" />

 <!-- bootstrap datepicker -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
<script>


//Redirect to https POUR TEST 
	if (location.protocol != 'https:')
	{
			location.href = 'https:' + window.location.href.substring(window.location.protocol.length);	
	}
</script>

<!-- fiche 109 -->
<script>
function init(){    
    var screenWidth = screen.width;
    var screenHeight = screen.height;
    var dynamicLinkpj = document.getElementById("dynamicLinkpj");
    var url= "<?php echo site_url('showFilePjIm/');?>";
    if (dynamicLinkpj) {
        dynamicLinkpj.href = url+screenWidth+"/"+screenHeight+"/"+"<?php echo $demande->justificatif. "?demand_id=" . $demande->id;?>";
    }
    
    var dynamicLinkpjpdf = document.getElementById("dynamicLinkpjpdf");
    /* fiche 109 */
    var urlpdf= "<?php echo site_url('showFilePjPd/' . $demande->justificatif . "?demand_id=" . $demande->id);?>";
    if (dynamicLinkpjpdf) {
    dynamicLinkpjpdf.href = urlpdf;
    }

    var dynamicLinkrib = document.getElementById("dynamicLinkrib");
    var urlRib= "<?php echo site_url('showFileRibIm/');?>";
    if (dynamicLinkrib) {
        /* fiche 109 */
        dynamicLinkrib.href = urlRib+screenWidth+"/"+screenHeight+"/"+"<?php echo $demande->ribUpload . "?demand_id=" . $demande->id;?>";
    }
    
    var dynamicLinkribpdf = document.getElementById("dynamicLinkribpdf");
    /* fiche 109 */
    var urlribpdf= "<?php echo site_url('showFileRibPd/' . $demande->ribUpload . "?demand_id=" . $demande->id);?>";
    if (dynamicLinkribpdf) {
        dynamicLinkribpdf.href = urlribpdf;
    }
}
window.onload = init;
</script>

<div class="hold-transition login-page home-body" >
<div class="container" >
    <!-- Content Header (Page header) -->
    <div class="patient-box" >
<div class="login-box-body" style="background:#FAFAFA">
    <section class="content-header">
        <h1>
            <?php echo ("checker" === $user_role ? trans('tab_pend_valid_labo')  : trans('tab_pend_valid_labo') ) ; ?>

        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom" style="background:#FAFAFA">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tab_1" data-toggle="tab"><?php echo trans('demand') ; ?> N°<?php echo $demande->id; ?></a></li>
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
                                                echo trans('rejected_demand')  ;
                                                break;
                                        }
                                    ?>
                                </div> 
                            <?php endif; ?>

                            <?php if(!empty($demande->statut)): ?>
                                <div class="form-group">
                                    <label><b><?php echo trans('receipt_date_demand') ; ?>  : </b></label>
									<?php 
										
									echo $demande->dateTreatment;
									 ?>
                                </div> 
                            <?php endif; ?>
                        </br>
						<?php if(!in_array($user_role, ["labo"])){  ?>
                            <fieldset>
                                <div class="col-xs-6">
                           
                                    <legend><h4><a href="#" data-toggle="tab"><U><b><?php echo trans('demandeur') ; ?></b></U></br></a></h4></legend>
                                <div class="form-group">
                                    <label><b><?php echo (trans('name') ); ?> : </b></label>
                                    <!-- fiche 109 -->
                                    <?php
                                        $nomnameDemandeur = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $demande->type_user === "P")
                                            ? pseudonymizeName($demande->nomDemandeur, '')
                                            :  $demande->nomDemandeur;
                                    ?>
                                        <?php echo $nomnameDemandeur; ?>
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
                                    
                                <legend><h4><a href="#" data-toggle="tab"><U><b><?php echo "Patient"; ?></b></U></br></a></h4></legend>
                                    <div class="form-group">
                                        <label><b><?php echo (trans('name') ); ?> : </b></label>
                                        <!-- fiche 109 -->
                                        <?php
                                            $nomDemandeur = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]))
                                                ? pseudonymizeName( $demande->nom , '')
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
                                    </div>
                                </div>
                        </fieldset>
                        </br>
                        <fieldset>  
                            <legend><h4><a href="#" data-toggle="tab"><U><b><?php echo (trans('beneficiaire') ). "/".trans('paiement') ; ?></b></U></br></a></h4></legend>
							
                                <div class="form-group">
                                    <label><b><?php echo trans('type_paiement') ; ?> : </b></label><?php echo $demande->typePaiement; ?>
                                </div> 
                            
                                <div class="form-group">
                                    <label><b><?php echo trans('payment_name') ; ?> : </b></label>
								        <!-- fiche 109 -->
                                        <?php
                                            $fullnamePaiement = (in_array($user_role, ["checkerpseudo"]) && $demande->type_user != "T" && $demande->typePaiement == "PATIENT")
                                                ? pseudonymizePaiementName($demande->nomPaiement)
                                                : $demande->nomPaiement;
                                        ?>
                                    <?php echo $fullnamePaiement; ?>
                                </div> 
                            
                                <div class="form-group">
                                        <label><b><?php echo trans('Email : ') ; ?></b></label>
                                        <!-- fiche 109 -->
                                            <?php
                                                $fullemailPaiement = (in_array($user_role, ["checkerpseudo"]) && $demande->type_user != "T" && $demande->typePaiement == "PATIENT")
                                                    ? pseudonymizeEmail($demande->emailPaiement, $demande->nom, $demande->prenom)
                                                    : $demande->emailPaiement;
                                            ?>
                                    <?php echo $fullemailPaiement; ?>
                                </div> 
                          
                                <div class="form-group">
                                    <label><b><?php echo trans('phone') ; ?> : </b></label>
                                        <!-- fiche 109 -->
                                        <?php
                                            $fulltelephonPaiement = (in_array($user_role, ["checkerpseudo"]) && $demande->type_user != "T" && $demande->typePaiement == "PATIENT")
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

                                        if (in_array($user_role, ["checkerpseudo"]) && $demande->type_user != "T" && $demande->typePaiement == "PATIENT") {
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
                            
                            </fieldset>
						
                            <fieldset>
                                <legend><h4><a href="#" data-toggle="tab"><U><b></b></U></br></a></h4></legend>
                                
                                    <div class="form-group">
                                        <label><b><?php echo trans('rib_status') ; ?>  : </b></label>
                                        <?php 
                                            if ($demande->statusRIB=='first_demand') echo trans('first_demand') ;  
                                            elseif ($demande->statusRIB=='new_rib') echo trans('new_rib') ; 
                                            elseif ($demande->statusRIB=='returning_patient') echo trans('returning_patient') ;
                                            elseif ($demande->statusRIB=='returning_tier') echo trans('returning_tier') ;
                                        ?>
                                    </div>
                                    <div class="form-group">
                                        <label><b><?php echo trans('name_bank') ?> : </b></label>
                                            <!-- fiche 109 -->
                                            <?php
                                                $fullname_bankPaiement = (in_array($user_role, ["checkerpseudo"]) && $demande->type_user != "T" && $demande->typePaiement == "PATIENT")
                                                    ? pseudonymizeBankName($demande->name_bankPaiement)
                                                    : $demande->name_bankPaiement;
                                            ?>
                                            <?php echo $fullname_bankPaiement; ?>
                                    </div>
                                    <div class="form-group">
                                        <label><b>RIB : </b></label>
                                            <!-- fiche 109 -->
                                            <?php
                                                $fullribPaiement = (in_array($user_role, ["checkerpseudo"]) && $demande->type_user != "T" && $demande->typePaiement == "PATIENT" )
                                                    ? pseudonymizeRib($demande->ribPaiement)
                                                    : $demande->ribPaiement;
                                            ?>
                                            <?php echo $fullribPaiement; ?>

                                        <label><b>BIC : </b></label>
                                            <!-- fiche 109 -->
                                            <?php
                                                $fullBicPaiement = (in_array($user_role, ["checkerpseudo"]) && $demande->type_user != "T" && $demande->typePaiement == "PATIENT")
                                                    ? pseudonymizeBic($demande->bicPaiement)
                                                    : $demande->bicPaiement;
                                            ?>
                                            <?php echo $fullBicPaiement; ?>
                                    </div>
                                
                                </br>
                            </fieldset>

                            
                        
						
                        
                        <fieldset>
                            <div class="form-group">
                                <div class="row">
								<div class="col-xs-3" style="width:51%">
                                    <!-- fiche 109 -->
                                        <legend><h4><a href="#" data-toggle="tab"><?php echo trans('uploaded_rib') ; ?></a></h4></legend>
                                        <div style="width:100%">
											<?php 
                                            /* fiche 109 */
												$filename = site_url($this->config->item('folder_name_rib') . $demande->ribUpload);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf")
												{
													?>
														<iframe src="<?php echo site_url('ViewFile/showfilePdf?file='. $demande->ribUpload.'&file2=folder_name_rib'); ?>" width="150" height="150" title="" border-width:2px></iframe><br/>												        
                                                        <a id="dynamicLinkribpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
												<?php
												}
												else
												{
                                                ?> 
                                                <img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage/'. $demande->ribUpload.'/folder_name_rib'); ?>" style="width: 150px; height: 150px;"/><br/>
													<?php if (($demande->ribUpload != "") && (strlen($file_extension) <=4)) { ?>
													    <a id="dynamicLinkrib" href="" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                    <?php }?>
                                                <?php
												} 
											    ?>
												
				                        </div> 
                                    </div>
                                    <div class="col-xs-3" style="width:49%">
                                        <!-- fiche 109 -->
                                        <legend><h4><a href="#" data-toggle="tab"><?php echo trans('proof_sent') ;?></a></h4></legend>	
                                        <div style="width:100%">
                                        	<?php 
												$filename = site_url($this->config->item('folder_name_justificatif') . $demande->justificatif);
                                                $file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf")
												{
													?>
                                                    <iframe src="<?php echo site_url('ViewFile/showfilePdf?file='. $demande->justificatif.'&file2=folder_name_justificatif'); ?>" width="150" height="150" title="" border-width:2px></iframe> <br/>
                                                    <a id="dynamicLinkpjpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
                                                <?php
												}
												else
												{
													?>
                                                        <img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage/'. $demande->justificatif.'/folder_name_justificatif'); ?>" style="width: 150px; height: 150px;" /><br/>
                                                            <?php if (($demande->justificatif != "") && (strlen($file_extension) <=4)) { ?>
                                                        <a id="dynamicLinkpj" href="" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                    <?php }?>
                                                <?php
												} 
											?>
                                        </div>
                                    </div>
									
                                </div>
                            </div>
                            
							<?php }  ?>
                            <fieldset>
                                <legend><h4><a href="#" data-toggle="tab"><U><b></b></U></br></a></h4></legend>
							<div class="form-group">
                                    <label><b><?php echo trans('nature_of_expense') ; ?> : </b></label>
									<select disabled class="form-control" name="nature" <?php echo $disabled; ?>>
                                    <?php foreach($nature as $nd => $value) : ?>
                                    <option <?php if($value["id"] == $demande->idNature) : ?>selected="selected"<?php endif; ?> value="<?php echo $value["id"]; ?>"><?php echo trans($value["code"]) ; ?></option>
                                    <?php endforeach; ?>
									</select>
                        </div>
                        </fieldset>
                        <fieldset>
                        <legend><h4><a href="#" data-toggle="tab"><U><b></b></U></br></a></h4></legend>
						<div class="form-group">
                                    <label><b><?php echo trans('date_visit') ; ?> : </b></label><?php echo $demande->date; ?> 
                        </div>
						<div class="form-group">
                                    <label><b><?php echo trans('total_cost_including_tax') ; ?> : </b></label><?php echo $demande->cout. "€"; ?> 
                        </div>
                        </fieldset>
                            <div class="box-body no-padding">
                       </br>
                        <?php if($detailsAudit != null){ ?>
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
													<td>
                                                        <?php echo $audit->verificatorComment." ".$audit->validatorLaboComment." ".$audit->validatorComment." ".$audit->payerComment; ?></td>
													<td>
                                                        <?php 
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
                               <?php } ?>
							</div></br>
                            <!-- fiche 109 -->
                            <?php if(!in_array($user_role, ["checker", "checkerpseudo"])): ?>
                                <div class="form-group">
                                    <legend><?php echo trans('status_demand') ; ?></legend>
								</div>
                                
                        	<?php endif; ?>
                        </fieldset>
                        
                        <div class="form-group">
                            <a href="<?php echo site_url('dashboard/pending_labo') ?>" class="btn btn-primary"><?php echo ("checker" === $user_role ? trans('back')  : trans('back') ) ; ?></a>
                        </div>
                    </form>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.tab-pane
                <div class="tab-pane" id="tab_2">
                    The European languages are members of the same family. Their separate existence is a myth. For science, music, sport, etc, Europe uses the same vocabulary. The languages only differ in their grammar, their pronunciation and their most common words. Everyone realizes why a new common language would be desirable: one could refuse to pay expensive translators. To achieve this, it would be necessary to have uniform grammar, pronunciation and more common words. If several languages coalesce, the grammar of the resulting language is more simple and regular than that of the individual languages.
                </div-->
                <!-- /.tab-pane --> 
                
                </div>
            <!-- /.tab-content -->
        </div>
        <!-- nav-tabs-custom -->
    </section>
    </div>
</div>
</div>
</div>

<?php $this->load->view('footer'); ?>