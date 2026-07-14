# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: crud.spec.js >> End-to-End E-Commerce Flow Tests >> Buyer catalog, cart, checkout, payment, order completion, and review
- Location: tests\playwright\crud.spec.js:65:3

# Error details

```
Error: expect(locator).toContainText(expected) failed

Locator: locator('.alert-success')
Expected substring: "Bukti pembayaran berhasil diunggah"
Timeout: 5000ms
Error: element(s) not found

Call log:
  - Expect "toContainText" with timeout 5000ms
  - waiting for locator('.alert-success')

```

```yaml
- navigation:
  - link " Toko Kita":
    - /url: http://127.0.0.1:8000
  - list:
    - listitem:
      - link " Jelajah Produk":
        - /url: http://127.0.0.1:8000
    - listitem:
      - link " Keranjang":
        - /url: http://127.0.0.1:8000/cart
    - listitem:
      - link " Pesanan Saya":
        - /url: http://127.0.0.1:8000/pembeli/dashboard
  - text: Halo, Adi Nugroho
  - button " Keluar"
- main:
  - link " Kembali ke Dashboard":
    - /url: http://127.0.0.1:8000/pembeli/dashboard
  - link " Cetak Invoice (PDF)":
    - /url: http://127.0.0.1:8000/report/invoice/107
  - 'heading "Nomor Invoice: INV-20260714-TGET5" [level=2]'
  - text: "pending Toko Penjual:  Budi Jaya Elektronik"
  - table:
    - rowgroup:
      - row "Item Jumlah Harga Satuan Total":
        - columnheader "Item"
        - columnheader "Jumlah"
        - columnheader "Harga Satuan"
        - columnheader "Total"
    - rowgroup:
      - row "Powerbank 10000mAh Fast Charging 2 Rp 110.000 Rp 220.000":
        - cell "Powerbank 10000mAh Fast Charging"
        - cell "2"
        - cell "Rp 110.000"
        - cell "Rp 220.000"
      - 'row "Subtotal Belanja: Rp 220.000"':
        - cell "Subtotal Belanja:"
        - cell "Rp 220.000"
      - 'row "Ongkos Kirim (JNE): Rp 12.000"':
        - cell "Ongkos Kirim (JNE):"
        - cell "Rp 12.000"
      - 'row "Total Pembayaran: Rp 232.000"':
        - cell "Total Pembayaran:"
        - cell "Rp 232.000"
  - text: "Alamat Pengiriman: Adi Nugroho, Jl. Sukajadi No. 123, Sukajadi, Kota Bandung (08211111110)"
  - heading "Konfirmasi Pembayaran" [level=3]
  - text: Silakan lakukan transfer ke salah satu rekening Bank kami sebesar
  - strong: Rp 232.000
  - text: ", kemudian unggah bukti transfer di bawah.  BCA: 867-0099-231 (a.n Toko Kita Admin)  Mandiri: 142-00-11223-999 (a.n Toko Kita Admin) Bank / Metode Transfer"
  - combobox "Bank / Metode Transfer":
    - option "Transfer Bank BCA" [selected]
    - option "Transfer Bank Mandiri"
    - option "Transfer Bank BRI"
  - text: Jumlah Transfer (Sesuai invoice)
  - spinbutton "Jumlah Transfer (Sesuai invoice)": "232000.00"
  - text: Foto Bukti Transfer (Format JPG/PNG, Maks. 2MB)
  - button "Foto Bukti Transfer (Format JPG/PNG, Maks. 2MB)"
  - button " Unggah Bukti Pembayaran"
  - heading " Lacak Pengiriman" [level=3]
  - list:
    - listitem: 14 Jul 2026 14:02 pending Pesanan berhasil dibuat. Menunggu pembayaran dari pembeli.
- contentinfo:
  - paragraph: © 2026 Toko Kita. Skripsi Web Application - All Rights Reserved.
```

# Test source

```ts
  20  |     await page.goto('/penjual/products');
  21  |     await page.click('a:has-text("Tambah Produk Baru")');
  22  |     await expect(page).toHaveURL(/\/penjual\/products\/create/);
  23  | 
  24  |     // 3. Fill product details
  25  |     await page.fill('[name="name"]', testProductName);
  26  |     await page.selectOption('[name="category_id"]', { index: 1 }); // select first category (Elektronik)
  27  |     await page.fill('[name="description"]', 'Ini adalah deskripsi produk pengujian otomatis end-to-end.');
  28  |     await page.fill('[name="price"]', testProductPrice);
  29  |     await page.fill('[name="stock"]', testProductStock);
  30  |     await page.fill('[name="discount"]', '10'); // 10% discount
  31  | 
  32  |     // Submit form
  33  |     await page.click('button:has-text("Daftarkan Produk")');
  34  | 
  35  |     // 4. Verify created product on listings
  36  |     await expect(page).toHaveURL(/\/penjual\/products/);
  37  |     await expect(page.locator('.alert-success')).toContainText('Produk berhasil ditambahkan');
  38  | 
  39  |     // Search for the product
  40  |     await page.fill('input[name="search"]', testProductName);
  41  |     await page.press('input[name="search"]', 'Enter');
  42  |     await expect(page.locator('tbody')).toContainText(testProductName);
  43  | 
  44  |     // 5. View Product Details
  45  |     await page.click('a[title="Detail Produk"]');
  46  |     await expect(page.locator('h1')).toContainText(testProductName);
  47  |     await expect(page.locator('body')).toContainText('Budi Jaya Elektronik');
  48  |     await expect(page.locator('body')).toContainText('25 unit'); // stock
  49  | 
  50  |     // Go back and edit
  51  |     await page.click('a:has-text("Kembali ke Daftar")');
  52  |     await page.fill('input[name="search"]', testProductName);
  53  |     await page.press('input[name="search"]', 'Enter');
  54  |     
  55  |     // 6. Update Product details
  56  |     await page.click('a[title="Ubah Produk"]');
  57  |     await page.fill('[name="price"]', '150000'); // update price
  58  |     await page.fill('[name="stock"]', '30'); // update stock
  59  |     await page.click('button:has-text("Simpan Perubahan")');
  60  |     
  61  |     await expect(page).toHaveURL(/\/penjual\/products/);
  62  |     await expect(page.locator('.alert-success')).toContainText('Produk berhasil diperbarui');
  63  |   });
  64  | 
  65  |   test('Buyer catalog, cart, checkout, payment, order completion, and review', async ({ page }) => {
  66  |     // Gunakan produk dari seed data yang sudah ada dan TIDAK memiliki varian
  67  |     // agar form add-to-cart tidak memerlukan pemilihan varian (required)
  68  |     const seededProductName = 'Powerbank 10000mAh Fast Charging';
  69  | 
  70  |     // 1. Login as Buyer
  71  |     await page.goto('/login');
  72  |     await page.fill('#email', 'adi@buyer.com');
  73  |     await page.fill('#password', 'password');
  74  |     await page.click('button[type="submit"]');
  75  |     await expect(page).toHaveURL(/\/pembeli\/dashboard/);
  76  | 
  77  |     // 2. Browse products in home catalog
  78  |     await page.goto('/');
  79  |     await page.fill('input[name="search"]', seededProductName);
  80  |     await page.press('input[name="search"]', 'Enter');
  81  |     // h3 tidak ada link — klik tombol 'Detail' di dalam card produk
  82  |     await page.click(`.product-card:has(.product-name:has-text("${seededProductName}")) a:has-text("Detail")`);
  83  |     // Tunggu navigasi ke halaman detail produk selesai
  84  |     await page.waitForURL(/\/product\//);
  85  | 
  86  |     // 3. Add to Cart — quantity input is type="number" with id="quantity"
  87  |     // Wait for the purchase form to be visible (only shown for pembeli role)
  88  |     await expect(page.locator('#quantity')).toBeVisible();
  89  |     await page.fill('#quantity', '2');
  90  |     await page.click('button:has-text("Masukkan Keranjang")');
  91  |     await expect(page).toHaveURL(/\/cart/);
  92  |     await expect(page.locator('.alert-success')).toContainText('Produk berhasil ditambahkan ke keranjang');
  93  | 
  94  |     // 4. Checkout Order
  95  |     await page.fill('textarea[name="shipping_address"]', 'Jl. Sukajadi No. 123, Sukajadi, Kota Bandung');
  96  |     await page.selectOption('select[name="shipping_courier"]', 'JNE');
  97  |     await page.click('button:has-text("Proses Checkout")');
  98  | 
  99  |     // Verify order in buyer dashboard
  100 |     await expect(page).toHaveURL(/\/pembeli\/dashboard/);
  101 |     await expect(page.locator('.alert-success')).toContainText('Checkout berhasil');
  102 | 
  103 |     // 5. Open order detail and upload fake payment proof
  104 |     // Link di dashboard buyer: tombol 'Detail' (bukan 'Detail Pesanan')
  105 |     await page.click('a:has-text("Detail") >> nth=0');
  106 |     await page.waitForURL(/\/pembeli\/order\//);
  107 |     await page.selectOption('select[name="payment_method"]', 'Transfer Bank Mandiri');
  108 |     // Input amount adalah readonly — tidak perlu di-fill, nilai sudah otomatis dari grand_total
  109 |     
  110 |     // Create a dummy image for upload
  111 |     const dummyFilePath = path.join(process.cwd(), 'tests', 'dummy.png');
  112 |     // Pastikan folder tests/ ada dan buat dummy file untuk upload
  113 |     if (!fs.existsSync(path.dirname(dummyFilePath))) {
  114 |         fs.mkdirSync(path.dirname(dummyFilePath), { recursive: true });
  115 |     }
  116 |     fs.writeFileSync(dummyFilePath, 'dummy content');
  117 |     
  118 |     await page.setInputFiles('input[name="payment_proof"]', dummyFilePath);
  119 |     await page.click('button:has-text("Unggah Bukti Pembayaran")');
> 120 |     await expect(page.locator('.alert-success')).toContainText('Bukti pembayaran berhasil diunggah');
      |                                                  ^ Error: expect(locator).toContainText(expected) failed
  121 | 
  122 |     // Get order ID from current URL
  123 |     const url = page.url();
  124 |     const orderId = url.substring(url.lastIndexOf('/') + 1);
  125 | 
  126 |     // Logout buyer
  127 |     await page.click('button:has-text("Keluar")');
  128 | 
  129 |     // 6. Admin verify payment (reconciliation)
  130 |     await page.goto('/login');
  131 |     await page.fill('#email', 'admin@tokokita.com');
  132 |     await page.fill('#password', 'password');
  133 |     await page.click('button[type="submit"]');
  134 |     await page.goto('/admin/payments');
  135 |     
  136 |     // Find our payment and verify it
  137 |     await page.click(`form[action*="/payments/"][action*="/verify"] button >> nth=0`);
  138 |     await expect(page.locator('.alert-success')).toContainText('Pembayaran berhasil diverifikasi');
  139 |     await page.click('button:has-text("Logout")');
  140 | 
  141 |     // 7. Seller ship order
  142 |     await page.goto('/login');
  143 |     await page.fill('#email', 'budi@seller.com');
  144 |     await page.fill('#password', 'password');
  145 |     await page.click('button[type="submit"]');
  146 |     await page.goto('/penjual/orders');
  147 |     
  148 |     // Process Order
  149 |     await page.click(`a[href*="/penjual/orders/"] >> nth=0`);
  150 |     await page.click('button:has-text("Proses Pesanan")');
  151 |     await expect(page.locator('.alert-success')).toContainText('Status pesanan berhasil diperbarui');
  152 |     
  153 |     // Ship Order
  154 |     await page.fill('input[name="shipping_receipt_number"]', 'JNE1234567890');
  155 |     await page.click('button:has-text("Kirim Pesanan")');
  156 |     await expect(page.locator('.alert-success')).toContainText('Nomor resi pengiriman berhasil dimasukkan');
  157 |     // Seller logout: sidebar menggunakan button 'Logout'
  158 |     await page.click('button:has-text("Logout")');
  159 | 
  160 |     // 8. Buyer complete order
  161 |     await page.goto('/login');
  162 |     await page.fill('#email', 'adi@buyer.com');
  163 |     await page.fill('#password', 'password');
  164 |     await page.click('button[type="submit"]');
  165 |     await page.goto(`/pembeli/order/${orderId}`);
  166 |     
  167 |     // Teks button di order-detail: 'Konfirmasi Pesanan Diterima'
  168 |     await page.click('button:has-text("Konfirmasi Pesanan Diterima")');
  169 |     await expect(page.locator('.alert-success')).toContainText('Pesanan selesai');
  170 | 
  171 |     // 9. Buyer write review
  172 |     // select rating dengan ID dinamis berdasar item, gunakan name selector
  173 |     await page.selectOption('select[name="rating"]', '5');
  174 |     // comment di order-detail adalah type="text" bukan textarea
  175 |     await page.fill('input[name="comment"]', 'Barang sangat bagus, pengiriman super cepat! Mantap!');
  176 |     await page.click('button:has-text("Kirim Ulasan")');
  177 |     await expect(page.locator('.alert-success')).toContainText('Ulasan berhasil dikirim');
  178 | 
  179 |     // Logout buyer
  180 |     await page.click('button:has-text("Keluar")');
  181 | 
  182 |     // 10. Admin moderate review
  183 |     await page.goto('/login');
  184 |     await page.fill('#email', 'admin@tokokita.com');
  185 |     await page.fill('#password', 'password');
  186 |     await page.click('button[type="submit"]');
  187 |     await page.goto('/admin/reviews');
  188 |     
  189 |     // Approve / moderate review
  190 |     await page.click(`form[action*="/admin/reviews/"][action*="/moderate"] button >> nth=0`);
  191 |     await expect(page.locator('.alert-success')).toContainText('Status moderasi ulasan berhasil diperbarui');
  192 |   });
  193 | 
  194 | });
  195 | 
```