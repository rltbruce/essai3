<?php $this->load->view('header'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<?php    
    	if(!empty($status_msg))
    	{
    		?>
    			<div class="text-center" style="padding-top:20px;">
    				<?php echo $status_msg["msg"]; ?>
    			</div>
    			
    			<script>
    				setTimeout(function() {
    					location.reload();
					}, 3000);
    			</script>
    		<?php
    	}
    	else
    	{
    		?>
    			            <!-- Content Header (Page header) -->
                <section class="content-header">
                    <h1>
                        <?php echo trans('dashboard') ; ?>
                    </h1>
                </section>
                <!-- Main content -->
                <section class="content">
                    <!-- Custom Tabs -->
                    <div class="nav-tabs-custom">
                        <ul class="nav nav-tabs">
                            <!-- Affichage selon l'user role -->
                            <?php $user_role = $user["role"]; ?>
                            
                            <?php if(in_array($user_role, ["administrator", "checker"])): ?>
                                <li <?php if(in_array($user_role, ["administrator", "checker"])){ echo 'class="active"'; } ?>>
                                    <a href="#tab_1" id="tab_new" data-toggle="tab">
                                        <?php echo trans('new') ; ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php if(in_array($user_role, ["administrator", "checker", "validator"])): ?>
                                <li <?php if(in_array($user_role, ["validator"])){ echo 'class="active"'; } ?>>
                                    <a href="#tab_2" id="tab_checked" data-toggle="tab">
                                        <?php if($user_role == "checker"): ?>
                                            <?php echo trans('list_verified') ; ?>
                                        <?php elseif($user_role == "validator"): ?>
                                            <?php echo trans('tab_to_validate') ; ?>
                                        <?php else: ?>
                                            <?php echo trans('verified') ; ?>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php if(in_array($user_role, ["administrator", "validator"])): ?>
                                <li>
                                    <a href="#tab_3" id="tab_validated_ps" data-toggle="tab">
                                        A envoyer au Labo
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php if(in_array($user_role, ["administrator", "validator", "labo"])): ?>
                                <li <?php if(in_array($user_role, ["labo"])){ echo 'class="active"'; } ?>>
                                    <a href="#tab_4" id="tab_pending_labo" data-toggle="tab">
                                        <?php if(in_array($user_role, ["administrator"])): ?>
                                            En attente validation Labo
                                        <?php elseif($user_role == "validator"): ?>
                                            Envoyées au Labo
                                        <?php elseif($user_role == "labo"): ?>
                                            À valider
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php if(in_array($user_role, ["administrator", "labo", "validator"])): ?>
                                <li <?php if(in_array($user_role, ["payeur"])){ echo 'class="active"'; } ?>>
                                    <a href="#tab_5" id="tab_validated_labo" data-toggle="tab">
                                        <?php if(in_array($user_role, ["administrator", "validator"])): ?>
                                            À rembourser
                                        <?php elseif($user_role == "labo"): ?>
                                            Liste des validées
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php if(in_array($user_role, ["administrator", "validator"])): ?>
                                <li>
                                    <a href="#tab_6" id="tab_paid" data-toggle="tab">
                                        Remboursées
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php if(in_array($user_role, ["administrator", "checker", "validator", "labo", "payeur"])): ?>
                                <li>
                                    <a href="#tab_7" id="tab_rejected" data-toggle="tab">
                                        Refusées
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                        
                        
                        <div class="tab-content">
                            <div class="tab-pane <?php if(in_array($user_role, ["administrator", "checker"])){ echo "active"; } ?>" id="tab_1">
                                <!-- /.box-header -->
                                <div class="box-body no-padding">
                                    <div class="form-group result-control">
                                        <form id="query-new" method="get" action="">
                                            <input type="text" name="query_new" placeholder="Recherche" value="<?php if(isset($_GET["query_new"])){echo $_GET["query_new"];} ?>" required />
                                            <input id="hidden-submit" type="submit" class="hide" />
                                            <i class="fa fa-search" id="submit-query-new"></i>
                                        </form>
                                        
                                        <form id="sort_by" method="get" action="">
                                            <label>Trier par</label>
                                            
                                            <select name="sort_by">
                                                <option value="id">Veuillez choisir une option</option>
                                                <option value="code" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "code"){ echo "selected"; } ?>>Etude</option>
                                                <option value="initialesPatient" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "initialesPatient"){ echo "selected"; } ?>>Initiales</option>
                                                <option value="noPatient" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "noPatient"){ echo "selected"; } ?>>N° Patient</option>
                                                <option value="noCentre" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "noCentre"){ echo "selected"; } ?>>N° Centre</option>
                                                <option value="nom" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "nom"){ echo "selected"; } ?>>Nom</option>
                                                <option value="date" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "date"){ echo "selected"; } ?>>Date de la visite</option>
                                                <option value="nature" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "nature"){ echo "selected"; } ?>>Nature de la dépense</option>
                                                <option value="cout" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "cout"){ echo "selected"; } ?>>Montant</option>
                                            </select>
                                            
                                            <input id="hidden-submit" type="submit" value="GO" />
                                        </form>
                                        
                                        <a id="refresh-query-new"><?php echo trans('init') ; ?></a>
                                    </div>
                                    
                                    <div>
                                        Avec la sélection xxx:
                                    </div>
                                    
                                    <table class="table table-striped">
                                        <tr>
                                            <th><input type="checkbox"/></th>
                                            <th>Etude <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "code") { ?><i class="fa fa-sort"></i><?php } ?></th>
                                            <th>Initiales <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "initialesPatient") { ?><i class="fa fa-sort"></i><?php } ?></th>
                                            <th>N° Patient <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "noPatient") { ?><i class="fa fa-sort"></i><?php } ?></th>
                                            <th>N° Centre <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "noCentre") { ?><i class="fa fa-sort"></i><?php } ?></th>
                                            <th>Patient <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "nom") { ?><i class="fa fa-sort"></i><?php } ?></th>
                                            <th>Date de la visite <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "date") { ?><i class="fa fa-sort"></i><?php } ?></th>
                                            <th>Nature de la dépense <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "nature") { ?><i class="fa fa-sort"></i><?php } ?></th>
                                            <th>Montant <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "cout") { ?><i class="fa fa-sort"></i><?php } ?></th>
                                            <th>Statut</th>
                                            <th>Date de création</th>
                                            <th style="width: 40px">Action</th>
                                        </tr>
                                        <?php if(!empty($newdemandes)) : foreach($newdemandes as $dem): ?>
                                        
                                        <?php
                                            //Modify date format
                                            $date = date_format(date_create($dem->date), "d/m/Y");
                                        ?>
                                        
                                        <?php
                                            if(isset($_GET["query_new"]))
                                            {
                                                $dem->codeEtude = highlight($dem->codeEtude, $_GET["query_new"]);
                                                $dem->initialesPatient = highlight($dem->initialesPatient, $_GET["query_new"]);
                                                $dem->noPatient = highlight($dem->noPatient, $_GET["query_new"]);
                                                $dem->noCentre = highlight($dem->noCentre, $_GET["query_new"]);
                                                $dem->nom = highlight($dem->nom, $_GET["query_new"]);
                                                $dem->prenom = highlight($dem->prenom, $_GET["query_new"]);
                                                $date = highlight($date, $_GET["query_new"]);
                                                $dem->nature = highlight($dem->nature, $_GET["query_new"]);
                                                $dem->cout = highlight($dem->cout, $_GET["query_new"]);
                                            }
                                        ?>
                                        
                                        <tr>
                                            <!--
                                            <td>
                                                <input type="checkbox" />
                                            </td>
                                            -->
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
                                                <?php echo $date; ?>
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
                                                <?php echo date_format(date_create($dem->dateTreatment), "d/m/Y"); ?>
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
                            
                            <div class="tab-pane <?php if(in_array($user_role, ["validator"])){ echo "active"; } ?>" id="tab_2">
                                <!-- /.box-header -->
                                <div class="box-body no-padding">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Etude</th>
                                            <th>Initiales</th>
                                            <th>N° Patient</th>
                                            <th>N° Centre</th>
                                            <th>Patient</th>
                                            <th>Date de la visite</th>
                                            <th>Nature de la dépense</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                            <th>Date de vérification</th>
                                            <?php if(in_array($user_role, ["administrator", "checker", "validator"])): ?>
                                                <th style="width: 40px">Action</th>
                                            <?php endif; ?>
                                        </tr>
                                        <?php if(!empty($checkeddemandes)) : foreach($checkeddemandes as $dem):      ?>
                                        <tr>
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
                                                <?php echo date_format(date_create($dem->date), "d/m/Y"); ?>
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
                                                <?php echo date_format(date_create($dem->dateTreatment), "d/m/Y"); ?>
                                            </td>
                                            <?php if(in_array($user_role, ["administrator", "checker", "validator"])): ?>
                                                <td>
                                                    <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/valider/' . $dem->id); ?>">
                                                        <i class="fa fa-edit"></i>
                                                        <?php if(in_array($user_role, ["administrator", "validator"])): ?>
                                                            Valider
                                                        <?php elseif($user_role == "checker"): ?>
                                                            Voir
                                                        <?php endif; ?>
                                                    </a>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <?php endforeach; endif; ?>
                                    </table>
                                </div>
                                <!-- /.box-body -->
                            </div>
                            
                            <!-- /.tab-pane -->
                            
                            <div class="tab-pane" id="tab_3">
                                <!-- /.box-header -->
                                <div class="box-body no-padding">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Etude</th>
                                            <th>N° Patient</th>
                                            <th>N° Centre</th>
                                            <th>Patient</th>
                                            <th>Date de la visite</th>
                                            <th>Nature de la dépense</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                            <th>Date de validation</th>
                                            <th style="width: 40px" colspan="2">Action</th>
                                        </tr>
                                        <?php if(!empty($validated_psdemandes)) : foreach($validated_psdemandes as $dem):      ?>
                                        <tr>
                                            <td>
                                                <?php echo $dem->codeEtude; ?>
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
                                                <?php echo date_format(date_create($dem->date), "d/m/Y"); ?>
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
                                                <?php echo date_format(date_create($dem->dateTreatment), "d/m/Y"); ?>
                                            </td>
                                            <td>
                                                <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/envoyer/' . $dem->id); ?>">
                                                    <i class="fa fa-edit"></i> Envoyer
                                                </a>
                                            </td>
                                            <td>
                                                <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/refuser/' . $dem->id); ?>">
                                                    <i class="fa fa-edit"></i> Refuser
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; endif; ?>
                                    </table>
                                </div>
                                <!-- /.box-body -->
                            </div>
                            
                            <!-- /.tab-pane -->
                            
                            <div class="tab-pane <?php if(in_array($user_role, ["labo"])){ echo "active"; } ?>" id="tab_4">
                                <!-- /.box-header -->
                                <div class="box-body no-padding">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Etude</th>
                                            <th>Initiales</th>
                                            <th>N° Patient</th>
                                            <th>N° Centre</th>
                                            <th>Date de la visite</th>
                                            <th>Nature de la dépense</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                            <th>Date de soumission au client</th>
                                            <th style="width: 40px">Action</th>
                                        </tr>
                                        <?php if(!empty($pending_labodemandes)) : foreach($pending_labodemandes as $dem):      ?>
                                        <tr>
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
                                                <?php echo date_format(date_create($dem->date), "d/m/Y"); ?>
                                            </td>
                                            <td>
                                                <?php echo $dem->nature; ?>
                                            </td>
                                            <td>
                                                <?php echo $dem->cout; ?>
                                            </td>
                                            <td>
                                                <?php 
                                                    if($dem->laboStatus == "En attente")
                                                    {
                                                        echo $dem->laboStatus;
                                                    }
                                                    else
                                                    {
                                                        echo $this->demande_status[$dem->statut];
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <?php echo date_format(date_create($dem->dateTreatment), "d/m/Y"); ?>
                                            </td>
                                            <td>
                                                <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/validerlabo/' . $dem->id); ?>">
                                                    <i class="fa fa-edit"></i>
                                                    <?php if(in_array($user_role, ["administrator", "labo"])): ?>
                                                        Valider
                                                    <?php elseif(in_array($user_role, ["validator"])): ?>
                                                        Voir
                                                    <?php endif; ?>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; endif; ?>
                                    </table>
                                </div>
                                <!-- /.box-body -->
                            </div>
                            
                            <!-- /.tab-pane -->
                            
                            <div class="tab-pane" id="tab_5">
                                <!-- /.box-header -->
                                <div class="box-body no-padding">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Etude</th>
                                            <th>N° Patient</th>
                                            <th>N° Centre</th>
                                            <th>Patient</th>
                                            <th>Date de la visite</th>
                                            <th>Nature de la dépense</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                            <th>Date de validation labo</th>
                                            <th>Commentaire labo</th>
                                            <th style="width: 40px">Action</th>
                                        </tr>
                                        <?php if(!empty($validated_labodemandes)) : foreach($validated_labodemandes as $dem):      ?>
                                        <tr>
                                            <td>
                                                <?php echo $dem->codeEtude; ?>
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
                                                <?php echo date_format(date_create($dem->date), "d/m/Y"); ?>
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
                                                <?php echo date_format(date_create($dem->dateTreatment), "d/m/Y"); ?>
                                            </td>
                                            <td>
                                                <?php echo $dem->laboStatus; ?>
                                            </td>
                                            <td>
                                                <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/payer/' . $dem->id); ?>">
                                                    <i class="fa fa-edit"></i> Voir
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; endif; ?>
                                    </table>
                                </div>
                                <!-- /.box-body -->
                            </div>
                            
                            <!-- /.tab-pane -->
                            
                            <div class="tab-pane" id="tab_6">
                                <!-- /.box-header -->
                                <div class="box-body no-padding">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Etude</th>
                                            <th>N° Patient</th>
                                            <th>N° Centre</th>
                                            <th>Patient</th>
                                            <th>Date de la visite</th>
                                            <th>Nature de la dépense</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                            <th>Date de paiement</th>
                                            <th>Méthode de paiement</th>
                                            <th>N° Chèque</th>
                                            <!--<th style="width: 40px">Action</th>-->
                                        </tr>
                                        <?php if(!empty($paiddemandes)) : foreach($paiddemandes as $dem):      ?>
                                        <tr>
                                            <td>
                                                <?php echo $dem->codeEtude; ?>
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
                                                <?php echo date_format(date_create($dem->date), "d/m/Y"); ?>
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
                                                <?php echo date_format(date_create($dem->dateTreatment), "d/m/Y"); ?>
                                            </td>
                                            <td>
                                                Chèque
                                            </td>
                                            <td>
                                                123456789
                                            </td>
                                            <!--<td>
                                                <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/verifier/' . $dem->id); ?>">
                                                    <i class="fa fa-edit"></i> Vérifier
                                                </a>
                                            </td>-->
                                        </tr>
                                        <?php endforeach; endif; ?>
                                    </table>
                                </div>
                                <!-- /.box-body -->
                            </div>
                            
                            <!-- /.tab-pane -->
                            
                            <div class="tab-pane" id="tab_7">
                                <!-- /.box-header -->
                                <div class="box-body no-padding">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Etude</th>
                                            <th>N° Patient</th>
                                            <th>N° Centre</th>
                                            <th>Patient</th>
                                            <th>Date de la visite</th>
                                            <th>Nature de la dépense</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                            <th>Date de refus</th>
                                            <?php if(in_array($user_role, ["administrator", "checker", "validator"])): ?>
                                                <th style="width: 40px">Action</th>
                                            <?php endif; ?>
                                        </tr>
                                        <?php if(!empty($rejecteddemandes)) : foreach($rejecteddemandes as $dem):      ?>
                                        <tr>
                                            <td>
                                                <?php echo $dem->codeEtude; ?>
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
                                                <?php echo date_format(date_create($dem->date), "d/m/Y"); ?>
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
                                                <?php echo date_format(date_create($dem->dateTreatment), "d/m/Y"); ?>
                                            </td>
                                            <?php if(in_array($user_role, ["administrator", "checker", "validator"])): ?>
                                                <td>
                                                    <a class="btn btn-block btn-primary btn-sm" href="<?php echo site_url('demandes/voir/' . $dem->id); ?>">
                                                        <i class="fa fa-edit"></i> Voir
                                                    </a>
                                                </td>
                                            <?php endif; ?>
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
    		<?php
    	}
    ?>
</div>

<?php $this->load->view('footer'); ?>