/**
 * affiche les erreurs de champs
 * @param {{[inputId:string]:[error_type:string, error_container_element_id:string]}} formErrors doit toujours être conforme au type donné
 * @author Mahery
 */
const showFormErrors = (formErrors)=>{
    for(const inputId in formErrors) {
        const [errorType, errorContainerElementId] = formErrors[inputId];

        /* 
         cacher le message d'erreur (si ce dernier existe) concernant le type ou la taille du fichier du "onchange" lorsque
         le même cas se produit mais après la soumission du formulaire
        */
        if(errorContainerElementId==="attachment-type-size-error"){
            document.querySelector("#label-upload-justificatifChangeOrder").style.display = "none";
        }
        document.querySelector(`#${errorContainerElementId}`).style.display = "block";
    }
}

export {
    showFormErrors
}