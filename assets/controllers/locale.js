// Symfony locales can use underscores; Intl requires a BCP 47 language tag.
export function intlLocale(locale) {
    try {
        return Intl.getCanonicalLocales((locale || document.documentElement.lang || "en").replaceAll("_", "-"))[0];
    } catch {
        return "en";
    }
}
