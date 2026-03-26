import { validateInputs } from "../../../common/utils/validation";
import { generateLinksForTheButtons } from "./utils/links";
import { listenForBeneficiaryCategory } from "../../../common/utils/dom.js";

function app(){
    const MODE = "dev";
    const protocol = MODE === "dev" ? "http:" : "https:";
    // rediriger vers le https si jamais on est sur du http
    // faire l'inverse en mode dev
    if (location.protocol != protocol) {
        location.href = protocol + window.location.href.substring(window.location.protocol.length);
    }

    const elementContainingDemandData = document.getElementById("demande-data");
    const elementContainingTranslations = document.getElementById("translations");
    const elementContainingParametragespj = document.getElementById("parametragespj");
    if(!elementContainingDemandData
        || !elementContainingTranslations
        || !elementContainingParametragespj
    ) {
        console.error("Demand data, translations or parametrages pj not found");
        return;
    }

    const demand = JSON.parse(elementContainingDemandData.value);
    setNatureInputsDefaultValues(demand);
    toggleAttachmentFileInputs(demand, elementContainingParametragespj);

    const elementContainingUrls = document.getElementById("urls");
    if(!elementContainingUrls) {
        console.error("Urls not found");
        return;
    }
    const urls = JSON.parse(elementContainingUrls.value);
    generateLinksForTheButtons(demand,urls);
    const translations = JSON.parse(elementContainingTranslations.value);
    validateInputs(demand, translations);

    listenForBeneficiaryCategory();
}

function setNatureInputsDefaultValues(demand){
    document.getElementById("nature-1").value = demand.idNature;
    document.getElementById("nature-1").onchange();
    document.getElementById("distance-1").value = demand.distance_trajet;
    document.getElementById("distance-shown-1").value = demand.distance_trajet;
    document.getElementById("distance-without-km-1").value = demand.distance_trajet.replace("km", "");
    document.getElementById("lieu-depart-1").value = demand.lieu_depart;
    document.getElementById("lieu-arrivee-1").value = demand.lieu_arrivee;
    document.getElementById("id-cout-1").value = demand.cout;
}

function toggleAttachmentFileInputs(demand, elementContainingParametragespj){
    //si etude id= 142 et 144 ajouter by Bruce 18022022
    const cout = parseFloat(demand.cout);
    const parametragespj = JSON.parse(elementContainingParametragespj.value);
    const coutpm = parseFloat(parametragespj.cout);
    const symbole = parametragespj.symbole;
    switch(symbole){
        case '>=':
            toggleByCostsDifference(coutpm  <= cout);
            break;
        case '>':
            toggleByCostsDifference(coutpm < cout);
            break;
        case '<':
            toggleByCostsDifference(coutpm > cout);
            break;
        case '<=':
            toggleByCostsDifference(coutpm >= cout);
            break;
        case '≠':
            toggleByCostsDifference(coutpm != cout);
            break;
        case 'sans':
            toggleByCostsDifference(false);
            break;
    }

    function toggleByCostsDifference(show){
        if (show){
            $("#affichagepj").show();
            $("#choisirpj").show(); 
        }else{
            $("#affichagepj").hide();
            $("#choisirpj").hide();
        }
    }
}

window.addEventListener("load", app);