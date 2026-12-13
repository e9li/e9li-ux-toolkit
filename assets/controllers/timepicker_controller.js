import { Controller } from "@hotwired/stimulus";
import { place } from "./position.js";
import { intlLocale } from "./locale.js";

export default class extends Controller {
    static targets = ["input", "panel", "hours", "minutes"];
    static values = { locale: String };

    connect() {
        this.onToggle = () => {
            if (this.panelTarget.matches(":popover-open")) place(this.panelTarget, this.element, "bottom", "start", true, 4);
        };
        this.panelTarget.addEventListener("toggle", this.onToggle);
    }

    disconnect() { this.panelTarget.removeEventListener("toggle", this.onToggle); }

    toggle(event) {
        event.preventDefault();
        if (this.inputTarget.matches(":disabled") || this.inputTarget.readOnly) return;
        if (!this.panelTarget.matches(":popover-open")) {
            if (!this.hoursTarget.firstElementChild) this.render();
            this.sync();
        }
        this.panelTarget.togglePopover();
    }

    pickHour(event) { this.write(event.currentTarget.dataset.hour, this.minute()); }
    pickMinute(event) { this.write(this.hour(), event.currentTarget.dataset.minute); }

    write(hour, minute) {
        this.inputTarget.value = `${hour}:${minute}`;
        this.sync();
        this.inputTarget.dispatchEvent(new Event("change", { bubbles: true }));
    }

    hour() { return (this.inputTarget.value || "00:00").slice(0, 2); }
    minute() { return (this.inputTarget.value || "00:00").slice(3, 5) || "00"; }

    // Keep the focused button and scroll position when the selection changes.
    sync() {
        const hour = this.hour();
        const minute = this.minute();
        for (const button of this.panelTarget.querySelectorAll("[data-hour], [data-minute]")) {
            const selected = button.dataset.hour === hour || button.dataset.minute === minute;
            button.setAttribute("aria-pressed", String(selected));
        }
    }

    render() {
        const number = new Intl.NumberFormat(intlLocale(this.localeValue), { minimumIntegerDigits: 2 });
        const button = (value, unit) => `<button type="button" class="h-8 rounded-default text-sm hover:bg-ui-neutral-200 aria-pressed:bg-ui-primary-600 aria-pressed:text-ui-text-on-primary-solid" data-${unit}="${String(value).padStart(2, "0")}" data-action="e9li--ux-toolkit--timepicker#${unit === "hour" ? "pickHour" : "pickMinute"}">${number.format(value)}</button>`;
        this.hoursTarget.innerHTML = Array.from({ length: 24 }, (_, index) => button(index, "hour")).join("");
        this.minutesTarget.innerHTML = Array.from({ length: 12 }, (_, index) => button(index * 5, "minute")).join("");
    }
}
