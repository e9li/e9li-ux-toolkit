import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["input", "hidden", "list"];
    static values = { separator: { type: String, default: "," } };

    connect() {
        this.tags = this.hiddenTarget.value.split(this.separatorValue).map((tag) => tag.trim()).filter(Boolean);
        this.render();
    }

    keydown(event) {
        if (event.isComposing || (event.key !== "Enter" && event.key !== this.separatorValue)) return;
        event.preventDefault();
        this.commit();
    }

    commit() {
        if (this.inputTarget.disabled || !this.inputTarget.value) return;
        for (const part of this.inputTarget.value.split(this.separatorValue)) {
            const tag = part.trim();
            if (tag && !this.tags.includes(tag)) this.tags.push(tag);
        }
        this.inputTarget.value = "";
        this.render();
    }

    remove(event) {
        if (this.inputTarget.disabled) return;
        this.tags = this.tags.filter((tag) => tag !== event.currentTarget.dataset.tag);
        this.render();
    }

    render() {
        const value = this.tags.join(this.separatorValue);
        const changed = value !== this.hiddenTarget.value;
        this.hiddenTarget.value = value;
        this.inputTarget.required = this.inputTarget.getAttribute("aria-required") === "true" && !this.tags.length;
        this.listTarget.replaceChildren(...this.tags.map((tag) => {
            const chip = document.createElement("span");
            chip.className = "inline-flex h-5 items-center gap-0.5 rounded-default bg-ui-bg-subtle px-1.5 text-xs leading-none text-ui-text-default";
            const button = document.createElement("button");
            button.type = "button";
            button.className = "text-ui-text-muted";
            button.dataset.tag = tag;
            button.dataset.action = "e9li--ux-toolkit--tag-input#remove";
            button.disabled = this.inputTarget.disabled;
            button.setAttribute("aria-label", (this.element.dataset.removeTag || "Remove %tag%").replace("%tag%", () => tag));
            button.textContent = "×";
            chip.append(tag, button);
            return chip;
        }));
        if (changed) this.hiddenTarget.dispatchEvent(new Event("change", { bubbles: true }));
    }
}
