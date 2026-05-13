import { changeAttributes, createElement, hideLoading, showLoading } from "../../../common/utils/dom.js";
import { formatPdfToImage, getFileInfo } from "../../../common/utils/file.js";
import { trans } from "../../../common/utils/translation.js";
import { PYTHON_API_URL } from "../../../common/utils/variables.js";

export default class DemandFormStep2 {
    constructor(){
        this.addEvents();
        this.handlePaymentInfosAdding();
        this.listenForAddRowClick();
        this.listenForBeneficiaryCategory();
        this.listenForFileSelection();
        this.handleFormSubmition();
        /* fiche 145 */
        this.listenForFileSelectionrib();
    }

    /* fiche 142 */
    bindEventOnce(element, eventName, datasetFlag, handler) {
    if (!element) return;

    if (element.dataset[datasetFlag] === "1") {
        return;
    }

    element.addEventListener(eventName, handler.bind(this));
    element.dataset[datasetFlag] = "1";
}

attachRowListeners(root = document) {
    root.querySelectorAll(".nature-depense").forEach((element) => {
        this.bindEventOnce(element, "change", "boundNatureDepense", this.handleChangeExpense);
    });

    root.querySelectorAll(".date-visite").forEach((element) => {
        this.bindEventOnce(element, "click", "boundDateVisiteClick", this.handleClickVisitDate);
        this.bindEventOnce(element, "change", "boundDateVisiteChange", this.handlechangeVisitDate);
    });

    root.querySelectorAll(".selectedfile-input").forEach((element) => {
        this.bindEventOnce(element, "change", "boundSelectedFileInput", this.handlechangeSelectedAttachmentName);
    });

    root.querySelectorAll(".attachment-input").forEach((element) => {
        this.bindEventOnce(element, "click", "boundAttachmentInput", this.handleClickAttachmentInput);
    });

    root.querySelectorAll(".input-depart").forEach((element) => {
        this.bindEventOnce(element, "change", "boundInputDepartChange", this.handleChangeDistanceFrom);
        this.bindEventOnce(element, "click", "boundInputDepartClick", this.handleClickDistanceFrom);
    });

    root.querySelectorAll(".input-arrivee").forEach((element) => {
        this.bindEventOnce(element, "change", "boundInputArriveeChange", this.handleChangeDistanceTo);
        this.bindEventOnce(element, "click", "boundInputArriveeClick", this.handleClickDistanceTo);
    });

    root.querySelectorAll(".distance-shown").forEach((element) => {
        this.bindEventOnce(element, "change", "boundDistanceShownChange", this.handleChangeDistanceShown);
        this.bindEventOnce(element, "blur", "boundDistanceShownBlur", this.handleBlurDistanceShown);
        this.bindEventOnce(element, "keyup", "boundDistanceShownKeyup", this.handleKeyupDistanceShown);
    });

    root.querySelectorAll(".type-of-visit").forEach((element) => {
        this.bindEventOnce(element, "change", "boundTypeOfVisit", this.handleChangeTypeOfVisit);
    });

    root.querySelectorAll(".demande-cout").forEach((element) => {
        this.bindEventOnce(element, "change", "boundDemandeCoutChange", this.handleChangeCost);
        this.bindEventOnce(element, "focus", "boundDemandeCoutFocus", this.handleFocusCost);
        this.bindEventOnce(element, "blur", "boundDemandeCoutBlur", this.handleBlurCost);
    });

    root.querySelectorAll(".personal-vehicle-hp").forEach((element) => {
        this.bindEventOnce(element, "change", "boundPersonalVehicleHp", this.handleChangePersonalHorsePowerVehicle);
    });

    root.querySelectorAll(".carte-grise").forEach((element) => {
        this.bindEventOnce(element, "change", "boundCarteGriseChange", this.handleChangeGrayCard);
        this.bindEventOnce(element, "click", "boundCarteGriseClick", this.handleClickGrayCard);
    });

    root.querySelectorAll(".selectedfile-grise-input").forEach((element) => {
        this.bindEventOnce(element, "change", "boundSelectedFileGrise", this.handleChangeSelectedGrayCard);
    });

    root.querySelectorAll(".select-gray-card").forEach((element) => {
        this.bindEventOnce(element, "click", "boundSelectGrayCard", this.handleClickSelectGrayCard);
    });

    root.querySelectorAll(".justificatif").forEach((element) => {
        this.bindEventOnce(element, "change", "boundJustificatif", this.handleChangeAttachment);
    });
}

replaceCounterRefs(value, oldCount, newCount) {
    if (typeof value !== "string" || value === "") {
        return value;
    }

    return value
        .replace(new RegExp(`(classe_demande_justificatif)${oldCount}(?!\\d)`, "g"), `$1${newCount}`)
        .replace(new RegExp(`(expense-row-)${oldCount}(?!\\d)`, "g"), `$1${newCount}`)
        .replace(new RegExp(`(vehicule-particuliercarte-grise-)${oldCount}(?!\\d)`, "g"), `$1${newCount}`)
        .replace(new RegExp(`(vehicule-particulier-)${oldCount}(?!\\d)`, "g"), `$1${newCount}`)
        .replace(new RegExp(`-${oldCount}(?!\\d)`, "g"), `-${newCount}`)
        .replace(new RegExp(`\\[${oldCount}\\]`, "g"), `[${newCount}]`)
        .replace(new RegExp(`_${oldCount}(?!\\d)`, "g"), `_${newCount}`)
        .replace(new RegExp(`\\(${oldCount}\\)`, "g"), `(${newCount})`)
        .replace(new RegExp(`justificatif${oldCount}(?!\\d)`, "g"), `justificatif${newCount}`);
}

prepareClonedRow(newRow, oldCount, newCount) {
    const allElements = [newRow, ...newRow.querySelectorAll("*")];

    allElements.forEach((element) => {
        if (element.id) {
            element.id = this.replaceCounterRefs(element.id, oldCount, newCount);
        }

        if (element.name) {
            element.name = this.replaceCounterRefs(element.name, oldCount, newCount);
        }

        if (element.className && typeof element.className === "string") {
            element.className = this.replaceCounterRefs(element.className, oldCount, newCount);
        }

        if (element.hasAttribute && element.hasAttribute("for")) {
            element.setAttribute(
                "for",
                this.replaceCounterRefs(element.getAttribute("for"), oldCount, newCount)
            );
        }

        if (element.hasAttribute && element.hasAttribute("counter")) {
            element.setAttribute("counter", String(newCount));
        }

        if (element.hasAttribute && element.hasAttribute("onchange")) {
            element.setAttribute(
                "onchange",
                this.replaceCounterRefs(element.getAttribute("onchange"), oldCount, newCount)
            );
        }

        if (element.hasAttribute && element.hasAttribute("onclick")) {
            element.setAttribute(
                "onclick",
                this.replaceCounterRefs(element.getAttribute("onclick"), oldCount, newCount)
            );
        }
    });

    newRow.dataset.rowCount = String(newCount);
}

resetClonedRowState(newRow, newCount) {
    newRow.querySelectorAll("input").forEach((input) => {
        if (input.type === "button") {
            return;
        }

        if (input.type === "number") {
            input.value = 0;
            return;
        }

        if (input.type === "checkbox" || input.type === "radio") {
            input.checked = false;
            return;
        }

        input.value = "";
    });

    newRow.querySelectorAll("select").forEach((select) => {
        select.selectedIndex = 0;
    });

    newRow.querySelectorAll("textarea").forEach((textarea) => {
        textarea.value = "";
    });

    newRow.querySelectorAll('[id^="error-"]').forEach((element) => {
        element.innerHTML = "";
    });

    const labelUploadJustif = newRow.querySelector(`#label-upload-justificatif-${newCount}`);
    if (labelUploadJustif) {
        labelUploadJustif.innerHTML = '<span style="color:red;"></span>';
    }

    const labelUploadGrise = newRow.querySelector(`#label-upload-carte_grise-${newCount}`);
    if (labelUploadGrise) {
        labelUploadGrise.innerHTML = '<span style="color:red;"></span>';
    }

    newRow.querySelectorAll("*").forEach((element) => {
        $(element).removeData("pending-reset-total");
        $(element).removeData("pending-reset-lines");
        $(element).removeData("changed");
    });
}

  /* fiche 142 */
    addEvents() {
      this.attachRowListeners(document);
    }
/* fiche 142 */
resetLineAttachments(counter) {
    const clearValue = (id) => {
        const el = document.getElementById(id);
        if (el) {
            el.value = "";
        }
    };

    const clearHtml = (id, html = "") => {
        const el = document.getElementById(id);
        if (el) {
            el.innerHTML = html;
        }
    };

    clearValue(`justificatif-${counter}`);
    clearValue(`selectedfile-${counter}`);
    clearValue(`ancien-selectedfile-${counter}`);
    clearValue(`nouveau_justificatif-${counter}`);

    clearValue(`carte-grise-${counter}`);
    clearValue(`selectedfilegrise-${counter}`);
    clearValue(`ancien-selectedfile-grise-${counter}`);
    clearValue(`ancien-selectedfilegrise-${counter}`);
    clearValue(`nouveau_justificatif_grise-${counter}`);

    clearHtml(`label-upload-justificatif-${counter}`, '<span style="color:red;"></span>');
    clearHtml(`label-upload-carte_grise-${counter}`, '<span style="color:red;"></span>');
    clearHtml(`error-justificatif-${counter}`, "");
    clearHtml(`error-selectedfile-${counter}`, "");
    clearHtml(`error-selectedfile-grise-${counter}`, "");

    $(`#justificatif-${counter}`).removeData('pending-reset-total');
    $(`#carte-grise-${counter}`).removeData('pending-reset-total');
    $(`#selectedfile-${counter}`).removeData('changed');
    $(`#selectedfilegrise-${counter}`).removeData('changed');
}
    /* fiche 142 */
    handleChangeExpense(e){
      const counter = parseInt(e.currentTarget.getAttribute("counter"), 10);

      if (Number.isNaN(counter)) {
          return;
      }

      const natureSelect = document.getElementById(`selectNature-${counter}`);

      this.resetLineAttachments(counter);

      if (!natureSelect || !natureSelect.value) {
          return;
      }

      if (typeof natureselect === "function") {
          natureselect(counter);
      }

      if (typeof gestionJustificatif === "function") {
          gestionJustificatif(counter);
      }

      if (typeof showVehicleDistance === "function") {
          showVehicleDistance(counter);
      }

      if (typeof window.toggleRibPatientBlock === "function") {
          window.toggleRibPatientBlock();
      }

      validate_standart(
        `error-nature-depense-${counter}`,
        `selectNature-${counter}`,
      );
  }

    handleClickVisitDate(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        openDatepicker(counter)
    }

    handlechangeVisitDate(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        change_date_visite(
          `distance-without-km-${counter}`,
          `list-chevaux-${counter}`,
          `cout-${counter}`,
          `datevisit-${counter}`,
          `km_5000-${counter}`,
          `km_5000_addition-${counter}`,
          `km_5000_20000-${counter}`,
          `km_5000_20000_addition-${counter}`,
          `km_20000-${counter}`,
          `km_20000_addition-${counter}`,
          `${counter}`,
        );
        validate_standart(`error-datevisit-${counter}`, `datevisit-${counter}`);
    }

    handlechangeSelectedAttachmentName(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        validate_standart(`error-selectedfile-${counter}`,`selectedfile-${counter}`);
    }

    handleClickAttachmentInput(e){
      e.preventDefault();
      e.stopPropagation();

      const button = e.currentTarget;

      // Empêche le double déclenchement du bouton
      if (button.dataset.openingFile === "1") {
          return;
      }

      button.dataset.openingFile = "1";

      setTimeout(() => {
          button.dataset.openingFile = "0";
      }, 800);

        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        /* fiche 142 */
        //getfiles(counter, 'justificatif-');
        getfilesPJ(counter, 'justificatif-');
    }

    handleChangeDistanceFrom(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        document.getElementById(`lieu-arrivee-${counter}`).removeAttribute('disabled');
        validate_standart(`error-lieu-depart-${counter}`,`lieu-depart-${counter}`);
    }

    handleClickDistanceFrom(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        get_lat_lng(`lieu-depart-${counter}`, `departLatitude-${counter}`, `departLongitude-${counter}`);
    }

    handleChangeDistanceTo(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        validate_standart(`error-lieu-arrivee-${counter}`, `lieu-arrivee-${counter}`);
    }

    handleClickDistanceTo(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        get_lat_lng(`lieu-arrivee-${counter}`, `arriveeLatitude-${counter}`, `arriveeLongitude-${counter}`);
    }

    handleChangeDistanceShown(e){
       const counter = parseInt(e.currentTarget.getAttribute("counter"));
        changeDistance(
            `distance-shown-${counter}`,
            `list-chevaux-${counter}`,
            `id-cout-${counter}`,
            `distance-without-km-${counter}`,
            `datevisit-${counter}`,
            `${counter}`
        );
    }

    handleBlurDistanceShown(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        validate_standart(
            'error-distance-shown-${counter}',
            'distance-shown-${counter}'
        );
        show_distance(
            `lieu-depart-${counter}`, 
            `lieu-arrivee-${counter}`, 
            `departLatitude-${counter}`, 
            `departLongitude-${counter}`, 
            `arriveeLatitude-${counter}`, 
            `arriveeLongitude-${counter}`, 
            `distance-${counter}`, 
            `distance-shown-${counter}`,
            `list-chevaux-${counter}`,
            `id-cout-${counter}`,
            `distance-without-km-${counter}`,
            `datevisit-${counter}`,
            `${counter}`
        );
    }

    handleKeyupDistanceShown(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        $('#error-cout').html(''); 
        show_distance(
            `lieu-depart-${counter}`, 
            `lieu-arrivee-${counter}`, 
            `departLatitude-${counter}`, 
            `departLongitude-${counter}`, 
            `arriveeLatitude-${counter}`, 
            `arriveeLongitude-${counter}`, 
            `distance-${counter}`, 
            `distance-shown-${counter}`,
            `list-chevaux-${counter}`,
            `id-cout-${counter}`,
            `distance-without-km-${counter}`,
            `datevisit-${counter}`,
            counter
        );
    }

    handleChangeTypeOfVisit(e){
      const counter = parseInt(e.currentTarget.getAttribute("counter"), 10);

      if (Number.isNaN(counter)) {
          return;
      }

      const natureSelect = document.getElementById(`selectNature-${counter}`);

      if (!natureSelect || !natureSelect.value) {
          return;
      }

      if (typeof gestionJustificatif === "function") {
          gestionJustificatif(counter);
      }
    }

    handleChangeCost(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        recalculer(counter);
    }

    handleFocusCost(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        DesactiverCout(counter , true, 'focus');
    }

    handleBlurCost(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        DesactiverCout(counter,false,"blur");
        validate_standart(`error-demande-cout-${counter}`, `cout-${counter}`);
    }

    handleChangePersonalHorsePowerVehicle(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        validate_standart(
            `error-list-chevaux-${counter}`,
            `list-chevaux-${counter}`
        );
        change_voiture_cv(
            `distance-without-km-${counter}`,
            `list-chevaux-${counter}`,
            `cout-${counter}`,
            `datevisit-${counter}`,
            `km_5000-${counter}`,
            `km_5000_addition-${counter}`,
            `km_5000_20000-${counter}`,
            `km_5000_20000_addition-${counter}`,
            `km_20000-${counter}`,
            `km_20000_addition-${counter}`,
            counter
        );
    }


    /* fiche 142 */
    handleChangeGrayCard(e){
      const counter = parseInt(e.currentTarget.getAttribute("counter"));
      const inputFile = e.currentTarget;

      if (!inputFile || !inputFile.files || inputFile.files.length === 0) {
          return;
      }

      if ($(inputFile).data('pending-reset-total') === true) {
          reinitialise_file2(counter, true);
          $(inputFile).removeData('pending-reset-total');
      }

      getFileInfo(counter, 'selectedfilegrise-', 'carte-grise-');
    }
/* fiche 142 */
    handleClickGrayCard(e){
        /* const counter = parseInt(e.currentTarget.getAttribute("counter"));
        reinitialise_file2(counter); */
    }

    handleChangeSelectedGrayCard(e){
        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        validate_standart(`error-selectedfile-grise-${counter}`,`selectedfilegrise-${counter}`);
    }

    handleClickSelectGrayCard(e){
      e.preventDefault();
      e.stopPropagation();

      const button = e.currentTarget;

      // Empêche le double déclenchement du bouton
      if (button.dataset.openingFile === "1") {
          return;
      }

      button.dataset.openingFile = "1";

      setTimeout(() => {
          button.dataset.openingFile = "0";
      }, 800);

        const counter = parseInt(e.currentTarget.getAttribute("counter"));
        /* fiche 142 */
        //getfiles(counter,'carte-grise-');
        getfilesgrise(counter,'carte-grise-');
  }

  handlePaymentInfosAdding() {
    const paymentDestinationInputChoices = document.querySelectorAll(
      ".paiement-destination"
    );
    const errorPaiementDestination = document.getElementById(
      "error-paiement-destination"
    );
    const errorTelephonePatient = document.getElementById(
      "error-telephone-patient"
    );
    const errorTelephoneTier = document.getElementById("error-telephone-tier");
    paymentDestinationInputChoices.forEach((input) => {
      input.addEventListener("change", () => {
        const addInfos = document.querySelectorAll(".add-infos-" + input.id);
        if (input.checked) {
          errorPaiementDestination.innerHTML = "";
          const previousShownAddInfos = document.querySelectorAll(".add-infos");
          changeAttributes(previousShownAddInfos, {
            style: "display:none",
            required: false
          });

          changeAttributes(addInfos, {
            style: "display: block",
            required: "required"
          });
        }
        errorTelephonePatient.innerHTML = "";
        errorTelephoneTier.innerHTML = "";
      });
    });
  }

  /* fiche 142 */
  listenForAddRowClick() {
    const addRowButton = document.getElementById("btnAddRow");
    const self = this;

    addRowButton.addEventListener("click", () => {
        const lastRow = addRowButton.previousElementSibling;
        const newRow = lastRow.cloneNode(true);

        const rowCount = lastRow.dataset.rowCount;
        const newRowCount = parseInt(rowCount, 10) + 1;

        newRow.dataset.rowCount = newRowCount;
        newRow.classList.remove(`expense-row-${rowCount}`);
        newRow.classList.add(`expense-row-${newRowCount}`);

        lastRow.after(newRow);

        const newRowElement = document.querySelector(`.expense-row-${newRowCount}`);
        const allElements = [newRowElement, ...Array.from(newRowElement.querySelectorAll("*"))];

        allElements.forEach(element => {
          if (element.dataset) {
              Object.keys(element.dataset).forEach((key) => {
                  if (
                      key.startsWith("bound") ||
                      key === "listenerRibAttached" ||
                      key === "openingFile"
                  ) {
                      delete element.dataset[key];
                  }
              });
          }

            if (element.id) {
                element.id = element.id.replace(new RegExp(`-${rowCount}(?!\\d)`, "g"), `-${newRowCount}`);
                element.id = element.id.replace(new RegExp(`_${rowCount}(?!\\d)`, "g"), `_${newRowCount}`);
                element.id = element.id.replace(new RegExp(`justificatif${rowCount}(?!\\d)`, "g"), `justificatif${newRowCount}`);
            }

            if (element.name) {
                element.name = element.name.replace(new RegExp(`\\[${rowCount}\\]`, "g"), `[${newRowCount}]`);
                element.name = element.name.replace(new RegExp(`-${rowCount}(?!\\d)`, "g"), `-${newRowCount}`);
            }

            /* fiche 142 */
            if (typeof element.className === "string" && element.className) {
                element.className = element.className.replace(
                    new RegExp(`classe_demande_justificatif${rowCount}(?!\\d)`, "g"),
                    `classe_demande_justificatif${newRowCount}`
                );

                element.className = element.className.replace(
                    new RegExp(`vehicule-particulier-${rowCount}(?!\\d)`, "g"),
                    `vehicule-particulier-${newRowCount}`
                );

                element.className = element.className.replace(
                    new RegExp(`vehicule-particuliercarte-grise-${rowCount}(?!\\d)`, "g"),
                    `vehicule-particuliercarte-grise-${newRowCount}`
                );
            }

            if (element.hasAttribute("counter")) {
                element.setAttribute("counter", newRowCount);
            }

            if (element.hasAttribute("for")) {
                let value = element.getAttribute("for");
                value = value.replace(new RegExp(`-${rowCount}(?!\\d)`, "g"), `-${newRowCount}`);
                value = value.replace(new RegExp(`justificatif${rowCount}(?!\\d)`, "g"), `justificatif${newRowCount}`);
                element.setAttribute("for", value);
            }

            if (element.hasAttribute("onchange")) {
                let value = element.getAttribute("onchange");
                value = value.replace(new RegExp(`\\(${rowCount}\\)`, "g"), `(${newRowCount})`);
                value = value.replace(new RegExp(`-${rowCount}(?!\\d)`, "g"), `-${newRowCount}`);
                element.setAttribute("onchange", value);
            }

            if (element.hasAttribute("onclick")) {
                let value = element.getAttribute("onclick");
                value = value.replace(new RegExp(`\\(${rowCount}\\)`, "g"), `(${newRowCount})`);
                value = value.replace(new RegExp(`'${rowCount}'`, "g"), `'${newRowCount}'`);
                value = value.replace(new RegExp(`-${rowCount}(?!\\d)`, "g"), `-${newRowCount}`);
                element.setAttribute("onclick", value);
            }
        });

        const inputs = Array.from(newRowElement.querySelectorAll("input"));
        const selects = Array.from(newRowElement.querySelectorAll("select"));

        inputs.forEach(element => {
            if (element.type === "button") {
                return;
            }

            if (element.type === "number") {
                element.value = 0;
            } else {
                element.value = "";
            }

            $(element).removeData('pending-reset-total');
            $(element).removeData('pending-reset-lines');
            $(element).removeData('changed');
        });

        selects.forEach(element => {
            element.selectedIndex = 0;
        });

        const labelUploadJustif = newRowElement.querySelector(`#label-upload-justificatif-${newRowCount}`);
        if (labelUploadJustif) {
            labelUploadJustif.innerHTML = '<span style="color:red;"></span>';
        }

        const labelUploadGrise = newRowElement.querySelector(`#label-upload-carte_grise-${newRowCount}`);
        if (labelUploadGrise) {
            labelUploadGrise.innerHTML = '<span style="color:red;"></span>';
        }

        const errorJustif = newRowElement.querySelector(`#error-justificatif-${newRowCount}`);
        if (errorJustif) {
            errorJustif.innerHTML = '';
        }

        const errorSelectedFile = newRowElement.querySelector(`#error-selectedfile-${newRowCount}`);
        if (errorSelectedFile) {
            errorSelectedFile.innerHTML = '';
        }

        const errorSelectedFileGrise = newRowElement.querySelector(`#error-selectedfile-grise-${newRowCount}`);
        if (errorSelectedFileGrise) {
            errorSelectedFileGrise.innerHTML = '';
        }

        self.attachRowListeners(newRowElement);


        /* fiche 142 */
        const newNatureSelect = document.getElementById(`selectNature-${newRowCount}`);

    if (newNatureSelect) {
    let emptyOption = newNatureSelect.querySelector('option[value=""]');

    if (!emptyOption) {
        emptyOption = document.createElement("option");
        emptyOption.value = "";
        emptyOption.textContent = trans("please_make_choice");
        emptyOption.disabled = true;
        emptyOption.hidden = true;

        newNatureSelect.insertBefore(emptyOption, newNatureSelect.firstChild);
    }

    emptyOption.selected = true;
    newNatureSelect.value = "";
}

    /* Type de visite caché */
    const typeVisiteContainer = document.getElementById(`type-visite-container-${newRowCount}`);
    const typeVisiteSelect = document.getElementById(`type-visite-${newRowCount}`);

    if (typeVisiteContainer) {
        typeVisiteContainer.style.display = "none";
    }

    if (typeVisiteSelect) {
        typeVisiteSelect.value = "";
        typeVisiteSelect.innerHTML = "";
        typeVisiteSelect.removeAttribute("required");
    }

    /* PJ simple caché */
    const justificatifBlock = newRowElement.querySelector(`.classe_demande_justificatif${newRowCount}`);
    const justificatifInput = document.getElementById(`justificatif-${newRowCount}`);
    const selectedFile = document.getElementById(`selectedfile-${newRowCount}`);

    if (justificatifBlock) {
        justificatifBlock.style.display = "none";
    }

    if (justificatifInput) {
        justificatifInput.value = "";
        justificatifInput.removeAttribute("required");
    }

    if (selectedFile) {
        selectedFile.value = "";
        selectedFile.removeAttribute("required");
    }

    /* Véhicule / carte grise caché */
    const vehiculeBlocks = newRowElement.querySelectorAll(`.vehicule-particulier-${newRowCount}`);
    vehiculeBlocks.forEach((el) => {
        el.style.display = "none";
    });

    const carteGriseBlock = newRowElement.querySelector(`.vehicule-particuliercarte-grise-${newRowCount}`);
    const carteGriseInput = document.getElementById(`carte-grise-${newRowCount}`);
    const selectedFileGrise = document.getElementById(`selectedfilegrise-${newRowCount}`);

    if (carteGriseBlock) {
        carteGriseBlock.style.display = "none";
    }

    if (carteGriseInput) {
        carteGriseInput.value = "";
        carteGriseInput.removeAttribute("required");
    }

    if (selectedFileGrise) {
        selectedFileGrise.value = "";
        selectedFileGrise.removeAttribute("required");
    }

    /* Champs trajet non requis */
    const lieuDepart = document.getElementById(`lieu-depart-${newRowCount}`);
    const lieuArrivee = document.getElementById(`lieu-arrivee-${newRowCount}`);
    const distanceShown = document.getElementById(`distance-shown-${newRowCount}`);
    const chevaux = document.getElementById(`list-chevaux-${newRowCount}`);

    if (lieuDepart) {
        lieuDepart.value = "";
        lieuDepart.removeAttribute("required");
    }

    if (lieuArrivee) {
        lieuArrivee.value = "";
        lieuArrivee.removeAttribute("required");
    }

    if (distanceShown) {
        distanceShown.value = "";
        distanceShown.removeAttribute("required");
    }

    if (chevaux) {
        chevaux.value = "";
        chevaux.removeAttribute("required");
    }

    if (typeof window.toggleRibPatientBlock === "function") {
        window.toggleRibPatientBlock();
    }

        const newAccompnagnistElement = newRowElement.querySelector(".accompanist");
        
        
        let deleteRow = newRowElement.querySelector(".delete-row");

        if (deleteRow === null) {
            deleteRow = createElement("button", {
                class: "btn btn-danger delete-row",
                style: "margin-bottom: 24px;",
            });

            deleteRow.innerHTML = trans("delete_row");
            newAccompnagnistElement.before(deleteRow);
        }

        deleteRow.addEventListener("click", (e) => {
            e.preventDefault();
            newRow.remove();
        });
    });
  }

  listenForBeneficiaryCategory() {
    const beneficiaryCategories = [
      document.getElementById("patient_beneficiary_category"),
      document.getElementById("tier_beneficiary_category"),
    ];

    beneficiaryCategories.forEach((beneficiaryCategory) => {
      const societyName = document.querySelector(
        `.${beneficiaryCategory.id}-society-name`
      );
      const personName = document.querySelector(
        `.${beneficiaryCategory.id}-person-name`
      );
      beneficiaryCategory.addEventListener("change", () => {
        if (beneficiaryCategory.value === "entreprise") {
          societyName.style.display = "block";
          personName.style.display = "none";
        } else {
          societyName.style.display = "none";
          personName.style.display = "block";
        }
      });
    });
  }

    /* fiche 142 */
    listenForFileSelection(){
        //this.attachRowListeners(document);
    }

    async handleChangeAttachment(e){
    const fileInput = e.currentTarget;
    const rowCount = fileInput.id.split("-")[1];
    getFileInfo(rowCount, "selectedfile-", "justificatif-");
    validate_proof_files(`#justificatif-${rowCount}`, `#label-upload-justificatif-${rowCount}`, '#formSubmit', $(`#selectedfile-${rowCount}`).val(), 2000000);
    const files = fileInput.files;
    if (files.length === 0) {
      return;
    }

    await this.ocrFile(fileInput);
}

  async ocrFile(fileInput) {
    showLoading(trans("data_extraction_processing"));

    const file = fileInput.files[0];
    let files = [file];
    // formater en images si le fichier est un pdf
    if (file.type === "application/pdf") {
      files = await formatPdfToImage(URL.createObjectURL(file));
    }

    const langContainer = document.getElementById("lang");
    if (langContainer === null) {
      console.error(
        "L'élément qui contient la langue utilisée n'a pas été trouvé. Vous l'avez oublié ?"
      );
    }

    const formData = new FormData();
    files.forEach((file, index) => {
      formData.append("attachments[]", file);
    });
    formData.append(
      "lang",
      langContainer === null ? "fr" : langContainer.value
    );

    const response = await fetch(`/python-api/ocr/multiple`, {
      method: "POST",
      headers: {
        Accept: "application/json",
      },
      body: formData,
    });
    if (!response.ok) {
      hideLoading();
      alert(trans("data_extraction_error"));

      return;
    }

    const responseJson = await response.json();
    /**
     * @type {{"text": string}[]} ocrResult
     */
    const ocrResult = responseJson.result;
    // déléguer le traitement à un worker pour améliorer les performances
    const worker = new Worker(
      window.location.origin + "/assets/js/domain/demands/create/worker.js",
      {
        type: "module",
      }
    );
    worker.postMessage(ocrResult);
    worker.onmessage = function (e) {
      /**
       * @type {{dates: string[], prices: string[]}}
       */
      const results = e.data;
      const rowCount = fileInput.id.split("-")[1];
      const dateOfVisit = document.getElementById("datevisit-" + rowCount);
      const totalCost = document.getElementById("cout-" + rowCount);
      if (dateOfVisit !== null) {
        dateOfVisit.value = results.dates[0];
      }

      if (totalCost !== null) {
        let totalCostValue = 0;
        results.amounts.forEach((amount) => {
          // remove all money symbols
          amount = amount.replace(/[$£€]/g, "");
          const currentAmount = parseFloat(amount);
          if (currentAmount > totalCostValue) {
            totalCostValue = currentAmount;
          }
        });

        totalCost.value = totalCostValue;
      }
      hideLoading();
    };
  }

  handleFormSubmition() {
    const formButton = document.querySelector("#formSubmit");
    formButton.addEventListener("click", this.handleSubmit.bind(this));
  }

  /**
   * 
   * @param {Event} e 
   */
  async handleSubmit(e){
    e.preventDefault();
    if (typeof window.toggleRibPatientBlock === "function") {
        window.toggleRibPatientBlock();
    }
    const clientSideValidated = this.validateClientSide();
    if (!clientSideValidated) {
      return;
    }
    await this.submit();
  }


  /* fiche 170 */
  isRibHiddenByNature() {
    if (typeof window.isRibHiddenByNature === "function") {
      return window.isRibHiddenByNature();
    }

    const patientHidden =
      document.getElementById("bloc-rib-patient") &&
      window.getComputedStyle(document.getElementById("bloc-rib-patient")).display === "none";

    const tierHidden =
      document.getElementById("bloc-rib-tier") &&
      window.getComputedStyle(document.getElementById("bloc-rib-tier")).display === "none";

    return patientHidden && tierHidden;
  }


  validateClientSide() {
    var coutZero = false;
    var insertedCout = true;
    $(".demande-cout").each(function () {
      var valueCoutDemande = validate_standart(
        "error-demande-cout-" + $(this).attr("counter"),
        "cout-" + $(this).attr("counter")
      );
      if (valueCoutDemande == false) {
        insertedCout = false;
      }
      if (parseFloat($(this).val()) == 0) {
        coutZero = true;
      }
    });
    var insertednomP = validate_standart("error-nomP", "nomP");
    var insertedprenomP = validate_standart("error-prenomP", "prenomP");
    /* fiche 142 */
    const hasTotalJustificatif = (typeof hasTotalProof === "function") && hasTotalProof();

    var insertedNature = true;
    $(".nature-depense").each(function () {
      var valueNature = validate_standart(
        "error-nature-depense-" + $(this).attr("counter"),
        "selectNature-" + $(this).attr("counter")
      );
      if (valueNature == false) {
        insertedNature = false;
      }
    });
    var insertedDatevisite = true;
    $(".date-visite").each(function () {
      var counter = $(this).attr("counter");
      var singleDateValue = validate_standart(
        "error-datevisit-" + counter,
        "datevisit-" + counter
      );

      // Vérifie également les dates multiples dans "all-dates"
      var allDatesValue = $("#all-dates-" + counter).val();
      if (!singleDateValue && (!allDatesValue || allDatesValue.trim() === "")) {
        insertedDatevisite = false;
      }

      // Traite et valide chaque date dans "all-dates"
      if (allDatesValue && allDatesValue.trim() !== "") {
        var dates = allDatesValue.split(",").map((date) => date.trim());
        dates.forEach(function (date) {
          if (!date) {
            insertedDatevisite = false;
            console.error("Une des dates est vide ou invalide !");
          }
        });
      }
    });

    if (coutZero == true) {
      $("#error-cout").html(
        `<span style='color:red!important;'>${trans('cout_zero')}</span>`
      );
      alert(trans('cout_zero'));
      return false;
    }
    
    var insertedselectedfile = true;
    /* fiche 142 */
    if (!hasTotalJustificatif && document.querySelector(".selectedfile-input") !== null) {
      $(".selectedfile-input").each(function () {
        var divJust = document.querySelector(
          ".classe_demande_justificatif" + $(this).attr("counter")
        );

        if (!divJust) {
          return;
        }

        var computedStyleJust = window.getComputedStyle(divJust);
        if (computedStyleJust.display !== "none") {
          if (
            document
              .getElementById("selectedfile-" + $(this).attr("counter"))
              .hasAttribute("required")
          ) {
            var valueselectedfilee = validate_standart(
              "error-selectedfile-" + $(this).attr("counter"),
              "selectedfile-" + $(this).attr("counter")
            );
            if (valueselectedfilee == false) {
              insertedselectedfile = false;
            }
          }
        }
      });
    }

    /* fiche 142 */
    var insertedselectedfilegrise = true;
    var insertedchevaux = true;
    var inserteddepart = true;
    var insertedarrivee = true;
    var inserteddistance = true;
    var inputGrise = document.querySelector(".selectedfile-grise-input");

    if (inputGrise !== null) {
      $(".selectedfile-grise-input").each(function () {
        var counter = $(this).attr("counter");
        var divGrise = document.querySelector(
          ".vehicule-particuliercarte-grise-" + counter
        );

        if (!divGrise) {
          return;
        }

        var computedStyleGrise = window.getComputedStyle(divGrise);

        if (computedStyleGrise.display !== "none") {
          if (
            !hasTotalJustificatif &&
            document
              .getElementById("selectedfilegrise-" + counter)
              .hasAttribute("required")
          ) {
            var valueselectedfileegrise = validate_standart(
              "error-selectedfile-grise-" + counter,
              "selectedfilegrise-" + counter
            );
            if (valueselectedfileegrise == false) {
              insertedselectedfilegrise = false;
            }
          }

          var valueinserteddepart = validate_standart(
            "error-lieu-depart-" + counter,
            "lieu-depart-" + counter
          );
          if (valueinserteddepart == false) {
            inserteddepart = false;
          }

          var valueinsertedarrivee = validate_standart(
            "error-lieu-arrivee-" + counter,
            "lieu-arrivee-" + counter
          );
          if (valueinsertedarrivee == false) {
            insertedarrivee = false;
          }
        }
      });
    }
    if (
      insertedNature == false ||
      insertedDatevisite == false ||
      insertedselectedfile == false ||
      insertedselectedfilegrise == false ||
      insertedchevaux == false ||
      insertedarrivee == false ||
      inserteddepart == false ||
      inserteddistance == false ||
      insertedprenomP == false ||
      insertednomP == false
    ) {
      alert(`${trans('invalid_champ')}`);
      return false;
    }
    var type_paiement = document.getElementsByName("paiement-destination");
    var valeur_choisie = "PATIENT";
    /* fiche 170 */
    const ribHiddenByNature =
      this.isRibHiddenByNature() ||
      document.getElementById("rib-hidden-by-nature")?.value === "1";

      console.log("ribHiddenByNature =", ribHiddenByNature);
      console.log("hidden value =", document.getElementById("rib-hidden-by-nature")?.value);

    var resu3 = false;
    for (let i = 0; i < type_paiement.length; i++) {
      if (type_paiement[i].checked) {
        valeur_choisie = type_paiement[i].value;
        resu3 = true;
        break;
      }
    }

    if (resu3 == false) {
      $("#error-paiement-destination").html(
        `<span style='color:red!important;'>${trans('please_choose_an_option')}</span>`
      );
      return false;
    }

    var resu = false;
    var resu1 = false;
    var resu2 = false;
    var resuPays = false;
    var resuVille = false;
    var resuRue = false;
    var resuCodepostal = false;
    var resuNamebank = false;
    var resuRib = true;
    var resunomTier = true;
    var condition_gene = validate_condition_generale(
      "error-condition",
      "condition_generale"
    );
    
    /* fiche 170 */
    if (valeur_choisie == "PATIENT") {
      resu = validate_email("email-patient", "error-email-patient");
      resu2 = validate_telephone_patient("telephone-patient", "error-telephone-patient");
      resuPays = validate_standart("error-pays-patient", "paysPaiementPatient");
      resuVille = validate_standart("error-ville-patient", "villePaiementPatient");
      resuCodepostal = validate_standart("error-codepostal-patient", "codepostalPaiementPatient");
      resuRue = validate_standart("error-rue-patient", "ruePaiementPatient");

      if (!ribHiddenByNature) {
        resu1 = validate_rib(
          "input-rib-paiement-patient",
          "error-rib-patient",
          "rib-hidden-value-patient"
        );

        resuNamebank = validate_standart(
          "error-name_bankPaiementPatient",
          "name_bankPaiementPatient"
        );

        if (
          $("#new-rib-patient").prop("checked") &&
          $("#selectedfileRib").is(":visible") &&
          $("#selectedfileRib").attr("required")
        ) {
          resuRib = validate_standart("error-selectedfileRib", "selectedfileRib");
        } else {
          resuRib = true;
        }
      } else {
        resu1 = true;
        resuNamebank = true;
        resuRib = true;
      }
    } else {
      resu = validate_email("email-tier", "error-email-tier");
      resu2 = validate_telephone_tier("telephone-tier", "error-telephone-tier");
      resuPays = validate_standart("error-pays-tier", "paysPaiementTier");
      resuVille = validate_standart("error-ville-tier", "villePaiementTier");
      resuCodepostal = validate_standart("error-codepostal-tier", "codepostalPaiementTier");
      resuRue = validate_standart("error-rue-tier", "ruePaiementTier");
      //resunomTier = validate_standart("error-nomTier", "nomTier");
      resunomTier = true;

      const selectTierValue = $("#ListnoTier").val();
      const beneficiaryCategory = $("#tier_beneficiary_category").val();

      if (selectTierValue === "0") {
        if (beneficiaryCategory === "entreprise") {
          resunomTier = validate_standart("error-nomTier", "tierCompanyName");
        } else if (beneficiaryCategory === "personne") {
          const resuTierFirstName = validate_standart("error-nomTier", "tierFirstName");
          const resuTierName = validate_standart("error-nomTier", "tierName");

          resunomTier = resuTierFirstName && resuTierName;
        }
      }else {
        resunomTier = true;
      }

      if (!ribHiddenByNature) {
        resu1 = validate_rib_tier(
          "input-rib-paiement-tier",
          "error-rib-tier",
          "rib-hidden-value-tier"
        );

        resuNamebank = validate_standart(
          "error-name_bankPaiementTier",
          "name_bankPaiementTier"
        );

        if ($("#new-rib-tier").prop("checked")) {
          if (
            $("#selectedfileRibtier").length &&
            $("#selectedfileRibtier").is(":visible") &&
            $("#selectedfileRibtier").attr("required")
          ) {
            resuRib = validate_standart(
              "error-selectedfileRibtier",
              "selectedfileRibtier"
            );
          } else {
            resuRib = true;
          }
        } else {
          resuRib = true;
        }
      } else {
        resu1 = true;
        resuNamebank = true;
        resuRib = true;
      }
    }
    //alert (resu +','+resu1+','+resu2);
    /* fiche 145 */
    //var resu4 = validationBic();
    console.table({
        email: resu,
        ribTier: resu1,
        telephoneTier: resu2,
        nomTier: resunomTier,
        paysTier: resuPays,
        villeTier: resuVille,
        codePostalTier: resuCodepostal,
        rueTier: resuRue,
        nomBanqueTier: resuNamebank,
        fichierRibTier: resuRib,
        conditionGenerale: condition_gene
      });
    if (
      (resu == false &&
        resu1 == false &&
        resu2 == false &&
        //resu4 == false &&
        resunomTier == false &&
        resuPays == false &&
        resuVille == false &&
        resuCodepostal == false &&
        resuRue == false &&
        resuNamebank == false &&
        resunomTier == false &&
        resuRib == false &&
        condition_gene == false) ||
      resu == false ||
      resu1 == false ||
      resu2 == false ||
      //resu4 == false ||
      resunomTier == false ||
      resuPays == false ||
      resuVille == false ||
      resuCodepostal == false ||
      resuRue == false ||
      resuNamebank == false ||
      resunomTier == false ||
      resuRib == false ||
      condition_gene == false
    ) {
      alert(`${trans('invalid_champ')}`);

      return false;
    } else {
      var text =
        `${trans('swal_msg_proof_title')}` +
        " " +
        `${trans('swal_msg_proof_content')}`;

      return confirm(text);
    }
  }

  validateTypeVisiteRequired() {
    let isValid = true;

    document.querySelectorAll('.nature-depense').forEach((natureSelect) => {
        const cnt = natureSelect.getAttribute('counter');

        if (!cnt || !natureSelect.value) {
            return;
        }

        const selectedOption = natureSelect.options[natureSelect.selectedIndex];
        const useTypeVisite = selectedOption.getAttribute('data-usetype-visite');

        const typeVisiteContainer = document.getElementById(`type-visite-container-${cnt}`);
        const typeVisiteSelect = document.getElementById(`type-visite-${cnt}`);
        const errorTypeVisite = document.getElementById(`error-type-visite-${cnt}`);

        if (parseInt(useTypeVisite, 10) === 1) {
            if (typeVisiteContainer) {
                typeVisiteContainer.style.display = 'block';
            }

            if (typeVisiteSelect) {
                typeVisiteSelect.setAttribute('required', 'required');
            }

            if (!typeVisiteSelect || typeVisiteSelect.value === '') {
                isValid = false;

                if (errorTypeVisite) {
                    errorTypeVisite.innerHTML = '<span style="color:red;">Veuillez choisir le type de visite.</span>';
                }
            } else {
                if (errorTypeVisite) {
                    errorTypeVisite.innerHTML = '';
                }
            }
        } else {
            if (typeVisiteSelect) {
                typeVisiteSelect.value = '';
                typeVisiteSelect.removeAttribute('required');
            }

            if (typeVisiteContainer) {
                typeVisiteContainer.style.display = 'none';
            }

            if (errorTypeVisite) {
                errorTypeVisite.innerHTML = '';
            }
        }
    });

    return isValid;
  } 

  async submit(){
    if (!this.validateTypeVisiteRequired()) {
        alert(`${trans('invalid_champ')}`);
        return;
    }
    const fields = [
      ...document.querySelectorAll("input"),
      ...document.querySelectorAll("select")
    ];
    const data = new FormData();
    /* fiche 170 */
    for (const field of fields) {
      if (!field.name || field.disabled) {
        continue;
      }

      if (field.type === "file") {
        if (field.files[0]) {
          data.append(field.name, field.files[0]);
        }
        continue;
      } else if (field.type === "radio" && !field.checked) {
        continue;
      } else if (field.type === "checkbox") {
        data.append(field.name, field.checked);
        continue;
      }

      data.append(field.name, field.value);
    }

    const response = await fetch("/home/form", {
        method: "POST",
        body: data
    });
    if(!response.ok){
      // supprimer tous les elements d'erreur
      document.querySelectorAll(".field-error").forEach(errorElement => {
        errorElement.remove();
      })

      /**
       * @type {{success: boolean, errors: {}}}
       */
      let result = null;

      try {
        result = await response.json();
      } catch (error) {
        const htmlError = await response.text().catch(() => "");
        console.error("Erreur serveur non JSON :", htmlError);
        alert("Erreur serveur lors de l'enregistrement de la demande. Vérifie le contrôleur ou les logs PHP.");
        return;
      }

      const errors = result.errors;
      Object.keys(errors).forEach(name => {        
        const field = document.querySelector(`[name="${name}"]`);
        if(field){
          let errorElement = document.querySelector(field.id + "-error");
          if(errors[name] && errorElement === null){
            errorElement = createElement("div", {
              id: field.id + "-error",
              class: "field-error",
              style: "color: red"
            });
            errorElement.textContent = errors[name];

            const isRibFileField = field.name === "nouveau-ribUpload";
            if(isRibFileField){
               const paymentDestination = data.get("paiement-destination");
              const ribFileField = document.getElementById(`div-rib-to-dropbox-${paymentDestination.toLowerCase()}`);
              ribFileField.appendChild(errorElement);
              return;
            }else if(field.name.includes("cout")){
              let inputGroup = field.closest(".input-group");
              inputGroup.insertAdjacentElement("afterend", errorElement);
              //field.parentElement.appendChild(errorElement);
              return;
            }else if(field.name.includes("nouveau_justificatifTotal")){
              document.getElementById("nouveau_justificatifTotal").after(errorElement)
              return;
            }else if(field.name.includes("nature")){
              field.insertAdjacentElement("afterend", errorElement);
              //field.parentElement.appendChild(errorElement);
              return;
            }else if(field.name.includes("type_visite")){
              const counter = field.getAttribute("counter");
              const customError = document.getElementById(`error-type-visite-${counter}`);

              if (customError) {
                customError.innerHTML = errors[name];
                return;
              }

              field.insertAdjacentElement("afterend", errorElement);
              return;
            }

            field.parentNode.appendChild(errorElement);
          }else if(errors[name]){
            errorElement.textContent = "";
            errorElement.textContent = errors[name];
          }
        }
      });

      return;
    }    
    document.location.href = "/home/confirmation";
  }


  /* fiche 145 */
    listenForFileSelectionrib() {
      console.log('ato');
      const bindInputs = (selector, type) => {
        document.querySelectorAll(selector).forEach((fileInput) => {
          // évite de binder plusieurs fois le même input
          if (fileInput.dataset.listenerRibAttached === "true") {
            return;
          }

          fileInput.dataset.listenerRibAttached = "true";

          fileInput.addEventListener("change", async () => {
            const files = fileInput.files;

            if (!files || files.length === 0) {
              return;
            }

            // getFileInfo(...) est déjà appelé par le onchange dans le HTML
            await this.ocrFileRib(fileInput, type);
          });
        });
      };

      bindInputs(".rib-to-dropbox-patient", "patient");
      bindInputs(".rib-to-dropbox-tier", "tier");
    }

    getTrailingIndexFromInput(fileInput) {
      const match = (fileInput?.id || "").match(/-(\d+)$/);
      return match ? match[1] : "";
    }

    updateSelectWithSymbole(symboleRIB, selectElement) {
      console.log("Symbole RIB reçu :", symboleRIB);

      if (Array.isArray(symboleRIB)) {
        symboleRIB = symboleRIB[0] || "";
      }

      if (!symboleRIB || typeof symboleRIB !== "string") {
        console.warn("Symbole RIB invalide :", symboleRIB);
        return;
      }

      symboleRIB = symboleRIB.trim();

      const $select = $(selectElement);

      if ($select.length === 0) {
        console.warn("Select introuvable");
        return;
      }

      const $option = $select.find("option").filter(function () {
        return (
          $(this).text().trim() === symboleRIB ||
          String($(this).val()).trim() === symboleRIB
        );
      });

      if ($option.length) {
        console.log("Option trouvée :", $option.val());
        $select.val($option.val()).trigger("change");
      } else {
        console.warn(
          "Aucune option trouvée pour le symbole RIB dans",
          $select.attr("id")
        );
      }
    }

    fillRibFields(results, fileInput, type) {
      const rowCount = this.getTrailingIndexFromInput(fileInput);

      let codePaysElement = null;
      let ribElement = null;
      let bicElement = null;

      if (type === "patient") {
        codePaysElement =
          document.getElementById("id_code_pays") ||
          (rowCount ? document.getElementById("id_code_pays" + rowCount) : null);

        ribElement =
          document.getElementById("input-rib-paiement-patient") ||
          (rowCount ? document.getElementById("input-rib-paiement-patient" + rowCount) : null);

        bicElement =
          document.getElementById("bicPaiementPatient") ||
          (rowCount ? document.getElementById("bicPaiementPatient" + rowCount) : null);
      }

      if (type === "tier") {
        codePaysElement =
          document.getElementById("id_code_pays_tier") ||
          (rowCount ? document.getElementById("id_code_pays_tier" + rowCount) : null);

        ribElement =
          document.getElementById("input-rib-paiement-tier") ||
          (rowCount ? document.getElementById("input-rib-paiement-tier" + rowCount) : null);

        bicElement =
          document.getElementById("bicPaiementTier") ||
          (rowCount ? document.getElementById("bicPaiementTier" + rowCount) : null);
      }

      if (codePaysElement && results.codepays && results.codepays.length > 0) {
        this.updateSelectWithSymbole(results.codepays, codePaysElement);
      }

      if (ribElement && results.rib && results.rib.length > 0) {
        ribElement.value = results.rib[0];
        if (type === "tier") {
            syncRibTierHidden();
          } else {
            syncRibPatientHidden();
          }
        ribElement.dispatchEvent(new Event("input", { bubbles: true }));
        ribElement.dispatchEvent(new Event("change", { bubbles: true }));
      }

      if (bicElement && results.bic && results.bic.length > 0) {
        bicElement.value = results.bic[0];
        bicElement.dispatchEvent(new Event("input", { bubbles: true }));
        bicElement.dispatchEvent(new Event("change", { bubbles: true }));
      }
    }

    forceHideLoading() {
      try {
        if (typeof hideLoading === "function") {
          hideLoading();
        }
      } catch (e) {
        console.warn("hideLoading a échoué :", e);
      }

      // supprime tous les backdrops restants
      document.querySelectorAll(".modal-backdrop").forEach((el) => el.remove());

      // nettoie l'état du body
      document.body.classList.remove("modal-open");
      document.body.style.removeProperty("padding-right");
      document.body.style.removeProperty("overflow");

      // ferme aussi les modals restés visibles
      document.querySelectorAll(".modal").forEach((modal) => {
        modal.classList.remove("in", "show");
        modal.style.display = "none";
        modal.setAttribute("aria-hidden", "true");
      });
    }

    async ocrFileRib(fileInput, type = "patient") {
      let worker = null;

      try {
        // nettoie d'abord un éventuel ancien backdrop
        this.forceHideLoading();
        showLoading(trans("data_extraction_processing"));

        const file = fileInput.files[0];
        let files = [file];

        if (file.type === "application/pdf") {
          files = await formatPdfToImage(URL.createObjectURL(file));
        }

        const langContainer = document.getElementById("lang");
        if (langContainer === null) {
          console.error("L'élément qui contient la langue utilisée n'a pas été trouvé.");
        }

        const formData = new FormData();
        files.forEach((currentFile) => {
          formData.append("attachments[]", currentFile);
        });

        formData.append(
          "lang",
          langContainer === null ? "fr" : langContainer.value
        );

        const response = await fetch(`/python-api/ocr/multiple`, {
          method: "POST",
          headers: {
            Accept: "application/json",
          },
          body: formData,
        });

        if (!response.ok) {
          alert(trans("data_extraction_error"));
          return;
        }

        const responseJson = await response.json();
        const ocrResult = responseJson.result;

        console.log(
          "OCR brut envoyé au worker :",
          ocrResult,
          Array.isArray(ocrResult),
          typeof ocrResult
        );

        worker = new Worker(
          window.location.origin + "/assets/js/domain/demands/create/worker-rib.js",
          {
            type: "module",
          }
        );

        const results = await new Promise((resolve, reject) => {
          worker.onmessage = (e) => resolve(e.data || {});
          worker.onerror = (error) => reject(error);
          worker.postMessage(ocrResult);
        });

        console.log("Résultats OCR RIB :", results);

        this.fillRibFields(results, fileInput, type);
      } catch (error) {
          console.error("Erreur Worker OCR RIB :", error);
          alert(trans("data_extraction_error"));
      } finally {
        if (worker) {
          worker.terminate();
        }

        this.forceHideLoading();
      }
    }
}
                