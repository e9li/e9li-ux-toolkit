import { Controller } from "@hotwired/stimulus";
import { place } from "./position.js";

export default class extends Controller {
    static targets = ["input", "panel", "grid", "label"];
    static values = { locale: { type: String, default: "en" }, weekStart: { type: Number, default: 1 } };

    connect() {
        this.cursor = this.parse(this.inputTarget.value) || new Date();
        this.render();
        this.panelTarget.addEventListener("toggle", () => this.position());
    }

    toggle(event) {
        event.preventDefault();
        this.panelTarget.togglePopover();
        this.position();
    }

    position() {
        if (this.panelTarget.matches(":popover-open")) {
            place(this.panelTarget, this.element, "bottom", "start", true, 4);
        }
    }

    prev() { this.shift(-1); }
    next() { this.shift(1); }
    shift(months) {
        this.cursor = new Date(this.cursor.getFullYear(), this.cursor.getMonth() + months, 1);
        this.render();
    }

    choose(event) {
        const iso = event.currentTarget.dataset.iso;
        this.inputTarget.value = iso;
        this.inputTarget.dispatchEvent(new Event("change", { bubbles: true }));
        this.panelTarget.hidePopover();
        this.render();
    }

    clear(event) {
        event.preventDefault();
        this.inputTarget.value = "";
        this.inputTarget.dispatchEvent(new Event("change", { bubbles: true }));
        this.render();
    }

    render() {
        const locale = this.localeValue || document.documentElement.lang || "en";
        const selected = this.parse(this.inputTarget.value);
        const year = this.cursor.getFullYear();
        const month = this.cursor.getMonth();
        const title = new Intl.DateTimeFormat(locale, { month: "long", year: "numeric" }).format(new Date(year, month, 1));
        const weekday = new Intl.DateTimeFormat(locale, { weekday: "short" });
        const headers = [];
        for (let i = 0; i < 7; i += 1) {
            const day = new Date(2024, 0, this.weekStartValue + i);
            headers.push(`<span class="text-ui-text-subtle text-center">${weekday.format(day)}</span>`);
        }
        const first = new Date(year, month, 1);
        let offset = (first.getDay() - this.weekStartValue + 7) % 7;
        const days = new Date(year, month + 1, 0).getDate();
        const cells = [];
        for (let i = 0; i < offset; i += 1) cells.push("<span></span>");
        for (let day = 1; day <= days; day += 1) {
            const date = new Date(year, month, day);
            const iso = this.iso(date);
            const isSelected = selected && this.iso(selected) === iso;
            const isToday = this.iso(new Date()) === iso;
            cells.push(`<button type="button" class="h-8 rounded-default text-sm hover:bg-ui-neutral-200 ${isSelected ? "bg-ui-primary-600 text-ui-text-on-primary-solid" : ""} ${isToday && !isSelected ? "ring-1 ring-ui-primary-500" : ""}" data-iso="${iso}" data-action="e9li--ux-toolkit--datepicker#choose">${day}</button>`);
        }
        this.gridTarget.innerHTML = `<div class="flex items-center justify-between mb-2"><button type="button" class="size-7 rounded-default hover:bg-ui-bg-hover" data-action="e9li--ux-toolkit--datepicker#prev" aria-label="Previous month">‹</button><span class="text-sm font-medium">${title}</span><button type="button" class="size-7 rounded-default hover:bg-ui-bg-hover" data-action="e9li--ux-toolkit--datepicker#next" aria-label="Next month">›</button></div><div class="grid grid-cols-7 gap-1 text-xs mb-1">${headers.join("")}</div><div class="grid grid-cols-7 gap-1">${cells.join("")}</div>`;
        if (this.hasLabelTarget) {
            this.labelTarget.textContent = selected
                ? new Intl.DateTimeFormat(locale, { dateStyle: "medium" }).format(selected)
                : "";
        }
    }

    parse(value) {
        if (!value) return null;
        const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value);
        if (!match) return null;
        return new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
    }

    iso(date) {
        const month = String(date.getMonth() + 1).padStart(2, "0");
        const day = String(date.getDate()).padStart(2, "0");
        return `${date.getFullYear()}-${month}-${day}`;
    }
}
