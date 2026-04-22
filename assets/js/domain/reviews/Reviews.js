import { hideLoading, showLoading } from "../../common/utils/dom.js";
import { trans } from "../../common/utils/translation.js";

export default class Reviews {
    constructor(){
        this.#readSessionStorage();
        this.#appendDateFitler();
        this.#listenForReviewAsking();
    }

    #readSessionStorage(){
        const review_asked = sessionStorage.getItem("review_asked");
        if (review_asked) {
            alert(review_asked);
            sessionStorage.removeItem("review_asked");
        }
    }

    #appendDateFitler(){
        const dateFilter = document.querySelector(".date-filter");
        if (!dateFilter) {
            console.error("Date filter not found");
            return;
        }

        let timeout = setTimeout(() => {
            const dtScroll = document.querySelector(".dataTables_scroll");
            if (!dtScroll) {
                console.error("Table wrapper not found");
                return;
            }

            dtScroll.before(dateFilter);

            const dtButtons = document.querySelector(".dt-buttons");
            if (!dtButtons) {
                console.error("Buttons not found");
                return;
            }
            dateFilter.after(dtButtons);
            clearTimeout(timeout);
        }, 300);
    }

    #listenForReviewAsking(){
        const askForReviewButtons = document.querySelectorAll("#ask-for-review");
        if (!askForReviewButtons) {
            console.error("Ask for review buttons not found");
            return;
        }
        askForReviewButtons.forEach(button => {
            button.addEventListener("click", async() => {
                const demanderId = button.getAttribute("data-demander-id");
                if (!demanderId) {
                    console.error("Demander id not found");
                    return;
                }
                await this.#askForReview(demanderId);
            });
        });
    }

    async #askForReview(demanderId){
        const checkboxes = Array.from(document.querySelectorAll(`#checkrow-${demanderId}`));
        const selectedCheckboxes = checkboxes.filter(checkbox => checkbox.checked === true);
        if(selectedCheckboxes.length === 0){
            alert(trans("please_select_at_least_one_demand"));
            return;
        }

        const demandsIds = selectedCheckboxes.map(checkbox => checkbox.value).join(", ");
                
        showLoading();

        const res = await fetch(`/avis/demander`, {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
            },
            body: new URLSearchParams({demanderId, demandsIds})
        });

        const responsJson = await res.json();

        if(res.ok){
            sessionStorage.setItem("review_asked", responsJson.message);
            document.location.reload();
            return;
        }

        hideLoading();

        alert(responsJson.error);
    }
}