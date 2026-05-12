<?php $this->load->view('header'); ?>
<script>
function initi(){//<//?php echo site_url($this->config->item('folder_name_justificatif_taskorder') . $clients->justificatifTaskOrder); ?>
    var justificatifTaskOrder = "<?php echo $clients->justificatifTaskOrder;?>";
    var justificatifPurchaseOrder = "<?php echo $clients->justificatifPurchaseOrder;?>";
    var justificatifBillCode = "<?php echo $clients->justificatifBillCode;?>";
   if (justificatifTaskOrder) {
        $('#selectedfilesTaskOrder').removeAttr('required');
   }
   if (justificatifPurchaseOrder) {
        $('#selectedfilesPurchaseOrder').removeAttr('required');
   }
   if (justificatifBillCode) {
        $('#selectedfilesBillCode').removeAttr('required');
   }
    //document.getElementByName("date").value = "<//?php echo $demande->date;?>";

    var screenWidth = screen.width;
    var screenHeight = screen.height;
    var dynamicLinkTO = document.getElementById("dynamicLinkTO");
    var url= "<?php echo site_url('showFileTOIm/');?>";
    if (dynamicLinkTO) {
        dynamicLinkTO.href = url+screenWidth+"/"+screenHeight+"/"+"<?php echo $clients->justificatifTaskOrder;?>";
    }
    
    var dynamicLinkTOpdf = document.getElementById("dynamicLinkTOpdf");
    var urlpdf= "<?php echo site_url('showFileTOPd/' . $clients->justificatifTaskOrder);?>";
    if (dynamicLinkTOpdf) {
    dynamicLinkTOpdf.href = urlpdf;
    }

    var dynamicLinkCO = document.getElementById("dynamicLinkCO");
    var urlCO= "<?php echo site_url('showFileCOIm/');?>";
    if (dynamicLinkCO) {
        dynamicLinkCO.href = urlCO+screenWidth+"/"+screenHeight+"/"+"<?php echo $clients->justificatifChangeOrder;?>";
    }
    
    var dynamicLinkCOpdf = document.getElementById("dynamicLinkCOpdf");
    var urlCOpdf= "<?php echo site_url('showFileCOPd/' . $clients->justificatifChangeOrder);?>";
    if (dynamicLinkCOpdf) {
        dynamicLinkCOpdf.href = urlCOpdf;
    }

    var dynamicLinkPO = document.getElementById("dynamicLinkPO");
    var urlPO= "<?php echo site_url('showFilePOIm/');?>";
    if (dynamicLinkPO) {
        dynamicLinkPO.href = urlPO+screenWidth+"/"+screenHeight+"/"+"<?php echo $clients->justificatifPurchaseOrder;?>";
    }

    var dynamicLinkPOpdf = document.getElementById("dynamicLinkPOpdf");
    var urlPOpdf= "<?php echo site_url('showFilePOPd/' . $clients->justificatifPurchaseOrder);?>";
    if (dynamicLinkPOpdf) {
        dynamicLinkPOpdf.href = urlPOpdf;
    }

    var dynamicLinkBC = document.getElementById("dynamicLinkBC");
    var urlBC= "<?php echo site_url('showFileBCIm/');?>";
    if (dynamicLinkBC) {
        dynamicLinkBC.href = urlBC+screenWidth+"/"+screenHeight+"/"+"<?php echo $clients->justificatifBillCode;?>";
    }

    var dynamicLinkBCpdf = document.getElementById("dynamicLinkBCpdf");
    var urlBCpdf= "<?php echo site_url('showFileBCPd/' . $clients->justificatifBillCode);?>";
    if (dynamicLinkBCpdf) {
        dynamicLinkBCpdf.href = urlBCpdf;
    }
}
window.onload = initi;
</script>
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
        <?php $user_role = $user["role"];  ?>
        <?php $this->load->view("dashboard/navigation"); ?>
        <div class="tab-content">
            <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker", "validator","administratorpseudo", "checkerpseudo", "validatorpseudo"])){ echo "active"; } ?>" id="tab_1">
                <div class="box-body no-padding">
                    <?php $this->load->view("dashboard/form-control"); ?>
                    <div style="margin-top:-10px; margin-bottom:10px;">
                        <h2><?php echo trans('modif_etude'); ?> <?php $clients->labo."(".$clients->code.")"; ?></h2>
                    </div>
                <?php
                    if($user_role != "checker")
                    {
                            //$this->load->view("dashboard/multiple-checkbox");
                    }
                ?>
                <form id="global-checkboxes-forms" method="post" action="" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for=""><b><?php echo trans('study'); ?></b></label>
                            <input type="text" id="code" name="code" value="<?php echo $clients->code; ?>" class="form-control" required="required"/>
                        </div>
                        <div class="form-group">
                            <label for=""><b><?php echo trans('registration_study_name'); ?></b></label>
                            <input type="text" name="nomEtude" value="<?php echo $clients->nomEtude; ?>"class="form-control" required="required"/>
                        </div>
                        <div class="form-group">
                            <label for=""><b>Labo</b></label>
                            <input type="text"  name="labo" value="<?php echo $clients->labo; ?>" class="form-control" required="required"/>
                        </div>
                        <!--  --><div class="form-group">
                        <label for=""><b>Devise</b></label>
                            <select class="form-control" name="idDevise" required>
                        									
                        									<?php
                        							
                        								        foreach($devise as $key => $value)
                        								        {
                        								            if ($value["id"] == $clients->idDevise){?>
                        								                <option selected value="<?php echo $value["id"]; ?>"><?php echo $value["monnaie"].'  -  '.$value["pays"]; ?></option>
                        								           <?php } else {?>
                        									
                        												<option value="<?php echo $value["id"]; ?>"><?php echo $value["monnaie"].'  -  '.$value["pays"]; ?></option>
                        									<?php
                        								            }
                        								        }
                        							         ?>
                        								</select>
                        </div>
                        <?php 
                        $checked="";
                        $val="0";
                        if ($clients->cout_Kmfixe == "1"){
                            $checked="checked";
                            $val ="1";
                        }?>
                        <fieldset>
                        <div class="form-group">
                            <!-- <div class="col-xs-1"> --><!-- faniry param -->
                            <div class="col-xs-2"><!-- faniry param -->
                            	<input type="checkbox" <?php echo $checked;?>  id="cout_Kmfixe" name="cout_Kmfixe" value="<?php echo $val;?>" onchange ="javascript:cocher_cout_Kmfixe();"/> 
                           
                                <label for=""><b><?php echo trans('cout_fixeKm');?></b></label>
                                <input type="number" step=".01" id="cout_kmVP" name="cout_kmVP" value="<?php echo $clients->cout_kmVP; ?>" class="form-control"  onchange ="javascript:cocher_cout_Kmfixe();"/> 
                            </div>
                            <div class="col-xs-2">
                            <label for=""><b><?php echo trans("pays");?></b></label>
                                <input type="text" name="pays" value="<?php echo $clients->pays; ?>" class="form-control" required="required"/>
                            
                            </div>
                        </div>
                        </fieldset>
                        <br>
                        <fieldset>
                            <div class="form-group">
                                <div class="col-xs-2">
                                    <label for=""><b><?php echo trans("symboleRib");?></b></label>
                                    <!-- fiche 145 --> 
                                    <!-- <input type="text" id="symboleRib" name="symboleRib" value="<?php echo $clients->symboleRib; ?>" class="form-control" required="required"  onkeyup = "validation_symboleRib(this.value)"/>
                                    <div id="label-symboleRib"></div> -->
                                    <select id="id_code_pays" class="form-control" name="id_code_pays" required>
                                        <option value="" disabled <?php if (empty($clients->id_code_pays)) echo 'selected'; ?>>
                                            <?php echo trans("please_make_choice"); ?>
                                        </option>
                                        <?php foreach($codepays as $key => $value) { ?>
                                            <option 
                                                value="<?php echo $value["id"]; ?>" 
                                                data-rib="<?php echo $value["nombre_RIB"]; ?>" 
                                                data-bic="<?php echo $value["nombre_BIC"]; ?>" 
                                                data-phone="<?php echo $value["nombre_Tel"]; ?>"
                                                <?php if ($value["id"] == $clients->id_code_pays) echo 'selected'; ?>
                                            >
                                                <?php echo $value["symbole_RIB"]; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-xs-2">
                                    <label for=""><b><?php echo trans("nombreRib");?></b></label>
                                    <!-- fiche 145 --> 
                                    <!-- <input type="number" id="nombreRib" name="nombreRib" value="< ?php echo $clients->nombreRib; ?>" class="form-control nospin" step=1 onkeypress='return event.charCode >= 48 && event.charCode <= 57' onkeyup = "validation_nombreRib(this.value)" required="required"/>                            
                                    <div id="label-nombreRib"></div> -->
                                    <input type="number" id="nombreRib" name="nombreRib" value="" class="form-control nospin" step="1" readonly />
                                </div>
                                
                                <div class="col-xs-2">
                                    <label for=""><b><?php echo trans("nombreBic");?></b></label>
                                    <!-- fiche 145 --> 
                                    <!-- <input type="number" id="nombreBic" name="nombreBic" value="< ?php echo $clients->nombreBic; ?>" class="form-control nospin" step=1 onkeypress='return event.charCode >= 48 && event.charCode <= 57' onkeyup = "validation_nombreBic(this.value)" required="required"/>                            
                                    <div id="label-nombreBic"></div> -->
                                    <input type="number" id="nombreBic" name="nombreBic" value="" class="form-control nospin" step="1" readonly />
                                </div>
                                <div class="col-xs-2">
                                    <label for=""><b><?php echo trans("nombrePhone");?></b></label>
                                    <!-- fiche 145 --> 
                                    <!-- <input type="number" id="nombrePhone"  name="nombrePhone" value="< ?php echo $clients->nombrePhone; ?>" class="form-control nospin" step=1 onkeypress='return event.charCode >= 48 && event.charCode <= 57' onkeyup = "validation_nombrePhone(this.value)" required="required"/>                            
                                    <div id="label-nombrePhone"></div> -->
                                    <input type="number" id="nombrePhone" name="nombrePhone" value="" class="form-control nospin" step="1" readonly />
                                </div>
                            </div>
                        </fieldset>
                        <br>
                        		
                        <div class="form-group">
                            <label for=""><b>Email labo</b></label>
                            <input type="text" name="laboEmail" value="<?php echo $clients->laboEmail; ?>" class="form-control" required="required"/>
                        </div>
                        				
                        <div class="form-group">
                            <label for=""><b>Description</b></label>
                            <!--input type="text" name="noCentre" class="form-control" required="required"/-->
                            <textarea class="form-control" name="description" ><?php echo $clients->description; ?></textarea>
                        </div>
                        
                        <fieldset><!--ajout colonne by Bruce 07122021-->
                            <div class="form-group">
                                <div class="col-xs-2">
                                    <label for=""><b><?php echo trans('taskOrder');?></b></label>
                                    <input type="number" step=".01" id="taskOrder" name="taskOrder" value="<?php echo $clients->taskOrder; ?>" class="form-control" required/>
                                </div>
                                <div class="col-xs-2">
                                    <label for=""><?php echo trans('dateTaskOrder');?> <span style="color:red;">*</span></label>
                                    <div class="input-group date" style="width:100%">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input type="text" value="<?php echo $clients->dateTaskOrder; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" name="dateTaskOrder" autocomplete="on" required>
                                    </div>
                                </div>
                                <!--div class="col-xs-2">
                                    <label for=""><b><//?php echo trans('upload_proof');?></b></label>
                                    <input class="justificatifTaskOrder" id="justificatifTaskOrder" type="file" name="justificatifTaskOrder" />
                                </div-->
                                <div class="col-xs-3" style="width:49%">
                                       
                                       <legend><h4><a href="#" data-toggle="tab"><?php echo trans('justificatifTaskOrder');?></a></h4></legend>	
                                        <div style="width:100%">
                                            <?php 
                                                $filename = site_url($this->config->item('folder_name_justificatif_taskorder') . $clients->justificatifTaskOrder);
                                                $file = explode(".", $filename);
                                                $file_extension = end($file);
                                                
                                                if($file_extension=="pdf")
                                                {
                                                    ?>
                                                        <iframe src="<?php echo site_url('ViewFile/showfilePdf?file='. $clients->justificatifTaskOrder.'&file2=folder_name_justificatif_taskorder'); ?>" width="150" height="150" title="" border-width:2px></iframe> <br/>                                                                                                      
                                                        <a id="dynamicLinkTOpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
                                                        
                                                    <?php
                                                }
                                                else
                                                {
                                                    ?>
                                                        <!--<img class="fit-image" id="zoom" alt="" src="<?php echo site_url($this->config->item('folder_name_justificatif_taskorder') . $clients->justificatifTaskOrder); ?>" />-->
                                                        <img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage/'. $clients->justificatifTaskOrder.'/folder_name_justificatif_taskorder'); ?>" style="width: 100px; height: 100px;" /><br/>
													    <?php if (($clients->justificatifTaskOrder != "") && (strlen($file_extension) <=4)) { ?><br><br>
                                                        
                                                        <a id="dynamicLinkTO" href="" target="_blank" class="btn btn-primary"><?php echo trans('view_real_sieze'); ?></a>
                                                        <?php }?>
                                                    <?php
                                                } 
                                            ?>
                                            <div class="form-group">
                                                                    <!--<label for="justificatif-<?php //echo $cnt; ?>" id="label-justificatif-<?php //echo $cnt; ?>">Justificatif</label>-->
                                                                    <label id="label-justificatif"><?php echo trans('upload_proof');?></label>
                                                                    <!--<input class="justificatif" id="justificatif-<?php //echo $cnt; ?>" type="file" name="depenses_justificatif_<?php //echo $cnt; ?>" required>-->
                                                                    <input type="file"  class="justificatifTaskOrder_to_dropbox" id="justificatifTaskOrder_to_dropbox" name="justificatif_TaskOrder" style="display:none" onchange="getFileInfo(0,'selectedfilesTaskOrder','justificatifTaskOrder_to_dropbox'); "/>
                                                                    <input type="text" id="selectedfilesTaskOrder" required/>
																	<input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfiles(0,'justificatifTaskOrder_to_dropbox');" required/>
																	<label id="label-upload-justificatifTaskOrder"><span style="color:red;"></span> </label>
                                            </div>
				                        </div> 
                                    </div>
                            </div>
                        </fieldset><br>
                        <fieldset>
                            <div class="form-group" style="display: flex; align-items: flex-end;">
                                <div class="col-xs-2">
                                    <label for=""><b><?php echo trans('changeOrderTotal');?></b></label>
                                    <input type="number" step=".01" id="changeOrder" name="changeOrder" value="<?php if($amendement){echo $amendement->sum_montant;}  ?>" class="form-control" disabled/>
                                </div>
                                <div class="col-xs-2">
                                    <label for=""><?php echo trans('dateChangeOrderDernier');?> <span style="color:red;">*</span></label>
                                    <div class="input-group date" style="width:100%">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <?php $data_amendement = null;
                                                if($amendement->date_derniere){
                                                    $dates       = new DateTime($amendement->date_derniere);
                                                    $data_amendement   = $dates->format('d/m/Y');
                                                }
                                            ?>
                                            <input type="text" value="<?php echo $data_amendement ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" name="dateChangeOrder" autocomplete="on" disabled>
                                    </div>
                                </div>
                            </div>
                        </fieldset><br><br>
                        <fieldset>
                            <div class="form-group">
                                <div class="col-xs-2">
                                    <label for=""><b><?php echo trans('purchaseOrder');?></b></label>
                                    <input type="number" step=".01" id="purchaseOrder" name="purchaseOrder" value="<?php echo $clients->purchaseOrder; ?>" class="form-control" required/>
                                </div>
                                <div class="col-xs-2">
                                    <label for=""><?php echo trans('datePurchaseOrder');?> <span style="color:red;">*</span></label>
                                    <div class="input-group date" style="width:100%">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input type="text" value="<?php echo $clients->datePurchaseOrder; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" name="datePurchaseOrder" autocomplete="on" required>
                                    </div>
                                </div>
                                <div class="col-xs-3" style="width:49%">
                                       
                                       <legend><h4><a href="#" data-toggle="tab"><?php echo trans('justificatifPurchaseOrder');?></a></h4></legend>	
                                        <div style="width:100%">
                                            <?php 
                                                $filename = site_url($this->config->item('folder_name_justificatif_purchaseorder') . $clients->justificatifPurchaseOrder);
                                                $file = explode(".", $filename);
                                                $file_extension = end($file);
                                                
                                                if($file_extension=="pdf" || $file_extension=="PDF")
                                                {
                                                    ?>
                                                        <iframe src="<?php echo site_url('ViewFile/showfilePdf?file='. $clients->justificatifPurchaseOrder.'&file2=folder_name_justificatif_purchaseorder'); ?>" width="150" height="150" title="" border-width:2px></iframe> <br/>
                                                        <a id="dynamicLinkPOpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
                                                        
                                                    <?php
                                                }
                                                else
                                                {
                                                    ?>
                                                        <!--<img class="fit-image" id="zoom" alt="" src="<?php echo site_url($this->config->item('folder_name_justificatif_purchaseorder') . $clients->justificatifPurchaseOrder); ?>" />-->
                                                        <img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage/'. $clients->justificatifPurchaseOrder.'/folder_name_justificatif_purchaseorder'); ?>" style="width: 100px; height: 100px;" /><br/>
													    <?php if (($clients->justificatifPurchaseOrder != "") && (strlen($file_extension) <=4)) { ?><br><br>
                                                        
                                                        <a id="dynamicLinkPO" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
                                                        <?php }?>
                                                    <?php
                                                } 
                                            ?>
                                            <div class="form-group">
                                                                    <!--<label for="justificatif-<?php //echo $cnt; ?>" id="label-justificatif-<?php //echo $cnt; ?>">Justificatif</label>-->
                                                                    <label id="label-justificatif"><?php echo trans('upload_proof');?></label>
                                                                    <!--<input class="justificatif" id="justificatif-<?php //echo $cnt; ?>" type="file" name="depenses_justificatif_<?php //echo $cnt; ?>" required>-->
                                                                    <input class="justificatifPurchaseOrder_to_dropbox" id="justificatifPurchaseOrder_to_dropbox" type="file" name="justificatif_PurchaseOrder" style="display:none" onchange="getFileInfo(0,'selectedfilesPurchaseOrder','justificatifPurchaseOrder_to_dropbox'); "/>
                                                                    <input type="text" id="selectedfilesPurchaseOrder" required/>
																	<input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfiles(0,'justificatifPurchaseOrder_to_dropbox');"/>
																	<label id="label-upload-justificatifPurchaseOrder"><span style="color:red;"></span> </label>
                                            </div>
				                        </div> 
                                </div>
                            </div>
                        </fieldset><br>
                        <fieldset>
                            <div class="form-group">
                                <div class="col-xs-2">
                                    <label for=""><b><?php echo trans('billCode');?></b></label>
                                    <input type="number" step=".01" id="billCode" name="billCode" value="<?php echo $clients->billCode; ?>" class="form-control" required/>
                                </div>
                                <div class="col-xs-2">
                                    <label for=""><?php echo trans('dateBillCode');?> <span style="color:red;">*</span></label>
                                    <div class="input-group date" style="width:100%">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input type="text" value="<?php echo $clients->dateBillCode; ?>" data-date-format="dd/mm/yyyy"  class="form-control pull-right datepicker" name="dateBillCode" autocomplete="on">
                                    </div>
                                </div>
                                <div class="col-xs-3" style="width:49%">
                                       
                                       <legend><h4><a href="#" data-toggle="tab"><?php echo trans('justificatifBillCode');?></a></h4></legend>
                                        <div style="width:100%">
                                            <?php 
                                                $filename = site_url($this->config->item('folder_name_justificatif_billcode') . $clients->justificatifBillCode);
                                                $file = explode(".", $filename);
                                                $file_extension = end($file);
                                                
                                                if($file_extension=="pdf" || $file_extension=="PDF")
                                                {
                                                    ?>
                                                        <iframe src="<?php echo site_url('ViewFile/showfilePdf?file='. $clients->justificatifBillCode.'&file2=folder_name_justificatif_billcode'); ?>" width="150" height="150" title="" border-width:2px></iframe> <br/>                                                                                                      
                                                        <a id="dynamicLinkBCpdf" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
                                                        
                                                    <?php
                                                }
                                                else
                                                {
                                                    ?>
                                                        <!--<img class="fit-image" id="zoom" alt="" src="<?php echo site_url($this->config->item('folder_name_justificatif_billcode') . $clients->justificatifBillCode); ?>" />-->
                                                        <img class="fit-image" alt="" src="<?php echo site_url('ViewFile/showfileImage/'. $clients->justificatifBillCode.'/folder_name_justificatif_billcode'); ?>" style="width: 100px; height: 100px;" /><br/>
													    <?php if (($clients->justificatifBillCode != "") && (strlen($file_extension) <=4)) { ?><br><br>
                                                        
                                                        <a id="dynamicLinkBC" href="" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
                                                        <?php }?>
                                                    <?php
                                                } 
                                            ?>
                                            <div class="form-group">
                                                                    <!--<label for="justificatif-<?php //echo $cnt; ?>" id="label-justificatif-<?php //echo $cnt; ?>">Justificatif</label>-->
                                                                    <label id="label-justificatif"><?php echo trans('upload_proof');?></label>
                                                                    <!--<input class="justificatif" id="justificatif-<?php //echo $cnt; ?>" type="file" name="depenses_justificatif_<?php //echo $cnt; ?>" required>-->
                                                                    <input class="justificatifBillCode_to_dropbox" id="justificatifBillCode_to_dropbox" type="file" name="justificatif_BillCode" style="display:none" onchange="getFileInfo(0,'selectedfilesBillCode','justificatifBillCode_to_dropbox'); " />
                                                                    <input type="text" id="selectedfilesBillCode"/>
																	<input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfiles(0,'justificatifBillCode_to_dropbox');"/>
																	<label id="label-upload-justificatifBillCode"><span style="color:red;"></span> </label>
                                            </div>
				                        </div> 
                                </div>
                            </div>
                        </fieldset><br>
                        <?php 
                        $checkedShowPatient="";
                        $valShowPatient="0";
                        if ($clients->affiche_patient == "1"){
                            $checkedShowPatient="checked";
                            $valShowPatient ="1";
                        }
                        $checkedNoLaboValidation="";
                        if ($clients->no_labo_validation == "1"){
                            $checkedNoLaboValidation="checked";
                        }?>
                        <div class="form-group">
                            <input class="form-check-input" type="checkbox" <?php echo $checkedShowPatient;?>  id="affiche_patient" name="affiche_patient" value="<?php echo $valShowPatient;?>" onchange ="javascript:cocher_affiche_patient();"/>
                            <label class="form-check-label" for="affiche_patient"> <?php echo trans('coche_voir_initial');?></label>
                        </div>
                        <div class="form-group">
                            <input class="form-check-input" type="checkbox" <?php echo $checkedNoLaboValidation;?> id="noLaboValidation" name="no_labo_validation"/> 
                            <label class="form-check-label" for="noLaboValidation"><?php echo trans('check_no_labo_validation');?></label>                 
                        </div>
                        <div class="form-group">
                            <a href="<?php echo site_url('dashboard/clients') ?>" class="btn btn-primary"><?php echo trans('cancel'); ?></a>
                            <div style="display:none">
                                <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('edit'); ?>" />
                            </div>
                            <input type="button" id="formSubmits" name="formSubmits" class="btn btn-primary" value="<?php echo trans('edit'); ?>" onclick="checkDoublonEtudeModifier(<?php echo $clients->id;?>)"/>
                        </div>
                </form>
	</div>
<script type="text/javascript">
function  cocher_affiche_patient(){
	
	if (document.getElementById("affiche_patient").checked == true){
		document.getElementById("affiche_patient").value=1;
	}else{
		document.getElementById("affiche_patient").value=0;
	}
	//alert(document.getElementById("affiche_patient").value);
}
function  cocher_cout_Kmfixe(){
	if (document.getElementById("cout_kmVP").value > 0 ){
		document.getElementById("cout_Kmfixe").checked = true;
	}else{
		document.getElementById("cout_Kmfixe").checked = false;
	}
	
	if (document.getElementById("cout_Kmfixe").checked == true){
		document.getElementById("cout_Kmfixe").value=1;
	}else{
		document.getElementById("cout_Kmfixe").value=0;
	}
	//alert(document.getElementById("affiche_patient").value);
}
function myFunction(){
    
}
//ajout traitement file by Bruce 07122021
function getfiles(cnt,justificatif){ 
    // alert(cnt);
    if (cnt > 0){
        document.getElementById(justificatif+cnt).click();
    }else{
        //alert(justificatif);
        document.getElementById(justificatif).click(); 
    }          
            
}
function getFileInfo(cnt,selectfile_id,justificatif){
    // alert(selectfile_id);alert(justificatif);
    var fileInput = document.getElementById (justificatif);
    
    var message = "";
    if ('files' in fileInput) {
        if (fileInput.files.length == 0) {
            message = "Please browse for one or more files.";console.log('3');
        } else {
            for (var i = 0; i < fileInput.files.length; i++) {
                        
                var file = fileInput.files[i];
                if ('name' in file) {
                    message += file.name ;
                }
                else {
                    message += file.fileName;
                }
                    if ('size' in file) {
                        message += " <br>" + (file.size/1000000).toFixed(2) + " MB";
                    }
                    else {
                        message += "<br> " + (file.fileSize/1000000).toFixed(2)+ " MB";
                    }
                    if ('mediaType' in file) {
                        message += " - type: " + file.mediaType;
                    }
                }
                     console.log(message);
                 }
    } 
    else {
        if (fileInput.value == "") {
            message += "Please browse for one or more files.";
            message += "<br />Use the Control or Shift key for multiple selection.";
        }
        else {
            message += "Your browser doesn't support the files property!";
            message += "<br />The path of the selected file: " + fileInput.value;
        }
    }
    //alert(message);
    document.getElementById(selectfile_id).value = message;
            
    if ($("#justificatifTaskOrder_to_dropbox" ).val()!= ""){
       		  
        validate_proof_files("#justificatifTaskOrder_to_dropbox", "#label-upload-justificatifTaskOrder", '#formSubmit',$("#selectedfilesTaskOrder").val(),2000000);
         		
	} 
    if ($("#justificatifChangeOrder_to_dropbox" ).val()!= ""){
       		  
        validate_proof_files("#justificatifChangeOrder_to_dropbox", "#label-upload-justificatifChangeOrder", '#formSubmit',$("#selectedfilesChangeOrder").val(),2000000);
                          
    } 
    if ($("#justificatifPurchaseOrder_to_dropbox" ).val()!= ""){
       		  
        validate_proof_files("#justificatifPurchaseOrder_to_dropbox", "#label-upload-justificatifPurchaseOrder", '#formSubmit',$("#selectedfilesPurchaseOrder").val(),2000000);
                          
    }   
    if ($("#justificatifBillCode_to_dropbox" ).val()!= ""){
       		  
        validate_proof_files("#justificatifBillCode_to_dropbox", "#label-upload-justificatifBillCode", '#formSubmit',$("#selectedfilesBillCode").val(),2000000);
                          
    }    
}
//jQuery form validation function for the proof files (justificatif et RIB)
function validate_proof_files(input_id, label_id, input_submit, label_text,taill)
        {
            //alert("inpu"+input_id);
                //Get photo infos
                var data_image = $(input_id).prop('files');
                var size = data_image[0]["size"];
                var type = data_image[0]["type"];
				var txt_taill = taill/1000000;
                //The file needs to be an image or a pdf and the size needs to be less than 8MB
               //alert(type);
                if(type != "image/jpg" && type != "image/jpeg" && type != "image/png" && type != "image/gif" && type != "application/pdf" || size > taill)
                {
                        $(label_id).addClass("justificatif-error");
                        $(label_id).html("<i class='fa fa-warning'></i> " + label_text + "<?php echo trans('proofs_msg')?>"+txt_taill+"MB");
                        $(input_submit).attr("disabled", "disabled");

                        return false;
                }
                else
                {
                        $(label_id).removeClass("justificatif-error");
                       // alert(label_text);
                        $(label_id).html('<span style="color:#157095 ;">'+label_text+'</span>');
                        $(input_submit).removeAttr("disabled");

                        return true;
                }
        }      
    
   
    function validation_nombreRib(value){
        var result=false;
        if (value>0) {
            $("#formSubmit").removeAttr("disabled");
            $("#label-nombreRib").removeAttr("style");
            $("#label-nombreRib").html("");
            result=true;
                        
        }else{
            $("#formSubmit").attr("disabled", "disabled");
            $("#label-nombreRib").css('color','red');
            $("#label-nombreRib").html("<i class='fa fa-warning'></i> <?php echo trans('nombreRib_error')?>");
            result=false;
        }
        return result;
    }
    
    function validation_nombreBic(value){
        var result=false;
        if (value>0) {
            $("#formSubmit").removeAttr("disabled");
            $("#label-nombreBic").removeAttr("style");
            $("#label-nombreBic").html("");
            result=true;
                        
        }else{
            $("#formSubmit").attr("disabled", "disabled");
            $("#label-nombreBic").css('color','red');
            $("#label-nombreBic").html("<i class='fa fa-warning'></i> <?php echo trans('nombreBic_error')?>");
            result=false;
        }
        return result;
    }
    function validation_nombrePhone(value){
        var result=false;
        if (value>0) {
            $("#formSubmit").removeAttr("disabled");
            $("#label-nombrePhone").removeAttr("style");
            $("#label-nombrePhone").html("");
            result=true;            
        }else{
            $("#formSubmit").attr("disabled", "disabled");
            $("#label-nombrePhone").css('color','red');
            $("#label-nombrePhone").html("<i class='fa fa-warning'></i> <?php echo trans('nombrePhone_error')?>");
            result=false;
        }
        return result;
    }
    function validation_symboleRib(value){
        var result=false;
        if (value) {
            $("#formSubmit").removeAttr("disabled");
            $("#label-symboleRib").removeAttr("style");
            $("#label-symboleRib").html("");
            result=true;
                        
        }else{
            $("#formSubmit").attr("disabled", "disabled");
            $("#label-symboleRib").css('color','red');
            $("#label-symboleRib").html("<i class='fa fa-warning'></i> <?php echo trans('symboleRib_error')?>");
            result=false;
        }
        return result;
    }
    
    function checkDoublonEtudeModifier(id) {
        /* fiche 145 */ 
        var code=$("#code").val();
        /* var nombrePhone = $("#nombrePhone").val();
         var nombreRib = $("#nombreRib").val();
         var nombreBic = $("#nombreBic").val();
         var symboleRib = $("#symboleRib").val();
         
         var resu = false;
         var resu1 = false;
         var resu2 = false;
         var resu3 = false;
         var resu4 = false;
         
         resu1 = validation_nombrePhone(nombrePhone);
         resu2 = validation_nombreRib(nombreRib);
         resu3 = validation_nombreBic(nombreBic);
         resu4 = validation_symboleRib(symboleRib);
         
         //alert (resu +','+resu1+','+resu2);
         if ((resu1==false && resu2==false && resu3==false && resu4==false ) || (resu1==false || resu2==false || resu3==false || resu4==false)){
             alert ("<?php echo  trans('invalid_champ') ?>");
         }else { */
            $.ajax({
                    type: "POST",
                    url:"<?php echo site_url('dashboard/checkDoublonEtudeModifier');?>",
                    data: {'code':code,'id':id},
                    success: function (resultdoublon) {
                        var dataEtude= JSON.parse(resultdoublon);
                        console.log(dataEtude);
                        if (dataEtude.etude.length!=0) {
                            alert ("<?php echo  trans('message_doublon_etude') ?>"+code);
                        }else{
                            console.log(dataEtude);
                            //document.getElementById('formSubmit').click();
                            if (dataEtude.etude.length!=0) {
                                alert ("<?php echo  trans('message_doublon_etude') ?>"+" "+code);
                            }else{
                                //document.getElementById('formSubmit').click();
                                $( "#formSubmit" ).click();
                            } 
                            
                            
                        }
                    }
                });  
             //$( "#formSubmit" ).click();
         //}
        
    }

    /* fiche 145 */ 
    const select = document.getElementById('id_code_pays');
    const inputRib = document.getElementById('nombreRib');
    const inputBic = document.getElementById('nombreBic');
    const inputPhone = document.getElementById('nombrePhone');

    function majChamps() {
        const selected = select.options[select.selectedIndex];
        const rib = selected.getAttribute('data-rib');
        const bic = selected.getAttribute('data-bic');
        const phone = selected.getAttribute('data-phone');

        // Met à jour les inputs
        inputRib.value = rib;
        inputBic.value = bic;
        inputPhone.value = phone;
    }

    // Met à jour les champs lorsqu'on change le pays
    select.addEventListener('change', majChamps);

    // Initialise les champs au chargement de la page
    window.addEventListener('DOMContentLoaded', majChamps);
</script>
<?php $this->load->view('footer'); ?>


