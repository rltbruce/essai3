<?php $this->load->view('header'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard'); ?>
            <?php if ($this->session->flashdata("status_msg") != null){
                echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; 
            }?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom">
            <!-- User role -->
            <?php $user_role = $user["role"]; ?>
            <!-- End User role -->
            
            <!-- Navigation -->
            <?php $this->load->view("dashboard/navigation"); ?>
            <!-- End Navigation -->


            <div class="tab-content">
                <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator", "labo"])){ echo "active"; } ?>" id="tab_1">
                    <!-- /.box-header -->
                     <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">
                        <!-- Form control -->
                        <?php $this->load->view("dashboard/form-control"); ?>
                        <!-- End Form control -->
						
						<!-- Multiple checkbox -->
						<!-- End Multiple checkbox -->
						<form id="global-checkboxes-form" method="post" action="">
						<input type="submit" id="Idform_submit" value="submit"class="hide"/>
                                                    <?php
							if($user_role != "labo")
							{
								$this->load->view("dashboard/multiple-checkbox");
							}
                                                    ?>
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
							<thead>
							<tr>
							<td colspan="7"></td>
							
								<td colspan="5">
								<label style="width: 80%;text-align: center;" ><?php echo utf8_encode("Veuillez choisir l'étude à rembourser");?><span style="color:red;">*</span></label>
                                                     
                        									<select name="codeEtude" required onChange="javascript:document.getElementById('Idform_submit').click();">
                        									<option value=""  ><?php  echo utf8_encode("Code étude - Nom de l'étude - Laboratoire");?></option>
                        									<?php
                        							
                        								        foreach($etudes as $key => $value)
                        								        {
                        									?>
                        										<option value="<?php echo $value["id"]; ?>"><?php echo $value["code"].'  -  '.$value["nomEtude"].'  -  '.$value["labo"]; ?></option>
                        									<?php
                        								        }
                        							         ?>
                        								</select>
								</td>
								<td colspan="7"></td>
							</tr>
								<tr>
									<!-- 1 -->
									 <th><div style="display : none ;"><input type="checkbox" id="trigger-all-checkboxes" /></div></th>
									<th align="center">Tous<input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
                                        <!-- 1 prime -->
									<th><?php echo trans('num_demand'); ?></th>
									<!-- 2 -->
									<th>
										<!--?php filter_like_excel("Etude", "code", "codeEtude", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('study'); ?>
									</th>
									<!-- 3 -->
									
									<?php if(!in_array($user_role, ["labo"]))
                                         { ?>
									<th>
                                            <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo trans('demandeur' ); ?>
                                    </th>
									<th>
                                            <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo trans('patient' ); ?> 
                                    </th>
										 <?php  } ?>
									<th>
                                        <!--?php filter_like_excel("Initiales", "initialesPatient", "initialesPatient", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('initials'); ?>
									</th>
									<!-- 4 -->
									<th>
										<!--?php filter_like_excel("NÂ° Patient", "noPatient", "noPatient", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('num_patient'); ?>
									</th>
									<!-- 5 -->
									<th>
										<!--?php filter_like_excel("NÂ° Centre", "noCentre", "noCentre", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('num_center'); ?>
									</th>
									<!-- 6 -->
									<?php if(!in_array($user_role, ["labo"]))
                                         { ?>
									<th>
                                            <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo utf8_encode (trans('beneficiaire' )); ?>
                                        </th>
                                        <?php  } ?>
									<!-- 7 -->
									<th>
										<!--?php filter_like_excel("Date de la visite", "date", "date", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('date_visit'); ?>
									</th>
									<!-- 8 -->
                                    <th>
										<!--?php filter_like_excel("Nature de la dÃ©pense", "nature", "nature", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('nature_of_expense'); ?>
									</th>
									<!-- 9 -->
                                    
									<!-- 10 -->
                                    <th>
										<!--?php filter_like_excel("Montant", "cout", "cout", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('amount')." (". str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ; ?>
									</th>
									<!-- 11 -->
                                    <th>
										<!--?php filter_like_excel("Statut", "statut", "statut", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('status'); ?>
									</th>
									<!-- 12 -->
                                    <th>
										<!--?php filter_like_excel("Date de rÃ©ception", "dateReception", "dateReception", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('creation_date'); ?>
									</th>
									<!-- 13 -->
									<th>
										<!--?php filter_like_excel("Date de validation", "dateTreatment", "dateTreatment", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('validation_date');?> labo
									</th>
									<th>
										<!--?php filter_like_excel("Date de validation", "dateTreatment", "dateTreatment", $validated_ps_demands, $all_demands); ?-->
										<?php echo trans('RIB');?> labo
									</th>
									<th ><?php echo trans('num_fact'); ?></th>
									<!-- 14 -->
									<!--th class="text-center" colspan="<?php //echo (in_array($user_role,["checker","administrator"]))?3:2; ?>"-->
									<th class="text-center" colspanxxx="<!?php echo 2; ?>">
										<?php echo trans('action'); ?>
									</th>

									<!--<th>Etude <?php sort_icon("code"); ?></th>-->
									<!--<th>Initiales <?php sort_icon("initialesPatient"); ?></th>-->
									<!--<th>NÂ° Patient <?php sort_icon("noPatient"); ?></th>-->
									<!--<th>NÂ° Centre <?php sort_icon("noCentre"); ?></th>-->
									<!--<th>Patient <?php sort_icon("nom"); ?></th>-->
									<!--<th>Date de la visite <?php sort_icon("date"); ?></th>-->
									<!--<th>Nature de la dÃ©pense <?php sort_icon("nature"); ?></th>-->
									<!--<th>Montant <?php sort_icon("cout"); ?></th>-->
									<!--<th>Statut</th>-->
									<!--<th>Date de rÃ©ception</th>-->
									<!--<th>Date de validation</th>-->
									<!--<th class="text-center" colspan="2">Action</th>-->
								</tr>
								</thead>
								<tbody>
								
								<?php 
                                                                $arr_montant = array();
                                                                if(!empty($validated_labo_demands)) : foreach($validated_labo_demands as $dem): 
                                                                    array_push($arr_montant, $dem->cout);
                                                                ?>

								<?php
									if(isset($_GET["query"]))
									{
										$dem->codeEtude = highlight($dem->codeEtude, $_GET["query"]);
										$dem->initialesPatient = highlight($dem->initialesPatient, $_GET["query"]);
										$dem->noPatient = highlight($dem->noPatient, $_GET["query"]);
										$dem->noCentre = highlight($dem->noCentre, $_GET["query"]);
										$dem->nom = highlight($dem->nom, $_GET["query"]);
										$dem->prenom = highlight($dem->prenom, $_GET["query"]);
										$date = highlight($dem->date, $_GET["query"]);
										$dem->nature = highlight($dem->nature, $_GET["query"]);
										$dem->cout = highlight($dem->cout, $_GET["query"]);
									}
								?>

								<tr>
									<!-- 1 -->
									<td><div style="display : none ;">
                                                <input type="checkbox" class="checkboxes" name="checkbox[]"
                                                       value="<?php echo $dem->id; ?>"/></div>
                                            </td>
                                            <!-- 1 prime -->
											<td>
                                                
                                            </td>
									<td>
										<?php echo $dem->id; ?>
									</td>
									<!-- 2 -->
									<td>
										<?php echo $dem->codeEtude; ?>
									</td>
									<!-- 3 -->
									
									 <?php
                                        if(!in_array($user_role, ["labo"]))
                                        { ?>
                                    <td>
                                        <?php echo $dem->nomDemandeur . ' ' . $dem->prenomDemandeur;?>
                                    </td>
									<td>
                                        <?php echo $dem->nom . ' ' . $dem->prenom;  ?>
                                    </td>
                                        <?php } ?>
									<td>
										<?php if ($dem->affiche_patient=='1'){
										      	 echo $dem->initialesPatient;
                                           }else{?>
										      
										      <span class="infobulle" aria-label="<?php echo trans("notify_extract");?>" ><?php echo $dem->initialesPatient; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa fa-eye-slash" style="color:darkmagenta;"></i></span>
                                            
										  <?php }?>
									</td>
									<!-- 4 -->
									<td>
										<?php echo $dem->noPatient; ?>
									</td>
									<!-- 5 -->
									<td>
										<?php echo $dem->noCentre; ?>
									</td>
									<!-- 6 -->
									<?php
                                        if(!in_array($user_role, ["labo"]))
                                        { ?>
                                    <td>
                                         <?php
                                               
                                                echo $dem->nomPaiement;
                                                ?>
                                    </td>
                                        <?php } ?>
									<!-- 7 -->
									<td>
										
										<?php 
										echo $dem->date;
                                        
                                        ?>
										
									</td>
									<!-- 8 -->
                                    <td>
										<?php echo trans($dem->nature); ?>
									</td>
									<!-- 9 -->
                                    
									<!-- 10 -->
                                    <td style="text-align:right;">
										<?php echo $dem->cout/*." (en euros TTC)"*/; ?>
									</td>
									<!-- 11 -->
                                    <td>
										<?php 
													
													if ($dem->statut=='CHECK_REQUEST') echo trans('CHECK_REQUEST');  
													 elseif ($dem->statut=='NEW') echo trans('NEW'); 
													 elseif ($dem->statut=='CORRECTED') echo trans('CORRECTED'); 
													 elseif ($dem->statut=='CHECKED') echo trans('CHECKED');
													 elseif ($dem->statut=='VALIDATED_PS') echo trans('VALIDATED_PS');
													 elseif ($dem->statut=='PENDING_LABO') echo trans('PENDING_LABO');
													 elseif ($dem->statut=='VALIDATED_LABO') echo trans('VALIDATED_LABO');
													 elseif ($dem->statut=='PAID') echo trans('PAID');
													 elseif ($dem->statut=='REJECTED') echo trans('REJECTED');  
													 ?>
									</td>
									<!-- 12 -->
                                    <td>
									<?php 
									
									
									echo $dem->dateReception;
									 
									?>
									</td>
									<!-- 13 -->
									<td>
										<?php echo $dem->date_valid_labo;?>
									</td>
									<td>
										<?php echo $dem->ribPaiement;?>
									</td>
									<td>
                                         <?php echo $dem->numero_cheque; ?>
                                    </td>
								<!-- 14 -->
									<td>
										
									</td>
                                                                        <?php /*if(in_array($user_role,["checker","administrator"])): ?>
									<td>
										<a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/relancer/' . $dem->id); ?>">
											<i class="fa fa-edit"></i> Relancer
										</a>
									</td>
                                                                        <?php endif;*/ ?>
								</tr>
								<?php endforeach; endif; ?>
                                                                <!--tr>
                                                                    <td colspan="8" style="text-align:right"><b>Total : </b></td>
                                                                    <td colspan="4" style="text-align:left"><b><!?php echo array_sum($arr_montant)." (en euros TTC)"; ?></b></td>
                                                                </tr-->
							</tbody>
							<tr>
                                   <td colspan="19" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
                                        
                                            <b><span id="idtotal">0.00</span>  <?php echo str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?></b></td>
                                  </tr>
                                  <?php 
							 $colplus = 0;
							 $colMontant=12;
							 if ($user_role == "checker"): 
							 $colplus = 0; 
							 elseif ($user_role == "labo"): 
							 $colplus = -6;
							 $colMontant = 9;
							 elseif ($user_role == "administrator"):
							 $colplus = 0;
							 elseif ($user_role == "validator"):
							 $colplus = 0;
							 endif;?>
							<tfoot>
								<tr>
									<?php for ($i = 0; $i < 19+$colplus; $i++) { echo "<td></td>";} ?>
								</tr>
							</tfoot>
							</table>
							
							<input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
                           <!--   <nav aria-label="Page navigation example mt-5">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php if($InfoPage["page"] <= 1){ echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] <= 1){ echo site_url("dashboard/checked/1"); } else { echo  site_url("dashboard/checked/". $InfoPage["prev"]); } ?>"><?php echo trans("previous"); ?></a>
                
        </li>

        <?php 
        $j=1;
        for($i = $InfoPage["page"]; $i <= $InfoPage["nbpage"]; $i++ ){ 
            
            if ($j <= 30){?>
        <li class="page-item <?php if($InfoPage["page"] == $i) {echo "active"; } ?>">
            <a class="page-link" href="<?php echo site_url("dashboard/checked/".$i);?>"> <?= $i; ?> </a>
        </li>
       
         <?php
         }
         $j++;
        }
        
        ?>

        <li class="page-item <?php if($InfoPage["page"] >= $InfoPage["nbpage"]) { echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] >= $InfoPage["nbpage"]){echo site_url("dashboard/checked/1"); } else {echo  site_url("dashboard/checked/". $InfoPage["next"]);} ?>"><?php echo trans("next"); ?></a>
        </li>
    </ul>
</nav>-->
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
<!-- Datatable by Frederic smartelia -->
<script type="text/javascript">

    $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
  /*  
  //- Ajout libelé et uniter de prix -//
    function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?> : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".trans ("in_euros").")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php echo $InfoPage["totalMontant"] . " (".trans('in_euros').")" ?></span>');}

	//- Modifier libellé pagination -//
  function pagination_label() { 
      
      $('.dataTables_paginate a.previous').html('');  
      $('.dataTables_paginate a.next').html('');
      
      $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
      $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong><?php echo $InfoPage["nbtotalpage"];?></strong> | <?php echo trans('demand_affiche'); ?> : <strong><?php echo $InfoPage["debut"];?></strong> <?php echo trans('jusqua'); ?> <strong><?php echo $InfoPage["fin"]?></strong>' ); 
      
  }
*/
//- Ajout libelé et uniter de prix -//
function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;">Sous Total : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php echo array_sum($arr_montant) . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}

//- Modifier libellé pagination -//
function pagination_label() { 
    $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
    $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
    var info = $('.dataTables_info').text();
    var infos = info.split(" ");
    var nb_infos = infos.length ;
    if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
    else { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
}
    //- Option du datatable -//
    var groupColumn = 9;
    var table = $('#example').DataTable( {
    	rowGroup: {
            startRender: null,
            endRender: function ( rows, group ) {
                var salaryAvg = rows
                    .data()
                    .pluck(12)
                    .reduce( function (a, b) {
                        return a + b.replace(/[^\d]/g, '')*1;
                    }, 0);
                salaryAvg = $.fn.dataTable.render.number(',', '.', 0, '$').display( salaryAvg );
 
               
 
                return $('<tr/>')
                    .append( '<td  colspan="6" style="background-color:darkmagenta;font-size:16;color:white"><b><?php echo utf8_encode(trans('beneficiaire'));?> : </b><i>'+group+'</i></td>' )
                    .append( '<td colspan="6" style="background-color:darkmagenta;font-size:16;color:white;  text-align:right"><?php echo trans('amount_of_expense').' '. str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?></td>' );
                	 .append( '<td class="'+group_assoc+'"  style="background-color:darkmagenta;font-size:16;color:white;  text-align:right"><b><span >'+salaryAvg+'</span></td><td colspan="5"style="background-color:darkmagenta;"></td>'
                	 .append( '<td  style="background-color:darkmagenta;font-size:16;color:white"> <a class="btn btn-block btn-primary btn-sm" href="#"><i class="fa fa-edit"></i>Rembourser</a></td></tr>' );
            },
            dataSrc: 9
        }
    	columnDefs: [ { type: 'date', 'targets': [15] } ],
    	lengthChange: false,
		pageLength: 50,
		buttons: ['pdf'],
        buttons: [
        	{ extend: 'excelHtml5',footer: true, exportOptions: { columns: ':visible', modifier: { selected: true } }}, 
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3,4,5,6,7,8,9,10,11,12,13,14,15],modifier: {
                order: 'current',
                page: 'all',
                selected: true,
            } }, orientation: 'landscape', pageSize: 'LEGAL'},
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
            
            columns:[3,6,7,8 ,9,16]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : false,
        ordering : true,
        drawCallback: function () { var api = this.api(); 
        var rows = api.rows( {page:'current'} ).nodes();
        var last=null;

        // Remove the formatting to get integer data for summation
        var intVal = function ( i ) {
        	return typeof i === 'string' ?
		          i.replace(/[\$,]/g, '')*1 :
		          typeof i === 'number' ?
			               i : 0;
        };

        total=[];
        
        j=1;
        
        api.column(groupColumn, {page:'current'} ).data().each( function ( group, i ) {
       // if(group!= '' && group!='?'){
       		group = group.toLowerCase();
           	group_assoc=group.replace(' ',"_");
            console.log(group_assoc);
            //alert(total[group_assoc]);
            if(typeof total[group_assoc] != 'undefined'){
            	total[group_assoc]=total[group_assoc]+intVal(api.column(12).data()[i]);
            	
            }else{
                    total[group_assoc]=intVal(api.column(12).data()[i]);
            }
            
            if (last !== group) {
            	
            	$(rows).eq( i ).before(
            			
                       // '<tr class="group"><td  colspan="6" style="background-color:darkmagenta;font-size:16;color:white"><b><?php echo utf8_encode(trans('beneficiaire'));?> : </b><i>'+group+'</i></td><td colspan="6" style="background-color:darkmagenta;font-size:16;color:white;  text-align:right"><?php echo trans('amount_of_expense').' '. str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?></td><td class="'+group_assoc+'"  style="background-color:darkmagenta;font-size:16;color:white;  text-align:right"><b><span id="idtotal_'+j+'">0.00</span></td><td colspan="6"style="background-color:darkmagenta;"></td></tr>'

                        '<tr class="group"><td  colspan="6" style="background-color:darkmagenta;font-size:16;color:white"><b><?php echo utf8_encode(trans('beneficiaire'));?> : </b><i>'+group+'</i></td><td colspan="6" style="background-color:darkmagenta;font-size:16;color:white;  text-align:right"></td><td class="'+group_assoc+'"  style="background-color:darkmagenta;font-size:16;color:white;  text-align:right"><b><span id="idtotal_'+j+'"></span></td><td colspan="6"style="background-color:darkmagenta;"></td></tr>'
                        
                         );
            	
    			last = group;
    			//alert(total[group_assoc]);
    			j=j+1;
            }
       // }
            } );
           c=1;
            for(var key in total) {
               // alert(total[key]);
                var span = document.getElementById("idtotal_"+c);
        	 	//span.textContent = total[key].toFixed(2);
                c=c+1;
            }  
           
            $( api.table().footer() ).html( '<tr><td colspan="19">'+ api.column( <?php echo $colMontant;?>, {page:'current'} ).data().sum().toFixed(2) ) +'</td></tr>' ; update_count(); pagination_label(); },
            columnDefs: [ { visible: true , targets : groupColumn }, { type : 'date-eu' , targets : [<?php echo 10+$colplus?>,<?php echo 14+$colplus?>,<?php echo 15+$colplus?>] }, { type:"num" , targets: 1 }],
            "order": [[ groupColumn, 'asc' ]],
            "displayLength": 25,
      
    }
         );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table.buttons().container().insertBefore( '#example');

  //- Ajouter un bouton pour le filre avancé -//
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_accolade'); ?></a>&nbsp;&nbsp;&nbsp;<span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg')?></i></b></span>' );
    
    //- Afficher les filtres après clic sur le bouton filtre avancé -// 
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
          
            
    });
    // Order by the grouping
    $('#example tbody').on( 'click', 'tr.group', function () {
        var currentOrder = table.order()[0];
      
		
        if ( currentOrder[0] === groupColumn && currentOrder[1] === 'asc' ) {
            table.order( [ groupColumn, 'desc' ] ).draw();
        }
        else {
            table.order( [ groupColumn, 'asc' ] ).draw();
        }


    } );
    
    $('#example').on('click', 'tr', function(e) {
    	
    	var dataselected = table.rows({selected:  true}).data();
		var data = table.row( this ).data();
		var dmd = data[2];
		//alert(dmd);
		var total = parseFloat("0.00");
	
		total = parseFloat(data[<?php echo $colMontant;?>]);
		
    	for (var i=0; i < dataselected.length;i++){
        	//alert(dataselected[i][2]);
        	if(dmd == dataselected[i][2]){
            	total = total - parseFloat(dataselected[i][<?php echo $colMontant;?>]);
        	}else{
        		total = total + parseFloat(dataselected[i][<?php echo $colMontant;?>]);
            }
         }
    	
    	
    	var span = document.getElementById("idtotal");
    	 span.textContent = total;
    	 document.getElementById("idtotalselected").value =total;
    	 
  	}
    );

   
	

} );
    

function selectAll(){
	var tables = $('.dataTable').DataTable()
	var cases = document.getElementById("trigger1-all-checkboxes");

	
	var total = parseFloat("0.00");
	
	if (cases.checked == true){

		
		tables.rows().select();
		total = tables.column(<?php echo $colMontant;?>).data().sum();
	}else{
		tables.rows().deselect();
		
		
	}
	
	
	var span = document.getElementById("idtotal");
    	 span.textContent = total;
    	 document.getElementById("idtotalselected").value =total;


}

</script>
<!-- End Datatable by Frederic smartelia -->

<?php $this->load->view('footer'); ?>