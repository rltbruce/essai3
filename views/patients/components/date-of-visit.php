<div class="field date-of-visit">
    <label><?php echo trans('date_visit'); ?> <span style="color:red;">*</span></label>
    <div class="input-group date datevisit">
        <div class="input-group-addon">
            <i class="fa fa-calendar"></i>
        </div>
        <input
            type="text"
            counter="<?php echo $cnt; ?>"
            data-date-format="dd/mm/yyyy"
            class="form-control pull-right datepicker date-visite"
            id="datevisit-<?php echo $cnt; ?>"
            name="depenses[<?php echo $cnt; ?>][date]"
            autocomplete="on"
            required>
        <div id="all-dates-container-<?php echo $cnt; ?>" style="display: none;">
            <input
                type="text"
                id="all-dates-<?php echo $cnt; ?>"
                name="depenses[<?php echo $cnt; ?>][dateplus]"
                class="form-control"
                style="width: 138%"
                readonly>
        </div>

    </div>
    <div id="button-container-<?php echo $cnt; ?>"></div>
    <div id="error-datevisit-<?php echo $cnt; ?>" class="datevisit-error" style="color:red;"></div>
</div>