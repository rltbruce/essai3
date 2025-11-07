<?php $this->load->view('header'); 
?>

<!-- Content Wrapper. Contains page content -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('aide'); ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom">
            <div class="tab-content">
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
					 <?php $user_role = $user["role"]; ?>
					<form  action="" method="post" id="frmDemande" enctype="multipart/form-data" >
                    <fieldset>
                            <div class="form-group">
                                <div class="row">
                                <?php
									if(in_array($user_role, ["checker","validator","checkerpseudo","validatorpseudo"])){
								?>
                                	<div class="col-xs-3">
                                        <legend><?php echo trans('manu_pharma'); ?></legend>
                                        <div>
											<?php
												$filename = site_url('manuels/pharma/DC-SUP-416 Manuel dutilisation verif valid admin V1 08dec20.pdf');
												$file = explode(".", $filename);
												$file_extension = end($file);
											?>
											<iframe src="<?php echo site_url('manuels/pharma/DC-SUP-416 Manuel dutilisation verif valid admin V1 08dec20.pdf'); ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
											<a href="<?php echo site_url('showFileManuelPharmaPd/DC-SUP-416 Manuel dutilisation verif valid admin V1 08dec20.pdf');?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a>
										</div>
									</div>
								<?php }?>
								<?php
									$langue = $this->session->userdata('site_lang'); 
										if(in_array($user_role, ["administrator","labo","administratorpseudo"])){
											switch ($langue) {
												case 'french':?>
                                					<div class="col-xs-3 text-center">
                                        				<legend><?php echo trans('guide_exportation'); ?></legend>
                                        				<div>
															<?php
																$filename = site_url('manuels/labo/DC-SUP-414 Guide d\'exportation demande laboratoire PRS V1 160523.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-414 Guide d'exportation demande laboratoire PRS V1 160523.pdf&file2=folder_name_manuel_labo"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelLaboPd") . "?file=DC-SUP-414 Guide d'exportation demande laboratoire PRS V1 160523.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
                                    				</div>
													<div class="col-xs-3 text-center">
                                        				<legend><?php echo trans('guide_labo'); ?></legend>
                                        				<div>
															<?php
																$filename = site_url('manuels/labo/DC-SUP-414 Guide d\'utilisation laboratoire V1 22oct20.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-414 Guide d'utilisation laboratoire V1 22oct20.pdf&file2=folder_name_manuel_labo"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelLaboPd")."?file=DC-SUP-414 Guide d'utilisation laboratoire V1 22oct20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
													<div class="col-xs-3 text-center">
														<legend><?php echo trans('tuto_labo'); ?></legend>
														<div>
															<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																<source src="<?php echo site_url('showFileVDD').'?file=Tuto labo FR.mp4&file2=folder_name_manuel_labo';?>" type="video/mp4">
																<p>Tuto</p>
															</video><br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelLaboV').'?file=Tuto labo FR.mp4';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
													<div class="col-xs-3 text-center">
														<legend><?php echo trans('manu_labo'); ?></legend>
														<div>
															<?php
																$filename = site_url('manuels/labo/DC-SUP-417 Manuel dutilisation laboratoire PRS V1 08dec20.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD').'?file=DC-SUP-417 Manuel dutilisation laboratoire PRS V1 08dec20.pdf&file2=folder_name_manuel_labo'; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelLaboPd').'?file=DC-SUP-417 Manuel dutilisation laboratoire PRS V1 08dec20.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
														
													</div>
												<?php
													break;
													case 'english':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_exportation'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/labo/DC-SUP-414 Export request guide laboratory PRS V1 100823.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD').'?file=DC-SUP-414 Export request guide laboratory PRS V1 100823.pdf&file2=folder_name_manuel_labo'; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelLaboPd').'?file=DC-SUP-414 Export request guide laboratory PRS V1 100823.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_labo'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/labo/DC-SUP-414 Quick user guide Laboratory V1 22oct20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD').'?file=DC-SUP-414 Quick user guide Laboratory V1 22oct20.pdf&file2=folder_name_manuel_labo'; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelLaboPd').'?file=DC-SUP-414 Quick user guide Laboratory V1 22oct20.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_labo'); ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<source src="manuels/labo/Tuto labo FR.mp4" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelLaboV').'?file=Tuto labo EN.mp4';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_labo'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/labo/DC-SUP-417 User manual laboratory PRS V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD').'?file=DC-SUP-417 User manual laboratory PRS V1 08dec20.pdf&file2=folder_name_manuel_labo'; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelLaboPd').'?file=DC-SUP-417 User manual laboratory PRS V1 08dec20.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
												<?php
													break;
														case 'espagnol':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_exportation'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/labo/DC-SUP-414 Export request guide laboratory PRS V1 100823');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-414 Export request guide laboratory PRS V1 100823.pdf&file2=folder_name_manuel_labo"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url("showFileManuelLaboPd") . "?file=DC-SUP-414 Export request guide laboratory PRS V1 100823.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_labo'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/labo/DC-GFP-414 Guia de utilizacion laboratorio ES V3 08jul25.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD').'?file=DC-GFP-414 Guia de utilizacion laboratorio ES V3 08jul25.pdf&file2=folder_name_manuel_labo'; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelLaboPd').'?file=DC-GFP-414 Guia de utilizacion laboratorio ES V3 08jul25.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_labo'); ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<source src="manuels/labo/Tuto labo FR.mp4" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelLaboV').'?file=Tuto labo EN.mp4';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_labo'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/labo/DC-GFP-417 User manual laboratory PRS V2.1.1 ES V4 07jul25.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD').'?file=DC-GFP-417 User manual laboratory PRS V2.1.1 ES V4 07jul25.pdf&file2=folder_name_manuel_labo'; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelLaboPd').'?file=DC-GFP-417 User manual laboratory PRS V2.1.1 ES V4 07jul25.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
												<?php
													break;
														case 'neerlandais':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_exportation'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/labo/DC-SUP-414 Export request guide laboratory PRS V1 100823.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD').'?file=DC-SUP-414 Export request guide laboratory PRS V1 100823.pdf&file2=folder_name_manuel_labo'; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelLaboPd').'?file=DC-SUP-414 Export request guide laboratory PRS V1 100823.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_labo'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/labo/DC-SUP-414 Quick user guide Laboratory V1 22oct20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD').'?file=DC-SUP-414 Quick user guide Laboratory V1 22oct20.pdf&file2=folder_name_manuel_labo'; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelLaboPd').'?file=DC-SUP-414 Quick user guide Laboratory V1 22oct20.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_labo'); ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<source src="manuels/labo/Tuto labo FR.mp4" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelLaboV').'?file=Tuto labo EN.mp4';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_labo'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/labo/DC-SUP-417 User manual laboratory PRS V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD').'?file=DC-SUP-417 User manual laboratory PRS V1 08dec20.pdf&file2=folder_name_manuel_labo'; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelLaboPd').'?file=DC-SUP-417 User manual laboratory PRS V1 08dec20.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
												<?php
													break;
														default:
														break;
															}
											} ?>
											</div><br/> <br/>
											<div class="row">
												<?php if(in_array($user_role, ["administrator","administratorpseudo","patients","labo"])){
													switch ($langue) {
														case 'french':?>
															<div class="col-xs-3 text-center">
																<legend><?php echo trans('guide_patient'); ?></legend>
																<div>
																	<?php
																		$filename = site_url('manuels/patient/DC-SUP-413 Guide d\'utilisation patient presta centre V1 22oct20.pdf');
																		$file = explode(".", $filename);
																		$file_extension = end($file);
																	?>
																	<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413 Guide d'utilisation patient presta centre V1 22oct20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																	<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413 Guide d'utilisation patient presta centre V1 22oct20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
																</div>
															</div>
															<div class="col-xs-3 text-center">
																<legend><?php echo trans('tuto_patient');?></legend>
																	<div>
																		<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																			<!-- <source src="showFileVDD/Tuto patient FR.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																			<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient FR.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																			<p>Tuto</p>
																		</video><br/> <br/>
																		<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient FR.mp4';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
																	</div>
																</div>
															<div class="col-xs-3 text-center">
																<legend><?php echo trans('manu_patient'); ?></legend>
																<div>
																	<?php
																		$filename = site_url('manuels/patient/DC-SUP-415 Manuel dutilisation patient prest centre V1 08dec20.pdf');
																		$file = explode(".", $filename);
																		$file_extension = end($file);
																	?>
																	<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 Manuel dutilisation patient prest centre V1 08dec20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																	<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 Manuel dutilisation patient prest centre V1 08dec20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
																</div>
															</div>
											<?php
												break;
													case 'english':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_patient');?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-413 Quick user guide patient provider center V1 2.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_patient');  ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<!-- <source src="showFileVDD/Tuto patient EN.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																	<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient EN.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient EN.mp4'; ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_patient'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-415 User manuel patient prov site V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
                                    		<?php
                                        		break;
													case 'espagnol':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_patient');?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-413-Guide_utilisation_patient_presta_centre_V1.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413-Guide_utilisation_patient_presta_centre_V1.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413-Guide_utilisation_patient_presta_centre_V1.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_patient');  ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<!-- <source src="showFileVDD/Tuto patient EN.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																	<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient EN.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient EN.mp4'; ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_patient'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-415 Manual utilisacion pacient prest centro V1_traduction 05Mat21.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 Manual utilisacion pacient prest centro V1_traduction 05Mat21.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 Manual utilisacion pacient prest centro V1_traduction 05Mat21.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
											<?php 
									   			break;
													case 'neerlandais':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_patient');?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-413 Quick user guide patient provider center V1 2.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_patient');  ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<!-- <source src="showFileVDD/Tuto patient EN.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																	<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient FR sous-titre en NL.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient FR sous-titre en NL.mp4'; ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_patient'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-415 User manuel patient prov site V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
											<?php 
									   			break;
													case 'allemand':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_patient');?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-413 Quick user guide patient provider center V1 2.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_patient');  ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<!-- <source src="showFileVDD/Tuto patient EN.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																	<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient EN.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient EN.mp4'; ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_patient'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-415 User manuel patient prov site V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
											<?php 
									   			break;
													case 'portugais':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_patient');?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-413 Quick user guide patient provider center V1 2.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_patient');  ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<!-- <source src="showFileVDD/Tuto patient EN.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																	<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient EN.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient EN.mp4'; ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_patient'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-415 User manuel patient prov site V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
											<?php 
									   			break;
													case 'italien':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_patient');?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-413 Quick user guide patient provider center V1 2.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_patient');  ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<!-- <source src="showFileVDD/Tuto patient EN.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																	<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient EN.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient EN.mp4'; ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_patient'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-415 User manuel patient prov site V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
											<?php 
									   			break;
													case 'polonais':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_patient');?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-413 Quick user guide patient provider center V1 2.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_patient');  ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<!-- <source src="showFileVDD/Tuto patient EN.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																	<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient EN.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient EN.mp4'; ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_patient'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-415 User manuel patient prov site V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
											<?php 
									   			break;
													case 'hongrois':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_patient');?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-413 Quick user guide patient provider center V1 2.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_patient');  ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<!-- <source src="showFileVDD/Tuto patient EN.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																	<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient EN.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient EN.mp4'; ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_patient'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-415 User manuel patient prov site V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
											<?php 
									   			break;
													case 'roumain':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_patient');?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-413 Quick user guide patient provider center V1 2.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_patient');  ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<!-- <source src="showFileVDD/Tuto patient EN.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																	<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient EN.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient EN.mp4'; ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_patient'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-415 User manuel patient prov site V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
											<?php 
									   			break;
													case 'tcheque':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_patient');?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-413 Quick user guide patient provider center V1 2.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_patient');  ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<!-- <source src="showFileVDD/Tuto patient EN.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																	<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient EN.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient EN.mp4'; ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_patient'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-415 User manuel patient prov site V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
											<?php 
									   			break;
													case 'grec':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('guide_patient');?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-413 Quick user guide patient provider center V1 2.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-413 Quick user guide patient provider center V1 2.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('tuto_patient');  ?></legend>
															<div>
																<video title="Tuto" preload="auto" controls width="150" height="150" title="" border-width:2px>
																	<!-- <source src="showFileVDD/Tuto patient EN.mp4/folder_name_manuel_patient" type="video/mp4"> -->
																	<source src="<?php echo site_url('showFileVDD')."?file=Tuto patient EN.mp4&file2=folder_name_manuel_patient"; ?>" type="video/mp4">
																	<p>Tuto</p>
																</video><br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientV').'?file=Tuto patient EN.mp4'; ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('manu_patient'); ?></legend>
															<div>
																<?php
																	$filename = site_url('manuels/patient/DC-SUP-415 User manuel patient prov site V1 08dec20.pdf');
																	$file = explode(".", $filename);
																	$file_extension = end($file);
																?>
																<iframe src="<?php echo site_url('showFilePDD')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf&file2=folder_name_manuel_patient"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
																<p><a href="<?php echo site_url('showFileManuelPatientPd')."?file=DC-SUP-415 User manuel patient prov site V1 08dec20.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														</div>
											<?php
												break;
												default:
												break;
								    			}
										} ?>
										<!-- start adding my faq page -->
									</div><br/><br/>
									<div class="row">
										<?php if(in_array($user_role, ["patients"])){
											switch ($langue) {
												case 'french':?>
													<div class="col-xs-3 text-center">
														<legend><?php echo trans('faq');?></legend>
														<?php
															$filename = site_url('manuels/faq/FAQ_ PRS_V1_21mai2021.pdf');
															$file = explode(".", $filename);
															$file_extension = end($file);
														?>
														<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ_ PRS_V1_21mai2021.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
														<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=FAQ_ PRS_V1_21mai2021.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													<div class="col-xs-3 text-center">
														<legend><?php echo "FAQ SPS";?></legend>
														<?php
															$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
															$file = explode(".", $filename);
															$file_extension = end($file);
														?>
														<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
														<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
													</div>
												</div>
											<?php
												break;
													case 'english':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('faq');?></legend>
															<?php
																$filename = site_url('manuels/faq/DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo "FAQ SPS";?></legend>
															<?php
																$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
											<?php
												break;
													case 'neerlandais':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('faq');?></legend>
															<?php
																$filename = site_url('manuels/faq/DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo "FAQ SPS";?></legend>
															<?php
																$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
											<?php
												break;
													case 'espagnol':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('faq');?></legend>
															<?php
																$filename = site_url('manuels/faq/DC-GFP-474 FAQ PRS V4 ES 07jul25.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-GFP-474 FAQ PRS V4 ES 07jul25.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=DC-GFP-474 FAQ PRS V4 ES 07jul25.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo "FAQ SPS";?></legend>
															<?php
																$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
											<?php
												break;
													case 'allemand':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('faq');?></legend>
															<?php
																$filename = site_url('manuels/faq/DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo "FAQ SPS";?></legend>
															<?php
																$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
											<?php
												break;
													case 'portugais':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('faq');?></legend>
															<?php
																$filename = site_url('manuels/faq/DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo "FAQ SPS";?></legend>
															<?php
																$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
											<?php
												break;
													case 'italien':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('faq');?></legend>
															<?php
																$filename = site_url('manuels/faq/DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo "FAQ SPS";?></legend>
															<?php
																$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
											<?php
												break;
													case 'polonais':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('faq');?></legend>
															<?php
																$filename = site_url('manuels/faq/DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo "FAQ SPS";?></legend>
															<?php
																$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
											<?php
												break;
													case 'hongrois':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('faq');?></legend>
															<?php
																$filename = site_url('manuels/faq/DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo "FAQ SPS";?></legend>
															<?php
																$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
											<?php
												break;
													case 'roumain':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('faq');?></legend>
															<?php
																$filename = site_url('manuels/faq/DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo "FAQ SPS";?></legend>
															<?php
																$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
											<?php
												break;
													case 'tcheque':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('faq');?></legend>
															<?php
																$filename = site_url('manuels/faq/DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo "FAQ SPS";?></legend>
															<?php
																$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
											<?php
												break;
													case 'grec':?>
														<div class="col-xs-3 text-center">
															<legend><?php echo trans('faq');?></legend>
															<?php
																$filename = site_url('manuels/faq/DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url("showFileManuelFaqPd")."?file=DC-GFP-474 FAQ PRS V4 EN 07jul25.pdf";?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
															</div>
														<div class="col-xs-3 text-center">
															<legend><?php echo "FAQ SPS";?></legend>
															<?php
																$filename = site_url('manuels/faq/FAQ SPS_VX-15Jun2023');
																$file = explode(".", $filename);
																$file_extension = end($file);
															?>
															<iframe src="<?php echo site_url('showFilePDD')."?file=FAQ SPS_VX-15Jun2023.pdf&file2=folder_name_manuel_faq"; ?>" width="150" height="150" title="" border-width:2px></iframe> <br/> <br/>
															<p><a href="<?php echo site_url('showFileManuelFaqPd').'?file=FAQ SPS_VX-15Jun2023.pdf';?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
														</div>
													</div>
											<?php
												break;
													default:
														break;
															}
										} ?>
									<!-- end add my faq page -->
                            </div>
						</form>
					 <a class="btn btn-primary" href="<?php echo site_url('/dashboard'); ?>"><?php echo trans('back'); ?></a>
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
<?php $this->load->view('footer'); ?>