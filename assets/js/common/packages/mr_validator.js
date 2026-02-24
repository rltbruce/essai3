import { isNull } from "../utils/func.js";
/**
 * Un validateur de formulaire
 * @autor Mahery
 */

export class MrValidator {
    /**
     * 
     * @param {HTMLElement} root element root qui contient les champs à valider
     */
    constructor(root) {
        if(isNull(root)) throw new Error("L'élément 'root' contient la valeur null mais doit être un élément HTML.");

        this.root = root;
        this.errors = null;
    }

    isRequired(inputId, errorContainerElementId) {
        /**
         * @type {HTMLInputElement|null}
         */
        const inputElement = this.root.querySelector(`#${inputId}`);
        if(isNull(inputElement)) {
            throw new Error("La variable 'inputElement' contient la valeur null.");
        }

        if(inputElement.value === "" || (inputElement.type==="file" && inputElement.files.length===0)) {
            if(isNull(this.errors)) this.errors = {};

            this.errors[inputId] = ["empty", errorContainerElementId];
        }

        return this;
    }

    isNumber(inputId) {
        /**
         * @type {HTMLInputElement|null}
         */
        const inputElement = this.root.querySelector(`#${inputId}`);
        if(isNull(inputElement)) {
            throw new Error("La variable 'inputElement' contient la valeur null.");
        }

        if(typeof parseInt(inputElement.value) !== "number") {
            if(isNull(this.errors)) this.errors = {};

            this.errors[inputId] = "not-a-number";
        }

        return this;
    }

    /**
     * 
     * @param {string} inputId 
     * @param {array} allowedFormats
     * @param {string} errorContainerElementId id de l'élément contenant l'erreur à afficher
     * @returns 
     */
    isFile(inputId, errorContainerElementId) {
        /**
         * @type {HTMLInputElement|null}
         */
        const inputElement = this.root.querySelector(`#${inputId}`);
        if(isNull(inputElement)) {
            throw new Error("La variable 'inputElement' contient la valeur null.");
        }

        if(inputElement.type !== "file") {
            if(isNull(this.errors)) this.errors = {};

            this.errors[inputId] = ["not-a-file", errorContainerElementId];
        }

        return this;
    }

    isFileFormatAllowed(inputId, allowedFormats, errorContainerElementId) {
        /**
         * @type {HTMLInputElement|null}
         */
        const inputElement = this.root.querySelector(`#${inputId}`);
        if(isNull(inputElement)) {
            throw new Error("La variable 'inputElement' contient la valeur null.");
        }else if(inputElement.type !== "file") {
            throw new Error("Le champ n'est pas de type file.");
        }

        if(inputElement.files.length === 0){
            if(isNull(this.errors)) this.errors = {};
            this.errors[inputId] = ["empty", errorContainerElementId];
        }else if(inputElement.type === "file" && !allowedFormats.includes(inputElement.files[0].type.split("/")[1])){
            if(isNull(this.errors)) this.errors = {};

            this.errors[inputId] = ["not-allowed-file-type", errorContainerElementId];
        }

        return this;
    }

    /**
     * 
     * @param {string} inputId 
     * @param {number} fileSize en bytes. ex: 2mb=2000000
     * @param {string} errorContainerElementId
     */
    fileMinSize(inputId, fileSize, errorContainerElementId) {
        /**
         * @type {HTMLInputElement|null}
         */
        const inputElement = this.root.querySelector(`#${inputId}`);
        if(isNull(inputElement)) {
            throw new Error("La variable 'inputElement' contient la valeur null.");
        }

        if(inputElement.files.length === 0){
            if(isNull(this.errors)) this.errors = {};
            this.errors[inputId] = ["empty", errorContainerElementId];
        }else if(inputElement.files[0].size > fileSize) {
            if(isNull(this.errors)) this.errors = {};

            this.errors[inputId] = ["not-allowed-file-size", errorContainerElementId];
        }

        return this;
    }

    getErrors() {
        return [isNull(this.errors), this.errors];
    }
}
