import { trans } from "./translation.js";

/**
 * 
 * @param {Element|NodeList<Element>} element 
 * @param {Object<string, string>} style 
 */
function changeStyle(element, style){
    if(element instanceof Element){
        for(const [key, value] of Object.entries(style)){
            element.style[key] = value;
        }

        return;
    }

    for(const [key, value] of Object.entries(style)){
        element.forEach((element) => {
            element.style[key] = value;
        });
    }
}

function changeAttributes(element, attributes){
    if(element instanceof Element){
        for(const [key, value] of Object.entries(attributes)){
            element.setAttribute(key, value);
            if(key === "required" && value === false) element.removeAttribute(key)
        }
        return
    }

    for(const [key, value] of Object.entries(attributes)){
        element.forEach((element) => {
            element.setAttribute(key, value);
        });
    }
}

function createElement(tagName, attributes){
    const element = document.createElement(tagName);
    for(const [key, value] of Object.entries(attributes)){
        element.setAttribute(key, value);
    }
    return element;
}

function listenForBeneficiaryCategory() {
    const beneficiaryCategories = [
        document.getElementById('patient_beneficiary_category'),
        document.getElementById('tier_beneficiary_category')
    ];
    beneficiaryCategories.forEach(beneficiaryCategory => {
        if(beneficiaryCategory === null){
            return;
        }

        const societyName = document.querySelector(`.${beneficiaryCategory.id}-society-name`);
        const personName = document.querySelector(`.${beneficiaryCategory.id}-person-name`);
        beneficiaryCategory.addEventListener('change', () => {
            if (beneficiaryCategory.value === 'entreprise') {
                societyName.style.display = 'block';
                personName.style.display = 'none';
            } else {
                societyName.style.display = 'none';
                personName.style.display = 'block';
            }
        })
    })
}

function showLoading(message=null) {
  const loader = createElement("div", {
    id: "loading-container",
    class: "loading-container",
    style:
      "position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; display: flex; justify-content: center; align-items: center;",
  });
  loader.innerHTML = `
            <div id="loader"></div>
            <p style="margin-top: 100px">${message ?? trans("payment_loading")}...</p>
        `;
  document.body.appendChild(loader);
}

function hideLoading() {
  const loader = document.getElementById("loading-container");
  if (loader) {
    document.body.removeChild(loader);
  }
}

function createCanvaFromPdfPage(page){
    const scale = 1.5;
    const viewport = page.getViewport({ scale: scale });

    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d');
    canvas.height = viewport.height;
    canvas.width = viewport.width;

    return {canvas, context, viewport};
}

export {
    changeStyle,
    changeAttributes,
    createElement,
    listenForBeneficiaryCategory,
    showLoading,
    hideLoading,
    createCanvaFromPdfPage
};
