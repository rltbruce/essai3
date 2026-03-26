<?php $this->load->view('header'); ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>
                <?php echo trans('dashboard'); ?>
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
				<!-- fiche 109 -->
                    <div class="tab-pane <?php if (in_array($user_role, ["administrator", "checker", "validator", "labo", "administratorpseudo", "validatorpseudo", "checkerpseudo"])) {
                        echo "active";
                    } ?>" id="tab_1">
                        <!-- /.box-header -->
                    <!-- /modified by Samuel 07/09/2021 -->
                     <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                     <!--<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">-->
                            <!-- Form control -->
                            <?php $this->load->view("dashboard/form-control"); ?>
                            <!-- End Form control -->
							<form id="global-checkboxes-form" method="post" action="">
							 <?php
                            
								$this->load->view("dashboard/multiple-checkbox");
							?>
							<div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
                                <!--?php if ("labo" === $user_role): ?>-->
								<thead>
									<tr>
                                    <th><input type="checkbox" id="trigger-all-checkboxes" /></th>
									<th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
                                    <th> <?php echo trans('num_demand'); ?> </th>
                                        <th>
                                            
                                        <?php echo trans('study'); ?>
										</th>
										<?php
                                        if (!in_array($user_role, ["labo"])) { ?>
									<th>
                                            <?php echo trans('demandeur'); ?>
                                    </th>
									<th>
                                            
                                            <?php echo trans('patient'); ?> 
                                    </th>
                                        <?php } ?>
										<th>
                                        <?php echo trans('initials'); ?>
										</th>
                                        <th>
                                            <?php echo trans('num_patient'); ?>
										</th>

                                        <th>
                                           <?php echo trans('num_center'); ?>
										</th>
                                        <?php
                                        if (!in_array($user_role, ["labo"])) { ?>
                                         <th>
                                           <?php echo trans('beneficiary_category'); ?>
										</th>
                                         <th>
                                            <?php echo  trans('beneficiary_name'); ?>
                                        </th>
                                        <?php } ?>
										<!-- fiche 104 -->
										<th>
											<?php echo trans('type_visite'); ?>
										</th> 
										<!-- fiche 104 -->

                                        <th>
                                            <?php echo trans('date_visit'); ?>
										</th>

                                        <th>
                                            <?php echo trans('nature_of_expense'); ?>
										</th>

                                        <th>
                                            <?php echo trans('amount')." (". str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ; ?>
									
										</th>

                                        <th>
                                            <?php echo trans('status'); ?>
										</th>
										<th>
                                            <?php echo trans('creation_date'); ?>
										</th>

										<!-- fiche 109 -->
									<?php if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])): ?>
									<th>
										<?php echo trans('submission_date');?>
									</th>
									<th>
										<?php echo trans('date_of_raise');?> 
									</th>
									<th>
										<?php echo trans('validation_date');?> labo
									</th><?php endif; ?>
                                        <th>
                                            <?php echo trans('refund_date'); ?>
										</th>
										<!-- fiche 109 -->
                                        <?php if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])): ?>
									<th style="width: 75px;"><?php echo trans('commentary'). " Labo"; ?></th>
									<?php if(!in_array($user_role, ["labo"]))
                                        { ?>
									<th style="width: 75px;"><?php echo trans('commentary')." ". trans('payer'); ?></th>
									<?php }?>
									<?php endif; ?>
                                    
                                      <th style="width: 75px;"><?php echo trans('commentary_for_labo'); ?></th>
                                      <?php if(!in_array($user_role, ["labo"])){ ?>
                                    <th style="width: 40px"><?php echo trans('action'); ?></th>
                                    <?php } ?>


                                        <!--<th>Etude <?php sort_icon("code"); ?></th>-->
                                        <!--<th>Initiales <?php sort_icon("initialesPatient"); ?></th>-->
                                        <!--<th>N° Patient <?php sort_icon("noPatient"); ?></th>-->
                                        <!--<th>N° Centre <?php sort_icon("noCentre"); ?></th>-->
                                        <!--<th>Patient <?php sort_icon("nom"); ?></th>-->
                                        <!--<th>Date de la visite <?php sort_icon("date"); ?></th>-->
                                        <!--<th>Nature de la dépense <?php sort_icon("nature"); ?></th>-->
                                        <!--<th>Montant <?php sort_icon("cout"); ?></th>-->
                                        <!--<th>Statut</th>-->
                                        <!--<th>Date de réception</th>-->
                                        <!--<th>Date de refus</th>-->
                                        <!--<th style="width: 40px">Action</th>-->
                                    </tr>
                                <!--?php else: ?>-->
								</thead>
								<tbody>


                                <?php
                                $arr_montant = array();
                                if (!empty($rejected_demands)) : foreach ($rejected_demands as $dem):
                                    array_push($arr_montant, $dem->cout);
                                    ?>

                                    <?php
                                    if (isset($_GET["query"])) {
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
								<?php if (in_array($dem->idEtude, ["138", "155", "149","158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308","332","152","172","173","174","177","178","179","182","184","185","186","187","188","192","193","194","195","197","198","202","203","204","205","206","207","208","211","212","213","214","222","223","224","225","226","227","228","231","233","236","239","242","243","257","259","264","268","269","274","287","289","301","304","315","345","347","360"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165","187", "2492", "568", "1105"])) { ?>
                                <?php }else{ ?> 
									<tr>
                                        <td>
										<input type="checkbox" class="checkboxes" name="checkbox[]" value="<?php echo $dem->id; ?>" />
										</td>
										<td>
										
										</td>
											<?php $euros = "labo" === $user_role ? " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" : " (en euros TTC)" ?>
                                        <td>
											<?php echo $dem->id; ?>
										</td>
										<td>
                                            <?php echo $dem->codeEtude; ?>
                                        </td>
                                        <?php
                                        if (!in_array($user_role, ["labo"])) { ?>
											<!-- fiche 109 -->
											 <?php
												$fullnameDemandeur = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $dem->typeUser == "P")
													? pseudonymizeName($dem->nomDemandeur, $dem->prenomDemandeur) 
													: $dem->nomDemandeur . ' ' . $dem->prenomDemandeur;
											?>
											<td>
												<?php 
													echo $fullnameDemandeur; 
												?>
											</td>
											<!-- fiche 109 -->	
											<?php
												$fullnamePatient = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]))
													? pseudonymizeName($dem->nom, $dem->prenom)
													: $dem->nom . ' ' . $dem->prenom;
											?>
											<td>
												<?php echo $fullnamePatient; ?>
											</td>
                                        <?php
                                        } ?>
										<td>
											<?php 
										if($user_role == "labo") {
										    if ($dem->affiche_patient=='1'){
										      echo $dem->initialesPatient; 
                                            }
										}else{
										    if ($dem->affiche_patient=='1'){
										        echo $dem->initialesPatient;
										    }else{?>
										      
										      <span class="infobulle" aria-label="<?php echo trans("notify_extract");?>" ><?php echo $dem->initialesPatient; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa fa-eye-slash" style="color:darkmagenta;"></i></span>
                                            
										  <?php }
										}
										?>
										</td>
								
                                        <td>
                                            <?php echo $dem->noPatient; ?>
                                        </td>
                                        <td>
                                            <?php echo $dem->noCentre; ?>
                                        </td>
                                        <?php
                                        if (!in_array($user_role, ["labo"])) { ?>
											<td>
                                            	<?php echo $dem->beneficiary_category; ?>
                                        	</td>
										<?php
											$fullnameBeneficiar = (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $dem->typeUser != "T" && $dem->typePaiement == "PATIENT")
												? pseudonymizeBeneficiaryName($dem->nomPaiement)
												: $dem->nomPaiement;
										?>
										<td>
											<?php echo $fullnameBeneficiar; ?>
										</td>
                                        <?php } ?>
										<!-- fiche 104 -->
										<td style="float : center ;">
											<?php echo $dem->nomVisite; ?>
										</td>
										<!-- fiche 104 -->
                                        <td>
                                            <?php echo $dem->date; ?>
                                        </td>
                                        
                                        <td>
                                            <?php
                                                $nature = trans($dem->nature);
                                                $nature_GESRP = trans($dem->nature_GESRP);
                                                if($nature_GESRP != ""){
                                                    $nature = utf8_encode($nature_GESRP)." (GESRP)";
                                                }
                                                echo $nature ;
                                                ?>
                                                <?php  
                                                         if ($dem->accompagnateur == 1 ){?>
                                                        <span style="float : right ;" class="infobulle" aria-label="<?php echo trans("accompagnateur");?>" >&nbsp;&nbsp;&nbsp;&nbsp;<img 
     src="<?php echo site_url('assets/images/accompagnateur.png'); ?>"
     alt="Grapefruit slice atop a pile of other slices"></span>
                                                 
                                                        <?php  }?>
                                        </td>
                                        <td>
                                            <?php echo $dem->cout; ?>
                                        </td>
                                        <td>
                                        <?php 
                                        
                                        $quiARefuse ="Pharmaspecific";
                                        switch ($dem->role_refus) {
                                            
                                            case 'administrator':
                                                if (!in_array($user_role, ["patients", "labo"])){
                                                    $quiARefuse = $dem->nom_refus.' ('.trans('administrator').')';
                                                }
                                                break;
                                            case 'checker':
                                                if (!in_array($user_role, ["patients", "labo"])){
                                                    $quiARefuse = $dem->nom_refus.' ('.trans('verificator').')';
                                                }
                                                break;
                                                
                                            case 'validator':
                                                if (!in_array($user_role, ["patients", "labo"])){
                                                    $quiARefuse = $dem->nom_refus.' '.trans('validator').')';
                                                }
                                                break;
                                                
                                                
                                            case 'labo':
                                                
                                                $quiARefuse = $dem->nom_refus.' ('.$dem->role_refus.')';
                                                
                                                break;
                                        }
                                        
                                        echo trans('REJECTED').' '.trans('by').' '.$quiARefuse;
                                        
                                       
										?>
                                        </td>
										<td>
                                            <?php echo $dem->dateReception; ?>
                                        </td>
                                        <?php if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])): ?>
									<td>
										<?php 
										
										 echo $dem->date_envoi;
										 ?>
									</td>
									<td>
										<?php
                                                $ci = &get_instance();
												$ci->load->model('historiqueRelance');
												$mods = $ci->historiqueRelance->getHistoriqueRelanceById($dem->id);
												/* fiche 109 */
												if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])):
                                                foreach($mods as $rlc) : ?>
												<a href="<?php echo site_url('index.php/demandes/historiqueRelance/' . $dem->id); ?>"class="">
												<?php 
												echo '- '. $rlc->dtrelance .'</br>';
												endforeach;
												/* fiche 109 */
												elseif (in_array($user_role, ["validator", "validatorpseudo"])): 
												if (!empty($mods)) {
                                                    ?>
                                                    <a href="<?php echo site_url('index.php/demandes/historiqueRelance/' . $dem->id); ?>"
                                                       class="">
                                                        <?php
                                                        	echo $mods[0]->dtrelance
                                                        ?>
                                                    </a>
                                                <?php } ?>
											<?php endif; ?>
									</td>
									<td>
									<?php 
										
										 echo $dem->date_valid_labo;
										 ?>
									</td>
									<?php endif; ?>
								
                                <td>
                                 <?php 
										
										 echo $dem->date_refus;
										 ?>
                                </td>
								<!-- fiche 109 -->
								<?php if (in_array($user_role, ["administrator", "labo", "administratorpseudo"])): ?>
                                                <td class="no-highlight">
                                                	<textarea disabled name="validatorLaboComment" id="comment_validation" rows="5" cols="12" onchange="document.getElementById('Idcomment').value =this.value;"><?php echo   $dem->validatorLaboComment ?></textarea>
												</td>
											<?php if(!in_array($user_role, ["labo"]))
                                        { ?>
                                                <td class="no-highlight">
                                                	<textarea disabled name="validatorLaboComment" id="comment_validation" rows="5" cols="12" onchange="document.getElementById('Idcomment').value =this.value;"><?php echo   $dem->payerComment ?></textarea>
												</td>
												<?php }?>
											<?php endif; ?>
								<td>
                                         <?php echo $dem->forLaboComment; ?>
                                    </td>
                                    <?php if(!in_array($user_role, ["labo"])){ ?>
								<td>
									
                                        <?php $show = "labo" === $user_role ? trans('show') : 'Voir'; ?>
                                        <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/voir/' . $dem->id); ?>">
                                            <i class="fa fa-edit"></i> <?php echo trans('show'); ?> <?php echo (!empty($dem->verificatorComment) || !empty($dem->validatorComment) ||  !empty($dem->validatorLaboComment) ||  !empty($dem->payerComment))? "<span style='font-weight:bold!important;'>*</span>":"";  ?>
                                        </a>
                                </td>
								<?php } ?>
									</tr>
									<?php } ?>
									<?php endforeach; endif; ?>
								</tbody>
                                 <tr>
										<td colspan="24" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
										<b><span id="idtotal">0.00</span>  <?php echo str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?></b></td>
                                  </tr>
                                  <?php 
							 $colplus = 0;
							 $colCout = 13;
							 $colfiltre = 0;
							 /* fiche 109 */
							 if (in_array($user_role, [ "checker", "checkerpseudo"])):
							 $colplus = 1;
							 $pdf = "";
							 $colfiltre = "";
							 elseif ($user_role == "labo"): 
							 $colplus = 2;
							 $colCout = 10;
							 $colfiltre = "";
							 $pdf = "16,17";
							 /* fiche 109 */
							 elseif (in_array($user_role, [ "administrator", "administratorpseudo"])):
							 $colplus = 5;
							 $pdf = "16,17,18,19,20";
							 $colfiltre = "16,17,18";
							 /* fiche 109 */
							 elseif (in_array($user_role, [ "validator", "validatorpseudo"])):
							 $colplus = 1;
							 $pdf = "";
							 $colfiltre = "";
							 endif;?>
								<tfoot>
                                    <tr>
                                            <?php for ($i = 0; $i < 15+$colplus; $i++) { echo "<td></td>";} ?>
                                    </tr>
								</tfoot>
							</table>
							</div>
							<input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
                           

        
							</form>
                        <!-- /.box-body -->
						</div>
                        <div id="dialogeexportFile" style="display: none;" align="center"  >
							<p><?php echo trans("patienter"); ?></p>
						</div>
                    <!-- /.tab-pane -->
					</div>
                <!-- /.tab-content -->
				</div>
            <!-- nav-tabs-custom -->
			</div>
        </section>
	    <a id="dowload_excelRejected" href="" download="" style="display:none;"></a>
    </div>
<!-- Datatable by Frederic smartelia -->
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
<script type="text/javascript">

    $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
    var targ_date=[];
    var targ_centre = [];
	var targ_daterelance=[];
	/* fiche 109 */
    var user="<?php if (in_array($user_role, ["administrator", "administratorpseudo"])) {
                        echo "administrator";
            }elseif(in_array($user_role, ["labo"])){
                echo "labo";
            }else{
                echo "checker";
            } ?>";
	/* fiche 109 */
	if (user == "administrator" || user == "administratorpseudo") {
		targ_date=[10,14,15,17,18];
		targ_daterelance=16;
        targ_centre = [7,8];
    }else if(user=="labo"){
		targ_date=[7,11,12,14,15];
		targ_daterelance=13;
        targ_centre = [5,6];
    }else{
        targ_date=[10,14,15];
        targ_centre = [7,8];
    }
  //- Ajout libelé et uniter de prix -//// POUR LES NB LIGNE plus  de 100000
  /*  function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?> : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php echo $InfoPage["totalMontant"] . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}

	//- Modifier libellé pagination -//
  function pagination_label() { 
      
      $('.dataTables_paginate a.previous').html('');  
      $('.dataTables_paginate a.next').html('');
      
      $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
      $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong><?php echo $InfoPage["nbtotalpage"];?></strong> | <?php echo trans('demand_affiche'); ?> : <strong><?php echo $InfoPage["debut"];?></strong> <?php echo trans('jusqua'); ?> <strong><?php echo $InfoPage["fin"]?></strong>' ); 
      
  }*/
//- Ajout libelé et uniter de prix -// POUR LES NB LIGNE Moins  de 100000
  function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?>: </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php $total = (array_sum($arr_montant) == 0) ? '0' : number_format(array_sum($arr_montant), 2, '.', ''); echo $total . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}

  //- Modifier libell� pagination -//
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
    	stateSave: true,
    	lengthChange: true,
    	lengthMenu:  [ [10, 25, 50,100,250,500,1000,-1], [10, 25, 50,100,250,500,1000, "All"] ],
		pageLength: 50,
        buttons: ['excel', 'pdf'],
        buttons: [
            { //extend: 'excelHtml5', exportOptions: { columns: ':visible', modifier: { selected: true } }
            text: 'Excel',
                action: function () {
					/* fiche 109 */
					var user="<?php if (in_array($user_role, ["administrator", "administratorpseudo"])) {
                        		echo "administrator";
								}elseif(in_array($user_role, ["labo"])){
									echo "labo";

								/* fiche 109 */
								}elseif(in_array($user_role, ["checker", "checkerpseudo"])){
									echo "checker";
								}else{
									echo "validator";
								} ?>";
					var data_demande=[];
					var rowData = table.rows( { selected: true } ).data();
					/* fiche 109 */
					if (user=="validator"|| user == "validatorpseudo") {						
						for (var i=0; i < rowData.length;i++){
							var data_demande_current={};
						var cherch=rowData[i][6].search('span');
						var initialPatient = "";
						if (cherch==-1) {
								initialPatient=rowData[i][6];
						}else{
							var initialspan= rowData[i][6].split(/[<\>]/);
							var initial=initialspan[2].split('&');
							initialPatient=initial[0];
						}
						
						var cherch_benef=rowData[i][9].search('input');
						var benefPatient = "";
						if (cherch_benef==-1) {
								benefPatient=rowData[i][9];
						}else{
							var benefspan= rowData[i][9].split(/[<\>]/);                           
							var benef=benefspan[0].replace(/(\t)/g, '');
							benefPatient=benef;
						}
						data_demande_current= {'id': rowData[i][2],
												'codeEtude': rowData[i][3],
												'nomDemandeur': rowData[i][4],
												'nomPatient': rowData[i][5],
												'initialPatient': initialPatient,
												'numPatient':rowData[i][7],
												'numCentre': rowData[i][8],
												'nomBeneficiaire': benefPatient,
												/* fiche 104 */
												'typevisite': rowData[i][10],
												'dateVisite': rowData[i][11],
												'natureDepense': rowData[i][12],
												'montant': rowData[i][13],
												'statut': rowData[i][14],
												'creation_date': rowData[i][15],
												'date_dernier_statu': rowData[i][16],
												'attention_labo': rowData[i][17]
												/* fiche 104 */};

						data_demande.push(data_demande_current);
						}
					}else{
						if (user=="labo") {
							for (var i=0; i < rowData.length;i++){
								var data_demande_current={};
								var cherch=rowData[i][4].search('span');
								var initialPatient = "";
								if (cherch==-1) {
										initialPatient=rowData[i][4];
								}else{
									var initialspan= rowData[i][4].split(/[<\>]/);
									var initial=initialspan[2].split('&');
									initialPatient="";
								}
							/* fiche 104 */	
							//var commentL=rowData[i][16].split(/[<\>]/);
							var commentL=rowData[i][17].split(/[<\>]/);
							/* fiche 104 */
							var commentLabo=commentL[2];
							/* fiche 104 */
							//var da=rowData[i][13].split(/[<\>]/);
							var da=rowData[i][14].split(/[<\>]/);
							/* fiche 104 */
							var datearray=[]
							if (da) {
								da.forEach(function(item){
									var resultrelance = item.match("[0-9]{2}-[0-9]{2}-[0-9]{4} [0-9]{2}:[0-9]{2}:[0-9]{2}");
									if (resultrelance) {
										var dat=resultrelance[0];
										datearray.push(dat);
									}
								});
							}
									data_demande_current= {'id': rowData[i][2],
														'codeEtude': rowData[i][3],
														'initialPatient': initialPatient,
														'numPatient':rowData[i][5],
														'numCentre': rowData[i][6],
														/* fiche 104 */
														'typevisite': rowData[i][7],
														'dateVisite': rowData[i][8],
														'natureDepense': rowData[i][9],
														'montant': rowData[i][10],
														'statut': rowData[i][11],
														'creation_date': rowData[i][12],
														'date_soumission': rowData[i][13],
														'date_relance': datearray,
														'date_validation_labo': rowData[i][15],
														'date_dernier_statu': rowData[i][16],
														'commentaire_labo': commentLabo,
														'attention_labo': rowData[i][18]
														/* fiche 104 */};

								data_demande.push(data_demande_current);
							}
							/* fiche 109 */
						}else if(user == "checker" || user == "checkerpseudo"){
							for (var i=0; i < rowData.length;i++){
							var data_demande_current={};
						var cherch=rowData[i][6].search('span');
						var initialPatient = "";
						if (cherch==-1) {
								initialPatient=rowData[i][6];
						}else{
							var initialspan= rowData[i][6].split(/[<\>]/);
							var initial=initialspan[2].split('&');
							initialPatient=initial[0];
						}
						
						var cherch_benef=rowData[i][9].search('input');
						var benefPatient = "";
						if (cherch_benef==-1) {
								benefPatient=rowData[i][9];
						}else{
							var benefspan= rowData[i][9].split(/[<\>]/);                           
							var benef=benefspan[0].replace(/(\t)/g, '');
							benefPatient=benef;
						}
						/*var commentL=rowData[i][17].split(/[<\>]/);
						var commentLabo=commentL[2];*/
						
						/*var attention_l=rowData[i][19].split(/[<>]/);
						var attention_labo=attention_l[2];
						console.log(attention_labo);*/
							data_demande_current= {'id': rowData[i][2],
												'codeEtude': rowData[i][3],
												'nomDemandeur': rowData[i][4],
												'nomPatient': rowData[i][5],
												'initialPatient': initialPatient,
												'numPatient':rowData[i][7],
												'numCentre': rowData[i][8],
												'nomBeneficiaire': benefPatient,
												/* fiche 104 */
												'typevisite': rowData[i][10],
												'dateVisite': rowData[i][11],
												'natureDepense': rowData[i][12],
												'montant': rowData[i][13],
												'statut': rowData[i][14],
												'creation_date': rowData[i][15],
												'date_dernier_statu': rowData[i][16],
												'attention_labo': rowData[i][17]
												/* fiche 104 */};

						data_demande.push(data_demande_current);
						}
						}else{
								
								for (var i=0; i < rowData.length;i++){
									var data_demande_current={};
									var cherch=rowData[i][6].search('span');
									var initialPatient = "";
									if (cherch==-1) {
											initialPatient=rowData[i][6];
									}else{
										var initialspan= rowData[i][6].split(/[<\>]/);
										var initial=initialspan[2].split('&');
										initialPatient=initial[0];
									}
									
									var cherch_benef=rowData[i][9].search('input');
									var benefPatient = "";
									if (cherch_benef==-1) {
											benefPatient=rowData[i][9];
									}else{
										var benefspan= rowData[i][9].split(/[<\>]/);                           
										var benef=benefspan[0].replace(/(\t)/g, '');
										benefPatient=benef;
									}
									/* fiche 104 */
									//var commentL=rowData[i][19].split(/[<\>]/);
									var commentL=rowData[i][20].split(/[<\>]/);
									/* fiche 104 */
									var commentLabo=commentL[2];
									/* fiche 104 */
									//var commentP=rowData[i][20].split(/[<\>]/);
									var commentP=rowData[i][21].split(/[<\>]/);
									/* fiche 104 */
									var commentPayeur=commentP[2];
									
									/*var attention_l=rowData[i][20].split(/[<\>]/);
									var attention_labo=attention_l[2];
									console.log(commentLabo);*/
									/* fiche 104 */
									//var da=rowData[i][16].split(/[<\>]/);
									var da=rowData[i][17].split(/[<\>]/);
									/* fiche 104 */
									var datearray=[]
									if (da) {
										da.forEach(function(item){
											var resultrelance = item.match("[0-9]{2}-[0-9]{2}-[0-9]{4} [0-9]{2}:[0-9]{2}:[0-9]{2}");
											if (resultrelance) {
												var dat=resultrelance[0];
												datearray.push(dat);
											}
										});
									}
										data_demande_current= {'id': rowData[i][2],
															'codeEtude': rowData[i][3],
															'nomDemandeur': rowData[i][4],
															'nomPatient': rowData[i][5],
															'initialPatient': initialPatient,
															'numPatient':rowData[i][7],
															'numCentre': rowData[i][8],
															'nomBeneficiaire': benefPatient,
															/* fiche 104 */
															'typevisite': rowData[i][10],
															'dateVisite': rowData[i][11],
															'natureDepense': rowData[i][12],
															'montant': rowData[i][13],
															'statut': rowData[i][14],
															'creation_date': rowData[i][15],
															'date_soumission': rowData[i][16],
															'date_relance': datearray,
															'date_validation_labo': rowData[i][18],
															'date_dernier_statu': rowData[i][19],
															'commentaire_labo': commentLabo,
															'commentaire_p': commentPayeur,
															'attention_labo': rowData[i][22]
															/* fiche 104 */};

									data_demande.push(data_demande_current);
								}
							
						}
						
					}
					
					var dem = JSON.stringify(data_demande);
					$("#dialogeexportFile").dialog({
						closeOnEscape: false,
							modal: true,
							title: "<?php echo trans('traitement_fichier');?>",
							minHeight: 50,
							open: function(event, ui) {
								$(".ui-dialog-titlebar").hide();
								$(".ui-dialog-titlebar-close").hide();
							}							
						});
					$.ajax({
						type:'POST', 
						url:"<?php echo site_url('exportExcel/extractExcelRejected');?>",
						data:{'data':JSON.stringify(data_demande),'user':JSON.stringify(user)}, 
     					//dataType:'json',
						success:function(datas){
							var d= String(datas);
							var url = "<?php echo site_url();?>"+"export_rejected/excel/"+d;
						    document.getElementById('dowload_excelRejected').href = url;
							document.getElementById('dowload_excelRejected').download = d;
							document.getElementById("dowload_excelRejected").click();
							setTimeout(function(){
								$('#dialogeexportFile').dialog("close");
							}, 2000);
											
						}
					});
                }
            },
			/* fiche 104 */
            //{ extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3,4,5,6,7,8,9,10,11,12,13,14,15, <?php echo $pdf;?>], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL', customize: function(table) {table.defaultStyle.fontSize = 8; table.styles.tableHeader.fontSize = 8;}},
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3,4,5,6,7,8,9,10,11,12,13,14,15,16,17, <?php echo $pdf;?>], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL', customize: function(table) {table.defaultStyle.fontSize = 8; table.styles.tableHeader.fontSize = 8;}},
            /* fiche 104 */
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
			columns: [3,4,5,6,7,8,9,10,11,12,14,15,16, <?php echo $colfiltre;?>]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>",lengthMenu: "<?php echo trans('display'); ?> _MENU_ <?php echo trans('entries'); ?>"},
        paging : true,
        drawCallback: function () { 
			var api = this.api();
			var som = 0;
			if (api.row().length!=0) {
				som = parseFloat(api.column(<?php echo $colCout;?>, {page:'current'} ).data().sum()).toFixed(2)
			}else{
				som="0";
			} 
			$( api.table().footer() ).html( '<tr><td colspan="<?php echo 18+$colplus;?>">'+ som ) +'</td></tr>' ; update_count(); pagination_label(); },
        //columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [10,15,16] }, { type:"num" , targets: 1 }]
        columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : targ_date }, { type:"num" , targets: 1 },{ type:"stringnum" , targets: targ_centre },{ type : 'date-rel' , targets : targ_daterelance }],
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
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>&nbsp;&nbsp;&nbsp;<span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg');?></i></b></span>' );
  
    //- Afficher les filtres après clic sur le bouton filtre avancé -// 
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
           //alert(table.rows('.selected').data()[1]);
           
          /* var dataselected = table.rows({selected:  true}).data();
           alert('row selected '+data.length);
           for (var i=0; i < data.length ;i++){
              alert("Cout: " + data[i][13] );
           }
            */
            
    });
	table.on('draw', function() {
        var body = $(table.table().body());
        body.unhighlight();
        var searchTerm = table.search();
        if (searchTerm) {
            body.find('td').not('.no-highlight').highlight(searchTerm);
        }
    });
    $('#example').on('click', 'tr', function(e) {
    	
    	var dataselected = table.rows({selected:  true}).data();
		var data = table.row( this ).data();
        if (data) {
            
            var dmd = data[2];
            //alert(dmd);
			var check = document.getElementById("checkbox_"+dmd);
            
            if (check.checked == true){
                check.checked = false;
            }else{
                check.checked = true;
            }
            var total = parseFloat("0.00");
        
            total = parseFloat(data[<?php echo $colCout;?>]);
            
            for (var i=0; i < dataselected.length;i++){
                //alert(dataselected[i][2]);
                if(dmd == dataselected[i][2]){
                    total = total - parseFloat(dataselected[i][<?php echo $colCout;?>]);
                }else{
                    total = total + parseFloat(dataselected[i][<?php echo $colCout;?>]);
                }
            }
            
            
            var span = document.getElementById("idtotal");
            span.textContent = total.toFixed(2);
            //document.getElementById("idtotalselected").value =total.toFixed(2);
        }
    	 
  	}
    );
    

} );

function selectAll(){
	var colcout = 12;
	/* fiche 109 */
    var user="<?php if (in_array($user_role, ["administrator", "administratorpseudo"])) {
                        echo "administrator";
            }elseif(in_array($user_role, ["labo"])){
                echo "labo";
			/* fiche 109 */
            }elseif(in_array($user_role, ["checker", "checkerpseudo"])){
                echo "checker";
            }else{
                echo "validator";
            } ?>";
     if(user=="labo"){
		colcout = 9;
    }
	var tables = $('.dataTable').DataTable()
       	var cases = document.getElementById("trigger1-all-checkboxes");
       	var nb_datarow = tables.rows().count();
       	var nb_datasearch = tables.rows({filter: 'applied'}).count();
       	
       	var allPages = tables.cells({filter: 'applied'}).nodes( );
       	 
       	datarow = tables.rows({ page: 'all' });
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
       			dmd = dataselected[i][2];
       			/*if (i> 50){
       				alert(dataselected[i][2]);
       			}*/
       			//document.getElementById("checkbox_"+dmd).checked = true;
       			total = total + parseFloat(dataselected[i][colcout]);
       		}
       		
       		$(allPages).find('input[type="checkbox"]').prop('checked', true);
       		$(this).toggleClass('allChecked');

       		
       		
       		//alert(total);		
       	}else{
       		datarow.deselect();
       		
       		
       		$(allPages).find('input[type="checkbox"]').prop('checked', false);
       		$(this).toggleClass('allChecked');
       		
       		
       	}
       	
       	var span = document.getElementById("idtotal");
          	span.textContent = total.toFixed(2);
          // document.getElementById("idtotalselected").value =total;
	/*var tables = $('.dataTable').DataTable()
	var cases = document.getElementById("trigger1-all-checkboxes");

	
	var total = parseFloat("0.00");
	
	if (cases.checked == true){

		
		tables.rows().select();
		total = tables.column(<?php echo $colCout;?>).data().sum().toFixed(2);
	}else{
		tables.rows().deselect();
		
		
	}
	
	
	var span = document.getElementById("idtotal");
    	 span.textContent = total.toFixed(2);
    	 document.getElementById("idtotalselected").value =total;*/
}
</script>
<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>