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
    </style>
</head>
<script>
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
	   <div style="max-width: 800px; margin : 0 auto ; border : solid 1px #6E0095; border-radius : 5px ; background-color : #efefef ; padding : 40px;">
	   	
	       <div class="page-header">
			  <h3><?php echo trans('msg_suppresion') ;?></h3>
		    </div>
		   
	    </div>
	</div>
</div>
<!-- jQuery 3 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
<!-- iCheck -->
<script src="<?php echo site_url('assets/admin-lte/plugins/iCheck/icheck.min.js'); ?>"></script>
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
