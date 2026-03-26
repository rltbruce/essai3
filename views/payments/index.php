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
</style>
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
                    <form class="date-filter">
                        <div class="form-group">
                            <input type="date" value="<?= $date->format('Y-m-d') ?>" class="form-control" id="creation_date" name="creation_date">
                        </div>
                    </form>
                    <div class="box-body no-padding" style="overflow-y: auto; overflow:auto; white-space : nowrap; height:750px; width: auto;">
                        <div class="form-group">
                            <div id="filtre-avance" class="searchPanes" style="display: none ;"></div>
                            <table id="example" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="trigger-all-checkboxes" /></th>
                                        <th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();" /></th>
                                        <th><?= trans('payment_link_id'); ?></th>
                                        <th><?= trans('payment_link_status'); ?></th>
                                        <th><?= trans('demands_no'); ?></th>
                                        <th><?= trans('emitter_lastname'); ?></th>
                                        <th><?= trans('emitter_firstname'); ?></th>
                                        <th><?= trans('emitter_email'); ?></th>
                                        <th><?= trans('creation_date'); ?></th>
                                        <th><?= trans('expiration_date'); ?></th>
                                        <th><?= trans('last_update_date'); ?></th>
                                        <th><?= trans('payment_status'); ?></th>
                                        <th><?= trans('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($payments)): ?>
                                        <tr>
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
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($payments as $payment): ?>
                                            <tr>
                                                <td></td>
                                                <td>
                                                    <input type="checkbox" class="checkboxes checkbox-input" name="checkbox[]" />
                                                </td>
                                                <td><?= $payment->payment_link_id; ?></td>
                                                <td><?= $payment->payment_link_status; ?></td>
                                                <?php
                                                $demands_ids = explode(", ", $payment->demands_ids);
                                                $three_demands = count($demands_ids) > 3 ? implode(", ", array_slice($demands_ids, 0, 3)) . "..." : implode(", ", $demands_ids);
                                                ?>
                                                <td data-toggle="tooltip" data-placement="top" title="<?= $payment->demands_ids; ?>" class="demands_ids"><?= $three_demands; ?></td>
                                                <td><?= $payment->emitter_lastname; ?></td>
                                                <td><?= $payment->emitter_firstname; ?></td>
                                                <td><?= $payment->emitter_email; ?></td>
                                                <td><?= $payment->created_at === null ? "" : (new Datetime($payment->created_at))->format('d-m-Y H:i:s'); ?></td>
                                                <td><?= $payment->expired_at === null ? "" : (new Datetime($payment->expired_at))->format('d-m-Y H:i:s'); ?></td>
                                                <td><?= $payment->updated_at === null ? "" : (new Datetime($payment->updated_at))->format('d-m-Y H:i:s'); ?></td>
                                                <td><?= $payment->payment_status; ?></td>
                                                <td>
                                                    <a href="<?= site_url("dashboard/payments/transactions?payment_id=" . $payment->id); ?>" type="button" class="btn btn-primary"><?= trans('transaction_list'); ?></a>
                                                </td>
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

        //- Ajout libelé et uniter de prix -//
        function update_count() {
            $("tfoot tr td").prepend('<span style="font-weight: bold;">TOTAL : </span>').append('<span style="font-weight: bold;">&nbsp; <?php echo "(" . trans("in_euros") . ")"; ?></span>');
        }

        //- Modifier libellé pagination -//
        function pagination_label() {
            $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');
            $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
            $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
            var info = $('.dataTables_info').text();
            var infos = info.split(" ");
            var nb_infos = infos.length;
            if (nb_infos == 7) {
                $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>' + infos[5] + '</strong> | <?php echo trans('demand_affiche'); ?> : <strong>' + infos[1] + '</strong> <?php echo trans('jusqua'); ?> <strong> ' + infos[3] + '</strong>');
            } else {
                $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>' + infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>' + infos[5] + ' </strong>| <?php echo trans('demand_affiche'); ?> : <strong>' + infos[1] + '</strong> <?php echo trans('jusqua'); ?> <strong>' + infos[3] + '</strong>');
            }
        }

        //- Option du datatable -//
        var table = $('#example').DataTable({
            scrollX: true,
            lengthChange: false,
            pageLength: 50,
            buttons: ['excel', 'pdf'],
            buttons: [{
                    extend: 'excelHtml5',
                    exportOptions: {
                        columns: [2, 3, 4, 5, 6, 7, 8, 9],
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
                        columns: [2, 3, 4, 5, 6, 7, 8, 9],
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
                columns: [2, 3, 4, 5, 6, 7, 8, 9]
            },
            language: {
                sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>',
                searchPlaceholder: "<?php echo trans('search'); ?>"
            },
            paging: true,
            drawCallback: function() {
                var api = this.api();
                $(api.table().footer()).html('<tr><td colspan="7">' + api.column(5, {
                    page: 'current'
                }).data().sum()) + '</td></tr>';
                update_count();
                pagination_label();
            },
            columnDefs: [{
                visible: false,
                targets: 0
            }, {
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
        var cases = document.getElementById("trigger1-all-checkboxes");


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
<script type="module" src="<?= site_url("/assets/js/domain/bridge-payment/index.js") ?>"></script>

<?php $this->load->view('footer'); ?>