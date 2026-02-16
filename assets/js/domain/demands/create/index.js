import { handleRedirectionByEnv } from "../../../common/utils/func.js";
import DemandFormStep2 from "./DemandFormStep2.js";

window.addEventListener("DOMContentLoaded", ()=>{
    handleRedirectionByEnv();
    new DemandFormStep2();
})