export default async function run(page, ui) {
  await page.goto('http://localhost/Projects/daily_report_system/login.php');
  await page.waitForSelector('#username');
  await page.fill('#username', 'Rohit');
  await page.fill('#password', '12345');
  await page.click('#loginBtn');
  await page.waitForTimeout(2500);
  const url = page.url();
  await page.goto('http://localhost/Projects/daily_report_system/employees.php');
  await page.waitForTimeout(1000);
  const barText = await page.evaluate(() => {
    const bar = document.querySelector('.w3-bar');
    return bar ? bar.innerText.replace(/\n/g, ' | ') : 'NO BAR FOUND';
  });
  const logoutVisible = await page.evaluate(() => {
    const btns = Array.from(document.querySelectorAll('button'));
    const lb = btns.find(b => b.textContent.trim() === 'Logout');
    if (!lb) return 'NO LOGOUT BUTTON';
    const r = lb.getBoundingClientRect();
    return { text: lb.textContent.trim(), visible: r.width > 0 && r.height > 0, rect: { x: r.x, y: r.y, w: r.width, h: r.height } };
  });
  return { url, barText, logoutVisible };
}
