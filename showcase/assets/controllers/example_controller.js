import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["source", "copy"];

    disconnect() {
        clearTimeout(this.reset);
    }

    async copy() {
        try {
            await navigator.clipboard.writeText(this.sourceTarget.textContent);
            this.copyTarget.textContent = "Copied";
        } catch {
            this.copyTarget.textContent = "Copy failed";
        }
        clearTimeout(this.reset);
        this.reset = window.setTimeout(() => {
            this.copyTarget.textContent = "Copy";
        }, 1500);
    }
}
