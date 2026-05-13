<!-- fiche 142 -->
<div class="classe_demande_justificatif<?php echo $cnt; ?>">
    <label for="justificatif-<?php echo $cnt; ?>" id="labels-justificatif-<?php echo $cnt; ?>">
        <?php echo trans('proofs'); ?>
    </label>

    <input class="justificatif"
           id="justificatif-<?php echo $cnt; ?>"
           type="file"
           name="depenses[<?php echo $cnt; ?>][depenses_justificatif]"
           style="display:none"
           onchange="onChangeJustificatifLigne(<?php echo $cnt; ?>)" />

    <input type="text"
           id="selectedfile-<?php echo $cnt; ?>"
           class="selectedfile-input"
           counter="<?php echo $cnt; ?>"
           style="width:40%" />

    <input type="hidden" id="ancien-selectedfile-<?php echo $cnt; ?>" style="width:40%" />

    <input type="button"
           value="<?php echo trans('select_file'); ?>"
           class="attachment-input"
           id="attachment-<?php echo $cnt; ?>"
           counter="<?php echo $cnt; ?>" />

    <input type="hidden"
           id="nouveau_justificatif-<?php echo $cnt; ?>"
           name="nouveau_justificatif-<?php echo $cnt; ?>"
           value="" />

    <label id="label-upload-justificatif-<?php echo $cnt; ?>"><span style="color:red;"></span></label>
    <br><label id="error-justificatif-<?php echo $cnt; ?>" class="justificatif-error"></label>
    <div id="error-selectedfile-<?php echo $cnt; ?>" class="selectedfile-error" style="color:red;"></div>
</div>