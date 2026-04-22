# Laravel Web Inventory

Aplikasi web inventory sederhana menggunakan **Laravel 12** dan **Bootstrap 5**.

---

## Fitur

* **Authentication**

  * Login & logout menggunakan session Laravel

* **Role Management**

  * **Admin**

    * CRUD user
    * Akses penuh inventory
  * **Petugas**

    * Hanya mengelola inventory

* **Inventory Management**

  * CRUD Produk (kode, nama, stok)
  * Transaksi barang masuk & keluar
  * Update stok otomatis
  * Riwayat transaksi

---

## Requirements

* PHP >= 8.2
* Composer
* MySQL / MariaDB / SQLite
* Node.js (optional, untuk asset compilation)

---

## Instalasi

### 1. Clone Repository

```bash
git clone <https://github.com/mhmmdrivaldhi/laravel-web-inventory.git>
cd laravel-web-inventory
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=yourdatabase
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrasi & Seeder

```bash
php artisan migrate --seed
```

### 6. Jalankan Server

```bash
php artisan serve
```

### 7. Akses Aplikasi

Buka browser:

```
http://localhost:8000
```

---

## Access Account

| Role    | Email                                                   | Password    |
| ------- | ------------------------------------------------------- | ----------- |
| Admin   | [admin@gmail.com] | admin123    |
| Petugas | [rivaldhyipal04@gmail.com] | rivaldhi10 |

---

##  Struktur Database

### users

```
id
name
email
password
role (admin/petugas)
timestamps
```

### products

```
id
code (unique)
name
stock
timestamps
```

### transactions

```
id
product_id (FK)
user_id (FK)
type (in/out)
quantity
notes
timestamps
```

---

## Alur Penggunaan

1. Login menggunakan akun admin atau petugas

2. **Dashboard**

   * Melihat ringkasan stok dan transaksi terbaru

3. **Produk**

   * Tambah, edit, hapus produk

4. **Transaksi**

   * Input barang masuk / keluar
   * Stok otomatis terupdate

5. **User Management (Admin Only)**

   * Kelola akun user

---

## Catatan

* Stok akan otomatis:

  * **Bertambah** saat transaksi `IN`
  * **Berkurang** saat transaksi `OUT`
* Sistem akan mencegah stok menjadi minus (jika sudah diimplementasikan validasi)

