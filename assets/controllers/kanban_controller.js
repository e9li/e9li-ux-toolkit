import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["card", "column"];

    dragstart(event) {
        this.dragId = event.currentTarget.dataset.id;
        event.dataTransfer.effectAllowed = "move";
        event.dataTransfer.setData("text/plain", this.dragId);
    }

    dragover(event) {
        event.preventDefault();
        event.currentTarget.dataset.dropActive = "true";
    }

    dragleave(event) {
        delete event.currentTarget.dataset.dropActive;
    }

    drop(event) {
        event.preventDefault();
        const column = event.currentTarget;
        delete column.dataset.dropActive;
        const id = event.dataTransfer.getData("text/plain") || this.dragId;
        const card = this.cardTargets.find((item) => item.dataset.id === id);
        if (!card) return;
        column.querySelector("[data-kanban-list]").appendChild(card);
        const live = this.element.closest("[data-live-name-value]") || this.element;
        live.dataset.liveIdParam = id;
        live.dataset.liveToParam = column.dataset.column;
        live.dataset.liveIndexParam = String([...column.querySelectorAll("[data-kanban-card]")].indexOf(card));
        live.dispatchEvent(new CustomEvent("e9li-kanban-move", { bubbles: true }));
    }
}
