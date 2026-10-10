import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static values = { text: String };
    static targets = ["label"];

    async copy() {
        await navigator.clipboard.writeText(this.textValue);
        if (!this.hasLabelTarget) return;
        const original = this.labelTarget.textContent;
        this.labelTarget.textContent = "Copied";
        window.setTimeout(() => { this.labelTarget.textContent = original; }, 1200);
    }
}
