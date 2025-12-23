# 🧹 Database Cleanup - Penghapusan Tabel Tidak Penting

Dokumentasi ini menjelaskan tabel-tabel yang telah dihapus dari database karena tidak digunakan atau tidak penting.

## 📋 Tabel yang Dihapus

### 1. ✅ Tabel `classes`
**Alasan dihapus:**
- Tidak digunakan lagi karena aplikasi sekarang menggunakan `grade` dan `major` langsung di tabel `users`
- Foreign key `class_id` sudah dihapus dari tabel `users` sebelumnya
- Hanya digunakan untuk statistik di dashboard admin (bisa diganti)
- Tidak digunakan secara aktif di aplikasi

**File yang dihapus:**
- `app/Models/Classes.php` - Model Classes
- `database/migrations/2025_11_29_093634_create_classes_table.php` - Migration create classes
- `database/seeders/ClassSeeder.php` - Seeder untuk classes
- `app/Console/Commands/FixTeacherStudentRelations.php` - Command yang menggunakan Classes

**File yang diupdate:**
- `app/Models/User.php` - Dihapus relasi `class()` dan `teachingClass()`, dihapus `class_id` dari fillable
- `app/Http/Controllers/DashboardController.php` - Dihapus import Classes, dihapus `total_classes` dari stats
- `app/Http/Controllers/PermitController.php` - Dihapus import Classes, dihapus `student.class` dari eager loading
- `database/seeders/DatabaseSeeder.php` - Dihapus referensi Classes, siswa sekarang pakai `grade` dan `major`

### 2. ✅ Tabel `jobs`, `job_batches`, `failed_jobs`
**Alasan dihapus:**
- Tidak digunakan karena aplikasi menggunakan queue connection `sync` (tidak pakai database)
- Tidak ada penggunaan queue jobs di aplikasi
- Tabel ini hanya diperlukan jika menggunakan database queue driver

**Catatan:** Jika di masa depan ingin menggunakan queue dengan database driver, tabel ini bisa dibuat kembali dengan migration Laravel default.

### 3. ✅ Tabel `password_reset_tokens`
**Alasan dihapus:**
- Tidak ada fitur reset password di aplikasi
- Tidak ada route atau controller untuk reset password
- Tabel ini hanya diperlukan jika ada fitur "Lupa Password"

**Catatan:** Jika di masa depan ingin menambahkan fitur reset password, tabel ini bisa dibuat kembali dengan migration Laravel default.

### 4. ✅ Kolom `class_id` dari tabel `users`
**Alasan dihapus:**
- Tidak digunakan lagi karena aplikasi sekarang menggunakan `grade` dan `major`
- Foreign key sudah dihapus sebelumnya
- Data kelas sekarang disimpan langsung sebagai `grade` (X, XI, XII) dan `major` (TKJ A, TKJ B, dll)

### 5. ⚠️ Tabel `cache` dan `cache_locks` (OPSIONAL)
**Status:** Bisa dihapus jika ganti ke file-based cache

**Penjelasan:**
- Tabel ini digunakan untuk menyimpan cache (config, route, view cache)
- Aplikasi menggunakan `config:cache`, `route:cache`, `view:cache` di build script
- **BISA DIHAPUS** jika ganti ke file-based cache (lebih cocok untuk aplikasi kecil)
- File-based cache tetap bisa menyimpan config/route/view cache, hanya simpan ke file bukan database

**Cara menghapus:**
1. Update `.env`: `CACHE_STORE=file`
2. Clear cache: `php artisan cache:clear`
3. Jalankan migration: `2025_12_23_000003_remove_cache_tables_optional.php`

**Lihat:** `CACHE_EXPLANATION.md` untuk penjelasan lengkap.

## 📝 Migration yang Dibuat

### 1. `2025_12_23_000001_remove_unused_tables.php`
Migration untuk menghapus:
- Tabel `classes`
- Tabel `jobs`, `job_batches`, `failed_jobs`
- Tabel `password_reset_tokens`

### 2. `2025_12_23_000002_remove_class_id_from_users.php`
Migration untuk menghapus kolom `class_id` dari tabel `users`.

## 🚀 Cara Menjalankan Migration

```bash
# Jalankan migration untuk menghapus tabel
php artisan migrate

# Jika perlu rollback (tidak disarankan setelah production)
php artisan migrate:rollback --step=2
```

## ⚠️ Peringatan

1. **Backup Database Terlebih Dahulu!**
   - Pastikan sudah backup database sebelum menjalankan migration
   - Migration ini akan menghapus data di tabel `classes` jika ada

2. **Data yang Hilang:**
   - Semua data di tabel `classes` akan hilang
   - Kolom `class_id` di tabel `users` akan dihapus (tapi data sudah tidak digunakan)

3. **Tidak Bisa Rollback dengan Sempurna:**
   - Data yang dihapus tidak bisa dikembalikan setelah migration dijalankan
   - Pastikan sudah backup sebelum menjalankan

## ✅ Tabel yang Tetap Digunakan

Tabel-tabel berikut **TETAP DIGUNAKAN** dan **TIDAK DIHAPUS**:

1. **`users`** - Tabel utama untuk user (siswa, guru, admin)
2. **`permits`** - Tabel untuk data izin siswa
3. **`permit_types`** - Tabel untuk jenis-jenis izin
4. **`sessions`** - Tabel untuk session (jika menggunakan database session driver)
5. **`cache`** dan **`cache_locks`** - Tabel untuk cache (jika menggunakan database cache driver)
6. **`migrations`** - Tabel untuk tracking migration Laravel

## 📊 Struktur Database Setelah Cleanup

```
users
├── id
├── name
├── email
├── password
├── role (student, teacher, admin)
├── grade (X, XI, XII) ← Sekarang pakai ini
├── major (TKJ A, TKJ B, dll) ← Sekarang pakai ini
├── phone
├── parent_phone
├── nisn
├── address
└── timestamps

permits
├── id
├── student_id
├── permit_type_id
├── permit_date
├── start_time
├── end_time
├── reason
├── status
├── approved_by
├── approved_at
├── rejection_reason
├── verification_code
└── timestamps

permit_types
├── id
├── name
├── description
├── max_days
├── requires_approval
└── timestamps
```

## 🔄 Perubahan yang Dilakukan

### Sebelum:
- Siswa memiliki `class_id` yang merujuk ke tabel `classes`
- Kelas memiliki `teacher_id` yang merujuk ke guru
- Relasi: User → Classes → Teacher

### Sesudah:
- Siswa memiliki `grade` dan `major` langsung di tabel `users`
- Tidak ada tabel `classes` lagi
- Relasi lebih sederhana: User (dengan grade & major) → Teacher (langsung)

## 💡 Manfaat Cleanup

1. **Database Lebih Ringan:**
   - Mengurangi jumlah tabel yang tidak digunakan
   - Mengurangi kompleksitas relasi

2. **Kode Lebih Sederhana:**
   - Tidak perlu maintain model Classes
   - Tidak perlu maintain relasi class_id
   - Kode lebih mudah dipahami

3. **Performansi Lebih Baik:**
   - Lebih sedikit join query
   - Query lebih cepat

4. **Maintenance Lebih Mudah:**
   - Lebih sedikit kode yang perlu di-maintain
   - Lebih sedikit bug potensial

## 📚 Referensi

- Migration files: `database/migrations/2025_12_23_*.php`
- Updated models: `app/Models/User.php`
- Updated controllers: `app/Http/Controllers/DashboardController.php`, `app/Http/Controllers/PermitController.php`

---

**Catatan:** Dokumentasi ini dibuat pada 23 Desember 2025 setelah cleanup database.

