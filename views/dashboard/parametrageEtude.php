<?php $this->load->view('header'); ?>
<div class="hold-transition login-page home-body">
    <div class="container">
        <div class="patient-box">

            <div class="login-box-body" style="background:#FAFAFA">
                <div class="content-wrapper">
                    <section class="content-header">
                        <h1>
                            <?php echo trans('Parametre_etude1'); ?>

                        </h1>
                    </section>
                    <section class="content">
                        <div class="nav-tabs-custom">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab_1">
                                    <div class="box-body no-padding">

                                        <form id="global-checkboxes-forms" method="post" action=""
                                            enctype="multipart/form-data">
                                            <div class="form-group">
                                                <table id="example" class="table table-striped">
                                                    <meta charset="UTF-8">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <?php echo trans(''); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('nature_of_expense'); ?>
                                                            </th>
                                                            <!-- fiche 104 -->
                                                            <th>
                                                                <?php echo trans('type_visite'); ?>
                                                            </th>
                                                            <!-- fiche 104 -->
                                                            <th>
                                                                <?php echo trans('cout'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('condition_PE'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('RIB_obligatoire'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('Action'); ?>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach($parametreetude  as $key => $value) : ?>
                                                        <tr>

                                                            <td>
                                                                <?php if (isset($value->id_param)!=null) { ?>
                                                                <input type="checkbox" class="col-xs-8 checkbox"
                                                                    style="color:red;"
                                                                    value="<?php echo $value->description; ?>"
                                                                    id="idcheckbox-<?php echo $value->idNature; ?>"
                                                                    name="sample[]" checked /><br><br>
                                                                <?php }else { ?>
                                                                <input type="checkbox" class="col-xs-8 checkbox"
                                                                    style="color:red;"
                                                                    value="<?php echo $value->description; ?>"
                                                                    id="idcheckbox-<?php echo $value->idNature; ?>"
                                                                    name="sample[]" /><br><br>
                                                                <?php } ?>
                                                            </td>

                                                            <td>
                                                                <input type="text" name="descri"
                                                                    value="<?php echo trans($value->code) ?>"
                                                                    class="form-control" disabled><br>
                                                                <input type="hidden" name="natureid"
                                                                    value="<?php echo trans($value->idNature) ?>"
                                                                    class="form-control">
                                                            </td>


                                                            <!-- fiche 104 --> 
                                                            <td>
                                                            <!-- Case à cocher pour typevisite -->
                                                            <input type="checkbox" 
                                                                id="typevisite_<?php echo $value->idNature; ?>" 
                                                                name="typevisite_<?php echo $value->idNature; ?>"
                                                                data-initial="<?php echo (isset($value->useTypeVisite) && $value->useTypeVisite) ? 1 : 0; ?>"
                                                                onchange="onchangeForm(<?php echo $value->idNature; ?>)"
                                                                <?php echo isset($value->useTypeVisite) && $value->useTypeVisite ? 'checked' : ''; ?>>
                                                            </td>

                                                            <!-- fiche 104 -->


                                                            <td>
                                                                <input type="number"
                                                                    id="cout_<?php echo $value->idNature; ?>"
                                                                    name="cout_<?php echo $value->idNature; ?>"
                                                                    value="<?php echo $value->cout; ?>"
                                                                    class="form-control"
                                                                    onBlur="onchangeForm(<?php echo $value->idNature; ?>)"
                                                                    onkeyup="onchangeForm(<?php echo $value->idNature; ?>)" /><br>
                                                            </td>
                                                            <td>
                                                                <select class="form-control"
                                                                    id="condition_<?php echo $value->idNature; ?>"
                                                                    name="condition_<?php echo $value->idNature; ?>"
                                                                    onChange="onchangeForm(<?php echo $value->idNature; ?>)">
                                                                    <option value="0">
                                                                        <?php echo trans('please_make_choice'); ?>
                                                                    </option>
                                                                    <?php
                                                                        foreach ($condition as $conditionId => $conditionSymbol)
                                                                        { ?>
                                                                        <option value="<?php echo $conditionSymbol->id ?>" 
                                                                                    <?php if ($conditionSymbol->id == $value->idCondition) {
                                                                                        echo "selected";
                                                                                        }
                                                                                    ?>>
                                                                            <?php echo $conditionSymbol->symbole === '?' ? '≠' : $conditionSymbol->symbole; ?>
                                                                        </option>
                                                                    <?php
                                                                        } ?>
                                                                </select>
                                                            </td>

                                                            <!-- fiche 170 --> 
                                                            <td>
                                                                <input type="checkbox"
                                                                    id="ribobligatoire_<?php echo $value->idNature; ?>"
                                                                    name="ribobligatoire_<?php echo $value->idNature; ?>"
                                                                    data-initial="<?php echo (isset($value->ribObligatoire) && (int)$value->ribObligatoire === 1) ? 1 : 0; ?>"
                                                                    onchange="onchangeForm(<?php echo $value->idNature; ?>)"
                                                                    <?php echo (isset($value->ribObligatoire) && (int)$value->ribObligatoire === 1) ? 'checked' : ''; ?>>
                                                            </td>

                                                            <td id="btn-td-<?php echo $value->idNature; ?>">
                                                                <input id="btn-annuler-<?php echo $value->idNature; ?>"
                                                                    type="button"
                                                                    class="btn btn-block btn-primary btn-annuler"
                                                                    value="<?php echo trans('cancel'); ?>"
                                                                    onclick="annulerParam(
                                                                        <?php if($value->cout){echo $value->cout;}else{echo 0;} ?>,
                                                                        <?php if($value->idCondition){echo $value->idCondition;}else{echo 0;} ?>,
                                                                        <?php echo $value->idNature; ?>,
                                                                        <?php if($value->id_param){ echo $value->id_param;}else{ echo 0;}  ?>,
                                                                        <?php echo (isset($value->useTypeVisite) && $value->useTypeVisite) ? 1 : 0; ?>,
                                                                        <?php echo (isset($value->ribObligatoire) && $value->ribObligatoire) ? 1 : 0; ?>
                                                                    );" />
                                                                <input id="btn-save-<?php echo $value->idNature; ?>"
                                                                    type="button" class="btn btn-block btn-primary"
                                                                    value="<?php echo trans('registration_btn_save'); ?>"
                                                                    onclick="sendParam(<?php echo $value->idNature; ?>,<?php if($value->id_param){ echo $value->id_param;}else{ echo 0;}  ?>,<?php echo $idEtude; ?>);"
                                                                    disabled />
                                                                <?php if($value->id_param){ ?>
                                                                <input type="button"
                                                                    id="btn-suppr-<?php echo $value->idNature; ?>"
                                                                    class="btn btn-block btn-danger"
                                                                    value="<?php echo trans('button_supprimer'); ?>"
                                                                    onclick="deleteParame(<?php echo $value->id_param; ?>,<?php echo $value->idNature; ?>,<?php echo $idEtude; ?>);" />
                                                                <?php }  ?>
                                                                <!-- fiche 104 -->
                                                                <?php if ($value->id_param) { ?>
                                                                    <a class="btn btn-block btn-primary" 
                                                                        href="<?php echo site_url('dashboard/typedevisite/'.$value->idNature.'/'.$idEtude); ?>">
                                                                            <?php echo trans('type_visite'); ?>
                                                                    </a>
                                                                <?php } ?>
                                                                <!-- fiche 104 -->
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                                <div class="form-group">
                                                    <a href="<?php echo site_url('dashboard/clients') ?>"
                                                        class="btn btn-primary"><?php  echo trans('back');?></a>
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
<script>
const checkboxesToDisable = document.querySelectorAll('.checkbox');
checkboxesToDisable.forEach(function(checkbox) {
    checkbox.addEventListener('click', function(event) {
        event.preventDefault();
    });
});
$(".btn-annuler").hide();
/* fiche 170 */ 
function onchangeForm(ligne) {
    var cout = $("#cout_" + ligne).val();
    var condition = $("#condition_" + ligne).val();

    var typeVisiteChecked = $("#typevisite_" + ligne).is(":checked") ? 1 : 0;
    var ribObligatoireChecked = $("#ribobligatoire_" + ligne).is(":checked") ? 1 : 0;

    var typeVisiteInitial = parseInt($("#typevisite_" + ligne).attr("data-initial")) || 0;
    var ribObligatoireInitial = parseInt($("#ribobligatoire_" + ligne).attr("data-initial")) || 0;

    var typeVisiteChanged = (typeVisiteChecked !== typeVisiteInitial);
    var ribObligatoireChanged = (ribObligatoireChecked !== ribObligatoireInitial);

    var conditionValide = (condition !== undefined && condition !== null && condition !== "" && condition != 0);

    var hasSomethingToSave = (
        (cout !== undefined && cout !== null && cout !== "") ||
        typeVisiteChecked === 1 ||
        typeVisiteChanged ||
        ribObligatoireChanged ||
        conditionValide
    );

    if (hasSomethingToSave && conditionValide) {
        $("#btn-save-" + ligne).attr('disabled', false);
    } else {
        $("#btn-save-" + ligne).attr('disabled', true);
    }

    $("#btn-annuler-" + ligne).show();
}
/* fiche 170 */ 
function annulerParam(cout, condition, idNature, idParam, useTypeVisiteInitial, ribObligatoireInitial) { 
    if (cout !== null && cout !== undefined && cout !== "" && !isNaN(cout)) {
        $("#cout_" + idNature).val(parseFloat(cout).toFixed(4));
    } else {
        $("#cout_" + idNature).val("");
    }

    if (condition == 0 || condition == null) {
        $("#condition_" + idNature).val("0");
    } else {
        $("#condition_" + idNature).val(condition);
    }

    var checkboxTypeVisite = $("#typevisite_" + idNature);
    if (checkboxTypeVisite.length) {
        checkboxTypeVisite.prop('checked', parseInt(useTypeVisiteInitial) === 1);
    }

    var checkboxRib = $("#ribobligatoire_" + idNature);
    if (checkboxRib.length) {
        checkboxRib.prop('checked', parseInt(ribObligatoireInitial) === 1);
    }

    $("#btn-annuler-" + idNature).hide();
    $("#btn-save-" + idNature).attr('disabled', true);
}
/* fiche 170 */ 
function sendParam(idNature, idParam, idEtudes) {
    var cout = $("#cout_" + idNature).val();
    var condition = $("#condition_" + idNature + " option:selected").val();
    var idparametre = 0;

    var useTypeVisite = $("#typevisite_" + idNature).is(":checked") ? 1 : 0;
    var ribObligatoire = $("#ribobligatoire_" + idNature).is(":checked") ? 1 : 0;

    if (!condition || condition == 0) {
        alert("Veuillez sélectionner une condition avant d'enregistrer.");
        return;
    }

    if (idParam) {
        idparametre = idParam;
    }

    let data_param = {
        "idNature": idNature,
        "cout": cout,
        "condition": condition,
        "id_param": idparametre,
        "useTypeVisite": useTypeVisite,
        "ribObligatoire": ribObligatoire,
        "idEtudes": idEtudes
    };

    if (confirm("Êtes-vous sûr de vouloir modifier le cout et la condition de cette Nature des dépenses ?")) {
        $.ajax({
            type: 'POST',
            url: "<?php echo site_url('dashboard/sendParam');?>",
            data: {
                'data': JSON.stringify(data_param)
            },
            success: function(datas) {
                if (idparametre == 0) {
                    var button = document.createElement('input');
                    button.setAttribute('type', 'button');
                    button.setAttribute('id', 'btn-suppr-' + idNature);
                    button.setAttribute('class', 'btn btn-danger btn-block');
                    button.setAttribute('value', '<?php echo trans('Supprimer'); ?>');
                    button.setAttribute("onclick", "deleteParame(" + datas + "," + idNature + "," + idEtudes + ")");
                    var td = document.getElementById('btn-td-' + idNature);
                    td.appendChild(button);                    
                }

                var checkbox = document.getElementById("idcheckbox-" + idNature);
                checkbox.checked = true;

                $("#typevisite_" + idNature).attr("data-initial", useTypeVisite);
                $("#ribobligatoire_" + idNature).attr("data-initial", ribObligatoire);

                var btn_save = document.getElementById("btn-save-" + idNature);
                btn_save.setAttribute("onclick", "sendParam(" + idNature + "," + datas + "," + idEtudes + ")");
                btn_save.setAttribute('disabled', true);
                $("#btn-annuler-" + idNature).hide();
            }
        });
    }
}

function deleteParame(id_Param, idNature,idEtudes) {
    if (confirm("Êtes-vous sûr de vouloir supprimer le cout de cette Nature des dépenses ?")) {
        $.ajax({
            type: 'delete',
            url: "<?php echo site_url('dashboard/deleteParam');?>/" + id_Param,

            success: function(response) {
                console.log(response);
                $("#cout_" + idNature).val("");
                $("#condition_" + idNature).val("");
                /* fiche 170 */ 
                $("#typevisite_" + idNature).prop("checked", false).attr("data-initial", 0);
                $("#ribobligatoire_" + idNature).prop("checked", false).attr("data-initial", 0);

                var checkbox = document.getElementById("idcheckbox-" + idNature);
                checkbox.checked = false;

                $("#btn-suppr-" + idNature).remove();
                
                var btn_save = document.getElementById("btn-save-" + idNature);
                btn_save.setAttribute("onclick", "sendParam(" + idNature + ",0," + idEtudes + ")");
                btn_save.setAttribute('disabled', true);
                
                $("#btn-annuler-" + idNature).hide();
            }
        });
    }
}
</script>
<?php $this->load->view('footer'); ?>