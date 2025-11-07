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
        <?php $user_role = $user["role"]; ?>
        <?php $this->load->view("dashboard/navigation"); ?>
        <div class="tab-content">
            <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator","administratorpseudo", "checkerpseudo", "validatorpseudo"])){ echo "active"; } ?>" id="tab_1">
                <div class="box-body no-padding">
                    <?php $this->load->view("dashboard/form-control"); ?>
                    <div style="margin-top:-10px; margin-bottom:10px;">
                        <?php echo trans('creation_centre'); ?>
                    </div>
                <?php
                    if($user_role != "checker")
                    {
                            //$this->load->view("dashboard/multiple-checkbox");
                    }
                ?>
                <form id="global-checkboxes-forms" method="post" action="">
				<div class="form-group">
                            <label><b><?php echo trans('etude'); ?></b></label>
							 <select class="form-control" name="id_etudes" required>
                        									<option disabled selected><?php echo trans('etude'); ?></option>
                        									<?php
                        							
                        								        foreach($alle as $cli => $value)
                        								        {
                        									?>
                        										<option value="<?php echo $value["id"]; ?>"><?php echo $value["code"]." - ".$value["nomEtude"]; ?></option>
                        									<?php
                        								        }
                        							         ?>
                        	</select>
                        </div>
                        <div class="form-group">
                            <label><b><?php echo trans('num_center'); ?></b></label>
                            <input type="text"  name="noCentre" class="form-control" required="required"/>
                        </div>
                        
                        <div class="form-group">
                            <a href="<?php echo site_url('dashboard/numcentre') ?>" class="btn btn-primary">Annuler</a>
                            <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="Créer" />
                        </div>
             
				</form>
	</div>
<?php $this->load->view('footer'); ?>

