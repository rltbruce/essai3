<div class="field distance">
    <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-depart-<?php echo $cnt; ?>">
        <label for="lieu-depart-<?php echo $cnt; ?>"><?php echo trans('lieu_depart'); ?> <span style="color:red;">*</span></label>
        <input type="text" class="form-control input-depart" id="lieu-depart-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][lieu_depart]" value=""
            onclick="javascript:get_lat_lng('lieu-depart-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>');"
            onchange="javascript:document.getElementById('lieu-arrivee-<?php echo $cnt; ?>').removeAttribute('disabled');validate_standart('error-lieu-depart-<?php echo $cnt; ?>','lieu-depart-<?php echo $cnt; ?>');">
        <input id="departLatitude-<?php echo $cnt; ?>" type="hidden" />
        <input id="departLongitude-<?php echo $cnt; ?>" type="hidden" />
    </div>
    <div id="error-lieu-depart-<?php echo $cnt; ?>" class="lieu-depart-error" style="color:red;"></div>
    <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-arrivee-<?php echo $cnt; ?>">
        <label for="lieu-arrivee-<?php echo $cnt; ?>"><?php echo trans('lieu_arrivee'); ?> <span style="color:red;">*</span></label>
        <input type="text" class="form-control input-arrivee" id="lieu-arrivee-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][lieu_arrivee]" value=""
            onclick="javascript:get_lat_lng('lieu-arrivee-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>');"
            disabled onchange="validate_standart('error-lieu-arrivee-<?php echo $cnt; ?>','lieu-arrivee-<?php echo $cnt; ?>');">
        <input id="arriveeLatitude-<?php echo $cnt; ?>" type="hidden" />
        <input id="arriveeLongitude-<?php echo $cnt; ?>" type="hidden" />
    </div>
    <div id="error-lieu-arrivee-<?php echo $cnt; ?>" class="lieu-arrivee-error" style="color:red;"></div>
    <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-<?php echo $cnt; ?>" style="width:75%">
        <label for="distance-<?php echo $cnt; ?>"><?php echo trans('distance_trajet'); ?></label>
        <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][distance_trajet]" placeholder="km" value="" />
        <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="" />
        <input type="number" maxlength="10" step=".01" class="form-control" id="distance-shown-<?php echo $cnt; ?>" placeholder="km" value="" onblur="javascript:validate_standart('error-distance-shown-<?php echo $cnt; ?>','distance-shown-<?php echo $cnt; ?>');show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');" onkeyup="javascript:$('#error-cout').html(''); show_distance('lieu-depart-<?php echo $cnt; ?>', 'lieu-arrivee-<?php echo $cnt; ?>', 'departLatitude-<?php echo $cnt; ?>', 'departLongitude-<?php echo $cnt; ?>', 'arriveeLatitude-<?php echo $cnt; ?>', 'arriveeLongitude-<?php echo $cnt; ?>', 'distance-<?php echo $cnt; ?>', 'distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');" onchange=" javascript:changeDistance('distance-shown-<?php echo $cnt; ?>','list-chevaux-<?php echo $cnt; ?>','id-cout-<?php echo $cnt; ?>','distance-without-km-<?php echo $cnt; ?>','datevisit-<?php echo $cnt; ?>','<?php echo $cnt; ?>');" />
    </div>
    <div id="error-distance-shown-<?php echo $cnt; ?>" class="distance-shown-error" style="color:red;"></div>
</div>