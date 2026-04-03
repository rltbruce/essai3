<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Pharmaspecific | Remboursement patients - Login</title>
    
        <style>
        /* fiche 145 */
        .input-group select.form-control {
            width: auto;
            display: inline-block;
            vertical-align: middle;
        }
        /* fiche 102 */
        .datepicker .highlight {
            font-weight: bold;
            color: #007bff; 
        }

		@font-face {
    		font-family: champagne-limousine;
    		src: url(<?php echo site_url("assets/fonts/champagne-limousine.ttf"); ?>);
		}
                
        input[type="email"] {
            background-color: rgb(248,248,248);
            border-radius: 5px;
            font-weight: bold !important;
        }
        .nospin::-webkit-inner-spin-button, .no-spin::-webkit-outer-spin-button {
            -webkit-appearance: none !important;
            margin: 0 !important;
        }

        .nospin {
            -moz-appearance:textfield !important;
        }
        
        .person-name {
            display: none;
        }

        .expense-group,
        #btnAddRow {
            margin-bottom: 24px;
        }

        .fields-group {
            display: flex;
            justify-content: flex-start;

            .field {
                margin-right: 24px;
            }

            input,
            select {
                width: 120px;
            }
        }

        #button-container {
            margin-top: 12px;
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

        #loader {
            position: absolute;
            left: 50%;
            top: 50%;
            z-index: 1;
            width: 60px;
            height: 60px;
            margin: -30px 0 0 -30px;
            border: 8px solid #f3f3f3;
            border-radius: 50%;
            border-top: 8px solid darkmagenta;
            border-bottom: 8px solid darkmagenta;
            -webkit-animation: spin 2s linear infinite;
            animation: spin 2s linear infinite;
        }

        @-webkit-keyframes spin {
        0% { -webkit-transform: rotate(0deg); }
        50% { -webkit-transform: rotate(360deg); }
        }

        @keyframes spin {
        0% { transform: rotate(0deg); }
        50% { transform: rotate(360deg); }
        }
	</style>

<?php unset($_POST);?>
	<script>	
if (history.state !== null  &&  +history.state < history.length)
{
    //alert("refresh needed");
   history.replaceState(null, "", "<?php echo site_url('dashboard') ?>");
}
else
{
    history.replaceState(history.length, "", window.location.href);
}
</script>
    <script>
        function validate_proof_files(input_id, label_id, input_submit, label_text, taille) {
            console.log("validate proof file", input_id)
                //alert(input_id);
                //Get photo infos
                var data_image = $(input_id).prop('files');
                console.log(data_image);
                if (data_image) {
                    if (data_image.length != 0) {
                        var size = data_image[0]["size"];
                        var type = data_image[0]["type"];
                        var txt_taille = taille / 1000000;
                        console.log(type);
                        //The file needs to be an image or a pdf and the size needs to be less than 8MB
                        // alert(type);
                        if (type != "image/jpg" && type != "image/jpeg" && type != "image/png" && type != "image/gif" && type != "application/pdf" || size > taille) {
                            console.log(input_id);
                            $(label_id).addClass("justificatif-error");
                            $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "<?php echo trans('proofs_msg') ?>" + txt_taille + "MB");
                            $(input_submit).attr("disabled", "disabled");
                            if (input_id == '#rib-to-dropbox-patient') {
                                $('#selectedfileRib').val('');
                            }
                            var inputF = input_id;
                            const inputFG = inputF.replace(/[0-9]/g, '');
                            var numFile = inputF.replace('#justificatif-', '');
                            if (inputFG == '#justificatif-') {
                                $('#selectedfile-' + numFile).val('');
                            }
                            if (inputFG == '#justificatifTotal') {

                                $('#selectedfiletotal').val('');

                            }
                            return false;
                        } else {
                            $(label_id).removeClass("justificatif-error");
                            $(label_id).html(label_text);
                            $(input_submit).removeAttr("disabled");
                            console.log(input_id);

                            //strippedString = originalString.replace(/(<([^>]+)>)/gi, "");
                            var nomP = $("#nomP").val();
                            var prenomP = $("#prenomP").val();
                            var nomPatient = $("#nomPatient").val();
                            var prenomPatient = $("#prenomPatient").val();

                            var file_data = $(input_id).prop('files')[0];
                            var form_data = new FormData();
                            form_data.append('file', file_data);
                            form_data.append('nomP', nomP);
                            form_data.append('prenomP', prenomP);
                            form_data.append('nomPatient', nomPatient);
                            form_data.append('prenomPatient', prenomPatient);
                            console.log(file_data);
                            if (input_id == '#rib-to-dropbox-patient') {
                                if ($('#selectedfileRib').val() != '' && $('#ancien-selectedfileRib').val() != $('#selectedfileRib').val()) {
                                    document.getElementById("dialoguepj").click();
                                    $.ajax({
                                        type: "POST",
                                        enctype: 'multipart/form-data',
                                        url: "<?php echo site_url('home/insertFile'); ?>",
                                        data: form_data,
                                        processData: false,
                                        contentType: false,
                                        cache: false,

                                        success: function(resultribp) { //console.log(result);
                                            var datresultribp = JSON.parse(resultribp);
                                            if (datresultribp.result == false) {
                                                $(label_id).addClass("justificatif-error");
                                                $(label_id).html("<i class='fa fa-warning'></i> " + label_text + " -<?php echo trans('impossible_telecharger'); ?> ");
                                                $(input_submit).attr("disabled", "disabled");
                                                //if (input_id=='#rib-to-dropbox-patient') {                                    
                                                $('#selectedfileRib').val('');
                                                //}

                                                document.getElementById("idclosedialogpj").click();
                                                return false;
                                            } else {
                                                if ($("#nouveau-ribUpload").val() != "") {
                                                    $.ajax({
                                                        type: "POST",
                                                        url: "<?php echo site_url('home/deleteFilejustificatif'); ?>",
                                                        data: {
                                                            'name': $("#nouveau-ribUpload").val(),
                                                            'type': 'justificatifrib'
                                                        },

                                                        success: function(resresultribp) {
                                                            $("#nouveau-ribUpload").val(datresultribp.nomFile);
                                                            var fileInput = document.getElementById('rib-to-dropbox-patient');

                                                            var message = "";
                                                            if ('files' in fileInput) {
                                                                if (fileInput.files.length == 0) {
                                                                    message = "Please browse for one or more files.";
                                                                } else {
                                                                    for (var i = 0; i < fileInput.files.length; i++) {

                                                                        var file = fileInput.files[i];
                                                                        if ('name' in file) {
                                                                            message += file.name;
                                                                        } else {
                                                                            message += file.fileName;
                                                                        }
                                                                        if ('size' in file) {
                                                                            message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
                                                                        } else {
                                                                            message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
                                                                        }
                                                                        if ('mediaType' in file) {
                                                                            message += " - type: " + file.mediaType;
                                                                        }
                                                                    }
                                                                }

                                                            }
                                                            $('#ancien-selectedfileRib').val(message);
                                                            document.getElementById("idclosedialogpj").click();
                                                        }
                                                    });

                                                } else {
                                                    $("#nouveau-ribUpload").val(datresultribp.nomFile);
                                                    var fileInput = document.getElementById('rib-to-dropbox-patient');

                                                    var message = "";
                                                    if ('files' in fileInput) {
                                                        if (fileInput.files.length == 0) {
                                                            message = "Please browse for one or more files.";
                                                        } else {
                                                            for (var i = 0; i < fileInput.files.length; i++) {

                                                                var file = fileInput.files[i];
                                                                if ('name' in file) {
                                                                    message += file.name;
                                                                } else {
                                                                    message += file.fileName;
                                                                }
                                                                if ('size' in file) {
                                                                    message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
                                                                } else {
                                                                    message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
                                                                }
                                                                if ('mediaType' in file) {
                                                                    message += " - type: " + file.mediaType;
                                                                }
                                                            }
                                                        }

                                                    }
                                                    $('#ancien-selectedfileRib').val(message);
                                                    document.getElementById("idclosedialogpj").click();
                                                }

                                                return true;
                                            }

                                        }
                                    });
                                }

                            } else {

                                var inputFile = input_id;
                                const inputFileG = inputFile.replace(/[0-9]/g, '');
                                if (inputFileG == '#rib-to-dropbox-tier') {
                                    if ($('#selectedfileRibtier').val() != '' && $('#ancien-selectedfileRibtier').val() != $('#selectedfileRibtier').val()) {
                                        document.getElementById("dialoguepj").click();
                                        $.ajax({
                                            type: "POST",
                                            enctype: 'multipart/form-data',
                                            url: "<?php echo site_url('home/insertFile'); ?>",
                                            data: form_data,
                                            processData: false,
                                            contentType: false,
                                            cache: false,

                                            success: function(resultribt) { //console.log(result);
                                                var datresultribt = JSON.parse(resultribt);
                                                if (datresultribt.result == false) {
                                                    $(label_id).addClass("justificatif-error");
                                                    $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "-<?php echo trans('impossible_telecharger'); ?>");
                                                    $(input_submit).attr("disabled", "disabled");
                                                    //if (input_id=='#rib-to-dropbox-patient') {                                    
                                                    $('#selectedfileRibtier').val('');
                                                    //}

                                                    document.getElementById("idclosedialogpj").click();
                                                    return false;
                                                } else {
                                                    if ($("#nouveau-ribUpload").val() != "") {
                                                        $.ajax({
                                                            type: "POST",
                                                            url: "<?php echo site_url('home/deleteFilejustificatif'); ?>",
                                                            data: {
                                                                'name': $("#nouveau-ribUpload").val(),
                                                                'type': 'justificatifrib'
                                                            },

                                                            success: function(resresultribt) {
                                                                $("#nouveau-ribUpload").val(datresultribt.nomFile);
                                                                var fileInput = document.getElementById('rib-to-dropbox-tier');

                                                                var message = "";
                                                                if ('files' in fileInput) {
                                                                    if (fileInput.files.length == 0) {
                                                                        message = "Please browse for one or more files.";
                                                                    } else {
                                                                        for (var i = 0; i < fileInput.files.length; i++) {

                                                                            var file = fileInput.files[i];
                                                                            if ('name' in file) {
                                                                                message += file.name;
                                                                            } else {
                                                                                message += file.fileName;
                                                                            }
                                                                            if ('size' in file) {
                                                                                message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
                                                                            } else {
                                                                                message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
                                                                            }
                                                                            if ('mediaType' in file) {
                                                                                message += " - type: " + file.mediaType;
                                                                            }
                                                                        }
                                                                    }

                                                                }
                                                                $('#ancien-selectedfileRibtier').val(message);
                                                                document.getElementById("idclosedialogpj").click();
                                                            }
                                                        });

                                                    } else {
                                                        $("#nouveau-ribUpload").val(datresultribt.nomFile);
                                                        var fileInput = document.getElementById('rib-to-dropbox-tier');

                                                        var message = "";
                                                        if ('files' in fileInput) {
                                                            if (fileInput.files.length == 0) {
                                                                message = "Please browse for one or more files.";
                                                            } else {
                                                                for (var i = 0; i < fileInput.files.length; i++) {

                                                                    var file = fileInput.files[i];
                                                                    if ('name' in file) {
                                                                        message += file.name;
                                                                    } else {
                                                                        message += file.fileName;
                                                                    }
                                                                    if ('size' in file) {
                                                                        message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
                                                                    } else {
                                                                        message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
                                                                    }
                                                                    if ('mediaType' in file) {
                                                                        message += " - type: " + file.mediaType;
                                                                    }
                                                                }
                                                            }

                                                        }
                                                        $('#ancien-selectedfileRibtier').val(message);
                                                        document.getElementById("idclosedialogpj").click();
                                                    }

                                                    return true;
                                                }

                                            }
                                        });
                                    }

                                } else if (inputFileG == '#justificatif-') {
                                    var numberFile = inputFile.replace('#justificatif-', '');
                                    if ($('#selectedfile-' + numberFile).val() != '' && $('#ancien-selectedfile-' + numberFile).val() != $('#selectedfile-' + numberFile).val()) {

                                        document.getElementById("dialoguepj").click();
                                        console.log(file_data)
                                        $.ajax({
                                            type: "POST",
                                            enctype: 'multipart/form-data',
                                            url: "<?php echo site_url('home/insertFilejustificatif'); ?>",
                                            data: form_data,
                                            processData: false,
                                            contentType: false,
                                            cache: false,

                                            success: function(resultjust) { //console.log(result);
                                                var datresultjust = JSON.parse(resultjust);
                                                if (datresultjust.result == false) {
                                                    $(label_id).addClass("justificatif-error");
                                                    $(label_id).html("<i class='fa fa-warning'></i> " + label_text + " -<?php echo trans('impossible_telecharger'); ?>");
                                                    $(input_submit).attr("disabled", "disabled");

                                                    $('#selectedfile-' + numberFile).val('');

                                                    document.getElementById("idclosedialogpj").click();
                                                    return false;
                                                } else {

                                                    var id_sans = inputFile.replace("#", "");
                                                    var id_pj = 'nouveau_' + id_sans;
                                                    if ($('#' + id_pj).val() != "") {
                                                        $.ajax({
                                                            type: "POST",
                                                            url: "<?php echo site_url('home/deleteFilejustificatif'); ?>",
                                                            data: {
                                                                'name': $('#' + id_pj).val(),
                                                                'type': 'justificatif'
                                                            },

                                                            success: function(resjust) {
                                                                $('#' + id_pj).val(datresultjust.nomFile);
                                                                var fileInput = document.getElementById('justificatif-' + numberFile);

                                                                var message = "";
                                                                if ('files' in fileInput) {
                                                                    if (fileInput.files.length == 0) {
                                                                        message = "Please browse for one or more files.";
                                                                    } else {
                                                                        for (var i = 0; i < fileInput.files.length; i++) {

                                                                            var file = fileInput.files[i];
                                                                            if ('name' in file) {
                                                                                message += file.name;
                                                                            } else {
                                                                                message += file.fileName;
                                                                            }
                                                                            if ('size' in file) {
                                                                                message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
                                                                            } else {
                                                                                message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
                                                                            }
                                                                            if ('mediaType' in file) {
                                                                                message += " - type: " + file.mediaType;
                                                                            }
                                                                        }
                                                                    }

                                                                }
                                                                $('#ancien-selectedfile-' + numberFile).val(message);
                                                                document.getElementById("idclosedialogpj").click();
                                                            }

                                                        });
                                                    } else {
                                                        $('#' + id_pj).val(datresultjust.nomFile);
                                                        var fileInput = document.getElementById('justificatif-' + numberFile);

                                                        var message = "";
                                                        if ('files' in fileInput) {
                                                            if (fileInput.files.length == 0) {
                                                                message = "Please browse for one or more files.";
                                                            } else {
                                                                for (var i = 0; i < fileInput.files.length; i++) {

                                                                    var file = fileInput.files[i];
                                                                    if ('name' in file) {
                                                                        message += file.name;
                                                                    } else {
                                                                        message += file.fileName;
                                                                    }
                                                                    if ('size' in file) {
                                                                        message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
                                                                    } else {
                                                                        message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
                                                                    }
                                                                    if ('mediaType' in file) {
                                                                        message += " - type: " + file.mediaType;
                                                                    }
                                                                }
                                                            }

                                                        }
                                                        $('#ancien-selectedfile-' + numberFile).val(message);
                                                        document.getElementById("idclosedialogpj").click();

                                                    }

                                                    /*var idnouveauselected=document.getElementById(id_pj);
                                                    if (idnouveauselected) {
                                                        $('#'+id_pj).val(dat.nomFile); 
                                                    }else{
                                                        $('#les_pj').prepend("<input type='hidden' id='"+id_pj+"' name='"+id_pj+"' value='"+dat.nomFile+"'/>");
                                                    }*/


                                                    return true;
                                                }

                                            }
                                        });
                                    }

                                } else if (inputFileG == '#carte-grise-') {
                                    var numberFile = inputFile.replace('#carte-grise-', '');
                                    if ($('#selectedfilegrise-' + numberFile).val() != '' && $('#ancien-selectedfile-grise-' + numberFile).val() != $('#selectedfilegrise-' + numberFile).val()) {

                                        document.getElementById("dialoguepj").click();
                                        $.ajax({
                                            type: "POST",
                                            enctype: 'multipart/form-data',
                                            url: "<?php echo site_url('home/insertFilejustificatif'); ?>",
                                            data: form_data,
                                            processData: false,
                                            contentType: false,
                                            cache: false,

                                            success: function(resultc) { //console.log(result);
                                                var datresultc = JSON.parse(resultc);
                                                if (datresultc.result == false) {
                                                    $(label_id).addClass("justificatif-error");
                                                    $(label_id).html("<i class='fa fa-warning'></i> " + label_text + " -<?php echo trans('impossible_telecharger'); ?>");
                                                    $(input_submit).attr("disabled", "disabled");

                                                    $('#selectedfilegrise-' + numberFile).val('');
                                                    document.getElementById("idclosedialogpj").click();

                                                    return false;
                                                } else {
                                                    var id_sans = inputFile.replace("#", "");
                                                    var id_pj = 'nouveau_justificatif_grise-' + numberFile;
                                                    if ($('#' + id_pj).val() != "") {
                                                        $.ajax({
                                                            type: "POST",
                                                            url: "<?php echo site_url('home/deleteFilejustificatif'); ?>",
                                                            data: {
                                                                'name': $('#' + id_pj).val(),
                                                                'type': 'justificatif'
                                                            },

                                                            success: function(resc) {
                                                                $('#' + id_pj).val(datresultc.nomFile);
                                                                var fileInput = document.getElementById('carte-grise-' + numberFile);

                                                                var message = "";
                                                                if ('files' in fileInput) {
                                                                    if (fileInput.files.length == 0) {
                                                                        message = "Please browse for one or more files.";
                                                                    } else {
                                                                        for (var i = 0; i < fileInput.files.length; i++) {

                                                                            var file = fileInput.files[i];
                                                                            if ('name' in file) {
                                                                                message += file.name;
                                                                            } else {
                                                                                message += file.fileName;
                                                                            }
                                                                            if ('size' in file) {
                                                                                message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
                                                                            } else {
                                                                                message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
                                                                            }
                                                                            if ('mediaType' in file) {
                                                                                message += " - type: " + file.mediaType;
                                                                            }
                                                                        }
                                                                    }

                                                                }
                                                                $('#ancien-selectedfile-grise-' + numberFile).val(message);
                                                                document.getElementById("idclosedialogpj").click();
                                                            }
                                                        });
                                                    } else {
                                                        //$('#les_pj').prepend("<input type='hidden' id='"+id_pj+"' name='"+id_pj+"' value='"+dat.nomFile+"'/>");
                                                        $('#' + id_pj).val(datresultc.nomFile);
                                                        var fileInput = document.getElementById('carte-grise-' + numberFile);

                                                        var message = "";
                                                        if ('files' in fileInput) {
                                                            if (fileInput.files.length == 0) {
                                                                message = "Please browse for one or more files.";
                                                            } else {
                                                                for (var i = 0; i < fileInput.files.length; i++) {

                                                                    var file = fileInput.files[i];
                                                                    if ('name' in file) {
                                                                        message += file.name;
                                                                    } else {
                                                                        message += file.fileName;
                                                                    }
                                                                    if ('size' in file) {
                                                                        message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
                                                                    } else {
                                                                        message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
                                                                    }
                                                                    if ('mediaType' in file) {
                                                                        message += " - type: " + file.mediaType;
                                                                    }
                                                                }
                                                            }

                                                        }
                                                        $('#ancien-selectedfile-grise-' + numberFile).val(message);
                                                        document.getElementById("idclosedialogpj").click();

                                                    }

                                                    return true;
                                                }

                                            }
                                        });
                                    }

                                } else {
                                    var numberFile = inputFile.replace('#justificatifTotal', '');
                                    if ($('#selectedfiletotal').val() != '' && $('#ancien-selectedfiletotal').val() != $('#selectedfiletotal').val()) {

                                        document.getElementById("dialoguepj").click();
                                        $.ajax({
                                            type: "POST",
                                            enctype: 'multipart/form-data',
                                            url: "<?php echo site_url('home/insertFilejustificatifTotal'); ?>",
                                            data: form_data,
                                            processData: false,
                                            contentType: false,
                                            cache: false,

                                            success: function(result) { //console.log(result);
                                                dat = JSON.parse(result);
                                                if (dat.result == false) {
                                                    $(label_id).addClass("justificatif-error");
                                                    $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "-<?php echo trans('impossible_telecharger'); ?> ");
                                                    $(input_submit).attr("disabled", "disabled");

                                                    $('#selectedfiletotal' + numberFile).val('');
                                                    document.getElementById("idclosedialogpj").click();

                                                    return false;
                                                } else {

                                                    var id_sans = inputFile.replace("#", "");
                                                    var id_pj = 'nouveau_' + id_sans;
                                                    if ($('#' + id_pj).val() != "") {
                                                        $.ajax({
                                                            type: "POST",
                                                            url: "<?php echo site_url('home/deleteFilejustificatif'); ?>",
                                                            data: {
                                                                'name': $('#' + id_pj).val(),
                                                                'type': 'justificatif'
                                                            },

                                                            success: function(result) {
                                                                $('#' + id_pj).val(dat.nomFile);
                                                                var fileInput = document.getElementById('justificatifTotal');

                                                                var message = "";
                                                                if ('files' in fileInput) {
                                                                    if (fileInput.files.length == 0) {
                                                                        message = "Please browse for one or more files.";
                                                                    } else {
                                                                        for (var i = 0; i < fileInput.files.length; i++) {

                                                                            var file = fileInput.files[i];
                                                                            if ('name' in file) {
                                                                                message += file.name;
                                                                            } else {
                                                                                message += file.fileName;
                                                                            }
                                                                            if ('size' in file) {
                                                                                message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
                                                                            } else {
                                                                                message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
                                                                            }
                                                                            if ('mediaType' in file) {
                                                                                message += " - type: " + file.mediaType;
                                                                            }
                                                                        }
                                                                    }

                                                                }
                                                                $('#ancien-selectedfiletotal').val(message);
                                                                document.getElementById("idclosedialogpj").click();
                                                            }

                                                        });
                                                    } else {
                                                        $('#' + id_pj).val(dat.nomFile);
                                                        var fileInput = document.getElementById('justificatifTotal');

                                                        var message = "";
                                                        if ('files' in fileInput) {
                                                            if (fileInput.files.length == 0) {
                                                                message = "Please browse for one or more files.";
                                                            } else {
                                                                for (var i = 0; i < fileInput.files.length; i++) {

                                                                    var file = fileInput.files[i];
                                                                    if ('name' in file) {
                                                                        message += file.name;
                                                                    } else {
                                                                        message += file.fileName;
                                                                    }
                                                                    if ('size' in file) {
                                                                        message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
                                                                    } else {
                                                                        message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
                                                                    }
                                                                    if ('mediaType' in file) {
                                                                        message += " - type: " + file.mediaType;
                                                                    }
                                                                }
                                                            }

                                                        }
                                                        $('#ancien-selectedfiletotal').val(message);
                                                        document.getElementById("idclosedialogpj").click();

                                                    }

                                                    /*var idnouveauselected=document.getElementById(id_pj);
                                                    if (idnouveauselected) {
                                                        $('#'+id_pj).val(dat.nomFile); 
                                                    }else{
                                                        $('#les_pj').prepend("<input type='hidden' id='"+id_pj+"' name='"+id_pj+"' value='"+dat.nomFile+"'/>");
                                                    }*/


                                                    return true;
                                                }

                                            }
                                        });
                                    }
                                }
                            }


                            //return true;
                        }
                    }

                }
            }

        function getFileInfo(cnt, selectfile_id, justificatif) {
            var fileInput = document.getElementById(justificatif + cnt);

            var message = "";
            if ("files" in fileInput) {
                if (fileInput.files.length == 0) {
                message = "Please browse for one or more files.";
                } else {
                for (var i = 0; i < fileInput.files.length; i++) {
                    var file = fileInput.files[i];
                    if ("name" in file) {
                    message += file.name;
                    } else {
                    message += file.fileName;
                    }
                    if ("size" in file) {
                    message += " <br>" + (file.size / 1000000).toFixed(2) + " MB";
                    } else {
                    message += "<br> " + (file.fileSize / 1000000).toFixed(2) + " MB";
                    }
                    if ("mediaType" in file) {
                    message += " - type: " + file.mediaType;
                    }
                }
                }
            } else if (fileInput.value == "") {
                message += "Please browse for one or more files.";
                message += "<br />Use the Control or Shift key for multiple selection.";
            } else {
                message += "Your browser doesn't support the files property!";
                message += "<br />The path of the selected file: " + fileInput.value;
            }

            document.getElementById(selectfile_id + cnt).value = message;
        }
		//Fonction calcul de montant total
        function spMontantTotal() {
            var montantTotal = 0;

            $('.demande-cout').each(function() {
                montantTotal = montantTotal + parseFloat($(this).val());
            });
			//alert(montantTotal);
            $('#spMontantTotal').html(montantTotal.toFixed(2));
        }
		//Calcul Kilometrage
        function showVehicleDistance(cnt)
        {          
            var select_nature = document.getElementById('selectNature-' + cnt);
            var nature = select_nature.value;
            var coutBase = select_nature.options[select_nature.selectedIndex].getAttribute('data-cout');
            var condition = select_nature.options[select_nature.selectedIndex].getAttribute('data-condition');
           
           
            console.log(condition);
 
            if(nature =="19" || nature == "18" || nature == "27")
            {
                /* fiche 102 */
                $(`#button-container-${cnt}`).empty(); 
                $(`#all-dates-container-${cnt}`).hide();
                $(`#datevisit-${cnt}`).show(); 
                $(`#datevisit-${cnt}`).val('');
                $(`#all-dates-${cnt}`).val(''); 
                $('#lieu-arrivee-' + cnt).val('');
                $('#distance-without-km-' + cnt).val('');
                $(`#list-chevaux-${cnt}`).val(''); 
                $(".vehicule-particulier-" + cnt).show();
                $('#lieu-depart-' + cnt).attr('required', 'required');
                $('#lieu-depart-' + cnt).val('');
                $('#lieu-arrivee-' + cnt).attr('required', 'required');
                $('#lieu-arrivee-' + cnt).val('');
                $('#list-chevaux-' + cnt).attr('required', 'required');
                $('#distance-' + cnt).val('');
                $("#distance-shown-"+cnt).val("");
                $('#distance-shown-' + cnt).attr('required', 'required');
               
                $( "#custom_span_ttc"+cnt).hide();
                $( "#cout-"+cnt).attr('disabled',false);
                $( "#cout-"+cnt).val('');
                $('#distance-' + cnt).val('');
                $("#distance-shown-"+cnt).val("");
                spMontantTotal();  
                    /* fiche 102 */ 
                    if (!$('#add-date-btn-' + cnt).length) {
                            $(`#button-container-${cnt}`).html(`
                                <button 
                                    type="button" 
                                    id="add-date-btn-${cnt}" 
                                    class="btn btn-primary" 
                                    style="margin-top:10px; margin-left:15px;" 
                                    onclick="showDateField(${cnt});">
                                    <?php echo trans('Ajout_autre_date') ;?>
                                </button>
                            `);
                        }         
            }
            else
            {        
                $(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                $('#lieu-depart-' + cnt).removeAttr('required');
                $('#lieu-arrivee-' + cnt).removeAttr('required');
                $('#list-chevaux-' + cnt).removeAttr('required');
               
                if ($('#justificatifTotal').val() == ""){
                    $('#distance-shown-' + cnt).removeAttr('required'); 
 
                    $('#justificatifTotal').removeAttr('required');
                }
                spMontantTotal();
                /* fiche 102 */ 
                $(`#button-container-${cnt}`).empty();
                $(`#all-dates-container-${cnt}`).hide();
                $(`#datevisit-${cnt}`).show();
                $(`#all-dates-${cnt}`).val('');
                $(`#datevisit-${cnt}`).val('');
                
            }
           
        }
		       /* fiche 102  */
                function showDateField(cnt) {
                    const primaryDate = $(`#datevisit-${cnt}`).val(); 
                    const allDatesField = $(`#all-dates-${cnt}`);
                    let existingDates = allDatesField.val().split(',').map(d => d.trim()).filter(d => d);

                    if (primaryDate) {
                        existingDates.push(primaryDate);
                        existingDates = Array.from(new Set(existingDates));
                        allDatesField.val(existingDates.join(', '));
                    }
                    $(`#datevisit-${cnt}`).val('');
                    $(`#datevisit-${cnt}`).hide();
                    $(`#datevisit-${cnt}`).datepicker('destroy');
                    $(`#all-dates-container-${cnt}`).show();
                    openDatepicker(cnt, true); 
                }


                function openDatepicker(cnt, isMultiple = false) {
                    const dateInput = isMultiple ? $(`#all-dates-${cnt}`) : $(`#datevisit-${cnt}`);
                    const allDatesField = $(`#all-dates-${cnt}`);
                    let existingDates = allDatesField.val().split(',').map(d => d.trim()).filter(d => d);

                    dateInput.datepicker('destroy');

                    if (!isMultiple) {
                        $(`#all-dates-${cnt}`).datepicker('destroy');
                    } else {
                        $(`#datevisit-${cnt}`).datepicker('destroy');
                    }
                    dateInput.datepicker({
                        multidate: isMultiple,
                        format: 'dd/mm/yyyy', 
                        todayHighlight: true,
                        //clearBtn: true, 
                        endDate: new Date(),
                        beforeShowDay: function (date) {
                            const dateString = $.datepicker.formatDate('dd/mm/yy', date);
                            if (isMultiple && existingDates.includes(dateString)) {
                                return { classes: 'highlight', tooltip: 'Date déjà sélectionnée' };
                            }
                            return {};
                        }
                    }).on('changeDate', function (e) {
                        if (isMultiple) {
                            // Ajouter les nouvelles dates au champ des dates multiples
                            const newDates = e.dates.map(date => $.datepicker.formatDate('dd/mm/yy', date));
                            existingDates = Array.from(new Set([...existingDates, ...newDates])); 
                            allDatesField.val(existingDates.join(', ')); 
                            const uniqueDates = [...new Set(allDatesField.val().split(',').map(d => d.trim()))];
                            allDatesField.val(uniqueDates.join(', ')); 
                        } else {
                            const newDate = $.datepicker.formatDate('dd/mm/yy', e.date);
                            if (dateInput.val() !== newDate) {
                                dateInput.val(newDate); 
                            }
                        }
                    });

                    dateInput.datepicker('show');
                }
















        
        // get ville and postal code
        function get_lat_and_long(input_id, input_target){
            var the_input = document.getElementById(input_id);
           /* autocomplete = new google.maps.places.Autocomplete(the_input);
            google.maps.event.addListener(autocomplete, "place_changed", function(){
                var place = autocomplete.getPlace();
            });*/
            

           // alert('sans cl� API');
        }
       
	   
	   
        //Get Latitude and Longitude
        function get_lat_lng(input_id, input_latitude_id, input_longitude_id)
        {
            var the_input = document.getElementById(input_id);

            /*autocomplete = new google.maps.places.Autocomplete(the_input, {types:["geocode"]});

            google.maps.event.addListener(autocomplete, "place_changed", function(){
                var place = autocomplete.getPlace();

                var latitude = place.geometry.location.lat();
                var longitude = place.geometry.location.lng();

                document.getElementById(input_latitude_id).value = latitude;
                document.getElementById(input_longitude_id).value = longitude;
            });*/
            
        	//alert('sans cl� API');
            
        }
       //sans API
        /*function show_distance(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km)
        {
        	//alert('sans cl� API');
        	
            var distance=document.getElementById(span_distance).value;
            // id_cout="id-cout-1";
            document.getElementById(input_distance).value = distance;
            //alert(distance);
            var val_nombre_chevaux =document.getElementById(nombre_chevaux).value;
            var calc_cout = 0;
            
            // 3 cv et moins
            if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV"))  && (parseFloat(distance) < 5000)){
                calc_cout = parseFloat(distance)*0.456 ;
                
            }else if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                calc_cout = (parseFloat(distance)*0.273) + 915 ;
                
            }else if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV")) && (parseFloat(distance) >= 20000)){
                calc_cout = parseFloat(distance)*0.318;
                
            }
            
            // 4 cv
            if((val_nombre_chevaux === "4 CV")  && (parseFloat(distance) < 5000)){
                calc_cout = parseFloat(distance)*0.523 ;
                
            }else if((val_nombre_chevaux === "4 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                calc_cout = (parseFloat(distance)*0.294) + 1147 ;
                
            }else if((val_nombre_chevaux === "4 CV") && (parseFloat(distance) >= 20000)){
               calc_cout = parseFloat(distance)*352;
                
            }
            
            // 5 CV
            if((val_nombre_chevaux === "5 CV")  && (parseFloat(distance) < 5000)){
                calc_cout = parseFloat(distance)*0.548 ;
                
            }else if((val_nombre_chevaux === "5 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                calc_cout = (parseFloat(distance)*0.308) + 1200 ;
                
            }else if((val_nombre_chevaux === "5 CV") && (parseFloat(distance) >= 20000)){
               calc_cout = parseFloat(distance)*0.368;
                
            }
            
            // 6 CV
            if((val_nombre_chevaux === "6 CV")  && (parseFloat(distance) < 5000)){
                calc_cout = parseFloat(distance)*0.574 ;
                
            }else if((val_nombre_chevaux === "6 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
               calc_cout = (parseFloat(distance)*0.323) + 1256 ;
                
            }else if((val_nombre_chevaux === "6 CV") && (parseFloat(distance) >= 20000)){
                calc_cout = parseFloat(distance)*0.386;
                
            }
            
            
             // 7 CV et plus
            if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +"))  && (parseFloat(distance) < 5000))
            {
                calc_cout = parseFloat(distance)*0.601 ;
               
            }
            else if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000))
            {
                calc_cout = (parseFloat(distance)*0.34) + 1301 ;
                
            }
            else if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +")) && (parseFloat(distance) >= 20000))
            {
               calc_cout = parseFloat(distance)*0.405;
                
            }
            
           // document.getElementById(input_distance).value = distance + " km";
           // document.getElementById(span_distance).value = distance + " km";
           	document.getElementById(id_distance_km).value = distance;
           	document.getElementById(id_cout).value = calc_cout.toFixed(2);
           	spMontantTotal();
           // document.getElementById(id_cout).change();
           
            
            
         }*/
         function show_distance(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km,id_date_visite,cnt)
        {        	
            var distance=document.getElementById(span_distance).value;
            // id_cout="id-cout-1";
            document.getElementById(input_distance).value = distance;
            //alert(distance);
            
            var id_baremekmcv = $("#"+nombre_chevaux).val();
            //var distance = $("#"+span_distance).val();console.log(distance);

            /* fiche 102 */
            //var date = $("#"+id_date_visite).val();
            var allDatesValue = $("#all-dates-" + cnt).val();
            var dateVisitValue = $("#" + id_date_visite).val();
            var date = allDatesValue && allDatesValue.trim() !== "" ? allDatesValue : dateVisitValue;
            
            var km_5000=$("#km_5000-"+cnt).val();
            var km_5000_addition=$("#km_5000_addition-"+cnt).val();
            var km_5000_20000=$("#km_5000_20000-"+cnt).val();
            var km_5000_20000_addition=$("#km_5000_20000_addition-"+cnt).val();
            var km_20000=$("#km_20000-"+cnt).val();
            var km_20000_addition=$("#km_20000_addition-"+cnt).val();
            console.log(date);
            if (date) {
                if (id_baremekmcv) {
                   /* Faniry  param*/ var calc_cout = 0;
                    if (distance) {
                        validate_standart('error-demande-cout-'+cnt,'cout-'+cnt);
                        if (parseFloat(distance)<=5000) {                                        
                            /* Faniry  param*///var calc_cout = (parseFloat(distance)*parseFloat(km_5000))+parseFloat(km_5000_addition) ;
                            /* Faniry  param*///$("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                            calc_cout = (parseFloat(distance)*parseFloat(km_5000))+parseFloat(km_5000_addition) ;
                            $('#cout-'+cnt).val(parseFloat(calc_cout).toFixed(2));
                        //console.log(calc_cout);
                        }
                        if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) {                                        
                            //var calc_cout = (parseFloat(distance)*parseFloat(km_5000_20000))+parseFloat(km_5000_20000_addition) ;
                            /* Faniry  param*/// $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                            calc_cout = (parseFloat(distance)*parseFloat(km_5000_20000))+parseFloat(km_5000_20000_addition) ;
                            $('#cout-'+cnt).val(parseFloat(calc_cout).toFixed(2));
                        }
                        if (parseFloat(distance)>20000) {                                        
                            //var calc_cout = (parseFloat(distance)*parseFloat(km_20000))+parseFloat(km_20000_addition) ;
                            /* Faniry  param*/// $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                            calc_cout = (parseFloat(distance)*parseFloat(km_20000))+parseFloat(km_20000_addition) ;
                            $('#cout-'+cnt).val(parseFloat(calc_cout).toFixed(2));
                        }
                        spMontantTotal();
                        /* Faniry  param*/
                        
                        var select_nature = document.getElementById('selectNature-' + cnt);
                        var nature = select_nature.options[select_nature.selectedIndex].value;
                        var coutBase = select_nature.options[select_nature.selectedIndex].getAttribute('data-cout');
                        var condition = select_nature.options[select_nature.selectedIndex].getAttribute('data-condition');
                      
                        if (condition === '>=') {
                            if (parseFloat(coutBase) <= parseFloat(calc_cout)) {
                                if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    $(".vehicule-particuliercarte-grise-" + cnt).show();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    $(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).attr('required','required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","block");
                                }
                            } else {
                                if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","none");
                                }
                            }
                            
                        } else if (condition === '>') {
                            if (parseFloat(coutBase) < parseFloat(calc_cout)) {
                                if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    $(".vehicule-particuliercarte-grise-" + cnt).show();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    $(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).attr('required','required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","block");
                                }
                            } else {
                                if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","none");
                                }
                            }
                        } else if (condition === '<') {
                            if (parseFloat(coutBase) > parseFloat(calc_cout)) {
                                if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    $(".vehicule-particuliercarte-grise-" + cnt).show();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    $(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).attr('required','required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","block");
                                }
                            } else {
                                if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","none");
                                }
                            }
                        } else if (condition === '<=') {
                            if (parseFloat(coutBase) >= parseFloat(calc_cout)) {
                                if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    $(".vehicule-particuliercarte-grise-" + cnt).show();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    $(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).attr('required','required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","block");
                                }
                            } else {
                                if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","none");
                                }
                            }
                        }else if (condition === '≠') {
                            if (parseFloat(coutBase) != parseFloat(calc_cout)) {
                                if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    $(".vehicule-particuliercarte-grise-" + cnt).show();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    $(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).attr('required','required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","block");
                                }
                            } else {
                                if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","none");
                                }
                            }
                        } else if (condition === 'obligatoire') {
                            if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    $(".vehicule-particuliercarte-grise-" + cnt).show();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    $(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).attr('required','required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","block");
                                }

                        } else if (condition === 'sans') {
                            if(nature =="19" || nature == "18" || nature == "27")
                                {
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif"+ cnt).hide();
                                }else{
                                    //$(".vehicule-particulier-" + cnt).hide();
                                    $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                    if ($('#justificatifTotal').val() == ""){
                                        $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                        $('#distance-shown-' + cnt).removeAttr('required');
                                        $('#justificatifTotal').removeAttr('required');
                                    }
                                    $('#selectedfile-' + cnt).removeAttr('required');
                                    $( ".classe_demande_justificatif" + cnt).css("display","none");
                                }
                        }
                        /* Faniry  param*/
                    }
                } 
            }
           	document.getElementById(id_distance_km).value = distance;
         }

         function changeDistance( span_distance,nombre_chevaux,id_cout,id_distance_km,id_date_visite,cnt)
        {
                //si id etude 142 ajouter by Bruce 18022022
            var idEtude = $("#id_etude").val();
            if (parseInt(idEtude)!=142 && parseInt(idEtude)!=144) {               
                  var distance=document.getElementById(span_distance).value;

                   var id_baremekmcv = $("#"+nombre_chevaux).val();
                   /* fiche 102 */
                       //var date = $("#"+id_date_visite).val();
                    var allDatesValue = $("#all-dates-" + cnt).val();
                    var dateVisitValue = $("#" + id_date_visite).val();
                    var date = allDatesValue && allDatesValue.trim() !== "" ? allDatesValue : dateVisitValue;

                    var km_5000=$("#km_5000-"+cnt).val();
                    var km_5000_addition=$("#km_5000_addition-"+cnt).val();
                    var km_5000_20000=$("#km_5000_20000-"+cnt).val();
                    var km_5000_20000_addition=$("#km_5000_20000_addition-"+cnt).val();
                    var km_20000=$("#km_20000-"+cnt).val();
                    var km_20000_addition=$("#km_20000_addition-"+cnt).val();
                       var dates = date.split('/');
                    if (date) {
                        if (id_baremekmcv) {
                            if (distance) {
                                if (parseFloat(distance)<=5000) {
                                    if (parseFloat(km_5000)==0) {
                                        $("#"+span_distance).val("");
                                        $('#list-chevaux-'+cnt).val(""); 
                                        alert ("<?php echo trans('maj_baremekm1') ; ?>"+dates[2]+"<?php echo trans('maj_baremekm2') ; ?>");
                                    }   
                                }
                                if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) { 
                                    if (parseFloat(km_5000_20000)==0) {  
                                        $("#"+span_distance).val("");
                                        $('#list-chevaux-'+cnt).val(""); 
                                         alert ("<?php echo trans('maj_baremekm1') ; ?>"+dates[2]+"<?php echo trans('maj_baremekm2') ; ?>");
                                    }   
                                }
                                if (parseFloat(distance)>20000) {
                                    if (parseFloat(km_20000)==0) { 
                                        $("#"+span_distance).val("");
                                        $('#list-chevaux-'+cnt).val(""); 
                                        alert ("<?php echo trans('maj_baremekm1') ; ?>"+dates[2]+"<?php echo trans('maj_baremekm2') ; ?>");
                                    }
                                } 
                            }  
                        }
                    }
            }
          
          
       }
        //Show distance in km avec API
        function show_distance_AVECAPI(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km)
        {
    	 //alert('show_distance');
           var depart = document.getElementById(input_depart).value;
           var arrivee = document.getElementById(input_arrivee).value;
			
           var departLat = document.getElementById(input_depart_lat).value;
           var departLng = document.getElementById(input_depart_lng).value;
			var arriveeLat = document.getElementById(input_arrivee_lat).value;
           var arriveeLng = document.getElementById(input_arrivee_lng).value;
           
           var p1 = new google.maps.LatLng(departLat, departLng);
           var p2 = new google.maps.LatLng(arriveeLat, arriveeLng);

          //var distance = calcDistance(p1, p2,input_depart,input_arrivee,id_distance_km);
          
       	var origin1 = p1;//{ lat: 55.93, lng: -3.118 };
       	
           var origin2 = document.getElementById(input_depart).value;//"31 rue St Nicolas,5400 Nancy,France";//"Greenwich, England";
           //alert(origin2);
           
           var destinationA = document.getElementById(input_arrivee).value;
           //alert(destinationA);
           var destinationB = p2;//{ lat: 50.087, lng: 14.421 };
           
    	   	const geocoder = new google.maps.Geocoder();
           const service = new google.maps.DistanceMatrixService();

           //alert('ok');
           service.getDistanceMatrix(
                   {
                     origins: [origin1, origin2],
                     destinations: [destinationA, destinationB],
                     travelMode: google.maps.TravelMode.DRIVING,
                     unitSystem: google.maps.UnitSystem.METRIC,
                     avoidHighways: false,
                     avoidTolls: false,
                   },
                   (response, status) => {
                     if (status !== "OK") {
                       alert("Error IN google MAP : " + status);
                     } else {
                   	  	const originList = response.originAddresses;
                         const destinationList = response.destinationAddresses;
                         	
                         for (let i = 0; i < originList.length; i++) {
                           const results = response.rows[i].elements;
                           geocoder.geocode(
                             { address: originList[i] },
                            
                           );
 						//alert(results.length);
                           for (let j = 0; j < results.length; j++) {
                             geocoder.geocode(
                               { address: destinationList[j] },
                               
                             );
                            /* alert(
                           	"Lieu de depart :  " +
                               originList[i] +
                               " Lieu d'arrivee :  " +
                               destinationList[j] +
                               " Distance trajet : " +
                               Math.round(results[j].distance.value/1000) +
                               " km en  " +
                               results[j].duration.text
                               );
                               */
                               document.getElementById(id_distance_km).value = Math.round(results[j].distance.value/1000);
                               
                               var distance=document.getElementById(id_distance_km).value;
                               // id_cout="id-cout-1";
                               
                               var val_nombre_chevaux =document.getElementById(nombre_chevaux).value;
                               var calc_cout = 0;

                           		// 3 cv et moins
                               if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV"))  && (parseFloat(distance) < 5000)){
                                   calc_cout = parseFloat(distance)*0.456 ;
                                   
                               }else if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                                   calc_cout = (parseFloat(distance)*0.273) + 915 ;
                                   
                               }else if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV")) && (parseFloat(distance) >= 20000)){
                                   calc_cout = parseFloat(distance)*0.318;
                                   
                               }
                               
                               // 4 cv
                               if((val_nombre_chevaux === "4 CV")  && (parseFloat(distance) < 5000)){
                                   calc_cout = parseFloat(distance)*0.523 ;
                                   
                               }else if((val_nombre_chevaux === "4 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                                   calc_cout = (parseFloat(distance)*0.294) + 1147 ;
                                   
                               }else if((val_nombre_chevaux === "4 CV") && (parseFloat(distance) >= 20000)){
                                  calc_cout = parseFloat(distance)*352;
                                   
                               }
                               
                               // 5 CV
                               if((val_nombre_chevaux === "5 CV")  && (parseFloat(distance) < 5000)){
                                   calc_cout = parseFloat(distance)*0.548 ;
                                   
                               }else if((val_nombre_chevaux === "5 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                                   calc_cout = (parseFloat(distance)*0.308) + 1200 ;
                                   
                               }else if((val_nombre_chevaux === "5 CV") && (parseFloat(distance) >= 20000)){
                                  calc_cout = parseFloat(distance)*0.368;
                                   
                               }
                               
                               // 6 CV
                               if((val_nombre_chevaux === "6 CV")  && (parseFloat(distance) < 5000)){
                                   calc_cout = parseFloat(distance)*0.574 ;
                                   
                               }else if((val_nombre_chevaux === "6 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                                  calc_cout = (parseFloat(distance)*0.323) + 1256 ;
                                   
                               }else if((val_nombre_chevaux === "6 CV") && (parseFloat(distance) >= 20000)){
                                   calc_cout = parseFloat(distance)*0.386;
                                   
                               }
                               
                               
                                // 7 CV et plus
                               if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +"))  && (parseFloat(distance) < 5000))
                               {
                                   calc_cout = parseFloat(distance)*0.601 ;
                                  
                               }
                               else if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000))
                               {
                                   calc_cout = (parseFloat(distance)*0.34) + 1301 ;
                                   
                               }
                               else if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +")) && (parseFloat(distance) >= 20000))
                               {
                                  calc_cout = parseFloat(distance)*0.405;
                                   
                               }
                               
                               
                               if(depart != "" && arrivee != "")
                               {
                                 
                                   document.getElementById(input_distance).value = distance;
                                   document.getElementById(span_distance).value = distance ;
                                  	document.getElementById(id_distance_km).value = distance;
                                  	document.getElementById(id_cout).value = calc_cout.toFixed(2);
                                  	
                               
                               }else{
                            	   document.getElementById(input_distance).value = 0;
                                   document.getElementById(span_distance).value = 0;
                                   document.getElementById(id_distance_km).value = 0;
                                  
                                   document.getElementById(id_cout).value =0;
                               }
                               document.getElementById(id_cout).change();
                               
                               
                           }
                           
                         }
                         
                       }
                     }
                   );
          
          
       }

        function valueId(id,idHidden)
        {
           // alert($("#" + idHidden).val() +'   '+$("#" + id).val());
        	//$("#" + idHidden).val()= $("#" + id).val();
        	$("#" + idHidden).val($("#" + id).val());
        	// alert($("#" + idHidden).val());
        }
        //jQuery form validation for the telephones input
        /* fiche 145 */
        /* function validate_telephone(id, label_error)
        { */
        function validate_telephone_patient(id, label_error)
        {
            var telephone_value = $("#" + id).val();
            var selectedIdPatient = document.getElementById('id_code_pays').value;
            var paysConditions = <?php echo json_encode($paysConditions); ?>;
            var conditions = paysConditions[selectedIdPatient];
            var nombrePhone = (conditions && conditions.nombre_Tel)
                ? parseInt(conditions.nombre_Tel)
                : parseInt("<?php echo $etudes->nombre_Tel; ?>");

            console.log("📞 Patient :", selectedIdPatient, "Tel attendu :", nombrePhone);
            var is_telephone_numeric = $.isNumeric(telephone_value);
            
            var ok = false;
            if (telephone_value!='') {
                if(telephone_value.length < parseInt(nombrePhone) || is_telephone_numeric == false || telephone_value.length > parseInt(nombrePhone))
                {
                    if(telephone_value.length > 0)
                    {
                        //$("#" + label_error).html("< ?php echo trans('10chiffres'); ?>");
                        $("#" + label_error).html("<?php echo trans('nombrephone_error1') ; ?>"+" ("+ nombrePhone +" "+"<?php echo trans('nombrephone_error2') ; ?>");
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

        /* fiche 145 */
            function validate_telephone_tier(id, label_error) {
                var telephone_value = $("#" + id).val();
                //var telephone_value = $("#telephone-tier").val();
                var selectedIdTier = document.getElementById('id_code_pays_tier').value;
                var paysConditions = <?php echo json_encode($paysConditions); ?>;
                var conditions = paysConditions[selectedIdTier];
                var nombrePhone = (conditions && conditions.nombre_Tel)
                    ? parseInt(conditions.nombre_Tel)
                    : parseInt("<?php echo $etudes->nombre_Tel; ?>");

                console.log("📞 Tiers :", selectedIdTier, "Tel attendu :", nombrePhone);
            var is_telephone_numeric = $.isNumeric(telephone_value);
            
            var ok = false;
            if (telephone_value!='') {
                if(telephone_value.length < parseInt(nombrePhone) || is_telephone_numeric == false || telephone_value.length > parseInt(nombrePhone))
                {
                    if(telephone_value.length > 0)
                    {
                        //$("#" + label_error).html("< ?php echo trans('10chiffres'); ?>");
                        $("#" + label_error).html("<?php echo trans('nombrephone_error1') ; ?>"+" ("+ nombrePhone +" "+"<?php echo trans('nombrephone_error2') ; ?>");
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


        //jQuery form validation for the zipcode input
        function validate_digital(id, label_error)
        {
            var telephone_value = $("#" + id).val();
            
            var is_telephone_numeric = $.isNumeric(telephone_value);
            
            if(telephone_value.length < 5 || is_telephone_numeric == false || telephone_value.length > 5)
            {
                if(telephone_value.length > 0)
                {
                    $("#" + label_error).html("<?php echo trans('chiffres') ; ?>");
                    $("#formSubmit").attr("disabled", "disabled");
                }
                else
                {
                    $("#" + label_error).html("");
                    $("#formSubmit").removeAttr("disabled");
                }
            }
            else
            {
                $("#" + label_error).html("");
                $("#formSubmit").removeAttr("disabled");
            }
        }
        function hide_distance (cnt){
            var lieu_arrive = $("#lieu-arrivee-"+cnt).val();
            var dist_acc = $("#distance-shown-"+cnt).val();
            if(lieu_arrive === ""){
                //$("#distance-shown-"+cnt).val("");
               // $("#id-cout-"+cnt).val(0);
               // $("#id-cout-"+cnt).change();
            }
           // alert($("#distance-shown-"+cnt).val());
        }
        
        function change_price(cnt){
           $('#row-'+cnt).remove();

            $("#id-cout-"+cnt).val('');

            $("#id-cout-"+cnt).change();

            //recalculer(cnt);

            var nbrligne=$('#nbrligne').val();

        }
        

        

       
        function change_voiture_cv(distkm,valcv,id_cout,id_date_visite,km_5000,km_5000_addition,km_5000_20000,km_5000_20000_addition,km_20000,km_20000_addition,cnt){
            var id_baremekmcv = $("#"+valcv).val();
            var distance = $("#"+distkm).val();console.log(distance);
            /* fiche 102 */
            //var date = $("#"+id_date_visite).val();
            var allDatesValue = $("#all-dates-" + cnt).val();
            var dateVisitValue = $("#" + id_date_visite).val();
            var date = allDatesValue && allDatesValue.trim() !== "" ? allDatesValue : dateVisitValue;

            console.log(date);
            if (date) { 
                /* var dates = date.split('/');
                console.log(dates[2]);  */
                var firstDate = date.split(',')[0].trim(); // Prendre la première date
                var dates = firstDate.split('/'); // Diviser la date en jour/mois/année

                if (dates.length === 3) { // Vérifier que le format est correct
                    console.log(dates[2]); // Affiche uniquement l'année
                } else {
                    console.error("Format de date incorrect : " + firstDate);
                }
                
                $("#dialogeinsertFile").dialog({
                    closeOnEscape: false,
                    modal: true,
                    title: "<?php echo trans('traitement_fichier') ;?>",
                    minHeight: 50,
                    open: function(event, ui) {
                        $(".ui-dialog-titlebar").hide();
                        $(".ui-dialog-titlebar-close").hide();
                        $('.ui-dialog').focus();
                    }							
                });              
                $.ajax({
                        type: "POST",
                        url:"<?php echo site_url('baremekm/getbaremekmCoefficientBycv');?>",
                        data: {'id_baremekmcv':id_baremekmcv,'annee':dates[2]},
                        success: function (result) {
                            var dataBaremekm= JSON.parse(result);
                            if (dataBaremekm.length!=0) {
                                $("#"+km_5000).val(dataBaremekm[0].km_5000);
                                $("#"+km_5000_addition).val(dataBaremekm[0].km_5000_addition);
                                $("#"+km_5000_20000).val(dataBaremekm[0].km_5000_20000);
                                $("#"+km_5000_20000_addition).val(dataBaremekm[0].km_5000_20000_addition);
                                $("#"+km_20000).val(dataBaremekm[0].km_20000);
                                $("#"+km_20000_addition).val(dataBaremekm[0].km_20000_addition);
                                if (distance) {
                                    validate_standart('error-demande-cout-'+cnt,'cout-'+cnt);
                                    var calc_cout = 0;
                                    if (parseFloat(distance)<=5000) {                                        
                                        calc_cout = (parseFloat(distance)*dataBaremekm[0].km_5000)+parseFloat(dataBaremekm[0].km_5000_addition) ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                        
                                    }
                                    if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) {                                        
                                        calc_cout = (parseFloat(distance)*dataBaremekm[0].km_5000_20000)+parseFloat(dataBaremekm[0].km_5000_20000_addition) ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                       
                                    }
                                    if (parseFloat(distance)>20000) {                                        
                                        calc_cout = (parseFloat(distance)*dataBaremekm[0].km_20000)+parseFloat(dataBaremekm[0].km_20000_addition) ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                        
                                    }

                                    var select_nature = document.getElementById('selectNature-' + cnt);
                                    var nature = select_nature.options[select_nature.selectedIndex].value;
                                    var coutBase = select_nature.options[select_nature.selectedIndex].getAttribute('data-cout');
                                    var condition = select_nature.options[select_nature.selectedIndex].getAttribute('data-condition');
                                
                                    if (condition === '>=') {
                                        if (parseFloat(coutBase) <= parseFloat(calc_cout)) {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }
                                        } else {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                        }
                                        
                                    } else if (condition === '>') {
                                        if (parseFloat(coutBase) < parseFloat(calc_cout)) {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }
                                        } else {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                        }
                                    } else if (condition === '<') {
                                        if (parseFloat(coutBase) > parseFloat(calc_cout)) {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }
                                        } else {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                        }
                                    } else if (condition === '<=') {
                                        if (parseFloat(coutBase) >= parseFloat(calc_cout)) {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }
                                        } else {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                        }
                                    }else if (condition === '≠') {
                                        if (parseFloat(coutBase) != parseFloat(calc_cout)) {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }
                                        } else {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                        }
                                    } else if (condition === 'obligatoire') {
                                        if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }

                                    } else if (condition === 'sans') {
                                        if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                    }
                                }
                                
                                setTimeout(function(){
                                    $('#dialogeinsertFile').dialog("close");
                                }, 2000);
                                
                            }else{
                                $("#"+valcv).val("");
                                $("#"+km_5000).val("");
                                $("#"+km_5000_addition).val("");
                                $("#"+km_5000_20000).val("");
                                $("#"+km_5000_20000_addition).val("");
                                $("#"+km_20000).val("");
                                $("#"+km_20000_addition).val("");
                                $('#dialogeinsertFile').dialog("close");                               
                                setTimeout(function(){
                                    alert ("<?php echo trans('maj_baremekm1') ; ?>"+dates[2]+"<?php echo trans('maj_baremekm2') ; ?>");
                                }, 500);
                            }
                        }
                });
            }
        }
        function change_date_visite(distkm,valcv,id_cout,id_date_visite,km_5000,km_5000_addition,km_5000_20000,km_5000_20000_addition,km_20000,km_20000_addition,cnt){
            
            if (selectedNature !== "19" && selectedNature !== "18" && selectedNature !== "27") {
                console.log("Nature actuelle non valide pour change_date_visite.");
                return; // Sortir de la fonction
                }
            
            var id_baremekmcv = $("#"+valcv).val();
            var distance = $("#"+distkm).val();
            
            /* fiche 102 */
                //var date = $("#"+id_date_visite).val();
                var allDatesValue = $("#all-dates-" + cnt).val();
                var dateVisitValue = $("#" + id_date_visite).val();
                var date = allDatesValue && allDatesValue.trim() !== "" ? allDatesValue : dateVisitValue;
            
            if (id_baremekmcv) { 
                var dates = date.split('/');console.log(dates[2]); 
                $("#dialogeinsertFile").dialog({
                    closeOnEscape: false,
                    modal: true,
                    title: "<?php echo trans('traitement_fichier') ;?>",
                    minHeight: 50,
                    open: function(event, ui) {
                        $(".ui-dialog-titlebar").hide();
                        $(".ui-dialog-titlebar-close").hide();
                        $('.ui-dialog').focus();
                    }							
                });              
                $.ajax({
                        type: "POST",
                        url:"<?php echo site_url('baremekm/getbaremekmCoefficientBycv');?>",
                        data: {'id_baremekmcv':id_baremekmcv,'annee':dates[2]},
                        success: function (result) {
                            var dataBaremekm= JSON.parse(result);
                            if (dataBaremekm.length!=0) {
                                validate_standart('error-demande-cout-'+cnt,'cout-'+cnt);
                                $("#"+km_5000).val(dataBaremekm[0].km_5000);
                                $("#"+km_5000_addition).val(dataBaremekm[0].km_5000_addition);
                                $("#"+km_5000_20000).val(dataBaremekm[0].km_5000_20000);
                                $("#"+km_5000_20000_addition).val(dataBaremekm[0].km_5000_20000_addition);
                                $("#"+km_20000).val(dataBaremekm[0].km_20000);
                                $("#"+km_20000_addition).val(dataBaremekm[0].km_20000_addition);
                                if (distance) {
                                   /* Faniry  param*/ var calc_cout = 0;
                                    if (parseFloat(distance)<=5000) {                                        
                                        calc_cout =  (parseFloat(distance)*dataBaremekm[0].km_5000)+parseFloat(dataBaremekm[0].km_5000_addition) ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                    
                                    }
                                    if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) {                                        
                                        calc_cout = (parseFloat(distance)*dataBaremekm[0].km_5000_20000)+parseFloat(dataBaremekm[0].km_5000_20000_addition) ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                    
                                    }
                                    if (parseFloat(distance)>20000) {                                        
                                        calc_cout = (parseFloat(distance)*dataBaremekm[0].km_20000)+parseFloat(dataBaremekm[0].km_20000_addition) ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                        
                                    }
                                    var select_nature = document.getElementById('selectNature-' + cnt);
                                    var nature = select_nature.options[select_nature.selectedIndex].value;
                                    var coutBase = select_nature.options[select_nature.selectedIndex].getAttribute('data-cout');
                                    var condition = select_nature.options[select_nature.selectedIndex].getAttribute('data-condition');
                                
                                    if (condition === '>=') {
                                        if (parseFloat(coutBase) <= parseFloat(calc_cout)) {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }
                                        } else {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                        }
                                        
                                    } else if (condition === '>') {
                                        if (parseFloat(coutBase) < parseFloat(calc_cout)) {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }
                                        } else {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                        }
                                    } else if (condition === '<') {
                                        if (parseFloat(coutBase) > parseFloat(calc_cout)) {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }
                                        } else {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                        }
                                    } else if (condition === '<=') {
                                        if (parseFloat(coutBase) >= parseFloat(calc_cout)) {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }
                                        } else {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                        }
                                    }else if (condition === '≠') {
                                        if (parseFloat(coutBase) != parseFloat(calc_cout)) {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }
                                        } else {
                                            if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                        }
                                    } else if (condition === 'obligatoire') {
                                        if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                $(".vehicule-particuliercarte-grise-" + cnt).show();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                $(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).attr('required','required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                            }

                                    } else if (condition === 'sans') {
                                        if(nature =="19" || nature == "18" || nature == "27")
                                            {
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif"+ cnt).hide();
                                            }else{
                                                //$(".vehicule-particulier-" + cnt).hide();
                                                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                                                if ($('#justificatifTotal').val() == ""){
                                                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                                                    $('#distance-shown-' + cnt).removeAttr('required');
                                                    $('#justificatifTotal').removeAttr('required');
                                                }
                                                $('#selectedfile-' + cnt).removeAttr('required');
                                                $( ".classe_demande_justificatif" + cnt).css("display","none");
                                            }
                                    }
                                }
                                
                                setTimeout(function(){
                                    $('#dialogeinsertFile').dialog("close");
                                }, 2000);
                                
                            }else{
                                $("#"+valcv).val("");
                                $("#"+km_5000).val("");
                                $("#"+km_5000_addition).val("");
                                $("#"+km_5000_20000).val("");
                                $("#"+km_5000_20000_addition).val("");
                                $("#"+km_20000).val("");
                                $("#"+km_20000_addition).val("");
                                $('#dialogeinsertFile').dialog("close");
                                setTimeout(function(){
                                    alert ("<?php echo trans('maj_baremekm1') ; ?>"+dates[2]+"<?php echo trans('maj_baremekm2') ; ?>");
                                }, 500);
                            }
                        }
                });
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
        
        //jQuery form validation for the emails input
        //Validation form RIB modifier By Bruce 02022022
         function validate_rib_tier(id,label_error,hidden_value)
        {
            var rib_value = $("#" + id).val();
            var pays= "<?php echo $etudes->pays?>";
			//var is_rib_numeric  = $.isNumeric(rib_value);
            /* fiche 145 */
            /* var symboleRib= "< ?php echo $etudes->symboleRib?>";
            var nombreRib= "< ?php echo $etudes->nombreRib?>"; */
            var selectedId = document.getElementById('id_code_pays_tier').value;
            var paysConditions = <?php echo json_encode($paysConditions); ?>;
            var conditions = paysConditions[selectedId];
            
            var symboleRib = conditions ? conditions.symbole_RIB : "<?php echo $etudes->symbole_RIB; ?>";
            var nombreRib = conditions ? conditions.nombre_RIB : "<?php echo $etudes->nombre_RIB; ?>";
            console.log(symboleRib);
            console.log(nombreRib);

			var ok = false;
			
            if ($('#ancient-rib-tier').prop('checked')){
                $("#error-rib-tier").hide();
               // $("#formSubmit").removeAttr("disabled");
            }else{
                 $("#error-rib-tier").show();
            }
            
            if(rib_value.length === parseInt(nombreRib) && ($('#first-demand-tier').prop('checked') ||$('#new-rib-tier').prop('checked') || $('#ancient-rib-tier').prop('checked'))) {
                var rib_v = rib_value.match(/[a-zA-Z]/g);
                if (rib_v) {
                    if (rib_v.length != parseInt(nombreRib)) {
                        /* fiche 145 */
                        //$("#" + hidden_value).val(symboleRib+rib_value);
                        $("#formSubmit").removeAttr("disabled");
                        $("#error-rib-tier").hide();
                        ok= true;
                    }
                    
                }else{
                    /* fiche 145 */
                    //$("#" + hidden_value).val(symboleRib+rib_value);
                    $("#formSubmit").removeAttr("disabled");
                    $("#error-rib-tier").hide();
                    ok= true;
                }
             
            }
			if (ok == false	){
				
                $("#error-rib-tier").hide();
				$("#error-rib-tier").show();
                const element = document.querySelector('#error-rib-tier');
                const elementbic = document.querySelector('#error-bic-tier');

                const display = elementbic.style.display;
                if(display!=="none"){
                    $("#error-bic-tier").removeClass("col-xs-offset-4");
                    elementbic.setAttribute("class", "col-xs-4");
                }
				if ($('#first-demand-tier').prop('checked') || $('#new-rib-tier').prop('checked') || $('#ancient-rib-tier').prop('checked')){
                    $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('nombrerib_error1') ; ?>"+" "+ nombreRib +" "+"<?php echo trans('nombrerib_error2') ; ?>"+" "+"</span>");                    
				}
              $("#formSubmit").attr("disabled", "disabled");
				
			}else{
                const element = document.querySelector('#error-rib-tier');
                const elementbic = document.querySelector('#error-bic-tier');

                const display = elementbic.style.display;
                if(display!=="none"){
                    $("#error-bic-tier").removeClass("col-xs-4");
                    elementbic.setAttribute("class", "col-xs-offset-4");
                }
            } 
            
			return ok;
        }
        
        //Validation form RIB modifier By Bruce 02022022
        function validate_rib(id,label_error,hidden_value)
        {
            var rib_value       = $("#" + id).val();
            var pays= "<?php echo $etudes->pays?>";
            /* fiche 145 */
            /* var symboleRib= "< ?php echo $etudes->symboleRib?>";
            var nombreRib= "< ?php echo $etudes->nombreRib?>"; */
            var selectedId = document.getElementById('id_code_pays').value;
            var paysConditions = <?php echo json_encode($paysConditions); ?>;
            var conditions = paysConditions[selectedId];
            
            var symboleRib = conditions ? conditions.symbole_RIB : "<?php echo $etudes->symbole_RIB; ?>";
            var nombreRib = conditions ? conditions.nombre_RIB : "<?php echo $etudes->nombre_RIB; ?>";
            console.log(symboleRib);
            console.log(nombreRib);

            var bic_value = $("#bicPaiementPatient").val();
			//var is_rib_numeric  = $.isNumeric(rib_value);
			var ok = false;
			
            if ($('#ancient-rib-patient').prop('checked')){
                //$("#error-rib-patient").hide();
                $("#error-rib-patient").css("display","none");
               // $("#formSubmit").removeAttr("disabled");
            }else{
                 //$("#error-rib-patient").show();
                 $("#error-rib-patient").css("display","block");
            }

            if(rib_value.length === parseInt(nombreRib) && ($('#first-demand-patient').prop('checked') ||$('#new-rib-patient').prop('checked') || $('#ancient-rib-patient').prop('checked'))) {
                var rib_v = rib_value.match(/[a-zA-Z]/g);
                   if (rib_v) {
                       if (rib_v.length != parseInt(nombreRib)) {
                        /* fiche 145 */
                           //$("#" + hidden_value).val(symboleRib+rib_value);
                           $("#formSubmit").removeAttr("disabled");
                           $("#error-rib-patient").css("display","none");
                           ok= true;
                       }
                       
                   }else{
                        /* fiche 145 */
                       //$("#" + hidden_value).val(symboleRib+rib_value);
                       $("#formSubmit").removeAttr("disabled");
                       $("#error-rib-patient").css("display","none");
                       ok= true;
                   }
                
            }
			if (ok == false	){
				
                $("#error-rib-patient").css("display","none");
				$("#error-rib-patient").css("display","block");
                const element = document.querySelector('#error-rib-patient');
                const elementbic = document.querySelector('#error-bic-patient');

                const display = elementbic.style.display;
                if(display!=="none"){
                    $("#error-bic-patient").removeClass("col-xs-offset-4");
                    elementbic.setAttribute("class", "col-xs-4");
                }
				if ($('#first-demand-patient').prop('checked') || $('#new-rib-patient').prop('checked') || $('#ancient-rib-patient').prop('checked')) {                    
                    $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('nombrerib_error1') ; ?>"+" "+ nombreRib +" "+"<?php echo trans('nombrerib_error2') ; ?>"+" "+"</span>");                    
				}

              $("#formSubmit").attr("disabled", "disabled");
				
			}else{
                const element = document.querySelector('#error-rib-patient');
                const elementbic = document.querySelector('#error-bic-patient');

                const display = elementbic.style.display;
                if(display!=="none"){
                    $("#error-bic-patient").removeClass("col-xs-4");
                    elementbic.setAttribute("class", "col-xs-offset-4");
                }
            } 
            
			return ok;
        }
        
		function confirmation() {
		
			var coutZero = false;
            var insertedCout = true;
			$('.demande-cout').each(function() {                
                
                    var valueCoutDemande = validate_standart('error-demande-cout-'+$(this).attr('counter'),'cout-'+$(this).attr('counter'));
	              	if (valueCoutDemande==false) {
                        insertedCout=false;
                    } 
	               if(parseFloat($(this).val()) == 0){
	                	coutZero = true;	                	
	                }

	          });
            var insertednomP = validate_standart('error-nomP','nomP');
            var insertedprenomP = validate_standart('error-prenomP','prenomP');              

            var insertedNature = true;
              $('.nature-depense').each(function() {
                var valueNature = validate_standart('error-nature-depense-'+$(this).attr('counter'),'selectNature-'+$(this).attr('counter'))
	              	if (valueNature==false) {
                        insertedNature=false;
                    }               
	          });
            var insertedDatevisite = true;
            $('.date-visite').each(function () {
                var counter = $(this).attr('counter');
                var singleDateValue = validate_standart('error-datevisit-' + counter, 'datevisit-' + counter);

                // Vérifie également les dates multiples dans "all-dates"
                var allDatesValue = $('#all-dates-' + counter).val();
                if (!singleDateValue && (!allDatesValue || allDatesValue.trim() === '')) {
                    insertedDatevisite = false;
                }

                // Traite et valide chaque date dans "all-dates"
                if (allDatesValue && allDatesValue.trim() !== '') {
                    var dates = allDatesValue.split(',').map(date => date.trim());
                    dates.forEach(function (date) {
                        if (!date) {
                            insertedDatevisite = false;
                            console.error("Une des dates est vide ou invalide !");
                        }
                    });
                }
            });



			if( coutZero == true){
				$("#error-cout").html("<span style='color:red!important;'><?php echo trans('cout_zero') ; ?></span>");
				alert ("<?php echo trans('cout_zero') ; ?>");
				return false;
			}
            var insertedselectedfile=true;
			if (document.querySelector('.selectedfile-input') !== null) {
                
                $('.selectedfile-input').each(function() {
                     
                    var divJust = document.querySelector('.classe_demande_justificatif'+$(this).attr('counter'));
                    var computedStyleJust = window.getComputedStyle(divJust); 
                    if (computedStyleJust.display !=="none") {               
                        if (document.getElementById('selectedfile-'+$(this).attr('counter')).hasAttribute('required')) {
                            var valueselectedfilee = validate_standart('error-selectedfile-'+$(this).attr('counter'),'selectedfile-'+$(this).attr('counter'));
                            if (valueselectedfilee==false) {
                                insertedselectedfile=false;
                            } 
                        }
                    }
                });
            }
            var insertedselectedfilegrise=true;
            var insertedchevaux=true;
            var inserteddepart=true;
            var insertedarrivee=true;
            var inserteddistance=true;
            var inputGrise = document.querySelector('.selectedfile-grise-input');
            
			if (inputGrise !== null) {
                
                $('.selectedfile-grise-input').each(function() { 
                     
                    var divGrise = document.querySelector('.vehicule-particuliercarte-grise-'+$(this).attr('counter'));
                    var computedStyleGrise = window.getComputedStyle(divGrise);
                    
                    if (computedStyleGrise.display !=="none") {                                      
                        if (document.getElementById('selectedfilegrise-'+$(this).attr('counter')).hasAttribute('required')) {
                            var valueselectedfileegrise = validate_standart('error-selectedfile-grise-'+$(this).attr('counter'),'selectedfilegrise-'+$(this).attr('counter'));
                            if (valueselectedfileegrise==false) {
                                insertedselectedfilegrise=false;
                            }
                        }
                        var valueinsertedchevaux = validate_standart('error-list-chevaux-'+$(this).attr('counter'),'list-chevaux-'+$(this).attr('counter'));
                        if (valueinsertedchevaux==false) {
                            insertedchevaux=false;
                        }
                        var valueinserteddepart = validate_standart('error-lieu-depart-'+$(this).attr('counter'),'lieu-depart-'+$(this).attr('counter'));
                        if (valueinserteddepart==false) {
                            inserteddepart=false;
                        }
                        var valueinsertedarrivee = validate_standart('error-lieu-arrivee-'+$(this).attr('counter'),'lieu-arrivee-'+$(this).attr('counter'));
                        if (valueinsertedarrivee==false) {
                            insertedarrivee=false;
                        }
                        var valueinserteddistance = validate_standart('error-distance-shown-'+$(this).attr('counter'),'distance-shown-'+$(this).attr('counter'));
                        if (valueinserteddistance==false) {
                            inserteddistance=false;
                        }
                    }

                });
            }
            
            if (insertedNature==false || 
            insertedDatevisite==false || 
            insertedselectedfile==false  || 
            insertedselectedfilegrise==false  || 
            insertedchevaux==false  || 
            insertedarrivee==false  || 
            inserteddepart==false  || 
            inserteddistance==false  || 
            insertedprenomP==false   || 
            insertednomP==false  ) {
                alert ("<?php echo  trans('invalid_champ')  ?>");
                return false
            }
			var type_paiement = document.getElementsByName('paiement-destination') ;
			var valeur_choisie = 'PATIENT';
			var resu3 = false;
			for (i=0; i<type_paiement.length; i++)
			{
				
			     if ( type_paiement[i].checked )  {
				     valeur_choisie =type_paiement[i].value ; 
				     resu3 = true; 
				     break; 
				 }

			}
			
			if(resu3 == false){
								
				 $("#error-paiement-destination").html("<span style='color:red!important;'><?php echo trans('please_choose_an_option') ; ?></span>");
				return false;
			}
           
			var resu = false;
			var resu1 = false;
			var resu2 = false;
			var resuPays = false;
			var resuVille = false;
			var resuRue = false;
			var resuCodepostal = false;
			var resuNamebank = false;
			var resuRib = true;
			var resunomTier = true;
            var condition_gene=validate_condition_generale('error-condition', 'condition_generale');
			if (valeur_choisie == 'PATIENT'){
			
				resu = validate_email('email-patient', 'error-email-patient');
				resu1 =validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');
        		resu2 =validate_telephone('telephone-patient', 'error-telephone-patient');
                resuPays=validate_standart('error-pays-patient','paysPaiementPatient');
                resuVille=validate_standart('error-ville-patient','villePaiementPatient');
                resuCodepostal=validate_standart('error-codepostal-patient','codepostalPaiementPatient');
                resuRue=validate_standart('error-rue-patient','ruePaiementPatient');
                resuNamebank = validate_standart('error-name_bankPaiementPatient','name_bankPaiementPatient');
                if ($('#new-rib-patient').prop('checked')) {
                    resuRib=validate_standart('error-selectedfileRib','selectedfileRib');
                }
			}else{
				resu = validate_email('email-tier', 'error-email-tier');
				resu1 = validate_rib_tier('input-rib-paiement-tier','error-rib-tier','rib-hidden-value-tier');
        		resu2 = validate_telephone('telephone-tier', 'error-telephone-tier');
                resuPays=validate_standart('error-pays-tier','paysPaiementTier');
                resuVille=validate_standart('error-ville-tier','villePaiementTier');
                resuCodepostal=validate_standart('error-codepostal-tier','codepostalPaiementTier');
                resuRue=validate_standart('error-rue-tier','ruePaiementTier');
                resuNamebank = validate_standart('error-name_bankPaiementTier','name_bankPaiementTier');
                if ($('#new-rib-tier').prop('checked')) {
                    resuRib=validate_standart('error-selectedfileRibtier','selectedfileRibtier');
                }
			}
			
            var resu4 =validationBic();
			if ((resu==false && 
            resu1==false && 
            resu2==false && 
            resu4==false && 
            resunomTier==false  && 
            resuPays==false  && 
            resuVille==false  && 
            resuCodepostal==false  && 
            resuRue==false  && 
            resuNamebank==false  && 
            resunomTier==false  && 
            resuRib==false  && 
            condition_gene==false ) 
            || 
            (resu==false || 
            resu1==false || 
            resu2==false || 
            resu4==false || 
            resunomTier==false  || 
            resuPays==false  || 
            resuVille==false  || 
            resuCodepostal==false  || 
            resuRue==false  || 
            resuNamebank==false  || 
            resunomTier==false  || 
            resuRib==false   || 
            condition_gene==false )){
				alert ("<?php echo  trans('invalid_champ')  ?>");
				
				return false;
			}else { 
		
				var text = "<?php echo  trans('swal_msg_proof_title') ; ?>"+" "+"<?php echo  trans('swal_msg_proof_content') ; ?>";
	
            return confirm(text);
            
			}
        }

		function reinitialise_file(cnt) {// justificatif ligne
			// alert("reinitialise_file");
			 $("#line_inchange").val(cnt);
			$("#carte-grise-" + cnt).val('');
			$('#selectedfilegrise' + cnt).val('');

			$("#carte-grise-" + cnt).removeAttr('required');
			$("#selectedfilegrise-" + cnt).removeAttr('required');
	    	$('#distance-shown-' + cnt).removeAttr('required');
	    	
			//$("#justificatif-" + cnt).attr('required', 'required');
			$("#selectedfile-" + cnt).attr('required', 'required');
			
            $("#justificatifTotal").removeAttr('required');
            $("#selectedfiletotal").removeAttr('required');
            
            
            
            if ($('#justificatifTotal').val() != ""){
            	alert("<?php echo trans('msg_total_proof') ;?>");
            	$('#justificatifTotal').val('');
            	$('#selectedfiletotal').val('');
            	$('#label-upload-justificatifTotal').html('');
            	
            	for(j = 1; j <= ($('.rowDep').length); j++){
                	
            		if ($("#selectNature-" + j).val() =="19" || $("#selectNature-" + j).val() == "18") {
            			
                			//$("#carte-grise-" + j).attr('required', 'required');
                			$("#selectedfilegrise-" + j).attr('required', 'required');
                	    	$('#distance-shown-' + j).attr('required', 'required');
                	    	
                	    	$("#justificatif-" + j).removeAttr('required');
                	    	$("#selectedfile-" + j).removeAttr('required');
                	    	
                	    	
            		}else{
                			//$("#justificatif-" + j).attr('required', 'required');
                			$("#selectedfile-" + j).attr('required', 'required');

                			$("#carte-grise-" + j).removeAttr('required');
                			$("#selectedfilegrise-" + j).removeAttr('required');
                	    	$('#distance-shown-' + j).removeAttr('required');
            		}
            	}
            }
		}

        function reinitialise_file2(cnt) {// carte grise
        	//alert("reinitialise_file2");
        	$("#line_inchange").val(cnt);
        	//alert($("#line_inchange").val())
            $("#justificatif-" + cnt).val('');
            $("#selectedfile-" + cnt).val('');

            //$("#justificatif-" + cnt).removeAttr('required');
	    	$("#selectedfile-" + cnt).removeAttr('required');
	    	
            $("#carte-grise-" + cnt).attr('required', 'required');
            $("#selectedfilegrise-" + cnt).attr('required', 'required');
            $('#distance-shown-' + cnt).attr('required', 'required');
            
            $("#justificatifTotal").removeAttr('required');
            $("#selectedfiletotal").removeAttr('required');
            
                       
            if ($('#justificatifTotal').val() != ""){
            	alert("<?php echo trans('msg_total_proof') ;?>");
            	$('#justificatifTotal').val('');
            	$("#selectedfiletotal").val('');
            	$('#label-upload-justificatifTotal').html('');

            	
    			for(j = 1; j <= ($('.rowDep').length); j++){
            		//alert($("#selectNature-" + j).val());
            		if ($("#selectNature-" + j).val() =="19" || $("#selectNature-" + j).val() == "18") {
        			
            			$("#carte-grise-" + j).attr('required', 'required');
            			$("#selectedfilegrise-" + j).attr('required', 'required');
            	    	$('#distance-shown-' + j).attr('required', 'required');
            	    	
            	    	//$("#justificatif-" + j).removeAttr('required');
            	    	$("#selectedfile-" + j).removeAttr('required');
            	    	
            	    	
        			}else{
            			//$("#justificatif-" + j).attr('required', 'required');
            			$("#selectedfile-" + j).attr('required', 'required');

            			$("#carte-grise-" + j).removeAttr('required');
            			$("#selectedfilegrise-" + j).removeAttr('required');
            	    	$('#distance-shown-' + j).removeAttr('required');
        			}
            	}
                	
            }
        }

        function reinitialise_file3(cnt){//justificatif total
            //alert("reinitialise_file3");
        	$("#line_inchange").val(cnt);
        	var ko = false;
         	for(j = 1; j <= ($('.rowDep').length); j++){
         		//alert($('#carte-grise-' + j).val());
         		//alert($('#justificatif-' + j).val());
           		$('#carte-grise-' + j).removeAttr('required');
           		$("#selectedfilegrise-" + j).removeAttr('required');
           		$('#distance-shown-' + j).removeAttr('required');
           		
           		$('#justificatif-' + j).removeAttr('required');
           		$("#selectedfile-" + j).removeAttr('required');
           		
           		if (ko == false){
           			if ($('#carte-grise-' + j).val() != "" || $('#justificatif-' + j).val() != ""){
               			alert("<?php echo trans('msg_proof') ;?>");
               		
               			ko = true;
           			}
           		}
           		$('#carte-grise-' + j).val('');
           		$('#selectedfilegrise-' + j).val('');
           		$('#label-upload-carte_grise-' + j).html('');
       			$('#justificatif-' + j).val('');
       			$('#selectedfile-' + j).val('');
       			$('#label-upload-justificatif-' + j).html('');
           		
         	} 
			$("#justificatifTotal").attr('required','required');
			$("#selectedfiletotal").attr('required','required');
        }
        
	
        function hide_extensionfr(id_pays_rib){
            $("#"+id_pays_rib).hide();
        }
        
        function show_extensionfr(id_pays_rib){
            $("#"+id_pays_rib).show();
        }
        function getfile(){
            document.getElementById('rib-to-dropbox-patient').click();
            //alert(document.getElementById('selectedfile').value);
            document.getElementById('selectedfile').value=document.getElementById('rib-to-dropbox-patient').value
        	}
        function getfiles(cnt,justificatif){
           // alert(cnt)
            document.getElementById(justificatif+cnt).click();
            //document.getElementById('selectedfile-'+cnt).value= "rrrrr";
           // alert(document.getElementById('justificatif-'+cnt).files[0].name);
            
           // alert(document.getElementById('justificatif-'+cnt).value);
           
            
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
        
          
    </script>
    
	
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/font-awesome/css/font-awesome.min.css'); ?>">
    <!-- Ionicons -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/Ionicons/css/ionicons.min.css'); ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/dist/css/AdminLTE.min.css'); ?>">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/plugins/iCheck/square/blue.css'); ?>">
    <!-- bootstrap datepicker -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css'); ?>">
    <!-- PS -->
    <link rel="stylesheet" href="<?php echo site_url('assets/css/style.css'); ?>">
	
    <link rel="shortcut icon" href="https://pharmaspecific.com/wp-content/uploads/2015/10/PS_logo_chromo_4coul_300.png" />
    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>

<body class="hold-transition login-page home-body" > 
    <?php
        global $LANG;
    ?>
    <input type="hidden" id="translations" value='<?= htmlspecialchars(json_encode($LANG->language), ENT_QUOTES, 'UTF-8') ?>'>

    <!-- Champs caches avec toutes les traductions des erreurs -->
    <!-- Champs caches avec des valeurs necessaires aux codes js -->
    <input type="hidden" id="demande-data" value='<?= htmlspecialchars(json_encode($demande), ENT_QUOTES, 'UTF-8') ?>'>
    <input type="hidden" id="parametragespj" value='<?= htmlspecialchars(json_encode($parametragespj), ENT_QUOTES, 'UTF-8') ?>'>
    <input type="hidden" id="urls" value='<?= htmlspecialchars(json_encode([
                                                "showFilePjIm" => site_url("showFilePjIm"),
                                                "showFilePjPd" => site_url("showFilePjPd"),
                                                "showFileRibIm" => site_url("showFileRibIm"),
                                                "showFileRibPd" => site_url("showFileRibPd")
                                            ]), ENT_QUOTES, 'UTF-8') ?>'>

    <input type="hidden" id="lang" value="<?= $this->session->userdata('site_lang') ?>">

<?php 
     $symbole_rib="FR";
     $max_length=25;?>
    <div class="container" style="width:85%">
        <div class="patient-box" >
            <!-- /.login-logo -->
            <div class="login-box-body">
                <div class="login-logo">
                    <img src="<?php echo site_url('assets/images/ps-logo-hdok.png'); ?>">
                </div>
                <?php
	        $typeUser = trans("txt_patient");
	        $statut_patient=  trans('to_pay_to_owner') ;
	        
	        if  ($infoUser['type_user'] == 'T') { 
	            $typeUser = trans("prestataire");
	            $statut_patient=trans('to_pay_to_owner') ;
	            
	        }
	        if  ($infoUser['type_user'] == 'C') {
	            $typeUser = trans("Centre_investigation");
	            $statut_patient=  trans('to_pay_to_the_patient') ;
	        }
	            ?>
                <h3 align="center"><?php echo trans('subscription_form_title') ." - ". trans('subsctiprion_form_step2') ;?><br><?php echo strtoupper($typeUser); ?>
               
                </h3><br><?php
                if(!empty($success_msg)){
                    echo '<p class="statusMsg">'.$success_msg.'</p>';
                }
                if(!empty($this->session->userdata('error_msg_data'))){
                    echo '<div style="color:red;">';
					echo '<p class="statusMsg">';
                    foreach($this->session->userdata('error_msg_data') as $field => $er) {
                        echo 'Justificatif N°' . $field . ': ' . $er['error']['error'] . '<br>';
                    }
                    echo '</p>';
                    $this->session->unset_userdata('error_msg_data');
					echo '</div>';					
                }
                $typeUser ="";
                $nomPatient="";
                $prenomPatient="";
                $PatientDisabled = "disabled";
                
                
                if ( $infoUser['type_user'] == 'C') {
                    $typeUser = "Centre d'investigation";
                    $PatientDisabled = "";
                    if($patients != null) {
                         $nomPatient= $patients['nom'];
                         $prenomPatient= $patients['prenom'];
                    }else{
                        
                    }
                    
                }
                if ( $infoUser['type_user'] == 'P') {
                    $typeUser = "Patient";
                    $nomPatient= $infoUser['name'];
                    $prenomPatient=$infoUser['username'];
                }
                if ( $infoUser['type_user'] == 'T') {
                    $typeUser = "Prestataire";
                    $PatientDisabled = "";
                }
                
                
                ?>
                <br>
                <?php if ($this->session->flashdata("status_msg") != null){
                    echo "<span style='color:red;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>";
                } ?>
                <?php $this->load->view("patients/components/errors");?>
	   			
                    <form method="post" id="frmDemande" name ="frmDemande" enctype="multipart/form-data" novalidate>
                     
                        <input type="hidden" id="line_inchange" value="1"/>
                       <fieldset>
                        <div class="form-group">
                        <input  type="hidden"  id="ribUploadFirstPatientHidden" name="ribUploadFirstPatientHidden"  value="">
                        <input  type="hidden"  id="ribUploadLastPatientHidden" name="ribUploadLastPatientHidden"  value="">
                        <input  type="hidden"  id="ribPaiementFirstPatientHidden" name="ribPaiementFirstPatientHidden"  value="">
                        <input  type="hidden"  id="ribPaiementLastPatientHidden" name="ribPaiementLastPatientHidden"  value="">
                        <input  type="hidden"  id="bicPaiementFirstPatientHidden" name="bicPaiementFirstPatientHidden"  value="">
                        <input  type="hidden"  id="bicPaiementLastPatientHidden" name="bicPaiementLastPatientHidden"  value="">
                        <input  type="hidden"  id="name_bankPaiementFirstPatientHidden" name="name_bankPaiementFirstPatientHidden"  value="">
                        <input  type="hidden"  id="name_bankPaiementLastPatientHidden" name="name_bankPaiementLastPatientHidden"  value="">
                        <!-- fiche 145 -->
                        <input  type="hidden"  id="idcodepaysFirstPatientHidden" name="idcodepaysFirstPatientHidden"  value="">
                        <input  type="hidden"  id="idcodepaysLastPatientHidden" name="idcodepaysLastPatientHidden"  value="">
                        
                        
                        <input  type="hidden"  id="ribUploadFirstTierHidden" name="ribUploadFirstTierHidden"  value="">
                        <input  type="hidden"  id="ribUploadLastTierHidden" name="ribUploadLastTierHidden"  value="">
                        <input  type="hidden"  id="ribPaiementFirstTierHidden" name="ribPaiementFirstTierHidden"  value="">
                        <input  type="hidden"  id="ribPaiementLastTierHidden" name="ribPaiementLastTierHidden"  value="">
                        <input  type="hidden"  id="bicPaiementFirstTierHidden" name="bicPaiementFirstTierHidden"  value="">
                        <input  type="hidden"  id="bicPaiementLastTierHidden" name="bicPaiementLastTierHidden"  value="">
                        <input  type="hidden"  id="name_bankPaiementFirstTierHidden" name="name_bankPaiementFirstTierHidden"  value="">
                        <input  type="hidden"  id="name_bankPaiementLastTierHidden" name="name_bankPaiementLastTierHidden"  value="">  
                        <!-- fiche 145 -->
                        <input  type="hidden"  id="idcodepaysFirstTierHidden" name="idcodepaysFirstTierHidden"  value="">
                        <input  type="hidden"  id="idcodepaysLastTierHidden" name="idcodepaysLastTierHidden"  value="">
                        <!-- fiche 170 -->
                         <input type="hidden" id="rib-hidden-by-nature" name="rib_hidden_by_nature" value="0">
                        
                        
                        <input type="hidden" id="nbrligne" name="nbrligne" value="1">
                        
                         <div class="col-xs-6">
                          <legend><b><?php echo trans('demandeur_information') ;?></b></legend>
                            <label><?php echo trans('prenom_demandeur') ;?></label>
                            <input disabled type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45)|| (event.charCode == 46)||(event.charCode > 107)"
								class="form-control" name="prenomDemandeur" placeholder="" required value="<?php echo $infoUser['username']; ?>">
                            <?php echo form_error('prenom','<span class="help-block">','</span>'); ?>
							<input  type="hidden"  name="prenomDemandeur"  value="<?php echo $infoUser['username']; ?>">
						
                            
                        </div>
                        <div class="col-xs-6">
                        <legend><b><?php echo trans('patient_information') ;?></b></legend>
                           <label><?php echo trans('patient_firstname') ;?></label>
                            <input <?php echo $PatientDisabled;?> type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45)|| (event.charCode == 46)||(event.charCode > 107)"
								class="form-control" id="prenomP" name="prenomP" placeholder="" required value="<?php echo $prenomPatient; ?>" onchange="javascript:validate_standart('error-prenomP','prenomP');valueId('prenomP', 'prenomPatient')">
                            <?php echo form_error('prenom','<span class="help-block">','</span>'); ?>
							<input  type="hidden"  id="prenomPatient" name="prenomPatient"  value="<?php  echo $prenomPatient; ?>">
                        <div id="error-prenomP" class="prenomP-error" style="color:red;"></div>
                        </div>
                       </div>
                       </fieldset>
                       <fieldset>
                       <div class="form-group">
                           <div class="col-xs-6">
                              <label><?php echo trans('nom_demandeur') ;?> <span> : </span></label>
                            <input disabled type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45)||  (event.charCode == 46)|| (event.charCode > 107)" 
							class="form-control" name="nomDemandeur" placeholder="" required value="<?php echo $infoUser['name'] ; ?>">
                            <?php echo form_error('nom','<span class="help-block">','</span>'); ?>
							<input  type="hidden"  name="nomDemandeur"  value="<?php echo $infoUser['name']; ?>">   
                           
						
                            
                        </div>
                        <div class="col-xs-6">
                            <label><?php echo trans('patient_name') ;?> <span> : </span></label>
                            <input <?php echo $PatientDisabled;?> type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45)|| (event.charCode == 46)(event.charCode > 107)" 
							class="form-control"  id="nomP" name="nomP" placeholder="" required value="<?php echo $nomPatient ; ?>"onchange="javascript:validate_standart('error-nomP','nomP');valueId('nomP', 'nomPatient')">
                            <?php echo form_error('nom','<span class="help-block">','</span>'); ?>
							<input  type="hidden"  id="nomPatient" name="nomPatient"  value="<?php echo $nomPatient; ?>">
                        <div id="error-nomP" class="nomP-error" style="color:red;"></div>
                        </div> 
                        </div>
                        </fieldset>
                        <br>
                        <fieldset>
                            <div class="form-group">
                                <legend><b><?php echo trans('Amount_fees_reimburse') ;?></b></legend>
                                <div id="depensesRow">
                                            <?php
                                            for($cnt = 1; $cnt < 2; $cnt++) : ?>
                                                <div class="row rowDep" >
                                                    <div class="col-xs-3">
                                                        <label><?php echo trans('nature_of_expense') ;?> <span style="color:red;">*</span></label>
                                                        <!--  Faniry  param  -->
                                                        <!-- <select class="form-control" id="nature-<//?//php echo $cnt; ?>" name="depenses[<//?//php echo $cnt; ?>][nature]" onchange="javascript:showVehicleDistance('<//?//php echo $cnt; ?>');" required>
                                                                <option value=""  ><//?//php  echo trans('please_make_choice');?></option>
                                                                <//?//php foreach($nature  as $key => $value) : ?>
                                                                <option value="<//?//php echo $value["id"]; ?>"  style="color:black;"><//?//php echo trans($value["code"]); ?></option>
                                                                <//?php endforeach; ?>
                                                        </select> -->
                                                        <!--  Faniry  param  -->
                                                        <!--  Faniry  param  -->
                                                        <select class="form-control nature-depense" counter="<?php echo $cnt; ?>" id="selectNature-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][nature]" onChange="natureselect('<?php echo $cnt; ?>'); gestionJustificatif(<?php echo $cnt; ?>); showVehicleDistance(<?php echo $cnt; ?>); validate_standart('error-nature-depense-<?php echo $cnt; ?>','selectNature-<?php echo $cnt; ?>');" required>
                                                        <option value=""><?php  echo trans('please_make_choice') ;?></option>
                                                            <?php foreach ($natures as $nature) : ?>
                                                                    <!-- fiche 170 -->
                                                                    <!-- <option value="< ?php echo $nature->id; ?>" data-cout="< ?php echo $nature->cout; ?>" data-condition="< ?php echo ($nature->symbole === '?') ? '≠' : htmlspecialchars($nature->symbole); ?>">< ?php echo trans($nature->code)?></option> -->
                                                                        <option 
                                                                            value = "<?php echo $nature->id; ?>" 
                                                                                data-cout = "<?php echo $nature->cout; ?>" 
                                                                                data-condition = "<?php echo ($nature->symbole === '?') ? '≠' : htmlspecialchars($nature->symbole); ?>"
                                                                                data-usetype-visite="<?php echo (int)$nature->useTypeVisite; ?>"
                                                                                data-rib-obligatoire="<?php echo isset($nature->ribObligatoire) ? (int)$nature->ribObligatoire : 0; ?>">
                                                                                <?php echo trans($nature->code)?>
                                                                        </option>
                                                                    <!-- fiche 104 -->
                                                                <?php endforeach; ?>
                                                        </select>
                                                        <div id="error-nature-depense-<?php echo $cnt; ?>" class="nature-depense-error" style="color:red;"></div>
                                                        <!--  Faniry  param  -->


                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-vehicule-<?php echo $cnt; ?>">
                                                            <label for="list-chevaux-<?php echo $cnt; ?>"><?php  echo trans('choose_the_number_of_horses') ;?></label>

                                                        
                                                            <select class="form-control" name="depenses[<?php echo $cnt; ?>][nb_cv]" id="list-chevaux-<?php echo $cnt; ?>" onchange="javascript:validate_standart('error-list-chevaux-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>');change_voiture_cv('distance-without-km-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','cout-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','km_5000-<?php echo $cnt; ?>','km_5000_addition-<?php echo $cnt; ?>','km_5000_20000-<?php echo $cnt; ?>','km_5000_20000_addition-<?php echo $cnt; ?>','km_20000-<?php echo $cnt; ?>','km_20000_addition-<?php echo $cnt; ?>','<?php echo $cnt; ?>')">
                                                                <option value="" disabled selected hidden><?php echo 'Nombre chevaux' ?></option>
                                                                <?php foreach($liste_chevaux  as $key => $value_cv) : ?>
                                                                <option value="<?php echo $value_cv->id; ?>"><?php echo trans($value_cv->nombre_cheveaux) ; ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div id="error-list-chevaux-<?php echo $cnt; ?>" class="list-chevaux-error" style="color:red;"></div>
                                                            <input  type="hidden"  id="km_5000-<?php echo $cnt; ?>" name="km_5000-<?php echo $cnt; ?>"  value="">
                                                            <input  type="hidden"  id="km_5000_addition-<?php echo $cnt; ?>" name="km_5000_addition-<?php echo $cnt; ?>"  value="">
                                                            <input  type="hidden"  id="km_5000_20000-<?php echo $cnt; ?>" name="km_5000_20000-<?php echo $cnt; ?>"  value="">
                                                            <input  type="hidden"  id="km_5000_20000_addition-<?php echo $cnt; ?>" name="km_5000_20000_addition-<?php echo $cnt; ?>"  value="">
                                                            <input  type="hidden"  id="km_20000-<?php echo $cnt; ?>" name="km_20000-<?php echo $cnt; ?>"  value="">
                                                            <input  type="hidden"  id="km_20000_addition-<?php echo $cnt; ?>" name="km_20000_addition-<?php echo $cnt; ?>"  value="">
                                                        </div>

                                                         <!-- Faniry  param --><!-- <div class="vehicule-particulier vehicule-particulier-<?//php echo $cnt; ?>"> -->
                                                        <!-- Faniry  param -->
                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?> vehicule-particuliercarte-grise-<?php echo $cnt; ?>">
                                                        
                                                         <br>
                                                            <label for="carte-grise" id="label-carte-grise"><?php  echo trans('gray_card') ;?> <span style="color:red;">*</span></label>
                                                            <input class="carte-grise" id="carte-grise-<?php echo $cnt; ?>" type="file" onchange="getFileInfo(<?php echo $cnt; ?>,'selectedfilegrise-','carte-grise-');"   name="depenses[<?php echo $cnt; ?>][carte_grise]"  onclick="javascript:reinitialise_file2(<?php echo $cnt; ?>)" style="display:none" />  
        													
                               								<input type="text" id="selectedfilegrise-<?php echo $cnt; ?>" class="selectedfile-grise-input" counter="<?php echo $cnt; ?>" style="width:35%" onchange="validate_standart('error-selectedfile-grise-<?php echo $cnt; ?>','selectedfilegrise-<?php echo $cnt; ?>');"/>
                                                            <input type="hidden" id="ancien-selectedfile-grise-<?php echo $cnt; ?>" style="width:35%"/>
															<input type="button" value="<?php echo trans('select_file') ; ?>" onclick="getfiles(<?php echo $cnt; ?>,'carte-grise-');" />
															<input type="hidden" id="nouveau_justificatif_grise-<?php echo $cnt; ?>" name="nouveau_justificatif_grise-<?php echo $cnt; ?>" value=""/>
        													<label id="label-upload-carte_grise-<?php echo $cnt; ?>"><span style="color:red;"></span> </label>
        													<i class="fa  text-danger cursor-pointer"  aria-hidden="true" style="float: right;margin-top: -18px;"></i>
                                      						<span class="help-block" style="color:#157095;text-align:left"><i class="fa fa-exclamation"></i>&nbsp<i><b><?php echo utf8_encode(trans('justificatif_carte_grise') ); ?>
                                                                    </b></i></span>
                                                        </div>
                                                        <div id="error-selectedfile-grise-<?php echo $cnt; ?>" class="selectedfile-grise-error" style="color:red;"></div>
                                                        <div class="classe_demande_justificatif<?php echo $cnt; ?>">
                                                                   <br>
                                                                    <label for="justificatif<?php echo $cnt; ?>" id="labels-justificatif-<?php echo $cnt; ?>"><?php echo trans('proofs') ;?></label>
                                                                     <input class="justificatif" id="justificatif-<?php echo $cnt; ?>" type="file"    onchange="getFileInfo(<?php echo $cnt; ?>,'selectedfile-','justificatif-');"   name="depenses[<?php echo $cnt; ?>][depenses_justificatif]"  onclick="javascript:reinitialise_file(<?php echo $cnt; ?>)" style="display:none" />
                                                             
																	<input type="text" id="selectedfile-<?php echo $cnt; ?>" class="selectedfile-input" counter="<?php echo $cnt; ?>" style="width:40%" onchange="validate_standart('error-selectedfile-<?php echo $cnt; ?>','selectedfile-<?php echo $cnt; ?>');"/>
                                                                    <input type="hidden" id="ancien-selectedfile-<?php echo $cnt; ?>" style="width:40%"/>
																	<input type="button" value="<?php echo trans('select_file') ; ?>" onclick="getfiles(<?php echo $cnt; ?>,'justificatif-');" />
																	<input type="hidden" id="nouveau_justificatif-<?php echo $cnt; ?>" name="nouveau_justificatif-<?php echo $cnt; ?>" value=""/>
																	
                                                                    <label id="label-upload-justificatif-<?php echo $cnt; ?>"><span style="color:red;"></span> </label>
                                                                    <br><label id="error-justificatif" class="justificatif-error"></label>
                                                                   
                                                                    
                                                        </div> 
                                                        <div id="error-selectedfile-<?php echo $cnt; ?>" class="selectedfile-error" style="color:red;"></div> 
                                                    </div>
                                                    <!-- fiche 104 -->
                                                    <!-- <div class="col-xs-3"> -->
                                                        <div class="col-xs-2">
                                                        <!-- fiche 104 -->
                                                        <label><?php echo trans('num_fact') ;?> </label>
                                                        <div class="input-group" style="width:100%">
                                                               
                                                                <input type="text" class="form-control" id="" name="depenses[<?php echo $cnt; ?>][num_fact]">
                                                        </div>
                                                         <br>
                                                          <div class="input-group" style="width:100%"> 
                                                         
                                                            <input type="checkbox" class="checkboxes" id="accompagnateur_<?php echo $cnt; ?>"  name="depenses[<?php echo $cnt; ?>][accompagnateur]" /> <?php  echo "  ". trans('accompagnateur') ;?> 
        												</div>
                                                    </div>
                                                    <!-- fiche 104 -->
                                                    <div class="col-xs-1">
                                                        <div id="type-visite-container-<?php echo $cnt; ?>" class="type-visite-container"style="display: none;">
                                                            <label><?php echo trans('type_visite'); ?> <span style="color:red;">*</span></label>
                                                                <select id="type-visite-<?php echo $cnt; ?>" 
                                                                    class="form-control type-visite-select" 
                                                                    name="depenses[<?php echo $cnt; ?>][type_visite]"
                                                                    onChange="gestionJustificatif(<?php echo $cnt; ?>)";>
                                                                    <option value=""><?php echo trans('please_make_choice'); ?></option>
                                                                </select>
                                                        </div>
                                                    </div>
                                                    <!-- fiche 104 -->
                                                    <div class="col-xs-3">
                                                        <label><?php echo trans('date_visit') ;?> <span style="color:red;">*</span></label>
                                                        <div class="input-group date datevisit" style="width:75%">
                                                                    <div class="input-group-addon">
                                                                        <i class="fa fa-calendar"></i>
                                                                    </div>
                                                                        <!-- fiche 102 -->
                                                                        <input 
                                                                            type="text" 
                                                                            counter="<?php echo $cnt; ?>" 
                                                                            data-date-format="dd/mm/yyyy" 
                                                                            class="form-control pull-right datepicker date-visite" 
                                                                            id="datevisit-<?php echo $cnt; ?>" 
                                                                            name="depenses[<?php echo $cnt; ?>][date]" 
                                                                            autocomplete="on" 
                                                                            required 
                                                                            onclick="openDatepicker(<?php echo $cnt; ?>);" 
                                                                            onchange="javascript: 
                                                                                change_date_visite(
                                                                                    'distance-without-km-<?php echo $cnt; ?>',
                                                                                    'list-chevaux-<?php echo $cnt; ?>',
                                                                                    'cout-<?php echo $cnt; ?>',
                                                                                    'datevisit-<?php echo $cnt; ?>',
                                                                                    'km_5000-<?php echo $cnt; ?>',
                                                                                    'km_5000_addition-<?php echo $cnt; ?>',
                                                                                    'km_5000_20000-<?php echo $cnt; ?>',
                                                                                    'km_5000_20000_addition-<?php echo $cnt; ?>',
                                                                                    'km_20000-<?php echo $cnt; ?>',
                                                                                    'km_20000_addition-<?php echo $cnt; ?>',
                                                                                    '<?php echo $cnt; ?>'
                                                                                );
                                                                                validate_standart('error-datevisit-<?php echo $cnt; ?>', 
                                                                                'datevisit-<?php echo $cnt; ?>');">


                                                                    <div id="all-dates-container-<?php echo $cnt; ?>" style="display: none;">
                                                                        <input 
                                                                            type="text" 
                                                                            id="all-dates-<?php echo $cnt; ?>" 
                                                                            name="depenses[<?php echo $cnt; ?>][dateplus]" 
                                                                            class="form-control" 
                                                                            style="width: 138%" 
                                                                            readonly>
                                                                    </div>
                                                                    
                                                            </div>
                                                            <div id="button-container-<?php echo $cnt; ?>"></div>
                                                            <!-- Conteneur des dates ajoutées, masqué par défaut -->
                                                        
                                                            <div id="error-datevisit-<?php echo $cnt; ?>" class="datevisit-error" style="color:red;"></div>

                                                            <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-depart-<?php echo $cnt; ?>">
                                                                    <label for="lieu-depart-<?php echo $cnt; ?>"><?php  echo trans('lieu_depart') ;?> <span style="color:red;">*</span></label>
                                                                    <input type="text" class="form-control input-depart" id="lieu-depart-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][lieu_depart]" value=""
                                                                    onclick="javascript:get_lat_lng('lieu-depart-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>');"
                                                                    onchange="javascript:document.getElementById('lieu-arrivee-<?php echo $cnt; ?>').removeAttribute('disabled');validate_standart('error-lieu-depart-<?php echo $cnt; ?>','lieu-depart-<?php echo $cnt; ?>');">
                                                                    <input id="departLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                    <input id="departLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                            </div>
                                                        <div id="error-lieu-depart-<?php echo $cnt; ?>" class="lieu-depart-error" style="color:red;"></div>
                                                    </div>


                                                    <!-- fiche 104 -->
                                                    <!-- <div class="col-xs-3"> -->
                                                    <div class="col-xs-2">
                                                    <!-- fiche 104 -->
                                                            <label><?php echo trans('total_cost_including_tax') ;?> <span style="color:red;" id='custom_span_ttc<?php echo $cnt; ?>'>*</span></label>
                                                            <div class="input-group" style="width:75%">
                                                                    <span class="input-group-addon" ><?php echo $InfoDevise->symbole; ?></span>
                                                                    <input type="number" step=".01" value="0" counter="<?php echo $cnt; ?>" default="0"class="form-control demande-cout nospin" name="depenses[<?php echo $cnt; ?>][cout]" id="cout-<?php echo $cnt; ?>"  onchange="javascript:recalculer(<?php echo $cnt;?>);" onfocus = "DesactiverCout(<?php echo $cnt; ?> ,true,'focus');"  onblur = 'DesactiverCout(<?php echo $cnt; ?> ,false,"blur");validate_standart("error-demande-cout-<?php echo $cnt; ?>","cout-<?php echo $cnt; ?>");' required >                                                                
                                                                    <input type="hidden" name="depenses[<?= $cnt; ?>][attachment-required]" class="attachment-required-<?= $cnt; ?>" value="1">

                                                            </div>
                                                            <div id="error-demande-cout-<?php echo $cnt; ?>" class="demande-cout-error" style="color:red;"></div>

                                                            <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-arrivee-<?php echo $cnt; ?>">
                                                                    <label for="lieu-arrivee-<?php echo $cnt; ?>"><?php  echo trans('lieu_arrivee') ;?> <span style="color:red;">*</span></label>
                                                                    <input type="text" class="form-control input-arrivee" id="lieu-arrivee-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][lieu_arrivee]" value=""
                                                                            onclick="javascript:get_lat_lng('lieu-arrivee-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>');"
                                                                             disabled onchange="validate_standart('error-lieu-arrivee-<?php echo $cnt; ?>','lieu-arrivee-<?php echo $cnt; ?>');">
                                                                    <input id="arriveeLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                    <input id="arriveeLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                            </div>
                                                            <div id="error-lieu-arrivee-<?php echo $cnt; ?>" class="lieu-arrivee-error" style="color:red;"></div>
                                                             <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-<?php echo $cnt; ?>" style="width:75%">
                                                                <label for="distance-<?php echo $cnt; ?>"><?php  echo trans('distance_trajet') ;?></label>
                                                                <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][distance_trajet]" placeholder="km" value="" />
                                                                <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="" />
                                                                <input type="number"  maxlength ="10"  step=".01" class="form-control" id="distance-shown-<?php echo $cnt; ?>" placeholder="km" value="" onblur = "javascript:validate_standart('error-distance-shown-<?php echo $cnt; ?>','distance-shown-<?php echo $cnt; ?>');show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');"  onkeyup="javascript:$('#error-cout').html(''); show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');" onchange=" javascript:changeDistance('distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');"/>
                                                        	</div>
                                                            <div id="error-distance-shown-<?php echo $cnt; ?>" class="distance-shown-error" style="color:red;"></div>
                                                    </div>
													<div class="col-xs-3 classe_demande_justificatif<?php echo $cnt; ?>">
                                                    </div>	
                                                </div>
												
								<input style="visibility:hidden;" id="calculate-<?php echo $cnt; ?>" type="button" value="Calculer" onclick="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>');" />
                                    <?php 
                                    endfor; ?>
                                </div>
                                                 
                 
                                <div class="row">
                                    <div class="col-xs-14 text-right right-aligned" style="display: flex; justify-content: flex-end;align-items: center;">
                                        <div id="loadbutton" class="d-inline-block" style="margin-right:4px; display:none"></div>
                                        <input type="button" id="btnAddRow" class="btn btn-primary" value="   <?php echo trans('add_new_line');?>   " />
                                    </div>
                                    
                                </div>
								<div class="row">
                                      
                                <div class="col-xs-14" align="right">
                                        <label><?php echo trans('total_amount') ;?></label>
                                        <label><span id="spMontantTotal">0</span> <?php echo $InfoDevise->symbole; ?></label>
                                        <br><label id="error-cout" class="cout-error"></label>
                                </div>
                                <div class="row">
                                	<div class="col-xs-4" align="left">
                                		<label for="justificatifTotal" id="label-justificatifTotal"><?php echo trans('proofs_total') ;?></label>
                                   	 	<input class="justificatif" id="justificatifTotal" type="file" onchange="getFileInfo('','selectedfiletotal','justificatifTotal');"   name="justificatifTotal"  onclick="javascript:reinitialise_file3()" style="display:none" />
                                        <input type="text" id="selectedfiletotal" style="width:20%"/>
                                        <input type="hidden" id="ancien-selectedfiletotal" style="width:40%"/>
										<input type="button" value="<?php echo trans('select_file') ; ?>" onclick="getfiles('','justificatifTotal');" />
										<input type="hidden" id="nouveau_justificatifTotal" name="nouveau_justificatifTotal" value=""/>
										
                                                            
                                   	 	 
                                         <label id="label-upload-justificatifTotal"><span style="color:red;"></span> </label>                  
                                   	 	 
                                   	 	 
                                   	 	 
                                    </div> 
                                    
                              	</div> 	 
                               <span class="help-block" style="color:#157095;text-align:left"><i class="fa fa-exclamation"></i>&nbsp<i><b><?php echo trans('txt_pj_Total') ; ?>
                                                                   </b></i></span>							
                            </div>       	 	
                        </fieldset>
                       <?php  
                               
                              
                               // si Patient ou Prestataire est beneficiaire 
                               $email  =  $infoUser['email'] ;
                               $tel  =  $infoUser['tel'] ;
                               $adresse  =  $infoUser['adresse'] ;
                               $paysPaiement=$infoUser['pays'];
                               $villePaiement=$infoUser['ville'];
                               $codepostalPaiement=$infoUser['codepostal'];
                               $ruePaiement=$infoUser['rue'];
                               $ribUpload =$infoUser['ribUploadFirst'];
                               if (!empty($infoUser['ribUploadLast'])){
                                   $ribUpload =$infoUser['ribUploadLast'];
                               }
                               //control le statu rib
                              
                               $ribFirst = $infoUser['ribPaiementFirst'];
                               $ribLast = $infoUser['ribPaiementLast'];
                               $bicFirst = $infoUser['bicPaiementFirst'];
                               $bicLast = $infoUser['bicPaiementLast'];
                               $rib = $infoUser['ribPaiementFirst'];
                               $bic = $infoUser['bicPaiementFirst'];
                               $ChekRibFirst = "checked";
                               $ChekRibLast ="";
                               $ChekRibNew ="";
                               $name_bankFirst =$infoUser['name_bankPaiementFirst'];
                               $name_bankLast = $infoUser['name_bankPaiementLast'];
                               $name_bank =$infoUser['name_bankPaiementFirst'];
                               /* fiche 145 */
                               $idcodeFirst = $infoUser['idcodepaysFirst'];
                               $idcodeLast = $infoUser['idcodepaysLast'];

                               if ($infoUser['ribPaiementLast'] != "") 
                                {
                                   $rib= $infoUser['ribPaiementLast'];
                                   $bic = $infoUser['bicPaiementLast'];
                                   $ChekRibLast = "checked";
                                   $name_bank =$infoUser['name_bankPaiementLast'];
                                    /* fiche 145 */
                                   $idcodeLast = $infoUser['idcodepaysLast'];
                               }
                              
                               
                               
                                if ( $infoUser['type_user'] == 'C') {//si TEc  on met par defaut les patient beneficiare 
                                   
                                   // par defaut on renseingne a vide les info patient au cas le patient n'existe pas encore dans la base 
                                    $email  =  "";
                                    $tel  ="" ;
                                    $adresse  ="";
                                    $paysPaiement="";
                                    $villePaiement="";
                                    $codepostalPaiement="";
                                    $ruePaiement="";
                                    $ribUpload ="";
                                    $ribFirst ="";
                                    $ribLast = "";
                                    $rib ="";
                                    $ChekRibFirst = "";
                                    $ChekRibLast ="";
                                    $ChekRibNew = "checked";
                                    $bicFirst ="";
                                    $name_bankFirst ="";
                                    $name_bankLast ="";
                                    $bicLast = "";
                                    $bic ="";
                                    $name_bank ="";
                                    /* fiche 145 */
                                    $idcodeFirst = "";
                                    $idcodeLast = "";
                                   
                                    if ($patients != null) {
                                        //email
                                        $email  =  $patients['email'] ;
                                        $tel  =  $patients['tel'] ;
                                        $adresse  =  $patients['adresse'] ;
                                        $ribUpload = $patients['justificatif'];
                                        
                                        $ribFirst = $patients['ribFirst'];
                                        $ribLast = $patients['ribLast'];
                                        $rib = $patients['ribFirst'];
                                        $name_bankFirst =$patients['name_bankPaiementFirst'];
                                        $name_bankLast = $patients['name_bankPaiementLast'];
                                        $name_bank =$patients['name_bankPaiementFirst'];
                                        /* fiche 145 */
                                        $idcodeFirst = $patients['idcodepaysFirst'];
                                        $idcodeLast = $patients['idcodepaysLast'];
                                        if ($patients['ribLast'] != ""){
                                            $rib = $patients['ribLast'];
                                            $ChekRibLast = "checked";
                                            $name_bank =$patients['name_bankPaiementLast'];
                                        }
                                    }
                                   
                                  
                                }
                       
                              
                              
                               
                       ?>		
                        <fieldset>
                            <div class="form-group">
                                <legend><b><?php  echo trans('payment_information') ;?><span style="color:red;">*</span></b></legend>
                                 <div id="error-paiement-destination"></div>
                                <div class="form-group">
                                    <label class="status-paiement">
                                        <input   type="radio" name="paiement-destination" id="paiement-patient" class="paiement-destination" value="PATIENT">
                                        <strong><?php echo $statut_patient;?></strong>
                                    </label>
                                    <br>
                                    <label class="status-paiement">
                                        <input type="radio" name="paiement-destination" id="paiement-tier" class="paiement-destination" value="TIER">
                                        <strong><?php echo trans('to_pay_to_a_third_party');?></strong>
                                    </label>
                                    
                                </div>
                                <div class="form-group add-infos add-infos-paiement-patient">
                                    <?php 
                                        $this->load->view('components/demand/form-step-2/beneficiary-category-select', [
                                            'selected' => 'personne',
                                            'id' => "patient_beneficiary_category",
                                            'disabled' => ""
                                        ]);
                                        $this->load->view('components/demand/form-step-2/person-name', [
                                            'classPrefix' => 'patient_beneficiary_category',
                                            'style' => 'style="display:block"',
                                            'firstname' => $prenomPatient,
                                            'lastname' => $nomPatient,
                                            "lastnameName" => "patientName",
                                            "firstnameName" => "patientFirstName",
                                            'disabled' => "",
                                            "beneficiary" => "p"
                                        ]);
                                        $this->load->view('components/demand/form-step-2/company-name', [
                                            'classPrefix' => 'patient_beneficiary_category',
                                            'style' => 'style="display:none"',
                                            'name' => "patientCompanyName"
                                        ]);
                                    ?>
                                </div>
                                <div class="form-group add-infos add-infos-paiement-patient">
                                    <label>
                                        Email <span style="color:red;">*</span>
                                    </label>
                                    <input type="email" class="form-control input-paiement-patient email" id="email-patient" name="email" placeholder="" value="<?php echo $email ; ?>" onchange="javascript:validate_email('email-patient', 'error-email-patient')">
                                    <div id="error-email-patient" class="email-error"></div>
                                </div> 
                                <!-- fiche 145 -->
                                <!-- <div class="form-group add-infos add-infos-paiement-patient">
                                    <label>
                                        < ?php  echo trans('phone') ;?> <span style="color:red;">*</span>
                                    </label>
                                    <input type="text" class="form-control input-paiement-patient telephone" id="telephone-patient"  maxlength="<?php echo $etudes->nombrePhone ?>" name="telephone" placeholder="" value="<?php echo $tel ; ?>"
									onkeypress="return (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validate_telephone('telephone-patient', 'error-telephone-patient')">
                                    <div id="error-telephone-patient" class="telephone-error"></div>
                                </div> -->
                                
								
                                
                                        <div class="form-group add-infos add-infos-paiement-patient">
                                            <label>
                                                <?php  echo trans('paysPaiement') ;?> <span style="color:red;">*</span>
                                            </label>
                                            <input type="text" class="form-control input-paiement-patient" id="paysPaiementPatient" name="paysPaiementPatient"  value="<?php echo $paysPaiement ; ?>" onkeyup="javascript:insertAdresse()" placeholder="<?php echo trans('paysPaiement') ; ?>" onchange="validate_standart('error-pays-patient','paysPaiementPatient');">
                                            <div id="error-pays-patient" class="pays-error" style="color:red;"></div>
                                        </div>
                                        <div class="form-group add-infos add-infos-paiement-patient">
                                            <label>
                                                <?php  echo trans('villePaiement') ;?> <span style="color:red;">*</span>
                                            </label>
                                            <input type="text" class="form-control input-paiement-patient" id="villePaiementPatient" name="villePaiementPatient"  value="<?php echo $villePaiement ; ?>" onkeyup="javascript:insertAdresse()" placeholder="<?php echo trans('villePaiement') ; ?>" onchange="validate_standart('error-ville-patient','villePaiementPatient');">
                                            <div id="error-ville-patient" class="ville-error" style="color:red;"></div>
                                        </div>
                                        <div class="form-group add-infos add-infos-paiement-patient">
                                            <label>
                                                <?php  echo trans('codepostalPaiement') ;?> <span style="color:red;">*</span>
                                            </label>
                                            <input type="text" class="form-control input-paiement-patient" id="codepostalPaiementPatient" name="codepostalPaiementPatient"  value="<?php echo $codepostalPaiement ; ?>" placeholder="<?php echo trans('codepostalPaiement') ; ?>" onchange="validate_standart('error-codepostal-patient','codepostalPaiementPatient');">
                                            <div id="error-codepostal-patient" class="codepostal-error" style="color:red;"></div>
                                        </div>
                                        <div class="form-group add-infos add-infos-paiement-patient">
                                            <label><?php  echo trans('ruePaiement') ;?> <span style="color:red;">*</span></label>
                                            <input type="text" class="form-control input-paiement-patient" id="ruePaiementPatient" name="ruePaiementPatient" value="<?php echo $ruePaiement ; ?>" placeholder="<?php echo trans('ruePaiement') ; ?>" onkeyup="javascript:insertAdresse()" onchange="validate_standart('error-rue-patient','ruePaiementPatient');">                               	
                                            <div id="error-rue-patient" class="rue-error" style="color:red;"></div>
                                        </div>
                                        <div class="form-group add-infos add-infos-paiement-patient">
                                            <label>
                                                <?php  echo trans('adresse_complete') ;?> <span style="color:red;">*</span>
                                            </label>
                                            <input type="text" class="form-control input-paiement-patient" id="adresse-patient" name="adresse"  value="<?php echo $adresse ; ?>" placeholder="<?php echo trans('adresse_select') ; ?>" onclick="javascript:get_lat_and_long('adresse-patient', '');" onfocus = "DesactiverAdresse(true);" onblur = 'DesactiverAdresse(false);'>
                                            <div id="error-adresse-patient" class="adresse-error"></div>
                                        </div>
                                   
                                
                                        <!-- fiche 170 -->
                                        <div id="bloc-rib-patient">
                                            <div class="form-group add-infos add-infos-paiement-patient">
                                                <label class="status-rib status-rib-patient">
                                                        <input <?php echo $ChekRibFirst;?> name="statusRibPatient" type="radio" id="first-demand-patient" value="first_demand" checked onclick="javascript:show_extensionfr('id_pays_rib');"/>
                                                        <?php echo trans('first_request') ;?>
                                                </label>

                                                <label class="status-rib status-rib-patient">
                                                        <input <?php echo $ChekRibNew;?> name="statusRibPatient" type="radio" id="new-rib-patient" value="new_rib" onclick="javascript:show_extensionfr('id_pays_rib');"/>
                                                        <?php echo trans('new_rib') ;?>
                                                </label>

                                                <label class="status-rib status-rib-patient">
                                                        <input <?php echo $ChekRibLast;?> name="statusRibPatient" type="radio" id="ancient-rib-patient" value="returning_patient" onclick="javascript:hide_extensionfr('id_pays_rib');"/>
                                                        <?php echo trans('already_applied_before') ; ?>
                                                </label>
                                                <!-- fiche 145 -->
                                                <br>
                                                <br>
                                                <?php  
                                                    $display = "block";
                                                ?>
                                                <div id="div-rib-to-dropbox-patient" style ="display :<?php echo $display;?>">			        
                                                    <div  class="form-group add-infos add-infos-paiement-patient">
                                                        <label id="label-upload-rib-patient"><?php echo trans('upload_copie_RIB') ;?> <span style="color:red;">*</span> </label>
                                                        <br>
                                                        <!-- fiche 145 -->
                                                        <input class="rib-to-dropbox-patient" type="file" name="ribToDropboxPatient" id="rib-to-dropbox-patient" style="display:none" 
                                                                onchange="getFileInfo('','selectedfileRib','rib-to-dropbox-patient'); " />
                                                        <input class="selectedfileRib" type="text" id="selectedfileRib" onchange="validate_standart('error-selectedfileRib','selectedfileRib');"/>
                                                        <input type="hidden" id="ancien-selectedfileRib" style="width:40%"/>
                                                        <input type="button" id="getfilesRib" value="<?php echo trans('select_file') ; ?>" onclick="getfiles('','rib-to-dropbox-patient');" />
                                                        <label id="label-upload-rib"><span style="color:red;"></span> </label>


                                                    </div>
                                                    <div id="error-selectedfileRib" class="selectedfileRib-error" style="color:red;"></div>
                                                </div>

                                                <label class="status-rib status-rib-patient">
                                                    <input type="hidden" name="ribUpload" id="ribUpload" value="<?php echo $ribUpload; ?>">
                                                    <input type="hidden" name="nouveau-ribUpload" id="nouveau-ribUpload" value="">
                                                    <p>
                                                        <a id="voir-rib" href="<?php echo site_url($this->config->item('folder_name_rib') .$ribUpload); ?>"  
                                                            class="btn btn-primary" target="_blank"><?php echo trans('view_rib_upload') ; ?>
                                                        </a>
                                                    </p>

                                                </label>
                                                
                                                <br>
                                                <label><?php echo trans('name_bank') ;?><span style="color:red;">*</span></label>
                                                <div class="input-group col-xs-4">
                                                    <input type="hidden" name="name_bankPatient" id="name_bank-patient" value="<?php echo $name_bank; ?>">
                                                    <input type="text" class="form-control input-paiement-patient" id="name_bankPaiementPatient" name="name_bankPaiementPatient" placeholder="" value="" required  onchange="validate_standart('error-name_bankPaiementPatient','name_bankPaiementPatient');">
                                                    <div id="error-name_bankPaiementPatient" class="name_bankPaiementPatient-error" style="color:red;"></div>
                                                </div>
                                                <br>
                                                <?php 
                                                $afficheRib ="";
                                                if ($ChekRibLast != ""){
                                                    $afficheRib = substr($rib,20,25);
                                                }else{
                                                    $afficheRib = substr($rib,2,25);
                                                }
                                                
                                                ?>
                                                
                                                    <label><?php echo trans('rib') ;?> - <?php echo trans('number_iban') ;?> <span style="color:red;">*</span></label>
                                                    <!--Input insertion rib modifier by Bruce 02022022-->
                                                    <div>
                                                        <span class="col-xs-4"></span>
                                                        <span class="col-xs-4"><?php echo trans('nombrebic_indiction') ;?></span>                                        
                                                    </div><br>
                                                    <div class="input-group col-xs-8">
                                                        <!-- fiche 145 -->
                                                        <!-- <span class="input-group-addon" id="">< ?php echo  $etudes->symboleRib;?></span> -->
                                                        <select id="id_code_pays" class="form-control" name="id_code_pays" required style="max-width: 120px; border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                                            <?php foreach($codepays as $value): ?>
                                                                <option value="<?= $value['id']; ?>" <?= $value['id'] == $etudes->id_code_pays ? 'selected' : ''; ?>>
                                                                    <?= $value['symbole_RIB']; ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <!-- fiche 170 -->
                                                        <input type="hidden" name="id_code_pays" value="<?= $etudes->id_code_pays ?>">

                                                        <input type="hidden" name="ribPatient" id="rib-hidden-value-patient" value="<?php echo $rib; ?>">
                                                        <!-- <input type="text" class="form-control input-paiement-patient" id="input-rib-paiement-patient"  maxlength="< ?php echo $etudes->nombreRib; ?>" placeholder="" value="< ?php echo $afficheRib; ?>"  -->
                                                        <input type="text" class="form-control input-paiement-patient" id="input-rib-paiement-patient"  maxlength="<?php echo $etudes->nombre_RIB; ?>" placeholder="" value="<?php echo $afficheRib; ?>" 
                                                            onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123)
                                                            || (event.charCode > 47 && event.charCode < 58)"  onchange="javascript:validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient')">
                                                        <span class="input-group-addon">BIC</span>
                                                        <input type="hidden" id="bicPatient" value="<?php echo $bicFirst; ?>">
                                                        <!-- <input type="text" class="form-control input-paiement-patient" maxlength="< ?php echo $etudes->nombreBic; ?>" id="bicPaiementPatient" name="bicPaiementPatient" placeholder="" value="" onkeypress="return (event.charCode > 64 && event.charCode < 91)  -->
                                                        <input type="text" class="form-control input-paiement-patient" maxlength="<?php echo $etudes->nombre_BIC; ?>" id="bicPaiementPatient" name="bicPaiementPatient" placeholder="" value="" onkeypress="return (event.charCode > 64 && event.charCode < 91) 
                                                            || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validationBic()" required>
                                    
                                                    </div>
                                                    <div>
                                                        <span id="error-rib-patient" class="rib-error col-xs-4"></span>
                                                        <span id="error-bic-patient" class="bic-error "></span>                                                
                                                    </div><br>
                                                    <!-- fiche 145 -->
                                                    <!-- <label class="status-rib status-rib-patient">
                                                    <input type="hidden" name="ribUpload" id="ribUpload" value="< ?php echo $ribUpload; ?>"> -->
                                                    <!--Input insertion nouveau rib by Bruce 11022022-->
                                                    <!-- <input type="hidden" name="nouveau-ribUpload" id="nouveau-ribUpload" value="">
                                                    <p><a id="voir-rib" href="< ?php echo site_url($this->config->item('folder_name_rib') .$ribUpload); ?>"  class="btn btn-primary" target="_blank"><?php echo trans('view_rib_upload') ; ?></a></p> -->
                                                    <!--  < ?php 
                                                        if (!empty($ribUpload)){
                                                            $filename = site_url($this->config->item('folder_name_rib') . $ribUpload);
                                                            $file = explode(".", $filename);
                                                            $file_extension = end($file);
                                                                if($file_extension=="pdf" || $file_extension=="PDF"){
                                                            ?><p><a href="< ?php echo site_url($this->config->item('folder_name_rib') . $ribUpload); ?>"  class="btn btn-primary" target="_blank">< ?php echo trans('view_rib_upload'); ?></a></p>
                                                            < ?php
                                                                }else{
                                                            ?>
                                                                <a href="< ?php echo site_url($this->config->item('folder_name_rib') . $ribUpload); ?>" target="_blank" class="btn btn-primary">< ?php echo trans('view_rib_upload'); ?></a>
                                                            < ?php
                                                                }
                                                        }
                                                    ?>-->
                                                <!-- </label> -->
                                                    
                                            </div>
                                            <!-- fiche 170 -->
                                        </div>
                                <!-- fiche 145 -->
                                
								<!-- <div id="div-rib-to-dropbox-patient" style ="display :< ?php echo $display;?>">			        
                                <div  class="form-group add-infos add-infos-paiement-patient">
                                        <label id="label-upload-rib-patient">< ?php echo trans('upload_copie_RIB') ;?> <span style="color:red;">*</span> </label>
                                        input type="file" name="ribToDropboxPatient" id="rib-to-dropbox-patient"/
                                        <br>
                                   	 	
                                        <input type="file" name="ribToDropboxPatient" id="rib-to-dropbox-patient" style="display:none" onchange="getFileInfo('','selectedfileRib','rib-to-dropbox-patient'); " />
										<input type="text" id="selectedfileRib" onchange="validate_standart('error-selectedfileRib','selectedfileRib');"/>
                                        <input type="hidden" id="ancien-selectedfileRib" style="width:40%"/>
										<input type="button" id="getfilesRib" value="< ?php echo trans('select_file') ; ?>" onclick="getfiles('','rib-to-dropbox-patient');" />
										<label id="label-upload-rib"><span style="color:red;"></span> </label>
										
                                
                                    </div>
                                    <div id="error-selectedfileRib" class="selectedfileRib-error" style="color:red;"></div>
                                </div> -->
                                <div class="form-group add-infos add-infos-paiement-patient">
                                    <label>
                                        <?php  echo trans('phone') ;?> <span style="color:red;">*</span>
                                    </label>
                                    <input type="text" class="form-control input-paiement-patient telephone" id="telephone-patient"  maxlength="<?php echo $etudes->nombre_Tel ?>" name="telephone" placeholder="" value="<?php echo $tel ; ?>"
									onkeypress="return (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validate_telephone_patient('telephone-patient', 'error-telephone-patient')">
                                    <div id="error-telephone-patient" class="telephone-error"></div>
                                </div>
                               
                            </div>
							 <!--  <div class="form-group" style="margin-top:50px;">-->
                               <div class="form-group add-infos add-infos-paiement-tier">
                                    <?php  if($this->session->userdata('typeUser') == 'C') {
                                        $displaytier = "none";
                                    ?>
                    
                    				<select class="form-control" id="ListnoTier" name="selectTier" required onchange="change();">
										<!--option disabled selected><//?php echo utf8_encode (trans('Name_company_person'));?> </option-->
							 			<option value="0" selected><?php echo trans("autre_tier") ;?></option>
											<?php
                								foreach($tier as $key => $value)
                								{
                									?>
                										<option value="<?php echo $value["id_tier"]; ?>"><?php echo $value["nom"]; ?></option>
                									<?php
                								}
                							?>
									</select>
                    
                   					<?php }else{
                                        $displaytier = "block";
                                    }?>
                                    <?php
                                        $this->load->view('components/demand/form-step-2/beneficiary-category-select', [
                                            'selected' => 'entreprise',
                                            "id" => "tier_beneficiary_category",
                                            "disabled" => "",
                                            'style' => 'style="display:block"',
                                            'name' => "tier_beneficiary_category"
                                        ]);
                                        $this->load->view('components/demand/form-step-2/person-name', [
                                            'classPrefix' => 'tier_beneficiary_category',
                                            'style' => 'style="display:none"',
                                            'firstname' => "",
                                            'lastname' => "",
                                            "lastnameName" => "tierName",
                                            "firstnameName" => "tierFirstName",
                                            "beneficiary" => "tier"
                                        ]);
                                        $this->load->view('components/demand/form-step-2/company-name', [
                                            'classPrefix' => 'tier_beneficiary_category',
                                            'style' => 'style="display:block"',
                                            'name' => "tierCompanyName"
                                        ]); 
                                    ?>
                                    
                                </div>
								<div class="form-group add-infos add-infos-paiement-tier">
                                            <label>
                                                <?php  echo trans('paysPaiement') ;?> <span style="color:red;">*</span>
                                            </label>
                                            <input type="text" class="form-control input-paiement-patient" id="paysPaiementTier" name="paysPaiementTier"  value="" placeholder="<?php echo trans('paysPaiement') ; ?>" onkeyup="javascript:insertAdresseTier()" onchange="validate_standart('error-pays-tier','paysPaiementTier');">
                                            <div id="error-pays-tier" class="pays-error" style="color:red;"></div>
                                        </div>
                                        <div class="form-group add-infos add-infos-paiement-tier">
                                            <label>
                                                <?php  echo trans('villePaiement') ;?> <span style="color:red;">*</span>
                                            </label>
                                            <input type="text" class="form-control input-paiement-patient" id="villePaiementTier" name="villePaiementTier"  value="" placeholder="<?php echo trans('villePaiement') ; ?>" onkeyup="javascript:insertAdresseTier()" onchange="validate_standart('error-ville-tier','villePaiementTier');">
                                            <div id="error-ville-tier" class="ville-error" style="color:red;"></div>
                                        </div>
                                        <div class="form-group add-infos add-infos-paiement-tier">
                                            <label>
                                                <?php  echo trans('codepostalPaiement') ;?> <span style="color:red;">*</span>
                                            </label>
                                            <input type="text" class="form-control input-paiement-patient" id="codepostalPaiementTier" name="codepostalPaiementTier"  value="" placeholder="<?php echo trans('codepostalPaiement') ; ?>" onchange="validate_standart('error-codepostal-tier','codepostalPaiementTier');">
                                            <div id="error-codepostal-tier" class="codepostal-error" style="color:red;"></div>
                                        </div>
                                
                                        <div class="form-group add-infos add-infos-paiement-tier">
                                            <label><?php  echo trans('ruePaiement') ;?> <span style="color:red;">*</span></label>
                                            <input type="text" class="form-control input-paiement-patient" id="ruePaiementTier" name="ruePaiementTier" value="" placeholder="<?php echo trans('ruePaiement') ; ?>" onkeyup="javascript:insertAdresseTier()" onchange="validate_standart('error-rue-tier','ruePaiementTier');">                               	
                                            <div id="error-rue-tier" class="rue-error" style="color:red;"></div>
                                        </div>
								<div class="form-group add-infos add-infos-paiement-tier">
                                    <label><?php echo trans('adresse_complete') ;?> <span style="color:red;">*</span></label>
                                   <input type="text" class="form-control input-paiement-patient" id="adresse-tier" name="adresseTier" value=""placeholder="<?php echo trans('adresse_select') ; ?>" onclick="javascript:get_lat_and_long('adresse-tier', '');" onfocus = "DesactiverAdresseTier(true);" onblur = 'DesactiverAdresseTier(false);'>
                                            
								</div>
                                <div class="form-group add-infos add-infos-paiement-tier">
                                    <label>Email <span style="color:red;">*</span></label>
                                    <input type="email" class="form-control input-paiement-tiers email" id="email-tier" name="emailTier" placeholder="" value="" onchange="javascript:validate_email('email-tier', 'error-email-tier')">
                                    <div id="error-email-tier" class="email-error"></div>
                                </div>
                                <!-- fiche 145 -->
                                <!-- <div class="form-group add-infos add-infos-paiement-tier">
                                    <label>< ?php  echo trans('phone') ;?> <span style="color:red;">*</span></label>
                                    <input type="text" class="form-control input-paiement-tiers telephone" id="telephone-tier" name="telephoneTier" value="" placeholder=""  maxlength="<?php echo $etudes->nombrePhone ?>" value="" onchange="javascript:validate_telephone('telephone-tier', 'error-telephone-tier')">
                                    <div id="error-telephone-tier" class="telephone-error"></div>
                                </div> -->
                                <!-- fiche 170 -->
                                <div id="bloc-rib-tier">
								    <div class="form-group add-infos add-infos-paiement-tier">
                                        <label class="status-rib status-rib-tier">
                                                <input name="statusRibTier" type="radio" id="first-demand-tier" value="first_demand" checked />
                                                <?php echo trans('first_request') ;?>
                                        </label>

                                        <label class="status-rib status-rib-tier">
                                                <input name="statusRibTier" type="radio" id="new-rib-tier" value="new_rib" />
                                                <?php echo trans('new_rib') ;?>
                                        </label>

                                        <label class="status-rib status-rib-tier">
                                                <input name="statusRibTier" type="radio" id="ancient-rib-tier" value="returning_tier" />
                                                <?php echo trans('already_applied_before') ; ?>
                                        </label>

                                        <!-- fiche 145 -->
                                        <br><br>
                                        <label class="status-rib status-rib-patient" id="label-bouton-voir-rib">
                                            <p>
                                                <a id="voir-rib-tier" href="<?php echo site_url($this->config->item('folder_name_rib') .$ribUpload); ?>" 
                                                     class="btn btn-primary" target="_blank"><?php echo trans('view_rib_upload') ; ?>
                                                </a>
                                            </p>
                                        </label>
                                        <div id="div-rib-to-dropbox-tier" style ="display :<?php echo $display;?>">			        
                                            <div  class="form-group add-infos add-infos-paiement-tier">
                                                <label id="label-upload-rib-tier"><?php echo trans('upload_copie_RIB') ;?> 
                                                    <span style="color:red;">*</span> 
                                                </label>
                                                <br>
                                                <!-- fiche 145 -->
                                                <input class="rib-to-dropbox-tier" type="file" name="ribToDropboxTier" id="rib-to-dropbox-tier" style="display:none" 
                                                        onchange="getFileInfo('','selectedfileRibtier','rib-to-dropbox-tier'); " />
                                                <input class="selectedfileRibtier" type="text" id="selectedfileRibtier" 
                                                        onchange="validate_standart('error-selectedfileRibtier','selectedfileRibtier')"/>
                                                <input type="hidden" id="ancien-selectedfileRibtier" style="width:40%"/>
                                                <input type="button" id="getfilestier" value="<?php echo trans('select_file') ; ?>" 
                                                        onclick="getfiles('','rib-to-dropbox-tier');" />
                                                <label id="label-upload-rib"><span style="color:red;"></span> </label>
                                            </div>
                                            <div id="error-selectedfileRibtier" class="selectedfileRibtier-error" style="color:red;"></div>
                                        </div>

                                        <br>
                                        <label><?php echo trans('name_bank') ;?><span style="color:red;">*</span></label>
                                        <div class="input-group col-xs-4">
                                            <input type="hidden" name="name_bankTier" id="name_bank-hidden-value-tier" value="<?php echo $name_bank; ?>">
                                            <input type="text" class="form-control input-paiement-tier" id="name_bankPaiementTier" name="name_bankPaiementTier" value="" required onchange="validate_standart('error-name_bankPaiementTier','name_bankPaiementTier');">
                                            <div id="error-name_bankPaiementTier" class="name_bankPaiementTier-error" style="color:red;"></div>
                                        </div>
                                        <br>
                                        <label><?php echo trans('rib') ;?> - <?php echo trans('number_iban') ;?> <span style="color:red;">*</span></label>
                                        <!--Input insertion RIB modifier by Bruce 02022022-->
                                        <div>
                                            <span class="col-xs-4"></span>
                                            <span class="col-xs-4"><?php echo trans('nombrebic_indiction') ;?></span>                                        
                                        </div><br>
                                        <div class="input-group col-xs-8">
                                            <!-- fiche 145 -->
                                            <!-- <span class="input-group-addon" id="id_pays_rib_tier">< ?php echo  $etudes->symboleRib;?></span> -->
                                             <select id="id_code_pays_tier" class="form-control" name="id_code_pays_tier" required style="max-width: 120px; border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                                <?php foreach($codepays as $value): ?>
                                                    <option value="<?= $value['id']; ?>" 
                                                        <?= $value['id'] == $etudes->id_code_pays ? 'selected' : ''; ?>>
                                                        <?= $value['symbole_RIB']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <!-- fiche 170 -->
                                            <input type="hidden" name="id_code_pays_tier" value="<?= $etudes->id_code_pays ?>">

                                            <input type="hidden" name="ribTier" id="rib-hidden-value-tier" value="">
                                            <!-- <input type="text" class="form-control input-paiement-tier" id="input-rib-paiement-tier" maxlength="< ?php echo $etudes->nombreRib; ?>" placeholder="" value="" -->
                                            <input type="text" class="form-control input-paiement-tier" id="input-rib-paiement-tier" maxlength="<?php echo $etudes->nombre_RIB; ?>" placeholder="" value=""
								    		        onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 47 && event.charCode < 58)" 
								    		        onchange="javascript:validate_rib_tier('input-rib-paiement-tier','error-rib-tier','rib-hidden-value-tier')">
                                            <span class="input-group-addon">BIC</span>
                                                <input type="hidden" name="bicTier" id="bic-hidden-value-tier" value="<?php echo $bic; ?>">
                                                <!-- <input type="text" class="form-control input-paiement-tier" id="bicPaiementTier" maxlength="< ?php echo $etudes->nombreBic; ?>" name="bicPaiementTier" placeholder="" value="" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validationBic()" required> -->
                                                <input type="text" class="form-control input-paiement-tier" id="bicPaiementTier" maxlength="<?php echo $etudes->nombre_BIC; ?>" name="bicPaiementTier" placeholder="" value="" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validationBicTier()" required>
                                                
                                        </div>
                                        <div>
                                            <span id="error-rib-tier" class="rib-error col-xs-4"></span>
                                            <span id="error-bic-tier" class="bic-error col-xs-4"></span>                                        
                                        </div><br>
                                        <!-- fiche 145 -->
                                        <!-- <label class="status-rib status-rib-patient" id="label-bouton-voir-rib">
                                        <p><a id="voir-rib-tier" href="< ?php echo site_url($this->config->item('folder_name_rib') .$ribUpload); ?>"  class="btn btn-primary" target="_blank">< ?php echo trans('view_rib_upload') ; ?></a></p> -->
													
                                                <!-- < ?php 
                                                
                                                if (!empty($ribUpload)){
                                                    $filename = site_url($this->config->item('folder_name_rib') . $ribUpload);
												     $file = explode(".", $filename);
												      $file_extension = end($file);
												
												        if($file_extension=="pdf" || $file_extension=="PDF"){
													?>
														
												        		<p><a href="< ?php echo site_url($this->config->item('folder_name_rib') .$ribUpload); ?>"  class="btn btn-primary" target="_blank">< ?php echo trans('view_rib_upload'); ?></a></p>
													< ?php
												        }else{
													?>
														
													    	<a href="< ?php echo site_url($this->config->item('folder_name_rib') .$ribUpload); ?>" target="_blank" class="btn btn-primary">< ?php echo trans('view_rib_upload'); ?></a>
                                                    < ?php
												        }
                                                }
                                        ?> -->
                                        <!-- </label> -->
                                    </div>
                                    <!-- fiche 170 -->
                                </div>
                                <!--div class="form-group add-infos add-infos-paiement-tier">
                                        <label id="label-upload-rib-tier">< ?php echo trans('upload_copie_RIB');?> <span style="color:red;">*</span> </label>
                                        <input type="file" name="ribToDropboxTier" id="rib-to-dropbox-tier" />
                                        
                                                <br>
                                        <input type="file" name="ribToDropboxTier" id="rib-to-dropbox-tier" style="display:none" onchange="getFileInfo('','selectedfileRibtier','rib-to-dropbox-tier'); " />
										<input type="text" id="selectedfileRibtier" />
										<input type="button" value="< ?php echo trans('select_file'); ?>" onclick="getfiles('','rib-to-dropbox-tier');" />
										<label id="label-upload-rib"><span style="color:red;"></span> </label>
                                        
                                </div-->
                                <!-- fiche 145 -->
								<!-- <div id="div-rib-to-dropbox-tier" style ="display :< ?php echo $display;?>">			        
                                    <div  class="form-group add-infos add-infos-paiement-tier">
                                        <label id="label-upload-rib-tier">< ?php echo trans('upload_copie_RIB') ;?> <span style="color:red;">*</span> </label>
                                        input type="file" name="ribToDropboxPatient" id="rib-to-dropbox-tier"/
                                        <br>
                                   	 	
                                        <input type="file" name="ribToDropboxTier" id="rib-to-dropbox-tier" style="display:none" onchange="getFileInfo('','selectedfileRibtier','rib-to-dropbox-tier'); " />
										<input type="text" id="selectedfileRibtier" onchange="validate_standart('error-selectedfileRibtier','selectedfileRibtier')"/>
                                        <input type="hidden" id="ancien-selectedfileRibtier" style="width:40%"/>
										<input type="button" id="getfilestier" value="< ?php echo trans('select_file') ; ?>" onclick="getfiles('','rib-to-dropbox-tier');" />
										<label id="label-upload-rib"><span style="color:red;"></span> </label>
										
                                
                                    </div>
                                    <div id="error-selectedfileRibtier" class="selectedfileRibtier-error" style="color:red;"></div>
                                </div> -->
                                <!--  </div> --> 
                                <div class="form-group add-infos add-infos-paiement-tier">
                                    <label><?php  echo trans('phone') ;?> <span style="color:red;">*</span></label>
                                    <input type="text" class="form-control input-paiement-tiers telephone" id="telephone-tier" name="telephoneTier" value="" placeholder=""  maxlength="<?php echo $etudes->nombre_Tel ?>" value="" onchange="javascript:validate_telephone_tier('telephone-tier', 'error-telephone-tier')">
                                    <div id="error-telephone-tier" class="telephone-error"></div>
                                </div>
                        </fieldset>
                        
                        <div class="form-group">
                            <input type="checkbox" id="condition_generale" required onchange="javascript:validate_condition_generale('error-condition', 'condition_generale')"/> <?php echo trans('confidentiality_part1') ;?> <a href="https://remboursement-test.pharmaspecific.com/privacy"><?php echo trans('confidentiality_part2') ?></a> <span style="color:red;">*</span>
                            <div id="error-condition" class="condition-error" style="color:red;"></div> 
                        </div>
                        
                        <div class="form-group">
                            (<span style="color:red;">*</span>) : <?php echo trans('required_field') ;?>
                        </div>
                        
                        <div class="form-group">
                        <a href="<?php echo site_url('dashboard') ?>" class="btn btn-primary"><?php echo trans('cancel') ;?></a>
                        <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary"  value="<?php echo trans('send') ;?>"/> 
                        <input type="hidden" id="retour" name="retour" class="btn btn-primary"  value="false"  /> 
						
                         <div id="dialog" style="display: none;" align="center"  >
                         	
                    
                    		<img src="<?php echo site_url('assets/images/attention.png'); ?> " >
    						<p style="font-weight: bold !important; font-size:25;"><?php echo trans('swal_msg_proof_title') ?></p>
    						<p style="font-size:20;"><?php echo trans('swal_msg_proof_content') ;?></p>
						</div>
					</div>
                    </form>

            </div>
            <div id="dialogeinsertFile" style="display: none;" align="center"  >
				<p><?php echo trans("patienter")  ?></p>
			</div>
            <!-- /.login-box-body -->
        </div>
    </div>
    <input type="hidden" id="dialoguepj" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
 
    <div class="modal fade" id="exampleModal" tabindex="1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-body">
        Veuillez patientez...
      </div>
      <div class="modal-footer">
        <input type="hidden" id="idclosedialogpj" class="btn btn-secondary" data-dismiss="modal" value="close"/>
      </div>
    </div>
  </div>
</div>
    <!-- fiche 145 -->
    <div id="loading-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:9999; color:white; font-size:24px; text-align:center; padding-top:20%;">
        <?php echo trans('traitement_encours')  ?>
    </div>

    <div class="footer">
    <footer>

    <p class="condition">
       <a class="lien" href="https://remboursement.pharmaspecific.com/privacy"><?php  echo trans('privacy_policy') ;?></a> - 
       <a class="lien" href="https://remboursement.pharmaspecific.com/legal"><?php  echo trans('legal_notice') ;?></a>
    </p>

   </footer>
   </div>
    <!-- jQuery 3 -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
    <!-- iCheck -->
    <script src="<?php echo site_url('assets/admin-lte/plugins/iCheck/icheck.min.js'); ?>"></script>
    <!-- bootstrap datepicker -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
    <!-- Google Map library -->
	<!--script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDq-69rw96aKWAprlPNDjKpdJ-tYEZne4s&libraries=places,geometry"></script-->
    
      <!-- Dialog library -->
      <!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRA&libraries=places,geometry&sensor=true" async defer></script>-->
	  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA0FJPds3OJH-NMbH2MYuM5I6Tzt88bjz0&libraries=places,geometry&sensor=true" async defer></script>
    
	  <!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRA&libraries=places,geometry&sensor=true" async defer></script>-->
	<!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRAS&libraries=places&sensor=true" async defer></script>-->
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
	<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
	<link href="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/themes/blitzer/jquery-ui.css"
    rel="stylesheet" type="text/css" />
   
     <!-- bootstrap datepicker -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
     
    <script> 
    
   function waiting(form){
	   document.getElementById("formSubmit").value = "En attente de votre confirmation...";
	    setTimeout(function() {
	        form.submit();
	    }, 2000);  // 3 seconds 
	   }

 
function recalculer(i){
    var select_value = document.getElementById('selectNature-' + i);
    var nature = select_value.options[select_value.selectedIndex].value;
 
    spMontantTotal();
    gestionJustificatif(i);
 
}
   
function DesactiverCout(i ,active, action){
       var select_value = document.getElementById('selectNature-' + i);
 
        var nature = select_value.options[select_value.selectedIndex].value;
        //console.log(nature);
        if(nature =="19" || nature == "18")
		{
            if (action=='blur') {
                    setTimeout(function() {
                        $( "#cout-"+i).prop( "disabled", active );
                }, 1000);
                }else{
                    $( "#cout-"+i).prop( "disabled", active );
                }
                           
		}
}
   
  function validates() {
	  
	  retour = false;
	  $("#dialog").dialog({
		  autoOpen: false,
		  closeOnEscape: false,
	        modal: true,
	        title: "<?php echo trans('confirm_new_request') ;?>",
	        width: 550,
	        height: 450,
                position: {
                    my: 'top',
                    at: 'top'
                },
                buttons: [{
	            id: "Cancel",
	            text: "<?php echo trans('swal_msg_proof_no') ;?>",
	          
	            
	            click: function () {
	            	$(this).dialog("close");
	            	
	            	 
	              }
	          
	        },
	        {
	            id: "ok",
	            text: "<?php echo trans('swal_msg_proof_accept') ;?>",
	          	click: function () {
	          		$(this).dialog("close");
	          		
	          		
	          	}
	        }
	        ]
	    });
		
	   }
 
        $(document).ready(function() {
            
            /**
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' // optional
            });**/
            
			
			
			
            
            //Options de paiement On load
            showPaymentAddInfos();
            /* fiche 170 */
            toggleRibPatientBlock();
            
            
            //Options de paiement On form change
            $('.paiement-destination').change(function() {
                showPaymentAddInfos();
                /* fiche 170 */
                toggleRibPatientBlock();
            });
            
            
            
            //Datepicker limit from future On load
            $('.datepicker').datepicker({
                format: 'dd/mm/yyyy',
                endDate: '+0d',
                autoclose: true,
                assumeNearbyYear: true
            });
           
            
            //Calcul du montant total automatique On load
            $('.demande-cout').on('change', function() {
               // alert("cout change");
                spMontantTotal();
            });

            function validate_proof_files(input_id, label_id, input_submit, label_text, taille) {
                //alert(input_id);
                    //Get photo infos
                    var data_image = $(input_id).prop('files');
                   console.log(data_image);
                   if (data_image) {
                    if (data_image.length!=0) {
                        var size = data_image[0]["size"];
                        var type = data_image[0]["type"];
                        var txt_taille = taille/1000000;
                            console.log(type);
                        //The file needs to be an image or a pdf and the size needs to be less than 8MB
                    // alert(type);
                        if(type != "image/jpg" && type != "image/jpeg" && type != "image/png" && type != "image/gif" && type != "application/pdf" || size > taille)
                        {console.log(input_id);
                                $(label_id).addClass("justificatif-error");
                                $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "<?php echo trans('proofs_msg') ?>"+txt_taille+"MB");
                                $(input_submit).attr("disabled", "disabled");
                                if (input_id=='#rib-to-dropbox-patient') {                                    
                                    $('#selectedfileRib').val('');
                                }
                                var inputF = input_id;
                                const inputFG = inputF.replace(/[0-9]/g, '');
                                var numFile = inputF.replace('#justificatif-', '');
                                if (inputFG=='#justificatif-') {                                
                                    $('#selectedfile-'+numFile).val('');
                                }
				 if (inputFG=='#justificatifTotal') {                                

                                    $('#selectedfiletotal').val('');

                                }
                                return false;
                        }
                        else
                        {
                                $(label_id).removeClass("justificatif-error");
                                $(label_id).html(label_text);
                                $(input_submit).removeAttr("disabled");
                                console.log(input_id);

                                //strippedString = originalString.replace(/(<([^>]+)>)/gi, "");
                                var nomP = $("#nomP").val();
                                var prenomP = $("#prenomP").val();
                                var nomPatient = $("#nomPatient").val();
                                var prenomPatient = $("#prenomPatient").val();
                                
                                var file_data = $(input_id).prop('files')[0];
                                    var form_data = new FormData();
                                    form_data.append('file', file_data);
                                    form_data.append('nomP', nomP);
                                    form_data.append('prenomP', prenomP);
                                    form_data.append('nomPatient', nomPatient);
                                    form_data.append('prenomPatient', prenomPatient);
                                    console.log(file_data);
                                if (input_id=='#rib-to-dropbox-patient') {
                                    if ($('#selectedfileRib').val()!='' && $('#ancien-selectedfileRib').val()!=$('#selectedfileRib').val()) {
                                        document.getElementById("dialoguepj").click(); 
                                        $.ajax({
                                            type: "POST",
                                            enctype: 'multipart/form-data',
                                            url:"<?php echo site_url('home/insertFile');?>",
                                            data: form_data,
                                            processData: false,
                                            contentType: false,
                                            cache: false,

                                            success: function (resultribp) {//console.log(result);
                                                var datresultribp = JSON.parse(resultribp);
                                                if (datresultribp.result==false) {
                                                    $(label_id).addClass("justificatif-error");
                                                    $(label_id).html("<i class='fa fa-warning'></i> " + label_text + " -<?php echo trans('impossible_telecharger') ;?> ");
                                                    $(input_submit).attr("disabled", "disabled");
                                                    //if (input_id=='#rib-to-dropbox-patient') {                                    
                                                        $('#selectedfileRib').val('');
                                                    //}
                                                    
                                                    document.getElementById("idclosedialogpj").click();
                                                    return false;
                                                }else{
                                                    if ($("#nouveau-ribUpload").val()!="") {
                                                        $.ajax({
                                                                    type: "POST",
                                                                    url:"<?php echo site_url('home/deleteFilejustificatif');?>",
                                                                    data: {'name':$("#nouveau-ribUpload").val(),'type':'justificatifrib'},

                                                                    success: function (resresultribp) {                                                                        
                                                                        $("#nouveau-ribUpload").val(datresultribp.nomFile);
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
                                                                        document.getElementById("idclosedialogpj").click();
                                                                    }
                                                        });
                                                        
                                                    }else{
                                                        $("#nouveau-ribUpload").val(datresultribp.nomFile);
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
                                                                        document.getElementById("idclosedialogpj").click();
                                                    }
                                                     
                                                    return true;
                                                }

                                            }
                                        });
                                    }     
                                    
                                }else{
                                    
                                    var inputFile = input_id;
                                    const inputFileG = inputFile.replace(/[0-9]/g, '');
                                    if (inputFileG =='#rib-to-dropbox-tier') {
                                        if ($('#selectedfileRibtier').val()!='' && $('#ancien-selectedfileRibtier').val()!=$('#selectedfileRibtier').val()) {
                                            document.getElementById("dialoguepj").click();
                                            $.ajax({
                                                type: "POST",
                                                enctype: 'multipart/form-data',
                                                url:"<?php echo site_url('home/insertFile');?>",
                                                data: form_data,
                                                processData: false,
                                                contentType: false,
                                                cache: false,

                                                success: function (resultribt) {//console.log(result);
                                                    var datresultribt = JSON.parse(resultribt);
                                                    if (datresultribt.result==false) {
                                                        $(label_id).addClass("justificatif-error");
                                                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "-<?php echo trans('impossible_telecharger') ;?>");
                                                        $(input_submit).attr("disabled", "disabled");
                                                        //if (input_id=='#rib-to-dropbox-patient') {                                    
                                                            $('#selectedfileRibtier').val('');
                                                        //}
                                                        
                                                        document.getElementById("idclosedialogpj").click();
                                                        return false;
                                                    }else{
                                                        if ($("#nouveau-ribUpload").val()!="") {
                                                            $.ajax({
                                                                        type: "POST",
                                                                        url:"<?php echo site_url('home/deleteFilejustificatif');?>",
                                                                        data: {'name':$("#nouveau-ribUpload").val(),'type':'justificatifrib'},

                                                                        success: function (resresultribt) {                                                                        
                                                                            $("#nouveau-ribUpload").val(datresultribt.nomFile);
                                                                            var fileInput = document.getElementById ('rib-to-dropbox-tier');
                                                                    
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
                                                                        $('#ancien-selectedfileRibtier').val(message);                                                                        
                                                                        document.getElementById("idclosedialogpj").click();
                                                                        }
                                                            });
                                                            
                                                        }else{
                                                            $("#nouveau-ribUpload").val(datresultribt.nomFile);
                                                            var fileInput = document.getElementById ('rib-to-dropbox-tier');
                                                                    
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
                                                                        $('#ancien-selectedfileRibtier').val(message);
                                                                        document.getElementById("idclosedialogpj").click();
                                                        }
                                                        
                                                        return true;
                                                    }

                                                }
                                            });
                                        }
                                            
                                    }else if (inputFileG =='#justificatif-') {
                                        var numberFile = inputFile.replace('#justificatif-', '');
                                        if ($('#selectedfile-'+numberFile).val()!='' && $('#ancien-selectedfile-'+numberFile).val()!=$('#selectedfile-'+numberFile).val()) {
                                            
                                           document.getElementById("dialoguepj").click();
                                                $.ajax({
                                                type: "POST",
                                                enctype: 'multipart/form-data',
                                                url:"<?php echo site_url('home/insertFilejustificatif');?>",
                                                data: form_data,
                                                processData: false,
                                                contentType: false,
                                                cache: false,

                                                success: function (resultjust) {//console.log(result);
                                                    var datresultjust = JSON.parse(resultjust);
                                                    if (datresultjust.result==false) {
                                                        $(label_id).addClass("justificatif-error");
                                                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + " -<?php echo trans('impossible_telecharger') ;?>");
                                                        $(input_submit).attr("disabled", "disabled");
                                                                                            
                                                        $('#selectedfile-'+numberFile).val('');
                                                        
                                                        document.getElementById("idclosedialogpj").click();
                                                        return false;
                                                    }else{
                                                        
                                                        var id_sans=inputFile.replace("#", "");
                                                        var id_pj = 'nouveau_'+id_sans;
                                                        if ($('#'+id_pj).val()!="") {
                                                            $.ajax({
                                                                type: "POST",
                                                                url:"<?php echo site_url('home/deleteFilejustificatif');?>",
                                                                data: {'name':$('#'+id_pj).val(),'type':'justificatif'},

                                                                success: function (resjust) {
                                                                    $('#'+id_pj).val(datresultjust.nomFile); 
                                                                    var fileInput = document.getElementById ('justificatif-'+numberFile);
                                                                    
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
                                                                    $('#ancien-selectedfile-'+numberFile).val(message);
                                                                        document.getElementById("idclosedialogpj").click();
                                                                }

                                                            });
                                                        }else{
                                                            $('#'+id_pj).val(datresultjust.nomFile); 
                                                            var fileInput = document.getElementById ('justificatif-'+numberFile);
                                                            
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
                                                            $('#ancien-selectedfile-'+numberFile).val(message);
                                                            document.getElementById("idclosedialogpj").click();

                                                        }
                                                        
                                                        /*var idnouveauselected=document.getElementById(id_pj);
                                                        if (idnouveauselected) {
                                                            $('#'+id_pj).val(dat.nomFile); 
                                                        }else{
                                                            $('#les_pj').prepend("<input type='hidden' id='"+id_pj+"' name='"+id_pj+"' value='"+dat.nomFile+"'/>");
                                                        }*/
                                                        

                                                        return true;
                                                    }

                                                }
                                            });
                                        }
                                        
                                    }else if(inputFileG =='#carte-grise-'){
                                        var numberFile = inputFile.replace('#carte-grise-', '');
                                        if ($('#selectedfilegrise-'+numberFile).val()!='' && $('#ancien-selectedfile-grise-'+numberFile).val()!=$('#selectedfilegrise-'+numberFile).val()) {
                                            
                                            document.getElementById("dialoguepj").click();
                                            $.ajax({
                                                type: "POST",
                                                enctype: 'multipart/form-data',
                                                url:"<?php echo site_url('home/insertFilejustificatif');?>",
                                                data: form_data,
                                                processData: false,
                                                contentType: false,
                                                cache: false,

                                                success: function (resultc) {//console.log(result);
                                                    var datresultc = JSON.parse(resultc);
                                                    if (datresultc.result==false) {
                                                        $(label_id).addClass("justificatif-error");
                                                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + " -<?php echo trans('impossible_telecharger') ;?>");
                                                        $(input_submit).attr("disabled", "disabled");
                                                                                            
                                                        $('#selectedfilegrise-'+numberFile).val('');
                                                        document.getElementById("idclosedialogpj").click();
                                                        
                                                        return false;
                                                    }else{                                                        
                                                        var id_sans=inputFile.replace("#", "");                                                        
                                                        var id_pj = 'nouveau_justificatif_grise-'+numberFile;
                                                        if ($('#'+id_pj).val()!="") {
                                                            $.ajax({
                                                                type: "POST",
                                                                url:"<?php echo site_url('home/deleteFilejustificatif');?>",
                                                                data: {'name':$('#'+id_pj).val(),'type':'justificatif'},

                                                                success: function (resc) {
                                                                    $('#'+id_pj).val(datresultc.nomFile); 
                                                                    var fileInput = document.getElementById ('carte-grise-'+numberFile);
                                                                    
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
                                                                    $('#ancien-selectedfile-grise-'+numberFile).val(message);
                                                                        document.getElementById("idclosedialogpj").click();
                                                                }
                                                            });
                                                        }else{
                                                            //$('#les_pj').prepend("<input type='hidden' id='"+id_pj+"' name='"+id_pj+"' value='"+dat.nomFile+"'/>");
                                                            $('#'+id_pj).val(datresultc.nomFile); 
                                                            var fileInput = document.getElementById ('carte-grise-'+numberFile);
                                                            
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
                                                            $('#ancien-selectedfile-grise-'+numberFile).val(message);
                                                            document.getElementById("idclosedialogpj").click();

                                                        }
                                                        
                                                        return true;
                                                    }

                                                }
                                            });
                                        }
                                        
                                    }else{
                                        var numberFile = inputFile.replace('#justificatifTotal', '');
                                        if ($('#selectedfiletotal').val()!='' && $('#ancien-selectedfiletotal').val()!=$('#selectedfiletotal').val()) {
                                            
                                            document.getElementById("dialoguepj").click();
                                                $.ajax({
                                                type: "POST",
                                                enctype: 'multipart/form-data',
                                                url:"<?php echo site_url('home/insertFilejustificatifTotal');?>",
                                                data: form_data,
                                                processData: false,
                                                contentType: false,
                                                cache: false,

                                                success: function (result) {//console.log(result);
                                                    dat = JSON.parse(result);
                                                    if (dat.result==false) {
                                                        $(label_id).addClass("justificatif-error");
                                                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "-<?php echo trans('impossible_telecharger') ;?> ");
                                                        $(input_submit).attr("disabled", "disabled");
                                                                                            
                                                        $('#selectedfiletotal'+numberFile).val('');
                                                        document.getElementById("idclosedialogpj").click();
                                                        
                                                        return false;
                                                    }else{
                                                        
                                                        var id_sans=inputFile.replace("#", "");
                                                        var id_pj = 'nouveau_'+id_sans;
                                                        if ($('#'+id_pj).val()!="") {
                                                            $.ajax({
                                                                type: "POST",
                                                                url:"<?php echo site_url('home/deleteFilejustificatif');?>",
                                                                data: {'name':$('#'+id_pj).val(),'type':'justificatif'},

                                                                success: function (result) {
                                                                    $('#'+id_pj).val(dat.nomFile); 
                                                                    var fileInput = document.getElementById ('justificatifTotal');
                                                                    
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
                                                                    $('#ancien-selectedfiletotal').val(message);
                                                                    document.getElementById("idclosedialogpj").click();
                                                                }

                                                            });
                                                        }else{
                                                            $('#'+id_pj).val(dat.nomFile); 
                                                            var fileInput = document.getElementById ('justificatifTotal');
                                                            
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
                                                            $('#ancien-selectedfiletotal').val(message);
                                                            document.getElementById("idclosedialogpj").click();

                                                        }
                                                        
                                                        /*var idnouveauselected=document.getElementById(id_pj);
                                                        if (idnouveauselected) {
                                                            $('#'+id_pj).val(dat.nomFile); 
                                                        }else{
                                                            $('#les_pj').prepend("<input type='hidden' id='"+id_pj+"' name='"+id_pj+"' value='"+dat.nomFile+"'/>");
                                                        }*/
                                                        

                                                        return true;
                                                    }

                                                }
                                            });
                                        }
                                    }
                                }
                                

                                //return true;
                        }  
                    }
                       
                   }
            }
			
			
            
            //jQuery form validation for the justificative files
            //Modifier by Bruce 11022022
            $('#frmDemande').on('change', function() {
            	 if ($('#ancient-rib-patient').prop('checked')) {
                	$("#rib-to-dropbox-patient").removeAttr("required");
            	 }
            	 if ($('#first-demand-patient').prop('checked')) {
            		 $("#rib-to-dropbox-patient").removeAttr("required");
            	 }
            	 if ($('#new-demand-patient').prop('checked')) {
            		 $("#rib-to-dropbox-patient").attr("required", "required");
            	 }	
	
            	  
            	 if ($("#justificatifTotal").val() != ""){
            		
             		validate_proof_files("#justificatifTotal", "#label-upload-justificatifTotal", '#formSubmit',$("#selectedfiletotal").val(),8000000);
           		} 
            		
            	
            	var j = $("#line_inchange").val();
            	//alert(j);
            	if ($("#justificatif-" + j).val()) {
                    if ($("#justificatif-" + j).val()!= "" ){
                            
                        validate_proof_files("#justificatif-" + j, "#label-upload-justificatif-"+j, '#formSubmit',$("#selectedfile-" + j).val(),2000000);
                    }
                    
                }
                //console.log($("#carte-grise-" + j).val());
                if ($("#carte-grise-" + j).val()) {	
                    if ($("#carte-grise-" + j).val()!= ""){
                        
                        validate_proof_files("#carte-grise-" + j, "#label-upload-carte_grise-"+j, '#formSubmit', $("#selectedfilegrise-" + j).val(),2000000);
                    } 
                }
              	if ($("#rib-to-dropbox-patient").val()) {
                    if ($("#rib-to-dropbox-patient").val()!= "") {
                        validate_proof_files("#rib-to-dropbox-patient", "#label-upload-rib-patient", "#formSubmit", "Uploadez une copie de votre RIB",2000000);                
                    }                      
                }
                if ($("#rib-to-dropbox-tier").val()) {
                    if ($("#rib-to-dropbox-tier").val()!= "") {
                        validate_proof_files("#rib-to-dropbox-tier", "#label-upload-rib-tier", "#formSubmit", "Uploadez une copie de votre RIB",2000000);                
                    }                    
                }
                if ($("#telephone-patient").val()!= "") {
                    /* fiche 145 */
                    //validate_telephone('telephone-patient', 'error-telephone-patient');    
                    validate_telephone_patient('telephone-patient', 'error-telephone-patient');                 
                }
                if ($("#telephone-tier").val()!= "") {
                    /* fiche 145 */
                    //validate_telephone('telephone-tier', 'error-telephone-tier');                    
                    validate_telephone_tier('telephone-tier', 'error-telephone-tier');                 
                }
                if ($("#bicPaiementPatient").val()!= "") {
                    validationBic();                    
                }
                if ($("#bicPaiementTier").val()!= "") {
                    /* fiche 145 */
                    //validationBic();  
                    validationBicTier();                  
                }

                /* fiche 145 */
                if ($("#input-rib-paiement-patient").val()!= "") {
                    validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');                    
                }
                if ($("#input-rib-paiement-tier").val()!= "") {
                    validate_rib_tier('input-rib-paiement-tier','error-rib-tier','rib-hidden-value-tier');                   
                }
                
            });

			//Modifier by Bruce 15122021
           // $("#rib-to-dropbox-patient").removeAttr("required");
            //Detect change on status-rib patient radios and hide or show RIB file to dropbox and placeholder on the RIB input text
            //Modifier by Bruce 02022022
            $('.status-paiement input').on('change', function() {
                $("#idTier").removeAttr("required");
                    if ($('#paiement-patient').prop('checked')) {
                        $('#new-rib-patient').prop( "checked", true );
                       // $('#first-demand-tier').prop( "checked", true );
                        //$('#ancient-rib-patient').prop( "checked", true );
                        $("#voir-rib").css("display","none");
                        var typeUser="<?php echo $infoUser['type_user']; ?>";
                        var idUser="<?php echo $infoUser['id']; ?>";
                        var pays ="<?php echo $etudes->pays; ?>";
                        var id_patient = "<?php echo $patientsindex2['id_patient']; ?>";
                        var liste='<?php echo json_encode($listeSymbole); ?>';                        
                        liste=JSON.parse(liste);
                        
                        // console.log(liste);
                        //console.log(dataPatient);
                        /* fiche 145 */
                        /* var max_lengthRib = "< ?php echo $etudes->nombreRib; ?>";
                        var max_lengthBic = "< ?php echo $etudes->nombreBic; ?>"; */
                        var paysConditions = <?php echo json_encode($paysConditions); ?>;
                        var selectedId = document.getElementById('id_code_pays').value;
                        var conditions = paysConditions[selectedId];
                        
                        var max_lengthRib = (conditions && conditions.nombre_RIB)  ? conditions.nombre_RIB : "<?php echo $etudes->nombre_RIB; ?>";
                        var max_lengthBic = (conditions && conditions.nombre_BIC)  ? conditions.nombre_BIC : "<?php echo $etudes->nombre_BIC; ?>";

                        console.log(typeUser,idUser,pays,id_patient,max_lengthRib,max_lengthBic,liste);
                       /* if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
                            max_lengthRib = 20;
                            max_lengthBic = 11;
                        }  */                       
                       // $("#bicPaiementPatient").attr("maxlength", max_lengthBic);
                        if (typeUser=="P" || typeUser=="T") {
                            $.ajax({
                                type:'POST',
                                url:"<?php echo site_url('home/getUserInscription');?>",
                                data:{'id_user':idUser},
                                success:function(datas){console.log('datainscription');
                                    var dataUser =JSON.parse(datas);
                                    var riblast="";
                                    var ribfirst="";
                                    var ribUploadLast="";
                                    var ribUploadFirst="";
                                    var email="";
                                    var tel="" ;
                                    var adresse="";
                                    var pays="";
                                    var ville="";
                                    var codepostal="";
                                    var rue="";
                                    var bicPaiementLast="";
                                    var bicPaiementFirst="";
                                    var name_bankPaiementLast="";
                                    var name_bankPaiementFirst="";
                                    /* fiche 145 */
                                    var idcodepaysLast="";
                                    var idcodepaysFirst="";

                                    if (dataUser) {
                                        riblast=dataUser.ribPaiementLast;
                                        ribfirst=dataUser.ribPaiementFirst;
                                        ribUploadLast=dataUser.ribUploadLast;
                                        ribUploadFirst=dataUser.ribUploadFirst;
                                        email=dataUser.email;
                                        tel=dataUser.tel ;
                                        adresse=dataUser.adresse;
                                        pays=dataUser.paysuser;
                                        ville=dataUser.ville;
                                        codepostal=dataUser.codepostal;
                                        rue=dataUser.rue;
                                        bicPaiementLast=dataUser.bicPaiementLast;
                                        bicPaiementFirst=dataUser.bicPaiementFirst;
                                        name_bankPaiementLast=dataUser.name_bankPaiementLast;
                                        name_bankPaiementFirst=dataUser.name_bankPaiementFirst;
                                        /* fiche 145 */
                                        idcodepaysLast=dataUser.idcodepaysLast;
                                        idcodepaysFirst=dataUser.idcodepaysFirst;
                                    }
                                    $('#email-patient').val(email);
                                    $('#telephone-patient').val(tel );
                                    $('#adresse-patient').val(adresse);
                                    $('#paysPaiementPatient').val(pays);
                                    $('#villePaiementPatient').val(ville);
                                    $('#codepostalPaiementPatient').val(codepostal);
                                    $('#ruePaiementPatient').val(rue);
                                    $('#ribUploadFirstPatientHidden').val(ribUploadFirst);
                                    $('#ribUploadLastPatientHidden').val(ribUploadLast);
                                    $('#ribPaiementFirstPatientHidden').val(ribfirst);
                                    $('#ribPaiementLastPatientHidden ').val(riblast);
                                    $('#bicPaiementFirstPatientHidden').val(bicPaiementFirst);
                                    $('#bicPaiementLastPatientHidden').val(bicPaiementLast);
                                    $('#name_bankPaiementFirstPatientHidden').val(name_bankPaiementFirst);
                                    $('#name_bankPaiementLastPatientHidden').val(name_bankPaiementLast);
                                    /* fiche 145 */
                                    $('#idcodepaysFirstPatientHidden').val(idcodepaysFirst);
                                    $('#idcodepaysLastPatientHidden').val(idcodepaysLast);

                                    if ($('#ancient-rib-patient').prop('checked')) {
                                        /*var riblast4="";
                                        if (riblast) {                                            
                                            riblast4=riblast.substr(riblast.length - 4);
                                        }*/
                                        var symboleRegex="";
                                        var ribsanssymbole="";
                                        console.log(riblast);
                                        if (riblast) { 
                                            
                                            liste.forEach(function(item){
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                           var reg = new RegExp(symboleRegex, "g");
                                            ribsanssymbole = riblast.replace(reg, '');
                                        }
                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                        /* fiche 145 */
                                        //$("#input-rib-paiement-patient").val(ribsanssymbole.substr(0,max_lengthRib));  
                                        $("#input-rib-paiement-patient").val(riblast);                                                           
                                        $("#rib-to-dropbox-patient").removeAttr("required");
                                        $("#label-upload-rib-patient").hide();
                                        $("#selectedfileRib").hide();
                                        $("#selectedfileRib").removeAttr("required");
                                        $("#div-rib-to-dropbox-patient").hide();
                                        $("#rib-to-dropbox-patient").val("");
                                        $("#bicPaiementPatient").val(bicPaiementLast);
                                        $("#input-rib-paiement-patient").change();
                                        $('#ribUpload').val(ribUploadLast);
                                        $("#name_bankPaiementPatient").val(name_bankPaiementLast);
                                        /* fiche 145 */
                                        $("#id_code_pays").val(idcodepaysLast);
                                        if (ribUploadLast!="") {                                           
                                            $.ajax({
                                                url:"<?php echo site_url('home/checkFileRib');?>",
                                                type:'POST',
                                                data:{'nomFile':ribUploadLast},
                                                success: function(datas)
                                                {   
                                                    var result =JSON.parse(datas);
                                                    if (result.result==false) {
                                                        $('#new-rib-patient').prop( "checked", true );
                                                        $("#input-rib-paiement-patient").val("");
                                                        $("#bicPaiementPatient").val("");
                                                        $("#voir-rib").css("display","none");
                                                        $("#input-rib-paiement-patient").attr("placeholder", "");
                                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                        $("#div-rib-to-dropbox-patient").show();
                                                        $("#selectedfileRib").attr("required", "required");
                                                        $("#input-rib-paiement-patient").val("");
                                                        $("#bicPaiementPatient").val("");
                                                        $("#label-upload-rib-patient").show();
                                                        $("#selectedfileRib").show();
                                                        $("#error-rib-patient").html("");
                                                        $("#name_bankPaiementPatient").val("");
                                                        alert("<?php echo trans('ribnotfoundlast') ;?>");                                                        
                                                    }else{
                                                        $("#voir-rib").css("display","block");
                                                        $("#voir-rib").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadLast);
                                                        
                                                    }
                                                }
                                            });
                                        }else{
                                            $('#new-rib-patient').prop( "checked", true );
                                            $("#input-rib-paiement-patient").val("");
                                            $("#bicPaiementPatient").val("");
                                            $("#voir-rib").css("display","none");
                                            $("#input-rib-paiement-patient").attr("placeholder", "");
                                            $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                            $("#div-rib-to-dropbox-patient").show();
                                            $("#selectedfileRib").attr("required", "required");
                                            $("#input-rib-paiement-patient").val("");
                                            $("#bicPaiementPatient").val("");
                                            $("#name_bankPaiementPatient").val("");
                                            $("#label-upload-rib-patient").show();
                                            $("#selectedfileRib").show();
                                            $("#error-rib-patient").html("");                                            
                                            alert("<?php echo trans('ribnotfoundlast') ;?>");
                                        }
                                    }else{
                                        $("#input-rib-paiement-patient").attr("placeholder", "");
                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                        if ($('#first-demand-patient').prop('checked')) {
                                            $('#ribUpload').val(ribUploadFirst);
                                            $("#div-rib-to-dropbox-patient").hide();
                                            $("#selectedfileRib").removeAttr("required");
                                            $("#rib-to-dropbox-patient").removeAttr("required");                                            
                                            //const ribsanssymbole = ribfirst.replace(/^FR|^ES|^DE|^PLN|^HU|^USD/g, '');
                                            var symboleRegex="";
                                            liste.forEach(function(item){console.log(item);
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                           var reg = new RegExp(symboleRegex, "g");
                                            const ribsanssymbole = ribfirst.replace(reg, '');
                                            /* fiche 145 */
                                            //$("#input-rib-paiement-patient").val(ribsanssymbole.substr(0,max_lengthRib));
                                            $("#input-rib-paiement-patient").val(ribfirst);
                                            $("#bicPaiementPatient").val(bicPaiementFirst);
                                            $("#name_bankPaiementPatient").val(name_bankPaiementFirst);
                                            /* fiche 145 */
                                            $("#id_code_pays").val(idcodepaysFirst);

                                            $("#input-rib-paiement-patient").change();
                                            if (ribUploadFirst!="") {                                           
                                                $.ajax({
                                                    url:"<?php echo site_url('home/checkFileRib');?>",
                                                    type:'POST',
                                                    data:{'nomFile':ribUploadFirst},
                                                    success: function(datas)
                                                    {   
                                                        var result =JSON.parse(datas);
                                                        if (result.result==false) {
                                                            $('#new-rib-patient').prop( "checked", true );
                                                            $("#input-rib-paiement-patient").val("");
                                                            $("#bicPaiementPatient").val("");
                                                            $("#voir-rib").css("display","none");
                                                            $("#input-rib-paiement-patient").attr("placeholder", "");
                                                            $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                            $("#div-rib-to-dropbox-patient").show();
                                                            $("#selectedfileRib").attr("required", "required");
                                                            $("#input-rib-paiement-patient").val("");
                                                            $("#bicPaiementPatient").val("");
                                                            $("#name_bankPaiementPatient").val("");
                                                            $("#label-upload-rib-patient").show();
                                                            $("#selectedfileRib").show();
                                                            $("#error-rib-patient").html("");                                                            
                                                            alert("<?php echo trans('ribnotfoundfirst') ;?>");                                                        
                                                        }else{
                                                            $("#voir-rib").css("display","block");
                                                            $("#voir-rib").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadFirst);
                                                            
                                                        }
                                                    }
                                                });
                                            }else{
                                                $('#new-rib-patient').prop( "checked", true );
                                                $("#input-rib-paiement-patient").val("");
                                                $("#bicPaiementPatient").val("");
                                                $("#voir-rib").css("display","none");
                                                $("#input-rib-paiement-patient").attr("placeholder", "");
                                                $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                $("#div-rib-to-dropbox-patient").show();
                                                $("#selectedfileRib").attr("required", "required");
                                                $("#input-rib-paiement-patient").val("");
                                                $("#bicPaiementPatient").val("");
                                                $("#name_bankPaiementPatient").val("");
                                                $("#label-upload-rib-patient").show();
                                                $("#selectedfileRib").show();
                                                $("#error-rib-patient").html("");                                                
                                                alert("<?php echo trans('ribnotfoundfirst') ;?>");
                                            }
                                        }else{
                                            $("#div-rib-to-dropbox-patient").show();
                                            $("#selectedfileRib").attr("required", "required");
                                            $("#input-rib-paiement-patient").val("");
                                            $("#bicPaiementPatient").val("");
                                            $("#name_bankPaiementPatient").val("");
                                        }
                                        $("#label-upload-rib-patient").show();
                                        $("#selectedfileRib").show();
                                        $("#error-rib-patient").html("");
                                    }
                                }
                            });
                        }else{//CI 
                            $emailPatient=$("#email-patient").val();                        
                            if ($('#emailPRS').prop('checked')) {
                                if ($emailPatient!='') {
                                    $("#idEmail").val($emailPatient) 
                                }else{
                                    $("#idEmail").val("");
                                }
                            }                           
                            $.ajax({
                                type:'POST',
                                url:"<?php echo site_url('home/getUserPatient');?>",
                                data:{'idPatient':id_patient},
                                success:function(datas){
                                    var dataPatient =JSON.parse(datas);
                                    var riblast="";
                                    var ribfirst="";
                                    var ribUploadLast="";
                                    var ribUploadFirst="";
                                    var email="";
                                    var tel="" ;
                                    var adresse="";
                                    var pays="";
                                    var ville="";
                                    var codepostal="";
                                    var rue="";
                                    var bicPaiementLast="";
                                    var bicPaiementFirst="";
                                    var name_bankPaiementLast="";
                                    var name_bankPaiementFirst="";
                                    /* fiche 145 */
                                    var idcodepaysLast="";
                                    var idcodepaysFirst="";

                                    if (dataPatient) {
                                        riblast=dataPatient.ribPaiementLast;
                                        ribfirst=dataPatient.ribPaiementFirst;
                                        ribUploadLast=dataPatient.ribUploadLast;
                                        ribUploadFirst=dataPatient.ribUploadFirst;
                                        email=dataPatient.email;
                                        tel=dataPatient.tel ;
                                        adresse=dataPatient.adresse;
                                        pays=dataPatient.pays;
                                        ville=dataPatient.ville;
                                        codepostal=dataPatient.codepostal;
                                        rue=dataPatient.rue;
                                        bicPaiementLast=dataPatient.bicPaiementLast;
                                        bicPaiementFirst=dataPatient.bicPaiementFirst;
                                        name_bankPaiementLast=dataPatient.name_bankPaiementLast;
                                        name_bankPaiementFirst=dataPatient.name_bankPaiementFirst;
                                        /* fiche 145 */
                                        idcodepaysLast=dataPatient.idcodepaysLast;
                                        idcodepaysFirst=dataPatient.idcodepaysFirst;
                                    }
                                    $('#email-patient').val(email);
                                    $('#telephone-patient').val(tel );
                                    $('#adresse-patient').val(adresse);
                                    $('#paysPaiementPatient').val(pays);
                                    $('#villePaiementPatient').val(ville);
                                    $('#codepostalPaiementPatient').val(codepostal);
                                    $('#ruePaiementPatient').val(rue);
                                    $('#ribUploadFirstPatientHidden').val(ribUploadFirst);
                                    $('#ribUploadLastPatientHidden').val(ribUploadLast);
                                    $('#ribPaiementFirstPatientHidden').val(ribfirst);
                                    $('#ribPaiementLastPatientHidden ').val(riblast);
                                    $('#bicPaiementFirstPatientHidden').val(bicPaiementFirst);
                                    $('#bicPaiementLastPatientHidden').val(bicPaiementLast);
                                    $('#name_bankPaiementFirstPatientHidden').val(name_bankPaiementFirst);
                                    $('#name_bankPaiementLastPatientHidden').val(name_bankPaiementLast);
                                    /* fiche 145 */
                                    $('#idcodepaysFirstPatientHidden').val(idcodepaysFirst);
                                    //console.log($('#idcodepaysFirstPatientHidden').val());
                                    $('#idcodepaysLastPatientHidden').val(idcodepaysLast);

                                    if ($('#ancient-rib-patient').prop('checked')) {
                                        $('#ribUpload').val(ribUploadLast);
                                        /*var riblast4="";
                                        if (riblast) {                                            
                                            riblast4=riblast.substr(riblast.length - 4);
                                        }*/
                                        var symboleRegex="";
                                        var ribsanssymbole="";
                                        if (riblast) { 
                                            
                                            liste.forEach(function(item){
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                           var reg = new RegExp(symboleRegex, "g");
                                            ribsanssymbole = riblast.replace(reg, '');
                                        }
                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                        /* fiche 145 */
                                        //$("#input-rib-paiement-patient").val(ribsanssymbole.substr(0,max_lengthRib));  
                                        $("#input-rib-paiement-patient").val(riblast);                                                              
                                        $("#rib-to-dropbox-patient").removeAttr("required");
                                        $("#label-upload-rib-patient").hide();
                                        $("#selectedfileRib").hide();
                                        $("#selectedfileRib").removeAttr("required");
                                        $("#div-rib-to-dropbox-patient").hide();
                                        $("#rib-to-dropbox-patient").val("");
                                        $("#bicPaiementPatient").val(bicPaiementLast);
                                        $("#name_bankPaiementPatient").val(name_bankPaiementLast);
                                        /* fiche 145 */
                                        $("#id_code_pays").val(idcodepaysLast);

                                        $("#input-rib-paiement-patient").change();
                                        if (ribUploadLast!="") {                                           
                                            $.ajax({
                                                url:"<?php echo site_url('home/checkFileRib');?>",
                                                type:'POST',
                                                data:{'nomFile':ribUploadLast},
                                                success: function(datas)
                                                {   
                                                    var result =JSON.parse(datas);
                                                    if (result.result==false) {
                                                        $('#new-rib-patient').prop( "checked", true );
                                                        $("#input-rib-paiement-patient").val("");
                                                        $("#bicPaiementPatient").val("");
                                                        $("#voir-rib").css("display","none");
                                                        $("#input-rib-paiement-patient").attr("placeholder", "");
                                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                        $("#div-rib-to-dropbox-patient").show();
                                                        $("#selectedfileRib").attr("required", "required");
                                                        $("#input-rib-paiement-patient").val("");
                                                        $("#bicPaiementPatient").val("");
                                                        $("#name_bankPaiementPatient").val("");
                                                        $("#label-upload-rib-patient").show();
                                                        $("#selectedfileRib").show();
                                                        $("#error-rib-patient").html("");                                                        
                                                        alert("<?php echo trans('ribnotfoundlast') ;?>");                                                        
                                                    }else{
                                                        $("#voir-rib").css("display","block");
                                                        $("#voir-rib").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadLast);
                                                        
                                                    }
                                                }
                                            });
                                        }else{
                                            $('#new-rib-patient').prop( "checked", true );
                                            $("#input-rib-paiement-patient").val("");
                                            $("#bicPaiementPatient").val("");
                                            $("#voir-rib").css("display","none");
                                            $("#input-rib-paiement-patient").attr("placeholder", "");
                                            $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                            $("#div-rib-to-dropbox-patient").show();
                                            $("#selectedfileRib").attr("required", "required");
                                            $("#input-rib-paiement-patient").val("");
                                            $("#bicPaiementPatient").val("");
                                            $("#name_bankPaiementPatient").val("");
                                            $("#label-upload-rib-patient").show();
                                            $("#selectedfileRib").show();
                                            $("#error-rib-patient").html("");                                            
                                            alert("<?php echo trans('ribnotfoundlast') ;?>");
                                        }
                                    }else{
                                        $("#input-rib-paiement-patient").attr("placeholder", "");
                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                        if ($('#first-demand-patient').prop('checked')) {
                                            $('#ribUpload').val(ribUploadFirst);
                                            $("#div-rib-to-dropbox-patient").hide();
                                            $("#selectedfileRib").removeAttr("required");
                                            $("#rib-to-dropbox-patient").removeAttr("required");
                                            //const ribsanssymbole = ribfirst.replace(/^FR|^ES|^DE|^PLN|^HU|^USD/g, '');
                                            var symboleRegex="";
                                            liste.forEach(function(item){console.log(item);
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                           var reg = new RegExp(symboleRegex, "g");
                                            const ribsanssymbole = ribfirst.replace(reg, '');
                                            /* fiche 145 */
                                            //$("#input-rib-paiement-patient").val(ribsanssymbole.substr(0,max_lengthRib));
                                            $("#input-rib-paiement-patient").val(ribfirst);
                                            $("#bicPaiementPatient").val(bicPaiementFirst);
                                            $("#name_bankPaiementPatient").val(name_bankPaiementFirst);
                                            /* fiche 145 */
                                            $("#id_code_pays").val(idcodepaysFirst);

                                            $("#input-rib-paiement-patient").change();
                                            if (ribUploadFirst!="") {                                           
                                                $.ajax({
                                                    url:"<?php echo site_url('home/checkFileRib');?>",
                                                    type:'POST',
                                                    data:{'nomFile':ribUploadFirst},
                                                    success: function(datas)
                                                    {   
                                                        var result =JSON.parse(datas);
                                                        if (result.result==false) {
                                                            $('#new-rib-patient').prop( "checked", true );
                                                            $("#input-rib-paiement-patient").val("");
                                                            $("#bicPaiementPatient").val("");
                                                            $("#voir-rib").css("display","none");
                                                            $("#input-rib-paiement-patient").attr("placeholder", "");
                                                            $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                            $("#div-rib-to-dropbox-patient").show();
                                                            $("#selectedfileRib").attr("required", "required");
                                                            $("#input-rib-paiement-patient").val("");
                                                            $("#bicPaiementPatient").val("");
                                                            $("#name_bankPaiementPatient").val("");
                                                            $("#label-upload-rib-patient").show();
                                                            $("#selectedfileRib").show();
                                                            $("#error-rib-patient").html("");                                                            
                                                            alert("<?php echo trans('ribnotfoundfirst') ;?>");                                                        
                                                        }else{
                                                            $("#voir-rib").css("display","block");
                                                            $("#voir-rib").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadFirst);
                                                            
                                                        }
                                                    }
                                                });
                                            }else{
                                                $('#new-rib-patient').prop( "checked", true );
                                                $("#input-rib-paiement-patient").val("");
                                                $("#bicPaiementPatient").val("");
                                                $("#voir-rib").css("display","none");
                                                $("#input-rib-paiement-patient").attr("placeholder", "");
                                                $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                $("#div-rib-to-dropbox-patient").show();
                                                $("#selectedfileRib").attr("required", "required");
                                                $("#input-rib-paiement-patient").val("");
                                                $("#bicPaiementPatient").val("");
                                                $("#name_bankPaiementPatient").val("");
                                                $("#label-upload-rib-patient").show();
                                                $("#selectedfileRib").show();
                                                $("#error-rib-patient").html("");                                                
                                                alert("<?php echo trans('ribnotfoundfirst') ;?>");
                                            }
                                        }else{
                                            $("#div-rib-to-dropbox-patient").show();
                                            $("#selectedfileRib").attr("required", "required");
                                            $("#input-rib-paiement-patient").val("");
                                            $("#bicPaiementPatient").val("");
                                            $("#name_bankPaiementPatient").val("");
                                        }
                                        $("#label-upload-rib-patient").show();
                                        $("#selectedfileRib").show();
                                        $("#error-rib-patient").html("");
                                    }
                                }
                            });
                        }
                    }else if ($('#paiement-tier').prop('checked')) {
                        var emailTier=$("#email-tier").val();
                        var idTier=$("#ListnoTier").val();
                        var pays ="<?php echo $etudes->pays; ?>";
                        
                        var liste='<?php echo json_encode($listeSymbole); ?>';                        
                        liste=JSON.parse(liste);
                        /* fiche 145 */
                        /* var max_lengthRib = "< ?php echo $etudes->nombreRib; ?>";
                        var max_lengthBic = "< ?php echo $etudes->nombreBic; ?>"; */
                        var paysConditions = <?php echo json_encode($paysConditions); ?>;
                        var selectedId = document.getElementById('id_code_pays_tier').value;
                        var conditions = paysConditions[selectedId];
                        
                        var max_lengthRib = (conditions && conditions.nombre_RIB)  ? conditions.nombre_RIB : "<?php echo $etudes->nombre_RIB; ?>";
                        var max_lengthBic = (conditions && conditions.nombre_BIC)  ? conditions.nombre_BIC : "<?php echo $etudes->nombre_BIC; ?>";

                        
                        console.log(idTier,pays,max_lengthRib,max_lengthBic,liste);
                        /*if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
                            max_lengthRib = 20;
                            max_lengthBic = 11;
                        }*/
                        //console.log($idTier);                        
                        $("#bicPaiementTier").attr("maxlength", max_lengthBic);
                        if ($('#emailPRS').prop('checked')) {
                            if (emailTier!='') {
                                $("#idEmail").val(emailTier) 
                            }else{
                                $("#idEmail").val("");
                            }
                        }
                        $('#new-rib-tier').prop( "checked", true );
                        //$('#first-demand-tier').prop( "checked", true );
                        //$('#ancient-rib-tier').prop( "checked", true );
                        $("#voir-rib-tier").css("display","none");
                        $("#nomTier").removeAttr("required");
                        $.ajax({
                                type:'POST',
                                url:"<?php echo site_url('home/getUserTier');?>",
                                data:{'idTier':idTier},
                                success:function(datas){
                                    var dataTier =JSON.parse(datas);
                                    var riblast="";
                                    var ribfirst="";
                                    var ribUploadLast="";
                                    var ribUploadFirst="";
                                    var email="";
                                    var tel="" ;
                                    var adresse="";
                                    var pays="";
                                    var ville="";
                                    var codepostal="";
                                    var rue="";
                                    var bicPaiementLast="";
                                    var bicPaiementFirst="";
                                    var name_bankPaiementLast="";
                                    var name_bankPaiementFirst="";
                                    /* fiche 145 */
                                    var idcodepaysLast="";
                                    var idcodepaysFirst="";

                                    if (dataTier) {
                                        riblast=dataTier.ribPaiementLast;
                                        ribfirst=dataTier.ribPaiementFirst;
                                        ribUploadLast=dataTier.ribUploadLast;
                                        ribUploadFirst=dataTier.ribUploadFirst;
                                        email=dataTier.email;
                                        tel=dataTier.tel ;
                                        adresse=dataTier.adresse;
                                        pays=dataTier.pays;
                                        ville=dataTier.ville;
                                        codepostal=dataTier.codepostal;
                                        rue=dataTier.rue;
                                        bicPaiementLast=dataTier.bicPaiementLast;
                                        bicPaiementFirst=dataTier.bicPaiementFirst;
                                        name_bankPaiementLast=dataTier.name_bankPaiementLast;
                                        name_bankPaiementFirst=dataTier.name_bankPaiementFirst;
                                        /* fiche 145 */
                                        idcodepaysLast=dataTier.idcodepaysLast;
                                        idcodepaysFirst=dataTier.idcodepaysFirst;

                                    }
                                    $('#email-tier').val(email);
                                    $('#telephone-tier').val(tel );
                                    $('#adresse-tier').val(adresse);
                                    $('#paysPaiementTier').val(pays);
                                    $('#villePaiementTier').val(ville);
                                    $('#codepostalPaiementTier').val(codepostal);
                                    $('#ruePaiementTier').val(rue);
                                    $('#ribUploadFirstTierHidden').val(ribUploadFirst);
                                    $('#ribUploadLastTierHidden').val(ribUploadLast);
                                    $('#ribPaiementFirstTierHidden').val(ribfirst);
                                    $('#ribPaiementLastTierHidden ').val(riblast);
                                    $('#bicPaiementFirstTierHidden').val(bicPaiementFirst);
                                    $('#bicPaiementLastTierHidden').val(bicPaiementLast);
                                    $('#name_bankPaiementFirstTierHidden').val(name_bankPaiementFirst);
                                    $('#name_bankPaiementLastTierHidden').val(name_bankPaiementLast);
                                    /* fiche 145 */
                                    $('#idcodepaysFirstTierHidden').val(idcodepaysFirst);
                                    $('#idcodepaysLastTierHidden ').val(idcodepaysLast);
                                    
                                    /*var riblast4="";
                                    if (riblast) {                                            
                                        riblast4=riblast.substr(riblast.length - 4);
                                    }*/
                                    var symboleRegex="";
                                        var ribsanssymbole="";
                                        if (riblast) { 
                                            
                                            liste.forEach(function(item){
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                           var reg = new RegExp(symboleRegex, "g");
                                            ribsanssymbole = riblast.replace(reg, '');
                                        }
                                    if ($('#ancient-rib-tier').prop('checked')) {
                                        $('#ribUpload').val(ribUploadLast);
                                        $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                        /* fiche 145 */
                                        //$("#input-rib-paiement-tier").val(ribsanssymbole.substr(0,max_lengthRib)); 
                                        $("#input-rib-paiement-tier").val(riblast);
                                                            
                                        $("#rib-to-dropbox-tier").removeAttr("required");
                                        $("#label-upload-rib-tier").hide();
                                        $("#selectedfileRibtier").hide();
                                        $("#selectedfileRibtier").removeAttr("required");
                                        $("#div-rib-to-dropbox-tier").hide();
                                        $("#rib-to-dropbox-tier").val("");
                                        $("#bicPaiementTier").val(bicPaiementLast);
                                        $("#name_bankPaiementTier").val(name_bankPaiementLast);
                                        /* fiche 145 */
                                        $("#id_code_pays_tier").val(idcodepaysLast);
                                        
                                        $("#input-rib-paiement-tier").change();
                                        if (ribUploadLast!="") {                                           
                                            $.ajax({
                                                url:"<?php echo site_url('home/checkFileRib');?>",
                                                type:'POST',
                                                data:{'nomFile':ribUploadLast},
                                                success: function(datas)
                                                {
                                                    var result =JSON.parse(datas);console.log(result);
                                                    if (result.result==false) {
                                                        $('#new-rib-tier').prop( "checked", true );
                                                        $("#input-rib-paiement-tier").attr("placeholder", "");
                                                        $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                                        $("#div-rib-to-dropbox-tier").show();
                                                        $("#selectedfileRibtier").attr("required", "required");
                                                        $("#input-rib-paiement-tier").val("");
                                                        $("#bicPaiementTier").val("");
                                                        $("#name_bankPaiementTier").val("");
                                                        $("#label-upload-rib-tier").show();
                                                        $("#selectedfileRibtier").show();
                                                        $("#error-rib-tier").html("");
                                                        $("#voir-rib").css("display","none");                                                        
                                                        alert("<?php echo trans('ribnotfoundlast') ;?>");                                                       
                                                    }else{
                                                        $("#voir-rib").css("display","block");
                                                        $("#voir-rib").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadLast);
                                                        
                                                    }
                                                }
                                            });
                                        }else{
                                            $('#new-rib-tier').prop( "checked", true );
                                            $("#input-rib-paiement-tier").attr("placeholder", "");
                                            $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                            $("#div-rib-to-dropbox-tier").show();
                                            $("#selectedfileRibtier").attr("required", "required");
                                            $("#input-rib-paiement-tier").val("");
                                            $("#bicPaiementTier").val("");
                                            $("#name_bankPaiementTier").val("");
                                            $("#label-upload-rib-tier").show();
                                            $("#selectedfileRibtier").show();
                                            $("#error-rib-tier").html("");
                                            $("#voir-rib-tier").css("display","none");                                            
                                            alert("<?php echo trans('ribnotfoundlast') ;?>");
                                        }
                                        ///////
                                    }else {
                                        $("#input-rib-paiement-tier").attr("placeholder", "");
                                        $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                        if ($('#first-demand-tier').prop('checked')) {
                                            $('#ribUpload').val(ribUploadFirst);
                                            $("#div-rib-to-dropbox-tier").hide();
                                            $("#selectedfileRibtier").removeAttr("required");
                                            $("#rib-to-dropbox-tier").removeAttr("required");
                                            //const ribsanssymbole = ribfirst.replace(/^FR|^ES|^DE|^PLN|^HU|^USD/g, '');
                                            var symboleRegex="";
                                            liste.forEach(function(item){console.log(item);
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                           var reg = new RegExp(symboleRegex, "g");
                                            const ribsanssymbole = ribfirst.replace(reg, '');
                                            $("#input-rib-paiement-tier").val(ribsanssymbole.substr(0,max_lengthRib));
                                            $("#bicPaiementTier").val(bicPaiementFirst);
                                            $("#name_bankPaiementTier").val(name_bankPaiementFirst);
                                            $("#input-rib-paiement-tier").change();
                                            if (ribUploadFirst!="") {                                           
                                                $.ajax({
                                                    url:"<?php echo site_url('home/checkFileRib');?>",
                                                    type:'POST',
                                                    data:{'nomFile':ribUploadFirst},
                                                    success: function(datas)
                                                    {
                                                        var result =JSON.parse(datas);console.log(result);
                                                        if (result.result==false) {
                                                            $('#new-rib-tier').prop( "checked", true );
                                                            $("#input-rib-paiement-tier").attr("placeholder", "");
                                                            $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                                            $("#div-rib-to-dropbox-tier").show();
                                                            $("#selectedfileRibtier").attr("required", "required");
                                                            $("#input-rib-paiement-tier").val("");
                                                            $("#bicPaiementTier").val("");
                                                            $("#name_bankPaiementTier").val("");
                                                            $("#label-upload-rib-tier").show();
                                                            $("#selectedfileRibtier").show();
                                                            $("#error-rib-tier").html("");
                                                            $("#voir-rib-tier").css("display","none");                                                            
                                                            alert("<?php echo trans('ribnotfoundfirst') ;?>");                                                       
                                                        }else{
                                                            $("#voir-rib-tier").css("display","block");
                                                            $("#voir-rib-tier").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadFirst);
                                                            
                                                        }
                                                    }
                                                });
                                            }else{
                                                $('#new-rib-tier').prop( "checked", true );
                                                $("#input-rib-paiement-tier").attr("placeholder", "");
                                                $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                                $("#div-rib-to-dropbox-tier").show();
                                                $("#selectedfileRibtier").attr("required", "required");
                                                $("#input-rib-paiement-tier").val("");
                                                $("#bicPaiementTier").val("");
                                                $("#name_bankPaiementTier").val("");
                                                $("#label-upload-rib-tier").show();
                                                $("#selectedfileRibtier").show();
                                                $("#error-rib-tier").html("");
                                                $("#voir-rib-tier").css("display","none");                                                
                                                alert("<?php echo trans('ribnotfoundfirst') ;?>");
                                            }
                                            /////
                                        }else{
                                            $("#div-rib-to-dropbox-tier").show();
                                            $("#selectedfileRibtier").attr("required", "required");
                                            $("#input-rib-paiement-tier").val("");
                                            $("#bicPaiementTier").val("");
                                            $("#name_bankPaiementTier").val("");
                                        }
                                        $("#label-upload-rib-tier").show();
                                        $("#selectedfileRibtier").show();
                                        $("#error-rib-tier").html("");
                                    }
                                    $("#ListnoTier").change();
                                }
                            });
                    }
            });
            
            //Modifier by Bruce 15122021
            $('.status-rib-patient input').on('change', function() {
                        $("#voir-rib").css("display","none");
                        var typeUser="<?php echo $infoUser['type_user']; ?>";
                        var idUser="<?php echo $infoUser['id']; ?>";
                        var pays ="<?php echo $etudes->pays; ?>";
                        var id_patient = "<?php echo $patientsindex2['id_patient']; ?>";
                        var liste='<?php echo json_encode($listeSymbole); ?>';                        
                        liste=JSON.parse(liste);
                                            
                        //console.log(dataPatient);
                        /* fiche 145 */
                        /* var max_lengthRib = "< ?php echo $etudes->nombreRib; ?>";
                        var max_lengthBic = "< ?php echo $etudes->nombreBic; ?>"; */
                        var paysConditions = <?php echo json_encode($paysConditions); ?>;
                        var selectedId = document.getElementById('id_code_pays').value;
                        var conditions = paysConditions[selectedId];
                        
                        var max_lengthRib = (conditions && conditions.nombre_RIB)  ? conditions.nombre_RIB : "<?php echo $etudes->nombre_RIB; ?>";
                        var max_lengthBic = (conditions && conditions.nombre_BIC)  ? conditions.nombre_BIC : "<?php echo $etudes->nombre_BIC; ?>";

                        /*if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
                            max_lengthRib = 20;
                            max_lengthBic = 11;
                        }*/ 
                        var ribUploadFirst = $('#ribUploadFirstPatientHidden').val();
                        var ribUploadLast = $('#ribUploadLastPatientHidden').val();
                        var ribfirst = $('#ribPaiementFirstPatientHidden').val();
                        var riblast = $('#ribPaiementLastPatientHidden ').val();
                        var bicPaiementFirst = $('#bicPaiementFirstPatientHidden').val();
                        var bicPaiementLast = $('#bicPaiementLastPatientHidden').val(); 
                        var name_bankPaiementFirst = $('#name_bankPaiementFirstPatientHidden').val();
                        var name_bankPaiementLast = $('#name_bankPaiementLastPatientHidden').val();    
                        /* fiche 145 */
                        var idcodepaysFirst = $('#idcodepaysFirstPatientHidden').val();
                        var idcodepaysLast = $('#idcodepaysLastPatientHidden').val(); 

                        $("#bicPaiementPatient").attr("maxlength", max_lengthBic);
                        if (typeUser=="P" || typeUser=="T") {
                            
                                    if ($('#ancient-rib-patient').prop('checked')) {
                                        $('#ribUpload').val(ribUploadLast);
                                        /*var riblast4="";
                                        if (riblast) {                                            
                                            riblast4=riblast.substr(riblast.length - 4);
                                        }*/
                                        var symboleRegex="";
                                        var ribsanssymbole="";
                                        console.log(riblast);
                                        if (riblast) { 
                                            
                                            liste.forEach(function(item){
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                           var reg = new RegExp(symboleRegex, "g");
                                            ribsanssymbole = riblast.replace(reg, '');
                                        }
                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                        /* fiche 145 */
                                        //$("#input-rib-paiement-patient").val(ribsanssymbole.substr(0,max_lengthRib)); 
                                        $("#input-rib-paiement-patient").val(riblast);                                                                         
                                        $("#rib-to-dropbox-patient").removeAttr("required");
                                        $("#label-upload-rib-patient").hide();
                                        $("#selectedfileRib").hide();
                                        $("#selectedfileRib").removeAttr("required");
                                        $("#div-rib-to-dropbox-patient").hide();
                                        $("#rib-to-dropbox-patient").val("");
                                        $("#bicPaiementPatient").val(bicPaiementLast);
                                        $("#name_bankPaiementPatient").val(name_bankPaiementLast);
                                        /* fiche 145 */
                                        $("#id_code_pays").val(idcodepaysLast);

                                        $("#input-rib-paiement-patient").change();
                                        if (ribUploadLast!="") {                                           
                                            $.ajax({
                                                url:"<?php echo site_url('home/checkFileRib');?>",
                                                type:'POST',
                                                data:{'nomFile':ribUploadLast},
                                                success: function(datas)
                                                {   
                                                    var result =JSON.parse(datas);
                                                    if (result.result==false) {
                                                        $('#new-rib-patient').prop( "checked", true );
                                                        $("#input-rib-paiement-patient").val("");
                                                        $("#bicPaiementPatient").val("");
                                                        $("#voir-rib").css("display","none");
                                                        $("#input-rib-paiement-patient").attr("placeholder", "");
                                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                        $("#div-rib-to-dropbox-patient").show();
                                                        $("#selectedfileRib").attr("required", "required");
                                                        $("#input-rib-paiement-patient").val("");
                                                        $("#bicPaiementPatient").val("");
                                                        $("#name_bankPaiementPatient").val("");
                                                        $("#label-upload-rib-patient").show();
                                                        $("#selectedfileRib").show();
                                                        $("#error-rib-patient").html("");                                                        
                                                        alert("<?php echo trans('ribnotfoundlast') ;?>");                                                        
                                                    }else{
                                                        $("#voir-rib").css("display","block");
                                                        $("#voir-rib").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadLast);
                                                        
                                                    }
                                                }
                                            });
                                        }else{
                                            $('#new-rib-patient').prop( "checked", true );
                                            $("#voir-rib").css("display","none");
                                            $("#input-rib-paiement-patient").attr("placeholder", "");
                                            $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                            $("#div-rib-to-dropbox-patient").show();
                                            $("#selectedfileRib").attr("required", "required");
                                            $("#input-rib-paiement-patient").val("");
                                            $("#bicPaiementPatient").val("");
                                            $("#name_bankPaiementPatient").val("");
                                            $("#label-upload-rib-patient").show();
                                            $("#selectedfileRib").show();
                                            $("#error-rib-patient").html("");                                            
                                            alert("<?php echo trans('ribnotfoundlast') ;?>");
                                        }
                                    }else{
                                        $("#input-rib-paiement-patient").attr("placeholder", "");
                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                        if ($('#first-demand-patient').prop('checked')) {
                                            $('#ribUpload').val(ribUploadFirst);
                                            $("#div-rib-to-dropbox-patient").hide();
                                            $("#selectedfileRib").removeAttr("required");
                                            $("#rib-to-dropbox-patient").removeAttr("required");
                                            //const ribsanssymbole = ribfirst.replace(/^FR|^ES|^DE|^PLN|^HU|^USD/g, '');
                                            
                                            var symboleRegex="";
                                            liste.forEach(function(item){console.log(item);
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                           var reg = new RegExp(symboleRegex, "g");
                                            const ribsanssymbole = ribfirst.replace(reg, '');
                                            /* fiche 145 */
                                            //$("#input-rib-paiement-patient").val(ribsanssymbole.substr(0,max_lengthRib));
                                            $("#input-rib-paiement-patient").val(ribfirst);
                                            $("#bicPaiementPatient").val(bicPaiementFirst);
                                            $("#name_bankPaiementPatient").val(name_bankPaiementFirst);
                                            /* fiche 145 */
                                            $("#id_code_pays").val(idcodepaysFirst);

                                            $("#input-rib-paiement-patient").change();
                                            if (ribUploadFirst!="") {                                           
                                                $.ajax({
                                                    url:"<?php echo site_url('home/checkFileRib');?>",
                                                    type:'POST',
                                                    data:{'nomFile':ribUploadFirst},
                                                    success: function(datas)
                                                    {   console.log('d');
                                                        var result =JSON.parse(datas);
                                                        if (result.result==false) {
                                                            $('#new-rib-patient').prop( "checked", true );
                                                            $("#voir-rib").css("display","none");
                                                            $("#input-rib-paiement-patient").attr("placeholder", "");
                                                            $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                            $("#div-rib-to-dropbox-patient").show();
                                                            $("#selectedfileRib").attr("required", "required");
                                                            $("#input-rib-paiement-patient").val("");
                                                            $("#bicPaiementPatient").val("");
                                                            $("#name_bankPaiementPatient").val("");
                                                            $("#label-upload-rib-patient").show();
                                                            $("#selectedfileRib").show();
                                                            $("#error-rib-patient").html("");                                                            
                                                            alert("<?php echo trans('ribnotfoundfirst') ;?>");                                                        
                                                        }else{
                                                            $("#voir-rib").css("display","block");
                                                            $("#voir-rib").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadFirst);
                                                            
                                                        }
                                                    }
                                                });
                                            }else{
                                                $('#new-rib-patient').prop( "checked", true );
                                                $("#voir-rib").css("display","none");
                                                $("#input-rib-paiement-patient").attr("placeholder", "");
                                                $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                $("#div-rib-to-dropbox-patient").show();
                                                $("#selectedfileRib").attr("required", "required");
                                                $("#input-rib-paiement-patient").val("");
                                                $("#bicPaiementPatient").val("");
                                                $("#name_bankPaiementPatient").val("");
                                                $("#label-upload-rib-patient").show();
                                                $("#selectedfileRib").show();
                                                $("#error-rib-patient").html("");                                                
                                                alert("<?php echo trans('ribnotfoundfirst') ;?>");
                                            }
                                        }else{
                                            $("#div-rib-to-dropbox-patient").show();
                                            $("#selectedfileRib").attr("required", "required");
                                            $("#input-rib-paiement-patient").val("");
                                            $("#bicPaiementPatient").val("");
                                            $("#name_bankPaiementPatient").val("");
                                        }
                                        $("#label-upload-rib-patient").show();
                                        $("#selectedfileRib").show();
                                        $("#error-rib-patient").html("");
                                    }
                                
                        }else{//CI 
                            $emailPatient=$("#email-patient").val();                        
                            if ($('#emailPRS').prop('checked')) {
                                if ($emailPatient!='') {
                                    $("#idEmail").val($emailPatient) 
                                }else{
                                    $("#idEmail").val("");
                                }
                            }
                                    if ($('#ancient-rib-patient').prop('checked')) {
                                        $('#ribUpload').val(ribUploadLast);
                                        /*var riblast4="";
                                        if (riblast) {                                            
                                            riblast4=riblast.substr(riblast.length - 4);
                                        }*/
                                        var symboleRegex="";
                                        var ribsanssymbole="";
                                        if (riblast) { 
                                            
                                            liste.forEach(function(item){
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                           var reg = new RegExp(symboleRegex, "g");
                                            ribsanssymbole = riblast.replace(reg, '');
                                        }
                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                        /* fiche 145 */
                                        //$("#input-rib-paiement-patient").val(ribsanssymbole.substr(0,max_lengthRib)); 
                                        $("#input-rib-paiement-patient").val(riblast);                                                              
                                        $("#rib-to-dropbox-patient").removeAttr("required");
                                        $("#label-upload-rib-patient").hide();
                                        $("#selectedfileRib").hide();
                                        $("#selectedfileRib").removeAttr("required");
                                        $("#div-rib-to-dropbox-patient").hide();
                                        $("#rib-to-dropbox-patient").val("");
                                        $("#bicPaiementPatient").val(bicPaiementLast);
                                        $("#name_bankPaiementPatient").val(name_bankPaiementLast);
                                        /* fiche 145 */
                                        $("#id_code_pays").val(idcodepaysLast);

                                        $("#input-rib-paiement-patient").change();
                                        if (ribUploadLast!="") {                                           
                                            $.ajax({
                                                url:"<?php echo site_url('home/checkFileRib');?>",
                                                type:'POST',
                                                data:{'nomFile':ribUploadLast},
                                                success: function(datas)
                                                {   
                                                    var result =JSON.parse(datas);
                                                    if (result.result==false) {
                                                        $('#new-rib-patient').prop( "checked", true );
                                                        $("#input-rib-paiement-patient").val("");
                                                        $("#bicPaiementPatient").val("");
                                                        $("#voir-rib").css("display","none");
                                                        $("#input-rib-paiement-patient").attr("placeholder", "");
                                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                        $("#div-rib-to-dropbox-patient").show();
                                                        $("#selectedfileRib").attr("required", "required");
                                                        $("#input-rib-paiement-patient").val("");
                                                        $("#bicPaiementPatient").val("");
                                                        $("#name_bankPaiementPatient").val("");
                                                        $("#label-upload-rib-patient").show();
                                                        $("#selectedfileRib").show();
                                                        $("#error-rib-patient").html("");                                                        
                                                        alert("<?php echo trans('ribnotfoundlast') ;?>");                                                        
                                                    }else{
                                                        $("#voir-rib").css("display","block");
                                                        $("#voir-rib").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadLast);
                                                        
                                                    }
                                                }
                                            });
                                        }else{
                                            $('#new-rib-patient').prop( "checked", true );
                                            $("#voir-rib").css("display","none");
                                            $("#input-rib-paiement-patient").attr("placeholder", "");
                                            $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                            $("#div-rib-to-dropbox-patient").show();
                                            $("#selectedfileRib").attr("required", "required");
                                            $("#input-rib-paiement-patient").val("");
                                            $("#bicPaiementPatient").val("");
                                            $("#name_bankPaiementPatient").val("");
                                            $("#label-upload-rib-patient").show();
                                            $("#selectedfileRib").show();
                                            $("#error-rib-patient").html("");                                            
                                            alert("<?php echo trans('ribnotfoundlast') ;?>");
                                        }
                                    }else{
                                        $("#input-rib-paiement-patient").attr("placeholder", "");
                                        $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                        if ($('#first-demand-patient').prop('checked')) {
                                            $('#ribUpload').val(ribUploadFirst);
                                            $("#div-rib-to-dropbox-patient").hide();
                                            $("#selectedfileRib").removeAttr("required");
                                            $("#rib-to-dropbox-patient").removeAttr("required");
                                           // const ribsanssymbole = ribfirst.replace(/^FR|^ES|^DE|^PLN|^HU|^USD/g, '');
                                            var symboleRegex="";
                                            liste.forEach(function(item){console.log(item);
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                           var reg = new RegExp(symboleRegex, "g");
                                            const ribsanssymbole = ribfirst.replace(reg, '');
                                            /* fiche 145 */
                                            //$("#input-rib-paiement-patient").val(ribsanssymbole.substr(0,max_lengthRib));
                                            $("#input-rib-paiement-patient").val(ribfirst);
                                            $("#bicPaiementPatient").val(bicPaiementFirst);
                                            $("#name_bankPaiementPatient").val(name_bankPaiementFirst);
                                            /* fiche 145 */
                                            $("#id_code_pays").val(idcodepaysFirst);

                                            $("#input-rib-paiement-patient").change();
                                            if (ribUploadFirst!="") {                                           
                                                $.ajax({
                                                    url:"<?php echo site_url('home/checkFileRib');?>",
                                                    type:'POST',
                                                    data:{'nomFile':ribUploadFirst},
                                                    success: function(datas)
                                                    {   
                                                        var result =JSON.parse(datas);
                                                        if (result.result==false) {
                                                            $('#new-rib-patient').prop( "checked", true );
                                                            $("#input-rib-paiement-patient").val("");
                                                            $("#bicPaiementPatient").val("");
                                                            $("#voir-rib").css("display","none");
                                                            $("#input-rib-paiement-patient").attr("placeholder", "");
                                                            $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                            $("#div-rib-to-dropbox-patient").show();
                                                            $("#selectedfileRib").attr("required", "required");
                                                            $("#input-rib-paiement-patient").val("");
                                                            $("#bicPaiementPatient").val("");
                                                            $("#name_bankPaiementPatient").val("");
                                                            $("#label-upload-rib-patient").show();
                                                            $("#selectedfileRib").show();
                                                            $("#error-rib-patient").html("");                                                            
                                                            alert("<?php echo trans('ribnotfoundfirst') ;?>");                                                        
                                                        }else{
                                                            $("#voir-rib").css("display","block");
                                                            $("#voir-rib").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadFirst);
                                                            
                                                        }
                                                    }
                                                });
                                            }else{
                                                $('#new-rib-patient').prop( "checked", true );
                                                $("#voir-rib").css("display","none");
                                                $("#input-rib-paiement-patient").attr("placeholder", "");
                                                $("#input-rib-paiement-patient").attr("maxlength", max_lengthRib);
                                                $("#div-rib-to-dropbox-patient").show();
                                                $("#selectedfileRib").attr("required", "required");
                                                $("#input-rib-paiement-patient").val("");
                                                $("#bicPaiementPatient").val("");
                                                $("#name_bankPaiementPatient").val("");
                                                $("#label-upload-rib-patient").show();
                                                $("#selectedfileRib").show();
                                                $("#error-rib-patient").html("");                                                
                                                alert("<?php echo trans('ribnotfoundfirst') ;?>");
                                            }
                                        }else{
                                            $("#div-rib-to-dropbox-patient").show();
                                            $("#selectedfileRib").attr("required", "required");
                                            $("#input-rib-paiement-patient").val("");
                                            $("#bicPaiementPatient").val("");
                                            $("#name_bankPaiementPatient").val("");
                                        }
                                        $("#label-upload-rib-patient").show();
                                        $("#selectedfileRib").show();
                                        $("#error-rib-patient").html("");
                                    }
                               
                        }
            });

            //Modifier by Bruce 15122021
            //Detect change on status-rib tier radios and hide or show RIB file to dropbox and placeholder on the RIB input text
            $('.status-rib-tier input').on('change', function() {
            var emailTier=$("#email-tier").val();
                        var idTier=$("#ListnoTier").val();
                        var pays ="<?php echo $etudes->pays; ?>";                        
                        var liste='<?php echo json_encode($listeSymbole); ?>';                        
                        liste=JSON.parse(liste);
                        //console.log(dataPatient);
                        /* fiche 145 */
                        /* var max_lengthRib = "< ?php echo $etudes->nombreRib; ?>";
                        var max_lengthBic = "< ?php echo $etudes->nombreBic; ?>"; */
                        var paysConditions = <?php echo json_encode($paysConditions); ?>;
                        var selectedId = document.getElementById('id_code_pays_tier').value;
                        var conditions = paysConditions[selectedId];
                        
                        var max_lengthRib = (conditions && conditions.nombre_RIB)  ? conditions.nombre_RIB : "<?php echo $etudes->nombre_RIB; ?>";
                        var max_lengthBic = (conditions && conditions.nombre_BIC)  ? conditions.nombre_BIC : "<?php echo $etudes->nombre_BIC; ?>";
                        
                        /*if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
                            max_lengthRib = 20;
                            max_lengthBic = 11;
                        }*/
                        //console.log($idTier);                        
                        $("#bicPaiementTier").attr("maxlength", max_lengthBic);
                        if ($('#emailPRS').prop('checked')) {
                            if (emailTier!='') {
                                $("#idEmail").val(emailTier) 
                            }else{
                                $("#idEmail").val("");
                            }
                        }
                        $("#voir-rib-tier").css("display","none");
                        $("#nomTier").removeAttr("required");
                        
                        var ribUploadFirst = $('#ribUploadFirstTierHidden').val();
                        var ribUploadLast = $('#ribUploadLastTierHidden').val();
                        var ribfirst = $('#ribPaiementFirstTierHidden').val();
                        var riblast = $('#ribPaiementLastTierHidden ').val();
                        var bicPaiementFirst = $('#bicPaiementFirstTierHidden').val();
                        var bicPaiementLast = $('#bicPaiementLastTierHidden').val();
                        var name_bankPaiementFirst = $('#name_bankPaiementFirstTierHidden').val();
                        var name_bankPaiementLast = $('#name_bankPaiementLastTierHidden').val();
                        /* fiche 145 */
                        var idcodepaysFirst = $('#idcodepaysFirstTierHidden').val();
                        var idcodepaysLast = $('#idcodepaysLastTierHidden').val();  
                                                            
                                    /*var riblast4="";
                                    if (riblast) {                                            
                                        riblast4=riblast.substr(riblast.length - 4);
                                    }*/
                                    var symboleRegex="";
                                        var ribsanssymbole="";
                                        if (riblast) { 
                                            
                                            liste.forEach(function(item){
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                            var reg = new RegExp(symboleRegex, "g");
                                            ribsanssymbole = riblast.replace(reg, '');
                                        }
                                    if ($('#ancient-rib-tier').prop('checked')) {
                                        $('#ribUpload').val(ribUploadLast);
                                        $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                        /* fiche 145 */
                                        //$("#input-rib-paiement-tier").val(ribsanssymbole.substr(0,max_lengthRib)); 
                                        $("#input-rib-paiement-tier").val(riblast);
                                                            
                                        $("#rib-to-dropbox-tier").removeAttr("required");
                                        $("#label-upload-rib-tier").hide();
                                        $("#selectedfileRibtier").hide();
                                        $("#selectedfileRibtier").removeAttr("required");
                                        $("#div-rib-to-dropbox-tier").hide();
                                        $("#rib-to-dropbox-tier").val("");
                                        $("#bicPaiementTier").val(bicPaiementLast);
                                        $("#name_bankPaiementTier").val(name_bankPaiementLast);
                                        /* fiche 145 */
                                        $("#id_code_pays_tier").val(idcodepaysLast);

                                        $("#input-rib-paiement-tier").change();
                                        if (ribUploadLast!="") {                                           
                                            $.ajax({
                                                url:"<?php echo site_url('home/checkFileRib');?>",
                                                type:'POST',
                                                data:{'nomFile':ribUploadLast},
                                                success: function(datas)
                                                {
                                                    var result =JSON.parse(datas);
                                                    if (result.result==false) {
                                                        $('#new-rib-tier').prop( "checked", true );
                                                        $("#input-rib-paiement-tier").attr("placeholder", "");
                                                        $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                                        $("#div-rib-to-dropbox-tier").show();
                                                        $("#selectedfileRibtier").attr("required", "required");
                                                        $("#input-rib-paiement-tier").val("");
                                                        $("#bicPaiementTier").val("");
                                                        $("#name_bankPaiementTier").val("");
                                                        $("#label-upload-rib-tier").show();
                                                        $("#selectedfileRibtier").show();
                                                        $("#error-rib-tier").html("");
                                                        $("#voir-rib-tier").css("display","none");                                                        
                                                        alert("<?php echo trans('ribnotfoundlast') ;?>");                                                        
                                                    }else{
                                                        $("#voir-rib-tier").css("display","block");
                                                        $("#voir-rib-tier").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadLast);
                                                        
                                                    }
                                                }
                                            });
                                        }else{
                                            $('#new-rib-tier').prop( "checked", true );
                                            $("#input-rib-paiement-tier").attr("placeholder", "");
                                            $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                            $("#div-rib-to-dropbox-tier").show();
                                            $("#selectedfileRibtier").attr("required", "required");
                                            $("#input-rib-paiement-tier").val("");
                                            $("#bicPaiementTier").val("");
                                            $("#name_bankPaiementTier").val("");
                                            $("#label-upload-rib-tier").show();
                                            $("#selectedfileRibtier").show();
                                            $("#error-rib-tier").html("");
                                            $("#voir-rib-tier").css("display","none");                                            
                                            alert("<?php echo trans('ribnotfoundlast') ;?>");
                                        }
                                        ///////
                                    }else {
                                        $("#input-rib-paiement-tier").attr("placeholder", "");
                                        $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                        if ($('#first-demand-tier').prop('checked')) {
                                            $('#ribUpload').val(ribUploadFirst);
                                            $("#div-rib-to-dropbox-tier").hide();
                                            $("#selectedfileRibtier").removeAttr("required");
                                            $("#rib-to-dropbox-tier").removeAttr("required");
                                            //const ribsanssymbole = ribfirst.replace(/^FR|^ES|^DE|^PLN|^HU|^USD/g, '');
                                            var symboleRegex="";
                                            liste.forEach(function(item){console.log(item);
                                                if (symboleRegex!="") {
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }else{
                                                    /* fiche 145 */
                                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                                }                                           
                                               
                                            });
                                           var reg = new RegExp(symboleRegex, "g");
                                            const ribsanssymbole = ribfirst.replace(reg, '');
                                            /* fiche 145 */
                                            //$("#input-rib-paiement-tier").val(ribsanssymbole.substr(0,max_lengthRib));
                                            $("#input-rib-paiement-tier").val(ribfirst);
                                            $("#bicPaiementTier").val(bicPaiementFirst);
                                            $("#name_bankPaiementTier").val(name_bankPaiementFirst);
                                            /* fiche 145 */
                                            $("#id_code_pays_tier").val(idcodepaysFirst);

                                            $("#input-rib-paiement-tier").change();
                                            if (ribUploadFirst!="") {                                          
                                                $.ajax({
                                                    url:"<?php echo site_url('home/checkFileRib');?>",
                                                    type:'POST',
                                                    data:{'nomFile':ribUploadFirst},
                                                    success: function(datas)
                                                    {
                                                        var result =JSON.parse(datas);console.log('tier res');
                                                        if (result.result==false) {
                                                            $('#new-rib-tier').prop( "checked", true );
                                                            $("#input-rib-paiement-tier").attr("placeholder", "");
                                                            $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                                            $("#div-rib-to-dropbox-tier").show();
                                                            $("#selectedfileRibtier").attr("required", "required");
                                                            $("#input-rib-paiement-tier").val("");
                                                            $("#bicPaiementTier").val("");
                                                            $("#name_bankPaiementTier").val("");
                                                            $("#label-upload-rib-tier").show();
                                                            $("#selectedfileRibtier").show();
                                                            $("#error-rib-tier").html("");
                                                            $("#voir-rib-tier").css("display","none");                                                            
                                                            alert("<?php echo trans('ribnotfoundfirst') ;?>");                                                       
                                                        }else{
                                                            $("#voir-rib-tier").css("display","block");
                                                            $("#voir-rib-tier").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadFirst);
                                                            
                                                        }
                                                    }
                                                });
                                            }else{
                                                $('#new-rib-tier').prop( "checked", true );
                                                $("#input-rib-paiement-tier").attr("placeholder", "");
                                                $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                                $("#div-rib-to-dropbox-tier").show();
                                                $("#selectedfileRibtier").attr("required", "required");
                                                $("#input-rib-paiement-tier").val("");
                                                $("#bicPaiementTier").val("");
                                                $("#name_bankPaiementTier").val("");
                                                $("#label-upload-rib-tier").show();
                                                $("#selectedfileRibtier").show();
                                                $("#error-rib-tier").html("");
                                                $("#voir-rib-tier").css("display","none");                                                
                                                alert("<?php echo trans('ribnotfoundfirst') ;?>");
                                            }
                                            /////
                                        }else{
                                            $("#div-rib-to-dropbox-tier").show();
                                            $("#selectedfileRibtier").attr("required", "required");
                                            $("#input-rib-paiement-tier").val("");
                                            $("#bicPaiementTier").val("");
                                            $("#name_bankPaiementTier").val("");
                                        }
                                        $("#label-upload-rib-tier").show();
                                        $("#selectedfileRibtier").show();
                                        $("#error-rib-tier").html("");
                                    }
                                
            });
        });

        function change()
        {
            var doc = document.getElementById("ListnoTier");
            var selectedId = doc.options[doc.selectedIndex].value;
            var input = document.getElementById("blocTier");
            var texte = doc.options[doc.selectedIndex].text;
                                     
            var liste='<?php echo json_encode($listeSymbole); ?>';   

            liste=JSON.parse(liste);
            if(selectedId=="0")
            {
                /* fiche 145 */
                /* var max_lengthRib = "< ?php echo $etudes->nombreRib; ?>";
                var max_lengthBic = "< ?php echo $etudes->nombreBic; ?>"; */
                var paysConditions = <?php echo json_encode($paysConditions); ?>;
                var selectedId = document.getElementById('id_code_pays').value;
                var conditions = paysConditions[selectedId];
                        
                var max_lengthRib = (conditions && conditions.nombre_RIB)  ? conditions.nombre_RIB : "<?php echo $etudes->nombre_RIB; ?>";
                var max_lengthBic = (conditions && conditions.nombre_BIC)  ? conditions.nombre_BIC : "<?php echo $etudes->nombre_BIC; ?>";
                
                var pays ="<?php echo $etudes->pays; ?>";
                var idEtude ="<?php echo $etudes->id; ?>";
                /*if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
                    max_lengthRib = 20;
                    max_lengthBic = 11;
                } */  
                $("#nomTier").val("");
                $("#input-rib-paiement-tier").val("");	
                input.style.display="block";
                $("#nomTier").val("");
                $("#email-tier").val("");
                $("#telephone-tier").val("");
                $("#adresse-tier").val("");
                $("#codepostalPaiementTier").val("");
                $("#paysPaiementTier").val("");
                $("#villePaiementTier").val("");
                $("#ruePaiementTier").val("");
                $("#idTier").val("");
                $('#ribUploadFirstTierHidden').val("");
                $('#ribUploadLastTierHidden').val("");
                $('#ribPaiementFirstTierHidden').val("");
                $('#ribPaiementLastTierHidden').val("");
                $('#bicPaiementFirstTierHidden').val("");
                $('#bicPaiementLastTierHidden').val("");
                $('#name_bankPaiementFirstTierHidden').val("");
                $('#name_bankPaiementLastTierHidden').val("");
                /* fiche 145 */
                $('#idcodepaysFirstTierHidden').val("");
                $('#idcodepaysLastTierHidden ').val("");

                $('#new-rib-tier').prop( "checked", true );
                
                $("#input-rib-paiement-tier").attr("placeholder", "");
                $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                $("#div-rib-to-dropbox-tier").show();
                $("#selectedfileRibtier").attr("required", "required");
                $("#input-rib-paiement-tier").val("");
                $("#bicPaiementTier").val("");
                $("#name_bankPaiementTier").val("");
                $("#bicPaiementTier").attr("maxlength", max_lengthBic);
                $("#label-upload-rib-tier").show();
                $("#selectedfileRibtier").show();
                $("#error-rib-tier").html("");
                $("#voir-rib-tier").css("display","none"); 
                    
            }else
            {
                $.ajax({
                    type:'POST',
                    url:"<?php echo site_url('home/getTiers');?>",
                    data:{'id':selectedId},
                    success:function(datas){
                        console.log(datas);
                        var dataTiers =JSON.parse(datas);
                        var rib = dataTiers.ribLast;
                        /* fiche 145 */
                        /* var max_lengthRib = "< ?php echo $etudes->nombreRib; ?>";
                        var max_lengthBic = "< ?php echo $etudes->nombreBic; ?>"; */
                        var paysConditions = <?php echo json_encode($paysConditions); ?>;
                        var selectedId = document.getElementById('id_code_pays_tier').value;
                        var conditions = paysConditions[selectedId];
                        
                        var max_lengthRib = (conditions && conditions.nombre_RIB)  ? conditions.nombre_RIB : "<?php echo $etudes->nombre_RIB; ?>";
                        var max_lengthBic = (conditions && conditions.nombre_BIC)  ? conditions.nombre_BIC : "<?php echo $etudes->nombre_BIC; ?>";

                        var pays ="<?php echo $etudes->pays; ?>";
                        var idEtude ="<?php echo $etudes->id; ?>";
                           /* if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
                                max_lengthRib = 20;
                                max_lengthBic = 11;
                            } */
                            /*var ribT = rib.substring(2, 27);
                            $("#input-rib-paiement-tier").val(ribT.substring(0, 25));
                            if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
                                document.getElementById("rib-hidden-value-tier").value= ribT.substring(0, 20);
                                $("#input-rib-paiement-tier").val(ribT.substring(0, 20));
                            }
                                
                            document.getElementById("rib-hidden-value-tier").value = rib.substring(2, 27); 
                        
                        $("#input-rib-paiement-tier").val(rib.substring(2, 27));*/	
                        $("#nomTier").val(texte);
                        $("#email-tier").val(dataTiers.email);
                        $("#telephone-tier").val(dataTiers.tel);
                        $("#adresse-tier").val(dataTiers.adresse);
                        $("#paysPaiementTier").val(dataTiers.paysPaiement);
                        $("#villePaiementTier").val(dataTiers.villePaiement);
                        $("#ruePaiementTier").val(dataTiers.ruePaiement);
                        $("#codepostalPaiementTier").val(dataTiers.codepostalPaiement);
                        
                        $('#ribUploadFirstTierHidden').val(dataTiers.firstRibupload);
                        $('#ribUploadLastTierHidden').val(dataTiers.lastRibupload);
                        $('#ribPaiementFirstTierHidden').val(dataTiers.ribFirst);
                        $('#ribPaiementLastTierHidden ').val(dataTiers.ribLast);
                        $('#bicPaiementFirstTierHidden').val(dataTiers.bicPaiementFirst);
                        $('#bicPaiementLastTierHidden').val(dataTiers.bicPaiementLast);
                        $('#name_bankPaiementFirstTierHidden').val(dataTiers.name_bankPaiementFirst);
                        $('#name_bankPaiementLastTierHidden').val(dataTiers.name_bankPaiementLast);
                        /* fiche 145 */
                        $('#idcodepaysFirstTierHidden').val(dataTiers.idcodepaysFirst);
                        $('#idcodepaysLastTierHidden ').val(dataTiers.idcodepaysLast);
                        //alert($("#nomTier").val());
                        $("#nomTier").removeAttr("required");
                        $("#idTier").val(dataTiers.id_tier);
                        input.style.display="none";
                        // input.style.display="block";
                        validate_rib_tier('input-rib-paiement-tier','error-rib-tier','rib-hidden-value-tier');
                        if ($('#emailPRS').prop('checked')) {
                            if ($('#paiement-tier').prop('checked')) {
                                
                                    $("#idEmail").val(dataTiers.email);              
                            }
                            if ($('#paiement-patient').prop('checked')) {
                                    $("#idEmail").val(dataTiers.email);            
                            }
                        }
                        var riblast=dataTiers.ribLast;
                        var ribfirst=dataTiers.ribFirst;
                        var ribUploadLast=dataTiers.lastRibupload;
                        var ribUploadFirst=dataTiers.firstRibupload;
                        
                        /*var riblast4="";
                        if (dataTiers.ribPaiementLast) {                                            
                            riblast4=riblast.substr(riblast.length - 4);
                        }*/
                        var symboleRegex="";
                        var ribsanssymbole="";
                        if (riblast) { 
                                            
                            liste.forEach(function(item){
                                if (symboleRegex!="") {
                                    /* fiche 145 */
                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                }else{
                                    /* fiche 145 */
                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                }                                           
                                               
                                });
                            var reg = new RegExp(symboleRegex, "g");
                            ribsanssymbole = riblast.replace(reg, '');
                        }
                        if ($('#ancient-rib-tier').prop('checked')) {
                            $('#ribUpload').val(ribUploadLast);
                            $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                            /* fiche 145 */
                            //$("#input-rib-paiement-tier").val(ribsanssymbole.substr(0,max_lengthRib)); 
                            $("#input-rib-paiement-tier").val(riblast); 
                                                
                            $("#rib-to-dropbox-tier").removeAttr("required");
                            $("#label-upload-rib-tier").hide();
                            $("#selectedfileRibtier").hide();
                            $("#selectedfileRibtier").removeAttr("required");
                            $("#div-rib-to-dropbox-tier").hide();
                            $("#rib-to-dropbox-tier").val("");
                            $("#bicPaiementTier").val(dataTiers.bicPaiementLast);
                            $("#name_bankPaiementTier").val(dataTiers.name_bankPaiementLast);
                            /* fiche 145 */
                            $("#id_code_pays_tier").val(dataTiers.idcodepaysLast);

                            $("#input-rib-paiement-tier").change();
                            if (ribUploadLast!="") {                                           
                                $.ajax({
                                    url:"<?php echo site_url('home/checkFileRib');?>",
                                    type:'POST',
                                    data:{'nomFile':ribUploadLast},
                                    success: function(datas)
                                    {
                                        var result =JSON.parse(datas);
                                        if (result.result==false) {
                                            $('#new-rib-tier').prop( "checked", true );
                                            $("#input-rib-paiement-tier").attr("placeholder", "");
                                            $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                            $("#div-rib-to-dropbox-tier").show();
                                            $("#selectedfileRibtier").attr("required", "required");
                                            $("#input-rib-paiement-tier").val("");
                                            $("#bicPaiementTier").val("");
                                            $("#name_bankPaiementTier").val("");
                                            $("#label-upload-rib-tier").show();
                                            $("#selectedfileRibtier").show();
                                            $("#error-rib-tier").html("");
                                            $("#voir-rib-tier").css("display","none");                                            
                                            alert("<?php echo trans('ribnotfoundlast') ;?>");                                                       
                                        }else{
                                            $("#voir-rib-tier").css("display","block");
                                            $("#voir-rib-tier").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadLast);
                                            
                                        }
                                    }
                                });
                            }else{
                                $('#new-rib-tier').prop( "checked", true );
                                $("#input-rib-paiement-tier").attr("placeholder", "");
                                $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                $("#div-rib-to-dropbox-tier").show();
                                $("#selectedfileRibtier").attr("required", "required");
                                $("#input-rib-paiement-tier").val("");
                                $("#bicPaiementTier").val("");
                                $("#name_bankPaiementTier").val("");
                                $("#label-upload-rib-tier").show();
                                $("#selectedfileRibtier").show();
                                $("#error-rib-tier").html("");
                                $("#voir-rib-tier").css("display","none");                                
                                alert("<?php echo trans('ribnotfoundlast') ;?>");
                            }
                        }else {
                            $("#input-rib-paiement-tier").attr("placeholder", "");
                            $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                            if ($('#first-demand-tier').prop('checked')) {
                                $('#ribUpload').val(ribUploadFirst);
                                $("#div-rib-to-dropbox-tier").hide();
                                $("#selectedfileRibtier").removeAttr("required");
                                $("#rib-to-dropbox-tier").removeAttr("required");
                                //const ribsanssymbole = ribfirst.replace(/^FR|^ES|^DE|^PLN|^HU|^USD/g, '');
                                var symboleRegex="";
                                liste.forEach(function(item){
                                    if (symboleRegex!="") {
                                    /* fiche 145 */
                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                    }else{
                                    /* fiche 145 */
                                    //symboleRegex=symboleRegex+"|^"+item['symboleRib'];
                                    symboleRegex=symboleRegex+"|^"+item['symbole_RIB'];
                                    }                                           
                                               
                                });
                                var reg = new RegExp(symboleRegex, "g");
                                const ribsanssymbole = ribfirst.replace(reg, '');
                                /* fiche 145 */
                                //$("#input-rib-paiement-tier").val(ribsanssymbole.substr(0,max_lengthRib));
                                $("#input-rib-paiement-tier").val(ribfirst);
                                $("#bicPaiementTier").val(dataTiers.bicPaiementFirst);
                                $("#name_bankPaiementTier").val(dataTiers.name_bankPaiementFirst);
                                /* fiche 145 */
                                $("#id_code_pays_tier").val(dataTiers.idcodepaysFirst);

                                $("#input-rib-paiement-tier").change();
                                if (ribUploadFirst!="") {                                           
                                    $.ajax({
                                        url:"<?php echo site_url('home/checkFileRib');?>",
                                        type:'POST',
                                        data:{'nomFile':ribUploadFirst},
                                        success: function(datas)
                                        {
                                            var result =JSON.parse(datas);console.log(result);
                                            if (result.result==false) {
                                                $('#new-rib-tier').prop( "checked", true );
                                                $("#input-rib-paiement-tier").attr("placeholder", "");
                                                $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                                $("#div-rib-to-dropbox-tier").show();
                                                $("#selectedfileRibtier").attr("required", "required");
                                                $("#input-rib-paiement-tier").val("");
                                                $("#bicPaiementTier").val("");
                                                $("#name_bankPaiementTier").val("");
                                                $("#label-upload-rib-tier").show();
                                                $("#selectedfileRibtier").show();
                                                $("#error-rib-tier").html("");
                                                $("#voir-rib-tier").css("display","none");                                                
                                                alert("<?php echo trans('ribnotfoundfirst') ;?>");                                                       
                                            }else{
                                                $("#voir-rib-tier").css("display","block");
                                                $("#voir-rib-tier").attr("href", "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+ribUploadFirst);
                                                
                                            }
                                        }
                                    });
                                }else{
                                    $('#new-rib-tier').prop( "checked", true );
                                    $("#input-rib-paiement-tier").attr("placeholder", "");
                                    $("#input-rib-paiement-tier").attr("maxlength", max_lengthRib);
                                    $("#div-rib-to-dropbox-tier").show();
                                    $("#selectedfileRibtier").attr("required", "required");
                                    $("#input-rib-paiement-tier").val("");
                                    $("#bicPaiementTier").val("");
                                    $("#name_bankPaiementTier").val("");
                                    $("#label-upload-rib-tier").show();
                                    $("#selectedfileRibtier").show();
                                    $("#error-rib-tier").html("");
                                    $("#voir-rib-tier").css("display","none");                                    
                                    alert("<?php echo trans('ribnotfoundfirst') ;?>");
                                }
                            }else{
                                $("#div-rib-to-dropbox-tier").show();
                                $("#selectedfileRibtier").attr("required", "required");
                                $("#input-rib-paiement-tier").val("");
                                $("#bicPaiementTier").val("");
                                $("#name_bankPaiementTier").val("");
                            }
                            $("#label-upload-rib-tier").show();
                            $("#selectedfileRibtier").show();
                            $("#error-rib-tier").html("");
                        }
                    }
                });
            }   
             
        }
         //controle sur affichage champ email
    
     function affichage()
    {
        divInfo = document.getElementById('idEmail');
        if (divInfo.style.display == 'none')
        divInfo.style.display = 'block';
        else
        divInfo.style.display = 'none';
    } 
    function insertAdresse(){
       var pays=$('#paysPaiementPatient').val();
       var ville=$('#villePaiementPatient').val();
       var rue=$('#ruePaiementPatient').val();
       $('#adresse-patient').val(rue+', '+ville+', '+pays);
   }
      //desactive input adresse add by Bruce 03052022   
    function DesactiverAdresse(active){	  
        document.getElementById("adresse-patient").disabled = active; 
            
    } 
    function insertAdresseTier(){
       var pays=$('#paysPaiementTier').val();
       var ville=$('#villePaiementTier').val();
       var rue=$('#ruePaiementTier').val();
       $('#adresse-tier').val(rue+', '+ville+', '+pays);
   }
      //desactive input adresse add by Bruce 03052022   
    function DesactiverAdresseTier(active){	  
        document.getElementById("adresse-tier").disabled = active; 
            
    } 
    function validationBic()
    {   
        var pays ="<?php echo $etudes->pays; ?>";
        
        //var max_lengthBic = "<//?php echo $etudes->nombreBic; ?>";
        /* fiche 145 */
        /* maxlengthBic = "< ?php echo $etudes->nombreBic; ?>"; */
        var paysConditions = <?php echo json_encode($paysConditions); ?>;
        var selectedId = document.getElementById('id_code_pays').value;
        var conditions = paysConditions[selectedId];
        
        // Si des conditions existent pour ce pays, utiliser la longueur du téléphone
        var maxlengthBic = (conditions && conditions.nombre_BIC)  ? conditions.nombre_BIC : "<?php echo $etudes->nombre_BIC; ?>";

        var ok = false;
        /*if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
            maxlengthBic=11;
        }*/
        if ($('#paiement-patient').prop('checked')) {
            var bicValue = $("#bicPaiementPatient").val();
            if (bicValue.length===parseInt(maxlengthBic)) {
                $("#error-bic-patient").css("display","none");
                $("#formSubmit").removeAttr("disabled");
                ok=true;
            }
        }
        /* fiche 145 */
        /* else{
            var bicValue = $("#bicPaiementTier").val();
            if (bicValue.length===parseInt(maxlengthBic)) {              
                $("#error-bic-tier").css("display","none");
                $("#formSubmit").removeAttr("disabled");             
                ok=true;
            }
        } */

        if (ok==false) {
            $("#formSubmit").attr("disabled", "disabled");
            if ($('#paiement-patient').prop('checked')) {
                $("#error-bic-patient").css("display","none");
                $("#error-bic-patient").css("display","block");
                const element = document.querySelector('#error-rib-patient');
                const elementbic = document.querySelector('#error-bic-patient');

                const display = element.style.display;
                if(display==="none"){
                    elementbic.setAttribute("class", "col-xs-offset-4");
                }else{
                    elementbic.setAttribute("class", "col-xs-4");
                }
             	//$("#error-bic-patient").html("<span style='color:red!important;'>< ?php echo trans('11bichiffres'); ?></span>");
                 $("#error-bic-patient").html("<span style='color:red!important;'><?php echo trans('nombrebic_error1') ; ?>"+" "+ maxlengthBic +" "+"<?php echo trans('nombrebic_error2') ; ?>"+" "+"</span>");
                    /* if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
             	    $("#error-bic-patient").html("<span style='color:red!important;'>< ?php echo trans('11bichiffres'); ?></span>");
                }else{                 
             	    $("#error-bic-patient").html("<span style='color:red!important;'>< ?php echo trans('8bichiffres'); ?></span>");
                }*/
               /* fiche 145 */
                /* }else{
                $("#error-bic-tier").css("display","none");
                $("#error-bic-tier").css("display","block");
                const element = document.querySelector('#error-rib-tier');
                const elementbic = document.querySelector('#error-bic-tier');

                const display = element.style.display;
                if(display==="none"){
                    elementbic.setAttribute("class", "col-xs-offset-4");
                }else{
                    elementbic.setAttribute("class", "col-xs-4");
                }
                $("#error-bic-tier").html("<span style='color:red!important;'><?php echo trans('nombrebic_error1') ; ?>"+" "+ maxlengthBic +" "+"<?php echo trans('nombrebic_error2') ; ?>"+" "+"</span>");
                  */
               /* if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
             	    $("#error-bic-tier").html("<span style='color:red!important;'>< ?php echo trans('11bichiffres'); ?></span>");
                }else{                  
             	    $("#error-bic-tier").html("<span style='color:red!important;'>< ?php echo trans('8bichiffres'); ?></span>");
                }*/
            }
            
        }
        return ok;
    }    
    

    /* fiche 145 */
    function validationBicTier()
    {   
        var pays ="<?php echo $etudes->pays; ?>";
        var paysConditions = <?php echo json_encode($paysConditions); ?>;
        var selectedIdTier = document.getElementById('id_code_pays_tier').value;
        var conditionsTier = paysConditions[selectedIdTier];
        
        // Si des conditions existent pour ce pays, utiliser la longueur du téléphone
        var maxlengthBic = (conditionsTier && conditionsTier.nombre_BIC)  ? conditionsTier.nombre_BIC : "<?php echo $etudes->nombre_BIC; ?>";

        var ok = false;
        if ($('#paiement-tier').prop('checked')) {
            var bicValue = $("#bicPaiementTier").val();
            if (bicValue.length===parseInt(maxlengthBic)) {              
                $("#error-bic-tier").css("display","none");
                $("#formSubmit").removeAttr("disabled");             
                ok=true;
            }

        }

        if (ok==false) {
            $("#formSubmit").attr("disabled", "disabled");
            if ($('#paiement-tier').prop('checked')) {
                $("#error-bic-tier").css("display","none");
                $("#error-bic-tier").css("display","block");
                const element = document.querySelector('#error-rib-tier');
                const elementbic = document.querySelector('#error-bic-tier');

                const display = element.style.display;
                if(display==="none"){
                    elementbic.setAttribute("class", "col-xs-offset-4");
                }else{
                    elementbic.setAttribute("class", "col-xs-4");
                }
                $("#error-bic-tier").html("<span style='color:red!important;'><?php echo trans('nombrebic_error1') ; ?>"+" "+ maxlengthBic +" "+"<?php echo trans('nombrebic_error2') ; ?>"+" "+"</span>");
                 
            }
            
        }
        return ok;
    }


    
    /* Faniry  param*/
    function natureselect(cnt){
        var select_nature= document.getElementById('selectNature-'+cnt);
        var valuecout = select_nature.value;
        var cout = select_nature.options[select_nature.selectedIndex].getAttribute('data-cout');
        /* fiche 170 */
        var ribObligatoire =select_nature.options[select_nature.selectedIndex].getAttribute('data-rib-obligatoire');
        ribObligatoire = parseInt(ribObligatoire) || 0;

        $('#cout-'+cnt).val(parseFloat(cout));
        /* fiche 170 */
        toggleRibPatientBlock();
        console.log(valuecout);
        console.log(cout);
        console.log("ribObligatoire :", ribObligatoire);
        spMontantTotal();
        gestionJustificatif(cnt);
        /* fiche 102 */
            if (valuecout !== "19" && valuecout !== "18" && valuecout !== "27") {
            selectedNature = null; 
                } else {
                    selectedNature = valuecout; 
                }
            console.log("Nature sélectionnée :", valuecout);
                
                /* fiche 104 */
                var useTypeVisite = select_nature.options[select_nature.selectedIndex].getAttribute('data-usetype-visite');
                console.log("useTypeVisite :", useTypeVisite);
                    var idEtudes= "<?php echo $etudes->id?>";
                    if (useTypeVisite == 1) {
                        $('#type-visite-container-' + cnt).show(); // Affiche le conteneur
                        $('#cout-' + cnt ).val("0");
                            $.ajax({
                                type: 'POST',
                                url: "<?php echo site_url('dashboard/getTypeVisites'); ?>",
                                data: { idNature: valuecout, idEtudes: idEtudes },
                                success: function(response) {
                                    var typeVisites = JSON.parse(response);
                                    var typeVisiteSelect = $('#type-visite-' + cnt);
                                    typeVisiteSelect.empty(); // Vider les anciennes options
                                    typeVisiteSelect.append('<option value=""><?php echo trans('please_make_choice'); ?></option>');
                                    // Ajouter les nouvelles options
                                        typeVisites.forEach(function(type) {
                                            var conditionSymbol = type.symbole === '?' ? '≠' : type.symbole;
                                            typeVisiteSelect.append('<option value="' + type.id + '" data-cout="' 
                                                                        + type.cout + '" data-condition="' + conditionSymbol  + '">' + type.nomVisite + '</option>');
                                        });
                                    // Ajouter un gestionnaire de changement pour le type de visite
                                        typeVisiteSelect.off('change').on('change', function() {
                                            var selectedOption = $(this).find(':selected');
                                            var typeVisiteCout = selectedOption.data('cout'); // Récupère le coût du type de visite
                                            $('#cout-' + cnt).val(parseFloat(typeVisiteCout)); // Met à jour le coût
                                            console.log("Type de visite sélectionné - Cout:", typeVisiteCout);
                                            gestionJustificatif(cnt);
                                            spMontantTotal();
                                        });
                                },
                                error: function() {
                                    console.error("Erreur lors du chargement des types de visites.");
                                }
                            });
                    } else {
                        $('#type-visite-container-' + cnt).hide(); // Masque le conteneur
                        $('#type-visite-' + cnt).val(""); // Réinitialise la sélection si masqué
                    }
                    /* fiche 104 */
    }
    function gestionJustificatif(cnt) {
    var select_nature = document.getElementById('selectNature-' + cnt);
    var condition = select_nature.options[select_nature.selectedIndex].getAttribute('data-condition');
    //var justificatifDiv = document.querySelector('.classe_demande_justificatif' + cnt);
    var coutInput = document.getElementById('cout-' + cnt);
    var valeurCout = parseFloat(coutInput.value);  // Obtenir la valeur actuelle à l'intérieur de la fonction

    var seuilCout = parseFloat(select_nature.options[select_nature.selectedIndex].getAttribute('data-cout'));    
        /* fiche 104 */
        var select_typeVisite = document.getElementById('type-visite-' + cnt);
        // Si un type de visite est sélectionné, utiliser ses données
        if (select_typeVisite && select_typeVisite.value) {
            var selectedTypeVisite = select_typeVisite.options[select_typeVisite.selectedIndex];
            condition = selectedTypeVisite.getAttribute('data-condition');
            seuilCout = parseFloat(selectedTypeVisite.getAttribute('data-cout'));
        }
        /* fiche 104 */ 

    var nature = select_nature.options[select_nature.selectedIndex].value;
    //console.log('cout: ',valeurCout);
    //console.log(justificatifDiv);
    
    setTimeout(() => {           
    if (condition === '>=') {
        if (parseFloat(seuilCout) <= parseFloat(valeurCout)) {
            if(nature =="19" || nature == "18" || nature == "27")
            {
                $(".vehicule-particuliercarte-grise-" + cnt).show();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif"+ cnt).hide();
            }else{
                $(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                
                    $('#selectedfile-' + cnt).attr('required','required');
                }else{
                    $('#selectedfile-' + cnt).removeAttr('required');
                }
                $( ".classe_demande_justificatif" + cnt).css("display","block");
            }
            $(".attachment-required-" + cnt).val(1);
        } else {
            if(nature =="19" || nature == "18" || nature == "27")
            {
                //$(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif"+ cnt).hide();
            }else{
                //$(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif" + cnt).css("display","none");
            }
            $(".attachment-required-" + cnt).val(0);
        }                     
                            
    } else if (condition === '>') {
        if (parseFloat(seuilCout) < parseFloat(valeurCout)) {
            if(nature =="19" || nature == "18" || nature == "27")
            {
                $(".vehicule-particuliercarte-grise-" + cnt).show();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif"+ cnt).hide();
            }else{
                $(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                
                    $('#selectedfile-' + cnt).attr('required','required');
                }else{
                    $('#selectedfile-' + cnt).removeAttr('required');
                }
                $( ".classe_demande_justificatif" + cnt).css("display","block");
            }
            $(".attachment-required-" + cnt).val(1);
        } else {
            if(nature =="19" || nature == "18" || nature == "27")
            {
                //$(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif"+ cnt).hide();
            }else{
                //$(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif" + cnt).css("display","none");
            }
            $(".attachment-required-" + cnt).val(0);
        }                     
    } else if (condition === '<') {
        if (parseFloat(seuilCout) > parseFloat(valeurCout)) {
            if(nature =="19" || nature == "18" || nature == "27")
            {
                $(".vehicule-particuliercarte-grise-" + cnt).show();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif"+ cnt).hide();
            }else{console.log('na');
                $(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                
                    $('#selectedfile-' + cnt).attr('required','required');
                }else{
                    $('#selectedfile-' + cnt).removeAttr('required');
                }
                $( ".classe_demande_justificatif" + cnt).css("display","block");
            }
            $(".attachment-required-" + cnt).val(1);
        } else {
            if(nature =="19" || nature == "18" || nature == "27")
            {
                //$(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif"+ cnt).hide();
            }else{
                //$(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif" + cnt).css("display","none");
            }
            $(".attachment-required-" + cnt).val(0);
        }                     
    } else if (condition === '<=') {
        if (parseFloat(seuilCout) >= parseFloat(valeurCout)) {
            if(nature =="19" || nature == "18" || nature == "27")
            {
                $(".vehicule-particuliercarte-grise-" + cnt).show();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif"+ cnt).hide();
            }else{
                $(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                
                    $('#selectedfile-' + cnt).attr('required','required');
                }else{
                    $('#selectedfile-' + cnt).removeAttr('required');
                }
                $( ".classe_demande_justificatif" + cnt).css("display","block");
            }
            $(".attachment-required-" + cnt).val(1);
        } else {
            if(nature =="19" || nature == "18" || nature == "27")
            {
                //$(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif"+ cnt).hide();
            }else{
                //$(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif" + cnt).css("display","none");
            }
            $(".attachment-required-" + cnt).val(0);
        }                      
    }else if (condition === '≠') {
        if (parseFloat(seuilCout) != parseFloat(valeurCout)) {
            if(nature =="19" || nature == "18" || nature == "27")
            {
                $(".vehicule-particuliercarte-grise-" + cnt).show();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif"+ cnt).hide();
            }else{
                $(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                
                    $('#selectedfile-' + cnt).attr('required','required');
                }else{
                    $('#selectedfile-' + cnt).removeAttr('required');
                }
                $( ".classe_demande_justificatif" + cnt).css("display","block");
            }
            $(".attachment-required-" + cnt).val(1);
        } else {
            if(nature =="19" || nature == "18" || nature == "27")
            {
                //$(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                }
                 $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif"+ cnt).hide();
            }else{
                //$(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif" + cnt).css("display","none");
            }
            $(".attachment-required-" + cnt).val(0);
        }
    } else if (condition === 'obligatoire') {
        if(nature =="19" || nature == "18" || nature == "27")
            {
                $(".vehicule-particuliercarte-grise-" + cnt).show();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).attr('required', 'required'); 
                    $('#justificatifTotal').removeAttr('required');
                }
                $('#selectedfile-' + cnt).removeAttr('required');
                $( ".classe_demande_justificatif"+ cnt).hide();
            }else{
                $(".vehicule-particulier-" + cnt).hide();
                $(".vehicule-particuliercarte-grise-" + cnt).hide();
                if ($('#justificatifTotal').val() == ""){
                    $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#justificatifTotal').removeAttr('required');                
                    $('#selectedfile-' + cnt).attr('required','required');
                }else{
                    $('#selectedfile-' + cnt).removeAttr('required');
                }
                $( ".classe_demande_justificatif" + cnt).css("display","block");
            }
            $(".attachment-required-" + cnt).val(1);
    } else if (condition === 'sans') {
        if(nature =="19" || nature == "18" || nature == "27")
        {
            //$(".vehicule-particulier-" + cnt).hide();
            $(".vehicule-particuliercarte-grise-" + cnt).hide();
            if ($('#justificatifTotal').val() == ""){
                $('#selectedfilegrise-' + cnt).removeAttr('required');
                $('#justificatifTotal').removeAttr('required');
            }
            $('#selectedfile-' + cnt).removeAttr('required');
            $( ".classe_demande_justificatif"+ cnt).hide();
        }else{
            //$(".vehicule-particulier-" + cnt).hide();
            $(".vehicule-particuliercarte-grise-" + cnt).hide();
            if ($('#justificatifTotal').val() == ""){
                $('#selectedfilegrise-' + cnt).removeAttr('required');                	
                $('#distance-shown-' + cnt).removeAttr('required');
                $('#justificatifTotal').removeAttr('required');
            }
            $('#selectedfile-' + cnt).removeAttr('required');
            $( ".classe_demande_justificatif" + cnt).css("display","none");
        }
        $(".attachment-required-" + cnt).val(0);
    }  },1000);  
}

/* Faniry  param*/


    function validate_standart(error_label,champ)
    {
        var ok = false;        
        
        if ($('#'+champ).val()!=''){

            $("#"+error_label).html("");
            $("#formSubmit").removeAttr("disabled");
            ok = true;

        }else{
            console.log(error_label);
            $("#"+error_label).html("<?php echo trans('error-champ-vide') ?>");
            $("#formSubmit").attr("disabled", "disabled");
            ok = false;
        }
       
		return ok;
    }
    
    function validate_condition_generale(error_label,champ)
    {
        var ok = false;        
            console.log($('#'+champ).prop('checked'));
        if ($('#'+champ).prop('checked')){

            $("#"+error_label).html("");
            $("#formSubmit").removeAttr("disabled");
            ok = true;

        }else{
            console.log('er');
            $("#"+error_label).html("<?php echo trans('error-champ-vide') ?>");
            $("#formSubmit").attr("disabled", "disabled");
            ok = false;
        }
		return ok;
    }

    /* fiche 145 */
    function syncRibPatientHidden() {
        var ribVisible = document.getElementById("input-rib-paiement-patient");
        var ribHidden = document.getElementById("rib-hidden-value-patient");

        if (!ribVisible || !ribHidden) return;

        ribHidden.value = ribVisible.value || "";
    }

    /* fiche 145 */
    function syncRibTierHidden() {
        var ribVisible = document.getElementById("input-rib-paiement-tier");
        var ribHidden = document.getElementById("rib-hidden-value-tier");

        if (!ribVisible || !ribHidden) return;

        ribHidden.value = ribVisible.value || "";
    }

    document.addEventListener("DOMContentLoaded", function () {
        var ribVisible = document.getElementById("input-rib-paiement-patient");
        const ribTierVisible = document.getElementById("input-rib-paiement-tier");
        if (!ribPatientVisible || !ribTierVisible) {
            console.error("ribPatientVisible ou ribTierVisible est null")
        }
        
        // au chargement
        syncRibPatientHidden();

        // si l'utilisateur modifie le RIB
        ribPatientVisible.addEventListener("input", syncRibPatientHidden);
        ribTierVisible.addEventListener("change", syncRibPatientHidden);
        ribTierVisible.addEventListener("input", syncRibTierHidden);
        ribTierVisible.addEventListener("change", syncRibTierHidden);
    });
       
    </script>
    
	<script src="<?= base_url("assets/js/domain/demands/create/index.js") ?>" type="module"></script>

    <!-- fiche 170 -->
    <script>
        function isRibHiddenByNature() {
            var hideBlock = false;

            $('.nature-depense').each(function () {
                var selectedOption = this.options[this.selectedIndex];
                if (!selectedOption || !selectedOption.value) {
                    return;
                }

                var ribObligatoire = parseInt(selectedOption.getAttribute('data-rib-obligatoire')) || 0;

                // Garde ici la règle que TU veux
                // Si tu veux cacher quand ribObligatoire == 0, laisse comme ça
                if (ribObligatoire === 0) {
                    hideBlock = true;
                    return false;
                }

                // Si finalement ta vraie règle est l'inverse, remplace par :
                // if (ribObligatoire === 1) { ... }
            });

            return hideBlock;
        }

        function toggleRibPatientBlock() {

            $('#rib-hidden-by-nature').val(hideBlock ? '1' : '0');

            var hideBlock = isRibHiddenByNature();

            if (hideBlock) {
                $('#bloc-rib-patient').hide();
                $('#bloc-rib-tier').hide();

                // Patient
                $('#first-demand-patient, #new-rib-patient, #ancient-rib-patient').prop('disabled', true);
                $('#rib-to-dropbox-patient, #selectedfileRib, #getfilesRib, #name_bankPaiementPatient, #input-rib-paiement-patient, #bicPaiementPatient, #id_code_pays, #rib-hidden-value-patient, #bic-hidden-value-patient, #name_bank-hidden-value-patient, #ribUpload, #nouveau-ribUpload')
                    .prop('disabled', true)
                    .removeAttr('required');

                // Tier
                $('#first-demand-tier, #new-rib-tier, #ancient-rib-tier').prop('disabled', true);
                $('#rib-to-dropbox-tier, #selectedfileRibtier, #getfilestier, #name_bankPaiementTier, #input-rib-paiement-tier, #bicPaiementTier, #id_code_pays_tier, #rib-hidden-value-tier, #bic-hidden-value-tier, #name_bank-hidden-value-tier')
                    .prop('disabled', true)
                    .removeAttr('required');

                $('#error-selectedfileRib, #error-name_bankPaiementPatient, #error-rib-patient, #error-bic-patient').html('');
                $('#error-selectedfileRibtier, #error-name_bankPaiementTier, #error-rib-tier, #error-bic-tier').html('');
            } else {
                $('#bloc-rib-patient').show();
                $('#bloc-rib-tier').show();

                // Patient
                $('#first-demand-patient, #new-rib-patient, #ancient-rib-patient').prop('disabled', false);
                $('#rib-to-dropbox-patient, #selectedfileRib, #getfilesRib, #name_bankPaiementPatient, #input-rib-paiement-patient, #bicPaiementPatient, #id_code_pays, #rib-hidden-value-patient, #bic-hidden-value-patient, #name_bank-hidden-value-patient, #ribUpload, #nouveau-ribUpload')
                    .prop('disabled', false);

                // Tier
                $('#first-demand-tier, #new-rib-tier, #ancient-rib-tier').prop('disabled', false);
                $('#rib-to-dropbox-tier, #selectedfileRibtier, #getfilestier, #name_bankPaiementTier, #input-rib-paiement-tier, #bicPaiementTier, #id_code_pays_tier, #rib-hidden-value-tier, #bic-hidden-value-tier, #name_bank-hidden-value-tier')
                    .prop('disabled', false);

                // Champs RIB principaux à remettre requis
                $('#name_bankPaiementPatient, #input-rib-paiement-patient, #bicPaiementPatient, #id_code_pays').attr('required', 'required');
                $('#name_bankPaiementTier, #input-rib-paiement-tier, #bicPaiementTier, #id_code_pays_tier').attr('required', 'required');
            }
        }

        $(document).ready(function () {
            toggleRibPatientBlock();
        });
    </script> 
</body>

</html>
