<?php
use SebastianBergmann\CodeCoverage\Report\PHP;
?>
<div class="form-group result-control">
    <div>
    
        <?php $user_role = html_escape($this->session->userdata('userRole')); 
              $nbMsgNonLu = html_escape($this->session->userdata('nbMsgNonLu'));
              
              
        ?>
        <?php $search = isset($user_role) && in_array($user_role, array('patients', 'labo')) ? trans('search') : 'Recherche'; ?>
        
        
        <?php
        //calcul date expiration et afficher l' alerte
        $dateModifPwd = $this->session->userdata('dateModifPwd');
				
       
        $sDateModifPwd = substr($dateModifPwd,0,10);
        $dDateModifPwd =date('Y-m-d',strtotime('+3 month',strtotime($sDateModifPwd)));
        $dDateExp =date('Y-m-d',strtotime('-10 day',strtotime($dDateModifPwd)));
        $dDateNow = date('Y-m-d');
        
        //echo 'date modif pwd '.$dDateModifPwd.' => '.strtotime($dDateModifPwd).' <br> ';
        //echo 'date now '.$dDateNow.' => '.strtotime($dDateNow).' <br> ';
       
        date_default_timezone_set('Europe/Paris');
        $tabloTest = explode('-', $dDateExp);
        $datePwd = mktime(0, 0, 0, $tabloTest[1], $tabloTest[2], $tabloTest[0]);
        
        $tabloTest0 = explode('-', $dDateNow);
        $dateNows = mktime(0, 0, 0, $tabloTest0[1], $tabloTest0[2], $tabloTest0[0]);
        //echo 'date now '.$dDateNow .'<br>';
        //echo 'date PWD '.$dDateExp;
        $texte_mdp_expire ="";
        $diff=-1;
        if ($dateNows > $datePwd){// on calcule nobre de jour restant
            
           // $dateDiff = $dDateNow->diff(new DateTime($dDateExp));
            $date_debut = $dDateModifPwd;
            $date_fin =  $dDateNow ;
            $date1 = new DateTime($date_debut);
            $date2 = $date1->diff(new DateTime($date_fin));
            $diff = intval($date2->days);
            
        }
       
				
				?>
        
        <?php if (isset($user_role) && in_array($user_role, array('patients', 'labo','administrator','administratorpseudo'))) : ?>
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
				<a  class="btn btn-primary" href="<?php echo site_url('users/messages'); ?>"  style="float:left; position:relative">
                    <i class="fa fa-envelope"></i>&nbsp;&nbsp; <?php echo trans('contact_us'); ?>
                </a> &nbsp;&nbsp;
                </div>
				<div style="float:left;">
                <a class="btn btn-primary" href="<?php echo site_url('users/passwordReseted?langue='.$this->session->userdata('site_lang')); ?>" style="float:left;">
                    <i class="fa fa-edit"></i>&nbsp;&nbsp; <?php echo trans('button_password'); ?>
                </a>
                
                </div>
                <a id="refresh-query" class="btn btn-primary" ><?php echo trans('init'); ?></a>
                <!--  <div class="marquee-rtl" style="float:center;">
					<div>
						<span style="color:red; "><b><i><?php echo utf8_encode(trans('infos_flash'));?>  <a href="<?php echo site_url('users/messages'); ?>"><?php echo utf8_encode(trans('ici'));?></a></i></b></span>
					
					</div>
				</div>-->	
				<!--Ajout alerte si mot de passe expiré pour le patient-->
                <?php
				$dateModifPwd = $user["dateModifPwd"];
				//echo $dateModifPwd;
				$sDateModifPwd = substr($dateModifPwd,0,10);
                
                $dDateModifPwd =date('Y-m-d',strtotime('+3 month',strtotime($sDateModifPwd)));
                //echo $dDateModifPwd;
                $dateExp =date('Y-m-d',strtotime('-10 day',strtotime($dDateModifPwd)));
                //echo $dateExp;
				$dates = new DateTime('now');
				$dateNow  = $dates->format('Y-m-d');
				//$dateNow = strtotime($dateNow);
				//echo $dateNow;
            $dDateNow = date('Y-m-d');
            //echo $dDateNow;
            $date_debut = $dDateModifPwd;
            $date_fin =  $dateNow ;
            $date1 = new DateTime($date_debut);
            //echo $date1;
            $date2 = $date1->diff(new DateTime($date_fin));
            //echo $date2;
            $diff = intval($date2->days);
            if ($diff == 0){ ?> 
                <!--span style="color:red; "><?php echo trans('mdp_expire_now')['title'];?> 
                <a href="<?php echo site_url('users/mdpReseted?langue='.$this->session->userdata('site_lang')); ?>"><?php echo trans('ici')['title'];?></a>
            </span-->
                <?php } 
            elseif ($dDateNow < $dateExp) { ?> 
                <!--span style="color:red; "><?php echo "";?></span-->
                <?php } 
            elseif ($dateNow > $dateExp) { ?> 
                <!--span style="color:red; "><?php echo trans('mdp_expire')['title'];?><?php echo $diff;?><?php echo trans('mdp_expire1')['title'];?> 
                <a href="<?php echo site_url('users/mdpReseted?langue='.$this->session->userdata('site_lang')); ?>"><?php echo trans('ici')['title'];?></a>
            </span-->
                <?php } ?>
               
			<?php } ?>
             <?php if (isset($user_role) && ($user_role == 'administrator' || $user_role == 'administratorpseudo')){?>
                <?php if (isset($user_role) && ($user_role == 'administrator')){?>
             <div style="float:left;" class="posIcon">
				<a  class="btn btn-primary"  href="<?php echo site_url('users/messagesAdmin'); ?>"   style="float:left; position:relative">
                    <i class="fa fa-envelope"></i>&nbsp;&nbsp; 
                    <?php echo "Messages"; ?><span><?php echo $nbMsgNonLu?></span><i class="fa fa-comment fa-lg" style="color:white"></i>
                </a> &nbsp;&nbsp;
                </div>
                <?php }?>
				<div style="float:left;">
                <a class="btn btn-primary" href="<?php echo site_url('users/passwordReseted?langue='.$this->session->userdata('site_lang')); ?>" style="float:left;">
                    <i class="fa fa-edit"></i>&nbsp;&nbsp; <?php echo trans('button_password'); ?>
                </a>
                
                </div>
                <a id="refresh-query" class="btn btn-primary" ><?php echo trans('init'); ?></a>
                <!--Ajout alerte si mot de passe expiré pour admin-->
			 <?php
				$dateModifPwd = $user["dateModifPwd"];
				//echo $dateModifPwd;
				$sDateModifPwd = substr($dateModifPwd,0,10);
                
                $dDateModifPwd =date('Y-m-d',strtotime('+3 month',strtotime($sDateModifPwd)));
                //echo $dDateModifPwd;
                $dateExp =date('Y-m-d',strtotime('-10 day',strtotime($dDateModifPwd)));
                //echo $dateExp;
				$dates = new DateTime('now');
				$dateNow  = $dates->format('Y-m-d');
				//$dateNow = strtotime($dateNow);
				//echo $dateNow;
            $dDateNow = date('Y-m-d');
            //echo $dDateNow;
            $date_debut = $dDateModifPwd;
            $date_fin =  $dateNow ;
            $date1 = new DateTime($date_debut);
            //echo $date1;
            $date2 = $date1->diff(new DateTime($date_fin));
            //echo $date2;
            $diff = intval($date2->days);
            if ($diff == 0){ ?> 
                <!--span style="color:red; "><?php echo trans('mdp_expire_now');?> 
                <a href="<?php echo site_url('users/mdpReseted?langue='.$this->session->userdata('site_lang')); ?>"><?php echo trans('ici');?></a>
            </span-->
                <?php } 
            elseif ($dDateNow < $dateExp) { ?> 
                <!--span style="color:red; "><?php echo "";?></span-->
                <?php } 
            elseif ($dateNow > $dateExp) { ?> 
                <!--span style="color:red; "><?php echo trans('mdp_expire');?><?php echo $diff;?><?php echo trans('mdp_expire1');?> 
                <a href="<?php echo site_url('users/mdpReseted?langue='.$this->session->userdata('site_lang')); ?>"><?php echo trans('ici');?></a>
            </span-->
                <?php } } ?>
           			
			<?php if (isset($user_role) && $user_role == 'labo'):?>
				<div style="float:left;">
				<a class="btn btn-primary" href="<?php echo site_url('users/passwordReseted?langue='.$this->session->userdata('site_lang')); ?>" style="float:left;">
				<i class="fa fa-edit"></i>&nbsp;&nbsp; <?php echo trans('button_password'); ?>
				</a>
				 </div>
				<a id="refresh-query" class="btn btn-primary" ><?php echo trans('init'); ?></a>
				
				
				<!--Ajout alerte si mot de passe expiré pour le labo-->
                <?php
				$dateModifPwd = $user["dateModifPwd"];
				//echo $dateModifPwd;
				$sDateModifPwd = substr($dateModifPwd,0,10);
                
                $dDateModifPwd =date('Y-m-d',strtotime('+3 month',strtotime($sDateModifPwd)));
                //echo $dDateModifPwd;
                $dateExp =date('Y-m-d',strtotime('-10 day',strtotime($dDateModifPwd)));
                //echo $dateExp;
				$dates = new DateTime('now');
				$dateNow  = $dates->format('Y-m-d');
				//$dateNow = strtotime($dateNow);
				//echo $dateNow;
            $dDateNow = date('Y-m-d');
            //echo $dDateNow;
            $date_debut = $dDateModifPwd;
            $date_fin =  $dateNow ;
            $date1 = new DateTime($date_debut);
            //echo $date1;
            $date2 = $date1->diff(new DateTime($date_fin));
            //echo $date2;
            $diff = intval($date2->days);
                if ($diff == 0){ ?> 
					<!--span style="color:red; "><?php echo trans('mdp_expire_now');?> 
					<a href="<?php echo site_url('users/mdpReseted?langue='.$this->session->userdata('site_lang')); ?>"><?php echo trans('ici');?></a>
                </span-->
                    <?php } 
                elseif ($dDateNow < $dateExp) { ?> 
					<!--span style="color:red; "><?php echo "";?></span-->
					<?php } 
                elseif ($dateNow > $dateExp) { ?> 
					<!--span style="color:red; "><?php echo trans('mdp_expire');?><?php echo $diff;?><?php echo trans('mdp_expire1');?> 
					<a href="<?php echo site_url('users/mdpReseted?langue='.$this->session->userdata('site_lang')); ?>"><?php echo trans('ici');?></a>
                </span-->
					<?php } ?>
            	<?php endif; ?> 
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
		   <?php if (isset($user_role) && in_array($user_role, array('validator', 'checker','validatorpseudo', 'checkerpseudo'))) : ?>
            <?php if (isset($user_role) && in_array($user_role, array('validator', 'checker'))){?>
		   <div style="float:left" class="posIcon">
				<a  class="btn btn-primary"  href="<?php echo site_url('users/messagesAdmin'); ?>"   style="float:left; position:relative">
                    <i class="fa fa-envelope"></i>&nbsp;&nbsp; <?php echo "Messages"; ?><span><?php echo $nbMsgNonLu;?></span><i class="fa fa-comment fa-lg" style="color:white"></i>
                </a> &nbsp;&nbsp;
                </div>
                <?php } ?>
				<div style="float:left;">
				<a class="btn btn-primary" href="<?php echo site_url('users/passwordReseted?langue='.$this->session->userdata('site_lang')); ?>" style="float:left;">
				<i class="fa fa-edit"></i>&nbsp;&nbsp; <?php echo trans('button_password'); ?>
				</a>
				
				</div>
				<!--Ajout alerte si mot de passe expiré pour le validateur et verificateur by Lalaina 30072021-->
			<?php
				$dateModifPwd = $user["dateModifPwd"];
				//echo $dateModifPwd;
				$sDateModifPwd = substr($dateModifPwd,0,10);
                
                $dDateModifPwd =date('Y-m-d',strtotime('+3 month',strtotime($sDateModifPwd)));
                //echo $dDateModifPwd;
                $dateExp =date('Y-m-d',strtotime('-10 day',strtotime($dDateModifPwd)));
                //echo $dateExp;
				$dates = new DateTime('now');
				$dateNow  = $dates->format('Y-m-d');
				//$dateNow = strtotime($dateNow);
				//echo $dateNow;
            $dDateNow = date('Y-m-d');
            //echo $dDateNow;
            $date_debut = $dDateModifPwd;
            $date_fin =  $dateNow ;
            $date1 = new DateTime($date_debut);
            //echo $date1;
            $date2 = $date1->diff(new DateTime($date_fin));
            //echo $date2;
            $diff = intval($date2->days);
                if ($diff == 0){ ?> 
					<!--span style="color:red; "><?php echo trans('mdp_expire_now');?> 
					<a href="<?php echo site_url('users/mdpReseted?langue='.$this->session->userdata('site_lang')); ?>"><?php echo trans('ici');?></a>
                </span-->
                    <?php } 
                elseif ($dDateNow < $dateExp) { ?> 
					<!--span style="color:red; "><?php echo "";?></span-->
					<?php } 
                elseif ($dateNow > $dateExp) { ?> 
					<!--span style="color:red; "><?php echo trans('mdp_expire');?><?php echo $diff;?><?php echo trans('mdp_expire1');?> 
					<a href="<?php echo site_url('users/mdpReseted?langue='.$this->session->userdata('site_lang')); ?>"><?php echo trans('ici');?></a>
                </span-->
					<?php } ?>
               
			<?php endif; ?>
			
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
