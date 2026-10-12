import { expect, test } from '@playwright/test';

// Stimulus lazy-loads controllers; wait for module imports to settle before
// interacting with JS-driven controls.
async function gotoForms(page) {
  await page.goto('/forms');
  await page.waitForLoadState('networkidle');
  await page.waitForTimeout(300);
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
    await country.getByRole('button', { name: 'Switzerland' }).click();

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
  });
});
