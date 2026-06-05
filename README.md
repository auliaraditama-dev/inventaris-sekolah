# 📦 Sistem Inventaris Sekolah

<p align="center">
  <img src="https://laravel.com/img/logomark.min.svg" width="120" alt="Logo">
</p>

<p align="center">
<strong>Sistem Manajemen Inventaris Sekolah berbasis Web</strong><br>
Dibangun menggunakan Laravel untuk memudahkan pengelolaan aset dan barang sekolah.
</p>

---

## 🚀 Tentang Project

Sistem Inventaris Sekolah ini adalah aplikasi web yang digunakan untuk mengelola data barang, ruangan, peminjaman, dan pengembalian inventaris di lingkungan sekolah.

Aplikasi ini bertujuan untuk:

* Mencatat barang inventaris secara digital
* Mempermudah monitoring aset sekolah
* Mengelola peminjaman dan pengembalian barang
* Mengurangi kehilangan dan kesalahan data manual

---

## ✨ Fitur Utama

* 📋 Manajemen data barang inventaris
* 🏫 Manajemen ruangan / lokasi barang
* 👤 Manajemen user (admin, petugas, siswa)
* 🔄 Sistem peminjaman & pengembalian barang
* 📊 Dashboard statistik inventaris
* 🔍 Pencarian barang cepat
* 🧾 Riwayat transaksi barang
* 🔐 Sistem autentikasi login

---

## 🛠️ Teknologi yang Digunakan

* ⚙️ Laravel Framework
* 🎨 Vite + Tailwind CSS
* 🗄️ MySQL Database
* 🧠 PHP 8+
* 📦 Node.js & NPM

---

## 📥 Instalasi Project

### 1. Clone repository

```bash
git clone <repo-url>
cd inventaris-sekolah
```

### 2. Install dependency PHP

```bash
composer install
```

### 3. Install dependency frontend

```bash
npm install
```

### 4. Setup environment

```bash
copy .env.example .env
php artisan key:generate
```

### 5. Setup database

* Buat database di MySQL (contoh: `inventaris_sekolah`)
* Atur di file `.env`:

```env
DB_DATABASE=inventaris_sekolah
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Jalankan migration

```bash
php artisan migrate
```

### 7. Jalankan project

```bash
php artisan serve
npm run dev
```

---

## 📊 Struktur Sistem

* **Barang** → data inventaris sekolah
* **Ruangan** → lokasi penyimpanan barang
* **User** → admin, petugas, siswa
* **Peminjaman** → transaksi keluar barang
* **Pengembalian** → transaksi barang kembali

---

## 🎯 Tujuan Project

Project ini dibuat sebagai:

* Tugas PKL / Ujian Kompetensi
* Latihan pengembangan web menggunakan Laravel
* Implementasi sistem inventaris digital

---

## 👨‍💻 Developer

Dibuat oleh: **Maul**

---

## 📄 License

Project ini bersifat open-source untuk keperluan edukasi dan pengembangan.


