<div <?= isset($style) ? $style : ""?> class="form-group <?= $classPrefix ?>-society-name">
    <label><?= trans('beneficiary_company_name'); ?> <span style="color:red;">*</span></label>
    <input type="text" class="form-control" id="companyName" name="<?=$name?>" value="<?= isset($value) ? $value : "" ?>"
        onkeypress="return (event.charCode > 46 && event.charCode < 58) || (event.charCode > 31 && event.charCode < 33) || (event.charCode > 64 && event.charCode < 91) ||(event.charCode > 96 && event.charCode < 123)|| (event.charCode == 8)|| (event.charCode == 45)||  (event.charCode == 46)" onchange="validate_standart('error-nomTier','companyName');">
    <?php echo form_error('noTier', '<span class="help-block" style="color:red;">', '</span>'); ?> 
    <div id="error-companyName" class="companyName-error" style="color:red;"></div>  
</div>