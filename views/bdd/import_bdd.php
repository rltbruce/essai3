<?php $this->load->view('header'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?php echo "Gestion d'importation des demandes de remboursement"; ?><?php echo "<span style='color:green;'>"; if ($this->session->flashdata("status_msg") != null){echo  $this->session->flashdata("status_msg")["msg"];} echo "</span>"; ?>
        </h1>
    </section>
    <section class="content">
        <div class="nav-tabs-custom">
            <?php $user_role = $user["role"]; ?>
            <?php $this->load->view("dashboard/navigation"); ?>
           
			<div class="tab-content">
                <div class="tab-pane <?php if(in_array($user_role, ["administrator"])){ echo "active"; } ?>" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width: auto;">
                        <form action="" method="post"  enctype="multipart/form-data">
                        <input type="hidden" id="import" name="import" value="1" >
							<div class="form-group">
                                
							
							<table id="example" class="table table-striped">
                                        <thead>
                                        <tr>
										 <th><?php echo utf8_encode("Importation des données");?></th>
									
											
                                           </tr>
                                        </thead>
										<tbody>
                                         <tr>
											<td>
												<div class="row">
                               
                                                <div class="col-xs-8" >
                                                     <label style="width: 80%;text-align: left;" for="importCSV" id="label-importCSV"><?php echo utf8_encode('Télécharger le fichier CSV contenant les demandes ou les Etudes à importer dans la base ');?><span style="color:red;">*</span></label>
                                                     <input  id="importCSV" type="file" name="importCSV" required>
                                                      <i style="text-align: left;"  class="fa fa-window-close text-danger cursor-pointer" onclick="javascript:reinitialise_file()" aria-hidden="true" style="float: right;margin-top: -18px;"></i>
                                                 </div>
                                			</div>
                            
											</td>
											</tr>
											<tr>
												<td>
													<div class="row">
                               						</div>
												</td>
											</tr>
                                             <tr>
												<td>
													<div class="row">
													   <div class="col-xs-3" >
                                                			<label style="width: 80%;text-align: left;" for="importCSV" id="label-importCSV"><?php echo utf8_encode("Veuillez choisir l'étude des demandes à importer");?><span style="color:red;">*</span></label>
                                                     
                        									<select class="form-control" name="codeEtude" required>
                        									<option disabled selected><?php echo trans('registration_study_code'); ?></option>
                        									<?php
                        							
                        								        foreach($etudes as $key => $value)
                        								        {
                        									?>
                        										<option value="<?php echo $value["id"]; ?>"><?php echo $value["code"].'  -  '.$value["nomEtude"].'  -  '.$value["labo"]; ?></option>
                        									<?php
                        								        }
                        							         ?>
                        								</select>
                        							</div>
                                				</div>
												</td>
											</tr>
											<tr>
												<td>
													<div class="row">
                               						</div>
												</td>
											</tr>
											<tr><td>
											<div class="row">
													   <div class="col-xs-3" >
                                                			
                            <label><b><?php echo utf8_encode("Veuillez choisir le statut des demandes à importer");?></b></label>
                            <select class="form-control" name="statut" required >
                            <option value=""><?php  echo trans('please_make_choice');?></option>
								<?php foreach($this->demande_status as $key => $value) : ?>
								<option value="<?php echo $key; ?>">
								<?php if ($key=='NEW') echo trans('NEW');  
									elseif ($key=='CHECKED') echo trans('CHECKED');
									elseif ($key=='VALIDATED_PS') echo trans('VALIDATED_PS');
									elseif ($key=='PENDING_LABO') echo trans('PENDING_LABO');
									elseif ($key=='VALIDATED_LABO') echo trans('VALIDATED_LABO');
									elseif ($key=='PAID') echo trans('PAID');
									elseif ($key=='REJECTED') echo trans('REJECTED');
									elseif ($key=='CORRECTED') echo trans('CORRECTED');
								?>
								</option>
								<?php endforeach; ?>
							</select>
                        </div>
                                				</div>
											</td></tr>
                                         <tr>
												<td>
													<div class="row">
                               						</div>
												</td>
											</tr>
											<tr><td>
											<div class="row">
													   <div class="col-xs-3" >
                                                			
                            <label><b><?php echo "Veuillez choisir un Centre d'investigateur interne Pharma comme demandeur des remboursement"; ?></b></label>
                            <select class="form-control" name="centreInvest"  >
                           <option value=""><?php  echo trans('please_make_choice');?></option>
                                                                <?php foreach($centreInvest  as $key => $value) : ?>
                                                                <option value="<?php echo $value["id"]; ?>"><?php echo trans($value["name"]); ?></option>
                                                                <?php endforeach; ?>
							</select>
                        </div>
                                				</div>
											</td></tr>   
											
											<tr>
												<td><input type="submit" name="loginSubmit" class="btn btn-primary" value="<?php echo utf8_encode("Importer les demandes dans la base de donnéee") ?>" onclick="javascript:document.getElementById('import').value = '1';" />
												<input type="submit" name="loginSubmit" class="btn btn-primary" value="<?php echo utf8_encode("Importer les Etudes dans la base de donnéee") ?>" onclick="javascript:document.getElementById('import').value = '2';" />
												<input type="submit" name="loginSubmit" class="btn btn-primary" value="<?php echo utf8_encode("Mise à jour dans la base de donnée selon GESRP") ?>" onclick="javascript:document.getElementById('import').value = '3';" />
												<input type="submit" name="loginSubmit" class="btn btn-primary" value="<?php echo utf8_encode("Mise à jour statut payé") ?>" onclick="javascript:document.getElementById('import').value = '5';" />
												<input type="submit" name="loginSubmit" class="btn btn-primary" value="<?php echo utf8_encode("Exporter les demandes PRS  de l'etude séléctionnée ") ?>" onclick="javascript:document.getElementById('import').value = '4';" /></td>
												
												</tr>
										 </tbody>
                                
							</table>
                           <?php if ($this->session->flashdata("status_msg") != null){
                               echo "<span style='color:green;'>" . utf8_encode($this->session->flashdata("status_msg")["msg"]) . "</span>"; 
                           }?>
                        </form>       
						
                    </div>
                </div>
        </div>
		</div>
            </div>
        </div>
    </section>
</div>
<script> 
function reinitialise_file(){
    $("#importCSV").val('');
    $( "#importCSV").removeAttr('disabled');
    $( "#importCSV").attr('required','required');
}</script>


<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>