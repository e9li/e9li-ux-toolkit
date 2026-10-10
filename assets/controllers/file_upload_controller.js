import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["input", "list", "zone"];

    dragover(event) {
        event.preventDefault();
        this.zoneTarget.dataset.dropActive = "true";
    }

    dragleave() { delete this.zoneTarget.dataset.dropActive; }

    drop(event) {
        event.preventDefault();
        delete this.zoneTarget.dataset.dropActive;
        this.inputTarget.files = event.dataTransfer.files;
        this.render();
    }

    change() { this.render(); }

    render() {
        const files = [...(this.inputTarget.files || [])];
        this.listTarget.innerHTML = files.map((file) => `<li class="flex justify-between gap-3 text-sm"><span>${file.name}</span><span class="text-ui-text-muted">${this.size(file.size)}</span></li>`).join("");
    }

    size(bytes) {
        if (bytes < 1024) return `${bytes} B`;
        if (bytes < 1048576) return `${(bytes / 1024).toFixed(1)} KB`;
        return `${(bytes / 1048576).toFixed(1)} MB`;
    }
}
