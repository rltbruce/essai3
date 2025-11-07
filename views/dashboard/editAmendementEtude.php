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
        .centrer {
            display: flex;
            flex-direction: column; /* Pour s'assurer que le contenu reste empilé verticalement */
            align-items: center;    /* Centrage horizontal */
            justify-content: center; /* Centrage vertical */
            text-align: center;      /* Pour centrer le texte également */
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
    <!-- bootstrap datepicker -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/dist/css/skins/skin-blue.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/css/style.css'); ?>">
    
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
                        default:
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
                    <h3>
                            <?php echo trans('edit_amendement_etude'); ?> | <?php echo trans('study'); ?> : <?php echo $clients->code ; ?>
                    </h3>
                <div id="showDoublon" style="display:none;color:red"><span><?php echo trans('tentative_doublon')?></span></div>
                </section>
                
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
                                <input type="hidden" name="montantAncien" value ="<?php echo $amendement->montant ; ?>">
                                <input type="hidden" name="dateAncien" value ="<?php echo $amendement->date ; ?>">
                                <input type="hidden" name="justificatifAncien" value ="<?php echo $amendement->justificatif ; ?>">
                                <fieldset>
                                <legend></legend>
                                    <div class="form-group">
                                        
                                        <div class="row flex-row align-items-end">
                                            <div class="col-xs-3">
                                                <div>
                                                    <label for=""><?php echo trans('amendements') ?><span style="color:red;">*</span></label> <br>
                                                    <input type="text" class="form-control" id="montant" name="montant"  value="<?php echo $amendement->montant ; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-xs-4">
                                                <div>
                                                    <label for=""><?php echo trans('dateChangeOrder');?> <span style="color:red;">*</span></label>
                                                    <div class="input-group date" style="width:100%">
                                                            <div class="input-group-addon">
                                                                <i class="fa fa-calendar"></i>
                                                            </div>
                                                            <input type="text" value="<?php echo $amendement->date ; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" id="date" name="date" autocomplete="on" required="required">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-xs-5">
                                                <div class="">
                                                    <legend><h4><a href="#" data-toggle="tab"><?php echo trans('justificatifChangeOrder');?></a></h4></legend>
                                                    <div>
                                                        <?php 
                                                            $filename = site_url($this->config->item('folder_name_justificatif_changeorder') . $amendement->justificatif);
                                                            $file = explode(".", $filename);
                                                            $file_extension = end($file);
                                                            
                                                            if($file_extension=="pdf" || $file_extension=="PDF")
                                                            {
                                                                ?>
                                                                    <iframe src="<?php echo site_url('ViewFile/showfilePdf/'. $amendement->justificatif.'/folder_name_justificatif_changeorder'); ?>" width="150" height="150" title="" border-width:2px></iframe> <br/>                                                                                                      
                                                                    <a id="dynamicLinkCOpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
                                                                    
                                                                <?php
                                                            }
                                                            else
                                                            {
                                                                ?>
                                                                
                                                                    <img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage/'. $amendement->justificatif.'/folder_name_justificatif_changeorder'); ?>" style="width: 100px; height: 100px;" /><br/>
                                                                    <?php if (($amendement->justificatif != "") && (strlen($file_extension) <=4)) { ?><br><br>
                                                                    
                                                                    <a id="dynamicLinkCO" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a> <br>
                                                                    <?php }?>
                                                                <?php
                                                            }
                                                        ?>
                                                    </div>
                                                    <div>
                                                        <div class="row flex-row">
                                                            <label for="" id="label-justificatif"><?php echo trans('upload_proof');?></label>
                                                            <input class="justificatifChangeOrder_to_dropbox" id="justificatifChangeOrder_to_dropbox" type="file" name="justificatif_ChangeOrder" style="display:none" onchange="getFileInfo(0,'selectedfilesChangeOrder','justificatifChangeOrder_to_dropbox'); " />
                                                            <input type="text" id="selectedfilesChangeOrder" onfocus ="activationFile(true)" onblur ="activationFile(false)" style="margin:0px 3px 0px 3px"/>
                                                            <input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfiles(0,'justificatifChangeOrder_to_dropbox');" />
                                                            <div id="label-upload-justificatifChangeOrder"><span style="color:red;"></span> </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row flex-row">
                                            <div class="col-xs-3">
                                                <div id="error-montant" class="montant-error" style="color:red;"></div>
                                            </div>
                                            <div class="col-xs-4">
                                                <div id="error-date" class="date-error" style="color:red;"></div>
                                            </div>
                                            <div class="col-xs-5">
                                                <div id="error-justificatif" class="justificatif-error" style="color:red;"></div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                                
                                </fieldset>
                                	<br>
                                </br>
                                    
                                <div class="form-group">
                                    <a class="btn btn-primary" href="<?php echo site_url('AmendementEtude/showAmendement')?>/<?php echo $clients->id ; ?>"><?php echo trans('back'); ?></a>
                                    <div style="display:none">
                                        <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('registration_btn_save'); ?>" />
                                    </div>
                                    <input type="button" id="formSubmits" name="formSubmits" class="btn btn-primary" value="<?php echo trans('registration_btn_save'); ?>" onclick="ckeckAmendement()"/>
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
<!-- bootstrap datepicker -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
    
<script type="text/javascript">

    var myVar;

    function myFunction() {
        var screenWidth = screen.width;
    var screenHeight = screen.height;
            var dynamicLinkCO = document.getElementById("dynamicLinkCO");
            var urlCO= "<?php echo site_url('showFileCOIm/');?>";
            if (dynamicLinkCO) {
                dynamicLinkCO.href = urlCO+screenWidth+"/"+screenHeight+"/"+"<?php echo $amendement->justificatif;?>";
            }
            
            var dynamicLinkCOpdf = document.getElementById("dynamicLinkCOpdf");
            var urlCOpdf= "<?php echo site_url('showFileCOPd/' . $amendement->justificatif);?>";
            if (dynamicLinkCOpdf) {
                dynamicLinkCOpdf.href = urlCOpdf;
            }
        
        myVar = setTimeout(showPage, 1000);
    }
    function showPage() {
        document.getElementById("loader").style.display = "none";
        document.getElementById("myDiv").style.display = "block";
        //$('#example').DataTable().columns.adjust().responsive.recalc();
    }
    $(document).ready(function() {
        $('.datepicker').datepicker({
                format: 'dd/mm/yyyy',
                endDate: '+0d',
                autoclose: true,
                assumeNearbyYear: true
            });
       
    });
    function ckeckAmendement(){
        var montant = $("#montant").val();
        var date = $("#date").val();
        var montant = $("#montant").val();
        var validatemontant = validate_standart("error-montant","montant");
        var validatedate = validate_standart("error-date","date");
        //var validatejustificatif = validate_standart("error-justificatif","justificatifChangeOrder_to_dropbox");
         if (validatemontant && validatedate) {
            //console.log(form_data);
            $.ajax({
                    type:'POST',
                    url:"<?php echo site_url('amendementEtude/checkAmendementModified');?>",
                    data:{'montant':montant,'date':date},
                    success:function(result){
                        var data=JSON.parse(result);console.log(data);
                        if (data.result) {
                            $("#error-montant").html("");
                            $("#error-date").html("");
                            document.getElementById('formSubmit').click();
                        }else{
                            if (data.resultMontant==false) {
                                $("#error-montant").html("<?php echo trans('error-champ-vide') ?>");
                            }
                            if (data.resultDate==false) {
                                $("#error-date").html("<?php echo trans('error-champ-vide') ?>");
                            }
                        }
                    }
                });
        }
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
    
    function getfiles(cnt,justificatif){
        if (cnt > 0){
            document.getElementById(justificatif+cnt).click();
        }else{
            document.getElementById(justificatif).click();
        }
                
    }
    function getFileInfo(cnt,selectfile_id,justificatif){
        
        var fileInput = document.getElementById (justificatif);
        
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
                        console.log(message);
                    }
        } else {
            if (fileInput.value == "") {
                message += "Please browse for one or more files.";
                message += "<br />Use the Control or Shift key for multiple selection.";
            }
            else {
                message += "Your browser doesn't support the files property!";
                message += "<br />The path of the selected file: " + fileInput.value;
            }
        }
        //alert(message);
        document.getElementById(selectfile_id).value = message;
         
        if ($("#justificatifChangeOrder_to_dropbox" ).val()!= ""){
                
            validate_proof_files("#justificatifChangeOrder_to_dropbox", "#label-upload-justificatifChangeOrder", '#formSubmit',$("#selectedfilesChangeOrder").val(),2000000);
                            
        }
    }
    //jQuery form validation function for the proof files (justificatif et RIB)
    function validate_proof_files(input_id, label_id, input_submit, label_text,taill)
    {
        var data_image = $(input_id).prop('files');
        if (data_image) {
            if (data_image.length!=0) {
                
            var size = data_image[0]["size"];
                    var type = data_image[0]["type"];
                    var txt_taill = taill/1000000;
                    //The file needs to be an image or a pdf and the size needs to be less than 8MB
                //alert(type);
                    if(type != "image/jpg" && type != "image/jpeg" && type != "image/png" && type != "image/gif" && type != "application/pdf" || size > taill)
                    {
                            $(label_id).addClass("justificatif-error");
                            $(label_id).html("<i class='fa fa-warning'></i> <?php echo trans('proofs_msg')?>"+txt_taill+"MB");
                            $(input_submit).attr("disabled", "disabled");

                            return false;
                    }
                    else
                    {
                            $(label_id).removeClass("justificatif-error");
                        // alert(label_text);
                            $(label_id).html('<span style="color:#157095 ;">'+label_text+'</span>');
                            $(input_submit).removeAttr("disabled");

                            return true;
                    }
            }else{
                $(label_id).addClass("justificatif-error");
                $(label_id).html("<?php echo trans('error-champ-vide')?>");
                return false;
            }
        }else{
            $(label_id).addClass("justificatif-error");
            $(label_id).html("<?php echo trans('error-champ-vide')?>");
            return false;
        }
    
                    
    }
    function activationFile(activation){
        $( "#selectedfilesChangeOrder").prop( "disabled", activation );
    }
        
</script>
</html>
     
   