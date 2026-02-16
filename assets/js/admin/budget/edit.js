/**
 * Ce fichier contient le code JS de la page de modification de budget
 * Il est executé lorsque l'admin arrive sur la page de modification de budget après click le bouton "Modifier" dans Budget/Budget avance
 */

import { MrValidator } from "../../common/packages/mr_validator.js";
import { post } from "../../common/utils/api.js";
import { showFormErrors } from "../../common/utils/form.js";
import { isUndefined } from "../../common/utils/func.js";

removeErrorsWhileTiping();
/**
 * supprimer les erreurs lorsque l'utilisateur rentre une nouvelle valeur dans un champ
 */
function removeErrorsWhileTiping() {
 const amountInput = document.querySelector("#montant");
 const attachmentInput = document.querySelector("#justificatifChangeOrder_to_dropbox");
 if(amountInput && attachmentInput) {
    amountInput.addEventListener("change", ()=>{
        const emptyAmountError = document.querySelector("#amount-empty-error");
        if(emptyAmountError) emptyAmountError.style.display = "none";
    });

    attachmentInput.addEventListener("change", ()=>{
        const attachmentEmptyError = document.querySelector("#attachment-empty-error");
        if(attachmentEmptyError) attachmentEmptyError.style.display = "none";

        const attachmentTypeSizeError = document.querySelector("#attachment-type-size-error");
        if(attachmentTypeSizeError) attachmentTypeSizeError.style.display = "none";
    });
 }
}

const submitButton = document.querySelector("#formSubmits");
if(submitButton) {
    submitButton.addEventListener("click", handleSubmitForm)
    /**
     * 
     * @param {Event} e 
     * @author Mahery
     * @returns 
     */
    async function handleSubmitForm(e) {
        e.preventDefault();

        const submitButton =e.currentTarget;

        const formValidator = new MrValidator(document.body);
        const [isFormValid, formErrors] = formValidator
            .isRequired("montant", "amount-empty-error")
            .isFileFormatAllowed("justificatifChangeOrder_to_dropbox", ["jpg", "jpeg", "png", "pdf"], "attachment-type-size-error")
            .fileMinSize("justificatifChangeOrder_to_dropbox", 2000000, "attachment-type-size-error")
            .isRequired("justificatifChangeOrder_to_dropbox", "attachment-empty-error")
            .getErrors();
        
        if(!isFormValid) {
            showFormErrors(formErrors);

            return;
        }

        // désactiver le bouton lors de l'envoi
        submitButton.setAttribute("disabled", "true");

        try {
            const data = createData(["montant", "justificatifChangeOrder_to_dropbox", "is_update"]);
            function createData(inputIds) {
                let data = {};

                inputIds.forEach(inputId => {
                    const input = document.querySelector(`#${inputId}`);
                    if(input && input.type === "file"){
                        data[input.name] = input.files[0];
                    }else if(input && input.type !== "file") {
                        data[input.name] = input.value;
                    }
                });

                return data;
            }
            
            const avance_id_container = document.querySelector("#avance_id");
            const prestation_id_container = document.querySelector("#prestation_id");
            // Si avance_id_container existe, c'est qu'on est en train de modifier une avance. Sinon, on est en train de modifier une prestation
            if(avance_id_container) {
                await post(`/Budget/insertBudgetRealAmount/${avance_id_container.value}/avance`, data);
                document.location.href = "/budget/budgetAvance";
            }else {
                await post(`/Budget/insertBudgetRealAmount/${prestation_id_container.value}/prestation`, data);
                document.location.href = "/budget/budget_facture";
            }
        }catch(error) {
            submitButton.removeAttribute("disabled");

            // Si 'message' n'est pas défini dans l'objet error, c'est que c'est une erreur réseau (voir le fichier api.js).
            const networkError = isUndefined(error.message);
            if(!networkError){
                const fetchResult = JSON.parse(error.message);
                const responseData = fetchResult.response;
                
                displayAlert(responseData.errors);
                
                return;
            }
        }
    }    
}
 
function displayAlert(errors) {
    if("attachment" in errors) {
        const uploadFailedMessage = document.querySelector("#upload-failed");
        alert(uploadFailedMessage.innerText);
    }
}
