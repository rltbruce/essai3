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
        
        .marquee-rtl {
  overflow: hidden; /* important */
  max-width: 29em; /* A ADAPTER */
   
}
.marquee-rtl > div {
  display: inline-block; /* important */
  white-space: nowrap; /* important */
  animation: defilement-rtl 25s infinite linear; /* d�filement */
  cursor: pointer;
  padding: 10px 1em 0px 50%;
}
.marquee-rtl:hover > div {
  animation-play-state: paused; /* met en pause le d�filement */
}
.marquee-rtl > div:first-letter {
  font-weight: 500;
 
}
@keyframes defilement-rtl {
  0% {
    -webkit-transform: translate(0);
    transform: translate(0);
  }
  100% {
    -webkit-transform: translate(-100%);
    transform: translate(-100%);
  }
}

h2, p { text-align:center; }

.marquee-rtl {
  margin: 0em  0em;
  border: 0px  #FFFFFF;
  box-shadow: 0em 0em #FFF,inset 0 0 1em .25em #FFF;
}
.marquee-rtl > div {
  font-size: 1em;
}
    
    </style>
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
        .custom_class_ahref {'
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
<script type="text/javascript">
	   	//Redirect to https POUR TEST 
		if (location.protocol != 'https:')
		{
 			location.href = 'https:' + window.location.href.substring(window.location.protocol.length);	
		}
		function sleep(delay) {
	        var start = new Date().getTime();
	        while (new Date().getTime() < start + delay);
	      }
		function DesactiveSubmit(){
			
			
			if( _formConfirm_submitted == false )
			{ 
				_formConfirm_submitted = true;
				document.getElementById("msg").innerHTML='<i><?php echo trans('traitement_encours') ;?></i>'; 
				$("#myBtn").hide();
				return true;
			}else{
				$("#myBtn").hide();
				
				return false;
			}

			
		}	
</script>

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
                            <a href="<?php echo site_url("users/userlogin"); ?>" class="dropdown-toggle custom_class_ahref">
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
        $langue = 'Français';
        break;
    case 'english':
        $langue = 'English';
        break;
    case 'espagnol':
        $langue = 'Espa&ntilde;ol';
        break;
}
?>

                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><?php echo $langue; ?><span class="caret"></span></a>
                        <ul class="dropdown-menu" role="menu">
                            <li class="selected"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr');?>">Français</a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=en');?>">English</a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp');?>">Espa&ntilde;ol</a></li>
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
    <div class="login-box">
        <div class="login-logo">
            <img src="<?php echo site_url('assets/images/ps-logo-hdok.png'); ?>">
        </div>
        <!-- /.login-logo -->
        <div class="login-box-body">
        	<div class="col-md-12">
                    <?php if ($this->session->flashdata("status_msg") != null){
                    echo "<span style='color: red;font-size: 15px;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; 
                    }?>
             </div>
            <p class="login-box-msg"><?php echo trans('please_login') ; ?></p>
            <?php
            if (!empty($success_msg)) {
                echo '<p class="statusMsg">' . $success_msg . '</p>';
            } elseif (!empty($error_msg)) {
                echo '<p class="statusMsg" style="color: red;">' . trans($error_msg) . '</p>';
            }
            ?>
            <form method="post" id="formABC" action="" name="frmConfirm" onSubmit="return DesactiveSubmit();" >
            <!--div class="marquee-rtl" style="float:center;">
					<div>
						<span style="color:red; "><b><i><?php echo utf8_encode(trans('infos_flash1'));?></i></b></span>
					
					</div>
				</div-->
                <div class="form-group has-feedback">
                    <input type="email" class="form-control" name="email"
                           placeholder="<?php echo trans('label_email') ; ?>" required="" value="">
                    <?php echo form_error('email', '<span class="help-block">', '</span>'); ?>
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" name="password"
                           placeholder="<?php echo trans('label_password') ; ?>" required="">
                    <?php echo form_error('password', '<span class="help-block">', '</span>'); ?>
                </div>
                <!--    <div class="form-group">
                    	<input type="checkbox" required /> J’ai lu et accepte la <a href="https://remboursement-test.pharmaspecific.com/privacy" target="_blank">politique de confidmyBtnentialité de ce site</a>
                    </div>-->
                <div class="form-group">
                    <input id="myBtn" type="submit" name="loginSubmit" class="btn btn-primary"   value="<?php echo trans('button_login') ; ?>" />
                    <span style="color:gray" id="msg"></span> 
                </div>
            </form>

            <p class="condition_login"><a class="lien2" href="https://remboursement-test.pharmaspecific.com/privacy"><?php echo trans('privacy_policy') ; ?></a>&nbsp <span
                        class="tir2">&ndash;</span> &nbsp<a class="lien2" href="https://remboursement-test.pharmaspecific.com/legal"> <?php echo trans('legal_notice') ; ?></a>
            </p>

            
           <p style="float : right ;"> <a href='<?php  echo site_url("users/forget_password"); ?> '><?php echo trans('label_forgot_password') ; ?></a>
            </p>
           <br>
            
           <!--  <a href="https://remboursement.pharmaspecific.com/users/forget_password/" style="float : right ;"><?php echo trans('label_forgot_password') ; ?></a><br>
           --> 
        </div>
        <!-- /.login-box-body -->
    </div>
</div>
<!-- jQuery 3 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
<!-- iCheck -->
<script src="<?php echo site_url('assets/admin-lte/plugins/iCheck/icheck.min.js'); ?>"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script type="text/javascript">
var _formConfirm_submitted = false;
$("#myBtn").show();
document.getElementById("msg").innerHTML=''; 
</script>

<script>
    $(function () {
        $('input').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'iradio_square-blue',
            increaseArea: '20%' // optional
        });
    });

</script>


</body>

</html>
