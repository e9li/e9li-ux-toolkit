import { Controller } from "@hotwired/stimulus";
import { place } from "./position.js";

export default class extends Controller {
    static targets = ["input", "panel", "option", "label", "empty", "trigger"];

    connect() {
        this.onToggle = () => {
            const open = this.panelTarget.matches(":popover-open");
            this.trigger.setAttribute("aria-expanded", String(open));
            if (open) {
                this.inputTarget.value = "";
                this.filter();
                place(this.panelTarget, this.element, "bottom", "start", true, 4);
                this.inputTarget.focus();
            }
        };
        this.panelTarget.addEventListener("toggle", this.onToggle);
    }

    disconnect() { this.panelTarget.removeEventListener("toggle", this.onToggle); }

    get trigger() { return this.hasTriggerTarget ? this.triggerTarget : this.element.querySelector("button"); }

    toggle(event) {
        event.preventDefault();
        this.panelTarget.togglePopover();
    }

    filter() {
        this.highlight(null);
        const query = this.inputTarget.value.trim().toLowerCase();
        let visible = 0;
        this.optionTargets.forEach((option) => {
            const match = option.dataset.label.toLowerCase().includes(query);
            option.hidden = !match;
            if (match) visible += 1;
        });
        if (this.hasEmptyTarget) this.emptyTarget.hidden = visible !== 0;
    }

    highlight(option) {
        if (this.active) delete this.active.dataset.active;
        this.active = option;
        if (!option) {
            this.inputTarget.removeAttribute("aria-activedescendant");
            return;
        }
        option.dataset.active = "true";
        this.inputTarget.setAttribute("aria-activedescendant", option.id);
        option.scrollIntoView({ block: "nearest" });
    }

    keydown(event) {
        if (event.isComposing || !["ArrowDown", "ArrowUp", "Enter", "Escape"].includes(event.key)) return;
        event.preventDefault();
        if (event.key === "Escape") {
            this.panelTarget.hidePopover();
            this.trigger.focus();
            return;
        }
        const options = this.optionTargets.filter((option) => !option.hidden && !option.disabled);
        if (!options.length) return;
        if (event.key === "Enter") {
            (this.active || options[0]).click();
            return;
        }
        const delta = event.key === "ArrowDown" ? 1 : -1;
        const index = this.active ? options.indexOf(this.active) : (delta === 1 ? -1 : 0);
        this.highlight(options[(index + delta + options.length) % options.length]);
    }

    choose(event) {
        const option = event.currentTarget;
        const field = this.element.querySelector("[data-search-value]");
        if (option.disabled || field.disabled) return;
        field.value = option.dataset.value;
        for (const item of this.optionTargets) item.setAttribute("aria-selected", String(item === option));
        if (this.hasLabelTarget) this.labelTarget.textContent = option.dataset.label;
        this.panelTarget.hidePopover();
        this.trigger.focus();
        field.dispatchEvent(new Event("change", { bubbles: true }));
    }
}
