# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: crud.spec.js >> End-to-End E-Commerce Flow Tests >> Buyer catalog, cart, checkout, payment, order completion, and review
- Location: tests\playwright\crud.spec.js:64:3

# Error details

```
Test timeout of 30000ms exceeded.
```

```
Error: page.click: Test timeout of 30000ms exceeded.
Call log:
  - waiting for locator('a:has-text("Detail Pesanan")').first()

```

# Page snapshot

```yaml
- generic [active] [ref=e1]:
  - navigation [ref=e2]:
    - link " Toko Kita" [ref=e3] [cursor=pointer]:
      - /url: http://127.0.0.1:8000
      - generic [ref=e4]: 
      - text: Toko Kita
    - list [ref=e5]:
      - listitem [ref=e6]:
        - link " Jelajah Produk" [ref=e7] [cursor=pointer]:
          - /url: http://127.0.0.1:8000
          - generic [ref=e8]: 
          - text: Jelajah Produk
      - listitem [ref=e9]:
        - link " Keranjang" [ref=e10] [cursor=pointer]:
          - /url: http://127.0.0.1:8000/cart
          - generic [ref=e11]: 
          - text: Keranjang
      - listitem [ref=e12]:
        - link " Pesanan Saya" [ref=e13] [cursor=pointer]:
          - /url: http://127.0.0.1:8000/pembeli/dashboard
          - generic [ref=e14]: 
          - text: Pesanan Saya
    - generic [ref=e15]:
      - generic [ref=e16]: Halo, Adi Nugroho
      - button " Keluar" [ref=e18] [cursor=pointer]:
        - generic [ref=e19]: 
        - text: Keluar
  - main [ref=e20]:
    - generic [ref=e22]:
      - generic [ref=e23]: 
      - generic [ref=e24]: Checkout berhasil! Silakan lakukan pembayaran untuk pesanan Anda.
    - generic [ref=e25]:
      - generic [ref=e26]:
        - generic [ref=e27]:
          - heading "Dashboard Pembeli" [level=1] [ref=e28]
          - paragraph [ref=e29]: Kelola pesanan, unggah bukti pembayaran, dan pantau status pengiriman.
        - generic [ref=e30]:
          - generic [ref=e31]: Saldo Belanja / Total Akun
          - generic [ref=e32]: adi@buyer.com
      - generic [ref=e33]:
        - heading "Riwayat Pesanan Anda" [level=2] [ref=e34]
        - table [ref=e36]:
          - rowgroup [ref=e37]:
            - row "Tanggal Pesan Nomor Invoice Toko Penjual Total Pembayaran Metode Kirim Status Pesanan Aksi" [ref=e38]:
              - columnheader "Tanggal Pesan" [ref=e39]
              - columnheader "Nomor Invoice" [ref=e40]
              - columnheader "Toko Penjual" [ref=e41]
              - columnheader "Total Pembayaran" [ref=e42]
              - columnheader "Metode Kirim" [ref=e43]
              - columnheader "Status Pesanan" [ref=e44]
              - columnheader "Aksi" [ref=e45]
          - rowgroup [ref=e46]:
            - row "2026-07-14 13:56 INV-20260714-VQJSK  Budi Jaya Elektronik Rp 232.000 JNE pending  Detail" [ref=e47]:
              - cell "2026-07-14 13:56" [ref=e48]
              - cell "INV-20260714-VQJSK" [ref=e49]:
                - strong [ref=e50]: INV-20260714-VQJSK
              - cell " Budi Jaya Elektronik" [ref=e51]:
                - generic [ref=e52]:
                  - generic [ref=e53]: 
                  - text: Budi Jaya Elektronik
              - cell "Rp 232.000" [ref=e54]:
                - strong [ref=e55]: Rp 232.000
              - cell "JNE" [ref=e56]
              - cell "pending" [ref=e57]:
                - generic [ref=e58]: pending
              - cell " Detail" [ref=e59]:
                - link " Detail" [ref=e60] [cursor=pointer]:
                  - /url: http://127.0.0.1:8000/pembeli/order/102
                  - generic [ref=e61]: 
                  - text: Detail
            - row "2026-07-14 13:55 INV-20260714-YQGVU  Budi Jaya Elektronik Rp 232.000 JNE pending  Detail" [ref=e62]:
              - cell "2026-07-14 13:55" [ref=e63]
              - cell "INV-20260714-YQGVU" [ref=e64]:
                - strong [ref=e65]: INV-20260714-YQGVU
              - cell " Budi Jaya Elektronik" [ref=e66]:
                - generic [ref=e67]:
                  - generic [ref=e68]: 
                  - text: Budi Jaya Elektronik
              - cell "Rp 232.000" [ref=e69]:
                - strong [ref=e70]: Rp 232.000
              - cell "JNE" [ref=e71]
              - cell "pending" [ref=e72]:
                - generic [ref=e73]: pending
              - cell " Detail" [ref=e74]:
                - link " Detail" [ref=e75] [cursor=pointer]:
                  - /url: http://127.0.0.1:8000/pembeli/order/101
                  - generic [ref=e76]: 
                  - text: Detail
            - row "2026-07-13 15:19 INV-20260713-0077  Budi Jaya Elektronik Rp 434.000 TIKI completed  Detail" [ref=e77]:
              - cell "2026-07-13 15:19" [ref=e78]
              - cell "INV-20260713-0077" [ref=e79]:
                - strong [ref=e80]: INV-20260713-0077
              - cell " Budi Jaya Elektronik" [ref=e81]:
                - generic [ref=e82]:
                  - generic [ref=e83]: 
                  - text: Budi Jaya Elektronik
              - cell "Rp 434.000" [ref=e84]:
                - strong [ref=e85]: Rp 434.000
              - cell "TIKI" [ref=e86]
              - cell "completed" [ref=e87]:
                - generic [ref=e88]: completed
              - cell " Detail" [ref=e89]:
                - link " Detail" [ref=e90] [cursor=pointer]:
                  - /url: http://127.0.0.1:8000/pembeli/order/77
                  - generic [ref=e91]: 
                  - text: Detail
            - row "2026-07-12 01:07 INV-20260712-0069  Budi Jaya Elektronik Rp 532.000 POS shipping  Detail" [ref=e92]:
              - cell "2026-07-12 01:07" [ref=e93]
              - cell "INV-20260712-0069" [ref=e94]:
                - strong [ref=e95]: INV-20260712-0069
              - cell " Budi Jaya Elektronik" [ref=e96]:
                - generic [ref=e97]:
                  - generic [ref=e98]: 
                  - text: Budi Jaya Elektronik
              - cell "Rp 532.000" [ref=e99]:
                - strong [ref=e100]: Rp 532.000
              - cell "POS" [ref=e101]
              - cell "shipping" [ref=e102]:
                - generic [ref=e103]: shipping
              - cell " Detail" [ref=e104]:
                - link " Detail" [ref=e105] [cursor=pointer]:
                  - /url: http://127.0.0.1:8000/pembeli/order/69
                  - generic [ref=e106]: 
                  - text: Detail
            - row "2026-07-11 06:14 INV-20260711-0055  Galeri Busana Dewi Rp 978.000 JNE completed  Detail" [ref=e107]:
              - cell "2026-07-11 06:14" [ref=e108]
              - cell "INV-20260711-0055" [ref=e109]:
                - strong [ref=e110]: INV-20260711-0055
              - cell " Galeri Busana Dewi" [ref=e111]:
                - generic [ref=e112]:
                  - generic [ref=e113]: 
                  - text: Galeri Busana Dewi
              - cell "Rp 978.000" [ref=e114]:
                - strong [ref=e115]: Rp 978.000
              - cell "JNE" [ref=e116]
              - cell "completed" [ref=e117]:
                - generic [ref=e118]: completed
              - cell " Detail" [ref=e119]:
                - link " Detail" [ref=e120] [cursor=pointer]:
                  - /url: http://127.0.0.1:8000/pembeli/order/55
                  - generic [ref=e121]: 
                  - text: Detail
            - row "2026-07-01 18:49 INV-20260701-0083  Budi Jaya Elektronik Rp 713.000 JNE completed  Detail" [ref=e122]:
              - cell "2026-07-01 18:49" [ref=e123]
              - cell "INV-20260701-0083" [ref=e124]:
                - strong [ref=e125]: INV-20260701-0083
              - cell " Budi Jaya Elektronik" [ref=e126]:
                - generic [ref=e127]:
                  - generic [ref=e128]: 
                  - text: Budi Jaya Elektronik
              - cell "Rp 713.000" [ref=e129]:
                - strong [ref=e130]: Rp 713.000
              - cell "JNE" [ref=e131]
              - cell "completed" [ref=e132]:
                - generic [ref=e133]: completed
              - cell " Detail" [ref=e134]:
                - link " Detail" [ref=e135] [cursor=pointer]:
                  - /url: http://127.0.0.1:8000/pembeli/order/83
                  - generic [ref=e136]: 
                  - text: Detail
            - row "2026-06-30 00:24 INV-20260630-0090  Warung Organik Bu Siti Rp 132.000 POS shipping  Detail" [ref=e137]:
              - cell "2026-06-30 00:24" [ref=e138]
              - cell "INV-20260630-0090" [ref=e139]:
                - strong [ref=e140]: INV-20260630-0090
              - cell " Warung Organik Bu Siti" [ref=e141]:
                - generic [ref=e142]:
                  - generic [ref=e143]: 
                  - text: Warung Organik Bu Siti
              - cell "Rp 132.000" [ref=e144]:
                - strong [ref=e145]: Rp 132.000
              - cell "POS" [ref=e146]
              - cell "shipping" [ref=e147]:
                - generic [ref=e148]: shipping
              - cell " Detail" [ref=e149]:
                - link " Detail" [ref=e150] [cursor=pointer]:
                  - /url: http://127.0.0.1:8000/pembeli/order/90
                  - generic [ref=e151]: 
                  - text: Detail
            - row "2026-06-29 12:51 INV-20260629-0056  Warung Organik Bu Siti Rp 260.000 POS completed  Detail" [ref=e152]:
              - cell "2026-06-29 12:51" [ref=e153]
              - cell "INV-20260629-0056" [ref=e154]:
                - strong [ref=e155]: INV-20260629-0056
              - cell " Warung Organik Bu Siti" [ref=e156]:
                - generic [ref=e157]:
                  - generic [ref=e158]: 
                  - text: Warung Organik Bu Siti
              - cell "Rp 260.000" [ref=e159]:
                - strong [ref=e160]: Rp 260.000
              - cell "POS" [ref=e161]
              - cell "completed" [ref=e162]:
                - generic [ref=e163]: completed
              - cell " Detail" [ref=e164]:
                - link " Detail" [ref=e165] [cursor=pointer]:
                  - /url: http://127.0.0.1:8000/pembeli/order/56
                  - generic [ref=e166]: 
                  - text: Detail
            - row "2026-06-28 04:10 INV-20260628-0054  Galeri Busana Dewi Rp 35.000 JNE completed  Detail" [ref=e167]:
              - cell "2026-06-28 04:10" [ref=e168]
              - cell "INV-20260628-0054" [ref=e169]:
                - strong [ref=e170]: INV-20260628-0054
              - cell " Galeri Busana Dewi" [ref=e171]:
                - generic [ref=e172]:
                  - generic [ref=e173]: 
                  - text: Galeri Busana Dewi
              - cell "Rp 35.000" [ref=e174]:
                - strong [ref=e175]: Rp 35.000
              - cell "JNE" [ref=e176]
              - cell "completed" [ref=e177]:
                - generic [ref=e178]: completed
              - cell " Detail" [ref=e179]:
                - link " Detail" [ref=e180] [cursor=pointer]:
                  - /url: http://127.0.0.1:8000/pembeli/order/54
                  - generic [ref=e181]: 
                  - text: Detail
            - row "2026-06-21 21:08 INV-20260621-0098  Budi Jaya Elektronik Rp 368.100 JNE completed  Detail" [ref=e182]:
              - cell "2026-06-21 21:08" [ref=e183]
              - cell "INV-20260621-0098" [ref=e184]:
                - strong [ref=e185]: INV-20260621-0098
              - cell " Budi Jaya Elektronik" [ref=e186]:
                - generic [ref=e187]:
                  - generic [ref=e188]: 
                  - text: Budi Jaya Elektronik
              - cell "Rp 368.100" [ref=e189]:
                - strong [ref=e190]: Rp 368.100
              - cell "JNE" [ref=e191]
              - cell "completed" [ref=e192]:
                - generic [ref=e193]: completed
              - cell " Detail" [ref=e194]:
                - link " Detail" [ref=e195] [cursor=pointer]:
                  - /url: http://127.0.0.1:8000/pembeli/order/98
                  - generic [ref=e196]: 
                  - text: Detail
        - navigation "Pagination Navigation" [ref=e198]:
          - generic [ref=e199]:
            - text: « Previous
            - link "Next »" [ref=e200] [cursor=pointer]:
              - /url: http://127.0.0.1:8000/pembeli/dashboard?page=2
          - generic [ref=e201]:
            - paragraph [ref=e203]: Showing 1 to 10 of 13 results
            - generic [ref=e205]:
              - generic "&laquo; Previous" [ref=e206]:
                - img [ref=e208]
              - generic [ref=e210]: "1"
              - link "Go to page 2" [ref=e211] [cursor=pointer]:
                - /url: http://127.0.0.1:8000/pembeli/dashboard?page=2
                - text: "2"
              - link "Next &raquo;" [ref=e212] [cursor=pointer]:
                - /url: http://127.0.0.1:8000/pembeli/dashboard?page=2
                - img [ref=e213]
  - contentinfo [ref=e215]:
    - paragraph [ref=e216]: © 2026 Toko Kita. Skripsi Web Application - All Rights Reserved.
```

# Test source

```ts
  3   | 
  4   | test.describe('End-to-End E-Commerce Flow Tests', () => {
  5   | 
  6   |   const testProductName = 'Produk Test E2E Playwright ' + Date.now();
  7   |   const testProductPrice = '120000';
  8   |   const testProductStock = '25';
  9   | 
  10  |   test('Seller product CRUD management', async ({ page }) => {
  11  |     // 1. Login as Seller
  12  |     await page.goto('/login');
  13  |     await page.fill('#email', 'budi@seller.com');
  14  |     await page.fill('#password', 'password');
  15  |     await page.click('button[type="submit"]');
  16  |     await expect(page).toHaveURL(/\/penjual\/dashboard/);
  17  | 
  18  |     // 2. Go to product index and click Create Product
  19  |     await page.goto('/penjual/products');
  20  |     await page.click('a:has-text("Tambah Produk Baru")');
  21  |     await expect(page).toHaveURL(/\/penjual\/products\/create/);
  22  | 
  23  |     // 3. Fill product details
  24  |     await page.fill('[name="name"]', testProductName);
  25  |     await page.selectOption('[name="category_id"]', { index: 1 }); // select first category (Elektronik)
  26  |     await page.fill('[name="description"]', 'Ini adalah deskripsi produk pengujian otomatis end-to-end.');
  27  |     await page.fill('[name="price"]', testProductPrice);
  28  |     await page.fill('[name="stock"]', testProductStock);
  29  |     await page.fill('[name="discount"]', '10'); // 10% discount
  30  | 
  31  |     // Submit form
  32  |     await page.click('button:has-text("Daftarkan Produk")');
  33  | 
  34  |     // 4. Verify created product on listings
  35  |     await expect(page).toHaveURL(/\/penjual\/products/);
  36  |     await expect(page.locator('.alert-success')).toContainText('Produk berhasil ditambahkan');
  37  | 
  38  |     // Search for the product
  39  |     await page.fill('input[name="search"]', testProductName);
  40  |     await page.press('input[name="search"]', 'Enter');
  41  |     await expect(page.locator('tbody')).toContainText(testProductName);
  42  | 
  43  |     // 5. View Product Details
  44  |     await page.click('a[title="Detail Produk"]');
  45  |     await expect(page.locator('h1')).toContainText(testProductName);
  46  |     await expect(page.locator('body')).toContainText('Budi Jaya Elektronik');
  47  |     await expect(page.locator('body')).toContainText('25 unit'); // stock
  48  | 
  49  |     // Go back and edit
  50  |     await page.click('a:has-text("Kembali ke Daftar")');
  51  |     await page.fill('input[name="search"]', testProductName);
  52  |     await page.press('input[name="search"]', 'Enter');
  53  |     
  54  |     // 6. Update Product details
  55  |     await page.click('a[title="Ubah Produk"]');
  56  |     await page.fill('[name="price"]', '150000'); // update price
  57  |     await page.fill('[name="stock"]', '30'); // update stock
  58  |     await page.click('button:has-text("Simpan Perubahan")');
  59  |     
  60  |     await expect(page).toHaveURL(/\/penjual\/products/);
  61  |     await expect(page.locator('.alert-success')).toContainText('Produk berhasil diperbarui');
  62  |   });
  63  | 
  64  |   test('Buyer catalog, cart, checkout, payment, order completion, and review', async ({ page }) => {
  65  |     // Gunakan produk dari seed data yang sudah ada dan TIDAK memiliki varian
  66  |     // agar form add-to-cart tidak memerlukan pemilihan varian (required)
  67  |     const seededProductName = 'Powerbank 10000mAh Fast Charging';
  68  | 
  69  |     // 1. Login as Buyer
  70  |     await page.goto('/login');
  71  |     await page.fill('#email', 'adi@buyer.com');
  72  |     await page.fill('#password', 'password');
  73  |     await page.click('button[type="submit"]');
  74  |     await expect(page).toHaveURL(/\/pembeli\/dashboard/);
  75  | 
  76  |     // 2. Browse products in home catalog
  77  |     await page.goto('/');
  78  |     await page.fill('input[name="search"]', seededProductName);
  79  |     await page.press('input[name="search"]', 'Enter');
  80  |     // h3 tidak ada link — klik tombol 'Detail' di dalam card produk
  81  |     await page.click(`.product-card:has(.product-name:has-text("${seededProductName}")) a:has-text("Detail")`);
  82  |     // Tunggu navigasi ke halaman detail produk selesai
  83  |     await page.waitForURL(/\/product\//);
  84  | 
  85  |     // 3. Add to Cart — quantity input is type="number" with id="quantity"
  86  |     // Wait for the purchase form to be visible (only shown for pembeli role)
  87  |     await expect(page.locator('#quantity')).toBeVisible();
  88  |     await page.fill('#quantity', '2');
  89  |     await page.click('button:has-text("Masukkan Keranjang")');
  90  |     await expect(page).toHaveURL(/\/cart/);
  91  |     await expect(page.locator('.alert-success')).toContainText('Produk berhasil ditambahkan ke keranjang');
  92  | 
  93  |     // 4. Checkout Order
  94  |     await page.fill('textarea[name="shipping_address"]', 'Jl. Sukajadi No. 123, Sukajadi, Kota Bandung');
  95  |     await page.selectOption('select[name="shipping_courier"]', 'JNE');
  96  |     await page.click('button:has-text("Proses Checkout")');
  97  | 
  98  |     // Verify order in buyer dashboard
  99  |     await expect(page).toHaveURL(/\/pembeli\/dashboard/);
  100 |     await expect(page.locator('.alert-success')).toContainText('Checkout berhasil');
  101 | 
  102 |     // 5. Open order detail and upload fake payment proof
> 103 |     await page.click('a:has-text("Detail Pesanan") >> nth=0');
      |                ^ Error: page.click: Test timeout of 30000ms exceeded.
  104 |     await page.selectOption('select[name="payment_method"]', 'Transfer Bank Mandiri');
  105 |     await page.fill('input[name="amount"]', '300000'); // grand total approximation
  106 |     
  107 |     // Create a dummy image for upload
  108 |     const dummyFilePath = path.join(process.cwd(), 'tests', 'dummy.png');
  109 |     // Ensure the folder exists
  110 |     const fs = require('fs');
  111 |     if (!fs.existsSync(path.dirname(dummyFilePath))) {
  112 |         fs.mkdirSync(path.dirname(dummyFilePath), { recursive: true });
  113 |     }
  114 |     fs.writeFileSync(dummyFilePath, 'dummy content');
  115 |     
  116 |     await page.setInputFiles('input[name="payment_proof"]', dummyFilePath);
  117 |     await page.click('button:has-text("Unggah Bukti Pembayaran")');
  118 |     await expect(page.locator('.alert-success')).toContainText('Bukti pembayaran berhasil diunggah');
  119 | 
  120 |     // Get order ID from current URL
  121 |     const url = page.url();
  122 |     const orderId = url.substring(url.lastIndexOf('/') + 1);
  123 | 
  124 |     // Logout buyer
  125 |     await page.click('button:has-text("Keluar")');
  126 | 
  127 |     // 6. Admin verify payment (reconciliation)
  128 |     await page.goto('/login');
  129 |     await page.fill('#email', 'admin@tokokita.com');
  130 |     await page.fill('#password', 'password');
  131 |     await page.click('button[type="submit"]');
  132 |     await page.goto('/admin/payments');
  133 |     
  134 |     // Find our payment and verify it
  135 |     await page.click(`form[action*="/payments/"][action*="/verify"] button >> nth=0`);
  136 |     await expect(page.locator('.alert-success')).toContainText('Pembayaran berhasil diverifikasi');
  137 |     await page.click('button:has-text("Logout")');
  138 | 
  139 |     // 7. Seller ship order
  140 |     await page.goto('/login');
  141 |     await page.fill('#email', 'budi@seller.com');
  142 |     await page.fill('#password', 'password');
  143 |     await page.click('button[type="submit"]');
  144 |     await page.goto('/penjual/orders');
  145 |     
  146 |     // Process Order
  147 |     await page.click(`a[href*="/penjual/orders/"] >> nth=0`);
  148 |     await page.click('button:has-text("Proses Pesanan")');
  149 |     await expect(page.locator('.alert-success')).toContainText('Status pesanan berhasil diperbarui');
  150 |     
  151 |     // Ship Order
  152 |     await page.fill('input[name="shipping_receipt_number"]', 'JNE1234567890');
  153 |     await page.click('button:has-text("Kirim Pesanan")');
  154 |     await expect(page.locator('.alert-success')).toContainText('Nomor resi pengiriman berhasil dimasukkan');
  155 |     await page.click('button:has-text("Logout")');
  156 | 
  157 |     // 8. Buyer complete order
  158 |     await page.goto('/login');
  159 |     await page.fill('#email', 'adi@buyer.com');
  160 |     await page.fill('#password', 'password');
  161 |     await page.click('button[type="submit"]');
  162 |     await page.goto(`/pembeli/order/${orderId}`);
  163 |     
  164 |     await page.click('button:has-text("Konfirmasi Selesai")');
  165 |     await expect(page.locator('.alert-success')).toContainText('Pesanan selesai');
  166 | 
  167 |     // 9. Buyer write review
  168 |     await page.selectOption('select[name="rating"]', '5');
  169 |     await page.fill('textarea[name="comment"]', 'Barang sangat bagus, pengiriman super cepat! Mantap!');
  170 |     await page.click('button:has-text("Kirim Ulasan")');
  171 |     await expect(page.locator('.alert-success')).toContainText('Ulasan berhasil dikirim');
  172 | 
  173 |     // Logout buyer
  174 |     await page.click('button:has-text("Keluar")');
  175 | 
  176 |     // 10. Admin moderate review
  177 |     await page.goto('/login');
  178 |     await page.fill('#email', 'admin@tokokita.com');
  179 |     await page.fill('#password', 'password');
  180 |     await page.click('button[type="submit"]');
  181 |     await page.goto('/admin/reviews');
  182 |     
  183 |     // Approve / moderate review
  184 |     await page.click(`form[action*="/admin/reviews/"][action*="/moderate"] button >> nth=0`);
  185 |     await expect(page.locator('.alert-success')).toContainText('Status moderasi ulasan berhasil diperbarui');
  186 |   });
  187 | 
  188 | });
  189 | 
```