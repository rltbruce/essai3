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
                    <div class="tab-pane <?php if (in_array($user_role, ["administrator", "checker", "validator", "labo","administratorpseudo", "checkerpseudo", "validatorpseudo"])) {echo "active";} ?>" id="tab_1">
                        <!-- /.box-header -->
                    <!-- /modified by Samuel 07/09/2021 -->
                     <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                     <!--<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">-->
                            <!-- Form control -->
                            <?php $this->load->view("dashboard/form-control"); ?>
							<div style="margin-top:-10px; margin-bottom:10px;">
                        <?php if (in_array($user_role, ["administrator","administratorpseudo"])) { ?>
                            <a class="btn btn-primary btn-sm" id="btn-2" href="<?php echo site_url("users/createUser"); ?>"><i class="fa fa-plus"></i>&nbsp;&nbsp; <?php echo trans('create'); ?></a>
                        <?php } ?>
                    </div>
                            <!-- End Form control -->
					<form id="global-checkboxes-form" method="post" action="">
                            <div id="filtre-avance" class="searchPanes" style="display : none ;"></div>
							<table id="example" class="table table-striped">
                                <!--?php if ("labo" === $user_role): ?>-->
                                    <thead>
									<tr>
                                        <th><input type="checkbox" id="trigger-all-checkboxes" /></th>
									<th align="center"><?php echo trans('tous'); ?><input type="checkbox" id="trigger1-all-checkboxes" onchange="selectAll();"/></th>
                                    <!--th>
                                            Id
                                        </th-->
										<th>
                                            <?php echo trans('gender'); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('firstname'); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('name'); ?>
                                        </th>
                                        <th>
                                            <?php echo trans('role'); ?>
                                        </th>
										<th>
                                           <?php echo trans('type'); ?>
                                        </th>
										<th>
                                          Email
                                        </th>
										<!--th>
                                            <?php echo trans('label_password'); ?>
                                        </th-->
                                        <th>
                                            <?php echo trans('status'); ?>
                                        </th>

                                        <th>
                                            <?php echo trans('numero_telephone'); ?>
                                        </th>
										<th>
                                            <?php echo trans('numero_rib_first'); ?>
                                        </th>
										<!--th>
                                            <?php echo trans('numero_bic_first'); ?>
                                        </th-->
										<th>
                                            <?php echo trans('upload_first'); ?>
                                        </th>
										<th>
                                            <?php echo trans('numero_rib_last'); ?>
                                        </th>
										<!--th>
                                            <?php echo trans('numero_bic_last'); ?>
                                        </th-->
										<th>
                                            <?php echo trans('upload_last'); ?>
                                        </th>
										<th>
                                            <?php echo trans('second_login'); ?>
                                        </th>
										<th>
                                            <?php echo trans('date_modif_mdp'); ?>
                                        </th>
										<th>
                                            <?php echo trans('code_etude'); ?>
                                        </th>
                                        <?php if (in_array($user_role, ["administrator","administratorpseudo"])) { ?>
                                        <th>
                                            <?php echo trans('action'); ?>
                                        </th>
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


                               <?php if(!empty($alluser)) : foreach($alluser as $usr): 
                                        if(isset($_GET["query"]))
                                        {
                                                $usr->gender = highlight($usr->gender, $_GET["query"]);
                                                $usr->username = highlight($usr->username, $_GET["query"]);
                                                $usr->name = highlight($usr->name, $_GET["query"]);
                                                //$usr->type_user = highlight($usr->type_user, $_GET["query"]);
												$usr->role = highlight($usr->role, $_GET["query"]);
												$usr->email = highlight($usr->email, $_GET["query"]);
												$usr->password = highlight($usr->password, $_GET["query"]);
												$usr->status = highlight($usr->status, $_GET["query"]);
												//$usr->created = highlight($usr->created, $_GET["query"]);
												//$usr->modified = highlight($usr->modified, $_GET["query"]);

                                        }
                                ?>
								<?php if  ($usr->type != 'A'){ ?>
                                    <?php if (in_array($usr->idEtude, ["138", "155", "149","158", "244", "176", "175", "255", "148", "183", "262", "261", "200", "199", "218", "210", "215", "217", "232", "250", "303", "308","152","172","173","174","177","178","179","182","184","185","186","187","188","192","193","194","195","197","198","202","203","204","205","206","207","208","211","212","213","214","222","223","224","225","226","227","228","231","233","236","239","242","243","257","259","264","268","269","274","287","289","301","304","315"]) && in_array($this->session->userdata('userId'), ["834", "1413", "165","187", "2492", "568", "1105"])) { ?>
                                <?php }else{ ?>
                                    <tr>
                                        <td>
                                        <?php echo $usr->id; ?> 
                                            </td>
                                            <!-- 1 prime -->
											<td style="width: 8%;text-align: center;">
                                            <input type="checkbox" id="checkbox_<?php echo $usr->id; ?>" class="checkboxes" name="checkbox[]"
                                            value="<?php echo $usr->id; ?>"/>
                                            </td>
										<!--td>
										<?php echo $usr->id; ?>
										</td-->
										<td>
                                                <?php if ($usr->gender=='M') echo trans('registration_man');  
													 elseif ($usr->gender=='F') echo trans('registration_wife');
												?>
                                        </td>
                                        
                                         
                                        <?php if (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $usr->type=='P') { ?>
                                        
                                            <td><?php echo pseudonymizeName('', html_escape($usr->prenom)); ?></td>
                                        <?php }else{ ?>
                                            <td><?php echo html_escape($usr->prenom); ?></td>
                                        <?php } ?>
                                        
                                        <?php if (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $usr->type=='P') { ?>
                                        
                                            <td><?php echo pseudonymizeName(html_escape($usr->nom), ''); ?></td>
                                        <?php }else{ ?>
                                            <td><?php echo html_escape($usr->nom); ?></td>
                                        <?php } ?>
                                        <td>
                                                <?php if ($usr->role=='administrator') echo trans('administrator');  
													 elseif ($usr->role=='checker') echo trans('verificator');
													elseif ($usr->role=='validator') echo trans('validator');	
													elseif ($usr->role=='patients') echo "Patient";
													elseif ($usr->role=='labo') echo "Labo";
                                                    elseif ($usr->role=='administratorpseudo') echo trans('administratorpseudo');
                                                    elseif ($usr->role=='checkerpseudo') echo trans('verificatorpseudo');
													elseif ($usr->role=='validatorpseudo') echo trans('validatorpseudo');
													?>
                                        </td>
										<td>
                                                <?php if ($usr->type=='P') echo "Patient";  
													 elseif ($usr->type=='T') echo trans('Prestataire');
													 elseif ($usr->type=='L') echo "Labo";
													 elseif ($usr->type=='H') echo "Pharma";
													 elseif ($usr->type=='C') echo utf8_encode(trans('Centre_investigation'));
												?>
                                        </td>
                                        <?php if (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $usr->type=='P') { ?>
                                        
                                            <td><?php echo pseudonymizeEmail($usr->email, $usr->nom, $usr->prenom); ?></td>
                                        <?php }else{ ?>
                                            <td><?php echo html_escape($usr->email); ?></td>
                                        <?php } ?>
										<!--td>
                                            <?php echo $usr->password; ?>
                                        </td-->
                                        <td>
                                            <!-- fiche 134 -->
                                                <!-- < ?php if ($usr->status==1) echo trans('active');  elseif ($usr->status==0) echo trans('desactive'); ?> -->
                                                <?php if ($usr->status==1) echo trans('active');  elseif ($usr->status==0) echo trans('desactive'); elseif ($usr->status==2) echo trans('bloque'); ?>
                                        </td>
                                        
                                        <?php if (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $usr->type=='P') { ?>
                                        
                                            <td><?php echo pseudonymizePhone(html_escape($usr->phone)); ?></td>
                                        <?php }else{ ?>
                                            <td><?php echo html_escape($usr->phone); ?></td>
                                        <?php } ?>
                                        
                                        <?php if (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $usr->type=='P') { ?>
                                        
                                            <td><?php echo pseudonymizeRib($usr->ribPaiementFirst); ?></td>
                                        <?php }else{ ?>
                                            <td><?php echo html_escape($usr->ribPaiementFirst); ?></td>
                                        <?php } ?>
										<!--td>
                                                <?php echo html_escape($usr->bicPaiementFirst); ?>
                                        </td-->
										<td>
                                            
                                            <div class="form-group row">
                                            <?php       $fil=$usr->ribUploadFirst;
                                                        $filename = site_url($this->config->item('folder_name_rib') . $usr->ribUploadFirst);
                                                        $file = explode(".", $filename);
                                                        $file_extension = end($file);
                                                        $fileExiste=false;
                                                        if ($usr->ribUploadFirst!="" && $usr->ribUploadFirst!="undefined") { 
                                                            $fileExiste=true;                                                           
                                                            /*< if (!file_exists($this->config->item('folder_name_rib') . $usr->ribUploadFirst)) {
                                                                $fileExiste=false;
                                                            }*/
                                                        }
                                                            ?>
                                                <div class="col-xs-8">
                                                    <?php if($file_extension=="pdf" || $file_extension=="PDF"){ if (!$fileExiste) {?>
                                                            <!--<img class="" width="40" height="50" alt="" src="<?php echo site_url($this->config->item('folder_name_rib') . "fichier_vide.png"); ?>" />-->
                                                        <?php }else{ ?>  
                                                           <!-- <iframe id="id_ifram-<?php echo $usr->id; ?>" class="afficheribifram" src="<?php echo site_url($this->config->item('folder_name_rib') . $usr->ribUploadFirst); ?>" width="50" height="50" align="middle" scrolling="no" border-width:2px></iframe> -->
                                                        <?php } ?>
                                                        <!-- fiche 130 -->
                                                        <!-- < ?php if($fileExiste && !in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && ($usr->type=='P' || $usr=='T')){ ?> -->
                                                        <?php if($fileExiste && in_array($user_role, array('validator', 'checker','admnistrator'))){ ?>
                                                            
                                                                <div style="margin-top:3px; min-width:50px;padding-top:0;padding-bottom:0;" id="viewbrn-<?php echo $usr->id; ?>" class="btn btn-block btn-primary btn-sm viewbrn" onclick="viewfile('<?php echo $usr->ribUploadFirst; ?>','pdf','<?php echo $usr->id; ?>');"><?php echo trans('voir'); ?></div>                                                        
                                                            
                                                            <?php } ?>
                                                    <?php }else{ ?>
                                                        <?php if($fileExiste){ ?> 
                                                            <!--<img class="" width="50" height="50" alt="" src="<?php echo site_url($this->config->item('folder_name_rib') . $usr->ribUploadFirst); ?>" />-->
                                                        <?php }else{ ?>
                                                            <!-- <img class="" width="40" height="50" alt="" src="<?php echo site_url($this->config->item('folder_name_rib') . "fichier_vide.png"); ?>" />-->
                                                             <?php } ?>
                                                            <!-- fiche 130 -->
                                                        <!-- < ?php if($fileExiste && !in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && ($usr->type=='P' || $usr=='T')){ ?> -->
                                                        <?php if($fileExiste && in_array($user_role, array('validator', 'checker','admnistrator'))){ ?>
                                                            <div style="margin-top:3px; min-width:50px;padding-top:0;padding-bottom:0;" id="viewbrn-<?php echo $usr->id; ?>" class="btn btn-block btn-primary btn-sm viewbrn" onclick="viewfile('<?php echo $usr->ribUploadFirst; ?>','jpg','<?php echo $usr->id; ?>');"><?php echo trans('voir'); ?></div>
                                                        <?php } ?>
                                                    <?php } ?>

                                                </div>
                                                <div class="col-xs-2 viewfile"> </div>
                                                
											</div>	               
                                        </td>
                                        
                                        <?php if (in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && $usr->type=='P') { ?>
                                        
                                            <td><?php echo pseudonymizeRib(html_escape($usr->ribPaiementLast)); ?></td>
                                        <?php }else{ ?>
                                            <td><?php echo html_escape($usr->ribPaiementLast); ?></td>
                                        <?php } ?>
										<!--td>
                                                <?php echo html_escape($usr->bicPaiementLast); ?>
                                        </td-->
										<td>
                                            
                                            <div class="form-group row">
                                            <?php       $fil=$usr->ribUploadLast;
                                                        $filename = site_url($this->config->item('folder_name_rib') . $usr->ribUploadLast);
                                                        $file = explode(".", $filename);
                                                        $file_extension = end($file);
                                                        $fileExiste=false;
                                                        if ($usr->ribUploadLast!="" && $usr->ribUploadLast!="undefined") { 
                                                            $fileExiste=true;                                                           
                                                            /*if (!file_exists($this->config->item('folder_name_rib') . $usr->ribUploadLast)) {
                                                                $fileExiste=false;
                                                            }*/
                                                        }
                                                            ?>
                                                <div class="col-xs-8">
                                                    <?php if($file_extension=="pdf" || $file_extension=="PDF"){ if (!$fileExiste) {?>
                                                           <!-- <img class="" width="40" height="50" alt="" src="< ?php echo site_url($this->config->item('folder_name_rib') . "fichier_vide.png"); ?>" />-->
                                                        <?php }else{ ?>  
                                                            <!--<iframe id="id_ifram-< ?php echo $usr->id; ?>" class="afficheribifram" src="< php echo site_url($this->config->item('folder_name_rib') . $usr->ribUploadLast); ?>" width="50" height="50" align="middle" scrolling="no" border-width:2px></iframe> -->
                                                        <?php } ?>
                                                        <!-- fiche 130 -->
                                                        <!-- < ?php if($fileExiste && !in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && ($usr->type=='P' || $usr=='T')){ ?>  -->
                                                            <?php if($fileExiste && in_array($user_role, array('validator', 'checker','admnistrator'))){ ?>
                                                            
                                                                <div style="margin-top:3px; min-width:50px;padding-top:0;padding-bottom:0;" id="viewbrn-<?php echo $usr->id; ?>" class="btn btn-block btn-primary btn-sm viewbrn" onclick="viewfile('<?php echo $usr->ribUploadLast; ?>','pdf','<?php echo $usr->id; ?>');"><?php echo trans('voir'); ?></div>                                                        
                                                            
                                                            <?php } ?>
                                                    <?php }else{ ?>
                                                        <?php if($fileExiste){ ?> 
                                                           <!-- <img class="" width="50" height="50" alt="" src="< ?php echo site_url($this->config->item('folder_name_rib') . $usr->ribUploadLast); ?>" />-->
                                                        <?php }else{ ?>
                                                            <!-- <img class="" width="40" height="50" alt="" src="< ?php echo site_url($this->config->item('folder_name_rib') . "fichier_vide.png"); ?>" />-->
                                                             <?php } ?>
                                                            <!-- fiche 130 -->
                                                        <!-- < ?php if($fileExiste && !in_array($user_role, [ "administratorpseudo", "validatorpseudo", "checkerpseudo"]) && ($usr->type=='P' || $usr=='T')){ ?> -->
                                                            <?php if($fileExiste && in_array($user_role, array('validator', 'checker','admnistrator'))){ ?>
                                                            <div style="margin-top:3px; min-width:50px;padding-top:0;padding-bottom:0;" id="viewbrn-<?php echo $usr->id; ?>" class="btn btn-block btn-primary btn-sm viewbrn" onclick="viewfile('<?php echo $usr->ribUploadLast; ?>','jpg','<?php echo $usr->id; ?>');"><?php echo trans('voir'); ?></div>
                                                        <?php } ?>
                                                    <?php } ?>

                                                </div>
                                                <div class="col-xs-2 viewfile"> </div>
                                                
											</div>	              
                                        </td>
										<td>
                                                <?php echo $usr->login_code; ?>
                                        </td>
										<td>
                                                <?php echo date_format(date_create($usr->dateModifPwd), "d/m/Y"); ?>
                                        </td>
										<td>
                                                <?php echo $usr->code; ?>
                                        </td>
                                        <?php if (in_array($user_role, ["administrator"])) { ?>
                                            <td style="white-space : nowrap;">
                                                <a class="btn btn-primary" href="<?php echo site_url('dashboard/modifieruser/' . $usr->id); ?>"><i class="fa fa-edit"></i> <?php echo trans('update'); ?></a>
                                                <?php if (in_array($usr->role, ["labo", "patients"])) {?>
                                                <a class="btn btn-primary" href="<?php echo site_url("dashboard/demanduser/".$usr->id)?>" ><i class="fa fa-edit"></i><?php echo trans('list_all_demand'); ?></a>
                                                <a class="btn btn-primary" href="<?php echo site_url("dashboard/etudesuser/".$usr->id)?>" ><i class="fa fa-edit"></i><?php echo trans('list_study'); ?></a>
                                        <?php }?>
                                       </td>
                                       <?php }elseif(in_array($user_role, ["administratorpseudo"])){ ?>
                                            <td style="white-space : nowrap;">
                                                    <?php if ($usr->type_user!="P") {?>
                                                        <a class="btn btn-primary" href="<?php echo site_url('dashboard/modifieruser/' . $usr->id); ?>"><i class="fa fa-edit"></i> <?php echo trans('update'); ?></a>
                                                        <?php if (in_array($usr->role, ["labo", "patients"])) {?>
                                                        <a class="btn btn-primary" href="<?php echo site_url("dashboard/demanduser/".$usr->id)?>" ><i class="fa fa-edit"></i><?php echo trans('list_all_demand'); ?></a>
                                                        <a class="btn btn-primary" href="<?php echo site_url("dashboard/etudesuser/".$usr->id)?>" ><i class="fa fa-edit"></i><?php echo trans('list_study'); ?></a>
                                                    <?php }?>
                                                    <!-- fiche 130 -->
                                                    <?php }else{ ?>
                                                        <a class="btn btn-primary" href="<?php echo site_url("dashboard/demanduser/".$usr->id)?>" ><i class="fa fa-edit"></i><?php echo trans('list_all_demand'); ?></a>
                                                        <a class="btn btn-primary" href="<?php echo site_url("dashboard/etudesuser/".$usr->id)?>" ><i class="fa fa-edit"></i><?php echo trans('list_study'); ?></a>
                                                    <?php } ?>
                                            </td>
                                        <?php } ?>
                                       
                                        
                                    </tr>
                                    <?php } ?>
                                    <?php } ?>
                                <?php endforeach; endif; ?>
								</tbody>
                                <!--<tr>
                                    <td colspan="7" style="text-align:right"><b>Total : </b></td>
                                    <td colspan="5" style="text-align:left">
                                        <b><?php //echo array_sum($arr_montant) . $euros; ?></b></td>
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
		<a id="dowload_fileclick" type="hidden" href="" target="_blank" class="btn btn-primary"></a>
    </div>
<!-- Datatable by Frederic smartelia -->
<script type="text/javascript">
    /* fiche 130 */
    function viewfile1(files,extension,id){
        
        var screenWidth = screen.width;
        var screenHeight = screen.height;
        if (extension=="pdf") {
            
            var urlpdf= "<?php echo site_url('showFilePdPsUser/')?>";
            var url= urlpdf+screenWidth+"/"+screenHeight+"/"+id+"/r/"+files;console.log(url);
            document.getElementById('dowload_fileclick').href = url;
            //document.getElementById('dowload_fileclick').download = file;
            document.getElementById("dowload_fileclick").click();
        }else{
            
            //var url = "<?php echo site_url($this->config->item('folder_name_rib')); ?>"+files;
            var urlpdf= "<?php echo site_url('showFileImPsUser/')?>";
            var url= urlpdf+screenWidth+"/"+screenHeight+"/"+id+"/r/"+files;console.log(url);
            document.getElementById('dowload_fileclick').href = url;
            //document.getElementById('dowload_fileclick').download = file;
            document.getElementById("dowload_fileclick").click();
        }
            
    }

    function viewfile(files, extension, id) {
        var screenWidth = screen.width; 
        var screenHeight = screen.height;
        var urlpdf;

        // Si l'utilisateur est un administrateur
        <?php if ($user_role == "administrator") { ?>
            if (extension == "pdf" || extension == "PDF") {
                // URL pour les PDF pour les administrateurs
                urlpdf = "<?php echo site_url('showFileRibPd/')?>"; 
                var url = urlpdf +  "/"  + files;
                console.log(url);

            } else {
                // URL pour les autres fichiers (images, etc.) pour les administrateurs
                urlpdf = "<?php echo site_url('showFileRibIm/')?>"; 
                var url = urlpdf + screenWidth + "/" + screenHeight + "/" + files;
                console.log(url);
                
            }
            
        <?php } else { ?>
            // Si ce n'est pas un administrateur, utiliser les URL d'origine
            if (extension == "pdf" || extension == "PDF") {
                urlpdf = "<?php echo site_url('showFilePdPsUser/')?>"; // URL pour les PDF pour les autres utilisateurs
                
                var url = urlpdf + screenWidth + "/" + screenHeight + "/" + id + "/r/" + files;
                console.log(url);
            } else {
                urlpdf = "<?php echo site_url('showFileImPsUser/')?>"; // URL pour les autres fichiers (images, etc.) pour les autres utilisateurs
                
                var url = urlpdf + screenWidth + "/" + screenHeight + "/" + id + "/r/" + files;
                console.log(url);
            }
        <?php } ?>

        

        document.getElementById('dowload_fileclick').href = url;
        // document.getElementById('dowload_fileclick').download = file; // Si vous souhaitez forcer le téléchargement
        document.getElementById("dowload_fileclick").click();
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
        if ( nb_infos == 7 ) { $('.dataTables_info').html('<?php echo trans('all_user'); ?> : <strong>'+ infos[5] + '</strong> | <?php echo trans('user_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong> '+ infos[3] +'</strong>' ); }
        else { $('.dataTables_info').html('<?php echo trans('all_user'); ?> : <strong>'+ infos[9] + '</strong> | <?php echo trans('search_result'); ?> : <strong>'+ infos[5] +' </strong>| <?php echo trans('user_affiche'); ?> : <strong>'+ infos[1]+ '</strong> <?php echo trans('jusqua'); ?> <strong>'+ infos[3] +'</strong>' ); }
    }

    //- Option du datatable -//
    var table = $('#example').DataTable( {
        lengthChange: false,
		pageLength: 50,
        buttons: ['excel', 'pdf'],
        buttons: [
            { extend: 'excelHtml5', exportOptions: { columns: [ 2, 3,4,5,6,7,8], modifier: { selected: true }}}, 
            { extend: 'pdfHtml5', exportOptions: { columns: [ 2, 3,4,5,6,7,8,10], modifier: { selected: true } }, orientation: 'landscape', pageSize: 'LEGAL'},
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
			columns: [ 3,4,5,6,7,8,10]
        },
        language: { sSearch: '<i style="color : #ffffff; font-size: 1.4em;" class="fa fa-search" aria-hidden="true"></i>', searchPlaceholder: "<?php echo trans('search'); ?>"},
        paging : true,
        drawCallback: function () { var api = this.api(); $( api.table().footer() ).html( '<tr><td colspan="11">') +'</td></tr>' ; update_count(); pagination_label(); },
        columnDefs: [ { visible: false , targets : 0 }, { type : 'date-eu' , targets : [6,9,10] }, { type:"num" , targets: 1 }]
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
		if(data){
            var dmd = data[0]; 
		    var total = parseFloat("0.00");
	
           // total = parseFloat(data[11]);
            var check = document.getElementById("checkbox_"+dmd);
            if (check.checked == true){
                check.checked = false;
            }else{
                check.checked = true;
            }
        }    	 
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
       	for (var i=0; i < datarow.count() ;i++){
       		dmd = dataselected[i][0];
       	}       		
       	$(allPages).find('input[type="checkbox"]').prop('checked', true);
       	$(this).toggleClass('allChecked');	
    }else{
       	datarow.deselect();
       	$(allPages).find('input[type="checkbox"]').prop('checked', false);
       	$(this).toggleClass('allChecked');      		
       		
    }
}

</script>
<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>