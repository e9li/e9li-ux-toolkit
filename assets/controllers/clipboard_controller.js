import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static values = { text: String };
    static targets = ["label"];

    disconnect() {
        window.clearTimeout(this.timer);
        if (this.hasLabelTarget && this.original !== undefined) this.labelTarget.textContent = this.original;
    }

    async copy() {
        let message;
        try {
            await navigator.clipboard.writeText(this.textValue);
            message = this.element.dataset.copied || "Copied";
        } catch {
            message = this.element.dataset.copyFailed || "Copy failed";
        }
        if (!this.hasLabelTarget) return;
        window.clearTimeout(this.timer);
        this.original ??= this.labelTarget.textContent;
        this.labelTarget.textContent = message;
        this.timer = window.setTimeout(() => {
            if (this.hasLabelTarget) this.labelTarget.textContent = this.original;
        }, 1200);
    }
}
