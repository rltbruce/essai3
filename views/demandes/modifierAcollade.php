<?php $this->load->view('header'); ?>
<?php $user_role = $user["role"]; 

$disabledAcolladeVerificator = "";
$disabledAcolladeValidator = "";
$disabledAcolladePayeur = "";
if(in_array($user_role, ["checker"]))
{
    $disabledAcolladePayeur = "disabled='disabled'";
    $disabledAcolladeValidator = "disabled='disabled'";
}
if(in_array($user_role, ["validator"]))
{   
    $disabledAcolladeVerificator = "disabled='disabled'";
    $disabledAcolladePayeur = "disabled='disabled'";
} 
if(in_array($user_role, ["administrator"]))
{   
    $disabledAcolladeVerificator = "disabled='disabled'";
    $disabledAcolladeValidator = "disabled='disabled'";
}   
?>
<script>
/*function jb(){
    document.getElementById("nature-1").value = "<?php echo $demande->idNature;?>";
    document.getElementById("nature-1").onchange();
    document.getElementById("distance-1").value = "<?php echo $demande->distance_trajet;?>";
    document.getElementById("distance-shown-1").value = "<?php echo $demande->distance_trajet;?>";
    document.getElementById("distance-without-km-1").value = "<?php echo str_replace("km", "", $demande->distance_trajet);?>";
    document.getElementById("lieu-depart-1").value = "<?php echo $demande->lieu_depart;?>";
    document.getElementById("lieu-arrivee-1").value = "<?php echo $demande->lieu_arrivee;?>";
    document.getElementById("id-cout-1").value = "<?php echo $demande->cout;?>";
   
}*/
//window.onload = jb;
</script>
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
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
	<script src="http://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/jquery-ui.js" type="text/javascript"></script>
	<link href="http://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/themes/blitzer/jquery-ui.css"
    rel="stylesheet" type="text/css" />
   
     <!-- bootstrap datepicker -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
    
<script>
 

	//Redirect to https POUR TEST 
		if (location.protocol != 'https:')
		{
 			location.href = 'https:' + window.location.href.substring(window.location.protocol.length);	
		}
	     
               
        function hide_extensionfr(id_pays_rib){
            $("#"+id_pays_rib).hide();
        }
        
        function show_extensionfr(id_pays_rib){
            $("#"+id_pays_rib).show();
        }

        function labo_action(validation_id,mess_verified,mess_refused)
        {
            alert(document.getElementByName('distance_trajet').value);
        	var mess ="";
        	
                	if (document.getElementById('verified').checked == true){
                	mess = mess_verified;
                	}else{ 
                    	mess = mess_refused;
                	}
                	
        var resu = confirm(mess);
                    return resu;
        }        
          
    </script>   
    

<div class="hold-transition login-page home-body" >

<div class="container" >
        <div class="patient-box" >
        
        <div class="login-box-body" style="background:#FAFAFA">
         <section class="content-header">
       			 <h1>
            			<?php echo trans('verif_demand'); ?>
        		</h1>
    			</section>
                <div class="login-logo" >
                   
                </div>
    <!-- Content Header (Page header) -->
    
    <!-- Main content -->
    <section class="content" >
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom" style="background:#FAFAFA">
        
            <ul class="nav nav-tabs" >
                 <li class="active"><h4><a href="#tab_1" data-toggle="tab"><?php echo trans('demand'); ?> N° <?php echo $demande->id; ?></a><h4></li>
            </ul>
            
            <div class="tab-content" >
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
					
					<?php $msgConfirm_verifier = sprintf(trans('if_verif_request'), $demande->id); ?>
                     <?php $msgConfirm_reject = sprintf(trans('if_reject_request'), $demande->id); ?>
                     <?php if ($this->session->flashdata("doublon_msg") != null){
                                    echo "<span style='color: red;font-size: 18px;'>" . $this->session->flashdata("doublon_msg")['msg'] . "</span>";
                                }?>
                    <form  onSubmit="return labo_action(<?php echo $demande->id; ?>,'<?php echo $msgConfirm_verifier; ?>','<?php echo $msgConfirm_reject; ?>');" action="" method="post" id="frmDemande" enctype="multipart/form-data" >
                    <input type="hidden" name="noCentre" value ="<?php echo $demande->noCentre; ?>">
                    <input  type="hidden"  id="nom" name="nom"  value="<?php echo $demande->nom; ?>">
                    <input  type="hidden"  id="prenom" name="prenom"  value="<?php echo $demande->prenom; ?>">
                     <input type="hidden" name="noPatient" value ="<?php echo $demande->noPatient; ?>">
                     <input type="hidden" name="codeEtude" value ="<?php echo $demande->codeEtude; ?>">
                     <input type="hidden" name="idEtude" value ="<?php echo $demande->idEtude; ?>">
                         
                            <!-- ajout code Etude, num patient, num centre, initiales patient pour ?tre modifiable by Lalaina 24092021-->
                            <div class="col-xs-6">
                                <div class="form-group">
                                <label><?php echo trans('study');?></label>
                                <select class="form-control" name="code">
                                    <?php foreach($etude  as $key => $value) : ?>
                                    <option <?php if($value["id"] == $demande->idEtude) : ?>selected="selected"<?php endif; ?> value="<?php echo $value["id"]; ?>"><?php echo $value["code"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                               
                                </div> 
                            <div class="form-group">
                                <label><b><?php echo trans('num_center'); ?>  : </b></label>
                                <input type="text"  required
                                name="no_centre" value="<?php echo $demande->noCentre; ?>" class="form-control" disabled="disabled"/>
                            </div>
                            </div> 
                            <div class="col-xs-6">
                        <div class="form-group">
                            <label><b><?php echo trans('num_patient'); ?></b></label>
                            <input type="text"  required
                            name="no_patient" value="<?php echo $demande->noPatient; ?>" class="form-control" disabled="disabled"/>
                        </div>
                        <div class="form-group">
                            <label><b><?php echo trans('initials'); ?></b></label>
                            <input disabled type="text"  
                            name="initiale_patient" value="<?php echo $demande->initialesPatient; ?>" class="form-control" disabled="disabled"/>
                         </div>
                        </div>
                        </br>
                        <legend><h4><a href="#" data-toggle="tab"><?php echo trans('demandeur'); ?></a></h4></legend>
						<div class="col-xs-6">
						<U><b><?php echo trans('demandeur'); ?></b></U></br>
						
						<div class="form-group">
                            <label><b><?php echo trans('name'); ?></b></label>
                            <input type="text" required onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)" 
                            name="nomDemandeur" value="<?php echo  $demande->nomDemandeur;?>" class="form-control" disabled="disabled"/>
                        </div>
                        
			<div class="form-group">
                            <label><b><?php echo trans('firstname'); ?></b></label>
                            <input type="text" required onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
                            name="prenomDEmandeur" value="<?php echo $demande->prenomDemandeur; ?>" class="form-control"  disabled="disabled"/>
                        </div></div>
                        
                        <div class="col-xs-6">
                        <U><b><?php echo trans('patient'); ?></b></U></br>
                        
                        
                        <div class="form-group">
                            <label><b><?php echo trans('name'); ?></b></label>
                            <input type="text" required onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)" 
                            name="nom_patient" value="<?php echo $demande->nom; ?>" class="form-control" disabled="disabled"/>
                            
                        </div>
                        
			<div class="form-group">
                            <label><b><?php echo trans('firstname'); ?></b></label>
                            <input type="text" required onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
                            name="prenom_patient" value="<?php echo $demande->prenom; ?>" class="form-control" disabled="disabled"/>
                            
                        </div></div></br>
				<div class="form-group">
				</br>
				</div>	
				
				<legend><h4><a href="#" data-toggle="tab"><?php echo utf8_encode(trans('beneficiaire')). "/".trans('paiement'); ?></a></h4></legend>	
			<!--div class="form-group" style="width:49%">
                            <label><b><?php echo trans('type_paiement'); ?></b></label>
                            <select class="form-control" name="typePaiement" required <?php echo $disabled; ?>>
                                    <option value="PATIENT" <?php if($demande->typePaiement == "PATIENT"){ echo "selected"; } ?>>Patient</option>
                                    <option value="TIER" <?php if($demande->typePaiement == "TIER"){ echo "selected"; } ?>><?php echo trans('tiers'); ?></option>
                            </select>
                        </div-->
						
			<div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_name'); ?></b></label>
                            <input type="text" required onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
                            name="nomPaiement" value="<?php echo $demande->nomPaiement; ?>" class="form-control" disabled="disabled"/>
                        </div>
									
			<!--div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_email'); ?></b></label>
                            <input type="email" required name="emailPaiement" id="email-patient" value="<?php echo $demande->emailPaiement; ?>" class="form-control" onchange="javascript:validate_email('email-patient', 'error-email-patient')" <?php echo $disabled; ?>/>
                            <div id="error-email-patient" class="email-error"></div></div>
                        
            <div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_phone'); ?></b></label>
                            <input type="text" required class="form-control" <?php echo $disabled; ?> id="telephone-patient"  maxlength="10" name="telephonePaiement" placeholder="" value="<?php echo $demande->telephonePaiement; ?>"
                                    onkeypress="return (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validate_telephone('telephone-patient', 'error-telephone-patient')">
                                    <div id="error-telephone-patient" class="telephone-error"></div>
                        </div>
						
			<div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_address'); ?></b></label>
                            <input type="text" required onclick="javascript:get_lat_and_long('adressePaiement', '');"
                            name="adressePaiement" id="adressePaiement" value="<?php echo $demande->adressePaiement;?>"
                                                 class="form-control" <?php echo $disabled; ?>/>
                        </div--></br>		
			<fieldset>
			<legend><h4><a href="#" data-toggle="tab"><?php echo trans('Amount_fees_reimburse');?></a></h4></legend>	
			 
                            <div class="form-group">
                               
                                <div id="depensesRow">
                                            <?php
                                            for($cnt = 1; $cnt < 2; $cnt++) : ?>
                                                <div class="row rowDep" >
                                                    <div class="col-xs-3">
                                                        <label><?php echo trans('nature_of_expense');?> <span style="color:red;">*</span></label>
                                                        <select class="form-control" id="nature-<?php echo $cnt; ?>" name="nature" onchange="javascript:showVehicleDistance('<?php echo $cnt; ?>');" required>
                                                                <option value=""  ><?php  echo trans('please_make_choice');?></option>
                                                                <?php foreach($nature  as $key => $value) : ?>
                                                                 <option <?php if($value["id"] == $demande->idNature) : ?>selected="selected"<?php endif; ?> value="<?php echo $value["id"]; ?>"><?php echo trans($value["code"]); ?></option>
                                    <?php endforeach; ?>
                                                        </select>

														<br>
                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-vehicule-<?php echo $cnt; ?>">
                                                            <!--label for="list-chevaux-<?php echo $cnt; ?>"><?php  echo trans('choose_the_number_of_horses');?></label>

                                                            <select class="form-control" name="nb_cv" id="list-chevaux-<?php echo $cnt; ?>" onchange="javascript:change_voiture_cv('distance-without-km-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>')">
                                                                  
                                   
                                                                    <option <?php if("1 ou 2 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="1 ou 2 CV">1 ou 2 CV</option>
                                                                    <option <?php if("3 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="3 CV">3 CV</option>
                                                                    <option <?php if("4 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="4 CV">4 CV</option>
                                                                    <option <?php if("5 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="5 CV">5 CV</option>
                                                                    <option <?php if("6 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="6 CV">6 CV</option>
                                                                    <option <?php if("7 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="7 CV">7 CV</option>
                                                                    <option <?php if("8 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="8 CV">8 CV</option>
                                                                    <option <?php if("9 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="9 CV">9 CV</option>
                                                                    <option <?php if("10 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="10 CV">10 CV</option>
                                                                    <option <?php if("11 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="11 CV">11 CV</option>
                                                                    <option <?php if("12 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="12 CV">12 CV</option>>
                                                                   <option <?php if("13 CV et +" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="13 CV et +">13 CV et +</option>
                                                                    
                                                            </select-->
                                                        </div>
                                                         <div class="input-group" style="width:100%"> 
                                                         
                                                            <input type="checkbox" class="checkboxes"   name="accompagnateur" /><b><?php  echo "  ". trans('accompagnateur');?></b> 
        												</div>

                                                       <!--    <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>">
                                                            <label for="carte-grise" id="label-carte-grise"><?php  echo trans('gray_card');?> <span style="color:red;">*</span></label>
                                                            <input class="carte-grise" id="carte-grise-<?php echo $cnt; ?>" type="file" name="carte_grise"  onclick="javascript:reinitialise_file2(<?php echo $cnt; ?>)" >  
        													<label id="label-upload-carte_grise-<?php echo $cnt; ?>"><span style="color:red;"></span> </label>
        													<i class="fa  text-danger cursor-pointer"  aria-hidden="true" style="float: right;margin-top: -18px;"></i>
                                      						<span class="help-block" style="color:red">*<?php echo utf8_encode(trans('justificatif_carte_grise')); ?>
                                                                    </span>
                                                        </div>-->
                                                    </div>
                                                 <div class="col-xs-3">
                                                        <label><?php echo trans('date_visit');?> <span style="color:red;">*</span></label>
                                                        <div class="input-group date" style="width:50%">
                                                                <div class="input-group-addon">
                                                                        <i class="fa fa-calendar"></i>
                                                                </div>

                                                                <input type="text" value="<?php echo $demande->date; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" id="" name="date" autocomplete="on" required >
                                                        </div>
                                                       
                                                        <br>
                                                        <!--div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-depart-<?php echo $cnt; ?>">
                                                                <label for="lieu-depart-<?php echo $cnt; ?>"><?php  echo trans('lieu_depart');?> <span style="color:red;">*</span></label>
                                                                <input type="text" class="form-control input-depart" id="lieu-depart-<?php echo $cnt; ?>" name="lieu_depart" value = "<?php echo $demande->lieu_depart;?>"
                                                                   onclick="javascript:get_lat_lng('lieu-depart-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>');"
                                                                   onchange="javascript:recalculer('<?php echo $cnt; ?>');">
                                                                <input id="departLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                <input id="departLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                        </div-->
                                                    </div>
                                                    <div class="col-xs-3">
                                                    
                                                    	<label><?php echo trans('num_fact');?> </label>
                                                        <div class="input-group" style="width:100%">
                                                               
                                                                <input type="text" class="form-control" id="" name="numero_cheque" value="<?php echo $demande->numero_cheque; ?>">
                                                        </div>
                                                        
                                                        <br>
                                                        <!--div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-arrivee-<?php echo $cnt; ?>">
                                                                    <label for="lieu-arrivee-<?php echo $cnt; ?>"><?php  echo trans('lieu_arrivee');?> <span style="color:red;">*</span></label>
                                                                    <input type="text" class="form-control input-arrivee" id="lieu-arrivee-<?php echo $cnt; ?>" name="lieu_arrivee" value = "<?php echo $demande->lieu_arrivee;?>"
                                                                            onclick="javascript:get_lat_lng('lieu-arrivee-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>');"
                                                                           
                                                                   onchange="javascript:recalculer('<?php echo $cnt; ?>');">
                                                                    <input id="arriveeLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                    <input id="arriveeLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                            </div-->
                                                             <br>
                                                         
                                                            </div>
                                                    <div class="col-xs-3">
                                                            <label><?php echo trans('total_cost_including_tax');?> <span style="color:red;" id='custom_span_ttc<?php echo $cnt; ?>'>*</span></label>
                                                            <div class="input-group" style="width:75%">
                                                                    <span class="input-group-addon" ><?php echo  $InfoDevise->symbole;?></span>
                                                                    <input type="number" step=".01" value="<?php echo $demande->cout; ?>" default="0" class="form-control demande-cout" name="cout" autocomplete="off" id="id-cout-<?php echo $cnt; ?>" required onchange="javascript:recalculer(<?php echo $cnt;?>);">
                                                            		<input type="hidden" id="id-coutAncien-<?php echo $cnt; ?>">
                                                            		
                                                            </div>
                                                            <br>
                                                             <!--div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-<?php echo $cnt; ?>" style="width:75%">
                                                                <label for="distance-<?php echo $cnt; ?>"><?php  echo trans('distance_trajet');?></label>
                                                                <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="distance_trajet" placeholder="km"  value = "<?php echo $demande->distance_trajet;?>" />
                                                                <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="<?php echo str_replace("km", "", $demande->distance_trajet);?>" />
                                                                <input type="text" class="form-control" id="distance-shown-<?php echo $cnt; ?>" name="distance_trajet" value = "<?php echo $demande->distance_trajet;?>"  onchange="javascript:recalculer(<?php echo $cnt;?>);" />
                                                        	</div-->
                                                        	
                                                    </div>
														
                                                </div>
                                                
                        <input style="visibility:hidden;" id="calculate-<?php echo $cnt; ?>" type="button" value="Calculer" onclick="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>');" />
                                    <?php 
                                    endfor; ?>
                                </div>
                                                 
                 
                                 
                               
                        </fieldset>
                        <fieldset>
                         <legend><h4><a href="#" data-toggle="tab"><?php echo trans("num_rib").'('.trans('rib_status').')';?></a></h4></legend>	
                        	
                            <div class="form-group" style="width:50%">
                            	<?php $statutRib = trans($this->rib_status["first_demand"]);
                                     if (!empty($demande->statusRIB)){
                                        $statutRib =trans($this->rib_status[$demande->statusRIB]);
                                 }
                                 ?>
                                 <?php 
                            $symbole_rib="FR";
                            if ($this->session->userdata('site_lang') == "espagnol"){
                                $symbole_rib="ES";
                            }?>
                                 <label><b><?php echo trans('num_rib').' ('. $statutRib.')'?></b></label>
                            
                                           	 	<div class="input-group col-xs-12" style="width:95%">                   
                                
                                            	<span class="input-group-addon" id=""><?php echo $symbole_rib?></span>
                                            	
                                           	 	<input  type="text" class="form-control input-paiement-patient" id="input-rib-paiement-patient" name="ribPaiement" maxlength="25" placeholder="" value="<?php echo substr($demande->ribPaiement,2); ?>" 
												onkeypress="return (event.charCode > 64 && event.charCode < 91)
												|| (event.charCode > 96 && event.charCode < 123)
												|| (event.charCode > 47 && event.charCode < 58)"  onchange="javascript:validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient')">
                                       			    
                                     </div>
                                        	<div id="error-rib-patient" class="rib-error"></div>   	    
                                        	
                            </div>
									
							</fieldset>	
						</br>
                        <fieldset>
                            <div class="form-group">
                                <div class="row">
                                <div class="col-xs-3" style="width:51%">
                                        
                                        <legend><h4><a href="#" data-toggle="tab"><?php echo trans('uploaded_rib');?></a></h4></legend>	
                                        <div style="width:100%">
											<?php 
												$filename = site_url($this->config->item('folder_name_rib') . $demande->ribUpload);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf")
												{
													?>
														<iframe src="<?php echo site_url($this->config->item('folder_name_rib') . $demande->ribUpload); ?>" width="150" height="150" align="middle" border-width:2px></iframe> <br/>
												        <p><a href="<?php echo site_url($this->config->item('folder_name_rib') . $demande->ribUpload); ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
													<?php
												}
												else
												{
													?>
														<!--<img class="fit-image" id="zoom" alt="" src="<?php echo site_url($this->config->item('folder_name_rib') . $demande->ribUpload); ?>" />-->
														<img class="fit-image" alt="" src="<?php echo site_url($this->config->item('folder_name_rib') . $demande->ribUpload); ?>" />
													     <?php if (($demande->ribUpload != "") && (strlen($file_extension) <=4)) { ?>
													    <a href="<?php echo site_url($this->config->item('folder_name_rib') . $demande->ribUpload); ?>" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                    <?php }?>
                                                    <?php
												} 
											?>
												
				                        </div> 
										<div class="form-group">
										
                                        <input type="file" name="ribToDropboxPatient" id="rib-to-dropbox-patient" style="display:none" disabled="disabled" onchange="getFileInfo(0,'selectedfileRib','rib-to-dropbox-patient'); " />
										
										
										</div>
                                    </div>
                                    <div class="col-xs-3" style="width:49%">
                                       
                                       <legend><h4><a href="#" data-toggle="tab"><?php echo trans('proof_sent');?></a></h4></legend>	
                                        <div style="width:100%">
                                            <?php 
                                                $filename = site_url($this->config->item('folder_name_justificatif') . $demande->justificatif);
                                                $file = explode(".", $filename);
                                                $file_extension = end($file);
                                                
                                                if($file_extension=="pdf")
                                                {
                                                    ?>
                                                        <iframe src="<?php echo site_url($this->config->item('folder_name_justificatif') . $demande->justificatif); ?>" width="150" height="150" align="middle" border-width:2px></iframe> <br/> 
                                                       
                                                       
                                                        <p><a href="<?php echo site_url($this->config->item('folder_name_justificatif') . $demande->justificatif); ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
                                                        
                                                        
                                                    <?php
                                                }
                                                else
                                                {
                                                    ?>
                                                        <!--<img class="fit-image" id="zoom" alt="" src="<?php echo site_url($this->config->item('folder_name_justificatif') . $demande->justificatif); ?>" />-->
                                                        <img class="fit-image" alt="" src="<?php echo site_url($this->config->item('folder_name_justificatif') . $demande->justificatif); ?>" />
                                                        <?php if (($demande->justificatif != "") && (strlen($file_extension) <=4)) { ?>
                                                        <a href="<?php echo site_url($this->config->item('folder_name_justificatif') . $demande->justificatif); ?>" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                        <?php }?>
                                                    <?php
                                                } 
                                            ?>
                                            <div class="form-group">
                                                                    <!--<label for="justificatif-<?php //echo $cnt; ?>" id="label-justificatif-<?php //echo $cnt; ?>">Justificatif</label>-->
                                                                    
                                                                    <!--<input class="justificatif" id="justificatif-<?php //echo $cnt; ?>" type="file" name="depenses_justificatif_<?php //echo $cnt; ?>" required>-->
                                                                    <input class="justificatif" id="justificatif" type="file" name="depenses_justificatif" style="display:none" disabled="disabled" onchange="getFileInfo(0,'selectedfiles','justificatif'); " />
                                                                    
																	
																	
                                            </div>
				                        </div> 
                                    </div>
									
                                </div>
                            </div>
							<?php if(!empty($demandeinfo['description'])): ?>
							<div class="box-body no-padding">
                                </br>
							
							    <legend><h4><a href="#" data-toggle="tab"><?php echo trans('story_change');?></a></h4></legend>
                                
                                
							</div>
							<?php endif;?></br>
                        	<div class="col-xs-3" style="width:100%">
                                <div class="form-group">
                            	
                            	    <legend><h4><a href="#" data-toggle="tab"><?php echo trans('commentary_for_labo');?></a></h4></legend>
                            	
                        	    </div>                        	
                        	
                                <div class="form-group">
                                    <div class="input-group">
                                        <label><?php echo trans('commentary'); ?> <span id="comment-forLabo-requirement"></span></label>
                                    </div>
                                    
                                    <div class="input-group">
                                        <textarea name="forLaboComment" class="comment" value="<?php echo $demande->validatorLaboComment;?>"><?php echo $demande->validatorLaboComment;?></textarea>
                                    </div>
                                </div>         
                              
                        	</div>
                        </fieldset>
                        <fieldset>
                            
							 <div class="col-xs-3" style="width:100%">
                                <div class="form-group">
                            	
                            	    <legend><h4><a href="#" data-toggle="tab"><?php echo trans('verificateur_accolade');?></a></h4></legend>
                            	
                        	    </div>
                        	
                        	
                                <div class="form-group col-xs-3" style="width:49%;">
                                        <div class="input-group">
                                            <label><?php echo trans('commentary'); ?> <span id="comment-verificator-requirement"></span></label>
                                        </div>
                                    
                                        <div class="input-group">
                                        <!-- ajout id="verificatorComment" 28/07/2021 -->
                                            <textarea name="commentaire_verificateur_accolade" id="commentaire_verificateur_accolade" class="comment" <?php echo $disabledAcolladeVerificator; ?> value="<?php echo $demande->commentaire_verificateur_accolade;?>"><?php echo $demande->commentaire_verificateur_accolade;?></textarea>
                                        </div>
                                </div> 
                                <div class="col-xs-3" style="width:49%;">
                                    <label><?php echo trans('date_verif');?> <span style="color:red;">*</span></label>
                                    <div class="input-group date" style="width:50%">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>

                                        <input type="text" value="<?php echo $demande->date_verification_accolade; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" id="date_verification_accolade" name="date_verification_accolade" autocomplete="on" <?php echo $disabledAcolladeVerificator; ?>>
                                    </div> 
                                </div>       
                              
                        	</div>
                        </fieldset>
                        <fieldset>
                            
							 <div class="col-xs-3" style="width:100%">
                                <div class="form-group">
                            	
                            	    <legend><h4><a href="#" data-toggle="tab"><?php echo trans('validateur_accolade');?></a></h4></legend>
                            	
                        	    </div>
                        	
                        	
                                <div class="form-group col-xs-3" style="width:49%;">
                                        <div class="input-group">
                                            <label><?php echo trans('commentary'); ?> <span id="comment-validator-requirement"></span></label>
                                        </div>
                                    
                                        <div class="input-group">
                                        <!-- ajout id="verificatorComment" 28/07/2021 -->
                                            <textarea name="commentaire_validateur_accolade" id="commentaire_validateur_accolade" class="comment" <?php echo $disabledAcolladeValidator; ?>><?php echo $demande->commentaire_validateur_accolade;?></textarea>
                                        </div>
                                </div> 
                                <div class="col-xs-3" style="width:49%;">
                                    <label><?php echo trans('date_valid');?> <span style="color:red;">*</span></label>
                                    <div class="input-group date" style="width:50%">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>

                                        <input type="text" value="<?php echo $demande->date_validation_accolade; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" id="date_validation_accolade" name="date_validation_accolade" autocomplete="on" <?php echo $disabledAcolladeValidator; ?>>
                                    </div> 
                                </div>       
                              
                        	</div>
                        </fieldset>
                        <fieldset>
                            
							 <div class="col-xs-3" style="width:100%">
                                <div class="form-group">
                            	
                            	    <legend><h4><a href="#" data-toggle="tab"><?php echo trans('payeur_accolade');?></a></h4></legend>
                            	
                        	    </div>
                        	
                        	
                                <div class="form-group col-xs-3" style="width:49%;">
                                        <div class="input-group">
                                            <label><?php echo trans('commentary'); ?> <span id="comment-payeur-requirement"></span></label>
                                        </div>
                                    
                                        <div class="input-group">
                                        <!-- ajout id="verificatorComment" 28/07/2021 -->
                                            <textarea name="commentaire_payeur_accolade" id="commentaire_payeur_accolade" class="comment" <?php echo $disabledAcolladePayeur; ?>><?php echo $demande->commentaire_payeur_accolade;?></textarea>
                                        </div>
                                </div> 
                                <div class="col-xs-3" style="width:49%;">
                                    <label><?php echo trans('date_paie');?> <span style="color:red;">*</span></label>
                                    <div class="input-group date" style="width:50%">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>

                                        <input type="text" value="<?php echo $demande->date_paiement_accolade; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" id="date_paiement_accolade" name="date_paiement_accolade" autocomplete="on" <?php echo $disabledAcolladePayeur; ?>>
                                    </div> 
                                </div>       
                              
                        	</div>
                        </fieldset>
                        
                        <div class="form-group">
							<a href="<?php echo site_url('dashboard/acollade')?>" class="btn btn-primary"><?php echo trans('cancel'); ?></a>
                                <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('send');?>" />
                           
						</div>
                       
                    </form>
					 <a class="btn btn-primary" href="javascript:history.go(-1)"><?php echo trans('back'); ?></a>                     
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
    </div>
</div>
</div>
</div>
<!-- commentaire obligatoire ssi refuser by Lalaina 28/07/2021 -->
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script>

$(document).ready(function() {
    
    var user="<?php if (in_array($user_role, ["administrator"])) {
                    echo "administrator";
                }elseif(in_array($user_role, ["checker"])){
                    echo "checker";
                }else{
                    echo "validator";
                } ?>";
     if(user=="administrator"){         
		$('#date_verification_accolade').attr('required',false);
		$('#date_validation_accolade').attr('required',false);
		$('#date_paiement_accolade').attr('required',true);
    }
    if(user=="checker"){         
		$('#date_verification_accolade').attr('required', true);
		$('#date_validation_accolade').attr('required',false);
		$('#date_paiement_accolade').attr('required',false);
    }
    if(user=="validator"){         
		$('#date_verification_accolade').attr('required',false);
		$('#date_validation_accolade').attr('required',true);
		$('#date_paiement_accolade').attr('required',false);
    }
});
	$("#verified").click(function() {
            $("#verificatorComment").prop("required", false);
           });
        $("#refused").click(function() {
            $("#verificatorComment").prop("required", true);
			});
    </script>


<?php $this->load->view('footer'); ?>
     
   