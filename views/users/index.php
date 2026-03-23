<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo trans('title_site') ; ?></title>
    <style>
        @font-face {
            font-family: Calibri;
        }
    </style>
    <script>
    
   //POUR TEST
        if (location.protocol != 'https:')
        {
                location.href = 'https:' + window.location.href.substring(window.location.protocol.length);	
        }
    </script>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/font-awesome/css/font-awesome.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/Ionicons/css/ionicons.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/dist/css/AdminLTE.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/plugins/iCheck/square/blue.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/css/style.css'); ?>">
    <link rel="shortcut icon" href="https://pharmaspecific.com/wp-content/uploads/2015/10/PS_logo_chromo_4coul_300.png"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <style>
        .custom_class_ahref{
            color:#ffffff!important;
            font-size: 21px;
            font-weight: bold;
        }
        .custom_class_ahref:hover { 
            color:#000000!important;
            font-size: 21px;
            font-weight: bold;
        }

        .link:hover {
            background-color: #fff!important;
            color: #0f0f0f!important;
        }
        header { background: #8B3C8C !important;}
        { color : #ffffff ; }
        .unavbar-nav ul li * { color : white !important; }
    </style>
    
    <script type="text/javascript">

	   
		function IEdetection() {
            var ua = window.navigator.userAgent;
            var msie = ua.indexOf('MSIE ');
            
            if (msie > 0) {
                // IE 10 ou plus ancien, renvoie le nombre de version
               
                return ('Votre navigateur IE ' + parseInt(ua.substring(msie + 5, ua.indexOf('.', msie)), 10)+' est incompatible avec le plateforme. Merci de passer en IE 12 et plus ou Microsoft Edge.');
                
            }
            var trident = ua.indexOf('Trident/');
            if (trident > 0) {
                // IE 11, renvoie le nombre de version
                var rv = ua.indexOf('rv:');
                
                return ('Votre navigateur IE ' + parseInt(ua.substring(
                  rv + 3, ua.indexOf('.', rv)), 10)+' est incompatible avec le plateforme. Merci de passer en IE 12 et plus ou Microsoft Edge.');
            }
            var edge = ua.indexOf('Edge/');
            if (edge > 0) {
                //Edge (IE 12+), renvoie le nombre de version
               // version = parseInt(ua.substring(edge + 5, ua.indexOf('.', edge)), 10);
               // return ('IE ' + parseInt(ua.substring(edge + 5, ua.indexOf('.', edge)), 10));
                return "";
            }
            // L'utilisateur utilise un autre navigateur
            return ("");
        }
        var result = IEdetection();
        if(result != ""){
        	alert(result);
        }
        </script>
    
</head>

<body class="hold-transition login-page home-body">
    
    
   <header class="main-header" style="background-color:#6E0095!important;">
        <nav class="navbar navbar-static-top" style="margin-left : 0 !important ;">
            <div class="container">
                <div class="navbar-header">
                    <a href="<?php echo site_url("/"); ?>" class="navbar-brand"><img src="<?php echo base_url('assets/images/PS_logo_4coul-WH.png'); ?>" ></a>
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                        <--already commented !--<i class="fa fa-bars"></i>-->
                     </button>
                </div>
                <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
                </div>

                <div class="navbar-custom-menu" style="margin-right: 0 !important;">
                    <ul class="nav navbar-nav">
                        <?php $langue = $this->session->userdata('site_lang'); ?>
                        <?php
                            // $langue = "" !== $langue ? ("french" === $langue || null === $langue ? 'Français' : 'English') : 'Multilanguage' 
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
                            case 'hungarian':
                                $langue = 'English';
                                break;
			    case 'neerlandais':
                                $langue = 'N&eacute;erlandais';
                                break;
                        }
                        ?>

                        <li>
                            <a href="#" style="color: #fff" class="dropdown-toggle link" data-toggle="dropdown" role="button" aria-expanded="false"><?php echo $langue; ?><span class="caret"></span></a>
                            <ul class="dropdown-menu"  role="menu">
                                <li class="selected" style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr');?>">Français</a></li>
                                <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=en');?>">English</a></li>
                                <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp');?>">Espa&ntildeol</a></li>
                        	<li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=nl');?>">N&eacute;erlandais</a></li>    
			</ul>
                        </li>
                    </ul>
				</div>
            </div>
         </nav>
    </header>
    
    <div class="container">
          <div class="login-logo">
            <img src="<?php echo site_url('assets/images/ps-logo-hdok.png'); ?>" style="background-color: white;margin-top: 16px;">
            
         </div>
        <!-- Texte de bienvenue responsive -->
        <style>
			body,a,p,h1,h2,h3,h4,h5,h6,i,ul,li,nav { font-family: Calibri !important ; color: #ffffff !important; }
            a:hover { background : rgba(0,0,0,0.2) !important; }
			@media screen and (max-width : 768px) { #content-text { font-size : 18px !important ; color:white; font-weight: bold;}}
			@media screen and (max-width : 1023px) and (min-width: 768px) { #content-text { font-size : 28px !important ; color:white; font-weight: bold; line-height: 40px;}}
			@media screen and (min-width : 1024px) { #content-text { font-size:28px!important;color:white;font-weight: bold;line-height: 40px;}}
		</style>
        <div style="font-size:32px!important;color:white;font-weight: bold;" id="content-text">
            <?php echo trans('info_dashboard') ;?>

            <p style="text-align:center;">
            <?php if($this->session->userdata('isUserLoggedIn')) { ?>
               <a href="<?php echo site_url("dashboard"); ?>" style="color: wheat;text-decoration: underline;"><?php echo trans('access_your_dashboard') ; ?></a>
          	<?php } ?>
            	
            
               
            </p>
            
            <div style="text-align:center!important;">
             <?php if(!$this->session->userdata('isUserLoggedIn')) : ?>
                <a href="<?php echo site_url("users/createUser"); ?>" style="color: wheat;text-decoration: underline;"><?php echo trans('label_inscription') ; ?></a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="<?php echo site_url("users/login"); ?>"  style="color: wheat;text-decoration: underline;"><?php echo trans('button_login') ; ?></a>
             <?php endif ; ?>
            </div>
        </div>
    </div>
    <!--</div>-->
    <div class="footer">
    <footer>
        <p class="condition" style="position: relative!important;">
            <a class="lien" href="https://remboursement.pharmaspecific.com/privacy">
                <?php echo trans('privacy_policy') ; ?>
            </a>&nbsp 
            <span class="tir">&ndash;</span> &nbsp
            <a class="lien" href="https://remboursement.pharmaspecific.com/legal"> <?php echo trans('legal_notice') ; ?></a>
        </p>
    </footer>
   </div>
   
    <!-- jQuery 3 -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
    <!-- iCheck -->
    <script src="<?php echo site_url('assets/admin-lte/plugins/iCheck/icheck.min.js'); ?>"></script>
    <script>
        $(function() {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' // optional
            });
        });

    </script>
</body>

</html>
