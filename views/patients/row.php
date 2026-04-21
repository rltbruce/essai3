<div class="row rowDep" id="row-<?php echo $cnt; ?>">
    <i class="fa fa-window-close text-danger cursor-pointer close-line-expense" onclick="javascript:change_price('<?php echo $cnt; ?>');" aria-hidden="true"></i>
    <HR align=center size=8 width="100%">
    <div class="col-xs-3">
        <label><?php echo trans('nature_of_expense') ;?> <span style="color:red;">*</span></label>
        <!-- Faniry param --><!-- <select class="form-control" id="nature-< ?//php echo $cnt; ?>" name="depenses[< ?//php echo $cnt; ?>][nature]" onchange="javascript:showVehicleDistance('< ?//php echo $cnt; ?>');" required>
                <option value="">< ?//php  echo trans('please_make_choice');?></option>
                < ?//php foreach($nature  as $key => $value) : ?>
                <option value="< ?//php echo $value["id"]; ?>">< ?//php echo trans($value["code"]); ?></option>
                < ?//php endforeach; ?>
        </select> -->
        <!-- Faniry param -->
        <!-- Faniry param -->
        <select class="form-control nature-depense" counter="<?php echo $cnt; ?>" id="selectNature-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][nature]" onChange="natureselect('<?php echo $cnt; ?>'); gestionJustificatif(<?php echo $cnt; ?>); showVehicleDistance(<?php echo $cnt; ?>); validate_standart('error-nature-depense-<?php echo $cnt; ?>','selectNature-<?php echo $cnt; ?>');"required>
            <option value=""><?php  echo trans('please_make_choice') ;?></option>
                <?php foreach ($natures as $nature) : ?>
                <!-- fiche 104 -->
                    <!-- <option value="< ?php echo $nature->id; ?>" data-cout="< ?php echo $nature->cout; ?>" data-condition="< ?php echo ($nature->symbole === '?') ? '≠' : htmlspecialchars($nature->symbole); ?>">
                        < ?php echo trans($nature->code)?>
                    </option> -->
                    <option 
                        value = "<?php echo $nature->id; ?>" 
                            data-cout = "<?php echo $nature->cout; ?>" 
                            data-condition = "<?php echo ($nature->symbole === '?') ? '≠' : htmlspecialchars($nature->symbole); ?>"
                            data-usetype-visite = "<?php echo $nature->useTypeVisite; ?>">
                            <?php echo trans($nature->code)?>
                    </option>
                <!-- fiche 104 -->
                <?php endforeach; ?>
        </select>
        <div id="error-nature-depense-<?php echo $cnt; ?>" class="nature-depense-error" style="color:red;"></div>
        <!-- Faniry param -->

        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-vehicule-<?php echo $cnt; ?>">
            <label for="list-chevaux-<?php echo $cnt; ?>"><?php  echo trans('choose_the_number_of_horses') ;?></label>

            <!--select class="form-control" name="depenses[< ?php echo $cnt; ?>][nb_cv]" id="list-chevaux-< ?php echo $cnt; ?>" onchange="javascript:change_voiture_cv('distance-without-km-< ?php echo $cnt; ?>','list-chevaux-< ?php echo $cnt; ?>','id-cout-< ?php echo $cnt; ?>')">
                    <option value="1 ou 2 CV">1 ou 2 CV</option>
                    <option value="3 CV">3 CV</option>
                    <option value="4 CV">4 CV</option>
                    <option value="5 CV">5 CV</option>
                    <option value="6 CV">6 CV</option>
                    <option value="7 CV">7 CV</option>
                    <option value="8 CV">8 CV</option>
                    <option value="9 CV">9 CV</option>
                    <option value="10 CV">10 CV</option>
                    <option value="11 CV">11 CV</option>
                    <option value="12 CV">12 CV</option>
                    <option value="13 CV et +">13 CV et +</option>
            </select-->
            <select class="form-control" name="depenses[<?php echo $cnt; ?>][nb_cv]" id="list-chevaux-<?php echo $cnt; ?>" onchange="javascript:validate_standart('error-list-chevaux-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>');change_voiture_cv('distance-without-km-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','cout-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','km_5000-<?php echo $cnt; ?>','km_5000_addition-<?php echo $cnt; ?>','km_5000_20000-<?php echo $cnt; ?>','km_5000_20000_addition-<?php echo $cnt; ?>','km_20000-<?php echo $cnt; ?>','km_20000_addition-<?php echo $cnt; ?>','<?php echo $cnt; ?>')">
                <option value="" disabled selected hidden><?php echo 'Nombre chevaux' ?></option>
                <?php foreach($liste_chevaux  as $key => $value_cv) : ?>
                <option value="<?php echo $value_cv->id; ?>"><?php echo $value_cv->nombre_cheveaux; ?></option>
                                                                <?php endforeach; ?>
            </select>
            <div id="error-list-chevaux-<?php echo $cnt; ?>" class="list-chevaux-error" style="color:red;"></div>                                              
            <input  type="hidden"  id="km_5000-<?php echo $cnt; ?>" name="km_5000-<?php echo $cnt; ?>"  value="">
            <input  type="hidden"  id="km_5000_addition-<?php echo $cnt; ?>" name="km_5000_addition-<?php echo $cnt; ?>"  value="">
            <input  type="hidden"  id="km_5000_20000-<?php echo $cnt; ?>" name="km_5000_20000-<?php echo $cnt; ?>"  value="">
            <input  type="hidden"  id="km_5000_20000_addition-<?php echo $cnt; ?>" name="km_5000_20000_addition-<?php echo $cnt; ?>"  value="">
            <input  type="hidden"  id="km_20000-<?php echo $cnt; ?>" name="km_20000-<?php echo $cnt; ?>"  value="">
            <input  type="hidden"  id="km_20000_addition-<?php echo $cnt; ?>" name="km_20000_addition-<?php echo $cnt; ?>"  value="">
        </div>

            <!-- Faniry param -->   <!-- <div class="vehicule-particulier vehicule-particulier-<?//php echo $cnt; ?>"> -->
            <!-- Faniry param --> <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?> vehicule-particuliercarte-grise-<?php echo $cnt; ?>">
          <br>
            <label for="carte-grise" id="label-carte-grise"><?php  echo trans('gray_card') ;?><span style="color:red;">*</span></label>
           	
           	<input class="carte-grise" id="carte-grise-<?php echo $cnt; ?>" type="file" onchange="getFileInfo(<?php echo $cnt; ?>,'selectedfilegrise-','carte-grise-');"   name="depenses[<?php echo $cnt; ?>][carte_grise]"  onclick="javascript:reinitialise_file2(<?php echo $cnt; ?>)" style="display:none"/>  
        	<input type="text" id="selectedfilegrise-<?php echo $cnt; ?>"  class="selectedfile-grise-input" counter="<?php echo $cnt; ?>" style="width:35%" onchange="validate_standart('error-selectedfile-grise-<?php echo $cnt; ?>','selectedfile-grise-<?php echo $cnt; ?>');"/>
            <input type="hidden" id="ancien-selectedfile-grise-<?php echo $cnt; ?>" style="width:35%"/>
            <!-- fiche 142 -->
			<!-- <input type="button" value="< ?php echo trans('select_file') ; ?>" onclick="getfiles(< ?php echo $cnt; ?>,'carte-grise-');" /> -->
			<input type="button" value="<?php echo trans('select_file') ; ?>" onclick="getfilesgrise(<?php echo $cnt; ?>,'carte-grise-');" />
			<input type="hidden" id="nouveau_justificatif_grise-<?php echo $cnt; ?>" name="nouveau_justificatif_grise-<?php echo $cnt; ?>" value=""/>
        	<label id="label-upload-carte_grise-<?php echo $cnt; ?>"><span style="color:red;"></span> </label>
        																									
        	<i class="fa  text-danger cursor-pointer"  aria-hidden="true" style="float: right;margin-top: -18px;"></i>
           <span class="help-block" style="color:#157095;text-align:left"><i class="fa fa-exclamation"></i>&nbsp<i><b><?php echo utf8_encode(trans('justificatif_carte_grise') ); ?>
                                                                    </b></i></span>
        </div>
        <div id="error-selectedfile-grise-<?php echo $cnt; ?>" class="selectedfile-grise-error" style="color:red;"></div>
        <div class="classe_demande_justificatif<?php echo $cnt; ?>">
            <br><!--Modifier by Bruce 14122021-->
            <label for="justificatif<?php echo $cnt; ?>" id="label-justificatif-<?php echo $cnt; ?>"><?php echo trans('proofs') ;?></label>
			<input class="justificatif" id="justificatif-<?php echo $cnt; ?>" type="file"    onchange="getFileInfo(<?php echo $cnt; ?>,'selectedfile-','justificatif-');"   name="depenses[<?php echo $cnt; ?>][depenses_justificatif]"  onclick="javascript:reinitialise_file(<?php echo $cnt; ?>)" style="display:none" />
            <input type="hidden" id="ancien-selectedfile-<?php echo $cnt; ?>" style="width:40%"/>
            <input type="text" id="selectedfile-<?php echo $cnt; ?>" style="width:40%"  class="selectedfile-input" counter="<?php echo $cnt; ?>"  onchange="validate_standart('error-selectedfile-<?php echo $cnt; ?>','selectedfile-<?php echo $cnt; ?>');"/>
			<input type="hidden" id="nouveau_justificatif-<?php echo $cnt; ?>" name="nouveau_justificatif-<?php echo $cnt; ?>" value=""/>
            <!-- fiche 142 -->
            <!-- <input type="button" value="< ?php echo trans('select_file') ; ?>" onclick="getfiles(< ?php echo $cnt; ?>,'justificatif-');" /> -->
            <input type="button" value="<?php echo trans('select_file') ; ?>" onclick="getfilesPJ(<?php echo $cnt; ?>,'justificatif-');" />
																	
            <label id="label-upload-justificatif-<?php echo $cnt; ?>"><span style="color:red;"></span> </label>
        </div>
        <div id="error-selectedfile-<?php echo $cnt; ?>" class="selectedfile-error" style="color:red;"></div>  
        <div> 
                                                                   
        </div>
    </div>

    <!-- fiche 104 -->
    <!-- <div class="col-xs-3"> -->
    <div class="col-xs-2">
    <!-- fiche 104 -->
        <label><?php echo trans('num_fact') ;?> </label>
        <div class="input-group" style="width:100%">                                                               
            <input type="text" class="form-control" id="" name="depenses[<?php echo $cnt; ?>][num_fact]">
        </div>
        <br>
        <div class="input-group" style="width:100%">                                                         
            <input type="checkbox" class="checkboxes" id="accompagnateur_<?php echo $cnt; ?>"  name="depenses[<?php echo $cnt; ?>][accompagnateur]" /> <?php  echo "  ". trans('accompagnateur') ;?> 
        </div>
   </div>

    <!-- fiche 104 -->

    <div class="col-xs-1">
        <div id="type-visite-container-<?php echo $cnt; ?>" class="type-visite-container"style="display: none;">
            <label><?php echo trans('type_visite'); ?> <span style="color:red;">*</span></label>
                <select id="type-visite-<?php echo $cnt; ?>" 
                    class="form-control type-visite-select" 
                    name="depenses[<?php echo $cnt; ?>][type_visite]"
                    onChange="gestionJustificatif(<?php echo $cnt; ?>)";>
                    <option value=""><?php echo trans('please_make_choice'); ?></option>
                </select>
        </div>
    </div>
    <!-- fiche 104 -->
    <div class="col-xs-3">
        <label><?php  echo trans('mdate_visit') ;?> <span style="color:red;">*</span></label>
        <div class="input-group date datevisit" style="width:75%">
                <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                </div>
                <input 
                    type="text" 
                    counter="<?php echo $cnt; ?>" 
                    data-date-format="dd/mm/yyyy" 
                    class="form-control pull-right datepicker date-visite" 
                    id="datevisit-<?php echo $cnt; ?>" 
                    name="depenses[<?php echo $cnt; ?>][date]" 
                    autocomplete="on" 
                    required 
                    onclick="openDatepicker(<?php echo $cnt; ?>);" 
                    onchange="javascript: 
                        change_date_visite(
                            'distance-without-km-<?php echo $cnt; ?>',
                            'list-chevaux-<?php echo $cnt; ?>',
                            'cout-<?php echo $cnt; ?>',
                            'datevisit-<?php echo $cnt; ?>',
                            'km_5000-<?php echo $cnt; ?>',
                            'km_5000_addition-<?php echo $cnt; ?>',
                            'km_5000_20000-<?php echo $cnt; ?>',
                            'km_5000_20000_addition-<?php echo $cnt; ?>',
                            'km_20000-<?php echo $cnt; ?>',
                            'km_20000_addition-<?php echo $cnt; ?>',
                            '<?php echo $cnt; ?>'
                        );
                        validate_standart('error-datevisit-<?php echo $cnt; ?>', 
                        'datevisit-<?php echo $cnt; ?>');">


                            <div id="all-dates-container-<?php echo $cnt; ?>" style="display: none;">
                                <input 
                                    type="text" 
                                    id="all-dates-<?php echo $cnt; ?>" 
                                    name="depenses[<?php echo $cnt; ?>][dateplus]"
                                    class="form-control" 
                                    style="width: 138%" 
                                    readonly>
                            </div>
                            
        </div>
        <div id="button-container-<?php echo $cnt; ?>"></div>

        <div id="error-datevisit-<?php echo $cnt; ?>" class="datevisit-error" style="color:red;"></div>

        <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-depart-<?php echo $cnt; ?>">
            <label for="lieu-depart-<?php echo $cnt; ?>"><?php  echo trans('lieu_depart') ;?> <span style="color:red;">*</span></label>
            <input type="text" class="form-control input-depart" id="lieu-depart-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][lieu_depart]" value=""
			onclick="javascript:get_lat_lng('lieu-depart-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>');"
            onchange="javascript:document.getElementById('lieu-arrivee-<?php echo $cnt; ?>').removeAttribute('disabled');validate_standart('error-lieu-depart-<?php echo $cnt; ?>','lieu-depart-<?php echo $cnt; ?>');">
            <input id="departLatitude-<?php echo $cnt; ?>" type="hidden" />
            <input id="departLongitude-<?php echo $cnt; ?>" type="hidden" />
        </div>        
        <div id="error-lieu-depart-<?php echo $cnt; ?>" class="lieu-depart-error" style="color:red;"></div>
        
     </div>
        <!-- fiche 104 -->
        <!-- <div class="col-xs-3"> -->
        <div class="col-xs-2">
        <!-- fiche 104 -->
            <label><?php echo trans('total_cost_including_tax') ;?> <span style="color:red;" id='custom_span_ttc<?php echo $cnt; ?>'>*</span></label>
            <div class="input-group" style="width:75%">
                    <span class="input-group-addon"><?php echo $InfoDevise->symbole;?></span>
                    <!-- Faniry param -->   <!-- <input type="number" step=".01" value="0" class="form-control demande-cout nospin" name="depenses[<?//php echo $cnt; ?>][cout]" autocomplete="off" id="id-cout-<?//php echo $cnt; ?>" required onchange="javascript:recalculer(<?//php echo $cnt;?>);" onfocus = "DesactiverCout(<?//php echo $cnt; ?> ,true);"  onblur = '$("#error-cout").html("");DesactiverCout(<?//php echo $cnt; ?> ,false);'>-->
                <!-- Faniry param --><input type="number" step=".01" counter="<?php echo $cnt; ?>" value="0" class="form-control demande-cout nospin" name="depenses[<?php echo $cnt; ?>][cout]" autocomplete="off" id="cout-<?php echo $cnt; ?>" required onchange="javascript:recalculer(<?php echo $cnt;?>);" onfocus = "DesactiverCout(<?php echo $cnt; ?> ,true);" onfocus = "DesactiverCout(<?php echo $cnt; ?> ,true,'focus');"  onblur = 'DesactiverCout(<?php echo $cnt; ?> ,false,"blur");validate_standart("error-demande-cout-<?php echo $cnt; ?>","cout-<?php echo $cnt; ?>");'>
                    <input type="hidden" name="depenses[<?= $cnt; ?>][attachment-required]" class="attachment-required-<?= $cnt; ?>" value="1">

            </div>
            <div id="error-demande-cout-<?php echo $cnt; ?>" class="demande-cout-error" style="color:red;"></div>
			<div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-arrivee-<?php echo $cnt; ?>">
                   	<label for="lieu-arrivee-<?php echo $cnt; ?>"><?php  echo trans('lieu_arrivee') ;?> <span style="color:red;">*</span></label>
                    	<input type="text" class="form-control input-arrivee" id="lieu-arrivee-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][lieu_arrivee]" value=""
                        	onclick="javascript:get_lat_lng('lieu-arrivee-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>');"
                            disabled onchange="validate_standart('error-lieu-arrivee-<?php echo $cnt; ?>','lieu-arrivee-<?php echo $cnt; ?>');">
                        <input id="arriveeLatitude-<?php echo $cnt; ?>" type="hidden" />
                        <input id="arriveeLongitude-<?php echo $cnt; ?>" type="hidden" />
                </div>
                <div id="error-lieu-arrivee-<?php echo $cnt; ?>" class="lieu-arrivee-error" style="color:red;"></div>
                <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-<?php echo $cnt; ?>" style="width:50%">
                <label for="distance-<?php echo $cnt; ?>"><?php  echo trans('distance_trajet') ;?></label>
                <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][distance_trajet]" placeholder="km" value="" />
                <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="" />
                <input type="number"  maxlength ="10" step=".01"  class="form-control" id="distance-shown-<?php echo $cnt; ?>" placeholder="km" value="" onblur = "javascript:validate_standart('error-distance-shown-<?php echo $cnt; ?>','distance-shown-<?php echo $cnt; ?>');show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');"  onkeyup="javascript:$('#error-cout').html(''); show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');" />
       </div>
                                                            <div id="error-distance-shown-<?php echo $cnt; ?>" class="distance-shown-error" style="color:red;"></div>
    </div>

   

    <input style="visibility:hidden;" id="calculate-<?php echo $cnt; ?>" type="button" value="Calculer" onclick="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>');" />
    <input style="visibility:hidden;" id="calculate2-<?php echo $cnt; ?>" type="button" value="Calculer" onclick="javascript:show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>');" />
</div>


