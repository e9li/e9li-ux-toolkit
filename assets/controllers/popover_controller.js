import { Controller } from "@hotwired/stimulus";
import { place } from "./position.js";

export default class extends Controller {
    static targets = ["panel", "trigger"];
    static values = {
        position: { type: String, default: "bottom" },
        align: { type: String, default: "start" },
        flip: { type: Boolean, default: true },
    };

    connect() {
        this.onToggle = () => this.position();
        this.panelTarget.addEventListener("toggle", this.onToggle);
        this.onScroll = () => this.position();
        window.addEventListener("scroll", this.onScroll, true);
        window.addEventListener("resize", this.onScroll);
    }

    disconnect() {
        this.panelTarget.removeEventListener("toggle", this.onToggle);
        window.removeEventListener("scroll", this.onScroll, true);
        window.removeEventListener("resize", this.onScroll);
    }

    toggle(event) {
        event?.preventDefault();
        this.panelTarget.togglePopover();
    }

    hide() {
        if (this.panelTarget.matches(":popover-open")) this.panelTarget.hidePopover();
    }

    position() {
        if (!this.panelTarget.matches(":popover-open")) return;
        place(this.panelTarget, this.triggerTarget, this.positionValue, this.alignValue, this.flipValue, 4);
    }
}
