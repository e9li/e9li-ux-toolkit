import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    connect() {
        this.drawer = this.element.closest("dialog");
        this.highlight();
    }

    highlight() {
        this.element.querySelector("[aria-current]")?.removeAttribute("aria-current");
        const active = [...this.element.querySelectorAll("a")].find((link) => link.hash === location.hash);
        active?.setAttribute("aria-current", "location");
    }

    navigate(event) {
        if (event.target.closest("a")) this.drawer?.close();
    }

    resize() {
        // A modal hidden by the desktop breakpoint still makes the page inert.
        if (this.drawer?.open && !this.drawer.getClientRects().length) this.drawer.close();
    }
}
