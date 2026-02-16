//ex: https://remboursement-test.pharmaspecific.fr
const ORIGIN = document.location.origin;

/**
 * envoi une requête POST au serveur
 * 
 * @param {string} route 
 * @param {{[name:string]: unknown}} data 
 * @author Mahery
 */
const post = async(route, data)=>{
    /**
     * crée un objet de type FormData à partir de l'objet 'data' pour le corps de la requête
     * @param {{[name:string]: unknown}} data
     * @returns {FormData} formData
     */
    const createFormdata = (data)=>{
        const fData = new FormData();
        for(const name in data) {
            fData.append(name, data[name]);
        }

        return fData;
    }

    const formData = createFormdata(data);

    try {
        const res = await fetch(`${ORIGIN}${route}`, {
            method: "POST",
            headers: {
                 'Accept': "application/json, text/plain"
            },
            body: formData
         });

         if(!res.ok) {
            const responseData = await res.json();
            throw new Error(JSON.stringify({
                response: responseData
            }));
         }

         return res;
    }catch(e) {
        throw e;
    }
}

export {
    post
}