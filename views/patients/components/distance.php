<div class="field distance">
    <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-depart-<?php echo $cnt; ?>">
        <label for="lieu-depart-<?php echo $cnt; ?>"><?php echo trans('lieu_depart'); ?> <span style="color:red;">*</span></label>
        <input type="text" class="form-control input-depart" counter="<?= $cnt ?>" id="lieu-depart-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][lieu_depart]" value=""        >
        <input id="departLatitude-<?php echo $cnt; ?>" type="hidden" />
        <input id="departLongitude-<?php echo $cnt; ?>" type="hidden" />
    </div>
    <div id="error-lieu-depart-<?php echo $cnt; ?>" class="lieu-depart-error" style="color:red;"></div>
    <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-lieu-arrivee-<?php echo $cnt; ?>">
        <label for="lieu-arrivee-<?php echo $cnt; ?>"><?php echo trans('lieu_arrivee'); ?> <span style="color:red;">*</span></label>
        <input type="text" class="form-control input-arrivee" counter="<?= $cnt ?>" id="lieu-arrivee-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][lieu_arrivee]" value=""
        disabled>
        <input id="arriveeLatitude-<?php echo $cnt; ?>" type="hidden" />
        <input id="arriveeLongitude-<?php echo $cnt; ?>" type="hidden" />
    </div>
    <div id="error-lieu-arrivee-<?php echo $cnt; ?>" class="lieu-arrivee-error" style="color:red;"></div>
    <div class="vehicule-particulier vehicule-particulier-<?php echo $cnt; ?>" id="div-distance-<?php echo $cnt; ?>" style="width:75%">
        <label for="distance-<?php echo $cnt; ?>"><?php echo trans('distance_trajet'); ?></label>
        <input type="hidden" class="form-control" id="distance-<?php echo $cnt; ?>" name="depenses[<?php echo $cnt; ?>][distance_trajet]" placeholder="km" value="" />
        <input type="hidden" class="form-control" id="distance-without-km-<?php echo $cnt; ?>" placeholder="km" value="" />
        <input type="number" maxlength="10" step=".01" class="form-control distance-shown" counter="<?= $cnt ?>" id="distance-shown-<?php echo $cnt; ?>" placeholder="km" value="" />
    </div>
    <div id="error-distance-shown-<?php echo $cnt; ?>" class="distance-shown-error" style="color:red;"></div>
</div>