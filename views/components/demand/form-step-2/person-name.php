<div <?= isset($style) ? $style : ""?> class="form-group <?= $classPrefix ?>-person-name">
    <label><?= trans('beneficiary_person_lastname'); ?> <span style="color:red;">*</span></label>
    <input <?= isset($disabled) ? $disabled : "" ?> type="text" class="form-control" id="nomTier" name="<?=$lastnameName?>" value="<?= $lastname ?>"
        onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) ||(event.charCode > 96 && event.charCode < 123)|| (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)" onchange="validate_standart('error-nomTier','nomTier');">
    <?php echo form_error('noTier', '<span class="help-block" style="color:red;">', '</span>'); ?>
    <div id="error-nomTier" class="nomTier-error" style="color:red;"></div>
    <label style="margin-top:10px;"><?= trans('beneficiary_person_firstname'); ?> <span style="color:red;">*</span></label>
    <input <?= isset($disabled) ? $disabled : "" ?> type="text" class="form-control" id="prenomTier" name="<?=$firstnameName?>" value="<?= $firstname ?>"
        onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) ||(event.charCode > 96 && event.charCode < 123)|| (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)" onchange="validate_standart('error-nomTier','nomTier');">
    <?php echo form_error('prenomTier', '<span class="help-block" style="color:red;">', '</span>'); ?>
    <div id="error-prenomTier" class="prenomTier-error" style="color:red;"></div>
</div>