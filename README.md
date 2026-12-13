# PaketPas

PaketPas adalah aplikasi web sederhana untuk memilih paket data internet termurah
yang mencukupi kebutuhan kuota bulanan. Pengguna cukup memasukkan kebutuhan kuota
dalam GB, lalu sistem langsung menampilkan paket termurah beserta harga dan sisa
kuotanya.

Aplikasi ini dibuat untuk tugas mata kuliah **Implementasi & Pengujian Perangkat
Lunak** dan akan dilanjutkan untuk UTS (Black-Box Testing dengan analisis nilai
batas) serta UAS (White-Box Testing dengan Basis Path Testing).

## Identitas pembuat

- Nama: Mohammad Fachril Taki
- NIM: 531424086
- Kelas: SI D

## Masalah dan pengguna

Pengguna aplikasi ini adalah mahasiswa, terutama anak kos, yang membeli kuota
internet sendiri setiap bulan. Mereka sering bingung memilih paket data: takut
memilih paket terlalu besar sehingga membayar kuota berlebih, atau memilih paket
terlalu kecil sehingga kuota habis sebelum akhir bulan.

Tujuan pengguna adalah mengetahui paket termurah yang mencukupi kebutuhannya
dengan sekali input, tanpa harus membandingkan paket satu per satu secara manual.

## Fitur utama

Fitur satu-satunya saat ini adalah **Pemilih Paket Data Termurah**. Pengguna mengisi
kebutuhan kuota per bulan (bilangan bulat, GB), menekan tombol **Pilih Paket**, lalu
sistem menampilkan paket termurah yang mencukupi, harganya, dan sisa kuota. Angka di
luar rentang yang diizinkan ditolak dengan pesan yang jelas.

### Aturan bisnis

| Kebutuhan (GB) | Paket yang dipilih | Harga |
| --- | --- | --- |
| kurang dari 1 | Ditolak: "Kebutuhan minimal 1 GB." | - |
| 1 sampai 5 | Paket 5 GB | Rp25.000 |
| 6 sampai 15 | Paket 15 GB | Rp50.000 |
| 16 sampai 30 | Paket 30 GB | Rp80.000 |
| 31 sampai 60 | Paket 60 GB | Rp120.000 |
| lebih dari 60 | Ditolak: "Kebutuhan maksimal 60 GB." | - |

Sisa kuota = ukuran paket dikurangi kebutuhan.

Contoh: kebutuhan 12 GB menghasilkan **Paket 15 GB**, **Rp50.000**, dengan
**sisa kuota 3 GB**.

Selain kolom input, halaman menyediakan tombol contoh 3 GB, 12 GB, 20 GB, dan 45 GB
yang mengisi kolom lewat tautan `/?gb=12` (tanpa JavaScript). Validasi tipe dilakukan
di server: isian kosong, bukan angka, atau desimal ditolak oleh validasi form,
sedangkan angka negatif dan angka di luar 1-60 ditolak oleh logika layanan.

## Prasyarat

- PHP 8.3 atau 8.4 (diuji dengan PHP 8.3.33)
- Composer (diuji dengan Composer 2.9.1)
- Git

## Cara menjalankan

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Lalu buka <http://127.0.0.1:8000> di peramban.

Aplikasi tidak memerlukan database, login, npm, maupun build Vite.

## Cara menjalankan tes

```sh
php artisan test
```

Tes menggunakan PHPUnit bawaan Laravel, bukan Pest.

## Struktur folder penting

```
app/Services/PaketService.php              logika inti pemilihan paket
app/Http/Requests/PilihPaketRequest.php    validasi tipe input form
app/Http/Controllers/PaketController.php   controller tipis (tanpa logika bisnis)
routes/web.php                             route paket.index dan paket.pilih
resources/views/layouts/app.blade.php      kerangka halaman dan menu navigasi
resources/views/paket/index.blade.php      form, tombol contoh, hasil, daftar paket
public/css/app.css                         satu-satunya berkas gaya halaman
tests/Unit/PaketServiceTest.php            tes unit aturan bisnis dan nilai batas
tests/Feature/PaketPasTest.php             tes fitur lewat HTTP
```

## Catatan

- Aplikasi tanpa login: halaman utama langsung terbuka dan fitur langsung bisa dipakai.
- Aplikasi tanpa database: sesi, cache, dan antrean memakai berkas/sinkron, sehingga
  aplikasi dan seluruh tes tetap berjalan walaupun `database/database.sqlite` tidak ada.

## Bukti fitur berjalan

1. Halaman utama beserta form, tombol contoh, dan tabel daftar paket.

   ![Halaman utama PaketPas](docs/bukti-halaman-utama.png)

2. Hasil untuk kebutuhan 12 GB: Paket 15 GB, Rp50.000, sisa kuota 3 GB.

   ![Hasil 12 GB](docs/bukti-hasil-12gb.png)

3. Penolakan untuk kebutuhan 0 GB dengan pesan "Kebutuhan minimal 1 GB.".

   ![Penolakan 0 GB](docs/bukti-ditolak-0gb.png)

## Tautan demo

_(diisi setelah aplikasi di-deploy ke hosting gratis.)_
