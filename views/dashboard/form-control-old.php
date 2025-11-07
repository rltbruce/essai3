<div class="form-group result-control">
    <div>
    
        <?php $user_role = $this->session->userdata('userRole'); ?>
        <?php $search = isset($user_role) && in_array($user_role, array('patients', 'labo')) ? trans('search') : 'Recherche'; ?>
        <!--form id="query" method="get" action="">
            <input type="text" name="query" placeholder="<!?php echo $search; ?>" value="<?php if(isset($_GET["query"])){echo $_GET["query"];} ?>" required />
            <input id="hidden-submit" type="submit" class="hide" />
            <i class="fa fa-search" id="submit-query"></i>
        </form-->
        
        <?php if (isset($user_role) && in_array($user_role, array('patients', 'labo'))) : ?>
            <?php if(!in_array($active_page,["clients","ajoutclient"])) :  ?>
                <form id="sort_by" method="get" action="" style="display: none !important;">
                    <label><?php echo trans('title_filter_by'); ?> </label>
                    <select name="sort_by">
                        <option value="id"><?php echo trans('please_choose_an_option'); ?></option>
                        <option value="code" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "code"){ echo "selected"; } ?>><?php echo trans('study'); ?></option>
                        <option value="initialesPatient" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "initialesPatient"){ echo "selected"; } ?>><?php echo trans('initials'); ?></option>
                        <option value="noPatient" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "noPatient"){ echo "selected"; } ?>><?php echo trans('num_patient'); ?></option>
                        <option value="noCentre" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "noCentre"){ echo "selected"; } ?>><?php echo trans('num_center'); ?></option>
                        <option value="nom" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "nom"){ echo "selected"; } ?>><?php echo trans('name'); ?></option>
                        <option value="date" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "date"){ echo "selected"; } ?>><?php echo trans('date_visit'); ?></option>
                        <option value="nature" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "nature"){ echo "selected"; } ?>><?php echo trans('nature_of_expense'); ?></option>
                        <option value="cout" <?php if(isset($_GET["sort_by"]) && $_GET["sort_by"] == "cout"){ echo "selected"; } ?>><?php echo trans('amount'); ?></option>
                    </select>
                    <input id="hidden-submit" type="submit" value="GO" />
                </form>
            <?php endif; ?>
            
            <?php
            if (isset($user_role) && $user_role == 'patients'){
                ?>
                <div style="float:right;">
                <a class="btn btn-primary" href="<?php echo site_url('home/index2'); ?>" style="float:right;">
                    <i class="fa fa-plus"></i>&nbsp;&nbsp; <?php echo trans('new_request'); ?>
                </a>&nbsp;&nbsp;
				</div>
				<div style="float:left;">
				<a class="btn btn-primary" href="mailto:admin@pharmaspecific.fr" style="float:left;">
                    <i class="fa fa-envelope"></i>&nbsp;&nbsp; <?php echo trans('contact_us'); ?>
                </a> &nbsp;&nbsp;
                </div>
				<div style="float:left;">
                <a class="btn btn-primary" href="<?php echo site_url('users/passwordReseted?langue='.$this->session->userdata('site_lang')); ?>" style="float:left;">
                    <i class="fa fa-edit"></i>&nbsp;&nbsp; <?php echo trans('button_password'); ?>
                </a>
                
                </div>
				
            <?php } ?>
			<a id="refresh-query" class="btn btn-primary"><?php echo trans('init'); ?></a>
        <?php else: ?>
            <?php if(!in_array($active_page,["clients","ajoutclient"])) :  ?>
                <form id="sort_by" method="get" action="" style="display: none !important;">
                    <label>Trier par </label>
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
                
            <?php endif; ?>
           <a id="refresh-query" class="btn btn-primary"><?php echo trans('init'); ?></a>
            <?php
            if (isset($user_role) && $user_role == 'patients'){
                ?>
                <a class="btn btn-primary" href="<?php echo site_url('home/index2'); ?>" style="float:right;">
                    <i class="fa fa-plus"></i>&nbsp;&nbsp; <?php echo trans('new_request'); ?>
                </a>
            <?php } ?>
        <?php endif; ?>
	
    </div>
</div>
