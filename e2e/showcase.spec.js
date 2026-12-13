import { expect, test } from '@playwright/test';
import fs from 'node:fs';
import path from 'node:path';
import { connected } from './support.js';

const sections = [
  'buttons', 'badges', 'avatars', 'cards', 'kanban', 'tooltips', 'alerts', 'loading', 'progress',
  'form-inputs', 'textarea', 'composer', 'select', 'searchable-select', 'command', 'money-input',
  'contact-inputs', 'input-group', 'checks', 'radio', 'switch-toggle', 'pickers', 'color-picker',
  'tag-input', 'otp-input', 'rich-text', 'files', 'credentials', 'modals', 'sheet', 'dropdown',
  'tabs', 'breadcrumbs', 'pagination', 'navbar', 'side-nav', 'table', 'section-panel',
  'header-layout', 'design-tokens',
];

function section(page, id) {
  return page.locator(`#${id}`);
}

async function box(locator) {
  const value = await locator.boundingBox();
  expect(value, 'element has a box').toBeTruthy();
  return value;
}

test.describe('showcase', () => {
  test.beforeEach(async ({ page }) => {
    const failures = [];
    page.on('response', (response) => {
      const url = response.url();
      if (response.status() >= 400 && !url.endsWith('/favicon.ico')) {
        failures.push(`${response.status()} ${url}`);
      }
    });
    page.on('pageerror', (error) => failures.push(error.message));
    await page.goto('/');
    await expect(page.getByRole('heading', { name: 'Buttons' })).toBeVisible();
    page._assetFailures = failures;
  });

  test('loads assets and renders every section', async ({ page }) => {
    await expect(page).toHaveTitle(/Showcase/);
    for (const id of sections) {
      const root = section(page, id);
      await expect(root, id).toBeVisible();
      const size = await box(root);
      expect(size.height, id).toBeGreaterThan(24);
    }
    expect(page._assetFailures).toEqual([]);
    const dir = path.join(process.cwd(), 'artifacts', 'sections');
    fs.mkdirSync(dir, { recursive: true });
    await page.screenshot({ path: path.join(process.cwd(), 'artifacts', 'showcase-top.png') });
    for (const id of sections) {
      await section(page, id).screenshot({ path: path.join(dir, `${id}.png`) });
    }
  });

  test('sidebar groups collapse and jump to the selected component below the header', async ({ page }) => {
    const nav = page.getByRole('navigation', { name: 'Components' });
    const group = nav.getByRole('button', { name: 'Display' });
    const link = nav.getByRole('link', { name: 'Badges' });
    await connected(nav.locator('[data-controller="e9li--ux-toolkit--nav-group"]').first());
    await group.click();
    await expect(group).toHaveAttribute('aria-expanded', 'false');
    await expect(link).toBeHidden();
    await group.click();
    await link.click();
    await expect(page).toHaveURL(/#badges$/);
    await expect(link).toHaveAttribute('aria-current', 'location');
    const heading = await box(section(page, 'badges').getByRole('heading', { name: 'Badges' }));
    const header = await box(page.getByRole('banner').first());
    expect(heading.y).toBeGreaterThanOrEqual(header.y + header.height);
    expect(heading.y).toBeLessThan(page.viewportSize().height);
  });

  test('each preview discloses and copies its own Twig code', async ({ page }) => {
    const variants = section(page, 'buttons').locator('details').first();
    await connected(variants);
    const source = variants.locator('code');
    await expect(source).toBeHidden();
    await variants.getByText('Show code').click();
    await expect(source).toBeVisible();
    await expect(source).toContainText('<twig:e9li:Button variant="solid">Solid</twig:e9li:Button>');
    await expect(section(page, 'buttons').locator('details[open]')).toHaveCount(1);
    await variants.getByRole('button', { name: 'Copy' }).click();
    await expect(variants.getByRole('button', { name: 'Copied' })).toBeVisible();
    expect(await page.evaluate(() => navigator.clipboard.readText())).toBe(await source.textContent());
    await variants.getByText('Hide code').click();
    await expect(source).toBeHidden();
  });

  test('buttons, badges, avatars, and cards keep the control scale', async ({ page }) => {
    const buttons = section(page, 'buttons');
    const small = await box(buttons.getByRole('button', { name: 'Small', exact: true }));
    const medium = await box(buttons.getByRole('button', { name: 'Medium', exact: true }));
    const large = await box(buttons.getByRole('button', { name: 'Large', exact: true }));
    expect(small.height).toBeGreaterThanOrEqual(28);
    expect(small.height).toBeLessThanOrEqual(32);
    expect(medium.height).toBeGreaterThanOrEqual(32);
    expect(medium.height).toBeLessThanOrEqual(36);
    expect(large.height).toBeGreaterThanOrEqual(36);
    expect(large.height).toBeLessThanOrEqual(40);
    await expect(buttons.getByRole('button', { name: 'Disabled' })).toBeDisabled();
    await expect(buttons.getByRole('button', { name: 'Loading' })).toBeDisabled();
    await expect(buttons.getByRole('button', { name: 'With icon' }).locator('svg')).toBeVisible();
    await expect(buttons.getByRole('button', { name: 'Dashed muted' })).toHaveClass(/border-dashed/);
    const primary = buttons.getByRole('button', { name: 'Solid Primary', exact: true });
    const primaryBg = await primary.evaluate((el) => getComputedStyle(el).backgroundColor);
    const pageBg = await page.locator('body').evaluate((el) => getComputedStyle(el).backgroundColor);
    expect(primaryBg).not.toBe(pageBg);
    expect(primaryBg).not.toBe('rgba(0, 0, 0, 0)');

    const group = buttons.locator('[role="group"]');
    const left = await box(group.getByRole('button', { name: 'Left' }));
    const center = await box(group.getByRole('button', { name: 'Center' }));
    expect(Math.abs(center.x - (left.x + left.width))).toBeLessThanOrEqual(2);

    const badges = section(page, 'badges');
    await expect(badges.getByText('Outline', { exact: true })).toBeVisible();
    const dismiss = badges.getByRole('button', { name: 'Remove Twig' });
    await dismiss.click();
    await expect(dismiss).toHaveCount(0);
    await expect(badges.getByRole('button', { name: 'Remove Symfony' })).toBeVisible();
    await expect(section(page, 'avatars').getByText('JC')).toBeVisible();
    const avatar = section(page, 'avatars').getByText('JC');
    const circular = await avatar.evaluate((el) => parseFloat(getComputedStyle(el).borderRadius) >= el.offsetWidth / 2);
    expect(circular).toBe(true);

    for (const name of ['Default', 'Muted', 'Soft', 'Outline', 'Filled']) {
      await expect(section(page, 'cards').getByRole('heading', { name, exact: true })).toBeVisible();
    }
    const card = section(page, 'cards').locator('.e9li-card').first();
    const border = await card.evaluate((el) => getComputedStyle(el).borderTopWidth);
    expect(border).not.toBe('0px');
  });

  test('kanban move is stored by the live component', async ({ page }) => {
    const board = page.locator('[data-controller="e9li--ux-toolkit--kanban"]');
    await connected(board);
    await page.evaluate(() => {
      const card = document.querySelector('[data-kanban-card][data-id="privacy"]');
      const column = document.querySelector('[data-column="done"]');
      const dataTransfer = new DataTransfer();
      card.dispatchEvent(new DragEvent('dragstart', { bubbles: true, cancelable: true, dataTransfer }));
      column.dispatchEvent(new DragEvent('dragover', { bubbles: true, cancelable: true, dataTransfer }));
      column.dispatchEvent(new DragEvent('drop', { bubbles: true, cancelable: true, dataTransfer }));
    });
    const column = page.locator('[data-column="done"]');
    await expect(column.locator('[data-id="privacy"]')).toBeVisible();
    await expect(page.locator('[data-column="planned"] [data-id="privacy"]')).toHaveCount(0);
    // The controller moves the card optimistically; only the server updates counts.
    await expect(column.locator('header span')).toHaveText('2');
    await expect(page.locator('[data-column="planned"] header span')).toHaveText('0');
  });

  test('tooltips, alerts, loading, and progress', async ({ page }) => {
    const right = section(page, 'tooltips').locator('[data-controller="e9li--ux-toolkit--tooltip"]').nth(1);
    await connected(right);
    await right.getByRole('button', { name: 'Right' }).hover();
    const tip = right.locator('[role="tooltip"]');
    await expect.poll(() => tip.evaluate((el) => el.matches(':popover-open'))).toBe(true);
    await expect(tip).toContainText('Opens to the right');
    await expect(right.getByRole('button', { name: 'Right' })).toHaveAccessibleDescription('Opens to the right');
    const alerts = section(page, 'alerts').locator('[data-controller="e9li--ux-toolkit--dismiss"]');
    await connected(alerts.first());
    const before = await alerts.count();
    await section(page, 'alerts').getByRole('button', { name: 'Dismiss' }).click();
    await expect(alerts).toHaveCount(before - 1);
    await expect(section(page, 'loading')).toContainText('Fetching records');
    const bar = section(page, 'progress').getByRole('progressbar').first();
    await expect(bar).toHaveAttribute('aria-valuenow', '64');
    const fill = await bar.locator('div').evaluate((el) => el.style.width);
    expect(fill).toBe('64%');
  });

  test('fields, masks, tags, select, and credential', async ({ page }) => {
    const inputs = section(page, 'form-inputs');
    await inputs.getByLabel('Name').fill('Ada');
    await expect(inputs.getByLabel('Name')).toHaveValue('Ada');
    const errorBorder = await inputs.getByLabel('With error').evaluate((el) => getComputedStyle(el).borderTopColor);
    const okBorder = await inputs.getByLabel('Name').evaluate((el) => getComputedStyle(el).borderTopColor);
    expect(errorBorder).not.toBe(okBorder);
    await expect(inputs.getByText('Enter a valid value', { exact: true })).toBeVisible();

    const phone = section(page, 'contact-inputs').getByLabel('Phone');
    await phone.fill('+41 79 111 22 33');
    await expect(phone).toHaveValue('+41791112233');
    const money = section(page, 'money-input').getByLabel('Amount');
    await money.fill('99,5');
    await expect(money).toHaveValue('99.5');
    await money.fill('-123.456');
    await expect(money).toHaveValue('-123.456');

    const otp = section(page, 'otp-input').locator('[data-controller="e9li--ux-toolkit--otp"]');
    await otp.locator('input').first().click();
    await page.keyboard.type('654321');
    await expect(otp.locator('input[type="hidden"]')).toHaveValue('654321');

    const bio = section(page, 'textarea').getByLabel('Bio');
    await bio.fill('A note');
    await expect(bio).toHaveValue('A note');
    const tags = section(page, 'tag-input').locator('[data-controller="e9li--ux-toolkit--tag-input"]');
    await tags.getByRole('textbox').fill('beta');
    await tags.getByRole('textbox').press('Enter');
    await expect(tags.locator('input[type="hidden"]')).toHaveValue('design,urgent,beta');
    await tags.getByRole('button', { name: 'Remove urgent' }).click();
    await expect(tags.locator('input[type="hidden"]')).toHaveValue('design,beta');

    const inputGroup = section(page, 'input-group');
    await expect(inputGroup.getByText('https://', { exact: true })).toBeVisible();
    await inputGroup.getByLabel('Website').fill('e9li.com');
    const credential = section(page, 'credentials').locator('[data-controller="e9li--ux-toolkit--clipboard"]');
    await expect(credential.getByRole('button', { name: 'Copy' })).toBeVisible();
    await credential.getByRole('button', { name: 'Copy' }).click();
    await expect(credential.getByRole('button', { name: 'Copied' })).toBeVisible();
    expect(await page.evaluate(() => navigator.clipboard.readText())).toBe('sk_live_51e9li');

    await section(page, 'select').getByLabel('Role').selectOption('editor');
    await expect(section(page, 'select').getByLabel('Role')).toHaveValue('editor');
  });

  test('searchable selects', async ({ page }) => {
    const client = page.locator('[data-controller="e9li--ux-toolkit--searchable-select"]');
    await connected(client);
    await client.getByRole('button').click();
    await expect.poll(() => client.locator('[popover]').evaluate((el) => el.matches(':popover-open'))).toBe(true);
    await client.locator('input[type="search"]').fill('fr');
    await client.getByRole('option', { name: 'France' }).click();
    await expect(client.locator('input[type="hidden"]')).toHaveValue('fr');
    await expect(client.getByText('France').first()).toBeVisible();
    await expect.poll(() => client.locator('[popover]').evaluate((el) => el.matches(':popover-open'))).toBe(false);
    await client.getByRole('button').press('ArrowDown');
    const filter = client.getByRole('combobox');
    await expect(filter).toBeFocused();
    await expect(filter).toHaveValue('');
    await expect(client.getByRole('option', { name: 'France' })).toHaveAttribute('aria-selected', 'true');
    await filter.fill('Ger');
    await filter.press('ArrowDown');
    await expect(filter).toHaveAttribute('aria-activedescendant', await client.getByRole('option', { name: 'Germany' }).getAttribute('id'));
    await filter.press('Enter');
    await expect(client.locator('input[type="hidden"]')).toHaveValue('de');
    await expect(client.getByRole('button')).toBeFocused();

    const live = page.locator('[data-live-name-value="e9li:SearchableSelectLive"]');
    await live.scrollIntoViewIfNeeded();
    await live.locator('input[type="search"]').fill('ita');
    await expect(live.getByRole('button', { name: 'Italy' })).toBeVisible();
    await expect(live.getByRole('button', { name: 'Germany' })).toHaveCount(0);
    await live.getByRole('button', { name: 'Italy' }).click();
    await expect(live.locator('input[type="hidden"]')).toHaveValue('it');
    await expect(live.getByText('Italy').first()).toBeVisible();
  });

  test('command palette filters from the keyboard', async ({ page }) => {
    await connected(page.locator('[data-controller="e9li--ux-toolkit--command"]'));
    await page.keyboard.press('Meta+k');
    const dialog = page.locator('#showcase-command');
    await expect(dialog).toHaveJSProperty('open', true);
    await page.keyboard.type('kanban');
    await expect(dialog.getByRole('option', { name: /Kanban/ })).toBeVisible();
    await expect(dialog.locator('[role="option"]', { hasText: 'Theme builder' })).toBeHidden();
    await page.keyboard.press('ArrowDown');
    await expect(dialog.getByRole('option', { name: /Kanban/ })).toHaveAttribute('data-active', 'true');
    await page.keyboard.press('Escape');
    await expect(dialog).toHaveJSProperty('open', false);
  });

  test('date picker accepts Symfony locales and crosses month boundaries by keyboard', async ({ page }) => {
    const date = section(page, 'pickers').locator('[data-controller="e9li--ux-toolkit--datepicker"]');
    await date.evaluate((el) => {
      const copy = el.cloneNode(true);
      copy.setAttribute('data-e9li--ux-toolkit--datepicker-locale-value', 'de_CH');
      copy.querySelector('input').value = '2026-01-31';
      el.replaceWith(copy);
    });
    await connected(date);
    await date.getByRole('button', { name: 'Choose a date' }).click();
    await expect(date.locator('[data-iso="2026-01-31"]')).toBeFocused();
    await page.keyboard.press('ArrowLeft');
    await expect(date.locator('[data-iso="2026-01-30"]')).toBeFocused();
    await page.keyboard.press('ArrowRight');
    await page.keyboard.press('ArrowRight');
    await expect(date.locator('[data-iso="2026-02-01"]')).toBeFocused();
    await expect(date.locator('[data-calendar-grid]')).toContainText('Februar');
    await page.keyboard.press('Enter');
    await expect(page.locator('#demo-date')).toHaveValue('2026-02-01');
  });

  test('tag separators work for typing, pasted values and removal', async ({ page }) => {
    const tags = section(page, 'tag-input').locator('[data-controller="e9li--ux-toolkit--tag-input"]');
    await tags.evaluate((el) => {
      const copy = el.cloneNode(true);
      copy.setAttribute('data-e9li--ux-toolkit--tag-input-separator-value', ';');
      copy.querySelector('input[type=hidden]').value = 'first';
      el.replaceWith(copy);
    });
    await connected(tags);
    const input = tags.getByRole('textbox');
    await input.pressSequentially('a,b;');
    await input.fill('c;d;c');
    await input.press('Enter');
    await expect(tags.locator('input[type=hidden]')).toHaveValue('first;a,b;c;d');
    await tags.getByRole('button', { name: 'Remove a,b' }).click();
    await expect(tags.locator('input[type=hidden]')).toHaveValue('first;c;d');
  });

  test('date, time, and color pickers', async ({ page }) => {
    const pickers = section(page, 'pickers');
    const date = pickers.locator('[data-controller="e9li--ux-toolkit--datepicker"]');
    await connected(date);
    await pickers.getByRole('button', { name: 'Choose a date' }).click();
    await expect.poll(() => date.locator('[popover]').evaluate((el) => el.matches(':popover-open'))).toBe(true);
    const day = date.locator('[data-iso]').nth(12);
    const iso = await day.getAttribute('data-iso');
    await day.click();
    await expect(page.locator('#demo-date')).toHaveValue(iso);
    await expect(date.locator('[popover]')).toBeHidden();

    const time = pickers.locator('[data-controller="e9li--ux-toolkit--timepicker"]');
    await connected(time);
    await pickers.getByRole('button', { name: 'Choose a time' }).click();
    await expect.poll(() => time.locator('[popover]').evaluate((el) => el.matches(':popover-open'))).toBe(true);
    const hour = time.getByRole('button', { name: '14', exact: true });
    const minute = time.getByRole('button', { name: '30', exact: true });
    await hour.press('Enter');
    await expect(hour).toBeFocused();
    await minute.press('Enter');
    await expect(minute).toBeFocused();
    await expect(hour).toHaveAttribute('aria-pressed', 'true');
    await expect(minute).toHaveAttribute('aria-pressed', 'true');
    await expect(page.locator('#demo-time')).toHaveValue('14:30');

    const color = section(page, 'color-picker').locator('[data-controller="e9li--ux-toolkit--color-picker"]');
    await connected(color);
    await color.getByRole('button').first().click();
    await expect.poll(() => color.locator('[popover]').evaluate((el) => el.matches(':popover-open'))).toBe(true);
    await color.getByRole('button', { name: '#ef4444' }).click();
    await expect(color.locator('input[type="hidden"]')).toHaveValue('#ef4444');
    await expect(color.locator('input[type="color"]')).toHaveValue('#ef4444');
    await expect(color.getByRole('button').first()).toContainText('#ef4444');
    const swatch = await color.locator('[data-e9li--ux-toolkit--color-picker-target="swatch"]').evaluate((el) => getComputedStyle(el).backgroundColor);
    expect(swatch).not.toBe('rgba(0, 0, 0, 0)');
  });

  test('checkbox, radio, switch, composer, rich text, and file upload', async ({ page }) => {
    const checks = section(page, 'checks');
    await checks.getByLabel('Accept terms').check();
    await expect(checks.getByLabel('Accept terms')).toBeChecked();
    const free = section(page, 'radio').getByLabel('Free');
    await free.check();
    await expect(free).toBeChecked();
    const switches = section(page, 'switch-toggle');
    await switches.getByText('Enable feature', { exact: true }).click();
    await expect(switches.getByRole('switch', { name: /Enable feature/ })).not.toBeChecked();

    const composer = section(page, 'composer');
    await composer.getByRole('textbox').fill('Hello team');
    await composer.getByRole('button', { name: 'Send' }).click();
    await expect(page).toHaveURL(/message=Hello(\+|%20)team/);

    await page.goto('/#rich-text');
    await connected(section(page, 'rich-text').locator('[data-controller="e9li--ux-toolkit--rich-text"]'));
    const editor = section(page, 'rich-text').locator('[contenteditable]');
    await editor.click();
    await page.keyboard.type(' Hello');
    await section(page, 'rich-text').getByRole('button', { name: 'bold' }).click();
    await page.keyboard.type('Yes');
    await expect(section(page, 'rich-text').locator('textarea')).toHaveValue(/<b>Yes<\/b>/);

    await connected(section(page, 'files').locator('[data-controller="e9li--ux-toolkit--file-upload"]'));
    await section(page, 'files').locator('input[type="file"]').setInputFiles({
      name: 'sample.txt', mimeType: 'text/plain', buffer: Buffer.from('hello'),
    });
    await expect(section(page, 'files')).toContainText('sample.txt');
  });

  test('a disabled drop zone and a multi-file drop leave a single file untouched', async ({ page }) => {
    const upload = section(page, 'files').locator('[data-controller="e9li--ux-toolkit--file-upload"]');
    await connected(upload);
    const drop = (names) => upload.evaluate((el, files) => {
      const dataTransfer = new DataTransfer();
      for (const name of files) dataTransfer.items.add(new File(['text'], name));
      el.querySelector('input').dispatchEvent(new DragEvent('drop', { bubbles: true, dataTransfer }));
    }, names);
    await drop(['first.txt']);
    await expect(upload).toContainText('first.txt');
    await drop(['second.txt', 'third.txt']);
    await expect(upload).toContainText('first.txt');
    await upload.evaluate((el) => {
      const fieldset = document.createElement('fieldset');
      fieldset.disabled = true;
      el.before(fieldset);
      fieldset.append(el);
    });
    await connected(upload);
    await expect(upload.locator('input')).toBeDisabled();
    await drop(['disabled.txt']);
    await expect(upload).toContainText('first.txt');
    expect(await upload.locator('input').evaluate((el) => el.files[0].name)).toBe('first.txt');
  });

  test('dialogs, sheet, and dropdown', async ({ page }) => {
    const dialog = page.locator('#demo-modal');
    await connected(page.locator('#modals [data-controller="e9li--ux-toolkit--dialog"]').first());
    await page.getByRole('button', { name: 'Open dialog' }).click();
    await expect(dialog).toHaveJSProperty('open', true);
    await page.mouse.click(8, 8);
    await expect(dialog).toHaveJSProperty('open', false);
    await page.getByRole('button', { name: 'Open dialog' }).click();
    await page.keyboard.press('Escape');
    await expect(dialog).toHaveJSProperty('open', false);

    await page.locator('#modals').getByRole('button', { name: 'Delete' }).click();
    await expect(page.locator('#demo-modal-danger')).toHaveJSProperty('open', true);
    await page.keyboard.press('Escape');

    await connected(page.locator('#sheet [data-controller="e9li--ux-toolkit--dialog"]'));
    await page.getByRole('button', { name: 'Open sheet' }).click();
    const sheet = page.locator('#demo-sheet');
    await expect(sheet).toHaveJSProperty('open', true);
    await sheet.getByLabel('Status').selectOption('invited');
    await expect(sheet.getByLabel('Status')).toHaveValue('invited');
    await page.keyboard.press('Escape');
    await expect(sheet).toHaveJSProperty('open', false);

    const menu = section(page, 'dropdown');
    await connected(menu.locator('[data-controller="e9li--ux-toolkit--popover"]'));
    await menu.getByRole('button', { name: 'Actions' }).click();
    const panel = menu.locator('[role="menu"]');
    await expect(panel).toBeVisible();
    await expect.poll(() => panel.evaluate((el) => el.style.top !== '' && el.style.left !== '')).toBe(true);
    await menu.getByRole('menuitem', { name: 'Edit' }).click();
    await expect(panel).toBeHidden();
  });

  test('tabs, breadcrumbs, pagination, and side nav', async ({ page }) => {
    const tabs = section(page, 'tabs');
    await connected(tabs.locator('[data-controller="e9li--ux-toolkit--tabs"]'));
    await tabs.getByRole('tab', { name: 'Activity' }).click();
    await expect(tabs.getByRole('tab', { name: 'Activity' })).toHaveAttribute('aria-selected', 'true');
    await expect(tabs.getByRole('tabpanel', { name: 'Activity' })).toBeVisible();
    await expect(tabs.locator('[role="tabpanel"][data-value="activity"]')).toContainText('Activity panel.');
    await expect(tabs.locator('[role="tabpanel"][data-value="overview"]')).toBeHidden();
    await tabs.getByRole('tab', { name: 'Activity' }).press('ArrowLeft');
    await expect(tabs.getByRole('tab', { name: 'Overview' })).toHaveAttribute('aria-selected', 'true');

    await expect(section(page, 'breadcrumbs')).toContainText('Cards');
    await expect(section(page, 'pagination')).toContainText('Page 1 of 5');
    await expect(section(page, 'pagination').getByRole('button', { name: 'Previous' })).toBeDisabled();
    await section(page, 'pagination').getByRole('link', { name: 'Next' }).click();
    await expect(page).toHaveURL(/page=2#pagination$/);
    await expect(section(page, 'pagination')).toContainText('Page 2 of 5');

    await page.goto('/#side-nav');
    const nav = section(page, 'side-nav');
    await connected(nav.locator('[data-controller="e9li--ux-toolkit--nav-group"]'));
    const settings = nav.getByRole('button', { name: 'Settings' });
    await expect(settings).toHaveAttribute('aria-expanded', 'false');
    await settings.click();
    await expect(settings).toHaveAttribute('aria-expanded', 'true');
    await expect(nav.getByRole('link', { name: 'Theme' })).toBeVisible();
  });

  test('table, section panel, header, tokens, and dark mode', async ({ page }) => {
    const tables = section(page, 'table').getByRole('table');
    await expect(tables.first().getByRole('columnheader')).toHaveText(['Name', 'Role', 'Status']);
    await expect(tables.first()).toContainText('Nikolai Brusentsov');
    await expect(tables.last().getByRole('link', { name: 'Email Ada Lovelace' })).toHaveAttribute('href', 'mailto:ada@example.com');
    await expect(section(page, 'section-panel').getByLabel('Name')).toHaveValue('Jane Cooper');
    await expect(section(page, 'header-layout').getByRole('heading', { name: 'Team' })).toBeVisible();
    const swatch = section(page, 'design-tokens').locator('[style*="--ui-primary-500"]').first();
    await expect(swatch).toBeVisible();
    const swatchBg = await swatch.evaluate((el) => getComputedStyle(el).backgroundColor);
    expect(swatchBg).not.toBe('rgba(0, 0, 0, 0)');

    // Every shipped token is listed with its computed value.
    const tokenCells = section(page, 'design-tokens').locator('[data-token-value]');
    expect(await tokenCells.count()).toBe(73);
    await expect(section(page, 'design-tokens')).toContainText('--ui-bg-page');
    await expect(section(page, 'design-tokens')).toContainText('--ui-input-border');
    await expect(section(page, 'design-tokens')).toContainText('--ui-radius-default');
    await expect(section(page, 'design-tokens')).toContainText('--ui-z-tooltip');
    const bgPageValue = await section(page, 'design-tokens').locator('[data-token-value="--ui-bg-page"]').textContent();
    expect(bgPageValue).toContain('oklch');

    await connected(page.locator('[data-controller="e9li--ux-toolkit--dark-mode"]'));
    await page.getByRole('button', { name: 'Toggle dark mode' }).click();
    await expect.poll(() => page.evaluate(() => document.documentElement.classList.contains('dark'))).toBe(true);
    expect(await page.evaluate(() => localStorage.getItem('e9li-dark'))).toBe('1');
    await page.getByRole('button', { name: 'Toggle dark mode' }).click();
    await expect.poll(() => page.evaluate(() => document.documentElement.classList.contains('dark'))).toBe(false);
  });
});

test.describe('mobile showcase', () => {
  test.use({ viewport: { width: 390, height: 844 } });

  test('the component drawer closes on navigation and when switching to desktop', async ({ page }) => {
    await page.goto('/');
    const trigger = page.getByRole('button', { name: 'Open component menu' });
    const drawer = page.locator('#component-menu');
    await connected(page.locator('header [data-controller="e9li--ux-toolkit--dialog"]').first());
    await trigger.click();
    await drawer.getByRole('link', { name: 'Form Inputs' }).click();
    await expect(drawer).toHaveJSProperty('open', false);
    await expect(section(page, 'form-inputs')).toBeFocused();
    await trigger.click();
    await expect(drawer).toHaveJSProperty('open', true);
    await page.setViewportSize({ width: 1280, height: 900 });
    await expect(drawer).toHaveJSProperty('open', false);
    await expect(page.getByRole('navigation', { name: 'Components' })).toBeVisible();
  });

  test('sections stay within the screen', async ({ page }) => {
    await page.goto('/');
    await expect(page.getByRole('heading', { name: 'Buttons' })).toBeVisible();
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
    expect(overflow).toBeLessThanOrEqual(16);
    await page.screenshot({ path: path.join(process.cwd(), 'artifacts', 'showcase-mobile.png'), fullPage: true });
    await page.goto('/theme-builder');
    await expect(page.getByRole('heading', { name: 'Theme builder' })).toBeVisible();
    await page.screenshot({ path: path.join(process.cwd(), 'artifacts', 'theme-builder-mobile.png'), fullPage: false });
  });
});
