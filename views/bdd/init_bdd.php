<?php $this->load->view('header'); ?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?php echo utf8_encode("Gestion d'initialisation des données de la base"); ?>
        </h1>
    </section>1
    <section class="content">
        <div class="nav-tabs-custom">
            <?php $user_role = $user["role"]; ?>
            <?php $this->load->view("dashboard/navigation"); ?>
           
			<div class="tab-content">
                <div class="tab-pane <?php if(in_array($user_role, ["administrator"])){ echo "active"; } ?>" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:750px; width:50%;">
                        <form action="" method="post">
                        <input type="hidden" name="initialise" value="1" >
							<div class="form-group">
                            <table id="example" class="table table-striped">
                                        <thead>
                                        <tr>
										 <th><?php echo utf8_encode('Ce traitement initialise toutes les tables de la base de donnée , ensuite insère les données de bases suivantes  pour une démarrage du PRS:');?><br>
										 <?php echo utf8_encode('

	    *********  Compte Administrateur et Administrateur de la base de données<br>
	    *********  Les natures de la dépense<br>
	    *********  Les ipnature<br>
	    *********  Les barèmes de kilomètrage par année (2020 année en cours)<br>
	  
'); 
										 ?></th>
										
											
                                           </tr>
                                        </thead>
										<tbody>
                                         <tr>
												<td><?php echo utf8_encode("Cet initialisaion va prendre quelques minutes , merci de patienter et de ne pas quitter la page jusqu'à la fin du traitement ");?><br> Si vous souhaitez lancer le traitement , veuillez cliquer sur ce bouton.<br><input type="submit" name="loginSubmit" class="btn btn-primary" value="<?php echo utf8_encode("Initialiser la base de donnéee") ?>" /></td>
												</tr>
                                           
										 </tbody>
                                
							</table>
							<?php echo "<span style='color:green;'>" . utf8_encode($this->session->flashdata("status_msg")["msg"]) . "</span>"; ?>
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