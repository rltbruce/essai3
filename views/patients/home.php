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
    
    <script>
  //POUR TEST 
    
    	//Redirect to https
		if (location.protocol != 'https:')
		{
 			location.href = 'https:' + window.location.href.substring(window.location.protocol.length);	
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
    <!-- PS -->
    <link rel="stylesheet" href="<?php echo site_url('assets/css/style.css'); ?>">
	
	<link rel="shortcut icon" href="https://pharmaspecific.com/wp-content/uploads/2015/10/PS_logo_chromo_4coul_300.png"/>
	
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <style>
        .custom_class_ahref{
            color:#ffffff!important;
            font-size: 21px;
            font-weight: bold;
        }
        
        .custom_class_ahref:hover {
            color:#000000!important;
            font-size: 21px;
            font-weight: bold;
        }
        /* fiche 135 */
        .modal {
        display: none;
        position: fixed;
        top: 2%; /* Positionner à 10% du haut de la page */
        left: 50%; /* Centrer horizontalement */
        transform: translateX(-50%); /* Ajuster pour être parfaitement centré horizontalement */
        width: 50%; /* Largeur de la modale (30% de la largeur de la fenêtre) */
        height: 30%; /* Hauteur de la modale (20% de la hauteur de la fenêtre) */
        background: rgba(0, 0, 0, 0); /* Légèrement opaque pour le fond */
        justify-content: center;
        align-items: center;
        padding: 10px; /* Optionnel, pour espacer le contenu à l'intérieur de la modale */
    }
        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); /* Fond semi-transparent */
    /*z-index: 999; *//* Placer cette couche au-dessus des autres éléments */
    display: none; /* Masquer la couche par défaut */
}
    </style>
</head>

<body class="hold-transition login-page home-body">
    <header class="main-header" style="background-color:#6E0095!important;">
            <nav class="navbar navbar-static-top">
                <div class="container">
                    <div class="navbar-header">
                        <a href="<?php echo site_url("/"); ?>" class="navbar-brand"><img src="<?php echo base_url('assets/images/PS_logo_4coul-WH.png'); ?>" ></a>
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
            <i class="fa fa-bars"></i>
          </button>
                    </div>
                    <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
                    </div>
                    <div class="navbar-custom-menu" style="margin-right: 10%!important;">
                        <ul class="nav navbar-nav">
                        </ul>
                    </div>
                    <!-- /.navbar-custom-menu -->
                </div>
                <!-- /.container-fluid -->
            </nav>
        </header>
    <div class="container">
        <div class="login-box">
            
            <!-- /.login-logo -->
            <div class="login-box-body">
                <div class="login-logo">
                <img src="<?php echo site_url('assets/images/ps-logo-hdok.png'); ?>">
            </div>
                <p class="login-box-msg"><?php echo trans('subscription_form_title') ; ?> - <?php echo trans('subsctiprion_form_step1') ; ?></p>
                <?php
                if(!empty($success_msg)){
                    echo '<p class="statusMsg">'.$success_msg.'</p>';
                }elseif(!empty($error_msg)){
                    //echo '<p class="statusMsg">'.$error_msg.'</p>';
                }
                ?>
				<span class="help-block">
                        <?php echo trans('saisie_chiffre_uniquement'); ?>
                </span>
                <!-- <form onSubmit="javascript:return confirmation();" action="" method="post" novalidate> -->
                    <form id="myForm" onsubmit="return confirmation(event);" action="" method="post" novalidate>
                    <div class="form-group">
						<?php
                            //Definir la valeur de la variable code étude pour la valeur par défaut du champ code étude
                            if(!isset($code_etude))
                            {
                                $code_etude = "";
                            }
                        ?>
                        
                        <?php
                            if(!empty($error_msg))
                            {
                                ?>
                                    <span class="help-block" style="color:red;">
                                        <?php echo $error_msg; ?>
                                    </span>
                                <?php
                            }
                        ?>
						
						<input type="text" class="form-control" required id="codeEtude" name="codeEtude" placeholder="<?php echo trans('registration_study_codes') ; ?>"  value="" onchange="javascript:validate_standart('error-etude-patient','codeEtude');"
						onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) ||(event.charCode > 96 && event.charCode < 123)|| (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)">
						
                        <?php echo form_error('codeEtude','<span class="help-block" style="color:red;">','</span>'); ?>
                        <div id="error-etude-patient" class="etude-error" style="color:red;"></div>
                    </div>
                    <?php  if($this->session->userdata('typeUser') == 'C') {
                        $display = "none";
                    ?>
                    <div class="form-group">
                    <select class="form-control" id="ListnoPatient" required name="ListnoPatient"  onchange="change();validate_standart('error-ListnoPatient','ListnoPatient');">
							<option disabled  value="" selected><?php echo trans('num_patient') ; ?></option>
							 <option value="0"><?php echo trans("autre_patient") ;?></option>
							

							<?php
								foreach($patients as $key => $value)
								{
									?>
										<option value="<?php echo $value["id_patient"]; ?>"><?php echo $value["noPatient"].'  -  '.$value["prenom"].' '.$value["nom"]; ?></option>
									<?php
								}
							?>
						</select>
                    </div>
                    <div id="error-ListnoPatient" class="ListnoPatient-error" style="color:red;"></div>
                    <?php }else{
                        $display = "block";
                    }?>
                    <div  class="form-group" style ="display :<?php echo $display;?>" id ="noPatient" visclass="form-group">
                        <input type="text" class="form-control" required id ="Patient" name="noPatient" placeholder="<?php echo trans('num_patient') ; ?>"  value="<?php echo set_value('noPatient'); ?>" onchange="javascript:validate_standart('error-noPatient','Patient');"
						onkeypress="return (event.charCode > 47 && event.charCode < 58) || (event.charCode > 64 && event.charCode < 91) ||(event.charCode > 96 && event.charCode < 123)|| (event.charCode == 8)|| (event.charCode == 45)|| (event.charCode == 46)">
						
                        <?php echo form_error('noPatient','<span class="help-block" style="color:red;">','</span>'); ?> 
                        <div id="error-noPatient" class="noPatient-error" style="color:red;"></div>
                    </div>
                    
                    <div class="form-group">
                        <input type="text" class="form-control" id="noCentre" name="noCentre" placeholder="<?php echo trans('num_center') ; ?>" required value="<?php echo set_value('noCentre'); ?>" onchange="javascript:validate_standart('error-noCentre','noCentre');"
						onkeypress="return (event.charCode > 47 && event.charCode < 58) || (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)">
                        <?php echo form_error('noCentre','<span class="help-block" style="color:red;">','</span>'); ?>
                        <div id="error-noCentre" class="noCentre-error" style="color:red;"></div>
                    </div>
                    
                    <div class="form-group">
                        <input type="submit" name="loginSubmit" class="btn btn-primary" value="<?php echo trans('subsctiprion_btn_enter') ; ?>" />
                    </div>
                </form>

                    <!-- fiche 135 -->
                <!-- Fenêtre modale -->
                <div id="myModal" class="modal">
                    <div class="modal-content">
                        <p id="modalMessage"></p>  <!-- Le message de la modale -->
                        <button class="btn btn-primary" onclick="handleResponse(true)"><?php echo trans('accepted') ; ?></button>  <!-- Bouton Accepter -->
                        <button class="btn btn-primary" onclick="handleResponse(false)"><?php echo trans('reject') ; ?></button>  <!-- Bouton Refuser -->
                    </div>
                </div>

                <!-- Overlay (fond sombre derrière la modale) -->
                <div id="overlay" class="overlay"></div>



            </div>
            <!-- /.login-box-body -->
        </div>
    </div>
    <div class="footer">
    <footer>

   <p class="condition" style="position: relative!important;"><a class="lien" href="https://remboursement.pharmaspecific.com/privacy" target="_blank"><?php echo trans('privacy_policy') ; ?></a>&nbsp <span class="tir">&ndash;</span> &nbsp<a class="lien" href="https://remboursement.pharmaspecific.com/legal" target="_blank"> <?php echo trans('legal_notice') ; ?></a> </p>

   </footer>
   </div>
   
    <!-- jQuery 3 -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
    <!-- iCheck -->
    <script src="<?php echo site_url('assets/admin-lte/plugins/iCheck/icheck.min.js'); ?>"></script>
    <script>
        $(function() {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' // optional
            });
        });
        // control de patient obligatoire
        function change()
        {
        var doc = document.getElementById("ListnoPatient");
        var val = doc.options[doc.selectedIndex].value;
        var input = document.getElementById("noPatient");
        var inputext = document.getElementById("Patient");

		
         if(val=="0")//si autre patient
         {
           input.style.display="block";
           $("#Patient").attr('required','required');
         }
         else
         {
        	 
             
          input.style.display="none";
          $("#Patient").removeAttr("required");
         
         }
        }
        /* function confirmation(event) { */
        function confirmation(event) {
            var resu2 = validate_standart('error-noCentre','noCentre');
            var resu3 = true;
            var resu4 = validate_standart('error-etude-patient','codeEtude');
            var resu5 = true;
            var type_user = "<?php echo $this->session->userdata('typeUser') ?>";

            if (type_user == "C") {
                resu5 = validate_standart('error-ListnoPatient','ListnoPatient');
                if ($('#ListnoPatient').val() != '' && $('#ListnoPatient').val() != null) {
                    if ($('#ListnoPatient').val() == "0") {                    
                        resu3 = validate_standart('error-noPatient','Patient');
                    }
                }
            } else {
                resu3 = validate_standart('error-noPatient','Patient');
            }

            // Si les champs sont invalides, affichez une alerte
            if ((resu2 == false || resu3 == false || resu4 == false || resu5 == false)) {
                alert("<?php echo  trans('invalid_champ') ?>");
                return false; // Empêche la soumission du formulaire
            }
            /* fiche 135 */
            // Si tout est valide, empêche la soumission du formulaire et ouvre la modale
            event.preventDefault(); // Empêche la soumission immédiate du formulaire
            openModal(); // Ouvre la modale
            return false; // Empêche la soumission
            //return true;
        }



        function openModal() {
            var message = "<?php echo  trans('swal_msg_proof_title') ; ?>"+" "+"<?php echo  trans('swal_msg_proof_content') ; ?>";  // Message à afficher dans la modale
            document.getElementById('modalMessage').textContent = message;  // Affiche le message dans la modale
            document.getElementById('myModal').style.display = "flex";  // Affiche la modale
            document.getElementById('overlay').style.display = "block";  // Affiche l'overlay (fond sombre)
        }

        function handleResponse(response) {
            // Ferme la modale et l'overlay
            document.getElementById('myModal').style.display = "none";  
            document.getElementById('overlay').style.display = "none";  

            if (response) {
                // Log les données du formulaire pour vérifier si elles sont envoyées
                var formData = new FormData(document.getElementById('myForm'));

                // Afficher les données dans FormData
                formData.forEach(function(value, key) {
                    console.log(key + ": " + value);  // Affiche chaque champ et sa valeur dans la console
                });
                
            const hiddenInput = document.createElement("input");
                hiddenInput.type = "hidden";
                hiddenInput.name = "loginSubmit";
                hiddenInput.value = "1"; // ou la valeur que tu veux

                document.getElementById("myForm").appendChild(hiddenInput);

                document.getElementById("myForm").submit();
            } else {
                // Si l'utilisateur clique sur "Refuser", rien ne se passe
                var formData = new FormData(document.getElementById('myForm'));
                formData.forEach(function(value, key) {
                    console.log(key + ": " + value);  // Affiche chaque champ et sa valeur dans la console
                });
                return false;
            }
        }





    
    function validate_standart(error_label,champ)
    {
        var ok = false;       
        if ($('#'+champ).val()!='' && $('#'+champ).val()!=null){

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
    </script>
</body>

</html>
