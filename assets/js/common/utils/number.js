export function parsePercentToFloat(percentValue) {
    return parseFloat(percentValue.replace("%", "").replace(",", "."));
}