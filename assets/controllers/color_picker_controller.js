import { Controller } from "@hotwired/stimulus";
import { place } from "./position.js";

export default class extends Controller {
    static targets = ["input", "panel", "swatch", "hex"];

    connect() {
        this.sync();
        this.panelTarget.addEventListener("toggle", () => {
            if (this.panelTarget.matches(":popover-open")) place(this.panelTarget, this.element, "bottom", "start", true, 4);
        });
    }

    toggle(event) {
        event.preventDefault();
        this.panelTarget.togglePopover();
    }

    fromColor(event) { this.set(event.target.value); }
    fromHex(event) {
        const value = event.target.value.trim();
        if (/^#?[0-9a-fA-F]{6}$/.test(value)) this.set(value.startsWith("#") ? value : `#${value}`);
    }

    choose(event) { this.set(event.currentTarget.dataset.color); }

    set(value) {
        this.inputTarget.value = value;
        this.inputTarget.dispatchEvent(new Event("change", { bubbles: true }));
        this.sync();
    }

    sync() {
        const value = this.inputTarget.value || "#3b82f6";
        if (this.hasSwatchTarget) this.swatchTarget.style.background = value;
        if (this.hasHexTarget && document.activeElement !== this.hexTarget) this.hexTarget.value = value;
    }
}
