<div class="field expenses">
    <label><?php echo trans('nature_of_expense'); ?> <span style="color:red;">*</span></label>
    <select class="form-control nature-depense" counter="<?php echo $cnt; ?>" id="selectNature-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][nature]" required>
        <option value=""><?php echo trans('please_make_choice'); ?></option>
        <?php foreach ($natures as $nature) : ?>
            <option
                value="<?php echo $nature->id; ?>"
                data-cout="<?php echo $nature->cout; ?>"
                data-rib-obligatoire="<?php echo isset($nature->ribObligatoire) ? (int)$nature->ribObligatoire : 0; ?>"
                data-condition="<?php echo ($nature->symbole === '?') ? '≠' : htmlspecialchars($nature->symbole); ?>"
                data-usetype-visite="<?php echo $nature->useTypeVisite; ?>">
                <?php echo trans($nature->code) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <div id="error-nature-depense-<?php echo $cnt; ?>" class="nature-depense-error" style="color:red;"></div>
</div>