import { changeStyle, createElement } from "../../../common/utils/dom.js";

export default class Registration {
    constructor() {
        this.#handleTypeUserChange();
    }

    #handleTypeUserChange(){
        const sexGroupElement = document.querySelector('.sex-group');
        const nameGroupElement = document.querySelectorAll('.name-group');
        /**
         * @var {HTMLInputelement|null}
         */
        const prestataireInput = document.getElementById('type_user_prestatire');
        prestataireInput.addEventListener('change', () => {
            const prestataireChecked = prestataireInput.checked;
            if(
                prestataireChecked 
                && sexGroupElement
                && nameGroupElement.length > 0
            ){
                changeStyle(sexGroupElement, {display: 'none'});
                changeStyle(nameGroupElement, {display: 'none'});
                const societyNameGroupElement = createElement('div', {
                    class: 'form-group society-name-group',
                });
                changeStyle(societyNameGroupElement, {marginTop: '10px'});
                const societyNameLabel = createElement('label', {
                    for: 'society-name',
                    class: 'form-label',
                });
                societyNameLabel.textContent = document.getElementById('trans-society-name').value;
                const requiredMark = createElement('span', {
                    style: 'color:red;',
                });
                requiredMark.textContent = '*';
                societyNameLabel.appendChild(requiredMark);
                const societyNameInput = createElement('input', {
                    type: 'text',
                    name: 'society_name',
                    id: 'society-name',
                    class: 'form-control',
                    required: true,
                });
                societyNameGroupElement.appendChild(societyNameLabel);
                societyNameGroupElement.appendChild(societyNameInput);
                nameGroupElement[0].before(societyNameGroupElement);
            }
        });

        const userAndInvestigationCenterInputs = [
            document.getElementById('type_user_centreI'),
            document.getElementById('type_user_patient'),
        ]
        if(userAndInvestigationCenterInputs.length > 0){
            userAndInvestigationCenterInputs.forEach(input => {
                input.addEventListener('change', () => {
                    const societyNameGroupElement = document.querySelector('.society-name-group');
                    if(input.checked && societyNameGroupElement){
                        societyNameGroupElement.remove();
                        changeStyle(sexGroupElement, {display: 'block'});
                        changeStyle(nameGroupElement, {display: 'block'});
                    } 
                })
            })
        }
    }
}
