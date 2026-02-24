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
    <link rel="shortcut icon" href="https://remboursement.pharmaspecific.comwp-content/uploads/2015/10/PS_logo_chromo_4coul_300.png"/>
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
    <!-- begin content privacy by Frederic -->
    
    <div class="content-wrapper" style="margin-left : 0 !important ;">
<div class="row">
<div class="col-sm-12" style="padding: 10px 15px 10px 30px;">
    <p style="font-size:24px;">
    <strong>
        <!--Politique de confidentialité applicable à compter du 25 mai 2018-->
        <?php echo trans('title_pp') ; ?>
    </strong>
</p>
<p>
    <strong><?php echo trans('intro_software_pp') ; ?><!--1. Présentation du logiciel internet.--></strong>
</p>
<p>
    <!--En vertu de l'article 6 de la loi n° 2004-575 du 21 juin 2004 pour la
    confiance dans l'économie numérique, il est précisé aux utilisateurs du
    logiciel internet
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a>
    l'identité des différents intervenants dans le cadre de sa réalisation et
    de son suivi :-->
    <!-- 07/07/2025 -->
    <?php echo (trans('1_preamble') ); ?>
</p>
<p>
    <strong><?php echo trans('siege_social') ; ?></strong>
    <br/>
    Pharmaspecific
    <br/>
    Parc Descartes Nobel, 23 rue Nobel
    <br/>
    77420 Champs-sur-Marne, France
</p>
<p>
    <strong><?php echo trans('representant_legal') ; ?></strong>
    <br/>
    Vanessa Montanari
</p>
<p>
    <strong>Immatriculation</strong>
    <br/>
    N°SIREN : 752 023 283
    <br/>
    Code APE : 7219 Z
    <br/>
    <?php echo trans('Numero_TVA_intracommunautaire') ; ?>
    <br/>
    <?php echo trans('Numero_identification_TVA'); ?> : FR88752023283
</p>
<p>
    <strong><?php echo trans('Hebergement') ; ?></strong>
    <br/>
    1&amp;1 Internet SARL
    <br/>
    7, place de la Gare
    <br/>
    BP 70109
    <br/>
    57201 Sarreguemines Cedex
</p>
<p>
    <strong>
        2. <?php echo trans('general_condition'); ?>
    </strong>
</p>
<p>
	<?php echo trans('general_condition1'); ?>
    
</p>
<p>
    <?php echo trans('use_logiciel'); ?>
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a>
	<?php echo trans('use_logiciel1') ; ?>
   
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a>
    <?php echo trans('use_logiciel2'); ?>
</p>
<p><?php echo trans('use_logiciel3'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('use_logiciel4') ; ?>
    
</p>
<p>
    <strong>3. <?php echo trans('desc_service') ; ?></strong>
</p>
<p>
    <?php echo trans('desc_service1') ; ?>
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('desc_service2') ; ?>
   
</p>
<p>
    <?php echo trans('desc_service3') ; ?>
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('desc_service4') ; ?>
   
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('desc_service5') ; ?>
    
</p>
<p>
    <strong>4.<?php echo trans('data_tech'); ?> </strong>
</p>
<p><?php echo trans('data_tech1'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('data_tech2'); ?>
    
</p>
<p><?php echo trans('data_tech3'); ?>
    
</p>
<p>
    <a name="_Hlk516611260"><?php echo trans('data_tech4'); ?>
        
    </a>
</p>
<p>
    <strong>5. <?php echo trans('propr_intelec'); ?></strong>
</p>
<p><?php echo trans('propr_intelec1'); ?></strong>
    
</p>
<p><?php echo trans('propr_intelec2'); ?>
   
</p>
<p>
    <strong>6. <?php echo trans('limit_responsable'); ?></strong>
</p>
<p>
    <a href="https://remboursement.pharmaspecific.com">Pharmaspecific</a>
    <?php echo trans('limit_responsable1'); ?><u> </u>
</p>
<p><?php echo trans('limit_responsable2'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a>
    , <?php echo trans('limit_responsable3'); ?>
</p>
<p>
    <?php echo trans('limit_responsable4'); ?>
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a>
    . <?php echo trans('limit_responsable5'); ?>
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('limit_responsable6'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('limit_responsable7'); ?>
    
</p>
<p>
    <strong>7. <?php echo trans('gestion_personnel'); ?></strong>
</p>
<p><?php echo trans('gestion_personnel1'); ?>
    
</p>
<p>
    <strong>7.1<?php echo trans('gestion_personnel2') ; ?></strong>
</p>
<p><?php echo trans('gestion_personnel3') ; ?>
   
</p>
<p><?php echo trans('gestion_personnel4') ; ?>
<p><?php echo trans('gestion_personnel4a') ; ?>
    
</p>
<p>
    <strong>7.2 <?php echo trans('gestion_personnel5'); ?></strong>
</p>
<p>
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('gestion_personnel6'); ?>
    
</p>
<p>
    · <?php echo trans('gestion_personnel6a'); ?>
</p>
<p>
    · <?php echo trans('gestion_personnel7'); ?>
</p>
<p>
    · <?php echo trans('gestion_personnel8'); ?>
</p>
<p>
    · <?php echo trans('gestion_personnel9'); ?>
</p>
<p>
    · <?php echo trans('gestion_personnel10'); ?>
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a>
    : <?php echo trans('gestion_personnel11'); ?>
</p>
<p>
    · <?php echo trans('gestion_personnel9b'); ?>
</p>
<p>
    <?php echo trans('gestion_personnel12'); ?>
</p>
<p>
    <strong>7.3 <?php echo trans('gestion_personnel13'); ?></strong>
</p>
<p>
    · <?php echo trans('gestion_personnel14'); ?>
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a>
    <?php echo trans('gestion_personnel15'); ?>
</p>
<p>
    · <?php echo trans('gestion_personnel16'); ?>
</p>
<p>
    · <?php echo trans('gestion_personnel17'); ?>
</p>
<p>
    · <?php echo trans('gestion_personnel18'); ?>
</p>
<p>
    · <?php echo trans('gestion_personnel19'); ?>
</p>
<p>
    · <?php echo trans('gestion_personnel20'); ?>
</p>
<p>
    · <?php echo trans('gestion_personnel21'); ?>
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('gestion_personnel22'); ?>
    
</p>
<p><?php echo trans('gestion_personnel23'); ?>
   
</p>
<p><?php echo trans('gestion_personnel24'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('gestion_personnel25'); ?>
   
    <br/>
    Parc Descartes Nobel, 23 rue Nobel 77420 Champs-sur-Marne ou via
    privacy@pharmaspecific.fr.
</p>
<p><?php echo trans('gestion_personnel26'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a> <?php echo trans('gestion_personnel27'); ?>
    
</p>
<p><?php echo trans('gestion_personnel28'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('gestion_personnel29'); ?>
  
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('gestion_personnel30'); ?>
    
</p>
<p>
    <strong>7.4 <?php echo trans('gestion_personnel31'); ?></strong>
</p>
<p><?php echo trans('gestion_personnel32'); ?>
   
</p>
<p><?php echo trans('gestion_personnel33'); ?>
  
</p>
<p><?php echo trans('gestion_personnel34'); ?>
   
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('gestion_personnel35'); ?>
    
</p>
<p>
    <strong>7.5 <?php echo trans('gestion_personnel36'); ?></strong>
</p>
<p><?php echo trans('gestion_personnel37'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a>
    , <?php echo trans('gestion_personnel38'); ?>
</p>
<p>
    <?php echo trans('gestion_personnel39'); ?>
   
</p>
<p>
    <?php echo trans('gestion_personnel39b'); ?>
   
</p>
<p><?php echo trans('gestion_personnel40'); ?>
    
</p>
<p><?php echo trans('gestion_personnel41'); ?>
  
</p>
<p><?php echo trans('gestion_personnel41b'); ?>
  
</p>
<p>
    <strong>8. <?php echo trans('gestion_personnel42'); ?></strong>
</p>
<p><?php echo trans('gestion_personnel43'); ?>
    
</p>
<p><?php echo trans('gestion_personnel44'); ?>
   
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('gestion_personnel45'); ?>
   
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a>
    .
</p>
<p>
    <strong><?php echo trans('security'); ?></strong>
</p>
<p><?php echo trans('security1'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('security2'); ?>
    
</p>
<p><?php echo trans('security3'); ?>
    
</p>
<p>
    <strong>
        9. <?php echo trans('cookies'); ?>
    </strong>
</p>
<p><?php echo trans('cookies1'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('cookies2'); ?>
   
</p>
<p><?php echo trans('cookies3'); ?>
    
</p>
<p>
    <strong>9.1. « COOKIES »</strong>
</p>
<p><?php echo trans('cookies4'); ?>
   
</p>
<p><?php echo trans('cookies5'); ?>
    
</p>
<p>
    <?php echo trans('cookies6'); ?>
</p>
<p>
   
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('cookies7'); ?>
   
</p>
<p><?php echo trans('cookies8'); ?>
 
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('cookies9'); ?>
   
</p>
<p><?php echo trans('cookies10'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('cookies11'); ?>
    
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a>
    , <?php echo trans('cookies12'); ?>
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('cookies13'); ?>
   
</p>
<p><?php echo trans('cookies14'); ?>
   
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('cookies15'); ?>
   
</p>
<p><?php echo trans('cookies16'); ?>
   
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a>
    . <?php echo trans('cookies17'); ?>
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('cookies18'); ?>
    
</p>
<p>
    <strong>10. <?php echo trans('droit'); ?></strong>
</p>
<p><?php echo trans('droit1'); ?>
  
    <a href="https://remboursement.pharmaspecific.com">
        https://remboursement.pharmaspecific.com
    </a><?php echo trans('droit2'); ?>
   
</p>
</div>
</div>
</div>
    
    <!-- End content privacy by Frederic -->
    <!--</div> remove this--> 
    <!--</div>-->
    <div class="footer">
    <footer>
        <p class="condition" style="position: relative!important;">
            <a class="lien" href="https://remboursement.pharmaspecific.com/privacy" >
                <?php echo trans('privacy_policy') ; ?>
            </a>&nbsp 
            <span class="tir">&ndash;</span> &nbsp
            <a class="lien" href="https://remboursement.pharmaspecific.com/legal" target="_blank"> <?php echo trans('legal_notice') ; ?></a>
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
