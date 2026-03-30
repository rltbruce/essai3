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

/* fiche 145 */
export function searchIbanRibAndBicFromOcrResult(data) {
  let rawText = "";

  if (Array.isArray(data)) {
    rawText = data.map((item) => item?.text || "").join(" ");
  } else if (typeof data === "string") {
    rawText = data;
  } else if (data && typeof data === "object" && typeof data.text === "string") {
    rawText = data.text;
  } else if (data && typeof data === "object" && Array.isArray(data.result)) {
    rawText = data.result.map((item) => item?.text || "").join(" ");
  } else if (data && typeof data === "object") {
    rawText = Object.values(data)
      .map((value) => {
        if (typeof value === "string") return value;
        if (value && typeof value === "object" && typeof value.text === "string") {
          return value.text;
        }
        return "";
      })
      .join(" ");
  }

  rawText = String(rawText || "").toUpperCase();

  const normalizedText = rawText.replace(/\s+/g, " ");
  const compactText = rawText.replace(/[\s\r\n-]/g, "");

  // IBAN
  const iban_regex = /\b[A-Z]{2}\d{2}[A-Z0-9]{10,30}\b/g;

  // BIC strict : 4 lettres banque + 2 lettres pays + 2 alnum + optionnel 3 alnum
  const bic_general_regex = /\b[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}(?:[A-Z0-9]{3})?\b/g;

  // Recherche prioritaire après les libellés BIC / SWIFT
  const bic_context_regex =
    /\b(?:BIC|SWIFT|CODE\s+SWIFT|BIC\/SWIFT)\s*[:\-]?\s*([A-Z]{4}[A-Z]{2}[A-Z0-9]{2}(?:[A-Z0-9]{3})?)\b/g;

  let results = { iban: [], codepays: [], rib: [], bic: [] };

  // IBAN
  const foundIban = compactText.match(iban_regex);
  if (foundIban) {
    const uniqueIbans = [...new Set(foundIban)];
    results.iban.push(...uniqueIbans);

    uniqueIbans.forEach((iban) => {
      results.codepays.push(iban.slice(0, 2));
      results.rib.push(iban.slice(2));
    });
  }

  // BIC
  const bicBlacklist = new Set([
    "BANCAIRE",
    "BICBANCAIRE",
    "DOMICILE",
    "DOMICILIATION",
    "IDENTITE",
    "TITULAIRE",
    "BENEFICIAIRE",
  ]);

  let bicMatches = [];

  // 1) priorité au BIC trouvé après "BIC" ou "SWIFT"
  const contextMatches = [...normalizedText.matchAll(bic_context_regex)].map((m) => m[1]);
  bicMatches.push(...contextMatches);

  // 2) secours si rien trouvé par contexte
  if (bicMatches.length === 0) {
    const generalMatches = normalizedText.match(bic_general_regex) || [];
    bicMatches.push(...generalMatches);
  }

  // nettoyage des faux positifs
  bicMatches = bicMatches.filter((bic) => {
    if (!bic) return false;
    if (bicBlacklist.has(bic)) return false;

    // on évite les mots 100% alphabétiques français suspects en 8 caractères
    if (/^[A-Z]{8}$/.test(bic) && bic.endsWith("AIRE")) return false;

    return true;
  });

  results.bic = [...new Set(bicMatches)];
  results.codepays = [...new Set(results.codepays)];
  results.rib = [...new Set(results.rib)];

  return results;
}
