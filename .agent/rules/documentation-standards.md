# Standar Dokumentasi & Kontrol Versi (Documentation & Git Standards)

Dokumen ini mendefinisikan standar penulisan komentar kode, pembaruan dokumen proyek, spesifikasi diagram UML, serta konvensi commit Git untuk memastikan pelacakan riwayat pengembangan proyek **TokoKita** berjalan teratur.

---

## 1. Komentar Kode (Code Comments Standard)

- **Docblock untuk Method & Class**: Setiap Controller, Service, dan Model yang dibuat wajib menyertakan komentar Docblock di atas deklarasi class/method guna mendokumentasikan input, output, dan tujuannya:
  ```php
  /**
   * Menghitung tarif pengiriman barang menggunakan API RajaOngkir.
   *
   * @param int $weight Berat total barang dalam gram.
   * @param string $courier Kode kurir pengiriman (jne, pos, tiki).
   * @return array Array berisi layanan pengiriman dan tarifnya.
   * 
   * @throws \Exception Jika koneksi API RajaOngkir gagal.
   */
  public function hitungOngkir(int $weight, string $courier): array
  ```
- **Prinsip Keterbacaan**: Komentar di dalam badan kode (*inline comments*) hanya digunakan untuk menjelaskan **mengapa** suatu logika ditulis (misalnya: trik optimasi, penanganan bug aneh), bukan **apa** yang dilakukan oleh kode tersebut (buat kode tersebut *self-documenting* melalui penamaan variabel/method yang deskriptif).

---

## 2. Pemeliharaan Dokumentasi Proyek

- Repositori harus selalu memiliki file dokumentasi yang mutakhir di folder `/docs`.
- Jika ada perubahan fitur, scope, atau logika sistem, berkas bersangkutan di `/docs` (seperti `01-deskripsi-sistem.md` dan `02-scope-aplikasi.md`) harus segera diperbarui.
- Seluruh file Markdown wajib mengikuti kaidah penulisan GitHub Flavored Markdown (GFM).

---

## 3. Standar Diagram UML (PlantUML)

Seluruh diagram sistem (Use Case, Activity, Sequence, Class Diagram) harus dibuat menggunakan format **PlantUML** (.puml) dan disimpan di folder `docs/uml/`.
- **Use Case**: Harus mendefinisikan batas sistem (*system boundary*), aktor utama & pendukung, serta relasi include/extend dengan benar.
- **Activity Diagram**: Menggunakan format *swimlane* (aktor vs sistem) dengan alur data yang jelas dari *initial node* (`start`) ke *final node* (`stop`).
- **Sequence Diagram**: Memetakan interaksi antar lifeline (Browser -> Controller -> Model -> DB) secara sekuensial dengan blok `alt/else` atau `loop` yang logis.
- **Class Diagram**: Menunjukkan relasi antar kelas (models, controllers, services) lengkap dengan multiplicity, arah asosiasi, dependensi, dan komposisi.

---

## 4. Konvensi Commit Git (Conventional Commits)

Seluruh commit pesan pada repositori Git wajib mengikuti standar **Conventional Commits v1.0.0** dengan format:
```
<type>(<scope>): <description>

[optional body]

[optional footer(s)]
```

### A. Tipe Commit (Commit Types)
- **`feat`**: Penambahan fitur baru (contoh: `feat(checkout): integrasi API RajaOngkir untuk hitung ongkir`).
- **`fix`**: Perbaikan bug (contoh: `fix(auth): perbaikan bug redirect loop setelah login`).
- **`docs`**: Perubahan pada file dokumentasi saja (contoh: `docs(uml): perbarui activity diagram checkout`).
- **`style`**: Perubahan formatting kode, spasi, semi-kolon (tidak memengaruhi jalannya kode).
- **`refactor`**: Restrukturisasi kode tanpa menambah fitur atau memperbaiki bug (contoh: `refactor(cart): gunakan class Service untuk logika keranjang`).
- **`test`**: Penambahan atau perbaikan unit test/feature test.
- **`chore`**: Pembaruan dependensi, konfigurasi build tool, atau setup package (contoh: `chore: update npm dependencies`).

### B. Aturan Commit
- Gunakan huruf kecil untuk judul deskripsi.
- Batasi baris pertama commit maksimal 50 karakter.
- Deskripsi ditulis menggunakan kalimat imperatif bahasa Indonesia/Inggris (contoh: `tambah...`, `perbaiki...` / `add...`, `fix...`).
