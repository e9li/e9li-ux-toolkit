import { defineConfig } from '@playwright/test';

export default defineConfig({
  testDir: '.',
  testMatch: '**/*.spec.js',
  timeout: 60_000,
  expect: { timeout: 8_000 },
  fullyParallel: false,
  workers: 1,
  retries: 0,
  reporter: [['list']],
  outputDir: './test-results',
  use: {
    baseURL: process.env.E9LI_BASE_URL || 'http://127.0.0.1:4101',
    viewport: { width: 1280, height: 900 },
    // Stock Google Chrome is not installed. Helium is a local Chromium build.
    // executablePath belongs in launchOptions; a top-level key is ignored and
    // Playwright then looks for its own headless shell.
    launchOptions: {
      executablePath: '/Applications/Helium.app/Contents/MacOS/Helium',
    },
    permissions: ['clipboard-read', 'clipboard-write'],
    trace: 'retain-on-failure',
  },
});
