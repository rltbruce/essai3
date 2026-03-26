export default class Payment {
    constructor(){
        this.#appendDateFitler();
    }

    #appendDateFitler(){
        const dateFilter = document.querySelector(".date-filter");
        if (!dateFilter) {
            console.error("Date filter not found");
            return;
        }

        const creationDate = document.getElementById("creation_date");
        if(creationDate === null){
            return;
        }
        creationDate.addEventListener("change", () => {
            const url = new URL(window.location.href);
            url.searchParams.set("date", creationDate.value);
            window.location.href = url;
        })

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
}