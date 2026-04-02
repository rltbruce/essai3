<div>
    <label><?php echo trans('total_cost_including_tax'); ?> <span style="color:red;" id='custom_span_ttc<?php echo $cnt; ?>'>*</span></label>
    <div class="input-group" style="width:75%">
        <span class="input-group-addon"><?php echo $InfoDevise->symbole; ?></span>
        <input type="number" step=".01" value="0" counter="<?php echo $cnt; ?>" default="0" class="form-control demande-cout nospin" name="depenses[<?php echo $cnt; ?>][cout]" id="cout-<?php echo $cnt; ?>" onchange="javascript:recalculer(<?php echo $cnt; ?>);" onfocus="DesactiverCout(<?php echo $cnt; ?> ,true,'focus');" onblur='DesactiverCout(<?php echo $cnt; ?> ,false,"blur");validate_standart("error-demande-cout-<?php echo $cnt; ?>","cout-<?php echo $cnt; ?>");' required>
    </div>
    <div id="error-demande-cout-<?php echo $cnt; ?>" class="demande-cout-error" style="color:red;"></div>
</div>