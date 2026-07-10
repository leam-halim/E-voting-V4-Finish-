# 🗳️ Sistem E-Voting - CodeIgniter 4

Sistem E-Voting ini dikembangkan sebagai aplikasi voting digital berbasis CodeIgniter 4 dengan fokus pada alur inti pemungutan suara, pengaturan jadwal, dan verifikasi integritas data. Aplikasi ini sudah disederhanakan agar lebih fokus pada fitur utama: autentikasi berbasis sesi, manajemen kandidat, pemungutan suara, pengaturan waktu pemungutan, serta pemeriksaan integritas data menggunakan hashing SHA-256.

Antarmuka aplikasi menggunakan template SB Admin 2 yang memberikan tampilan dashboard modern dan responsif.

---

## ✅ Fitur yang Sudah Diimplementasikan

### 1. Autentikasi dan Role-Based Access
- Login untuk admin dan user melalui sesi aplikasi.
- Akses fitur dibatasi berdasarkan role:
  - Admin: dapat mengelola kandidat, mengelola user, mengatur jadwal voting, dan melihat halaman verifikasi integritas.
  - User: dapat melihat daftar kandidat dan memberikan suara.

### 2. Manajemen Kandidat
- Admin dapat menambah, mengubah, dan menghapus data kandidat.
- Setiap kandidat memiliki data nama, visi, misi, dan foto.
- Data kandidat disimpan dengan hash SHA-256 untuk keperluan verifikasi integritas.

### 3. Proses Voting
- User dapat memberikan satu suara saja.
- Sistem mencegah pemilih memberikan suara lebih dari satu kali.
- Voting dibatasi berdasarkan jadwal yang diatur oleh admin.

### 4. Pengaturan Jadwal Voting
- Admin dapat mengatur waktu mulai dan waktu selesai pemungutan suara.
- Sistem menampilkan status voting dalam bentuk:
  - aktif
  - pending
  - ended

### 5. Kontrol Tampilan Hasil
- Admin dapat mengatur apakah hasil suara ditampilkan kepada user atau disembunyikan selama pemungutan berlangsung.

### 6. Verifikasi Integritas Data
- Aplikasi menyediakan halaman verifikasi untuk memeriksa keabsahan hash data kandidat dan data suara.
- Hash dibuat menggunakan algoritma SHA-256.

---

## 🔒 Catatan Perubahan Fitur

Beberapa fitur tambahan yang sebelumnya ada sudah disederhanakan dan tidak lagi dipakai dalam versi saat ini, di antaranya:
- fitur aktivasi akun/token pemilih
- fitur unduh laporan PDF/CSV/Excel
- fitur cetak laporan

Versi saat ini lebih fokus pada inti sistem e-voting dan integritas data.

---

## 🛠️ Teknologi yang Digunakan

- PHP 8.1+
- CodeIgniter 4
- MySQL / MariaDB
- Bootstrap 4 (SB Admin 2)
- Composer

---

## ⚙️ Persyaratan Sistem

Pastikan sistem Anda telah memenuhi kebutuhan berikut:
- PHP versi 8.1 atau lebih tinggi
- Composer terinstal
- MySQL / MariaDB tersedia
- Ekstensi PHP aktif:
  - intl
  - mbstring
  - openssl
  - curl

---

## 🚀 Cara Menjalankan Aplikasi

### 1. Clone / unduh project
Masukkan project ke direktori kerja lokal Anda.

### 2. Install dependency
```bash
composer install
```

### 3. Siapkan file environment
```bash
cp env .env
```
Sesuaikan konfigurasi database pada file .env.

Contoh konfigurasi dasar:
```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = e_voting_db
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

### 4. Buat database
```sql
CREATE DATABASE e_voting_db;
```

### 5. Jalankan migrasi dan seeder
```bash
php spark migrate
php spark db:seed MainSeeder
```

### 6. Jalankan server lokal
```bash
php spark serve
```
Akses aplikasi melalui:
- http://localhost:8080

---

## 🔐 Akun Demo

Setelah menjalankan seeder, Anda dapat login menggunakan akun berikut:

| Peran | Username | Password |
|---|---|---|
| Admin | admin | admin123 |
| User | user | user123 |

---

## 📌 Ringkasan Proyek

Proyek ini merupakan implementasi sederhana namun fungsional dari sistem e-voting berbasis web yang menekankan:
- keamanan akses berbasis role
- keterbatasan waktu voting
- pencegahan suara ganda
- integritas data melalui hashing SHA-256
- manajemen kandidat dan user
