import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["input", "hidden", "list"];
    static values = { separator: { type: String, default: "," } };

    connect() { this.tags = (this.hiddenTarget.value || "").split(this.separatorValue).map((tag) => tag.trim()).filter(Boolean); this.render(); }

    keydown(event) {
        if (event.key !== "Enter" && event.key !== ",") return;
        event.preventDefault();
        this.add(this.inputTarget.value);
    }

    add(raw) {
        const tag = raw.trim().replace(/,$/, "");
        if (!tag || this.tags.includes(tag)) {
            this.inputTarget.value = "";
            return;
        }
        this.tags.push(tag);
        this.inputTarget.value = "";
        this.render();
    }

    remove(event) {
        this.tags = this.tags.filter((tag) => tag !== event.currentTarget.dataset.tag);
        this.render();
    }

    render() {
        this.hiddenTarget.value = this.tags.join(this.separatorValue);
        const escape = (value) => value.replace(/[&<>"']/g, (char) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[char]));
        this.listTarget.innerHTML = this.tags.map((tag) => {
            const safe = escape(tag);
            return `<span class="inline-flex h-5 items-center gap-0.5 rounded-default bg-ui-bg-subtle px-1.5 text-xs leading-none text-ui-text-default">${safe}<button type="button" class="text-ui-text-muted" data-tag="${safe}" data-action="e9li--ux-toolkit--tag-input#remove" aria-label="Remove ${safe}">×</button></span>`;
        }).join("");
    }
}
