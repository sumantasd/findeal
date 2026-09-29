import { chromium } from 'playwright';

(async () => {
  const browser = await chromium.launch({ headless: true });
  const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
  await page.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle' });
  const header = await page.$('header');
  if (header) {
    await header.screenshot({ path: 'public/header_screenshot.png' });
    console.log('Header screenshot captured to public/header_screenshot.png');
  }
  await browser.close();
})();
