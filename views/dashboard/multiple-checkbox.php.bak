<div style="margin-top:-10px; margin-bottom:10px; opacity: 0;">
    <?php $user_role = $this->session->userData('userRole'); ?>

    <!-- TODO : à supprimer la condition if lorsqu'on veut traduire les pages des autres utilisateurs -->
    <?php if ("labo" === $user_role): ?>

        <?php echo trans('with_selection'); ?>
        <button class="btn btn-primary btn-sm" id="btn-1">
            <?php
            switch($active_page)
            {
                case "new":
                    echo trans('with_check');
                    break;
                case "checked":
                    echo trans('with_valid');
                    break;
                case "validated_ps":
                    echo trans('with_send');
                    break;
                case "pending_labo":
                    echo trans('with_valid');
                    break;
                case "validated_labo":
                    echo "Marquer comme remboursée";
                    break;
            }
            ?>
        </button>

        <button class="btn btn-primary btn-sm" id="btn-2"><?php echo trans('with_refund'); ?></button>
        <?php if(in_array($active_page, ["pending_labo"])): ?>

            <button class="btn btn-primary btn-sm" id="btn-3"><?php echo trans('with_waiting'); ?></button>

        <?php endif; ?>
        <button type="submit" class="btn btn-primary btn-sm" id="btn-4-exportxls"  ><i class="fa fa-file-excel-o"></i> <?php echo trans('with_export'); ?></button>
        <button type="submit" class="btn btn-primary btn-sm" id="btn-4-exportpdf"><i class="fa fa-file-pdf-o"></i> <?php echo trans('with_export_pdf'); ?></button>
    <?php else: ?>
		
        <!-- Caher les autres boutons autre que l'export si l'user n'est pas un patient -  By Frederic Smartelia -->
        <?php if ("patients" != $user_role): ?>
        <!-- End cacher les ... -->
        Avec la sélection:
       
        <button class="btn btn-primary btn-sm" id="btn-1">
            <?php
            switch($active_page)
            {
                case "new":
                    echo "Vérifier";
                    break;
                case "checked":
                    echo "Valider";
                    break;
                case "validated_ps":
                    echo "Envoyer";
                    break;
                case "pending_labo":
                    echo "Valider";
                    break;
                case "validated_labo":
                    echo "Marquer comme remboursée";
                    break;
            }
            ?>
        </button>
            <?php if (in_array($user_role, ["labo","administrator"] )): ?>
                <button class="btn btn-primary btn-sm" id="btn-2">Refuser</button>
            <?php endif ; ?>
        <!-- Closing condition - By Frederic Smartelia -->
        <?php endif; ?>
        <!-- End closing Condition - By Frederic Smartelia -->

        <?php if(in_array($active_page, ["pending_labo"])): ?>

            <button class="btn btn-primary btn-sm" id="btn-3">En attente</button>

        <?php endif; ?>
        <!--
        <button type="submit" class="btn btn-primary btn-sm" id="btn-4-exportxls" ><i class="fa fa-file-excel-o"></i> Exporter</button>
        <button type="submit" class="btn btn-primary btn-sm" id="btn-4-exportpdf"><i class="fa fa-file-pdf-o"></i> Exporter pdf</button>
        -->
    <?php endif; ?>
</div>