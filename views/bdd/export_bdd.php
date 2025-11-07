<?php $this->load->view('header'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?php echo "Gestion d'exportation des demandes de remboursement"; ?><?php echo "<span style='color:green;'>"; if ($this->session->flashdata("status_msg") != null){echo  $this->session->flashdata("status_msg")["msg"];} echo "</span>"; ?>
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
										 <th><?php echo utf8_encode("Exportation des données");?></th>
									
											
                                           </tr>
                                        </thead>
										<tbody>
                                      
											
                                             <tr>
												<td>
													<div class="row">
													   <div class="col-xs-3" >
                                                			<label style="width: 80%;text-align: left;" for="importCSV" id="label-importCSV"><?php echo utf8_encode("Veuillez choisir l'étude des demandes à exporter");?><span style="color:red;">*</span></label>
                                                     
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
											
                                         
											  
											
											<tr>
												<td><input type="submit" name="loginSubmit" class="btn btn-primary" value="<?php echo utf8_encode("Exporter les demandes PRS  de l'etude séléctionnée ") ?>" onclick="javascript:document.getElementById('import').value = '4';" /></td>
												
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


<!-- End Datatable by Frederic smartelia -->
<?php $this->load->view('footer'); ?>