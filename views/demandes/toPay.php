<?php $this->load->view('header'); ?>

<?php $user_role = $user["role"]; 


$disabled = "disabled='disabled'";
$disabledPseudo = "";
if (in_array($user_role, ["administratorpseudo", "checkerpseudo", "validatorpseudo"])) {
    if ($demande->edition=="voir") {
        $disabledPseudo = "disabled='disabled'";
    }
}
?>
<script>
function jb(){
    document.getElementById("nature-1").value = "<?php echo $demande->idNature;?>";
    document.getElementById("nature-1").onchange();
        /* fiche 170 */ 
        var ribObligatoire = "<?php echo (int)$demande->ribObligatoire; ?>";
        console.log("ribObligatoire:", ribObligatoire);

        if (ribObligatoire == "1") {
            $("#riboligatoire").show();
            $("#riboligatoire1").show();
        } else {
            $("#riboligatoire").hide();
            $("#riboligatoire1").hide();
        }
    document.getElementById("distance-1").value = "<?php echo $demande->distance_trajet;?>";
    document.getElementById("distance-shown-1").value = "<?php echo $demande->distance_trajet;?>";
    document.getElementById("distance-without-km-1").value = "<?php echo str_replace("km", "", $demande->distance_trajet);?>";
    document.getElementById("lieu-depart-1").value = "<?php echo $demande->lieu_depart;?>";
    document.getElementById("lieu-arrivee-1").value = "<?php echo $demande->lieu_arrivee;?>";
    document.getElementById("id-cout-1").value = "<?php echo $demande->cout;?>";
   
    //document.getElementByName("date").value = "<?php echo $demande->date;?>";
    var role= "<?php echo $user_role; ?>";
    var screenWidth = screen.width;
    var screenHeight = screen.height;
    var dynamicLinkpj = document.getElementById("dynamicLinkpj");
    if (role=="administrator" || role=="checker" || role=="validator") {
        var url= "<?php echo site_url('showFilePjIm');?>";
        if (dynamicLinkpj) {
            dynamicLinkpj.href = url+"?wi="+screenWidth+"&hi="+screenHeight+"&file="+"<?php echo $demande->justificatif;?>";
        }        
    }else{
        var type_paiement = "<?php echo $demande->typePaiement;?>"
                 
        var url= "<?php echo site_url('showFileImPs');?>";
        if (dynamicLinkpj) {
            dynamicLinkpj.href = url+"?wi="+screenWidth+"&hi="+screenHeight+"&demande_id="+"<?php echo $demande->id;?>"+"&type=p&file="+"<?php echo $demande->justificatif;?>";
        } 
    }
    
    var dynamicLinkpjpdf = document.getElementById("dynamicLinkpjpdf");
    if (role=="administrator" || role=="checker" || role=="validator") {
        var urlpdf= "<?php echo site_url('showFilePjPd?file=' . $demande->justificatif);?>";
        if (dynamicLinkpjpdf) {
            dynamicLinkpjpdf.href = urlpdf;
        }
    }else{        
        var urlpdf= "<?php echo site_url('showFilePdPs');?>";
        if (dynamicLinkpjpdf) {
            dynamicLinkpjpdf.href = urlpdf+"?wi="+screenWidth+"&hi="+screenHeight+"&demande_id="+"<?php echo $demande->id;?>"+"&type=p&file="+"<?php echo $demande->justificatif;?>";
        }
    }
    var dynamicLinkrib = document.getElementById("dynamicLinkrib");

    if (role=="administrator" || role=="checker" || role=="validator") {
        var urlRib= "<?php echo site_url('showFileRibIm');?>";
        if (dynamicLinkrib) {
            dynamicLinkrib.href = urlRib+"?wi="+screenWidth+"&hi="+screenHeight+"&file="+"<?php echo $demande->ribUpload;?>";
        }       
    }else{
        var type_paiement = "<?php echo $demande->typePaiement;?>"
                   
        var urlRib= "<?php echo site_url('showFileImPs');?>";
        if (dynamicLinkrib) {
            dynamicLinkrib.href = urlRib+"?wi="+screenWidth+"&hi="+screenHeight+"&demande_id="+"<?php echo $demande->id;?>"+"&type=r&file="+"<?php echo $demande->ribUpload;?>";
        } 
        
    }
    
    
    var dynamicLinkribpdf = document.getElementById("dynamicLinkribpdf");
    if (role=="administrator" || role=="checker" || role=="validator") {
        var urlribpdf= "<?php echo site_url('showFileRibPd?file=' . $demande->ribUpload);?>";
        if (dynamicLinkribpdf) {
            dynamicLinkribpdf.href = urlribpdf;
        }
    }else{
        var urlribpdf= "<?php echo site_url('showFilePdPs');?>";
        if (dynamicLinkribpdf) {
            dynamicLinkribpdf.href = urlribpdf+"?wi="+screenWidth+"&hi="+screenHeight+"&demande_id="+"<?php echo $demande->id;?>"+"&type=r&file="+"<?php echo $demande->ribUpload;?>";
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
	<!--script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDq-69rw96aKWAprlPNDjKpdJ-tYEZne4s&libraries=places,geometry"></script-->
    
      <!-- Dialog library -->
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRA&libraries=places,geometry&sensor=true" async defer></script>
	<!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRAS&libraries=places&sensor=true" async defer></script>-->
    <!--script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"><script-->
	<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
	<link href="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/themes/blitzer/jquery-ui.css"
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
				$('#distance-' + cnt).val('');
				$("#distance-shown-"+cnt).val("");
				
			
               // $( "#id-cout-"+cnt).attr('disabled',true);
                $( "#id-cout-"+cnt).val(0);
               // document.getElementById('id_distance_km').value =0;
				              
			}
			else
			{
				$(".vehicule-particulier-" + cnt).hide();
				$('#lieu-depart-' + cnt).removeAttr('required');
				$('#lieu-arrivee-' + cnt).removeAttr('required');
				
                $( "#custom_span_ttc"+cnt).show();
               // $( "#id-cout-"+cnt).attr('disabled',false);
                $( "#id-cout-"+cnt).val(0);
                
			} 
			
		}
        
        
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
         /*   var the_input = document.getElementById(input_id);

            autocomplete = new google.maps.places.Autocomplete(the_input, {types:["geocode"]});

            google.maps.event.addListener(autocomplete, "place_changed", function(){
                var place = autocomplete.getPlace();

                var latitude = place.geometry.location.lat();
                var longitude = place.geometry.location.lng();

                document.getElementById(input_latitude_id).value = latitude;
                document.getElementById(input_longitude_id).value = longitude;
            });*/
        }
       
        function calcDistance(p1, p2,input_depart,input_arrivee,id_distance_km)
        {
           // alert(p1);
        	var origin1 = p1;//{ lat: 55.93, lng: -3.118 };
        	
            var origin2 = document.getElementById(input_depart).value;//"31 rue St Nicolas,5400 Nancy,France";//"Greenwich, England";
          //  alert(origin2);
            
            var destinationA = document.getElementById(input_arrivee).value;
          //  alert(destinationA);
            var destinationB = p2;//{ lat: 50.087, lng: 14.421 };
            
     	   	const geocoder = new google.maps.Geocoder();
            const service = new google.maps.DistanceMatrixService();

           // alert('ok');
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
                        alert("Error was etoo: " + status);
                      } else {
                        const originList = response.originAddresses;
                        const destinationList = response.destinationAddresses;
                        //const results = response.rows[originList.length].elements;
                       // document.getElementById("distance-without-km-1").value = Math.round(results[results.length-1].distance.value/1000);	
                       // alert (document.getElementById("distance-without-km-1").value);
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
                            alert(
                              originList[i] +
                              " to " +
                              destinationList[j] +
                              ": " +
                              results[j].distance.text +
                              " in " +
                              results[j].duration.text +
                              "<br>");
                            alert("math="+ Math.round(results[j].distance.value/1000));
                              document.getElementById("distance-without-km-1").value = Math.round(results[j].distance.value/1000);
                             
                          }
                          
                        }
                       }
                    }
                  );
            
          return document.getElementById("distance-without-km-1").value;
           
        }
      //Show distance in km
      function show_distance(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km)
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
        function show_distance_API(input_depart, input_arrivee, input_depart_lat, input_depart_lng, input_arrivee_lat, input_arrivee_lng, input_distance, span_distance,nombre_chevaux,id_cout,id_distance_km)
        {
           // alert('show_distance');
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
          //  alert(origin2);
            
            var destinationA = document.getElementById(input_arrivee).value;
          //  alert(destinationA);
            var destinationB = p2;//{ lat: 50.087, lng: 14.421 };
            
     	   	const geocoder = new google.maps.Geocoder();
            const service = new google.maps.DistanceMatrixService();

           // alert('ok');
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
                        alert("Error was etoo: " + status);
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
                              alert(
                            	"Lieu de depart :  " +
                                originList[i] +
                                " Lieu d'arrivee :  " +
                                destinationList[j] +
                                " Distance trajet : " +
                                Math.round(results[j].distance.value/1000) +
                                " km en  " +
                                results[j].duration.text
                                );
                                document.getElementById('distance-without-km-1').value = Math.round(results[j].distance.value/1000);
                                
                                var distance=document.getElementById("distance-without-km-1").value;
                                id_cout="id-cout-1";
                               // alert('id_cout=='+ id_cout);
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
                                
                                
                               // if(depart != "" && arrivee != "")
                               // {
                                  
                                    document.getElementById(input_distance).value = distance + " km";
                                    document.getElementById(span_distance).value = distance + " km";
                                   	document.getElementById(id_distance_km).value = distance;
                                //}
                                
                                document.getElementByName('cout').value = calc_cout.toFixed(2);
                                id_cout.change();
                            }
                            
                          }
                          
                        }
                      }
                    );
           
           
        }

       function valueId(idHidden, id)
       {
          // alert($("#" + idHidden).val() +'   '+$("#" + id).val());
       	$("#" + idHidden).val()= $("#" + id).val();
       	 alert($("#" + idHidden).val());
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
          // alert('fesfsef');
           $('#row-'+cnt).remove();
           $("#id-cout-"+cnt).val(0);
           $("#id-cout-"+cnt).change();
           recalculer(cnt);
       }
       
       function change_voiture_cv(distkm,valcv,id_cout){
           var val_cv = $("#"+valcv).val();
           var distance = $("#"+distkm).val();
          // alert(val_cv);
         //  alert(distance);
          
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
          // alert(calc_cout);
           document.getElementByName("cout").value = calc_cout.toFixed(2);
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
				
             		 $("#" + label_error).html("<span style='color:red!important;'><?php echo trans('25chiffres') ; ?></span>");
				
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
				alert ("<?php echo  trans('invalid_champ')  ?>");
				
				return false;
			}else { 
		
				var text = "<?php echo  trans('swal_msg_proof_title')  ?>"+" "+"<?php echo  trans('swal_msg_proof_content')  ?>";
	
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

        function labo_action(validation_id,mess_verified,mess_refused)
        {
            //alert('ok');
        	var mess ="";
        	    const selected = document.querySelector('input[name="payment_status"]:checked');
                	//if (document.getElementById('payment_status').value== "paid"){
                    if (selected.value=="paid") {
                	mess = mess_verified;
                	}else{ 
                    	mess = mess_refused;
                	}
                	
        var resu = confirm(mess);
                    return resu;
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
                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "<?php echo trans('proofs_msg') ?>"+txt_taille+"MB");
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
        function recalculer(i){
   		 //alert('onchange');
   		   var select_value = document.getElementById('nature-' + i);

   			var nature = select_value.options[select_value.selectedIndex].value;
   			//alert(nature);
   			if(nature =="19" || nature == "18")
   			{
   		  		setTimeout(
   				  function(){ 
   					  document.getElementById('calculate-'+i).click(); 
   				  }, 2000);
   			}
   	}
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
    function changepaymentstatus() {
        const selected = document.querySelector('input[name="payment_status"]:checked');
        const input = document.getElementById("dateReellePaiement");

        if (selected && selected.value === "paid") {            
            input.required = true;
        } else {
            input.required = false;
            input.value = "";
        }
    }        
          
    </script>
   

    

<div class="hold-transition login-page home-body" >
<div class="container" >
        <div class="patient-box" >
        
        <div class="login-box-body" style="background:#FAFAFA">
         <section class="content-header">
       			 <h1>
            			<?php echo trans('payment_demand') ; ?>
        		</h1>
    			</section>
                <div class="login-logo" >
                   
                </div>
    <!-- Content Header (Page header) -->
    
    <!-- Main content -->
    <section class="content" >
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom" style="background:#FAFAFA">
        
                        <ul class="nav nav-tabs">
                            <li class="active">
                                <h4><a href="#tab_1" data-toggle="tab"><?php echo trans('demand'); ?> N°<?php echo $demande->id; ?></a>
                                    <h4>
                            </li>
            </ul>
            
            <div class="tab-content" >
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
					<?php if (in_array($demande->idEtude, ["138", "155", "149", "158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308", "332", "152", "172", "173", "174", "177", "178", "179", "182", "184", "185", "186", "187", "188", "192", "193", "194", "195", "197", "198", "202", "203", "204", "205", "206", "207", "208", "211", "212", "213", "214", "222", "223", "224", "225", "226", "227", "228", "231", "233", "236", "239", "242", "243", "257", "259", "264", "268", "269", "274", "287", "289", "301", "304", "315", "345", "347", "360"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165", "187", "2492", "568", "1105"])) { ?>
                    <?php }else{ ?>
					<?php $msgConfirm_verifier = sprintf(trans('if_payer_request') , $demande->id); ?>
                     <?php $msgConfirm_reject = sprintf(trans('if_reject_request') , $demande->id); ?>
                    <form  onSubmit="return labo_action(<?php echo $demande->id; ?>,'<?php echo $msgConfirm_verifier; ?>','<?php echo $msgConfirm_reject; ?>');" action="" method="post" id="frmDemande" enctype="multipart/form-data" >
                     <input type="hidden" name="noCentre" value ="<?php echo $demande->noCentre; ?>">
                     <input type="hidden" name="noPatient" value ="<?php echo $demande->noPatient; ?>">
                     <input type="hidden" name="codeEtude" value ="<?php echo $demande->codeEtude; ?>">
                     <input type="hidden" name="idEtude" value ="<?php echo $demande->idEtude; ?>">
                     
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
                         
                        <?php if(!empty($demande->statut)): ?>
                                <div class="form-group">
                                    <label><b><?php echo trans('status_demand') ; ?> : </b></label>
									<?php 
                                        switch ($demande->statut) {
                                            case 'NEW':
                                                echo trans('new_demande');
												if($demande->correction == "1"):
												echo " (".trans('CORRECTED') ." ".trans('by') ." ". trans('demandeur')  ." "."</strong> </span>".trans('le') ." <strong> ". $demande->dateTreatment ."</strong>".")";
												endif;
                                                break;
											case 'CORRECTED':
                                                echo trans('CORRECTED') ;
                                                break;
                                            case 'CHECKED':
                                                echo "<span> Vérifié par <strong> ". "Vérificateur" ." </strong> </span> le <strong> ". $demande->date_verif ."</strong>";
                                                break;
                                            case 'VALIDATED_PS':
                                               
                                                $dates       = new DateTime($demande->dateTreatment2);
                                                $resultNow   = $dates->format('d/m/Y');
                                                
                                                echo "Validé par <strong> Validateur </strong> le<strong> ". $resultNow ."</strong>";
                                                break;
                                            case 'PENDING_LABO': 
                                                echo trans('pend_valid_labo') ;
                                                break;
                                            case 'VALIDATED_LABO' : 
                                                echo trans('validated_by_labo')  ;
                                                break;
                                            case 'PAID' : 
                                                echo trans('paied_by_labo')  ;
                                                break;
                                            case 'REJECTED' : 
                                                echo trans('rejected_demand')  ;
                                                break;
                                            /*  fiche 041 */
                                            case 'EN_ATTENT_VERIF':
                                                echo trans('EN_ATTENT_VERIF');
                                                break;
                                            case 'EN_ATTENT_VALID':
                                                echo trans('EN_ATTENT_VALID');
                                                break;
                                        }
                                    ?>
                                </div> 
                            <?php endif; ?>

                            <?php if(!empty($demande->statut)): ?>
                                <div class="form-group">
                                    <label><b><?php echo trans('receipt_date_demand') ; ?>  : </b></label><?php 
										
                                    echo $demande->dateReception;
										 ?>
                                </div> 
                            <?php endif; ?>
                        </br>
                                            <legend>
                                                <h4><a href="#" data-toggle="tab"><?php echo trans('demandeur'); ?></a></h4>
                                            </legend>
						<div class="col-xs-6">
                                                <U><b><?php echo trans('demandeur'); ?></b></U></br>
						
						<div class="form-group">
                                                    <label><b><?php echo trans('name'); ?></b></label>
                                                    <input disabled type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
                                                        name="nomDemandeur" value="<?php echo $demande->nomDemandeur; ?>" class="form-control" <?php echo $disabled; ?> />
                        </div>
                        
			<div class="form-group">
                                                    <label><b><?php echo trans('firstname'); ?></b></label>
                                                    <input disabled type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
                                                        name="prenomDEmandeur" value="<?php echo $demande->prenomDemandeur; ?>" class="form-control" <?php echo $disabled; ?> />
                                                </div>
                                            </div>
						<div class="col-xs-6">
						<U><b><?php echo "Patient"; ?></b></U></br>
						<div class="form-group">
                                                    <label><b><?php echo trans('name'); ?></b></label>
                                                    <input disabled type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
                                                        name="nom_patient" value="<?php echo $demande->nom; ?>" class="form-control" <?php echo $disabled; ?> />
                                                    <input type="hidden" id="nom" name="nom" value="<?php echo $demande->nom; ?>">
                        </div>
                        
			<div class="form-group">
                                                    <label><b><?php echo trans('firstname'); ?></b></label>
                                                    <input disabled type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
                                                        name="prenom_patient" value="<?php echo $demande->prenom; ?>" class="form-control" <?php echo $disabled; ?> />
                                                    <input type="hidden" id="prenom" name="prenom" value="<?php echo $demande->prenom; ?>">
                                                </div>
                                            </div></br>
				<div class="form-group">
				</br>
				</div>	
				
                                            <legend>
                                                <h4><a href="#" data-toggle="tab"><?php echo trans('beneficiaire') . "/" . trans('paiement'); ?></a></h4>
                                            </legend>
			<div class="form-group" style="width:49%">
                                                <label><b><?php echo trans('type_paiement'); ?></b></label>
                            <select class="form-control" name="typePaiement" required <?php echo $disabled; ?>>
                                                    <option value="PATIENT" <?php if ($demande->typePaiement == "PATIENT") {
                                                                                echo "selected";
                                                                            } ?>>Patient</option>
                                                    <option value="TIER" <?php if ($demande->typePaiement == "TIER") {
                                                                                echo "selected";
                                                                            } ?>><?php echo trans('tiers'); ?></option>
                            </select>
                        </div>
						
                                            <?php $this->load->view('components/demand/form-step-2/beneficiary-category-select', [
                                                'id' => 'tier_beneficiary_category',
                                                'name' => "beneficiary_category",
                                                'selected' => $demande->beneficiary_category,
                                                "style" => "style='width:49%'",
                                                "disabled" => "disabled"
                                            ]); ?>
                                            <?php if ($demande->beneficiary_category === "personne") : ?>
                                                <?php $this->load->view('components/demand/form-step-2/person-name', [
                                                    'classPrefix' => 'tier_beneficiary_category',
                                                    'style' => "style='width:49%'",
                                                    'firstname' => $payment_firstname,
                                                    'lastname' => $payment_lastname,
                                                    "lastnameName" => "tierName",
                                                    "firstnameName" => "tierFirstName",
                                                    "disabled" => "disabled",
                                                    "beneficiary" => "p"
                                                ]);
                                                ?>
                                            <?php else : ?>
                                                <?php 
                                                $this->load->view('components/demand/form-step-2/company-name', [
                                                    'classPrefix' => 'tier_beneficiary_category',
                                                    'name' => "tierCompanyName",
                                                    "value" => $demande->payment_lastname === null ? $demande->nomPaiement : $demande->payment_lastname,
                                                    "style" => "style='width:49%'",
                                                    "disabled" => "disabled"
                                                ]); ?>
                                            <?php endif; ?>

			<div class="form-group" style="width:49%">
                                                <label><b><?php echo trans('payment_email'); ?></b></label>
                                                <input type="email" name="emailPaiement" id="email-patient" value="<?= $demande->emailPaiement; ?>" class="form-control" onchange="javascript:validate_email('email-patient', 'error-email-patient')" <?php echo $disabled; ?> />
                                                <div id="error-email-patient" class="email-error"></div>
                        </div>
									
			<div class="form-group" style="width:49%">
                                                <label><b><?php echo trans('payment_phone'); ?></b></label>
                                                <input type="text" class="form-control" <?php echo $disabled; ?> id="telephone-patient" maxlength="10" name="telephonePaiement" placeholder="" value="<?php echo $demande->telephonePaiement; ?>"
									onkeypress="return (event.charCode > 47 && event.charCode < 58)" onchange="javascript:validate_telephone('telephone-patient', 'error-telephone-patient')">
                                    <div id="error-telephone-patient" class="telephone-error"></div>
                        </div>
						
			<div class="form-group" style="width:49%">
                                                <label><b><?php echo trans('payment_address'); ?></b></label>
                            <input type="text" onclick="javascript:get_lat_and_long('adressePaiement', '');"
                                                    name="adressePaiement" id="adressePaiement" value="<?php echo $demande->adressePaiement; ?>"
                                                    class="form-control" <?php echo $disabled; ?> />
                        </div></br>		
			<fieldset>
                                                <legend>
                                                    <h4><a href="#" data-toggle="tab"><?php echo trans('Amount_fees_reimburse'); ?></a></h4>
                                                </legend>
			 
                            <div class="form-group">
                               
                                <div id="depensesRow">
                                            <?php
                                                        for ($cnt = 1; $cnt < 2; $cnt++) : ?>
                                                            <div class="row rowDep">
                                                    <div class="col-xs-3">
                                                                    <label><?php echo trans('nature_of_expense'); ?> <span style="color:red;">*</span></label>
                                                        <select class="form-control" id="nature-<?php echo $cnt; ?>" name="nature" onchange="javascript:showVehicleDistance('<?php echo $cnt; ?>');" required <?php echo $disabled; ?>>
                                                                <option value=""  ><?php  echo trans('please_make_choice') ;?></option>
                                                                <?php foreach($nature  as $key => $value) : ?>
                                                                    <option <?php if($value["id"] == $demande->idNature) : ?>selected="selected"<?php endif; ?> value="<?php echo $value["id"]; ?>"><?php echo trans($value["code"]) ; ?></option>
                                                                <?php endforeach; ?>
                                                        </select>

														<br>
                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-vehicule-<?php echo $cnt; ?>">
                                                                        <label for="list-chevaux-<?php echo $cnt; ?>"><?php echo trans('choose_the_number_of_horses'); ?></label>

                                                            <select class="form-control" name="nb_cv" id="list-chevaux-<?php echo $cnt; ?>" onchange="javascript:change_voiture_cv('distance-without-km-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>')" <?php echo $disabled; ?>>
                                                                  
                                   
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
                                                                    
                                                            </select>
                                                        </div>
                                                        <div class="input-group" style="width:100%"> 
                                                         <?php  $accompagnateur = "";
                                                         if ($demande->accompagnateur == 1 ){
                                                             $accompagnateur="checked";
                                                         }?>
                                                            <input type="checkbox" class="checkboxes" <?php echo $accompagnateur;?>  name="accompagnateur" <?php echo $disabled; ?>/><b><?php  echo "  ". trans('accompagnateur') ;?></b> 
        												</div>

                                                       <!--    <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>">
                                                            <label for="carte-grise" id="label-carte-grise"><?php  echo trans('gray_card');?> <span style="color:red;">*</span></label>
                                                            <input class="carte-grise" id="carte-grise-<?php echo $cnt; ?>" type="file" name="carte_grise"  onclick="javascript:reinitialise_file2(<?php echo $cnt; ?>)" >  
        													<label id="label-upload-carte_grise-<?php echo $cnt; ?>"><span style="color:red;"></span> </label>
        													<i class="fa  text-danger cursor-pointer"  aria-hidden="true" style="float: right;margin-top: -18px;"></i>
                                      						<span class="help-block" style="color:red">*<?php echo utf8_encode(trans('justificatif_carte_grise')); ?>
                                                                    </span>
                                                        </div>-->
                                                    </div>
                                                    <!-- fiche 144 -->
                                                    <!-- <div class="col-xs-3"> -->
                                                    <div class="col-xs-3">
                                                        <label><?php echo trans('date_visit') ;?> <span style="color:red;">*</span></label>
                                                        <div class="input-group date" style="width:70%">
                                                                <div class="input-group-addon">
                                                                        <i class="fa fa-calendar"></i>
                                                                </div>

                                                                <input type="text" value="<?php echo $demande->date; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" id="" name="date" autocomplete="on" <?php echo $disabled; ?>>
                                                        </div>
                                                        <br>
                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-depart-<?php echo $cnt; ?>">
                                                                <label for="lieu-depart-<?php echo $cnt; ?>"><?php  echo trans('lieu_depart') ;?> <span style="color:red;">*</span></label>
                                                                <input type="text" class="form-control input-depart" id="lieu-depart-<?php echo $cnt; ?>" name="lieu_depart" value = "<?php echo $demande->lieu_depart;?>"
                                                                   onclick="javascript:get_lat_lng('lieu-depart-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>');"
                                                                   onchange="javascript:recalculer('<?php echo $cnt; ?>');" <?php echo $disabled; ?>>
                                                                <input id="departLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                <input id="departLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                        </div>
                                                    </div>

                                                    <!-- fiche 144 -->
                                                    <div class="col-xs-2">
                                                        <label><?php echo trans('type_visite') ;?> </label>
                                                        <div class="input-group" style="width:50%">
                                                            <input type="text" class="form-control" id="" name="numero_cheque" value="<?php echo $demande->nomVisite; ?>" <?php echo $disabled; ?>>
                                                        </div>
                                                    </div>


                                                    <div class="col-xs-3">
                                                    
                                                    	<label><?php echo trans('num_fact') ;?> </label>
                                                        <div class="input-group" style="width:80%">
                                                               
                                                                <input type="text" class="form-control" id="" name="numero_cheque" value="<?php echo $demande->numero_cheque; ?>" <?php echo $disabled; ?>>
                                                        </div>
                                                        
                                                        <br>
                                                        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-arrivee-<?php echo $cnt; ?>">
                                                                    <label for="lieu-arrivee-<?php echo $cnt; ?>"><?php  echo trans('lieu_arrivee') ;?> <span style="color:red;">*</span></label>
                                                                    <input type="text" class="form-control input-arrivee" id="lieu-arrivee-<?php echo $cnt; ?>" name="lieu_arrivee" value = "<?php echo $demande->lieu_arrivee;?>"
                                                                            onclick="javascript:get_lat_lng('lieu-arrivee-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>');"
                                                                           
                                                                   onchange="javascript:recalculer('<?php echo $cnt; ?>');" <?php echo $disabled; ?>>
                                                                    <input id="arriveeLatitude-<?php echo $cnt; ?>" type="hidden" />
                                                                    <input id="arriveeLongitude-<?php echo $cnt; ?>" type="hidden" />
                                                            </div>
                                                            </div>
                                                    <div class="col-xs-3">
                                                            <label><?php echo trans('total_cost_including_tax') ;?> <span style="color:red;" id='custom_span_ttc<?php echo $cnt; ?>'>*</span></label>
                                                            <div class="input-group" style="width:75%">
                                                                    <span class="input-group-addon" ><?php echo  $InfoDevise->symbole;?></span>
                                                                    <input type="number" step=".01" value="<?php echo $demande->cout; ?>" default="0" class="form-control demande-cout" name="cout" autocomplete="off" id="id-cout-<?php echo $cnt; ?>" required onchange="javascript:recalculer(<?php echo $cnt;?>);" <?php echo $disabled; ?>>
                                                            		<input type="hidden" id="id-coutAncien-<?php echo $cnt; ?>">
                                                            		
                                                            </div>
                                                            <br>
                                                             <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-<?php echo $cnt; ?>" style="width:75%">
                                                                <label for="distance-<?php echo $cnt; ?>"><?php  echo trans('distance_trajet') ;?></label>
                                                                <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="distance_trajet" placeholder="km"  value = "<?php echo $demande->distance_trajet;?>" />
                                                                <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="<?php echo str_replace("km", "", $demande->distance_trajet);?>" />
                                                                <input type="text" class="form-control" id="distance-shown-<?php echo $cnt; ?>" name="distance_trajet" value = "<?php echo $demande->distance_trajet;?>"  onchange="javascript:recalculer(<?php echo $cnt;?>);" <?php echo $disabled; ?>/>
                                                        	</div>
                                                        	
                                                    </div>
														
                                                </div>
												
						<input style="visibility:hidden;" id="calculate-<?php echo $cnt; ?>" type="button" value="Calculer" onclick="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>');" />
                                    <?php 
                                    endfor; ?>
                                </div>
                                                 
                 
                                 
                               
                        </fieldset>
                        <!-- fiche 170 --> 
                        <fieldset id="riboligatoire">
                            <legend><h4><a href="#" data-toggle="tab"><?php echo trans("num_rib") .'('.trans('rib_status') .')';?></a></h4></legend>	
                        	<div class="form-group" style="width:50%">
                            	<?php $statutRib = trans($this->rib_status["first_demand"]) ;
                                     if (!empty($demande->statusRIB)){
                                        $statutRib =trans($this->rib_status[$demande->statusRIB]) ;
                                    } ?>
                                    <?php 
                                        $symbole_rib="FR";
                                        if ($this->session->userdata('site_lang') == "espagnol"){
                                            $symbole_rib="ES";
                                    }?>
                                <label><b><?php echo trans('num_rib') .' ('. $statutRib.')'?></b></label>
                            
                                    <div class="input-group col-xs-12" style="width:95%">                   
                                        <span class="input-group-addon" id=""><?php echo $demande->symbole_RIB;?></span>
                                            	<input  type="text" class="form-control input-paiement-patient" id="input-rib-paiement-patient" name="ribPaiement" maxlength="25" placeholder="" 
                                                    value="<?php echo $demande->ribPaiement; ?>" 
                                                    onkeypress="return (event.charCode > 64 && event.charCode < 91)
                                                    || (event.charCode > 96 && event.charCode < 123)
                                                    || (event.charCode > 47 && event.charCode < 58)"  onchange="javascript:validate_rib('input-rib-paiement-patient','error-rib-patient','rib-hidden-value-patient')" <?php echo $disabled; ?>>
                                       			    
                                    </div>
                                    <div id="error-rib-patient" class="rib-error"></div>   	    
                                        	
                            </div>
									
						</fieldset>	
						</br>
                        <fieldset>
                            <div class="form-group">
                                <div class="row">
                                    <!-- fiche 170 --> 
                                <div class="col-xs-3" style="width:51%" id="riboligatoire1">
                                        
                                                            <legend>
                                                                <h4><a href="#" data-toggle="tab"><?php echo trans('uploaded_rib'); ?></a></h4>
                                                            </legend>
                                        <div style="width:100%">
											<?php 
												$filename = site_url($this->config->item('folder_name_rib') . $demande->ribUpload);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if(strtolower($file_extension) === "pdf")
												{
													?>
														<iframe src="<?php echo site_url('ViewFile/showfilePdf?file='. $demande->ribUpload.'&file2=folder_name_rib'); ?>" 
                                                        width="150" 
                                                        height="150" 
                                                        title="" 
                                                        border-width:2px                                                        
                                                        draggable="false"
                                                        style="pointer-events: none;">
                                                    </iframe><br/>												        
                                                        <a id="dynamicLinkribpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
													<?php
												}
												else
												{
													?>
														<img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage?file='. $demande->ribUpload.'&file2=folder_name_rib'); ?>" style="width: 150px; height: 150px;" oncontextmenu="return false;"/><br/>
													     <?php if (($demande->ribUpload != "") && (strlen($file_extension) <=4)) { ?>
													    <a id="dynamicLinkrib" href="" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                        <?php }?>
                                                    <?php
												} 
											?>
												
				                        </div> 
										
                                    </div>
                                    <div class="col-xs-3" style="width:49%">
                                       
                                                            <legend>
                                                                <h4><a href="#" data-toggle="tab"><?php echo trans('proof_sent'); ?></a></h4>
                                                            </legend>
                                        <div style="width:100%">
											<?php 
												$filename = site_url($this->config->item('folder_name_justificatif') . $demande->justificatif);
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												if(strtolower($file_extension) === "pdf")
												{
													?>
														<iframe 
                                                        src="<?php echo site_url('ViewFile/showfilePdf?file='. $demande->justificatif.'&file2=folder_name_justificatif'); ?>" 
                                                        width="150" 
                                                        height="150" 
                                                        title="" 
                                                        border-width:2px
                                                        draggable="false"
                                                        style="pointer-events: none;">
                                                    </iframe> <br/>
                                                        <a id="dynamicLinkpjpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
														
													<?php
												}
												else
												{
													?>
														<img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage?file='. $demande->justificatif.'&file2=folder_name_justificatif'); ?>" style="width: 150px; height: 150px;" oncontextmenu="return false;" /><br/>
													    <?php if (($demande->justificatif != "") && (strlen($file_extension) <=4)) { ?>
                                                            <?php if(in_array($user_role, ["administrator", "checker", "validator"])) { ?>
                                                                <a id="dynamicLinkpj" href="" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                            <?php }else{ ?>
                                                                <a id="dynamicLinkpj" href="" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                               <?php }?>
                                                        <?php }?>
                                                    <?php
												} 
											?>
											
				                        </div> 
                                    </div>
									
                                </div>
                            </div>
                            
							<?php if(!empty(json_decode($demandeinfo['description']))): ?>
							<div class="box-body no-padding">
                        </br>
							
                                                        <legend>
                                                            <h4><a href="#" data-toggle="tab"><?php echo trans('story_change'); ?></a></h4>
                                                        </legend>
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
                                                     /* fiche 041 */
                                                     elseif ($audit->action == 'EN_ATTENT_VERIF') echo trans('EN_ATTENT_VERIF');
                                                     elseif ($audit->action == 'EN_ATTENT_VALID') echo trans('EN_ATTENT_VALID');
                                                     elseif ($audit->action == 'EN_ATTENT_VERIFVERIF') echo trans('EN_ATTENT_VERIFVERIF');
                                                     elseif ($audit->action == 'EN_ATTENT_VALIDVALID') echo trans('EN_ATTENT_VALIDVALID');
													?>
													</td>
													<td>
                                                        <div><?php 
                                                                $detailModif=array();
                                                                if ($audit->detail_modif) {
                                                                    $detailModif= json_decode($audit->detail_modif);
                                                                } ?>
                                                            <?php foreach($detailModif as $detail){ ?>
                                                                <span>-<?php echo trans($detail->label1) ?>: <b><?php echo trans($detail->oldVal) ?></b> <?php echo trans($detail->label2) ?> <b><?php echo trans($detail->newVal) ?></b></span><br>
                                                            <?php } ?>
                                                        </div>
                                                    </td>
													<td><?php echo $audit->verificatorComment." ".$audit->validatorLaboComment." ".$audit->validatorComment." ".$audit->payerComment." ".$audit->adminComment; ?></td>
													<td><?php 
                                                        $dates       = new DateTime($audit->date_modif);
                                                        $resultNow   = $dates->format('d-m-Y H:i:s');
                                                        echo $resultNow; 
														?>
													</td>
													<td>
													<?php echo $audit->nomUser,""." ".$audit->prenomUser;  ?></td>
                                                  
                                                    
                                                    
                                                </tr>
                                            <?php endforeach; ?>
											</table>
                                
							</div>
							<?php endif;?></br>
							
							</br>
							</br>
							
                            <div class="form-group">
                                                    <legend>
                                                        <h4><a href="#" data-toggle="tab"><?php echo trans('commentary'); ?></a></h4>
                                                    </legend>
                   
                             <table style="border-collapse : separate; border-spacing : 18px;" >
                         <tr>
							<td><b><?php echo trans('verificator') ?></b></td>
                                                            <td><input type="text" style="width:100%" disabled value="Pharmaspecific"> </td>
                          </tr> 
                           <tr>
							<td><b><?php echo trans('Date_of_verification') ?></b></td>
                                                            <td><input type="text" style="width:100%" disabled value="<?php if ($demande->date_verif == '00/00/0000') {
							    echo "";
                                    } else {
                                        echo $demande->date_verif; 
                                    }
                                    
                                ?>"> 
                            
                            </td>
                          </tr>
                           <tr>
							<td style="vertical-align: top;"><b><?php echo trans('commentary_verificator') ?></b></td>
							<td><textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->verificatorComment ; ?></textarea></td>
                          </tr>
                           <tr>
							<td><b><?php echo trans('Date_of_validation') ?></b></td>
							<td><input type="text" style="width:100%" disabled value ="<?php if($demande->date_valid == '00/00/0000') {
                                      echo "";
                                    } else {
                                        echo $demande->date_valid ; 
                                    }?>">
							</td>
                          </tr>
                           <tr>
							<td style="vertical-align: top;"><b><?php echo trans('Validator_comment') ; ?></b></td>
							<td><textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->validatorComment ; ?></textarea></td>
                          </tr> 
                           <tr>
							<td><b><?php echo trans('Laboratory_validation_date') ; ?></b></td>
							<td><input type="text" style="width:100%" disabled value ="<?php if($demande->date_valid_labo== '00/00/0000') {
                                        echo "";
                                    } else {
                                        echo $demande->date_valid_labo; 
                                    }  
                                ?>"> </td>
                          </tr>
                          <tr>
							<td style="vertical-align: top;"><b><?php echo trans('Laboratory_comment') ; ?></b></td>
							<td><textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->validatorLaboComment ; ?></textarea></td>
                          </tr>
                         <!--    <tr>
							<td><b><?php echo trans('payement_date') ; ?></b></td>
							<td><input type="text" style="width:100%" disabled value ="<?php 
                            if($demande->date_paiement == '00/00/0000') {
                                 echo "";
                             } else {
                                 echo $demande->date_paiement;
                             }
                              ?>"></td>
                          </tr>
                          <tr>	
                          	<td style="vertical-align: top;"><b><?php echo trans('commentary')." ". trans('payer'); ?></b></td>
                        	<td><textarea rows="2" cols="70" style="width:100%" disabled ><?php echo $demande->payerComment ; ?></textarea></td>
                   		</tr>
                   		<tr>	
                          	<td><b><?php echo trans('refund_date') ; ?></b></td>
                        	<td><input type="text" style="width:100%" disabled value ="<?php 
                            if($demande->date_refus == '00/00/0000') {
                                 echo "N/A";
                             } else {
                                 echo $demande->date_refus;
                             }?>"></td>
                   		</tr>
                   		-->
                           <tr><!--ajout date reelle de paiement by Bruce 17112021 -->
                               <td><b><?php echo trans('date_reelle_paiement') ;?></b></td>
                               <td style="border-spacing:0px !important;"><div class="input-group date" style="width:50%">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                        <!-- fiche 129 --> 
                                        <!-- <input type="text" value="< ?php echo $demande->date_reelle_paiement; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" id="" name="dateReellePaiement" autocomplete="on" required < ?php echo $disabledPseudo ; ?>> -->
                                        <input type="text" value="<?php echo $demande->date_reelle_paiement; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" id="dateReellePaiement" name="dateReellePaiement" autocomplete="on" required >
                                    </div>
                                </td>
                            </tr>
                       </table>
                       </div>
							<!-- fiche 129 -->
                           <!-- < ?php if(in_array($user_role, ["administrator", "checker", "validator"])){ ?> -->
                           <div class="col-xs-3" style="width:49%">
                              <div class="form-group">
                                                        <legend>
                                                            <h4><a href="#" data-toggle="tab"><?php echo trans('status_payment'); ?></a></h4>
                                                        </legend>

                                    <div class="input-group">
                                        <!-- fiche 129 -->
                                        <!-- <input type="radio" name="payment_status" class="statut" id="payment_status" value="paid" required < ?php echo $disabledPseudo ; ?>/><label class="radio-label">< ?php echo trans('paied') ; ?></label>
                                        <input type="radio" name="payment_status" class="statut" id="payment_status" value="refused" required < ?php echo $disabledPseudo ; ?>/><label class="radio-label">< ?php echo trans('refused') ; ?></label> -->
                                        <input type="radio" name="payment_status" class="statut" id="payment_status" value="paid" required onchange="changepaymentstatus(this.value)"/><label class="radio-label"><?php echo trans('paied') ; ?></label>
                                        <input type="radio" name="payment_status" class="statut" id="payment_status" value="refused" required onchange="changepaymentstatus(this.value)" /><label class="radio-label"><?php echo trans('refused') ; ?></label>
                                    </div>
                                </div>

                                <div class="form-group">
									
									 
									<div class="input-group">
                                        <label><?php echo trans('comment_payment') ; ?> (<?php echo trans('required') ; ?>)<span id="comment-labo-requirement"></span></label>
                                    </div>
									<div class="input-group">
                                        <!-- fiche 129 -->
										<!-- <textarea name="payerComment" class="comment" required < ?php echo $disabledPseudo ; ?>></textarea> -->
										<textarea name="payerComment" class="comment" required ></textarea>
									</div>
									
								</div>
								</div>
                             
                             <div class="col-xs-3" style="width:49%">
                              <div class="form-group">
                            	
                                                        <legend>
                                                            <h4><a href="#" data-toggle="tab"><?php echo trans('commentary_for_labo'); ?> </a></h4>
                                                        </legend>
                            	<div class="input-group">
                        			<br>
                        		</div>
                        	</div>
                        	
                        	
                        	<div class="form-group">
                        	<div class="input-group">
                                        <label><?php echo trans('commentary') ; ?><span id="comment-labo-requirement"></span></label>
                                    </div>
                        		                        		
                        		<div class="input-group">
                                    <!-- fiche 129 -->
                        			<!-- <textarea name="forLaboComment" class="comment" < ?php echo $disabledPseudo ; ?>>< ?php echo $demande->forLaboComment;?></textarea> -->
                        			<textarea name="forLaboComment" class="comment" >
                                        <?php echo $demande->forLaboComment;?>
                                    </textarea>
                        		</div>
                        	</div>         
                              
                        	</div> 
                        </fieldset>
                    
					
				<br>    
                        <!-- fiche 129 -->
                        <!-- < ?php if(in_array($user_role, ["administrator", "validator","checker",])): ?> -->
                        <?php if(in_array($user_role, ["administrator", "validator","checker","administratorpseudo","checkerpseudo", "validatorpseudo"])): ?>
                            <div class="form-group">
							<!--?php $msgConfirm_send = sprintf(trans('if_send_request'), $demande->id); ?>-->
                                <a href="<?php echo site_url('validated_labo/validated_labo') ?>" class="btn btn-primary"><?php echo trans('cancel') ; ?></a>
                                <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('send') ; ?>"/>
                            </div>
							<a class="btn btn-primary" href="javascript:history.go(-1)"><?php echo trans('back') ; ?></a>
							
                             <?php endif; ?>
                        
							
                         <?php if(in_array($user_role, ["labo"])) : ?>
                            <div class="form-group">
                                <a href="<?php echo site_url('validated_labo/validated_labo') ?>" class="btn btn-primary"><?php echo trans('back') ; ?></a>
                            </div>
                         <?php endif; ?>
                   
                        
                        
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
</div>



<?php $this->load->view('footer'); ?>
     





							
                           

                     	 