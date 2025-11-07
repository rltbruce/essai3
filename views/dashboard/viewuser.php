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
            <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator"])){ echo "active"; } ?>" id="tab_1">
                <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">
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
                            
							<select class="form-control" name="gender" disabled>
								<?php foreach($this->gender as $key => $value) : ?>
								<option value="<?php echo $key; ?>" <?php if($key == $users->gender){ echo "selected"; } ?>>
								<?php if ($key=='M') echo trans('registration_man');  
									elseif ($key=='F') echo trans('registration_wife');?></option>
								 
												
								<?php endforeach; ?>
							</select> 
						</div>
                        <div class="form-group">
                            <label><b><?php echo trans('firstname') ?></b></label>
                            <input type="text"  name="username" value="<?php echo $users->prenom; ?>" class="form-control" disabled>
                        </div>
                        <div class="form-group">
                            <label><b><?php echo trans('name') ?></b></label>
                            <input type="text" name="name" value="<?php echo $users->nom; ?>" class="form-control" disabled>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('role') ?></b></label>
                            
							<select onchange="javascript:controlRole(this);" class="form-control" id="role" name="role" disabled >
								<?php foreach($this->role as $keyr => $value) : ?>
								<option id="<?php echo $keyr; ?>" value="<?php echo $keyr; ?>" <?php if($keyr == $users->role){ echo "selected"; } ?>>
								<?php if ($keyr=='administrator') echo trans('administrator');  
													 elseif ($keyr=='checker') echo trans('verificator');
													elseif ($keyr=='validator') echo trans('validator');	
													elseif ($keyr=='patients') echo "Patient";
													elseif ($keyr=='labo') echo "Labo";
													?></option>
								<?php endforeach; ?>
							</select>
                        </div>
                        <div class="form-group">
                            <label><b><?php echo trans('type_user') ?></b></label>
                            
							<select onchange="javascript:controlTypeUser(this);" class="form-control" id="type_user"  name="type_user" disabled>
								<?php foreach($this->typeuser as $key => $value) : ?>
								<option id="<?php echo $key; ?>" value="<?php echo $key; ?>" <?php if($key == $users->type_user){ echo "selected"; } ?>>
								<?php if ($key=='H') echo 'Pharmaspecific'; 
													elseif ($key=='L') echo trans('registration_laboratory');
													elseif ($key=='C') echo trans('Centre_investigation');	
													elseif ($key=='P') echo "Patient";
													elseif ($key=='T') echo trans('Prestataire');
													?></option>
								<?php endforeach; ?>
							</select>
                        </div>
						<div class="form-group">
                            <label><b>Email</b></label>
                            <input type="text" name="email" value="<?php echo $users->email; ?>" class="form-control" disabled>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('status') ?></b></label>
                           
							<select class="form-control" name="status" disabled>
								<?php foreach($this->status as $keys => $value) : ?>
								<option value="<?php echo $keys; ?>" <?php if($keys == $users->status){ echo "selected"; } ?>>
								<?php if ($keys==2) echo trans('supprime'); elseif ($keys==1) echo trans('active');  elseif ($keys==0) echo trans('desactive'); ?></option>
								<?php endforeach; ?>
							</select>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('datecreation') ?></b></label>
                            <input type="date"  name="date_naissance" id="created" value="<?php echo date('Y-m-d', strtotime(date($users->created)));?>" class="form-control" disabled>
                        </div>
						<div class="form-group">
                            <label><b><?php echo trans('datesuppresion') ?></b></label>
                            <input type="date"  name="date_naissance" id="modified" value="<?php echo date('Y-m-d', strtotime(date($users->modified)));?>" class="form-control" disabled>
                        </div>               
                        <div class="form-group">
                            <a href="<?php echo site_url('dashboard/user_account') ?>" class="btn btn-primary"><?php echo trans('retour'); ?></a>
                        </div>
                </form>
	</div>
<script type="text/javascript">
	function myFunction () {
		
	}
	$(document).ready(function() {   
		var userRole="<?php echo $users->role ?>";
		if (userRole=="checker") {
			$("#checker").show();
			$("#validator").show();
			$("#administrator").show();
			$("#patients").hide();
			$("#labo").hide();
			$("#H").show();
			$("#L").hide();
			$("#C").hide();
			$("#P").hide();
			$("#T").hide();
		}
		if ( userRole=="validator") {
			$("#validator").show();
			$("#checker").show();
			$("#administrator").show();
			$("#patients").hide();
			$("#labo").hide();
			$("#H").show();
			$("#L").hide();
			$("#C").hide();
			$("#P").hide();
			$("#T").hide();
		}
		if (userRole=="administrator") {
			$("#administrator").show();
			$("#validator").show();
			$("#checker").show();
			$("#patients").hide();
			$("#labo").hide();
			$("#H").show();
			$("#L").hide();
			$("#C").hide();
			$("#P").hide();
			$("#T").hide();
		}
		if (userRole=="patients") {
			$("#administrator").hide();
			$("#patients").show();
			$("#validator").hide();
			$("#checker").hide();
			$("#patients").show();
			$("#labo").hide();
			$("#H").hide();
			$("#L").hide();
			$("#C").show();
			$("#P").show();
			$("#T").show();
		}
		if (userRole=="labo") {
			$("#administrator").hide();
			$("#patients").hide();
			$("#validator").hide();
			$("#checker").hide();
			$("#patients").hide();
			$("#labo").show();
			$("#H").hide();
			$("#L").show();
			$("#C").hide();
			$("#P").hide();
			$("#T").hide();
		}

    });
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
			var selectIndexR= document.getElementById("role").selectedIndex;
			var selectValueR= document.getElementById("role").options[selectIndexR].value;
			if (selectValueR == "Labo" || selectValueR == "Patient"){
				alert("<?php echo trans('if_modif_role')?>");
			}
			
		}
		
	}
		
  function confirmation() {
     
	var selectValue=document.getElementById("type_user").options[document.getElementById("type_user").selectedIndex].value;  
	  if (selectValue == 'H'){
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


