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
        .flex-row {
            display: flex;
            align-items: flex-end; /* Aligne les éléments en bas */
        }
        
    #prestationtbl {
        table-layout: fixed;
        width: 100%;
    }

    #prestationtbl th:nth-child(2),
    #prestationtbl td:nth-child(2) {
        min-width: 60px;
        max-width: 60px;
        width: 10px;
        text-align: center;
        overflow: hidden;
        padding: 5px;
    }
    
    #avancetbl {
        table-layout: fixed;
        width: 100%;
    }

    #avancetbl th:nth-child(2),
    #avancetbl td:nth-child(2) {
        min-width: 10px;
        width: 10px;
        text-align: center;
        overflow: hidden;
        padding: 5px;
    }
    
    #etudetbl {
        table-layout: fixed;
        width: 100%;
    }

    #etudetbl th:nth-child(2),
    #etudetbl td:nth-child(2) {
        min-width: 10px;
        width: 10px;
        text-align: center;
        overflow: hidden;
        padding: 5px;
    }
    #loadbutton {
        
        left: 20%;
        top: 20%;
        z-index: 1;
        width: 20px;
        height: 20px;
        border: 5px solid #f3f3f3;
        border-radius: 50%;
        border-top: 5px solid #157095;
        border-bottom: 5px solid #157095;
        -webkit-animation: spin 2s linear infinite;
        animation: spin 2s linear infinite;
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
        .fieldsetFils{
            border:1px solid black;
            padding:0px 10px 10px 10px;
            border-radius:5px;
        }
    </style>
    </style>
	
    <link rel="stylesheet" type="text/css" href="<?php echo site_url('assets/css/dataTables.bootstrap.min.css'); ?>"><link rel="stylesheet" type="text/css" href="<?php echo site_url('assets/css/jquery.dataTables.min.css'); ?>">
    <link href="https://cdn.datatables.net/plug-ins/1.10.12/features/searchHighlight/dataTables.searchHighlight.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/plug-ins/preview/searchPane/dataTables.searchPane.min.css" rel="stylesheets"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.0.4/css/rowGroup.dataTables.min.css" />
    <!--Style for SearchPane -->
    <style>
    div.dt-searchPanes{display:flex;flex-direction:row;flex-wrap:nowrap;justify-content:space-around;align-content:flex-start;align-items:stretch;height:200px}div.dt-searchPanes div.pane{position:relative;flex:1;margin:1em 0.5%;border:1px solid #ccc;border-radius:3px}div.dt-searchPanes div.pane button[type=button]{display:none}div.dt-searchPanes div.pane.filtering button[type=button]{display:block;position:absolute;right:6px;top:6px;border:1px solid #999;background:rgba(0,0,0,0.1);border-radius:16px;cursor:pointer}div.dt-searchPanes div.pane.filtering button[type=button]:hover{background:rgba(0,0,0,0.2)}div.dt-searchPanes div.pane div.title{box-sizing:border-box;height:46px;padding:9px 0.35em;font-size:0.9em;background-color:#e8e9eb;border-bottom:1px solid rgba(0,0,0,0.15);text-align:center}div.dt-searchPanes div.pane div.scroller{position:absolute;top:56px;bottom:0;left:0;right:0;overflow:auto}div.dt-searchPanes div.pane div.scroller ul{list-style:none;margin:0;padding:0}div.dt-searchPanes div.pane div.scroller ul li{position:relative;margin:0;padding:0;cursor:pointer}div.dt-searchPanes div.pane div.scroller ul li:nth-child(odd){background:rgba(0,0,0,0.03)}div.dt-searchPanes div.pane div.scroller ul li.selected{background:#3276b1;color:white}div.dt-searchPanes div.pane div.scroller ul li span.label{display:inline-block;box-sizing:border-box;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;width:85%;vertical-align:middle;padding:0.2em 0.3em}div.dt-searchPanes div.pane div.scroller ul li span.count{display:inline-block;width:14%;margin-right:1%;font-size:0.8em;text-align:center;background-color:rgba(50,118,177,0.5);border-radius:3px}
    div.dt-searchPanes div.pane div.scroller ul li span.label { color : #000; text-align: left; font-family : sans-serif; }
    a.dt-button { background : #3c8dbc !important; color : #ffffff !important; margin-right : 1px !important;}
    #example_filter {float : left ;}
    #example_filter label input[type=search] { height: 25px; background-color: #ffffff ; border-radius : 5px; border: none ; outline : none !important; border-bottom : solid : 1px #000 important ;}
    .dataTables_wrapper .ui-toolbar { background-color : rgba(139,60,140,.5); padding : 15px 0 8px 8px !important ; }
    #filtre-avance {background-color : #efefef ;}
    #filtre-avance .dt-searchPanes + .dt-searchPanes { display : none !important; }
    .ui-corner-br { displayxx : none ; }
    tfoot {font-weight : bold ;}
    tfoot tr td {text-align : right ;}
    div.ui-buttonset a.buttons-colvis { display: none !important; }
    .dataTables_length{
        margin-top :-35px;
        margin-left:0px;
       }
	   #example_length {
           position: absolute;
	       top: 4.5rem;
	       right: 1rem;;
    }
    
    .marquee-rtl {
    overflow: hidden; /* important */
    max-width: 29em; /* A ADAPTER */
    
    }
    .marquee-rtl > div {
    display: inline-block; /* important */
    white-space: nowrap; /* important */
    animation: defilement-rtl 15s infinite linear; /* d�filement */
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
    box-shadow: 0 .25em .5em #CCC,inset 0 0 1em .25em #FFF;
    }
    .marquee-rtl > div {
    font-size: 1em;
    }
    #loader {
    position: absolute;
    left: 50%;
    top: 50%;
    z-index: 1;
    width: 120px;
    height: 120px;
    margin: -76px 0 0 -76px;
    border: 16px solid #f3f3f3;
    border-radius: 50%;
    border-top: 16px solid darkmagenta;
    border-bottom: 16px solid darkmagenta;
    -webkit-animation: spin 2s linear infinite;
    animation: spin 2s linear infinite;
    }

    @-webkit-keyframes spin {
    0% { -webkit-transform: rotate(0deg); }
    100% { -webkit-transform: rotate(360deg); }
    }

    @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
    }
    #idEtude {
        background-color: #f0f0f9; /* Couleur d'arrière-plan */
        border: 1px solid #ccc; /* Bordure */
        border-radius: 4px; /* Coins arrondis */
        padding: 10px; /* Espacement intérieur */
        font-size: 16px; /* Taille de la police */
        color: #333; /* Couleur du texte */
        width: 100%; /* Largeur */
        box-sizing: border-box;
        white-space: nowrap;
    }

    #idEtude option {
        background-color: #fff; /* Couleur d'arrière-plan des options */
        color: #333; /* Couleur du texte des options */
        padding: 10px;
    }

    /* Change la couleur du select au survol */
    #idEtude:hover {
        border-color: #007bff; /* Couleur de la bordure au survol */
    }
    </style>
    
    <script type="text/javascript">
        function inite(){
            $("#km_5000_addition").val('0');
            $("#km_5000_20000_addition").val('0');
            $("#km_20000_addition").val('0');
        }
        window.onload = inite;
    </script>
    
</head>
<body class="hold-transition login-page" onload="myFunction();"  onunload="myFunction();">
<header class="main-header" style="background-color:#6E0095!important;">
    <nav class="navbar navbar-static-top">
        <div class="container">
            <div class="navbar-header">
                <a href="<?php echo site_url("/"); ?>" class="navbar-brand"><img alt="" src="<?php echo base_url('assets/images/PS_logo_4coul-WH.png');  ?>"></a>
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                        data-target="#navbar-collapse">
                    <i class="fa fa-bars"></i>
                </button>
            </div>
            <div class="collapse navbar-collapse pull-left" id="navbar-collapse"></div>
            <div class="navbar-custom-menu" style="margin-right: 10%!important;">
                <ul class="nav navbar-nav">
                    
                   <?php $langue = $this->session->userdata('site_lang'); ?>
                    <?php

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
                            <li class="selected"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr');?>"><?php echo trans('french');?></a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=en');?>"><?php echo trans('anglais');?></a></li>
                            <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp');?>"><?php echo trans('espagnol');?></a></li>
					        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=nl');?>"><?php echo trans('neerlandais');?></a></li>
                            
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
    <div class="" style="margin-left:20px; margin-right:20px !important">
        <div class="patient-box" >
        
            <div class="login-box-body" style="background:#FAFAFA; border:1px solid darkmagenta">
                <section class="content-header">
                    <h1>
                            <?php echo trans('ajout_groupe_etude'); ?>
                    </h1>
                <div id="showDoublon" style="display:none;color:red"><span><?php echo trans('tentative_doublon')?></span></div>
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
                                <div id="loader"></div>
                                <div style="display:none;" id="myDiv" class="animate-bottom">
                                <form  onSubmit="" action="" method="post" enctype="multipart/form-data" >
                                <input type="hidden" id="groupe" name="groupe" value ="">
                                <fieldset>
                                        
                                    <div class="form-group">
                                        <legend><h4><a data-toggle="tab"><?php echo trans('groupe'); ?></a></h4></legend>
                                        <div class="row flex-row">
                                            <div class="col-xs-6">
                                                <label><?php echo trans('nom_groupe') ?><span style="color:red;">*</span></label> <br>
                                                <input type="text" class="form-control" id="nom_groupe" name="nom_groupe"  value="">
                                            </div>
                                            <div class="col-xs-6 text-right right-aligned" style="display: flex; justify-content: flex-star;align-items: center;">
                                                <div id="loadbutton" class="d-inline-block" style="margin-right:4px; display:none"></div>
                                                <input type="button" id="ajoutGroupe" name="ajoutGroupe" class="btn btn-primary" value="<?php echo trans('ajouter');?>">
                                                <input style="display:none;" type="button" id="modifierGroupe" name="modifierGroupe" class="btn btn-primary" value="<?php echo trans('button_modifier');?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div id="error-nom_groupe" class="nom_groupe-error" style="color:red;"></div>
                                                
                                </fieldset>
                                <fieldset style="margin-top:20px">
                                    <div class="col-xs-6">
                                        <div class="form-group fieldsetFils">
                                            <legend><h4><a data-toggle="tab"><?php echo trans('list_study'); ?></a></h4></legend>
                                            <div class="row flex-row">
                                                <div class="col-xs-12">
                                                    <form id="global-checkboxes-form" method="post" action="">
                                                        <table id="etudetbl" class="table table-striped">
                                                            <thead>
                                                            
                                                                <tr>
                                                                    <th id=""><?php echo trans('study'); ?></th>
                                                                    <th id="" style="text-align: center;"><?php echo trans('action'); ?></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </form>
                                                </div>
                                            </div><br>
                                            <div class="row flex-row">
                                                <div class="col-xs-8">
                                                    <select id="idEtude" name="idEtude" >
                                                        <option value="0" selected disabled><?php  echo trans('choisir_etude');?></option>
                                                        <?php foreach($etude as $key => $value){ ?>
                                                            <option value="<?php echo $value['id']; ?>"><?php echo $value['code']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="col-xs-4">
                                                    <input type="button" id="ajoutEtude" name="ajoutEtude" class="btn btn-primary" value="<?php echo trans('ajouter');?>">
                                                </div>
                                                
                                            </div>
                                            <div id="error-etude" class="etude-error" style="color:red;"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-xs-6">
                                        <div class="form-group fieldsetFils">
                                            <legend><h4><a data-toggle="tab"><?php echo trans('liste_objet_avance'); ?></a></h4></legend>
                                            <div class="row flex-row">
                                                <div class="col-xs-12">
                                                    <form id="global-checkboxes-form" method="post" action="">
                                                        <table id="avancetbl" class="table table-striped">
                                                            <thead>
                                                            
                                                                <tr>
                                                                    <th id=""><?php echo trans('title_matpe'); ?></th>
                                                                    <th id="" style="text-align: center;"><?php echo trans('action'); ?></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </form>
                                                </div>
                                            </div><br>
                                            <div class="row flex-row">
                                                <div class="col-xs-6">
                                                    <input type="text" class="form-control" id="objetAvance" name="objetAvance"  value="">
                                                </div>
                                                <div class="col-xs-6">
                                                    <input type="button" id="ajoutAvance" name="ajoutAvance" class="btn btn-primary" value="<?php echo trans('ajouter');?>">
                                                </div>
                                            </div>
                                            
                                            <div id="error-objetAvance" class="objetAvance-error" style="color:red;"></div>
                                        </div>
                                    </div>
                                </fieldset>	<br>
                                </br>
                                    
                                <div class="form-group">
                                    <a class="btn btn-primary" href="<?php echo site_url('GroupeEtude/groupe_etude')?>"><?php echo trans('back'); ?></a>
                                </div>
                                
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

<!-- datatable js -->
<script type="text/javascript" src="<?php echo site_url('assets/js/jquery-3.5.1.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/jquery.dataTables.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/dataTables.jqueryui.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/dataTables.buttons.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/buttons.jqueryui.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/jszip.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/pdfmake.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/vfs_fonts.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/buttons.html5.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/buttons.print.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/app.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/jquery.mark.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/datatables.mark.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/buttons.colVis.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/dataTables.select.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/buttons.flash.min.js'); ?>"></script>

<script type="text/javascript" src="<?php echo site_url('assets/js/dataTables.searchPanes.min.js'); ?>"></script>



<script src="https://bartaz.github.io/sandbox.js/jquery.highlight.js"></script>
<script src="https://cdn.datatables.net/plug-ins/1.10.12/features/searchHighlight/dataTables.searchHighlight.min.js"></script>
<script src="https://cdn.datatables.net/plug-ins/preview/searchPane/dataTables.searchPane.min.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.1.2/js/dataTables.rowGroup.min.js"></script>
	
<script type="text/javascript">

    var myVar;

    function myFunction() {
        myVar = setTimeout(showPage, 2000);
    }
    function showPage() {
        document.getElementById("loader").style.display = "none";
        document.getElementById("myDiv").style.display = "block";
        //$('#example').DataTable().columns.adjust().responsive.recalc();
    }
    $(document).ready(function() {
        var tableEtude = $('#etudetbl').DataTable({
            lengthChange: false,
            searching: false,
            info: false,
            paging: false,
            select:true,
			select: {
				style: 'single'
			},
        language: {
            emptyTable: "<?php echo trans('no_request_found_standart'); ?>" // Message personnalisé
        }
        });
        tableEtude.buttons().container().insertBefore( '#etudetbl');
        $('#ajoutGroupe').on('click', function() {
            var nom_groupe = $("#nom_groupe").val();
            var validatedNom_groupe = validate_standart("error-nom_groupe","nom_groupe");
            $("#loadbutton").css("display", "block");
            if (validatedNom_groupe) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo site_url('GroupeEtude/creationGroupe_etude');?>",
                    data: {
                            'nom_groupe': nom_groupe
                        },
                    //dataType:'json',
                    success: function(datas){
                        //console.log(datas);
                        var data= JSON.parse(datas);
                        if (data.result) {
                            $('#groupe').val(data.id_groupe);
                            //$('#ajoutGroupe').prop( "disabled", true );
                        setTimeout(() => {
                            $("#loadbutton").css("display", "none");
                            $("#ajoutGroupe").css("display","none");
                            $("#modifierGroupe").css("display","block");
                        }, 1000);
                            
                        }else{
                            if (!data.nom_groupe){
                                validate_standart("error-nom_groupe","nom_groupe");
                            }else{
                                if (data.doublon) {
                                    alert("<?php echo trans('tentative_doublon');?>");
                                }else{
                                    alert("<?php echo trans('erreur_produit');?>");
                                }
                            }
                        setTimeout(() => {
                            $("#loadbutton").css("display", "none");
                        }, 1000);
                        }
                    }
                });
            }
        });
        $('#modifierGroupe').on('click', function() {
            var nom_groupe = $("#nom_groupe").val();
            var id_groupe = $('#groupe').val();
            var validatedNom_groupe = validate_standart("error-nom_groupe","nom_groupe");
            $("#loadbutton").css("display", "block");
           // console.log(id_groupe);
            if (validatedNom_groupe) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo site_url('GroupeEtude/modificationGroupe_etude');?>",
                    data: {
                            'id_groupe': id_groupe,
                            'nom_groupe': nom_groupe
                        },
                    //dataType:'json',
                    success: function(datas){
                        //console.log(datas);
                        var data= JSON.parse(datas);console.log(data);
                        if (data.result) {
                            //$('#groupe').val(data.id_groupe);
                            //$('#modifierGroupe').prop( "disabled", true );
                        }else{
                            if (!data.nom_groupe){
                                validate_standart("error-nom_groupe","nom_groupe");
                            }else{
                                if (data.doublon) {
                                    alert("<?php echo trans('tentative_doublon');?>");
                                }else{
                                    alert("<?php echo trans('erreur_produit');?>");
                                }
                            }
                        }
                        setTimeout(() => {
                            $("#loadbutton").css("display", "none");
                        }, 1000);
                    }
                });
            }
        });

        $('#ajoutEtude').on('click', function() {
            var groupe = $('#groupe').val();
            //console.log(groupe);
            //var groupe = "0";
            if (groupe && groupe!="") {
                var idEtude=  $('#idEtude').find(':selected').val();
                var codeEtude=  $('#idEtude').find(':selected').text();
                var idGroupe = $("#groupe").val();
                var validatedEtude = validate_etude("error-etude","idEtude");
               
                if (validatedEtude) {
                    $.ajax({
                        type: 'POST',
                        url: "<?php echo site_url('GroupeEtude/creationEtude');?>",
                        data: {
                                'idEtude': idEtude,
                                'idGroupe': idGroupe,
                            },
                        //dataType:'json',
                        success: function(datas){
                            var data= JSON.parse(datas);//console.log(data);
                            if (data.result) {
                                var datagroupe =data.result;
                                var newRow = [ codeEtude, '<button class="btn btn-primary" type="button" data-id="' + idEtude + '" onclick="supprimerEtude(\'' + idEtude + '\')"><i class="fa fa-trash"></i></button>'];
                                tableEtude.row.add(newRow).draw(false);
                                //$('#idEtude option[value="' + idEtude + '"]').remove();
                                $('#idEtude option[value="' + idEtude + '"]').prop('disabled', true);
                                $("#idEtude").val('0');
                            }else{
                                if (!data.etude){
                                    validate_standart("error-etude","idEtude");
                                }else{
                                    if (data.doublon) {
                                        alert("<?php echo trans('msg_etude_autre_groupe');?>");
                                    }else{
                                        alert("<?php echo trans('erreur_produit');?>");
                                    }
                                }
                            }
                        }
                    });
                }
            }else{
                alert('<?php echo trans('msg_ajouter_nom_groupe');?>');
            }
        });


        var tableAvance=$('#avancetbl').DataTable({
            lengthChange: false,
            searching: false,
            info: false,
            paging: false,
            select:true,
			select: {
				style: 'single'
			},
        language: {
            emptyTable: "<?php echo trans('no_request_found_standart'); ?>" // Message personnalisé
        }
        });
        tableAvance.buttons().container().insertBefore( '#avancetbl');

        $('#ajoutAvance').on('click', function() {
            var groupe = $('#groupe').val();
            //console.log('avanvr');
            //var groupe = "0";
            if (groupe && groupe!="") {
                var objetAvance = $("#objetAvance").val();
                var validatedAvance = validate_standart("error-objetAvance","objetAvance");
                var idGroupe = $("#groupe").val();
                if (validatedAvance) {
                    
                    $.ajax({
                            type: 'POST',
                            url: "<?php echo site_url('GroupeEtude/creationObjetAvance');?>",
                            data: {
                                    'objet': objetAvance,
                                    'idGroupe': idGroupe,
                                },
                            //dataType:'json',
                            success: function(datas){
                                var data= JSON.parse(datas);console.log(data);
                                if (data.result) {
                                    var datagroupe =data.result;
                                    var newRowAvance = [ objetAvance, '<button type="button" class="btn btn-primary" data-id="' + data.idObjet + '" onclick="supprimerAvance(\'' + data.idObjet + '\')"><i class="fa fa-trash"></i></button>'];
                                    tableAvance.row.add(newRowAvance).draw(false);
                                    $("#objetAvance").val('');
                                }else{
                                    if (!data.objet){
                                        validate_standart("error-objetAvance","objetAvance");
                                    }else{
                                        if (data.doublon) {
                                            alert("<?php echo trans('msg_objet_existe');?>");
                                        }else{
                                            alert("<?php echo trans('erreur_produit');?>");
                                        }
                                    }
                                }
                            }
                    });
                }
            }else{
                alert("<?php echo trans('msg_ajouter_nom_groupe');?>");
            }
        });
    });
    function creationDoublon(){
        var nom_groupe = $("#nom_groupe").val();
        $.ajax({
                type:'POST',
                url:"<?php echo site_url('groupeEtude/creationGroupe_etude');?>",
                data:{'nom_groupe':nom_groupe},
                success:function(result){
                    var data=JSON.parse(result)
                    if (data.length!=0) {
                        $("#showDoublon").css("display", "block");
                    }else{
                        document.getElementById('formSubmit').click();
                        $("#showDoublon").css("display", "none");
                    }
                }
            });
    }
    
    function validate_standart(error_label,champ)
    {
        var ok = false;
        if ($('#'+champ).val()!=''){
            $("#"+error_label).html("");
            ok = true;
        }else{
            $("#"+error_label).html("<?php echo trans('error-champ-vide') ?>");
            ok = false;
        }
		return ok;
    }
    
    function validate_etude(error_label,champ)
    {
        var ok = false;
        if ($('#'+champ).find(':selected').val()!='0'){
            $("#"+error_label).html("");
            ok = true;
        }else{
            $("#"+error_label).html("<?php echo trans('choisir_etude') ?>");
            ok = false;
        }
		return ok;
    }
    function supprimerEtude(idEtude)
    {
        var tableEtude = $('#etudetbl').DataTable();
       /* var rowData;
        tableEtude.rows(function(idx, data, node) {
            if ($(node).find('button').data('id') === parseInt(idEtude)) {
                    rowData = data;
                    return true;
                }
                return false;
            });*/
        
            $('#idEtude option[value="' + idEtude + '"]').prop('disabled', false);
        $.ajax({
                type:'POST',
                url:"<?php echo site_url('groupeEtude/supprimerEtude');?>",
                data:{'idEtude':idEtude},
                success:function(result){
                    var data=JSON.parse(result)
                    if (!data.result) {
                        alert("<?php echo trans('erreur_produit');?>");
                    }else{
                        tableEtude.rows(function(idx, data, node) {
                        return $(node).find('button').data('id') === parseInt(idEtude);
                        }).remove().draw(false);
                    }
                }
        });
    }
    function supprimerAvance(idAvance)
    {
        var tableAvance = $('#avancetbl').DataTable();
        $.ajax({
                type:'POST',
                url:"<?php echo site_url('groupeEtude/supprimerAvance');?>",
                data:{'idAvance':idAvance},
                success:function(result){
                    var data=JSON.parse(result);
                    //console.log(data);
                    if (!data.result) {
                        alert("<?php echo trans('erreur_produit');?>");
                    }else{
                        tableAvance.rows(function(idx, data, node) {
                        return $(node).find('button').data('id') === parseInt(idAvance);
                        }).remove().draw(false);
                    }
                }
        });
    }
</script>
</html>
     
   