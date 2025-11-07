<?php $this->load->view('header'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard'); ?> 
            <?php if ($this->session->flashdata("status_msg") != null){
                echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; 
            }?>
        </h1>
    </section>
    <section class="content">
        <div class="nav-tabs-custom">
        <?php $user_role = $user["role"];  ?>
        <?php $this->load->view("dashboard/navigation"); ?>
        <div class="tab-content">
            <div class="tab-pane <?php if(in_array($user_role, ["administrator","administratorpseudo"])){ echo "active"; } ?>" id="tab_1">
                <div class="box-body no-padding">
                    <?php $this->load->view("dashboard/form-control"); ?>
                    <div style="margin-top:-10px; margin-bottom:10px;">
                        <h2><?php echo trans('modif_centre1'); ?> </h2>
                    </div>
                <?php
                    if($user_role != "checker")
                    {
                            //$this->load->view("dashboard/multiple-checkbox");
                    }
                ?>
				<?php $msgConfirm_verifier = sprintf(trans('if_maj_request'), $centres->id); ?>
				 <?php $msgConfirm_reject = sprintf(trans('if_reject_request'), $centres->id); ?>
                <form onSubmit="return labo_action(<?php echo $centres->id; ?>,'<?php echo $msgConfirm_verifier; ?>','<?php echo $msgConfirm_reject; ?>');" id="global-checkboxes-forms" method="post" action="">
                       <div class="form-group">
                            <label><b><?php echo trans('registration_study_name'); ?></b></label>
                             <select class="form-control" name="id_etudes" required>
                        									
                        									<?php
                        							
                        								        foreach($alle as $key => $value)
                        								        {
                        								            if ($value["id"] == $centres->id_etudes){?>
                        								                <option selected value="<?php echo $value["id"]; ?>"><?php echo $value["code"].'  -  '.$value["nomEtude"]; ?></option>
                        								           <?php } else {?>
                        									
                        												<option value="<?php echo $value["id"]; ?>"><?php echo $value["code"].'  -  '.$value["nomEtude"]; ?></option>
                        									<?php
                        								            }
                        								        }
                        							         ?>
                        								</select>
                        </div>
                        <div class="form-group">
                            <label><b><?php echo trans('num_center'); ?></b></label>
                            <input type="text"  name="noCentre" value="<?php echo $centres->noCentre; ?>" class="form-control" required="required"
							onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)">
                        <?php echo form_error('noCentre','<span class="help-block" style="color:red;">','</span>'); ?>
                        </div>
                       
                        <div class="form-group">
                            <a href="<?php echo site_url('dashboard/numcentre') ?>" class="btn btn-primary"><?php echo trans('cancel'); ?></a>
                            <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('edit'); ?>" />
                        </div>
                </form>
	</div>
	<script>
	function labo_action(validation_id,mess_verified,mess_refused)
    {
        
    	var mess ="";
    	mess = mess_verified;
            	
            	
    var resu = confirm(mess);
                return resu;
    }
	</script>
<?php $this->load->view('footer'); ?>


