import { createElement, hideLoading, showLoading } from "../../common/utils/dom.js";
import { trans } from "../../common/utils/translation.js";
import { PAYMENT_URL } from "../../common/utils/variables.js";

export default class Acollade {
    constructor() {
        this.addPayButtons();
    }

    addPayButtons() {
        const paymentTranslationHolderElement = document.getElementById("pay-trans");
        if(paymentTranslationHolderElement === null) {
            return;
        }
        
        setTimeout(() => {
            const advancedFilterButton = document.getElementById("btn-filtre-avance");
            if(advancedFilterButton) {
                const payButton = createElement("a", {
                    id: "pay-button",
                    class: "dt-button",
                    style: "display: inline-block;"
                });
                payButton.textContent = paymentTranslationHolderElement.value;
                advancedFilterButton.before(payButton);
                payButton.addEventListener("click", this.handlePayment.bind(this));
            }
        }, 300);
    }

    async handlePayment() {
        const checkboxes = document.querySelectorAll(".checkboxes:checked");
        const demands_ids = Array.from(checkboxes).map(checkbox => checkbox.value);
        if(demands_ids.length === 0) {
            alert(trans("please_select_at_least_one_demand"));
            return;
        }

        showLoading();

        const response = await fetch(`${PAYMENT_URL}`, {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
          },
          body: new URLSearchParams({demands_ids: demands_ids.join(",")})
        });

        hideLoading();
        
        const data = await response.json();
        if(!response.ok) {
            alert(data.error);
            return;
        }
        
        window.location.href = data.url;
    }
}