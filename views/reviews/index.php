<?php $this->load->view('header'); ?>
<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
    }

    .reqError {
        color: #ff0000;
        font-weight: bold;
    }

    .date-filter {
        justify-content: center;
    }
    tr {
        text-align: center;
    }
</style>
<?php
    global $LANG;
?>
<input type="hidden" id="translations" value='<?= htmlspecialchars(json_encode($LANG->language), ENT_QUOTES, 'UTF-8') ?>'>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <?php $this->load->view('components/dashboard/content-header'); ?>
    <section class="content">
        <div class="nav-tabs-custom">
            <p id="usr-role" style="display: none;"><?= $user["role"]; ?></p>
            <!-- Navigation -->
            <?php $this->load->view("dashboard/navigation"); ?>
            <!-- End Navigation -->
            <div class="tab-content">
                <div class="tab-pane active" id="tab_1">
                    <?php $this->load->view('components/form/date-filter', [
                        "dates" => $real_payment_dates, 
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
                                        <th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger-all-checkboxes" onchange="selectAll();"/></th>
                                        <th><?= trans('num_demand'); ?></th>
                                        <th><?= trans('study'); ?></th>
                                        <th><?= trans('demandeur'); ?></th>
                                        <th><?= trans('patient'); ?></th>
                                        <th><?= trans('initials'); ?></th>
                                        <th><?= trans('num_patient'); ?></th>
                                        <th><?= trans('num_center'); ?></th>
                                        <th><?= trans('beneficiary_name'); ?></th>
                                        <th><?= trans('type_visite'); ?></th>
                                        <th><?= trans('date_visit'); ?></th>
                                        <th><?= trans('nature_of_expense'); ?></th>
                                        <th><?= trans('amount') . " (" . str_replace("%s", $this->session->userdata('devise'), trans('in_euros')) . ")"; ?></th>
                                        <th><?= trans('creation_date'); ?></th>
                                        <th><?= trans('submission_date'); ?></th>
                                        <th><?= trans('Laboratory_validation_date'); ?></th>
                                        <th><?= trans('date_reelle_paiement'); ?></th>
                                        <th><?= trans('payment_deadline'); ?></th>
                                        <th><?= trans('demand_of_review_date'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($demands)): ?>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td><?= trans("no_request_found_standart") ?></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($demands as $demander => $demand): ?>
                                            <?php foreach($demand as $demand_data) : ?>
                                            <?php
                                                $datePaiement = DateTime::createFromFormat('d/m/Y', $demand_data->date_reelle_paiement);
                                                $dateReception = DateTime::createFromFormat('d/m/Y', $demand_data->dateReception);
                                                $payment_deadline = ($datePaiement !== false && $dateReception !== false) ? $datePaiement->diff($dateReception)->format('%a') : "";
                                            ?>
                                            <tr class="<?= $payment_deadline <= 15  ? 'text-bold' : '' ?><?= $demand_data->demand_of_review_date !== null ? ' text-success' : '' ?>">
                                                <td>
                                                    <input value="<?= $demand_data->id ?>" id="checkrow-<?= $demand[0]->id_user ?>" type="checkbox" class="checkboxes checkbox-input" name="checkbox[]" />
                                                </td>
                                                <td><?= $demand_data->id; ?></td>
                                                <td><?= $demand_data->codeEtude; ?></td>
                                                <td><?= $demand_data->prenomDemandeur . " " . $demand_data->nomDemandeur; ?></td>
                                                <td><?= $demand_data->prenom . " " . $demand_data->nom; ?></td>
                                                <td><?= $demand_data->initialesPatient; ?></td>
                                                <td><?= $demand_data->noPatient; ?></td>
                                                <td><?= $demand_data->noCentre; ?></td>
                                                <td><?= $demand_data->payment_lastname === null ? $demand_data->nomPaiement : $demand_data->payment_firstname . " " . $demand_data->payment_lastname; ?></td>
                                                <td><?= $demand_data->nomVisite; ?></td>
                                                <td><?= $demand_data->date; ?></td>
                                                <td>
                                                    <?php
                                                    $nature = trans($demand_data->nature);
                                                    $nature_GESRP = trans($demand_data->nature_GESRP);
                                                    if ($nature_GESRP != "") {
                                                        $nature = $nature_GESRP . " (GESRP)";
                                                    }
                                                    echo $nature;
                                                    if ($demand_data->accompagnateur == 1) { ?>
                                                        <span style="float : right ;" class="infobulle" aria-label="<?php echo trans("accompagnateur"); ?>">&nbsp;&nbsp;&nbsp;&nbsp;<img
                                                                src="<?php echo site_url('assets/images/accompagnateur.png'); ?>"
                                                                alt="Grapefruit slice atop a pile of other slices"></span>

                                                    <?php  } ?>

                                                </td>
                                                <td><?= $demand_data->cout; ?></td>
                                                <td><?= $demand_data->dateReception; ?></td>
                                                <td><?= $demand_data->date_envoi; ?></td>
                                                <td><?= $demand_data->date_valid_labo; ?></td>
                                                <td><?= $demand_data->date_reelle_paiement; ?></td>
                                                <td><?= $payment_deadline; ?></td>
                                                <td><?= $demand_data->demand_of_review_date; ?></td>
                                            </tr>
                                            <?php endforeach ?>
                                            <tr style="background-color:darkmagenta!important;font-size:16;color:white">
                                                <td>
                                                    <b><?= trans('demandeur');?> :</b>
                                                </td>
                                                <td><?= $demander ?></td>
                                                <td></td>
                                                <td><button data-demander-id="<?= $demand[0]->id_user ?>" id="ask-for-review" class="btn btn-primary"><?= trans("ask_for_review") ?></button></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
                        </div>
                    </div>
                </div>
                <input type="hidden" id="average-input-error-trans" name="average_input_error_trans" value="<?= trans('average_input_error'); ?>" />
            </div>
            <!-- /.tab-content -->
        </div>
        <!-- nav-tabs-custom -->
    </section>
    <a id="dowload_excelNouvelDemande" href="" download="" style="display:none;"></a>
</div>

<script type="text/javascript">
    $(document).ready(function() {

        var usr = $('#usr-role').text();

        //- Option du datatable -//
        var table = $('#example').DataTable({
            scrollX: true,
            lengthChange: false,
            pageLength: 50,
            buttons: ['excel', 'pdf'],
            buttons: [{
                    extend: 'excelHtml5',
                    exportOptions: {
                        columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18],
                        modifier: {
                            selected: true
                        }
                    },
                    orientation: 'landscape',
                    pageSize: 'LEGAL'
                },
                {
                    extend: 'pdfHtml5',
                    exportOptions: {
                        columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18],
                        modifier: {
                            selected: true
                        }
                    },
                    orientation: 'landscape',
                    pageSize: 'LEGAL'
                },
                'colvis'
            ],
            select: true,
            select: {
                style: 'multi'
            },
            searchHighlight: true,
            searchPane: {
                container: '.searchPanes',
                threshold: 0,
                columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18]
            },
            language: {
                sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>',
                searchPlaceholder: "<?php echo trans('search'); ?>"
            },
            paging: true,
            columnDefs: [ {
                type: 'date-eu',
                targets: [0, 5, 6]
            }, {
                type: "num",
                targets: 1
            }]
        });

        //- Mise en place du conteneur des controles pour le datatable -//
        table.buttons().container().insertBefore('#example');

        //- Ajouter un bouton pour le filre avancé -//
        $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>');

        //- Afficher les filtres après clic sur le bouton filtre avancé -//
        $('#btn-filtre-avance').click(function() {
            $('#filtre-avance').slideToggle('fast');
        });

        $('#example').on('click', 'tr', function(e) {

            var dataselected = table.rows({
                selected: true
            }).data();
            var data = table.row(this).data();
            var dmd = data[2];
            //alert(dmd);
            var total = parseFloat("0.00");

            total = parseFloat(data[11]);

            for (var i = 0; i < dataselected.length; i++) {
                //alert(dataselected[i][2]);
                if (dmd == dataselected[i][2]) {
                    total = total - parseFloat(dataselected[i][11]);
                } else {
                    total = total + parseFloat(dataselected[i][11]);
                }
            }


            var span = document.getElementById("idtotal");
            if (span) {
                span.textContent = total;
            }
            var input = document.getElementById("idtotalselected");
            if (input) {
                input.value = total.toFixed(2);
            }

        });


    });

    function selectAll() {
        var tables = $('.dataTable').DataTable()
        var cases = document.getElementById("trigger-all-checkboxes");


        var total = parseFloat("0.00");

        if (cases.checked == true) {


            tables.rows().select();
            total = tables.column(11).data().sum();
        } else {
            tables.rows().deselect();


        }


        var span = document.getElementById("idtotal");
        if (span) {
            span.textContent = total;
        }

        var input = document.getElementById("idtotalselected");
        if (input) {
            input.value = total.toFixed(2);
        }
    }
</script>
<!-- End Datatable by Frederic smartelia -->
<script type="module" src="<?= site_url("/assets/js/domain/reviews/index.js") ?>"></script>

<?php $this->load->view('footer'); ?>