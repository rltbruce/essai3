<?php $this->load->view('header'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?php echo trans('connexion'); ?>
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
                <li ><a href="<?php echo site_url("dashboard/user_account"); ?>" ><?php echo trans('manage_user_account'); ?></a></li>
				<li class="active"><a href="<?php echo site_url("dashboard/nombre_connexion"); ?>" ><?php echo trans('Connexion'); ?></a></li>
            </ul>
			<div class="tab-content">
                <div class="tab-pane <?php if(in_array($user_role, ["administrator"])){ echo "active"; } ?>" id="tab_1">
                    
                    <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">
                    <form id="global-checkboxes-form" method="post" action="">
						<input type="submit" id="Idform_submit" value="submit"class="hide"/>	
                        <div class="form-group">
                                
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
                                <thead>
                                <tr style="background-color:darkmagenta;">
                                    <th colspan="4" style="background-color:darkmagenta;font-size:16;color:darkmagenta;text-align:right;"></th>
                                    <th style="background-color:darkmagenta;font-size:16;color:darkmagenta;text-align:right;">
                                        <label style="background-color:darkmagenta;font-size:16;color:white;"><?php echo trans('mois_annee_connexion'); ?></label>   
                                    </th>
                                    <th colspan="6" style="background-color:darkmagenta;font-size:16;color:darkmagenta;">
                                        
                                        <?php
                                            $months = array('01','02','03','04','05','06','07','08','09','10','11','12');
                                            ?>
                                            
                                            <select name="mois" id="mois" style="height: 25px;" required >
                                            <?php foreach ($months as $index => $name) { ?>
                                            <option value="<?php echo $index +1; ?>" <?php if ($index +1 == $selection["m"]){echo "selected"; } ?>>
                                            <?php 
                                                if ($name =='01') echo trans('janv'); 
                                                elseif ($name=='02') echo trans('fev'); 
                                                elseif ($name=='03') echo trans('mars'); 
                                                elseif ($name=='04') echo trans('avr');
                                                elseif ($name=='05') echo trans('mai');
                                                elseif ($name=='06') echo trans('juin');
                                                elseif ($name=='07') echo trans('juil');
                                                elseif ($name=='08') echo trans('aout');
                                                elseif ($name=='09') echo trans('sept');
                                                elseif ($name=='10') echo trans('oct');
                                                elseif ($name=='11') echo trans('nov');
                                                elseif ($name=='12') echo trans('dec');
                                                ?> </option>
                                            <?php } ?>
                                            </select>
                                            
                                             
                                            <?php
                                            // Variable qui ajoutera l'attribut selected de la liste déroulante
                                            $selected = '';
                                            
                                            // Parcours du tableau
                                            echo '<select name="annees" style="height: 25px;">',"\n";
                                            for($i=2010; $i<=2040; $i++)
                                            {
                                                // L'année est-elle l'année courante ?
                                                
                                                if($i == $selection["an"])
                                                {
                                                $selected = ' selected="selected"';
                                                }
                                                // Affichage de la ligne
                                                echo "\t",'<option value="', $i ,'"', $selected ,'>', $i ,'</option>',"\n";
                                                // Remise à zéro de $selected
                                                $selected='';
                                            }
                                            echo '</select>',"\n";
                                            ?>
                                            <button type="submit" onChange="javascript:document.getElementById('Idform_submit').click();">OK</button>

                                        </th>
                                </tr>


                                    <tr>
                                        <th>
                                            <input type="checkbox" id="trigger-all-checkboxes" />
                                        </th>
                                        <th align="center">
                                            <?php echo trans('tous'); ?><input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
                                        <th>
                                            <?php echo trans('tab_patient_title'); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('role'); ?>
                                        </th>
					<th>

                                           <?php echo trans('type') ?>

                                        </th>
                                        <th>
                                            <?php echo trans('nb_connexion'); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('mois'); ?>
                                        </th>
											
                                        <th>
                                            <?php echo trans('annee'); ?> 
                                        </th>
                                        <!-- <th class="text-center" colspanxxx="<!?php echo 2; ?>">
										<?php echo trans('action'); ?>
									</th> -->
                                    </tr>
                                </thead>

								<tbody>
                                    <?php foreach($nb_connexion as $connex): ?>
                                          
                                        <tr>
											<td>
											    <input type="checkbox" class="checkboxes" name="checkbox[]" value="<!-?php echo $mods->id; ?>" />
											</td>
											<td>
                                        
                                            </td>
											<td>
                                                <?php 
                                                    echo $connex['name']." ".$connex['username'];									
											    ?>
											</td>
                                            <td>

                                                <?php if ($connex['role']=='administrator') echo trans('administrator');  

                                                     elseif ($connex['role']=='checker') echo trans('verificator');

                                                    elseif ($connex['role']=='validator') echo trans('validator');  

                                                    elseif ($connex['role']=='patients') echo "Patient";

                                                    elseif ($connex['role'] =='labo') echo "Labo";

                                                    ?>

                                        </td>
					<td>

                                                <?php if ($connex['type']=='P') echo "Patient";  

                                                     elseif ($connex['type']=='T') echo trans('Prestataire');

                                                     elseif ($connex['type']=='L') echo "Labo";

                                                     elseif ($connex['type']=='H') echo "Pharma";

                                                     elseif ($connex['type']=='C') echo utf8_encode(trans('Centre_investigation'));

                                                ?>

                                        </td>
											<td>
                                                <a href="<?php echo site_url('dashboard/historiqueConnexion/?month='.$connex['month'].'&annee='.$connex['year'].'&id_user='.$connex['id_user']); ?>"class="">
                                                <?php echo $connex['login_count']; ?>
                                               
                                            </td>
                                            <td>
                                                <?php
                                                        //affichage mois par défaut
                                                        if ($connex['month'] =='') 
                                                        if (date('m') =='01') echo trans('janv'); 
                                                        elseif (date('m')=='02') echo trans('fev'); 
                                                        elseif (date('m')=='03') echo trans('mars'); 
                                                        elseif (date('m')=='04') echo trans('avr');
                                                        elseif (date('m')=='05') echo trans('mai');
                                                        elseif (date('m')=='06') echo trans('juin');
                                                        elseif (date('m')=='07') echo trans('juil');
                                                        elseif (date('m')=='08') echo trans('aout');
                                                        elseif (date('m')=='09') echo trans('sept');
                                                        elseif (date('m')=='10') echo trans('oct');
                                                        elseif (date('m')=='11') echo trans('nov');
                                                        elseif (date('m')=='12') echo trans('dec');
                                                        //affichage mois selon la valeur séléctionné
                                                        if (($connex['month'] =='1')) echo trans('janv'); 
                                                        elseif (($connex['month'] =='2')) echo trans('fev'); 
                                                        elseif (($connex['month'] =='3')) echo trans('mars'); 
                                                        elseif (($connex['month'] =='4')) echo trans('avr');
                                                        elseif (($connex['month'] =='5')) echo trans('mai');
                                                        elseif (($connex['month'] =='6')) echo trans('juin');
                                                        elseif (($connex['month'] =='7')) echo trans('juil');
                                                        elseif (($connex['month'] =='8')) echo trans('aout');
                                                        elseif (($connex['month'] =='9')) echo trans('sept');
                                                        elseif (($connex['month'] =='10')) echo trans('oct');
                                                        elseif (($connex['month'] =='11')) echo trans('nov');
                                                        elseif (($connex['month'] =='12')) echo trans('dec');
                                                ?>
                                            </td>
											<td>
                                                <?php  if (($connex['month'] =='')) echo date('Y');
                                                    else echo $connex['year']; ?>
                                            </td>
                                            <!-- <td>
										<a class="btn btn-block btn-primary btn-sm" href="< ?php echo site_url('demandes/valider/' . $dem->id); ?>">
											<i class="fa fa-edit"></i>
											<?php echo trans('voir'); ?>
										</a>
									</td> -->
                                        </tr>
                                    <?php endforeach; ?>
								</tbody>
							</table>
                            <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
							<input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
                        </form>
                    </div>
                    </div>
                </div>
		    </div>
        </div>
    </section>
</div>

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
        if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_user'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('user_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
        else { $('.dataTables_info').html('<?php echo trans('all_user'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('user_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
    }

    //- Option du datatable -//
    var table = $('#example').DataTable( {
        lengthChange: false,
		pageLength: 50,
        buttons: ['excel', 'pdf'],
        buttons: [
            { extend: 'excelHtml5', exportOptions: { columns: [ 2, 3,4,5,6,7], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3,4,5,6,7] }, orientation: 'portrait'},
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
            columns:[2, 3,4,5,6,7]
        },
        language: {
"paginate": {
        "next":       "<?php echo trans('prev') ?>",
        "previous":   "<?php echo trans('next') ?>"
    },

"infoFiltered": "(<?php echo trans('from_entries') ?> _MAX_ <?php echo trans('total_entries') ?>)",
select: {
rows: {
_: "%d <?php echo trans('selected_rows') ?>"
}
},
"lengthMenu": "<?php echo trans('display') ?> _MENU_ <?php echo trans('entries') ?>", 

    sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () {
            var api = this.api();
            $( api.table().footer() ).html( '<tr><td colspan="4">'+ api.column( 2, {page:'current'} ).data().sum().toFixed(2) ) +'</td></tr>' ; 
            update_count(); 
            pagination_label(); 
	    },        
    columnDefs: [ { visible: false , targets : 0 }, { type:"num" , targets: 1 }]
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
		var dmd = data[2];
		//alert(dmd);
		var total = parseFloat("0.00");
	
		total = parseFloat(data[11]);
		
    	for (var i=0; i < dataselected.length;i++){
        	//alert(dataselected[i][2]);
        	if(dmd == dataselected[i][2]){
            	total = total - parseFloat(dataselected[i][11]);
        	}else{
        		total = total + parseFloat(dataselected[i][11]);
            }
         }
    	
    	
    	var span = document.getElementById("idtotal");
    	 span.textContent = total;
    	 document.getElementById("idtotalselected").value =total.toFixed(2);
    	 
  	}
    );
    

} );

function selectAll(){
	var tables = $('.dataTable').DataTable()
	var cases = document.getElementById("trigger1-all-checkboxes");

	
	var total = parseFloat("0.00");
	
	if (cases.checked == true){

		
		tables.rows().select();
		total = tables.column(11).data().sum();
	}else{
		tables.rows().deselect();
		
		
	}
	
	
	var span = document.getElementById("idtotal");
    	 span.textContent = total;
    	 document.getElementById("idtotalselected").value =total;
}
</script>


<?php $this->load->view('footer'); ?>