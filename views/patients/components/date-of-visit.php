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
            required
            onclick="openDatepicker(<?php echo $cnt; ?>);"
            onchange="javascript:change_date_visite(
                'distance-without-km-<?php echo $cnt; ?>',
                'list-chevaux-<?php echo $cnt; ?>',
                'cout-<?php echo $cnt; ?>',
                'datevisit-<?php echo $cnt; ?>',
                'km_5000-<?php echo $cnt; ?>',
                'km_5000_addition-<?php echo $cnt; ?>',
                'km_5000_20000-<?php echo $cnt; ?>',
                'km_5000_20000_addition-<?php echo $cnt; ?>',
                'km_20000-<?php echo $cnt; ?>',
                'km_20000_addition-<?php echo $cnt; ?>',
                '<?php echo $cnt; ?>'
            );
            validate_standart('error-datevisit-<?php echo $cnt; ?>', 'datevisit-<?php echo $cnt; ?>');">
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