# 📚 Dokumentasi API GoonMarket

### Teknologi yang Digunakan

| Komponen | Versi | Deskripsi |
|----------|-------|-----------|
| **PHP** | 8.1+ | Bahasa pemrograman utama |
| **CodeIgniter** | 4.x | Web framework PHP |
| **MySQL** | 5.7+ | Database management system |
| **Composer** | Latest | PHP dependency manager |

### Persyaratan Server

```
PHP >= 8.1 dengan extension:
- intl
- mbstring
- json (default)
- mysqli (untuk MySQL)
- curl (untuk HTTP requests)
```

---

## 🚀 Setup & Instalasi

### Prasyarat

Sebelum memulai, pastikan Anda memiliki:
- PHP 8.1 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Composer (package manager untuk PHP)
- Git (untuk version control)

### Penjelasan Folder Penting

| Folder | Fungsi |
|--------|--------|
| **app/Config** | Berisi file konfigurasi aplikasi seperti routes, database, dll |
| **app/Controllers** | Berisi class-class controller untuk menangani request API |
| **app/Models** | Berisi class-class model untuk interaksi dengan database |

---

## ⚙️ Konfigurasi

### File Konfigurasi Utama

#### 1. File `app/Config/Routes.php` - Route Configuration

```php
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home route
$routes->get('/', 'Home::index');

// Authentication routes
$routes->post('/registrasi', 'RegistrasiController::registrasi');
$routes->post('/login', 'LoginController::login');

// Inventaris routes (RESTful)
$routes->group('inventaris', function($routes) {
    $routes->post('/', 'InventarisController::create');           // Create
    $routes->get('/', 'InventarisController::list');              // Read all
    $routes->get('(:segment)', 'InventarisController::detail/$1'); // Read one
    $routes->put('(:segment)', 'InventarisController::ubah/$1');  // Update
    $routes->delete('(:segment)', 'InventarisController::hapus/$1'); // Delete
});
```

**Penjelasan Routes:**

- `$routes->get()` - HTTP GET request
- `$routes->post()` - HTTP POST request
- `$routes->put()` - HTTP PUT request (untuk update)
- `$routes->delete()` - HTTP DELETE request (untuk hapus)
- `$routes->group()` - Mengelompokkan routes dengan prefix

#### 2. File `app/Config/Database.php` - Database Configuration

```php
public array $default = [
    'DSN'          => '',
    'hostname'     => 'localhost',
    'username'     => 'root',
    'password'     => '',
    'database'     => 'goonmarket',
    'DBDriver'     => 'MySQLi',
    'DBPrefix'     => '',
    'pConnect'     => false,
    'DBDebug'      => true,
    'charset'      => 'utf8mb4',
    'DBCollat'     => 'utf8mb4_general_ci',
    'swapPre'      => '',
    'encrypt'      => false,
    'compress'     => false,
    'strictOn'     => false,
    'failover'     => [],
    'port'         => 3306,
];
```

**Penjelasan Parameter:**

| Parameter | Penjelasan |
|-----------|-----------|
| `hostname` | Alamat server database |
| `username` | Username untuk login ke database |
| `password` | Password untuk login ke database |
| `database` | Nama database yang akan digunakan |
| `DBDriver` | Driver database (MySQLi, SQLite3, Postgre, etc) |
| `charset` | Character set database |
| `port` | Port database (default MySQL: 3306) |
| `DBDebug` | Enable/disable debug mode database |

---

## 🗄️ Database

### Database Schema

#### Tabel: `users`

```sql
CREATE TABLE `member` (
	`id` INT NOT NULL AUTO_INCREMENT,
	`nama` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`email` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`password` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	PRIMARY KEY (`id`) USING BTREE
);
```

**Penjelasan Field:**

| Field | Tipe | Keterangan |
|-------|------|-----------|
| `id` | INT | Primary key, auto increment |
| `nama` | VARCHAR(100) | Nama lengkap pengguna |
| `email` | VARCHAR(100) | Email pengguna (unique) |
| `password` | VARCHAR(255) | Password terenkripsi |
| `created_at` | TIMESTAMP | Waktu pembuatan record |
| `updated_at` | TIMESTAMP | Waktu update terakhir |
| `deleted_at` | TIMESTAMP | Soft delete timestamp |

#### Tabel: `inventaris`

```sql
CREATE TABLE `inventaris` (
	`id` INT NOT NULL AUTO_INCREMENT,
	`nama` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`harga` INT NOT NULL,
	`jumlah` INT NOT NULL,
	`tanggal_masuk` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`tanggal_kedaluwarsa` VARCHAR(255) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	PRIMARY KEY (`id`) USING BTREE
);
```

**Penjelasan Field:**

| Field | Tipe | Keterangan |
|-------|------|-----------|
| `id` | INT | Primary key, auto increment |
| `nama` | VARCHAR(150) | Nama produk |
| `harga` | DECIMAL(10, 2) | Harga produk |
| `jumlah` | INT | Jumlah stok tersedia |
| `tanggal_masuk` | TIMESTAMP | Waktu pembuatan record |
| `tanggal_kedaluwarsa` | TIMESTAMP | Waktu update terakhir |

---

## 🛣️ Routes & API Endpoints

### Overview API Routes

Berikut adalah seluruh endpoint API yang tersedia dalam aplikasi:

### 1. Authentication Endpoints

#### `POST /registrasi`
**Deskripsi:** Register/membuat akun pengguna baru

**Request Body:**
```json
{
  "nama": "John Doe",
  "email": "john@example.com",
  "password": "password123",
}
```

**Response Success (201):**
```json
{
  "status": 201,
  "message": "Registrasi berhasil",
  "data": {
    "id": 1,
    "nama": "John Doe",
    "email": "john@example. com",
  }
}
```

**Response Error (400):**
```json
{
  "status": 400,
  "message": "Email sudah terdaftar",
  "errors": {
    "email": "Email harus unik"
  }
}
```

#### `POST /login`
**Deskripsi:** Login/autentikasi pengguna

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response Success (200):**
```json
{
  "status": 200,
  "message": "Login berhasil",
  "data": {
    "id": 1,
    "nama": "John Doe",
    "email": "john@example.com",
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

**Response Error (401):**
```json
{
  "status": 401,
  "message": "Email atau password salah"
}
```

---

### 3.  Inventaris Endpoints (RESTful)

#### `POST /inventaris`
**Deskripsi:** Membuat/menambah inventaris baru

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "nama": "Laptop Asus",
  "harga": 12000000,
  "jumlah": 5
  "tanggal_masuk": "10 Januari 2025"
  "tanggal_kedaluwarsa": "10 Januari 2050"
}
```

**Response Success (201):**
```json
{
  "status": 201,
  "message": "Inventaris berhasil ditambahkan",
  "data": {
    "id": 1,
    "nama": "Laptop Asus",
    "harga": 12000000,
    "jumlah": 5
    "tanggal_masuk": "10 Januari 2025"
    "tanggal_kedaluwarsa": "10 Januari 2050"
  }
}
```

#### `GET /inventaris`
**Deskripsi:** Mendapatkan daftar semua inventaris

**Response Success (200):**
```json
{
  "status": 200,
  "message": "Data inventaris berhasil diambil",
  "data": [
    {
      "id": 1,
      "nama": "Laptop Asus",
      "harga": 12000000,
      "jumlah": 5
      "tanggal_masuk": "10 Januari 2025"
      "tanggal_kedaluwarsa": "10 Januari 2050"
    },
    {
      "id": 2,
      "nama": "Laptop Samsung",
      "harga": 12436000,
      "jumlah": 5
      "tanggal_masuk": "16 Februari 2025"
      "tanggal_kedaluwarsa": "10 Januari 2050"
    }
  ],
}
```

#### `GET /inventaris/{id}`
**Deskripsi:** Mendapatkan detail inventaris berdasarkan ID

**URL Parameter:**
```
/inventaris/1
```

**Response Success (200):**
```json
{
  "status": 200,
  "message": "Detail produk berhasil diambil",
  "data": {
    "id": 1,
    "nama": "Laptop Asus",
    "harga": 12000000,
    "jumlah": 5
    "tanggal_masuk": "10 Januari 2025"
    "tanggal_kedaluwarsa": "10 Januari 2050"
  }
}
```

**Response Error (404):**
```json
{
  "status": 404,
  "message": "Inventaris tidak ditemukan"
}
```

#### `PUT /inventaris/{id}`
**Deskripsi:** Mengupdate/mengubah data produk inventaris

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**URL Parameter:**
```
/inventaris/1
```

**Request Body:**
```json
{
  "nama": "Laptop Asus ROG",
  "harga": 13000000,
  "stok": 3
}
```

**Response Success (200):**
```json
{
  "status": 200,
  "message": "Produk berhasil diupdate",
  "data": {
    "id": 1,
    "nama": "Laptop Asus ROG",
    "harga": 13000000
    "stok": 3
    "tanggal_masuk": "10 Januari 2025"
    "tanggal_kedaluwarsa": "10 Januari 2050"
  }
}
```

#### `DELETE /inventaris/{id}`
**Deskripsi:** Menghapus/menghapus produk inventaris

**URL Parameter:**
```
/inventaris/1
```

**Response Success (200):**
```json
{
  "status": 200,
  "message": "Inventaris berhasil dihapus"
}
```

**Response Error (404):**
```json
{
  "status": 404,
  "message": "Inventaris tidak ditemukan"
}
```

---

## 🎮 Controllers

### Controller Architecture

Setiap controller menangani logika bisnis untuk endpoint API tertentu. Berikut adalah penjelasan controller yang ada:

### 2. RegistrasiController

**File:** `app/Controllers/RegistrasiController.php`

**Fungsi:**
- Menangani proses registrasi/pendaftaran pengguna baru

**Method Utama:**
```php
public function registrasi()
{
    $request = Services::request();
    $data = [
        'nama'     => $request->getVar('nama'),
        'email'    => $request->getVar('email'),
        'password' => password_hash($request->getVar('password'), PASSWORD_DEFAULT)];

    $model = new MRegistrasi();
    $model->save($data);
}
```
---

### 3.  LoginController

**File:** `app/Controllers/LoginController.php`

**Fungsi:**
- Menangani proses autentikasi/login pengguna
- Generate JWT token untuk session

**Method Utama:**
```php
public function login()
{
    $request = Services::request();

      $email = $request->getVar('email');
      $password = $request->getVar('password');

      $model = new MMember();
      $member = $model->where(['email' => $email])->first();
      if (!$member) {
          return $this->responseHasil(400, false, "Email tidak ditemukan");
      }
      if (!password_verify($password, $member['password'])) {
          return $this->responseHasil(400, false, "Password tidak valid");
      }

      $login = new MLogin();
      $auth_key = $this->RandomString();
      $login->save([
          'member_id' => $member['id'],
          'auth_key'  => $auth_key
      ]);
      $data = [
          'token' => $auth_key,
          'user' => [
              'id'     => $member['id'],
              'email'    => $member['email']
          ]
      ];
}

private function RandomString($length = 100)
{
    $karakkter = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $panjang_karakter = strlen($karakkter);
    $str = '';
    for ($i = 0; $i < $length; $i++) {
        $str .= $karakkter[rand(0, $panjang_karakter - 1)];
    }
    return $str;
}
```

---

### 4. InventarisController

**File:** `app/Controllers/InventarisController.php`

**Fungsi:**
- Menangani CRUD operasi untuk manajemen inventaris/produk
- Endpoint RESTful untuk operasi tambah, baca, update, hapus

**Method-Method:**

#### `create()` - Membuat Produk Baru
```php
public function create()
{
    $request = Services::request();
    $data = [
        'nama'                  => $request->getVar('nama'),
        'harga'                 => $request->getVar('harga'),
        'jumlah'                => $request->getVar('jumlah'),
        'tanggal_masuk'         => $request->getVar('tanggal_masuk'),
        'tanggal_kedaluwarsa'   => $request->getVar('tanggal_kedaluwarsa')
    ];

    $model = new MInventaris();
    $model->insert($data);
    $inventaris = $model->find($model->getInsertID());
}
```

#### `list()` - Membaca Daftar Produk
```php
public function list()
{
    $model = new MInventaris();
    $inventaris = $model->findAll();
}
```

#### `detail()` - Membaca Detail Produk
```php
public function detail($id)
{
    $model = new MInventaris();
    $inventaris = $model->find($id);
}
```

#### `ubah()` - Update Produk
```php
public function ubah($id)
{
    $request = Services::request();
    $data = [
        'nama'                  => $request->getVar('nama'),
        'harga'                 => $request->getVar('harga'),
        'jumlah'                => $request->getVar('jumlah'),
        'tanggal_masuk'         => $request->getVar('tanggal_masuk'),
        'tanggal_kedaluwarsa'   => $request->getVar('tanggal_kedaluwarsa')
    ];

    $model = new MInventaris();
    $model->update($id, $data);
    $inventaris = $model->find($id);
}
```

#### `hapus()` - Hapus Produk
```php
public function hapus($id)
{
    $model = new MInventaris();
    $inventaris = $model->delete($id);
}
```

---

## 📊 Models

### Model Architecture

Model digunakan untuk interaksi dengan database. Setiap model merepresentasikan satu tabel di database. 

### 1. MRegistrasi

**File:** `app/Models/MRegistrasi.php`

**Fungsi:**
- Mengelola operasi database untuk tabel `member`
- Validasi data user

**Property Penting:**
```php
protected $table = 'member';
protected $primaryKey = 'id';
protected $allowedFields = [
    'nama',
    'email',
    'password',
];
```
---

### 2. MInventaris

**File:** `app/Models/MInventaris.php`

**Fungsi:**
- Mengelola operasi database untuk tabel `inventaris`
- Query produk dengan berbagai filter

**Property Penting:**
```php
protected $table = 'inventaris';
protected $primaryKey = 'id';
protected $allowedFields = [
    'nama',
    'harga',
    'jumlah',
    'tanggal_masuk',
    'tanggal_kedaluwarsa'
];
```
---
### Troubleshooting

| Masalah | Solusi |
|--------|--------|
| CORS Error | Konfigurasi CORS di `app/Config/App.php` |
| Database Connection Error | Pastikan database running dan credentials benar di `.env` |
| Token Invalid | Pastikan token dalam header `Authorization: Bearer {token}` |
| 404 Not Found | Cek routing di `app/Config/Routes.php` |
| Validation Error | Cek rules validation di controller |
**Versi:** 1.0  
**Lisensi:** MIT
