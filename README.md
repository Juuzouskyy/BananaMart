# 🍌 BananaMart

## Sistem Informasi Persediaan Barang

### Deskripsi
BananaMart merupakan aplikasi berbasis web yang digunakan untuk mengelola persediaan barang, mulai dari data kategori, supplier, produk, pembelian, penjualan, hingga laporan.

---

## 👨‍💻 Nama

Muhammad Fadhil Hasibuan

## 🆔 NIM

240170215

---

## 🛠 Teknologi

- Laravel 12
- PHP
- MySQL
- Bootstrap
- AdminLTE
- Chart.js

---

## 🚀 Cara Instalasi

### Clone Repository

```bash
git clone https://github.com/Juuzouskyy/BananaMart.git
```

### Masuk Folder

```bash
cd BananaMart
```

### Install Dependency

```bash
composer install
npm install
```

### Copy File Environment

```bash
cp .env.example .env
```
### Konfigurasi Database

Edit file `.env` lalu sesuaikan database MySQL.

```env
DB_DATABASE=bananamart
DB_USERNAME=root
DB_PASSWORD=
```

### Generate Key

```bash
php artisan key:generate
```

### Jalankan Aplikasi

```bash
php artisan serve
```

---

## 🔑 Akun Demo

### Admin

Email : fadhil@gmail.com

Password : Admin1

### User

Email : kasir@gmail.com

Password : 12345678

---

# 📷 Dokumentasi

## Login

![Login](screenshots/login.png)

## Verifikasi Email

![Resend Email](screenshots/verify-email.png)

## Dashboard

![Dashboard](screenshots/dashboard.png)

## CRUD

### Kategori
![Kategori](screenshots/kategori.png)

### Supplier
![Supplier](screenshots/supplier.png)

### Produk
![Produk](screenshots/produk.png)

### Pembelian
![Pembelian](screenshots/pembelian.png)

### Penjualan
![Penjualan](screenshots/penjualan.png)

### Manajemen User
![User](screenshots/users.png)

## REST API

![REST API](screenshots/api-supplier.png)
![REST API](screenshots/api-categories.png)
![REST API](screenshots/products.png)

## Hak Akses

### Admin
![Admin](screenshots/admin.png)

### User
![User](screenshots/user.png)

## Responsive

### Desktop
![Desktop](screenshots/desktop.png)

### Mobile
![Mobile](screenshots/mobile.png)

## Export PDF

![PDF](screenshots/pdf-pembelian.png)
![PDF](screenshots/pdf-penjualan.png)
![PDF](screenshots/laporan-pembelian.png)
![PDF](screenshots/laporan-penjualan.png)
