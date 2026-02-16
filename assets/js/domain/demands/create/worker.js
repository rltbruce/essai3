import { searchDatesAndPricesFromOcrResult } from "../../../common/utils/search.js";

self.onmessage = function(e) {
  const data = e.data;
  const results = searchDatesAndPricesFromOcrResult(data);
  self.postMessage(results);
};
