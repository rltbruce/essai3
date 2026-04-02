<div class="field vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-vehicule-<?php echo $cnt; ?>">
    <label for="list-chevaux-<?php echo $cnt; ?>"><?php echo trans('choose_the_number_of_horses'); ?></label>


    <select class="form-control" name="depenses[<?php echo $cnt; ?>][nb_cv]" id="list-chevaux-<?php echo $cnt; ?>" onchange="javascript:validate_standart('error-list-chevaux-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>');change_voiture_cv('distance-without-km-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','cout-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','km_5000-<?php echo $cnt; ?>','km_5000_addition-<?php echo $cnt; ?>','km_5000_20000-<?php echo $cnt; ?>','km_5000_20000_addition-<?php echo $cnt; ?>','km_20000-<?php echo $cnt; ?>','km_20000_addition-<?php echo $cnt; ?>','<?php echo $cnt; ?>')">
        <option value="" disabled selected hidden><?php echo 'Nombre chevaux' ?></option>
        <?php foreach ($liste_chevaux  as $key => $value_cv) : ?>
            <option value="<?php echo $value_cv->id; ?>"><?php echo trans($value_cv->nombre_cheveaux); ?></option>
        <?php endforeach; ?>
    </select>
    <div id="error-list-chevaux-<?php echo $cnt; ?>" class="list-chevaux-error" style="color:red;"></div>
    <input type="hidden" id="km_5000-<?php echo $cnt; ?>" name="km_5000-<?php echo $cnt; ?>" value="">
    <input type="hidden" id="km_5000_addition-<?php echo $cnt; ?>" name="km_5000_addition-<?php echo $cnt; ?>" value="">
    <input type="hidden" id="km_5000_20000-<?php echo $cnt; ?>" name="km_5000_20000-<?php echo $cnt; ?>" value="">
    <input type="hidden" id="km_5000_20000_addition-<?php echo $cnt; ?>" name="km_5000_20000_addition-<?php echo $cnt; ?>" value="">
    <input type="hidden" id="km_20000-<?php echo $cnt; ?>" name="km_20000-<?php echo $cnt; ?>" value="">
    <input type="hidden" id="km_20000_addition-<?php echo $cnt; ?>" name="km_20000_addition-<?php echo $cnt; ?>" value="">
</div>
<div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?> vehicule-particuliercarte-grise-<?php echo $cnt; ?>">
    <label for="carte-grise" id="label-carte-grise"><?php echo trans('gray_card'); ?> <span style="color:red;">*</span></label>
    <input class="carte-grise" id="carte-grise-<?php echo $cnt; ?>" type="file" onchange="getFileInfo(<?php echo $cnt; ?>,'selectedfilegrise-','carte-grise-');" name="depenses[<?php echo $cnt; ?>][carte_grise]" onclick="javascript:reinitialise_file2(<?php echo $cnt; ?>)" style="display:none" />
    <input type="text" id="selectedfilegrise-<?php echo $cnt; ?>" class="selectedfile-grise-input" counter="<?php echo $cnt; ?>" style="width:35%" onchange="validate_standart('error-selectedfile-grise-<?php echo $cnt; ?>','selectedfilegrise-<?php echo $cnt; ?>');" />
    <input type="hidden" id="ancien-selectedfile-grise-<?php echo $cnt; ?>" style="width:35%" />
    <input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfiles(<?php echo $cnt; ?>,'carte-grise-');" />
    <input type="hidden" id="nouveau_justificatif_grise-<?php echo $cnt; ?>" name="nouveau_justificatif_grise-<?php echo $cnt; ?>" value="" />
    <label id="label-upload-carte_grise-<?php echo $cnt; ?>"><span style="color:red;"></span> </label>
    <i class="fa  text-danger cursor-pointer" aria-hidden="true" style="float: right;margin-top: -18px;"></i>
    <span class="help-block" style="color:#157095;text-align:left"><i class="fa fa-exclamation"></i>&nbsp<i><b><?= trans('justificatif_carte_grise'); ?>
        </b></i>
    </span>
</div>
<div id="error-selectedfile-grise-<?php echo $cnt; ?>" class="selectedfile-grise-error" style="color:red;"></div>