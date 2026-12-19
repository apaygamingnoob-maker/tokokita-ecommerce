
# Dokumentasi REST API Toko Kita

## 1. Informasi API

Nama Aplikasi: Toko Kita
Framework: Laravel 13
Jenis API: REST API
Format Response: JSON
Base URL: http://127.0.0.1:8000/api

## 2. Daftar Endpoint

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /test | Menguji koneksi API |
| GET | /categories | Menampilkan seluruh kategori |
| GET | /categories/{slug} | Detail kategori |
| GET | /products | Menampilkan seluruh produk |
| GET | /products/{slug} | Detail produk |

## 3. API Test

Method: GET

URL: /api/test

Fungsi: Memastikan API berjalan.

## 4. API Kategori

### Menampilkan seluruh kategori

Method: GET

URL: /api/categories

Fungsi: Mengambil seluruh data kategori dari database.

### Detail kategori

Method: GET

URL: /api/categories/{slug}

Fungsi: Mengambil detail kategori berdasarkan slug.

## 5. API Produk

### Menampilkan seluruh produk

Method: GET

URL: /api/products

Fungsi: Mengambil produk aktif yang memiliki stok.

Parameter pencarian:
- search: mencari produk berdasarkan nama.
- category: memfilter produk berdasarkan slug kategori.

Contoh:
GET /api/products?search=beras

Contoh filter kategori:
GET /api/products?category=makanan-pokok

Contoh kombinasi:
GET /api/products?search=beras&category=makanan-pokok

### Detail produk

Method: GET

URL: /api/products/{slug}

Fungsi: Mengambil detail produk berdasarkan slug.

## 6. Format Response

Response berhasil:
{
    "success": true,
    "message": "Data berhasil diambil.",
    "data": []
}

Response gagal:
{
    "success": false,
    "message": "Data tidak ditemukan."
}

HTTP Status:
- 200: Berhasil
- 404: Data tidak ditemukan
- 422: Validasi parameter gagal
