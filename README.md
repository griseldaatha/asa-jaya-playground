# Asa Jaya Playground

Aplikasi POS & Manajemen Wahana Permainan Anak dengan integrasi pembayaran Midtrans Snap.

## Menguji Scan QR Meja dari HP

Panduan ini memastikan QR Code di meja dapat dipindai dari HP customer yang terhubung ke jaringan Wi-Fi yang sama dengan komputer kasir/server.

### Prasyarat

- HP dan komputer harus terhubung ke Wi-Fi yang **sama**.
- Jika Wi-Fi kantor atau toko memblokir komunikasi antar perangkat (AP Isolation), gunakan **hotspot dari HP** dan sambungkan komputer ke hotspot tersebut.

### Langkah-langkah

**1. Cek IP komputer**

Buka Command Prompt dan jalankan:
```
ipconfig
```
Cari bagian *Wireless LAN adapter Wi-Fi* → catat nilai **IPv4 Address** (contoh: `192.168.1.5`).

**2. Jalankan server agar bisa diakses dari jaringan**

Perintah `php artisan serve` biasa **hanya bisa diakses dari komputer itu sendiri**. Gunakan flag `--host=0.0.0.0` agar HP di jaringan yang sama bisa mengaksesnya:
```
php artisan serve --host=0.0.0.0 --port=8000
```
Jika muncul dialog Windows Firewall, pilih **Izinkan akses (Allow access)** untuk jaringan **Private**. Tanpa izin ini, HP tidak dapat menjangkau server.

**3. Buka halaman Data Meja lewat alamat IP komputer**

URL scan meja di dalam QR Code otomatis mengikuti alamat (host) yang sedang Anda gunakan untuk membuka halaman Data Meja.  
Buka browser di komputer menggunakan alamat IP (bukan `localhost` atau `127.0.0.1`), misalnya:
```
http://192.168.1.5:8000/owner/meja
```
Dengan begitu, QR Code dan tautan katalog yang ditampilkan di tabel otomatis berisi alamat IP tersebut.

**4. Scan QR dengan HP**

Arahkan kamera HP ke salah satu QR Code di tabel. Pastikan HP terhubung ke jaringan Wi-Fi yang sama. Aplikasi akan terbuka dan menampilkan halaman katalog produk.

### Catatan Penting

- **Gambar QR** dibuat melalui layanan online (`api.qrserver.com`), sehingga komputer harus terhubung ke internet agar gambar QR dapat ditampilkan di halaman Data Meja.
- **Pembayaran non-tunai** (Midtrans) membutuhkan HP customer yang juga terhubung ke internet, karena redirect ke halaman pembayaran Midtrans memerlukan koneksi internet di sisi HP.
- Untuk **server hosting / produksi**, buka halaman **Owner → Data Meja & QR** langsung lewat alamat domain aplikasi (contoh: `https://asajaya.com/owner/meja`), lalu cetak ulang stiker QR agar QR mengarah ke domain tersebut.

---

## Panduan Setup Database

Ikuti langkah berikut untuk setup atau pembaruan database aplikasi:

1. **Setup Instalasi Baru**:
   - Buat database MySQL dengan nama `playground`:
     ```sql
     CREATE DATABASE playground CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     ```
   - Impor file dump database awal:
     ```bash
     mysql -u root playground < database_playground.sql
     ```
   - Jalankan migration untuk memperbarui skema ke versi terbaru:
     ```bash
     php artisan migrate
     ```

2. **Database yang Sudah Ada (Update Tim / Rekan Kerja)**:
   - Cukup tarik perubahan terbaru dan jalankan migration:
     ```bash
     git pull
     php artisan migrate
     ```

3. **Peringatan Penting (Dilarang Reset Database)**:
   - **JANGAN** pernah menjalankan perintah `php artisan migrate:fresh`, `migrate:refresh`, atau `migrate:reset` pada database produksi atau database yang sudah berisi data, karena akan menghapus seluruh data transaksi, produk, dan laporan secara permanen!

4. **Penanganan Kendala**:
   - Jika saat menjalankan `php artisan migrate` muncul pesan error:
     > *"Tabel transaksi belum ada. Impor database_playground.sql terlebih dahulu, lalu jalankan php artisan migrate lagi."*
     maka pastikan Anda sudah mengimpor file `database_playground.sql` ke database `playground` terlebih dahulu sebelum menjalankan migrasi.

---

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
