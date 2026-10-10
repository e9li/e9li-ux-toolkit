import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["dialog", "input", "item", "empty"];

    connect() {
        this.onKey = (event) => {
            if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === "k") {
                event.preventDefault();
                this.open();
            }
        };
        window.addEventListener("keydown", this.onKey);
    }

    disconnect() {
        window.removeEventListener("keydown", this.onKey);
    }

    open() {
        if (!this.dialogTarget.open) this.dialogTarget.showModal();
        this.inputTarget.value = "";
        this.filter();
        this.inputTarget.focus();
    }

    close() {
        this.dialogTarget.close();
    }

    filter() {
        const query = this.inputTarget.value.trim().toLowerCase();
        let visible = 0;
        this.itemTargets.forEach((item) => {
            const hay = `${item.dataset.keywords || ""} ${item.textContent || ""}`.toLowerCase();
            const match = query === "" || hay.includes(query);
            item.hidden = !match;
            if (match) visible += 1;
        });
        if (this.hasEmptyTarget) this.emptyTarget.hidden = visible !== 0;
        this.current = -1;
    }

    keydown(event) {
        const items = this.itemTargets.filter((item) => !item.hidden);
        if (event.key === "ArrowDown" || event.key === "ArrowUp") {
            event.preventDefault();
            if (!items.length) return;
            const delta = event.key === "ArrowDown" ? 1 : -1;
            this.current = ((this.current ?? -1) + delta + items.length) % items.length;
            items.forEach((item, index) => item.setAttribute("data-active", index === this.current ? "true" : "false"));
            items[this.current].scrollIntoView({ block: "nearest" });
        }
        if (event.key === "Enter") {
            event.preventDefault();
            const active = items[this.current] || items[0];
            active?.click();
        }
    }
}
