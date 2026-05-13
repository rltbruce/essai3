<?php $this->load->view('header'); ?>
<?php $user_role = $user["role"]; 

$disabled = "";
if(!in_array($user_role, ["administrator", "checker"])):
$disabled = "disabled='disabled'";
endif;
?>
<script>
 function get_lat_and_long(input_id, input_target){
            var the_input = document.getElementById(input_id);
            autocomplete = new google.maps.places.Autocomplete(the_input);
            google.maps.event.addListener(autocomplete, "place_changed", function(){
                var place = autocomplete.getPlace();
            });
        }

	//Redirect to https POUR TEST 
		if (location.protocol != 'https:')
		{
 			location.href = 'https:' + window.location.href.substring(window.location.protocol.length);	
		}
		
		//Calcul Kilometrage
		function showVehicleDistance(cnt)
		{			
			var select_value = document.getElementById('nature-' + cnt);

			var nature = select_value.options[select_value.selectedIndex].value;
			//alert(nature);
			if(nature =="19" || nature == "18")
			{
				$(".vehicule-particulier-" + cnt).show();
				$('#lieu-depart-' + cnt).attr('required', 'required');
				$('#lieu-depart-' + cnt).val('');
				$('#lieu-arrivee-' + cnt).attr('required', 'required');
				$('#lieu-arrivee-' + cnt).val('');
                                $('#carte-grise-' + cnt).attr('required', 'required');
                                $( "input[name='depenses_justificatif']").removeAttr('required');
                                $( ".classe_demande_justificatif"+ cnt).hide();
                                $( "#class_justificati_total").hide();
                                
                                $( "#custom_span_ttc"+cnt).hide();
                               // $( "#id-cout-"+cnt).attr('disabled',true);
                                
			}
			else
			{
				$(".vehicule-particulier-" + cnt).hide();
				$('#lieu-depart-' + cnt).removeAttr('required');
				$('#lieu-arrivee-' + cnt).removeAttr('required');
                                $('#carte-grise-' + cnt).removeAttr('required');
                                $( "input[name='depenses_justificatif']").attr('required','required');
                                $( ".classe_demande_justificatif" + cnt).css("display","block");
                                $( "#class_justificati_total").css('display','block');
                                $( "#custom_span_ttc"+cnt).show();
                                $( "#id-cout-"+cnt).attr('disabled',false);
                                $( "#id-cout-"+cnt).val(0);
			} 
		}
        
        
        // get ville and postal code
        function get_lat_and_long(input_id, input_target){
            var the_input = document.getElementById(input_id);
            autocomplete = new google.maps.places.Autocomplete(the_input);
            google.maps.event.addListener(autocomplete, "place_changed", function(){
                var place = autocomplete.getPlace();
            });
        }
       
	   
	   
        //Get Latitude and Longitude
        function get_lat_lng(input_id, input_latitude_id, input_longitude_id)
        {
            var the_input = document.getElementById(input_id);

            autocomplete = new google.maps.places.Autocomplete(the_input, {types:["geocode"]});

            google.maps.event.addListener(autocomplete, "place_changed", function(){
                var place = autocomplete.getPlace();

                var latitude = place.geometry.location.lat();
                var longitude = place.geometry.location.lng();

                document.getElementById(input_latitude_id).value = latitude;
                document.getElementById(input_longitude_id).value = longitude;
            });
        }



        //Function for distance calculation
        function calcDistance(p1, p2)
        {
            return (google.maps.geometry.spherical.computeDistanceBetween(p1, p2) / 1000).toFixed(2);
        }
        

        //Show distance in km
        function show_distance(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km)
        {
            var depart = document.getElementById(input_depart).value;
            var arrivee = document.getElementById(input_arrivee).value;
			
            var departLat = document.getElementById(input_depart_lat).value;
            var departLng = document.getElementById(input_depart_lng).value;
			var arriveeLat = document.getElementById(input_arrivee_lat).value;
            var arriveeLng = document.getElementById(input_arrivee_lng).value;
            
            var p1 = new google.maps.LatLng(departLat, departLng);
            var p2 = new google.maps.LatLng(arriveeLat, arriveeLng);

            var distance = calcDistance(p1, p2);
            
            var val_nombre_chevaux = $("#"+nombre_chevaux).val();
            var id_cout = $("#"+id_cout);
            
            // 3 cv et moins
            if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV"))  && (parseFloat(distance) < 5000)){
                var calc_cout = parseFloat(distance)*0.456 ;
                //id_cout.val(calc_cout.toString().replace(/,/g, '.'));
                id_cout.val(calc_cout.toFixed(2));
                //alert(val_nombre_chevaux+" ----------- "+calc_cout.toFixed(2));
                //ton_chiffre.toFixed(2);
            }else if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                var calc_cout = (parseFloat(distance)*0.273) + 915 ;
                id_cout.val(calc_cout.toFixed(2));
            }else if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV")) && (parseFloat(distance) >= 20000)){
                var calc_cout = parseFloat(distance)*0.318;
                id_cout.val(calc_cout.toFixed(2));
            }
            
            // 4 cv
            if((val_nombre_chevaux === "4 CV")  && (parseFloat(distance) < 5000)){
                var calc_cout = parseFloat(distance)*0.523 ;
                id_cout.val(calc_cout.toFixed(2));
            }else if((val_nombre_chevaux === "4 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                var calc_cout = (parseFloat(distance)*0.294) + 1147 ;
                id_cout.val(calc_cout.toFixed(2));
            }else if((val_nombre_chevaux === "4 CV") && (parseFloat(distance) >= 20000)){
                var calc_cout = parseFloat(distance)*352;
                id_cout.val(calc_cout.toFixed(2));
            }
            
            // 5 CV
            if((val_nombre_chevaux === "5 CV")  && (parseFloat(distance) < 5000)){
                var calc_cout = parseFloat(distance)*0.548 ;
                id_cout.val(calc_cout.toFixed(2));
            }else if((val_nombre_chevaux === "5 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                var calc_cout = (parseFloat(distance)*0.308) + 1200 ;
                id_cout.val(calc_cout.toFixed(2));
            }else if((val_nombre_chevaux === "5 CV") && (parseFloat(distance) >= 20000)){
                var calc_cout = parseFloat(distance)*0.368;
                id_cout.val(calc_cout.toFixed(2));
            }
            
            // 6 CV
            if((val_nombre_chevaux === "6 CV")  && (parseFloat(distance) < 5000)){
                var calc_cout = parseFloat(distance)*0.574 ;
                id_cout.val(calc_cout.toFixed(2));
            }else if((val_nombre_chevaux === "6 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                var calc_cout = (parseFloat(distance)*0.323) + 1256 ;
                id_cout.val(calc_cout.toFixed(2));
            }else if((val_nombre_chevaux === "6 CV") && (parseFloat(distance) >= 20000)){
                var calc_cout = parseFloat(distance)*0.386;
                id_cout.val(calc_cout.toFixed(2));
            }
            
            
             // 7 CV et plus
            if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +"))  && (parseFloat(distance) < 5000))
            {
                var calc_cout = parseFloat(distance)*0.601 ;
                id_cout.val(calc_cout.toFixed(2));
            }
            else if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000))
            {
                var calc_cout = (parseFloat(distance)*0.34) + 1301 ;
                id_cout.val(calc_cout.toFixed(2));
            }
            else if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +")) && (parseFloat(distance) >= 20000))
            {
                var calc_cout = parseFloat(distance)*0.405;
                id_cout.val(calc_cout.toFixed(2));
            }
            
            
            if(depart != "" && arrivee != "")
            {
                document.getElementById(input_distance).value = distance + " km";
                document.getElementById(span_distance).value = distance + " km";
                document.getElementById(id_distance_km).value = distance;
            }
            id_cout.change();
        }
        
        //jQuery form validation for the telephones input
        function validate_telephone(id, label_error)
        {
            var telephone_value = $("#" + id).val();
            
            var is_telephone_numeric = $.isNumeric(telephone_value);
            var ok = false;
            if(telephone_value.length < 10 || is_telephone_numeric == false || telephone_value.length > 10)
            {
                if(telephone_value.length > 0)
                {
                    $("#" + label_error).html("<?php echo utf8_encode (trans('10chiffres')); ?>");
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
                    $("#" + label_error).html("<?php echo trans('chiffres'); ?>");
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
                $("#distance-shown-"+cnt).val("");
                $("#id-cout-"+cnt).val(0);
                $("#id-cout-"+cnt).change();
            }
           // alert($("#distance-shown-"+cnt).val());
        }
        
        function change_price(cnt){
            //alert('fesfsef');
            $('#row-'+cnt).remove();
            /*$("#id-cout-"+cnt).val(0);
            $("#id-cout-"+cnt).change();*/
        }
        
        function change_voiture_cv(distkm,valcv,id_cout){
            var val_cv = $("#"+valcv).val();
            var distance = $("#"+distkm).val();
            
            // moins de 3 CV
            if(((val_cv === "1 ou 2 CV") || (val_cv === "3 CV"))  && (parseFloat(distance) < 5000)){
                var calc_cout = parseFloat(distance)*0.456 ;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }else if(((val_cv === "1 ou 2 CV") || (val_cv === "3 CV")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                var calc_cout = (parseFloat(distance)*0.273) + 915 ;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }else if(((val_cv === "1 ou 2 CV") || (val_cv === "3 CV")) && (parseFloat(distance) >= 20000)){
                var calc_cout = parseFloat(distance)*0.318;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }
            
            // 4 cv
            if((val_cv === "4 CV")  && (parseFloat(distance) < 5000)){
                var calc_cout = parseFloat(distance)*0.523 ;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }else if((val_cv === "4 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                var calc_cout = (parseFloat(distance)*0.294) + 1147 ;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }else if((val_cv === "4 CV") && (parseFloat(distance) >= 20000)){
                var calc_cout = parseFloat(distance)*0.352;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }
            
            // 5 CV
            if((val_cv === "5 CV")  && (parseFloat(distance) < 5000)){
                var calc_cout = parseFloat(distance)*0.548 ;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }else if((val_cv === "5 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                var calc_cout = (parseFloat(distance)*0.308) + 12 ;00
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }else if((val_cv === "5 CV") && (parseFloat(distance) >= 20000)){
                var calc_cout = parseFloat(distance)*0.368;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }
            
            // 6 CV
            if((val_cv === "6 CV")  && (parseFloat(distance) < 5000)){
                var calc_cout = parseFloat(distance)*0.574 ;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }else if((val_cv === "6 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
                var calc_cout = (parseFloat(distance)*0.323) + 1256 ;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }else if((val_cv === "6 CV") && (parseFloat(distance) >= 20000)){
                var calc_cout = parseFloat(distance)*0.386;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }
            
            // 7 CV et plus
            if(((val_cv === "7 CV") || (val_cv === "8 CV") || (val_cv === "9 CV") || (val_cv === "10 CV") || (val_cv === "11 CV") || (val_cv === "12 CV") || (val_cv === "13 CV et +"))  && (parseFloat(distance) < 5000))
            {
                var calc_cout = parseFloat(distance)*0.601 ;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }
            else if(((val_cv === "7 CV") || (val_cv === "8 CV") || (val_cv === "9 CV") || (val_cv === "10 CV") || (val_cv === "11 CV") || (val_cv === "12 CV") || (val_cv === "13 CV et +")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000))
            {
                var calc_cout = (parseFloat(distance)*0.34) + 1301 ;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }
            else if(((val_cv === "7 CV") || (val_cv === "8 CV") || (val_cv === "9 CV") || (val_cv === "10 CV") || (val_cv === "11 CV") || (val_cv === "12 CV") || (val_cv === "13 CV et +")) && (parseFloat(distance) >= 20000))
            {
                var calc_cout = parseFloat(distance)*0.405;
                $("#"+id_cout).val(calc_cout.toFixed(2));
            }
            
            $("#"+id_cout).change();
        }
        
        //jQuery form validation for the emails input
        function validate_email(id, label_error)
        {
            var email_value = $("#" + id).val();
            var ok = false;
            var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
            
            if(!regex.test(email_value))
            {
				if(email_value.length > 0)
                {
					$("#" + label_error).html("Veuillez entrer une adresse email valide");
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
			return ok;
        }
        
        //jQuery form validation for the emails input
        function validate_rib(id,label_error,hidden_value)
        {
            var rib_value       = $("#" + id).val();
			//var is_rib_numeric  = $.isNumeric(rib_value);
			var ok = false;
			
            /*if ($('#ancient-rib-patient').prop('checked')){
                $("#error-rib-patient").hide();
                $("#formSubmit").removeAttr("disabled");
            }else{
                 $("#error-rib-patient").show();
            }*/
            
            if(rib_value.length === 5 ){
    					$("#" + hidden_value).val("FR"+rib_value);
                        $("#formSubmit").removeAttr("disabled");
                        $("#error-rib-patient").hide();
    					ok= true;
    				
            }
			if(rib_value.length === 25 ) {
                    $("#" + hidden_value).val("FR"+rib_value);
                    $("#formSubmit").removeAttr("disabled");
                    $("#error-rib-patient").hide();
					ok= true;
                 
            }
			if (ok == false	){
				
				$("#error-rib-patient").show();
				
             		 $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('25chiffres'); ?></span>");
				
              $("#formSubmit").attr("disabled", "disabled");
				
			} 
            
			return ok;
        }
        
		function confirmation() {
			

			var type_paiement = document.getElementsByName('paiement-destination') ;
			var valeur_choisie = 'PATIENT';
			for (i=0; i<type_paiement.length; i++)
			{
			     if ( type_paiement[i].checked )  { valeur_choisie =type_paiement[i].value ;  break; }

			}
			var resu = false;
			var resu1 = false;
			var resu2 = false;
			if (valeur_choisie == 'PATIENT'){
			
				resu = validate_email('email-patient', 'error-email-patient');
				resu1 =validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');
        		resu2 =validate_telephone('telephone-patient', 'error-telephone-patient');
			}else{
				resu = validate_email('email-tier', 'error-email-tier');
				resu1 = validate_rib('input-rib-paiement-tier','error-rib-tier','rib-hidden-value-tier');
        		resu2 = validate_telephone('telephone-tier', 'error-telephone-tier');
			}
			//alert (resu +','+resu1+','+resu2);
			if ((resu==false && resu1==false && resu2==false) || (resu==false || resu1==false || resu2==false)){
				alert ("<?php echo  trans('invalid_champ') ?>");
				
				return false;
			}else { 
		
				var text = "<?php echo  trans('swal_msg_proof_title') ?>"+" "+"<?php echo  trans('swal_msg_proof_content') ?>";
	
	   return confirm(text);
			}
		}
		
        function reinitialise_file(){
            $("#justificatif").val('');
            $( "#justificatif-total").removeAttr('disabled');
            $( "#justificatif-total").attr('required','required');
        }
        
        function reinitialise_file2(cnt){
            $('.custom_justificatif'+cnt).val('');
            $( "#justificatif-total").removeAttr('disabled');
            $( "#justificatif-total").attr('required','required');
        }
        
        function reinitialise_file3(){
            $("#justificatif-total").val('');
            $( "input[name='depenses_justificatif']").removeAttr('disabled');
            $( "input[name='depenses_justificatif']").attr('required','required');
        }
        
        function hide_extensionfr(id_pays_rib){
            $("#"+id_pays_rib).hide();
        }
        
        function show_extensionfr(id_pays_rib){
            $("#"+id_pays_rib).show();
        }

        
          
    </script>
<!-- Content Wrapper. Contains page content -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('verif_demand'); ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tab_1" data-toggle="tab"><?php echo trans('demand'); ?> N°<?php echo $demande->id; ?></a></li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
					
					<?php $msgConfirm_verifier = sprintf(trans('if_verif_request'), $demande->id); ?>
                     <?php $msgConfirm_reject = sprintf(trans('if_reject_request'), $demande->id); ?>
                    <form  onSubmit="return labo_action(<?php echo $demande->id; ?>,'<?php echo $msgConfirm_verifier; ?>','<?php echo $msgConfirm_reject; ?>');" action="" method="post" id="frmDemande" enctype="multipart/form-data" >
                        <?php if(!empty($demande->statut)): ?>
                                <div class="form-group">
                                    <label><b><?php echo trans('status_demand'); ?> : </b></label>
									<?php 
                                        switch ($demande->statut) {
                                            case 'NEW':
                                                echo trans('new_demande');
												if($demande->correction == "1"):
												echo " (".trans('CORRECTED')." ".trans('by')." ". trans('demandeur') ." "."</strong> </span>".trans('le')." <strong> ". $demande->dateTreatment ."</strong>".")";
												endif;
                                                break;
											case 'CORRECTED':
                                                echo trans('CORRECTED');
                                                break;
                                            case 'CHECKED':
                                                echo "<span> Vérifié par <strong> ". "Vérificateur" ." </strong> </span> le <strong> ". $demande->dateTreatment ."</strong>";
                                                break;
                                            case 'VALIDATED_PS':
                                               
                                                $dates       = new DateTime($demande->dateTreatment2);
                                                $resultNow   = $dates->format('d/m/Y');
                                                
                                                echo "Validé par <strong> Validateur </strong> le<strong> ". $resultNow ."</strong>";
                                                break;
                                            case 'PENDING_LABO': 
                                                echo trans('pend_valid_labo');
                                                break;
                                            case 'VALIDATED_LABO' : 
                                                echo trans('validated_by_labo') ;
                                                break;
                                            case 'PAID' : 
                                                echo trans('paied_by_labo') ;
                                                break;
                                            case 'REJECTED' : 
                                                echo trans('rejected_demand') ;
                                                break;
                                        }
                                    ?>
                                </div> 
                            <?php endif; ?>

                            <?php if(!empty($demande->statut)): ?>
                                <div class="form-group">
                                    <label><b><?php echo trans('receipt_date_demand'); ?>  : </b></label><?php 
										
                                    echo $demande->dateTreatment;
										 ?>
                                </div> 
                            <?php endif; ?>
                        </br>
						<div class="col-xs-6">
						<U><b><?php echo trans('demandeur'); ?></b></U></br>
						<div class="form-group">
                            <label><b><?php echo trans('name'); ?></b></label>
							<input disabled  type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)" 
							name="nom" value="<?php echo $demande->nomDemandeur; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div>
                        
			<div class="form-group">
                            <label><b><?php echo trans('firstname'); ?></b></label>
                            <input disabled  type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
							name="prenom" value="<?php echo $demande->prenomDemandeur; ?>" class="form-control"  <?php echo $disabled; ?>/>
                        </div></div>
						<div class="col-xs-6">
						<U><b><?php echo "Patient"; ?></b></U></br>
						<div class="form-group">
                            <label><b><?php echo trans('name'); ?></b></label>
							<input disabled  type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)" 
							name="nom_patient" value="<?php $demande->nom; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div>
                        
			<div class="form-group">
                            <label><b><?php echo trans('firstname'); ?></b></label>
                            <input disabled  type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
							name="prenom_patient" value="<?php $demande->prenom; ?>" class="form-control"  <?php echo $disabled; ?>/>
                        </div></div></br>
						
			
						<U><b><?php echo utf8_encode(trans('beneficiaire')). "/".trans('paiement'); ?></b></U></br>
						
						
			<div class="form-group">
                            <label><b><?php echo trans('type_paiement'); ?></b></label>
                            <select class="form-control" name="typePaiement" required <?php echo $disabled; ?>>
                                    <option value="PATIENT" <?php if($demande->typePaiement == "PATIENT"){ echo "selected"; } ?>>Patient</option>
                                    <option value="TIER" <?php if($demande->typePaiement == "TIER"){ echo "selected"; } ?>><?php echo trans('tiers'); ?></option>
                            </select>
                        </div>
						
			<div class="form-group">
                            <label><b><?php echo trans('payment_name'); ?></b></label>
                            <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
							name="nomPaiement" value="<?php echo $demande->nomPaiement; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div>
									
			<div class="form-group">
                            <label><b><?php echo trans('payment_email'); ?></b></label>
                            <input type="email" name="emailPaiement" id="email-patient" value="<?php echo $demande->emailPaiement; ?>" class="form-control" onchange="javascript:validate_email('email-patient', 'error-email-patient')" <?php echo $disabled; ?>/>
							<div id="error-email-patient" class="email-error"></div></div>
						
			<div class="form-group">
                            <label><b><?php echo trans('payment_phone'); ?></b></label>
                            <input type="text" class="form-control" <?php echo $disabled; ?> id="telephone-patient"  maxlength="10" name="telephonePaiement" placeholder="" value="<?php echo $demande->telephonePaiement; ?>"
									onkeypress="return (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validate_telephone('telephone-patient', 'error-telephone-patient')">
                                    <div id="error-telephone-patient" class="telephone-error"></div>
                        </div>
						
			<div class="form-group">
                            <label><b><?php echo trans('payment_address'); ?></b></label>
                            <input type="text" onclick="javascript:get_lat_and_long('adressePaiement', '');"
							name="adressePaiement" id="adressePaiement" value="<?php
                                                $AdressePatient = $demande->adressePatient;
                                                $AdresseTier = $demande->adresseTier;
                                                echo !empty($AdressePatient) ? $AdressePatient: $AdresseTier;
                                                ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div></br>		
			<fieldset>
                            <div class="form-group">
                                
                                <div id="depensesRow">
                                            <?php
                                            for($cnt = 1; $cnt < 2; $cnt++) : ?>
                                                <div class="row rowDep" >
                                                    <div class="col-xs-4">
                                                        <label><b><?php echo trans('nature_of_expense'); ?></b></label>
                                                        
														<select class="form-control" id="nature-<?php echo $cnt; ?>" name="nature" onchange="javascript:showVehicleDistance('<?php echo $cnt; ?>');" required <?php echo $disabled; ?>
                                    <?php foreach($nature as $nd => $value) : ?>
                                    <option <?php if($value["id"] == $demande->idNature) : ?>selected="selected"<?php endif; ?> value="<?php echo $value["id"]; ?>"><?php echo trans($value["code"]); ?></option>
                                    <?php endforeach; ?>
                            </select>

                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-vehicule-<?php echo $cnt; ?>">
                                                            <label for="list-chevaux-<?php echo $cnt; ?>">Choisir le nombre de chevaux</label>

                                                            <select class="form-control" name="nb_cv" id="list-chevaux-<?php echo $cnt; ?>" onchange="javascript:change_voiture_cv('distance-without-km-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>')">
                                                                    <option value="1 ou 2 CV">1 ou 2 CV</option>
                                                                    <option value="3 CV">3 CV</option>
                                                                    <option value="4 CV">4 CV</option>
                                                                    <option value="5 CV">5 CV</option>
                                                                    <option value="6 CV">6 CV</option>
                                                                    <option value="7 CV">7 CV</option>
                                                                    <option value="8 CV">8 CV</option>
                                                                    <option value="9 CV">9 CV</option>
                                                                    <option value="10 CV">10 CV</option>
                                                                    <option value="11 CV">11 CV</option>
                                                                    <option value="12 CV">12 CV</option>
                                                                    <option value="13 CV et +">13 CV et +</option>
                                                            </select>
                                                        </div>
														
															
                                                       <!--  <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>">
                                                            <label for="carte-grise" id="label-carte-grise">Carte grise <span style="color:red;">*</span></label>
                                                            <input class="carte-grise" id="carte-grise-<?php echo $cnt; ?>" type="file" name="depenses[<?php echo $cnt; ?>][carte_grise]" onchange="javascript:validate_proof_files('<?php echo $cnt; ?>');" required>  
                                                        </div>-->
                                                    </div>
                                                 
                                                   
                                                    <div class="col-xs-4">
                                                        <label><?php echo trans('date_visit');?> <span ;style="color:red;">*</span></label>
                                                        <div class="input-group date" style="width:50%">
                                                                <div class="input-group-addon">
                                                                        <i class="fa fa-calendar"></i>
                                                                </div>

                                                                <input type="text" value="<?php echo $demande->date; ?>" class="form-control pull-right datepicker" id="" name="date" autocomplete="off" required <?php echo $disabled; ?>>
                                                        </div>


                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-depart-<?php echo $cnt; ?>">
                                                                <label for="lieu-depart-<?php echo $cnt; ?>">Lieu de départ <span style="color:red;">*</span></label>
                                                                <input type="text" class="form-control input-depart" id="lieu-depart-<?php echo $cnt; ?>" name="lieu_depart" value=""
                                                                   onclick="javascript:get_lat_lng('lieu-depart-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>');"
                                                                   onchange="javascript:document.getElementById('lieu-arrivee-<?php echo $cnt; ?>').removeAttribute('disabled');">
                                                                <input id="departLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                <input id="departLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                        </div>

                                                       
                                                    </div>


                                                    <div class="col-xs-4">
                                                            <label><?php echo trans('total_cost_including_tax');?> <span style="color:red;" id='custom_span_ttc<?php echo $cnt; ?>'>*</span></label>
                                                            <div class="input-group" style="width:50%">
                                                                    <span class="input-group-addon" >€</span>
                                                                    <input type="number" step=".01" value="<?php echo $demande->cout; ?>" default="0"  class="form-control demande-cout" name="cout" autocomplete="off" id="id-cout-<?php echo $cnt; ?>" required onchange="javascript:recalculer(<?php echo $cnt;?>);" onfocus = "DesactiverCout(<?php echo $cnt; ?> ,true);"  onblur = "DesactiverCout(<?php echo $cnt; ?> ,false);" <?php echo $disabled; ?>>
                                                            		<input type="hidden" id="id-coutAncien-<?php echo $cnt; ?>">
                                                            </div>

                                                            <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-arrivee-<?php echo $cnt; ?>">
                                                                    <label for="lieu-arrivee-<?php echo $cnt; ?>">Lieu d'arrivée <span style="color:red;">*</span></label>
                                                                    <input type="text" class="form-control input-arrivee" id="lieu-arrivee-<?php echo $cnt; ?>" name="lieu_arrivee" value=""
                                                                            onclick="javascript:get_lat_lng('lieu-arrivee-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>');"
                                                                            onchange="javascript:hide_distance('<?php echo $cnt; ?>'); javascript:setTimeout(function(){ document.getElementById('calculate-<?php echo $cnt; ?>').click(); }, 2000);" disabled>
                                                                    <input id="arriveeLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                    <input id="arriveeLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                            </div>
                                                             <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-<?php echo $cnt; ?>" style="width:50%">
                                                                <label for="distance-<?php echo $cnt; ?>">Distance du trajet</label>
                                                                <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="distance_trajet" placeholder="km" value="" />
                                                                <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="" />
                                                                <input type="text" class="form-control" id="distance-shown-<?php echo $cnt; ?>" disabled />
                                                        	</div>
                                                    </div>


                                                <!--     <div class="col-xs-3 classe_demande_justificatif<?php echo $cnt; ?>">
                                                            <div class="form-group">
                                                                   <label for="justificatif" id="label-justificatif"><?php echo trans('proof');?></label>
                                                                    <input class="justificatif" id="justificatif" type="file" name="depenses_justificatif" required>
                                                                    <i class="fa fa-window-close text-danger cursor-pointer" onclick="javascript:reinitialise_file()" aria-hidden="true" style="float: right;margin-top: -18px;"></i>
                                                            </div>
                                                    </div> -->
                                                </div>
										
						<input style="visibility:hidden;" id="calculate-<?php echo $cnt; ?>" type="button" value="Calculer" onclick="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>');" />
                                    <?php 
                                    endfor; ?>
                                </div>
                                
                            </div>
							<input type="text" name="date" value="<?php echo $demande->date; ?>" class="form-control pull-right datepicker" <?php echo $disabled; ?>/>
                        
                        </div>            
			<div class="form-group">
                            <label><b><?php echo trans('total_cost_including_tax'); ?></b></label>
                            <input type="number" step=".01" name="cout" value="<?php echo $demande->cout; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div>
                        <?php $statutRib = trans($this->rib_status["first_demand"]);
                        if (!empty($demande->statusRIB)){
                            $statutRib =trans($this->rib_status[$demande->statusRIB]);
                        }
                        ?>
			<div class="form-group">
                            <label><b>RIB : <?php echo $statutRib; ?></b></label>
                            <!--<input type="text" name="statusRIB" value="" class="form-control" />-->
                        </div>
						
			<div class="form-group">
                            <label><b><?php echo trans('num_rib'); ?></b></label>
                            <input type="text" maxlength="25" onkeypress="return (event.charCode > 47 && event.charCode < 58)"
							name="ribPaiement" value="<?php echo $demande->ribPaiement; ?>" class="form-control" <?php echo $disabled; ?>/>
                        </div></br>	
                        <fieldset>
                            <div class="form-group">
                                <div class="row">
                                <div class="col-xs-3">
                                        <legend><?php echo trans('uploaded_rib'); ?></legend>
                                        <div>
											<?php 
												$filename = site_url('documents/rib/' . $demande->ribUpload);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf")
												{
													?>
														<iframe src="<?php echo site_url('documents/rib/' . $demande->ribUpload); ?>" width="150" height="150" align="middle" border-width:2px></iframe> <br/> <br/>
												        <p><a href="<?php echo site_url('documents/rib/' . $demande->ribUpload); ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
													<?php
												}
												else
												{
													?>
														<!--<img class="fit-image" id="zoom" alt="" src="<?php echo site_url('documents/rib/' . $demande->ribUpload); ?>" />-->
														<img class="fit-image" alt="" src="<?php echo site_url('documents/rib/' . $demande->ribUpload); ?>" />
													    <a href="<?php echo site_url('documents/rib/' . $demande->ribUpload); ?>" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                    <?php
												} 
											?>
												
				                        </div> 
										<div class="form-group">
                                        <label id="label-upload-rib-patient"><?php echo trans('upload_copie_RIB');?> </label>
                                        <input type="file" name="ribToDropboxPatient" id="rib-to-dropbox-patient" style="display:none" <?php echo $disabled; ?> />
										<input type="text" id="selectedfile" />
										<input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfile()" />
										</div>
                                    </div>
                                    <div class="col-xs-3">
                                       <legend><?php echo trans('proof_sent'); ?></legend>
                                        <div>
											<?php 
												$filename = site_url('documents/' . $demande->justificatif);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf")
												{
													?>
														<iframe src="<?php echo site_url('documents/' . $demande->justificatif); ?>" width="150" height="150" align="middle" border-width:2px></iframe> <br/> <br/><br/> <br/>
												        <p><a href="<?php echo site_url('documents/' . $demande->justificatif); ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
													<?php
												}
												else
												{
													?>
														<!--<img class="fit-image" id="zoom" alt="" src="<?php echo site_url('documents/' . $demande->justificatif); ?>" />-->
														<img class="fit-image" alt="" src="<?php echo site_url('documents/' . $demande->justificatif); ?>" />
													    <a href="<?php echo site_url('documents/' . $demande->justificatif); ?>" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                    <?php
												} 
											?>
											<div class="form-group">
                                                                    <!--<label for="justificatif-<?php //echo $cnt; ?>" id="label-justificatif-<?php //echo $cnt; ?>">Justificatif</label>-->
                                                                    <label for="justificatif" id="label-justificatif"><?php echo trans('proof');?></label>
                                                                    <!--<input class="justificatif" id="justificatif-<?php //echo $cnt; ?>" type="file" name="depenses_justificatif_<?php //echo $cnt; ?>" required>-->
                                                                    <input class="justificatif" id="justificatif" type="file" name="depenses_justificatif" style="display:none" <?php echo $disabled; ?>>
                                                                    <input type="text" id="selectedfiles" />
																	<input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfiles()" />
                                            </div>
				                        </div> 
                                    </div>
									
                                </div>
                            </div>
							<?php if(!empty($demandeinfo['description'])): ?>
							<div class="box-body no-padding">
                        </br>
							<legend><?php echo trans('story_change'); ?></legend>
                                <table class="table table-striped">
                                        <tr>
											
											<th>
                                                Action
                                            </th>
											<th>
                                                <?php echo trans('detail_action'); ?>
                                            </th>
											<th>
                                                <?php echo trans('commentary'); ?>
                                            </th>
											<th>
                                                <?php echo trans('date_action'); ?>
                                            </th>
											
                                            <th>
                                                <?php echo trans('user'); ?>
                                            </th>
                                           
										</tr>
                                        
                                            <?php foreach($detailsAudit as $audit): ?>
                                                <tr>
													
													<td>
													 <?php if ($audit->action=='CHECK_REQUEST') echo trans('CHECK_REQUEST');  
													 elseif ($audit->action=='VALIDATE_REQUEST') echo trans('VALIDATE_REQUEST'); 
													 elseif ($audit->action=='VALIDATE_LABO_REQUEST') echo trans('VALIDATE_LABO_REQUEST');
													 elseif ($audit->action=='REFUSE_REQUEST') echo trans('REFUSE_REQUEST');
													 elseif ($audit->action=='MODIFY_NEW_REQUEST') echo trans('MODIFY_NEW_REQUEST');
													 elseif ($audit->action=='MODIFY_VALID_REQUEST') echo trans('MODIFY_VALID_REQUEST');
													 elseif ($audit->action=='SEND_LABO_REQUEST') echo trans('SEND_LABO_REQUEST');
													 elseif ($audit->action=='ACCEPT_REMB_REQUEST') echo trans('ACCEPT_REMB_REQUEST');
													 elseif ($audit->action=='REFUSE_REMB_REQUEST') echo trans('REFUSE_REMB_REQUEST');
													 elseif ($audit->action=='REFUSE_CHECKED_REQUEST') echo trans('REFUSE_CHECKED_REQUEST');
													 elseif ($audit->action=='REFUSE_AFTER_CHECKED_REQUEST') echo trans('REFUSE_AFTER_CHECKED_REQUEST');
													 elseif ($audit->action=='WAITING_REQUEST') echo trans('WAITING_REQUEST');
													 elseif ($audit->action=='VALIDATE_MASSE_NEW_REQUEST') echo trans('VALIDATE_MASSE_NEW_REQUEST');
													 elseif ($audit->action=='REFUSE_MASSE_NEW_REQUEST') echo trans('REFUSE_MASSE_NEW_REQUEST');
													 elseif ($audit->action=='UPDATE_MASSE_WAITING_REQUEST') echo trans('UPDATE_MASSE_WAITING_REQUEST');
													?>
													</td>
													<td><?php echo $audit->description; ?></td>
													<td><?php echo $audit->verificatorComment." ".$audit->validatorLaboComment." ".$audit->validatorComment." ".$audit->payerComment; ?></td>
													<td><?php 
                                                        $dates       = new DateTime($audit->date_modif);
                                                        $resultNow   = $dates->format('d-m-Y H:i:s');
                                                        echo $resultNow; 
														?>
													</td>
													<td>
													<?php
													$ci = &get_instance();
													$ci->load->model('User');
													$usr = $ci->user->getById($audit->id_user);
													?>
													<?php echo $usr->nom." ".$usr->prenom;  ?></td>
                                                  
                                                    <!--td><?php //echo $audit->description;  ?></td-->
                                                    
                                                </tr>
                                            <?php endforeach; ?>
											</table>
                                
							</div>
							<?php endif;?></br>
                            <div class="form-group">
                            	<legend><?php echo trans('verification'); ?></legend>
                            	
                            	<div class="input-group">
                        			<input type="radio" name="statut" class="statut" id="verified" value="verified" required /><label class="radio-label"><?php echo trans('verified'); ?></label>
                        			<input type="radio" name="statut" class="statut" id="refused" value="refused" required /><label class="radio-label"><?php echo trans('refused'); ?></label>
                        		</div>
                        	</div>
                        	
                        	<div class="form-group">
                        		<div class="input-group">
                        			<label><?php echo trans('commentary'); ?> <span id="comment-requirement"></span></label>
                        		</div>
                        		
                        		<div class="input-group">
                        			<textarea name="verificatorComment" class="comment"></textarea>
                        		</div>
                        	</div>
                        </fieldset>
                        
                        <div class="form-group">
							
                            <a href="<?php echo site_url('dashboard') ?>" class="btn btn-primary"><?php echo trans('cancel'); ?></a>
                            <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('send'); ?>"/>
							
                        </div>
                    </form>
					 <a class="btn btn-primary" href="javascript:history.go(-1)"><?php echo trans('back'); ?></a>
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
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRA&libraries=places,geometry&sensor=true" async defer></script>
<script>
function getfile(){
    document.getElementById('rib-to-dropbox-patient').click();
    //document.getElementById('selectedfile').value=document.getElementById('rib-to-dropbox-patient').value
}
function getfiles(){
    document.getElementById('justificatif').click();
    //document.getElementById('selectedfiles').value=document.getElementById('justificatif').value
}
//Get Latitude and Longitude
function labo_action(validation_id,mess_verified,mess_refused)
{
	var mess ="";
	
        	if (document.getElementById('verified').checked == true){
        	mess = mess_verified;
        	}else{ 
            	mess = mess_refused;
        	}
        	
var resu = confirm(mess);
            return resu;
}

function get_lat_lng(input_id, input_latitude_id, input_longitude_id)
{
    var the_input = document.getElementById(input_id);

    autocomplete = new google.maps.places.Autocomplete(the_input, {types:["geocode"]});

    google.maps.event.addListener(autocomplete, "place_changed", function(){
        var place = autocomplete.getPlace();

        var latitude = place.geometry.location.lat();
        var longitude = place.geometry.location.lng();

        document.getElementById(input_latitude_id).value = latitude;
        document.getElementById(input_longitude_id).value = longitude;
    });
}
function change_cheveux(idselect){
    //alert($("#"+idselect).val());
}

function change_depense(naturedepense){
    var valdep = $("#"+naturedepense).val();
    if(valdep === "Véhicule Personnel - Aller" || valdep === "Véhicule Personnel - Retour"){
        $('#choixallerretour').show();
        
    }else{
        $('#choixallerretour').hide();
    }
}

//Function for distance calculation
function calcDistance(p1, p2)
{
    return (google.maps.geometry.spherical.computeDistanceBetween(p1, p2) / 1000).toFixed(2);
}


//Show distance in km
function show_distance(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km)
{
    var depart = document.getElementById(input_depart).value;
    var arrivee = document.getElementById(input_arrivee).value;

    var departLat = document.getElementById(input_depart_lat).value;
    var departLng = document.getElementById(input_depart_lng).value;
                var arriveeLat = document.getElementById(input_arrivee_lat).value;
    var arriveeLng = document.getElementById(input_arrivee_lng).value;

    var p1 = new google.maps.LatLng(departLat, departLng);
    var p2 = new google.maps.LatLng(arriveeLat, arriveeLng);

    var distance = calcDistance(p1, p2);

    var val_nombre_chevaux = $("#"+nombre_chevaux).val();
    var id_cout = $("#"+id_cout);

    // 3 cv et moins
    if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV"))  && (parseFloat(distance) < 5000)){
        var calc_cout = parseFloat(distance)*0.41 ;
        //id_cout.val(calc_cout.toString().replace(/,/g, '.'));
        id_cout.val(calc_cout.toFixed(2));
        //alert(val_nombre_chevaux+" ----------- "+calc_cout.toFixed(2));
        //ton_chiffre.toFixed(2);
    }else if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
        var calc_cout = (parseFloat(distance)*0.245) + 824 ;
        id_cout.val(calc_cout.toFixed(2));
    }else if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV")) && (parseFloat(distance) >= 20000)){
        var calc_cout = parseFloat(distance)*0.286;
        id_cout.val(calc_cout.toFixed(2));
    }

    // 4 cv
    if((val_nombre_chevaux === "4 CV")  && (parseFloat(distance) < 5000)){
        var calc_cout = parseFloat(distance)*0.493 ;
        id_cout.val(calc_cout.toFixed(2));
    }else if((val_nombre_chevaux === "4 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
        var calc_cout = (parseFloat(distance)*0.277) + 1082 ;
        id_cout.val(calc_cout.toFixed(2));
    }else if((val_nombre_chevaux === "4 CV") && (parseFloat(distance) >= 20000)){
        var calc_cout = parseFloat(distance)*0.332;
        id_cout.val(calc_cout.toFixed(2));
    }

    // 5 CV
    if((val_nombre_chevaux === "5 CV")  && (parseFloat(distance) < 5000)){
        var calc_cout = parseFloat(distance)*0.543 ;
        id_cout.val(calc_cout.toFixed(2));
    }else if((val_nombre_chevaux === "5 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
        var calc_cout = (parseFloat(distance)*0.305) + 1188 ;
        id_cout.val(calc_cout.toFixed(2));
    }else if((val_nombre_chevaux === "5 CV") && (parseFloat(distance) >= 20000)){
        var calc_cout = parseFloat(distance)*0.364;
        id_cout.val(calc_cout.toFixed(2));
    }

    // 6 CV
    if((val_nombre_chevaux === "6 CV")  && (parseFloat(distance) < 5000)){
        var calc_cout = parseFloat(distance)*0.568 ;
        id_cout.val(calc_cout.toFixed(2));
    }else if((val_nombre_chevaux === "6 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
        var calc_cout = (parseFloat(distance)*0.32) + 1244 ;
        id_cout.val(calc_cout.toFixed(2));
    }else if((val_nombre_chevaux === "6 CV") && (parseFloat(distance) >= 20000)){
        var calc_cout = parseFloat(distance)*0.382;
        id_cout.val(calc_cout.toFixed(2));
    }


     // 7 CV et plus
    if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +"))  && (parseFloat(distance) < 5000))
    {
        var calc_cout = parseFloat(distance)*0.595 ;
        id_cout.val(calc_cout.toFixed(2));
    }
    else if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000))
    {
        var calc_cout = (parseFloat(distance)*0.337) + 1288 ;
        id_cout.val(calc_cout.toFixed(2));
    }
    else if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +")) && (parseFloat(distance) >= 20000))
    {
        var calc_cout = parseFloat(distance)*0.401;
        id_cout.val(calc_cout.toFixed(2));
    }


    if(depart != "" && arrivee != "")
    {
        document.getElementById(input_distance).value = distance + " km";
        document.getElementById(span_distance).value = distance + " km";
        document.getElementById(id_distance_km).value = distance;
    }
    id_cout.change();
}


//Get Latitude and Longitude
function get_lat_lng2(input_id, input_latitude_id2, input_longitude_id2)
{
    var the_input2 = document.getElementById(input_id);

    autocomplete2 = new google.maps.places.Autocomplete(the_input2, {types:["geocode"]});

    google.maps.event.addListener(autocomplete2, "place_changed", function(){
        var place2 = autocomplete2.getPlace();

        var latitude2 = place2.geometry.location.lat();
        var longitude2 = place2.geometry.location.lng();

        document.getElementById(input_latitude_id2).value = latitude2;
        document.getElementById(input_longitude_id2).value = longitude2;
    });
}


//Show distance in km
function show_distance2(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km)
{
    var depart = document.getElementById(input_depart).value;
    var arrivee = document.getElementById(input_arrivee).value;

    var departLat = document.getElementById(input_depart_lat).value;
    var departLng = document.getElementById(input_depart_lng).value;
    var arriveeLat = document.getElementById(input_arrivee_lat).value;
    var arriveeLng = document.getElementById(input_arrivee_lng).value;

    var p1 = new google.maps.LatLng(departLat, departLng);
    var p2 = new google.maps.LatLng(arriveeLat, arriveeLng);

    if(arrivee !== "" ){
        var distance = calcDistance(p2, p1);
        //alert('distance : '+distance);

        var val_nombre_chevaux = $("#"+nombre_chevaux).val();
        var id_cout = $("#"+id_cout);

        // 3 cv et moins
        if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV"))  && (parseFloat(distance) < 5000)){
            var calc_cout = parseFloat(distance)*0.41 ;
            id_cout.val(calc_cout.toFixed(2));
        }else if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
            var calc_cout = (parseFloat(distance)*0.245) + 824 ;
            id_cout.val(calc_cout.toFixed(2));
        }else if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV")) && (parseFloat(distance) >= 20000)){
            var calc_cout = parseFloat(distance)*0.286;
            id_cout.val(calc_cout.toFixed(2));
        }

        // 4 cv
        if((val_nombre_chevaux === "4 CV")  && (parseFloat(distance) < 5000)){
            var calc_cout = parseFloat(distance)*0.493 ;
            id_cout.val(calc_cout.toFixed(2));
        }else if((val_nombre_chevaux === "4 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
            var calc_cout = (parseFloat(distance)*0.277) + 1082 ;
            id_cout.val(calc_cout.toFixed(2));
        }else if((val_nombre_chevaux === "4 CV") && (parseFloat(distance) >= 20000)){
            var calc_cout = parseFloat(distance)*0.332;
            id_cout.val(calc_cout.toFixed(2));
        }

        // 5 CV
        if((val_nombre_chevaux === "5 CV")  && (parseFloat(distance) < 5000)){
            var calc_cout = parseFloat(distance)*0.543 ;
            id_cout.val(calc_cout.toFixed(2));
        }else if((val_nombre_chevaux === "5 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
            var calc_cout = (parseFloat(distance)*0.305) + 1188 ;
            id_cout.val(calc_cout.toFixed(2));
        }else if((val_nombre_chevaux === "5 CV") && (parseFloat(distance) >= 20000)){
            var calc_cout = parseFloat(distance)*0.364;
            id_cout.val(calc_cout.toFixed(2));
        }

        // 6 CV
        if((val_nombre_chevaux === "6 CV")  && (parseFloat(distance) < 5000)){
            var calc_cout = parseFloat(distance)*0.568 ;
            id_cout.val(calc_cout.toFixed(2));
        }else if((val_nombre_chevaux === "6 CV") && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000)){
            var calc_cout = (parseFloat(distance)*0.32) + 1244 ;
            id_cout.val(calc_cout.toFixed(2));
        }else if((val_nombre_chevaux === "6 CV") && (parseFloat(distance) >= 20000)){
            var calc_cout = parseFloat(distance)*0.382;
            id_cout.val(calc_cout.toFixed(2));
        }


         // 7 CV et plus
        if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +"))  && (parseFloat(distance) < 5000))
        {
            var calc_cout = parseFloat(distance)*0.595 ;
            id_cout.val(calc_cout.toFixed(2));
        }
        else if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +")) && (parseFloat(distance) > 5001) && (parseFloat(distance) < 20000))
        {
            var calc_cout = (parseFloat(distance)*0.337) + 1288 ;
            id_cout.val(calc_cout.toFixed(2));
        }
        else if(((val_nombre_chevaux === "7 CV") || (val_nombre_chevaux === "8 CV") || (val_nombre_chevaux === "9 CV") || (val_nombre_chevaux === "10 CV") || (val_nombre_chevaux === "11 CV") || (val_nombre_chevaux === "12 CV") || (val_nombre_chevaux === "13 CV et +")) && (parseFloat(distance) >= 20000))
        {
            var calc_cout = parseFloat(distance)*0.401;
            id_cout.val(calc_cout.toFixed(2));
        }


        if(depart != "" && arrivee != "")
        {
            document.getElementById(input_distance).value = distance + " km";
            document.getElementById(span_distance).value = distance + " km";
            document.getElementById(id_distance_km).value = distance;
        }
        id_cout.change();
    }
}

</script>
<?php $this->load->view('footer'); ?>