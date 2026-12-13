import { Controller } from "@hotwired/stimulus";
import { place } from "./position.js";

export default class extends Controller {
    static targets = ["panel", "trigger"];
    static values = { position: { type: String, default: "top" } };

    connect() {
        const trigger = this.triggerTarget;
        const control = trigger.querySelector("button, a[href], input, [tabindex]") || trigger;
        if (control !== trigger) trigger.removeAttribute("tabindex");
        const ids = new Set((control.getAttribute("aria-describedby") || "").split(/\s+/).filter(Boolean));
        ids.add(this.panelTarget.id);
        control.setAttribute("aria-describedby", [...ids].join(" "));
    }

    show() {
        this.panelTarget.showPopover();
        place(this.panelTarget, this.triggerTarget, this.positionValue, "center", true, 6);
    }

    hide() {
        if (this.panelTarget.matches(":popover-open")) this.panelTarget.hidePopover();
    }
}
