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
                <li class="active"><a href="#tab_1" data-toggle="tab"><?php echo trans('historique'); ?></a></li>
            </ul>
            <div class="tab-content">
                <div style="background-color:rgb(247, 247, 247);font-size:16px;color:black;padding:5px;font-weight:bold;" align="center">
                    <span align="center"><?php echo trans('historique_change'); ?> <?php echo $clients->code ; ?></span>
                </div>
			<div class="tab-pane <?php if (in_array($user_role, ["administrator"])) {echo "active";} ?>" id="tab_1">
                    
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                        <form id="global-checkboxes-form" method="post" action="">
                            
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
                                <table id="example" class="table table-striped">
                                <thead>    
                                    <tr>
											
											<th>
                                                <?php echo trans('user_nom'); ?>
                                            </th>
											<th>
                                                <?php echo trans('description'); ?>
                                            </th>
											
                                            <th>
                                                <?php echo trans('date_modification'); ?>
                                            </th>
                                            <!--th>
                                                IP
                                            </th-->
										</tr>
                                </thead>
								<tbody>
                                    <?php 
                                     if(!empty($historique_etude)) : foreach($historique_etude as $historique);
                                    ?>
                                            <?php foreach($historique_etude as $historique): ?>
                                                <tr>
													
													<td><?php echo $historique->nom_user; ?></td>
													<td>
                                                        <?php 
                                                                $detailModif=array();
                                                                if ($historique->description) {
                                                                    $detailModif= json_decode($historique->description);
                                                                } ?>
                                                            <?php foreach($detailModif as $detail){ ?>
                                                                <span>-<?php echo trans($detail->label1) ?> <b><?php echo $detail->oldVal ?></b> <?php echo trans($detail->label2) ?> <b><?php echo $detail->newVal ?></b></span><br>
                                                            <?php } ?>
                                                        
                                                    </td>
													<td><?php 
                                                        $dates       = new DateTime($historique->date_creation);
                                                        $resultNow   = $dates->format('d/m/Y');
                                                        echo $resultNow; 
														?>
													</td>
                                                    <!--td><//?php echo $historique->ip;  ?></td-->
                                                    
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
    function myFunction(){

    }
    $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
    
    //- Ajout libelé et uniter de prix -//
    function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;">TOTAL : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".trans ("in_euros").")"; ?></span>');}

	//- Modifier libellé pagination -//
    function pagination_label() { 
        $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
        $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found_standart'); ?>');
        var info = $('.dataTables_info').text();
        var infos = info.split(" ");
        var nb_infos = infos.length ;
        if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_historique'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('historique_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
        else { $('.dataTables_info').html('<?php echo trans('all_historique'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
    }

    //- Option du datatable -//
    var table = $('#example').DataTable( {
        lengthChange: false,
		pageLength: 15,
		
        searchHighlight: true,
        searchPane: {
            container: '.searchPanes',
            threshold: 0,
            columns:[0,1,2]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () { var api = this.api(); $( api.table().footer() ).html( '<tr><td colspan="3">') +'</td></tr>' ; update_count(); pagination_label(); },
        //columnDefs: [ { visible: false , targets : 0 }]
    } );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table.buttons().container().insertBefore( '#example');

    //- Ajouter un bouton pour le filre avancé -//
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>');
    
    //- Afficher les filtres après clic sur le bouton filtre avancé -//
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
    });

 
    

} );

</script>
<?php $this->load->view('footer'); ?>


