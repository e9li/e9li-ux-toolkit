import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["panel", "button"];
    static values = { open: Boolean };

    connect() { this.render(); }

    toggle() {
        this.openValue = !this.openValue;
        this.render();
    }

    render() {
        if (this.hasPanelTarget) this.panelTarget.hidden = !this.openValue;
        if (this.hasButtonTarget) this.buttonTarget.setAttribute("aria-expanded", this.openValue ? "true" : "false");
    }
}
