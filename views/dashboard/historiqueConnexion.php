<?php $this->load->view('header'); ?>
<!-- Content Wrapper. Contains page content -->
 <style>
        /* Réduire la taille de la police de la date dans l'input */
        #calendar {
            font-size: 12px; /* Vous pouvez ajuster cette valeur selon vos besoins */
            padding: 5px; /* Ajuste le padding pour que le texte tienne mieux */
        }
    </style>
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard'); ?>
            <!--?php if ($this->session->flashdata("status_msg") != null){
                echo "<span style='color:green;'>" . json_encode($this->session->flashdata("status_msg")). "</span>"; 
            }?-->
        </h1>
    </section>
    <!-- Debut Main content -->
    <section class="content">
		<!-- Debut Custom Tabs -->
        <div class="nav-tabs-custom">
			<!-- User role -->
			<?php $user_role = $user["role"]; ?>
            <!-- End User role -->

            <!-- Navigation -->
            <?php $this->load->view("dashboard/navigation"); ?>
            <!-- End Navigation -->
			<!--ul class="nav nav-tabs">
				<li class="active"><a href="<?php echo site_url("baremekm/baremekmcoefficient"); ?>"><?php echo trans('baremekmcoefficient'); ?></a></li>
                <li><a href="<?php echo site_url("baremekm/baremekmcv"); ?>" ><?php echo trans('baremekmcv'); ?></a></li>
            </ul-->
			<div class="tab-content">
				<div class="tab-pane <?php if(in_array($user_role, ["administrator"])){ echo "active"; } ?>" id="tab">
                	<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                    	<?php $this->load->view("dashboard/form-control"); ?>
						<div style="margin-top:-10px; margin-bottom:10px;">
                        	<a class="btn btn-primary btn-sm" href="<?php echo site_url("baremekm/createbaremekmcoefficient"); ?>"><i class="fa fa-plus"></i>&nbsp;&nbsp; <?php echo trans('create'); ?></a>
                    	</div>
						<form id="global-checkboxes-form" method="post" action="">
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
								
								<thead>
									<tr style="background-color:darkmagenta;">
										<th colspan="1" style="background-color:darkmagenta;font-size:16;color:white"></th>
										<th colspan="1" style="background-color:darkmagenta;font-size:16;color:darkmagenta;">
											<div  class="input-group-addon" style="display: flex; align-items: center;width:240px">
												
												<i class="fa fa-calendar" style="font-size: 14px; padding: 6px; border: 1px solid #ccc; border-radius: 4px;"></i>
													<input type="text" id="calendar" class="form-control" 
															placeholder="Sélectionnez une date" 
															style="font-size: 14px; padding: 6px; width: 200px;">
												
											</div>
										</th>
										<th colspan="4" style="background-color:darkmagenta;font-size:16;color:white"></th>
									</tr>
									<tr>
										<!-- <th>
                                            
                                        </th> -->
										<th>
                                            <?php echo trans('label_mail'); ?>
                                        </th>
                                            <th>
                                                <?php echo trans('label_Ip'); ?>
                                        </th>
                                            <th>
                                                <?php echo trans('label_Agent'); ?>
                                        </th>
                                            <th>
                                                <?php echo trans('label_Statu_connex'); ?>
                                        </th>
                                            <th>
                                                <?php echo trans('label_PRS'); ?>
                                        </th>
                                            <th>
                                                <?php echo trans('label_date_connex'); ?>
                                        </th>
									</tr>
								</thead>
								<tbody>
									<?php foreach($date_conx as $value){ ?>
										<tr>
											<!-- <td align="center">
                                                <input   type="checkbox" class="checkboxes" id="checkbox_<?php echo $value->id; ?>" name="checkbox[]" value="<?php echo $value->id; ?>"/>                                            
											</td> -->
											<td>
                                                <?php echo $value->email;?>
                                            </td>
											<td>
                                                <?php echo $value->ip_address;?>
                                            </td>
											<td>
                                                <?php echo $value->user_agent;?>
                                            </td>
											<td>
                                                <?php echo $value->status;?>
                                            </td>
											<td>
                                                <?php echo $value->utilisateur_prs;?>
                                            </td>
											<td>
                                                <?php echo date('d/m/Y H:i:s', strtotime($value->date)); ?>
                                            </td>
										</tr>
										
									<?php } ?>
								</tbody>
								<tfoot>
								</tfoot>
							</table>							
						</form>
					</div>
				</div>
			</div>
		</div>
		<!-- Fin Custom Tabs -->
	</section>
	<!-- Debut Main content -->
	<a id="dowload_excel_budget" href="" download="" style="display:none;"></a>
</div>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
<script type="text/javascript">

    $(document).ready(function() {		
		var usr = $('#usr-role').text() ;
		//- Modifier libellé pagination -//
		function pagination_label() { 
			$('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
			$('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found_standart'); ?>');
			var info = $('.dataTables_info').text();
			var infos = info.split(" ");
			var nb_infos = infos.length ;
			if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_connexion'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('connexion_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
			else { $('.dataTables_info').html('<?php echo trans('all_connexion'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('connexion_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
		}
		var tbl = $('#example');
		//- Option du datatable -//
		var table = $('#example').DataTable( {
		
			lengthChange: false,
			pageLength: 30,
			buttons: ['excel', 'pdf'],
			buttons: [{ extend: 'excel', exportOptions: { columns: [ 0, 1, 2, 3, 4, 5],modifier: {
                    order: 'current',
                    page: 'all',
                } }, orientation: 'landscape', pageSize: 'LEGAL'
			},{ extend: 'pdfHtml5', exportOptions: { columns: [ 0, 1, 2, 3, 4, 5],modifier: {
                    order: 'current',
                    page: 'all',
                } }, orientation: 'landscape', pageSize: 'LEGAL'
			},'colvis'],
			select:true,
			select: {
				style: 'multi'
			},
			searchHighlight: true,
			searchPane: {
				container: '.searchPanes',
				threshold: 0,
				columns:[0, 1, 2, 3, 4, 5]
			},
			language: {
                select: {
                rows: {
                _: "%d <?php echo trans('selected_rows'); ?>"
                }
            },
"lengthMenu": "<?php echo trans('display'); ?> _MENU_ <?php echo trans('entries'); ?>",  sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
			paging : true,
			drawCallback: function () { 
				var api = this.api(); 
				pagination_label(); 
			},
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

		//- Selection ligne après clic -//
		$('#example').on('click', 'tr', function(e) {
			
			var dataselected = table.rows({selected:  true}).data();
			var data = table.row( this ).data();
			if (data) {
				var dmd = data[0];
				var id=dmd.split("\"");
				//console.log(d);
				var check = document.getElementById(id[5]);
		
				if (check.checked == true){
					check.checked = false;
				}else{
					check.checked = true;
				}
				
			}
			
		});
		
	} );

	//- Selection toutes les ligne après clic sur case à cocher toutes-//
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
		
	}
	function myFunction () {
		
	}
	function confirmationSuppression(){
		var message = "Etes-vous sûr de vouloir supprimer?"
		var resu = confirm(message);
		console.log(resu);
		return resu;
	}


	// Initialiser le datepicker lorsque le document est prêt
        $(document).ready(function() {
            $('#calendar').datepicker({
                format: 'dd/mm/yyyy',  // Format de la date
                autoclose: true,  // Fermer le calendrier après sélection
                todayBtn: 'false' // Bouton pour sélectionner la date du jour
            });
        });
		document.addEventListener("DOMContentLoaded", function() {
        var today = new Date();
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0'); // Les mois commencent à 0
        var yyyy = today.getFullYear();
        
        // Format de la date: 'yyyy-mm-dd'
        today = dd + '/' + mm + '/' + yyyy;
        
        // Affecter la date d'aujourd'hui au champ input
        document.getElementById('calendar').value = today;
    });


	// Événement lorsque la date est changée
        $('#calendar').on('change', function() {
            var selectedDate = $(this).val(); // Récupère la date sélectionnée dans le format 'dd/mm/yyyy'
            fetchLogsForDate(selectedDate);  // Appelle la fonction AJAX pour récupérer les logs de la date sélectionnée
        });
		// Fonction AJAX pour récupérer les logs de la date sélectionnée
        function fetchLogsForDate(date) {
    $.ajax({
        url: "<?php echo site_url('Historiqueconnexion/fetch_logs_by_date'); ?>", // URL de l'action dans le contrôleur
        type: "POST",
        data: {date: date},  // Envoie la date sélectionnée
        success: function(response) {
            // Remplacer les anciennes données par celles de la nouvelle date
            var logs = JSON.parse(response);  // Les logs récupérés au format JSON

            // Réinitialiser le DataTable
            var table = $('#example').DataTable();
            table.clear();  // Vide les anciennes données

				// Ajouter les nouvelles lignes au DataTable
				if (logs.length === 0) {
                // Si aucun log n'est trouvé, afficher une ligne indiquant qu'aucune donnée n'a été trouvée
                table.row.add([
                    '',  // Cellule unique pour afficher le message
                    '', '<?php echo trans('no_request_found_standart'); ?>', '', '', ''  // Laisser les autres colonnes vides
                ]).draw(false);
            } else {logs.forEach(function(log) {
				var formattedDate = formatDate(log.date);
					table.row.add([
						log.email,           // Email
						log.ip_address,      // IP Address
						log.user_agent,      // User-Agent
						log.status,          // Status
						log.utilisateur_prs, // Utilisateur PRS
						formattedDate        // Date
					]).draw(false);  // Dessiner la ligne sans réinitialiser la pagination
				});
			}
		},
        error: function() {
            alert('Erreur lors de la récupération des logs.');
        }
    });
}
// Fonction pour formater la date
function formatDate(date) {
    var dateParts = date.split(' '); // Séparer la date de l'heure
    var dateStr = dateParts[0]; // Date sous forme 'Y-m-d'
    var timeStr = dateParts[1]; // Heure sous forme 'H:i:s'
    
    var dateParts = dateStr.split('-'); // Séparer l'année, le mois et le jour
    var formattedDate = dateParts[2] + '/' + dateParts[1] + '/' + dateParts[0] + ' ' + timeStr;
    
    return formattedDate; // Retourner la date au format 'd/m/Y H:i:s'
}

</script>
<?php $this->load->view('footer'); ?>