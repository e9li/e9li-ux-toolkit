import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static values = { kind: String, grouping: Boolean };

    connect() {
        // The server already formatted the amount for the current locale.
        if (this.kindValue !== "money") this.format();
    }

    format() {
        const input = this.element;
        if (this.kindValue === "money") {
            // A comma can be a thousands separator. Leave grouped input, signs,
            // precision and validation to the form's localized transformer.
            if (!this.groupingValue && /^[+-]?\d*,\d+$/.test(input.value)) {
                input.value = input.value.replace(",", ".");
            }
            return;
        }
        const keep = input.value.replace(/[^\d+]/g, "");
        input.value = keep.startsWith("+") ? `+${keep.slice(1).replace(/\+/g, "")}` : keep;
    }
}
