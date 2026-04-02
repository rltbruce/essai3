<div class="field expenses">
    <label><?php echo trans('nature_of_expense'); ?> <span style="color:red;">*</span></label>
    <select class="form-control nature-depense" counter="<?php echo $cnt; ?>" id="selectNature-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][nature]" onChange="natureselect('<?php echo $cnt; ?>'); gestionJustificatif(<?php echo $cnt; ?>); showVehicleDistance(<?php echo $cnt; ?>); validate_standart('error-nature-depense-<?php echo $cnt; ?>','selectNature-<?php echo $cnt; ?>');" required>
        <option value=""><?php echo trans('please_make_choice'); ?></option>
        <?php foreach ($natures as $nature) : ?>
            <option
                value="<?php echo $nature->id; ?>"
                data-cout="<?php echo $nature->cout; ?>"
                data-condition="<?php echo ($nature->symbole === '?') ? '≠' : htmlspecialchars($nature->symbole); ?>"
                data-usetype-visite="<?php echo $nature->useTypeVisite; ?>">
                <?php echo trans($nature->code) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <div id="error-nature-depense-<?php echo $cnt; ?>" class="nature-depense-error" style="color:red;"></div>
</div>