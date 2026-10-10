import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    connect() {
        if (localStorage.getItem("e9li-dark") === "1") document.documentElement.classList.add("dark");
    }

    toggle() {
        document.documentElement.classList.toggle("dark");
        localStorage.setItem("e9li-dark", document.documentElement.classList.contains("dark") ? "1" : "0");
    }
}
