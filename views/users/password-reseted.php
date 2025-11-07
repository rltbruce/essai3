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
        .dropdown-menu {
    
            border: 1px solid #ccc;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.1);
            padding: 5px;

            
        }

        .dropdown-menu li {
            list-style: none;
        }

        .dropdown-menu li a {
            text-decoration: none;
            color: #2b2b2b !important;;
            
            
        }

        .dropdown-menu li a:hover {
            background-color: #e0e0e0;
        }
    </style>
</head>

<body class="hold-transition login-page">
<header class="main-header" style="background-color:#6E0095!important;">
    <nav class="navbar navbar-static-top">
        <div class="container">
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
                        <a href="<?php echo site_url("users/createUser"); ?>" class="custom_class_ahref">
                            <?php echo trans('title_registration') ; ?>
                        </a>
                    </li>
                    <?php $langue = $this->session->userdata('site_lang'); ?>
                    <?php //$langue = "" !== $langue ? ("french" === $langue ? 'Français' : 'English') : 'Multilanguage'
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
	<div style="padding: 20px; background : unset ;">
	   <div style="max-width: 600px; margin : 0 auto ; border : solid 1px #6E0095; border-radius : 5px ; background-color : #efefef ; padding : 40px;">
	       <div class="page-header">
			  <h2 style="text-align:center;"><?php  echo trans('modify_your_password') ;?></h2>
			  <h5 style="text-align:center;"><small><?php  echo trans('put_new_password') ;?></small></h5>
		   </div>
		   <div >
		   <?php if ($this->session->flashdata("status_msg") != null){
		       echo  $this->session->flashdata("status_msg")["msg"]; 
		   }?>
            </div>
		   <form action="" method="post" onSubmit="return confirmation()"; novalidate>
                        <input type="hidden" name="patients" value="patients"/>
                        <input type="hidden" name="user_id" value=""/>
                        <div class="form-group">
                              <h3 ><?php  echo trans('title_infos') ;?> </h3>
                         </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_mail') ; ?><span style="color:red;">*</span></label>
                            <input type="mail" class="form-control" name="u_email" placeholder="" required
                                   id="u_mail" value=""
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;" onchange="javascript:validate_email('u_mail', 'error-mail')">
                            
                            <div id="error-mail" class="mail-error" style="color:red;"></div> 
                        </div>
                  
                        <div class="form-group">
                              <h3 ><?php  echo trans('title_infos_password') ;?> </h3>
                         </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_oldpassword') ?><span style="color:red;">*</span></label>
                            <input type="password" class="form-control" name="old_password" placeholder="<?php echo (trans('registration_msg_oldpassword') )?>" required
                                   id="old_password"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;" onchange="javascript: validate_standart('error-old_password','old_password')">
                                   <div id="error-old_password" class="old_password-error" style="color:red;"></div> 
                                </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_newpassword') ; ?><span style="color:red;">*</span></label>
                            <input type="password" class="form-control" name="password" placeholder="<?php echo trans('msg_pwd_control') ?>" onchange="javascript:validate_pwd('password', 'error-pwd-patient')" required
                                   id="password"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;" >
                            <div id="error-pwd-patient" class="rib-error"></div>
                        </div>
                         
                        <div class="form-group">
                            <label><?php echo trans('registration_label_confirm_password') ; ?><span style="color:red;">*</span></label>
                            <input type="password" class="form-control" name="confirm_password" placeholder="" required
                                   id="confirm_password"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;" onchange="javascript:validate_confpwd('confirm_password', 'error-confpwd-patient')">
                            <div id="error-confpwd-patient" class="rib-error"></div> 
                        </div>
                        
                        <div class="form-group">
                            <input type="submit" name="submit" class="btn btn-primary" value="<?php echo trans('registration_btn_save') ; ?>"
                                   style="width: 100%!important;"/>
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
    $(function () {
        $('input').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'iradio_square-blue',
            increaseArea: '20%' // optional
        });
    });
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
    /*function validatePassword() {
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
	        //validate();
	    });*/
    
    function confirmation() {
		
		var resu2 =  validate_pwd('password', 'error-pwd-patient');
		var resu3 = validate_confpwd('confirm_password', 'error-confpwd-patient');
        var resu4 = validate_standart('error-old_password','old_password');
        var resu5 = validate_email('u_mail', 'error-mail');
		//alert (resu +','+resu1+','+resu2+','+resu3);
		
		var text = "<?php echo  trans('confirm_inscription')  ?>";
		if ((resu2==false && resu3==false && resu4==false && resu5==false) || (resu2==false || resu3==false || resu4==false || resu5==false)){
			alert ("<?php echo  trans('invalid_champ')  ?>");
			return false;
		}
	return true;
    }
    function validate_pwd(id,label_error)
    {
        
        var str       = $("#" + id).val();console.log(str);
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
</script>
</body>

</html>
