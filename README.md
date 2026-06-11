# 🐾 PetCare - Sistem Manajemen Penitipan & Perawatan Hewan

PetCare adalah aplikasi berbasis web modern untuk mengelola klinik hewan dan penitipan hewan peliharaan (Pet Hotel/Boarding). Aplikasi ini dirancang dengan antarmuka premium berbasis Tailwind CSS yang responsif, dilengkapi visual yang dinamis, micro-interactions, dan fitur-fitur pintar untuk memudahkan operasional harian.

---

## ✨ Fitur Utama & Keunggulan

### 1. 🏨 Manajemen Penitipan (Pet Boarding & Hotel)
* **Status Hunian Kandang:** Memantau ketersediaan slot kandang/kamar inap secara real-time.
* **Smart Search (Pencarian Pintar):** Cari kamar dengan mudah berdasarkan nomor kamar (misalnya: `Kamar 01`, `01`, `Kamar 1`), status (`Terisi`, `Selesai`, `Batal`), atau nama hewan peliharaan.
* **Rincian Check-In & Check-Out:** Mengatur durasi titip, biaya penitipan, catatan khusus, serta melacak durasi sisa inap.

### 2. 🎂 Pet Birthday Reminder (Fitur Unik)
* Fitur otomatis di Dashboard yang mendeteksi dan menampilkan hewan peliharaan yang akan berulang tahun dalam kurun waktu **7 hari ke depan** agar klinik dapat memberikan ucapan selamat atau penawaran khusus kepada pemilik.

### 3. 💪 Pet Health Score & Age Calculator
* **Health Score (0-100):** Algoritma interaktif yang mengukur tingkat kesehatan hewan berdasarkan frekuensi pemeriksaan medis dan riwayat penitipan.
* **Age Calculator:** Menghitung umur hewan peliharaan secara presisi dalam format tahun dan bulan berdasarkan tanggal lahirnya.

### 4. 📷 Unggah Foto Profil Hewan
* Mendukung pengunggahan foto profil hewan peliharaan di form tambah & edit dengan penanganan fallback otomatis (menggunakan gambar dinamis dari Unsplash berdasarkan spesies) serta *bypass* pengecekan dependensi PHP GD extension menggunakan validasi tipe MIME file.

### 5. 🏥 Rekam Medis (Medical Records)
* Riwayat pemeriksaan medis terintegrasi yang mencakup gejala, diagnosis, tindakan perawatan, dan biaya pengobatan per pasien hewan.

### 6. 👤 Manajemen Pemilik & Pengguna (Owner & User)
* Melacak total pengguna sistem secara riil dari database.
* Manajemen data pemilik hewan (Pet Owner) beserta nomor telepon yang terhubung langsung ke daftar hewan yang dimiliki.

---

## 🛠️ Tech Stack

* **Framework:** Laravel 11 (PHP)
* **Styling & UI:** Tailwind CSS (Modern Glassmorphism, Dark/Light Mode adaptif)
* **Database:** MySQL / SQLite
* **Icons:** FontAwesome v6

---

## 🚀 Cara Instalasi & Menjalankan Project

Ikuti langkah-langkah berikut untuk menjalankan project PetCare di komputer lokal Anda:

### 1. Clone & Masuk ke Folder Project
```bash
git clone <repository-url>
cd PetCare
```

### 2. Install Dependensi PHP & Node.js
```bash
composer install
npm install
```

### 3. Konfigurasi Environment File
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Lalu sesuaikan konfigurasi database Anda di dalam file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petcare
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Jalankan Migrasi & Seeder Database
Jalankan perintah berikut untuk membuat tabel dan mengisi data awal (termasuk akun admin default):
```bash
php artisan migrate --seed
```

### 6. Buat Symbolic Link untuk Storage
Perintah ini diperlukan agar foto hewan peliharaan yang diunggah dapat diakses secara publik:
```bash
php artisan storage:link
```

### 7. Jalankan Server Lokal
Jalankan server Laravel:
```bash
php artisan serve
```
Dan jalankan Vite dev server untuk aset CSS & JS:
```bash
npm run dev
```

Aplikasi kini siap diakses di browser melalui alamat: `http://127.0.0.1:8000`

---

## 👥 Akun Akses Default (Seeder)
Anda dapat masuk ke sistem menggunakan akun bawaan berikut setelah menjalankan database seeder:
* **Email:** `sanjanihabib@gmail.com`
* **Password:** `password`
