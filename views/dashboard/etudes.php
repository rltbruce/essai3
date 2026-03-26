<?php $this->load->view('header'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?php echo trans('dashboard'); ?>
            <?php if ($this->session->flashdata("status_msg") != null){
                echo "<span style='color:green;'>" . $this->session->flashdata("status_msg")["msg"] . "</span>"; 
            }?>
            <!--ajout flash data file non envoyé by Bruce 07122021-->
            <?php if ($this->session->flashdata("status_msg") != null){
				if(isset($this->session->flashdata("status_msg")["msg_TO"])){
					echo "<span style='color:red;font-size: 15px;'>" . $this->session->flashdata("status_msg")["msg_TO"] . "</span>";
				}
                if(isset($this->session->flashdata("status_msg")["msg_CO"])){
					echo "<span style='color:red;font-size: 15px;'>" . $this->session->flashdata("status_msg")["msg_CO"] . "</span>";
				}
                if(isset($this->session->flashdata("status_msg")["msg_PO"])){
					echo "<span style='color:red;font-size: 15px;'>" . $this->session->flashdata("status_msg")["msg_PO"] . "</span>";
				}
                if(isset($this->session->flashdata("status_msg")["msg_BL"])){
					echo "<span style='color:red;font-size: 15px;'>" . $this->session->flashdata("status_msg")["msg_BL"] . "</span>";
				}
            }?>
        </h1>
    </section>
    <section class="content">
        <div class="nav-tabs-custom">
        <?php $user_role = $user["role"]; ?>
        <?php $this->load->view("dashboard/navigation"); ?>

        <!-- fiche 104 -->
        <ul class="nav nav-tabs">
            <li><a href="<?php echo site_url("GroupeEtude/groupe_etude"); ?>" data-toggle="tab1"><?php echo trans('groupe'); ?></a></li>
            <li class="active"><a href="<?php echo site_url("dashboard/clients"); ?>" data-toggle="tab"><?php echo trans('list_study'); ?></a></li>
            <li><a href="<?php echo site_url("dashboard/nature_de_depense"); ?>" data-toggle="tab1"><?php echo trans('nature_of_expense'); ?></a></li>
			<!-- fiche 145 -->			
			<li><a href="<?php echo site_url("CodePays/code_pays"); ?>" data-toggle="tab1"><?php echo trans('pays_code'); ?></a></li>
        </ul>
        <!-- fiche 104 -->

        <div class="tab-content">
            <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator","administratorpseudo", "checkerpseudo", "validatorpseudo"])){ echo "active"; } ?>" id="tab_1">
                <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">
                    <?php $this->load->view("dashboard/form-control"); ?>
                    <div style="margin-top:-10px; margin-bottom:10px;">
                        <a class="btn btn-primary btn-sm" id="btn-2" href="<?php echo site_url("dashboard/ajoutclient"); ?>"><i class="fa fa-plus"></i>&nbsp;&nbsp; <?php echo trans('create'); ?></a>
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
                                        <th><input type="checkbox" id="trigger-all-checkboxes" /></th>
									<th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
										<th>
                                            <?php echo trans('code');?>
                                        </th>
                                        <th>
                                           <?php echo trans('etude');?>
                                        </th>
                                        <th>
                                            Labo
                                        </th>
                                        <th>
                                            Email labo
                                        </th>
										 <th>
                                           <?php echo trans('nometprenom') ?>
                                        </th>

                                        <th>
                                           <?php echo trans('monnaie');?>
                                        </th>
                                        <th>
                                           <?php echo utf8_encode(trans('affiche_initial')); ?>
                                        </th>
                                        <th style="width: 8%;text-align: center;">
                                           <?php echo trans('cout_par_nature');?>
                                        </th>
                                        <th>
                                           <?php echo trans('cout_VPkm'); ?>
                                        </th>
                                        <th>
                                          <?php echo trans('pays'); ?>
                                        </th>
                                        <th><!--ajout colonne by Bruce 07122021-->
                                          <?php echo trans('taskOrder'); ?>
                                        </th>
                                        <th><!--ajout colonne by Bruce 07122021-->
                                          <?php echo trans('dateTaskOrder'); ?>
                                        </th>
                                        <th>
                                          <?php echo trans('changeOrderTotal'); ?>
                                        </th>
                                        <th>
                                          <?php echo trans('dateChangeOrderDernier'); ?>
                                        </th>
                                        <th>
                                          <?php echo trans('purchaseOrder'); ?>
                                        </th>
                                        <th>
                                          <?php echo trans('datePurchaseOrder'); ?>
                                        </th>
                                        <th>
                                          <?php echo trans('billCode'); ?>
                                        </th>
                                        <th>
                                          <?php echo trans('dateBillCode'); ?>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
                                        </th>
                                        <th style="min-width: 300px !important;text-align: center;">
                                            <?php echo trans('action'); ?>
                                        </th>
                                        <!--th style="width: 40px">
                                                Action
                                        </th-->
                                </tr>
								 </thead>
								<tbody>
                                <?php 
                                /* if(!empty($allcli)) : foreach($allcli as $cli):  */ //Commenter par Faniry 
                                if(!empty($allcli)) : foreach($allcli as $key => $cli): //Ajouter par Faniry 
                                ?>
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
                                                <input type="checkbox" class="checkboxes" name="checkbox[]"
                                                    value="<?php /* $cli->id */ //Commenter par Faniry 
                                                    echo $cli['id']; //Ajouter par Faniry 
                                                ?>"/>
                                            </td>
                                            <!-- 1 prime -->
											<td>
                                                
                                            </td>
                                        <td>
                                        <?php 
                                                //echo $cli->code//Commenter par Faniry 
                                                echo $cli['code']; //Ajouter par Faniry 
                                            ?>
                                        </td>
                                        <td>
                                        <?php
                                                //echo $cli->nomEtude//Commenter par Faniry 
                                                echo $cli['nomEtude']; //Ajouter par Faniry 
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                                //echo $cli->labo//Commenter par Faniry 
                                                echo $cli['labo']; //Ajouter par Faniry 
                                                ?>
                                        </td>
                                        <td>
                                            <?php //$emaillabo= $cli->laboEmail;//Commenter par Faniry 
                                                $emaillabo=$cli['laboEmail'];//Ajouter par Faniry
												$mails = explode(",",$emaillabo);
												$count = count($mails);
												for ($i=0; $i<$count; $i++ ){
													$mailss=$mails[$i];
												echo $mailss;?></br>
												<?php } ?>
                                        </td>
										<td>
                                        <?php //$nomPrenom = $cli->description;//Commenter par Faniry
                                            $nomPrenom = $cli['description'];//Ajouter par Faniry 
										    $noms = explode(",",$nomPrenom);
												$count = count($noms);
												for ($i=0; $i<$count; $i++ ){
													$nomss=$noms[$i];
													echo utf8_encode ($nomss);?></br>
												<?php } ?>
                                                
                                        </td>
                                         <td>
                                         <?php 
                                            //echo $cli->monnaie
                                            echo $cli['monnaie']; //Ajouter par Faniry  
                                            ?>
                                        </td>
                                        <td>
                                            <?php  //if ( $cli->affiche_patient == "1" ){//Commenter par Faniry 
                                                if ( $cli['affiche_patient'] == "1" ){//Ajouter par Faniry
                                                 echo trans("oui");
                                                }else{
                                                    echo trans("non");
                                                }?>
                                        </td>
                                        <td style="width: 8%;text-align: center;">
                                           
                                            <?php /* Faniry *//* if ( $cli->cout_Kmfixe == "1" ){
                                                 echo trans("oui");
                                                }else{
                                                    echo trans("non");
                                                } *//* Faniry */
                                                /* Faniry */
                                                $premierCout = null;
                                                if ($cli['cout_Kmfixe'] == "1") {
                                                    if (!empty($cli['param'])) { 
                                                        foreach ($cli['param'] as $item) {
                                                            $cout = $item->cout;
                                                            if ($premierCout === null) {
                                                                $premierCout = $cout;
                                                            }
                                                            if ($cout !== $premierCout) {
                                                                echo "Oui,varie";
                                                                break;
                                                            }
                                                        }
                                                        if ($cout === $premierCout) {
                                                            echo "Oui,unique";
                                                        }
                                                    } else {
                                                        echo trans("non"); 
                                                    }
                                                } else {
                                                    echo trans("non");
                                                }
                                                /* Faniry */
                                            ?>
                                        </td>
                                        <td style="text-align: right;">
                                           
                                           <?php //echo  $cli->cout_kmVP;//Commenter par Faniry 
                                               echo  $cli['cout_kmVP'];//Ajouter par Faniry 
                                           ?>
                                        </td>
                                        <td>
                                            <?php
                                                //echo $$cli->pays;//Commenter par Faniry 
                                                echo $cli['pays'];//Ajouter par Faniry 
                                            ?>
                                        </td>
                                        <!--ajout colonne by Bruce 07122021-->
                                        <td>
                                            <?php echo $cli['taskOrder'];?>                                           
                                        </td>
                                        <!--td style="color: #337ab7;">
                                        <?php 
                                            if ($cli['dateTaskOrder']) {                                               
                                                $dates       = new DateTime($cli['dateTaskOrder']);
                                                $resultNow   = $dates->format('d/m/Y');
                                                                echo $resultNow;
                                            }else{ 
                                                    echo "";
                                                }
                                            ?>                                         
                                        </td-->
                                        
                                            <?php 
                                                $filename = site_url($this->config->item('folder_name_justificatif_taskorder') . $cli['justificatifTaskOrder']);
                                                $file = explode(".", $filename);
                                                $file_extension = end($file);
                                                
                                                if($file_extension=="pdf")
                                                {
                                            ?><td onclick="openfile('<?php echo $cli['justificatifTaskOrder']; ?>','<?php echo site_url('showFileTOPd/');?>'); return false;" style="color: #337ab7;">
                                                    <?php 
                                                            if ($cli['dateTaskOrder']) {                                               
                                                                    $dates       = new DateTime($cli['dateTaskOrder']);
                                                                    $resultNow   = $dates->format('d/m/Y');
                                                                    echo $resultNow;
                                                            }else{ 
                                                                echo "";
                                                            }
                                                        ?>
                                                   </td>
                                            <?php

                                                }else{
                                            ?><td onclick="openfile('<?php echo $cli['justificatifTaskOrder']; ?>','<?php echo site_url('showFileTOIm/');?>'); return false;" style="color: #337ab7;" onmouseover="this.style.cursor='pointer'">
                                                        <?php 
                                                            if ($cli['dateTaskOrder']) {                                               
                                                                $dates       = new DateTime($cli['dateTaskOrder']);
                                                                $resultNow   = $dates->format('d/m/Y');
                                                                echo $resultNow;
                                                            }else{ 
                                                                echo "";
                                                            }
                                                        ?>
                                                   
                                            <?php
                                                } 
                                            ?>
                                            
                                        </td>
                                        <td>
                                            <?php echo $cli['montant_amendement'];?>
                                            
                                        </td>

                                                                                       
                                            <?php 
                                                $filename = site_url($this->config->item('folder_name_justificatif_changeorder') . $cli['justificatifChangeOrder']);
                                                $file = explode(".", $filename);
                                                $file_extension = end($file);
                                                
                                                if($file_extension=="pdf")
                                                {
                                            ?><td onclick="openfile('<?php echo $cli['justificatifChangeOrder']; ?>','<?php echo site_url('showFileCOPd/');?>'); return false;" style="color: #337ab7;" onmouseover="this.style.cursor='pointer'">
                                                  
                                                        <?php 
                                                            if ($cli['date_derniere_amendement']) {                                               
                                                                    $dates       = new DateTime($cli['date_derniere_amendement']);
                                                                    $resultNow   = $dates->format('d/m/Y');
                                                                    echo $resultNow;
                                                            }else{ 
                                                                echo "";
                                                            }
                                                        ?>
                                                    
                                                    </td>
                                            <?php

                                                }else{
                                            ?><td onclick="openfile('<?php echo $cli['justificatifChangeOrder']; ?>','<?php echo site_url('showFileCOIm/');?>'); return false;" style="color: #337ab7;" onmouseover="this.style.cursor='pointer'">
                                                   
                                                        <?php 
                                                            if ($cli['date_derniere_amendement']) {                                               
                                                                $dates       = new DateTime($cli['date_derniere_amendement']);
                                                                $resultNow   = $dates->format('d/m/Y');
                                                                echo $resultNow;
                                                            }else{ 
                                                                echo "";
                                                            }
                                                        ?>
                                                   
                                                    </td>
                                            <?php
                                                } 
                                            ?>
                                            
                                        
                                        <td>
                                            <?php echo $cli['purchaseOrder'];?>                                          
                                        </td>
                                                                                    
                                            <?php 
                                                $filename = site_url($this->config->item('folder_name_justificatif_purchaseorder') . $cli['justificatifPurchaseOrder']);
                                                $file = explode(".", $filename);
                                                $file_extension = end($file);
                                                
                                                if($file_extension=="pdf")
                                                {
                                            ?><td onclick="openfile('<?php echo $cli['justificatifPurchaseOrder']; ?>','<?php echo site_url('showFilePOPd/');?>'); return false;" style="color: #337ab7;" onmouseover="this.style.cursor='pointer'">
                                                    
                                                        <?php 
                                                            if ($cli['datePurchaseOrder']) {                                               
                                                                    $dates       = new DateTime($cli['datePurchaseOrder']);
                                                                    $resultNow   = $dates->format('d/m/Y');
                                                                    echo $resultNow;
                                                            }else{ 
                                                                echo "";
                                                            }
                                                        ?>
                                                   
                                                    </td>
                                            <?php

                                                }else{
                                            ?><td onclick="openfile('<?php echo $cli['justificatifPurchaseOrder']; ?>','<?php echo site_url('showFilePOIm/');?>'); return false;" style="color: #337ab7;" onmouseover="this.style.cursor='pointer'">
                                                 
                                                        <?php 
                                                            if ($cli['datePurchaseOrder']) {                                               
                                                                $dates       = new DateTime($cli['datePurchaseOrder']);
                                                                $resultNow   = $dates->format('d/m/Y');
                                                                echo $resultNow;
                                                            }else{ 
                                                                echo "";
                                                            }
                                                        ?>
                                                   
                                                    </td>
                                            <?php
                                                } 
                                            ?>
                                            
                                       
                                        
                                        <td>
                                            <?php echo $cli['billCode'];?>
                                            
                                        </td>
                                                                                                                                
                                            <?php 
                                                $filename = site_url($this->config->item('folder_name_justificatif_billcode') . $cli['justificatifBillCode']);
                                                $file = explode(".", $filename);
                                                $file_extension = end($file);
                                                
                                                if($file_extension=="pdf")
                                                {
                                            ?><td onclick="openfile('<?php echo $cli['justificatifBillCode']; ?>','<?php echo site_url('showFileBCPd/');?>'); return false;" style="color: #337ab7;" onmouseover="this.style.cursor='pointer'">
                                                    
                                                        <?php 
                                                            if ($cli['dateBillCode']) {                                               
                                                                    $dates       = new DateTime($cli['dateBillCode']);
                                                                    $resultNow   = $dates->format('d/m/Y');
                                                                    echo $resultNow;
                                                            }else{ 
                                                                echo "";
                                                            }
                                                        ?>
                                                    
                                                    </td>
                                            <?php

                                                }else{
                                            ?><td onclick="openfile('<?php echo $cli['justificatifBillCode']; ?>','<?php echo site_url('showFileBCIm/');?>'); return false;" style="color: #337ab7;" onmouseover="this.style.cursor='pointer'">
                                                   
                                                        <?php 
                                                            if ($cli['dateBillCode']) {                                               
                                                                $dates       = new DateTime($cli['dateBillCode']);
                                                                $resultNow   = $dates->format('d/m/Y');
                                                                echo $resultNow;
                                                            }else{ 
                                                                echo "";
                                                            }
                                                        ?>
                                                  
                                                    </td>
                                            <?php
                                                } 
                                            ?>
                                            
                                       
                                       
                                        <td>
                                            
                                            <div class="row flex-row">
                                                <div class="col-xs-6">
                                                    <a type="button" class="btn btn-block btn-primary" href="<?php echo site_url('dashboard/modifieretude/' . $cli['id']); ?>"><i class="fa fa-edit"></i> <?php echo trans('update'); ?></a>
                                                    <a type="button" class="btn btn-block btn-primary" href="<?php echo site_url('amendementEtude/showAmendement/' . $cli['id']); ?>"><i class="fa fa-edit"></i> <?php echo trans('viewamandement'); ?></a>
                                                </div>
                                                <div class="col-xs-6">
                                                    <a type="button" class="btn btn-block btn-primary" href="<?php echo site_url('dashboard/parametrageEtudes/' .$cli['id']); ?>"><i class="fa fa-edit"></i> <?php echo trans('Parametre_etude'); ?></a>
                                                    <a type="button" class="btn btn-block btn-primary" href="<?php echo site_url('dashboard/objetPrestataion/' .$cli['id']); ?>"><i class="fa fa-edit"></i> <?php echo trans('objet_prestation'); ?></a>

                                                </div>
                                            </div>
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
                                        <b><? //php echo array_sum($arr_montant) . $euros; ?></b></td>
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
                        
						<div id="dialogeexportFile" style="display: none;" align="center"  >
							<p><?php echo trans("patienter") ?></p>
						</div>
                        <!-- /.box-body -->
                    </div>
                    <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
            </div>
            <!-- nav-tabs-custom -->
        </section>
        <a id="dowload_excelEtudes" href="" download="" style="display:none;"> &nbsp</a>
    </div>
<!-- Datatable by Frederic smartelia -->
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>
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
            { //extend: 'excelHtml5', exportOptions: { columns: ':visible'}

            text: 'Excel',
                action: function () {
					var data_etude=[];
					var rowData = table.rows( { selected: true } ).data();
											
						for (var i=0; i < rowData.length;i++){
							var data_etude_current={};
							
							var daco=rowData[i][13];
							//console.log(da);
							var datecontrat="";
							if (daco) {								
									var resultco = daco.match("[0-9]{2}/[0-9]{2}/[0-9]{4}");
									if (resultco) {
										datecontrat=resultco[0];
									}
								
							}
                            var daam=rowData[i][15];
							//console.log(da);
							var dateamendement="";
							if (daam) {								
									var resultam = daam.match("[0-9]{2}/[0-9]{2}/[0-9]{4}");
									if (resultam) {
										dateamendement=resultam[0];
									}
								
							}
                            var dapurch=rowData[i][17];
                            var datpurchase="";
							if (dapurch) {								
									var resultpur = dapurch.match("[0-9]{2}/[0-9]{2}/[0-9]{4}");
									if (resultpur) {
										datpurchase=resultpur[0];
									}
								
							}
                            var dabill=rowData[i][19];
                            var datbillecode="";
							if (dabill) {								
									var resultbil = dabill.match("[0-9]{2}/[0-9]{2}/[0-9]{4}");
									if (resultbil) {
										datbillecode=resultbil[0];
									}
								
							}
                            var nometpre= rowData[i][6].split(/<br>/);
                            var nomarray=[];
                            if (nometpre) {
								nometpre.forEach(function(item){
                                    if (item) {
									    var resultnom = item.replace(/(\t|\n)/g, '');									
									    nomarray.push(resultnom);
                                    }
									
								});
							}
                            var email= rowData[i][5].split(/<br>/);
                            var emailarray=[];
                            if (email) {
								email.forEach(function(item){
                                    if (item) {
									    //var resultemail = item.replace(/(\t|\n|\\|\>|\<|\/)/g, '');
									    var resultemail = item.replace(/(\t|\n|\<i>|\<\/i>)/g, '');									
									    emailarray.push(resultemail);
                                    }
									
								});
							}
                            data_etude_current= {
											    	'code': rowData[i][2],
											    	'etude': rowData[i][3],
											    	'labo': rowData[i][4],
											    	'email':emailarray,
											    	'nometprenom': nomarray,
											    	'monnaie': rowData[i][7],
											    	'initial': rowData[i][8],
											    	'coutfixe': rowData[i][9],
											    	'coutparkm': rowData[i][10],
											    	'pays': rowData[i][11],
											    	//'objetavance': rowData[i][12],
											    	//'objetprestation': rowData[i][13],
											    	'contrat': rowData[i][12],
											    	'date_contrat': datecontrat,
											    	'amendement': rowData[i][14],
											    	'date_amendement': dateamendement,
											    	'purchase': rowData[i][16],
											    	'date_purchase': datpurchase,
											    	'bill': rowData[i][18],
											    	'date_bill': datbillecode};

						data_etude.push(data_etude_current);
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
						url:"<?php echo site_url('exportExcel/extractExcelEtudes');?>",
						data:{'data':JSON.stringify(data_etude)}, 
     					//dataType:'json',
						success:function(data){
							setTimeout(function(){
										$('#dialogeexportFile').dialog("close");
								}, 2000);
								var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(data.name)+'&filePathParent='+encodeURIComponent(data.filePathParent)+'&filePathChild='+encodeURIComponent(data.filePathChild);
                    			window.location.href = downloadUrl;
											
						}
					});
                }
            }, 
            { //extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3,4,5,6], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'
        
            text: 'PDF',
                action: function () {
					var data_etude=[];
					var rowData = table.rows( { selected: true } ).data();
											
						for (var i=0; i < rowData.length;i++){
							var data_etude_current={};
							
							var daco=rowData[i][13];
							//console.log(da);
							var datecontrat="";
							if (daco) {								
									var resultco = daco.match("[0-9]{2}/[0-9]{2}/[0-9]{4}");
									if (resultco) {
										datecontrat=resultco[0];
									}
								
							}
                            var daam=rowData[i][15];
							//console.log(da);
							var dateamendement="";
							if (daam) {								
									var resultam = daam.match("[0-9]{2}/[0-9]{2}/[0-9]{4}");
									if (resultam) {
										dateamendement=resultam[0];
									}
								
							}
                            var dapurch=rowData[i][17];
                            var datpurchase="";
							if (dapurch) {								
									var resultpur = dapurch.match("[0-9]{2}/[0-9]{2}/[0-9]{4}");
									if (resultpur) {
										datpurchase=resultpur[0];
									}
								
							}
                            var dabill=rowData[i][19];
                            var datbillecode="";
							if (dabill) {								
									var resultbil = dabill.match("[0-9]{2}/[0-9]{2}/[0-9]{4}");
									if (resultbil) {
										datbillecode=resultbil[0];
									}
								
							}
                            var nometpre= rowData[i][6].split(/<br>/);
                            var nomarray=[];
                            if (nometpre) {
								nometpre.forEach(function(item){
                                    if (item) {
									    var resultnom = item.replace(/(\t|\n)/g, '');									
									    nomarray.push(resultnom);
                                    }
									
								});
							}
                            var email= rowData[i][5].split(/<br>/);
                            var emailarray=[];
                            if (email) {
								email.forEach(function(item){
                                    if (item) {
									    //var resultemail = item.replace(/(\t|\n|\\|\>|\<|\/)/g, '');
									    var resultemail = item.replace(/(\t|\n|\<i>|\<\/i>)/g, '');									
									    emailarray.push(resultemail);
                                    }
									
								});
							}
                            data_etude_current= {
											    	'code': rowData[i][2],
											    	'etude': rowData[i][3],
											    	'labo': rowData[i][4],
											    	'email':emailarray,
											    	'nometprenom': nomarray,
											    	'monnaie': rowData[i][7],
											    	'initial': rowData[i][8],
											    	'coutfixe': rowData[i][9],
											    	'coutparkm': rowData[i][10],
											    	'pays': rowData[i][11],
											    	//'objetavance': rowData[i][12],
											    	//'objetprestation': rowData[i][13],
											    	'contrat': rowData[i][12],
											    	'date_contrat': datecontrat,
											    	'amendement': rowData[i][14],
											    	'date_amendement': dateamendement,
											    	'purchase': rowData[i][16],
											    	'date_purchase': datpurchase,
											    	'bill': rowData[i][18],
											    	'date_bill': datbillecode};

						data_etude.push(data_etude_current);
						}
                        var dem = JSON.stringify(data_etude);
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
						url:"<?php echo site_url('exportPdf/extractPdfEtude');?>",
						data:{'data':JSON.stringify(data_etude)}, 
     					dataType:'json',
						success:function(data){console.log(data) ;
							setTimeout(function(){
										$('#dialogeexportFile').dialog("close");
								}, 2000);
								var downloadUrl = '<?= base_url('dashboard/downloadTempFile/'); ?>?name=' + encodeURIComponent(data.name)+'&filePathParent='+encodeURIComponent(data.filePathParent)+'&filePathChild='+encodeURIComponent(data.filePathChild);
                    			window.location.href = downloadUrl;
											
						}
					});
                }
        
            },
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
            
            columns:[2, 3, 4, 5, 6, 12, 13, 14, 15, 16, 17, 18, 19]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () { update_count(); pagination_label(); },
        columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [13, 15, 17, 19] }, { type:"num" , targets: [12, 14, 16, 18] }],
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
		var dmd = data[2];
		//alert(dmd);
		var total = parseFloat("0.00");
	
		total = parseFloat(data[10]);
		console.log(total);
    	for (var i=0; i < dataselected.length;i++){
        	//alert(dataselected[i][2]);
        	if(dmd == dataselected[i][2]){
            	total = total - parseFloat(dataselected[i][10]);
        	}else{
        		total = total + parseFloat(dataselected[i][10]);
            }
         }
    	
    	
    	/*var span = document.getElementById("idtotal");
    	 span.textContent = total;
    	 document.getElementById("idtotalselected").value =total.toFixed(2);*/
    	 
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
	
	
	/*var span = document.getElementById("idtotal");
    	 span.textContent = total;
    	 document.getElementById("idtotalselected").value =total;*/
}
function openfile(justificatif,url){

    var screenWidth = screen.width;
    var screenHeight = screen.height;        
    window.open (url+screenWidth+"/"+screenHeight+"/"+justificatif,'_blank');
}
</script>
<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>