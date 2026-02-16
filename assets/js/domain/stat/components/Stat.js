import { parsePercentToFloat } from "../../../common/utils/number.js";

export default class Stat {
    constructor() {
    }

    init() {
        this.#appendDateFilter();
        this.#computeAverageInputError();
    }

    #appendDateFilter() {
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
            
            // Créer l'élément de la moyenne du pourcentage d'erreur de saisie
            const averageError = document.createElement("div");
            averageError.style.textAlign = "left";
            averageError.style.padding = "12px";
            averageError.innerHTML = `
                ${document.querySelector("#average-input-error-trans").value} : <span id="average-input-error">%</span>
            `;
            dtScroll.after(averageError);

            const dtButtons = document.querySelector(".dt-buttons");
            if (!dtButtons) {
                console.error("Buttons not found");
                return;
            }
            dateFilter.after(dtButtons);
            clearTimeout(timeout);
        }, 300);
    }

    #computeAverageInputError() {
        const checkboxes = document.querySelectorAll(".checkbox-input");
        let checkedCount = 0;
        let percentSum = 0;
        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener("change", () => {
                if (checkbox.checked) {
                    checkedCount++;
                    percentSum += parseFloat(parsePercentToFloat(checkbox.parentElement.parentElement.querySelector(".input-error").textContent));
                } else if (
                    !checkbox.checked &&
                    checkbox.classList.contains("all")
                ) {
                    checkedCount = 0;
                    percentSum = 0;
                } else {
                    checkedCount--;
                    percentSum -= parseFloat(parsePercentToFloat(
                        checkbox.parentElement.parentElement.querySelector(
                            ".input-error"
                        ).textContent
                    ));
                }
                
                const averageInputError = document.querySelector("#average-input-error");
                if (!averageInputError) {
                    console.error("Average input error not found");
                    return;
                }
                const averageValue = percentSum === 0 ? 0 : (percentSum / checkedCount).toFixed(2);
                averageInputError.textContent = `${averageValue === 0 ? "" : averageValue}%`;
            });
        });

        const allCheckbox = document.querySelector("#trigger1-all-checkboxes");
        if (!allCheckbox) {
            console.error("All checkbox not found");
            return;
        }
        
        allCheckbox.addEventListener("click", () => {
            checkboxes.forEach((checkbox) => {
                checkbox.checked = allCheckbox.checked;
            });
            if(allCheckbox.checked) {
                checkedCount = checkboxes.length;
                percentSum = parseFloat(
                    Array.from(document.querySelectorAll(".input-error")).reduce(
                        (initialValue, inputError) => initialValue + parseFloat(parsePercentToFloat(inputError.textContent)),
                        0
                    )
                );
            }else {
                checkedCount = 0;
                percentSum = 0;
            }
            
            const averageInputError = document.querySelector("#average-input-error");
            if (!averageInputError) {
                console.error("Average input error not found");
                return;
            }
            const averageValue = percentSum === 0 ? 0 : (percentSum / checkedCount).toFixed(2);
            averageInputError.textContent = `${averageValue === 0 ? "" : averageValue}%`;
        });
    }
}