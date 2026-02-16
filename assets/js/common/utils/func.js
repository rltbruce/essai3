/**
 * Ce fichier contient les fonctions utilitaires qui pourraient être utilisés dans n'importe quelle partie de l'application
 */

import { ENV } from "./variables.js";

/**
 * vérifie si une valeur est undefined
 * @param {any} value 
 * @author Mahery
 * @returns 
 */
function isUndefined(value) {
    return value === undefined;
}

/**
 * vérifie si une valeur est null
 * @param {any} value 
 * @author Mahery
 * @returns 
 */
function isNull(value) {
    return value === null;
}


/* rediriger vers le https si jamais on est sur du http
 * faire l'inverse en mode dev
*/
function handleRedirectionByEnv(){
    const protocol = ENV === "dev" ? "http:" : "https:";
    if (location.protocol != protocol) {
        location.href = protocol + window.location.href.substring(window.location.protocol.length);
    }
}

export {
    isUndefined,
    isNull,
    handleRedirectionByEnv
}