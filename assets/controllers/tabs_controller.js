import { Controller } from "@hotwired/stimulus";

let nextId = 0;

export default class extends Controller {
    static targets = ["tab", "panel"];
    static values = { active: String };

    connect() {
        const panels = new Map(this.panelTargets.map((panel) => [panel.dataset.value, panel]));
        for (const tab of this.tabTargets) {
            const panel = panels.get(tab.dataset.value);
            if (!panel) continue;
            tab.id ||= `e9li-tab-${++nextId}`;
            panel.id ||= `${tab.id}-panel`;
            tab.setAttribute("aria-controls", panel.id);
            panel.setAttribute("aria-labelledby", tab.id);
        }
        this.show(this.activeValue || this.tabTargets[0]?.dataset.value || "");
    }

    select(event) {
        event.preventDefault();
        this.show(event.currentTarget.dataset.value);
    }

    keydown(event) {
        const keys = ["ArrowRight", "ArrowLeft", "Home", "End"];
        if (!keys.includes(event.key)) return;
        event.preventDefault();
        const tabs = this.tabTargets;
        const current = tabs.find((tab) => tab === event.target)
            || tabs.find((tab) => tab.getAttribute("aria-selected") === "true");
        const index = tabs.indexOf(current);
        if (index < 0) return;
        let next = index;
        if (event.key === "ArrowRight") next = (index + 1) % tabs.length;
        if (event.key === "ArrowLeft") next = (index - 1 + tabs.length) % tabs.length;
        if (event.key === "Home") next = 0;
        if (event.key === "End") next = tabs.length - 1;
        tabs[next].focus();
        this.show(tabs[next].dataset.value);
    }

    show(value) {
        this.activeValue = value;
        this.tabTargets.forEach((tab) => {
            const on = tab.dataset.value === value;
            tab.setAttribute("aria-selected", on ? "true" : "false");
            tab.tabIndex = on ? 0 : -1;
            tab.classList.toggle("border-ui-tab-border-active", on);
            tab.classList.toggle("text-ui-tab-text-active", on);
            tab.classList.toggle("font-medium", on);
            tab.classList.toggle("border-transparent", !on);
            tab.classList.toggle("text-ui-tab-text-inactive", !on);
        });
        this.panelTargets.forEach((panel) => {
            panel.hidden = panel.dataset.value !== value;
        });
    }
}
