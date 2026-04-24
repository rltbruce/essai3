<?php $this->load->view('header'); ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
             <h1>
            <?php 
            echo trans('title_dashboard'); ?> &nbsp;&nbsp;&nbsp;&nbsp;
            <?php echo "<span style='color:blue; font-size:18px;'>";{echo trans('standard');} echo"</span>"; ?>
            <?php echo "<span style='color:green;'>"; if ($this->session->flashdata("status_msg") != null){echo $this->session->flashdata("status_msg")["msg"] ;} echo"</span>"; 
               ?>
            </h1>
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Custom Tabs -->
            <div class="nav-tabs-custom">
               <!-- User role -->
                <?php $user_role = $user["role"];
                $user_id= $user["id"];
                ?>
                <p id="usr-role" style="display: none;"><?php echo $user_role ; ?></p>
                <!-- End User role -->


                <!-- Navigation -->
                <?php $this->load->view("dashboard/navigation"); ?>
                <!-- End Navigation -->


                <div class="tab-content">
                  <div class="tab-pane <?php if (in_array($user_role, ["administrator", "checker", "patients"])) {
                        echo "active";
                    } ?>" id="tab_1">
                        <!-- /.box-header -->
                    <!-- /modified by Samuel 07/09/2021 -->
                     <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                     <!--<div class="box-body no-padding " style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">-->
                           <?php
                            $data['user_role'] = $user_role;

                            $this->load->view("dashboard/form-control", $data);

                            ?>
                              <div id="loader"></div>
                           <div style="display:none;" id="myDiv" class="animate-bottom">
                           
						<form id="global-checkboxes-form" method="post" action="">
						 <input type="text" id="myInput" name ="myInput" value="<?php $InfoPage["query"]?>" class="hide"/>
						 <input type="submit" id="Idform_submit" value="submit"class="hide"/>
						 <input type="reset" id="Idform_reset" value="reset" class="hide"/>
						 <input type="hidden" id="Idstatut" name="Idstatut">
						 <input type="hidden" id="nb_row" name="nb_row">
							
						 	
						<?php
                                if ($user_role != "patients") { 
                                    $this->load->view("dashboard/multiple-checkbox");
                                }
                                ?>
                            <div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
                            
                            <table id="example" class="table table-striped">
                                     <thead>
                                     <tr>
                                         <th align="center"></th>
									    <th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger-all-checkboxes" onchange="selectAll();"/></th>
                                   
                                        <th><?php echo trans('num_demand'); ?></th>
                                     
                                        <!-- 2. Code etudes -->
                                        <th>
                                            <?php /*filter_like_excel(trans('study'), "code", "codeEtude", $new_demands, $all_demands); */?>
                                            <?php echo trans('study'); ?>
                                        </th>
                                        <th>
                                            <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo trans('demandeur'); ?>
                                        </th>
                                        <th>
                                            <?php /*filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); */?>
                                            <?php echo trans('patient'); ?> 
                                        </th>
                                        <th>
                                            <?php echo trans('initials'); ?>
                                        </th>
                                        
                                        <!-- 4 Numero patient -->
                                        <th>
                                            <?php /*filter_like_excel(trans('num_patient'), "noPatient", "noPatient", $new_demands, $all_demands);*/ ?>
                                            <?php echo trans('num_patient'); ?>
                                        </th>
                                        
                                        <!-- 5 Numero centre -->
                                        <th>
                                            <?php /*filter_like_excel(trans('num_center'), "noCentre", "noCentre", $new_demands, $all_demands); */?>
                                            <?php echo trans('num_center'); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('beneficiary_type'); ?>
                                        </th>
                                        <!-- 7 Nom patient -->
                                        <th>
                                            <?php echo trans('beneficiary_name'); ?>
                                        </th>
                                        <!-- fiche 104 -->
                                        <th>
                                            <?php echo trans('type_visite'); ?>
                                        </th> 
                                        <!-- fiche 104 -->

                                        <!-- 7 Date visite -->
                                        <th>
                                            <?php /*filter_like_excel(trans('date_visit'), "date", "date", $new_demands, $all_demands); */?>
                                            <?php echo trans('date_visit'); ?>
                                        </th>
                                        
                                        <!-- 8 Nature de dépense -->
                                        <th>
                                            <?php /*filter_like_excel(trans('nature_of_expense'), "nature", "nature", $new_demands, $all_demands); */?>
                                            <?php echo trans('nature_of_expense'); ?>
                                        </th>
                                        
                                        <!-- 9 Adresse -->
                                        <th>
                                            <?php /*filter_like_excel(trans('address'), "adressePatient", "adressePatient", $new_demands, $all_demands);*/ ?>
                                            <?php echo trans('address'); ?>
                                        </th>
                                        
                                        <!-- 10 Montant -->
                                        <th>
                                            <?php /*filter_like_excel(trans('amount'), "cout", "cout", $new_demands, $all_demands);*/ ?>
                                            <?php echo trans('amount')." (". str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ; ?>
									
                                        </th>
                                        
                                        <!-- 11 Statut -->
                                        <th>
                                            <?php /*filter_like_excel(trans('status'), "statut", "statut", $new_demands, $all_demands);*/ ?>
                                           <?php echo trans('status' ); ?>
                                        </th>

                                        <!-- 12 Date de creation -->
                                        <th>
                                            <?php /*filter_like_excel(trans('creation_date'), "dateTreatment", "dateTreatment", $new_demands, $all_demands);*/ ?>
                                            <?php echo trans('creation_date'); ?>
                                        </th>
                                        <!-- 050 debut -->
                                        <th>
                                            <?php echo trans('payement_date'); ?>
                                        </th>
                                        <!-- 050 fin -->
                                        <!-- Ajouter par Faniry numfacture debut-->
    									<th ><?php echo trans('num_fact'); ?></th>
										<!-- Ajouter par Faniry numfacture fin--> 
                                        <!-- 13 Champs conditionnel -->
                                        
                                            <th style="width: 40px">
                                                <?php echo trans('action'); ?>
                                            </th>
                                        
                                        <!--<th>Etude < ?php sort_icon("code"); ?></th>-->
                                        <!--<th>Initiales < ?php sort_icon("initialesPatient"); ?></th>-->
                                        <!--<th>N° Patient < ?php sort_icon("noPatient"); ?></th>-->
                                        <!--<th>N° Centre < ?php sort_icon("noCentre"); ?></th>-->
                                        <!--<th>Patient < ?php sort_icon("nom"); ?></th>-->
                                        <!--<th>Date de la visite < ?php sort_icon("date"); ?></th>-->
                                        <!--<th>Nature de la dépense < ?php sort_icon("nature"); ?></th>-->
                                        <!--<th>Montant < ?php sort_icon("cout"); ?></th>-->
                                        <!--<th>Statut</th>-->
                                        <!--<th>Date de création</th>-->
                                        <!--<th style="width: 40px">Action</th>-->
                                    </tr>
                                    </thead>
                                    <tbody>  
                                    <?php
                                    $arr_montant = array();
                                    /*var_dump($new_demands);*/
                                    if (!empty($new_demands)) : foreach ($new_demands as $dem):
                                        array_push($arr_montant, $dem->cout);

                                        ?>

                                        <?php
                                    if  (!empty($InfoPage["query"])){
                                        //if (isset($_GET["query"]) && !empty($_GET["query"])) {
                                        $dem->id = highlight($dem->id, $InfoPage["query"]);
                                        $dem->codeEtude = highlight($dem->codeEtude, $InfoPage["query"]);
                                        $dem->noPatient = highlight($dem->noPatient, $InfoPage["query"]);
                                        $dem->noCentre = highlight($dem->noCentre, $InfoPage["query"]);
                                        $dem->date = highlight($dem->date, $InfoPage["query"]);
                                        $dem->nature_GESRP = highlight(trans($dem->nature_GESRP), $InfoPage["query"]);
                                        $dem->cout = highlight($dem->cout, $InfoPage["query"]);
                                        $dem->nomDemandeur = highlight($dem->nomDemandeur, $InfoPage["query"]);
                                        $dem->prenomDemandeur = highlight($dem->prenomDemandeur, $InfoPage["query"]);
                                        $dem->nom = highlight($dem->nom, $InfoPage["query"]);
                                        $dem->prenom = highlight($dem->prenom, $InfoPage["query"]);
                                        $dem->initialesPatient = highlight($dem->initialesPatient, $InfoPage["query"]);
                                        $dem->nomPaiement = highlight($dem->nomPaiement, $InfoPage["query"]);
                                        $dem->date_valid_labo = highlight($dem->date_valid_labo, $InfoPage["query"]);
                                        $dem->date_paiement = highlight($dem->date_paiement, $InfoPage["query"]);
                                        $dem->date_valid_labo = highlight($dem->date_valid_labo, $InfoPage["query"]);
                                        $dem->date_refus = highlight($dem->date_refus, $InfoPage["query"]);
                                        $dem->date_envoi = highlight($dem->date_envoi, $InfoPage["query"]);
                                        $dem->nature = highlight(trans($dem->nature), $InfoPage["query"]);
                                        
                                        
                                        
                                    }
                                    
                                    ?>
                                    
                                    
                                        <tr>
                                           <td>
                                                
                                            </td>
                                            <!-- 1 prime -->
											<td  align="center">
                                                  <?php if (!in_array($user_role, ["patients"])) {?>
                                                   <input   type="checkbox" class="checkboxes" id="checkbox_<?php echo $dem->id; ?>" name="checkbox[]" value="<?php echo $dem->id; ?>"/>
										        <?php }?>
                                            </td>
                                            <td>
                                                <?php echo $dem->id; ?>
                                            </td>
                                            <!-- 2: OK -->
                                            <td>
                                                <?php echo $dem->codeEtude; ?>
                                            </td>
                                            
                                            <!-- 3 : OK -->
											<td>
                                                <?php echo $dem->nomDemandeur . ' ' . $dem->prenomDemandeur; ?>
                                            </td>
											<td>
                                                <?php echo $dem->nom . ' ' . $dem->prenom; ?>
                                            </td>
                                            <td>
                                                <?php echo $dem->initialesPatient; ?>
                                            </td>
                                            <!-- 4 : OK -->
                                            <td>
                                                <?php echo $dem->noPatient; ?>
                                            </td>
                                            <!-- 5 : OK -->
                                            <td>
                                                <?php echo $dem->noCentre; ?>
                                            </td>
                                            <!-- 6 :  OK -->
                                            <td> <?= $dem->beneficiary_category; ?></td>
                                            <!-- 7 :  OK -->
                                            <td>
                                                <?= ($dem->payment_lastname === null ? $dem->nomPaiement : $dem->payment_firstname . " " . $dem->payment_lastname) ?>
                                                <input type="hidden" name="<?php echo 'emailPaiement_' . $dem->id; ?>" value="<?= $dem->emailPaiement ?>">
											</td>
                                            <!-- 7 : OK -->
                                            <!-- fiche 104 -->
                                            <td style="float : center ;">
											    <?php echo $dem->nomVisite; ?>
                                            </td>
                                            <!-- fiche 104 -->
                                            <td style="float : center ;">
                                                <?php echo $dem->date; ?>
                                            </td>
                                            <!-- 8 : OK -->
                                            <td>
                                                <?php
                                          
                                           
                                           $nature =trans($dem->nature);
                                                $nature_GESRP = $dem->nature_GESRP;
                                                if($nature_GESRP != ""){
                                                    $nature = utf8_encode($nature_GESRP)." (GESRP) <br>" .$nature;
                                                }
                                                
                                                if (!empty($InfoPage["query"])) {
                                                    echo highlight($nature, $InfoPage["query"]);
                                                }else{
                                                    echo $nature ;
                                                }
                                                
                                                
                                                
                                           ?>
                                           <?php  
                                                         if ($dem->accompagnateur == 1 ){?>
                                                        <span style="float : right ;" class="infobulle" aria-label="<?php echo trans("accompagnateur");?>" >&nbsp;&nbsp;&nbsp;&nbsp;<img 
     src="<?php echo site_url('assets/images/accompagnateur.png'); ?>"
     alt="Grapefruit slice atop a pile of other slices"></span>
                                                 
                                                        <?php  }?>
                                            </td>
                                            <!-- 9 : OK -->
                                            <td>
                                                <?php
                                                $AdressePatient = $dem->adressePatient;
                                                $AdresseTier = $dem->adresseTier;
                                               // echo !empty($AdressePatient) ? $AdressePatient: $AdresseTier;
                                               echo $dem->adressePaiement
                                                ?>
                                               
                                                
                                            </td>
                                            <!-- 10 : OK -->
                                            <td style="float : right ;">
                                                <?php echo $dem->cout /*. " (en euros TTC)"*/; ?>
                                            </td>
                                            <!-- 11 : OK -->
                                            <td style="float : center ;">
                                                <?php 
                                            if (!empty($InfoPage["query"]) ) {
                                                    if ($dem->statut=='CHECK_REQUEST') echo highlight(trans('CHECK_REQUEST'), $InfoPage["query"]);
													elseif ($dem->statut=='NEW') echo highlight(trans('NEW'), $InfoPage["query"]);
													elseif ($dem->statut=='CORRECTED') echo highlight(trans('CORRECTED'), $InfoPage["query"]);
                                                    /* fiche 041 */
													elseif ($dem->statut=='EN_ATTENT_VERIF') echo trans('EN_ATTENT_VERIF');
													elseif ($dem->statut=='EN_ATTENT_VALID') echo trans('EN_ATTENT_VALID');

													elseif ($dem->statut=='CHECKED') echo highlight(trans('CHECKED'), $InfoPage["query"]);
													elseif ($dem->statut=='VALIDATED_PS') echo highlight(trans('VALIDATED_PS'), $InfoPage["query"]);
													elseif ($dem->statut=='PENDING_LABO') echo highlight(trans('PENDING_LABO'), $InfoPage["query"]);
													elseif ($dem->statut=='VALIDATED_LABO') echo highlight(trans('VALIDATED_LABO'), $InfoPage["query"]);
													elseif ($dem->statut=='PAID') echo highlight(trans('PAID'), $InfoPage["query"]);
													elseif ($dem->statut=='REJECTED') echo highlight(trans('REJECTED'), $InfoPage["query"]);
													}else{
                                                if ($dem->statut=='CHECK_REQUEST') echo trans('CHECK_REQUEST');  
													 elseif ($dem->statut=='NEW') echo trans('NEW'); 
													 elseif ($dem->statut=='CORRECTED') echo trans('CORRECTED'); 
                                                     /* fiche 041 */
													 elseif ($dem->statut=='EN_ATTENT_VERIF') echo trans('EN_ATTENT_VERIF');
													 elseif ($dem->statut=='EN_ATTENT_VALID') echo trans('EN_ATTENT_VALID');
                                                     
													 elseif ($dem->statut=='CHECKED') echo trans('CHECKED');
													 elseif ($dem->statut=='VALIDATED_PS') echo trans('VALIDATED_PS');
													 elseif ($dem->statut=='PENDING_LABO') echo trans('PENDING_LABO');
													 elseif ($dem->statut=='VALIDATED_LABO') echo trans('VALIDATED_LABO');
													 elseif ($dem->statut=='PAID') echo trans('PAID');
													 /* fiche 107 */
													/* if ($dem->statut=='REJECTED'){
													 if (in_array($user_role, ["patients", "labo"])){ 
											echo trans('REJECTED').' '.trans('by').'  '. "Pharmaspecific";
										}else{
											echo trans('REJECTED').' '.trans('by').'  '. $dem->nom_refus . ' - ';
													if ($dem->role_refus=='administrator') echo trans('administrator');  
													 elseif ($dem->role_refus=='checker') echo trans('verificator'); 
													 elseif ($dem->role_refus=='validator') echo trans('validator'); 
													 elseif ($dem->role_refus=='patients') echo trans('patient');
													 elseif ($dem->role_refus=='labo') echo "Labo";
													}} */
                                                    if ($dem->statut=='REJECTED'){
													    
													    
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
													            
													            
													        case 'labo': $quiARefuse = $dem->role_refus;
													          
													            
													            break;
													    }
													    
													    echo trans('REJECTED').' '.trans('by').' '.$quiARefuse;
													    
													 }
                                                     /* fiche 107 */
                                            }
												?>
                                            </td>




                                            <!-- 12 : OK -->
                                            <td style="float : center ;">
                                                <?php 
                                                echo $dem->dateReception; ?>
                                            </td>
                                            <!-- 050 debut -->
                                            <td>
                                            <?php
                                                if (isset($dem->date_reelle_paiement) && !empty($dem->date_reelle_paiement)) {
                                                   $date_reelle_paiement_affiche = strtotime($dem->date_reelle_paiement);
                                                    $date_formatee = date('d/m/Y', $date_reelle_paiement_affiche);
                                                    echo $date_formatee;
                                                } else {
                                                    echo "";
                                                }
                                                ?>
                                            </td>
                                            <!-- 050 fin -->
                                            <!-- Ajouter par Faniry numfacture debut-->
											<td><?php echo $dem->numero_cheque; ?></td>
												<!-- Ajouter par Faniry numfacture fin-->
                                            <!-- 13 : OK -->
                                            <?php if ($user_role !== "patients"): ?>
                                                <td>
                                                    <a class="btn btn-block btn-primary btn-sm"
                                                       href="<?php echo site_url('demandes/verifier/' . $dem->id); ?>">
                                                        <i class="fa fa-edit"></i> <?php echo trans('with_check');?>
                                                    </a>
                                                </td>
                                            <?php else: ?>
                                                <td>
                                                    <a class="btn btn-block btn-primary btn-sm"
                                                       href="<?php echo site_url('demandes/viewcomment/' . $dem->id); ?>">
                                                        <i class="fa fa-edit"></i> <?php echo trans('show'); ?>
                                                    </a>
                                                </td>
                                            <?php endif; ?>
                                        </tr><!--</tbody>-->
                                    <?php endforeach; endif; ?>
                                    </tbody>
                                   
                                    <tr>
                                        
                                         <!-- fiche 104 -->
                                         <td colspan="19" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select');?> :</b>
                                        <!-- fiche 104 -->
                                            <b><span id="idtotal">0.00</span>  <?php echo str_replace("%s",$this->session->userdata('devise') ,trans('in_euros'));?></b></td>
                                    </tr>
                                    
                                    <tfoot>
                                        <tr>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
                                            <td><?php echo"";?></td>
											<td><?php echo"";?></td>
											<td><?php echo"";?></td>
											<td><?php echo"";?></td>
											
                                        </tr>
                                    </tfoot>
                                </table>
							<div id="paginnation_bdd" align="centre">
							<nav aria-label="Page navigation example mt-5">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php if($InfoPage["page"] <= 1){ echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] <= 1){ echo site_url("dashboard/new_ci/1?query=".$InfoPage["query"]); } else { echo  site_url("dashboard/new_ci/". $InfoPage["prev"]."?query=".$InfoPage["query"]); } ?>"><?php echo trans("previous"); ?></a>
                
        </li>

        <?php 
        $sRech =$InfoPage["query"];
        if ($sRech == ""){
            $sRech = trans('search_valid');
        }
        
        
        
        $j=1;
        for($i = $InfoPage["page"]; $i <= $InfoPage["nbpage"]; $i++ ){ 
            
            if ($j <= 30){
                
                $prev = (($i-1)* $InfoPage["limit"])+1;
                $suiv= ($prev-1) + $InfoPage["limit"];
                if ($suiv > $InfoPage["nbtotalpage"]){
                    $suiv=$InfoPage["nbtotalpage"];
                }
                $str_page = $prev." - ".$suiv;?>
                
        <li class="page-item <?php if($InfoPage["page"] == $i) {echo "active"; } ?>">
            <a class="page-link" href="<?php echo site_url("dashboard/new_ci/".$i."?query=".$InfoPage["query"]);?>"> <?php echo $str_page;?></a>
        </li>
       
         <?php
         }
         $j++;
        }
        
        ?>

        <li class="page-item <?php if($InfoPage["page"] >= $InfoPage["nbpage"]) { echo "disabled"; } ?>">
            <a class="page-link"
                href="<?php if($InfoPage["page"] >= $InfoPage["nbpage"]){echo site_url("dashboard/new_ci/1?query=".$InfoPage["query"]); } else {echo  site_url("dashboard/new_ci/". $InfoPage["next"]."?query=".$InfoPage["query"]);} ?>"><?php echo trans("next"); ?></a>
        </li>
    </ul>
</nav>
</div>
							<input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                            <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value="" />
						</form>
						</div>
                        <div id="dialogeexportFile" style="display: none;" align="center"  >
							<p><?php echo trans("patienter"); ?></p>
						</div>
                        </div>
                        <!-- /.box-body -->
                    </div>
                    <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
            </div>
            <!-- nav-tabs-custom -->
        </section>
	    <a id="dowload_excelNouvelDemande" href="" download="" style="display:none;"></a>
    </div>
<!-- Datatable by Frederic smartelia -->
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
<script type="text/javascript">
var myVar;

function myFunction() {
  myVar = setTimeout(showPage, 3000);
}

function showPage() {
  document.getElementById("loader").style.display = "none";
  document.getElementById("myDiv").style.display = "block";
}
   $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
    
 function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?> : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php $total = ($InfoPage["totalMontant"] == 0) ? '0' : number_format($InfoPage["totalMontant"], 2, '.', ''); echo $total . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}

  
   function pagination_label() { 
	   	 $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
	   	 $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
	   	 var info = $('.dataTables_info').text();
	   	 var infos = info.split(" ");
	   	 var nb_infos = infos.length ;
	   	 document.getElementById("nb_row").value = infos[5];
	   	 if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong><?php echo $InfoPage["nbtotalpage"];?></strong> | <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
	   	 else { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong><?php echo $InfoPage["nbtotalpage"];?></strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
	   	}



    //- Option du datatable -//
   // $.fn.dataTable.moment('DD/MM/YY');
    var table = $('#example').DataTable( {
    	stateSave: true,
    	lengthChange: true,
    	lengthMenu:  [ [10, 25, 50,100,250,500,1000,-1], [10, 25, 50,100,250,500,1000, "All"] ],
		pageLength: 50,
		
        buttons: ['excel', 'pdf'],
        buttons: [
            /* faniry numfacture *//* { extend: 'excelHtml5',footer: true, exportOptions: { columns: ':visible', modifier: { selected: true } }}, 
            { extend: 'pdfHtml5',footer: true,  exportOptions: { columns: [ 2, 3,4,5,6,7,8,9,10,11,12,13,14,15, modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
             *//* faniry numfacture */
             /* faniry numfacture */
            { //extend: 'excelHtml5',footer: true, exportOptions: { columns: [ 2, 3,4,5,6,7,8,9,10,11,12,13,14,15,16,17], modifier: { selected: true } }

            text: 'Excel',
                action: function () {
					var data_demande=[];
					var rowData = table.rows( { selected: true } ).data();
                    
					for (var i=0; i < rowData.length;i++){
						var data_demande_current={};
                        
					    data_demande_current= {'id': rowData[i][2]};

					   data_demande.push(data_demande_current);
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
						url:"<?php echo site_url('exportExcel/extractExcelNouvelDemande');?>",
						data:{'data':JSON.stringify(data_demande)}, 
     					dataType:'json',
						success:function(data){
							
                            setTimeout(function() {
									$('#dialogeexportFile').dialog("close");
							}, 2000);
							var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(data.name) + '&filePathParent=' + encodeURIComponent(data.filePathParent) + '&filePathChild=' + encodeURIComponent(data.filePathChild);
							window.location.href = downloadUrl;
											
						}
					});
                }

            }, 
            /* fiche 104 */
            { extend: 'pdfHtml5',footer: true,  exportOptions: { columns: [ 2, 3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL',
            customize: function (doc) {
                doc.content.splice(0, 1, {
                text: "<?php echo trans('adresse_pdf');?>",
                fontSize: 18,
                alignment: 'center',
                margin: [0, 0, 0, 12]
                });
            }},
            /* fiche 104 */
            'colvis'
        ],
		select:true,
		select: {
            style: 'multi',
           
        },
        searchHighlight: true,
        searchPane: {
            container: '.searchPanes',
            threshold: 0,
            /* fiche 104 */
            columns: [ 2,3,4,5,6,7,8,9,10,11,13,15,16,17,18]
            /* fiche 104 */
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo $sRech; ?>",lengthMenu: "<?php echo trans('display'); ?> _MENU_ <?php echo trans('entries'); ?>"},
        paging :true,
        ordering : true,
        //drawCallback: function () { var api = this.api(); $( api.table().footer() ).html( '<tr><td colspan="17">'+ api.column( 13, {page:'current'} ).data().sum().toFixed(2)  ) +'</td></tr>' ; <?php if ($user_id == 165) {?>update_count(); pagination_label();<?php }else{ ?>update_count2(); pagination_label2();<?php }?> },
        drawCallback: function () { 
        var api = this.api();
        var som = 0;
                    if (api.row().length!=0) {
                        som = parseFloat(api.column(14, {page:'current'} ).data().sum()).toFixed(2)
                    }else{
                        som="0";
                    }  
        
            
            /* fiche 104 */
            $( api.table().footer() ).html( '<tr> <td colspan = "19" > ' + som ) +'</td> </tr>'; 
                                        update_count(); 
                                        pagination_label(); 
            },
            /* fiche 104 */
        columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [10,15,16] }, { type:"num" , targets: 1 }]
        
        } );
    
    //- Mise en place du conteneur des controles pour le datatable -//
    table.buttons().container().insertBefore( '#example');

  //- Ajouter un bouton pour le filre avancé -//
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>&nbsp;&nbsp;&nbsp;<span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg')?></i></b></span>' );
  // $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;< ?php echo trans('filtre_avance'); ?></a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:verif_action(0,'+"'validate','< ?php echo trans('if_allverified_request'); ?>'"+');"><i class="fa fa-edit"></i>&nbsp;< ?php echo trans('all_verified'); ?></a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:verif_action(0,'+"'refused','< ?php echo trans('if_allreject_request'); ?>'"+');"><i class="fa fa-edit"></i>&nbsp;< ?php echo trans('all_refused'); ?></a><span class="blink" style="color:darkmagenta; "><b><i>< ?php echo trans('selection_row_msg')?></i></b></span>' );

// #myInput is a <input type="text"> element
   $('.dataTables_filter input').keyup(function(event){
   	if(table.rows.Count>0) {
    		table.search( this.value ).draw();
   	}
    	
    	
    } );
  $('.dataTables_filter input').keypress(function(event){
    	
     		var keycode = (event.keyCode ? event.keyCode : event.which);
     		
     	    if(keycode == '13'){
     	       // alert('You pressed a "enter" key in textbox');
     	       document.getElementById('myInput').value = $('.dataTables_filter input').val();
     	      // alert( document.getElementById('myInput').value);
     	      
           // Clear Search input.
           //table.search('').draw(); // Rebind all data.
      		 document.getElementById('Idform_submit').click();
     	    
     	    }
            
            
        } );
     	$(document).keypress(function(event){

     	   var keycode = (event.keyCode ? event.keyCode : event.which);
     	  if(keycode == '13'){
    	       // alert('You pressed a "enter" key in textbox');
    	       document.getElementById('myInput').value = $('.dataTables_filter input').val();
    	      // alert( document.getElementById('myInput').value);
    	   
    	       document.getElementById('Idform_submit').click();
    	      
    	    }
     	});
   
   
  //- Afficher les filtres après clic sur le bouton filtre avancé -// 
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
           //alert(table.rows('.selected').data()[1]);
          
        /*  var dataselected = table.rows({selected:  true}).data();
           alert('row selected '+data.length);
           for (var i=0; i < data.length ;i++){
              alert("Cout: " + data[i][13] );
           }
           */
            
    });
$('#example').on('click', 'tr', function(e) {
    	
    	var dataselected = table.rows({selected:  true}).data();
		var data = table.row( this ).data();
		var dmd = data[2];
		
		
		var total = parseFloat("0.00");
        /* fiche 104 */
		total = parseFloat(data[14]);
		
    	for (var i=0; i < dataselected.length;i++){
        	//alert(dataselected[i][2]);
        	if(dmd == dataselected[i][2]){
            	total = total - parseFloat(dataselected[i][14]);
        	}else{
        		total = total + parseFloat(dataselected[i][14]);
            }
         }
    	/* fiche 104 */
    	
    	var span = document.getElementById("idtotal");
    	 span.textContent = total.toFixed(2);
    	 //document.getElementById("idtotalselected").value =total.toFixed(2);
    	 
  	}
    );
    


} );
    	function selectAll(){

        	
        	var tables = $('.dataTable').DataTable()
        	var cases = document.getElementById("trigger-all-checkboxes");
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
                    /* fiche 104 */
        			total = total + parseFloat(dataselected[i][14]);
                    /* fiche 104 */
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
            document.getElementById("idtotalselected").value =total;
            	
        }
   


</script>
<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>