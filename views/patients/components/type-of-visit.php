<div class="field type-of-visit">
    <div id="type-visite-container-<?= $cnt; ?>" class="type-visite-container" style="display: none;">
        <label><?= trans('type_visite'); ?> <span style="color:red;">*</span></label>
        <select id="type-visite-<?= $cnt; ?>"
            class="form-control type-visite-select"
            name="depenses[<?= $cnt; ?>][type_visite]"
            onChange="gestionJustificatif(<?= $cnt; ?>)" ;>
            <option value=""><?= trans('please_make_choice'); ?></option>
        </select>
    </div>
</div>