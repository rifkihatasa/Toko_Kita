# Aturan Pengembangan Laravel (Laravel Conventions)

Aturan ini menetapkan standar pengembangan untuk proyek Laravel 10+ guna menjaga kualitas, keamanan, keterbacaan, dan konsistensi kode di seluruh repositori **TokoKita**.

---

## 1. Konvensi Penamaan (Naming Conventions)

### A. File dan Class
- **Controller**: Menggunakan PascalCase dengan akhiran `Controller` (contoh: `CheckoutController.php`, `ProductManagementController.php`).
- **Model**: Menggunakan kata benda tunggal PascalCase (contoh: `Product.php`, `StockMutation.php`).
- **Migration**: Menggunakan snake_case dengan format waktu pembuatan default Laravel (contoh: `2026_07_07_000000_create_products_table.php`).
- **Form Request**: Menggunakan PascalCase dengan akhiran `Request` (contoh: `StoreProductRequest.php`, `UpdateProfileRequest.php`).
- **Service**: Menggunakan PascalCase dengan akhiran `Service` (contoh: `MidtransService.php`, `RajaOngkirService.php`).
- **Blade View**: Menggunakan kebab-case, huruf kecil semua (contoh: `index.blade.php`, `show-detail.blade.php`).

### B. Database dan Variabel
- **Nama Tabel**: Jamak, menggunakan snake_case (contoh: `users`, `products`, `stock_mutations`).
- **Primary Key**: Default `id` (auto-incrementing integer / UUID).
- **Foreign Key**: Nama model tunggal diikuti oleh `_id` (contoh: `product_id`, `store_id`).
- **Variabel & Properti**: Menggunakan camelCase (contoh: `shippingCost`, `activeOrders`).
- **Method & Function**: Menggunakan camelCase (contoh: `calculateTotal()`, `verifyNotification()`).

---

## 2. Struktur Folder & Tanggung Jawab (Folder Structure)

Aplikasi harus mengikuti struktur MVC standar Laravel dengan pembagian logika yang ketat:
- **`app/Http/Controllers/`**: Hanya menangani alur HTTP (mengambil input request, memanggil service/model, mengembalikan response/view). Hindari logika bisnis langsung di controller.
- **`app/Http/Requests/`**: Digunakan untuk validasi input request sebelum masuk ke Controller.
- **`app/Services/`**: Menyimpan logika bisnis kompleks dan integrasi API pihak ketiga (RajaOngkir, Midtrans).
- **`app/Models/`**: Merepresentasikan skema database dan relasi antar model Eloquent.
- **`database/migrations/`**: Definisi skema database resmi.

---

## 3. Standar Kode PHP (Coding Standards)

- Mengikuti standar **PSR-12** (formatting, indentasi 4 spasi).
- Gunakan deklarasi tipe data yang ketat (*strict types*) dan *return type hinting* pada method:
  ```php
  public function hitungOngkir(int $weight, string $courier): array
  ```
- Gunakan fitur modern PHP 8.1+ seperti `match()` expression dan constructor property promotion jika relevan.

---

## 4. Validasi dengan Form Request

- **Dilarang keras** melakukan validasi inline langsung di dalam Controller menggunakan `$request->validate([...])`.
- Gunakan kelas **Form Request** khusus untuk memisahkan aturan validasi dan otorisasi dari logika kontroler.
- Contoh implementasi:
  ```php
  // app/Http/Requests/StoreProductRequest.php
  public function authorize(): bool {
      return auth()->user()->role === 'seller';
  }

  public function rules(): array {
      return [
          'name' => 'required|string|max:255',
          'sku' => 'required|string|unique:products,sku',
          'selling_price' => 'required|numeric|min:0',
          'stock' => 'required|integer|min:0',
      ];
  }
  ```

---

## 5. Keamanan Aplikasi (Security Standards)

- **SQL Injection**: Selalu gunakan Query Builder binding atau ORM Eloquent. Jangan menulis query SQL mentah (`DB::raw`) dengan concat variabel langsung tanpa sanitasi.
- **Cross-Site Scripting (XSS)**: Gunakan double kurung kurawal `{{ $value }}` pada Blade template untuk otomatis meloloskan tag HTML. Hanya gunakan `{!! $value !!}` jika data telah disanitasi secara ketat.
- **CSRF Protection**: Selalu sertakan direktif `@csrf` pada setiap form HTML POST/PUT/DELETE.
- **Penyimpanan Password**: Sandi wajib disimpan menggunakan algoritma Bcrypt (menggunakan Helper `Hash::make()` bawaan Laravel).
- **Pencegahan Race Condition**: Operasi pengurangan stok pada proses checkout wajib dibungkus dalam `DB::transaction()` dan menggunakan mekanisme *row-level locking* (`lockForUpdate()`).

---

## 6. Best Practices Eloquent ORM

- **N+1 Query Prevention**: Selalu gunakan eager loading (`with()`) untuk memuat relasi model guna menghindari query database berulang dalam loop:
  ```php
  // Benar
  $products = Product::with('category')->get();
  ```
- **Mass Assignment**: Selalu definisikan properti `$fillable` atau `$guarded` pada setiap model untuk mengamankan data dari modifikasi parameter HTTP yang tidak sah.
- **Laravel 9/10 Accessors & Mutators**: Gunakan sintaks baru berbasis class `Attribute`:
  ```php
  use Illuminate\Database\Eloquent\Casts\Attribute;

  protected function name(): Attribute {
      return Attribute::make(
          get: fn (string $value) => ucfirst($value),
          set: fn (string $value) => strtolower($value),
      );
  }
  ```
