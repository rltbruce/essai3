
<?php $this->load->view('header'); ?>
<?php
$user_role = $user["role"];
$demand_payment_type = $demande->typePaiement;
$pseudonymize_demand = $auth_user_is_pseudonymized && strtolower($demand_payment_type) === "patient";
$pseudonymize_demander = $auth_user_is_pseudonymized && $demande->type_user === "P"; // @Mahery 109

$disabled = "";
$disabled_for_pseudonymized_user = "";
$disabledNomPatient = "";

if((!in_array($user_role, ["administrator", "validator"]) || $pseudonymize_demand) && $demande->statut !== "REJECTED") {
    $disabled = "disabled='disabled'";
}
if($demande->statut !== "REJECTED"){
    $disabled = "disabled='disabled'";
}

if($demande->type_user !== "T"){
    $disabledNomPatient = "disabled='disabled'";
}


?>
<script>
function jb(){
    document.getElementById("nature-1").value = "<?php echo $demande->idNature;?>";
    document.getElementById("nature-1").onchange();
    document.getElementById("distance-1").value = "<?php echo $demande->distance_trajet;?>";
    document.getElementById("distance-shown-1").value = "<?php echo $demande->distance_trajet;?>";
    document.getElementById("distance-without-km-1").value = "<?php echo str_replace("km", "", $demande->distance_trajet);?>";
    document.getElementById("lieu-depart-1").value = "<?php echo $demande->lieu_depart;?>";
    document.getElementById("lieu-arrivee-1").value = "<?php echo $demande->lieu_arrivee;?>";
    document.getElementById("id-cout-1").value = "<?php echo $demande->cout;?>";
                $('#id-cout-1').attr('required', 'required');
    validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');
    validationBic();
    /* faniry param fana*/
    var cout = "<?php echo $demande->cout;?>";
//console.log('coutpm',cout);
    var coutpm = "<?php echo $parametragespj->cout; ?>";
    //console.log('coutpm',coutpm);
    var symbole = "<?php echo $parametragespj->symbole; ?>";
    if (symbole == '>=') {
        if (parseFloat(coutpm)  <= parseFloat(cout)){
            $("#affichagepj").show();
            $("#choisirpj").show(); 
        }else{
            $("#affichagepj").hide();
            $("#choisirpj").hide();
        }
    }else if (symbole == '>') {
        if (parseFloat(coutpm) < parseFloat(cout)){
            $("#affichagepj").show();
            $("#choisirpj").show(); 
        }else{
            $("#affichagepj").hide();
            $("#choisirpj").hide();
        }
    }else if (symbole == '<') {
        if (parseFloat(coutpm) > parseFloat(cout)){
            $("#affichagepj").show();
            $("#choisirpj").show(); 
        }else{
            $("#affichagepj").hide();
            $("#choisirpj").hide();
        }
    }else if (symbole == '<=') {
        if (parseFloat(coutpm) >= parseFloat(cout)){
            $("#affichagepj").show();
            $("#choisirpj").show(); 
        }else{
            $("#affichagepj").hide();
            $("#choisirpj").hide();
        }
    }else if (symbole == '≠') {
        if (parseFloat(coutpm) != parseFloat(cout)){
            $("#affichagepj").show();
            $("#choisirpj").show(); 
        }else{
            $("#affichagepj").hide();
            $("#choisirpj").hide();
        }
    }else if (symbole == 'sans') {
        $("#affichagepj").hide();
        $("#choisirpj").hide(); 
    }

    /* faniry param */
    gestionJustificatif(1);/* faniry param */
    validate_telephone('telephone-patient', 'error-telephone-patient');
    /* faniry param */
    /* faniry param */
    var screenWidth = screen.width;
    var screenHeight = screen.height;
    var dynamicLinkpj = document.getElementById("dynamicLinkpj");
    var url= "<?php echo site_url('showFilePjIm/');?>";
    if (dynamicLinkpj) {
        dynamicLinkpj.href = url+screenWidth+"/"+screenHeight+"/"+"<?php echo $demande->justificatif . "?demand_id=" . $demande->id;;?>";
    }
    
    var dynamicLinkpjpdf = document.getElementById("dynamicLinkpjpdf");
    var urlpdf= "<?php echo site_url('showFilePjPd/' . $demande->justificatif . "?demand_id=" . $demande->id);?>";
    if (dynamicLinkpjpdf) {
    dynamicLinkpjpdf.href = urlpdf;
    }

    var dynamicLinkrib = document.getElementById("dynamicLinkrib");
    var urlRib= "<?php echo site_url('showFileRibIm/');?>";
    if (dynamicLinkrib) {
        dynamicLinkrib.href = urlRib+screenWidth+"/"+screenHeight+"/"+"<?php echo $demande->ribUpload . "?demand_id=" . $demande->id;?>";
    }
    
    var dynamicLinkribpdf = document.getElementById("dynamicLinkribpdf");
    var urlribpdf= "<?php echo site_url('showFileRibPd/' . $demande->ribUpload . "?demand_id=" . $demande->id);?>";
    if (dynamicLinkribpdf) {
        dynamicLinkribpdf.href = urlribpdf;
    }
}
window.onload = jb;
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
	
	<link rel="shortcut icon" href="https://pharmaspecific.com/wp-content/uploads/2015/10/PS_logo_chromo_4coul_300.png"/>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    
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
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRA&libraries=places,geometry&sensor=true" async defer></script>
	<!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRAS&libraries=places&sensor=true" async defer></script>-->
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
	<script src="http://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/jquery-ui.js" type="text/javascript"></script>
	<link href="http://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/themes/blitzer/jquery-ui.css"
    rel="stylesheet" type="text/css" />
   
     <!-- bootstrap datepicker -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
    
<script>
 

	//Redirect to https POUR TEST 
		if (location.protocol != 'https:')
		{
 			location.href = 'https:' + window.location.href.substring(window.location.protocol.length);	
		}
		
		//Calcul Kilometrage
        /* faniry param */
		/* function showVehicleDistance(cnt)
		{			
			var select_value = document.getElementById('nature-' + cnt);

			var nature = select_value.options[select_value.selectedIndex].value;
            var coutF = document.getElementById('coutFixeKmVP').value;
            var id_devise = document.getElementById('id_devise').value;
            var pays = $("#paysEtude").val();
            var idEtude = $("#id_etude").val();
            var cout = $("#id-cout-"+cnt).val();
            
			//alert(nature);
			if(nature =="19" || nature == "18")
			{
				//alert("Calcul de distance en km manuel SANS CLE API du GOOGLE MAP");//SANS CLE API
                if (parseInt(id_devise)==1) {
                    if (parseFloat(coutF)>0) {
                        
                        if (parseFloat(idEtude)==142 || parseFloat(idEtude)==144) {
                                                            
                            $("#div-vehicule-" + cnt).hide();
                            $("#div-distance-coutFixe-" + cnt).hide();
                            $('#list-chevaux-' + cnt).removeAttr('required');

                            if (parseFloat(cout)<=25) {                               
                                $("#affichagepj").hide();
                                $("#choisirpj").hide();                                
                            }else{                                
                                $("#affichagepj").show();
                                $("#choisirpj").show();                                
                            }
                            
                            $("#div-lieu-arrivee-" + cnt).show();
                            $("#div-lieu-depart-" + cnt).show();
                            $('#lieu-depart-' + cnt).attr('required', 'required');
                            $('#lieu-depart-' + cnt).val('');
                            $('#lieu-arrivee-' + cnt).attr('required', 'required');
                            $('#lieu-arrivee-' + cnt).val('');
                            $('#id-cout-' + cnt).attr('required', 'required');
                        }else if(parseFloat(idEtude)==183){
                            //if (parseFloat(cout)==38) {  
                                $("#id-cout-"+cnt).val(38);                             
                                $("#affichagepj").hide();
                                $("#choisirpj").hide(); 
                                $("#div-lieu-arrivee-" + cnt).hide();
                                $("#div-lieu-depart-" + cnt).hide();
                                $('#lieu-depart-' + cnt).removeAttr('required');
                                $('#lieu-depart-' + cnt).val('');
                                $('#lieu-arrivee-' + cnt).removeAttr('required');
                                $('#lieu-arrivee-' + cnt).val('');
                                $('#id-cout-' + cnt).removeAttr('required');                                
                                $("#div-distance-coutFixe-" + cnt).hide();
                                $( "#num_fact").val(""); 
                               // $('#distance-shown1-' + cnt).val('');                              
                            /*}else{
                                $("#div-distance-coutFixe-" + cnt).show();                                
                                $("#affichagepj").show();
                                $("#choisirpj").show(); 
                                $("#div-lieu-arrivee-" + cnt).show();
                                $("#div-lieu-depart-" + cnt).show();
                                $('#lieu-depart-' + cnt).attr('required', 'required');
                                $('#lieu-depart-' + cnt).val('');
                                $('#lieu-arrivee-' + cnt).attr('required', 'required');
                                $('#lieu-arrivee-' + cnt).val('');
                                $('#id-cout-' + cnt).attr('required', 'required'); 
                                //$('#distance-shown1-' + cnt).val('');                              
                            }
                        }else{
                            $("#div-vehicule-" + cnt).hide();
                            $("#div-distance-coutFixe-" + cnt).show();
                            $("#div-distance-" + cnt).hide(); 
                            $('#list-chevaux-' + cnt).removeAttr('required');                       
                            $( "#id-cout-"+cnt).val(null);

                            $("#div-lieu-arrivee-" + cnt).show();
                            $("#div-lieu-depart-" + cnt).show();
                            $('#lieu-depart-' + cnt).attr('required', 'required');
                            $('#lieu-depart-' + cnt).val('');
                            $('#lieu-arrivee-' + cnt).attr('required', 'required');
                            $('#lieu-arrivee-' + cnt).val('');
                            $('#id-cout-' + cnt).attr('required', 'required');
                        }
                        

                    }else{               
                        $("#div-vehicule-" + cnt).show();
                        $("#div-distance-coutFixe-" + cnt).hide();
                        $("#div-distance-" + cnt).show();
                        $('#list-chevaux-' + cnt).attr('required', 'required'); 
                        $( "#id-cout-"+cnt).val(null);
                        
                        $("#div-lieu-arrivee-" + cnt).show();
                        $("#div-lieu-depart-" + cnt).show();
                        $('#lieu-depart-' + cnt).attr('required', 'required');
                        $('#lieu-depart-' + cnt).val('');
                        $('#lieu-arrivee-' + cnt).attr('required', 'required');
                        $('#lieu-arrivee-' + cnt).val('');
                        $('#id-cout-' + cnt).attr('required', 'required');
                    } 
                    
                }else{            
                    $("#div-vehicule-" + cnt).show();
                    $("#div-distance-coutFixe-" + cnt).hide();
                    $("#div-distance-" + cnt).show();
                    $('#list-chevaux-' + cnt).removeAttr('required');
                    $( "#id-cout-"+cnt).val(null); 

                    $("#div-lieu-arrivee-" + cnt).show();
                    $("#div-lieu-depart-" + cnt).show();
                    $('#lieu-depart-' + cnt).attr('required', 'required');
                    $('#lieu-depart-' + cnt).val('');
                    $('#lieu-arrivee-' + cnt).attr('required', 'required');
                    $('#lieu-arrivee-' + cnt).val('');
                    $('#id-cout-' + cnt).attr('required', 'required');
                }

                              
                                
			}
			else
			{   
                $('#distance-shown1-' + cnt).removeAttr('required'); 
                $('#distance-shown-' + cnt).removeAttr('required');
                $('#list-chevaux-' + cnt).removeAttr('required');
                if (parseFloat(idEtude)==142 || parseFloat(idEtude)==144) {
                   
                    $("#div-vehicule-" + cnt).hide();
                    $("#div-lieu-arrivee-" + cnt).hide();
                    $("#div-lieu-depart-" + cnt).hide();
                    $("#div-distance-coutFixe-" + cnt).hide();
                    $("#div-distance-" + cnt).hide();

                    $('#lieu-depart-' + cnt).removeAttr('required');
                    $('#lieu-arrivee-' + cnt).removeAttr('required');
                    if (nature=="1"|| nature=="2"|| nature=="3"|| nature=="4"|| nature=="13" || nature=="14" || nature=="15" || nature=="16"){
                        if (parseFloat(cout)<=25) {                               
                            $("#affichagepj").hide();
                            $("#choisirpj").hide();                                
                        }else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show();                                
                        }
                    }else{
                        $("#affichagepj").hide();
                        $("#choisirpj").hide();
                    }
                }else if(parseFloat(idEtude)==183){
                    $("#div-vehicule-" + cnt).hide();
                    $("#div-lieu-arrivee-" + cnt).hide();
                    $("#div-lieu-depart-" + cnt).hide();
                    $("#div-distance-coutFixe-" + cnt).hide();
                    $("#div-distance-" + cnt).hide();

                    $('#lieu-depart-' + cnt).removeAttr('required');
                    $('#lieu-arrivee-' + cnt).removeAttr('required');
                    if (nature=="1"|| nature=="2"|| nature=="3"|| nature=="4"|| nature=="13" || nature=="14" || nature=="15" || nature=="16"){
                       // if (parseFloat(cout)==38) {                               
                            $("#affichagepj").hide();
                            $("#choisirpj").hide();  
                            $("#id-cout-"+cnt).val(38);                              
                        /*}else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show();                                
                        }
                        $( "#num_fact").val("");
                    }else if (nature=="20") {
                        //if (parseFloat(cout)==221) {                               
                            $("#affichagepj").hide();
                            $("#choisirpj").hide();
                            $("#id-cout-"+cnt).val(221);                                
                       /* }else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show();                                
                        }
                        $( "#num_fact").val("Test PSG");
                    }else if (nature=="24") {

                        $("#affichagepj").hide();

                        $("#choisirpj").hide();

                        $("#id-cout-"+cnt).val(69);

                        $( "#num_fact").val("");
                    }else{
                        //if (parseFloat(cout)==69) {                               
                            $("#affichagepj").hide();
                            $("#choisirpj").hide(); 
                            $("#id-cout-"+cnt).val(69);                               
                       /* }else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show();                                
                        }
                        $( "#num_fact").val("");
                    }
                }else{
                    $("#div-vehicule-" + cnt).hide();
                    $("#div-lieu-arrivee-" + cnt).hide();
                    $("#div-lieu-depart-" + cnt).hide();
                    $("#div-distance-coutFixe-" + cnt).hide();
                    $("#div-distance-" + cnt).hide();

                    $('#lieu-depart-' + cnt).removeAttr('required');
                    $('#lieu-arrivee-' + cnt).removeAttr('required');
                    $( "#id-cout-"+cnt).val(null);
                    
                $('#id-cout-' + cnt).attr('required', 'required');
                }
			} 
		} */
        /* faniry param */
        /* faniry param */
        function showVehicleDistance(cnt)
		{		
            var select_nature = document.getElementById('nature-' + cnt);
			var nature = select_nature.value;
            var coutBase = select_nature.options[select_nature.selectedIndex].getAttribute('data-cout');
            
            //var cout = select_value.getAttribute('data-cout');

            console.log(coutBase);
			var coutF = document.getElementById('coutFixeKmVP').value;
            var id_devise = document.getElementById('id_devise').value;
            var pays = $("#paysEtude").val();
            var idEtude = $("#id_etude").val();
            var cout = $("#id-cout-"+cnt).val();
            
			//alert(nature);
			if(nature =="19" || nature == "18" || nature == "27")
			{
				//alert("Calcul de distance en km manuel SANS CLE API du GOOGLE MAP");//SANS CLE API
                if (parseInt(id_devise)==1) {
                    if (parseFloat(coutF)>0) {
                        if (parseFloat(idEtude)==142 || parseFloat(idEtude)==144) {
                                                            
                            $("#div-vehicule-" + cnt).hide();
                            $("#div-distance-coutFixe-" + cnt).hide(); 
                            $('#distance-shown1-' + cnt).removeAttr('required'); 
                            $('#distance-shown-' + cnt).removeAttr('required'); 
                            $('#list-chevaux-' + cnt).removeAttr('required');                             
                            $("#div-lieu-arrivee-" + cnt).show();
                            $("#div-lieu-depart-" + cnt).show();
                            $('#lieu-depart-' + cnt).attr('required', 'required');
                            $('#lieu-depart-' + cnt).val('');
                            $('#lieu-arrivee-' + cnt).attr('required', 'required');
                            $('#lieu-arrivee-' + cnt).val('');

                        }else if(parseFloat(idEtude)==183){  
                            $("#div-lieu-arrivee-" + cnt).hide();
                            $("#div-lieu-depart-" + cnt).hide();
                            $('#lieu-depart-' + cnt).removeAttr('required');
                            $('#lieu-depart-' + cnt).val('');
                            $('#lieu-arrivee-' + cnt).removeAttr('required');
                            $('#lieu-arrivee-' + cnt).val('');
                            $('#id-cout-' + cnt).removeAttr('required');                                
                            $("#div-distance-coutFixe-" + cnt).hide();
                            $( "#num_fact").val(""); 
                        }else{
                            $("#div-vehicule-" + cnt).hide();
                            $("#div-distance-coutFixe-" + cnt).show();
                            $('#distance-shown1-' + cnt).attr('required', 'required'); 
                            $('#distance-shown-' + cnt).removeAttr('required');
                            $('#list-chevaux-' + cnt).removeAttr('required');
                            $("#div-distance-" + cnt).hide(); 
                            
                            $("#div-lieu-arrivee-" + cnt).show();
                            $("#div-lieu-depart-" + cnt).show();
                            $('#lieu-depart-' + cnt).attr('required', 'required');
                            $('#lieu-depart-' + cnt).val('');
                            $('#lieu-arrivee-' + cnt).attr('required', 'required');
                            $('#lieu-arrivee-' + cnt).val('');
                        }
                    }else{               
                        $("#div-vehicule-" + cnt).show();
                        $("#div-distance-coutFixe-" + cnt).hide();
                        $('#distance-shown1-' + cnt).removeAttr('required'); 
                        $('#distance-shown-' + cnt).attr('required', 'required');
                        $('#list-chevaux-' + cnt).attr('required', 'required'); 
                        $("#div-distance-" + cnt).show();
                        
                        $("#div-lieu-arrivee-" + cnt).show();
                        $("#div-lieu-depart-" + cnt).show();
                        $('#lieu-depart-' + cnt).attr('required', 'required');
                        $('#lieu-depart-' + cnt).val('');
                        $('#lieu-arrivee-' + cnt).attr('required', 'required');
                        $('#lieu-arrivee-' + cnt).val('');
                    } 
                }else{
                    $("#div-vehicule-" + cnt).hide();
                    $("#div-distance-coutFixe-" + cnt).show();
                    $('#distance-shown1-' + cnt).attr('required', 'required'); 
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#list-chevaux-' + cnt).removeAttr('required');
                    $("#div-distance-" + cnt).hide();

                    $("#div-lieu-arrivee-" + cnt).show();
                    $("#div-lieu-depart-" + cnt).show();
                    $('#lieu-depart-' + cnt).attr('required', 'required');
                    $('#lieu-depart-' + cnt).val('');
                    $('#lieu-arrivee-' + cnt).attr('required', 'required');
                    $('#lieu-arrivee-' + cnt).val('');
                }                      
			}else{

                $('#distance-shown1-' + cnt).removeAttr('required'); 
                $('#distance-shown-' + cnt).removeAttr('required');                    
                $('#list-chevaux-' + cnt).removeAttr('required');
                
                if(parseFloat(idEtude)==183){
                   $("#div-vehicule-" + cnt).hide();
                   $("#div-lieu-arrivee-" + cnt).hide();
                   $("#div-lieu-depart-" + cnt).hide();
                   $("#div-distance-coutFixe-" + cnt).hide();
                   $("#div-distance-" + cnt).hide();

                   $('#lieu-depart-' + cnt).removeAttr('required');
                   $('#lieu-arrivee-' + cnt).removeAttr('required');
                   if (nature=="20") {                    
                       $( "#num_fact").val("Test PSG");                   
                    }else{
                       $( "#num_fact").val("");
                   }                   
                }else{
                   $("#div-vehicule-" + cnt).hide();
                   $("#div-lieu-arrivee-" + cnt).hide();
                   $("#div-lieu-depart-" + cnt).hide();
                   $("#div-distance-coutFixe-" + cnt).hide(); 
                   $("#div-distance-" + cnt).hide();

                   $('#lieu-depart-' + cnt).removeAttr('required');
                   $('#lieu-arrivee-' + cnt).removeAttr('required');
               }
                
			} 
		}
        /* faniry param */
        
        
        // get ville and postal code
        function get_lat_and_long(input_id, input_target){
         /*   var the_input = document.getElementById(input_id);
            autocomplete = new google.maps.places.Autocomplete(the_input);
            google.maps.event.addListener(autocomplete, "place_changed", function(){
                var place = autocomplete.getPlace();
            });*/
        }
       
	   
	   
        //Get Latitude and Longitude
        function get_lat_lng(input_id, input_latitude_id, input_longitude_id)
        {
        /*    var the_input = document.getElementById(input_id);

            autocomplete = new google.maps.places.Autocomplete(the_input, {types:["geocode"]});

            google.maps.event.addListener(autocomplete, "place_changed", function(){
                var place = autocomplete.getPlace();

                var latitude = place.geometry.location.lat();
                var longitude = place.geometry.location.lng();

                document.getElementById(input_latitude_id).value = latitude;
                document.getElementById(input_longitude_id).value = longitude;
            });*/
        }



        //Function for distance calculation
        function calcDistance(p1, p2)
        {
            return (google.maps.geometry.spherical.computeDistanceBetween(p1, p2) / 1000).toFixed(2);
        }
        

        function show_distance_sansAPI(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km)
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
            
            //document.getElementById(input_distance).value = distance + " km";
           // document.getElementById(span_distance).value = distance + " km";
           	document.getElementById(id_distance_km).value = distance;
           	document.getElementById(id_cout).value = calc_cout.toFixed(2);
            
            
            
            document.getElementById(id_cout).change();
         }
        //Show distance in km
        //Show distance in km
        /*function show_distance(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km)
        {
                //si id etude 142 ajouter by Bruce 18022022
                            var idEtude = $("#id_etude").val();
                            if (parseInt(idEtude)!=142 && parseInt(idEtude)!=144) { 
                               var distance=document.getElementById(span_distance).value;
                                if (distance!='' && parseFloat(distance)!=0) {console.log(distance);
                                    // id_cout="id-cout-1";
                                    
                                    var val_nombre_chevaux =document.getElementById(nombre_chevaux).value;
                                    var calc_cout = 0;
                                        // 3 cv et moins
                                    if(((val_nombre_chevaux === "1 ou 2 CV") || (val_nombre_chevaux === "3 CV"))  && (parseFloat(distance) < 5000)){
                                        calc_cout = parseFloat(distance)*0.456 ;
                                        
                                    console.log('1');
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
                                    
                                    document.getElementById(id_cout).value = calc_cout.toFixed(2);  
                                }else{
                                    document.getElementById(id_cout).value=null;
                                }              
                               
                            }else{  console.log($("#id-cout-1").val())              
                                var cout = $("#id-cout-1").val();
                                if (parseFloat(cout)<=25) {                               
                                    $("#affichagepj").hide();
                                    $("#choisirpj").hide();                                
                                }else{                                
                                    $("#affichagepj").show();
                                    $("#choisirpj").show();                                
                                }
                            }
          
          
       }*/
       function show_distance(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km,id_date_visite,cnt)
        {
                //si id etude 142 ajouter by Bruce 18022022
                            var idEtude = $("#id_etude").val();
                            /* faniry param *///if (parseInt(idEtude)!=142 && parseInt(idEtude)!=144) {               
                                var distance=document.getElementById(span_distance).value;
                               // id_cout="id-cout-1";
                               $("#distanceCurrent").val(parseFloat(distance));

                                   var id_baremekmcv = $("#"+nombre_chevaux).val();
                                    var date = $("#"+id_date_visite).val();
                                    var km_5000=$("#km_5000-"+cnt).val();
                                    var km_5000_addition=$("#km_5000_addition-"+cnt).val();
                                    var km_5000_20000=$("#km_5000_20000-"+cnt).val();
                                    var km_5000_20000_addition=$("#km_5000_20000_addition-"+cnt).val();
                                    var km_20000=$("#km_20000-"+cnt).val();
                                    var km_20000_addition=$("#km_20000_addition-"+cnt).val();
                                    if (date) {
                                        if (id_baremekmcv) {
                                           /* faniry param */ var calc_cout = 0;
                                            if (distance) {
                                                if (parseFloat(distance)<=5000) {
                                                    /* faniry param *///var calc_cout = (parseFloat(distance)*parseFloat(km_5000))+parseFloat(km_5000_addition) ;
                                                    /* faniry param */calc_cout = (parseFloat(distance)*parseFloat(km_5000))+parseFloat(km_5000_addition) ;
                                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                                        console.log(calc_cout);}
                                                if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) {                                     
                                                        /* faniry param *///var calc_cout = (parseFloat(distance)*parseFloat(km_5000_20000))+parseFloat(km_5000_20000_addition) ;
                                                        calc_cout = (parseFloat(distance)*parseFloat(km_5000_20000))+parseFloat(km_5000_20000_addition) ;
                                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                                }
                                                if (parseFloat(distance)>20000) {                                        
                                                        /* faniry param *///var calc_cout = (parseFloat(distance)*parseFloat(km_20000))+parseFloat(km_20000_addition) ;
                                                        calc_cout = (parseFloat(distance)*parseFloat(km_20000))+parseFloat(km_20000_addition) ;
                                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                                }

                                                    /* faniry param */
                                                    var select_nature = document.getElementById('nature-' + cnt);
                                                    var condition = select_nature.options[select_nature.selectedIndex].getAttribute('data-condition');
                                                    var coutBase = select_nature.options[select_nature.selectedIndex].getAttribute('data-cout');
                                                    //console.log(condition);
                                                    if (condition === '>=') {
                                                        if (parseFloat(coutBase) <= parseFloat(calc_cout)) {
                                                            $("#affichagepj").show();                                                        
                                                            $("#choisirpj").show();
                                                        } else {
                                                            $("#affichagepj").hide();
                                                            $("#choisirpj").hide();
                                                        }
                                                    } else if (condition === '>') {
                                                        if (parseFloat(coutBase) < parseFloat(calc_cout)) {
                                                            $("#affichagepj").show();
                                                            $("#choisirpj").show();
                                                        } else {
                                                            $("#affichagepj").hide();
                                                            $("#choisirpj").hide();
                                                        }
                                                    } else if (condition === '<') {
                                                        if (parseFloat(coutBase) > parseFloat(calc_cout)) {
                                                            $("#affichagepj").show();
                                                            $("#choisirpj").show();
                                                        } else {
                                                            $("#affichagepj").hide();
                                                            $("#choisirpj").hide();
                                                        }
                                                    } else if (condition === '<=') {
                                                        if (parseFloat(coutBase) >= parseFloat(calc_cout)) {
                                                            $("#affichagepj").show();
                                                            $("#choisirpj").show();
                                                        } else {
                                                            $("#affichagepj").hide();
                                                            $("#choisirpj").hide();
                                                        }
                                                    }else if (condition === '≠') {
                                                        if (parseFloat(coutBase) != parseFloat(calc_cout)) {
                                                            $("#affichagepj").show();
                                                            $("#choisirpj").show();
                                                        } else {
                                                            $("#affichagepj").hide();
                                                            $("#choisirpj").hide();
                                                        }
                                                    } else if (condition === 'obligatoire') {
                                                        $("#affichagepj").show();
                                                        $("#choisirpj").show();

                                                    } else if (condition === 'sans') {
                                                        $("#affichagepj").hide();
                                                        $("#choisirpj").hide();
                                                    }
                                                    /* faniry param */

                                            }
                                        } 
                                    //}  /* faniry param */
                            }
          
          
       }
       
       function changeDistance( span_distance,nombre_chevaux,id_cout,id_distance_km,id_date_visite,cnt)
        {
                //si id etude 142 ajouter by Bruce 18022022
            var idEtude = $("#id_etude").val();
            if (parseInt(idEtude)!=142 && parseInt(idEtude)!=144) {               
                  var distance=document.getElementById(span_distance).value;

                   var id_baremekmcv = $("#"+nombre_chevaux).val();
                       var date = $("#"+id_date_visite).val();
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
                                        $('#list-chevaux-1').val(""); 
                                        alert ("<?php echo trans('maj_baremekm1') ; ?>"+dates[2]+"<?php echo trans('maj_baremekm2') ; ?>");
                                    }   
                                }
                                if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) { 
                                    if (parseFloat(km_5000_20000)==0) {  
                                        $("#"+span_distance).val("");
                                        $('#list-chevaux-1').val(""); 
                                         alert ("<?php echo trans('maj_baremekm1') ; ?>"+dates[2]+"<?php echo trans('maj_baremekm2') ; ?>");
                                    }   
                                }
                                if (parseFloat(distance)>20000) {
                                    if (parseFloat(km_20000)==0) { 
                                        $("#"+span_distance).val("");
                                        $('#list-chevaux-1').val(""); 
                                        alert ("<?php echo trans('maj_baremekm1') ; ?>"+dates[2]+"<?php echo trans('maj_baremekm2') ; ?>");
                                    }
                                } 
                            }  
                        }
                    }
            }
          
          
       }
       function changeDatevisite(span_distance,nombre_chevaux,id_cout,id_date_visite,cnt)
        {
           var devise =$("#id_devise").val();
           var nature = document.getElementById('nature-1').value;
                            
           if (parseInt(devise)==1) {                
                var idEtude = $("#id_etude").val();
                var nombre_chevaux = $("#"+nombre_chevaux).val();
                if (parseInt(idEtude)!=142 && parseInt(idEtude)!=144) {
                    if(nature =="19" || nature == "18" || nature == "27")
                    {
                        var distance = $("#"+span_distance).val();console.log(distance);
                        var date = $("#"+id_date_visite).val();
                        console.log(date); console.log(nombre_chevaux); 
                        if (distance && nombre_chevaux) { 
                            var dates = date.split('/');console.log(dates[2]); 
                            $("#dialogepatienter").dialog({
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
                                    data: {'id_baremekmcv':nombre_chevaux,'annee':dates[2]},
                                    success: function (result) {
                                        var dataBaremekm= JSON.parse(result);
                                        if (dataBaremekm.length!=0) {
                                            $("#km_5000"+cnt).val(dataBaremekm[0].km_5000);
                                            $("#km_5000_addition"+cnt).val(dataBaremekm[0].km_5000_addition);
                                            $("#km_5000_20000"+cnt).val(dataBaremekm[0].km_5000_20000);
                                            $("#km_5000_20000_addition"+cnt).val(dataBaremekm[0].km_5000_20000_addition);
                                            $("#km_20000"+cnt).val(dataBaremekm[0].km_20000);
                                            $("#km_20000_addition"+cnt).val(dataBaremekm[0].km_20000_addition);
                                            if (distance) {

                                                var calc_cout = 0;
                                                if (parseFloat(distance)<=5000) {                              
                                                    calc_cout = (parseFloat(distance)*dataBaremekm[0].km_5000)+dataBaremekm[0].km_5000_addition ;
                                                    $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));console.log(parseFloat(calc_cout).toFixed(2)) ; 
                                                }
                                                if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) {                                        
                                                    calc_cout = (parseFloat(distance)*dataBaremekm[0].km_5000_20000)+dataBaremekm[0].km_5000_20000_addition ;
                                                    $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                                }
                                                if (parseFloat(distance)>20000) {                                        
                                                    calc_cout = (parseFloat(distance)*dataBaremekm[0].km_20000)+dataBaremekm[0].km_20000_addition ;
                                                    $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                                }

                                                var select_nature = document.getElementById('nature-' + cnt);
                                                var condition = select_nature.options[select_nature.selectedIndex].getAttribute('data-condition');
                                                var coutBase = select_nature.options[select_nature.selectedIndex].getAttribute('data-cout');
                                                //console.log(condition);
                                                if (condition === '>=') {
                                                    if (parseFloat(coutBase) <= parseFloat(calc_cout)) {
                                                        $("#affichagepj").show();                                                        
                                                        $("#choisirpj").show();
                                                    } else {
                                                        $("#affichagepj").hide();
                                                        $("#choisirpj").hide();
                                                    }
                                                } else if (condition === '>') {
                                                    if (parseFloat(coutBase) < parseFloat(calc_cout)) {
                                                        $("#affichagepj").show();
                                                        $("#choisirpj").show();
                                                    } else {
                                                        $("#affichagepj").hide();
                                                        $("#choisirpj").hide();
                                                    }
                                                } else if (condition === '<') {
                                                    if (parseFloat(coutBase) > parseFloat(calc_cout)) {
                                                        $("#affichagepj").show();
                                                        $("#choisirpj").show();
                                                    } else {
                                                        $("#affichagepj").hide();
                                                        $("#choisirpj").hide();
                                                    }
                                                } else if (condition === '<=') {
                                                    if (parseFloat(coutBase) >= parseFloat(calc_cout)) {
                                                        $("#affichagepj").show();
                                                        $("#choisirpj").show();
                                                    } else {
                                                        $("#affichagepj").hide();
                                                        $("#choisirpj").hide();
                                                    }
                                                }else if (condition === '≠') {
                                                    if (parseFloat(coutBase) != parseFloat(calc_cout)) {
                                                        $("#affichagepj").show();
                                                        $("#choisirpj").show();
                                                    } else {
                                                        $("#affichagepj").hide();
                                                        $("#choisirpj").hide();
                                                    }
                                                } else if (condition === 'obligatoire') {
                                                    $("#affichagepj").show();
                                                    $("#choisirpj").show();

                                                } else if (condition === 'sans') {
                                                    $("#affichagepj").hide();
                                                    $("#choisirpj").hide();
                                                }
                                            }
                                            
                                            setTimeout(function(){
                                                $('#dialogepatienter').dialog("close");
                                            }, 2000);
                                            
                                        }else{
                                            $('#dialogepatienter').dialog("close"); 
                                            $('#list-chevaux-1').val("");                                
                                            setTimeout(function(){
                                                alert ("<?php echo trans('maj_baremekm1') ; ?>"+dates[2]+"<?php echo trans('maj_baremekm2') ; ?>");
                                            }, 500);
                                        }
                                        $("#"+id_cout).change();
                                    }
                            });
                        }
                    }        
                }
           }
          
          
       }
        
        //jQuery form validation for the telephones input
        function validate_telephone(id, label_error)
        {
            const pseudonymize = <?= $pseudonymize_demand ? "'pseudonymized'" : "'not_pseudonymized'"; ?>;
            var maxlengthPhone=$("#nombrePhoneCurrent").val();console.log(maxlengthPhone);
            $("#telephone-patient").attr("maxlength", maxlengthPhone);
            var telephone_value = $("#" + id).val();
            var nombrePhone=$("#nombrePhoneCurrent").val();            
            var is_telephone_numeric = $.isNumeric(telephone_value);
            var ok = false;
            if(telephone_value.length < parseInt(nombrePhone) ||
                (pseudonymize === "not_pseudonymized" && is_telephone_numeric == false) ||
                pseudonymize === "pseudonymized" &&
                telephone_value.length > parseInt(nombrePhone))
            {
                if(telephone_value.length > 0)
                {
                    //$("#" + label_error).html("< ?php echo utf8_encode (trans('10chiffres')); ?>");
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
                $("#distance-shown-"+cnt).val("");
                $("#id-cout-"+cnt).val(null);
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
        
        /*function change_voiture_cv(distkm,valcv,id_cout){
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
        }*/

        function change_voiture_cv(distkm,span_distance,valcv,id_cout,id_date_visite,km_5000,km_5000_addition,km_5000_20000,km_5000_20000_addition,km_20000,km_20000_addition){
            var id_baremekmcv = $("#"+valcv).val();
            var distance = $("#"+span_distance).val();console.log(distance);
            var date = $("#"+id_date_visite).val();
            console.log(date); 
            if (date) { 
                var dates = date.split('/');console.log(dates[2]); 
                $("#dialogepatienter").dialog({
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

                                    var calc_cout = 0;
                                    if (parseFloat(distance)<=5000) {                              
                                        calc_cout = (parseFloat(distance)*dataBaremekm[0].km_5000)+dataBaremekm[0].km_5000_addition ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));console.log(parseFloat(calc_cout).toFixed(2)) ; 
                                    }
                                    if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) {                                        
                                        calc_cout = (parseFloat(distance)*dataBaremekm[0].km_5000_20000)+dataBaremekm[0].km_5000_20000_addition ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                    }
                                    if (parseFloat(distance)>20000) {                                        
                                        calc_cout = (parseFloat(distance)*dataBaremekm[0].km_20000)+dataBaremekm[0].km_20000_addition ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                    }

                                    var select_nature = document.getElementById('nature-' + cnt);
                                    var condition = select_nature.options[select_nature.selectedIndex].getAttribute("data-condition");
                                    var coutBase = select_nature.options[select_nature.selectedIndex].getAttribute("data-cout");
                                    //console.log(condition);
                                    if (condition === ">=") {
                                        if (parseFloat(coutBase) <= parseFloat(calc_cout)) {
                                            $("#affichagepj").show();
                                            $("#choisirpj").show();
                                        } else {
                                            $("#affichagepj").hide();
                                            $("#choisirpj").hide();
                                        }
                                    } else if (condition === ">") {
                                        if (parseFloat(coutBase) < parseFloat(calc_cout)) {
                                            $("#affichagepj").show();
                                            $("#choisirpj").show();
                                        } else {
                                            $("#affichagepj").hide();
                                            $("#choisirpj").hide();
                                        }
                                    } else if (condition === "<") {
                                        if (parseFloat(coutBase) > parseFloat(calc_cout)) {
                                            $("#affichagepj").show();
                                            $("#choisirpj").show();
                                        } else {
                                            $("#affichagepj").hide();
                                            $("#choisirpj").hide();
                                        }
                                    } else if (condition === "<=") {
                                        if (parseFloat(coutBase) >= parseFloat(calc_cout)) {
                                            $("#affichagepj").show();
                                            $("#choisirpj").show();
                                        } else {
                                            $("#affichagepj").hide();
                                            $("#choisirpj").hide();
                                        }
                                    } else if (condition === "≠") {
                                        if (parseFloat(coutBase) != parseFloat(calc_cout)) {
                                            $("#affichagepj").show();
                                            $("#choisirpj").show();
                                        } else {
                                            $("#affichagepj").hide();
                                            $("#choisirpj").hide();
                                        }
                                    } else if (condition === "obligatoire") {
                                        $("#affichagepj").show();
                                        $("#choisirpj").show();
                                    } else if (condition === "sans") {
                                        $("#affichagepj").hide();
                                        $("#choisirpj").hide();
                                    }
                                }
                                
                                setTimeout(function(){
                                    $('#dialogepatienter').dialog("close");
                                }, 2000);
                                
                            }else{
                                $('#dialogepatienter').dialog("close"); 
                                $('#list-chevaux-1').val("");                                
                                setTimeout(function(){
                                    alert ("<?php echo trans('maj_baremekm1') ; ?>"+dates[2]+"<?php echo trans('maj_baremekm2') ; ?>");
                                }, 500);
                            }
                            $("#"+id_cout).change();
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
        //Validation RIB midifier by Bruce 25022022
        function validate_rib(id,label_error,hidden_value)
        {   
            var rib_value       = $("#" + id).val();           
            var pays = $("#paysEtude").val();          
            var idEtude = $("#id_etude").val();
            var id_devise= $("#id_devise").val();
            var symboleRibCurrent=$("#symboleRibCurrent").val();
            var nombreRibCurrent=$("#nombreRibCurrent").val();
            var statuRib = "<?php echo $demande->statusRIB ?>";
           // console.log(id_devise);
			//var is_rib_numeric  = $.isNumeric(rib_value);
            /*var firstRib="";
                var ribNumb = rib_value;
                
                var max_length = 25;
                if (parseInt(idEtude)!=142 && parseInt(idEtude)!=144) {
                    if (pays=="espagne" || pays=="Espagne" || pays=="ESPAGNE") {
                        max_length = 22;
                        ribNumb = ribNumb.substring(0, 22);
                    }
                    if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
                        max_length = 20;
                        ribNumb = ribNumb.substring(0, 20);
                    }
                    if (pays=="pologne" || pays=="Pologne" || pays=="POLOGNE") {
                        max_length = 26;
                        ribNumb = ribNumb.substring(0, 26);
                    }
                }
                if (parseInt(idEtude)==142 || parseInt(idEtude)==144) {
                    max_length = 14;
                    ribNumb = ribNumb.substring(0, 14);
                }
                $("#" + id).val(ribNumb);
                rib_value=ribNumb;*/
			var ok = false;
			
            /*if ($('#ancient-rib-patient').prop('checked')){
                $("#error-rib-patient").hide();
                $("#formSubmit").removeAttr("disabled");
            }else{
                 $("#error-rib-patient").show();
            }*/
            /*if (statuRib=='returning_tier' || statuRib=='returning_patient') {
                $("#input-rib-paiement-patient").attr("maxlength", "4");
                if(rib_value.length === 4 ){
                            $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                            $("#formSubmit").removeAttr("disabled");
                            $("#error-rib-patient").hide();
                            ok= true;
                        
                }                
            }else{*/
                $("#input-rib-paiement-patient").attr("maxlength", nombreRibCurrent);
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
                //if (id_devise==1) {
                    /*if (parseInt(idEtude)==142 || parseInt(idEtude)==144) {
                        $("#input-rib-paiement-patient").attr("maxlength", max_length);
                        if(rib_value.length === 14 ) {
                            
                            var rib_v = rib_value.match(/[a-zA-Z]/g);
                            if (rib_v) {
                                if (rib_v.length != 14) {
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
                    }else if (pays.toLowerCase()=="espagne") {
                        $("#input-rib-paiement-patient").attr("maxlength", max_length);
                        if(rib_value.length === 22 ) {
                            
                            var rib_v = rib_value.match(/[a-zA-Z]/g);
                            if (rib_v) {
                                if (rib_v.length != 22) {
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
                    
                    }else if (pays.toLowerCase()=="allemagne") {
                        $("#input-rib-paiement-patient").attr("maxlength", max_length);
                        if(rib_value.length === 20 ) {
                            
                            var rib_v = rib_value.match(/[a-zA-Z]/g);
                            if (rib_v) {
                                if (rib_v.length != 20) {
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
                    }else if (pays.toLowerCase()=="pologne") {
                        $("#input-rib-paiement-patient").attr("maxlength", max_length);
                        if(rib_value.length === 26 ) {
                            
                            var rib_v = rib_value.match(/[a-zA-Z]/g);
                            if (rib_v) {
                                if (rib_v.length != 26) {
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
                    
                    }else{
                        $("#input-rib-paiement-patient").attr("maxlength", max_length);
                        if(rib_value.length === 25 ) {
                             
                            var rib_v = rib_value.match(/[a-zA-Z]/g);
                            if (rib_v) {
                                if (rib_v.length != 25) {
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
                    }*/
                /*}else{
                    $("#input-rib-paiement-patient").attr("maxlength", max_length);
                    if(rib_value.length === 25 ) {
                        
                        var rib_v = rib_value.match(/[a-zA-Z]/g);
                        if (rib_v) {
                            if (rib_v.length != 22) {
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
                }*/

           // }             
			if (ok == false	){
				
				$("#error-rib-patient").hide();
				$("#error-rib-patient").show();
                const element = document.querySelector('#error-rib-patient');
                const elementbic = document.querySelector('#error-bic-patient');

                const display = elementbic.style.display;
                if(display!=="none"){
                    $("#error-bic-patient").removeClass("col-xs-offset-6");
                    elementbic.setAttribute("class", "col-xs-6");
                }
                /*if (statuRib=='returning_tier' || statuRib=='returning_patient') {
                   
                   $("#" + label_error).html("<span style='color:red!important;'>< ?php echo trans('4chiffres'); ?></span>");
                    //$("#" + label_error).html("<span style='color:red!important;'>< ?php echo trans('nombrerib_error1'); ?>"+" "+ nombreRibCurrent +" "+"< ?php echo trans('nombrerib_error2') ; ?>"+" "+"</span>");
                   
                }else{*/
                    $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('nombrerib_error1') ; ?>"+" "+ nombreRibCurrent +" "+"<?php echo trans('nombrerib_error2') ; ?>"+" "+"</span>");
                   
                //}
				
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
        //Get etude ajout� by Bruce 25022022
        function getEtude(selected) {
            var selectedId = $(selected).val();
            $.ajax({
                type:'POST',
                url:"<?php echo site_url('dashboard/getEtude');?>",
                data:{'id':selectedId},
                success:function(datas){
                    var dataEtude= JSON.parse(datas);
                    $("#paysEtude").val(dataEtude.pays);
                    $("#id_etude").val(dataEtude.id);
                    $("#id_devise").val(dataEtude.idDevise);
                    $("#coutFixeKmVP").val(dataEtude.cout_kmVP);                    
                    $("#label-cout-fixe").text(dataEtude.cout_kmVP+" "+ dataEtude.symbole+" / km"); 
                    var rib = $("#input-rib-paiement-patient").val();
                    $("#error-rib-patient").text('');
                    $("#symboleRib").text(dataEtude.symboleRib);
                    $("#symboleRibCurrent").val(dataEtude.symboleRib);
                    $("#nombreRibCurrent").val(dataEtude.nombreRib);
                    $("#nombreBicCurrent").val(dataEtude.nombreBic);
                    $("#nombrePhoneCurrent").val(dataEtude.nombrePhone);
                    rib = rib.substring(0, parseInt(dataEtude.nombreRib));
                    $("#input-rib-paiement-patient").val(rib);
                    var bic = $("#bicPaiement").val();
                    bic = bic.substring(0, parseInt(dataEtude.nombreBic));
                    $("#bicPaiement").val(bic);
                    $( "#distance-shown-1").val('');
                    if (parseInt(dataEtude.id)==142 || parseInt(dataEtude.id)==144) {                        
                        $( "#id-cout-1").val(dataEtude.cout_kmVP);
                    }else{
                        $( "#id-cout-1").val('');
                    }
                   /* if (dataEtude.idDevise==1) {
                        if (parseInt(dataEtude.id)==142 || parseInt(dataEtude.id)==144) {
                            $("#symboleRib").text("BE");
                            $("#symboleRibCurrent").val("BE");
                            rib = rib.substring(0, 14);
                            $("#input-rib-paiement-patient").val(rib);
                            //$( "#id-cout-1").val(null);
                            $( "#distance-shown-1").val(null);
                        }else{
                            if (dataEtude.pays) {
                                if (dataEtude.pays.toLowerCase()=="espagne") {
                                    $("#symboleRib").text("ES");
                                    $("#symboleRibCurrent").val("ES");
                                    rib = rib.substring(0, 22);
                                    $("#input-rib-paiement-patient").val(rib);
                                    $( "#id-cout-1").val(null);
                                    $( "#distance-shown-1").val(null);
                                }else if (dataEtude.pays.toLowerCase()=="allemagne") {
                                    $("#symboleRib").text("DE");
                                    $("#symboleRibCurrent").val("DE");
                                    rib = rib.substring(0, 20);
                                    $("#input-rib-paiement-patient").val(rib);
                                    $( "#id-cout-1").val(null);
                                    $( "#distance-shown-1").val(null);
                                }else{
                                    $("#symboleRib").text("FR");
                                    $("#symboleRibCurrent").val("FR");
									$( "#id-cout-1").val(null);
                                    $( "#distance-shown-1").val(null);
                                }                            
                            }else{
                                $("#symboleRib").text("FR");
                                $("#symboleRibCurrent").val("FR");
								$( "#id-cout-1").val(null);
                                $( "#distance-shown-1").val(null);
                            }

                        }
                        
                    }else{
                        $("#symboleRib").text(dataEtude.symbole_rib);
                        $("#symboleRibCurrent").val(dataEtude.symbole_rib);
						$( "#id-cout-1").val(null);
                        $( "#distance-shown-1").val(null);
                    }*/

                    var nature = document.getElementById('nature-1').value;
                    var coutF = document.getElementById('coutFixeKmVP').value;

                    //si etude id = 142 ajouter by Bruce 18022022
                    if (parseInt(dataEtude.id)==142 || parseInt(dataEtude.id)==144) {
                        var cout = $( "#id-cout-1").val();
                        if (parseFloat(cout)<=parseFloat(dataEtude.cout_kmVP)) {
                            //alert(nature);
                            if(nature =="19" || nature == "18" || nature == "27")
                            {
                                //alert("Calcul de distance en km manuel SANS CLE API du GOOGLE MAP");//SANS CLE API
                               // if (parseInt(dataEtude.idDevise)==1) {
                                    //if (parseFloat(dataEtude.cout_kmVP)>0) {
                                $("#div-vehicule-1").hide();
                                $("#div-distance-coutFixe-1").hide();
                                $("#div-distance-1").hide();
                                $("#label-cout-fixe").text(dataEtude.cout_kmVP+" "+ dataEtude.symbole+" / km"); 
                                $( "#distance-").val(null); 
                                $('#distance-shown1-1').removeAttr('required'); 
                                $('#distance-shown-1').removeAttr('required');                                      
                                   // } 
                                    
                               /* }else{            
                                    $("#div-vehicule-1").show();
                                    $("#div-distance-coutFixe-1").hide();
                                    $("#div-distance-1").show();
                                }*/

                                $("#div-lieu-arrivee-1").show();
                                $("#div-lieu-depart-1").show();
                                $('#lieu-depart-1').attr('required', 'required');
                                //$('#lieu-depart-1').val(null);
                                $('#lieu-arrivee-1').attr('required', 'required');
                                //$('#lieu-arrivee-1').val(null);
                                //$("#affichagepj").hide();
                                //$("#choisirpj").hide();            
                                                
                            }else if (nature=="1" || nature=="2" || nature=="3" || nature=="4" || nature=="13" || nature=="14" || nature=="15" || nature=="16" || nature=="25" || nature=="26" || nature=="27" || nature=="28") {
                                
                                //$("#affichagepj").hide();
                                //$("#choisirpj").hide();
                                $("#div-lieu-arrivee-1").hide();
                                $("#div-lieu-depart-1").hide();
                                $('#lieu-depart-1').removeAttr('required');
                                //$('#lieu-depart-1').val(null);
                                $('#lieu-arrivee-1').removeAttr('required');
                                $('#distance-shown1-1').removeAttr('required'); 
                                $('#distance-shown-1').removeAttr('required');
                            }else{
                                $("#div-vehicule-1").hide();
                                $("#div-lieu-arrivee-1").hide();
                                $("#div-lieu-depart-1").hide();
                                $("#div-distance-coutFixe-1").hide();
                                $("#div-distance-1").hide();

                                $('#lieu-depart-1').removeAttr('required');
                                $('#lieu-arrivee-1').removeAttr('required');
                                //$( "#id-cout-1").val(null);
                                //$("#affichagepj").show();
                                //$("#choisirpj").show();
                                
                            }
                        }else{
                            //$("#affichagepj").show();
                            //$("#choisirpj").show();
                            $('#distance-shown1-1').removeAttr('required'); 
                            $('#distance-shown-1').removeAttr('required');
                        }
                    } else if (parseInt(dataEtude.id)==183) {
                        var label_cout_fixe = "<?php echo trans('distance_trajet')  ?>";
                        $("#label-cout-fixe").text(label_cout_fixe);
                        const changeN = new Promise((resolveN, rejectN) => {
                            
                                if($("#nature-1").val() =="1" || $("#nature-1").val() == "2" || $("#nature-1").val() == "13" || $("#nature-1").val() == "14" || $("#nature-1").val() == "15" || $("#nature-1").val() == "16" || $("#nature-1").val() == "18" || $("#nature-1").val() == "19" || $("#nature-1").val() == "20" || $("#nature-1").val() == "24")
                                {
                                    var natures=$("#nature-1").val();
                                    console.log(natures);
                                    resolveN(natures);
                                }else{
                                    var natures="";
                                    resolveN(natures);
                                }
                                
                        });
                        changeN.then((valueN) => {                
                            const changeEtu = new Promise((resolveE, rejectE) => {                            
                            
                                        if(parseInt(valueN) ==1 || parseInt(valueN) == 2 || parseInt(valueN) == 13 || parseInt(valueN) == 14 || parseInt(valueN) == 15 || parseInt(valueN) == 16 || parseInt(valueN) == 18 || parseInt(valueN) == 19)
                                        {  
                                            $( "#id-cout-"+1).val(38);   console.log("a");           
                                        } else if(parseInt(valueN) ==20){
                                            $( "#id-cout-"+1).val(221);
                                            $( "#num_fact-"+1).val("Test PSG");
                                        }else if (parseInt(valueN) ==24) {
                                            $( "#id-cout-"+1).val(69);
                                            $( "#num_fact-"+1).val("");
                                        }else{console.log("b");
                                            $("#nature-1").val("");
                                            $( "#id-cout-"+1).val(0);
                                            $( "#num_fact-"+1).val("");
                                        }
                                        resolveE($("#nature-1").val());
                                    });
                                    changeEtu.then((value) => {  console.log(value);             
                                        //showVehicleDistance('1');
                                        $("#nature-1").change();  
                                    });
                                });
                    } else if (parseInt(dataEtude.id)==169) {
                        var cout =dataEtude.cout_kmVP;
                        const changenature = new Promise((resolve1, reject1) => {
                            $("#nature-1").val(5);
                            resolve1();
                        });
                        changenature.then((value) => {
                            const changecout = new Promise((resolve2, reject2) => {
                                    $("#nature-1").change();
                                    resolve2();
                                });
                            changecout.then((value) => {
                                $("#id-cout-1").val(parseFloat(cout));
                            });
                             
                        });    
                    } else {
                       //alert(nature);
                        if(nature =="19" || nature == "18" || nature == "27")
                        {
                            //alert("Calcul de distance en km manuel SANS CLE API du GOOGLE MAP");//SANS CLE API
                            if (parseInt(dataEtude.idDevise)==1) {
                                if (parseFloat(dataEtude.cout_kmVP)>0) {
                                    $("#div-vehicule-1").hide();
                                    $("#div-distance-coutFixe-1").show();
                                    $("#div-distance-1").hide();
                                    $("#label-cout-fixe").text(dataEtude.cout_kmVP+" "+ dataEtude.symbole+" / km");  
                                    
                                    $('#distance-shown1-1').attr('required', 'required'); 
                                    $('#distance-shown-1').removeAttr('required');                                 
                                }else{               
                                    $("#div-vehicule-1").show();
                                    $("#div-distance-coutFixe-1").hide();
                                    $("#div-distance-1").show();
                                    $('#distance-shown1-1').removeAttr('required'); 
                                    $('#distance-shown-1').attr('required', 'required');
                                } 
                                
                            }else{            
                                $("#div-vehicule-1").show();
                                $("#div-distance-coutFixe-1").hide();
                                $("#div-distance-1").show();
                                $('#distance-shown1-1').removeAttr('required'); 
                                $('#distance-shown-1').attr('required', 'required');
                            }

                            $("#div-lieu-arrivee-1").show();
                            $("#div-lieu-depart-1").show();
                            $('#lieu-depart-1').attr('required', 'required');
                            $('#lieu-depart-1').val(null);
                            $('#lieu-arrivee-1').attr('required', 'required');
                            $('#lieu-arrivee-1').val(null);
                                        
                                            
                        }
                        else
                        {
                            $("#div-vehicule-1").hide();
                            $("#div-lieu-arrivee-1").hide();
                            $("#div-lieu-depart-1").hide();
                            $("#div-distance-coutFixe-1").hide();
                            $("#div-distance-1").hide();

                            $('#lieu-depart-1').removeAttr('required');
                            $('#lieu-arrivee-1').removeAttr('required');
                            $( "#id-cout-1").val(null);
                            
                            $('#distance-shown1-1').removeAttr('required'); 
                            $('#distance-shown-1').removeAttr('required');
                            
                        } 
                        //$("#affichagepj").show();
                        //$("#choisirpj").show();
                    }
                    validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');  //ajouter by Bruce 25022022
                    //document.getElementById("nature-1").change(); 
                    validationBic();
                    validate_telephone('telephone-patient', 'error-telephone-patient');
                    
                    //console.log(cout);
                    if (parseInt(dataEtude.id)==169) {
                        
                        $("#liste-nature-1").hide();
                        $("#liste-nature-2").hide();
                        $("#liste-nature-3").hide();
                        $("#liste-nature-4").hide();
                        $("#liste-nature-5").show();
                        $("#liste-nature-6").hide();
                        $("#liste-nature-7").hide();
                        $("#liste-nature-8").hide();
                        $("#liste-nature-9").hide();
                        $("#liste-nature-10").hide();
                        $("#liste-nature-11").hide();
                        $("#liste-nature-12").hide();
                        $("#liste-nature-13").hide();
                        $("#liste-nature-14").hide();
                        $("#liste-nature-15").hide();
                        $("#liste-nature-16").hide();
                        $("#liste-nature-17").hide();
                        $("#liste-nature-18").hide();
                        $("#liste-nature-19").hide();
                        $("#liste-nature-20").hide();
                        $("#liste-nature-21").hide();
                        $("#liste-nature-22").hide();
                        $("#liste-nature-23").hide();
                        $("#liste-nature-24").hide();
                        $("#liste-nature-25").hide();
                        $("#liste-nature-26").hide();
                        $("#liste-nature-27").hide();
                        $("#liste-nature-28").hide();
                    }else if (parseInt(dataEtude.id)==183) {
                        $("#liste-nature-1").show();
                        $("#liste-nature-2").show();
                        $("#liste-nature-3").hide();
                        $("#liste-nature-4").hide();
                        $("#liste-nature-5").hide();
                        $("#liste-nature-6").hide();
                        $("#liste-nature-7").hide();
                        $("#liste-nature-8").hide();
                        $("#liste-nature-9").hide();
                        $("#liste-nature-10").hide();
                        $("#liste-nature-11").hide();
                        $("#liste-nature-12").hide();
                        //$("#liste-nature-13").hide();
                        //$("#liste-nature-14").hide();
                        //$("#liste-nature-15").hide();
                        //$("#liste-nature-16").hide();
                        $("#liste-nature-17").hide();
                        //$("#liste-nature-18").hide();
                        //$("#liste-nature-19").hide();
                        //$("#liste-nature-20").hide();
                        $("#liste-nature-21").hide();
                        $("#liste-nature-22").hide();
                        $("#liste-nature-23").hide();
                        //$("#liste-nature-24").hide();
                        $("#liste-nature-25").hide();
                        $("#liste-nature-26").hide();
                        $("#liste-nature-27").hide();
                        $("#liste-nature-28").hide();
                    }else{
                        $("#liste-nature-1").show();
                        $("#liste-nature-2").show();
                        $("#liste-nature-3").show();
                        $("#liste-nature-4").show();
                        //$("#liste-nature-5").show();
                        $("#liste-nature-6").show();
                        $("#liste-nature-7").show();
                        $("#liste-nature-8").show();
                        $("#liste-nature-9").show();
                        $("#liste-nature-10").show();
                        $("#liste-nature-11").show();
                        $("#liste-nature-12").show();
                        $("#liste-nature-13").show();
                        $("#liste-nature-14").show();
                        $("#liste-nature-15").show();
                        $("#liste-nature-16").show();
                        $("#liste-nature-17").show();
                        $("#liste-nature-18").show();
                        $("#liste-nature-19").show();
                        $("#liste-nature-20").show();
                        $("#liste-nature-21").show();
                        $("#liste-nature-22").show();
                        $("#liste-nature-23").show();
                        $("#liste-nature-24").show();
                        $("#liste-nature-25").show();
                        $("#liste-nature-26").show();
                        $("#liste-nature-27").show();
                        $("#liste-nature-28").show();
                    }                  
                }
            });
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
            var resu4 =validationBic();
			//alert (resu +','+resu1+','+resu2);
			if ((resu==false && resu1==false && resu2==false) || (resu==false || resu1==false || resu2==false || resu4==false)){
				alert ("<?php echo  trans('invalid_champ')  ?>");
				
				return false;
			}else { 
		
				var text = "<?php echo  trans('swal_msg_proof_title')  ?>"+" "+"<?php echo  trans('swal_msg_proof_content')  ?>";
	
	   return confirm(text);
			}
		}
		
        
        
        function hide_extensionfr(id_pays_rib){
            $("#"+id_pays_rib).hide();
        }
        
        function show_extensionfr(id_pays_rib){
            $("#"+id_pays_rib).show();
        }
        /*function getfile(){
            document.getElementById('rib-to-dropbox-patient').click();
            //document.getElementById('selectedfile').value=document.getElementById('rib-to-dropbox-patient').value
        }
        function getfiles(){
           document.getElementById('justificatif').click();
            //document.getElementById('selectedfiles').value=document.getElementById('justificatif').value
       	}*/
        function waiting(form){
     	   document.getElementById("formSubmit").value = "En attente de votre confirmation...";
     	    setTimeout(function() {
     	        form.submit();
     	    }, 2000);  // 3 seconds 
     	   }

        function recalculer(i){
     	 //alert('onchange');
     	   var select_value = document.getElementById('nature-' + i);
     	   var select_value = document.getElementById('nature-' + i);

     		var nature = select_value.options[select_value.selectedIndex].value;
     		//alert(nature);
     		if(nature =="19" || nature == "18")
     		{
                var pays= $("#paysEtude").val();
                if (pays.toLowerCase()!="espagne") {                   
                    setTimeout(
                    function(){ 
                        document.getElementById('calculate-'+i).click(); 
                    }, 2000); 
                }
     		}
            /* faniry param */ 
            $("#affichagepj").show();
            $("#choisirpj").show();
            gestionJustificatif(i);
            /* faniry param */ 
        }
     /* faniry param */
        /* function DesactiverCout(i ,active){
     	  // alert('onchange');
     	   var select_value = document.getElementById('nature-' + i);

     		var nature = select_value.options[select_value.selectedIndex].value;
     		//alert(nature);  
                $("#id_etude").val();
     			if ($("#id_etude").val()!=142 && $("#id_etude").val()!=144  && $("#id_etude").val()!=183) {
                    
     		        if(nature =="19" || nature == "18")
     		        {                      
     			        document.getElementById("id-cout-"+i).disabled = active;
                    }
                                
     		    }
                 if (parseInt($("#id_etude").val())==183) {
                    
                    if(nature =="19" || nature == "18")
                    {                      
                        if (parseFloat($('#id-cout-' + i).val())==38) {                               
                            $("#affichagepj").hide();
                            $("#choisirpj").hide(); 
                            $("#div-lieu-arrivee-" + i).hide();
                            $("#div-lieu-depart-" + i).hide();
                            $('#lieu-depart-' + i).removeAttr('required');
                            $('#lieu-depart-' + i).val('');
                            $('#lieu-arrivee-' + i).removeAttr('required');
                            $('#lieu-arrivee-' + i).val('');
                            $('#id-cout-' + i).removeAttr('required');                               
                        }else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show(); 
                            $("#div-lieu-arrivee-" + i).show();
                            $("#div-lieu-depart-" + i).show();
                            $('#lieu-depart-' + i).attr('required', 'required');
                            $('#lieu-depart-' + i).val('');
                            $('#lieu-arrivee-' + i).attr('required', 'required');
                            $('#lieu-arrivee-' + i).val('');
                            $('#id-cout-' + i).attr('required', 'required');                               
                        }
                    }else{
                        $("#div-vehicule-" + i).hide();
                        $("#div-lieu-arrivee-" + i).hide();
                        $("#div-lieu-depart-" + i).hide();
                        $("#div-distance-coutFixe-" + i).hide();
                        $("#div-distance-" + i).hide();

                        $('#lieu-depart-' + i).removeAttr('required');
                        $('#lieu-arrivee-' + i).removeAttr('required');
                        if (nature=="1"|| nature=="2"|| nature=="3"|| nature=="4"|| nature=="13" || nature=="14" || nature=="15" || nature=="16"){
                            if (parseFloat($('#id-cout-' + i).val())==38) {                               
                                $("#affichagepj").hide();
                                $("#choisirpj").hide();                                
                            }else{                                
                                $("#affichagepj").show();
                                $("#choisirpj").show();                                
                            }
                        }else if (nature=="20") {
                            if (parseFloat($('#id-cout-' + i).val())==221) {                               
                                $("#affichagepj").hide();
                                $("#choisirpj").hide();                                
                            }else{                                
                                $("#affichagepj").show();
                                $("#choisirpj").show();                                
                            }
                        
                        }else{
                            if (parseFloat($('#id-cout-' + i).val())==69) {                               
                                $("#affichagepj").hide();
                                $("#choisirpj").hide();                                
                            }else{                                
                                $("#affichagepj").show();
                                $("#choisirpj").show();                                
                            }
                        }
                    }
                               
                }
                if (parseInt($("#id_etude").val())==169) {
                    $("#div-vehicule-" + i).hide();
                    $("#div-lieu-arrivee-" + i).hide();
                    $("#div-lieu-depart-" + i).hide();
                    $("#div-distance-coutFixe-" + i).hide();
                    $("#div-distance-" + i).hide();

                    $('#lieu-depart-' + i).removeAttr('required');
                    $('#lieu-arrivee-' + i).removeAttr('required');
                    var couFixe = $('#coutFixeKmVP').val();
		            var cout= parseFloat($('#id-cout-' + i).val())
                    if (parseFloat(cout)==parseFloat(couFixe)) {                               
                        $("#affichagepj").hide();
                        $("#choisirpj").hide();  
                        //$("#id-cout-"+i).val(38);                              
                    }else{                                
                        $("#affichagepj").show();
                        $("#choisirpj").show();                                
                    }
                
                }

     		
     } */
     /* faniry param */

    /* faniry param */
     function DesactiverCout(i ,active){
	  // alert('onchange');
	   var select_value = document.getElementById('nature-' + i);

		var nature = select_value.options[select_value.selectedIndex].value;
		//alert(nature);
		if(nature =="19" || nature == "18")
		{
			
			document.getElementById("id-cout-"+i).disabled = active; 
                           
		}
		
    }
    /* faniry param */




        function getfile(){
            document.getElementById('rib-to-dropbox-patient').click();
            alert(document.getElementById('selectedfile').value);
            document.getElementById('selectedfile').value=document.getElementById('rib-to-dropbox-patient').value
        	}
        function getfiles(cnt,justificatif){
           // alert(cnt);
            if (cnt > 0){
            	document.getElementById(justificatif+cnt).click();
            }else{
            	//alert(justificatif);
            	document.getElementById(justificatif).click(); 
            }
            //document.getElementById('selectedfile-'+cnt).value= "rrrrr";
           // alert(document.getElementById('justificatif-'+cnt).files[0].name);
            
           // alert(document.getElementById('justificatif-'+cnt).value);
           
            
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
            
            if ($("#justificatif" ).val()!= ""){
       		  
         		validate_proof_files("#justificatif", "#label-upload-justificatif", '#formSubmit',$("#selectedfile").val(),2000000);
         		
			}
         	if ($("#rib-to-dropbox-patient" ).val()!= ""){	
         		validate_proof_files("#rib-to-dropbox-patient", "#label-upload-rib", "#formSubmit", $("#selectedfileRib").val(),2000000);
         	}
     		
            
            
        }
      //jQuery form validation function for the proof files (justificatif et RIB)
      //Modifier by Bruce 25022022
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
                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "<?php echo trans('proofs_msg') ?>"+txt_taille+"MB");
                        //$(input_submit).attr("disabled", "disabled");
                        $('#selectedfile').val('');
                        $('#justificatifRib').val('');
                        return false;
                }
                else
                {
                        $(label_id).removeClass("justificatif-error");
                       // alert(label_text);
                        $(label_id).html('<span style="color:#157095 ;">'+label_text+'</span>');
                        $(input_submit).removeAttr("disabled");
                        var nomP = $("#nomP").val();
                        var prenomP = $("#prenomP").val();
                        var nomPatient = $("#nomPatient").val();
                        var prenomPatient = $("#prenomPatient").val();
                        var noCentre = $("#noCentre").val();
                        var no_patient = $("#no_patient").val();
                        var file_data = $(input_id).prop('files')[0];
                            var form_data = new FormData();
                            form_data.append('file', file_data);
                            form_data.append('nomP', nomP);
                            form_data.append('prenomP', prenomP);
                            form_data.append('nomPatient', nomPatient);
                            form_data.append('prenomPatient', prenomPatient);
                            form_data.append('idEtude', "<?php echo $demande->idEtude; ?>");
                            form_data.append('noCentre', noCentre);
                            form_data.append('no_patient', no_patient);
                            //console.log("<//?php echo $demande->idEtude; ?>");
                            //$(input_submit).attr("disabled", true);
                            if (input_id=='#rib-to-dropbox-patient') {
                                    if ($('#selectedfileRib').val()!='' && $('#ancien-selectedfileRib').val()!=$('#selectedfileRib').val()) {
                                        document.getElementById("dialoguepj").click(); 
                                        $.ajax({
                                            type: "POST",
                                            enctype: 'multipart/form-data',
                                            url:"<?php echo site_url('home/insertFileRejeter');?>",
                                            data: form_data,
                                            processData: false,
                                            contentType: false,
                                            cache: false,

                                            success: function (resultribp) {//console.log(result);
                                                var datresultribp = JSON.parse(resultribp);
                                                if (datresultribp.resultribp==false) {
                                                    $(label_id).addClass("justificatif-error");
                                                    $(label_id).html("<i class='fa fa-warning'></i> " + label_text + " - Impossible de telecharger le fichier veuillez r�essayer ");
                                                   // $(input_submit).attr("disabled", "disabled");
                                                    //if (input_id=='#rib-to-dropbox-patient') {                                    
                                                        $('#rib-to-dropbox-patient').val('');
                                                        $('#justificatifRib').val('');
                                                    //}
                                                    
                                                    document.getElementById("idclosedialogpj").click();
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
                                                                        document.getElementById("idclosedialogpj").click();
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
                                                                        document.getElementById("idclosedialogpj").click();
                                                    }
                                                     
                                                    return true;
                                                }

                                            }
                                        });
                                    }     
                                    
                                }else{
                                    if (input_id =='#justificatif') {
                                        if ($('#selectedfile').val()!='' && $('#ancien-selectedfile').val()!=$('#selectedfile').val()) {
                                            
                                           document.getElementById("dialoguepj").click();
                                                $.ajax({
                                                type: "POST",
                                                enctype: 'multipart/form-data',
                                                url:"<?php echo site_url('home/insertFilejustificatifRejeter');?>",
                                                data: form_data,
                                                processData: false,
                                                contentType: false,
                                                cache: false,

                                                success: function (resultjust) {//console.log(result);
                                                    var datresultjust = JSON.parse(resultjust);
                                                    if (datresultjust.resultjust==false) {
                                                        $(label_id).addClass("justificatif-error");
                                                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + " - Impossible de telecharger le fichier veuillez r�essayer ");
                                                        //$(input_submit).attr("disabled", "disabled");
                                                                                            
                                                        $('#selectedfile').val('');
                                                        $('#justificatif').val('');
                                                        document.getElementById("idclosedialogpj").click();
                                                        return false;
                                                    }else{
                                                        
                                                        var id_sans=input_id.replace("#", "");
                                                        var id_pj = 'nouveau-'+id_sans;
                                                        console.log(id_pj);
                                                        if ($('#'+id_pj).val()!="") {console.log('id_pj');
                                                            $.ajax({
                                                                type: "POST",
                                                                url:"<?php echo site_url('home/deleteFilejustificatif');?>",
                                                                data: {'name':$('#'+id_pj).val(),'type':'justificatif'},

                                                                success: function (resjust) {
                                                                    $('#'+id_pj).val(datresultjust.nomFile); 
                                                                    var fileInput = document.getElementById ('justificatif');
                                                                    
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
                                                                    $('#ancien-selectedfile').val(message);
                                                                        document.getElementById("idclosedialogpj").click();
                                                                }

                                                            });
                                                        }else{console.log(datresultjust.nomFile);
                                                            $('#'+id_pj).val(datresultjust.nomFile); 
                                                            var fileInput = document.getElementById ('justificatif');
                                                            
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
                                                            $('#ancien-selectedfile').val(message);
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
                        return true;
                }
        }
//calcule cout with cout fixe modifier by Bruce 03022022		
function controlerPlafond(valKm,coutFixe,input_distance,span_distance,id_distance_km,i) {
    //var idEtude=$("#id_etude").val();/* faniry param */
    //if (parseInt(idEtude)!=183) {    /* faniry param */   
            var plafond = 40000;
            if (valKm > plafond){
                alert('Hors Plafond');
                document.getElementById(input_distance).value = "";
                document.getElementById(span_distance).value = "";
               document.getElementById(id_distance_km).value = "";
            }else{
            	document.getElementById(input_distance).value = valKm ;
                document.getElementById(span_distance).value = valKm ;
               document.getElementById(id_distance_km).value = valKm;
               
               var coutF = document.getElementById('coutFixeKmVP').value;
                var calc_cout = parseFloat(valKm)* parseFloat(coutF);
                //alert(calc_cout);
                $("#id-cout-"+i).val(calc_cout.toFixed(2));
                //spMontantTotal();
                /* faniry param */
                var select_nature = document.getElementById('nature-' + i);
                var condition = select_nature.options[select_nature.selectedIndex].getAttribute('data-condition');
                var coutBase = select_nature.options[select_nature.selectedIndex].getAttribute('data-cout');
                console.log(coutBase);
                var select_nature = document.getElementById('nature-' + i);
                    var condition = select_nature.options[select_nature.selectedIndex].getAttribute('data-condition');
                    var coutBase = select_nature.options[select_nature.selectedIndex].getAttribute('data-cout');
                    console.log(coutBase);
                if (condition === ">=") {
                    if (parseFloat(coutBase) <= parseFloat(calc_cout)) {
                        $("#affichagepj").show();
                        $("#choisirpj").show();
                    } else {
                        $("#affichagepj").hide();
                        $("#choisirpj").hide();
                    }
                } else if (condition === ">") {
                    if (parseFloat(coutBase) < parseFloat(calc_cout)) {
                        $("#affichagepj").show();
                        $("#choisirpj").show();
                    } else {
                        $("#affichagepj").hide();
                        $("#choisirpj").hide();
                    }
                } else if (condition === "<") {
                    if (parseFloat(coutBase) > parseFloat(calc_cout)) {
                        $("#affichagepj").show();
                        $("#choisirpj").show();
                    } else {
                        $("#affichagepj").hide();
                        $("#choisirpj").hide();
                    }
                } else if (condition === "<=") {
                    if (parseFloat(coutBase) >= parseFloat(calc_cout)) {
                        $("#affichagepj").show();
                        $("#choisirpj").show();
                    } else {
                        $("#affichagepj").hide();
                        $("#choisirpj").hide();
                    }
                } else if (condition === "≠") {
                    if (parseFloat(coutBase) != parseFloat(calc_cout)) {
                        $("#affichagepj").show();
                        $("#choisirpj").show();
                    } else {
                        $("#affichagepj").hide();
                        $("#choisirpj").hide();
                    }
                } else if (condition === "obligatoire") {
                    $("#affichagepj").show();
                    $("#choisirpj").show();
                } else if (condition === "sans") {
                    $("#affichagepj").hide();
                    $("#choisirpj").hide();
                }
               /* faniry param */
                
           
            } 
     //}/* faniry param */       
} 
        $(document).ready(function() {   
		$('#frmDemande').on('change', function() {
            $( ".msg_doublon").css("display","none");
            });

        }); 
        function validationCout(){
            var cout = $('#id-cout-1').val();
            console.log(parseFloat(cout));
            var pattern=/^[0-9]+(([\.\,])+[0-9]{1,2})?$/;
            var pattern2=/^[0-9]?$/;
            if (!pattern2.test(cout) && !pattern.test(cout)) {
                //console.log('number');
                $("#error-cout-patient").html("<?php echo trans('2chiffresapresvirgule'); ?>");
                $("#formSubmit").attr("disabled", "disabled");
            }else{
                
                $("#error-cout-patient").html("");
                $("#formSubmit").removeAttr("disabled");
            }
        }
    function validationBic()
    {   
        var pays =$("#paysEtude").val();
        
        var maxlengthBic=$("#nombreBicCurrent").val();
        var ok = false;
       /* if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
            maxlengthBic=11;
        }*/
        $("#bicPaiement").attr("maxlength", maxlengthBic);
        var bicValue = $("#bicPaiement").val();
        if (bicValue.length===parseInt(maxlengthBic)) {
            $("#error-bic-patient").css("display", "none");
            $("#formSubmit").removeAttr("disabled");
            ok=true;
        }
        

        if (ok==false) {
            $("#formSubmit").attr("disabled", "disabled");
            $("#error-bic-patient").css("display", "none");
            $("#error-bic-patient").css("display", "block");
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
             	$("#error-bic-patient").html("<span style='color:red!important;'>< ?php echo trans('11bichiffres'); ?></span>");
            }else{                 
             	$("#error-bic-patient").html("<span style='color:red!important;'>< ?php echo trans('8bichiffres'); ?></span>");
            }*/
            
            
        }
        return ok;
    }
          
    </script>
   

    

<div class="hold-transition login-page home-body" >
<div class="container" >
        <div class="patient-box" >
        
        <div class="login-box-body" style="background:#FAFAFA">
         <section class="content-header">
       			 <h1>
            			<?php echo trans('verif_demand') ; ?>
        		</h1>
    			</section>
                <div class="login-logo" >
                   
                </div>
    <!-- Content Header (Page header) -->
    
    <!-- Main content -->
    <section class="content" >
    <?php 
                            
        $devise= $this->session->userdata('devise');
        $symbole_rib=$etudeDemande->symboleRib;
        $nombreBic=$etudeDemande->nombreBic;
        $nombreRib=$etudeDemande->nombreRib;
        $nombrePhone=$etudeDemande->nombrePhone;
        /*switch ($devise) {
            case 'Euros':
                $symbole_rib="FR";
                if (intval($etudeDemande->id)==142 || intval($etudeDemande->id)==144) {
                    $symbole_rib="BE";
                }else{
                    if ($etudeDemande->pays) {                   
                        if (strtolower($etudeDemande->pays) == "espagne"){
                            $symbole_rib="ES";
                        }
                        if (strtolower($etudeDemande->pays) == "allemagne"){
                            $symbole_rib="DE";
                        }
                        if (strtolower($etudeDemande->pays) == "pologne"){
                            $symbole_rib="PL";
                        }
                    }
                }
                break;
            case 'Zloty':
                $symbole_rib = "PL";
                break;
            case 'Forint':
                $symbole_rib = "HU";
                break;
            case 'Dollars':
                $symbole_rib = "USD";
                break;
                                    
        }*/
        //Nombre symbole RIB ajouter by Bruce 04022022
        $nbrSymboleRib=strlen($symbole_rib);
    ?>
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom" style="background:#FAFAFA">
        <!-- Mettre le champ disable ajout� par Dolly 02032022 -->
       
            <ul class="nav nav-tabs" >
                 <li class="active"><h4><a href="#tab_1" data-toggle="tab"><?php echo trans('demand') ; ?> N°<?php echo $demande->id; ?></a><h4></li>
            </ul>
            
            <div class="tab-content" >
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
					<?php if (in_array($demande->idEtude, ["138", "155", "149","158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308","152","172","173","174","177","178","179","182","184","185","186","187","188","192","193","194","195","197","198","202","203","204","205","206","207","208","211","212","213","214","222","223","224","225","226","227","228","231","233","236","239","242","243","257","259","264","268","269","274","287","289","301","304","315","345"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165","187", "2492", "568", "1105"])) { ?>
                    <?php }else{ ?>
                    <div style="color:red; font-size:14px !important; display:none" class="msg_doublon">
                        <?php echo trans('msg_doublon') ; ?>
                    </div>
                        <?php $msgConfirm_verifier = sprintf(trans('if_verif_request') , $demande->id); ?>
                     <?php $msgConfirm_reject = sprintf(trans('if_reject_request') , $demande->id); ?>                     
                     <?php if ($this->session->flashdata("doublon_msg") != null){
                                    echo "<span style='color: red;font-size: 18px;'>" . $this->session->flashdata("doublon_msg")['msg'] . "</span>";
                                }?>
                    <!--form  onSubmit="return labo_action(<?php echo $demande->id; ?>,'<?php echo $msgConfirm_verifier; ?>','<?php echo $msgConfirm_reject; ?>');" action="" method="post" id="frmDemande" enctype="multipart/form-data" -->
                    
                    <form  onSubmit="" action="" method="post" id="frmDemande" enctype="multipart/form-data" >
                    <div class="form-group">
						 <div class="form-group">
                            <label><b><?php echo trans('registration_study_code') ; ?> : </b></label> <?php echo $demande->codeEtude; ?>
                        </div>
                            <label><b><?php echo trans('status') ; ?> : </b></label> <?php 
													if ($demande->statut=='CHECK_REQUEST') echo trans('CHECK_REQUEST') ;  
													 elseif ($demande->statut=='NEW') echo trans('NEW') ; 
													 elseif ($demande->statut=='CORRECTED') echo trans('CORRECTED') ; 
													 elseif ($demande->statut=='CHECKED') echo trans('CHECKED') ;
													 elseif ($demande->statut=='VALIDATED_PS') echo trans('VALIDATED_PS') ;
													 elseif ($demande->statut=='PENDING_LABO') echo trans('PENDING_LABO') ;
													 elseif ($demande->statut=='VALIDATED_LABO') echo trans('VALIDATED_LABO') ;
													 elseif ($demande->statut=='PAID') echo trans('PAID') ;
													 
													if ($demande->statut=='REJECTED'){
                                                        /* fiche 107 */
													 /* if (in_array($user_role, ["patients", "labo"])){ 
                                                            echo trans('REJECTED') .' '.trans('by') .'  '. "Pharmaspecific";
                                                        }else{
                                                            echo trans('REJECTED') .' '.trans('by') .'  '. $demande->nom_refus . ' - ';
													if ($demande->role_refus=='administrator') echo trans('administrator') ;  
													 elseif ($demande->role_refus=='checker') echo trans('verificator') ; 
													 elseif ($demande->role_refus=='validator') echo trans('validator') ; 
													 elseif ($demande->role_refus=='patients') echo trans('patient') ;
													 elseif ($demande->role_refus=='labo') echo "Labo"; */
                                                        if (in_array($user_role, ["patients"])){ 
                                                                echo trans('REJECTED') .' '.trans('by') .' ';
                                                                if ($demande->role_refus=='administrator') echo trans('Pharmaspecific') ;  
                                                                elseif ($demande->role_refus=='checker') echo trans('Pharmaspecific') ; 
                                                                elseif ($demande->role_refus=='validator') echo trans('Pharmaspecific') ; 
                                                                elseif ($demande->role_refus=='patients') echo trans('Pharmaspecific') ;
                                                                elseif ($demande->role_refus=='labo') echo "Labo";
                                                            }else{
                                                                echo trans('REJECTED') .' '.trans('by') .'  '. $demande->nom_refus . ' - ';
                                                                if ($demande->role_refus=='administrator') echo trans('administrator') ;  
                                                                elseif ($demande->role_refus=='checker') echo trans('verificator') ; 
                                                                elseif ($demande->role_refus=='validator') echo trans('validator') ; 
                                                                elseif ($demande->role_refus=='patients') echo trans('patient') ;
                                                                elseif ($demande->role_refus=='labo') echo "Labo";
                                                     /* fiche 107 */
													}
                                                }
										
						if($demande->correction == "1"):
						echo " (".trans('CORRECTED') ." ".trans('by') ." ". trans('demandeur')  ." "."</strong> </span>".trans('le') ." <strong> ". $demande->dateTreatment ."</strong>".")";
						endif;
						?>   
                        </div></br>
						<div class="form-group">
                            <label><b><?php echo trans('num_center') ; ?></b></label>
							<input type="text" onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)"
                            id="noCentre" name="noCentre" value="<?php echo $demande->noCentre; ?>" class="form-control" <?php echo $disabled; ?>/> <!-- desactive ajout� par Dolly 02032022 -->
                        </div>
                    
                    <!--input type="hidden" name="noCentre" value ="< ?php echo $demande->noCentre; ?>">
                     <input type="hidden" name="noPatient" value ="< ?php echo $demande->noPatient; ?>">
                     <input type="hidden" name="codeEtude" value ="< ?php echo $demande->codeEtude; ?>">
                     <input type="hidden" name="idEtude" value ="< ?php echo $demande->idEtude; ?>">

                     <input type="hidden" name="ancien_no_centre" value ="< ?php echo $demande->noCentre; ?>">
                     <input type="hidden" name="ancien_no_patient" value ="< ?php echo $demande->noPatient; ?>">
                     <input type="hidden" name="ancien_code" value ="< ?php echo $demande->codeEtude; ?>">
                     <input type="hidden" name="ancien_initiale_patient" value ="< ?php echo $demande->initialesPatient; ?>">
                     
                     <input type="hidden" name="ancien_typePaiement" value ="< ?php echo $demande->typePaiement; ?>"> 
                     <input type="hidden" name="ancien_nomPaiement" value ="< ?php echo $demande->nomPaiement; ?>"> 
                     <input type="hidden" name="ancien_telephonePaiement" value ="< ?php echo $demande->telephonePaiement; ?>">
                     <input type="hidden" name="ancien_emailPaiement" value ="< ?php echo $demande->emailPaiement; ?>">
                      <input type="hidden" name="ancien_adressePaiement" value="< ?php echo $demande->adressePaiement;?>">
                         <input type="hidden" name="ancien_nature" value ="< ?php echo $demande->idNature; ?>">
                          <input type="hidden" name="ancien_nb_cv" value ="< ?php echo $demande->nb_cv;?>">
                         <input type="hidden" name="ancien_numero_cheque" value ="< ?php echo $demande->numero_cheque;?>">
                         <input type="hidden" name="ancien_date" value ="< ?php echo $demande->date;?>">
                         <input type="hidden" name="ancien_lieu_arrivee" value = "< ?php echo $demande->lieu_arrivee;?>">
                         <input type="hidden" name="ancien_lieu_depart" value ="< ?php echo $demande->lieu_depart;?>">
                         <input type="hidden" name="ancien_distance_trajet" value = "< ?php echo $demande->distance_trajet;?>" >
                         <input type="hidden" name="ancien_ribPaiement" value="< ?php echo $demande->ribPaiement; ?>"-->
                         
                         <!--recuperation pays dans devise,cout fixe,symbole RIB ajouter by Bruce 03022022-->
                         <input type="hidden" id="paysEtude" name="paysEtude" value="<?php echo $etudeDemande->pays; ?>">
                         <input type="hidden" id="id_devise" name="id_devise" value="<?php echo $this->session->userdata('iddevise');?>">
                         <input type="hidden" id="id_etude" name="id_etude" value="<?php echo $demande->idEtude;?>">
                         <input type="hidden" id="coutFixeKmVP" name="coutFixeKmVP" value="<?php echo $demande->cout_kmVP; ?>">
                         <input type="hidden" id="symboleRibCurrent" name="symboleRibCurrent" value="<?php echo $symbole_rib; ?>">
                         <input type="hidden" id="nombreRibCurrent" name="nombreRibCurrent" value="<?php echo $nombreRib; ?>">
                         <input type="hidden" id="nombreBicCurrent" name="nombreBicCurrent" value="<?php echo $nombreBic; ?>">
                         <input type="hidden" id="nombrePhoneCurrent" name="nombrePhoneCurrent" value="<?php echo $nombrePhone; ?>">
                         
                         <input type="hidden" name="ancien_bicPaiement" value="<?php echo $demande->bicPaiement; ?>">
                         <input type="hidden" name="ancien_name_bankPaiement" value="<?php echo $demande->name_bankPaiement; ?>">
                         <input type="hidden" name="ancien_paysPaiement" value="<?php echo $demande->paysPaiement; ?>">
                         <input type="hidden" name="ancien_villePaiement" value="<?php echo $demande->villePaiement; ?>">
                         <input type="hidden" name="ancien_codepostalPaiement" value="<?php echo $demande->codepostalPaiement; ?>">
                         <input type="hidden" name="ancien_ruePaiement" value="<?php echo $demande->ruePaiement; ?>">
                         
                        
                            <!-- ajout code Etude, num patient, num centre, initiales patient pour ?tre modifiable by Lalaina 24092021-->
                             
                            
                                <div class="form-group">
                                    <label><b><?php echo trans('num_patient') ; ?></b></label>
                                    <input type="text"  
                                    id="no_patient" name="noPatient" value="<?php echo $demande->noPatient; ?>" class="form-control" <?php echo $disabled; ?> />
                                </div>
                        
                        </br>
                        <legend><h4><a href="#" data-toggle="tab"><?php echo trans('demandeur') ; ?></a></h4></legend>
						<div class="col-xs-6">
						<U><b><?php echo trans('demandeur') ; ?></b></U></br>
						
						<div class="form-group">
                            <label><b><?php echo trans('name') ; ?></b></label>
							<input disabled  type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)" 
							name="nomDemandeur" value="<?= $pseudonymize_demander ? pseudonymizeName($demande->nomDemandeur, "") : $demande->nomDemandeur; ?>" class="form-control" <?php echo $disabled; ?> />
                        </div>
                        
			<div class="form-group">
                            <label><b><?php echo trans('firstname') ; ?></b></label>
                            <input disabled  type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
							name="prenomDEmandeur" value="<?= $pseudonymize_demander ? pseudonymizeName("", $demande->prenomDemandeur) : $demande->prenomDemandeur; ?>" class="form-control"  <?php echo $disabled; ?> />
                        </div></div>
						<div class="col-xs-6">
						<U><b><?php echo trans('txt_patient') ; ?></b></U></br>
						<div class="form-group">
                            <label><b><?php echo trans('name') ; ?></b></label>
							<input <?php echo $disabledNomPatient; ?>  type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)" 
							name="nom_patient" value="<?= $auth_user_is_pseudonymized ? pseudonymizeName($demande->nom, "") : $demande->nom; ?>" class="form-control" <?php echo $disabled; ?> />
							<input  type="hidden"  id="nom" name="nom"  value="<?php echo $demande->nom; ?>">
                        </div>
                        
			<div class="form-group">
                            <label><b><?php echo trans('firstname') ; ?></b></label>
                            <input <?php echo $disabledNomPatient; ?>  type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
							name="prenom_patient" value="<?= $auth_user_is_pseudonymized ? pseudonymizeName( "", $demande->prenom) : $demande->prenom; ?>" class="form-control"  <?php echo $disabled; ?> />
							<input  type="hidden"  id="prenom" name="prenom"  value="<?php echo $demande->prenom; ?>">
                        </div></div></br>
				<div class="form-group">
				</br>
				</div>	
				
				<legend><h4><a href="#" data-toggle="tab"><?php echo trans('beneficiaire'). "/".trans('paiement') ; ?></a></h4></legend>	
			<div class="form-group" style="width:49%">
                            <label><b><?php echo trans('type_paiement') ; ?></b></label>
                            <select class="form-control" name="typePaiement" required <?php echo $disabled; ?> >
                                    <option value="PATIENT" <?php if($demande->typePaiement == "PATIENT"){ echo "selected"; } ?>>Patient</option>
                                    <option value="TIER" <?php if($demande->typePaiement == "TIER"){ echo "selected"; } ?>><?php echo trans('tiers') ; ?></option>
                            </select>
                        </div>
						
			<div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_name') ; ?></b></label>
                            <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
							name="nomPaiement" value="<?= $pseudonymize_demand ? pseudonymizeBeneficiaryName($demande->nomPaiement) : $demande->nomPaiement ?>" class="form-control" <?php echo $disabled; ?> />
                        </div>
									
			<div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_email') ; ?></b></label>
                            <input type="email" name="emailPaiement" id="email-patient" value="<?= $pseudonymize_demand ? pseudonymizeEmail($demande->emailPaiement, $demande->nom, $demande->prenom) : $demande->emailPaiement; ?>" class="form-control" onchange="javascript:validate_email('email-patient', 'error-email-patient')" <?php echo $disabled; ?> />
							<div id="error-email-patient" class="email-error"></div></div>
						
                            <div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_phone') ; ?></b></label>
                            <input type="text" class="form-control" <?php echo $disabled; ?>  id="telephone-patient"  maxlength="<?php echo $nombrePhone;?>" name="telephonePaiement" placeholder="" value="<?= $pseudonymize_demand ? pseudonymizePhone($demande->telephonePaiement) : $demande->telephonePaiement; ?>"
									onkeypress="return (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validate_telephone('telephone-patient', 'error-telephone-patient')"> <!-- desactive ajouté par Dolly 02032022 -->
                                    <div id="error-telephone-patient" class="telephone-error"></div>
                        </div>
            <div class="form-group" style="width:49%">
                <label><b><?php echo trans('paysPaiement') ; ?></b></label>
                <input type="text" class="form-control" <?php echo $disabled; ?>  name="paysPaiement" id="paysPaiement" value="<?php echo $demande->paysPaiement;?>" placeholder="<?php echo trans('paysPaiement') ; ?>" onkeyup="javascript:insertAdresse()" required>               
            </div>
            <div class="form-group" style="width:49%">
                <label><b><?php echo trans('villePaiement') ; ?></b></label>
                <input type="text" class="form-control" <?php echo $disabled; ?>  name="villePaiement" id="villePaiement" value="<?php echo $demande->villePaiement;?>" placeholder="<?php echo trans('villePaiement') ; ?>" onkeyup="javascript:insertAdresse()" required>               
            </div>
            <div class="form-group" style="width:49%">
                <label><b><?php echo trans('codepostalPaiement') ; ?></b></label>
                <input type="text" class="form-control" <?php echo $disabled; ?>  name="codepostalPaiement" id="codepostalPaiement" value="<?php echo $demande->codepostalPaiement;?>" placeholder="<?php echo trans('codepostalPaiement') ; ?>" required>               
            </div>
            <div class="form-group" style="width:49%">
                <label><b><?php echo trans('ruePaiement') ; ?></b></label>
                <input type="text" class="form-control" <?php echo $disabled; ?>  name="ruePaiement" id="ruePaiement" value="<?= $pseudonymize_demand ? "" : $demande->ruePaiement;?>" placeholder="<?php echo trans('ruePaiement') ; ?>" onkeyup="javascript:insertAdresse()" required>
            </div>				
                
			<div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_address') ; ?></b></label>
                             <input type="text" class="form-control" <?php echo $disabled; ?> name="adressePaiement" id="adressePaiement" value="<?= $pseudonymize_demand ? pseudonymizeAddress($demande->adressePaiement) : $demande->adressePaiement;?>" placeholder="<?php echo trans('adresse_select') ; ?>" onclick="javascript:get_lat_and_long('adressePaiement', '');" onfocus = "DesactiverAdresse(true);" onblur = 'DesactiverAdresse(false);' >
            </div></br>		
			<fieldset>
			<legend><h4><a href="#" data-toggle="tab"><?php echo trans('Amount_fees_reimburse') ;?></a></h4></legend>	
			 
                            <div class="form-group">
                               
                                <div id="depensesRow">
                                            <?php
                                            for($cnt = 1; $cnt < 2; $cnt++) : ?>
                                                <div class="row rowDep" >
                                                    <div class="col-xs-3">
                                                        <label><?php echo trans('nature_of_expense') ;?> <span style="color:red;">*</span></label>
                                                        <!-- faniry param -->
                                                        <!-- fiche 104 -->
                                                        <!-- <select class="form-control" id="nature-< ?php echo $cnt; ?>" name="nature"  onchange="showVehicleDistance(< ?php echo $cnt; ?>) ; gestionJustificatif(< ?php echo $cnt; ?>)"   required > -->
                                                        <select class="form-control" id="nature-<?php echo $cnt; ?>" 
                                                                name="nature"  onchange="showVehicleDistance(<?php echo $cnt; ?>) ; gestionJustificatif(<?php echo $cnt; ?>)"   
                                                                    required <?php echo $disabled; ?> >
                                                        <option value="" ><?php echo trans('please_make_choice') ;?></option>
                                                                <?php foreach ($parametrages as $nature) : ?>
                                                                    <?php
                                                                        $selected = ($nature->id == $natureDemandeId) ? 'selected' : '';
                                                                    ?>
                                                                    <option 
                                                                        value="<?php echo $nature->id; ?>" 
                                                                        data-cout="<?php echo $nature->cout; ?>" 
                                                                        data-condition="<?php echo ($nature->symbole === '?') ? '≠' : htmlspecialchars($nature->symbole); ?>" 
                                                                        data-usetype-visite="<?php echo $nature->useTypeVisite; ?>" 
                                                                        <?php echo $selected; ?>>
                                                                        <?php echo trans($nature->code); ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                        </select>
                                                        <!-- fiche 104 -->
                                                        <!-- faniry param -->

														<br>
                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-vehicule-<?php echo $cnt; ?>">
                                                             <label for="list-chevaux-<?php echo $cnt; ?>"><?php  echo trans('choose_the_number_of_horses') ;?></label>

                                                            <!--select class="form-control" name="nb_cv" id="list-chevaux-< ?php echo $cnt; ?>" onchange="javascript:change_voiture_cv('distance-without-km-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>')" <?php echo $disabled; ?> >
                                                                  
                                   
                                                                    <option <?php if("1 ou 2 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="1 ou 2 CV">1 ou 2 CV</option>
                                                                    <option <?php if("3 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="3 CV">3 CV</option>
                                                                    <option <?php if("4 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="4 CV">4 CV</option>
                                                                    <option <?php if("5 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="5 CV">5 CV</option>
                                                                    <option <?php if("6 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="6 CV">6 CV</option>
                                                                    <option <?php if("7 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="7 CV">7 CV</option>
                                                                    <option <?php if("8 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="8 CV">8 CV</option>
                                                                    <option <?php if("9 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="9 CV">9 CV</option>
                                                                    <option <?php if("10 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="10 CV">10 CV</option>
                                                                    <option <?php if("11 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="11 CV">11 CV</option>
                                                                    <option <?php if("12 CV" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="12 CV">12 CV</option>>
                                                                   <option <?php if("13 CV et +" == $demande->nb_cv) : ?>selected="selected" <?php endif; ?> value="13 CV et +">13 CV et +</option>
                                                                    
                                                            </select-->
                                                            <select class="form-control" name="nb_cv" id="list-chevaux-<?php echo $cnt; ?>" onchange="javascript:change_voiture_cv('distance-without-km-<?php echo $cnt; ?>','distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','date','km_5000-<?php echo $cnt; ?>','km_5000_addition-<?php echo $cnt; ?>','km_5000_20000-<?php echo $cnt; ?>','km_5000_20000_addition-<?php echo $cnt; ?>','km_20000-<?php echo $cnt; ?>','km_20000_addition-<?php echo $cnt; ?>')">                                                            
                                                                <option value="" disabled selected hidden><?php echo 'Nombre chevaux' ?></option>
                                                                <?php foreach($liste_chevaux  as $key => $value_cv) : ?>
                                                                    <option <?php if($value_cv->id == $demande->id_nb_cv) : ?>selected="selected" <?php endif; ?> value="<?php echo $value_cv->id; ?>"><?php echo trans($value_cv->nombre_cheveaux); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            
                                                            <input  type="hidden"  id="km_5000-<?php echo $cnt; ?>" name="km_5000-<?php echo $cnt; ?>"  value="<?php if($chevauxDemande){ echo $chevauxDemande->km_5000;}else{ echo '0';} ?>">
                                                            <input  type="hidden"  id="km_5000_addition-<?php echo $cnt; ?>" name="km_5000_addition-<?php echo $cnt; ?>"  value="<?php if($chevauxDemande){echo $chevauxDemande->km_5000_addition;}else{ echo '0';}  ?>">
                                                            <input  type="hidden"  id="km_5000_20000-<?php echo $cnt; ?>" name="km_5000_20000-<?php echo $cnt; ?>"  value="<?php if($chevauxDemande){echo $chevauxDemande->km_5000_20000;}else{ echo '0';} ; ?>">
                                                            <input  type="hidden"  id="km_5000_20000_addition-<?php echo $cnt; ?>" name="km_5000_20000_addition-<?php echo $cnt; ?>"  value="<?php if($chevauxDemande){echo $chevauxDemande->km_5000_20000_addition;}else{ echo '0';}  ?>">
                                                            <input  type="hidden"  id="km_20000-<?php echo $cnt; ?>" name="km_20000-<?php echo $cnt; ?>"  value="<?php if($chevauxDemande){echo $chevauxDemande->km_20000;}else{ echo '0';}  ?>">
                                                            <input  type="hidden"  id="km_20000_addition-<?php echo $cnt; ?>" name="km_20000_addition-<?php echo $cnt; ?>"  value="<?php if($chevauxDemande){echo $chevauxDemande->km_20000_addition;}else{ echo '0';}  ?>">
                                                       
                                                        </div>
                                                         <div class="input-group" style="width:100%"> 
                                                         <?php $accompagnateur = "";

                                                                if ($demande->accompagnateur == 1 ){

                                                                $accompagnateur="checked";

                                                                }?>
                                                            <input type="checkbox" class="checkboxes" <?php echo $accompagnateur;?> id="accompagnateur"  name="accompagnateur" /><b><?php  echo "  ". trans('accompagnateur') ;?></b> 
        												</div>

                                                       <!--    <div class="vehicule-particulier vehicule-particulier-< ?php echo $cnt; ?>">
                                                            <label for="carte-grise" id="label-carte-grise">< ?php  echo trans('gray_card');?> <span style="color:red;">*</span></label>
                                                            <input class="carte-grise" id="carte-grise-< ?php echo $cnt; ?>" type="file" name="carte_grise"  onclick="javascript:reinitialise_file2(< ?php echo $cnt; ?>)" >  
        													<label id="label-upload-carte_grise-< ?php echo $cnt; ?>"><span style="color:red;"></span> </label>
        													<i class="fa  text-danger cursor-pointer"  aria-hidden="true" style="float: right;margin-top: -18px;"></i>
                                      						<span class="help-block" style="color:red">*< ?php echo utf8_encode(trans('justificatif_carte_grise')); ?>
                                                                    </span>
                                                        </div>-->
                                                    </div>
                                                    <!-- fiche 104 -->
                                                    <!-- <div class="col-xs-3"> -->
                                                    <div class="col-xs-2">
                                                    <!-- fiche 104 -->
                                                        <label><?php echo trans('date_visit') ;?> <span style="color:red;">*</span></label>
                                                        <!-- fiche 104 -->
                                                         <!-- <div class="input-group date" style="width:50%"> -->
                                                         <div class="input-group date" style="width:100%">
                                                        <!-- fiche 104 -->
                                                                <div class="input-group-addon">
                                                                    <i class="fa fa-calendar"></i>
                                                                </div>
                                                            <input type="text" value="<?php echo $demande->date; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" id="date" name="date" autocomplete="on" required <?php echo $disabled; ?> onchange="javascript:changeDatevisite('distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','date','<?php echo $cnt; ?>');">
                                                        </div>
                                                       
                                                        <br>
                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-depart-<?php echo $cnt; ?>">
                                                                <label for="lieu-depart-<?php echo $cnt; ?>"><?php  echo trans('lieu_depart') ;?> <span style="color:red;">*</span></label>
                                                                <input type="text" class="form-control input-depart" id="lieu-depart-<?php echo $cnt; ?>" name="lieu_depart" value = "<?php echo $demande->lieu_depart;?>"
                                                                   onclick="javascript:get_lat_lng('lieu-depart-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>');"
                                                                   onchange="javascript:recalculer('<?php echo $cnt; ?>');" <?php echo $disabled; ?> >
                                                                <input id="departLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                <input id="departLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                        </div>
                                                    </div>
                                                    <!-- fiche 104 -->
                                                    <div class="col-xs-2" id="type-visite-container-<?php echo $cnt; ?>" style="display: none;">
                                                        <label><?php echo trans('type_visite'); ?> <span style="color:red;">*</span></label>
                                                        <select
                                                            class="form-control" id="type-visite-<?php echo $cnt; ?>"
                                                            name="type_visite" <?php echo $disabled; ?>>
                                                        </select>
                                                    </div>
                                                    <!-- <div class="col-xs-3"> -->
                                                    <div class="col-xs-2">
                                                    <!-- fiche 104 -->
                                                        <label><?php echo trans('num_fact') ;?> </label>
                                                        <div class="input-group" style="width:100%">
                                                            <input type="text" class="form-control" id="num_fact" name="numero_cheque" value="<?php echo $demande->numero_cheque; ?>">
                                                        </div>
                                                        
                                                        <br>
                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-arrivee-<?php echo $cnt; ?>">
                                                                    <label for="lieu-arrivee-<?php echo $cnt; ?>"><?php  echo trans('lieu_arrivee') ;?> <span style="color:red;">*</span></label>
                                                                    <input type="text" class="form-control input-arrivee" id="lieu-arrivee-<?php echo $cnt; ?>" name="lieu_arrivee" value = "<?php echo $demande->lieu_arrivee;?>"
                                                                            onclick="javascript:get_lat_lng('lieu-arrivee-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>');"
                                                                           
                                                                   onchange="javascript:recalculer('<?php echo $cnt; ?>');" <?php echo $disabled; ?> >
                                                                    <input id="arriveeLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                    <input id="arriveeLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                            </div>
                                                             <br>
                                                         
                                                            </div>
                                                             <!-- fiche 104 -->
                                                        <!-- <div class="col-xs-3"> -->
                                                        <div class="col-xs-3">
                                                        <!-- fiche 104 -->
                                                            <label><?php echo trans('total_cost_including_tax') ;?> <span style="color:red;" id='custom_span_ttc<?php echo $cnt; ?>'>*</span></label>
                                                            <div class="input-group" style="width:75%">
                                                                    <span class="input-group-addon" ><?php echo  $InfoDevise->symbole;?></span>
                                                                    <!-- faniry param -->
                                                                    <!-- <input type="number" step=".01" value="< ?php echo $demande->cout; ?>"  class="form-control demande-cout" name="cout" autocomplete="off" id="id-cout-< ?php echo $cnt; ?>" required onchange="javascript:recalculer(< ?php echo $cnt;?>);" onkeyup="javascript:validationCout()" onfocus = "DesactiverCout(< ?php echo $cnt; ?> ,true);" onblur = 'DesactiverCout(< ?php echo $cnt; ?> ,false);' < ?php echo $disabled; ?> >
                                                                    <input type="hidden" id="id-coutAncien-< ?php echo $cnt; ?>"> -->
                                                                    <!-- faniry param -->
                                                                    <!-- faniry param -->
                                                                    <input type="number" step=".01" value="<?php echo $demande->cout; ?>" default="0" class="form-control demande-cout" name="cout" autocomplete="off" id="id-cout-<?php echo $cnt; ?>" required oninput="javascript:recalculer(<?php echo $cnt; ?>);" onkeyup="javascript:validationCout()" onfocus="DesactiverCout(<?php echo $cnt; ?>, true);" onblur='$("#error-cout").html("");DesactiverCout(<?php echo $cnt; ?>, false);' <?php echo $disabled; ?>>
                                                                    <input type="hidden" id="id-coutAncien-<?php echo $cnt; ?>">
                                                                    <!-- faniry param -->
                                                                   
                                                            </div>
                                                            <div id="error-cout-patient" class="telephone-error"></div>
                                                            <br>
                                                            <?php  // afficher les cout fixe due lamonnaie 
                                                                    $affiche_coutFixe ="";
                                                                    if ($this->session->userdata('iddevise')>1){// si la devise en cours n 'est as euro
                                                                        $affiche_coutFixe =" (".$InfoDevise->cours." ".$InfoDevise->symbole." / km)";
                                                                        
                                                                    }else{
                                                                        if ($demande->cout_kmVP > 0){
                                                                            $affiche_coutFixe =" (".  $demande->cout_kmVP." ".$InfoDevise->symbole." / km)" ;
                                                                        }
                                                                    }
                                                              ?>
                                                              
                                                            <!--  <div class="vehicule-particulier vehicule-particulier-< ?php echo $cnt; ?>" id="div-distance-< ?php echo $cnt; ?>" style="width:75%">
                                                                <label for="distance-< ?php echo $cnt; ?>">< ?php  echo trans('distance_trajet');?></label>
                                                                <input type="hidden" class="form-control" id="distance-< ?php echo $cnt; ?>" name="distance_trajet" placeholder="km"  value = "< ?php echo $demande->distance_trajet;?>" />
                                                                <input type="hidden" class="form-control" id="distance-without-km-< ?php echo $cnt; ?>" placeholder="km" value="< ?php echo str_replace("km", "", $demande->distance_trajet);?>" />
                                                                <input type="text" class="form-control" id="distance-shown-< ?php echo $cnt; ?>" name="distance_trajet" value = "< ?php echo $demande->distance_trajet;?>"  onchange="javascript:recalculer(< ?php echo $cnt;?>);" />
                                                        	</div>
                                                        	 -->
                                                        	
                                                        	 <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-coutFixe-<?php echo $cnt; ?>" style="width:75%">
                                                                <label for="distance-<?php echo $cnt; ?>" id="label-cout-fixe"><?php if (intVal($demande->idEtude)==183) {echo trans('distance_trajet') ;}else{ echo trans('distance_trajet') .$affiche_coutFixe;}?></label>
                                                                <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="distance_trajet" placeholder="km"  value = "<?php echo $demande->distance_trajet;?>" />
                                                                <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="<?php echo str_replace("km", "", $demande->distance_trajet);?>" />
                                                               <!--   <input type="text" class="form-control" id="distance-shown-< ?php echo $cnt; ?>" name="distance_trajet" value = "< ?php echo $demande->distance_trajet;?>"  < ?php echo $disabled; ?> onchange="javascript:recalculer(< ?php echo $cnt;?>);" /><!-- /*disabled*/ SANS CLE API  enlever onchange="javascript:recalculer(< ?php echo $cnt;?>);"-->
                                                        
                                                        	    <input type="number"  maxlength ="10" step=".01"  class="form-control distance-shown-<?php echo $cnt; ?>" id="distance-shown1-<?php echo $cnt; ?>" value = "<?php echo $demande->distance_trajet;?>"  <?php echo $disabled; ?>  placeholder="km" onblur='javascript:controlerPlafond(this.value,"<?php echo  $demande->cout_kmVP;?>","distance-<?php echo $cnt; ?>", "distance-shown-<?php echo $cnt; ?>","distance-without-km-<?php echo $cnt; ?>",<?php echo $cnt;?>);' onkeyup='$("#error-cout").html("");javascript:controlerPlafond(this.value,"<?php echo  $demande->cout_kmVP;?>","distance-<?php echo $cnt; ?>", "distance-shown-<?php echo $cnt; ?>","distance-without-km-<?php echo $cnt; ?>",<?php echo $cnt;?>);' />
                                                        	
                                                        	</div>
                                                            <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-<?php echo $cnt; ?>" style="width:75%">
                                                                <label for="distance-<?php echo $cnt; ?>" id="label-cout-fixe"><?php  echo trans('distance_trajet') ;?></label>
                                                                <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="distance_trajet" placeholder="km"  value = "<?php echo $demande->distance_trajet;?>" />
                                                                <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="<?php echo str_replace("km", "", $demande->distance_trajet);?>" />
                                                                <!--input type="text" class="form-control" id="distance-shown-<?php echo $cnt; ?>" name="distance_trajet" value = "<?php echo $demande->distance_trajet;?>"  onchange="javascript:recalculer(<?php echo $cnt;?>);" /-->
                                                                <input type="number" <?php echo $disabled; ?> step=".01" class="form-control distance-shown-<?php echo $cnt; ?>" id="distance-shown-<?php echo $cnt; ?>" name="distance_trajet" value = "<?php echo $demande->distance_trajet;?>" onblur="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','date','<?php echo $cnt; ?>');" onkeyup="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','date','<?php echo $cnt; ?>');" onchange="javascript:changeDistance('distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');"/>
                                                        </div>
                                                        	
                                                    </div>
														
                                                </div>
												
                                                <input style="visibility:hidden;" id="calculate-<?php echo $cnt; ?>" type="button" value="Calculer" onclick="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');" />
                                    <?php 
                                    endfor; ?>
                                </div>
                                                 
                 
                                 
                               
                        </fieldset>
                        <fieldset>
                         <legend><h4><a href="#" data-toggle="tab"><?php echo trans("num_rib") .'('.trans('rib_status') .')';?></a></h4></legend>	
                        	
                            <div class="form-group" style="width:50%">
                            <label><b><?php echo trans('name_bank')  ?></b></label>
                            
                            <div class="input-group col-xs-12" style="width:95%">
                                <input type="text" class="form-control input-paiement-patient" id="name_bankPaiement" name="name_bankPaiement" value="<?= $pseudonymize_demand ? pseudonymizeBankName($demande->name_bankPaiement) : $demande->name_bankPaiement; ?>" <?php echo $disabled; ?> required>
                            </div>
                            <br>
                            	<?php $statutRib = trans($this->rib_status["first_demand"]);
                                     if (!empty($demande->statusRIB)){
                                        $statutRib =trans($this->rib_status[$demande->statusRIB]) ;
                                 }
                                 ?>
                                 
                                 <label><b><?php echo trans('num_rib') .' ('. $statutRib.')'?></b></label>
                                 <div class="input-group col-xs-12" style="width:95%">                   
                                
                                            <span class="input-group-addon" id="symboleRib"><?php echo $symbole_rib?></span>
                                            
                                                <input  type="text" class="form-control input-paiement-patient" id="input-rib-paiement-patient" name="ribPaiement" maxlength="25" placeholder="" value="<?= $pseudonymize_demand ? substr(pseudonymizeRib($demande->ribPaiement), $nbrSymboleRib) : substr($demande->ribPaiement,$nbrSymboleRib); ?>"
                                            onkeypress="return (event.charCode > 64 && event.charCode < 91)
                                            || (event.charCode > 96 && event.charCode < 123)
                                            || (event.charCode > 47 && event.charCode < 58)"  onkeyup="javascript:validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient')" <?php echo $disabled; ?>>
                                            <span class="input-group-addon">BIC</span>
                                            <input type="text" class="form-control input-paiement-patient" id="bicPaiement" name="bicPaiement" value="<?= $pseudonymize_demand ? pseudonymizeBic($demande->bicPaiement) : $demande->bicPaiement; ?>" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 47 && event.charCode < 58)" <?php echo $disabled; ?>  onkeyup="javascript:validationBic()" required>
                            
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
                                <div class="col-xs-3" style="width:51%">
                                        
                                        <legend><h4><a href="#" data-toggle="tab"><?php echo trans('uploaded_rib') ;?></a></h4></legend>	
                                        <div style="width:100%">
											<?php 
												$filename = site_url($this->config->item('folder_name_rib') . $demande->ribUpload);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf")
												{
													?>
														<iframe 
                                                        src="<?php echo site_url('ViewFile/showfilePdf?file='. $demande->ribUpload.'&file2=folder_name_rib'); ?>" 
                                                        width="150" 
                                                        height="150" 
                                                        title="" 
                                                        border-width:2px
                                                        draggable="false"
                                                        style="pointer-events: none;"></iframe><br/>
												        <a id="dynamicLinkribpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
													<?php
												}
												else
												{
													?>
														<img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage/'. $demande->ribUpload.'/folder_name_rib'); ?>" style="width: 150px; height: 150px;" oncontextmenu="return false;"/><br/>
													    <?php if (($demande->ribUpload != "") && (strlen($file_extension) <=4)) { ?>
													    <a id="dynamicLinkrib" href="" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                    <?php }?>
                                                    <?php
												} 
											?>
												
				                        </div> 
										<div class="form-group">
										
                                        <label id="label-upload-rib-patient"><?php echo trans('upload_copie_RIB') ;?> </label>
                                        <input type="file" name="ribToDropboxPatient" id="rib-to-dropbox-patient" style="display:none" <?php echo $disabled; ?>  onchange="getFileInfo(0,'selectedfileRib','rib-to-dropbox-patient'); " />
										<input type="text" id="selectedfileRib" />
                                        <input type="hidden" id="ancien-selectedfileRib" style="width:40%"/>
										<input type="button" value="<?php echo trans('select_file') ; ?>" onclick="getfiles(0,'rib-to-dropbox-patient');" />
                                        <input type="hidden" id="nouveau-justificatifRib" name="nouveau-justificatifRib" value=""/>
										<label id="label-upload-rib"><span style="color:red;"></span> </label>
										
										</div>
                                    </div>
                                    <div class="col-xs-3" style="width:49%">
                                       
                                       <legend><h4><a href="#" data-toggle="tab"><?php echo trans('proof_sent') ;?></a></h4></legend>	
                                        <div style="width:100%" id="affichagepj">
											<?php 
                                                if (!empty($demande->justificatif)) 
                                                {
                                                    $filename = site_url($this->config->item('folder_name_justificatif') . $demande->justificatif);
                                                    $file = explode(".", $filename);
                                                    $file_extension = end($file);
                                                    
                                                    if($file_extension=="pdf" || $file_extension=="PDF")
                                                    {
                                                        ?>
                                                            <iframe 
                                                            src="<?php echo site_url('ViewFile/showfilePdf?file='. $demande->justificatif.'&file2=folder_name_justificatif'); ?>" 
                                                            width="150" 
                                                            height="150" 
                                                            title="" 
                                                            border-width:2px
                                                            draggable="false"
                                                            style="pointer-events: none;"></iframe> <br/>
                                                            
                                                            <a id="dynamicLinkpjpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                            <img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage/'. $demande->justificatif.'/folder_name_justificatif'); ?>" style="width: 150px; height: 150px;" oncontextmenu="return false;"/><br/>
                                                            <?php if (($demande->justificatif != "") && (strlen($file_extension) <=4)) { ?>
                                                            <a id="dynamicLinkpj" href="" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                            <?php }?>
                                                        <?php
                                                    }
                                                } 
											?>
											<div class="form-group" id="choisirpj">
                                                                    <!--<label for="justificatif-< ?php //echo $cnt; ?>" id="label-justificatif-< ?php //echo $cnt; ?>">Justificatif</label>-->
                                                                    <label for="justificatif" id="label-justificatif"><?php echo trans('upload_proof') ;?></label>
                                                                    <!--<input class="justificatif" id="justificatif-<?php //echo $cnt; ?>" type="file" name="depenses_justificatif_<?php //echo $cnt; ?>" required>-->
                                                                    <input class="justificatif" id="justificatif" type="file" name="depenses_justificatif" style="display:none" <?php echo $disabled; ?>  onchange="getFileInfo(0,'selectedfile','justificatif'); " />
                                                                    <input type="text" id="selectedfile" />
                                                                    <input type="hidden" id="ancien-selectedfile" style="width:40%"/>
																	<input type="button" value="<?php echo trans('select_file') ; ?>" onclick="getfiles(0,'justificatif');" />
																	<input type="hidden" id="nouveau-justificatif" name="nouveau-justificatif" value=""/>
																	<label id="label-upload-justificatif"><span style="color:red;"></span> </label>
																	<span class="help-block" style="color:red">
																	*<?php echo(trans('justificatif_carte_grise') ); ?>
																	</span>
                                            </div>
				                        </div> 
                                    </div>
									
                                </div>
                            </div>
							
                        </fieldset>
                        <?php if($detailsAudit != null): ?>
							<div class="box-body no-padding">
                        </br>
							
							<legend><h4><a href="#" data-toggle="tab"><?php echo trans('story_change') ;?></a></h4></legend>
                                <table class="table table-striped">
                                        <tr>
											
											<th>
                                                Action
                                            </th>
											<th>
                                                <?php echo trans('detail_action') ; ?>
                                            </th>
											<th>
                                                <?php echo trans('commentary') ; ?>
                                            </th>
											<th>
                                                <?php echo trans('date_action') ; ?>
                                            </th>
											
                                            <th>
                                                <?php echo trans('user') ; ?>
                                            </th>
                                           
										</tr>
                                        
                                            <?php foreach($detailsAudit as $audit): ?>
                                                <tr>
													
													<td>
													 <?php if ($audit->action=='CHECK_REQUEST') echo trans('CHECK_REQUEST') ;  
													 elseif ($audit->action=='VALIDATE_REQUEST') echo trans('VALIDATE_REQUEST') ; 
													 elseif ($audit->action=='VALIDATE_LABO_REQUEST') echo trans('VALIDATE_LABO_REQUEST') ;
													 elseif ($audit->action=='REFUSE_LABO_REQUEST') echo trans('REFUSE_AFTER_VALIDATED_REQUEST_LABO') ;
													 elseif ($audit->action=='REFUSE_REQUEST') echo trans('REFUSE_REQUEST') ;
													 elseif ($audit->action=='MODIFY_NEW_REQUEST') echo trans('MODIFY_NEW_REQUEST') ;
													 elseif ($audit->action=='MODIFY_VALID_REQUEST') echo trans('MODIFY_VALID_REQUEST') ;
													 elseif ($audit->action=='SEND_LABO_REQUEST') echo trans('SEND_LABO_REQUEST') ;
													 elseif ($audit->action=='ACCEPT_REMB_REQUEST') echo trans('ACCEPT_REMB_REQUEST') ;
													 elseif ($audit->action=='REFUSE_REMB_REQUEST') echo trans('REFUSE_REMB_REQUEST') ;
													 elseif ($audit->action=='REFUSE_CHECKED_REQUEST') echo trans('REFUSE_CHECKED_REQUEST') ;
													 elseif ($audit->action=='REFUSE_AFTER_CHECKED_REQUEST') echo trans('REFUSE_AFTER_CHECKED_REQUEST') ;
													 elseif ($audit->action=='WAITING_REQUEST') echo trans('WAITING_REQUEST') ;
													 elseif ($audit->action=='VALIDATE_MASSE_NEW_REQUEST') echo trans('VALIDATE_MASSE_NEW_REQUEST') ;
													 elseif ($audit->action=='REFUSE_MASSE_NEW_REQUEST') echo trans('REFUSE_MASSE_NEW_REQUEST') ;
													 elseif ($audit->action=='UPDATE_MASSE_WAITING_REQUEST') echo trans('UPDATE_MASSE_WAITING_REQUEST') ;
													 elseif ($audit->action=='FOR_LABO_COMMENT') echo trans('FOR_LABO_COMMENT') ;
													 elseif ($audit->action=='MODIFY_REFUSE_NEW_REQUEST') echo trans('MODIFY_REFUSE_NEW_REQUEST') ;
													?>
													</td>
													<td>
                                                        <?php if($pseudonymize_demand) : ?>
                                                            <div><?php
                                                                $detailModif = [];
                                                                if ($audit->detail_modif) {
                                                                    $detailModif = json_decode(pseudonymizeDetail_modifAuditrail(json_decode($audit->detail_modif), [
                                                                        "name" => $demande->nom,
                                                                        "firstname" => $demande->prenom,
                                                                        "beneficiary_name" => $demande->nomPaiement,
                                                                        "rib" => $demande->ribPaiement,
                                                                        "bic" => $demande->bicPaiement,
                                                                        "address" => $demande->adressePaiement,
                                                                        "email" => $demande->emailPaiement,
                                                                        "phone" => $demande->telephonePaiement,
                                                                        "bank" => $demande->name_bankPaiement
                                                                    ]));
                                                                } ?>
                                                                <?php foreach($detailModif as $detail){ ?>
                                                                    <span>-<?= trans($detail->label1) ?>: <b><?php echo trans($detail->oldVal) ?></b> <?php echo trans($detail->label2) ?> <b><?php echo trans($detail->newVal) ?></b></span><br>
                                                                <?php } ?>
                                                            </div>
                                                        <?php else : ?>
                                                            <div><?php
                                                                $detailModif = [];
                                                                if ($audit->detail_modif) {
                                                                    $detailModif = json_decode(pseudonymizeDetail_modifAuditrail(json_decode($audit->detail_modif), [
                                                                        "name" => $demande->nom,
                                                                        "firstname" => $demande->prenom
                                                                    ]));
                                                                } ?>
                                                                <?php foreach($detailModif as $detail){ ?>
                                                                    <span>-<?php echo trans($detail->label1) ?>: <b><?php echo trans($detail->oldVal) ?></b> <?php echo trans($detail->label2) ?> <b><?php echo trans($detail->newVal) ?></b></span><br>
                                                                <?php } ?>
                                                            </div>
                                                        <?php endif ?>
                                                    </td>
                                                    <!-- fiche 107 -->
													<!-- <td>< ?php echo $audit->verificatorComment." ".$audit->validatorLaboComment." ".$audit->validatorComment." ".$audit->payerComment; ?></td> -->
													<td>
                                                        <?php 
                                                            if ($demande->role_refus=='labo') echo $audit->verificatorComment." ".$audit->validatorComment." ".$audit->payerComment;
                                                            else echo $audit->verificatorComment." ".$audit->validatorLaboComment." ".$audit->validatorComment." ".$audit->payerComment;
                                                        ?>
                                                    </td>
                                                    <!-- fiche 107 -->
                                                     <td><?php 
                                                        $dates       = new DateTime($audit->date_modif);
                                                        $resultNow   = $dates->format('d-m-Y H:i:s');
                                                        echo $resultNow; 
														?>
													</td>
                                                    <!-- fiche 107 -->
													<td>
													<?php
                                                        $ci = &get_instance();
                                                        $ci->load->model('User');
                                                        $usr = $ci->user->getById($audit->id_user);
                                                        ?>
                                                        <!-- < ?php echo $usr->nom." ".$usr->prenom;  ?> -->
                                                        <?php 
                                                            if ($usr->role =='labo') echo trans('registration_laboratory') ;  
                                                            elseif ($usr->role =='patients') echo trans('txt_patient') ; 
                                                            else echo trans('Pharmaspecific') ;
                                                        ;?>
                                                    </td>
                                                    <!-- fiche 107 -->
                                                  
                                                    <!--td>< ?php //echo $audit->description;  ?></td-->
                                                    
                                                </tr>
                                            <?php endforeach; ?>
											</table>
                                
							</div>
							<?php endif;?></br>
                        	         
                              
                        	
                            <div class="form-group">
							<legend><h4><a href="#" data-toggle="tab"><?php echo trans('commentary') ;?></a></h4></legend>
                     
                     		<div class="col-xs-12">
						
								<div class="form-group">
                            		<label><b><?php echo trans('verificator') ; ?></b></label>
									<input type="text" style="width:100%" disabled value ="Pharmaspecific">
                        		</div>
                        		<div class="form-group">
                            		<label><b><?php echo trans('Date_of_verification') ; ?></b></label>
									<input type="text" style="width:100%" disabled value ="<?php if($demande->date_verif == '00/00/0000') {
							    echo "";
                                    } else {
                                        echo $demande->date_verif; 
                                    }
                                    
                                ?>"> 
                            
                        		</div>
                        		<div class="form-group">
                            		<label><b><?php echo trans('commentary_verificator') ; ?></b></label>
									<textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->verificatorComment ; ?></textarea>
                            
                        		</div>
                        		<div class="form-group">
                            		<label><b><?php echo trans('Date_of_validation') ; ?></b></label>
									<input type="text" style="width:100%" disabled value ="<?php if($demande->date_valid == '00/00/0000') {
                                      echo "";
                                    } else {
                                        echo $demande->date_valid ; 
                                    }?>">
                            
                        		</div>
                        		<div class="form-group">
                            		<label><b><?php echo trans('Validator_comment') ; ?></b></label>
									<textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->validatorComment ; ?></textarea>
                            
                        		</div>
                        		<div class="form-group">
                            		<label><b><?php echo trans('Laboratory_validation_date') ; ?></b></label>
									<input type="text" style="width:100%" disabled value ="<?php if($demande->date_valid_labo== '00/00/0000') {
                                        echo "";
                                    } else {
                                        echo $demande->date_valid_labo; 
                                    }  
                                ?>"> 
                            
                        		</div>
                        		<div class="form-group">
                            		<label><b><?php echo trans('Laboratory_comment') ; ?></b></label>
									<textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->validatorLaboComment ; ?></textarea>
                            
                        		</div>
                        		<div class="form-group">
                            		<label><b><?php echo trans('payement_date') ; ?></b></label>
									<input type="text" style="width:100%" disabled value ="<?php 
                                if($demande->date_reelle_paiement == '00/00/0000') {
                                    echo "";
                                } else {
                                    echo $demande->date_reelle_paiement;
                                }
                                ?>">
                            
                        		</div>
                        		<div class="form-group">
                            		<label><b><?php echo trans('commentary') ; ?></b></label>
									<textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->payerComment ; ?></textarea>
                            
                        		</div>
                        		<div class="form-group">
                            		<label><b><?php echo trans('refund_date') ; ?></b></label>
									<input type="text" style="width:100%" disabled value ="<?php 
                                if($demande->date_refus == '00/00/0000') {
                                    echo "N/A";
                                } else {
                                    echo $demande->date_refus;
                                }?>">
                            
                        		</div>                       	
                                
                                <div style="color:red; font-size:14px !important; display:none" class="msg_doublon">
                                    <?php echo trans('msg_doublon') ; ?>
                                </div>
                             
			
                                <div class="form-group">	
                                
                                    <br><br>
                                    <div class="form-group">
                                        <?php if($demande->statut == "REJECTED"):?>
                                            <a href="<?php echo site_url('dashboard') ?>" class="btn btn-primary"><?php echo trans('cancel') ; ?></a>
                                            <div style="display:none">
                                                <input type="submit" id="formSubmite" name="formSubmite" class="btn btn-primary" value="<?php echo trans('edit') ; ?>" />
                                            </div>                                            
                                            <input type="button" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('edit') ; ?>" onclick="javascript:labo_actione()"/>
                                        <?php endif; ?>
                                            <a href="<?php echo site_url('dashboard') ?>" class="btn btn-primary"><?php echo trans('back') ; ?></a>
                                        <a href="<?php echo site_url('/demandes/pdf_demande/'.$demandeinfo['id']); ?>" class="btn btn-primary" target="_blank"><?php echo trans('form_demand_pdf') ; ?></a>
                                        
                                    </div>
                                </div> 
                        
                       
                    </form>
                    <?php } ?>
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
    <div id="dialogepatienter" style="display: none;" align="center"  >
        <p><?php echo trans("patienter")  ?></p>
    </div>
</div>
<input type="hidden" id="dialoguepj" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
 
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <!--div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Telechargement fichier</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div-->
                <div class="modal-body">
                    Veuillez patientez...
                </div>
                <div class="modal-footer">
                    <input type="button" id="idclosedialogpj" class="btn btn-secondary" data-dismiss="modal" value="close"/>
                </div>
            </div>
        </div>
    </div>
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
	<link href="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/themes/blitzer/jquery-ui.css"
    rel="stylesheet" type="text/css" />
    <script>
	$("#verified").click(function() {
            $("#verificatorComment").prop("required", false);
           });
        $("#refused").click(function() {
            $("#verificatorComment").prop("required", true);
			});
    //controle doublon ajouter by Bruce 25022022        
    function labo_actione(id,msgverifier,msgrefuser){
        var noCentre=$("#noCentre").val();
        var id="<?php echo $demande->id; ?>";
        var noPatient=$("#no_patient").val();
        var idEtude=$("#id_etude").val();
        var nature=$("#nature-1").val();
        var date=$("#date").val();
        var cout=parseFloat($("#id-cout-1").val());
        //var accompagnateur=$("#accompagnateur").val();
        var accompagnateurcheckbox=$('#accompagnateur').is(':checked');
        var accompagnateur=0;
        if (accompagnateurcheckbox==true) {
            accompagnateur=1
        }
        returnvalue=false;
            $.ajax({
                type:'POST',
                url:"<?php echo site_url('dashboard/checkDoublonDemande');?>",
                data:{'id':id,'noCentre': noCentre,'noPatient': noPatient,'idEtude': idEtude,'nature': nature,'date': date,'cout': cout,'accompagnateur': accompagnateur},
                success:function(datas){console.log('a');
                    data = JSON.parse(datas);
                    if (data['result']==true) {//
                    console.log('true');
                        $( ".msg_doublon").css("display","block");
                        //returnvalue= false;
                    }else{
                        //returnvalue= true;//
                        console.log('false');
                        document.getElementById('formSubmite').click();
                        //document.getElementById('frmDemande').submit();
                    }
                }
                
            });
    }
    function insertAdresse(){
       var pays=$('#paysPaiement').val();
       var ville=$('#villePaiement').val();
       var rue=$('#ruePaiement').val();
       $('#adressePaiement').val(rue+', '+ville+', '+pays);
   }
      //desactive input adresse add by Bruce 03052022   
    function DesactiverAdresse(active){	  
        document.getElementById("adressePaiement").disabled = active; 
            
    }

    
    /* faniry param */
    function gestionJustificatif(cnt) {
        /* fiche 104 */
        var select_nature = document.getElementById('nature-' + cnt);
        var useTypeVisite = select_nature.options[select_nature.selectedIndex].getAttribute('data-usetype-visite');
        var typeVisiteContainer = document.getElementById('type-visite-container-' + cnt);
        var typeVisiteSelect = document.getElementById('type-visite-' + cnt);
        var selectedNatureId = select_nature.value;
        var idTypeVisite = "<?php echo $demande->idTypeVisite; ?>";

        if (useTypeVisite == "1") {
            // Afficher le champ type de visite
            typeVisiteContainer.style.display = "block";

            // Faire une requête AJAX pour récupérer les types de visite
            $.ajax({
                type: 'POST',
                url: "<?php echo site_url('dashboard/getTypeVisites'); ?>",
                data: { idNature: selectedNatureId, idEtudes: "<?php echo $demande->idEtude; ?>" },
                success: function(response) {
                    var typeVisites = JSON.parse(response);

                    // Vider et remplir le select des types de visite
                    typeVisiteSelect.innerHTML = '<option value=""><?php echo trans('please_make_choice'); ?></option>';
                    typeVisites.forEach(function(type) {
                        var conditionSymbol = type.symbole === '?' ? '≠' : type.symbole;
                        var selected = (parseInt(type.id) == parseInt(idTypeVisite)) ? "selected" : "";
                        typeVisiteSelect.innerHTML += '<option value="' + type.id + '" data-cout="' + type.cout + '" data-condition="' + conditionSymbol + '" ' + selected + '>' + type.nomVisite + '</option>';
                    });
                },
                error: function() {
                    console.error("Erreur lors du chargement des types de visite.");
                }
            });

        } else {
            // Cacher le champ type de visite et réinitialiser sa valeur
            typeVisiteContainer.style.display = "none";
            typeVisiteSelect.innerHTML = "";
        }

        // Reste du code pour la gestion des justificatifs
        var condition = select_nature.options[select_nature.selectedIndex].getAttribute('data-condition');
        var coutInput = document.getElementById('id-cout-' + cnt);
        var valeurCout = parseFloat(coutInput.value);
        var seuilCout = parseFloat(select_nature.options[select_nature.selectedIndex].getAttribute('data-cout'));
        if (typeVisiteSelect && typeVisiteSelect.value !== "") {
            var selectedTypeOption = typeVisiteSelect.options[typeVisiteSelect.selectedIndex];
            condition = selectedTypeOption.getAttribute('data-condition');
            seuilCout = parseFloat(selectedTypeOption.getAttribute('data-cout'));
        }
       /* fiche 104 */ 
        //console.log(seuilCout);
        //console.log(condition);

        if (condition === '>=') {
            console.log('ato2');
            if (parseFloat(seuilCout) <= parseFloat(valeurCout)) {
                $("#affichagepj").show();console.log('ato22');
                $("#choisirpj").show();
            } else {
                $("#affichagepj").hide();
                $("#choisirpj").hide();
            }
        } else if (condition === '>') {
            console.log('ato3');
            if (parseFloat(seuilCout) < parseFloat(valeurCout)) {
                $("#affichagepj").show();
                $("#choisirpj").show();
            } else {
                $("#affichagepj").hide();
                $("#choisirpj").hide();
            }
        } else if (condition === '<') {
            console.log('ato4');
            if (parseFloat(seuilCout) > parseFloat(valeurCout)) {
                $("#affichagepj").show();
                $("#choisirpj").show();
            } else {
                $("#affichagepj").hide();
                $("#choisirpj").hide();
            }
        } else if (condition === '<=') {
            console.log('ato5');
            if (parseFloat(seuilCout) >= parseFloat(valeurCout)) {
                $("#affichagepj").show();
                $("#choisirpj").show();
            } else {
                $("#affichagepj").hide();
                $("#choisirpj").hide();
            }
        } else if (condition === '≠') {
            console.log('ato6');
            if (parseFloat(seuilCout) != parseFloat(valeurCout)) {
                $("#affichagepj").show();
                $("#choisirpj").show();
            } else {
                $("#affichagepj").hide();
                $("#choisirpj").hide();
            }
        } else if (condition === 'obligatoire') {
            console.log('ato7');
            $("#affichagepj").show();
            $("#choisirpj").show();
        } else if (condition === 'sans') {
            console.log('ato8');
            $("#affichagepj").hide();
            $("#choisirpj").hide();
        }  
    }
    /* faniry param */
    </script>
    </script>


<?php $this->load->view('footer'); ?>
     
   