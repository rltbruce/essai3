<ul class="nav nav-tabs">
    <!-- Affichage selon l'user role -->
    <?php $user_role = $user["role"];
    $user_type = $user["type_user"];
    ?>
    <!-- Traduction page labo -->
    <?php if ($user_role === "labo"): ?>

        <li class="<?php if ($active_page == "pending_labo") {
            echo "active";
        } ?>">
                <a href="<?php echo site_url("dashboard/pending_labo"); ?>" id="tab_pending_labo">
			
			<?php if ($user_role == "labo"): ?>
                        <?php echo trans('to_validate_by_labo'); ?>
			<?php elseif (in_array($user_role, ["administrator", "checker", "validator","administratorpseudo", "checkerpseudo", "validatorpseudo"]  && in_array($user_type, ["H"])) ): 
			echo trans('tab_to_validate'); ?>
                    <?php endif; ?></a>
                </li>
		<li class="<?php if ($active_page == "validated_labo") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("validated_labo/validated_labo"); ?>" id="tab_validated_labo">
                    <?php if (in_array($user_role, ["administrator", "checker", "validator","administratorpseudo", "checkerpseudo", "validatorpseudo"])  && in_array($user_type, ["H"])): ?>
                        <?php echo trans('tab_to_refund'); ?>
                    <?php elseif ($user_role == "labo"): ?>
                        <?php echo trans('list_validated'); ?>
                    <?php endif; ?>
                </a>
            </li>
        <li class="<?php if ($active_page == "paid") {
            echo "active";
        } ?>">
            <a href="<?php echo site_url("dashboard/paid"); ?>" id="tab_paid"><?php echo trans('tab_refund'); ?></a>
        </li>

        <li class="<?php if ($active_page == "rejected") {
            echo "active";
        } ?>">
            <a href="<?php echo site_url("dashboard/rejected"); ?>" id="tab_rejected"><?php echo trans('tab_declined'); ?></a>
        </li>
		 <li class="<?php if ($active_page == "demands") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("toutes/demands"); ?>" id="tab_list_demands">
                    <strong>
                        <?php
                      
                             echo trans('all'); 
                        
                        ?>
                    </strong>
                </a>
            </li>
    <?php else: ?>
        <?php if (in_array($user_role, ["administrator", "checker", "validator","administratorpseudo", "checkerpseudo", "validatorpseudo"])  && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "new") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("dashboard"); ?>" id="tab_new">
                    <?php echo trans('new'); ?>
                </a>
            </li>
        <?php endif; ?>
        <?php if (in_array($user_role, ["administrator", "checker", "validator", "administratorpseudo", "checkerpseudo", "validatorpseudo"])  && in_array($user_type, ["H"])): ?>
                <li class="<?php if ($active_page == "checked") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("dashboard/checked"); ?>" id="tab_checked">
                    <?php if (in_array($user_role, ["administrator", "checker", "administratorpseudo", "checkerpseudo"])): ?>
                        <?php echo trans('list_verified'); ?>
                    <?php elseif (in_array($user_role, ["validator", "validatorpseudo"])): ?>
                        <?php echo trans('tab_to_validate'); ?>
                    <?php else: ?>
                        <?php echo trans('verified'); ?>
                    <?php endif; ?>
                </a>
            </li>
        <?php endif; ?>
        <?php if (
            in_array($user_role, ["administrator", "validator", "administratorpseudo", "validatorpseudo"])  
            && in_array($user_type, ["H"])
        ): ?>
            <li class="<?= $active_page == "validated-without-labo" ? "active" : "" ?>">
            <a href="<?php echo site_url("dashboard/validated-without-labo"); ?>" id="tab_validated_without_labo">
                <?= trans('validated_without_labo'); ?>
            </a>
            </li>
        <?php endif; ?>
        <?php if (in_array($user_role, ["administrator", "validator","administratorpseudo", "validatorpseudo"])  && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "validated_ps") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("dashboard/validated_ps"); ?>" id="tab_validated_ps">
                    <?php echo trans('tab_tosend_labo'); ?>
                </a>
            </li>

        <?php endif; ?>


        <?php if (in_array($user_role, ["administrator", "checker", "validator", "labo" ,"administratorpseudo", "checkerpseudo", "validatorpseudo"])  && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "pending_labo") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("dashboard/pending_labo"); ?>" id="tab_pending_labo">
                    <?php if (in_array($user_role, ["administrator", "checker","administratorpseudo", "checkerpseudo"])): ?>
                        <?php echo trans('tab_pend_valid_labo'); ?>
                    <?php elseif (in_array($user_role, ["validator", "validatorpseudo"])): ?>
                        <?php echo trans('tab_pend_valid_labo'); ?>
                    <?php elseif ($user_role == "labo"): ?>
                        <?php echo trans('tab_to_validate'); ?>
                    <?php endif; ?>
                </a>
            </li>
        <?php endif; ?>


        <?php //if(in_array($user_role, ["administrator", "labo", "validator"])): ?>
        <?php if (in_array($user_role, ["administrator", "checker", "validator"])  && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "validated_labo") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("validated_labo/validated_labo"); ?>" id="tab_validated_labo">
                    <?php if (in_array($user_role, ["administrator", "checker", "validator"])  && in_array($user_type, ["H"])): ?>
                        <?php echo trans('tab_to_refund'); ?>
                    <?php elseif ($user_role == "labo"): ?>
                        <?php echo trans('list_validated'); ?>
                    <?php endif; ?>
                </a>
            </li>
        <?php endif; ?>
        <?php if (in_array($user_role, ["administratorpseudo", "checkerpseudo", "validatorpseudo"])  && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "validated_labo") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("Validated_labo/validated_labo"); ?>" id="tab_validated_labo">
                    <?php echo trans('tab_to_refund'); ?>                   
                </a>
            </li>
        <?php endif; ?>


        <?php if (in_array($user_role, ["administrator", "validator", "labo", "checker","administratorpseudo", "checkerpseudo", "validatorpseudo"])  && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "paid") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("dashboard/paid"); ?>" id="tab_paid">
                    <?php echo trans('tab_refund'); ?>
                </a>
            </li>
        <?php endif; ?>


        <?php if (in_array($user_role, ["administrator", "checker", "validator", "labo", "payeur" ,"administratorpseudo", "checkerpseudo", "validatorpseudo"])  && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "rejected") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("dashboard/rejected"); ?>" id="tab_rejected">
                    <?php echo trans('tab_declined'); ?>
                </a>
            </li>
        <?php endif; ?>


        <?php if (in_array($user_role, ["administrator", "checker", "validator"])  && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "demands") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("toutes/demands"); ?>" id="tab_list_demands">
                    <strong>
                        <?php
                        if (in_array($user_role, ["administrator", "checker", "validator"])  && in_array($user_type, ["H"])) {
                             echo trans('all'); 
                        } else {
                            echo trans('list_all_demand');
                        }
                        ?>
                    </strong>
                </a>
            </li>
        <?php endif; ?>
        <?php if (in_array($user_role, ["administratorpseudo", "checkerpseudo", "validatorpseudo"])  && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "demands") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("toutes/demands"); ?>" id="tab_list_demands">
                    <strong>
                        <?php echo trans('all'); ?>
                    </strong>
                </a>
            </li>
        <?php endif; ?>
        <?php if (in_array($user_role, ["administrator", "checker", "validator"])  && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "acollade") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("accolades/accolade"); ?>" id="tab_list_acollade">
                    <strong>
                        <?php
                        if (in_array($user_role, ["administrator", "checker", "validator"])  && in_array($user_type, ["H"])) {
                             echo trans('Acollade'); 
                        }
                        ?>
                    </strong>
                </a>
            </li>
        <?php endif; ?>
        <?php if (in_array($user_role, ["administratorpseudo", "checkerpseudo", "validatorpseudo"])  && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "acollade") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("accolades/accolade"); ?>" id="tab_list_acollade">
                    <strong>
                        <?php echo trans('Acollade');?>
                    </strong>
                </a>
            </li>
        <?php endif; ?>

        <?php if (in_array($user_role, ["administrator" ,"administratorpseudo"]) && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "clients") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("GroupeEtude/groupe_etude"); ?>" id="tab_list_clients">
                    <strong><?php echo trans('list_study'); ?></strong>
                </a>
            </li>
        <?php endif; ?>
		<?php if (in_array($user_role, ["administrator" ,"administratorpseudo"]) && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "numcentre") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("dashboard/numcentre"); ?>" id="tab_list_users">
                    <strong><?php echo trans('num_center'); ?></strong>
                </a>
            </li>
			
        <?php endif; ?>
		<?php if (in_array($user_role, ["administrator","checker","validator" ,"administratorpseudo", "checkerpseudo", "validatorpseudo"]) && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "user_account") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("dashboard/user_account"); ?>" id="tab_list_users">
                    <strong><?php echo trans('manage_user_account'); ?></strong>
                </a>
            </li>
			
        <?php endif; ?>

        <?php if (in_array($user_role, ["administrator","administratorpseudo"]) && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "audit") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("dashboard/audit"); ?>" id="tab_audit">
                    <strong><?php echo trans('audit_trail'); ?></strong>
                </a>
            </li>
        <?php endif; ?>
		<?php if (in_array($user_role, ["administrator","administratorpseudo"]) && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "verification-100-pourcent") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("statistiques/verification/100-pourcent"); ?>" id="tab_stat">
                    <strong><?php echo trans('statistic'); ?></strong>
                </a>
            </li>
        <?php endif; ?>
        <!-- ajout onglet bilan pour admin by Lalaina 02082021-->
        <?php if (in_array($user_role, ["administrator","administratorpseudo"]) && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "bilan_etude") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("dashboard/bilan_etude"); ?>" id="tab_bilan">
                    <strong><?php echo trans('bilan_etude'); ?></strong>
                </a>
            </li>
        <?php endif; ?>
        <?php 
       
        if (in_array($user_role, ["administrator","administratorpseudo"]) && in_array($user_type, ["A"]) ): ?>
            <li class="<?php if ($active_page == "init_base") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("users/init_bdd"); ?>" id="tab_bdd">
                    <strong><?php echo trans('init_base'); ?></strong>
                </a>
            </li>
           
           <li class="<?php if ($active_page == "import_base") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("users/import_bdd"); ?>" id="tab_bdd">
                    <strong><?php echo trans('import_base'); ?></strong>
                </a>
            </li>
            
            <li class="<?php if ($active_page == "export_base") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("users/export_bdd"); ?>" id="tab_bdd">
                    <strong><?php echo trans('export_base'); ?></strong>
                </a>
            </li>
        <?php endif; ?>
        <!-- ajout onglet budget by Bruce 12012022-->
        <?php if (in_array($user_role, ["administrator","checker","validator","administratorpseudo", "checkerpseudo", "validatorpseudo"]) && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "budget") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("budget/budgetAvance"); ?>" id="tab_budget">
                    <strong><?php echo trans('budget'); ?></strong>
                </a>
            </li>
            <li class="<?php if ($active_page == "budget_surveillance") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("budget/budget_surveillance"); ?>" id="tab_budget_surveillance">
                    <strong><?php echo trans('budget_surveillance'); ?></strong>
                </a>
            </li>
        <?php endif; ?>

        <?php if (in_array($user_role, ["administrator"]) && in_array($user_type, ["H"])): ?>
            <li class="<?php if ($active_page == "baremekm") {
                echo "active";
            } ?>">
                <a href="<?php echo site_url("baremekm/baremekmcoefficient"); ?>" id="tab_baremekm">
                    <strong><?php echo trans('baremekm'); ?></strong>
                </a>
            </li>
        <?php endif; ?>
		<?php if (in_array($user_role, ["administrator", "administratorpseudo", "validator", "validatorpseudo"])): ?>
            <?php $this->load->view("components/dashboard/navigation-tab", [
                "active_page" => $active_page,
                "tab" => "bridge_payment",
                "url" => "payments",
                "active" => $active_page === "payments" ? "active" : ""
            ]); ?>
            <?php $this->load->view("components/dashboard/navigation-tab", [
                "active_page" => $active_page,
                "tab" => "reviews",
                "url" => "reviews",
                "active" => $active_page === "reviews" ? "active" : ""
            ]); ?>
        <?php endif; ?>
    <?php endif; ?>
    
</ul>

    