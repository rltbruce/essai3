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
    <!--script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRA&libraries=places,geometry&sensor=true" async defer></script-->
   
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
<script>
    
    function validate_pwd(id,label_error)
{
	
    var str       = $("#" + id).val();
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
    function getfile(){
    document.getElementById('rib-to-dropbox-patient').click();
    //document.getElementById('selectedfile').value=document.getElementById('rib-to-dropbox-patient').value
}
function getfiles(){
    document.getElementById('justificatif').click();
    //document.getElementById('selectedfiles').value=document.getElementById('justificatif').value
};
    //jQuery form validation function for the proof files (justificatif et RIB)
    function validate_proof_files(input_id, label_id, input_submit, label_text,taille)
        {
            //alert("inpu"+input_id);
                //Get photo infos
                var data_image = $(input_id).prop('files');
                var size = data_image[0]["size"];
                var type = data_image[0]["type"];
				var txt_taille = taille/1000000;
                //The file needs to be an image or a pdf and the size needs to be less than 8MB
               //alert(type);
                if(type != "image/jpg" && type != "image/jpeg" && type != "image/png" && type != "image/gif" && type != "application/pdf" || size > taille)
                {
                        $(label_id).addClass("justificatif-error");
                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "<?php echo trans('proofs_msg') ;?>"+txt_taille+"MB");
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
        }
    //jQuery form validation for the emails input
    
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
    //jQuery form validation for the telephones input
   
    
 
 // get ville and postal code
    function get_lat_and_long(input_id, input_target){
        var the_input = document.getElementById(input_id);
        autocomplete = new google.maps.places.Autocomplete(the_input);
        google.maps.event.addListener(autocomplete, "place_changed", function(){
            var place = autocomplete.getPlace();
        });
    }
    function editPassword(ok){
        var password = document.getElementById("password"); 
        var confirm_password = document.getElementById("confirm_password");
        var old_password = document.getElementById("old_password");
        password.disabled = ok;
        confirm_password.disabled  = ok;
        old_password.disabled =  ok;
        document.getElementById("msg").innerHTML=''; 
   }
    function editInfos(ok){
        var password = document.getElementById("password"); 
        var confirm_password = document.getElementById("confirm_password");
        var old_password = document.getElementById("old_password");
        password.disabled = ok;
        confirm_password.disabled  = ok;
        old_password.disabled =  ok;
        document.getElementById("msg").innerHTML=''; 
   }
   //var password = document.getElementById("password"), confirm_password = document.getElementById("confirm_password");
    // commenté pour suppression controle sur les champs mots de passes by Lalaina 27102021
    /*function validate() { 
        var msg; 
        var str = document.getElementById("password").value; 
        var result =false;
        if ( (str.length >=6) && (str.match(/[a-z]/g).length > 0) && (str.match(/[A-Z]/g).length > 0) && (str.match(/[0-9]/g).length > 0) && (str.match( /[^a-zA-Z\d]/g).length > 0)){
            msg = "<p style='color:green'>Mot de passe fort.</p>"; 
          	result= true;
         }else{ 
        	
            msg = "<p style='color:red'>Mot de passe faible.</p>"; 
            password.setCustomValidity("<!?php echo trans('msg_pwd_control') ;?>");
         }
        document.getElementById("msg").innerHTML= msg; 
        return result ;
    }*/
    function confirmation() {
        //alert(document.getElementById("password").value);
        var resu = false;
        var resu1 = false;
        var resu2 = false;
        var resu3 = false;
		var resuEtude = validate_standart("error-etude-patient","codeEtude");
		var resuName = validate_standart("error-name","nom_patient");
		var resufirstname = validate_standart("error-firstname","prenom_patient");
		var resuPays = validate_standart("error-pays","pays");
		var resuVille = validate_standart("error-ville","ville");
		var resuRue = validate_standart("error-rue","rue");
		var resuCodepostal = validate_standart("error-codepostal","codepostal");
		var resuName_bank = false;
        
        var tupeuser="<?php echo $user['type_user'] ?>";console.log(tupeuser);
        var inputpass = document.getElementById("password");
        console.log(inputpass.disabled);
        if (inputpass.disabled) {
            if (tupeuser=="T" || tupeuser=="P") { 
                resu = validate_email('email-patient', 'error-email-patient');
                resu1 =validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');
                resu2 =validate_telephone('telephone-patient', 'error-telephone-patient');
                resu3 =validationBic();
                resuName_bank = validate_standart("error-name_bank","name_bankPaiementFirst");
                if ((resuEtude==false && 
                resuName==false && 
                resufirstname==false && 
                resuPays==false && 
                resuVille==false && 
                resuRue==false && 
                resuCodepostal==false &&
                resuName_bank==false &&
                resu==false &&
                resu1==false && 
                resu2==false && 
                resu3==false) 
                || 
                (
                resuEtude==false || 
                resuName==false || 
                resufirstname==false || 
                resuPays==false || 
                resuVille==false || 
                resuRue==false || 
                resuCodepostal==false ||
                resuName_bank==false || 
                resu==false || 
                resu1==false || 
                resu2==false || 
                resu3==false)){
                    alert ("<?php echo  trans('invalid_champ')  ?>");
                            
                    return false;
                }else {
                    var text = "<?php echo  trans('if_modif_request')  ?>";

                    return confirm(text);
                }
            }else{
                resu = validate_email('email-patient', 'error-email-patient');
                resu2 =validate_telephone_standart('telephone-patient', 'error-telephone-patient');
                if ((resuEtude==false && 
                    resuName==false && 
                    resufirstname==false && 
                    resuPays==false && 
                    resuVille==false && 
                    resuRue==false && 
                    resuCodepostal==false && 
                    resu==false && 
                resu2==false) 
                || 
                (resuEtude==false || 
                    resuName==false || 
                    resufirstname==false || 
                    resuPays==false || 
                    resuVille==false || 
                    resuRue==false || 
                    resuCodepostal==false || 
                    resu==false || 
                    resu2==false)){
                    alert ("<?php echo  trans('invalid_champ')  ?>");
                            
                    return false;
                }else {
                    var text = "<?php echo  trans('if_modif_request')  ?>";

                    return confirm(text);
                }

            }
        } else {
            var pwd =  validate_pwd('password', 'error-pwd-patient');
            var confpwd = validate_confpwd('confirm_password', 'error-confpwd-patient');
            var oldpwd = validate_standart('error-old_password','old_password');
            if (tupeuser=="T" || tupeuser=="P") { 
                resu = validate_email('email-patient', 'error-email-patient');
                resu1 =validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');
                resu2 =validate_telephone('telephone-patient', 'error-telephone-patient');
                resu3 =validationBic();
                resuName_bank = validate_standart("error-name_bank","name_bankPaiementFirst");
                if ((resuEtude==false && 
                resuName==false && 
                resufirstname==false && 
                resuPays==false && 
                resuVille==false && 
                resuRue==false && 
                resuCodepostal==false &&
                resuName_bank==false &&
                pwd==false &&
                confpwd==false &&
                oldpwd==false &&
                resu==false &&
                resu1==false && 
                resu2==false && 
                resu3==false) 
                || 
                (
                resuEtude==false || 
                resuName==false || 
                resufirstname==false || 
                resuPays==false || 
                resuVille==false || 
                resuRue==false || 
                resuCodepostal==false ||
                resuName_bank==false || 
                pwd==false ||
                confpwd==false ||
                oldpwd==false ||
                resu==false || 
                resu1==false || 
                resu2==false || 
                resu3==false)){
                    alert ("<?php echo  trans('invalid_champ')  ?>");
                            
                    return false;
                }else {
                    var text = "<?php echo  trans('if_modif_request')  ?>";

                    return confirm(text);
                }
            }else{
                resu = validate_email('email-patient', 'error-email-patient');
                resu2 =validate_telephone_standart('telephone-patient', 'error-telephone-patient');
                if ((resuEtude==false && 
                    resuName==false && 
                    resufirstname==false && 
                    resuPays==false && 
                    resuVille==false && 
                    resuRue==false && 
                    resuCodepostal==false &&
                    pwd==false &&
                    confpwd==false &&
                    oldpwd==false && 
                    resu==false && 
                resu2==false) 
                || 
                (resuEtude==false || 
                    resuName==false || 
                    resufirstname==false || 
                    resuPays==false || 
                    resuVille==false || 
                    resuRue==false || 
                    resuCodepostal==false ||
                    pwd==false ||
                    confpwd==false ||
                    oldpwd==false || 
                    resu==false || 
                    resu2==false)){
                    alert ("<?php echo  trans('invalid_champ')  ?>");
                            
                    return false;
                }else {
                    var text = "<?php echo  trans('if_modif_request')  ?>";

                    return confirm(text);
                }

            }
        }
	}
	/*function validatePassword() {
        
        if (password.value != confirm_password.value) {
            confirm_password.setCustomValidity("<?php echo trans('msg_pwd_diff') ;?>");
        } else {
            confirm_password.setCustomValidity('');
        }
    }

    
	 password.onchange = validatePassword;
	 confirm_password.onkeyup = validatePassword;

	 
	 $("#password").focusout(function(){
	        validate();
	    });*/
	
	 //Get etude ajouté by Bruce 19042022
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
                    console.log(data);
                    if (data.status==true) {
                    $("#error-etude-patient").hide();
                    $("#telephone-patient").attr("maxlength", data.etude.nombrePhone);
                    $("#input-rib-paiement-patient").attr("maxlength", data.etude.nombreRib);

                    $("#paysEtude").val(data.etude.pays);
                    $("#id_etude").val(data.etude.id);
                    $("#id_devise").val(data.etude.idDevise);                 
                    var rib = $("#input-rib-paiement-patient").val();
                    $("#error-rib-patient").text('');
                    
                    $("#symboleRib").text(data.etude.symboleRib);
                    $("#symboleRibCurrent").val(data.etude.symboleRib);
                    $("#nombreRibCurrent").val(data.etude.nombreRib);
                    $("#nombreBicCurrent").val(data.etude.nombreBic);
                    $("#nombrePhoneCurrent").val(data.etude.nombrePhone);
                    rib = rib.substring(0, data.etude.nombreRib);
                    $("#input-rib-paiement-patient").val(rib);
                       /* if (parseInt(data.etude.id)==142 || parseInt(data.etude.id)==144) {
                            $("#symboleRib").text("BE");
                            $("#symboleRibCurrent").val("BE");
                            rib = rib.substring(0, 14);
                            $("#input-rib-paiement-patient").val(rib);
                        }else{
                            if (data.etude.pays) {
                                if (data.etude.pays=="espagne" || data.etude.pays=="Espagne" || data.etude.pays=="ESPAGNE") {
                                    $("#symboleRib").text("ES");
                                    $("#symboleRibCurrent").val("ES");
                                    rib = rib.substring(0, 22);
                                    $("#input-rib-paiement-patient").val(rib);
                                }else if (data.etude.pays=="allemagne" || data.etude.pays=="Allemagne" || data.etude.pays=="ALLEMAGNE") {
                                    $("#symboleRib").text("DE");
                                    $("#symboleRibCurrent").val("DE");
                                    rib = rib.substring(0, 20);
                                    $("#input-rib-paiement-patient").val(rib);
                                }else{
                                    $("#symboleRib").text("FR");
                                    $("#symboleRibCurrent").val("FR");
                                }                            
                            }else{
                                $("#symboleRib").text("FR");
                                $("#symboleRibCurrent").val("FR");
                            }

                        } */                       
                                        
                    validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');  //ajouter by Bruce 25022022
                    //document.getElementById("nature-1").change();
                    validationBic();  
                    validate_telephone('telephone-patient', 'error-telephone-patient');    
                    }else{
                        $("#error-etude-patient").html("<?php echo trans('code_etude_inexistant') ;?>");
                        $("#error-etude-patient").show();
                        $("#formSubmit").attr("disabled", "disabled");
                    }
                    
                    
                                      
                }
            });
        }
        
        function getFileInfo(cnt,selectfile_id,justificatif){
           // alert(selectfile_id);alert(justificatif);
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
             //alert(message);

            document.getElementById(selectfile_id).value = message;
            
         	if ($("#rib-to-dropbox-patient" ).val()!= ""){	
         		validate_proof_files("#rib-to-dropbox-patient", "#label-upload-rib", "#formSubmit", $("#selectedfile").val(),2000000);
         	}
     		
            
            
        }
   function insertAdresse(){
       var pays=$('#pays').val();
       var ville=$('#ville').val();
       var rue=$('#rue').val();
       $('#adresse-patient').val(rue+', '+ville+', '+pays);
   }
      //desactive input adresse add by Bruce 03052022   
    function DesactiverAdresse(active){	  
        document.getElementById("adresse-patient").disabled = active; 
            
    }
     function validate_telephone(id, label_error)
    {
        var telephone_value = $("#" + id).val();
        var nombrePhoneCurrent = $("#nombrePhoneCurrent").val();
        console.log(nombrePhoneCurrent);
        var is_telephone_numeric = $.isNumeric(telephone_value);
        var ok = false;
        if (telephone_value!='') {
            if(telephone_value.length < parseInt(nombrePhoneCurrent) || is_telephone_numeric == false || telephone_value.length > parseInt(nombrePhoneCurrent))
            {
                if(telephone_value.length > 0)
                {
                    //$("#" + label_error).html("< ?php echo utf8_encode (trans('10chiffres')); ?>");
                    $("#" + label_error).html("<?php echo trans('nombrephone_error1') ; ?>"+" ("+ nombrePhoneCurrent +" "+"<?php echo trans('nombrephone_error2') ; ?>"+")");                   
                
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
    //jQuery form validation for the telephones input
    function validate_telephone_standart(id, label_error)
    {
        var telephone_value = $("#" + id).val();
        var nombrePhoneCurrent = 10;
        
        var is_telephone_numeric = $.isNumeric(telephone_value);
        var ok = false;
        if (telephone_value!='') {
            if(telephone_value.length < parseInt(nombrePhoneCurrent) || is_telephone_numeric == false || telephone_value.length > parseInt(nombrePhoneCurrent))
            {
                if(telephone_value.length > 0)
                {
                    //$("#" + label_error).html("< ?php echo utf8_encode (trans('10chiffres')); ?>");
                    $("#" + label_error).html("<?php echo trans('nombrephone_error1') ; ?>"+" ("+ nombrePhoneCurrent +" "+"<?php echo trans('nombrephone_error2') ; ?>"+")");                   
                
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
function validationBic()
    {   
        var pays =$("#paysEtude").val();
        
        //var maxlengthBic=$("#nombreBicCurrent").val();
        var paysConditions = <?php echo json_encode($paysConditions); ?>;

        var selectedId = document.getElementById('idcodepaysFirst').value;
        
        var conditions = paysConditions[selectedId];
        var maxlengthBic = conditions ? conditions.nombre_BIC : 0;
        var ok = false;
       /* if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
            maxlengthBic=11;
        }*/
        $("#bicPaiementFirst").attr("maxlength", maxlengthBic);
        var bicValue = $("#bicPaiementFirst").val();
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
            $("#error-bic-patient").html("<span style='color:red!important;'><?php echo trans('nombrebic_error1') ; ?>"+" "+ maxlengthBic +" "+"<?php echo trans('nombrebic_error2') ; ?>"+" "+"</span>");
           
            /*if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
             	$("#error-bic-patient").html("<span style='color:red!important;'><?php echo trans('11bichiffres') ; ?></span>");
            }else{                 
             	$("#error-bic-patient").html("<span style='color:red!important;'><?php echo trans('8bichiffres') ; ?></span>");
            }*/
            
            
        }
        return ok;
    }
    function validate_rib(id,label_error,hidden_value)
    {
    	var rib_value       = $("#" + id).val();           
            var pays = $("#paysEtude").val();          
            var idEtude = $("#id_etude").val();
            var id_devise= $("#id_devise").val();
            //var symboleRibCurrent=$("#symboleRibCurrent").val();
            //var nombreRibCurrent=$("#nombreRibCurrent").val();
            
            var paysConditions = <?php echo json_encode($paysConditions); ?>;
            var selectedId = document.getElementById('idcodepaysFirst').value;
            var conditions = paysConditions[selectedId];
            var nombreRibCurrent = conditions ? conditions.nombre_RIB : 0;
            
			var ok = false;
            if(rib_value.length === parseInt(nombreRibCurrent) ) {                            
                var rib_v = rib_value.match(/[a-zA-Z]/g);
                if (rib_v) {
                    if (rib_v.length != parseInt(nombreRibCurrent)) {
                        $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                        $("#formSubmit").removeAttr("disabled");
                        $("#error-rib-patient").hide();
                        ok= true;
                    }                                
                }else{
                    $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                    $("#formSubmit").removeAttr("disabled");
                    $("#error-rib-patient").hide();
                    ok= true;
                }                 
            }
             
			if (ok == false	){
				console.log(pays);
                $("#error-rib-patient").hide();
				$("#error-rib-patient").show();
                const element = document.querySelector('#error-rib-patient');
                const elementbic = document.querySelector('#error-bic-patient');

                const display = elementbic.style.display;
                if(display!=="none"){
                    $("#error-bic-patient").removeClass("col-xs-offset-6");
                    elementbic.setAttribute("class", "col-xs-6");
                }
                $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('nombrerib_error1') ; ?>"+" "+ nombreRibCurrent +" "+"<?php echo trans('nombrerib_error2') ; ?>"+" "+"</span>");
                          
				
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
    function initi(){
        var tupeuser="<?php echo $user['type_user'] ?>";
        if (tupeuser=="T" || tupeuser=="P") { console.log(tupeuser);           
            validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');
            validationBic();
        } 
        var screenWidth = screen.width;
        var screenHeight = screen.height;
        var dynamicLinkrib = document.getElementById("dynamicLinkrib");
        var urlRib= "<?php echo site_url('showFileRibIm/');?>";
        if (dynamicLinkrib) {
            dynamicLinkrib.href = urlRib+screenWidth+"/"+screenHeight+"/"+"<?php echo $user['ribUploadFirst'];?>";
        }
        
        var dynamicLinkribpdf = document.getElementById("dynamicLinkribpdf");
        var urlribpdf= "<?php echo site_url('showFileRibPd/' . $user['ribUploadFirst']);?>";
        if (dynamicLinkribpdf) {
            dynamicLinkribpdf.href = urlribpdf;
        }   
    }
    window.onload = initi;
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
	        <?php
	        $typeUser = strtoupper(trans('txt_patient') );
	        if  ($user['type_user'] == 'T') { 
	            
	            $typeUser = strtoupper(trans('Prestataire') );
	        }
			if  ($user['type_user'] == 'P') { 
	            
	            $typeUser = strtoupper(trans('txt_patient') );
	        }
	        if  ($user['type_user'] == 'C') {
	            $typeUser =strtoupper(trans('Centre_investigation') );
	        }
			if  ($user['role'] == 'administrator') {
	            $typeUser =strtoupper(trans('administrator') );
	        }
			if  ($user['role'] == 'checker') {
	            $typeUser =strtoupper(trans('checker') );
	        }
			if  ($user['role'] == 'validator') {
	            $typeUser =strtoupper(trans('validator') );
	        }
			if  ($user['type_user'] == 'L') {
	            $typeUser =strtoupper('Labo');
	        }
	            ?>
            <?php                             
        $devise= $this->session->userdata('devise');
        if  (($user['type_user'] == 'T') || ($user['type_user'] == 'P')){
            
            /*switch (strval($etude->symbole_rib)) {
                case 'FR':
                    $symbole_rib="FR";
                    if (intval($etude->id)==142 || intval($etude->id)==144) {
                        $symbole_rib="BE";
                    }else{
                        if ($etude->pays) {                   
                            if (strtolower($etude->pays) == "espagne"){
                                $symbole_rib="ES";
                            }
                            if (strtolower($etude->pays) == "allemagne"){
                                $symbole_rib="DE";
                            }
                        }
                    }
                    break;
                case 'PLN':
                    $symbole_rib = "PLN";
                    break;
                case 'HU':
                    $symbole_rib = "HU";
                    break;
                case 'USD':
                    $symbole_rib = "USD";
                    break;
                                        
            }*/
        //Nombre symbole RIB ajouter by Bruce 04022022
        $nbrSymboleRib = 2;
    }
    ?>
	       <div class="page-header">
			  <h2 style="text-align:center;"><?php  echo trans('modify_your_password') ;?></h2>
			  <h4 style="text-align:center;"><?php echo $typeUser; ?></h4>
			  <h5 style="text-align:center;"><small><?php  echo trans('put_new_password') ;?></small></h5>
			  
		   </div>
		   
		   <div >
                    <?php if ($this->session->flashdata("status_msg") != null){echo  $this->session->flashdata("status_msg")["msg"];} ?>
            </div>
		    <form  onSubmit="javascript:return confirmation();" action="" method="post" id="formPatient" enctype="multipart/form-data" novalidate>
                    <?php if  (($user['type_user'] == 'T') || ($user['type_user'] == 'P')){ ?>
                        <input type="hidden" id="symboleRibCurrent" name="symboleRibCurrent" value="<?php echo $etude->symbole_rib; ?>">
                         <input type="hidden" id="nombreRibCurrent" name="nombreRibCurrent" value="<?php echo $etude->nombreRib; ?>">
                         <input type="hidden" id="nombreBicCurrent" name="nombreBicCurrent" value="<?php echo $etude->nombreBic; ?>">
                         <input type="hidden" id="nombrePhoneCurrent" name="nombrePhoneCurrent" value="<?php echo $etude->nombrePhone; ?>">
                        <input type="hidden" id="paysEtude" name="paysEtude" value="<?php echo $etude->pays; ?>">
                        <input type="hidden" id="id_etude" name="id_etude" value="<?php echo $etude->id; ?>">
                    <?php }?>
                        <input type="hidden" name="Editpatients" value="Editpatients"/>
                        <input type="hidden" name="user_id" value=""/>
                        <div class="form-group">
                              <h3 ><?php  echo trans('title_infos') ;?> </h3>
                         </div>
                         <div class="form-group">
                            <label><?php echo trans('registration_label_name') ; ?><span style="color:red;">*</span></label>
                            <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45)|| (event.charCode == 46) || (event.charCode > 107)" class="form-control" id="nom_patient" name="nom_patient" value="<?php  echo $user['name'];?>" placeholder="" required onchange="javascript: validate_standart('error-name','nom_patient')"/>
                            <div id="error-name" class="name-error" style="color:red;"></div>
                        </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_firstname') ; ?><span style="color:red;">*</span></label>
                            <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45)|| (event.charCode == 46)|| (event.charCode > 107)" class="form-control" id="prenom_patient" name="prenom_patient" value="<?php  echo $user['username'];?>" placeholder="" required onchange="javascript: validate_standart('error-firstname','prenom_patient')">
                            <div id="error-firstname" class="firstname-error" style="color:red;"></div>
                        </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_mail') ; ?><span style="color:red;">*</span></label>
                            <input type="mail" class="form-control" name="u_email" id="email-patient" placeholder="" required
                                    value="<?php  echo $user['email'];?>" 
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;"onchange="javascript:validate_email('email-patient', 'error-email-patient')">
                        <div id="error-email-patient" class="email-error"></div> 
                        </div>
                        <div class="form-group">
                              <label><?php  echo trans('phone') ;?> <span style="color:red;">*</span></label>
                              <?php if  (($user['type_user'] == 'T') || ($user['type_user'] == 'P')){ ?>
                              <input type="text" class="form-control input-paiement-patient telephone" id="telephone-patient"  maxlength="<?php echo $etude->nombrePhone; ?>" name="telephone" placeholder="" value="<?php  echo $user['tel'];?>" 
							   onkeypress="return (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validate_telephone('telephone-patient', 'error-telephone-patient')">
                               <?php }else{?>
                                <input type="text" class="form-control input-paiement-patient telephone" id="telephone-patient"  maxlength="10" name="telephone" placeholder="" value="<?php  echo $user['tel'];?>" 
							   onkeypress="return (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validate_telephone_standart('telephone-patient', 'error-telephone-patient')">                              
                                <?php }?>
                               <div id="error-telephone-patient" class="telephone-error"></div>
                             </div>
                             <br>
                             <div class="form-group ">
                              	<label><?php  echo trans('paysPaiement') ;?> <span style="color:red;">*</span></label>
                                  <input type="text" class="form-control input-paiement-patient" id="pays" name="pays" placeholder="<?php echo trans('paysPaiement') ; ?>" value="<?php  echo $user['pays'];?>" onkeyup="javascript:insertAdresse()" required onchange="javascript: validate_standart('error-pays','pays')">                               	
                                  <div id="error-pays" class="pays-error" style="color:red;"></div>
                                </div>
                             <br>
                             <div class="form-group ">
                              	<label><?php  echo trans('villePaiement') ;?> <span style="color:red;">*</span></label>
                                  <input type="text" class="form-control input-paiement-patient" id="ville" name="ville" placeholder="<?php echo trans('villePaiement') ; ?>" value="<?php  echo $user['ville'];?>" onkeyup="javascript:insertAdresse()" required onchange="javascript: validate_standart('error-ville','ville')">                               	
                                  <div id="error-ville" class="ville-error" style="color:red;"></div>
                                </div>
                             <br>
                             <div class="form-group ">
                              	<label><?php  echo trans('codepostalPaiement') ;?> <span style="color:red;">*</span></label>
                                  <input type="text" class="form-control input-paiement-patient" id="codepostal" name="codepostal" value="<?php  echo $user['codepostal'];?>" placeholder="<?php echo trans('codepostalPaiement') ; ?>" required onchange="javascript: validate_standart('error-codepostal','codepostal')">                               	
                                  <div id="error-codepostal" class="codepostal-error" style="color:red;"></div> 
                                </div>
                             <br>
                             <div class="form-group ">
                              	<label><?php  echo trans('ruePaiement') ;?> <span style="color:red;">*</span></label>
                                  <input type="text" class="form-control input-paiement-patient" id="rue" name="rue" placeholder="<?php echo trans('ruePaiement') ; ?>" value="<?php  echo $user['rue'];?>" onkeyup="javascript:insertAdresse()" required onchange="javascript: validate_standart('error-rue','rue')">                               	
                                  <div id="error-rue" class="rue-error" style="color:red;"></div>
                                </div>
                             <div class="form-group ">
                              	<label><?php  echo trans('adresse_complete') ;?> <span style="color:red;">*</span></label>
                               	<input type="text" class="form-control input-paiement-patient" id="adresse-patient" name="adresse" placeholder="<?php echo trans('adresse_select') ; ?>" value="<?php  echo $user['adresse'];?>" onfocus = "DesactiverAdresse(true);" onblur = 'DesactiverAdresse(false);'>
                               	
                             </div>
                                   
                             <br>
                            <?php if  (($user['type_user'] == 'T') || ($user['type_user'] == 'P')){ ?>
                             
                       		 <div class="form-group" id="div-rib-to-dropbox-patient">
                                <div>
                                    <label><?php echo trans('registration_study_code') ; ?><span style="color:red;">*</span></label> <br>
                                    <input type="text" class="form-control" id="codeEtude" name="codeEtude" placeholder="<?php echo trans('registration_study_code') ; ?>"  value="<?php echo $etude->code; ?>" required onchange="javascript: changeEtude();validate_standart('error-etude-patient','codeEtude');"
                                    onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) ||(event.charCode > 96 && event.charCode < 123)|| (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)">
                                    <div id="error-etude-patient" class="rib-error" style="color:red;"></div>
                        
                                </div><br>
                                <div>
                                    <label><?php echo trans('name_bank') ; ?><span style="color:red;">*</span></label> <br>
                                    <input type="text" class="form-control" id="name_bankPaiementFirst" name="name_bankPaiementFirst" value="<?php echo $user['name_bankPaiementFirst']; ?>" required onchange="javascript: validate_standart('error-name_bank','name_bankPaiementFirst')">
                                    <div id="error-name_bank" class="rib-error" style="color:red;"></div>
                        
                                </div>
                             <label><?php echo trans('rib') ;?> - <?php echo trans('number_iban') ;?> <span style="color:red;">*</span></label>
                             
                            <div class="input-group col-xs-8 rib-bic-row">
                                <select 
                                    id="idcodepaysFirst" 
                                    class="form-control" 
                                    name="idcodepaysFirst" 
                                    required 
                                    style="max-width: 90px; border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                    <?php foreach ($codepays as $value): ?>
                                        <option 
                                            value="<?= $value['id']; ?>" 
                                            <?= $value['id'] == $user['idcodepaysFirst'] ? 'selected' : ''; ?>
                                        >
                                            <?= $value['symbole_RIB']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>


                                <input type="hidden"  id="rib-hidden-value-patient"  value="<?php echo $user['ribPaiementFirst'];?>">
                                
                                <input type="text" name="ribPatient" class="form-control input-paiement-patient" id="input-rib-paiement-patient"  maxlength="<?php echo $etude->nombreRib; ?>" placeholder="" value="<?php echo $user['ribPaiementFirst'];?>" 
								    onkeypress="return (event.charCode > 64 && event.charCode < 91)
										|| (event.charCode > 96 && event.charCode < 123)
										|| (event.charCode > 47 && event.charCode < 58)" onkeyup="javascript:validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient')">
                                <span class="input-group-addon">BIC</span>
                                <input maxlength="<?php echo $etude->nombreBic; ?>" type="text" class="form-control input-paiement-patient" id="bicPaiementFirst" name="bicPaiementFirst" placeholder="" 
                                        value="<?php echo $user['bicPaiementFirst'];?>" onkeypress="return (event.charCode > 64 && event.charCode < 91) 
                                        || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validationBic()" required>
                             
                            </div>
                              
                            <div>
                                <span id="error-rib-patient" class="rib-error col-xs-6"></span>
                                <span id="error-bic-patient" class="bic-error "></span>                                                
                            </div><br><br>
                              <div class="row">
                                    <div class="col-xs-8"align="left">
                             
                                	<label id="label-upload-rib-patient"><?php echo trans('upload_copie_RIB') ;?></label>
                                	<input type="file" name="ribToDropboxPatient" id="rib-to-dropbox-patient" style="display:none" onchange="getFileInfo(0,'selectedfile','rib-to-dropbox-patient'); "/>
                                	<input type="text" id="selectedfile" />
									<input type="button" value="<?php echo trans('select_file') ; ?>" onclick="getfile()" />
                                    <label id="label-upload-rib"><span style="color:red;"></span> </label>
                                	</div>
                                	<div class="col-xs-4" >
                                        	
											<?php 
											$ribUpload = $user['ribUploadFirst'];
											/*if (!empty($user['ribUploadLast'])){
											    $ribUpload = $user['ribUploadLast'];
											}*/
											if (!empty($ribUpload)){
											    $filename = site_url('documents/rib/' . $ribUpload);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf")
												{
													?>
														<label><?php echo trans('uploaded_rib') ; ?></label>
												        <!--p><a href="<?php echo site_url('documents/rib/' . $ribUpload); ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze') ; ?></a></p-->
                                                        <p><a style="max-width: 100%; width: 100%; padding: 10px; white-space: normal;" id="dynamicLinkribpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze') ; ?></a></p>
                                                    <?php
												}
												else
												{
													?>
													<label><?php echo trans('uploaded_rib') ; ?></label>
														<!--a href="<?php echo site_url('documents/rib/' . $ribUpload); ?>" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze') ; ?></a-->
                                                        <a style="max-width: 100%; width: 100%; padding: 10px; white-space: normal;" id="dynamicLinkrib" href="" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze') ; ?></a>
                                                   <?php
												}
											}
											?>
												
				                        </div>
                          	</div>
                          				
                                       
                          </div>
                          <?php }?>
                          
                          
                        <div class="form-group">
                           <h3 ><?php  echo trans('title_infos_password') ;?></h3><br><i class="fa fa-edit" onclick="editPassword(false);"></i><small><?php  echo trans('Editing') ;?></small>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_oldpassword') ?></label>
                            <input disabled type="password" class="form-control" name="old_password" id="old_password" placeholder="" required
                                   id="old_password"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;"  onchange="javascript: validate_standart('error-old_password','old_password')">
                                   <div id="error-old_password" class="old_password-error" style="color:red;"></div>
                        </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_newpassword') ; ?></label>
                            	  <input disabled type="password" class="form-control" name="password" placeholder=""  required
                                   id="password"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;" onchange="javascript:validate_pwd('password', 'error-pwd-patient')">
                                  
                                   <span id="msg"></span> 
                                   <div id="error-pwd-patient" class="rib-error"></div>
                        </div>
                        <div class="form-group">
                            <label><?php echo trans('registration_label_confirm_password') ; ?></label>
                            <input type="password" disabled class="form-control" name="confirm_password" placeholder="" required
                                   id="confirm_password" minlength="6"
                                   style="background-color: rgb(248,248,248);border-radius: 5px;font-weight: bold !important;"  onchange="javascript:validate_confpwd('confirm_password', 'error-confpwd-patient')">
                                   <div id="error-confpwd-patient" class="rib-error"></div> 
                        </div>
                        
                        <div class="form-group">
                        <!--<input type="reset" id="reset" name="reste" class="btn btn-primary" value="<?php echo trans('cancel') ; ?>"
                                   style="width: 25%!important;" onclick="editPassword(true);"/>-->
							<a href="<?php echo site_url('dashboard/') ?>" class="btn btn-primary"><?php echo trans('cancel') ; ?></a>
                            <input type="submit" id="formSubmit" name="submit" class="btn btn-primary" value="<?php echo trans('registration_btn_save') ; ?>"
                                   style="width: 25%!important;"/>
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

</body>
<script>
    $(function () {
        $('input').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'iradio_square-blue',
            increaseArea: '20%' // optional
        });
    });
</script>
</html>
