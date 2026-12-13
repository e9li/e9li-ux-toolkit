import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["editor", "input"];

    connect() {
        if (this.inputTarget.value) this.editorTarget.innerHTML = this.inputTarget.value;
    }

    focus() { this.editorTarget.focus(); }

    format(event) {
        event.preventDefault();
        const command = event.currentTarget.dataset.command;
        const value = event.currentTarget.dataset.value || null;
        this.editorTarget.focus();
        document.execCommand(command, false, value);
        this.sync();
        this.mark();
    }

    sync() {
        this.inputTarget.value = this.editorTarget.innerHTML;
        this.inputTarget.dispatchEvent(new Event("change", { bubbles: true }));
    }

    mark() {
        this.element.querySelectorAll("[data-command]").forEach((button) => {
            const command = button.dataset.command;
            if (["bold", "italic", "underline", "insertUnorderedList", "insertOrderedList"].includes(command)) {
                button.classList.toggle("is-active", document.queryCommandState(command));
            }
        });
    }

    link(event) {
        event.preventDefault();
        const url = window.prompt(this.element.dataset.linkPrompt || "Link URL");
        if (!url) return;
        this.editorTarget.focus();
        document.execCommand("createLink", false, url);
        this.sync();
    }
}
