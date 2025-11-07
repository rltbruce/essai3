<?php $this->load->view('header'); ?>
<style>
.modal-typedevisite {
    display: none; /* Caché par défaut */
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.4); /* Fond transparent noir */
}

.modal-dialog {
    position: relative;
    margin: 10% auto;
    padding: 20px;
    width: 50%; /* Ajustez la largeur */
    background-color: #fff;
    border-radius: 8px;
}
</style>

<div class="hold-transition login-page home-body">
    <div class="container">
        <div class="patient-box">
            <div class="login-box-body" style="background:#FAFAFA">
                <div class="content-wrapper">
                    <section class="content-header">
                        <h1>
                        <?php echo trans('type_visite') . ' : ' . trans($nature->code); ?>
                        </h1>
                    </section>
                    <section class="content">
                        <div class="nav-tabs-custom">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab_1">
                                    <div class="box-body no-padding">
                                        <form id="type-visite-form" method="post" action="<?php echo site_url('dashboard/saveTypeVisite'); ?>" enctype="multipart/form-data">
                                            <div class="form-group">
                                                <table id="example" class="table table-striped">
                                                    <meta charset="UTF-8">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <?php echo trans('type_visite'); ?>
                                                            </th>
                                                                <th>
                                                                    <?php echo trans('cout'); ?>
                                                            </th>
                                                                <th>
                                                                    <?php echo trans('condition1'); ?>
                                                            </th>
                                                                <th>
                                                                    <?php echo trans('Action'); ?>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if (!empty($typesDeVisite)) : ?>
                                                            <?php foreach ($typesDeVisite as $type) : ?>
                                                            <tr>
                                                                <td>
                                                                    <input type="text" name="nomVisite_<?php echo $type->id; ?>" value="<?php echo $type->nomVisite; ?>" class="form-control" disabled>
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="cout_<?php echo $type->id; ?>" value="<?php echo $type->cout; ?>" class="form-control" disabled>
                                                                </td>
                                                                <td>
                                                                    <?php foreach ($conditions as $cond) : ?>
                                                                        <?php if ($cond->id == $type->idCondition) : ?>
                                                                            <span class="form-control" disabled>
                                                                                <?php echo ($cond->symbole === '?') ? '≠' : htmlspecialchars($cond->symbole, ENT_QUOTES, 'UTF-8'); ?>
                                                                            </span>
                                                                        <?php endif; ?>
                                                                    <?php endforeach; ?>
                                                                </td>



                                                                <td>
                                                                    <button type="button" class="btn btn-block btn-danger" onclick="deleteTypeVisite(<?php echo $type->id; ?>)">
                                                                        <?php echo trans('button_supprimer'); ?>
                                                                    </button>
                                                                    <button type="button" class="btn btn-block btn-primary" onclick="showUpdateVisitPopup(<?php echo $type->id; ?>, '<?php echo $type->nomVisite; ?>', <?php echo $type->cout; ?>, <?php echo $type->idCondition; ?>)">
                                                                        <?php echo trans('button_modifier'); ?>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            <?php endforeach; ?>
                                                        <?php else : ?>
                                                            <!-- <tr>
                                                                <td>
                                                                    <input type="text" name="nomVisite_default" value="" class="form-control">
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="cout_default" value="" class="form-control">
                                                                </td>
                                                                <td>
                                                                    <select name="condition_default" class="form-control">
                                                                        <option value="">< ?php echo trans('please_make_choice'); ?></option>
                                                                        < ?php foreach ($conditions as $cond) : ?>
                                                                        <option value="< ?php echo $cond->id; ?>">
                                                                            < ?php echo $cond->symbole; ?>
                                                                        </option>
                                                                        < ?php endforeach; ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-danger" disabled>
                                                                        < ?php echo trans('button_supprimer'); ?>
                                                                    </button>
                                                                </td>
                                                            </tr> -->
                                                        <?php endif; ?>
                                                    </tbody>


                                                </table>
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-primary" onclick="showAddVisitPopup()">
                                                        <?php echo trans('ajout_type_visite'); ?>
                                                    </button>
                                                    <a href="<?php echo site_url('dashboard/parametrageEtudes/'.$idEtudes); ?>" 
                                                        class="btn btn-primary"> <?php echo trans('back'); ?>
                                                    </a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="addVisitPopup" class="modal-typedevisite" style="display:none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title"><?php echo trans('create_type_visite'); ?></h2>
                <button type="button" class="close" onclick="closeAddVisitPopup()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="addVisitForm" method="post" action="<?php echo site_url('dashboard/saveTypeVisite'); ?>">
                    <!-- Champs nécessaires -->
                    <input type="hidden" name="idEtudes" value="<?php echo isset($idEtudes) ? $idEtudes : ''; ?>">
                    <input type="hidden" name="idNature" value="<?php echo isset($idNature) ? $idNature : ''; ?>">
                    <!-- Nom de la visite -->
                    <div class="form-group">
                        <label><?php echo trans('type_visite'); ?></label>
                        <input type="text" name="nomVisite" class="form-control" required>
                    </div>

                    <!-- Coût -->
                    <div class="form-group">
                        <label><?php echo trans('cout'); ?></label>
                        <input type="number" name="cout" class="form-control" required>
                    </div>

                    <!-- Condition -->
                    <div class="form-group">
                        <label><?php echo trans('condition'); ?></label>
                        <select name="idCondition" class="form-control">
                            <option value=""><?php echo trans('please_make_choice'); ?></option>
                            <?php foreach ($conditions as $cond) : ?>
                                <option value="<?php echo htmlspecialchars($cond->id, ENT_QUOTES, 'UTF-8'); ?>" 
                                    <?php echo (isset($type->idCondition) && $cond->id == $type->idCondition) ? 'selected' : ''; ?>>
                                    <?php 
                                    echo ($cond->symbole === '?') ? htmlspecialchars('≠', ENT_QUOTES, 'UTF-8') : 
                                        htmlspecialchars($cond->symbole, ENT_QUOTES, 'UTF-8'); 
                                    ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>


                    <!-- Boutons -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary"><?php echo trans('registration_btn_save'); ?></button>
                        <button type="button" class="btn btn-primary" onclick="closeAddVisitPopup()">
                            <?php echo trans('cancel'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="updateVisitPopup" class="modal-typedevisite" style="display:none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title"><?php echo trans('update_visit_type'); ?></h2>
                <button type="button" class="close" onclick="closeUpdateVisitPopup()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="updateVisitForm" method="post" action="<?php echo site_url('dashboard/updateTypeVisite'); ?>">
                    <!-- Champs nécessaires -->
                    <input type="hidden" name="id" id="updateVisitId">
                    <input type="hidden" name="idEtudes" value="<?php echo $idEtudes; ?>">
                    <input type="hidden" name="idNature" value="<?php echo $idNature; ?>">

                    <!-- Nom de la visite -->
                    <div class="form-group">
                        <label><?php echo trans('type_visite'); ?></label>
                        <input type="text" name="nomVisite" id="updateVisitName" class="form-control" required>
                    </div>

                    <!-- Coût -->
                    <div class="form-group">
                        <label><?php echo trans('cout'); ?></label>
                        <input type="number" name="cout" id="updateVisitCout" class="form-control" required>
                    </div>

                    <!-- Condition -->
                    <div class="form-group">
                        <label><?php echo trans('condition'); ?></label>
                        <select name="idCondition" id="updateVisitCondition" class="form-control" >
                            <option value="0"><?php echo trans('please_make_choice'); ?></option>
                            <?php foreach ($conditions as $cond) : ?>
                                <option value="<?php echo $cond->id; ?>" 
                                    <?php echo $cond->id == $type->idCondition ? 'selected' : ''; ?>>
                                    <?php echo ($cond->symbole === '?') ? '≠' : htmlspecialchars($cond->symbole, ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Boutons -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary"><?php echo trans('registration_btn_save'); ?></button>
                        <button type="button" class="btn btn-primary" onclick="closeUpdateVisitPopup()">
                            <?php echo trans('cancel'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>





<script>
    function deleteTypeVisite(id) {
        if (confirm("<?php echo trans('confirm_delete_type_visit'); ?>")) {
            window.location.href = "<?php echo site_url('dashboard/deleteTypeVisite/'); ?>" + id;
        }
    }


    function showAddVisitPopup() {
    document.getElementById('addVisitPopup').style.display = 'block';
    }

    function closeAddVisitPopup() {
        document.getElementById('addVisitPopup').style.display = 'none';
    }


    function showUpdateVisitPopup(id, name, cout, condition) {
    document.getElementById('updateVisitId').value = id;
    document.getElementById('updateVisitName').value = name;
    document.getElementById('updateVisitCout').value = cout;
    document.getElementById('updateVisitCondition').value = condition;

    document.getElementById('updateVisitPopup').style.display = 'block';
}

function closeUpdateVisitPopup() {
    document.getElementById('updateVisitPopup').style.display = 'none';
}




</script>
<?php $this->load->view('footer'); ?>
