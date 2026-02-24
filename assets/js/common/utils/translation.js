export function trans(key) {
    const translationsElement = document.getElementById("translations");
    if(translationsElement === null) {
        console.error("translations element not found. Please create a hidden input with id 'translations' and value '<?= htmlspecialchars(json_encode($LANG->language), ENT_QUOTES, 'UTF-8') ?>' in your view.");
        return key;
    }
    const translations = JSON.parse(translationsElement.value);
    return translations[key]["title"];
}