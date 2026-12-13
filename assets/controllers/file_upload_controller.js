import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["input", "list", "zone"];

    dragover(event) {
        event.preventDefault();
        if (this.inputTarget.matches(":disabled")) return;
        this.zoneTarget.dataset.dropActive = "true";
    }

    dragleave() { delete this.zoneTarget.dataset.dropActive; }

    drop(event) {
        event.preventDefault();
        delete this.zoneTarget.dataset.dropActive;
        if (this.inputTarget.matches(":disabled") || !event.dataTransfer.files.length) return;
        if (!this.inputTarget.multiple && event.dataTransfer.files.length > 1) return;
        this.inputTarget.files = event.dataTransfer.files;
        this.inputTarget.dispatchEvent(new Event("change", { bubbles: true }));
    }

    change() { this.render(); }

    render() {
        const files = [...(this.inputTarget.files || [])];
        this.listTarget.replaceChildren(...files.map((file) => {
            const item = document.createElement("li");
            item.className = "flex justify-between gap-3 text-sm";
            const name = document.createElement("span");
            name.textContent = file.name;
            const size = document.createElement("span");
            size.className = "text-ui-text-muted";
            size.textContent = this.size(file.size);
            item.append(name, size);
            return item;
        }));
    }

    size(bytes) {
        if (bytes < 1024) return `${bytes} B`;
        if (bytes < 1048576) return `${(bytes / 1024).toFixed(1)} KB`;
        return `${(bytes / 1048576).toFixed(1)} MB`;
    }
}
