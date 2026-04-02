<?php for ($cnt = 1; $cnt < 2; $cnt++) : ?>
    <div class="expense-row-<?= $cnt ?>" id="depensesRow" data-row-count="<?= $cnt; ?>">
        <div>
            <div class="expense-group general-information">
                <h4><?= trans('general_information'); ?></h2>
                    <div class="fields-group">
                        <?php
                        $this->load->view("patients/components/expenses", [
                            "cnt" => $cnt,
                            "natures" => $natures,
                            "liste_chevaux" => $liste_chevaux
                        ]);
                        $this->load->view("patients/components/type-of-visit", [
                            "cnt" => $cnt,
                        ]);
                        $this->load->view("patients/components/attachment-file", [
                            "cnt" => $cnt,
                        ]);
                        $this->load->view("patients/components/personal-vehicle-horse-power", ['cnt' => $cnt, "liste_chevaux" => $liste_chevaux]);
                        ?>
                    </div>
            </div>
            <div class="expense-group expenses-details">
                <h4><?= trans('expenses_details'); ?></h2>
                    <div class="fields-group">
                        <?php
                        $this->load->view("patients/components/invoices-number", [
                            "cnt" => $cnt,
                        ]);
                        $this->load->view("patients/components/date-of-visit", [
                            "cnt" => $cnt,
                        ]);
                        $this->load->view("patients/components/distance", [
                            "cnt" => $cnt,
                        ]);
                        $this->load->view("patients/components/total-cost", [
                            "cnt" => $cnt,
                            "InfoDevise" => $InfoDevise,
                        ]);
                        ?>
                    </div>
            </div>
            <div class="accompanist">
                <input type="checkbox" class="checkboxes" id="accompagnateur_<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][accompagnateur]" /> <?php echo "  " . trans('accompagnateur'); ?>
            </div>
        </div>
        <input style="visibility:hidden;" id="calculate-<?php echo $cnt; ?>" type="button" value="Calculer" onclick="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>');" />
    </div>
<?php endfor; ?>