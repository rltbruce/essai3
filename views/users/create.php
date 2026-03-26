<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo trans('title_site')  ?></title>

    <style>
        @font-face {
            font-family: Calibri;
        }
    </style>
  <script>
//POUR TEST
    if (location.protocol != 'https:') {
            location.href = 'https:' + window.location.href.substring(window.location.protocol.length);
        }
        
     
    </script>
<!-- Dialog library -->
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA0FJPds3OJH-NMbH2MYuM5I6Tzt88bjz0&libraries=places,geometry&sensor=true" async defer></script>
   
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet"
          href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>">
    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="<?php echo site_url('assets/admin-lte/bower_components/font-awesome/css/font-awesome.min.css'); ?>">
    <!-- Ionicons -->
    <link rel="stylesheet"
          href="<?php echo site_url('assets/admin-lte/bower_components/Ionicons/css/ionicons.min.css'); ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/dist/css/AdminLTE.min.css'); ?>">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/plugins/iCheck/square/blue.css'); ?>">
    <!-- PS -->
    <link rel="stylesheet" href="<?php echo site_url('assets/css/style.css'); ?>">

    <link rel="shortcut icon"
          href="https://pharmaspecific.com/wp-content/uploads/2015/10/PS_logo_chromo_4coul_300.png"/>
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <style>
        .custom_class_ahref {
            color: #ffffff !important;
            font-size: 21px;
            font-weight: bold;
        }

        .custom_class_ahref:hover {
            color: #000000 !important;
            font-size: 21px;
            font-weight: bold;
        }
    </style>
</head>

<body class="hold-transition login-page home-body" >
<header class="main-header" style="background-color:#6E0095!important;">
    <nav class="navbar navbar-static-top">
        <div class="container" >
            <div class="navbar-header">
                <a href="<?php echo site_url("/"); ?>" class="navbar-brand"><img
                            src="<?php echo base_url('assets/images/PS_logo_4coul-WH.png'); ?>"></a>
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                        data-target="#navbar-collapse">
                    <i class="fa fa-bars"></i>
                </button>
            </div>
            <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
            </div>
            <div class="navbar-custom-menu" style="margin-right: 10%!important;">
                <ul class="nav navbar-nav">
                    <!-- User Account Menu -->
                    <!--li class="dropdown user user-menu">
                                <a href="<?php echo site_url("users/login"); ?>" class="dropdown-toggle custom_class_ahref">
                                    <span class="hidden-xs">Connexion</span>
                                </a>
                            </li-->
                    <li>
                        <a href="#" class="custom_class_ahref">
                            <?php echo trans('title_registration') ; ?>
                        </a>
                    </li>
                    <?php $langue = $this->session->userdata('site_lang'); ?>
                    <?php 
                    //$langue = "" !== $langue ? ("french" === $langue ? 'Français' : 'English') : 'Multilanguage' 
                    switch ($langue) {
                        case 'french':
                            $langue = 'french';
                            break;
                        case 'english':
                            $langue = 'english';
                            break;
                        case 'espagnol':
                            $langue = 'spain';
                            break;
                        case 'neerlandais':
                            $langue = 'neerlandais';
                            break;
                        case 'allemand':
                            $langue = 'allemand';
                            break;
                        case 'portugais':
                            $langue = 'portugais';
                            break;
                        case 'italien':
                            $langue = 'italien';
                            break;
                        case 'polonais':
                            $langue = 'polonais';
                            break;
                        case 'hongrois':
                            $langue = 'hongrois';
                            break;
                        case 'roumain':
                            $langue = 'roumain';
                            break;
                        case 'tcheque':
                            $langue = 'tcheque';
                            break;
                        case 'grec':
                            $langue = 'grec';
                            break;
                    }
                    ?>

                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><?php echo trans($langue); ?><span class="caret"></span></a>
                    <ul class="dropdown-menu" role="menu">
                                <li class="selected"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr');?>"><?php echo 'Français'; ?></a></li>
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=en');?>"><?php echo 'English'; ?></a></li>
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp');?>"><?php echo 'Español'; ?></a></li>
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=nl');?>"><?php echo 'Nederlands'; ?></a></li>  
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=al');?>"><?php echo 'Deutsch'; ?></a></li> 
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=po');?>"><?php echo 'Português'; ?></a></li>
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=it');?>"><?php echo 'Italiano'; ?></a></li>
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=pl');?>"><?php echo 'Polski'; ?></a></li>
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=ho');?>"><?php echo 'Magyar'; ?></a></li>
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=ro');?>"><?php echo 'Română'; ?></a></li>
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=tc');?>"><?php echo 'Čeština'; ?></a></li> 
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=gr');?>"><?php echo 'Ελληνικά'; ?></a></li>                     
			                </ul>
                        </li>

                </ul>
            </div>
            <!-- /.navbar-custom-menu -->
        </div>
        <!-- /.container-fluid -->
    </nav>
</header>
<div class="container">
    <div style="width: 620px;margin: 7% auto;margin-top:40px;">

        <!-- /.login-logo -->
        <div class="login-box-body">
            <div class="login-logo">
                <img src="<?php echo site_url('assets/images/ps-logo-hdok.png'); ?>">
            </div>

            <div class="row">
                <div class="col-md-12">
                <?php if ($this->session->flashdata("status_msg") != null){
                    echo "<span style='color: green;font-size: 15px;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>";
                }?>
                <?php if ($this->session->flashdata("status_msg_error") != null){
                    echo "<span style='color: red;font-size: 15px;'>" . $this->session->flashdata("status_msg_error")["msg"] . "</span>";
                }?>
                
                    
                </div>
            </div>


            <ul class="nav nav-tabs">
            <?php if ($laboinfo['activePatient'] == "1") :?>
                <li class ="active">
            <?php else: ?>
            	<li>
            <?php endif;?> 
            <a data-toggle="tab" href="#home"><?php echo trans('tab_patient_title')  ?></a></li>
            <?php if ($laboinfo['activeArc'] == "1") :?>
                <li class ="active">
            <?php else : ?>
            	<li>
            <?php endif;?> 
                <a data-toggle="tab" href="#menu1" id="click_arcs"><?php echo trans('tab_arcs_title')  ?></a></li>
                <?php if ($laboinfo['activePharma'] == "1") :?>
                <li class ="active">
            <?php else : ?>
            	<li>
            <?php endif;?> 
                <?php if($this->session->userdata('userRole') == "administrator"){?>
                <a data-toggle="tab" href="#pharma"><?php echo 'Pharmaspecific'  ?></a></li>
                <?php }?>
            </ul>

            <div class="tab-content">
            <?php if ($laboinfo['activePatient'] == "1") :?>
                <div id="home" class="tab-pane fade in active">
            <?php else: ?>
            	<div id="home" class="tab-pane fade">
            <?php endif;?> 
                
                    <h3><?php //echo trans('tab_arcs_title') ?></h3>

                    <form onSubmit="javascript:return confirmation();" action="" method="post" id="formPatient" enctype="multipart/form-data" novalidate>
                        
                        <input type="hidden" id="paysEtude" name="paysEtude" value="">
                         <input type="hidden" id="id_devise" name="id_devise" value="">
                         <input type="hidden" id="id_etude" name="id_etude" value="">
                         <input type="hidden" id="coutFixeKmVP" name="coutFixeKmVP" value="">
                         <input type="hidden" id="symboleRibCurrent" name="symboleRibCurrent" value="">
                         <input type="hidden" id="nombreRibCurrent" name="nombreRibCurrent" value="">
                         <input type="hidden" id="nombreBicCurrent" name="nombreBicCurrent" value="">
                         <input type="hidden" id="nombrePhoneCurrent" name="nombrePhoneCurrent" value="">
                        <input type="hidden" name="patients" value="patients"/>
                         <div class="form-group">
                            <label ><?php echo trans('type_user')  ?><span style="color:red;">*</span></label> <br>
                            <?php if($this->session->userdata('userRole') == ""){?>
                                <input type="radio" name="type_user" id="type_user_patient" onChange="javascript:showTypeUser();" placeholder="" required
                                   value="P"/> <?php echo trans('txt_patient') ; ?>
                            <?php }else{?>
                            <?php if($this->session->userdata('userRole') == "administrator"){?>
                                <input type="radio" name="type_user" id="type_user_patient" onChange="javascript:showTypeUser();" placeholder="" required
                                   value="P"/> <?php echo trans('txt_patient') ; ?>
                            <?php }}?>
                            <input type="radio" name="type_user" id="type_user_prestatire" onChange="javascript:showTypeUser();" placeholder="" required
                                   value="T"/> <?php echo trans('Prestataire')  ?>
                            <input type="radio" name="type_user" id="type_user_centreI" onChange="javascript:showTypeUser();"placeholder="" required
                                   value="C"/> <?php echo trans('Centre_investigation')  ?>                        
                         <div id="error-type-user" class="type-user-error" style="color:red;"></div>
                        </div>
                        <div class="form-group">
                            <label><?php echo trans('sexe')  ?><span style="color:red;">*</span></label> <br>
                            <input type="radio" id="sexe_patient_m" name="sexe_patient" onChange="javascript:validate_sexe();" placeholder="" required
                                   value="M"/> <?php echo trans('registration_man')  ?>
                            <input type="radio" id="sexe_patient_f" name="sexe_patient" onChange="javascript:validate_sexe();" placeholder="" required
                                   value="F"/> <?php echo trans('registration_wife')  ?>
                            <div id="error-sexe" class="sexe-error" style="color:red;"></div>
                        </div>
                        <div>
                         <label><?php echo trans('registration_study_code')  ?><span style="color:red;">*</span></label> <br>
			<span style="font-size:10px;"><i><?php echo trans('note_study_code')  ?></i></span> <br>
                                                
			<input type="text" class="form-control" id="codeEtude" name="codeEtude" placeholder="<?php echo trans('registration_study_code') ; ?>"  value="" required onchange="javascript: changeEtude();validate_standart('error-etude-patient','codeEtude');"
						onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) ||(event.charCode > 96 && event.charCode < 123)|| (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)">
						<div id="error-etude-patient" class="etude-error" style="color:red;"></div>
                        
                        </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_name')  ?><span style="color:red;">*</span></label>
                            <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45)|| (event.charCode == 46)|| (event.charCode > 107)" class="form-control" id="nom_patient" name="nom_patient" placeholder="" required onchange="javascript: validate_standart('error-name','nom_patient')"/>
                            <div id="error-name" class="name-error" style="color:red;"></div>
                        </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_firstname')  ?><span style="color:red;">*</span></label>
                            <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45)|| (event.charCode == 46)|| (event.charCode > 107)" class="form-control" id="prenom_patient" name="prenom_patient" placeholder="" required onchange="javascript: validate_standart('error-firstname','prenom_patient')">
                            <div id="error-firstname" class="firstname-error" style="color:red;"></div>
                        </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_mail')  ?><span style="color:red;">*</span></label>
                            <input type="email" class="form-control" name="adresse_mail" id="email-patient" placeholder="" required
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;" onchange="javascript:validate_email('email-patient', 'error-email-patient')">
                        <div id="error-email-patient" class="email-error" style="color:red;"></div>
                        </div>
                         
                        <!-- fiche 145 -->
                        <!-- <div class="form-group">
                         <label>< ?php  echo trans('phone') ;?> <span style="color:red;">*</span></label>
                              <input type="text" class="form-control input-paiement-patient telephone" id="telephone-patient"  maxlength="10" name="telephone" placeholder="" value="" required
							   onkeypress="return (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validate_telephone('telephone-patient', 'error-telephone-patient')">
                               <div id="error-telephone-patient" class="telephone-error" style="color:red;"></div>
                             </div>
                             <br> -->
                             <div class="form-group ">
                              	<label><?php  echo trans('paysPaiement') ;?> <span style="color:red;">*</span></label>
                                  <input type="text" class="form-control input-paiement-patient" id="pays" name="pays" placeholder="<?php echo trans('paysPaiement') ; ?>" onkeyup="javascript:insertAdresse()" required onchange="javascript: validate_standart('error-pays','pays')">                               	
                                  <div id="error-pays" class="pays-error" style="color:red;"></div>  
                                </div>
                             <br>
                             <div class="form-group ">
                              	<label><?php  echo trans('villePaiement') ;?> <span style="color:red;">*</span></label>
                                  <input type="text" class="form-control input-paiement-patient" id="ville" name="ville" placeholder="<?php echo trans('villePaiement') ; ?>" onkeyup="javascript:insertAdresse()" required onchange="javascript: validate_standart('error-ville','ville')">                               	
                                  <div id="error-ville" class="ville-error" style="color:red;"></div>
                                </div>
                             <br>
                             <div class="form-group ">
                              	<label><?php  echo trans('codepostalPaiement') ;?> <span style="color:red;">*</span></label>
                                  <input type="text" class="form-control input-paiement-patient" id="codepostal" name="codepostal" placeholder="<?php echo trans('codepostalPaiement') ; ?>" required onchange="javascript: validate_standart('error-codepostal','codepostal')">                               	
                                  <div id="error-codepostal" class="codepostal-error" style="color:red;"></div> 
                                </div>
                             <br>
                             <div class="form-group ">
                              	<label><?php  echo trans('ruePaiement') ;?> <span style="color:red;">*</span></label>
                                  <input type="text" class="form-control input-paiement-patient" id="rue" name="rue" placeholder="<?php echo trans('ruePaiement') ; ?>" onkeyup="javascript:insertAdresse()" required onchange="javascript: validate_standart('error-rue','rue')">                               	
                                  <div id="error-rue" class="rue-error" style="color:red;"></div>
                                </div>
                             <br>
                             <div class="form-group ">
                              	<label><?php  echo trans('adresse_complete') ;?> <span style="color:red;">*</span></label>
                                  <input type="text" class="form-control input-paiement-patient" id="adresse-patient" name="adresse" placeholder="<?php echo trans('adresse_select') ; ?>" onfocus = "DesactiverAdresse(true);" onblur = 'DesactiverAdresse(false);' required>                               	
                               
                             </div>
                                   
                             <br>
                             
                          	<div class="form-group" id="div-justificatif-to-dropbox-patient">
                                <!-- modification By Bruce 14/12/2021 -->
                                 <label id="label-upload-rib-patient"><?php echo trans('upload_copie_RIB') ;?> <span style="color:red;">*</span></label><br>
                                
                                 <!--input class="justificatif" id="rib-to-dropbox-patient" type="file" name="ribToDropboxPatient" required-->
                                <!-- fiche 145 -->
                                <input class="rib-to-create" type="file" name="ribToDropboxPatient" id="rib-to-dropbox-patient" style="display:none" onchange="getFileInfo('','selectedfileRib','rib-to-dropbox-patient'); " />
								<input type="text" id="selectedfileRib" required/>
                                <input type="hidden" id="ancien-selectedfileRib" style="width:40%"/>
								<input type="button" value="<?php echo trans('select_file') ; ?>" onclick="getfiles('','rib-to-dropbox-patient');" />
                                <input type="hidden" id="nouveau-justificatifRib" name="nouveau-justificatifRib" value=""/><br>
								<label id="label-upload-rib" style="color:red;"><span style="color:red;"></span> </label>
                                 
                          </div>
                       	<div class="form-group" id="div-rib-to-dropbox-patient">
                                <label><?php  echo trans('name_bank') ;?> <span style="color:red;">*</span></label>
                                  <input type="text" class="form-control input-paiement-patient" id="name_bankPaiementFirst" name="name_bankPaiementFirst" onchange="javascript: validate_standart('error-name_bank','name_bankPaiementFirst')">
                                  <div id="error-name_bank" class="name_bank-error" style="color:red;"></div>                               	
                               	<br>
                            <?php 
                            /* fiche 145 */
                            /*$symbole_rib="FR";
                             if ($this->session->userdata('site_lang') == "espagnol"){
                                $symbole_rib="ES";
                            } */
                            ?>
                             <label><?php echo trans('rib') ;?> - <?php echo trans('number_iban') ;?> - <?php echo trans('pour') ;?>  <?php echo trans('first_request') ;?><span style="color:red;">*</span></label>
                             <div class="input-group">
                                <!-- fiche 145 -->
                                 <!-- <span class="input-group-addon" id="id_pays_rib">< ?php echo  $symbole_rib;?></span> -->
                                <select id="idcodepaysFirst" class="form-control" name="idcodepaysFirst" required style="max-width: 90px; border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                    <?php foreach ($codepays as $value): ?>
                                        <option value="<?= $value['id']; ?>" >
                                            <?= $value['symbole_RIB']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <input type="hidden" name="ribPatient" id="rib-hidden-value-patient">
                                <!-- modification controle rib en autorisant les lettres et les chiffres by Lalaina 03/08/2021 -->
                                <!-- fiche 145 -->
                                <!-- <input type="text" class="form-control input-paiement-patient" id="input-rib-paiement-patient"  maxlength="25" placeholder="" value="" --> 
                                <input type="text" class="form-control input-paiement-patient" id="input-rib-paiement-patient"  
                                    onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 47 && event.charCode < 58)"
                                    onchange="javascript:validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient')">
                                <span class="input-group-addon">BIC</span>
                                <input type="text" class="form-control input-paiement-patient" id="bicPaiementFirst" name="bicPaiementFirst" 
                                    placeholder="" value="" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 47 && event.charCode < 58)"
                                    onchange="javascript:validationBic()">
                             
                            </div>
                            <div>
                                <span id="error-rib-patient" class="rib-error col-xs-6"></span>
                                <span id="error-bic-patient" class="bic-error "></span>                                                
                            </div><br><br>
                        </div>
                        <div class="form-group ">
                        <!-- fiche 145 -->
                        <label><?php  echo trans('phone') ;?> <span style="color:red;">*</span></label>
                            <input type="text" class="form-control input-paiement-patient telephone" id="telephone-patient"  maxlength="10" name="telephone" placeholder="" value="" required
						        onkeypress="return (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validate_telephone('telephone-patient', 'error-telephone-patient')">
                            <div id="error-telephone-patient" class="telephone-error" style="color:red;"></div>
                        </div>
                          
                          
                        
                           
                        <br>
                        <div class="form-group">
                           
                           <div >
                           <label><?php echo trans('registration_label_password')  ?><span   style="color:red;">*  </span><span id="eye" ><i class="fa fa-eye-slash" style="color:gray;" onclick="Afficher();"></i></span></label>
                           			<input type="password" class="form-control" name="password" placeholder="<?php echo trans('msg_pwd_control') ?>" onchange="javascript:validate_pwd('password', 'error-pwd-patient')" required
                                   id="password"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;">
                        	</div>
                        	
                        	
                            	<div id="error-pwd-patient" class="rib-error"></div> 
                        </div>	
                        <div class="form-group">
                            <label><?php echo trans('registration_label_confirm_password')  ?><span style="color:red;">*  </span><span id="eye_conf" ><i class="fa fa-eye-slash" style="color:gray;" onclick="Afficher_conf();"></i></span>
                            
                            </label>
                            <input type="password" class="form-control" name="confirm_password" placeholder="" onchange="javascript:validate_confpwd('confirm_password', 'error-confpwd-patient')" required
                                   id="confirm_password"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;">
                                   <div id="error-confpwd-patient" class="rib-error"></div> 
                        </div>
                        
                       
                        <div class="form-group">
                            <input type="checkbox" id="condition_generale" required onchange="javascript:validate_condition_generale('error-condition', 'condition_generale')"> <?php echo trans('confidentiality_part1')  ?> <a
                                    href="https://remboursement-test.pharmaspecific.com/privacy" target="_blank">
                                <?php echo trans('confidentiality_part2')  ?></a> <span style="color:red;">*</span><br>
                                <div id="error-condition" class="condition-error" style="color:red;"></div> 
                        </div>
                         <div class="form-group" >
                         <a href="<?php if($this->session->userdata('isUserLoggedIn')){echo site_url('dashboard/user_account');}else{echo site_url('users/login');}; ?>" class="btn btn-primary" style="width: 25%!important;"><?php echo trans('cancel'); ?></a>
                            <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('registration_btn_save')  ?>"
                                   style="width: 25%!important;"/>
                        </div>
                    </form>
                </div>
                <?php if ($laboinfo['activeArc'] == "1") :?>
                <div id="menu1" class="tab-pane fade in active">
            	<?php else: ?>
            	<div id="menu1" class="tab-pane fade">
           	 <?php endif;?> 
                
                
                    <h3></h3>
                    
                    <div id="div_disp_none1" style="display:<?php echo $laboinfo['display1']?>;">
					<form onSubmit="javascript:return confirmation_mail_arc();" action="" method="post" id="formArcEmail" novalidate>
					<input type="hidden" name="arcs" value="arcs"/>
					<div class="form-group">
                            <label><?php echo trans('registration_label_mail')  ?></label>
                            <input type="email" class="form-control" name="adresse_mail_arcs" placeholder=""
                                   id="adresse_mail_arcs" required onchange="javascript:validate_adresse_mail_arcs('error-adresse_mail_arcs', 'adresse_mail_arcs')"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;"  value="<?php echo $laboinfo['laboEmail'];?>"/>
                        <div id="error-adresse_mail_arcs" class="adresse_mail_arcs-error" style="color:red;"></div> 
					</div>
					<div class="form-group">
                            <input type="submit" id="submitarcs" name="submitarcs" class="btn btn-primary"
                                   value="<?php echo trans('check_my_email_address') ; ?>" style="width: 100%!important;" />
					</div>
					</form>
					</div>
					
					
					<div id="div_disp_none" style="display:<?php echo $laboinfo['display']?>;">
					<form  onSubmit="javascript:return confirmation_arc();" action="" method="post" id="formArcLabo" onSubmit="alert(this.arcInscript.value;);" novalidate>
					<input type="hidden" name="arcsInscript" value=""/>
                            <div class="form-group">
                                <label><?php echo trans('registration_laboratory') ; ?></label>
                                <input type="text" class="form-control" name="etudes_arcs" placeholder=""
                                       id="etudes_arcs" required readonly="readonly" value="<?php echo $laboinfo['labo']?>">
                            </div>
                            <div class="form-group">
                                <label><?php echo trans('registration_study_code') ; ?></label>
                                <input type="text" class="form-control" name="code_etudes_arcs" placeholder=""
                                       id="code_etudes_arcs" required readonly="readonly" value="<?php echo $laboinfo['code']?>"/>
                                <input type="hidden" class="form-control" name="id_etudes_arcs" placeholder=""
                                       id="id_etudes_arcs"/>
                            </div>
                            <input type="hidden" name="arcs" value="arcs"/>
                            <div class="form-group">
                                <label><?php echo trans('registration_label_name')  ?></label><span style="color:red;">*</span>
                                <input type="text" onchange="javascript:validate_standart('error-nom_arcs', 'nom_arcs')" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123)" class="form-control" name="nom_arcs" id="nom_arcs"/>
                            
                                <div id="error-nom_arcs" class="nom_arcs-error" style="color:red;"></div> 
                            </div>

                            <div class="form-group">
                                <label><?php echo trans('registration_label_firstname')  ?></label><span style="color:red;">*</span>
                                <input type="text" onchange="javascript:validate_standart('error-prenom_arcs', 'prenom_arcs')" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123)" class="form-control" name="prenom_arcs" id="prenom_arcs"/>
                                <div id="error-prenom_arcs" class="prenom_arcs-error" style="color:red;"></div>
                            </div>

                            <div class="form-group">
                                <label><?php echo trans('registration_label_password')  ?></label><span style="color:red;">*</span>
                                
                                <input type="password" class="form-control" name="password_arcs" id="password_arcs" placeholder="<?php echo trans('msg_pwd_control') ?>" onchange="javascript:validate_pwd('password_arcs', 'error-pwd-arc')" required
                                       style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;" >
                                     
                                   <div id="error-pwd-arc" class="rib-error"></div>   
                            </div>

                            <div class="form-group">
                                <label><?php echo trans('registration_label_confirm_password')  ?></label><span style="color:red;">*</span>
                                <input type="password" class="form-control" name="confirm_password_arcs"
                                       id="confirm_password_arcs" placeholder="" onchange="javascript:validate_confpwd_arc('confirm_password_arcs', 'error-confpwd-arc')" required
                                       style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;">
                                        <div id="error-confpwd-arc" class="rib-error"></div><div id="error-condition" class="condition-error" style="color:red;"></div>
                            </div>

                            <div class="form-group">
                                <input type="checkbox" required id="condition_generale2" onchange="javascript:validate_condition_generale('error-condition2', 'condition_generale2')"> <?php echo trans('confidentiality_part1')  ?> <a
                                        href="https://remboursement-test.pharmaspecific.com/privacy" target="_blank">
                                    <?php echo trans('confidentiality_part2')  ?></a> <span style="color:red;">*</span><br>
                                    <div id="error-condition2" class="condition-error" style="color:red;"></div>
                            </div>
                            <div class="form-group">
                            <input type="hidden" name="adresse_mail_arcs" value="<?php echo $laboinfo['laboEmail'];?>"/>
                            <input type="submit" name="submitarcs" class="btn btn-primary" value="<?php echo trans('registration_btn_save') ?>"
                                   style="width: 100%!important;" id="save_arcs2"
                                   onclick="this.arcsInscript.value=1;" /><br><br>
                            
                        </div>
                        </form>
                        <!--form action="" method="post" id="formArcLaboVerif" >
								<input type="hidden" name="reverifie" value="<?//php echo $laboinfo['laboEmail']?>"/>
                        
                        <input type="submit" class="btn btn-success" value="<?//php  echo trans('verif_adresse_email') ; ?>"
                                   style="width: 100%!important;" id="save_arcs3"/>
                         </form-->
                        </div>
					
                </div>

                <?php if ($laboinfo['activePharma'] == "1") :?>                    
                    <div id="pharma" class="tab-pane fade in active">
            	<?php else: ?>            	
                    <div id="pharma" class="tab-pane fade">
           	 <?php endif;?> 
                <h3><?php ?></h3>
                    <div>
                        <form onSubmit="javascript:return confirmationPharma();" action="" method="post" id="formPharma" enctype="multipart/form-data" novalidate>
                        <input type="hidden" name="pharma" value="pharma"/>
                            <div class="form-group">
                                <label ><?php echo trans('role')  ?><span style="color:red;">*</span></label> <br>
                                <select onchange="javascript:validationRole('error-role-pharma','role-pharma','formSubmitPharma');" class="form-control" id="role-pharma" name="role-pharma" required>
                                    <option value="" disabled selected><?php echo trans('please_choose_an_option'); ?></option>   
                                    <option value="administrator" ><?php echo trans('administrator'); ?></option>
                                    <option value="checker" ><?php echo trans('verificator'); ?></option>
                                    <option value="validator" ><?php echo trans('validator'); ?></option>
                                    <option value="administratorpseudo" ><?php echo trans('administratorpseudo'); ?></option>
                                    <option value="checkerpseudo" ><?php echo trans('verificatorpseudo'); ?></option>
                                    <option value="validatorpseudo" ><?php echo trans('validatorpseudo'); ?></option>
                                </select>
                                <div id="error-role-pharma" class="role-pharma-error" style="color:red;"></div>
                            </div>
                                <div class="form-group">
                                    <label><?php echo trans('sexe')  ?><span style="color:red;">*</span></label> <br>
                                    <input type="radio" id="sexe_pharma_m" name="sexe_pharma" onChange="javascript:validate_sexe_pharma('formSubmitPharma');" placeholder="" required value="M"/> <?php echo trans('registration_man')  ?>
                                    <input type="radio" id="sexe_pharma_f" name="sexe_pharma" onChange="javascript:validate_sexe_pharma('formSubmitPharma');" placeholder="" required value="F"/> <?php echo trans('registration_wife')  ?>
                                    <div id="error-sexe_pharma" class="sexe-error" style="color:red;"></div>
                                </div>                               
                                <div class="form-group">
                                    <label><?php echo trans('registration_label_name')  ?><span style="color:red;">*</span></label>
                                    <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45)|| (event.charCode == 46)|| (event.charCode > 107)" class="form-control" id="nom_pharma" name="nom_pharma" placeholder="" required onchange="javascript: validate_standart_pharma('error-name_pharma','nom_pharma','formSubmitPharma')"/>
                                    <div id="error-name_pharma" class="name-error" style="color:red;"></div>
                                </div>
                                <div class="form-group">
                                    <label><?php echo trans('registration_label_firstname')  ?><span style="color:red;">*</span></label>
                                    <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45)|| (event.charCode == 46)|| (event.charCode > 107)" class="form-control" id="prenom_pharma" name="prenom_pharma" placeholder="" required onchange="javascript: validate_standart_pharma('error-firstname_pharma','prenom_pharma','formSubmitPharma')">
                                    <div id="error-firstname_pharma" class="firstname-error" style="color:red;"></div>
                                </div>
                                <div class="form-group">
                                    <label><?php echo trans('registration_label_mail')  ?><span style="color:red;">*</span></label>
                                    <input type="email" class="form-control" name="adresse_mail_pharma" id="email-pharma" placeholder="" required
                                        style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;" onchange="javascript:validate_email_pharma('email-pharma', 'error-email-pharma','formSubmitPharma')">
                                <div id="error-email-pharma" class="email-error" style="color:red;"></div>
                                </div>
                                
                                <div class="form-group">
                                <label><?php  echo trans('phone') ;?> <span style="color:red;">*</span></label>
                                    <input type="text" class="form-control input-paiement-pharma telephone" id="telephone-pharma"  maxlength="10" name="telephone-pharma" placeholder="" value="" required
                                    onkeypress="return (event.charCode > 47 && event.charCode < 58)  || event.charCode === 43" onchange="javascript:validate_telephone_pharma('telephone-pharma', 'error-telephone-pharma','formSubmitPharma')">
                                    <div id="error-telephone-pharma" class="telephone-error" style="color:red;"></div>
                                    </div>
                                    <br>
                                    <div class="form-group ">
                                        <label><?php  echo trans('paysPaiement') ;?> <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control input-paiement-pharma" id="pays-pharma" name="pays-pharma" placeholder="<?php echo trans('paysPaiement') ; ?>" onkeyup="javascript:insertAdressePharma()" required onchange="javascript: validate_standart_pharma('error-pays-pharma','pays-pharma','formSubmitPharma')">                               	
                                        <div id="error-pays-pharma" class="pays-error" style="color:red;"></div>  
                                        </div>
                                    <br>
                                    <div class="form-group ">
                                        <label><?php  echo trans('villePaiement') ;?> <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control input-paiement-pharma" id="ville-pharma" name="ville-pharma" placeholder="<?php echo trans('villePaiement') ; ?>" onkeyup="javascript:insertAdressePharma()" required onchange="javascript: validate_standart_pharma('error-ville-pharma','ville-pharma','formSubmitPharma')">                               	
                                        <div id="error-ville-pharma" class="ville-error" style="color:red;"></div>
                                        </div>
                                    <br>
                                    <div class="form-group ">
                                        <label><?php  echo trans('codepostalPaiement') ;?> <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control input-paiement-pharma" id="codepostal-pharma" name="codepostal-pharma" placeholder="<?php echo trans('codepostalPaiement') ; ?>" required onchange="javascript: validate_standart_pharma('error-codepostal-pharma','codepostal-pharma','formSubmitPharma')">                               	
                                        <div id="error-codepostal-pharma" class="codepostal-error" style="color:red;"></div> 
                                        </div>
                                    <br>
                                    <div class="form-group ">
                                        <label><?php  echo trans('ruePaiement') ;?> <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control input-paiement-pharma" id="rue-pharma" name="rue-pharma" placeholder="<?php echo trans('ruePaiement') ; ?>" onkeyup="javascript:insertAdressePharma()" required onchange="javascript: validate_standart_pharma('error-rue-pharma','rue-pharma','formSubmitPharma')">                               	
                                        <div id="error-rue-pharma" class="rue-error" style="color:red;"></div>
                                        </div>
                                    <br>
                                    <div class="form-group ">
                                        <label><?php  echo trans('adresse_complete') ;?> <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control input-paiement-pharma" id="adresse-pharma" name="adresse-pharma" placeholder="<?php echo trans('adresse_select') ; ?>" onfocus = "DesactiverAdressePharma(true);" onblur = 'DesactiverAdressePharma(false);' required>                               	
                                    
                                    </div>                                      
                                <br>
                                <div class="form-group">
                                
                                <div>
                                <label><?php echo trans('registration_label_password')  ?><span   style="color:red;">*  </span><span id="eye_pharma" ><i class="fa fa-eye-slash" style="color:gray;" onclick="Afficher_pharma();"></i></span></label>
                                            <input type="password" class="form-control" name="password-pharma" placeholder="<?php echo trans('msg_pwd_control') ?>" onchange="javascript:validate_pwd_pharma('password-pharma', 'error-pwd-pharma','formSubmitPharma')" required
                                        id="password-pharma"
                                        style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;">
                                    </div>
                                    
                                    
                                        <div id="error-pwd-pharma" class="rib-error"></div> 
                                </div>	
                                <div class="form-group">
                                    <label><?php echo trans('registration_label_confirm_password')  ?><span style="color:red;">*  </span><span id="eye_conf_pharma" ><i class="fa fa-eye-slash" style="color:gray;" onclick="Afficher_conf_pharma();"></i></span>
                                    
                                    </label>
                                    <input type="password" class="form-control" name="confirm_password-pharma" placeholder="" onchange="javascript:validate_confpwd_pharma('confirm_password-pharma', 'error-confpwd-pharma','formSubmitPharma')" required
                                        id="confirm_password-pharma"
                                        style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;">
                                        <div id="error-confpwd-pharma" class="rib-error"></div> 
                                </div>
                                
                            
                                <div class="form-group">
                                    <input type="checkbox" id="condition_generale-pharma" required onchange="javascript:validate_condition_generale_pharma('error-condition-pharma', 'condition_generale-pharma','formSubmitPharma')"> <?php echo trans('confidentiality_part1')  ?> <a
                                            href="<?php echo site_url('privacy') ?>" target="_blank">
                                        <?php echo trans('confidentiality_part2')  ?></a> <span style="color:red;">*</span><br>
                                        <div id="error-condition-pharma" class="condition-pharma-error" style="color:red;"></div> 
                                </div>
                                <div class="form-group" >                                
                                        <a href="<?php if($this->session->userdata('isUserLoggedIn')){echo site_url('dashboard/user_account');}else{echo site_url('users/login');}; ?>" class="btn btn-primary" style="width: 25%!important;"><?php echo trans('cancel'); ?></a>
                                    <input type="submit" id="formSubmitPharma" name="formSubmit" class="btn btn-primary" value="<?php echo trans('registration_btn_save')  ?>"
                                        style="width: 25%!important;"/>
                                </div>
                            </form>

                    </div>
                </div>
            </div>
           <?php
            if (!empty($success_msg)) {
                echo '<p class="statusMsg">' . $success_msg . '</p>';
            } elseif (!empty($error_msg)) {
                //echo '<p class="statusMsg">'.$error_msg.'</p>';
            }
            ?>

        </div>
    </div>
</div>
<div class="footer">
    <footer>
        <p class="condition" style="position: relative!important;"><a class="lien" href="https://remboursement-test.pharmaspecific.com/privacy"><?php echo trans('privacy_policy')  ?></a>&nbsp
            <span class="tir">&ndash;</span> &nbsp<a class="lien" href="https://remboursement-test.pharmaspecific.com/legal"> <?php echo trans('legal_notice')  ?></a></p>
    </footer>
</div>
<input type="hidden" id="dialoguepj" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
 
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <!--div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Telechargement fichier</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div-->
                <div class="modal-body">
                    Veuillez patientez...
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="idclosedialogpj" class="btn btn-secondary" data-dismiss="modal" value="close"/>
                </div>
            </div>
        </div>
</div>
<!-- fiche 145 -->
<div id="loading-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:9999; color:white; font-size:24px; text-align:center; padding-top:20%;">
    <?php echo trans('traitement_encours')  ?>
</div>
<!-- jQuery 3 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
<!-- iCheck -->
<script src="<?php echo site_url('assets/admin-lte/plugins/iCheck/icheck.min.js'); ?>"></script>
<script type="text/javascript">
function getfile(){
    document.getElementById('rib-to-dropbox-patient').click();
    alert(document.getElementById('selectedfile').value);
    document.getElementById('selectedfile').value=document.getElementById('rib-to-dropbox-patient').value
	}
function getfiles(cnt,justificatif){
   // alert(cnt)
    document.getElementById(justificatif+cnt).click();
    //document.getElementById('selectedfile-'+cnt).value= "rrrrr";
   // alert(document.getElementById('justificatif-'+cnt).files[0].name);
    
   // alert(document.getElementById('justificatif-'+cnt).value);
   
    
}
function getFileInfo(cnt,selectfile_id,justificatif){
	 var fileInput = document.getElementById (justificatif+cnt);

     var message = "";
     if ('files' in fileInput) {
         if (fileInput.files.length == 0) {
             message = "Please browse for one or more files.";
         } else {
             for (var i = 0; i < fileInput.files.length; i++) {
                
                 var file = fileInput.files[i];
                 if ('name' in file) {
                     message += file.name ;
                 }
                 else {
                     message += file.fileName;
                 }
                 if ('size' in file) {
                     message += " <br>" + (file.size/1000000).toFixed(2) + " MB";
                 }
                 else {
                     message += "<br> " + (file.fileSize/1000000).toFixed(2)+ " MB";
                 }
                 if ('mediaType' in file) {
                     message += " - type: " + file.mediaType;
                 }
             }
         }
     } 
     else {
         if (fileInput.value == "") {
             message += "Please browse for one or more files.";
             message += "<br />Use the Control or Shift key for multiple selection.";
         }
         else {
             message += "Your browser doesn't support the files property!";
             message += "<br />The path of the selected file: " + fileInput.value;
         }
     }
    // alert(message);
    document.getElementById(selectfile_id+cnt).value = message;
}


//jQuery form validation for the emails input
function validate_rib(id,label_error,hidden_value)
{
	
    var rib_value       = $("#" + id).val();
    var ok = false;
              
    var pays = $("#paysEtude").val();          
    var idEtude = $("#id_etude").val();
    var id_devise= $("#id_devise").val();
    /* fiche 145 */
    //var symboleRibCurrent=$("#symboleRibCurrent").val();
    var paysConditions = <?php echo json_encode($paysConditions); ?>;
    var selectedId = document.getElementById('idcodepaysFirst').value;
    var conditions = paysConditions[selectedId];
    var nombreRibCurrent = conditions ? conditions.nombre_RIB : 0;
    //console.log('rib',nombreRibCurrent);
    
    if(rib_value.length === parseInt(nombreRibCurrent) ) { 
        var rib_v = rib_value.match(/[a-zA-Z]/g);
        if (rib_v) {
            if (rib_v.length != parseInt(nombreRibCurrent)) {
                /* fiche 145 */
                //$("#" + hidden_value).val(symboleRibCurrent+rib_value);
                $("#formSubmit").removeAttr("disabled");
                $("#error-rib-patient").hide();
                ok= true;
            }                                
        }else{
            /* fiche 145 */
            //$("#" + hidden_value).val(symboleRibCurrent+rib_value);
            $("#formSubmit").removeAttr("disabled");
            $("#error-rib-patient").hide();
            ok= true;
        }
    }
                if (ok == false	){
				//console.log(statuRib);
                $("#error-rib-patient").hide();
				$("#error-rib-patient").show();
                const element = document.querySelector('#error-rib-patient');
                const elementbic = document.querySelector('#error-bic-patient');

                const display = elementbic.style.display;
                if(display!=="none"){
                    $("#error-bic-patient").removeClass("col-xs-offset-6");
                    elementbic.setAttribute("class", "col-xs-6");
                }
                $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('nombrerib_error1') ; ?>"+" "+ nombreRibCurrent +" "+"<?php echo trans('nombrerib_error2') ; ?>"+" "+"</span>");
                 
				
              $("#formSubmit").attr("disabled", "disabled");
				
			}else{
                const element = document.querySelector('#error-rib-patient');
                const elementbic = document.querySelector('#error-bic-patient');

                const display = elementbic.style.display;
                if(display!=="none"){
                    $("#error-bic-patient").removeClass("col-xs-6");
                    elementbic.setAttribute("class", "col-xs-offset-6");
                }
            } 
	return ok;
}
function Afficher(){ 
	var input = document.getElementById("password"); 
	
	if (input.type === "password"){ 
		input.type = "text"; 
		$("#eye").html('<i class="fa fa-eye" style="color:gray;" onclick="Afficher()"></i>');

	}else{ 
		input.type = "password"; 
		$("#eye").html('<i class="fa fa-eye-slash" style="color:gray;" onclick="Afficher()"</i>');

	} 
} 
function Afficher_conf(){ 

	var input = document.getElementById("confirm_password"); 
	
	if (input.type === "password"){ 
		input.type = "text"; 
		$("#eye_conf").html('<i class="fa fa-eye" style="color:gray;" onclick="Afficher_conf()"></i>');

	}else{ 
		input.type = "password"; 
		$("#eye_conf").html('<i class="fa fa-eye-slash" style="color:gray;" onclick="Afficher_conf()"</i>');

	} 
} 
//jQuery form validation for the password input
function validate_pwd(id,label_error,hidden_value)
{
	
    var str       = $("#" + id).val();
   	var ok = false;
   	if ( (str.length >=6 && str.match(/[a-z]/g)!= null ) && (str.match(/[A-Z]/g)!= null ) && (str.match(/[0-9]/g)!= null ) && (str.match( /[^a-zA-Z\d]/g)!= null)){
		$("#" + label_error).html("<p style='color:green'><?php echo trans('strong_password') ; ?></p>");
		ok = true;
    }else{
    	
    	$("#" + label_error).html("<span style='color:red!important;'><?php echo trans('msg_pwd_control') ; ?></span>");
    }
     
	return ok;
} 

function validate_confpwd(id,label_error,hidden_value){
	var confirm_passwd = $("#" + id).val();
	var passwd= document.getElementById("password").value;
	var ok = true;
	//alert(passwd +' '+confirm_passwd);
	
	if(passwd != "" && confirm_passwd != ""){
        if (passwd != confirm_passwd) {
        	 $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('msg_pwd_diff') ; ?></span>");
        	 ok = false;
        } else {
        	$("#" + label_error).html("");
        	
        }
	}else{
        if (confirm_passwd != "") {            
            $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('msg_pwd_diff') ; ?></span>");
            ok = false;
        }else{            
            $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('error-champ-vide') ; ?></span>");
            ok = false;
        }
    }
    return ok;
}
function validate_confpwd_arc(id,label_error,hidden_value){
	var confirm_passwd = $("#" + id).val();
	var passwd= document.getElementById("password_arcs").value;
	var ok = true;
	//alert(passwd +' '+confirm_passwd);
	
	if(passwd != "" && confirm_passwd != ""){
       
        if (passwd != confirm_passwd) {
        	 $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('msg_pwd_diff') ; ?></span>");
        	 ok = false;
        } else {
        	$("#" + label_error).html("");
        	
        }
	}else{
        if (confirm_passwd != "") {            
            $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('msg_pwd_diff') ; ?></span>");
            ok = false;
        }else{            
            $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('error-champ-vide') ; ?></span>");
            ok = false;
        }
    }
    return ok;
}
   

    

    
  //jQuery form validation function for the proof files (justificatif et RIB)
    function validate_proof_files(input_id, label_id, input_submit, label_text)
    {
            //Get photo infos
            var data_image = $(input_id).prop('files');
            if (data_image.length!=0) { //ajouter by Bruce 24112021

                $("#label-upload-rib").html("");
                $("#formSubmit").removeAttr("disabled");
                var size = data_image[0]["size"];
                var type = data_image[0]["type"];

                //The file needs to be an image or a pdf and the size needs to be less than 8MB
                if(type != "image/jpg" && type != "image/jpeg" && type != "image/png" && type != "image/gif" && type != "application/pdf" || size > 8000000)
                {
                        $(label_id).addClass("justificatif-error");
                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + " - <?php echo trans('fichier_upload_incorrect') ?>");
                        $(input_submit).attr("disabled", "disabled");

                        return false;
                }
                else
                {       

                        $(label_id).removeClass("justificatif-error");
                        // alert(label_text);
                            $(label_id).html('<span style="color:#157095 ;">'+label_text+'</span>');
                            $(input_submit).removeAttr("disabled");
                            var nomP = $("#nom_patient").val();
                            var prenomP = $("#prenom_patient").val();
                            var idEtude = $("#id_etude").val();
                            var codeEtude = $('#codeEtude').val();
                            
                            var file_data = $(input_id).prop('files')[0];
                                var form_data = new FormData();
                                form_data.append('file', file_data);
                                form_data.append('nom_patient', nomP);
                                form_data.append('prenom_patient', prenomP);
                                form_data.append('idEtude', idEtude);
                                form_data.append('codeEtude', codeEtude);
                                
                                //$(input_submit).attr("disabled", true);
                                if (input_id=='#rib-to-dropbox-patient') {
                                        if ($('#selectedfileRib').val()!='' && $('#ancien-selectedfileRib').val()!=$('#selectedfileRib').val()) {
                                            document.getElementById("dialoguepj").click(); 
                                            $.ajax({
                                                type: "POST",
                                                enctype: 'multipart/form-data',
                                                url:"<?php echo site_url('home/insertRIBInscription');?>",
                                                data: form_data,
                                                processData: false,
                                                contentType: false,
                                                cache: false,

                                                success: function (resultribp) {//console.log(result);
                                                    var datresultribp = JSON.parse(resultribp);
                                                    if (datresultribp.resultribp==false) {
                                                        $(label_id).addClass("justificatif-error");
                                                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + " - Impossible de telecharger le fichier veuillez réessayer ");
                                                    // $(input_submit).attr("disabled", "disabled");
                                                        //if (input_id=='#rib-to-dropbox-patient') {                                    
                                                            $('#rib-to-dropbox-patient').val('');
                                                            $('#justificatifRib').val('');
                                                        //}
                                                        
                                                        document.getElementById("idclosedialogpj").click();
                                                        return false;
                                                    }else{
                                                        if ($("#nouveau-justificatifRib").val()!="") {
                                                            $.ajax({
                                                                        type: "POST",
                                                                        url:"<?php echo site_url('home/deleteFilejustificatif');?>",
                                                                        data: {'name':$("#nouveau-justificatifRib").val(),'type':'justificatifrib'},

                                                                        success: function (resresultribp) {                                                                        
                                                                            $("#nouveau-justificatifRib").val(datresultribp.nomFile);
                                                                            var fileInput = document.getElementById ('rib-to-dropbox-patient');
                                                                        
                                                                            var message = "";
                                                                            if ('files' in fileInput) {
                                                                                if (fileInput.files.length == 0) {
                                                                                    message = "Please browse for one or more files.";
                                                                                } else {
                                                                                    for (var i = 0; i < fileInput.files.length; i++) {
                                                                                        
                                                                                        var file = fileInput.files[i];
                                                                                        if ('name' in file) {
                                                                                            message += file.name ;
                                                                                        }
                                                                                        else {
                                                                                            message += file.fileName;
                                                                                        }
                                                                                        if ('size' in file) {
                                                                                            message += " <br>" + (file.size/1000000).toFixed(2) + " MB";
                                                                                        }
                                                                                        else {
                                                                                            message += "<br> " + (file.fileSize/1000000).toFixed(2)+ " MB";
                                                                                        }
                                                                                        if ('mediaType' in file) {
                                                                                            message += " - type: " + file.mediaType;
                                                                                        }
                                                                                    }
                                                                                }

                                                                            }
                                                                            $('#ancien-selectedfileRib').val(message);
                                                                            document.getElementById("idclosedialogpj").click();
                                                                        }
                                                            });
                                                            
                                                        }else{
                                                            $("#nouveau-justificatifRib").val(datresultribp.nomFile);
                                                            var fileInput = document.getElementById ('rib-to-dropbox-patient');
                                                                        
                                                                            var message = "";
                                                                            if ('files' in fileInput) {
                                                                                if (fileInput.files.length == 0) {
                                                                                    message = "Please browse for one or more files.";
                                                                                } else {
                                                                                    for (var i = 0; i < fileInput.files.length; i++) {
                                                                                        
                                                                                        var file = fileInput.files[i];
                                                                                        if ('name' in file) {
                                                                                            message += file.name ;
                                                                                        }
                                                                                        else {
                                                                                            message += file.fileName;
                                                                                        }
                                                                                        if ('size' in file) {
                                                                                            message += " <br>" + (file.size/1000000).toFixed(2) + " MB";
                                                                                        }
                                                                                        else {
                                                                                            message += "<br> " + (file.fileSize/1000000).toFixed(2)+ " MB";
                                                                                        }
                                                                                        if ('mediaType' in file) {
                                                                                            message += " - type: " + file.mediaType;
                                                                                        }
                                                                                    }
                                                                                }

                                                                            }
                                                                            $('#ancien-selectedfileRib').val(message);
                                                                            document.getElementById("idclosedialogpj").click();
                                                        }
                                                        
                                                        return true;
                                                    }

                                                }
                                            });
                                        }     
                                        
                                    }
                        $(label_id).removeClass("justificatif-error");
                        $(label_id).html(label_text);
                        $(input_submit).removeAttr("disabled");

                        return true;
                } 
            }else{
                $("#label-upload-rib").html("<?php echo trans('error-champ-vide') ?>");
                $("#formSubmit").attr("disabled", "disabled");

                    return false;
            }
    }
    //jQuery form validation for the telephones input
    function validate_telephone(id, label_error)
    {
        var telephone_value = $("#" + id).val();
        /* fiche 145 */
        //var nombrePhoneCurrent = $("#nombrePhoneCurrent").val();
        var paysConditions = <?php echo json_encode($paysConditions); ?>;

        var selectedId = document.getElementById('idcodepaysFirst').value;
        
        var conditions = paysConditions[selectedId];
        var nombrePhoneCurrent = conditions ? conditions.nombre_Tel : 0;
        console.log('tel',nombrePhoneCurrent);
        
        var is_telephone_numeric = $.isNumeric(telephone_value);
        var ok = false;
        if (telephone_value!='') {
            if(telephone_value.length < parseInt(nombrePhoneCurrent) || is_telephone_numeric == false || telephone_value.length > parseInt(nombrePhoneCurrent))
            {
                if(telephone_value.length > 0)
                {
                    $("#" + label_error).html("<?php echo trans('nombrephone_error1') ; ?>"+" ("+ nombrePhoneCurrent +" "+"<?php echo trans('nombrephone_error2') ; ?>");                   
                    $("#formSubmit").attr("disabled", "disabled");
                    ok = false;
                }                
                else
                {
                    $("#" + label_error).html("");
                    $("#formSubmit").removeAttr("disabled");
                    ok = false;
                }
                
            }
            else
            {
                $("#" + label_error).html("");
                $("#formSubmit").removeAttr("disabled");
                ok = true;
            }
        }else{
            $("#" + label_error).html("<?php echo trans('error-champ-vide') ?>");
            $("#formSubmit").attr("disabled", "disabled");
            ok = false;
        }
		return ok;
    }
  //jQuery form validation for the emails input
    function validate_email(id, label_error)
    {
        var email_value = $("#" + id).val();
        var ok = false;
        var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        if (email_value!='') {
            
            if(!regex.test(email_value))
            {
                if(email_value.length > 0)
                {
                    $("#" + label_error).html("<?php echo trans('email_msg_valide') ?>");
                    $("#formSubmit").attr("disabled", "disabled");
                    ok = false;
                    
                }
                else
                {
                    $("#" + label_error).html("");
                    $("#formSubmit").removeAttr("disabled");
                    ok = false;
                }
            }
            else
            {
                $("#" + label_error).html("");
                $("#formSubmit").removeAttr("disabled");
                ok = true;
            }
        }else{
            $("#" + label_error).html("<?php echo trans('error-champ-vide') ?>");
            $("#formSubmit").attr("disabled", "disabled");
            ok = false;
        }
		return ok;
    }

    function validate_type_user()
    {
        var ok = false;
        var typeUser="<?php echo $this->session->userdata('userRole'); ?>";
        if (typeUser=="administrator") {
            
            
            if ($('#type_user_patient').prop('checked') || $('#type_user_prestatire').prop('checked') || $('#type_user_centreI').prop('checked') || $('#type_user_pharma').prop('checked')){

                $("#error-type-user").html("");
                $("#formSubmit").removeAttr("disabled");
                ok = true;

            }else{

                $("#error-type-user").html("<?php echo trans('error-champ-vide') ?>");
                $("#formSubmit").attr("disabled", "disabled");
                ok = false;
            }
        }else{
            
            if ($('#type_user_patient').prop('checked') || $('#type_user_prestatire').prop('checked') || $('#type_user_centreI').prop('checked')){

                $("#error-type-user").html("");
                $("#formSubmit").removeAttr("disabled");
                ok = true;

            }else{

                $("#error-type-user").html("<?php echo trans('error-champ-vide') ?>");
                $("#formSubmit").attr("disabled", "disabled");
                ok = false;
            }
        }
		return ok;
    }
    function validate_sexe()
    {
        var ok = false;        
            
        if ($('#sexe_patient_m').prop('checked') || $('#sexe_patient_f').prop('checked')){

            $("#error-sexe").html("");
            $("#formSubmit").removeAttr("disabled");
            ok = true;

        }else{

            $("#error-sexe").html("<?php echo trans('error-champ-vide') ?>");
            $("#formSubmit").attr("disabled", "disabled");
            ok = false;
        }
       
		return ok;
    }
    function validate_condition_generale(error_label,champ)
    {
        var ok = false;        
            console.log($('#'+champ).prop('checked'));
        if ($('#'+champ).prop('checked')){

            $("#"+error_label).html("");
            $("#formSubmit").removeAttr("disabled");
            ok = true;

        }else{
            console.log('er');
            $("#"+error_label).html("<?php echo trans('error-champ-vide') ?>");
            $("#formSubmit").attr("disabled", "disabled");
            ok = false;
        }
       
		return ok;
    }
    function validate_standart(error_label,champ)
    {
        var ok = false;        
        
        if ($('#'+champ).val()!=''){

            $("#"+error_label).html("");
            $("#formSubmit").removeAttr("disabled");
            ok = true;

        }else{

            $("#"+error_label).html("<?php echo trans('error-champ-vide') ?>");
            $("#formSubmit").attr("disabled", "disabled");
            ok = false;
        }
       
		return ok;
    }
    
	function showTypeUser() {
		
      if($('#type_user_centreI').prop('checked') || $('#type_user_pharma').prop('checked')){
    	  $("#div-rib-to-dropbox-patient").hide();
          /* fiche 145 */
    	  $("#div-justificatif-to-dropbox-patient").hide();
    	  
    	  //$("#rib-to-dropbox-patient").removeAttr("required");
    	  $("#selectedfileRib").removeAttr("required");
    	  $("#input-rib-paiement-patient").removeAttr("required");
    	  //$("#justificatif").removeAttr("required");
    	  $("#name_bankPaiementFirst").removeAttr("required");
    	  $("#bicPaiementFirst").removeAttr("required");
    	  
      }else{
    	  $("#div-rib-to-dropbox-patient").show();
          /* fiche 145 */
    	  $("#div-justificatif-to-dropbox-patient").show();
    	  
    	  //$("#rib-to-dropbox-patient").attr("required", "required");
    	  $("#selectedfileRib").attr("required", "required");
    	  $("#input-rib-paiement-patient").attr("required", "required");
    	 // $("#justificatif").attr("required", "required");
    	  $("#name_bankPaiementFirst").attr("required", "required");
    	  $("#bicPaiementFirst").attr("required", "required");
    	 
          
      }
      validate_type_user(); 
    }
	// get ville and postal code
    function get_lat_and_long(input_id, input_target){
        //alert("ok");
        var the_input = document.getElementById(input_id);
        autocomplete = new google.maps.places.Autocomplete(the_input);
        google.maps.event.addListener(autocomplete, "place_changed", function(){
            var place = autocomplete.getPlace();
        });
    }
    //var password = document.getElementById("password"), confirm_password = document.getElementById("confirm_password");
    //password.onchange = validatePassword;
   // confirm_password.onkeyup = validatePassword;
	
    $('#type_user').on('change', function() {
    	showTypeUser();
  	 });
    
    //jQuery form validation for the justificative,rib  files et telephone
    $('#formPatient').on('change', function() {
		validate_proof_files("#rib-to-dropbox-patient", "#label-upload-rib-patient", "#formSubmit", '<?php echo trans('upload_copie_RIB') ;?> <span style="color:red;">*');
        validate_telephone('telephone-patient', 'error-telephone-patient');
        validate_pwd('password', 'error-pwd-patient');
        validate_confpwd('confirm_password', 'error-confpwd-patient');
        
        var rib_value= $("#input-rib-paiement-patient").val();
        if (rib_value!="") {
            validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');            
        }
        
       
    });
    function confirmation() {
    	var resu = false;
		var resu1 = false;
		var resu2 = false;
		var resu3 = false;
		var resu4 = false;
		var resu5 = false;
		var resuTypeUser = validate_type_user();
		var resuSexe = validate_sexe();
		var resuEtude = validate_standart("error-etude-patient","codeEtude");
		var resuName = validate_standart("error-name","nom_patient");
		var resufirstname = validate_standart("error-firstname","prenom_patient");
		var resuPays = validate_standart("error-pays","pays");
		var resuVille = validate_standart("error-ville","ville");
		var resuRue = validate_standart("error-rue","rue");
		var resuCodepostal = validate_standart("error-codepostal","codepostal");
        var resuEmail =validate_email('email-patient', 'error-email-patient');
        var resuCondition = validate_condition_generale('error-condition', 'condition_generale');
		var resuName_bank = false;
        if($('#type_user_centreI').prop('checked') || $('#type_user_pharma').prop('checked')){
           
            //resu = validate_proof_files("#rib-to-dropbox-patient", "#label-upload-rib-patient", "#formSubmit", '<?php echo trans('upload_copie_RIB') ;?> <span style="color:red;">*');
            resu1 = validate_telephone('telephone-patient', 'error-telephone-patient');
            resu2 =  validate_pwd('password', 'error-pwd-patient');
            resu3 = validate_confpwd('confirm_password', 'error-confpwd-patient');
            //alert (resu +','+resu1+','+resu2+','+resu3);
            
            var text = "<?php echo  trans('confirm_inscription')  ?>";
            if ((resuTypeUser==false && 
            resuSexe==false && 
            resuEtude==false && 
            resuName==false && 
            resufirstname==false && 
            resuPays==false && 
            resuVille==false && 
            resuRue==false && 
            resuCodepostal==false &&
            resuEmail==false && 
            resuCondition==false &&
            //resu==false && 
            resu1==false && 
            resu2==false && 
            resu3==false) 
            || 
            (resuTypeUser==false || 
            resuSexe==false || 
            resuEtude==false || 
            resuName==false || 
            resufirstname==false || 
            resuPays==false || 
            resuVille==false || 
            resuRue==false || 
            resuCodepostal==false ||  
            resuEmail==false || 
            resuCondition==false || 
            //resu==false || 
            resu1==false || 
            resu2==false || 
            resu3==false)){
                alert ("<?php echo  trans('invalid_champ')  ?>");
                return false;
            }
    	  
        }else{
            
            resu = validate_proof_files("#rib-to-dropbox-patient", "#label-upload-rib-patient", "#formSubmit", '<?php echo trans('upload_copie_RIB') ;?> <span style="color:red;">*');
            resu1 = validate_telephone('telephone-patient', 'error-telephone-patient');
            resu2 =  validate_pwd('password', 'error-pwd-patient');
            resu3 = validate_confpwd('confirm_password', 'error-confpwd-patient');
            resu4=validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');
            resu5 =validationBic();            
		    resuName_bank = validate_standart("error-name_bank","name_bankPaiementFirst");
            //alert (resu +','+resu1+','+resu2+','+resu3);
            
            var text = "<?php echo  trans('confirm_inscription')  ?>";
            if (
                (resuTypeUser==false && 
                resuSexe==false && 
                resuEtude==false && 
                resuName==false && 
                resufirstname==false && 
                resuPays==false && 
                resuVille==false && 
                resuRue==false && 
                resuCodepostal==false && 
                resuName_bank==false && 
                resuEmail==false && 
                resuCondition==false &&
                resu==false && 
                resu1==false && 
                resu2==false && 
                resu3==false && 
                resu4==false && 
                resu5==false) 
                ||
                (resuTypeUser==false || 
                resuSexe==false || 
                resuEtude==false || 
                resuName==false || 
                resufirstname==false || 
                resuPays==false || 
                resuVille==false || 
                resuRue==false || 
                resuCodepostal==false || 
                resuName_bank==false || 
                resuEmail==false || 
                resuCondition==false || 
                resu==false || 
                resu1==false || 
                resu2==false || 
                resu3==false || 
                resu4==false || 
                resu5==false)){
                alert ("<?php echo  trans('invalid_champ')  ?>");
                return false;
            }
        }
        
		
	return confirm(text);
    }
    function confirmation_mail_arc() {
        var resuMail =  validate_adresse_mail_arcs('error-adresse_mail_arcs', 'adresse_mail_arcs');
        if (resuMail==false) {
            return false;
        }
        return confirm(text);
    }
    function validate_adresse_mail_arcs(label_error, champ){
        var email_value = $("#" + champ).val();
        var ok = false;
        var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        if (email_value!='') {
            
            if(!regex.test(email_value))
            {
                if(email_value.length > 0)
                {
                    $("#" + label_error).html("<?php echo trans('email_msg_valide') ?>");
                    $("#formSubmit").attr("disabled", "disabled");
                    ok = false;
                    
                }
                else
                {
                    $("#" + label_error).html("");
                    $("#formSubmit").removeAttr("disabled");
                    ok = false;
                }
            }
            else
            {
                $("#" + label_error).html("");
                $("#formSubmit").removeAttr("disabled");
                ok = true;
            }
        }else{
            $("#" + label_error).html("<?php echo trans('error-champ-vide') ?>");
            $("#formSubmit").attr("disabled", "disabled");
            ok = false;
        }
		return ok;
    }
    function confirmation_arc() {
    	//var resu = false;
		//var resu1 = false;
		var resu2 = false;
		//resu = validate_proof_files("#rib-to-dropbox-patient", "#label-upload-rib-patient", "#formSubmit", '< ?php echo tr ans('upload_copie_RIB');?> <span style="color:red;">*');
		//resu1 = validate_telephone('telephone-patient', 'error-telephone-patient');
		resu2 =  validate_pwd('password_arcs', 'error-pwd-arc');
		resu3 = validate_confpwd_arc('confirm_password_arcs', 'error-confpwd-arc');
        var resunom = validate_standart('error-nom_arcs', 'nom_arcs');
        var resuprenom = validate_standart('error-prenom_arcs', 'prenom_arcs');
        var condition= validate_condition_generale('error-condition2', 'condition_generale2');
		//alert (resu +','+resu1+','+resu2+','+resu3);
		
		var text = "<?php echo  trans('confirm_inscription')  ?>";
		if ((condition==false && resunom==false && resuprenom==false && resu2==false && resu3==false) || (condition==false || resunom==false || resuprenom==false || resu2==false || resu3==false)){
			alert ("<?php echo  trans('invalid_champ')  ?>");
			return false;
		}
	return confirm(text);
    }

    function getfiles(cnt,justificatif){
           // alert(cnt)
            document.getElementById(justificatif+cnt).click();
           
            
        }
        function getFileInfo(cnt,selectfile_id,justificatif){
        	 var fileInput = document.getElementById (justificatif+cnt);

             var message = "";
             if ('files' in fileInput) {
                 if (fileInput.files.length == 0) {
                     message = "Please browse for one or more files.";
                 } else {
                     for (var i = 0; i < fileInput.files.length; i++) {
                        
                         var file = fileInput.files[i];
                         if ('name' in file) {
                             message += file.name ;
                         }
                         else {
                             message += file.fileName;
                         }
                         if ('size' in file) {
                             message += " <br>" + (file.size/1000000).toFixed(2) + " MB";
                         }
                         else {
                             message += "<br> " + (file.fileSize/1000000).toFixed(2)+ " MB";
                         }
                         if ('mediaType' in file) {
                             message += " - type: " + file.mediaType;
                         }
                     }
                 }
             } 
             else {
                 if (fileInput.value == "") {
                     message += "Please browse for one or more files.";
                     message += "<br />Use the Control or Shift key for multiple selection.";
                 }
                 else {
                     message += "Your browser doesn't support the files property!";
                     message += "<br />The path of the selected file: " + fileInput.value;
                 }
             }
            // alert(message);
            document.getElementById(selectfile_id+cnt).value = message;
        }
        //Get etude ajouté by Bruce 03022022
        function changeEtude() {
            $("#error-etude-patient").html("");
            $("#formSubmit").removeAttr("disabled");
            var codeEtude = $('#codeEtude').val();
            var rib = $('#input-rib-paiement-patient').val();
            var max_length=25;
            $.ajax({
                type:'POST',
                url:"<?php echo site_url('dashboard/getEtudebyCode');?>",
                data:{'codeEtude':codeEtude},
                success:function(datas){
                    
                    var data= JSON.parse(datas);
                    //console.log(data);
                    if (data.status==true) {
                        
                        /* fiche 145 */
                        //$("#telephone-patient").attr("maxlength", data.etude.nombrePhone);
                        $("#paysEtude").val(data.etude.pays);          
                        $("#id_etude").val(data.etude.id);
                        $("#id_devise").val(data.etude.idDevise);
                        
                        /* fiche 145 */
                        //$("#id_pays_rib").text(data.etude.symboleRib);
                        var symboleRIB = data.etude.symbole_RIB;
                        setCountrySelectBySymbol(symboleRIB);
                        updateFieldLengths();
                        
                        //$("#input-rib-paiement-patient").attr("maxlength", data.etude.nombreRib);
                        //$("#bicPaiementFirst").attr("maxlength", data.etude.nombreBic);
                        //$('#input-rib-paiement-patient').val(rib.substring(0, parseInt(data.etude.nombreRib)));
                        //$("#symboleRibCurrent").val(data.etude.symboleRib);
                        //$("#nombreRibCurrent").val(data.etude.nombreRib);
                        //$("#nombreBicCurrent").val(data.etude.nombreBic);
                        //$("#nombrePhoneCurrent").val(data.etude.nombrePhone);
                       /* if (data.etude.idDevise==1) {
                            if (parseInt(data.etude.id)==142 || parseInt(data.etude.id)==144) {
                                max_length=14;
                                $("#id_pays_rib").text("BE");
                                $("#input-rib-paiement-patient").attr("maxlength", max_length);
                                $('#input-rib-paiement-patient').val(rib.substring(0, 14));
                                $("#symboleRibCurrent").val("BE");
                            }else{
                                if (data.etude.pays) {
                                    if (data.etude.pays=="espagne" || data.etude.pays=="Espagne" || data.etude.pays=="ESPAGNE") {
                                        $("#id_pays_rib").text("ES");
                                        max_length=22;
                                        $("#input-rib-paiement-patient").attr("maxlength", max_length);
                                        $('#input-rib-paiement-patient').val(rib.substring(0, 22));
                                        $("#symboleRibCurrent").val("ES");
                                    }else if (data.etude.pays=="allemagne" || data.etude.pays=="Allemagne" || data.etude.pays=="ALLEMAGNE") {
                                                                                
                                        $("#id_pays_rib").text("DE");
                                        max_length=20;
                                        $("#input-rib-paiement-patient").attr("maxlength", max_length);
                                        $('#input-rib-paiement-patient').val(rib.substring(0, 20));
                                        $("#symboleRibCurrent").val("DE");
                                    
                                    }else{
                                        $("#id_pays_rib").text("FR");
                                        $("#input-rib-paiement-patient").attr("maxlength", max_length);
                                        $("#symboleRibCurrent").val("FR");
                                    }                            
                                }else{
                                    $("#id_pays_rib").text("FR");
                                    $("#input-rib-paiement-patient").attr("maxlength", max_length);
                                    $("#symboleRibCurrent").val("FR");
                                }

                            }
                            
                        }else{
                            $("#symboleRib").text(data.etude.symbole_rib);
                            $("#input-rib-paiement-patient").attr("maxlength", max_length);
                            $("#symboleRibCurrent").val(data.etude.symbole_rib);
                        }*/

                        $("#error-etude-patient").hide();
                        $("#formSubmit").removeAttr("disabled"); 
                        
                        /* var id='input-rib-paiement-patient';
                        var label_error='error-rib-patient';
                        var hidden_value='rib-hidden-value-patient';
                        var rib_value       = $("#" + id).val();
                        var ok = false;
                        if (rib_value!="") {
                                   
                        var pays = $("#paysEtude").val();          
                        var idEtude = $("#id_etude").val();
                        var id_devise= $("#id_devise").val();
                        var symboleRibCurrent=$("#symboleRibCurrent").val(); */

                        /* fiche 145 */
                        /* if(rib_value.length === parseInt(data.etude.nombreRib) ) { 
                        var rib_v = rib_value.match(/[a-zA-Z]/g);
                            if (rib_v) {
                                if (rib_v.length != parseInt(data.etude.nombreRib)) {
                                    $("#" + hidden_value).val(data.etude.symboleRib+rib_value);
                                    $("#formSubmit").removeAttr("disabled");
                                    $("#error-rib-patient").hide();
                                    ok= true;
                                }                                
                            }else{
                                $("#" + hidden_value).val(data.etude.symboleRib+rib_value);
                                $("#formSubmit").removeAttr("disabled");
                                $("#error-rib-patient").hide();
                                ok= true;
                            } 
                        }  */
                        /*if (id_devise==1) {
                                        if (parseInt(idEtude)==142 || parseInt(idEtude)==144) {
                                            $("#input-rib-paiement-patient").attr("maxlength", "14");
                                            if(rib_value.length === 14 ) { 
                                            var rib_v = rib_value.match(/[a-zA-Z]/g);
                                                if (rib_v) {
                                                    if (rib_v.length != 14) {
                                                        $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                                                        $("#formSubmit").removeAttr("disabled");
                                                        $("#error-rib-patient").hide();
                                                        ok= true;
                                                    }                                
                                                }else{
                                                    $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                                                    $("#formSubmit").removeAttr("disabled");
                                                    $("#error-rib-patient").hide();
                                                    ok= true;
                                                } 
                                            }                        
                                        }else if (pays=="espagne" || pays=="Espagne" || pays=="ESPAGNE") {
                                            $("#input-rib-paiement-patient").attr("maxlength", "22");
                                            if(rib_value.length === 22 ) {
                                                var rib_v = rib_value.match(/[a-zA-Z]/g);
                                                if (rib_v) {
                                                    if (rib_v.length != 22) {
                                                        $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                                                        $("#formSubmit").removeAttr("disabled");
                                                        $("#error-rib-patient").hide();
                                                        ok= true;
                                                    }
                                                    
                                                }else{
                                                    $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                                                    $("#formSubmit").removeAttr("disabled");
                                                    $("#error-rib-patient").hide();
                                                    ok= true;
                                                }                
                                            }
                                        
                                        }else if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
                                            $("#input-rib-paiement-patient").attr("maxlength", "20");
                                            if(rib_value.length === 20 ) {
                                                
                                                var rib_v = rib_value.match(/[a-zA-Z]/g);
                                                if (rib_v) {
                                                    if (rib_v.length != 20) {
                                                        $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                                                        $("#formSubmit").removeAttr("disabled");
                                                        $("#error-rib-patient").hide();
                                                        ok= true;
                                                    }
                                                    
                                                }else{
                                                    $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                                                    $("#formSubmit").removeAttr("disabled");
                                                    $("#error-rib-patient").hide();
                                                    ok= true;
                                                }                 
                                            }
                                        
                                        }else{
                                            $("#input-rib-paiement-patient").attr("maxlength", "25");
                                            if(rib_value.length === 25 ) {
                                                
                                                var rib_v = rib_value.match(/[a-zA-Z]/g);
                                                if (rib_v) {
                                                    if (rib_v.length != 25) {
                                                        $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                                                        $("#formSubmit").removeAttr("disabled");
                                                        $("#error-rib-patient").hide();
                                                        ok= true; 
                                                    }
                                                    
                                                }else{
                                                    $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                                                    $("#formSubmit").removeAttr("disabled");
                                                    $("#error-rib-patient").hide();
                                                    ok= true; 
                                                }                
                                            }
                                        }
                                    }else{
                                        $("#input-rib-paiement-patient").attr("maxlength", "25");
                                        if(rib_value.length === 25 ) {
                                            
                                            var rib_v = rib_value.match(/[a-zA-Z]/g);
                                            if (rib_v) {
                                                if (rib_v.length != 25) {
                                                    $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                                                    $("#formSubmit").removeAttr("disabled");
                                                    $("#error-rib-patient").hide();
                                                    ok= true;
                                                }
                                                
                                            }else{
                                                $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                                                $("#formSubmit").removeAttr("disabled");
                                                $("#error-rib-patient").hide();
                                                ok= true;
                                            }
                                        }
                                    }*/
                                    /* if (ok == false	){ */
                                    //console.log(statuRib);
                                    /* $("#error-rib-patient").show();
                                    $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('nombrerib_error1') ; ?>"+" "+ data.etude.nombreRib +" "+"<?php echo trans('nombrerib_error2') ; ?>"+" "+"</span>");
                    */
                                    /*if (id_devise==1) {
                                        if (parseInt(idEtude)==142 || parseInt(idEtude)==144) {
                                                $("#" + label_error).html("<span style='color:red!important;'>< ?php echo tra ns('14chiffres'); ?></span>");                          
                                            }else if (pays=="espagne" || pays=="Espagne" || pays=="ESPAGNE") {
                                                $("#" + label_error).html("<span style='color:red!important;'>< ?php echo tra ns('22chiffres'); ?></span>");
                                            }else if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
                                                $("#" + label_error).html("<span style='color:red!important;'>< ?php echo tra ns('20chiffres'); ?></span>");
                                        }else{                        
                                                $("#" + label_error).html("<span style='color:red!important;'>< ?php echo tr ans('25chiffres'); ?></span>");
                                            }
                                        }else{
                                            $("#" + label_error).html("<span style='color:red!important;'>< ?php echo t rans('25chiffres'); ?></span>");
                                        }*/
                                    
                                /* $("#formSubmit").attr("disabled", "disabled");
                                    
                                }
                        } 
                        validationBic(); */
                    }else{
                        $("#error-etude-patient").html("<?php echo trans('code_etude_inexistant') ;?>");
                        $("#error-etude-patient").show();
                        $("#formSubmit").attr("disabled", "disabled");
                    }
                    
                    
                                      
                }
            });
        }
   function insertAdresse(){
       var pays=$('#pays').val();
       var ville=$('#ville').val();
       var rue=$('#rue').val();
       $('#adresse-patient').val(rue+', '+ville+', '+pays);
   }
      //desactive input adresse add by Bruce 03052022   
function DesactiverAdresse(active){	  
	document.getElementById("adresse-patient").disabled = active; 
		
}
function validationBic()
    {   
        var pays =$("#paysEtude").val();
        
        /* fiche 145 */
        //var maxlengthBic=$("#nombreBicCurrent").val();

        var paysConditions = <?php echo json_encode($paysConditions); ?>;

        var selectedId = document.getElementById('idcodepaysFirst').value;
        
        var conditions = paysConditions[selectedId];
        var maxlengthBic = conditions ? conditions.nombre_BIC : 0;
        //console.log('bic',maxlengthBic);
        var ok = false;
       /* if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
            maxlengthBic=11;
        }*/
        $("#bicPaiementFirst").attr("maxlength", maxlengthBic);
        var bicValue = $("#bicPaiementFirst").val();
        if (bicValue.length===parseInt(maxlengthBic)) {
            $("#error-bic-patient").css("display","none");
            $("#formSubmit").removeAttr("disabled");
            ok=true;
        }
        

        if (ok==false) {
            $("#formSubmit").attr("disabled", "disabled");
            $("#error-bic-patient").css("display","none");
            $("#error-bic-patient").css("display","block");
            const element = document.querySelector('#error-rib-patient');
            const elementbic = document.querySelector('#error-bic-patient');

            const display = element.style.display;
            if(display==="none"){
                elementbic.setAttribute("class", "col-xs-offset-6");
            }else{
                elementbic.setAttribute("class", "col-xs-6");
            }
            $("#error-bic-patient").html("<span style='color:red!important;'><?php echo trans('nombrebic_error1') ; ?>"+" "+ maxlengthBic +" "+"<?php echo trans('nombrebic_error2') ; ?>"+" "+"</span>");
           
            /*if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
             	$("#error-bic-patient").html("<span style='color:red!important;'>< ?php echo tra ns('11bichiffres'); ?></span>");
            }else{                 
             	$("#error-bic-patient").html("<span style='color:red!important;'>< ?php echo tra ns('8bichiffres'); ?></span>");
            }*/
            
            
        }
        return ok;
    }
    
    function validationRole(error_label,champ,idformSubmit){
        var ok = false        

        if ($("#"+champ).val() != '' && $("#"+champ).val()!= null){
            $("#"+error_label).html("");
            $("#"+idformSubmit).removeAttr("disabled");
            ok = true;
        }else{

            $("#"+error_label).html("<?php echo trans('error-champ-vide') ?>");
            $("#"+idformSubmit).attr("disabled", "disabled");
            ok = false;
        }
            
        return ok;  
    }
    function validate_standart_pharma(error_label,champ,idformSubmit)
    {
        var ok = false;        
        
        if ($('#'+champ).val()!=''){

            $("#"+error_label).html("");
            $("#"+idformSubmit).removeAttr("disabled");
            ok = true;

        }else{

            $("#"+error_label).html("<?php echo trans('error-champ-vide') ?>");
            $("#"+idformSubmit).attr("disabled", "disabled");
            ok = false;
        }
       
		return ok;
    }
    function validate_sexe_pharma(idformSubmit)
    {
        var ok = false;        
            
        if ($('#sexe_pharma_m').prop('checked') || $('#sexe_pharma_f').prop('checked')){

            $("#error-sexe_pharma").html("");
            $("#"+idformSubmit).removeAttr("disabled");
            ok = true;

        }else{

            $("#error-sexe_pharma").html("<?php echo trans('error-champ-vide') ?>");
            $("#"+idformSubmit).attr("disabled", "disabled");
            ok = false;
        }
       
		return ok;
    }
    function validate_email_pharma(id, label_error,idformSubmit)
    {
        var email_value = $("#" + id).val();
        var ok = false;
        var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        if (email_value!='') {
            
            if(!regex.test(email_value))
            {
                if(email_value.length > 0)
                {
                    $("#" + label_error).html("<?php echo trans('email_msg_valide') ?>");
                    $("#"+idformSubmit).attr("disabled", "disabled");
                    ok = false;
                    
                }else{
                    $("#" + label_error).html("");
                    $("#"+idformSubmit).removeAttr("disabled");
                    ok = false;
                }
            }else{
                $("#" + label_error).html("");
                $("#"+idformSubmit).removeAttr("disabled");
                ok = true;
            }
        }else{
            $("#" + label_error).html("<?php echo trans('error-champ-vide') ?>");
            $("#"+idformSubmit).attr("disabled", "disabled");
            ok = false;
        }
		return ok;
    }
    
    
   function insertAdressePharma(){
       var pays=$('#pays-pharma').val();
       var ville=$('#ville-pharma').val();
       var rue=$('#rue-pharma').val();
       $('#adresse-pharma').val(rue+', '+ville+', '+pays);
   }
      //desactive input adresse add by Bruce 03052022   
    function DesactiverAdressePharma(active){	  
        document.getElementById("adresse-pharma").disabled = active; 
            
    }
   function validate_telephone_pharma(id, label_error,idformSubmit)
    {
        var telephone_value = $("#" + id).val();
        
        var is_telephone_numeric = $.isNumeric(telephone_value);
        var ok = false;
        if (telephone_value!='') {
            if(is_telephone_numeric == false)
            {                
                $("#" + label_error).html("<?php echo trans('error_msg_numeric') ?>");                   
                $("#"+idformSubmit).attr("disabled", "disabled");
                ok = false;                
                
            }else{
                $("#" + label_error).html("");
                $("#"+idformSubmit).removeAttr("disabled");
                ok = true;
            }
        }else{
            $("#" + label_error).html("<?php echo trans('error-champ-vide') ?>");
            $("#"+idformSubmit).attr("disabled", "disabled");
            ok = false;
        }
		return ok;
    }

    function validate_pwd_pharma(id,label_error,hidden_value,idformSubmit)
    {
        
        var str       = $("#" + id).val();
        var ok = false;
        if ( (str.length >=6 && str.match(/[a-z]/g)!= null ) && (str.match(/[A-Z]/g)!= null ) && (str.match(/[0-9]/g)!= null ) && (str.match( /[^a-zA-Z\d]/g)!= null)){
            $("#" + label_error).html("<p style='color:green'><?php echo trans('strong_password') ; ?></p>");
            ok = true;
        }else{
            
            $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('msg_pwd_control') ; ?></span>");
        }
        
        return ok;
    } 

    function validate_confpwd_pharma(id,label_error,hidden_value,idformSubmit){
        var confirm_passwd = $("#" + id).val();
        var passwd= document.getElementById("password-pharma").value;
        var ok = true;
        //alert(passwd +' '+confirm_passwd);

        if(passwd != "" && confirm_passwd != ""){
            if (passwd != confirm_passwd) {
                $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('msg_pwd_diff') ; ?></span>");
                ok = false;
            } else {
                $("#" + label_error).html("");
                
            }
        }else{
            if (confirm_passwd != "") {            
                $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('msg_pwd_diff') ; ?></span>");
                ok = false;
            }else{            
                $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('error-champ-vide') ; ?></span>");
                ok = false;
            }
        }
        return ok;
    }
    function validate_condition_generale_pharma(error_label,champ,idformSubmit)
    {
        var ok = false;        
            console.log($('#'+champ).prop('checked'));
        if ($('#'+champ).prop('checked')){

            $("#"+error_label).html("");
            $("#"+idformSubmit).removeAttr("disabled");
            ok = true;

        }else{
            console.log('er');
            $("#"+error_label).html("<?php echo trans('error-champ-vide') ?>");
            $("#"+idformSubmit).attr("disabled", "disabled");
            ok = false;
        }
       
		return ok;
    }
    
    function Afficher_pharma(){ 
        var input = document.getElementById("password-pharma"); 
        
        if (input.type === "password"){ 
            input.type = "text"; 
            $("#eye_pharma").html('<i class="fa fa-eye" style="color:gray;" onclick="Afficher_pharma()"></i>');

        }else{ 
            input.type = "password"; 
            $("#eye_pharma").html('<i class="fa fa-eye-slash" style="color:gray;" onclick="Afficher_pharma()"</i>');

        } 
    } 
    function Afficher_conf_pharma(){ 

        var input = document.getElementById("confirm_password-pharma"); 
        
        if (input.type === "password"){ 
            input.type = "text"; 
            $("#eye_conf_pharma").html('<i class="fa fa-eye" style="color:gray;" onclick="Afficher_conf_pharma()"></i>');

        }else{ 
            input.type = "password"; 
            $("#eye_conf_pharma").html('<i class="fa fa-eye-slash" style="color:gray;" onclick="Afficher_conf_pharma()"</i>');

        } 
    } 
    function confirmationPharma() {
    	
		var resuRole = validationRole('error-role-pharma','role-pharma','formSubmitPharma');
		var resuSexe = validate_sexe_pharma('formSubmitPharma');
		var resuEtude = validate_standart_pharma('error-name_pharma','nom_pharma','formSubmitPharma');
		var resuName = validate_standart_pharma('error-firstname_pharma','prenom_pharma','formSubmitPharma');        
        var resuEmail =validate_email_pharma('email-pharma', 'error-email-pharma');
        var resuTel =validate_telephone_pharma('telephone-pharma', 'error-telephone-pharma','formSubmitPharma');
        var resuPays = validate_standart_pharma("error-pays-pharma","pays-pharma",'formSubmitPharma');
		var resuVille = validate_standart_pharma("error-ville-pharma","ville-pharma",'formSubmitPharma');
		var resuRue = validate_standart_pharma("error-rue-pharma","rue-pharma",'formSubmitPharma');
		var resuCodepostal = validate_standart_pharma("error-codepostal-pharma","codepostal-pharma",'formSubmitPharma');
        var resuPwd =  validate_pwd_pharma('password-pharma', 'error-pwd-pharma');
        var resuConfpwd = validate_confpwd_pharma('confirm_password-pharma', 'error-confpwd-pharma');
        var resuCond = validate_condition_generale_pharma('error-condition-pharma', 'condition_generale-pharma','formSubmitPharma');
        
        var text = "<?php echo  trans('confirm_inscription')  ?>";
		if ((resuCond==false && resuConfpwd==false && resuPwd==false && resuCodepostal==false && resuRue==false && resuVille==false && resuPays==false && resuTel==false && resuEmail==false && resuName==false && resuEtude==false && resuRole==false) || 
            (resuCond==false || resuConfpwd==false || resuPwd==false || resuCodepostal==false || resuRue==false || resuVille==false || resuPays==false || resuTel==false || resuEmail==false || resuName==false || resuEtude==false || resuRole==false)){
			alert ("<?php echo  trans('invalid_champ')  ?>");
			return false;
		}
	return confirm(text);
    }
 

  function updateFieldLengths() {
        // Récupère les IDs des pays sélectionnés
        var selectedIdPatient = document.getElementById('idcodepaysFirst').value;

        console.log("Pays patient :", selectedIdPatient);

        // Récupère les données des conditions de pays depuis PHP
        var paysConditions = <?php echo json_encode($paysConditions); ?>;
        console.log("Conditions pays :", paysConditions);

        // Cherche les conditions pour chaque pays sélectionné
        var conditionsPatient = paysConditions[selectedIdPatient];

        console.log("Conditions patient :", conditionsPatient);

        // --- Application des conditions pour le patient ---
        if (conditionsPatient) {
            document.getElementById('input-rib-paiement-patient').setAttribute('maxlength', conditionsPatient.nombre_RIB);
            document.getElementById('bicPaiementFirst').setAttribute('maxlength', conditionsPatient.nombre_BIC);
            document.getElementById('telephone-patient').setAttribute('maxlength', conditionsPatient.nombre_Tel);
        }

    }

    // Écouteurs pour les changements de pays
    document.getElementById('idcodepaysFirst').addEventListener('change', updateFieldLengths);

    // Initialisation lors du chargement de la page
    updateFieldLengths();


</script>
   <!-- fiche 145 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>    
<script>
    /* =========================
    CONFIG
    ========================= */
    var OCR_RIB_ENDPOINT = "/python-api/ocr/multiple-public";

    /* =========================
    LOADING
    ========================= */
    function showLoading(message) {
        var overlay = document.getElementById("loading-overlay");
        if (!overlay) return;

        overlay.innerHTML = message || "Traitement en cours...";
        overlay.style.display = "block";
    }

    function hideLoading() {
        var overlay = document.getElementById("loading-overlay");
        if (!overlay) return;

        overlay.style.display = "none";
    }

    function forceHideLoading() {
        try {
            hideLoading();
        } catch (e) {
            console.warn("hideLoading error :", e);
        }

        try {
            if (window.jQuery && $("#exampleModal").length) {
                $("#exampleModal").modal("hide");
            }
        } catch (e) {
            console.warn("Modal hide error :", e);
        }

        document.querySelectorAll(".modal-backdrop").forEach(function (el) {
            el.remove();
        });

        document.body.classList.remove("modal-open");
        document.body.style.removeProperty("padding-right");
        document.body.style.removeProperty("overflow");

        document.querySelectorAll(".modal").forEach(function (modal) {
            modal.classList.remove("in", "show");
            modal.style.display = "none";
            modal.setAttribute("aria-hidden", "true");
        });
    }

    /* =========================
    OCR NORMALIZATION
    ========================= */
    function normalizeOcrResult(rawResult) {
        var result = rawResult;

        if (typeof result === "string") {
            try {
                result = JSON.parse(result);
            } catch (e) {
                console.warn("Impossible de parser result JSON :", e);
            }
        }

        if (Array.isArray(result)) {
            return result;
        }

        if (result && typeof result === "object" && Array.isArray(result.result)) {
            return result.result;
        }

        return [];
    }

    /* =========================
    OCR EXTRACTION
    ========================= */
    function extractIbanRibBic(ocrItems) {
        var items = Array.isArray(ocrItems) ? ocrItems : [];
        var joinedText = items.map(function (item) {
            return item && item.text ? String(item.text).trim() : "";
        }).join(" ").toUpperCase();

        var results = {
            iban: [],
            codepays: [],
            rib: [],
            bic: []
        };

        // 1) IBAN : chercher juste après le mot IBAN
        for (var i = 0; i < items.length; i++) {
            var txt = items[i] && items[i].text ? String(items[i].text).trim().toUpperCase() : "";

            if (txt === "IBAN" && items[i + 1] && items[i + 1].text) {
                var ibanCandidate = String(items[i + 1].text).toUpperCase().replace(/[\s\r\n-]/g, "");
                if (/^[A-Z]{2}\d{2}[A-Z0-9]{10,30}$/.test(ibanCandidate)) {
                    results.iban.push(ibanCandidate);
                    results.codepays.push(ibanCandidate.slice(0, 2));
                    results.rib.push(ibanCandidate.slice(2));
                }
            }
        }

        // 2) fallback IBAN si besoin
        if (results.iban.length === 0) {
            var ibanMatches = joinedText.match(/\b[A-Z]{2}\d{2}[A-Z0-9]{10,30}\b/g) || [];
            ibanMatches.forEach(function (iban) {
                results.iban.push(iban);
                results.codepays.push(iban.slice(0, 2));
                results.rib.push(iban.slice(2));
            });
        }

        // 3) BIC : chercher juste après le mot BIC
        for (var j = 0; j < items.length; j++) {
            var txt2 = items[j] && items[j].text ? String(items[j].text).trim().toUpperCase() : "";

            if (txt2 === "BIC" && items[j + 1] && items[j + 1].text) {
                var bicCandidate = String(items[j + 1].text).toUpperCase().replace(/[\s\r\n-]/g, "");
                if (/^[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}(?:[A-Z0-9]{3})?$/.test(bicCandidate)) {
                    results.bic.push(bicCandidate);
                }
            }
        }

        // 4) fallback BIC si besoin
        if (results.bic.length === 0) {
            var bicMatches = joinedText.match(/\b[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}(?:[A-Z0-9]{3})?\b/g) || [];
            var bicBlacklist = ["BANCAIRE", "DOMICILIATION", "IDENTITE", "TITULAIRE", "BENEFICIAIRE"];

            bicMatches.forEach(function (bic) {
                if (bicBlacklist.indexOf(bic) === -1) {
                    results.bic.push(bic);
                }
            });
        }

        results.iban = Array.from(new Set(results.iban));
        results.codepays = Array.from(new Set(results.codepays));
        results.rib = Array.from(new Set(results.rib));
        results.bic = Array.from(new Set(results.bic));

        return results;
    }

    /* =========================
    DOM HELPERS
    ========================= */
    function setCountrySelectBySymbol(symbol) {
        var select = document.getElementById("idcodepaysFirst");
        if (!select || !symbol) return;

        symbol = String(symbol).trim().toUpperCase();

        var matchedValue = null;
        for (var i = 0; i < select.options.length; i++) {
            var optionText = String(select.options[i].text || "").trim().toUpperCase();
            if (optionText === symbol) {
                matchedValue = select.options[i].value;
                break;
            }
        }

        if (matchedValue !== null) {
            select.value = matchedValue;
            select.dispatchEvent(new Event("change", { bubbles: true }));
        } else {
            console.warn("Code pays non trouvé dans le select :", symbol);
        }
    }

    function setHiddenRibValue(ribValue) {
        var hidden = document.getElementById("rib-hidden-value-patient");
        if (!hidden) return;

        hidden.value = ribValue || "";
    }

    function fillRibFields(results) {
        var selectPays = document.getElementById("idcodepaysFirst");
        var inputRib = document.getElementById("input-rib-paiement-patient");
        var inputBic = document.getElementById("bicPaiementFirst");

        if (results.codepays && results.codepays.length > 0) {
            setCountrySelectBySymbol(results.codepays[0]);
        }

        if (inputRib && results.rib && results.rib.length > 0) {
            inputRib.value = results.rib[0];
            inputRib.dispatchEvent(new Event("input", { bubbles: true }));
            inputRib.dispatchEvent(new Event("change", { bubbles: true }));

            // champ caché = même valeur que champ visible
            setHiddenRibValue(results.rib[0]);
        }

        if (inputBic && results.bic && results.bic.length > 0) {
            inputBic.value = results.bic[0];
            inputBic.dispatchEvent(new Event("input", { bubbles: true }));
            inputBic.dispatchEvent(new Event("change", { bubbles: true }));
        }

        console.log("Valeurs injectées :", {
            codePays: results.codepays && results.codepays.length > 0 ? results.codepays[0] : "",
            ribVisible: inputRib ? inputRib.value : "",
            bicVisible: inputBic ? inputBic.value : "",
            ribHidden: document.getElementById("rib-hidden-value-patient")
                ? document.getElementById("rib-hidden-value-patient").value
                : ""
        });
    }


    async function convertPdfToImages(file) {
        if (!window.pdfjsLib) {
            throw new Error("pdf.js n'est pas chargé.");
        }

        pdfjsLib.GlobalWorkerOptions.workerSrc =
            "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js";

        const arrayBuffer = await file.arrayBuffer();
        const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
        const outputFiles = [];

        // si tu veux seulement la première page, on s'arrête à 1
        const maxPages = 1;

        for (let pageNum = 1; pageNum <= Math.min(pdf.numPages, maxPages); pageNum++) {
            const page = await pdf.getPage(pageNum);
            const viewport = page.getViewport({ scale: 2 });

            const canvas = document.createElement("canvas");
            const context = canvas.getContext("2d");
            canvas.width = viewport.width;
            canvas.height = viewport.height;

            await page.render({
                canvasContext: context,
                viewport: viewport
            }).promise;

            const blob = await new Promise((resolve) => {
                canvas.toBlob((blob) => {
                    resolve(blob);
                }, "image/jpeg", 0.95);
            });

            const imageFile = new File(
                [blob],
                file.name.replace(/\.pdf$/i, "") + "-page-" + pageNum + ".jpg",
                { type: "image/jpeg" }
            );

            outputFiles.push(imageFile);
        }

        return outputFiles;
    }
    /* =========================
    OCR REQUEST
    ========================= */
    async function handleFileUpload(fileInput) {
        try {
            forceHideLoading();
            showLoading("Traitement des données...");

            var file = fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
            if (!file) {
                forceHideLoading();
                return;
            }

            var filesToSend = [];

            if (file.type === "application/pdf" || /\.pdf$/i.test(file.name)) {
                filesToSend = await convertPdfToImages(file);
            } else {
                filesToSend = [file];
            }

            var formData = new FormData();

            filesToSend.forEach(function (f) {
                formData.append("attachments[]", f);
            });

            formData.append("lang", "fr");
            formData.append("patients", "patients");

            var response = await fetch(OCR_RIB_ENDPOINT, {
                method: "POST",
                headers: {
                    "Accept": "application/json"
                },
                body: formData,
                credentials: "same-origin"
            });

            var rawResponseText = await response.text();
            console.log("Réponse brute OCR :", rawResponseText);

            if (!response.ok) {
                console.error("Réponse serveur non OK :", response.status, rawResponseText);
                alert("Erreur lors de l'extraction OCR.");
                return;
            }

            var responseJson;
            try {
                responseJson = JSON.parse(rawResponseText);
            } catch (e) {
                console.error("La réponse n'est pas un JSON valide :", rawResponseText);
                alert("Le serveur OCR a renvoyé une réponse invalide.");
                return;
            }

            var ocrItems = normalizeOcrResult(responseJson.result);
            console.log("OCR brut :", ocrItems);

            var results = extractIbanRibBic(ocrItems);
            console.log("Résultats RIB :", results);

            fillRibFields(results);
        } catch (error) {
            console.error("Erreur OCR RIB :", error);
            alert("Erreur lors du traitement du fichier.");
        } finally {
            forceHideLoading();
        }
    }

    /* =========================
    BIND FILE INPUT
    ========================= */
    function bindRibCreateInput() {
        $(document)
            .off("change.ribcreate", ".rib-to-create")
            .on("change.ribcreate", ".rib-to-create", async function () {
                if (!this.files || this.files.length === 0) {
                    return;
                }

                await handleFileUpload(this);
            });
    }

    /* =========================
    HIDDEN FIELD SYNC
    ========================= */
    function bindManualRibSync() {
        $(document)
            .off("input.ribsync change.ribsync", "#input-rib-paiement-patient")
            .on("input.ribsync change.ribsync", "#input-rib-paiement-patient", function () {
                setHiddenRibValue(this.value || "");
            });
    }

    /* =========================
    INIT
    ========================= */
    $(function () {
        bindRibCreateInput();
        bindManualRibSync();
    });
</script>

</body>

</html>
