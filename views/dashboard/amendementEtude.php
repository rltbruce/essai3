<?php $this->load->view('header'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom">
            <?php $user_role = $user["role"]; ?>
            <?php $this->load->view("dashboard/navigation"); ?>
            <ul class="nav nav-tabs">
                <li><a href="<?php echo site_url("GroupeEtude/groupe_etude"); ?>" data-toggle="tab1"><?php echo trans('groupe'); ?></a></li>
                <li><a href="<?php echo site_url("dashboard/clients"); ?>" data-toggle="tab2"><?php echo trans('list_study'); ?></a></li>
                <li class="active"><a href="#tab_1" data-toggle="tab"><?php echo trans('amendements'); ?></a></li>                
                <li><a href="<?php echo site_url("dashboard/nature_de_depense"); ?>" data-toggle="tab1"><?php echo trans('nature_of_expense'); ?></a></li>
            </ul>
            <div class="tab-content">

                <div class="tab-pane <?php if (in_array($user_role, ["administrator","administratorpseudo"])) {echo "active";} ?>" id="tab_1">
                    <div
                        style="background-color:rgb(247, 247, 247);font-size:16px;color:black;padding:5px;font-weight:bold; ">
                        <div class="row flex-row">
                            <div class="col-xs-6">
                                <a class="btn btn-primary btn-sm" id="btn-2" href="<?php echo site_url('amendementEtude/ajoutAmendement/' . $clients->id); ?>"><i class="fa fa-plus"></i>&nbsp;&nbsp; <?php echo trans('create'); ?></a>
                            </div>
                            <div class="col-xs-6">
                                <span align="center"><?php echo trans('amendements'); ?> | <?php echo strtoupper(trans('study')); ?> : <?php echo $clients->code ; ?></span>
                            </div>
                        </div>
                    </div><br>
                    <!-- /.box-header -->
                    <div class="box-body no-padding">

                        <form id="global-checkboxes-form" method="post" action="">

                            <div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
                            <table id="example" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>
                                            <?php echo trans('amendements'); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('dateChangeOrder'); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('justificatifChangeOrder'); ?>
                                        </th>
                                        <th style="width: 8%;text-align: center;">
                                            <?php echo trans('action'); ?>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                     if(!empty($amendement)) : foreach($amendement as $ament):
                                    ?>
                                    <tr>

                                        <td><?php echo $ament['montant']; ?></td>
                                        <td>
                                            <?php
                                                $dates       = new DateTime($ament['date']);
                                                $resultNow   = $dates->format('d/m/Y');
                                                echo $resultNow;
											?>
                                        </td>
                                        <?php
                                            $filename = site_url($this->config->item('folder_name_justificatif_changeorder') . $ament['justificatif']);
                                            $file = explode(".", $filename);
                                            $file_extension = end($file);
                                                
                                            if($file_extension=="pdf")
                                            { ?>
                                                <td onMouseover =""onFocus="" onBlur="" onKeyDown ="" onMouseout="" onclick="openfile('<?php echo $ament['justificatif']; ?>','<?php echo site_url('showFileCOPd/');?>'); return false;" style="color: #337ab7;" onmouseover="this.style.cursor='pointer'">

                                                    <?php echo $ament['justificatif']; ?>

                                                </td>
                                                <?php

                                            }else{?>
                                            
                                            <td  onFocus="" onBlur="" onKeyDown ="" onMouseout="" onclick="openfile('<?php echo $ament['justificatif']; ?>','<?php echo site_url('showFileCOIm/');?>'); return false;" style="color: #337ab7;" onmouseover="this.style.cursor='pointer'">

                                            <?php echo $ament['justificatif']; ?>

                                            </td>
                                            <?php } ?>
                                        <td>
                                            <a type="button" class="btn btn-block btn-primary" href="<?php echo site_url('amendementEtude/modifierAmendement/' . $ament['id']); ?>"><i class="fa fa-edit"></i> <?php echo trans('button_modifier'); ?></a>
                                            <a type="button" class="btn btn-block btn-primary" href="<?php echo site_url('amendementEtude/historiqueAmendement/' . $ament['id']); ?>"> <?php echo trans('show'); ?></a>
                                        </td>

                                    </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                            <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                        </form><br>
                        <div>
                            <a class="btn btn-primary" href="<?php echo site_url("dashboard/clients");?>"><?php echo trans('back'); ?></a>
                        </div>

                        <script type="text/javascript">
                            function myFunction() {}
                            $(document).ready(function() {
                                var usr = $('#usr-role').text();
                                //- Ajout libelé et uniter de prix -//
                                function update_count() {
                                    $("tfoot tr td").prepend('<span style="font-weight: bold;">TOTAL : </span>').append('<span style="font-weight: bold;">&nbsp; <?php echo "(".trans ("in_euros").")"; ?></span>');
                                }
                                //- Modifier libellé pagination -//
                                function pagination_label() {
                                    $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');
                                    $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
                                    $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found_standart'); ?>');
                                    var info = $('.dataTables_info').text();
                                    var infos = info.split(" ");
                                    var nb_infos = infos.length;
                                    if (nb_infos == 7) {
                                        $('.dataTables_info').html('<?php echo trans('all_amendement'); ?> : <strong>' + infos[5] +'</strong> | <?php echo trans('amendement_affiche'); ?> : <strong>' + infos[1] +'</strong> <?php echo trans('jusqua'); ?> <strong> ' + infos[3] + '</strong>');
                                    } else {
                                        $('.dataTables_info').html('<?php echo trans('all_amendement'); ?> : <strong>' + infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>' + infos[5] + ' </strong>| <?php echo trans('demand_affiche'); ?> : <strong>' + infos[1] + '</strong> <?php echo trans('jusqua'); ?> <strong>' + infos[3] + '</strong>');
                                    }
                                }
                                //- Option du datatable -//
                                var table = $('#example').DataTable({
                                    lengthChange: false,
                                    pageLength: 15,
                                    searchHighlight: true,
                                    searchPane: {
                                        container: '.searchPanes',
                                        threshold: 0,
                                        columns: [0, 1, 2]
                                    },
                                    language: {
                                        sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>',
                                        searchPlaceholder: "<?php echo trans('search'); ?>"
                                    },
                                    paging: true,
                                    drawCallback: function() {
                                        var api = this.api();
                                        $(api.table().footer()).html('<tr><td colspan="3">') + '</td></tr>';
                                        update_count();
                                        pagination_label();
                                    },
                                    //columnDefs: [ { visible: false , targets : 0 }]
                                });
                                //- Mise en place du conteneur des controles pour le datatable -//
                                table.buttons().container().insertBefore('#example');
                                //- Ajouter un bouton pour le filre avancé -//
                                $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>');
                                //- Afficher les filtres après clic sur le bouton filtre avancé -//
                                $('#btn-filtre-avance').click(function() {
                                    $('#filtre-avance').slideToggle('fast');
                                });
                            });
                            function openfile(justificatif, url) {
                                var screenWidth = screen.width;
                                var screenHeight = screen.height;
                                window.open(url + screenWidth + "/" + screenHeight + "/" + justificatif, '_blank');
                            }
                        </script>
                        <?php $this->load->view('footer'); ?>