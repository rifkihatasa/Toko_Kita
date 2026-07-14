import { test, expect } from '@playwright/test';

test.describe('Authentication & Authorization Tests', () => {
  
  test('Guest should be redirected to login when trying to access dashboard', async ({ page }) => {
    await page.goto('/pembeli/dashboard');
    // RoleMiddleware hanya flash error untuk user yang sudah login; guest hanya di-redirect
    await expect(page).toHaveURL(/\/login/);
  });

  test('Should show error on login failure', async ({ page }) => {
    await page.goto('/login');
    await page.fill('#email', 'wrong@user.com');
    await page.fill('#password', 'wrongpassword');
    await page.click('button[type="submit"]');

    await expect(page.locator('.alert-error')).toBeVisible();
    await expect(page.locator('.alert-error')).toContainText('Email atau password salah');
  });

  test('Buyer login, dashboard access, and logout', async ({ page }) => {
    await page.goto('/login');
    await page.fill('#email', 'adi@buyer.com');
    await page.fill('#password', 'password');
    await page.click('button[type="submit"]');

    // Should redirect to buyer dashboard
    await expect(page).toHaveURL(/\/pembeli\/dashboard/);
    await expect(page.locator('h1')).toContainText('Dashboard Pembeli');
    // Buyer navbar shows greeting with name
    await expect(page.locator('.buyer-navbar')).toContainText('Adi Nugroho');

    // Logout
    await page.click('button:has-text("Keluar")');
    await expect(page).toHaveURL(/\/login/);
    await expect(page.locator('.alert-success')).toContainText('Anda berhasil logout');
  });

  test('Seller login and role restriction check', async ({ page }) => {
    // Login as Seller
    await page.goto('/login');
    await page.fill('#email', 'budi@seller.com');
    await page.fill('#password', 'password');
    await page.click('button[type="submit"]');

    await expect(page).toHaveURL(/\/penjual\/dashboard/);
    await expect(page.locator('.sidebar')).toContainText('Budi Setiawan');

    // Try to access admin dashboard
    await page.goto('/admin/dashboard');
    // Should be redirected back to seller dashboard with an error
    await expect(page).toHaveURL(/\/penjual\/dashboard/);
    await expect(page.locator('.alert-error')).toContainText('Anda tidak memiliki akses');
  });

  test('Admin login and access control check', async ({ page }) => {
    // Login as Admin
    await page.goto('/login');
    await page.fill('#email', 'admin@tokokita.com');
    await page.fill('#password', 'password');
    await page.click('button[type="submit"]');

    await expect(page).toHaveURL(/\/admin\/dashboard/);
    await expect(page.locator('.sidebar')).toContainText('Admin TokoKita');
  });

});
