<?php $this->load->view('header'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?php echo trans('statistic'); ?>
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
                <li class="active"><a href="<?php echo site_url("statistiques/verification/10-pourcent"); ?>" data-toggle="tab"><?php echo trans('verification_10_pourcent'); ?></a></li>
				<li><a href="<?php echo site_url("statistiques/verification/100-pourcent"); ?>" data-toggle="tab1"><?php echo trans('verification_100_pourcent'); ?></a></li>
                <li><a href="<?php echo site_url("statistiques/verification/saisie-date-paiement"); ?>" data-toggle="tab2"><?php echo trans('verification_payment_input_date'); ?></a></li>
                <!-- fiche 041 -->
                <li><a href="<?php echo site_url("statistiques/validationLabo"); ?>" data-toggle="tab2"><?php echo trans('statistique_valid_labo'); ?></a></li>
            </ul>
            <?php $this->load->view("components/stat/table", [
                "stats" => $stats, 
                "user_role" => $user_role, 
                "verification_dates" => $verification_dates, 
                "month" => $month, 
                "year" => $year,
                "months" => $months,
                "is_validator" => true
            ]); ?>
        </div>
		</div>
            </div>
        </div>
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
        if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
        else { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
    }

    //- Option du datatable -//
    var table = $('#example').DataTable( {
        scrollX: true,
        lengthChange: false,
		pageLength: 50,
        buttons: ['excel', 'pdf'],
        buttons: [
            { extend: 'excelHtml5', exportOptions: { columns: [ 2, 3,4,5,6,7,8,9,10,11, 12, 13], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3,4,5,6,7,8,9,10,11, 12, 13], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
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
            columns:[2,3,4,5,6,7, 8, 9, 10, 11, 12, 13]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () { var api = this.api(); $( api.table().footer() ).html( '<tr><td colspan="7">'+ api.column( 5, {page:'current'} ).data().sum() ) +'</td></tr>' ; update_count(); pagination_label(); },
        columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [0,5,6] }, { type:"num" , targets: 1 }]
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
    	 if(span){
    	     span.textContent = total;
    	 }
    	 var input = document.getElementById("idtotalselected");
    	 if(input){
    	     input.value = total.toFixed(2);
    	 }
    	 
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
    if(span){
        span.textContent = total;
    }
    
    var input = document.getElementById("idtotalselected");
    if(input){
        input.value = total.toFixed(2);
    }
}
</script>
<script type="module" src="<?php echo site_url('assets/js/domain/stat/index.js'); ?>"></script>
<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>