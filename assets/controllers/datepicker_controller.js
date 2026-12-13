import { Controller } from "@hotwired/stimulus";
import { place } from "./position.js";
import { intlLocale } from "./locale.js";

export default class extends Controller {
    static targets = ["input", "panel", "grid", "label"];
    static values = { locale: { type: String, default: "en" }, weekStart: { type: Number, default: 1 } };

    connect() {
        this.updateLabel();
        this.onToggle = () => this.position();
        this.panelTarget.addEventListener("toggle", this.onToggle);
    }

    disconnect() { this.panelTarget.removeEventListener("toggle", this.onToggle); }

    toggle(event) {
        event.preventDefault();
        if (this.inputTarget.matches(":disabled") || this.inputTarget.readOnly) return;
        if (this.panelTarget.matches(":popover-open")) {
            this.panelTarget.hidePopover();
            return;
        }
        this.cursor = this.parse(this.inputTarget.value) || new Date();
        this.render();
        this.panelTarget.showPopover();
        this.position();
        if (this.panelTarget.matches(":popover-open")) this.focusDay();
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
        this.focusDay();
    }

    focusDay() {
        const day = this.gridTarget.querySelector(`[data-iso="${this.iso(this.cursor)}"]`);
        if (day) {
            day.tabIndex = 0;
            day.focus();
        }
    }

    keydown(event) {
        const day = this.parse(event.target.dataset.iso);
        if (!day) return;
        const offsets = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 };
        if (!Object.hasOwn(offsets, event.key)) return;
        event.preventDefault();
        const month = day.getMonth();
        day.setDate(day.getDate() + offsets[event.key]);
        this.cursor = day;
        if (day.getMonth() !== month) this.render();
        else event.target.tabIndex = -1;
        this.focusDay();
    }

    choose(event) {
        const iso = event.currentTarget.dataset.iso;
        this.inputTarget.value = iso;
        this.inputTarget.dispatchEvent(new Event("change", { bubbles: true }));
        this.panelTarget.hidePopover();
        this.inputTarget.focus();
        this.updateLabel();
    }

    clear(event) {
        event.preventDefault();
        this.inputTarget.value = "";
        this.inputTarget.dispatchEvent(new Event("change", { bubbles: true }));
        this.updateLabel();
        this.render();
    }

    updateLabel() {
        if (!this.hasLabelTarget) return;
        const selected = this.parse(this.inputTarget.value);
        this.labelTarget.textContent = selected
            ? new Intl.DateTimeFormat(intlLocale(this.localeValue), { dateStyle: "medium" }).format(selected)
            : "";
    }

    render() {
        const locale = intlLocale(this.localeValue);
        const selected = this.inputTarget.value;
        const today = this.iso(new Date());
        const year = this.cursor.getFullYear();
        const month = this.cursor.getMonth();
        const title = new Intl.DateTimeFormat(locale, { month: "long", year: "numeric" }).format(new Date(year, month, 1));
        const weekday = new Intl.DateTimeFormat(locale, { weekday: "short" });
        const fullDate = new Intl.DateTimeFormat(locale, { dateStyle: "full" });
        const headers = [];
        for (let i = 0; i < 7; i += 1) {
            const day = new Date(2024, 0, this.weekStartValue + i);
            headers.push(`<span class="text-ui-text-subtle text-center">${weekday.format(day)}</span>`);
        }
        const first = new Date(year, month, 1);
        const offset = (first.getDay() - this.weekStartValue + 7) % 7;
        const days = new Date(year, month + 1, 0).getDate();
        const cells = [];
        for (let i = 0; i < offset; i += 1) cells.push("<span></span>");
        for (let day = 1; day <= days; day += 1) {
            const date = new Date(year, month, day);
            const iso = this.iso(date);
            const isSelected = selected === iso;
            const isToday = today === iso;
            cells.push(`<button type="button" class="h-8 rounded-default text-sm hover:bg-ui-neutral-200 ${isSelected ? "bg-ui-primary-600 text-ui-text-on-primary-solid" : ""} ${isToday && !isSelected ? "ring-1 ring-ui-primary-500" : ""}" data-iso="${iso}" tabindex="${day === this.cursor.getDate() ? 0 : -1}" aria-pressed="${!!isSelected}" aria-label="${fullDate.format(date)}" data-action="e9li--ux-toolkit--datepicker#choose">${day}</button>`);
        }
        this.gridTarget.innerHTML = `<div class="flex items-center justify-between mb-2"><button type="button" class="size-7 rounded-default hover:bg-ui-bg-hover" data-action="e9li--ux-toolkit--datepicker#prev">‹</button><span class="text-sm font-medium" aria-live="polite">${title}</span><button type="button" class="size-7 rounded-default hover:bg-ui-bg-hover" data-action="e9li--ux-toolkit--datepicker#next">›</button></div><div class="grid grid-cols-7 gap-1 text-xs mb-1">${headers.join("")}</div><div class="grid grid-cols-7 gap-1">${cells.join("")}</div>`;
        const [prev, next] = this.gridTarget.firstElementChild.querySelectorAll("button");
        prev.setAttribute("aria-label", this.gridTarget.dataset.previous || "Previous month");
        next.setAttribute("aria-label", this.gridTarget.dataset.next || "Next month");
    }

    parse(value) {
        if (!value) return null;
        const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value);
        if (!match) return null;
        const date = new Date(0);
        date.setFullYear(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
        return this.iso(date) === value ? date : null;
    }

    iso(date) {
        const month = String(date.getMonth() + 1).padStart(2, "0");
        const day = String(date.getDate()).padStart(2, "0");
        return `${String(date.getFullYear()).padStart(4, "0")}-${month}-${day}`;
    }
}
