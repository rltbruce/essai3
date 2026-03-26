<div class="form-group" id="blocTier" visclass="form-group" <?= isset($style) ? $style : '' ?>>
    <label><?= trans('beneficiary_category'); ?> <span style="color:red;">*</span></label>
    <select <?= isset($disabled) ? $disabled : '' ?> class="form-control" id="<?= $id ?>" name="<?= isset($name) ? $name : $id ?>">
        <option value="personne" <?= $selected === 'personne' ? 'selected' : ''; ?>><?= trans("person"); ?></option>
        <option value="entreprise" <?= $selected === 'entreprise' ? 'selected' : ''; ?>><?= trans("company"); ?></option>
    </select>
</div>