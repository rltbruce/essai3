import { searchIbanRibAndBicFromOcrResult } from "../../../common/utils/search.js";

self.onmessage = function(e) {
  const data = e.data;
  const results = searchIbanRibAndBicFromOcrResult(data);
  self.postMessage(results);
};
