<?php include_once "header.php"; ?>

<body class="hold-transition login-page" onload="myFunction();" onunload="myFunction();">
    <!-- Données nécessaires à la modification du budget -->
    <input id="<?= $type . "_id"?>" type="hidden" value="<?= $budget_id ?>">
    <?php if (isset($is_update)) : ?><input name="is_update" id="is_update" type="hidden" value="IS_UPDATE"><?php endif ?>
    <div id="upload-failed" hidden><?= trans('impossible_telecharger') ?></div>
    <!-- Fin - Données nécessaires à la modification du budget -->
    <header class="main-header" style="background-color:#6E0095!important;">
        <nav class="navbar navbar-static-top">
            <div class="container">
                <div class="navbar-header">
                    <a href="<?php echo site_url("/"); ?>" class="navbar-brand"><img alt="" src="<?php echo base_url('assets/images/PS_logo_4coul-WH.png');  ?>"></a>
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                        data-target="#navbar-collapse">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>
                <div class="collapse navbar-collapse pull-left" id="navbar-collapse"></div>
                <div class="navbar-custom-menu" style="margin-right: 10%!important;">
                    <ul class="nav navbar-nav">

                        <?php $langue = $this->session->userdata('site_lang'); ?>
                        <?php

                        switch ($langue) {
                            case 'french':
                                $langue = 'Français';
                                break;
                            case 'english':
                                $langue = 'English';
                                break;
                            case 'espagnol':
                                $langue = 'Espa&ntilde;ol';
                                break;
                            case 'neerlandais':
                                $langue = 'N&eacute;erlandais';
                                break;
                            default:
                                break;
                        }
                        ?>


                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><?php echo $langue; ?><span class="caret"></span></a>
                            <ul class="dropdown-menu" role="menu">
                                <li class="selected"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr'); ?>"><?php echo trans('french'); ?></a></li>
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=en'); ?>"><?php echo trans('anglais'); ?></a></li>
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp'); ?>"><?php echo trans('espagnol'); ?></a></li>
                                <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=nl'); ?>"><?php echo trans('neerlandais'); ?></a></li>

                            </ul>
                        </li>

                    </ul>
                </div>
                <!-- /.navbar-custom-menu -->
            </div>
            <!-- /.container-fluid -->
        </nav>
    </header>
    <div>
        <div class="container">
            <div class="patient-box">

                <div class="login-box-body" style="background:#FAFAFA; border:1px solid darkmagenta">
                    <section class="content-header">
                        <h3>
                            <?php echo trans('montant_reel_recu'); ?>
                        </h3>
                    </section>

                    <!-- Content Header (Page header) -->

                    <!-- Main content -->
                    <section class="content">
                        <!-- Custom Tabs -->
                        <div class="nav-tabs-custom" style="background:#FAFAFA">

                            <div class="tab-content">
                                <div class="tab-pane active" id="tab_1">

                                    <!-- /.box-header -->
                                    <div class="box-body no-padding">
                                        <div id="loader"></div>
                                        <div style="display:none;" id="myDiv" class="animate-bottom">
                                            <form onSubmit="" action="" method="post" enctype="multipart/form-data">
                                                <input type="hidden" id="groupe" name="groupe" value="">
                                                <fieldset>
                                                    <legend></legend>
                                                    <div class="form-group">

                                                        <div class="row flex-row align-items-end">
                                                            <div class="col-xs-5">
                                                                <div>
                                                                    <label for=""><?php echo trans('montant_reel_recu_ttc') ?><span style="color:red;">*</span></label> <br>
                                                                    <input type="number" class="form-control" id="montant" name="montant" value="<?= empty($real_amount) ? "" : $real_amount['montant'] ?>" required>
                                                                    <div id="amount-empty-error" style="display: none;"><span style="color:red;"><?php echo trans('error-champ-vide'); ?></span> </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-xs-7">
                                                                <div>
                                                                    <legend>
                                                                        <h4><a href="#" data-toggle="tab"><?php echo trans('justificatif'); ?></a></h4>
                                                                    </legend>

                                                                    <label for="" id="label-justificatif"><?php echo trans('upload_proof'); ?></label>
                                                                    <input class="justificatifChangeOrder_to_dropbox" id="justificatifChangeOrder_to_dropbox" type="file" name="justificatif_ChangeOrder" style="display:none" onchange="getFileInfo(0,'selectedfilesChangeOrder','justificatifChangeOrder_to_dropbox'); " />
                                                                    <input type="text" id="selectedfilesChangeOrder" onfocus="activationFile(true)" onblur="activationFile(false)" />
                                                                    <input type="button" value="<?php echo trans('select_file'); ?>" onclick="getfiles(0,'justificatifChangeOrder_to_dropbox');" />
                                                                    <div id="label-upload-justificatifChangeOrder"><span style="color:red;"></span> </div>
                                                                    <div id="attachment-empty-error" style="display: none;">
                                                                        <span style="color:red;"><?= trans('error-champ-vide') ?></span>
                                                                    </div>
                                                                    <div id="attachment-type-size-error" style="display: none;">
                                                                        <?php $fileSize = "2MB"; ?>
                                                                        <i class='fa fa-warning'></i><span style="color:red;"><?= trans('proofs_msg') . $fileSize ?></span>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row flex-row">
                                                            <div class="col-xs-6">
                                                                <div id="error-montant" class="montant-error" style="color:red;"></div>
                                                            </div>
                                                            <div class="col-xs-6">
                                                                <div id="error-justificatif" class="justificatif-error" style="color:red;"></div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                </fieldset>
                                                <div class="box-body no-padding">
                                                    </br>

                                                    <legend>
                                                        <h4><a href="#" data-toggle="tab"><?php echo trans('story_change'); ?></a></h4>
                                                    </legend>
                                                    <table class="table table-striped">
                                                        <tr>
                                                            <th>
                                                                <?php echo trans('action'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('detail_action'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('date_action'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('user'); ?>
                                                            </th>
                                                        </tr>
                                                        <?php foreach ($historical as $historical_item): ?>
                                                            <tr>
                                                                <td>
                                                                    <?= $historical_item["action"] === "inserting" ? trans("insertion") : trans("MODIFY_NEW_REQUEST") ?>
                                                                </td>
                                                                <td>
                                                                    <?= trans("mamount") ?>
                                                                    <?= count($historical_item["action_details"]['amounts']) === 1 ? $historical_item["action_details"]['amounts'][0]
                                                                        : ($historical_item["action_details"]['amounts'][0]. trans("changeto") . $historical_item["action_details"]['amounts'][1]);
                                                                    ?> .
                                                                    <?= trans("pj") . ":" ?>
                                                                    <?= $historical_item["action_details"]["attachment"] ?>
                                                                </td>
                                                                <td><?= $historical_item['action_date'] ?></td>
                                                                <td><?= $historical_item['user'] ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </table>

                                                </div>
                                                </br>

                                                <div class="form-group">
                                                    <a class="btn btn-primary" href="<?= $type === "avance" ? site_url('Budget/budgetAvance') : site_url('Budget/budget_facture') ?>/"><?php echo trans('back'); ?></a>
                                                    <div style="display:none">
                                                        <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('registration_btn_save'); ?>" />
                                                    </div>
                                                    <input type="button" id="formSubmits" name="formSubmits" class="btn btn-primary" value="<?php echo trans('registration_btn_save'); ?>" />
                                                </div>

                                            </form>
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
            </div>
        </div>
    </div>
</body>
<?php include_once "footer.php"; ?>