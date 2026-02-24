import Validator from "../../packages/Validator.js";

export function validateInputs(demand, translations) {
    /**
     * @type {(HTMLInputElement|null)[]}
     */
    const inputsToValidate = [
        document.querySelector(".no-center"),
        document.querySelector(".no-patient"),
        document.querySelector(".code-etude"),
        document.querySelector(".input-rib-paiement-patient"),
        document.querySelector(".input-bic-paiement-patient"),
        document.querySelector(".telephone-patient"),
        document.querySelector(".nom-paiement"),
        document.querySelector(".pays-paiement"),
        document.querySelector(".ville-paiement"),
        document.querySelector(".rue-paiement"),
        document.querySelector(".codepostal-paiement"),
        document.querySelector(".input-paiement-patient")
    ];
    inputsToValidate.forEach((input, index) => {
        if(input === null) {
            console.error(`input at index ${index} of the array is not found`);
        }else {
            input.addEventListener("change", (e) => toggleError(e, demand, translations));
        }
    });
}

/**
 * affiche ou supprime l'erreur sur un champ
 * @param {Event} e
 * @param {Object} demand
 * @param {Object} translations
 */
function toggleError(e, demand, translations) {
    /**
     * @type {HTMLInputElement}
     */
    const input = e.target;
    const inputLastClass = input.classList.item(input.classList.length - 1);
    const validator = new Validator(demand, translations);

    if(input.classList.contains("input-rib-paiement-patient")) {
        validator.rib(input);
    }else if(input.classList.contains("input-bic-paiement-patient")) {
        validator.bic(input);
    }else if(input.classList.contains("telephone-patient")) {
        validator.phone(input);
    }else {
        validator.empty([input]);
    }
    const inputsErrors = validator.getErrors();

    const errorElementId = input.classList.item(input.classList.length - 1) + "-error";
    let errorElement = document.querySelector(`span[data-error="${inputLastClass}"]`) || document.getElementById(errorElementId);
    
    if (inputsErrors[inputLastClass] !== undefined) {
        if (!errorElement) {
            errorElement = document.createElement("span");
            errorElement.id = errorElementId;
            errorElement.style.color = "red";
            input.parentNode.appendChild(errorElement);
            errorElement.textContent = inputsErrors[inputLastClass];
        }else {
            errorElement.textContent = inputsErrors[inputLastClass];
        }

        errorElement.classList.add("error-visible");
    } else {
        if (errorElement && !errorElement.dataset.error) {
            input.parentNode.removeChild(errorElement);
        }else if(errorElement) {
            errorElement.textContent = "";
            errorElement.classList.remove("error-visible");
        }
        
        // mettre à jour le champ caché contenant la valeur à soumettre
        const hiddenInputHoldingValueToPost = document.querySelector(`.${inputLastClass}-value`);
        if (input.classList.contains("code-etude")) {
            hiddenInputHoldingValueToPost.value = input.children[input.selectedIndex].innerText;
            document.querySelector(".id-etude-value").value = input.value;
        } else if(hiddenInputHoldingValueToPost) {
            hiddenInputHoldingValueToPost.value = input.value;
        }
    }
    
    toggleSubmitButtonActivation();
}

/**
 * active ou desactive le bouton de soumission en fonction de l'existence des champs avec des erreurs
 */
function toggleSubmitButtonActivation() {
    const submitButton = document.querySelector("#formSubmit");
    const elementsWithError = document.querySelectorAll(".error-visible");
    if (elementsWithError.length === 0) {
        submitButton.disabled = false;
    }else {
        submitButton.disabled = true;
    }
}