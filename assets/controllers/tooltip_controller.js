import { Controller } from "@hotwired/stimulus";
import { place } from "./position.js";

export default class extends Controller {
    static targets = ["panel", "trigger"];
    static values = { position: { type: String, default: "top" } };

    show() {
        this.panelTarget.showPopover();
        place(this.panelTarget, this.triggerTarget, this.positionValue, "center", true, 6);
    }

    hide() {
        if (this.panelTarget.matches(":popover-open")) this.panelTarget.hidePopover();
    }
}
