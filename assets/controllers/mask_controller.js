import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static values = { kind: String };

    connect() { this.format(); }

    format() {
        const input = this.element;
        if (this.kindValue === "money") {
            const cleaned = input.value.replace(/[^\d.,]/g, "").replace(",", ".");
            const [whole, fraction] = cleaned.split(".");
            input.value = fraction === undefined ? whole : `${whole}.${fraction.slice(0, 2)}`;
            return;
        }
        const keep = input.value.replace(/[^\d+]/g, "");
        input.value = keep.startsWith("+") ? `+${keep.slice(1).replace(/\+/g, "")}` : keep;
    }
}
