import { test, expect } from '@playwright/test';
import path from 'path';
import fs from 'fs';

// Minimal valid 1x1 pixel PNG (PNG signature + IHDR + IDAT + IEND)
const MINIMAL_PNG = Buffer.from(
  '89504e470d0a1a0a0000000d49484452000000010000000108020000009001' +
  '2e00000000c4944415478016360f8cfc00000000200016b28b330000000049454e44ae426082',
  'hex'
);

const DUMMY_IMAGE_PATH = path.join(process.cwd(), 'tests', 'dummy.png');

// Buat dummy PNG sekali sebelum semua test
test.beforeAll(async () => {
  fs.mkdirSync(path.dirname(DUMMY_IMAGE_PATH), { recursive: true });
  fs.writeFileSync(DUMMY_IMAGE_PATH, MINIMAL_PNG);
});

test.describe('End-to-End E-Commerce Flow Tests', () => {

  const testProductName = 'Produk Test E2E Playwright ' + Date.now();
  const testProductPrice = '120000';
  const testProductStock = '25';

  test('Seller product CRUD management', async ({ page }) => {
    // 1. Login as Seller
    await page.goto('/login');
    await page.fill('#email', 'budi@seller.com');
    await page.fill('#password', 'password');
    await page.click('button[type="submit"]');
    await expect(page).toHaveURL(/\/penjual\/dashboard/);

    // 2. Go to product index and click Create Product
    await page.goto('/penjual/products');
    await page.click('a:has-text("Tambah Produk Baru")');
    await expect(page).toHaveURL(/\/penjual\/products\/create/);

    // 3. Fill product details
    await page.fill('[name="name"]', testProductName);
    await page.selectOption('[name="category_id"]', { index: 1 }); // select first category (Elektronik)
    await page.fill('[name="description"]', 'Ini adalah deskripsi produk pengujian otomatis end-to-end.');
    await page.fill('[name="price"]', testProductPrice);
    await page.fill('[name="stock"]', testProductStock);
    await page.fill('[name="discount"]', '10'); // 10% discount

    // Submit form
    await page.click('button:has-text("Daftarkan Produk")');

    // 4. Verify created product on listings
    await expect(page).toHaveURL(/\/penjual\/products/);
    await expect(page.locator('.alert-success')).toContainText('Produk berhasil ditambahkan');

    // Search for the product
    await page.fill('input[name="search"]', testProductName);
    await page.press('input[name="search"]', 'Enter');
    await expect(page.locator('tbody')).toContainText(testProductName);

    // 5. View Product Details
    await page.click('a[title="Detail Produk"]');
    await expect(page.locator('h1')).toContainText(testProductName);
    await expect(page.locator('body')).toContainText('Budi Jaya Elektronik');
    await expect(page.locator('body')).toContainText('25 unit'); // stock

    // Go back and edit
    await page.click('a:has-text("Kembali ke Daftar")');
    await page.fill('input[name="search"]', testProductName);
    await page.press('input[name="search"]', 'Enter');
    
    // 6. Update Product details
    await page.click('a[title="Ubah Produk"]');
    await page.fill('[name="price"]', '150000'); // update price
    await page.fill('[name="stock"]', '30'); // update stock
    await page.click('button:has-text("Simpan Perubahan")');
    
    await expect(page).toHaveURL(/\/penjual\/products/);
    await expect(page.locator('.alert-success')).toContainText('Produk berhasil diperbarui');
  });

  test('Buyer catalog, cart, checkout, payment, order completion, and review', async ({ page }) => {
    // Gunakan produk dari seed data yang sudah ada dan TIDAK memiliki varian
    // agar form add-to-cart tidak memerlukan pemilihan varian (required)
    const seededProductName = 'Powerbank 10000mAh Fast Charging';

    // 1. Login as Buyer
    await page.goto('/login');
    await page.fill('#email', 'adi@buyer.com');
    await page.fill('#password', 'password');
    await page.click('button[type="submit"]');
    await expect(page).toHaveURL(/\/pembeli\/dashboard/);

    // 2. Browse products in home catalog
    await page.goto('/');
    await page.fill('input[name="search"]', seededProductName);
    await page.press('input[name="search"]', 'Enter');
    // h3 tidak ada link — klik tombol 'Detail' di dalam card produk
    await page.click(`.product-card:has(.product-name:has-text("${seededProductName}")) a:has-text("Detail")`);
    // Tunggu navigasi ke halaman detail produk selesai
    await page.waitForURL(/\/product\//);

    // 3. Add to Cart — quantity input is type="number" with id="quantity"
    // Wait for the purchase form to be visible (only shown for pembeli role)
    await expect(page.locator('#quantity')).toBeVisible();
    await page.fill('#quantity', '2');
    await page.click('button:has-text("Masukkan Keranjang")');
    await expect(page).toHaveURL(/\/cart/);
    await expect(page.locator('.alert-success')).toContainText('Produk berhasil ditambahkan ke keranjang');

    // 4. Checkout Order
    await page.fill('textarea[name="shipping_address"]', 'Jl. Sukajadi No. 123, Sukajadi, Kota Bandung');
    await page.selectOption('select[name="shipping_courier"]', 'JNE');
    await page.click('button:has-text("Proses Checkout")');

    // Verify order in buyer dashboard
    await expect(page).toHaveURL(/\/pembeli\/dashboard/);
    await expect(page.locator('.alert-success')).toContainText('Checkout berhasil');

    // 5. Open order detail and upload fake payment proof
    // Link di dashboard buyer: tombol 'Detail' (bukan 'Detail Pesanan')
    await page.click('a:has-text("Detail") >> nth=0');
    await page.waitForURL(/\/pembeli\/order\//);
    await page.selectOption('select[name="payment_method"]', 'Transfer Bank Mandiri');
    // Input amount adalah readonly — tidak perlu di-fill, nilai sudah otomatis dari grand_total
    
    // Unggah bukti pembayaran (dummy PNG valid)
    await page.setInputFiles('input[name="payment_proof"]', DUMMY_IMAGE_PATH);
    await page.click('button:has-text("Unggah Bukti Pembayaran")');
    await expect(page.locator('.alert-success')).toContainText('Bukti pembayaran berhasil diunggah');

    // Get order ID from current URL
    const url = page.url();
    const orderId = url.substring(url.lastIndexOf('/') + 1);

    // Logout buyer
    await page.click('button:has-text("Keluar")');

    // 6. Admin verify payment (reconciliation)
    await page.goto('/login');
    await page.fill('#email', 'admin@tokokita.com');
    await page.fill('#password', 'password');
    await page.click('button[type="submit"]');
    await page.goto('/admin/payments');
    
    // Find our payment and verify it
    await page.click(`form[action*="/payments/"][action*="/verify"] button >> nth=0`);
    await expect(page.locator('.alert-success')).toContainText('Pembayaran berhasil diverifikasi');
    await page.click('button:has-text("Logout")');

    // 7. Seller ship order
    await page.goto('/login');
    await page.fill('#email', 'budi@seller.com');
    await page.fill('#password', 'password');
    await page.click('button[type="submit"]');
    await page.goto('/penjual/orders');
    
    // Process Order
    await page.click(`a[href*="/penjual/orders/"] >> nth=0`);
    await page.click('button:has-text("Proses Pesanan")');
    await expect(page.locator('.alert-success')).toContainText('Status pesanan berhasil diperbarui');
    
    // Ship Order
    await page.fill('input[name="shipping_receipt_number"]', 'JNE1234567890');
    await page.click('button:has-text("Kirim Pesanan")');
    await expect(page.locator('.alert-success')).toContainText('Nomor resi pengiriman berhasil dimasukkan');
    // Seller logout: sidebar menggunakan button 'Logout'
    await page.click('button:has-text("Logout")');

    // 8. Buyer complete order
    await page.goto('/login');
    await page.fill('#email', 'adi@buyer.com');
    await page.fill('#password', 'password');
    await page.click('button[type="submit"]');
    await page.goto(`/pembeli/order/${orderId}`);
    
    // Teks button di order-detail: 'Konfirmasi Pesanan Diterima'
    await page.click('button:has-text("Konfirmasi Pesanan Diterima")');
    await expect(page.locator('.alert-success')).toContainText('Pesanan selesai');

    // 9. Buyer write review
    // select rating dengan ID dinamis berdasar item, gunakan name selector
    await page.selectOption('select[name="rating"]', '5');
    // comment di order-detail adalah type="text" bukan textarea
    await page.fill('input[name="comment"]', 'Barang sangat bagus, pengiriman super cepat! Mantap!');
    await page.click('button:has-text("Kirim Ulasan")');
    await expect(page.locator('.alert-success')).toContainText('Ulasan berhasil dikirim');

    // Logout buyer
    await page.click('button:has-text("Keluar")');

    // 10. Admin moderate review
    await page.goto('/login');
    await page.fill('#email', 'admin@tokokita.com');
    await page.fill('#password', 'password');
    await page.click('button[type="submit"]');
    await page.goto('/admin/reviews');
    
    // Approve / moderate review
    await page.click(`form[action*="/admin/reviews/"][action*="/moderate"] button >> nth=0`);
    await expect(page.locator('.alert-success')).toContainText('Status moderasi ulasan berhasil diperbarui');
  });

});
