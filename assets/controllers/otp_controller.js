import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["digit", "hidden"];

    input(event) {
        const field = event.target;
        field.value = field.value.replace(/\D/g, "").slice(-1);
        const index = this.digitTargets.indexOf(field);
        if (field.value && this.digitTargets[index + 1]) this.digitTargets[index + 1].focus();
        this.sync();
    }

    keydown(event) {
        const index = this.digitTargets.indexOf(event.target);
        if (event.key === "Backspace" && !event.target.value && index > 0) this.digitTargets[index - 1].focus();
    }

    paste(event) {
        event.preventDefault();
        const text = (event.clipboardData.getData("text") || "").replace(/\D/g, "").slice(0, this.digitTargets.length);
        this.digitTargets.forEach((field, index) => { field.value = text[index] || ""; });
        this.sync();
    }

    sync() {
        this.hiddenTarget.value = this.digitTargets.map((field) => field.value).join("");
        this.hiddenTarget.dispatchEvent(new Event("change", { bubbles: true }));
    }
}
