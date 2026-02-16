export default class Validator {
    #errors = {}
    errorValuesByType = {};
    lengthValue = 0;
    currentRibSymbol = "";
    currentRibLength = 0;
    currentBicLength = 0;
    ribValue = "";
    bicValue = "";
    elementsId = {
        countryOfStudy: "paysEtude",
        studyId: "id_etude",
        currencyId: "id_devise",
        currentRibSymbol: "symboleRibCurrent",
        currentRibLength: "nombreRibCurrent",
        currentBicLength: "nombreBicCurrent",
        currentPhoneLength: "nombrePhoneCurrent",
        patientPhone: "telephone-patient",
    }

    constructor(demand, translations) {
        this.demand = demand;
        this.translations = translations;
        this.currentRibLength = parseInt(document.querySelector(`#${this.elementsId.currentRibLength}`).value);
        this.currentBicLength = parseInt(document.querySelector(`#${this.elementsId.currentBicLength}`).value);
        this.maxPhonelength = parseInt(document.querySelector(`#${this.elementsId.currentPhoneLength}`).value);
        this.errorValuesByType = {
            "empty": this.#trans("error-champ-vide"),
            "lengthRib": this.#trans("nombrerib_error1") + " " + this.currentRibLength + " " + this.#trans("nombrerib_error2"),
            "lengthBic": this.#trans("nombrebic_error1") + " " + this.currentBicLength + " " + this.#trans("nombrebic_error2"),
            "lengthPhone": this.#trans("nombrephone_error1") + " " + this.maxPhonelength + " " + this.#trans("nombrephone_error2"),
            "numericPhone": this.#trans("nombrephone_error1") + " " + this.maxPhonelength + " " + this.#trans("nombrephone_error2"),
            "matchRib": this.currentRibSymbol + this.ribValue,
        };
        this.countryOfStudy = document.querySelector(`#${this.elementsId.countryOfStudy}`).value;
    }

    #trans(key) {
        return this.translations[key]["title"];
    }

    /**
     * validate if inputs are empty
     * @param {HTMLInputElement[]} inputs 
     */
    empty(inputs){
        inputs.forEach(input => {
            if(input === null) {
                console.error(`input in the index ${inputs.indexOf(input)} of the array not found`);
            } else if(input.value === "") {
                this.#addError("empty", input);
            }
            
        });

        return this;
    }

    #addError(type, input) {
        if(this.errorValuesByType[type] === undefined) {
            console.error(`error value for type "${type}" not found`);
            return;
        }
        
        this.#errors[input.classList.item(input.classList.length - 1)] = this.errorValuesByType[type];
    }

    length(input, length, type="length") {
        if (input.value.length !== length) {
            this.#addError(type, input);
        }
        return this;
    }

    /**
     * ajouter une erreur si la valeur correspond au regex et que la longueur des valeurs
     * trouvées par le regex est egale à la longueur attendue. ce qui veut dire que la valeur ne peut pas
     * correspondre tout à fait au regex
     * @param {HTMLInputElement} input 
     * @param {RegExp} regex 
     * @param {string} type 
     */
    match(input, regex, type="match") {
        const matchResult = input.value.match(regex);
        if (matchResult && matchResult.length === this.lengthValue) {
            this.#addError(type, input);
        }
        return this;
    }

    rib(input) {
        /**
         * @type {HTMLInputElement}
         */
        const ribInput = input;
        this.currentRibSymbol = document.querySelector(`#${this.elementsId.currentRibSymbol}`).value;
        // longueur attendue pour la validation
        // cette valeur change à chaque appelle d'une fonction suivant le besoin
        this.lengthValue = this.currentRibLength;
        ribInput.setAttribute("maxlength", this.currentRibLength);

        return this.length(ribInput, this.currentRibLength, "lengthRib")
            .match(ribInput, /[a-zA-Z]/g, "matchRib")
            .empty([ribInput]);
    }

    /**
     * validation du bic
     * @param {HTMLInputElement} input 
     */
    bic(input) {
        // longueur attendue pour la validation
        // cette valeur change à chaque appelle d'une fonction suivant le besoin
        this.lengthValue = this.currentBicLength;
        input.setAttribute("maxlength", this.currentBicLength);

        return this.length(input, this.currentBicLength, "lengthBic")
            .empty([input]);
    }

    /**
     * validation du n° telephone
     * @param {HTMLInputElement} input 
     */
    phone(input){
        console.log(this.maxPhonelength);
        input.setAttribute("maxlength", this.maxPhonelength);
        
        return this.length(input, this.maxPhonelength, "lengthPhone")
            .numeric(input, "numericPhone")
            .empty([input]);
    }

    /**
     * @param {HTMLInputElement} input 
     * @param {string} type 
     */
    numeric(input, type) {
        const isNumeric = /^-?\d+$/.test(input.value);
        if (!isNumeric) {
            this.#addError(type, input);
        }
        return this;
    }

    getErrors() {
        return this.#errors;
    }
}