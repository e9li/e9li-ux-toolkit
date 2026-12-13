import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["spec"];

    change(event) {
        // The spec input lives in this form. Ignore the change event we
        // dispatch on it, or this action calls itself until the stack overflows.
        if (event?.target === this.specTarget) {
            return;
        }
        const data = new FormData(this.element);
        const palette = (key) => ({
            mode: data.get(`mode-${key}`),
            value: data.get(`tw-${key}`),
            hex: data.get(`hex-${key}`),
        });
        // Dark fields are not in the form until the first save re-renders them.
        // Copy the light palette so that first save is a real starting point.
        const paletteOr = (key, fallback) => {
            const current = palette(key);
            return current.mode ? current : fallback;
        };
        const light = {
            primary: palette("primary"),
            success: palette("success"),
            warning: palette("warning"),
            danger: palette("danger"),
            info: palette("info"),
            neutral: palette("neutral"),
        };
        const spec = {
            palettes: light,
            radius: data.get("radius") || "",
            font_size_base: data.get("font_size_base") || "",
            font_family: data.get("font_family") || "",
            variables: {},
            dark: data.get("customize_dark") ? {
                palettes: {
                    primary: paletteOr("dark-primary", light.primary),
                    success: paletteOr("dark-success", light.success),
                    warning: paletteOr("dark-warning", light.warning),
                    danger: paletteOr("dark-danger", light.danger),
                    info: paletteOr("dark-info", light.info),
                    neutral: paletteOr("dark-neutral", light.neutral),
                },
            } : null,
        };
        data.forEach((value, key) => {
            if (String(key).startsWith("var-") && value) spec.variables[`--${key.slice(4)}`] = value;
        });
        this.specTarget.value = JSON.stringify(spec);
        this.specTarget.dispatchEvent(new Event("change", { bubbles: true }));
    }

    async copy(event) {
        event.preventDefault();
        const button = event.currentTarget;
        const css = this.element.dataset.css || "";
        try {
            await navigator.clipboard.writeText(css);
        } catch (error) {
            button.textContent = this.element.dataset.copyFailed || "Copy failed";
            console.error(error);
            return;
        }
        button.textContent = this.element.dataset.copied || "Copied";
    }
}
