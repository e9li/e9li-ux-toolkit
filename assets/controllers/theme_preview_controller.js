import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["frame"];
    static values = { css: String, dark: Boolean };

    connect() {
        this.onLoad = () => this.post();
        this.frameTarget.addEventListener("load", this.onLoad);
        this.post();
    }

    disconnect() { this.frameTarget.removeEventListener("load", this.onLoad); }

    cssValueChanged() { this.post(); }
    darkValueChanged() { this.post(); }

    post() {
        this.frameTarget.contentWindow?.postMessage({ type: "e9li-theme", css: this.cssValue, dark: this.darkValue }, window.location.origin);
    }
}
