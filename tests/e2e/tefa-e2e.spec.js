import { test, expect } from '@playwright/test';

async function loginAs(page, email, password) {
  await page.goto('/');
  await page.locator('input[type="email"]').fill(email);
  await page.locator('input[type="password"]').fill(password);
  await page.getByRole('button', { name: /sign in/i }).click();
}

async function logout(page) {
  const logoutBtn = page.locator('form[action$="/logout"] button[type="submit"]').first();
  if (await logoutBtn.count()) {
    await logoutBtn.click();
    await page.waitForURL('**/');
  }
}

test.describe('TEFA Javanica E2E Suite (Local)', () => {
  test('E2E-01: Autentikasi negatif & positif PIC + Logout (FR01)', async ({ page }) => {
    await page.goto('/');

    // Password salah harus menampilkan error dan tetap di halaman login
    await page.locator('input[type="email"]').fill('buastri@tefa.com');
    await page.locator('input[type="password"]').fill('passwordsalah');
    await page.getByRole('button', { name: /sign in/i }).click();

    await expect(page.getByText('Email atau Password Salah!')).toBeVisible();
    await expect(page).toHaveURL(/\/$/);

    // Login valid PIC -> masuk dashboard
    await page.locator('input[type="password"]').fill('kopi123');
    await page.getByRole('button', { name: /sign in/i }).click();
    await page.waitForURL('**/dashboard');

    await expect(page.locator('a[href$="/hpp-calculator"]').first()).toBeVisible();
    await expect(page.locator('a[href$="/users"]').first()).toBeVisible();

    // Logout -> kembali ke login & halaman tertutup tidak bisa diakses
    await logout(page);
    await page.goto('/dashboard');
    await expect(page).toHaveURL(/\/$/);
  });

  test('E2E-02: Kontrol akses RBAC Operator vs PIC (NR02)', async ({ page }) => {
    await loginAs(page, 'pakdeka@tefa.com', 'kopi123');
    await page.waitForURL('**/dashboard');

    // Menu manajerial khusus PIC tersembunyi di sidebar Operator
    await expect(page.locator('a[href$="/hpp-calculator"]')).toHaveCount(0);
    await expect(page.locator('a[href$="/users"]')).toHaveCount(0);

    // Akses paksa URL PIC harus mengembalikan HTTP 403
    const usersResp = await page.goto('/users');
    expect(usersResp?.status()).toBe(403);

    const hppResp = await page.goto('/hpp-calculator');
    expect(hppResp?.status()).toBe(403);

    // Halaman operasional sharing tetap bisa diakses Operator
    const prodResp = await page.goto('/production');
    expect(prodResp?.status()).toBe(200);

    await logout(page);
  });

  test('E2E-03: Render seluruh modul PIC tanpa error server/JS', async ({ page }) => {
    const pageErrors = [];
    page.on('pageerror', (err) => pageErrors.push(err.message));

    await loginAs(page, 'buastri@tefa.com', 'kopi123');
    await page.waitForURL('**/dashboard');

    const routes = [
      '/dashboard',
      '/production',
      '/inventory',
      '/log-kerja',
      '/hpp-calculator',
      '/master',
      '/sales',
      '/reports',
      '/users',
    ];

    for (const path of routes) {
      const response = await page.goto(path, { waitUntil: 'domcontentloaded' });
      expect(response?.status(), `Route ${path} harus 200`).toBe(200);
    }

    expect(pageErrors, `Error JS tidak terduga: ${pageErrors.join('; ')}`).toEqual([]);
  });

  test('E2E-04: Penerimaan & penghapusan stok Green Bean di Gudang (FR04)', async ({ page }) => {
    await loginAs(page, 'buastri@tefa.com', 'kopi123');
    await page.waitForURL('**/dashboard');

    await page.goto('/inventory');
    await page.getByRole('button', { name: /Tambah Stok/i }).click();

    const modal = page.locator('form:has(select[name="green_bean_id"])');
    await expect(modal).toBeVisible();

    const beanSelect = modal.locator('select[name="green_bean_id"]');
    await expect.poll(async () => beanSelect.locator('option:not([disabled])').count()).toBeGreaterThan(0);
    const firstValidValue = await beanSelect.locator('option:not([disabled])').first().getAttribute('value');
    await beanSelect.selectOption(firstValidValue);

    await modal.locator('input[x-model="formData.stok_kg"]').fill('5');

    const todayStr = await page.evaluate(() => {
      const d = new Date();
      return `${String(d.getDate()).padStart(2, '0')}/${String(d.getMonth() + 1).padStart(2, '0')}/${d.getFullYear()}`;
    });
    await modal.locator('input[name="tanggal_beli"]').fill(todayStr);
    await modal.locator('input[name="total_harga"]').fill('500000');

    // Verifikasi kalkulasi live harga per kg tampil di UI
    await expect(modal.getByText('100.000')).toBeVisible();

    await modal.getByRole('button', { name: /Simpan Data/i }).click();
    await page.waitForURL('**/inventory**');
    await expect(page.locator('body')).toContainText(/berhasil/i);

    // Cleanup: hapus baris uji dengan harga Rp 100.000/Kg dan stok 5 Kg agar DB tetap bersih
    page.once('dialog', (dialog) => dialog.accept());
    const testRow = page.locator('tbody tr').filter({ hasText: '5 Kg' }).filter({ hasText: '100.000' }).first();
    await expect(testRow).toBeVisible();
    await testRow.locator('button[title="Hapus Stok"]').click();
    await page.waitForURL('**/inventory**');
    await expect(page.locator('body')).toContainText(/dihapus/i);
  });

  test('E2E-05: Filter Laporan Keuangan, Kalkulator HPP, dan Search API (FR07, FR15)', async ({ page }) => {
    await loginAs(page, 'buastri@tefa.com', 'kopi123');
    await page.waitForURL('**/dashboard');

    // Cek render Kalkulator HPP
    await page.goto('/hpp-calculator');
    await expect(page.getByText('Riwayat Kalkulasi HPP')).toBeVisible();

    // Cek filter tanggal dan switch tab laporan
    await page.goto('/reports');
    await page.getByRole('button', { name: /Laporan Arus Kas/i }).click();
    await page.getByRole('button', { name: /Laporan Laba & Rugi/i }).click();
    await page.getByRole('button', { name: /Terapkan/i }).click();
    await expect(page).toHaveURL(/reports/);

    // Cek API Search global terautentikasi
    const searchRes = await page.evaluate(async () => {
      const r = await fetch('/internal-api/search?q=Arabika');
      return { status: r.status, data: await r.json() };
    });
    expect(searchRes.status).toBe(200);
    expect(Array.isArray(searchRes.data)).toBe(true);
    expect(searchRes.data.length).toBeGreaterThan(0);
  });

  test('E2E-06: Verifikasi BUG-08 (tabel Penjualan fit 1280x800) & BUG-10 (x-cloak Gudang)', async ({ page }) => {
    await loginAs(page, 'buastri@tefa.com', 'kopi123');
    await page.waitForURL('**/dashboard');

    await page.goto('/inventory');
    await expect(page.getByRole('button', { name: 'Proses Kemas' })).toBeHidden();

    await page.goto('/sales?tab=external');
    const overflow = await page.evaluate(() => {
      const container = document.querySelector('div.overflow-x-auto table');
      return container ? { scrollWidth: container.scrollWidth, clientWidth: container.parentElement.clientWidth } : null;
    });
    if (overflow) {
      expect(overflow.scrollWidth).toBeLessThanOrEqual(overflow.clientWidth + 2);
    }
  });
});
