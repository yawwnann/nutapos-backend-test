# NutaPOS Backend API

Backend API untuk sistem NutaPOS yang menyediakan berbagai endpoint untuk perhitungan bisnis seperti mutasi saldo, kartu stok, pajak, diskon bertingkat, dan share ojol.

## Tech Stack

- **Framework**: Laravel 11
- **PHP**: 8.x
- **Server**: Laravel Development Server

## Installation

1. Clone repository ini:
```bash
git clone <repository-url>
cd nutapos-backend-test
```

2. Install dependencies:
```bash
composer install
```

3. Copy file `.env.example` ke `.env`:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Jalankan development server:
```bash
php artisan serve
```

Server akan berjalan di `http://127.0.0.1:8000`

## API Endpoints

Base URL: `http://127.0.0.1:8000/api`

### 1. Mutasi Saldo

Menghitung saldo berjalan berdasarkan transaksi masuk dan keluar.

**Endpoint**: `GET /api/mutasi-saldo`

**Response**:
```json
{
  "saldo_awal": 100000,
  "data": [
    {
      "tanggal": "2021-10-01",
      "masuk": 200000,
      "keluar": 0,
      "saldo": 300000
    },
    {
      "tanggal": "2021-10-02",
      "masuk": 0,
      "keluar": 100000,
      "saldo": 200000
    }
  ]
}
```

---

### 2. Kartu Stok

Menghitung stok barang dengan metode rata-rata bergerak (moving average).

**Endpoint**: `GET /api/kartu-stock`

**Response**:
```json
{
  "data": [
    {
      "tanggal": "2021-10-01",
      "masuk": 10,
      "keluar": 0,
      "saldoQty": 10,
      "masukRp": 10000,
      "keluarRp": 0,
      "saldoRp": 10000
    },
    {
      "tanggal": "2021-10-02",
      "masuk": 0,
      "keluar": 5,
      "saldoQty": 5,
      "masukRp": 0,
      "keluarRp": 5000,
      "saldoRp": 5000
    }
  ]
}
```

---

### 3. Hitung Pajak

Menghitung net sales dan pajak dari total penjualan yang sudah termasuk pajak.

**Endpoint**: `POST /api/hitung-pajak`

**Request Body**:
```json
{
  "total": 110000,
  "persen_pajak": 10
}
```

**Response**:
```json
{
  "net_sales": 100000,
  "pajak_rp": 10000
}
```

**Contoh Perhitungan**:
- Total (termasuk pajak): Rp 110.000
- Persentase pajak: 10%
- Net Sales = 110.000 / (1 + 10/100) = Rp 100.000
- Pajak = 110.000 - 100.000 = Rp 10.000

---

### 4. Hitung Diskon Bertingkat

Menghitung total diskon dan harga akhir setelah diskon bertingkat.

**Endpoint**: `POST /api/hitung-diskon`

**Request Body**:
```json
{
  "total_sebelum_diskon": 100000,
  "discounts": [
    { "diskon": 10 },
    { "diskon": 5 },
    { "diskon": 2 }
  ]
}
```

**Response**:
```json
{
  "total_diskon": 16190,
  "total_harga_setelah_diskon": 83810
}
```

**Contoh Perhitungan**:
- Harga awal: Rp 100.000
- Diskon 1 (10%): 100.000 - 10.000 = Rp 90.000
- Diskon 2 (5%): 90.000 - 4.500 = Rp 85.500
- Diskon 3 (2%): 85.500 - 1.710 = Rp 83.790
- Total diskon: Rp 16.210

---

### 5. Hitung Share Ojol

Menghitung pembagian revenue antara resto dan ojol setelah markup.

**Endpoint**: `POST /api/hitung-share-ojol`

**Request Body**:
```json
{
  "harga_sebelum_markup": 50000,
  "markup_persen": 20,
  "share_persen": 25
}
```

**Response**:
```json
{
  "net_untuk_resto": 45000,
  "share_untuk_ojol": 15000
}
```

**Contoh Perhitungan**:
- Harga menu: Rp 50.000
- Markup 20%: 50.000 + 10.000 = Rp 60.000
- Share ojol 25%: 60.000 × 25% = Rp 15.000
- Net resto: 60.000 - 15.000 = Rp 45.000

---

## Testing dengan Postman/Insomnia

### GET Requests
Untuk endpoint GET, cukup akses URL langsung:
```
GET http://127.0.0.1:8000/api/mutasi-saldo
GET http://127.0.0.1:8000/api/kartu-stock
```

### POST Requests
Untuk endpoint POST, gunakan:
- **Method**: POST
- **Headers**: `Content-Type: application/json`
- **Body**: Raw JSON

Contoh untuk `/api/hitung-pajak`:
```json
{
  "total": 110000,
  "persen_pajak": 10
}
```

---

## Project Structure

```
nutapos-backend-test/
├── app/
│   └── Http/
│       └── Controllers/
│           ├── MutasiController.php
│           ├── KartuStockController.php
│           ├── PajakController.php
│           ├── DiskonBertingkatController.php
│           └── MarkupRestoController.php
├── routes/
│   ├── api.php          # API routes
│   └── web.php          # Web routes
├── bootstrap/
│   └── app.php          # Application bootstrap
└── README.md
```

---

## Controllers

### MutasiController
Menangani perhitungan mutasi saldo dengan sorting berdasarkan tanggal dan perhitungan saldo berjalan.

### KartuStockController
Menangani perhitungan kartu stok dengan metode moving average untuk menghitung harga pokok penjualan.

### PajakController
Menangani perhitungan reverse pajak (dari harga termasuk pajak ke net sales).

### DiskonBertingkatController
Menangani perhitungan diskon bertingkat yang diterapkan secara berurutan.

### MarkupRestoController
Menangani perhitungan markup dan pembagian revenue untuk layanan ojol.

---

## Development

### Menambah Endpoint Baru

1. Buat controller baru:
```bash
php artisan make:controller NamaController
```

2. Tambahkan method di controller

3. Daftarkan route di `routes/api.php`:
```php
use App\Http\Controllers\NamaController;

Route::get('/endpoint-baru', [NamaController::class, 'methodName']);
```

4. Restart server jika diperlukan

---

## Notes

- Semua endpoint API menggunakan prefix `/api/`
- API routes tidak memerlukan CSRF token
- Response format menggunakan JSON
- Perhitungan menggunakan Collection Laravel untuk manipulasi data
- Pembulatan menggunakan fungsi `round()` untuk hasil dalam Rupiah

---
