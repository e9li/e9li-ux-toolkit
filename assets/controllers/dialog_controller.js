import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["dialog"];
    static values = { open: Boolean };

    connect() {
        this.onClose = () => { this.openValue = false; };
        this.dialogTarget.addEventListener("close", this.onClose);
        this.onClick = (event) => {
            if (event.target === this.dialogTarget) {
                this.dialogTarget.close();
            }
        };
        this.dialogTarget.addEventListener("click", this.onClick);
        if (this.openValue) {
            this.show();
        }
    }

    disconnect() {
        this.dialogTarget.removeEventListener("close", this.onClose);
        this.dialogTarget.removeEventListener("click", this.onClick);
    }

    openValueChanged(open) {
        if (!this.hasDialogTarget) return;
        if (open) this.show();
        else if (this.dialogTarget.open) this.dialogTarget.close();
    }

    open() { this.openValue = true; }

    show() {
        const dialog = this.dialogTarget;
        if (!dialog.open) dialog.showModal();
    }

    close() {
        this.dialogTarget.close();
    }
}
