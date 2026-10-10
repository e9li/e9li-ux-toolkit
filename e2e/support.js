import { expect } from '@playwright/test';

/**
 * Scroll a lazy Stimulus root into view and wait until its controller connects.
 * A click that arrives before connect is lost, because the action is not bound yet.
 */
export async function connected(locator) {
  await locator.scrollIntoViewIfNeeded();
  await expect.poll(async () => locator.evaluate((el) => {
    const node = el.matches('[data-controller]') ? el : el.querySelector('[data-controller]');
    if (!node || !window.Stimulus) return false;
    const id = (node.getAttribute('data-controller') || '').trim().split(/\s+/)[0];
    return Boolean(window.Stimulus.getControllerForElementAndIdentifier(node, id));
  })).toBe(true);
}
