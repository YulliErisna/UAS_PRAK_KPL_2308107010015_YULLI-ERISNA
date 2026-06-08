# 🗂️ Inventory API

**Backend REST API untuk Inventaris Barang Laboratorium**  
Ujian Akhir Semester - Mata Kuliah Kualitas Perangkat Lunak

---

## 📋 Deskripsi Project

Project ini adalah REST API berbasis Laravel 10 yang menyediakan fitur CRUD lengkap untuk mengelola inventaris barang laboratorium. API ini dirancang dengan struktur response JSON yang konsisten dan validasi data yang ketat.

### Teknologi yang Digunakan
- **Framework**: Laravel 10.x
- **PHP**: ^8.1
- **Database**: MySQL (via XAMPP)
- **Server**: Built-in PHP Server (`php artisan serve`)

---

## ⚙️ Persyaratan Sistem

Pastikan sudah terinstall:
- [XAMPP](https://www.apachefriends.org/) versi terbaru (PHP 8.1+, MySQL)
- [Composer](https://getcomposer.org/) 2.x
- PHP 8.1 atau lebih baru

### Verifikasi PHP Version
```bash
php --version
# Minimal: PHP 8.1.x
```

---

## 🚀 Panduan Instalasi Lengkap

### Langkah 1: Persiapan Database

1. Buka **XAMPP Control Panel**
2. Klik **Start** pada **Apache** dan **MySQL**
3. Buka browser dan akses `http://localhost/phpmyadmin`
4. Klik **New** di sidebar kiri
5. Buat database baru:
   - **Database name**: `inventory_db`
   - **Collation**: `utf8mb4_unicode_ci`
6. Klik **Create**

### Langkah 2: Ekstrak dan Masuk ke Folder Project

```bash
# Buka Command Prompt (CMD) atau Git Bash
# Masuk ke folder project yang sudah diekstrak

cd C:\xampp\htdocs\inventory-api
# ATAU sesuaikan dengan lokasi folder Anda
```

### Langkah 3: Install Dependencies

```bash
composer install
```

> ⏳ Proses ini membutuhkan waktu beberapa menit untuk mengunduh semua package Laravel.

### Langkah 4: Konfigurasi Environment

File `.env` sudah dikonfigurasi. Jika perlu ubah, buka file `.env` dan sesuaikan:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_db
DB_USERNAME=root
DB_PASSWORD=
```

> ⚠️ **Catatan**: Jika MySQL XAMPP Anda menggunakan password, isi `DB_PASSWORD` dengan password tersebut.

### Langkah 5: Generate Application Key

```bash
php artisan key:generate
```

Output yang diharapkan:
```
Application key set successfully.
```

### Langkah 6: Jalankan Migration

```bash
php artisan migrate
```

Output yang diharapkan:
```
   INFO  Running migrations.

  2024_01_01_000000_create_users_table ............... 13ms DONE
  2024_01_01_000001_create_inventories_table ......... 18ms DONE
```

### Langkah 7: Jalankan Seeder (Data Dummy)

```bash
php artisan db:seed
```

Output yang diharapkan:
```
   INFO  Seeding database.

  Database\Seeders\InventorySeeder ...............................................
  ✅ Seeder InventorySeeder berhasil! 15 data inventaris telah ditambahkan.
  🎉 Database seeding selesai! Semua data berhasil ditambahkan.
```

### Langkah 8: Jalankan Server

```bash
php artisan serve
```

Output yang diharapkan:
```
   INFO  Server running on [http://127.0.0.1:8000].

  Press Ctrl+C to stop the server
```

---

## ✅ Verifikasi Instalasi

Buka browser atau Postman dan akses:
```
GET http://127.0.0.1:8000/api/health
```

Response yang diharapkan:
```json
{
    "success": true,
    "message": "Inventory API is running!",
    "version": "1.0.0",
    "timestamp": "2024-01-15T10:00:00.000000Z"
}
```

---

## 📡 Daftar Endpoint API

### Base URL
```
http://127.0.0.1:8000
```

### Endpoints

| Method | Endpoint | Deskripsi | Status Code |
|--------|----------|-----------|-------------|
| `GET` | `/api/health` | Health check | 200 |
| `GET` | `/api/inventories` | Ambil semua inventaris | 200 |
| `POST` | `/api/inventories` | Tambah inventaris baru | 201 |
| `GET` | `/api/inventories/{id}` | Ambil detail inventaris | 200 / 404 |
| `PUT` | `/api/inventories/{id}` | Update inventaris | 200 / 404 |
| `DELETE` | `/api/inventories/{id}` | Hapus inventaris | 200 / 404 |

---

## 📝 Format Request & Response

### POST /api/inventories

**Request Body:**
```json
{
    "item_name": "Laptop Lenovo ThinkPad",
    "quantity": 10,
    "category": "Komputer",
    "location": "Lab Komputer A",
    "condition": "Baik",
    "serial_number": "INV-2024-LTP001",
    "purchase_date": "2024-01-10",
    "description": "Laptop untuk praktikum pemrograman"
}
```

**Response 201 Created:**
```json
{
    "success": true,
    "message": "Data inventaris berhasil ditambahkan.",
    "data": {
        "id": 16,
        "item_name": "Laptop Lenovo ThinkPad",
        "quantity": 10,
        "category": "Komputer",
        "location": "Lab Komputer A",
        "condition": "Baik",
        "serial_number": "INV-2024-LTP001",
        "purchase_date": "2024-01-10",
        "description": "Laptop untuk praktikum pemrograman",
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
    }
}
```

### GET /api/inventories

**Query Parameters (opsional):**
| Parameter | Tipe | Deskripsi | Contoh |
|-----------|------|-----------|--------|
| `page` | integer | Halaman ke berapa | `?page=1` |
| `per_page` | integer | Data per halaman (1-100) | `?per_page=10` |
| `category` | string | Filter by kategori | `?category=Komputer` |
| `condition` | string | Filter by kondisi | `?condition=Baik` |
| `location` | string | Filter by lokasi | `?location=Lab Komputer A` |
| `search` | string | Cari by nama/serial/deskripsi | `?search=laptop` |
| `sort_by` | string | Field untuk sorting | `?sort_by=item_name` |
| `sort_order` | string | asc atau desc | `?sort_order=asc` |

**Response 200 OK:**
```json
{
    "success": true,
    "message": "Data inventaris berhasil diambil.",
    "data": [...],
    "pagination": {
        "current_page": 1,
        "per_page": 10,
        "total": 15,
        "last_page": 2,
        "from": 1,
        "to": 10
    }
}
```

### Kondisi Barang yang Valid
```
Baik | Rusak Ringan | Rusak Berat | Tidak Layak Pakai
```

### Response Error

**422 Validation Error:**
```json
{
    "success": false,
    "message": "Validasi gagal. Periksa kembali data yang Anda kirimkan.",
    "errors": {
        "item_name": ["Nama barang wajib diisi."],
        "condition": ["Kondisi barang harus salah satu dari: Baik, Rusak Ringan, Rusak Berat, Tidak Layak Pakai."]
    }
}
```

**404 Not Found:**
```json
{
    "success": false,
    "message": "Data inventaris dengan ID 999 tidak ditemukan."
}
```

---

## 🔧 Struktur Database

### Tabel: `inventories`

| Field | Tipe | Null | Deskripsi |
|-------|------|------|-----------|
| `id` | BIGINT UNSIGNED AUTO_INCREMENT | No | Primary key |
| `item_name` | VARCHAR(255) | No | Nama barang |
| `quantity` | INT UNSIGNED | No | Jumlah unit |
| `category` | VARCHAR(100) | No | Kategori barang |
| `location` | VARCHAR(255) | No | Lokasi penyimpanan |
| `condition` | ENUM | No | Kondisi barang |
| `serial_number` | VARCHAR(100) | Yes | Nomor seri (unik) |
| `purchase_date` | DATE | Yes | Tanggal pembelian |
| `description` | TEXT | Yes | Keterangan |
| `created_at` | TIMESTAMP | Yes | Waktu dibuat |
| `updated_at` | TIMESTAMP | Yes | Waktu diperbarui |

---

## 📮 Panduan Penggunaan Postman

### Import Collection

1. Buka **Postman**
2. Klik tombol **Import** (kiri atas)
3. Pilih file `postman_collection.json` dari folder project
4. Klik **Import**

### Setup Environment

1. Di Postman, klik **Environment** (kanan atas)
2. Set variable:
   - `base_url` = `http://127.0.0.1:8000`
   - `inventory_id` = `1`

### Urutan Pengujian yang Disarankan

1. ✅ **Health Check** - Pastikan API berjalan
2. ✅ **GET All Inventories** - Cek data seeder berhasil
3. ✅ **POST Create Inventory** - Tambah data baru
4. ✅ **GET Inventory Detail** - Cek detail data
5. ✅ **PUT Update Inventory** - Update data
6. ✅ **GET Inventory Detail** (lagi) - Verifikasi update
7. ✅ **DELETE Inventory** - Hapus data
8. ✅ **GET Inventory Detail** (setelah delete) - Harapan: 404

---

## 📸 Panduan Screenshot untuk Laporan UAS

### Screenshot yang Perlu Diambil

#### 1. Screenshot GET All Inventories
- **URL**: `GET http://127.0.0.1:8000/api/inventories`
- **Yang dibuktikan**: API dapat menampilkan semua data dengan pagination
- **Status code yang diharapkan**: `200 OK`
- **Catatan**: Tampilkan response body yang berisi array data dan info pagination

#### 2. Screenshot POST Create (Sukses)
- **URL**: `POST http://127.0.0.1:8000/api/inventories`
- **Yang dibuktikan**: API berhasil menyimpan data baru
- **Status code yang diharapkan**: `201 Created`
- **Catatan**: Tampilkan request body dan response yang berisi data dengan ID baru

#### 3. Screenshot POST Create (Validation Error)
- **URL**: `POST http://127.0.0.1:8000/api/inventories`
- **Body**: Kirim body kosong atau field yang salah
- **Yang dibuktikan**: Sistem melakukan validasi dengan pesan error yang jelas
- **Status code yang diharapkan**: `422 Unprocessable Entity`

#### 4. Screenshot GET Detail (Sukses)
- **URL**: `GET http://127.0.0.1:8000/api/inventories/1`
- **Yang dibuktikan**: API dapat menampilkan satu data berdasarkan ID
- **Status code yang diharapkan**: `200 OK`

#### 5. Screenshot GET Detail (404)
- **URL**: `GET http://127.0.0.1:8000/api/inventories/99999`
- **Yang dibuktikan**: Error handling berjalan dengan baik
- **Status code yang diharapkan**: `404 Not Found`

#### 6. Screenshot PUT Update (Sukses)
- **URL**: `PUT http://127.0.0.1:8000/api/inventories/1`
- **Yang dibuktikan**: API dapat memperbarui data yang ada
- **Status code yang diharapkan**: `200 OK`
- **Catatan**: Bandingkan nilai sebelum dan sesudah update

#### 7. Screenshot DELETE (Sukses)
- **URL**: `DELETE http://127.0.0.1:8000/api/inventories/{id}`
- **Yang dibuktikan**: API dapat menghapus data
- **Status code yang diharapkan**: `200 OK`
- **Catatan**: Setelah delete, coba GET detail lagi untuk membuktikan data sudah terhapus

#### 8. Screenshot Database (phpMyAdmin)
- Buka `http://localhost/phpmyadmin`
- Masuk ke tabel `inventories`
- Screenshot isi tabel untuk membuktikan data tersimpan di database

---

## 🏗️ Struktur Folder Project

```
inventory-api/
├── app/
│   ├── Console/
│   │   └── Kernel.php
│   ├── Exceptions/
│   │   └── Handler.php          ← Error handling terpusat
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       └── InventoryController.php  ← CRUD Logic
│   │   ├── Middleware/           ← Middleware Laravel
│   │   ├── Requests/
│   │   │   ├── StoreInventoryRequest.php    ← Validasi POST
│   │   │   └── UpdateInventoryRequest.php  ← Validasi PUT
│   │   └── Resources/
│   │       └── InventoryResource.php       ← Format Response JSON
│   ├── Models/
│   │   └── Inventory.php        ← Model Eloquent
│   └── Providers/               ← Service Providers
├── bootstrap/
│   └── app.php
├── config/
│   ├── app.php
│   ├── database.php
│   └── ...
├── database/
│   ├── factories/
│   │   └── InventoryFactory.php ← Factory untuk testing
│   ├── migrations/
│   │   └── ..._create_inventories_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── InventorySeeder.php  ← 15 data dummy
├── public/
│   └── index.php
├── routes/
│   ├── api.php                  ← Definisi route API
│   └── web.php
├── storage/
│   └── logs/
│       └── laravel.log
├── .env                         ← Konfigurasi environment
├── artisan
├── composer.json
├── postman_collection.json      ← Collection Postman
└── README.md                    ← Panduan ini
```

---

## 🐛 Troubleshooting

### Error: "php_pdo_mysql" not found
```bash
# Buka php.ini (C:\xampp\php\php.ini)
# Uncomment (hapus titik koma) baris:
# extension=pdo_mysql
# extension=mysqli
```

### Error: "SQLSTATE[HY000] Access denied"
```
Periksa file .env:
- DB_USERNAME=root
- DB_PASSWORD= (kosongkan jika tidak ada password)
```

### Error: "Class not found" setelah composer install
```bash
composer dump-autoload
```

### Port 8000 sudah terpakai
```bash
php artisan serve --port=8001
# Akses di: http://127.0.0.1:8001
```

### Reset database dan seeder ulang
```bash
php artisan migrate:fresh --seed
```

---

## 👨‍💻 Informasi Developer

Project ini dibuat sebagai bagian dari **Ujian Akhir Semester Kualitas Perangkat Lunak**.

**Stack**: Laravel 10 | PHP 8.1 | MySQL | REST API

---

*Semoga sukses ujiannya! 🎓*
