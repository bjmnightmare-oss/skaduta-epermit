# 📦 Penjelasan Tabel Cache dan Cache Locks

## 🔍 Fungsi Tabel Cache

### 1. Tabel `cache`
**Fungsi:**
- Menyimpan data cache dari aplikasi Laravel
- Digunakan untuk menyimpan hasil query, config, route, view yang sudah di-cache
- Meningkatkan performa dengan menyimpan data yang sering diakses

**Struktur:**
- `key` (string, primary) - Kunci cache (contoh: "config", "routes", dll)
- `value` (mediumText) - Data yang di-cache (dalam format serialized)
- `expiration` (integer) - Timestamp kapan cache akan expired

### 2. Tabel `cache_locks`
**Fungsi:**
- Menyimpan "lock" untuk mencegah race condition saat multiple process mengakses cache bersamaan
- Digunakan untuk atomic operations pada cache
- Mencegah konflik saat cache di-update oleh beberapa process sekaligus

**Struktur:**
- `key` (string, primary) - Kunci lock
- `owner` (string) - Process/request yang memegang lock
- `expiration` (integer) - Timestamp kapan lock akan expired

## ⚙️ Konfigurasi di Aplikasi Anda

Berdasarkan `config/cache.php`:
```php
'default' => env('CACHE_STORE', 'database'),
```

**Status:** Aplikasi Anda **menggunakan database sebagai cache driver** (default).

## ✅ Apakah Berguna?

### **YA, Berguna** jika:
1. ✅ Anda menggunakan `php artisan config:cache` (untuk production) - **YA, ANDA PAKAI INI**
2. ✅ Anda menggunakan `php artisan route:cache` (untuk production) - **YA, ANDA PAKAI INI**
3. ✅ Anda menggunakan `php artisan view:cache` (untuk production) - **YA, ANDA PAKAI INI**
4. ✅ Anda menggunakan cache di kode aplikasi (contoh: `Cache::remember()`)

**Catatan:** Aplikasi Anda menggunakan `config:cache`, `route:cache`, dan `view:cache` di build script, jadi cache **DIGUNAKAN**.

### **TIDAK Berguna** jika:
1. ❌ Anda tidak pernah menjalankan `config:cache`, `route:cache`, `view:cache`
2. ❌ Anda tidak menggunakan cache di kode aplikasi
3. ❌ Anda lebih suka pakai file-based cache (lebih cepat untuk aplikasi kecil)

## 🔄 Alternatif: File-Based Cache

Meskipun cache digunakan, Anda **BISA GANTI** ke **file-based cache**:

**Keuntungan File-Based Cache:**
- ✅ Tidak perlu tabel database
- ✅ Lebih cepat untuk aplikasi kecil
- ✅ Lebih mudah di-manage (bisa hapus folder cache)
- ✅ Tidak membebani database
- ✅ **Tetap bisa pakai `config:cache`, `route:cache`, `view:cache`** (hanya simpan ke file, bukan database)

**Cara Mengganti:**

1. **Update `.env`:**
```env
CACHE_STORE=file
```

2. **Atau update `config/cache.php`:**
```php
'default' => env('CACHE_STORE', 'file'),  // Ganti dari 'database' ke 'file'
```

3. **Hapus tabel cache** (setelah ganti ke file):
```bash
php artisan migrate:rollback --path=database/migrations/0001_01_01_000001_create_cache_table.php
```

## 📊 Rekomendasi

### Untuk Aplikasi Kecil (Seperti Skaduta E-Permit):
**Rekomendasi: GANTI KE FILE-BASED CACHE** ⭐

**Alasan:**
1. Aplikasi ini relatif kecil
2. File-based cache lebih sederhana
3. Mengurangi beban database
4. Lebih mudah di-deploy (tidak perlu setup cache table)
5. **Tetap bisa pakai semua fitur cache** (config, route, view cache)
6. Performa sama baiknya untuk aplikasi kecil

### Untuk Aplikasi Besar/Production dengan Multiple Servers:
**Rekomendasi: PERTAHANKAN DATABASE CACHE atau PAKAI REDIS**

**Alasan:**
1. Database cache lebih reliable untuk multiple servers
2. Redis lebih cepat untuk high-traffic
3. Lebih mudah di-scale

## 🛠️ Cara Cek Apakah Cache Digunakan

Cek apakah ada data di tabel cache:
```sql
SELECT COUNT(*) FROM cache;
SELECT * FROM cache LIMIT 10;
```

Jika ada data (terutama setelah `config:cache`, `route:cache`, `view:cache`), berarti cache digunakan.

## 📝 Kesimpulan

**Untuk aplikasi Skaduta E-Permit:**
- Tabel cache **BISA DIHAPUS** jika Anda ganti ke file-based cache
- File-based cache **LEBIH COCOK** untuk aplikasi kecil seperti ini
- Akan mengurangi kompleksitas database
- Performa tetap baik untuk aplikasi kecil
- **Semua fitur cache tetap berfungsi** (config, route, view cache)

**Langkah yang Disarankan:**
1. Ganti `CACHE_STORE=file` di `.env`
2. Hapus tabel `cache` dan `cache_locks` dengan migration
3. Clear cache: `php artisan cache:clear`
4. Test: `php artisan config:cache` (akan tersimpan ke file, bukan database)

---

**Catatan:** Laravel akan otomatis membuat folder `storage/framework/cache/data` untuk file-based cache. Folder ini sudah ada di `.gitignore` jadi aman.
