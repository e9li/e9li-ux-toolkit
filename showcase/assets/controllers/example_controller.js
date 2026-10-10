import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["source", "copy"];

    toggle() {
        this.sourceTarget.hidden = !this.sourceTarget.hidden;
    }

    async copy() {
        const text = this.sourceTarget.innerText.trim();
        try {
            await navigator.clipboard.writeText(text);
            this.copyTarget.textContent = "Copied";
        } catch (error) {
            this.copyTarget.textContent = "Copy failed";
        }
        window.setTimeout(() => {
            this.copyTarget.textContent = "Copy";
        }, 1500);
    }
}
