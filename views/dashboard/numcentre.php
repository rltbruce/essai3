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
        <div class="tab-content">
            <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator","administratorpseudo", "checkerpseudo", "validatorpseudo"])){ echo "active"; } ?>" id="tab_1">
                <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                    <?php $this->load->view("dashboard/form-control"); ?>
                    <div style="margin-top:-10px; margin-bottom:10px;">
                        <a class="btn btn-primary btn-sm" id="btn-2" href="<?php echo site_url("dashboard/ajoutcentre"); ?>"><i class="fa fa-plus"></i>&nbsp;&nbsp; <?php echo trans('create'); ?></a>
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
                                <!--?php if ("labo" === $user_role): ?>-->
                                    <thead>
									<tr>
                                        <th style="width: 8%;text-align: center;"><input type="checkbox" id="trigger-all-checkboxes" /></th>
									<th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
										<th>
                                            <?php echo trans('code');?>
                                        </th>
                                        <th>
                                           <?php echo trans('etude');?>
                                        </th>
                                        <th>
                                           <?php echo trans('num_center'); ?>
                                        </th>
                                        <th style="width: 8%;text-align: center;">
                                          <?php echo trans('action'); ?>
                                        </th>
                                        <!--th style="width: 40px">
                                                Action
                                        </th-->
                                </tr>
								 </thead>
								<tbody>
                                <?php if(!empty($allcentre)) : foreach($allcentre as $cli):  ?>
                                <?php
                                        /*if(isset($_GET["query"]))
                                        {
                                                $dem->codeEtude = highlight($dem->codeEtude, $_GET["query"]);
                                                $dem->initialesPatient = highlight($dem->initialesPatient, $_GET["query"]);
                                                $dem->noPatient = highlight($dem->noPatient, $_GET["query"]);
                                                $dem->noCentre = highlight($dem->noCentre, $_GET["query"]);

                                        }*/
                                ?>
                                <tr>
                                      <td>
                                      <?php echo $cli->id; ?>
                                            </td>
                                            <!-- 1 prime -->
											<td style="width: 8%;text-align: center;">
                                            <input   type="checkbox" class="checkboxes" id="checkbox_<?php echo $cli->id; ?>" name="checkbox[]" value="<?php echo $cli->id; ?>"/>
                                           
                                            </td>
                                        <td>
                                                <?php echo $cli->code; ?>
                                        </td>
                                        <td>
                                                <?php echo $cli->nomEtude; ?>
                                        </td>
                                        
                                        <td>
                                                 <?php echo $cli->noCentre; ?>
                                        </td>
                                        <td>
                                            <a class="btn btn-primary" href="<?php echo site_url('dashboard/modifiercentre/' . $cli->id); ?>"><i class="fa fa-edit"></i> <?php echo trans('update'); ?></a>
                                        </td>
                                        <!--td>
                                            <a class="btn btn-block btn-primary btn-sm" href="<?php //echo site_url('dashboard/detailclient/' . $cli->id); ?>">
                                                    <i class="fa fa-edit"></i>
                                                    Voir
                                            </a>
                                        </td-->
                                </tr>
                                <?php endforeach; endif; ?>
                        </tbody>
                                <!--<tr>
                                    <td colspan="7" style="text-align:right"><b>Total : </b></td>
                                    <td colspan="5" style="text-align:left">
                                        <b><?php echo array_sum($arr_montant) . $euros; ?></b></td>
                                </tr>
                            <tfoot>
                                        <tr>
                                            <!--?php for ($i = 0; $i < 14; $i++) { echo "<td></td>";} ?>
                                        </tr>
                            </tfoot>-->
							</table>
							<input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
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
<!-- Datatable by Frederic smartelia -->
<script type="text/javascript">

    $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
    
    //- Ajout libelé et uniter de prix -//
    function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;">TOTAL : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".trans ("in_euros").")"; ?></span>');}

	//- Modifier libellé pagination -//
    function pagination_label() { 
        $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
        $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
        var info = $('.dataTables_info').text();
        var infos = info.split(" ");
        var nb_infos = infos.length ;
        if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_study'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('study_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
        else { $('.dataTables_info').html('<?php echo trans('all_study'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('study_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
    }

    //- Option du datatable -//
    var table = $('#example').DataTable( {
        lengthChange: false,
		pageLength: 50,
        buttons: ['excel', 'pdf'],
        buttons: [
            { extend: 'excelHtml5', exportOptions: { columns: [ 2, 3,4], modifier: { selected: true } }}, 
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3,4], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
            'colvis'
        ],
		select:true,
		select: {
            style: 'multi'
        },
        searchHighlight: true,
        searchPane: {
            container: '.searchPanes',
            threshold: 0,
            
            columns:[2,3,4]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () { var api = this.api(); $( api.table().footer() ).html( '<tr><td colspan="7">'+ api.column( 2, {page:'current'} ).data().sum() ) +'</td></tr>' ; update_count(); pagination_label(); },
        columnDefs: [ { visible: false , targets : 0 }, { type:"num" , targets: [2] }],
        createdRow: function( row, data, dataIndex ) {
            setTimeout(() => {
					 $(row).find('input[type="checkbox"]').prop('checked', false);
					 $("#trigger-all-checkboxes").prop('checked', false);
				}, 1000);
            }
    } );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table.buttons().container().insertBefore( '#example');

    //- Ajouter un bouton pour le filre avancé -//
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>');
    
    //- Afficher les filtres après clic sur le bouton filtre avancé -//
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
    });

$('#example').on('click', 'tr', function(e) {
    	
    	var dataselected = table.rows({selected:  true}).data();
		var data = table.row( this ).data();
		
		//alert(dmd);
        if(data){
            var dmd = data[0];  
		    var total = parseFloat("0.00");
	
            total = parseFloat(data[11]);
            var check = document.getElementById("checkbox_"+dmd);
            if (check.checked == true){
                check.checked = false;
            }else{
                check.checked = true;
            }
        }
    	/*for (var i=0; i < dataselected.length;i++){
        	//alert(dataselected[i][2]);
        	if(dmd == dataselected[i][2]){
            	total = total - parseFloat(dataselected[i][11]);
        	}else{
        		total = total + parseFloat(dataselected[i][11]);
            }
         }*/
    	
    	
    	//var span = document.getElementById("idtotal");
    	 //span.textContent = total;
    	 //sdocument.getElementById("idtotalselected").value =total.toFixed(2);
    	 
  	}
    );
    

} );

function selectAll(){
	var tables = $('.dataTable').DataTable()
	var cases = document.getElementById("trigger1-all-checkboxes");
    var nb_datarow = tables.rows().count();
    var allPages = tables.cells({filter: 'applied'}).nodes( );
	datarow = tables.rows({ page: 'all' });
    
    var nb_datarow = tables.rows().count();
       	var nb_datasearch = tables.rows({filter: 'applied'}).count();
       	if  (nb_datarow != nb_datasearch){
       		datarow = tables.rows({filter: 'applied', page: 'all'});
       	}
	var total = parseFloat("0.00");
	var dataselected = datarow.data();
	if (cases.checked == true){
       		datarow.select();
       		//datas = table.rows({selected:  true}).data();
       		//total = datas.column(13).data().sum().toFixed(2);
       		//alert(datarow.count());
       		for (var i=0; i < datarow.count() ;i++){
       			dmd = dataselected[i][0];
       		}
       		
       		$(allPages).find('input[type="checkbox"]').prop('checked', true);
       		$(this).toggleClass('allChecked');

       		
       		
       		//alert(total);		
       	}else{
       		datarow.deselect();
       		
       		
       		$(allPages).find('input[type="checkbox"]').prop('checked', false);
       		$(this).toggleClass('allChecked');
       		
       		
       	}
	
	
	/*var span = document.getElementById("idtotal");
    	 span.textContent = total;
    	 document.getElementById("idtotalselected").value =total;*/
}
</script>
<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>