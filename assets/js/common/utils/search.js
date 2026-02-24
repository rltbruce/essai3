export function searchDatesAndPricesFromOcrResult(data) {
  const dateRegex = /\b(\d{4}[/-]\d{2}[/-]\d{2}|\d{2}[/-]\d{2}[/-]\d{4}|\d{2}[/-]\d{2}[/-]\d{2})\b/g;
  const priceRegex = /[$€£]\s?\d+(?:\.\d{2})?|\d+(?:,\d{2})?\s?[€$£]/g;

  let results = { dates: [], amounts: [] };

  const dataText = data.reduce((prev, item) => {
    const foundDates = item.text.match(dateRegex);
    if (foundDates) results.dates.push(...foundDates);

    return prev + item.text;
  }, "")

  const foundPrice = dataText.match(priceRegex);
  if (foundPrice) results.amounts.push(...foundPrice);

  return results;
}
