<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Pharmaspecific | Remboursement patients - Login</title>
    <style>
        @font-face {
            font-family: Calibri;
        }
    </style>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRA&libraries=places,geometry&sensor=true" async defer></script>
   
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
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- Google Font -->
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

<body class="hold-transition login-page">
<header class="main-header" style="background-color:#6E0095!important;">
    <nav class="navbar navbar-static-top">
        <div class="container">
            <div class="navbar-header">
                <a href="" class="navbar-brand"><img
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
                        <a href="<?php echo site_url("users/createUser"); ?>" class="custom_class_ahref">
                            <?php echo trans('title_registration') ; ?>
                        </a>
                    </li>
                    <?php $langue = $this->session->userdata('site_lang'); ?>
                    <?php 
                    //$langue = "" !== $langue ? ("french" === $langue ? 'Français' : 'English') : 'Multilanguage' 
                    switch ($langue) {
                        case 'french':
                            $langue = 'Français';
                            break;
                        case 'english':
                            $langue = 'English';
                            break;
                        case 'espagnol':
                            $langue = 'Espa&ntilde;ol';
                            break;
                        case 'neerlandais':
                            $langue = 'N&eacute;erlandais';
                            break;
                        case 'allemand':
                            $langue = 'Allemand';
                            break;
                        case 'portugais':
                            $langue = 'Portugais';
                            break;
                        case 'italien':
                            $langue = 'Italien';
                            break;
                        case 'polonais':
                            $langue = 'Polonais';
                            break;
                        case 'hongrois':
                            $langue = 'Hongrois';
                            break;
                        case 'roumain':
                            $langue = 'Roumain';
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
                            <li class="selected"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr');?>"><?php echo trans('french'); ?></a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=en');?>"><?php echo trans('english'); ?></a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp');?>"><?php echo trans('spain'); ?></a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=nl');?>"><?php echo trans('neerlandais'); ?></a></li>  
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=al');?>"><?php echo trans('allemand'); ?></a></li> 
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=po');?>"><?php echo trans('portugais'); ?></a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=it');?>"><?php echo trans('italien'); ?></a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=pl');?>"><?php echo trans('polonais'); ?></a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=ho');?>"><?php echo trans('hongrois'); ?></a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=ro');?>"><?php echo trans('roumain'); ?></a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=tc');?>"><?php echo trans('tcheque'); ?></a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=gr');?>"><?php echo trans('grec'); ?></a></li>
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
	<div style="padding: 20px; background : unset ;">
	   <div style="max-width: 600px; margin : 0 auto ; border : solid 1px #6E0095; border-radius : 5px ; background-color : #efefef ; padding : 40px;">
	        <?php
	        $typeUser = strtoupper(trans('txt_patient') );
	        if  ($user['type_user'] == 'T') { 
	            
	            $typeUser = strtoupper(trans('Prestataire') );
	        }
			if  ($user['type_user'] == 'P') { 
	            
	            $typeUser = strtoupper(trans('txt_patient') );
	        }
	        if  ($user['type_user'] == 'C') {
	            $typeUser =strtoupper(trans('Centre_investigation') );
	        }
			if  ($user['role'] == 'administrator') {
	            $typeUser =strtoupper(trans('administrator') );
	        }
			if  ($user['role'] == 'checker') {
	            $typeUser =strtoupper(trans('checker') );
	        }
			if  ($user['role'] == 'validator') {
	            $typeUser =strtoupper(trans('validator') );
	        }
			if  ($user['type_user'] == 'L') {
	            $typeUser =strtoupper('Labo');
	        }
	            ?>
	       
		   
		   <div >
                    <?php if ($this->session->flashdata("status_msg") != null){echo  $this->session->flashdata("status_msg")["msg"];} ?>
            </div>
		    <form  onSubmit="javascript:return confirmation();" action="" method="post" id="formPatient" enctype="multipart/form-data" >
                        
                        <input type="hidden" name="Editpatients" value="Editpatients"/>
                        <input type="hidden" name="user_id" value=""/>
                        <input type="hidden" class="form-control" name="u_email" id="email-patient" placeholder="" required
                                    value="<?php  echo $user['email'];?>" 
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;"onchange="javascript:validate_email('email-patient', 'error-email-patient')">
                        <input type="hidden" class="form-control" name="prenom_patient" value="<?php  echo $user['username'];?>" placeholder="" required>
                        <input type="hidden" class="form-control" name="nom_patient" value="<?php  echo $user['name'];?>" placeholder="" required>
                        <div class="form-group">
                            <!-- suppression fonction editPassword et disabled sur les champs by Lalaina 05082021 -->
                           <h3 ><?php  echo trans('mdp_expirer') ;?></h3>
                           <div class="form-group">
                            <label><?php echo utf8_encode(trans('registration_label_oldpassword') ) ?></label>
                            <input type="password" class="form-control" name="old_password" id="old_password" placeholder="" required
                                   id="old_password"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;">
                        </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_newpassword') ; ?></label>
                            	  <input type="password" class="form-control" name="password" placeholder=""  required
                                   id="password" minlength="6"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;">
                                  
                                   <span id="msg"></span> 
                        </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_confirm_password') ; ?></label>
                            <input type="password" class="form-control" name="confirm_password" placeholder="" required
                                   id="confirm_password" minlength="6"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;">
                        </div>
                        
                        <div class="form-group">
                        <!--<input type="reset" id="reset" name="reste" class="btn btn-primary" value="<?php echo trans('cancel') ; ?>"
                                   style="width: 25%!important;" onclick="editPassword(true);"/>
							<a href="<!?php echo site_url('dashboard/') ?>" class="btn btn-primary"><!?php echo trans('cancel'); ?></a>-->
                            <input type="submit" name="submit" class="btn btn-primary" value="<?php echo trans('registration_btn_save') ; ?>"
                                   style="width: 25%!important;"/>
                        </div>
                    </form>
	    </div>
	</div>
</div>

  
 
<!-- jQuery 3 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
<!-- iCheck -->
<script src="<?php echo site_url('assets/admin-lte/plugins/iCheck/icheck.min.js'); ?>"></script>
<script>

    //jQuery form validation for the emails input
    function validate_email(id, label_error)
    {
        var email_value = $("#" + id).val();
        var ok = false;
        var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        
        if(!regex.test(email_value))
        {
			if(email_value.length > 0)
            {
				$("#" + label_error).html("Veuillez entrer une adresse email valide");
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
		return ok;
    }
    //jQuery form validation for the telephones input
    function validate_telephone(id, label_error)
    {
        var telephone_value = $("#" + id).val();
        
        var is_telephone_numeric = $.isNumeric(telephone_value);
        var ok = false;
        if(telephone_value.length < 10 || is_telephone_numeric == false || telephone_value.length > 10)
        {
            if(telephone_value.length > 0)
            {
                $("#" + label_error).html("<?php echo utf8_encode (trans('10chiffres') ); ?>");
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
		return ok;
    }
    
    function editPassword(ok){
        password.disabled = ok;
        confirm_password.disabled  = ok;
        old_password.disabled =  ok;
        document.getElementById("msg").innerHTML=''; 
   }
    function editInfos(ok){
        password.disabled = ok;
        confirm_password.disabled  = ok;
        old_password.disabled =  ok;
        document.getElementById("msg").innerHTML=''; 
   }
   var password = document.getElementById("password"), confirm_password = document.getElementById("confirm_password");
    // commenté pour suppression controle sur les champs mots de passes by Lalaina 27102021
    /* function validate() { 
        var msg; 
        var str = document.getElementById("password").value; 
        var result =false;
        if ( (str.length >=6) && (str.match(/[a-z]/g).length > 0) && (str.match(/[A-Z]/g).length > 0) && (str.match(/[0-9]/g).length > 0) && (str.match( /[^a-zA-Z\d]/g).length > 0)){
            msg = "<p style='color:green'>Mot de passe fort.</p>"; 
          	result= true;
         }else{ 
        	
            msg = "<p style='color:red'>Mot de passe faible.</p>"; 
            password.setCustomValidity("<!?php echo trans('msg_pwd_control')?>");
         }
        document.getElementById("msg").innerHTML= msg; 
        return result ;
    } */
    function confirmation() {
        //affiche alerte si mdp actuel et nouveau mdp sont les mêmes
        if (old_password.value == password.value) {
    alert('<?php echo  trans('msg_meme_pwd')  ?>');
    return false;
    }
  	var text = "<?php echo  trans('if_modif_mdp')  ?>";

   return confirm(text);
		
	}
	function validatePassword() {
        
        if (password.value != confirm_password.value) {
            confirm_password.setCustomValidity("<?php echo trans('msg_pwd_diff') ;?>");
        }
        else {
            confirm_password.setCustomValidity('');
        }
    }

    
	 password.onchange = validatePassword;
	 confirm_password.onkeyup = validatePassword;

	 
	 $("#password").focusout(function(){
	        validate();
	    });
	
	 
</script>
</body>

</html>
