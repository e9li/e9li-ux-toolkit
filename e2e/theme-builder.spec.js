import { expect, test } from '@playwright/test';
import { connected } from './support.js';

async function previewCss(page) {
  return page.frameLocator('iframe[title="Theme preview"]').locator('#theme-vars').evaluate((el) => el.textContent || '');
}

test.describe('theme builder', () => {
  test('updates the preview iframe and survives a bad token', async ({ page }) => {
    test.setTimeout(90_000);
    const errors = [];
    page.on('pageerror', (error) => errors.push(error.message));
    await page.goto('/theme-builder');
    await expect(page.getByRole('heading', { name: 'Theme builder' })).toBeVisible();
    await expect.poll(() => previewCss(page)).toContain('--ui-primary-500');
    await page.screenshot({ path: 'artifacts/theme-builder.png' });

    await connected(page.locator('[data-controller="e9li--ux-toolkit--theme-builder"]'));
    await page.locator('select[name="radius"]').selectOption('0.75rem');
    await page.locator('select[name="tw-primary"]').selectOption('violet');
    await page.locator('select[name="font_family"]').selectOption({ label: 'Georgia (serif)' });
    await expect.poll(() => previewCss(page)).toContain('0.75rem');
    await expect.poll(() => previewCss(page)).toContain('var(--color-violet-500)');
    await expect.poll(() => previewCss(page)).toContain('Georgia');

    await page.locator('select[name="mode-primary"]').selectOption('custom');
    const hex = page.locator('input[name="hex-primary"]');
    await expect(hex).toBeVisible();
    await hex.fill('#0f766e');
    await expect.poll(() => previewCss(page)).toContain('oklch(');
    const custom = await previewCss(page);
    expect(custom).not.toContain('var(--color-violet-500)');

    await page.locator('input[name="customize_dark"]').evaluate((el) => {
      el.checked = true;
      el.dispatchEvent(new Event('change', { bubbles: true }));
    });
    await expect(page.locator('select[name="mode-dark-primary"]')).toBeVisible();
    await page.locator('select[name="mode-dark-primary"]').selectOption('tailwind');
    await expect(page.locator('select[name="tw-dark-primary"]')).toBeVisible();
    await page.locator('select[name="tw-dark-primary"]').selectOption('slate');
    await expect.poll(() => previewCss(page)).toContain('var(--color-slate-500)');

    const frame = page.frameLocator('iframe[title="Theme preview"]');
    await page.getByRole('checkbox', { name: 'Dark preview' }).check();
    await expect.poll(() => frame.locator('html').evaluate((el) => el.classList.contains('dark'))).toBe(true);
    await page.getByRole('checkbox', { name: 'Dark preview' }).uncheck();
    await expect.poll(() => frame.locator('html').evaluate((el) => el.classList.contains('dark'))).toBe(false);

    await frame.getByRole('button', { name: 'Nikolai' }).click();
    await expect(frame.getByRole('menuitem', { name: 'Your profile' })).toBeVisible();
    await frame.getByRole('menuitem', { name: 'Sign out' }).click();
    await expect(frame.getByRole('menuitem', { name: 'Your profile' })).toBeHidden();

    await page.getByRole('button', { name: 'Copy CSS' }).click();
    await expect(page.getByRole('button', { name: 'Copied' })).toBeVisible();
    const copied = await page.evaluate(() => navigator.clipboard.readText());
    expect(copied).toContain('--ui-primary-500');

    await page.getByText('Token overrides').click();
    const token = page.locator('input[name="var-ui-bg-page"]');
    await token.fill('red; } body { background: url(https://evil.example)');
    await token.dispatchEvent('change');
    await expect.poll(() => previewCss(page)).toContain('could not be generated');
    await token.fill('oklch(96% 0.01 250)');
    await token.dispatchEvent('change');
    await expect.poll(() => previewCss(page)).toContain('oklch(96% 0.01 250)');
    expect(errors).toEqual([]);
  });

  test('preview page renders the sample shell', async ({ page }) => {
    await page.goto('/preview');
    await expect(page.getByText('Acme Inc', { exact: true })).toBeVisible();
    await expect(page.getByRole('link', { name: 'Profile' })).toBeVisible();
    await page.screenshot({ path: 'artifacts/preview.png' });
  });
});
