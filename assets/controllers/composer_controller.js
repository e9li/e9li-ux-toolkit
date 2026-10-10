import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["input"];
    static values = { submit: { type: String, default: "mod-enter" } };

    keydown(event) {
        const mod = event.metaKey || event.ctrlKey;
        const shouldSubmit = this.submitValue === "enter"
            ? event.key === "Enter" && !event.shiftKey
            : event.key === "Enter" && mod;
        if (!shouldSubmit) return;
        event.preventDefault();
        this.element.closest("form")?.requestSubmit();
    }
}
