export function place(panel, trigger, position = "bottom", align = "start", flip = true, offset = 4, retry = true) {
    // Chromium fires the popover toggle event before :popover-open matches.
    // Measuring then returns an empty box, so retry once on the next frame.
    if (!panel.matches(":popover-open") && !panel.open) {
        if (retry) {
            requestAnimationFrame(() => place(panel, trigger, position, align, flip, offset, false));
        }
        return;
    }
    const rect = trigger.getBoundingClientRect();
    panel.style.position = "fixed";
    panel.style.margin = "0";
    panel.style.inset = "auto";
    const width = panel.offsetWidth;
    const height = panel.offsetHeight;
    const space = {
        bottom: window.innerHeight - rect.bottom,
        top: rect.top,
        right: window.innerWidth - rect.right,
        left: rect.left,
    };
    let side = position;
    const need = side === "left" || side === "right" ? width + offset : height + offset;
    const opposite = { bottom: "top", top: "bottom", left: "right", right: "left" };
    if (flip && space[side] < need && space[opposite[side]] > space[side]) {
        side = opposite[side];
    }
    let top = 0;
    let left = 0;
    if (side === "bottom") top = rect.bottom + offset;
    if (side === "top") top = rect.top - height - offset;
    if (side === "right") left = rect.right + offset;
    if (side === "left") left = rect.left - width - offset;
    if (side === "top" || side === "bottom") {
        if (align === "end") left = rect.right - width;
        else if (align === "center") left = rect.left + rect.width / 2 - width / 2;
        else left = rect.left;
    } else {
        if (align === "end") top = rect.bottom - height;
        else if (align === "center") top = rect.top + rect.height / 2 - height / 2;
        else top = rect.top;
    }
    const pad = 8;
    left = Math.min(Math.max(pad, left), window.innerWidth - width - pad);
    top = Math.min(Math.max(pad, top), window.innerHeight - height - pad);
    panel.style.left = `${left}px`;
    panel.style.top = `${top}px`;
}
