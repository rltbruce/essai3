<?php $this->load->view('header'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <?php if ($this->session->flashdata("status_msg") != null){
             echo trans('dashboard'); ?> <?php echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; 
        }?>
        </h1>
    </section>
    <section class="content">
        <div class="nav-tabs-custom">
        <?php $user_role = $user["role"];  ?>
        <?php $this->load->view("dashboard/navigation"); ?>
        <div class="tab-content">
            <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator", "administratorpseudo","checkerpseudo", "validatorpseudo"])){ echo "active"; } ?>" id="tab_1">
                <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">
                   <?php if (in_array($users->idEtude, ["138", "155", "149","158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165","187", "2492", "568", "1105"])) { ?>
                                <?php }else{ ?> 
                <?php $this->load->view("dashboard/form-control"); ?>
                    <div style="margin-top:-10px; margin-bottom:10px;">
                        <h2><!--?php echo trans('modif_etude'); ?> <!--?php $clients->labo."(".$clients->code.")"; ?></h2>-->
                    </div>
                <?php
                    if($user_role != "checker")
                    {
                            //$this->load->view("dashboard/multiple-checkbox");
                    }
                ?>
                <form  onSubmit="javascript:return confirmation();" id="global-checkboxes-forms" method="post" action="">
				
				<input type="hidden" name="id" value="<?php echo $users->id; ?>"/>
                        <div class="form-group">
                            <label><b><?php echo trans('gender') ?></b></label>
                            
							<select class="form-control" name="gender" required <?php echo $disabled; ?> >
								<?php foreach($this->gender as $key => $value) : ?>
								<option value="<?php echo $key; ?>" <?php if($key == $users->gender){ echo "selected"; } ?>>
								<?php if ($key=='M') echo trans('registration_man');  
									elseif ($key=='F') echo trans('registration_wife');?></option>
								 
												
								<?php endforeach; ?>
							</select>
						</div>
                        <div class="form-group">
                            <label><b><?php echo trans('firstname') ?></b></label>
                            <input type="text"  name="username" value="<?php echo $users->prenom; ?>" class="form-control" required="required"/>
                        </div>
                        <div class="form-group">
                            <label><b><?php echo trans('name') ?></b></label>
                            <input type="text" name="name" value="<?php echo $users->nom; ?>" class="form-control" required="required"/>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('role') ?></b></label>
                            
                            <select onchange="controlRole(this);" class="form-control" id="role" name="role" required>
                                <?php 
                                    // Définir les labels de traduction
                                    $roleLabels = [
                                        'administrator' => trans('administrator'),
                                        'checker'       => trans('verificator'),
                                        'validator'     => trans('validator'),
                                        'patients'      => 'Patient',
                                        'labo'          => 'Labo',
                                        'administratorpseudo' => trans('administratorpseudo'),
                                        'checkerpseudo'       => trans('verificatorpseudo'),
                                        'validatorpseudo'     => trans('validatorpseudo')
                                    ];

                                    // Rôles pseudo
                                    $pseudoRoles = ['administratorpseudo', 'checkerpseudo', 'validatorpseudo'];

                                    $addedRoles = []; // pour suivre les rôles déjà ajoutés

                                    foreach($this->role as $keyr => $value) {
                                        // Condition pour les pseudo-admins
                                        if($user_role === 'administratorpseudo') {
                                            if(in_array($keyr, $pseudoRoles) || $keyr == $users->role) {
                                                echo '<option value="'.$keyr.'"'.($keyr == $users->role ? ' selected' : '').'>'.$roleLabels[$keyr].'</option>';
                                                $addedRoles[] = $keyr;
                                            }
                                        } else {
                                            echo '<option value="'.$keyr.'"'.($keyr == $users->role ? ' selected' : '').'>'.$roleLabels[$keyr].'</option>';
                                            $addedRoles[] = $keyr;
                                        }
                                    }

                                    // Ajouter les pseudo rôles supplémentaires uniquement s'ils n'ont pas déjà été ajoutés
                                    if($user_role === 'administratorpseudo') {
                                        foreach($pseudoRoles as $pseudo) {
                                            if(!in_array($pseudo, $addedRoles)) {
                                                echo '<option value="'.$pseudo.'">'.$roleLabels[$pseudo].'</option>';
                                            }
                                        }
                                    }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label><b><?php echo trans('type_user') ?></b></label> 
                            <select onchange="controlTypeUser(this);" class="form-control" id="type_user" name="type_user" required <?php echo $disabled; ?>>
                                <?php  
                                    // Définir les labels pour chaque type d'utilisateur
                                    $typeLabels = [
                                        'H' => 'Pharmaspecific',
                                        'L' => trans('registration_laboratory'),
                                        'C' => trans('Centre_investigation'),
                                        'P' => 'Patient',
                                        'T' => trans('Prestataire')
                                    ];

                                    foreach ($this->typeuser as $key => $value) {
                                        // Condition pour administratorpseudo
                                        if ($user_role !== "administratorpseudo" || $key == $users->type_user || ($user_role === "administratorpseudo" && $key === 'H' && $users->type_user != 'H')) {
                                            $selected = ($key == $users->type_user) ? ' selected' : '';
                                            echo '<option value="'.$key.'"'.$selected.'>'.$typeLabels[$key].'</option>';
                                        }
                                    }

                                    // Ajouter "H" si l'utilisateur est administratorpseudo et que type_user n'est pas "H"
                                    if ($user_role === "administratorpseudo" && $users->type_user != "H" && !in_array('H', array_keys($this->typeuser))) {
                                        echo '<option value="H">Pharmaspecific</option>';
                                    }
                                ?>
                            </select>
                        </div>
						<div class="form-group">
                            <label><b>Email</b></label>
                            <input type="text" name="email" value="<?php echo $users->email; ?>" class="form-control" required="required"/>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('label_password') ?></b></label>
                            <input type="text" name="password" value="" class="form-control" placeholder="<?php echo trans('if_modif_pwd');?>"/>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('status') ?></b></label>
                           
							<select class="form-control" name="status" required <?php echo $disabled; ?> >
								<?php foreach($this->status as $keys => $value) : ?>
								<option value="<?php echo $keys; ?>" <?php if($keys == $users->status){ echo "selected"; } ?>>
                                    <!-- fiche 134 -->
								<!-- < ?php if ($keys==1) echo trans('active');  elseif ($keys==0) echo trans('desactive'); ?></option> -->
								<?php if ($keys==1) echo trans('active');  elseif ($keys==0) echo trans('desactive'); elseif ($keys==2) echo trans('bloque');?></option>
								<?php endforeach; ?>
							</select>
                        </div>
                                              
                        <div class="form-group">
                            <a href="<?php echo site_url('dashboard/user_account') ?>" class="btn btn-primary"><?php echo trans('cancel'); ?></a>
                            <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('edit'); ?>" />
                        </div>
                </form>
                <?php } ?>
	</div>
<script type="text/javascript">
function setSelectedValue(selectObj, valueToSet) {
    for (var i = 0; i < selectObj.options.length; i++) {
        if (selectObj.options[i].text== valueToSet) {
            selectObj.options[i].selected = true;
            return;
        }
    }
}
function controlRole(selectedObj){
	var selectIndex=selectedObj.selectedIndex;
	var selectValue=selectedObj.options[selectIndex].value;
	if (selectValue == 'administrator' || selectValue == 'checker' ||selectValue == 'validator'){
		setSelectedValue(document.getElementById("type_user"),"Pharmaspecific");
	}
	if (selectValue == 'labo'){
		setSelectedValue(document.getElementById("role"),"<?php echo trans('registration_laboratory')?>");
	}
	if (selectValue == 'patients'){
		var selectIndexR= document.getElementById("type_user").selectedIndex;
		var selectValueR= document.getElementById("type_user").options[selectIndexR].value;
		if (selectValueR == "L" || selectValueR == "H"){
			alert("Veuillez modifier le type utilisateur correspondant : Patient ou Centre d'investigation ou Prestatire");
		}
	}
		
	
}
	function controlTypeUser(selectedObj){
		var selectIndex=selectedObj.selectedIndex;
		var selectValue=selectedObj.options[selectIndex].value;
		if (selectValue == 'C' || selectValue == 'P' ||selectValue == 'T'){
			setSelectedValue(document.getElementById("role"),"Patient");
		}
		if (selectValue == 'L'){
			setSelectedValue(document.getElementById("role"),"Labo");
		}
		if (selectValue == 'H'){
			//setSelectedValue(document.getElementById("role"),"Labo");
			var selectIndexR= document.getElementById("role").selectedIndex;
			var selectValueR= document.getElementById("role").options[selectIndexR].value;
			if (selectValueR == "Labo" || selectValueR == "Patient"){
				alert("<?php echo trans('if_modif_role')?>");
			}
			
		}
		
	}
		
  function confirmation() {
        //alert(document.getElementById("password").value);
     
	var selectValue=document.getElementById("type_user").options[document.getElementById("type_user").selectedIndex].value;  
	  if (selectValue == 'H'){
			//setSelectedValue(document.getElementById("role"),"Labo");
			var selectIndexR= document.getElementById("role").selectedIndex;
			var selectValueR= document.getElementById("role").options[selectIndexR].value;
			if (selectValueR == "Labo" || selectValueR == "Patient"){
				alert("<?php echo trans('if_modif_role');?>");
				return false;
			}
			
		}

	  var selectValueR=document.getElementById("role").options[document.getElementById("role").selectedIndex].value;     
	  if (selectValueR == 'patients'){
			if (document.getElementById("type_user").options[ document.getElementById("type_user").selectedIndexR].value== "L" || document.getElementById("type_user").options[ document.getElementById("type_user").selectedIndexR].value == "H"){
				alert("<?php echo trans('if_modif_typeUser');?>");
				return false;
			}
	}
		var text = "<?php echo  trans('if_modif_this_request') ?>";

   return confirm(text);
		
	}
  </script>
<?php $this->load->view('footer'); ?>


