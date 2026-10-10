import { Controller } from "@hotwired/stimulus";
import { place } from "./position.js";

export default class extends Controller {
    static targets = ["input", "panel", "option", "label", "empty"];
    static values = { placeholder: String };

    connect() {
        this.panelTarget.addEventListener("toggle", () => {
            if (this.panelTarget.matches(":popover-open")) {
                place(this.panelTarget, this.element, "bottom", "start", true, 4);
                this.inputTarget.focus();
            }
        });
    }

    toggle(event) {
        event.preventDefault();
        this.panelTarget.togglePopover();
    }

    filter() {
        const query = this.inputTarget.value.trim().toLowerCase();
        let visible = 0;
        this.optionTargets.forEach((option) => {
            const match = option.dataset.label.toLowerCase().includes(query);
            option.hidden = !match;
            if (match) visible += 1;
        });
        if (this.hasEmptyTarget) this.emptyTarget.hidden = visible !== 0;
    }

    choose(event) {
        const option = event.currentTarget;
        this.element.querySelector("[data-search-value]").value = option.dataset.value;
        if (this.hasLabelTarget) this.labelTarget.textContent = option.dataset.label;
        this.panelTarget.hidePopover();
        this.element.dispatchEvent(new Event("change", { bubbles: true }));
    }
}
