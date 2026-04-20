<?php $this->load->view('header'); ?>
<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
    }

    .reqError {
        color: #ff0000;
        /*Red Color*/
				font-weight: bold;
			}
</style>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>
            <?php 
            echo trans('title_dashboard'); ?> &nbsp;&nbsp;&nbsp;&nbsp;
            <?php echo "<span style='color:blue; font-size:18px;'>"; {
                echo trans('standard');
            }
            echo "</span>"; ?>
 
            </h1>
            <h1>
            <?php echo "<span style='color:green;'>";
            if ($this->session->flashdata("status_msg") != null) {
                echo $this->session->flashdata("status_msg")["msg"];
            }
            echo "</span>";
               ?> 
            </h1>
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Custom Tabs -->
            <div class="nav-tabs-custom">
                <!-- User role -->
                <?php $user_role = $user["role"];
            $user_id = $user["id"];
                ?>
            <p id="usr-role" style="display: none;"><?php echo $user_role; ?></p>
                <!-- End User role -->

                <!-- Navigation -->
                <?php $this->load->view("dashboard/navigation"); ?>
                <!-- End Navigation -->


                <div class="tab-content">
                    <div class="tab-pane <?php if (in_array($user_role, ["administrator", "checker", "patients","validator", "administratorpseudo", "checkerpseudo", "validatorpseudo"])) {
                        echo "active";
                    } ?>" id="tab_1">
                         <!-- /modified by Samuel 07/09/2021 -->
                     <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                    
                        <!--  <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">-->
                            <!-- Form control -->
                            <?php
                            $data['user_role'] = $user_role;

                            $this->load->view("dashboard/form-control", $data);

                            ?>

                            <!-- End Form control -->

                            <!-- Multiple checkbox -->

                            <!-- End Multiple checkbox -->

                            <form id="global-checkboxes-form" method="post" action="">
							<input type="hidden" id="Idcomment" name="Idcomment">
                            <input type="hidden" id="Idstatut" name="Idstatut">
						 	<input type="hidden" id="Iddemande" name="Iddemande">
							<input type="hidden" id="ListIddemande" name="ListIddemande">
                            <input type="submit" id="Idform_submit" value="submit" class="hide" />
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
                                            <?php echo trans('study'); ?>
                                        </th>
                                        
                                        <!-- 3. Initiales patient -->
                                        <th>
                                            <?php echo trans('demandeur'); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('patient'); ?> 
                                        </th>
                                        <th>
                                            <?php echo trans('initials'); ?>
                                        </th>
                                        
                                        <!-- 4 Numero patient -->
                                        <th>
                                            <?php echo trans('num_patient'); ?>
                                        </th>
                                            
                                        <!-- 5 Numero centre -->
                                        <th>
                                            <?php echo trans('num_center'); ?>
                                        </th>
                                        <!-- 6 Type patient -->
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
                                            <?php echo trans('date_visit'); ?>
                                        </th>
                                        
                                        <!-- 8 Nature de dépense -->
                                        <th>
                                            <?php echo trans('nature_of_expense'); ?>
                                        </th>
                                        
                                        <!-- 9 Adresse -->
                                        <th>
                                            <?php echo trans('address'); ?>
                                        </th>
                                        
                                        <!-- 10 Montant -->
                                        <th>
                                            <?php echo trans('amount') . " (" . str_replace("%s", $this->session->userdata('devise'), trans('in_euros')) . ")"; ?>
                                        </th>
                                        
                                        <!-- 11 Statut -->
                                        <th>
                                            <?php echo trans('status'); ?>
                                        </th>

                                        <!-- 12 Date de creation -->
                                        <th>
                                            <?php echo trans('creation_date'); ?>
                                        </th>
                                        <!-- 050 debut -->
                                        <th>
                                            <?php echo trans('payement_date'); ?>
                                        </th>
                                        <th><?php echo trans('num_fact'); ?></th>
                                        <th><?php echo trans('labo_treatment'); ?></th>
                                            <th style="width: 40px">
                                                <?php echo trans('action'); ?>
                                            </th>
                                        
                                        <!--<th>Etude <?php sort_icon("code"); ?></th>-->
                                        <!--<th>Initiales <?php sort_icon("initialesPatient"); ?></th>-->
                                        <!--<th>N° Patient <?php sort_icon("noPatient"); ?></th>-->
                                        <!--<th>N° Centre <?php sort_icon("noCentre"); ?></th>-->
                                        <!--<th>Patient <?php sort_icon("nom"); ?></th>-->
                                        <!--<th>Date de la visite <?php sort_icon("date"); ?></th>-->
                                        <!--<th>Nature de la dépense <?php sort_icon("nature"); ?></th>-->
                                        <!--<th>Montant <?php sort_icon("cout"); ?></th>-->
                                        <!--<th>Statut</th>-->
                                        <!--<th>Date de création</th>-->
                                        <!--<th style="width: 40px">Action</th>-->
                                    </tr>
                                    </thead>
                                    <tbody>  
                                    <?php
                                    $arr_montant = array();
                                    /*var_dump($new_demands);*/
                                    if (!empty($new_demands)):
                                        foreach ($new_demands as $dem) :
                                            array_push($arr_montant, $dem->cout);
                                            $demand_payment_type = $dem->typePaiement;
                                            $pseudonymize_demand = $auth_user_is_pseudonymized && strtolower($demand_payment_type) === "patient"; // @Mahery 109
                                            $pseudonymize_demander = $auth_user_is_pseudonymized && $dem->typeUser === "P";// @Mahery 109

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
                                                <?= $pseudonymize_demander ? pseudonymizeName($dem->nomDemandeur, $dem->prenomDemandeur) : ($dem->nomDemandeur . ' ' . $dem->prenomDemandeur); ?>
                                            </td>
											<td>
                                                <?= $auth_user_is_pseudonymized ? pseudonymizeName($dem->nom, $dem->prenom) : ($dem->nom . ' ' . $dem->prenom); ?>
                                            </td>
                                            <td >
                                           
                                            <?php if ($dem->affiche_patient=='1'){
										      	 echo $dem->initialesPatient;
                                           }else{?>
										      
										      <span class="infobulle" aria-label="<?php echo trans("notify_extract");?>" ><?php echo $dem->initialesPatient; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa fa-eye-slash" style="color:darkmagenta;"></i></span>
                                            
										  <?php }?>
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
                                            <td>
                                                <?= $dem->beneficiary_category; ?>
                                            </td>
                                            <!-- 7 :  OK -->
                                            <td>
                                                <?= $pseudonymize_demand ? (
                                                    $dem->payment_lastname === null 
                                                        ? pseudonymizeBeneficiaryName($dem->nomPaiement) 
                                                        : pseudonymizeName($dem->payment_lastname, $dem->payment_firstname)) 
                                                    : ($dem->payment_lastname === null ? $dem->nomPaiement : $dem->payment_firstname . " " . $dem->payment_lastname) 
                                                ?>
                                                <input type="hidden" name="<?php echo 'emailPaiement_' . $dem->id; ?>" value="<?= $pseudonymize_demand ? pseudonymizeEmail($dem->emailPaiement, $dem->nom, $dem->prenom) : $dem->emailPaiement ?>">
                                            </td>
                                            <!-- fiche 104 -->
                                            <td style="float : center ;">
											    <?php echo $dem->nomVisite; ?>
                                            </td>
                                            <!-- fiche 104 -->
                                            <!-- 7 : OK -->
                                            <td style="float : center ;">
                                                <?php echo $dem->date; ?>
                                            </td>
                                            <!-- 8 : OK -->
                                            <td> 
                                                <?php
                                                $nature = trans($dem->nature);
                                                $nature_GESRP = trans($dem->nature_GESRP);
                                                if($nature_GESRP != ""){
                                                    $nature = utf8_encode($nature_GESRP)." (GESRP)";
                                                }
                                                echo $nature;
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
                                                        <?= $pseudonymize_demand ? pseudonymizeAddress($dem->adressePaiement) : $dem->adressePaiement ?>
                                                
                                            </td>
                                            <!-- 10 : OK -->
                                            <td style="float : right ;">
                                                <?php echo $dem->cout /*. " (en euros TTC)"*/; ?>
                                            </td>
                                           
                                            <!-- 11 : OK -->
                                            <td style="float : center ;">
                                                <?php 
													
                                                        if ($dem->statut == 'CHECK_REQUEST') echo trans('CHECK_REQUEST');
                                                        elseif ($dem->statut == 'NEW') echo trans('NEW');
                                                        elseif ($dem->statut == 'CORRECTED') echo trans('CORRECTED');
                                                        elseif ($dem->statut == 'CHECKED') echo trans('CHECKED');
                                                        elseif ($dem->statut == 'VALIDATED_PS') echo trans('VALIDATED_PS');
                                                        elseif ($dem->statut == 'PENDING_LABO') echo trans('PENDING_LABO');
                                                        elseif ($dem->statut == 'VALIDATED_LABO') echo trans('VALIDATED_LABO');
                                                        elseif ($dem->statut == 'PAID') echo trans('PAID');
													 
                                                        if ($dem->statut == 'REJECTED') {
													    
													    
                                                            $quiARefuse = "Pharmaspecific";
													    switch ($dem->role_refus) {
													        
													        case 'administrator' | 'administratorpseudo':
													            if (!in_array($user_role, ["patients", "labo"])){
													                $quiARefuse = $dem->nom_refus.' ('.trans('administrator').')';
													            }
													            break;
													        case 'checker' | 'checkerpseudo':
													            if (!in_array($user_role, ["patients", "labo"])){
													                $quiARefuse = $dem->nom_refus.' ('.trans('verificator').')';
													            }
													            break;
													            
													        case 'validator' | 'validatorpseudo':
													            if (!in_array($user_role, ["patients", "labo"])){
													                $quiARefuse = $dem->nom_refus.' '.trans('validator').')';
													            }
													            break;
													            
													            
                                                                case 'labo':
                                                                    /* fiche 107 */
                                                                    //$quiARefuse = $dem->nom_refus.' ('.$dem->role_refus.')';
                                                                    $quiARefuse = $dem->role_refus;
                                                                    /* fiche 107 */
													    }
													    
													    echo trans('REJECTED').' '.trans('by').' '.$quiARefuse;
													    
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
                                                <?php echo $dem->date_reelle_paiement; ?>
                                            </td>
                                            <!-- 050 fin -->
                                            <!-- Ajouter par Faniry 15052023 debut-->
											<td><?php echo $dem->numero_cheque; ?></td>
                                                    <td><?php echo $dem->no_labo_validation === "1" ? trans("no_labo_validation_demand") : trans("standard_demand") ?></td>
												<!-- Ajouter par Faniry 15052023 fin-->
                                            <!-- 13 : OK -->
                                             <!-- Modification role autre que patient et validateur by Lalaina 27072021 -->
                    						<?php if (!in_array($user_role, ["patients", "validator", "validatorpseudo"])): ?>
                                                <td>
                                                    <a class="btn btn-block btn-primary btn-sm"
                                                       href="<?php echo site_url('demandes/verifier/' . $dem->id); ?>">
                                                        <i class="fa fa-eye"></i> <?php echo trans('with_check'); ?>
                                                    </a>
                                                </td>
                                            <?php else : ?>
                                                <td>
                                                    <a class="btn btn-block btn-primary btn-sm"
                                                       href="<?php echo site_url('demandes/viewcomment/' . $dem->id); ?>">
                                                        <i class="fa fa-eye"></i> <?php echo trans('show'); ?>
                                                    </a>
                                                </td>
                                            <?php endif; ?>
                                        </tr><!--</tbody>-->
                                        <?php } ?>
                                    <?php endforeach;
                                    endif; ?>
				<!--Formulaire de saisie de commentaire pour refuser-->
				<div class="modal" id="Modal">
				<div class="modal-content">
				 <span class="close">&times;</span>
				<h3><?php echo trans('raison_refus'); ?> </h3>
				<textarea class="comment" name="verificatorComment" id="comment_validation" placeholder="<?php echo trans('votre_commentaire'); ?>" rows="5" cols="40"></textarea></br></br>
				<span id="reqTxtName" class="reqError"></span>
				<span class="btn <?php echo $dem->laboStatus == "checked" ? "btn-danger" : "btn-primary" ?> btn-sm"
				onclick="javascript:labo_action(0,'refused','<?php echo trans('if_allreject_request'); ?>');">
				<i class="fa fa-edit"></i> <?php echo trans('reject'); ?>
				</span>
				<a href="<?php echo site_url('dashboard/') ?>" class="btn btn-primary"><?php echo trans('cancel'); ?></a>
                </div>
				</div>
                                    </tbody>
                                   
                                    <tr>
                                        
                                        <!-- fiche 104 -->
                                    <td colspan="19" style="text-align:center; color:darkmagenta"><b><?php echo trans('total_amount_select'); ?> :</b>
                                        <!-- fiche 104 -->
                                        <b><span id="idtotal">0.00</span> <?php echo str_replace("%s", $this->session->userdata('devise'), trans('in_euros')); ?></b>
                                    </td>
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
                                <?php if ($user_id == 165) {?>
                                 <div align="centre">
							<nav aria-label="Page navigation example mt-5">
    <ul class="pagination justify-content-center">
                                            <li class="page-item <?php if ($InfoPage["page"] <= 1) {
                                                                        echo "disabled";
                                                                    } ?>">
            <a class="page-link"
                                                    href="<?php if ($InfoPage["page"] <= 1) {
                                                                echo site_url("dashboard/new_demands/1");
                                                            } else {
                                                                echo  site_url("dashboard/new_demands/" . $InfoPage["prev"]);
                                                            } ?>"><?php echo trans("previous"); ?></a>
                
        </li>

        <?php 
        $j=1;
        for($i = $InfoPage["page"]; $i <= $InfoPage["nbpage"]; $i++ ){ 
            
            if ($j <= 30){?>
        <li class="page-item <?php if($InfoPage["page"] == $i) {echo "active"; } ?>">
            <a class="page-link" href="<?php echo site_url("dashboard/new_demands/".$i);?>"> <?= $i; ?> </a>
        </li>
       
         <?php
         }
         $j++;
        }
        
        ?>

                                            <li class="page-item <?php if ($InfoPage["page"] >= $InfoPage["nbpage"]) {
                                                                        echo "disabled";
                                                                    } ?>">
            <a class="page-link"
                                                    href="<?php if ($InfoPage["page"] >= $InfoPage["nbpage"]) {
                                                                echo site_url("dashboard/new_demands/1");
                                                            } else {
                                                                echo  site_url("dashboard/new_demands/" . $InfoPage["next"]);
                                                            } ?>"><?php echo trans("next"); ?></a>
        </li>
    </ul>
                                    </nav>
                                </div><?php } ?>
                                <!-- commented by Frederic
                                    <p class="by-frederic"><b><!?php echo array_sum($arr_montant) . " (".trans('in_euros').")" ?></b></p>
                                -->
								<input type="hidden" id="idtotalselected"  value="0.00"/>
                                <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value=""/>
                                <input type="hidden" id="clicked-button-input-exports" name="clicked_button_xls" value=""/>
                            </form>
                        </div>
                        <div id="dialogeexportFile" style="display: none;" align="center"  >
							<p><?php echo trans("patienter"); ?></p>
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
function myFunction() {
	  
	}

function labo_action(validation_id,validation_status,mess)
{
	var returnValue;
				var name=document.getElementById("comment_validation").value;
				returnValue=true;
				if(name.trim()==""){
					document.getElementById("reqTxtName").innerHTML="<?php  echo trans('required_field');?>";
					returnValue=false;
				}else{
	if(mess != ''){
        OnSub = confirm(mess);
		if (OnSub  == true){
            document.getElementById('Idform_submit').click();
        }
	}else{
    		document.getElementById('Idform_submit').click();
    }
		
}}
function verif_action(validation_id,validation_status,mess)
{
	var ListIdDemande ="";
	
	document.getElementById('Idstatut').value = validation_status;
	if (validation_id == 0){
		var tables = $('.dataTable').DataTable()
		var nb_datarow = tables.rows().count();
		var nb_datasearch = tables.rows({filter: 'applied', page: 'all'}).count();
		var allPages = tables.cells( ).nodes( );
		 
		datarow = tables.rows({ page: 'all' });
		if  (nb_datarow != nb_datasearch){
			datarow = tables.rows({filter: 'applied', page: 'all'});
		}
		
		var dataselected = datarow.data();
		//alert(datarow.count());
		
		$(allPages).find('input[type="checkbox"]').each(function(){
			
				 if(this.checked){
					 dmd=this.value;
					 //alert(dmd);
					 if (ListIdDemande ==""){
							ListIdDemande = dmd;
					}else{ 
							ListIdDemande = ListIdDemande+","+dmd;
							document.getElementById('ListIddemande').value = ListIdDemande;
							
					}
				}
			
		 });
            
       
		
	}else{
    	ListIdDemande =validation_id;
	    document.getElementById('Iddemande').value = validation_id;
	}
	//alert("ListIdDemande"+ListIdDemande);
	if (ListIdDemande ==""){
		alert("<?php  echo trans('msg_not_checkbox');?>");
        //controle affichage raison refus by Lalaina 27072021
		modal.style.display = "block"; 
		return false;
    }
    //Si s�lectionner une seule ligne pour v�rifier/refuser les demandes Correction par Elia 11082021
    var tabdmd =ListIdDemande.split(",");//Car listIdDemande est une liste s�par� par ,)
    //alert('nombre id ='+tabdmd.length + '  +id='+ListIdDemande);
	if ( tabdmd.length== 1){
		document.getElementById('ListIddemande').value = ListIdDemande;
	}
	
   	//alert('verif_action '+validation_id+' / '+validation_status+' / '+document.getElementById('Idcomment').value);
        if(validation_status=='validate'){
			if(mess != ''){
				OnSub = confirm(mess);
				if (OnSub  == true){
					document.getElementById('Idform_submit').click();
				}
			}else{
				document.getElementById('Idform_submit').click();
			
			}
		}else{
			return true;
			
		}
	
		
}
   $(document).ready(function() {
    
    var usr = $('#usr-role').text() ;
    
    //- Ajout libelé et uniter de prix -// POUR LES NB LINGE plus de 100000
      function update_count2() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?> : </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> lkl:&nbsp;<?php $total = ($InfoPage["totalMontant"] == 0) ? '0' : number_format($InfoPage["totalMontant"], 2, '.', ''); echo $total . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}

	//- Modifier libellé pagination -//
   function pagination_label2() { 
        
        $('.dataTables_paginate a.previous').html('');  
        $('.dataTables_paginate a.next').html('');
        
        $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
        $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong><?php echo $InfoPage["nbtotalpage"];?></strong> | <?php echo trans('demand_affiche'); ?> : <strong><?php echo $InfoPage["debut"];?></strong> <?php echo trans('jusqua'); ?> <strong><?php echo $InfoPage["fin"]?></strong>' ); 
        
    }


 //- Ajout libelé et uniter de prix -// POUR LES NB LINGE Moins  de 100000
   function update_count() { $( "tfoot tr td" ).prepend( '<span style="font-weight: bold;"><?php echo trans('sous_total'); ?>: </span>').append( '<span style="font-weight: bold;">&nbsp; <?php echo "(".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")"; ?><br>&nbsp;&nbsp;&nbsp;<?php echo trans('total_amount');?> :&nbsp;<?php $total = (array_sum($arr_montant) == 0) ? '0' : number_format(array_sum($arr_montant), 2, '.', ''); echo $total . " (".str_replace("%s",$this->session->userdata('devise') ,trans('in_euros')).")" ?></span>');}

   //- Modifier libell� pagination -//
   function pagination_label() { 
    $('.dataTables_paginate a.previous').html('<?php echo trans('previous'); ?>');  $('.dataTables_paginate a.next').html('<?php echo trans('next'); ?>');
    $('#example tbody tr.odd td.dataTables_empty').html('<?php echo trans('no_request_found'); ?>');
    var info = $('.dataTables_info').text();
    var infos = info.split(" ");
    var nb_infos = infos.length ;
    document.getElementById("nb_row").value = infos[5];
    if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
    else { $('.dataTables_info').html('<?php echo trans('all_demand'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('demand_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
   }

<?php 
$paging = "true";
if ($user_id == 165) {
    $paging = "false";
}
?>

    //- Option du datatable -//
   // $.fn.dataTable.moment('DD/MM/YY');
    var table = $('#example').DataTable( {
    	stateSave: false,
    	lengthChange: true,
    	lengthMenu:  [ [10, 25, 50,100,250,500,1000,-1], [10, 25, 50,100,250,500,1000, "All"] ],
		pageLength: 50,
		
        buttons: ['excel', 'pdf'],
        buttons: [
            { 
                //extend: 'excelHtml5',footer: true, exportOptions: { columns: ':visible', modifier: { selected: true } }
                text: 'Excel',
                action: function () {
					var data_demande = [];
					var rowData = table.rows( { selected: true } ).data();
					for (var i=0; i < rowData.length;i++){
					    var data_demande_current={};
					   data_demande.push({'id': rowData[i][2]});
					}
					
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
            { extend: 'pdfHtml5',footer: true,  exportOptions: { columns: [ 2, 3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL',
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
            columns: [ 2,3,4,5,6,7,8,9,10,11,13,15,16,17,18,19,20]
            /* fiche 104 */
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>",lengthMenu: "<?php echo trans('display'); ?> _MENU_ <?php echo trans('entries'); ?>"},
        paging :<?php echo $paging;?>,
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
        //columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [10,15,16] }, { type:"num" , targets: 1 }]
        columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [10,15] }, { type:"num" , targets: [2,13] },{ type:"stringnum" , targets: [7,8]}],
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
  <?php if (in_array($user_role, ["patients"])) {?>
    $("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a>&nbsp;&nbsp;&nbsp;<span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg');?></i></b></span>' );
    
   <?php }else{?>
	$("a.buttons-colvis").after('<a id="btn-filtre-avance" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo trans('filtre_avance'); ?></a><a class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter"  href="javascript:verif_action(0,'+"'validate','<?php echo trans('if_allverified_request'); ?>'"+');"><i class="fa fa-edit"></i>&nbsp;<?php echo trans('all_verified'); ?></a><a id="btnComRefus" class="dt-button ui-button ui-state-default ui-button-text-only buttons-collection buttons-adv-filter" ><i class="fa fa-edit"></i>&nbsp;<?php echo trans('all_refused'); ?></a><span class="blink" style="color:darkmagenta; "><b><i><?php echo trans('selection_row_msg');?></i></b></span>' );
    <?php }?> 

    <?php if (!in_array($user_role, ["patients"])) {?>
    	 var modal = document.getElementById("Modal");
    
    // Get the button that opens the modal
    	var btn = document.getElementById("btnComRefus");
    
    // Get the <span> element that closes the modal
    	var span = document.getElementsByClassName("close")[0];
    
    // When the user clicks the button, open the modal 
    	btn.onclick = function () {
    		verif_action(0,'refused','<?php echo trans('if_allreject_request'); ?>');
            //controle affichage raison refus by Lalaina 27072021
            var ListIdDemande ="";
            if (ListIdDemande ==""){
    		modal.style.display = "block";
    		}
        }
    // When the user clicks on <span> (x), close the modal
    	span.onclick = function() {
    		modal.style.display = "none";
    	}
    
    // When the user clicks anywhere outside of the modal, close it
    	window.onclick = function(event) {
    		if (event.target == modal) {
    			modal.style.display = "none";
    		}
    	}
	<?php }?> 
  //- Afficher les filtres après clic sur le bouton filtre avancé -// 
    $('#btn-filtre-avance').click(function(){
            $('#filtre-avance').slideToggle('fast');
            
    });
	$('#example').on('click', 'tr', function(e) {
    	
    	var dataselected = table.rows({selected:  true}).data();
		var data = table.row( this ).data();
        if (data) {
            var dmd = data[2];
            var role="<?php echo $user_role ?>"
            if (role!="patients") {
              
                var check = document.getElementById("checkbox_"+dmd);
                
                if (check.checked == true){
                    check.checked = false;
                }else{
                    check.checked = true;
                }  
            }
            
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
   // document.getElementById("idtotalselected").value =total;
    	
}


</script>
<!-- End Datatable by Frederic smartelia -->


<?php $this->load->view('footer'); ?>
