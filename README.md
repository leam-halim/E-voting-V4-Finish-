# 🗳️ Sistem E-Voting - CodeIgniter 4

Sistem E-Voting ini dirancang untuk mengelola dan memfasilitasi proses pemilihan umum secara digital dengan aman, transparan, dan berintegritas tinggi. Sistem ini memiliki mekanisme keamanan canggih seperti **Pengunci Waktu (Time-Lock)**, **Autentikasi & Aktivasi Token Pemilih**, serta **Verifikasi Integritas Data menggunakan Hashing SHA-256**.

Untuk antarmuka dashboard admin dan pengguna, proyek ini menggunakan template **[SB Admin 2](https://startbootstrap.com/theme/sb-admin-2)** yang berbasis Bootstrap 4 untuk memberikan tampilan yang modern, responsif, dan premium.

---

## 👥 Fitur Utama Berdasarkan Peran

### 1. Peran: Admin (Manajemen & Validasi Sistem)
Admin memiliki kendali penuh untuk mengelola jalannya pemilihan:
*   **Autentikasi Aman:** Masuk ke panel kontrol admin.
*   **Manajemen Kandidat (CRUD):** Menambah, mengubah, dan menghapus data pasangan calon (nama, visi-misi, foto) dengan enkripsi integritas SHA-256.
*   **Manajemen Pemilih (DPT):**
    *   Mendaftarkan pemilih baru dengan status awal **Belum Aktif**.
    *   Pembuatan **Token PIN Aktivasi unik** secara otomatis (contoh: `VOTE-XXXXXX`).
    *   Melakukan verifikasi akun pemilih secara manual.
    *   Meregenerasi Token PIN baru jika pemilih kehilangan PIN mereka.
*   **Pengaturan Jadwal Pemilihan (Time-Lock):** Mengatur waktu mulai dan berakhirnya pemilihan secara presisi.
*   **Kontrol Publikasi Real-Time:** Opsi untuk menyembunyikan hasil perolehan suara dari pemilih selama proses voting berlangsung demi asas kerahasiaan.
*   **Laporan Hasil Pemilihan:**
    *   **Cetak / PDF:** Laporan hasil suara dengan tampilan cetak yang bersih dan rapi.
    *   **Ekspor Excel (CSV):** Mengunduh rekapitulasi suara untuk audit data eksternal.

### 2. Peran: User / Pemilih (Penyaluran Suara)
Pemilih dapat memberikan suaranya dengan mudah dan terjamin kerahasiaannya:
*   **Login & Aktivasi Akun:** Mengaktifkan akun menggunakan **Token PIN Aktivasi** dari Admin sebelum dapat memberikan suara.
*   **Informasi Calon:** Membaca profil lengkap, visi, dan misi masing-masing kandidat.
*   **Pencoblosan Tunggal (Voting):** Memberikan suara satu kali dengan konfirmasi berlapis untuk menghindari kesalahan.
*   **Audit Digital SHA-256:** Setiap suara yang masuk dienkripsi bersama timestamp menghasilkan hash **SHA-256** unik sebagai bukti keabsahan suara.
*   **Pantau Hasil:** Melihat hasil perolehan suara setelah pemilihan ditutup (atau saat dipublikasikan oleh Admin).

---

## 🔒 Fitur Keamanan (Digital Trust Sovereignty)
1.  **SHA-256 Hashing:** Menjamin bahwa data kandidat dan suara tidak dapat dimanipulasi (*immutability*). Setiap perubahan data akan merusak integritas hash yang dapat dipantau di halaman **Verify Data**.
2.  **State Protection:** Validasi ketat di sisi server untuk mencegah pengiriman suara ganda (*double voting*) atau bypass sebelum/setelah masa pemilihan.

---

## ⚙️ Persyaratan Sistem
Sebelum memulai instalasi, pastikan sistem Anda memenuhi persyaratan berikut:
*   **PHP** versi `8.1` atau lebih tinggi.
*   **Composer** terinstal di perangkat Anda.
*   **MySQL / MariaDB** sebagai database engine.
*   Ekstensi PHP berikut harus aktif:
    *   `intl`
    *   `mbstring`
    *   `openssl` / `curl`

---

## 🚀 Langkah-Langkah Instalasi & Implementasi

Ikuti langkah-langkah di bawah ini untuk menjalankan project di perangkat lokal Anda:

### 1. Clone atau Unduh Project
Pastikan seluruh file project berada di direktori web server Anda (atau folder kerja lokal).

### 2. Instalasi Dependensi via Composer
Buka terminal pada direktori project Anda, lalu jalankan perintah berikut untuk mengunduh semua pustaka PHP yang diperlukan:
```bash
composer install
```

### 3. Konfigurasi Environment (`.env`)
Salin file konfigurasi `env` bawaan menjadi `.env`:
```bash
cp env .env
```
Buka file `.env` yang baru dibuat, lalu sesuaikan bagian konfigurasi database Anda. Contoh pengaturan default:
```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = e_voting_db
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 4. Membuat Database
Buat database baru di server MySQL Anda dengan nama sesuai konfigurasi `.env` di atas, misalnya:
```sql
CREATE DATABASE e_voting_db;
```

### 5. Jalankan Migrasi Database
Jalankan perintah Spark berikut untuk membuat semua tabel yang dibutuhkan di database secara otomatis:
```bash
php spark migrate
```

### 6. Jalankan Database Seeder (Demo Data)
Jalankan perintah berikut untuk mengisi data awal (seperti akun Admin dan User uji coba):
```bash
php spark db:seed MainSeeder
```

### 7. Menjalankan Server Lokal
Jalankan server bawaan CodeIgniter 4 menggunakan perintah:
```bash
php spark serve
```
Setelah server berjalan, Anda dapat mengakses aplikasi di browser melalui URL:
👉 **[http://localhost:8080](http://localhost:8080)**

---

## 🔐 Kredensial Uji Coba (Demo Accounts)

Untuk mempermudah pengujian, Anda dapat masuk menggunakan akun default berikut setelah menjalankan database seeder:

| Peran | Username | Password | Keterangan |
|---|---|---|---|
| **Admin** | `admin` | `admin123` | Akses penuh ke Dashboard & Pengaturan |
| **User (DPT)** | `user` | `user123` | Perlu diaktivasi dengan Token jika belum aktif |

---

## 🎨 Kontribusi Template
Sistem E-Voting ini menggunakan:
*   **[SB Admin 2 Theme](https://startbootstrap.com/theme/sb-admin-2)** oleh Start Bootstrap.
*   **Bootstrap 4** untuk framework styling.
