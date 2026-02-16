/**
 * 
 * @param {Object} demand un objet contenant les données de la demande (un objet php parsé en json)
 * @param {Object} urls un objet contenant les urls des différents fichiers (un tableau php parsé en json)
 */
export function generateLinksForTheButtons(demand, urls){
    const screenWidth = screen.width;
    const screenHeight = screen.height;
    const dynamicLinkpj = document.getElementById("dynamicLinkpj");
    const url= `${urls.showFilePjIm}?wi=${screenWidth}&hi=${screenHeight}&file=${demand.justificatif}&demand_id=${demand.id}`;
    if (dynamicLinkpj) {
        dynamicLinkpj.href = url;
    }

    const dynamicLinkpjpdf = document.getElementById("dynamicLinkpjpdf");
    const urlpdf= `${urls.showFilePjPd}?file=${demand.justificatif}&demand_id=${demand.id}`;
    if (dynamicLinkpjpdf) {
        dynamicLinkpjpdf.href = urlpdf;
    }

    const dynamicLinkrib = document.getElementById("dynamicLinkrib");
    const urlRib= `${urls.showFileRibIm}?wi=${screenWidth}&hi=${screenHeight}&file=${demand.ribUpload}&demand_id=${demand.id}`;
    if (dynamicLinkrib) {
        dynamicLinkrib.href = urlRib;
    }
    
    const dynamicLinkribpdf = document.getElementById("dynamicLinkribpdf");
    const urlribpdf= `${urls.showFileRibPd}?file=${demand.ribUpload}&demand_id=${demand.id}`;
    if (dynamicLinkribpdf) {
        dynamicLinkribpdf.href = urlribpdf;
    }
}