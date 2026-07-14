# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: crud.spec.js >> End-to-End E-Commerce Flow Tests >> Buyer catalog, cart, checkout, payment, order completion, and review
- Location: tests\playwright\crud.spec.js:80:3

# Error details

```
Test timeout of 30000ms exceeded.
```

```
Error: page.click: Test timeout of 30000ms exceeded.
Call log:
  - waiting for locator('button:has-text("Proses Pesanan")')

```

# Page snapshot

```yaml
- generic [ref=e2]:
  - complementary [ref=e3]:
    - generic [ref=e4]:
      - generic [ref=e5]:
        - generic [ref=e6]: 
        - generic [ref=e7]: Toko Kita
      - list [ref=e8]:
        - listitem [ref=e9]:
          - link " Dashboard" [ref=e10] [cursor=pointer]:
            - /url: http://127.0.0.1:8000/penjual/dashboard
            - generic [ref=e11]: 
            - text: Dashboard
        - listitem [ref=e12]:
          - link " Profil Toko" [ref=e13] [cursor=pointer]:
            - /url: http://127.0.0.1:8000/penjual/settings
            - generic [ref=e14]: 
            - text: Profil Toko
        - listitem [ref=e15]:
          - link " Produk & Varian" [ref=e16] [cursor=pointer]:
            - /url: http://127.0.0.1:8000/penjual/products
            - generic [ref=e17]: 
            - text: Produk & Varian
        - listitem [ref=e18]:
          - link " Pesanan" [ref=e19] [cursor=pointer]:
            - /url: http://127.0.0.1:8000/penjual/orders
            - generic [ref=e20]: 
            - text: Pesanan
        - listitem [ref=e21]:
          - link " Voucher Belanja" [ref=e22] [cursor=pointer]:
            - /url: http://127.0.0.1:8000/penjual/vouchers
            - generic [ref=e23]: 
            - text: Voucher Belanja
    - generic [ref=e24]:
      - generic [ref=e25]:
        - generic [ref=e26]: 
        - text: Budi Setiawan PENJUAL
      - button " Logout" [ref=e28] [cursor=pointer]:
        - generic [ref=e29]: 
        - text: Logout
  - main [ref=e30]:
    - generic [ref=e31]:
      - generic [ref=e32]:
        - link " Kembali ke Pesanan" [ref=e33] [cursor=pointer]:
          - /url: http://127.0.0.1:8000/penjual/orders
          - generic [ref=e34]: 
          - text: Kembali ke Pesanan
        - generic [ref=e35]:
          - link " Unduh Invoice (PDF)" [ref=e36] [cursor=pointer]:
            - /url: http://127.0.0.1:8000/report/invoice/109
            - generic [ref=e37]: 
            - text: Unduh Invoice (PDF)
          - link " Cetak Surat Jalan (PDF)" [ref=e38] [cursor=pointer]:
            - /url: http://127.0.0.1:8000/report/surat-jalan/109
            - generic [ref=e39]: 
            - text: Cetak Surat Jalan (PDF)
      - generic [ref=e40]:
        - generic [ref=e41]:
          - generic [ref=e42]:
            - generic [ref=e43]:
              - 'heading "Pesanan #INV-20260714-GYYY8" [level=2] [ref=e44]'
              - generic [ref=e45]: paid
            - generic [ref=e46]:
              - text: "Tanggal Transaksi:"
              - strong [ref=e47]: 14 Jul 2026 14:04
              - text: "| Pembeli:"
              - strong [ref=e48]: Adi Nugroho (adi@buyer.com)
            - table [ref=e50]:
              - rowgroup [ref=e51]:
                - row "Produk Jumlah Harga Total" [ref=e52]:
                  - columnheader "Produk" [ref=e53]
                  - columnheader "Jumlah" [ref=e54]
                  - columnheader "Harga" [ref=e55]
                  - columnheader "Total" [ref=e56]
              - rowgroup [ref=e57]:
                - row "Powerbank 10000mAh Fast Charging 2 Rp 110.000 Rp 220.000" [ref=e58]:
                  - cell "Powerbank 10000mAh Fast Charging" [ref=e59]:
                    - generic [ref=e60]: Powerbank 10000mAh Fast Charging
                  - cell "2" [ref=e61]
                  - cell "Rp 110.000" [ref=e62]
                  - cell "Rp 220.000" [ref=e63]
                - 'row "Subtotal: Rp 220.000" [ref=e64]':
                  - cell "Subtotal:" [ref=e65]
                  - cell "Rp 220.000" [ref=e66]
                - 'row "Ongkos Kirim (JNE): Rp 12.000" [ref=e67]':
                  - cell "Ongkos Kirim (JNE):" [ref=e68]
                  - cell "Rp 12.000" [ref=e69]
                - 'row "Total Tagihan: Rp 232.000" [ref=e70]':
                  - cell "Total Tagihan:" [ref=e71]
                  - cell "Rp 232.000" [ref=e72]
            - generic [ref=e73]:
              - generic [ref=e74]: "Alamat Pengiriman Pembeli:"
              - generic [ref=e75]: Adi Nugroho, Jl. Sukajadi No. 123, Sukajadi, Kota Bandung (08211111110)
          - generic [ref=e76]:
            - heading " Kelola Proses Pesanan" [level=3] [ref=e77]:
              - generic [ref=e78]: 
              - text: Kelola Proses Pesanan
            - paragraph [ref=e79]: Pembayaran pesanan telah diverifikasi oleh Admin. Anda dapat mengubah status pesanan ke sedang diproses untuk mulai menyiapkan barang.
            - button " Mulai Proses Kemas Barang" [ref=e81] [cursor=pointer]:
              - generic [ref=e82]: 
              - text: Mulai Proses Kemas Barang
        - generic [ref=e83]:
          - generic [ref=e84]:
            - heading " Bukti Pembayaran" [level=3] [ref=e85]:
              - generic [ref=e86]: 
              - text: Bukti Pembayaran
            - generic [ref=e87]:
              - generic [ref=e88]:
                - text: "Metode:"
                - strong [ref=e89]: Transfer Bank Mandiri
              - generic [ref=e90]:
                - text: "Jumlah Transfer:"
                - strong [ref=e91]: Rp 232.000
              - generic [ref=e92]:
                - text: "Status Ulasan:"
                - generic [ref=e93]: verified
              - generic [ref=e94]:
                - generic [ref=e95]: "Bukti Foto:"
                - link "Bukti Bayar" [ref=e96] [cursor=pointer]:
                  - /url: http://127.0.0.1:8000/storage/payments/1rYFJXoB08aGwNVLnxMNZIWle4PxktRS2CtXSo6f.png
                  - img "Bukti Bayar" [ref=e97]
          - generic [ref=e98]:
            - heading " Riwayat Pelacakan" [level=3] [ref=e99]:
              - generic [ref=e100]: 
              - text: Riwayat Pelacakan
            - list [ref=e101]:
              - listitem [ref=e102]:
                - generic [ref=e103]: 14 Jul 2026 14:04
                - generic [ref=e104]: pending
                - generic [ref=e105]: Pesanan berhasil dibuat. Menunggu pembayaran dari pembeli.
              - listitem [ref=e106]:
                - generic [ref=e107]: 14 Jul 2026 14:04
                - generic [ref=e108]: pending
                - generic [ref=e109]: Bukti pembayaran telah diunggah oleh pembeli. Menunggu konfirmasi penjual/admin.
              - listitem [ref=e110]:
                - generic [ref=e111]: 14 Jul 2026 14:04
                - generic [ref=e112]: paid
                - generic [ref=e113]: Pembayaran Anda telah diverifikasi oleh Admin. Pesanan siap diteruskan ke Penjual.
```

# Test source

```ts
  58  | 
  59  |     // 5. View Product Details
  60  |     await page.click('a[title="Detail Produk"]');
  61  |     await expect(page.locator('h1')).toContainText(testProductName);
  62  |     await expect(page.locator('body')).toContainText('Budi Jaya Elektronik');
  63  |     await expect(page.locator('body')).toContainText('25 unit'); // stock
  64  | 
  65  |     // Go back and edit
  66  |     await page.click('a:has-text("Kembali ke Daftar")');
  67  |     await page.fill('input[name="search"]', testProductName);
  68  |     await page.press('input[name="search"]', 'Enter');
  69  |     
  70  |     // 6. Update Product details
  71  |     await page.click('a[title="Ubah Produk"]');
  72  |     await page.fill('[name="price"]', '150000'); // update price
  73  |     await page.fill('[name="stock"]', '30'); // update stock
  74  |     await page.click('button:has-text("Simpan Perubahan")');
  75  |     
  76  |     await expect(page).toHaveURL(/\/penjual\/products/);
  77  |     await expect(page.locator('.alert-success')).toContainText('Produk berhasil diperbarui');
  78  |   });
  79  | 
  80  |   test('Buyer catalog, cart, checkout, payment, order completion, and review', async ({ page }) => {
  81  |     // Gunakan produk dari seed data yang sudah ada dan TIDAK memiliki varian
  82  |     // agar form add-to-cart tidak memerlukan pemilihan varian (required)
  83  |     const seededProductName = 'Powerbank 10000mAh Fast Charging';
  84  | 
  85  |     // 1. Login as Buyer
  86  |     await page.goto('/login');
  87  |     await page.fill('#email', 'adi@buyer.com');
  88  |     await page.fill('#password', 'password');
  89  |     await page.click('button[type="submit"]');
  90  |     await expect(page).toHaveURL(/\/pembeli\/dashboard/);
  91  | 
  92  |     // 2. Browse products in home catalog
  93  |     await page.goto('/');
  94  |     await page.fill('input[name="search"]', seededProductName);
  95  |     await page.press('input[name="search"]', 'Enter');
  96  |     // h3 tidak ada link — klik tombol 'Detail' di dalam card produk
  97  |     await page.click(`.product-card:has(.product-name:has-text("${seededProductName}")) a:has-text("Detail")`);
  98  |     // Tunggu navigasi ke halaman detail produk selesai
  99  |     await page.waitForURL(/\/product\//);
  100 | 
  101 |     // 3. Add to Cart — quantity input is type="number" with id="quantity"
  102 |     // Wait for the purchase form to be visible (only shown for pembeli role)
  103 |     await expect(page.locator('#quantity')).toBeVisible();
  104 |     await page.fill('#quantity', '2');
  105 |     await page.click('button:has-text("Masukkan Keranjang")');
  106 |     await expect(page).toHaveURL(/\/cart/);
  107 |     await expect(page.locator('.alert-success')).toContainText('Produk berhasil ditambahkan ke keranjang');
  108 | 
  109 |     // 4. Checkout Order
  110 |     await page.fill('textarea[name="shipping_address"]', 'Jl. Sukajadi No. 123, Sukajadi, Kota Bandung');
  111 |     await page.selectOption('select[name="shipping_courier"]', 'JNE');
  112 |     await page.click('button:has-text("Proses Checkout")');
  113 | 
  114 |     // Verify order in buyer dashboard
  115 |     await expect(page).toHaveURL(/\/pembeli\/dashboard/);
  116 |     await expect(page.locator('.alert-success')).toContainText('Checkout berhasil');
  117 | 
  118 |     // 5. Open order detail and upload fake payment proof
  119 |     // Link di dashboard buyer: tombol 'Detail' (bukan 'Detail Pesanan')
  120 |     await page.click('a:has-text("Detail") >> nth=0');
  121 |     await page.waitForURL(/\/pembeli\/order\//);
  122 |     await page.selectOption('select[name="payment_method"]', 'Transfer Bank Mandiri');
  123 |     // Input amount adalah readonly — tidak perlu di-fill, nilai sudah otomatis dari grand_total
  124 |     
  125 |     // Unggah bukti pembayaran (dummy PNG valid)
  126 |     await page.setInputFiles('input[name="payment_proof"]', DUMMY_IMAGE_PATH);
  127 |     await page.click('button:has-text("Unggah Bukti Pembayaran")');
  128 |     await expect(page.locator('.alert-success')).toContainText('Bukti pembayaran berhasil diunggah');
  129 | 
  130 |     // Get order ID from current URL
  131 |     const url = page.url();
  132 |     const orderId = url.substring(url.lastIndexOf('/') + 1);
  133 | 
  134 |     // Logout buyer
  135 |     await page.click('button:has-text("Keluar")');
  136 | 
  137 |     // 6. Admin verify payment (reconciliation)
  138 |     await page.goto('/login');
  139 |     await page.fill('#email', 'admin@tokokita.com');
  140 |     await page.fill('#password', 'password');
  141 |     await page.click('button[type="submit"]');
  142 |     await page.goto('/admin/payments');
  143 |     
  144 |     // Find our payment and verify it
  145 |     await page.click(`form[action*="/payments/"][action*="/verify"] button >> nth=0`);
  146 |     await expect(page.locator('.alert-success')).toContainText('Pembayaran berhasil diverifikasi');
  147 |     await page.click('button:has-text("Logout")');
  148 | 
  149 |     // 7. Seller ship order
  150 |     await page.goto('/login');
  151 |     await page.fill('#email', 'budi@seller.com');
  152 |     await page.fill('#password', 'password');
  153 |     await page.click('button[type="submit"]');
  154 |     await page.goto('/penjual/orders');
  155 |     
  156 |     // Process Order
  157 |     await page.click(`a[href*="/penjual/orders/"] >> nth=0`);
> 158 |     await page.click('button:has-text("Proses Pesanan")');
      |                ^ Error: page.click: Test timeout of 30000ms exceeded.
  159 |     await expect(page.locator('.alert-success')).toContainText('Status pesanan berhasil diperbarui');
  160 |     
  161 |     // Ship Order
  162 |     await page.fill('input[name="shipping_receipt_number"]', 'JNE1234567890');
  163 |     await page.click('button:has-text("Kirim Pesanan")');
  164 |     await expect(page.locator('.alert-success')).toContainText('Nomor resi pengiriman berhasil dimasukkan');
  165 |     // Seller logout: sidebar menggunakan button 'Logout'
  166 |     await page.click('button:has-text("Logout")');
  167 | 
  168 |     // 8. Buyer complete order
  169 |     await page.goto('/login');
  170 |     await page.fill('#email', 'adi@buyer.com');
  171 |     await page.fill('#password', 'password');
  172 |     await page.click('button[type="submit"]');
  173 |     await page.goto(`/pembeli/order/${orderId}`);
  174 |     
  175 |     // Teks button di order-detail: 'Konfirmasi Pesanan Diterima'
  176 |     await page.click('button:has-text("Konfirmasi Pesanan Diterima")');
  177 |     await expect(page.locator('.alert-success')).toContainText('Pesanan selesai');
  178 | 
  179 |     // 9. Buyer write review
  180 |     // select rating dengan ID dinamis berdasar item, gunakan name selector
  181 |     await page.selectOption('select[name="rating"]', '5');
  182 |     // comment di order-detail adalah type="text" bukan textarea
  183 |     await page.fill('input[name="comment"]', 'Barang sangat bagus, pengiriman super cepat! Mantap!');
  184 |     await page.click('button:has-text("Kirim Ulasan")');
  185 |     await expect(page.locator('.alert-success')).toContainText('Ulasan berhasil dikirim');
  186 | 
  187 |     // Logout buyer
  188 |     await page.click('button:has-text("Keluar")');
  189 | 
  190 |     // 10. Admin moderate review
  191 |     await page.goto('/login');
  192 |     await page.fill('#email', 'admin@tokokita.com');
  193 |     await page.fill('#password', 'password');
  194 |     await page.click('button[type="submit"]');
  195 |     await page.goto('/admin/reviews');
  196 |     
  197 |     // Approve / moderate review
  198 |     await page.click(`form[action*="/admin/reviews/"][action*="/moderate"] button >> nth=0`);
  199 |     await expect(page.locator('.alert-success')).toContainText('Status moderasi ulasan berhasil diperbarui');
  200 |   });
  201 | 
  202 | });
  203 | 
```