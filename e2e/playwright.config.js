import { defineConfig } from '@playwright/test';

const baseURL = process.env.E9LI_BASE_URL || 'http://127.0.0.1:4101';

export default defineConfig({
  webServer: process.env.E9LI_BASE_URL ? undefined : {
    cwd: '../showcase',
    command: 'php -S 127.0.0.1:4101 -t public public/index.php',
    stderr: process.env.DEBUG ? 'pipe' : 'ignore',
    url: baseURL,
    reuseExistingServer: !process.env.CI,
  },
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
    baseURL,
    viewport: { width: 1280, height: 900 },
    launchOptions: {
      executablePath: process.env.E9LI_BROWSER_PATH,
    },
    permissions: ['clipboard-read', 'clipboard-write'],
    trace: 'retain-on-failure',
  },
});
