<?php $this->load->view('header'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Liste des clients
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
                <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker","administratorpseudo", "checkerpseudo"])){ echo "active"; } ?>" id="tab_1">
                    <!-- /.box-header -->
                    <!-- /modified by Samuel 07/09/2021 -->
                     <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;min-height: 350px; height: auto;">
                     <!--<div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">-->
                        <!-- Form control -->
                        <?php $this->load->view("dashboard/form-control"); ?>
                        <!-- End Form control -->
						
                        <table class="table table-striped">
                            <tr>
                                <th><input type="checkbox" /></th>

                                <th>
									<?php filter_like_excel("Etude", "code", "codeEtude", $new_demands, $all_demands); ?>
								</th>
								
								<th>
									<?php filter_like_excel("Initiales", "initialesPatient", "initialesPatient", $new_demands, $all_demands); ?>
								
									<!--
									<div class="dropdown dashboard-dropdown">
										<span class="dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											Initiales
											<?php sort_icon("initialesPatient"); ?>
											<?php filter_icon("initialesPatient"); ?>
										</span>
									
										<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
											<form method="post" action="">
												<div class="entry-list">
													<?php
														$initialesPatients = [];
														
														foreach($new_demands as $dem)
														{
															$new_demands_array[] = $dem->initialesPatient;
														}
														
														if(!isset($_POST["filter_criteria"]))
														{
															$all_demands = $new_demands;
														}
														
														foreach($all_demands as $dem)
														{	
															if ( in_array($dem->initialesPatient, $initialesPatients) )
															{
																continue;
															}
															$initialesPatients[] = $dem->initialesPatient;
														}
														
														sort($initialesPatients);
														
														foreach($initialesPatients as $key => $value)
														{
															?>
																<label>
																	<input type="checkbox" class="initialesPatient" name="initialesPatient[]" value="<?php echo $value; ?>" <?php if(in_array($value, $new_demands_array)){ echo "checked"; } ?> /> <?php echo $value; ?>
																</label>
																<br />
															<?php
														}
													?>
												</div>
												
												<div>
													<input type="hidden" name="filter_criteria" value="initialesPatient" />
													<input type="submit" value="Filtrer" />
													<input type="button" value="Effacer" onclick="javascript:reset_checkboxes('initialesPatient');" />
												</div>
											</form>
										</div>
									</div>
								-->
								</th>
								
								<th>
									<?php filter_like_excel("N° Patient", "noPatient", "noPatient", $new_demands, $all_demands); ?>
								</th>
								
								<th>
									<?php filter_like_excel("N° Centre", "noCentre", "noCentre", $new_demands, $all_demands); ?>
								</th>
								
								<th>
									<?php filter_like_excel("Patient", "nom", "nom", $new_demands, $all_demands); ?>
								</th>
								
								<th>
									<?php filter_like_excel("Date de la visite", "date", "date", $new_demands, $all_demands); ?>
								</th>
								
								<th>
									<?php filter_like_excel("Nature de la dépense", "nature", "nature", $new_demands, $all_demands); ?>
								</th>
								
								<th>
									<?php filter_like_excel("Montant", "cout", "cout", $new_demands, $all_demands); ?>
								</th>
								
								<th>
									Statut
								</th>
								
								<th>
									<?php filter_like_excel("Date de création", "dateTreatment", "dateTreatment", $new_demands, $all_demands); ?>
								</th>
								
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
							
                            <?php if(!empty($new_demands)) : foreach($new_demands as $dem): ?>

                            <?php
                                if(isset($_GET["query"]))
                                {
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

                            <tr>
                                <td>
                                    <input type="checkbox" />
                                </td>
                                <td>
                                    <?php echo $dem->codeEtude; ?>
                                </td>
                                <td>
                                    <?php echo $dem->initialesPatient; ?>
                                </td>
                                <td>
                                    <?php echo $dem->noPatient; ?>
                                </td>
                                <td>
                                    <?php echo $dem->noCentre; ?>
                                </td>
                                <td>
                                    <?php echo $dem->nom . ' ' . $dem->prenom; ?>
                                </td>
                                <td>
                                    <?php echo $dem->date; ?>
                                </td>
                                <td>
                                    <?php echo $dem->nature; ?>
                                </td>
                                <td>
                                    <?php echo $dem->cout; ?>
                                </td>
                                <td>
                                    <?php echo $this->demande_status[$dem->statut]; ?>
                                </td>
                                <td>
                                    <?php
										
										echo $dem->dateTreatment;
										 ?>
                                </td>
                                <td>
                                    <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/verifier/' . $dem->id); ?>">
                                        <i class="fa fa-edit"></i> Vérifier
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </table>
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