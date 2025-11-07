<!-- Budget footer -->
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

    function validate_standart(error_label, champ) {
        var ok = false;
        if ($('#' + champ).val() != '') {
            $("#" + error_label).html("");
            ok = true;
        } else {
            $("#" + error_label).html("<?php echo trans('error-champ-vide') ?>");
            ok = false;
        }
        return ok;
    }

    function getfiles(cnt, justificatif) {
        if (cnt > 0) {
            document.getElementById(justificatif + cnt).click();
        } else {
            document.getElementById(justificatif).click();
        }

    }

    function getFileInfo(cnt, selectfile_id, justificatif) {

        var fileInput = document.getElementById(justificatif);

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
                console.log(message);
            }
        } else {
            if (fileInput.value == "") {
                message += "Please browse for one or more files.";
                message += "<br />Use the Control or Shift key for multiple selection.";
            } else {
                message += "Your browser doesn't support the files property!";
                message += "<br />The path of the selected file: " + fileInput.value;
            }
        }
        //alert(message);
        document.getElementById(selectfile_id).value = message;

        if ($("#justificatifChangeOrder_to_dropbox").val() != "") {

            validate_proof_files("#justificatifChangeOrder_to_dropbox", "#label-upload-justificatifChangeOrder", '#formSubmit', $("#selectedfilesChangeOrder").val(), 2000000);

        }
    }
    //jQuery form validation function for the proof files (justificatif et RIB)
    function validate_proof_files(input_id, label_id, input_submit, label_text, taill) {
        var data_image = $(input_id).prop('files');
        if (data_image) {
            if (data_image.length != 0) {

                var size = data_image[0]["size"];
                var type = data_image[0]["type"];
                var txt_taill = taill / 1000000;
                //The file needs to be an image or a pdf and the size needs to be less than 8MB
                //alert(type);
                if (type != "image/jpg" && type != "image/jpeg" && type != "image/png" && type != "image/gif" && type != "application/pdf" || size > taill) {
                    $(label_id).addClass("justificatif-error");
                    $(label_id).html("<i class='fa fa-warning'></i> <?php echo trans('proofs_msg') ?>" + txt_taill + "MB");
                    $(input_submit).attr("disabled", "disabled");

                    return false;
                } else {
                    $(label_id).removeClass("justificatif-error");
                    // alert(label_text);
                    $(label_id).html('<span style="color:#157095 ;">' + label_text + '</span>');
                    $(input_submit).removeAttr("disabled");

                    return true;
                }
            } else {
                $(label_id).addClass("justificatif-error");
                $(label_id).html("<?php echo trans('error-champ-vide') ?>");
                return false;
            }
        } else {
            $(label_id).addClass("justificatif-error");
            $(label_id).html("<?php echo trans('error-champ-vide') ?>");
            return false;
        }
    }

    function activationFile(activation) {
        $("#selectedfilesChangeOrder").prop("disabled", activation);
    }
</script>
<script type="module" src="<?= site_url('assets/js/admin/budget/edit.js'); ?>"></script>
</html>