import { expect, test } from '@playwright/test';

test.describe('forms page', () => {
  test('shows labels, rejects an empty submit, and accepts a valid one', async ({ page }) => {
    await page.goto('/forms');
    for (const label of ['Name', 'Email', 'Phone', 'Amount', 'Verification code', 'Date', 'Time', 'Color', 'Role', 'Country', 'Bio', 'Notes', 'Attachment', 'I accept the terms']) {
      await expect(page.getByText(label, { exact: false }).first()).toBeVisible();
    }
    await page.screenshot({ path: 'artifacts/forms.png', fullPage: true });

    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page.getByText('This value should not be blank.')).toBeVisible();
    await expect(page.getByText('Accept the terms to continue.')).toBeVisible();
    await expect(page.locator('#demo_name')).toHaveAttribute('data-invalid', 'true');

    await page.locator('#demo_name').fill('Jane Cooper');
    await page.locator('#demo_email').fill('jane@example.com');
    await page.locator('#demo_phone').fill('+41 79 000 00 00');
    await expect(page.locator('#demo_phone')).toHaveValue('+41790000000');
    await page.locator('#demo_amount').fill('1200.5');
    await page.locator('[data-controller="e9li--ux-toolkit--otp"] input').first().click();
    await page.keyboard.type('123456');
    await page.locator('#demo_when').fill('2026-10-09');
    await page.locator('#demo_time').fill('09:30');
    await page.locator('#demo_role').selectOption('editor');
    const country = page.locator('[data-controller="e9li--ux-toolkit--searchable-select"]');
    await country.getByRole('button').click();
    await country.getByRole('button', { name: 'Switzerland' }).click();
    await page.locator('#demo_bio').fill('Builds the toolkit.');
    const notes = page.locator('.ui-rich-text-editor [contenteditable]');
    await notes.click();
    await page.keyboard.type('Shipped.');
    await page.getByLabel('I accept the terms').check();
    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page.getByText('Jane Cooper is stored for this request only.')).toBeVisible();
    await expect(page.locator('[data-invalid]')).toHaveCount(0);
  });
});
