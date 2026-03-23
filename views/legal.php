<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo trans('title_site'); ?></title>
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
		
		* { font-family: Calibri; }
    </style>
</head>

<body class="hold-transition login-page home-body">
    <header class="main-header" style="background-color:#6E0095!important;">
        <nav class="navbar navbar-static-top">
            <div class="container">
                <div class="navbar-header">
                    <a href="<?php echo site_url("/"); ?>" class="navbar-brand"><img src="<?php echo base_url('assets/images/PS_logo_4coul-WH.png'); ?>" ></a>
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>
                <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
                </div>

                <div class="navbar-custom-menu" style="margin-right: 10%!important;">
                    <ul class="nav navbar-nav">
                    <?php $user_role = $this->session->userData('userRole'); ?>
                        <?php if (in_array($user_role, array('patients',''))) : ?>
                            <?php $langue = $this->session->userdata('site_lang'); ?>
                            <?php
                                // $langue = "" !== $langue ? ("french" === $langue || null === $langue ? 'Français' : 'English') : 'Multilanguage' 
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
                                            <li class="selected" style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr');?>"><?php echo 'Français'; ?></a></li>
                                            <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=en');?>"><?php echo 'English'; ?></a></li>
                                            <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp');?>"><?php echo 'Español'; ?></a></li>
                                            <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=nl');?>"><?php echo 'Nederlands'; ?></a></li>  
                                            <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=al');?>"><?php echo 'Deutsch'; ?></a></li> 
                                            <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=po');?>"><?php echo 'Português'; ?></a></li>
                                            <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=it');?>"><?php echo 'Italiano'; ?></a></li>
                                            <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=pl');?>"><?php echo 'Polski'; ?></a></li>
                                            <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=ho');?>"><?php echo 'Magyar'; ?></a></li>
                                            <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=ro');?>"><?php echo 'Română'; ?></a></li>
                                            <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=tc');?>"><?php echo 'Čeština'; ?></a></li> 
                                            <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=gr');?>"><?php echo 'Ελληνικά'; ?></a></li>     
                                        </ul>
                                </li>
                            <?php else: ?>
                                <?php 
                                    if (in_array($user_role, array('labo', 'checker','validator','administrator', 'checkerpseudo','validatorpseudo','administratorpseudo'))) : ?>
                                        <?php $langue = $this->session->userdata('site_lang'); ?>
                                        <?php 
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
                                            }
                                            
                                            $devise = $this->session->userdata('devise'); 
                                            ?>
            
                                            <li class="dropdown">
                                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><?php echo trans($langue); ?><span class="caret"></span></a>
                                                <ul class="dropdown-menu" role="menu">
                                                    <li class="selected" style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr');?>"><?php echo 'Français'; ?></a></li>
                                                    <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=en');?>"><?php echo 'English'; ?></a></li>
                                                    <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp');?>"><?php echo 'Español'; ?></a></li>
                                                    <li style="background:#ddd;"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=nl');?>"><?php echo 'Nederlands'; ?></a></li>  
                                                </ul>
                                            </li>
                            
                                    <?php endif; ?>
                            <?php endif; ?>
                    </ul>
				</div>
            </div>
         </nav>
    </header>
    <!--<div class="container-fluid"> remove this -->
    <!-- begin content privacy by Elia -->
    
    <div class="content-wrapper" style="margin-left : 0 !important ;">
<div class="row">
<div class="col-sm-12" style="padding: 10px 15px 10px 30px;">
    <div class="content-wrapper">
<div class="row">
<div class="col-sm-12" style="padding: 10px 15px 10px 30px;">
    <p style="font-size:24px;">
   <h2> <strong>
        <?php echo trans('legal_notice') ;?>
    </strong></h2>
 

    
<p style="font-size:18px;">
<strong><?php echo trans('siege_social') ;?></strong>
<br>
Pharmaspecific
<br>
Parc Descartes Nobel, 23 rue Nobel
<br>
77420 Champs-sur-Marne
</p>
    
<p style="font-size:18px;">
<strong><?php echo trans('representant_legal') ;?></strong>
<br>
Vanessa Montanari
</p>
<p style="font-size:18px;">
<strong><?php echo trans('Immatriculation') ;?></strong>
<br>
N°SIREN :&nbsp;752 023 283
<br>
Code APE : 7219 Z
<br>
<?php echo trans('Numero_TVA_intracommunautaire'); ?>
<br>
<?php echo trans('Numero_identification_TVA'); ?>  : FR88752023283
</p>

<p style="font-size:18px;">
<strong><?php echo trans('Hebergement') ;?></strong>
<br>
1&amp;1 Internet SARL
<br>
7, place de la Gare
<br>
BP 70109
<br>
57201 Sarreguemines Cedex
</p>
</div>
</div>
</div>

</div>
</div>
</div>
    
    <!-- End content privacy by Frederic -->
    <!--</div> remove this--> 
    <!--</div>-->
    <div class="footer">
    <footer>
        <p class="condition" style="position: relative!important;">
            <a class="lien" href="https://remboursement.pharmaspecific.com/privacy" target="_blank">
                <?php echo trans('privacy_policy') ; ?>
            </a>&nbsp 
            <span class="tir">&ndash;</span> &nbsp
            <a class="lien" href="https://remboursement.pharmaspecific.com/legal" > <?php echo trans('legal_notice') ; ?></a>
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
    <style>
		.footerprivacy .main-footer { margin : 0 !important;}
		.footer { padding-top : 0; }
		.footerprivacy { padding-right: 0; padding-left: 0; }
	</style>
    <div class="container-fluid footerprivacy">
    	<?php /*$this->load->view("footer");*/ ?>
    </div>
</body>

</html>
