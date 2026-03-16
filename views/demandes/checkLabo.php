<?php $this->load->view('header'); ?>
<?php $user_role = $user["role"]; 

$disabled = "";
if(!in_array($user_role, ["administrator", "labo"])):
$disabled = "disabled='disabled'";
endif;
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
    //validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');
    //validationBic();
    
    //si etude id= 142 et 144 ajouter by Bruce 18022022
    var cout = "<?php echo $demande->cout;?>";
    var idEtude = "<?php echo $demande->idEtude; ?>";
    var idNature = "<?php echo $demande->idNature; ?>";
    var coutF = "<?php echo $etudeDemande->cout_kmVP; ?>";
    if (parseInt(idEtude)==142 || parseInt(idEtude)==144) {
        $("#div-distance-1").hide();
        $("#div-distance-coutFixe-1").hide();
        /*if (parseFloat(cout)<=parseFloat(coutF)) {
            if (parseInt(idNature)==1 || parseInt(idNature)==2 || parseInt(idNature)==3 || parseInt(idNature)==4 || parseInt(idNature)==13 || parseInt(idNature)==14 || parseInt(idNature)==15 || parseInt(idNature)==16 || parseInt(idNature)==18 || parseInt(idNature)==19 || parseInt(idNature)==25 || parseInt(idNature)==26 || parseInt(idNature)==27 || parseInt(idNature)==28) {
                $("#affichagepj").hide();
                $("#choisirpj").hide();
            }
        } */       
    }
    //validate_telephone('telephone-patient', 'error-telephone-patient');
    if (parseInt(idEtude)==169) {
        $("#nature-1").val(5);
        $("#liste-nature-1").hide();
        $("#liste-nature-2").hide();
        $("#liste-nature-3").hide();
        $("#liste-nature-4").hide();
        //$("#liste-nature-5").hide();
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
        /*var couFixe="<?php echo $demande->cout_kmVP; ?>";
        if (parseFloat(cout)==parseFloat(couFixe)) {                               
            $("#affichagepj").hide();
            $("#choisirpj").hide(); 
        }*/
    }
    if (parseInt(idEtude)==183) {
        /*$("#liste-nature-1").hide();
        $("#liste-nature-2").hide();*/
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
        if(idNature =="19" || idNature == "18"){
            if (parseFloat(cout)==76) {                               
                /*$("#affichagepj").hide();
                $("#choisirpj").hide();*/ 
                $("#div-lieu-arrivee-" + 1).hide();
                $("#div-lieu-depart-" + 1).hide();
                $('#lieu-depart-' + 1).removeAttr('required');
                $('#lieu-depart-' + 1).val('');
                $('#lieu-arrivee-' + 1).removeAttr('required');
                $('#lieu-arrivee-' + 1).val('');
                $('#id-cout-' + 1).removeAttr('required');                                
                $("#div-distance-coutFixe-" + 1).hide();                             
            }else{
                $("#div-distance-coutFixe-" + 1).show();                                
                /*$("#affichagepj").show();
                $("#choisirpj").show();*/ 
                $("#div-lieu-arrivee-" + 1).show();
                $("#div-lieu-depart-" + 1).show();
                $('#lieu-depart-' + 1).attr('required', 'required');
                $('#lieu-depart-' + 1).val('');
                $('#lieu-arrivee-' + 1).attr('required', 'required');
                $('#lieu-arrivee-' + 1).val('');
                $('#id-cout-' + 1).attr('required', 'required');                               
            }
        }else if (idNature=="1"|| idNature=="2"|| idNature=="3"|| idNature=="4"|| idNature=="13" || idNature=="14" || idNature=="15" || idNature=="16") {
            $("#div-vehicule-" + 1).hide();
            $("#div-lieu-arrivee-" + 1).hide();
            $("#div-lieu-depart-" + 1).hide();
            $("#div-distance-coutFixe-" + 1).hide();
            $("#div-distance-" + 1).hide();

            $('#lieu-depart-' + 1).removeAttr('required');
            $('#lieu-arrivee-' + 1).removeAttr('required');
            /*if (parseFloat(cout)==76) {                               
                $("#affichagepj").hide();
                $("#choisirpj").hide();  
                //$("#id-cout-"+i).val(76);                              
            }else{                                
                $("#affichagepj").show();
                $("#choisirpj").show();                                
            }*/
        }else if (idNature=="20") {
            $("#div-vehicule-" + 1).hide();
            $("#div-lieu-arrivee-" + 1).hide();
            $("#div-lieu-depart-" + 1).hide();
            $("#div-distance-coutFixe-" + 1).hide();
            $("#div-distance-" + 1).hide();

            $('#lieu-depart-' + 1).removeAttr('required');
            $('#lieu-arrivee-' + 1).removeAttr('required');
            /*if (parseFloat(cout)==221) {                               
                $("#affichagepj").hide();
                $("#choisirpj").hide();
                //$("#id-cout-"+1).val(221);                                
            }else{                                
                $("#affichagepj").show();
                $("#choisirpj").show();                                
            }*/
        }else{
            $("#div-vehicule-" + 1).hide();
            $("#div-lieu-arrivee-" + 1).hide();
            $("#div-lieu-depart-" + 1).hide();
            $("#div-distance-coutFixe-" + 1).hide();
            $("#div-distance-" + 1).hide();

            $('#lieu-depart-' + 1).removeAttr('required');
            $('#lieu-arrivee-' + 1).removeAttr('required');
            /*if (parseFloat(cout)==69) {                               
                $("#affichagepj").hide();
                $("#choisirpj").hide(); 
                //$("#id-cout-"+1).val(69);                               
            }else{                                
                $("#affichagepj").show();
                $("#choisirpj").show();                                
            }*/
        }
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
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA0FJPds3OJH-NMbH2MYuM5I6Tzt88bjz0&libraries=places,geometry&sensor=true" async defer></script>
    
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
	<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/jquery-ui.js" type="text/javascript"></script>
	<link href="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/themes/blitzer/jquery-ui.css"
    rel="stylesheet" type="text/css" />
   
     <!-- bootstrap datepicker -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
    
<script>
 

	//Redirect to https POUR TEST 
		if (location.protocol != 'https:')
		{
 			location.href = 'https:' + window.location.href.substring(window.location.protocol.length);	
		}
		//Calcul Kilometrage modifier by Bruce 03022022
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
			if(nature =="19" || nature == "18" || nature == "27")
			{
				//alert("Calcul de distance en km manuel SANS CLE API du GOOGLE MAP");//SANS CLE API
                if (parseInt(id_devise)==1) {
                    if (parseFloat(coutF)>0) {
                        //si id etude 142 et 144 ajouter by Bruce 18022022
                        if (parseFloat(idEtude)==142 || parseFloat(idEtude)==144) {
                                                            
                            $("#div-vehicule-" + cnt).hide();
                            $("#div-distance-coutFixe-" + cnt).hide(); 
                            $('#distance-shown1-' + cnt).removeAttr('required'); 
                            $('#distance-shown-' + cnt).removeAttr('required');
                            $('#list-chevaux-' + cnt).removeAttr('required');               
                           /* if (parseFloat(cout)<=parseFloat(coutF)) {                               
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
                        }else if(parseFloat(idEtude)==183){
                            //if (parseFloat(cout)==76) {  
                                $("#id-cout-"+cnt).val(76);                             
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
                        }else{
                            $("#div-vehicule-" + cnt).hide();
                            $("#div-distance-coutFixe-" + cnt).show();
                            $('#distance-shown1-' + cnt).attr('required', 'required'); 
                            $('#distance-shown-' + cnt).removeAttr('required');
                            $('#list-chevaux-' + cnt).removeAttr('required');
                            $("#div-distance-" + cnt).hide();                        
                            $( "#id-cout-"+cnt).val(null);                            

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
                        $( "#id-cout-"+cnt).val(null);

                        $("#div-lieu-arrivee-" + cnt).show();
                        $("#div-lieu-depart-" + cnt).show();
                        $('#lieu-depart-' + cnt).attr('required', 'required');
                        $('#lieu-depart-' + cnt).val('');
                        $('#lieu-arrivee-' + cnt).attr('required', 'required');
                        $('#lieu-arrivee-' + cnt).val('');
                    } 
                    
                }else{            
                    /*$("#div-vehicule-" + cnt).show();
                    $("#div-distance-coutFixe-" + cnt).hide();
                    $('#distance-shown1-' + cnt).removeAttr('required');
                    $('#distance-shown-' + cnt).attr('required', 'required'); 
                    $("#div-distance-" + cnt).show();
                    $( "#id-cout-"+cnt).val(null);
                    $("#div-vehicule-" + cnt).hide();
                    $("#div-distance-coutFixe-" + cnt).show();
                    $('#distance-shown1-' + cnt).attr('required', 'required'); 
                    $('#distance-shown-' + cnt).removeAttr('required');
                    $('#list-chevaux-' + cnt).removeAttr('required');
                    $("#div-distance-" + cnt).hide();
                    $( "#id-cout-"+cnt).val(null);

                    $("#div-lieu-arrivee-" + cnt).show();
                    $("#div-lieu-depart-" + cnt).show();
                    $('#lieu-depart-' + cnt).attr('required', 'required');
                    $('#lieu-depart-' + cnt).val('');
                    $('#lieu-arrivee-' + cnt).attr('required', 'required');
                    $('#lieu-arrivee-' + cnt).val('');
                }
                              
                                
			}
			else
			{   //si id etude 142 et 144 ajouter by Bruce 18022022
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
                    /*if (nature=="1"|| nature=="2"|| nature=="3"|| nature=="4"|| nature=="13" || nature=="14" || nature=="15" || nature=="16" || nature=="25" || nature=="26" || nature=="27" || nature=="28"){
                        if (parseFloat(cout)<=parseFloat(coutF)) {                               
                            $("#affichagepj").hide();
                            $("#choisirpj").hide();                                
                        }else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show();                                
                        }
                    }else{
                        $("#affichagepj").show();
                        $("#choisirpj").show();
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
                       // if (parseFloat(cout)==76) {                               
                           /* $("#affichagepj").hide();
                            $("#choisirpj").hide();  
                            $("#id-cout-"+cnt).val(76);                              
                        /*}else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show();                                
                        }
                        $( "#num_fact").val("");
                    }else if (nature=="20") {
                        //if (parseFloat(cout)==221) {                               
                            /*$("#affichagepj").hide();
                            $("#choisirpj").hide();
                            $("#id-cout-"+cnt).val(221);                                
                       /* }else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show();                                
                        }
                        $( "#num_fact").val("Test PSG");
                    
                    }else if(nature=="24"){
                        //if (parseFloat(cout)==69) {                               
                            /*$("#affichagepj").hide();
                            $("#choisirpj").hide(); 
                            $("#id-cout-"+cnt).val(69);                               
                       /* }else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show();                                
                        }
                        $( "#num_fact").val("");
                    }else{
                        //if (parseFloat(cout)==69) {                               
                            /*$("#affichagepj").hide();
                            $("#choisirpj").hide(); 
                            $("#id-cout-"+cnt).val(0); 
                            $("#nature"+cnt).val("");                              
                       /* }else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show();                                
                        }
                        $( "#num_fact").val("");
                    }
                }else if(parseFloat(idEtude)==169){
                    if (nature=="5") {
                        $("#div-vehicule-" + cnt).hide();
                        $("#div-lieu-arrivee-" + cnt).hide();
                        $("#div-lieu-depart-" + cnt).hide();
                        $("#div-distance-coutFixe-" + cnt).hide();
                        $("#div-distance-" + cnt).hide();

                        $('#lieu-depart-' + cnt).removeAttr('required');
                        $('#lieu-arrivee-' + cnt).removeAttr('required');
                        var couFixe = $('#coutFixeKmVP').val();
                        $("#id-cout-"+cnt).val(couFixe);
                        /*$("#affichagepj").hide();
                        $("#choisirpj").hide();                        
                    }else{
                        $("#div-vehicule-" + cnt).hide();
                        $("#div-lieu-arrivee-" + cnt).hide();
                        $("#div-lieu-depart-" + cnt).hide();
                        $("#div-distance-coutFixe-" + cnt).hide();
                        $("#div-distance-" + cnt).hide();

                        $('#lieu-depart-' + cnt).removeAttr('required');
                        $('#lieu-arrivee-' + cnt).removeAttr('required');
                        $("#id-cout-"+cnt).val("");
                        /*$("#affichagepj").hide();
                        $("#choisirpj").hide(); 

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
                   /* $("#affichagepj").show();
                    $("#choisirpj").show();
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
                            $("#div-vehicule-" + cnt).hide();
                            $("#div-distance-coutFixe-" + cnt).show();
                            $('#distance-shown1-' + cnt).attr('required', 'required'); 
                            $('#distance-shown-' + cnt).removeAttr('required');
                            $('#list-chevaux-' + cnt).removeAttr('required');
                            $("#div-distance-" + cnt).hide();   
                            $("#id-cout-" + cnt).attr('disabled',false);                     
                            $("#id-cout-" + cnt).val('');
                            
                            $("#div-lieu-arrivee-" + cnt).show();
                            $("#div-lieu-depart-" + cnt).show();
                            $('#lieu-depart-' + cnt).attr('required', 'required');
                            $('#lieu-depart-' + cnt).val('');
                            $('#lieu-arrivee-' + cnt).attr('required', 'required');
                            $('#lieu-arrivee-' + cnt).val('');
                    }else{               
                        $("#div-vehicule-" + cnt).show();
                        $("#div-distance-coutFixe-" + cnt).hide();
                        $('#distance-shown1-' + cnt).removeAttr('required'); 
                        $('#distance-shown-' + cnt).attr('required', 'required');
                        $('#list-chevaux-' + cnt).attr('required', 'required'); 
                        $("#div-distance-" + cnt).show();   
                        $("#id-cout-" + cnt).attr('disabled',false);                     
                        $("#id-cout-" + cnt).val('');
                        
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
                    $("#id-cout-" + cnt).attr('disabled',false);                     
                    $("#id-cout-" + cnt).val('');

                    $("#div-lieu-arrivee-" + cnt).show();
                    $("#div-lieu-depart-" + cnt).show();
                    $('#lieu-depart-' + cnt).attr('required', 'required');
                    $('#lieu-depart-' + cnt).val('');
                    $('#lieu-arrivee-' + cnt).attr('required', 'required');
                    $('#lieu-arrivee-' + cnt).val('');
                }                      
			}
			else
			{   
                $("#div-vehicule-" + cnt).hide();
                $("#div-lieu-arrivee-" + cnt).hide();
                $("#div-lieu-depart-" + cnt).hide();
                $("#div-distance-coutFixe-" + cnt).hide(); 
                $("#div-distance-" + cnt).hide();
                $('#lieu-depart-' + cnt).removeAttr('required');
                $('#lieu-arrivee-' + cnt).removeAttr('required');
                $( "#id-cout-" + cnt).val(coutBase);
                
			} 
		}
        /* faniry param */
        
		 // get ville and postal code
        function get_lat_and_long(input_id, input_target){
           /* var the_input = document.getElementById(input_id);
            autocomplete = new google.maps.places.Autocomplete(the_input);
            google.maps.event.addListener(autocomplete, "place_changed", function(){
                var place = autocomplete.getPlace();
            });*/
            

           // alert('sans cl� API');
        }
       
	   
	   
        //Get Latitude and Longitude
        function get_lat_lng(input_id, input_latitude_id, input_longitude_id)
        {
            /*var the_input = document.getElementById(input_id);

            autocomplete = new google.maps.places.Autocomplete(the_input, {types:["geocode"]});

            google.maps.event.addListener(autocomplete, "place_changed", function(){
                var place = autocomplete.getPlace();

                var latitude = place.geometry.location.lat();
                var longitude = place.geometry.location.lng();

                document.getElementById(input_latitude_id).value = latitude;
                document.getElementById(input_longitude_id).value = longitude;
            });*/
            
        	//alert('sans cl� API');
            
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
                               // id_cout="id-cout-1";
                               $("#distanceCurrent").val(parseFloat(distance));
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
                               
                               document.getElementById(id_cout).value = calc_cout.toFixed(2);
                            }
          
          
       }*/
       function show_distance(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km,id_date_visite,cnt)
        {
                //si id etude 142 ajouter by Bruce 18022022
                            var idEtude = $("#id_etude").val();
                            //if (parseInt(idEtude)!=142 && parseInt(idEtude)!=144) { /* faniry param */              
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
                                                }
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
                                            }
                                        //} /* faniry param */
                                    }  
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
                                        alert ("<?php echo trans('maj_baremekm1'); ?>"+dates[2]+"<?php echo trans('maj_baremekm2'); ?>");
                                    }   
                                }
                                if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) { 
                                    if (parseFloat(km_5000_20000)==0) {  
                                        $("#"+span_distance).val("");
                                        $('#list-chevaux-1').val(""); 
                                         alert ("<?php echo trans('maj_baremekm1'); ?>"+dates[2]+"<?php echo trans('maj_baremekm2'); ?>");
                                    }   
                                }
                                if (parseFloat(distance)>20000) {
                                    if (parseFloat(km_20000)==0) { 
                                        $("#"+span_distance).val("");
                                        $('#list-chevaux-1').val(""); 
                                        alert ("<?php echo trans('maj_baremekm1'); ?>"+dates[2]+"<?php echo trans('maj_baremekm2'); ?>");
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
                                title: "<?php echo trans('traitement_fichier');?>",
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
                                                if (parseFloat(distance)<=5000) {                              
                                                    var calc_cout = (parseFloat(distance)*dataBaremekm[0].km_5000)+dataBaremekm[0].km_5000_addition ;
                                                    $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));console.log(parseFloat(calc_cout).toFixed(2)) ; 
                                                }
                                                if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) {                                        
                                                    var calc_cout = (parseFloat(distance)*dataBaremekm[0].km_5000_20000)+dataBaremekm[0].km_5000_20000_addition ;
                                                    $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                                }
                                                if (parseFloat(distance)>20000) {                                        
                                                    var calc_cout = (parseFloat(distance)*dataBaremekm[0].km_20000)+dataBaremekm[0].km_20000_addition ;
                                                    $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                                }
                                            }
                                            
                                            setTimeout(function(){
                                                $('#dialogepatienter').dialog("close");
                                            }, 2000);
                                            
                                        }else{
                                            $('#dialogepatienter').dialog("close"); 
                                            $('#list-chevaux-1').val("");                                
                                            setTimeout(function(){
                                                alert ("<?php echo trans('maj_baremekm1'); ?>"+dates[2]+"<?php echo trans('maj_baremekm2'); ?>");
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
            var maxlengthPhone=$("#nombrePhoneCurrent").val();
            $("#telephone-patient").attr("maxlength", maxlengthPhone);
            var telephone_value = $("#" + id).val();
            var nombrePhone=$("#nombrePhoneCurrent").val();            
            var is_telephone_numeric = $.isNumeric(telephone_value);
            var ok = false;
            if(telephone_value.length < parseInt(nombrePhone) || is_telephone_numeric == false || telephone_value.length > parseInt(nombrePhone))
            {
                if(telephone_value.length > 0)
                {
                    //$("#" + label_error).html("<?php echo utf8_encode (trans('10chiffres')); ?>");
                    $("#" + label_error).html("<?php echo trans('nombrephone_error1'); ?>"+" ("+ nombrePhone +" "+"<?php echo trans('nombrephone_error2'); ?>");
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
                    title: "<?php echo trans('traitement_fichier');?>",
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
                                    if (parseFloat(distance)<=5000) {                              
                                        var calc_cout = (parseFloat(distance)*dataBaremekm[0].km_5000)+dataBaremekm[0].km_5000_addition ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));console.log(parseFloat(calc_cout).toFixed(2)) ; 
                                    }
                                    if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) {                                        
                                        var calc_cout = (parseFloat(distance)*dataBaremekm[0].km_5000_20000)+dataBaremekm[0].km_5000_20000_addition ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                    }
                                    if (parseFloat(distance)>20000) {                                        
                                        var calc_cout = (parseFloat(distance)*dataBaremekm[0].km_20000)+dataBaremekm[0].km_20000_addition ;
                                        $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                                    }
                                }
                                
                                setTimeout(function(){
                                    $('#dialogepatienter').dialog("close");
                                }, 2000);
                                
                            }else{
                                $('#dialogepatienter').dialog("close"); 
                                $('#list-chevaux-1').val("");                                
                                setTimeout(function(){
                                    alert ("<?php echo trans('maj_baremekm1'); ?>"+dates[2]+"<?php echo trans('maj_baremekm2'); ?>");
                                }, 500);
                            }
                            //$("#"+id_cout).change();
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
        //Get etude ajouté by Bruce 03022022
        function validate_rib(id,label_error,hidden_value)
        {   
            var rib_value       = $("#" + id).val();           
            var pays = $("#paysEtude").val();          
            var idEtude = $("#id_etude").val();
            var id_devise= $("#id_devise").val();
            var symboleRibCurrent=$("#symboleRibCurrent").val();
            var nombreRibCurrent=$("#nombreRibCurrent").val();
            var statuRib = "<?php echo $demande->statusRIB ?>";
            
			//var is_rib_numeric  = $.isNumeric(rib_value);
			var ok = false;
			
            /*if ($('#ancient-rib-patient').prop('checked')){
                $("#error-rib-patient").hide();
                $("#formSubmit").removeAttr("disabled");
            }else{
                 $("#error-rib-patient").show();
            }*/
            if (statuRib=='returning_tier' || statuRib=='returning_patient') {
                $("#input-rib-paiement-patient").attr("maxlength", nombreRibCurrent);
                //if(rib_value.length === 4 ){
                    if(rib_value.length === parseInt(nombreRibCurrent) ){
                            $("#" + hidden_value).val(symboleRibCurrent+rib_value);
                            $("#formSubmit").removeAttr("disabled");
                            $("#error-rib-patient").hide();
                            ok= true;
                        
                }                 
            }else{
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
                if (statuRib=='returning_tier' || statuRib=='returning_patient') {
                    $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('4chiffres'); ?></span>");
                }else{
                    $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('nombrerib_error1'); ?>"+" "+ nombreRibCurrent +" "+"<?php echo trans('nombrerib_error2'); ?>"+" "+"</span>");
                   
                }
				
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
        //Get etude ajouté by Bruce 03022022
        function getEtude(selected) {
            var selectedId = $(selected).val();
            $.ajax({
                type:'POST',
                url:"<?php echo site_url('dashboard/getEtude');?>",
                data:{'id':selectedId},
                success:function(datas){
                    //var dataEtude= JSON.parse(datas);/* faniry param */
                    /* faniry param */
                    var data= JSON.parse(datas);
                    var dataEtude = data['dataEtude'];
                    var dataParametrages= data['parametrages'];
                    console.log(dataParametrages);
                    /* faniry param */
                    $("#paysEtude").val(dataEtude.pays);
                    $("#id_etude").val(dataEtude.id);
                    $("#id_devise").val(dataEtude.idDevise);
                    $("#coutFixeKmVP").val(dataEtude.cout_kmVP);                    
                    $("#label-cout-fixe").text(dataEtude.cout_kmVP+" "+ dataEtude.symbole+" / km"); 
                  
                  /* faniry param */
                  $( "#id-cout-1").val('');
                  $("#nature-1").empty();
                  $("#nature-1").append($('<option>',{
                          value:"",
                          text:'Veuillez faire un choix'
                      }));
                  $.each(dataParametrages, function (index, idNature) {
                      console.log(idNature);
                      var op = $('<option>',{
                          value:idNature['idNature'],
                          text:idNature['code'],
                          'data-cout':idNature['cout'],
                          'data-condition':idNature['symbole']
                      });
                     var sele= $("#nature-1").append(op);
                     });
                  /* faniry param */

                    /*var rib = $("#input-rib-paiement-patient").val();
                    $("#error-rib-patient").text('');
                    $("#symboleRib").text(dataEtude.symboleRib);
                    $("#symboleRibCurrent").val(dataEtude.symboleRib);
                    $("#nombreRibCurrent").val(dataEtude.nombreRib);
                    $("#nombreBicCurrent").val(dataEtude.nombreBic);
                    $("#nombrePhoneCurrent").val(dataEtude.nombrePhone);
                    rib = rib.substring(0, parseInt(dataEtude.nombreRib));
                    $("#input-rib-paiement-patient").val(rib);
                    var bic = $("#bicPaiementPatient").val();
                    bic = bic.substring(0, parseInt(dataEtude.nombreBic));
                    $("#bicPaiementPatient").val(bic);*/
                  

                    var nature = document.getElementById('nature-1').value;
                    var coutF = document.getElementById('coutFixeKmVP').value;

                    //si etude id = 142 et 144 ajouter by Bruce 18022022
                    /* faniry param */
                    /* if (parseInt(dataEtude.id)==142 || parseInt(dataEtude.id)==144) {
                        var cout = $( "#id-cout-1").val();
                        if (parseFloat(cout)<=parseFloat(dataEtude.cout_kmVP)) {
                            //alert(nature);
                            if(nature =="19" || nature == "18" || nature == "27")
                            {
                                $("#div-vehicule-1").hide();
                                $("#div-distance-coutFixe-1").hide();
                                $("#div-distance-1").hide();
                                $("#label-cout-fixe").text(dataEtude.cout_kmVP+" "+ dataEtude.symbole+" / km"); 
                                $( "#distance-").val(null); 
                                $('#distance-shown1-1').removeAttr('required'); 
                                $('#distance-shown-1').removeAttr('required');                                      
                                
                                $("#div-lieu-arrivee-1").show();
                                $("#div-lieu-depart-1").show();
                                $('#lieu-depart-1').attr('required', 'required');
                                $('#lieu-arrivee-1').attr('required', 'required');
                               /*$("#affichagepj").hide();
                                $("#choisirpj").hide();            
                                                
                            }else if (nature=="1" || nature=="2" || nature=="3" || nature=="4" || nature=="13" || nature=="14" || nature=="15" || nature=="16" || nature=="25" || nature=="26" || nature=="27" || nature=="28") {
                                
                                /*$("#affichagepj").hide();
                                $("#choisirpj").hide();
                                $("#div-lieu-arrivee-1").hide();
                                $("#div-lieu-depart-1").hide();
                                $('#lieu-depart-1').removeAttr('required');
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
                               /* $("#affichagepj").show();
                                $("#choisirpj").show();
                                
                            }
                        }else{
                            /*$("#affichagepj").show();
                            $("#choisirpj").show();
                            $('#distance-shown1-1').removeAttr('required'); 
                            $('#distance-shown-1').removeAttr('required');
                        }
                    } else if (parseInt(dataEtude.id)==183) {
                        const changeN = new Promise((resolveN, rejectN) => {
                            
                                if($("#nature-1").val() =="1" || $("#nature-1").val() == "2" || $("#nature-1").val() == "13" || $("#nature-1").val() == "14" || $("#nature-1").val() == "15" || $("#nature-1").val() == "16" || $("#nature-1").val() == "18" || $("#nature-1").val() == "19" || $("#nature-1").val() == "20" || $("#nature-1").val() == "24")
                                {
                                    var natures=$("#nature-1").val();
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
                                            $( "#id-cout-"+1).val(76);           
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
                    } else { */
                        /* faniry param */
                       //alert(nature);
                        if(nature =="19" || nature == "18" || nature == "27")
                        {   
                            var distancecurrent=$("#distanceCurrent").val();
                            
                            //alert("Calcul de distance en km manuel SANS CLE API du GOOGLE MAP");//SANS CLE API
                            if (parseInt(dataEtude.idDevise)==1) {
                                if (parseFloat(dataEtude.cout_kmVP)>0) {
                                    $("#div-vehicule-1").hide();
                                    $("#div-distance-coutFixe-1").show();
                                    $("#div-distance-1").hide();
                                    $("#label-cout-fixe").text(dataEtude.cout_kmVP+" "+ dataEtude.symbole+" / km");  
                                    
                                    $('#distance-shown1-1').attr('required', 'required'); 
                                    $('#distance-shown-1').removeAttr('required'); 
                                       
                                        $("#distance-shown1-1").val(parseFloat(distancecurrent));
                                        controlerPlafond(parseFloat(distancecurrent),"","distance-1", "distance-shown-1","distance-without-km-1",1);
                                        if (!distancecurrent) {
                                            alert("<?php echo trans('renseignerDistance');?>");
                                            $( "#id-cout-1").val("");console.log("tre");
                                            document.getElementById("distance-shown1-1").focus();
                                            document.getElementById("distance-shown1-1").select();
                                        }else{
                                            if (parseFloat(distancecurrent)==0 || distancecurrent=="" || isNaN(distancecurrent)) {
                                                alert("<?php echo trans('renseignerDistance');?>");
                                                $( "#id-cout-1").val("");
                                            document.getElementById("distance-shown1-1").focus();
                                            document.getElementById("distance-shown1-1").select();
                                            }
                                        }
                                                                   
                                }else{               
                                    $("#div-vehicule-1").show();
                                    $("#div-distance-coutFixe-1").hide();
                                    $("#div-distance-1").show();
                                    $('#distance-shown1-1').removeAttr('required'); 
                                    $('#distance-shown-1').attr('required', 'required');
                                    
                                        $("#distance-shown-1").val(parseFloat(distancecurrent));
                                        show_distanceEtude(parseFloat(distancecurrent),'distance-shown-1','list-chevaux-1','id-cout-1');
                                        if (!distancecurrent) {
                                            alert("<?php echo trans('renseignerDistance');?>");
                                            $( "#id-cout-1").val("");
                                            document.getElementById("distance-shown-1").focus();
                                            document.getElementById("distance-shown-1").select();
                                        }else{
                                            if (parseFloat(distancecurrent)==0 || distancecurrent=="" || isNaN(distancecurrent)) {
                                                alert("<?php echo trans('renseignerDistance');?>");
                                                $( "#id-cout-1").val("");
                                            document.getElementById("distance-shown-1").focus();
                                            document.getElementById("distance-shown-1").select();
                                            }
                                        }
                                    
                                } 
                                
                            }else{

                                $("#div-vehicule-1").hide();
                                $("#div-distance-coutFixe-1").show();
                                $("#div-distance-1").hide();
                                $("#label-cout-fixe").text(dataEtude.cout_kmVP+" "+ dataEtude.symbole+" / km");  
                                    
                                $('#distance-shown1-1').attr('required', 'required'); 
                                $('#distance-shown-1').removeAttr('required');
                                $("#distance-shown1-1").val(parseFloat(distancecurrent));
                                controlerPlafond(parseFloat(distancecurrent),"","distance-1", "distance-shown-1","distance-without-km-1",1);
                                if (!distancecurrent) {
                                    alert("<?php echo trans('renseignerDistance');?>");
                                    $( "#id-cout-1").val("");
                                    document.getElementById("distance-shown1-1").focus();
                                    document.getElementById("distance-shown1-1").select();
                                }else{
                                    if (parseFloat(distancecurrent)==0 || distancecurrent=="" || isNaN(distancecurrent)) {
                                        alert("<?php echo trans('renseignerDistance');?>");
                                        $( "#id-cout-1").val("");
                                    document.getElementById("distance-shown1-1").focus();
                                    document.getElementById("distance-shown1-1").select();
                                    }
                                }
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
                            
                            $('#distance-shown1-1').removeAttr('required'); 
                            $('#distance-shown-1').removeAttr('required');
                            
                        } 
                       /* $("#affichagepj").show();
                        $("#choisirpj").show();*/
                    //}/* faniry param */
                    //validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');  //ajouter by Bruce 25022022
                    //document.getElementById("nature-1").change(); 
                    //validationBic();
                   // validate_telephone('telephone-patient', 'error-telephone-patient');
                   /* faniry param */
                   /* var cout =dataEtude.cout_kmVP;
                    //console.log(cout);
                    if (parseInt(dataEtude.id)==169) {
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
                        $("#liste-nature-1").hide();
                        $("#liste-nature-2").hide();
                        $("#liste-nature-3").hide();
                        $("#liste-nature-4").hide();
                        //$("#liste-nature-5").hide();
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
                        /*$("#liste-nature-1").hide();
                        $("#liste-nature-2").hide();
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
                    }else{ */
                        /* faniry param */
                        $("#liste-nature-1").show();
                        $("#liste-nature-2").show();
                        $("#liste-nature-3").show();
                        $("#liste-nature-4").show();
                        //$("#liste-nature-5").show();
                        $("#liste-nature-5").show();/* faniry param */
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
                    //}/* faniry param */                  
                }
            });
        }
        //confirmation avec contrôle cout zero ajouter by Bruce 21032022
		function confirmation(validation_id,mess_verified,mess_refused) {
			
			var resu = false;
			var resu1 = false;
			var resu2 = false;
            var resu3 = false;
            var cout=parseFloat($("#id-cout-1").val());
			/*if (valeur_choisie == 'PATIENT'){*/
			
				resu = validate_email('email-patient', 'error-email-patient');
				resu1 =validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient');
        		resu2 =validate_telephone('telephone-patient', 'error-telephone-patient');
			
            //ajout validation cout ajouter by Bruce 21032022
            if (cout>0 || cout<0) {
                resu3=true; 
            }
            var resu4 =validationBic();
			//alert (resu +','+resu1+','+resu2);
			if ((resu==false && resu1==false && resu2==false && resu3==false) || (resu==false || resu1==false || resu2==false || resu3==false || resu4==false)){
				if ((resu==false && resu1==false && resu2==false) || (resu==false || resu1==false || resu2==false || resu4==false)) {
                    
                    alert ("<?php echo  trans('invalid_champ') ?>");
                    
                    return false;
                }else{
                    alert ("<?php echo trans('cout_zero'); ?>");
				    return false;
                }
			}else { 
		
        	    var mess ="";
        	
                	if (document.getElementById('verified').checked == true){
                	mess = mess_verified;
                	}else{ 
                    	mess = mess_refused;
                	}
                	
                var resu = confirm(mess);
                    return resu;
			}
		}
		
        
        
        function hide_extensionfr(id_pays_rib){
            $("#"+id_pays_rib).hide();
        }
        
        function show_extensionfr(id_pays_rib){
            $("#"+id_pays_rib).show();
        }
        function waiting(form){
     	   document.getElementById("formSubmit").value = "En attente de votre confirmation...";
     	    setTimeout(function() {
     	        form.submit();
     	    }, 2000);  // 3 seconds 
     	   }

        function recalculer(i){
     	 //alert('onchange');
     	   var select_value = document.getElementById('nature-' + i);

     		var nature = select_value.options[select_value.selectedIndex].value;
     		//alert(nature);
     		
            var id_etude = $("#id_etude").val();
            var cout = $("#id-cout-1").val();
            var coutFixeKmVP = $("#coutFixeKmVP").val();
            /* faniry param */
            /* if (id_etude==142 || id_etude==144) {
               /* if(nature =="19" || nature == "18" || nature=="1" || nature=="2" || nature=="3" || nature=="4" || nature=="13" || nature=="14" || nature=="15" || nature=="16" || nature=="25" || nature=="26" || nature=="27" || nature=="28")
                {
                    if (parseFloat(cout)<=parseFloat(coutFixeKmVP)) {                               
                        $("#affichagepj").hide();
                        $("#choisirpj").hide();                                
                    }else{                                
                        $("#affichagepj").show();
                        $("#choisirpj").show();                                
                    }
                }else{
                    $("#affichagepj").show();
                    $("#choisirpj").show();
                }
            }else if (id_etude==183) {               
                //showVehicleDistance(1);
                if(nature =="19" || nature == "18"){
                    if (parseFloat(cout)==76) {                               
                      /* $("#affichagepj").hide();
                       $("#choisirpj").hide(); 
                       $("#div-lieu-arrivee-" + i).hide();
                       $("#div-lieu-depart-" + i).hide();
                       $('#lieu-depart-' + i).removeAttr('required');
                       $('#lieu-depart-' + i).val('');
                       $('#lieu-arrivee-' + i).removeAttr('required');
                       $('#lieu-arrivee-' + i).val('');
                       $('#id-cout-' + i).removeAttr('required');                                
                       $("#div-distance-coutFixe-" + i).hide();                             
                    }else{
                       $("#div-distance-coutFixe-" + i).show();                                
                       /*$("#affichagepj").show();
                       $("#choisirpj").show(); 
                       $("#div-lieu-arrivee-" + i).show();
                       $("#div-lieu-depart-" + i).show();
                       $('#lieu-depart-' + i).attr('required', 'required');
                       $('#lieu-depart-' + i).val('');
                       $('#lieu-arrivee-' + i).attr('required', 'required');
                       $('#lieu-arrivee-' + i).val('');
                       $('#id-cout-' + i).attr('required', 'required');                               
                    }
                }else if (nature=="1"|| nature=="2"|| nature=="3"|| nature=="4"|| nature=="13" || nature=="14" || nature=="15" || nature=="16") {
                    $("#div-vehicule-" + i).hide();
                    $("#div-lieu-arrivee-" + i).hide();
                    $("#div-lieu-depart-" + i).hide();
                    $("#div-distance-coutFixe-" + i).hide();
                    $("#div-distance-" + i).hide();

                    $('#lieu-depart-' + i).removeAttr('required');
                    $('#lieu-arrivee-' + i).removeAttr('required');
                        /*if (parseFloat(cout)==76) {                               
                            $("#affichagepj").hide();
                            $("#choisirpj").hide();  
                            //$("#id-cout-"+i).val(76);                              
                        }else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show();                                
                        }
                }else if (nature=="20") {
                    $("#div-vehicule-" + i).hide();
                    $("#div-lieu-arrivee-" + i).hide();
                    $("#div-lieu-depart-" + i).hide();
                    $("#div-distance-coutFixe-" + i).hide();
                    $("#div-distance-" + i).hide();

                    $('#lieu-depart-' + i).removeAttr('required');
                    $('#lieu-arrivee-' + i).removeAttr('required');
                       /* if (parseFloat(cout)==221) {                               
                            $("#affichagepj").hide();
                            $("#choisirpj").hide();
                            //$("#id-cout-"+i).val(221);                                
                        }else{                                
                            $("#affichagepj").show();
                            $("#choisirpj").show();                                
                        }
                }else{
                    $("#div-vehicule-" + i).hide();
                    $("#div-lieu-arrivee-" + i).hide();
                    $("#div-lieu-depart-" + i).hide();
                    $("#div-distance-coutFixe-" + i).hide();
                    $("#div-distance-" + i).hide();

                    $('#lieu-depart-' + i).removeAttr('required');
                    $('#lieu-arrivee-' + i).removeAttr('required');
                    /*if (parseFloat(cout)==69) {                               
                        $("#affichagepj").hide();
                        $("#choisirpj").hide(); 
                        //$("#id-cout-"+i).val(69);                               
                    }else{                                
                        $("#affichagepj").show();
                        $("#choisirpj").show();                                
                    }
                }
            }else if (id_etude==169) {
                $("#div-vehicule-" + i).hide();
                $("#div-lieu-arrivee-" + i).hide();
                $("#div-lieu-depart-" + i).hide();
                $("#div-distance-coutFixe-" + i).hide();
                $("#div-distance-" + i).hide();

                $('#lieu-depart-' + i).removeAttr('required');
                $('#lieu-arrivee-' + i).removeAttr('required');
                /*var couFixe = $('#coutFixeKmVP').val();
                if (parseFloat(cout)==parseFloat(couFixe)) {                               
                     $("#affichagepj").hide();
                    $("#choisirpj").hide();  
                    //$("#id-cout-"+i).val(76);                              
                }else{                                
                    $("#affichagepj").show();
                    $("#choisirpj").show();                                
                }
            }else{ */
                /* faniry param */
               /* $("#affichagepj").show();
                $("#choisirpj").show();*/
                if(nature =="19" || nature == "18" || nature == "27")
                {
                    var pays= $("#paysEtude").val();
                    if (parseFloat(coutFixeKmVP)==0) { console.log('cout0');                  
                        setTimeout(
                        function(){ 
                            document.getElementById('calculate-'+i).click(); 
                        }, 2000); 
                    }
                }
            //}/* faniry param */                  
                                
                            
     }
        function DesactiverCout(i ,active){
     	  // alert('onchange');
           var id_etude = $("#id_etude").val();
          if (parseInt(id_etude)!=183) {
     	   var select_value = document.getElementById('nature-' + i);

     		var nature = select_value.options[select_value.selectedIndex].value;
     		//alert(nature);
     		if(nature =="19" || nature == "18" || nature == "27")
     		{
     			
     			document.getElementById("id-cout-"+i).disabled = active;
                                
     		}
          }	
     }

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
       		  
         		validate_proof_files("#justificatif", "#label-upload-justificatif", '#formSubmit',$("#selectedfiles").val(),2000000);
         		
			}
         	if ($("#rib-to-dropbox-patient" ).val()!= ""){	
         		validate_proof_files("#rib-to-dropbox-patient", "#label-upload-rib", "#formSubmit", $("#selectedfileRib").val(),2000000);
         	}
     		
            
            
        }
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
                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "<?php echo trans('proofs_msg')?>"+txt_taille+"MB");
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
//calcule cout with cout fixe modifier by Bruce 03022022		
function controlerPlafond(valKm,coutFixe,input_distance,span_distance,id_distance_km,i) {
    //var idEtude=$("#id_etude").val();/* faniry param */
    //if (parseInt(idEtude)!=183) { /* faniry param */        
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
               
               var coutF = document.getElementById('coutFixeKmVP').value; console.log(document.getElementById('coutFixeKmVP').value);
                var calc_cout = parseFloat(valKm)* parseFloat(coutF);
                //alert(calc_cout);
                $("#id-cout-"+i).val(calc_cout.toFixed(2));
                //spMontantTotal();
                $("#distanceCurrent").val(parseFloat(valKm));
           
            } 
        //} /* faniry param */ 
    }
    function validationBic()
    {   
        var pays =$("#paysEtude").val();
        
        var maxlengthBic=$("#nombreBicCurrent").val();
        var ok = false;
       /* if (pays=="allemagne" || pays=="Allemagne" || pays=="ALLEMAGNE") {
            maxlengthBic=11;
        }*/
        $("#bicPaiementPatient").attr("maxlength", maxlengthBic);
        var bicValue = $("#bicPaiementPatient").val();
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
            $("#error-bic-patient").html("<span style='color:red!important;'><?php echo trans('nombrebic_error1'); ?>"+" "+ maxlengthBic +" "+"<?php echo trans('nombrebic_error2'); ?>"+" "+"</span>");
             
            
            
        }
        return ok;
    }      
	/*function show_distanceEtude(distance,span_distance,nombre_chevaux,id_cout)
    {
    	
                //si id etude 142 ajouter by Bruce 18022022
        var idEtude = $("#id_etude").val();
        if (parseInt(idEtude)!=142 && parseInt(idEtude)!=144) {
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
           
           document.getElementById(id_cout).value = calc_cout.toFixed(2);
        }          
          
    }*/	
    function show_distanceEtude(distance,span_distance,nombre_chevaux,id_cout,id_date_visite,cnt)
    {
    	
                //si id etude 142 ajouter by Bruce 18022022
        var idEtude = $("#id_etude").val();
        if (parseInt(idEtude)!=142 && parseInt(idEtude)!=144) {
           // id_cout="id-cout-1";
           var val_nombre_chevaux =document.getElementById(nombre_chevaux).value;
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
                    if (distance) {
                        if (parseFloat(distance)<=5000) {                                        
                            var calc_cout = (parseFloat(distance)*parseFloat(km_5000))+parseFloat(km_5000_addition) ;
                            $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
            
                        }
                        if (parseFloat(distance)>5000 && parseFloat(distance)<=20000) {                                        
                            var calc_cout = (parseFloat(distance)*parseFloat(km_5000_20000))+parseFloat(km_5000_20000_addition) ;
                            $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                        }
                        if (parseFloat(distance)>20000) {                                        
                            var calc_cout = (parseFloat(distance)*parseFloat(km_20000))+parseFloat(km_20000_addition) ;
                            $("#"+id_cout).val(parseFloat(calc_cout).toFixed(2));
                        }
                    }
                } 
            }
        }          
          
    }      
    </script>
   

    

<div class="hold-transition login-page home-body" >
<div class="container" >
        <div class="patient-box" >
        
        <div class="login-box-body" style="background:#FAFAFA">
         <section class="content-header">
       			 <h1>
            			<?php echo trans('verif_demand'); ?>
        		</h1>
    			</section>
                <div class="login-logo" >
                   
                </div>
    <!-- Content Header (Page header) -->
    
    <!-- Main content -->
    <section class="content" >
        
        <!-- recuperation symbole rib ajouter by Bruce 07022022 -->
        <?php                             
        $devise= $this->session->userdata('devise');
        /*$symbole_rib=$etudeDemande->symboleRib;
        $nombreBic=$etudeDemande->nombreBic;
        $nombreRib=$etudeDemande->nombreRib;
        $nombrePhone=$etudeDemande->nombrePhone;*/
        
        //Nombre symbole RIB ajouter by Bruce 04022022
       // $nbrSymboleRib=strlen($symbole_rib);
    ?>
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom" style="background:#FAFAFA">
        
            <ul class="nav nav-tabs" >
                 <li class="active"><h4><a href="#tab_1" data-toggle="tab"><?php echo trans('demand'); ?> N°<?php echo $demande->id; ?></a><h4></li>
            </ul>
            
            <div class="tab-content" >
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
					
					<?php $msgConfirm_verifier = sprintf(trans('if_verif_request'), $demande->id); ?>
                     <?php $msgConfirm_reject = sprintf(trans('if_reject_request'), $demande->id); ?>                     
                     <?php if ($this->session->flashdata("doublon_msg") != null){
                                    echo "<span style='color: red;font-size: 18px;'>" . $this->session->flashdata("doublon_msg")['msg'] . "</span>";
                                }?>
                    <!--form  onSubmit="return labo_action(<?php echo $demande->id; ?>,'<?php echo $msgConfirm_verifier; ?>','<?php echo $msgConfirm_reject; ?>');" action="" method="post" id="frmDemande" enctype="multipart/form-data"-->
                    <form  onSubmit="return confirmation('<?php echo $demande->id; ?>','<?php echo $msgConfirm_verifier; ?>','<?php echo $msgConfirm_reject; ?>');" action="" method="post" id="frmDemande" enctype="multipart/form-data" >
                    <input type="hidden" name="noCentre" value ="<?php echo $demande->noCentre; ?>">
                     <input type="hidden" name="noPatient" value ="<?php echo $demande->noPatient; ?>">
                     <input type="hidden" name="codeEtude" value ="<?php echo $demande->codeEtude; ?>">
                     <input type="hidden" name="idEtude" value ="<?php echo $demande->idEtude; ?>">

                     <input type="hidden" name="ancien_no_centre" value ="<?php echo $demande->noCentre; ?>">
                     <input type="hidden" name="ancien_no_patient" value ="<?php echo $demande->noPatient; ?>">
                     <input type="hidden" name="ancien_code" value ="<?php echo $demande->codeEtude; ?>">
                     <input type="hidden" name="ancien_initiale_patient" value ="<?php echo $demande->initialesPatient; ?>">
                     
                     <input type="hidden" name="ancien_typePaiement" value ="<?php echo $demande->typePaiement; ?>"> 
                     <input type="hidden" name="ancien_nomPaiement" value ="<?php echo $demande->nomPaiement; ?>"> 
                     <input type="hidden" name="ancien_telephonePaiement" value ="<?php echo $demande->telephonePaiement; ?>">
                     <input type="hidden" name="ancien_emailPaiement" value ="<?php echo $demande->emailPaiement; ?>">
                      <input type="hidden" name="ancien_adressePaiement" value="<?php echo $demande->adressePaiement;?>">
                         <input type="hidden" name="ancien_nature" value ="<?php echo $demande->idNature; ?>">
                          <input type="hidden" name="ancien_nb_cv" value ="<?php echo $demande->nb_cv;?>">
                         <input type="hidden" name="ancien_numero_cheque" value ="<?php echo $demande->numero_cheque;?>">
                         <input type="hidden" name="ancien_date" value ="<?php echo $demande->date;?>">
                         <input type="hidden" name="ancien_lieu_arrivee" value = "<?php echo $demande->lieu_arrivee;?>">
                         <input type="hidden" name="ancien_lieu_depart" value ="<?php echo $demande->lieu_depart;?>">
                         <input type="hidden" name="ancien_distance_trajet" value = "<?php echo $demande->distance_trajet;?>" >
                         <input type="hidden" name="ancien_ribPaiement" value="<?php echo $demande->ribPaiement; ?>">
                         
                         <!--recuperation pays dans devise,cout fixe,symbole RIB ajouter by Bruce 03022022-->
                         <input type="hidden" id="paysEtude" name="paysEtude" value="<?php echo $etudeDemande->pays; ?>">
                         <input type="hidden" id="id_devise" name="id_devise" value="<?php echo $this->session->userdata('iddevise');?>">
                         <input type="hidden" id="id_etude" name="id_etude" value="<?php echo $demande->idEtude;?>">
                         <input type="hidden" id="coutFixeKmVP" name="coutFixeKmVP" value="<?php echo $demande->cout_kmVP; ?>">
                         <!--input type="hidden" id="symboleRibCurrent" name="symboleRibCurrent" value="<//?php echo $symbole_rib; ?>">
                         <input type="hidden" id="nombreRibCurrent" name="nombreRibCurrent" value="<//?php echo $nombreRib; ?>">
                         <input type="hidden" id="nombreBicCurrent" name="nombreBicCurrent" value="<//?php echo $nombreBic; ?>">
                         <input type="hidden" id="nombrePhoneCurrent" name="nombrePhoneCurrent" value="<//?php echo $nombrePhone; ?>"-->
                         <input type="hidden" id="distanceCurrent" name="distanceCurrent" value="<?php echo $demande->distance_trajet; ?>">
                         
                         <input type="hidden" name="ancien_bicPaiement" value="<?php echo $demande->bicPaiement; ?>">
                         <input type="hidden" name="ancien_paysPaiement" value="<?php echo $demande->paysPaiement; ?>">
                         <input type="hidden" name="ancien_villePaiement" value="<?php echo $demande->villePaiement; ?>">
                         <input type="hidden" name="ancien_codepostalPaiement" value="<?php echo $demande->codepostalPaiement; ?>">
                         <input type="hidden" name="ancien_ruePaiement" value="<?php echo $demande->ruePaiement; ?>">
                         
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
                                                echo trans('a_verifier_labo');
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
                                <div class="form-group row">
                                    <span class="col-xs-3" style="width: 22.5% !important;padding-right: 0 !important">
                                        <label><b><?php echo trans('receipt_date_demand'); ?>  : </b></label>                                        
                                    </span>
                                    <span class="col-xs-3" style="padding-left: 0 !important">
                                        <?php echo $demande->dateReception; ?>                                       
                                    </span>
                                </div> 
                            <?php endif; ?>
                            <?php if(!empty($demande->statut)): ?>
                                <div class="form-group row">
                                    <span class="col-xs-3" style="width: 22.5% !important">
                                        <label><b><?php echo trans('submission_date'); ?>  : </b></label>                                        
                                    </span>
                                    <span class="col-xs-3" style="padding-left: 0 !important">
                                        <?php   echo $demande->date_envoi; ?>                                        
                                    </span>
                                </div> 
                            <?php endif; ?>
                            <?php if (count($historiquerelance)!=0): ?>
                                <div class="form-group row">
                                    <span class="col-xs-3" style="width: 22% !important">
                                        <label><b><?php echo trans('date_of_raise'); ?>  : </b></label>                                        
                                    </span>
                                    <span class="col-xs-3" style="padding-left: 0 !important">
                                        <?php foreach($historiquerelance  as $key => $value){ ?>
                                               <span>- <?php echo $value->date_relance; ?> </span><br>
                                        <?php }?>
                                                                           
                                    </span>
                                </div>
                            <?php endif; ?>
                            <!-- ajout code Etude, num patient, num centre, initiales patient pour �tre modifiable by Lalaina 24092021-->
                            <div class="form-group row"><br>
			                <legend><h4><a href="#" data-toggle="tab"></a></h4></legend>
                            <div class="col-xs-6">
                                <div class="form-group">
                                <label><?php echo trans('study');?></label>
                                <select class="form-control" name="code" onchange="javascript:getEtude(this)">
                                    <?php foreach($etude  as $key => $value) : ?>
                                    <option <?php if($value["id"] == $demande->idEtude) : ?>selected="selected"<?php endif; ?> value="<?php echo $value["id"]; ?>"><?php echo $value["code"]; ?></option>
                                    <?php endforeach; ?>
                                </select>
                               
                                </div> 
                            <div class="form-group">
                                <label><b><?php echo trans('num_center'); ?>  : </b></label>
                                <input type="text"  
                                name="no_centre" value="<?php echo $demande->noCentre; ?>" class="form-control" <?php echo $disabled; ?>/>
                            </div>
                            </div> 
                            <div class="col-xs-6">
                            <div class="form-group">
                                <label><b><?php echo trans('num_patient'); ?></b></label>
                                <input type="text"  
                                name="no_patient" value="<?php echo $demande->noPatient; ?>" class="form-control" <?php echo $disabled; ?>/>
                            </div>
                            <div class="form-group">
                                <label><b><?php echo trans('initials'); ?></b></label>
                                <input disabled type="text"  
                                name="initiale_patient" value="<?php echo $demande->initialesPatient; ?>" class="form-control" <?php echo $disabled; ?>/>
                            </div>
                        </div>

                            </div>
                        
                        <!--legend><h4><a href="#" data-toggle="tab"><?php echo trans('demandeur'); ?></a></h4></legend>
						<div class="col-xs-6">
                            <U><b><?php echo trans('demandeur'); ?></b></U></br>
                            
                            <div class="form-group">
                                <label><b><?php echo trans('name'); ?></b></label>
                                <input disabled  type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)" 
                                name="nomDemandeur" value="<?php echo $demande->nomDemandeur; ?>" class="form-control" <?php echo $disabled; ?>/>
                            </div>
                            
                            <div class="form-group">
                                <label><b><?php echo trans('firstname'); ?></b></label>
                                <input disabled  type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
                                name="prenomDEmandeur" value="<?php echo $demande->prenomDemandeur; ?>" class="form-control"  <?php echo $disabled; ?>/>
                            </div>
                        </div-->
						<!--div class="col-xs-6">
                            <U><b><?php echo trans('patient'); ?></b></U></br>
                            <?php
                            $disabledT = "";
                            if($usr['type_user']!="T"){
                                $disabledT = "disabled='disabled'";    
                            }
                            ?>
                            <div class="form-group">
                                <label><b><?php echo trans('name'); ?></b></label>
                                <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)" 
                                name="nom_patient" value="<?php echo $demande->nom; ?>" class="form-control" <?php echo $disabledT; ?>/>
                                <input  type="hidden"  id="nom" name="nom"  value="<?php echo $demande->nom; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label><b><?php echo trans('firstname'); ?></b></label>
                                <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
                                name="prenom_patient" value="<?php echo $demande->prenom; ?>" class="form-control"  <?php echo $disabledT; ?>/>
                                <input  type="hidden"  id="prenom" name="prenom"  value="<?php echo $demande->prenom; ?>">
                            </div>
                        </div-->
					
				
				<!--legend><h4><a href="#" data-toggle="tab"><?php echo utf8_encode(trans('beneficiaire')). "/".trans('paiement'); ?></a></h4></legend>	
			        <div class="form-group" style="width:49%">
                            <label><b><?php echo trans('type_paiement'); ?></b></label>
                            <select class="form-control" name="typePaiement" required <?php echo $disabled; ?>>
                                    <option value="PATIENT" <?php if($demande->typePaiement == "PATIENT"){ echo "selected"; } ?>>Patient</option>
                                    <option value="TIER" <?php if($demande->typePaiement == "TIER"){ echo "selected"; } ?>><?php echo trans('tiers'); ?></option>
                            </select>
                    </div-->
						
			<!--div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_name'); ?></b></label>
                            <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
							name="nomPaiement" value="<?php echo $demande->nomPaiement; ?>" class="form-control" <?php echo $disabledT; ?>/>
							<input  type="hidden"  id="nom_Paiement" name="nom_Paiement"  value="<?php echo $demande->nomPaiement; ?>"/>
            </div-->
									
			<!--div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_email'); ?></b></label>
                            <input type="email" name="emailPaiement" id="email-patient" value="<?php echo $demande->emailPaiement; ?>" class="form-control" onchange="javascript:validate_email('email-patient', 'error-email-patient')" <?php echo $disabled; ?>/>
							<div id="error-email-patient" class="email-error"></div></div>
						
			<div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_phone'); ?></b></label>
                            <input type="text" class="form-control" <?php echo $disabled; ?> id="telephone-patient"  maxlength="10" name="telephonePaiement" placeholder="" value="<?php echo $demande->telephonePaiement; ?>"
									onkeypress="return (event.charCode > 47 && event.charCode < 58)" onkeyup="javascript:validate_telephone('telephone-patient', 'error-telephone-patient')">
                                    <div id="error-telephone-patient" class="telephone-error"></div>
                        </div>
						
			<div class="form-group" style="width:49%">
                            <label><b><?php echo trans('paysPaiement'); ?></b></label>
                             <input type="text" class="form-control" <?php echo $disabled; ?> name="paysPaiement" id="paysPaiement" value="<?php echo $demande->paysPaiement;?>" placeholder="" onkeyup="javascript:insertAdresse()" required>               
            </div>
            <div class="form-group" style="width:49%">
                            <label><b><?php echo trans('villePaiement'); ?></b></label>
                             <input type="text" class="form-control" <?php echo $disabled; ?> name="villePaiement" id="villePaiement" value="<?php echo $demande->villePaiement;?>" placeholder="" onkeyup="javascript:insertAdresse()" required>               
            </div>
            <div class="form-group" style="width:49%">
                            <label><b><?php echo trans('codepostalPaiement'); ?></b></label>
                             <input type="text" class="form-control" <?php echo $disabled; ?> name="codepostalPaiement" id="codepostalPaiement" value="<?php echo $demande->codepostalPaiement;?>" placeholder="" required>               
            </div>
            <div class="form-group" style="width:49%">
                            <label><b><?php echo trans('ruePaiement'); ?></b></label>
                             <input type="text" class="form-control" <?php echo $disabled; ?> name="ruePaiement" id="ruePaiement" value="<?php echo $demande->ruePaiement;?>" placeholder="" onkeyup="javascript:insertAdresse()" required>               
            </div>
            <div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_address'); ?></b></label>
                             <input type="text" class="form-control" <?php echo $disabled; ?> name="adressePaiement" id="adressePaiement" value="<?php echo $demande->adressePaiement;?>" placeholder="<?php echo trans('adresse_select'); ?>" onclick="javascript:get_lat_and_long('adressePaiement', '');" onfocus = "DesactiverAdresse(true);" onblur = 'DesactiverAdresse(false);'>               
            </div-->

            
            <div class="form-group" style="width:100%">
                <br>
			
			    <legend><h4><a href="#" data-toggle="tab"><?php echo trans('Amount_fees_reimburse');?></a></h4></legend>	
			 
                            <div class="form-group">
                               
                                <div>
                                            <?php
                                            for($cnt = 1; $cnt < 2; $cnt++) : ?>
                                                <div class="row rowDep" >
                                                    <div class="col-xs-3">
                                                        <label><?php echo trans('nature_of_expense');?> <span style="color:red;">*</span></label>
                                                        <!-- faniry param -->
                                                        <!-- <select class="form-control" id="nature-<?php echo $cnt; ?>" name="nature" onchange="javascript:showVehicleDistance('<?php echo $cnt; ?>');" required>
                                                                <option value=""  ><?php  echo trans('please_make_choice');?></option>
                                                                <?php foreach($nature  as $key => $value) : ?>
                                                                 <option <?php if($value["id"] == $demande->idNature) : ?>selected="selected"<?php endif; ?> id="liste-nature-<?php echo $value["id"]; ?>" value="<?php echo $value["id"]; ?>"><?php echo trans($value["code"]); ?></option>
                                                                <?php endforeach; ?>
                                                        </select> -->
                                                        <!-- faniry param -->
                                                        <!-- faniry param -->
                                                        <select class="form-control" id="nature-<?php echo $cnt; ?>" name="nature"  onchange="showVehicleDistance(<?php echo $cnt; ?>)" required>
                                                            <option value="" ><?php echo trans('please_make_choice');?></option>
                                                                <?php foreach ($parametrages as $nature) : ?>
                                                                    <?php
                                                                        $selected = ($nature->id == $natureDemandeId) ? 'selected' : '';
                                                                    ?>
                                                                    <option value="<?php echo $nature->id; ?>" data-cout="<?php echo $nature->cout; ?>" data-condition="<?php echo $nature->symbole; ?>" <?php echo $selected; ?>>
                                                                        <?php echo utf8_encode(trans($nature->code))?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                        </select>
                                                        <!-- faniry param -->

														<br>
                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-vehicule-<?php echo $cnt; ?>">
                                                             <label for="list-chevaux-<?php echo $cnt; ?>"><?php  echo trans('choose_the_number_of_horses');?></label>

                                                            <!--select class="form-control" name="nb_cv" id="list-chevaux-<?php echo $cnt; ?>" onchange="javascript:change_voiture_cv('distance-without-km-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>')">
                                                                  
                                   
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
                                                            <select class="form-control" name="nb_cv" id="list-chevaux-<?php echo $cnt; ?>" onchange="javascript:change_voiture_cv('distance-without-km-<?php echo $cnt; ?>','distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','km_5000-<?php echo $cnt; ?>','km_5000_addition-<?php echo $cnt; ?>','km_5000_20000-<?php echo $cnt; ?>','km_5000_20000_addition-<?php echo $cnt; ?>','km_20000-<?php echo $cnt; ?>','km_20000_addition-<?php echo $cnt; ?>')">                                                            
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
                                                         <!--div class="input-group" style="width:100%"> 
                                                         
                                                            <input type="checkbox" class="checkboxes"   name="accompagnateur" /><b><?php  echo "  ". trans('accompagnateur');?></b> 
        												</div-->

                                                       <!--    <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>">
                                                            <label for="carte-grise" id="label-carte-grise"><?php  echo trans('gray_card');?> <span style="color:red;">*</span></label>
                                                            <input class="carte-grise" id="carte-grise-<?php echo $cnt; ?>" type="file" name="carte_grise"  onclick="javascript:reinitialise_file2(<?php echo $cnt; ?>)" >  
        													<label id="label-upload-carte_grise-<?php echo $cnt; ?>"><span style="color:red;"></span> </label>
        													<i class="fa  text-danger cursor-pointer"  aria-hidden="true" style="float: right;margin-top: -18px;"></i>
                                      						<span class="help-block" style="color:red">*<?php echo utf8_encode(trans('justificatif_carte_grise')); ?>
                                                                    </span>
                                                        </div>-->
                                                    </div>
                                                 <div class="col-xs-3">
                                                        <label><?php echo trans('date_visit');?> <span style="color:red;">*</span></label>
                                                        <div class="input-group date" style="width:70%">
                                                                <div class="input-group-addon">
                                                                        <i class="fa fa-calendar"></i>
                                                                </div>

                                                                <input type="text" value="<?php echo $demande->date; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" id="datevisit-<?php echo $cnt; ?>" name="date" autocomplete="on" required onchange="javascript:changeDatevisite('distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');">
                                                       </div>
                                                       
                                                        <br>
                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-depart-<?php echo $cnt; ?>">
                                                                <label for="lieu-depart-<?php echo $cnt; ?>"><?php  echo trans('lieu_depart');?> <span style="color:red;">*</span></label>
                                                                <input type="text" class="form-control input-depart" id="lieu-depart-<?php echo $cnt; ?>" name="lieu_depart" value = "<?php echo $demande->lieu_depart;?>"
                                                                   onclick="javascript:get_lat_lng('lieu-depart-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>');"
                                                                   >
                                                                <input id="departLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                <input id="departLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-3">
                                                    <div class="row" style="height:80px">

                                                    </div>
                                                    	<!--label><//?php echo trans('num_fact');?> </label>
                                                        <div class="input-group" style="width:100%">
                                                               
                                                                <input type="text" class="form-control" id="num_fact-<?php echo $cnt; ?>" name="numero_cheque" value="<?php echo $demande->numero_cheque; ?>">
                                                        </div-->
                                                        <div class="row vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-arrivee-<?php echo $cnt; ?>">
                                                                    <label for="lieu-arrivee-<?php echo $cnt; ?>"><?php  echo trans('lieu_arrivee');?> <span style="color:red;">*</span></label>
                                                                    <input type="text" class="form-control input-arrivee" id="lieu-arrivee-<?php echo $cnt; ?>" name="lieu_arrivee" value = "<?php echo $demande->lieu_arrivee;?>"
                                                                            onclick="javascript:get_lat_lng('lieu-arrivee-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>');"
                                                                          >
                                                                    <input id="arriveeLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                    <input id="arriveeLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                            </div>
                                                             <br>
                                                         
                                                            </div>
                                                    <div class="col-xs-3">
                                                            <label><?php echo trans('total_cost_including_tax');?> <span style="color:red;" id='custom_span_ttc<?php echo $cnt; ?>'>*</span></label>
                                                            <div class="input-group" style="width:75%">
                                                                    <span class="input-group-addon" ><?php echo  $InfoDevise->symbole;?></span>
                                                                    <!-- faniry param -->
                                                                    <!-- <input <?//php echo $disabled; ?> type="number" step=".01" value="<?//php echo $demande->cout; ?>" default="0" class="form-control demande-cout" name="cout" autocomplete="off" id="id-cout-<?//php echo $cnt; ?>" required onchange="javascript:recalculer(<?//php echo $cnt;?>);">
                                                            		<input type="hidden" id="id-coutAncien-<?//php echo $cnt; ?>"> -->
                                                                    <!-- faniry param -->
                                                                    <!-- faniry param -->
                                                                    <input type="number" step=".01" value="<?php echo $demande->cout; ?>" default="0" class="form-control demande-cout" name="cout" autocomplete="off" id="id-cout-<?php echo $cnt; ?>" required oninput="javascript:recalculer(<?php echo $cnt; ?>);">
                                                                    <input type="hidden" id="id-coutAncien-<?php echo $cnt; ?>">
                                                                    <!-- faniry param -->
                                                            		
                                                            </div>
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
                                                              
                                                            <!--  <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-<?php echo $cnt; ?>" style="width:75%">
                                                                <label for="distance-<?php echo $cnt; ?>"><?php  echo trans('distance_trajet');?></label>
                                                                <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="distance_trajet" placeholder="km"  value = "<?php echo $demande->distance_trajet;?>" />
                                                                <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="<?php echo str_replace("km", "", $demande->distance_trajet);?>" />
                                                                <input type="text" class="form-control" id="distance-shown-<?php echo $cnt; ?>" name="distance_trajet" value = "<?php echo $demande->distance_trajet;?>"  onchange="javascript:recalculer(<?php echo $cnt;?>);" />
                                                        	</div>
                                                        	 -->
                                                        	
                                                        	 <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-coutFixe-<?php echo $cnt; ?>" style="width:75%">
                                                                <label for="distance-<?php echo $cnt; ?>" id="label-cout-fixe"><?php if (intVal($etudes->id)==183) {echo trans('distance_trajet');}else{ echo trans('distance_trajet').$affiche_coutFixe;}?></label>
                                                                <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="distance_trajet" placeholder="km"  value = "<?php echo $demande->distance_trajet;?>" />
                                                                <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="<?php echo str_replace("km", "", $demande->distance_trajet);?>" />
                                                               <!--   <input type="text" class="form-control" id="distance-shown-<?php echo $cnt; ?>" name="distance_trajet" value = "<?php echo $demande->distance_trajet;?>"  <?php echo $disabled; ?> onchange="javascript:recalculer(<?php echo $cnt;?>);" /><!-- /*disabled*/ SANS CLE API  enlever onchange="javascript:recalculer(<?php echo $cnt;?>);"-->
                                                        
                                                               <input type="number"  maxlength ="10" step=".01"  class="form-control distance-shown-<?php echo $cnt; ?>" id="distance-shown1-<?php echo $cnt; ?>" value = "<?php echo $demande->distance_trajet;?>"  <?php echo $disabled; ?>  placeholder="km" onblur='javascript:controlerPlafond(this.value,"<?php echo  $demande->cout_kmVP;?>","distance-<?php echo $cnt; ?>", "distance-shown-<?php echo $cnt; ?>","distance-without-km-<?php echo $cnt; ?>",<?php echo $cnt;?>);' onkeyup='$("#error-cout").html("");javascript:controlerPlafond(this.value,"<?php echo  $demande->cout_kmVP;?>","distance-<?php echo $cnt; ?>", "distance-shown-<?php echo $cnt; ?>","distance-without-km-<?php echo $cnt; ?>",<?php echo $cnt;?>);' />
                                                              
                                                        	</div>
                                                            <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-<?php echo $cnt; ?>" style="width:75%">
                                                                <label for="distance-<?php echo $cnt; ?>" id="label-cout-fixe"><?php  echo trans('distance_trajet');?></label>
                                                                <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="distance_trajet" placeholder="km"  value = "<?php echo $demande->distance_trajet;?>" />
                                                                <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="<?php echo str_replace("km", "", $demande->distance_trajet);?>" />
                                                                <!--input type="text" class="form-control" id="distance-shown-<?php echo $cnt; ?>" name="distance_trajet" value = "<?php echo $demande->distance_trajet;?>"  onchange="javascript:recalculer(<?php echo $cnt;?>);" /-->
                                                                <input type="number" step=".01" class="form-control distance-shown-<?php echo $cnt; ?>" id="distance-shown-<?php echo $cnt; ?>" name="distance_trajet" value = "<?php echo $demande->distance_trajet;?>" onblur="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');" onkeyup="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');" onchange="javascript:changeDistance('distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');" />
                                                            </div>
                                                        	
                                                    </div>
														
                                                </div>
												
						<input style="visibility:hidden;" id="calculate-<?php echo $cnt; ?>" type="button" value="Calculer" onclick="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>');" />
                                    <?php 
                                    endfor; ?>
                                </div>
                                                 
                                </div>
                                 
                               
                        

            </div>		
                        <!--fieldset>
                         <legend><h4><a href="#" data-toggle="tab"><?php echo trans("num_rib").'('.trans('rib_status').')';?></a></h4></legend>	
                        	
                            <div class="form-group" style="width:50%">
                            	<?php $statutRib = trans($this->rib_status["first_demand"]);
                                     if (!empty($demande->statusRIB)){
                                        $statutRib =trans($this->rib_status[$demande->statusRIB]);
                                 }
                                 ?>
                                 
                                 <label><b><?php echo trans('num_rib').' ('. $statutRib.')'?></b></label>
                            
                                           	 	<div class="input-group col-xs-12" style="width:95%">                   
                                
                                            	<span class="input-group-addon" id="symboleRib"><?php echo $symbole_rib?></span>
                                            	
                                           	 	<input  type="text" class="form-control input-paiement-patient" id="input-rib-paiement-patient" name="ribPaiement" maxlength="25" placeholder="" value="<?php echo substr($demande->ribPaiement,$nbrSymboleRib); ?>" 
												onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123)|| (event.charCode > 47 && event.charCode < 58)"  onkeyup="javascript:validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient')">
                                                <span class="input-group-addon">BIC</span> 
                                                <input type="text" class="form-control input-paiement-patient" id="bicPaiementPatient" name="bicPaiement" placeholder="" value="<?php echo $demande->bicPaiement; ?>" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 47 && event.charCode < 58)" onkeyup="javascript:validationBic()" required>
                                
                                     </div>
                                            <div>
                                        	    <span id="error-rib-patient" class="rib-error col-xs-6"></span>
                                        	    <span id="error-bic-patient" class="bic-error "></span>                                                
                                            </div><br>   	    
                                        	
                            </div>
									
							</fieldset-->	
						
                        <fieldset>
                            <!--div class="form-group">
                                <div class="row">
                                <div class="col-xs-3" style="width:51%">
                                        
                                        <legend><h4><a href="#" data-toggle="tab"><?php echo trans('uploaded_rib');?></a></h4></legend>	
                                        <div style="width:100%">
											<?php 
												$filename = site_url($this->config->item('folder_name_rib') . $demande->ribUpload);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf")
												{
													?>
														<iframe src="<?php echo site_url($this->config->item('folder_name_rib') . $demande->ribUpload); ?>" width="150" height="150" align="middle" border-width:2px></iframe> <br/>
												        <p><a href="<?php echo site_url($this->config->item('folder_name_rib') . $demande->ribUpload); ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
													<?php
												}
												else
												{
													?>
														<img class="fit-image" alt="" src="<?php echo site_url($this->config->item('folder_name_rib') . $demande->ribUpload); ?>" />
													     <?php if (($demande->ribUpload != "") && (strlen($file_extension) <=4)) { ?>
													    <a href="<?php echo site_url($this->config->item('folder_name_rib') . $demande->ribUpload); ?>" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                    <?php }?>
                                                    <?php
												} 
											?>
												
				                        </div> 
										<div class="form-group">
										
                                        <label id="label-upload-rib-patient"><?php echo trans('upload_copie_RIB');?> </label>
                                        <input type="file" name="ribToDropboxPatient" id="rib-to-dropbox-patient" style="display:none" <?php echo $disabled; ?> onchange="getFileInfo(0,'selectedfileRib','rib-to-dropbox-patient'); " />
										<input type="text" id="selectedfileRib" />
										<input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfiles(0,'rib-to-dropbox-patient');" />
										<label id="label-upload-rib"><span style="color:red;"></span> </label>
										
										</div>
                                    </div>
                                    <div class="col-xs-3" style="width:49%">
                                       
                                       <legend><h4><a href="#" data-toggle="tab"><?php echo trans('proof_sent');?></a></h4></legend>	
                                        <div style="width:100%" id="affichagepj">
											<?php 
												$filename = site_url($this->config->item('folder_name_justificatif') . $demande->justificatif);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if($file_extension=="pdf" || $file_extension=="PDF")
												{
													?>
														<iframe src="<?php echo site_url($this->config->item('folder_name_justificatif') . $demande->justificatif); ?>" width="150" height="150" align="middle" border-width:2px></iframe> <br/> 
												       
												       
												        <p><a href="<?php echo site_url($this->config->item('folder_name_justificatif') . $demande->justificatif); ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														
														
													<?php
												}
												else
												{
													?>
														<img class="fit-image" alt="" src="<?php echo site_url($this->config->item('folder_name_justificatif') . $demande->justificatif); ?>" />
													    <?php if (($demande->justificatif != "") && (strlen($file_extension) <=4)) { ?>
													    <a href="<?php echo site_url($this->config->item('folder_name_justificatif') . $demande->justificatif); ?>" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                    	<?php }?>
                                                    <?php
												} 
											?>
											<div class="form-group" id="choisirpj">
                                                                     <label for="justificatif" id="label-justificatif"><?php echo trans('upload_proof');?></label>
                                                                    <input class="justificatif" id="justificatif" type="file" name="depenses_justificatif" style="display:none" <?php echo $disabled; ?> onchange="getFileInfo(0,'selectedfiles','justificatif'); " />
                                                                    <input type="text" id="selectedfiles" />
																	<input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfiles(0,'justificatif');" />
																	<label id="label-upload-justificatif"><span style="color:red;"></span> </label>
																	<span class="help-block" style="color:red">
																	*<?php echo utf8_encode(trans('justificatif_carte_grise')); ?>
																	</span>
                                            </div>
				                        </div> 
                                    </div>
									
                                </div>
                            </div-->
							<?php if($detailsAudit != null): ?><!--Modifier by Bruce 17122021-->
							<div class="box-body no-padding">
                        
							
							<legend><h4><a href="#" data-toggle="tab"><?php echo trans('story_change');?></a></h4></legend>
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
													 elseif ($audit->action=='FOR_LABO_COMMENT') echo trans('FOR_LABO_COMMENT');
													 elseif ($audit->action=='MODIFY_REFUSE_NEW_REQUEST') echo trans('MODIFY_REFUSE_NEW_REQUEST');
													 elseif ($audit->action=='CHECK_LABO_REQUEST') echo trans('CHECK_LABO_REQUEST');
													 elseif ($audit->action=='MODIFY_LABO_REQUEST') echo trans('MODIFY_LABO_REQUEST');
													?>
													</td>
													<td><div><?php echo $audit->description; ?></div><br>
                                                        <div><?php 
                                                                $detailModif=array();
                                                                if ($audit->detail_modif) {
                                                                    $detailModif= json_decode($audit->detail_modif);
                                                                } ?>
                                                            <?php foreach($detailModif as $detail){ ?>
                                                                <span>-<?php echo trans($detail->label1) ?> <b><?php echo trans($detail->oldVal) ?></b> <?php echo trans($detail->label2) ?> <b><?php echo trans($detail->newVal) ?></b></span><br>
                                                            <?php } ?>
                                                        </div>
                                                    </td>
													<td><?php echo $audit->verificatorComment." ".$audit->verificatorLaboComment." ".$audit->validatorLaboComment." ".$audit->validatorComment." ".$audit->payerComment; ?></td>
													<td><?php 
                                                        $dates       = new DateTime($audit->date_modif);
                                                        $resultNow   = $dates->format('d-m-Y H:i:s');
                                                        echo $resultNow; 
														?>
													</td>
													<td>
													<?php
													?>
													<?php echo $audit->user_nom." ".$audit->user_prenom;  ?></td>
                                                  
                                                    <!--td><?php //echo $audit->description;  ?></td-->
                                                    
                                                </tr>
                                            <?php endforeach; ?>
											</table>
                                
							</div>
							<?php endif;?></br>
							 <div class="col-xs-3" style="width:100%">
                              <div class="form-group">
                            	
                            	<legend><h4><a href="#" data-toggle="tab"><?php echo trans('verification');?></a></h4></legend>
                            	<div class="input-group">
                        			<input type="radio" name="statut" class="statut" id="verified" value="verified" required /><label class="radio-label"><?php echo trans('verified'); ?></label>
                        			<!-- <input type="radio" name="statut" class="statut" id="refused" value="refused" required /><label class="radio-label"><?php echo trans('refused'); ?></label> --><!-- Commenter par Faniry 11042023 -->
                                    <!-- Ajouter par Faniry 11042023 Debut-->
                                    <input type="radio" name="statut" class="statut" id="refused" value="refused" required /><label class="radio-label"><?php echo trans('refused_definitive'); ?></label>
                                    <!-- Ajouter par Faniry 11042023 Fin-->
                                </div>
                        	</div>
                        	
                        	
                        	<div class="form-group">
                        		<div class="input-group">
                        			<label><?php echo trans('commentary'); ?> <span id="comment-requirement"></span></label>
                        		</div>
                        		
                        		<div class="input-group">
                        			<textarea name="verificatorLaboComment" id="verificatorLaboComment" class="comment" required></textarea>
                        		</div>
                        	</div>         
                              
                        	</div>
                        	<!--div class="col-xs-3" style="width:49%">
                              <div class="form-group">
                            	
                            	<legend><h4><a href="#" data-toggle="tab"><?php echo trans('commentary_for_labo');?></a></h4></legend>
                            	<div class="input-group">
                        			<br>
                        		</div>
                        	</div>
                        	
                        	
                        	<div class="form-group">
                        		<div class="input-group">
                        			<label><?php echo trans('commentary'); ?> <span id="comment-forLabo-requirement"></span></label>
                        		</div>
                        		
                        		<div class="input-group">
                        			<textarea name="forLaboComment" class="comment" value="<?php echo $demande->forLaboComment;?>"></textarea>
                        		</div>
                        	</div>         
                              
                        	</div-->
                        </fieldset>
                        
                        <div class="form-group">
							<a href="<?php echo site_url('dashboard/pending_labo')?>" class="btn btn-primary"><?php echo trans('cancel'); ?></a>
                                <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('send');?>" />
                           
							</div>
                       
                    </form>
					 <!--a class="btn btn-primary" href="javascript:history.go(-1)"><?php echo trans('back'); ?></a-->
					 <a class="btn btn-primary" href="<?php echo site_url('dashboard/pending_labo')?>"><?php echo trans('back'); ?></a>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
        </div>
        <!-- nav-tabs-custom -->
        </div>
    </section>
    
    </div>
</div>
</div>
<div id="dialogepatienter" style="display: none;" align="center"  >
        <p><?php echo trans("patienter") ?></p>
    </div>
</div>
<!-- commentaire obligatoire ssi refuser by Lalaina 28/07/2021 -->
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
    </script>


<?php $this->load->view('footer'); ?>
     
   