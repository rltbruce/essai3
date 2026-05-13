<?php $this->load->view('header'); ?>

<?php $user_role = $user["role"]; ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Validation Labos
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tab_1" data-toggle="tab">Demande N°<?php echo $demande->id; ?></a></li>
                <!--<li><a href="#tab_2" data-toggle="tab">A envoyer aux Labos</a></li>
                <li><a href="#tab_3" data-toggle="tab">En attente validation Labos</a></li>
                <li><a href="#tab_4" data-toggle="tab">A payer</a></li>
                <li><a href="#tab_5" data-toggle="tab">Traités</a></li>
                <li><a href="#tab_6" data-toggle="tab">Refusé</a></li>-->
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                    <form action="" method="post" id="frmDemande" enctype="multipart/form-data">
                        <div class="form-group">
                            <label><b>Nom : </b><?php echo $demande->nom; ?></label>
                        </div>
                        <div class="form-group">
                            <label><b>Prénom : </b><?php echo $demande->prenom; ?></label>
                        </div> 
                        <!--
                        <div class="form-group">
                            <label><b>Visite : </b><?php echo $demande->visite; ?></label>
                        </div>
						-->
                        <fieldset>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-xs-6">
                                        <legend>Données saisies</legend>
                                        <label>Nature des dépenses</label>
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <i class="fa fa-edit"></i>
                                            </div>
                                            <input type="text" disabled value="<?php echo trans($demande->nature); ?>" class="form-control">
                                        </div>
                                        <label>Date de la visite</label>
                                        <div class="input-group date">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input type="text" value="<?php echo $demande->date; ?>" disabled class="form-control pull-right datepicker">
                                        </div>
                                        <label>Coût total TTC</label>
                                        <div class="input-group">
                                            <span class="input-group-addon">€</span>
                                            <input type="text" value="<?php echo $demande->cout; ?>" disabled class="form-control demande-cout">
                                        </div>
                                    </div>
                                    <!--
                                    <div class="col-xs-3">
                                        <legend>Données corrigées</legend>
                                       <label>Nature des dépenses</label>
                                        <select class="form-control" name="depenses[][nature]">
                                            <option value="">Veuillez faire un choix</option>
                                            <?php foreach($nature_deplacement as $nd) : ?>
                                            <option <?php if($nd == $demande->nature) : ?>selected="selected"<?php endif; ?> value="<?php echo $nd; ?>"><?php echo $nd; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <label>Date de la visite</label>
                                        <div class="input-group date">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input type="text" class="form-control pull-right datepicker" value="<?php echo $demande->date; ?>" id="" name="depenses[][date]" required />
                                        </div>
                                        <label>Coût total TTC</label>
                                        <div class="input-group">
                                            <span class="input-group-addon">€</span>
                                            <input type="text" value="<?php echo $demande->cout; ?>" class="form-control demande-cout" name="depenses[][cout]" required />
                                        </div>
                                    </div>
                                    -->
                                </div>
                            </div>
                            
                             <div class="form-group">
                            	<legend>Commentaire vérificateur PHARMASPECIFIC</legend>
                            	
                            	<p>
                            		<?php
                            			if(!empty($demande->verificatorComment)) {
                            				echo $demande->verificatorComment;
                            			}
                            			else {
                            				echo "N/A";
                            			}
                            		?>
                            	</p>
                        	</div>
                        	
                    
                      		<div class="form-group">
                            	<legend>Commentaire validateur PHARMASPECIFIC</legend>
                            	
                            	<p>
                            		<?php
                            			if(!empty($demande->validatorComment)) {
                            				echo $demande->validatorComment;
                            			}
                            			else {
                            				echo "N/A";
                            			}
                            		?>
                            	</p>
                        	</div>
                            
                            <?php if(!in_array($user_role, ["validator"])): ?>
                                <div class="form-group">
                                    <legend>Validation Labo</legend>

                                    <div class="input-group">
                                        <input type="radio" name="validation_labo_status" class="validation-labo-status" id="validated-labo" value="validated" required /><label class="radio-label">Validé</label>
                                        <input type="radio" name="validation_labo_status" class="validation-labo-status" id="refused-labo" value="refused" required /><label class="radio-label">Refusé</label>
                                        <input type="radio" name="validation_labo_status" class="validation-labo-status" id="en-attente-labo" value="en_attente" required <?php if($demande->laboStatus == "En attente"){ echo "checked"; } ?> /><label class="radio-label">En attente</label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="input-group">
                                        <label>Commentaire <span id="comment-labo-requirement"></span></label>
                                    </div>

                                    <div class="input-group">
                                        <textarea name="validatorLaboComment" id="validatorLaboComment"><?php echo $demande->validatorLaboComment; ?></textarea>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </fieldset>
                        
                        <?php if(!in_array($user_role, ["validator"])): ?>
                            <div class="form-group">
                                <a href="<?php echo site_url('dashboard/pending_labo') ?>" class="btn btn-primary">Annuler</a>
                                <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="Envoyer" />
                            </div>
                        <?php endif; ?>
                    </form>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.tab-pane
                <div class="tab-pane" id="tab_2">
                    The European languages are members of the same family. Their separate existence is a myth. For science, music, sport, etc, Europe uses the same vocabulary. The languages only differ in their grammar, their pronunciation and their most common words. Everyone realizes why a new common language would be desirable: one could refuse to pay expensive translators. To achieve this, it would be necessary to have uniform grammar, pronunciation and more common words. If several languages coalesce, the grammar of the resulting language is more simple and regular than that of the individual languages.
                </div>
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab_3">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                </div>
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab_4">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                </div>
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab_5">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                </div>
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab_6">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                </div>
                <!- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
        </div>
        <!-- nav-tabs-custom -->
    </section>
</div>

<?php $this->load->view('footer'); ?>