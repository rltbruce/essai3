<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo trans('title_site') ?></title>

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
    
    <script type="text/javascript">
     
    </script>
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
                    <!--li>
                        <a href="<?php echo site_url("users/createUser"); ?>" class="custom_class_ahref">
                            <?php echo trans('title_registration'); ?>
                        </a>
                    </li-->
                   <?php $langue = $this->session->userdata('site_lang'); ?>
                    <?php 
                    //$langue = "" !== $langue ? ("french" === $langue ? 'Français' : 'English') : 'Multilanguage' ;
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
                    }
                    ?>
                 

                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><?php echo $langue; ?><span class="caret"></span></a>
                        <ul class="dropdown-menu" role="menu">
                            <li class="selected"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr');?>">Français</a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=en');?>">English</a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp');?>">Espa&ntildeol</a></li>
					 <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=nl');?>">N&eacute;erlandais</a></li>
                            
                        </ul>
                    </li>

                </ul>
            </div>
            <!-- /.navbar-custom-menu -->
        </div>
        <!-- /.container-fluid -->
    </nav>
</header>
<div >
    <div class="container" >
        <div class="patient-box" >
        
            <div class="login-box-body" style="background:#FAFAFA; border:1px solid darkmagenta">
                <section class="content-header">
                    <h1>
                            <?php echo trans('modification_coefficient'); ?>
                    </h1>
                <div class="showDoublon" style="display:none;color:red"><span><?php echo trans('tentative_doublon')?></span></div>
                </section>
                <!--div class="login-logo" >
                   
                </div-->
                <!-- Content Header (Page header) -->
    
                <!-- Main content -->
                <section class="content" >       
                    <!-- Custom Tabs -->
                    <div class="nav-tabs-custom" style="background:#FAFAFA" >                    
                        
                        <div class="tab-content" >
                            <div class="tab-pane active" id="tab_1" >
                                <!-- /.box-header -->
                                <div class="box-body no-padding">
                                <form  onSubmit="" action="" method="post" enctype="multipart/form-data" >
                                <fieldset>	
                                        
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-xs-6">
                                                <label><?php echo trans('annee') ?><span style="color:red;">*</span></label> <br>
                                                <input type="number" step=".00001" class="form-control" id="annee" name="annee"  value="<?php echo $baremekmcoefficient->annee;?>" required>
                                            </div>
                                            <div class="col-xs-6">
                                                <label><?php echo trans('nombre_cheveaux') ?><span style="color:red;">*</span></label> <br>
                                                <select class="form-control" id="nombre_cheveaux" name="nombre_cheveaux">
                                                    <?php foreach($nombre_cheveaux  as $key => $value) : ?>
                                                    <option <?php if($value->id == $baremekmcoefficient->id_baremekmcv) : ?>selected="selected"<?php endif; ?> value="<?php echo $value->id; ?>"><?php echo $value->nombre_cheveaux; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                                
                                </fieldset>	
                                <fieldset>	
                                <legend><h4><a data-toggle="tab"><?php echo trans('km_5000_legende'); ?></a></h4></legend>                                        
                                        <div class="row">
                                            <div class="col-xs-6">                                                
                                                <label><?php echo trans('coefficient') ?><span style="color:red;">*</span></label> <br>
                                                <input type="number" step=".00001" class="form-control" id="km_5000" name="km_5000"  value="<?php echo $baremekmcoefficient->km_5000;?>" required>
                                            </div>
                                            <div class="col-xs-6">                                                
                                                <label><?php echo trans('additionnel') ?></label> <br>
                                                <input type="number" step=".00001" class="form-control" id="km_5000_addition" name="km_5000_addition"  value="<?php echo $baremekmcoefficient->km_5000_addition;?>">
                                            </div>
                                        </div>                                                
                                </fieldset>	<br>
                                <fieldset>	
                                        <legend><h4><a data-toggle="tab"><?php echo trans('km_5000_20000_legende'); ?></a></h4></legend>
                                        <div class="row">
                                            <div class="col-xs-6">                                                
                                                <label><?php echo trans('coefficient') ?><span style="color:red;">*</span></label> <br>
                                                <input type="number" step=".00001" class="form-control" id="km_5000_20000" name="km_5000_20000"  value="<?php echo $baremekmcoefficient->km_5000_20000;?>" required>
                                            </div>
                                            <div class="col-xs-6">                                                
                                                <label><?php echo trans('additionnel') ?></label> <br>
                                                <input type="number" step=".00001" class="form-control" id="km_5000_20000_addition" name="km_5000_20000_addition"  value="<?php echo $baremekmcoefficient->km_5000_20000_addition;?>">
                                            </div>
                                        </div>                                                
                                </fieldset><br>
                                <fieldset>	
                                        <legend><h4><a data-toggle="tab"><?php echo trans('km_20000_legende'); ?></a></h4></legend>
                                        <div class="row">
                                            <div class="col-xs-6">                                                
                                                <label><?php echo trans('coefficient') ?><span style="color:red;">*</span></label> <br>
                                                <input type="number" step=".00001" class="form-control" id="km_20000" name="km_20000"  value="<?php echo $baremekmcoefficient->km_20000;?>" required>
                                            </div>
                                            <div class="col-xs-6">                                                
                                                <label><?php echo trans('additionnel') ?></label> <br>
                                                <input type="number" step=".00001" class="form-control" id="km_20000_addition" name="km_20000_addition"  value="<?php echo $baremekmcoefficient->km_20000_addition;?>">
                                            </div>
                                        </div>
                                                
                                </fieldset>	
                                    </br>
                                    
                                    <div class="form-group">
                                        <a class="btn btn-primary" href="<?php echo site_url('baremekm/baremekmcoefficient')?>"><?php echo trans('back'); ?></a> 
                                        <div style="display:none">
                                            <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('send');?>" />
                                        </div>
                                        <input type="button" id="formSubmite" name="formSubmite" class="btn btn-primary" value="<?php echo trans('send');?>" onclick="checkDoublon('<?php echo $baremekmcoefficient->id;?>')"/>                                    
                                    </div>
                                
                                    <!--div class="showDoublon" style="display:none;color:red"><span><?php echo trans('tentative_doublon')?></span></div-->
                                </form>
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
</body>

<!-- jQuery 3 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
<!-- iCheck -->
<script src="<?php echo site_url('assets/admin-lte/plugins/iCheck/icheck.min.js'); ?>"></script>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
	<link href="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/themes/blitzer/jquery-ui.css"
    rel="stylesheet" type="text/css" />
<script>
    function checkDoublon(id){
        var nombre_cheveaux = $("#nombre_cheveaux").val();
        var annee = $("#annee").val();console.log('f');
        $.ajax({
                type:'POST',
                url:"<?php echo site_url('baremekm/checkDoublonModificationcoefficient');?>",
                data:{'nombre_cheveaux':nombre_cheveaux,'id':id,'annee':annee},
                success:function(result){console.log('k');
                    var data=JSON.parse(result);
                    if (data.length!=0) {
                        $(".showDoublon").css("display", "block");
                    }else{
                        document.getElementById('formSubmit').click();
                        $(".showDoublon").css("display", "none");
                    }                    
                }
            });
    }
</script>
</html>
     
   