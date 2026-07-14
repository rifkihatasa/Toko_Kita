import { test, expect } from '@playwright/test';

test.describe('Advanced Features E2E Tests', () => {

  test.beforeEach(async ({ page }) => {
    // Login as Admin before each test in this suite
    await page.goto('/login');
    await page.fill('#email', 'admin@tokokita.com');
    await page.fill('#password', 'password');
    await page.click('button[type="submit"]');
    await expect(page).toHaveURL(/\/admin\/dashboard/);
  });

  test('Admin Dashboard should display all 5 KPI cards', async ({ page }) => {
    // Assert all 5 key metrics exist on the admin dashboard
    await expect(page.locator('#kpi-omzet')).toBeVisible();
    await expect(page.locator('#kpi-orders')).toBeVisible();
    await expect(page.locator('#kpi-products')).toBeVisible();
    await expect(page.locator('#kpi-customers')).toBeVisible();
    await expect(page.locator('#kpi-sellers')).toBeVisible();

    // Assert that the canvases for the charts are rendered
    await expect(page.locator('#salesTrendChart')).toBeVisible();
    await expect(page.locator('#topProductsChart')).toBeVisible();
    await expect(page.locator('#sellerPerformanceChart')).toBeVisible();
    await expect(page.locator('#orderStatusesChart')).toBeVisible();
    await expect(page.locator('#ratingAnalysisChart')).toBeVisible();
  });

  test('Should download PDF reports successfully', async ({ page }) => {
    // Test Laporan Produk PDF download
    const [productsPdfDownload] = await Promise.all([
      page.waitForEvent('download'),
      page.click('a:has-text("Produk (PDF)")')
    ]);
    expect(productsPdfDownload.suggestedFilename()).toContain('laporan-stok-');

    // Test Laporan Penjualan PDF download
    const [salesPdfDownload] = await Promise.all([
      page.waitForEvent('download'),
      page.click('a:has-text("Penjualan (PDF)")')
    ]);
    expect(salesPdfDownload.suggestedFilename()).toContain('laporan-penjualan-');

    // Test Laporan Pembayaran PDF download
    const [paymentsPdfDownload] = await Promise.all([
      page.waitForEvent('download'),
      page.click('a:has-text("Pembayaran (PDF)")')
    ]);
    expect(paymentsPdfDownload.suggestedFilename()).toContain('laporan-pembayaran-');

    // Test Laporan Customer PDF download
    const [customersPdfDownload] = await Promise.all([
      page.waitForEvent('download'),
      page.click('a:has-text("Customer (PDF)")')
    ]);
    expect(customersPdfDownload.suggestedFilename()).toContain('laporan-customer-');
  });

  test('Should download Excel spreadsheets successfully', async ({ page }) => {
    // Test Laporan Produk Excel download
    const [productsExcelDownload] = await Promise.all([
      page.waitForEvent('download'),
      page.click('a:has-text("Produk (Excel)")')
    ]);
    expect(productsExcelDownload.suggestedFilename()).toContain('rekap-produk-');

    // Test Laporan Penjualan Excel download
    const [salesExcelDownload] = await Promise.all([
      page.waitForEvent('download'),
      page.click('a:has-text("Penjualan (Excel)")')
    ]);
    expect(salesExcelDownload.suggestedFilename()).toContain('rekap-penjualan-');

    // Test Laporan Pembayaran Excel download
    const [paymentsExcelDownload] = await Promise.all([
      page.waitForEvent('download'),
      page.click('a:has-text("Pembayaran (Excel)")')
    ]);
    expect(paymentsExcelDownload.suggestedFilename()).toContain('rekap-pembayaran-');

    // Test Laporan Customer Excel download
    const [customersExcelDownload] = await Promise.all([
      page.waitForEvent('download'),
      page.click('a:has-text("Customer (Excel)")')
    ]);
    expect(customersExcelDownload.suggestedFilename()).toContain('rekap-customer-');

    // Test Laporan Order Excel download
    const [ordersExcelDownload] = await Promise.all([
      page.waitForEvent('download'),
      page.click('a:has-text("Order (Excel)")')
    ]);
    expect(ordersExcelDownload.suggestedFilename()).toContain('rekap-order-');
  });

  test('Should execute Platform Scheduler successfully from UI', async ({ page }) => {
    // Click manual run scheduler button
    await page.click('button:has-text("Jalankan Scheduler")');

    // Should reload back to dashboard showing success message
    await expect(page).toHaveURL(/\/admin\/dashboard/);
    await expect(page.locator('.alert-success')).toContainText('Scheduler platform berhasil dijalankan');
  });

});
