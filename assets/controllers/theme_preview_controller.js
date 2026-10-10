import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["frame"];
    static values = { css: String, dark: Boolean };

    connect() {
        this.frameTarget.addEventListener("load", () => this.post());
        this.post();
    }

    cssValueChanged() { this.post(); }
    darkValueChanged() { this.post(); }

    post() {
        this.frameTarget.contentWindow?.postMessage({ type: "e9li-theme", css: this.cssValue, dark: this.darkValue }, window.location.origin);
    }
}
