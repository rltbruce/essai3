<?php
$months = [
    '1' => trans('janv'),
    '2' => trans('fev'),
    '3' => trans('mars'),
    '4' => trans('avr'),
    '5' => trans('mai'),
    '6' => trans('juin'),
    '7' => trans('juil'),
    '8' => trans('aout'),
    '9' => trans('sept'),
    '10' => trans('oct'),
    '11' => trans('nov'),
    '12' => trans('dec'),
];
?>
<div class="tab-content">
    <div class="tab-pane <?php if(in_array($user_role, ["administrator","administratorpseudo"])){ echo "active"; } ?>" id="tab_1">
        <?php $this->load->view('components/stat/form/date-filter', [
            "verification_dates" => $verification_dates, 
            "month" => $month, 
            "year" => $year,
            "months" => $months
        ]); ?>
        <div class="box-body no-padding" style="overflow-y: auto; overflow:auto; white-space : nowrap; height:750px; width: auto;">
            <div class="form-group">
                <div id="filtre-avance" class="searchPanes" style="display: none ;"></div>
                <table id="example" class="table table-striped">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="trigger-all-checkboxes" /></th>
                            <th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
                            <th><?= $is_validator ? trans('validator_validation_date') : trans('verificator_verification_date'); ?></th>
                            <th><?= $is_validator ? trans('validator_initiale') : trans('verificator_initiale'); ?></th>
                            <th><?= trans('code_etude'); ?></th>
                            <th><?= trans('verified_lines_nb'); ?></th>
                            <!-- fiche 041 -->
                            <th>
                                <?= $is_validator ? trans('nombre_dmd_valider') : trans('nombre_dmd_verifier'); ?>
                            </th>
                            <th>
                                <?= $is_validator ? trans('nombre_dmd_attent_valider') : trans('nombre_dmd_attent_verifier'); ?>
                            </th>
                            
                            <th><?= trans('matched_verified_cells_nb'); ?></th>
                            <th><?= trans('error_nb'); ?></th>
                            <th><?= trans('error_type'); ?></th>
                            <th><?= trans('duplicate_presence'); ?></th>
                            <th><?= trans('input_error_percent'); ?></th>
                            <th><?= trans('duplicate_percent'); ?></th>
                        </tr>
                    </thead>
                    <?php $this->load->view('components/stat/tbody', ['stats' => $stats, "is_validator" => isset($is_validator) ? $is_validator : null]); ?>
                </table>
                <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
            </div>
        </div>
    </div>
    <input type="hidden" id="average-input-error-trans" name="average_input_error_trans" value="<?=trans('average_input_error'); ?>" />
</div>