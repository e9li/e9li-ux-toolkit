import { Controller } from "@hotwired/stimulus";
import { place } from "./position.js";

export default class extends Controller {
    static targets = ["input", "panel", "hours", "minutes"];

    connect() {
        this.render();
        this.panelTarget.addEventListener("toggle", () => {
            if (this.panelTarget.matches(":popover-open")) place(this.panelTarget, this.element, "bottom", "start", true, 4);
        });
    }

    toggle(event) {
        event.preventDefault();
        this.panelTarget.togglePopover();
    }

    pickHour(event) { this.write(event.currentTarget.dataset.hour, this.minute()); }
    pickMinute(event) { this.write(this.hour(), event.currentTarget.dataset.minute); }

    write(hour, minute) {
        this.inputTarget.value = `${hour}:${minute}`;
        this.inputTarget.dispatchEvent(new Event("change", { bubbles: true }));
        this.render();
    }

    hour() { return (this.inputTarget.value || "00:00").slice(0, 2); }
    minute() { return (this.inputTarget.value || "00:00").slice(3, 5) || "00"; }

    render() {
        const hour = this.hour();
        const minute = this.minute();
        const button = (value, current, action) => `<button type="button" class="h-8 rounded-default text-sm hover:bg-ui-neutral-200 ${value === current ? "bg-ui-primary-600 text-ui-text-on-primary-solid" : ""}" data-${action}="${value}" data-action="e9li--ux-toolkit--timepicker#${action === "hour" ? "pickHour" : "pickMinute"}">${value}</button>`;
        this.hoursTarget.innerHTML = Array.from({ length: 24 }, (_, index) => button(String(index).padStart(2, "0"), hour, "hour")).join("");
        this.minutesTarget.innerHTML = ["00", "05", "10", "15", "20", "25", "30", "35", "40", "45", "50", "55"].map((value) => button(value, minute, "minute")).join("");
    }
}
