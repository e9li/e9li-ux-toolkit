import { expect, test } from '@playwright/test';
import { connected } from './support.js';

async function gotoForms(page) {
  await page.goto('/forms');
  await connected(page.locator('#demo_amount'));
}

test.describe('forms page', () => {
  test('shows labels, rejects an empty submit, and accepts a valid one', async ({ page }) => {
    await gotoForms(page);
    for (const label of ['Name', 'Email', 'Phone', 'Amount', 'Verification code', 'Date', 'Time', 'Color', 'Role', 'Country', 'Skills', 'Priority', 'Bio', 'Notes', 'Attachment', 'Subscribe to the newsletter', 'I accept the terms']) {
      await expect(page.getByText(label, { exact: false }).first()).toBeVisible();
    }
    await page.screenshot({ path: 'artifacts/forms.png', fullPage: true });

    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page.getByText('This value should not be blank.')).toBeVisible();
    await expect(page.getByText('Accept the terms to continue.')).toBeVisible();
    await expect(page.locator('#demo_name')).toHaveAttribute('data-invalid', 'true');
    await expect(page.locator('#demo_name')).toHaveAttribute('aria-invalid', 'true');
    await expect(page.locator('#demo_name')).toHaveAttribute('aria-describedby', /demo_name_error1/);

    await page.locator('#demo_name').fill('Jane Cooper');
    await page.locator('#demo_email').fill('jane@example.com');
    await page.locator('#demo_phone').fill('+41 79 000 00 00');
    await expect(page.locator('#demo_phone')).toHaveValue('+41790000000');
    await page.locator('#demo_amount').fill('1200.5');
    await page.locator('[data-controller="e9li--ux-toolkit--otp"] input').first().click();
    await page.keyboard.type('123456');
    await page.locator('#demo_when').fill('2026-10-09');
    await page.locator('#demo_time').fill('09:30');

    await page.getByRole('radio', { name: 'Editor' }).check();
    const country = page.locator('[data-controller="e9li--ux-toolkit--searchable-select"]');
    await country.getByRole('button').first().click();
    await country.getByRole('option', { name: 'Switzerland' }).click();

    await expect(page.locator('[data-controller="e9li--ux-toolkit--tag-input"]')).toContainText('design');
    await page.locator('[data-controller="e9li--ux-toolkit--tag-input"] input[type="text"]').click();
    await page.keyboard.type('tailwind');
    await page.keyboard.press('Enter');
    await expect(page.locator('[data-controller="e9li--ux-toolkit--tag-input"]')).toContainText('tailwind');

    await page.getByRole('checkbox', { name: 'High' }).check();

    await page.locator('#demo_bio').fill('Builds the toolkit.');
    const notes = page.locator('.ui-rich-text-editor [contenteditable]');
    await notes.click();
    await page.keyboard.type('Shipped.');
    await page.locator('#demo_attachment').setInputFiles({ name: 'note.pdf', mimeType: 'application/pdf', buffer: Buffer.from('%PDF-1.4') });
    await expect(page.locator('[data-controller="e9li--ux-toolkit--file-upload"]')).toContainText('note.pdf');

    await page.locator('label', { hasText: 'Subscribe to the newsletter' }).click();
    await expect(page.locator('#demo_newsletter')).toBeChecked();

    await page.getByLabel('I accept the terms').check();
    await page.getByRole('button', { name: 'Save' }).click();

    await expect(page).toHaveURL(/\/forms$/);
    await expect(page.getByText('Jane Cooper is stored for this request only.')).toBeVisible();
    await expect(page.locator('[data-invalid]')).toHaveCount(0);

    // Post-redirect-get: a reload must not resubmit.
    await page.reload();
    await expect(page.getByText('This value should not be blank.')).toHaveCount(0);
  });

  test('keeps signed grouped amounts and custom attributes after validation', async ({ page }) => {
    await gotoForms(page);
    const amount = page.locator('#demo_amount');
    await amount.fill('-1,200.50');
    await expect(amount).toHaveValue('-1,200.50');
    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page.getByText('Accept the terms to continue.')).toBeVisible();
    await connected(amount);
    await expect(amount).toHaveValue('-1,200.50');
    await expect(amount).not.toHaveAttribute('aria-invalid', 'true');
    await expect(page.locator('#demo_phone')).toHaveAttribute('autocomplete', 'tel-national');
    await expect(page.locator('#demo_phone')).toHaveClass(/tabular-nums/);
    await expect(page.locator('#demo_phone')).toHaveClass(/e9li-control/);
    await expect(page.locator('#demo_color_trigger')).toHaveAccessibleName('Color');
    await expect(page.locator('[contenteditable]')).toHaveAccessibleName('Notes');
    await expect(page.locator('#demo_attachment')).toHaveAttribute('type', 'file');
  });

  test('rejects an invalid color and keeps entered data', async ({ page }) => {
    await gotoForms(page);
    await page.locator('#demo_name').fill('Jane Cooper');
    await page.getByLabel('I accept the terms').check();

    // The picker only writes valid hex to the hidden input; inject an invalid
    // value directly to prove the server-side constraint catches it.
    await page.locator('#demo_color').evaluate((input) => { input.value = 'blue'; });

    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page.getByText('This is not a valid hex color.')).toBeVisible();
    await expect(page.locator('#demo_name')).toHaveValue('Jane Cooper');
  });

  test('validates the otp length', async ({ page }) => {
    await gotoForms(page);
    await page.locator('#demo_name').fill('Jane Cooper');
    await page.getByLabel('I accept the terms').check();
    await page.locator('[data-controller="e9li--ux-toolkit--otp"] input').first().click();
    await page.keyboard.type('123');
    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page.getByText('This code should only contain digits.')).toBeVisible();
    await expect(page.getByLabel('Digit 1', { exact: true })).toHaveAttribute('aria-describedby', 'demo_code_error1');
  });
});
