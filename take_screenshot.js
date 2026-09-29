import { chromium } from 'playwright';

(async () => {
  const browser = await chromium.launch({ headless: true });
  const page = await browser.newPage({ viewport: { width: 1440, height: 3600 } });
  await page.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle' });
  await page.screenshot({ path: 'public/homepage_screenshot.png', fullPage: true });
  console.log('Screenshot taken successfully at public/homepage_screenshot.png');
  await browser.close();
})();
