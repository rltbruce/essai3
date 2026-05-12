<?php $this->load->view('header'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard'); ?>
            <?php if ($this->session->flashdata("status_msg") != null){
                echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; 
            }?>
        </h1>
    </section>
    <section class="content">
        <div class="nav-tabs-custom">
        <?php $user_role = $user["role"]; ?>
        <?php $this->load->view("dashboard/navigation"); ?>
                <ul class="nav nav-tabs">                    
                    <li><a href="<?php echo site_url("GroupeEtude/groupe_etude"); ?>" data-toggle="tab1"><?php echo trans('groupe'); ?></a></li>
                    <li><a href="<?php echo site_url("dashboard/clients"); ?>" data-toggle="tab1"><?php echo trans('list_study'); ?></a></li>
                    <li class="active"><a href="<?php echo site_url("dashboard/nature_de_depense"); ?>" data-toggle="tab"><?php echo trans('nature_of_expense'); ?></a></li>
                    <!-- fiche 145 --> 			
                    <li><a href="<?php echo site_url("CodePays/code_pays"); ?>" data-toggle="tab1"><?php echo trans('pays_code'); ?></a></li>
				</ul>
        <div class="tab-content">
            <div class="tab-pane <?php if(in_array($user_role, ["administrator","administratorpseudo"])){ echo "active"; } ?>" id="tab_1">
                <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                    <?php $this->load->view("dashboard/form-control"); ?>
                    <div style="margin-top:-10px; margin-bottom:10px;">
                        <a class="btn btn-primary btn-sm" id="btn-2" href="<?php echo site_url("dashboard/ajoutnature"); ?>"><i class="fa fa-plus"></i>&nbsp;&nbsp; <?php echo trans('create'); ?></a>
                    </div>
                <?php
                    if($user_role != "checker")
                    {
                            //$this->load->view("dashboard/multiple-checkbox");
                    }
                ?>
                <form id="global-checkboxes-form" method="post" action="">
                        <div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>
                                            ID
                                        </th>
                                        <th>
                                            <?php echo trans('nature_of_expense'); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('codentr'); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('Action'); ?>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($nature as $natures) : ?>
                                        <tr>
                                            <td>
                                                <?php echo $natures->id; ?> 
                                            </td>
                                            <td>
                                                <!-- < ?php echo trans($natures->code) ?> <br> -->
                                                <?php echo ($natures->texte) ?>
                                            </td> 
                                            <td>
                                                <?php echo $natures->code ?>
                                            </td> 
                                            <td>
                                            <a type="button" class="btn btn-block btn-primary" 
                                                href="<?php echo site_url('dashboard/modifiernature/' .$natures->id); ?>">
                                                    <i class="fa fa-edit"></i> <?php echo trans('button_modifier'); ?>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
				</form>
                        </div>
                        <!-- /.box-body -->
                    </div>
                    <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
            </div>
            <!-- nav-tabs-custom -->
        </section>
</div>

<script type="text/javascript">


function pagination_label() { 
    $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');
    $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
    $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');

    // Récupérer le texte généré par DataTables
    var info = $('.dataTables_info').text();

    // Vérification et ajustement du texte pour les cas "filtered from"
    if (info.includes("filtered from") || info.includes("filtrées sur")) {
        var infos = info.match(/\d+/g); // Extraire tous les nombres
        if (infos && infos.length >= 3) {
            var displayedStart = infos[0];
            var displayedEnd = infos[1];
            var filteredTotal = infos[2];
            var totalEntries = infos[3];

            $('.dataTables_info').html(
                '<?php echo trans('all_nature'); ?> : <strong>' + totalEntries + '</strong> | ' +
                '<?php echo trans('search_result'); ?> : <strong>' + filteredTotal + '</strong> | ' +
                '<?php echo trans('nature_affiche'); ?> : <strong>' + displayedStart + '</strong> <?php echo trans('jusqua'); ?> <strong>' +  displayedEnd+ '</strong>'
            );
        }
    } else {
        var infos = info.match(/\d+/g); // Extraire tous les nombres
        if (infos && infos.length >= 2) {
            var displayedStart = infos[0];
            var displayedEnd = infos[1];
            var totalEntries = infos[2];

            $('.dataTables_info').html(
                '<?php echo trans('all_nature'); ?> : <strong>' + totalEntries + '</strong> | ' +
                '<?php echo trans('nature_affiche'); ?> : <strong>' + displayedStart + '</strong> <?php echo trans('jusqua'); ?> <strong>' + displayedEnd + '</strong>'
            );
        }
    }
}

$(document).ready(function() {
    // Initialisation du DataTable
    var table = $('#example').DataTable({
        lengthChange: false,
        pageLength: 10,
        order: [[0, 'desc']], // Tri décroissant sur la colonne ID
        columnDefs: [
            { visible: false, targets: 0 }, // Cacher la colonne ID
            { visible: true, targets: 1 },  // Colonne nature_of_expense
            { visible: true, targets: 2 },  // Colonne codentr
            { visible: true, targets: 3 }   // Colonne Action
        ],
        language: {
            sSearch: '<i class="fa fa-search" style="color:#fff; font-size:1.4em;"></i>',
            searchPlaceholder: "<?php echo trans('search'); ?>",
            },
        drawCallback: function() {
            pagination_label();
        }
    });

    // Ajout des boutons au DataTable
    table.buttons().container().insertBefore('#example');
});



</script>
			
<?php $this->load->view('footer'); ?>