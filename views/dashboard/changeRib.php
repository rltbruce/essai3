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
        //Get etude ajouté by Bruce 03022022
        function changeEtude() {
            var codeEtude = $('#codeEtude').val();
            var rib = $('#input-rib-paiement-patient').val();
            var max_length=25;
            $.ajax({
                type:'POST',
                url:"<?php echo site_url('dashboard/getEtudebyCode');?>",
                data:{'codeEtude':codeEtude},
                success:function(datas){
                    
                    var data= JSON.parse(datas);
                    //console.log(data);
                    if (data.status==true) { 
                        
                        $("#input-rib-paiement-patient").attr("maxlength", data.etude.nombreRib);console.log(data.etude.nombreBic);
                        $("#bicPaiement").attr("maxlength", data.etude.nombreBic);
                        $('#input-rib-paiement-patient').val(rib.substring(0, parseInt(data.etude.nombreRib)));
                        $("#symboleRibCurrent").val(data.etude.symboleRib);
                        $("#nombreRibCurrent").val(data.etude.nombreRib);
                        $("#nombreBicCurrent").val(data.etude.nombreBic); 
                        $("#id_etude").val(data.etude.id);                     

                        $("#error-etude-patient").hide();
                        $("#formSubmit").removeAttr("disabled"); 
                        
                        var id='input-rib-paiement-patient';
                        var label_error='error-rib-patient';
                        var rib_value       = $("#" + id).val();
                        var ok = false;
                        if (rib_value!="") {                                   
                            var symboleRibCurrent=$("#symboleRibCurrent").val();

                            if(rib_value.length === parseInt(data.etude.nombreRib) ){ 
                            var rib_v = rib_value.match(/[a-zA-Z]/g);
                                if (rib_v) {
                                    if (rib_v.length != parseInt(data.etude.nombreRib)) {
                                        $("#" + hidden_value).val(data.etude.symboleRib+rib_value);
                                        $("#formSubmit").removeAttr("disabled");
                                        $("#error-rib-patient").hide();
                                        ok= true;
                                    }                                
                                }else{
                                    $("#formSubmit").removeAttr("disabled");
                                    $("#error-rib-patient").hide();
                                    ok= true;
                                } 
                            }
                            if (ok == false	){
                                //console.log(statuRib);
                                $("#error-rib-patient").show();
                                $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('nombrerib_error1'); ?>"+" "+ data.etude.nombreRib +" "+"<?php echo trans('nombrerib_error2'); ?>"+" "+"</span>");
                            
                                $("#formSubmit").attr("disabled", "disabled");
                                        
                            }
                        } 
                        validationBic();
                    }else{
                        $("#error-etude-patient").html("<?php echo trans('code_etude_inexistant');?>");
                        $("#error-etude-patient").show();
                        $("#formSubmit").attr("disabled", "disabled");
                    }
                    
                    
                                      
                }
            });
        }
    //jQuery form validation for the emails input
function validate_rib(id,label_error,hidden_value)
{
	
    var rib_value       = $("#" + id).val();
    var ok = false;
    var symboleRibCurrent=$("#symboleRibCurrent").val();
    var nombreRibCurrent=$("#nombreRibCurrent").val();

    if(rib_value.length === parseInt(nombreRibCurrent) ) { 
        var rib_v = rib_value.match(/[a-zA-Z]/g);
            if (rib_v) {
                if (rib_v.length != parseInt(nombreRibCurrent)) {
                    $("#formSubmit").removeAttr("disabled");
                    $("#error-rib-patient").hide();
                    ok= true;
                }                                
        }else{
            $("#formSubmit").removeAttr("disabled");
            $("#error-rib-patient").hide();
            ok= true;
        }
    }
                if (ok == false	){
				//console.log(statuRib);
                $("#error-rib-patient").hide();
				$("#error-rib-patient").show();
                const element = document.querySelector('#error-rib-patient');
                const elementbic = document.querySelector('#error-bic-patient');

                const display = elementbic.style.display;
                if(display!=="none"){
                    $("#error-bic-patient").removeClass("col-xs-offset-6");
                    elementbic.setAttribute("class", "col-xs-6");
                }
                $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('nombrerib_error1'); ?>"+" "+ nombreRibCurrent +" "+"<?php echo trans('nombrerib_error2'); ?>"+" "+"</span>");
                   
              $("#formSubmit").attr("disabled", "disabled");
				
			}else{
                const element = document.querySelector('#error-rib-patient');
                const elementbic = document.querySelector('#error-bic-patient');

                const display = elementbic.style.display;
                if(display!=="none"){
                    $("#error-bic-patient").removeClass("col-xs-6");
                    elementbic.setAttribute("class", "col-xs-offset-6");
                }
            }
	return ok;
}
function validationBic()
    {   
        var maxlengthBic=$("#nombreBicCurrent").val();
        var ok = false;
        $("#bicPaiement").attr("maxlength", maxlengthBic);
        var bicValue = $("#bicPaiement").val();
        if (bicValue.length===parseInt(maxlengthBic)) {
            $("#error-bic-patient").css("display","none");
            $("#formSubmit").removeAttr("disabled");
            ok=true;
        }
        

        if (ok==false) {
            $("#formSubmit").attr("disabled", "disabled");
            $("#error-bic-patient").css("display","none");
            $("#error-bic-patient").css("display","block");
            const element = document.querySelector('#error-rib-patient');
            const elementbic = document.querySelector('#error-bic-patient');

            const display = element.style.display;
            if(display==="none"){
                elementbic.setAttribute("class", "col-xs-offset-6");
            }else{
                elementbic.setAttribute("class", "col-xs-6");
            }
            $("#error-bic-patient").html("<span style='color:red!important;'><?php echo trans('nombrebic_error1'); ?>"+" "+ maxlengthBic +" "+"<?php echo trans('nombrebic_error2'); ?>"+" "+"</span>");
            
        }
        return ok;
    }
     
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
                            <?php echo trans('modification_rib'); ?>
                    </h1>
                </section>
                <div class="login-logo" >
                   
                </div>
                <!-- Content Header (Page header) -->
    
                <!-- Main content -->
                <section class="content" >       
                    <!-- Custom Tabs -->
                    <div class="nav-tabs-custom" style="background:#FAFAFA">                    
                        
                        <div class="tab-content" >
                            <div class="tab-pane active" id="tab_1">
                                <!-- /.box-header -->
                                <div class="box-body no-padding">
                                <form  onSubmit="return confirmation();" action="" method="post" id="frmModifRib" enctype="multipart/form-data" >
                                
                                    <input type="hidden" id="symboleRibCurrent" name="symboleRibCurrent" value="<?php echo $etude->symboleRib;?>">
                                    <input type="hidden" id="nombreRibCurrent" name="nombreRibCurrent" value="<?php echo $etude->nombreRib;?>">
                                    <input type="hidden" id="nombreBicCurrent" name="nombreBicCurrent" value="<?php echo $etude->nombreBic;?>">
                                    <input type="hidden" id="nom_patient" name="nom_patient" value="<?php echo $user['name'];?>">
                                    <input type="hidden" id="prenom_patient" name="prenom_patient" value="<?php echo $user['username'];?>">
                                    <input type="hidden" id="id_etude" name="id_etude" value="<?php echo $etude->id;?>">
                                <fieldset>
                                    <legend><h4><a href="#" data-toggle="tab"><?php echo trans("etude");?></a></h4></legend>	
                                        
                                        <div class="form-group" style="width:50%">
                                        
                                            <label><?php echo trans('registration_study_code') ?><span style="color:red;">*</span></label> <br>			
                                                
                                                <input type="text" class="form-control" id="codeEtude" name="codeEtude" placeholder="<?php echo trans('registration_study_code'); ?>"  value="<?php echo $etude->code;?>" required onchange="javascript: changeEtude()"
                                                onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) ||(event.charCode > 96 && event.charCode < 123)|| (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)">
                                                <div id="error-etude-patient" class="rib-error" style="color:red;"></div> 	    
                                                        
                                        </div>
                                                
                                        </fieldset>	
                                    </br>
                                    <fieldset>
                                    <legend><h4><a href="#" data-toggle="tab"><?php echo trans("num_rib").'('.trans('rib_status').')';?></a></h4></legend>	
                                        
                                        <div class="form-group" style="width:50%">
                                        
                                            <label><b><?php echo trans('name_bank')?><span style="color:red;">*</span></b></label>
                                                
                                            <div class="input-group col-xs-12" style="width:95%">  
                                                <input type="text" class="form-control input-paiement-patient" id="name_bankPaiement" name="name_bankPaiement" placeholder="" value="" required>
                                
                                            </div><br>
                                            
                                            <label><b><?php echo trans('num_rib')?><span style="color:red;">*</span></b></label>
                                        
                                                <div class="input-group col-xs-12" style="width:95%">                   
                                            
                                                    <span class="input-group-addon" id="symboleRib"><?php echo $etude->symboleRib;?></span>
                                                            
                                                    <input  type="text" class="form-control input-paiement-patient" id="input-rib-paiement-patient" name="ribPaiement" maxlength="<?php echo $etude->nombreRib;?>" placeholder="" value="" 
                                                            onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123)|| (event.charCode > 47 && event.charCode < 58)"  onkeyup="javascript:validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient')">
                                                    <span class="input-group-addon">BIC</span> 
                                                    <input type="text" maxlength="<?php echo $etude->nombreBic;?>" class="form-control input-paiement-patient" id="bicPaiement" name="bicPaiement" placeholder="" value="" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 47 && event.charCode < 58)" onkeyup="javascript:validationBic()" required>
                                            
                                                </div>
                                                        <div>
                                                            <span id="error-rib-patient" class="rib-error col-xs-6"></span>
                                                            <span id="error-bic-patient" class="bic-error "></span>                                                
                                                        </div><br>   	    
                                                        
                                        </div>
                                                
                                        </fieldset>	
                                    </br>
                                    <fieldset>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-xs-6" style="width:100%">
                                                    
                                                    <legend><h4><a href="#" data-toggle="tab"><?php echo trans('uploaded_rib');?></a></h4></legend>	
                                                    
                                                    <div class="form-group">
                                                    
                                                    <label id="label-upload-rib-patient"><?php echo trans('upload_copie_RIB');?><span style="color:red;">*</span> </label>
                                                    <input type="file" name="ribToDropboxPatient" id="rib-to-dropbox-patient" style="display:none" onchange="getFileInfo('','selectedfileRib','rib-to-dropbox-patient'); " />
                                                    <input type="text" id="selectedfileRib" required/>
                                                    <input type="hidden" id="ancien-selectedfileRib" style="width:40%"/>
                                                    <input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfiles('','rib-to-dropbox-patient');" />
                                                    <input type="hidden" id="nouveau-justificatifRib" name="nouveau-justificatifRib" value=""/>
                                                    <label id="label-upload-rib"><span style="color:red;"></span> </label>
                                                    
                                                    </div>
                                                </div>                                    
                                                
                                            </div>
                                        </div>
                                    </fieldset>
                                    
                                    <div class="form-group">
                                            <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('send');?>" />
                                    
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
            <div id="dialogeinsertFileRibModif" style="display: none;" align="center" tabindex="1" >
				<p><?php echo trans("patienter") ?></p>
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
    
  //jQuery form validation function for the proof files (justificatif et RIB)
  function validate_proof_files(input_id, label_id, input_submit, label_text,taille)
    {
            //Get photo infos
            var data_image = $(input_id).prop('files');
            if (data_image.length!=0) { //ajouter by Bruce 24112021
               
            var size = data_image[0]["size"];
            var type = data_image[0]["type"];            
            var txt_taille = taille/1000000;

            //The file needs to be an image or a pdf and the size needs to be less than 8MB
            if(type != "image/jpg" && type != "image/jpeg" && type != "image/png" && type != "image/gif" && type != "application/pdf" || size > 2000000)
            {
                    $(label_id).addClass("justificatif-error");
                    $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "<?php echo trans('proofs_msg')?>"+txt_taille+"MB");
                    $(input_submit).attr("disabled", "disabled");

                    return false;
            }
            else
            {       

                    $(label_id).removeClass("justificatif-error");
                       // alert(label_text);
                        //$(label_id).html('<span style="color:#157095 ;">'+label_text+'</span>');
                        $(input_submit).removeAttr("disabled");
                        var nomP = $("#nom_patient").val();
                        var prenomP = $("#prenom_patient").val();
                        var idEtude = $("#id_etude").val();
                        var codeEtude = $('#codeEtude').val();
                        
                        var file_data = $(input_id).prop('files')[0];
                            var form_data = new FormData();
                            form_data.append('file', file_data);
                            form_data.append('nom_patient', nomP);
                            form_data.append('prenom_patient', prenomP);
                            form_data.append('idEtude', idEtude);
                            form_data.append('codeEtude', codeEtude);
                            console.log(nomP);
                            console.log(prenomP);
                            //console.log("<//?php echo $demande->idEtude; ?>");
                            //$(input_submit).attr("disabled", true);
                            if (input_id=='#rib-to-dropbox-patient') {
                                    if ($('#selectedfileRib').val()!='' && $('#ancien-selectedfileRib').val()!=$('#selectedfileRib').val()) {
                                        
                                        $("#dialogeinsertFileRibModif").dialog({
                                            closeOnEscape: false,
                                                modal: true,
                                                title: "<?php echo trans('traitement_fichier');?>",
                                                minHeight: 50,
                                                open: function(event, ui) {
                                                    $(".ui-dialog-titlebar").css("display","none");;
                                                    $(".ui-dialog-titlebar-close").css("display","none");
                                                    $('.ui-dialog').focus();
                                                }							
                                            });
                                        $.ajax({
                                            type: "POST",
                                            enctype: 'multipart/form-data',
                                            url:"<?php echo site_url('home/insertRIBInscription');?>",
                                            data: form_data,
                                            processData: false,
                                            contentType: false,
                                            cache: false,

                                            success: function (resultribp) {//console.log(result);
                                                var datresultribp = JSON.parse(resultribp);
                                                if (datresultribp.resultribp==false) {
                                                    $(label_id).addClass("justificatif-error");
                                                    $(label_id).html("<i class='fa fa-warning'></i> " + label_text + " -<?php echo trans('impossible_telecharger');?> ");
                                                   // $(input_submit).attr("disabled", "disabled");
                                                    //if (input_id=='#rib-to-dropbox-patient') {                                    
                                                        $('#rib-to-dropbox-patient').val('');
                                                        $('#justificatifRib').val('');
                                                    //}
                                                    
                                                    setTimeout(function(){
                                                        $('#dialogeinsertFileRibModif').dialog("close");
                                                    }, 2000);
                                                    return false;
                                                }else{
                                                    if ($("#nouveau-justificatifRib").val()!="") {
                                                        $.ajax({
                                                                    type: "POST",
                                                                    url:"<?php echo site_url('home/deleteFilejustificatif');?>",
                                                                    data: {'name':$("#nouveau-justificatifRib").val(),'type':'justificatifrib'},

                                                                    success: function (resresultribp) {                                                                        
                                                                        $("#nouveau-justificatifRib").val(datresultribp.nomFile);
                                                                        var fileInput = document.getElementById ('rib-to-dropbox-patient');
                                                                    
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
                                                                            }

                                                                        }
                                                                        $('#ancien-selectedfileRib').val(message);
                                                                        setTimeout(function(){
                                                                            $('#dialogeinsertFileRibModif').dialog("close");
                                                                        }, 2000);
                                                                    }
                                                        });
                                                        
                                                    }else{
                                                        $("#nouveau-justificatifRib").val(datresultribp.nomFile);
                                                        var fileInput = document.getElementById ('rib-to-dropbox-patient');
                                                                    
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
                                                                            }

                                                                        }
                                                                        $('#ancien-selectedfileRib').val(message);
                                                                        setTimeout(function(){
                                                                            $('#dialogeinsertFileRibModif').dialog("close");
                                                                        }, 2000);
                                                    }
                                                     
                                                    return true;
                                                }

                                            }
                                        });
                                    }     
                                    
                                }
                    $(label_id).removeClass("justificatif-error");
                    //$(label_id).html(label_text);
                    $(input_submit).removeAttr("disabled");

                    return true;
            } 
            }
    }
    function getfiles(cnt,justificatif){
   // alert(cnt)
    document.getElementById(justificatif+cnt).click();   
    
    }
    
function getFileInfo(cnt,selectfile_id,justificatif){
	 var fileInput = document.getElementById (justificatif+cnt);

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
         }
     } 
     else {
         if (fileInput.value == "") {
             message += "Please browse for one or more files.";
             message += "<br />Use the Control or Shift key for multiple selection.";
         }
         else {
             message += "Your browser doesn't support the files property!";
             message += "<br />The path of the selected file: " + fileInput.value;
         }
     }
    // alert(message);
    document.getElementById(selectfile_id+cnt).value = message;
}
        $('#frmModifRib').on('change', function() {
		//validate_proof_files("#justificatif", "#label-justificatif", "#formSubmit", '< ?php echo trans('proof');?><span style="color:red;">*');
            validate_proof_files("#rib-to-dropbox-patient", "#label-upload-rib", "#formSubmit", '<?php echo trans('upload_copie_RIB');?> <span style="color:red;">*',2000000);
        
        
        // var rib_value= $("#input-rib-paiement-patient").val();
        // if (rib_value!="") {
        //     validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');            
        // }
        
       
    });

    
    function confirmation() {
    	var resu = false;
		var resu1 = false;
		var resu2 = false;
		
            resu = validate_proof_files("#rib-to-dropbox-patient", "#label-upload-rib", "#formSubmit", '<?php echo trans('upload_copie_RIB');?> <span style="color:red;">*');
            resu1=validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');
            resu2 =validationBic();
            //alert (resu +','+resu1+','+resu2);
            
            var text = "<?php echo  trans('confirm_modif_rib') ?>";
            if ((resu==false && resu1==false && resu2==false ) || (resu==false || resu1==false || resu2==false)){
                alert ("<?php echo  trans('invalid_champ') ?>");
                return false;
            }
		
	    return confirm(text);
    }
</script>
</html>
     
   