<?php $this->load->view('header'); ?>
<div class="hold-transition login-page home-body">
    <div class="container">
        <div class="patient-box">

        <div class="content-wrapper" 
                        style="overflow-y: auto; overflow:auto  white-space : nowrap;height:5px; 
                        width: auto;min-height: 5px; height: auto;">
                <div class="content-wrapper">
                    <section class="content-header">
                        <h1>
                            <?php echo trans('modif_codepays'); ?>
                        </h1>
                    </section>
                    <section class="content">
                        <div class="nav-tabs-custom">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab_1">
                                    <div class="box-body no-padding">

                                        <?php $msgConfirm_verifier = sprintf(trans('if_maj_request'), $codepays->id); ?>
                                        <?php $msgConfirm_reject = sprintf(trans('if_reject_request'), $codepays->id); ?>

                                        <form onSubmit="return labo_action(<?php echo $codepays->id; ?>,'<?php echo $msgConfirm_verifier; ?>','<?php echo $msgConfirm_reject; ?>');" id="global-checkboxes-forms" method="post" action="">

                                            <div class="form-group">
                                                <table id="example" class="table table-striped" >
                                                    <meta charset="UTF-8">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <?php echo trans('symboleRib'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('nombre_Rib'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('nombre_Bic'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('nombre_Phone'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('Action'); ?>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <input type="text"  name="symbole_RIB" value="<?php echo $codepays->symbole_RIB; ?>" class="form-control" required="required"
                                                                onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)">
                                                                <?php echo form_error('texte','<span class="help-block" style="color:red;">','</span>'); ?>
                                                            </td>
                                                            <td>
                                                                <input type="number"  name="nombre_RIB" value="<?php echo $codepays->nombre_RIB; ?>" class="form-control" required="required"
                                                                onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)">
                                                                <?php echo form_error('code','<span class="help-block" style="color:red;">','</span>'); ?>
                                                            </td>
                                                            <td>
                                                                <input type="number"  name="nombre_BIC" value="<?php echo $codepays->nombre_BIC; ?>" class="form-control" required="required"
                                                                onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)">
                                                                <?php echo form_error('code','<span class="help-block" style="color:red;">','</span>'); ?>
                                                            </td>
                                                            <td>
                                                                <input type="number"  name="nombre_Tel" value="<?php echo $codepays->nombre_Tel; ?>" class="form-control" required="required"
                                                                onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)">
                                                                <?php echo form_error('code','<span class="help-block" style="color:red;">','</span>'); ?>
                                                            </td>
                                                            <td>
                                                                <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" 
                                                                value="<?php echo trans('registration_btn_save'); ?>" />
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                
                                                <div class="form-group">
                                                    <a href="<?php echo site_url('CodePays/code_pays') ?>"
                                                        class="btn btn-primary"><?php  echo trans('back');?></a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
</script>
<?php $this->load->view('footer'); ?>