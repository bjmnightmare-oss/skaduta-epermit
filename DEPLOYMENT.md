# Panduan Deployment Aplikasi Skaduta E-Permit

Panduan lengkap untuk deploy aplikasi Laravel ini secara gratis ke web.

## 🚀 Opsi Platform Gratis

### 1. Render.com (Rekomendasi) ⭐
- **Gratis**: Ya, dengan batasan tertentu
- **Database**: PostgreSQL gratis
- **PHP Version**: 8.2+ (didukung)
- **Auto-deploy**: Dari GitHub/GitLab
- **URL**: https://render.com

### 2. Railway.app (Alternatif)
- **Gratis**: $5 credit/bulan (cukup untuk aplikasi kecil)
- **Database**: PostgreSQL gratis
- **Auto-deploy**: Dari GitHub
- **URL**: https://railway.app

### 3. Fly.io (Alternatif)
- **Gratis**: 3 shared-cpu VMs
- **Database**: PostgreSQL (perlu setup terpisah)
- **URL**: https://fly.io

---

## 📋 Persiapan Sebelum Deploy

### 1. Pastikan Aplikasi Sudah di Git

```bash
# Cek apakah sudah ada repository Git
git status

# Jika belum, inisialisasi Git
git init
git add .
git commit -m "Initial commit"
```

### 2. Push ke GitHub/GitLab

1. Buat repository baru di GitHub/GitLab
2. Push kode Anda:

```bash
git remote add origin https://github.com/username/skaduta-epermit.git
git branch -M main
git push -u origin main
```

---

## 🎯 Deployment dengan Render.com (Paling Mudah)

### Langkah 1: Daftar di Render.com
1. Kunjungi https://render.com
2. Daftar dengan akun GitHub/GitLab
3. Verifikasi email Anda

### Langkah 2: Buat Database PostgreSQL
1. Di dashboard Render, klik **"New +"**
2. Pilih **"PostgreSQL"**
3. Isi:
   - **Name**: `skaduta-db`
   - **Database**: `skaduta_epermit`
   - **User**: `skaduta_user`
   - **Plan**: Pilih **Free**
4. Klik **"Create Database"**
5. **Catat** informasi koneksi database yang muncul

### Langkah 3: Deploy Web Service
1. Klik **"New +"** lagi
2. Pilih **"Web Service"**
3. Connect repository GitHub/GitLab Anda
4. Pilih repository `skaduta-epermit`
5. Isi konfigurasi:
   - **Name**: `skaduta-epermit`
   - **Region**: Pilih yang terdekat (Singapore untuk Indonesia)
   - **Branch**: `main`
   - **Root Directory**: (kosongkan)
   - **Runtime**: `PHP`
   - **Build Command**: 
     ```bash
     composer install --no-dev --optimize-autoloader && php artisan key:generate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache && npm ci && npm run build
     ```
   - **Start Command**: 
     ```bash
     php artisan serve --host=0.0.0.0 --port=$PORT
     ```
6. Scroll ke bawah ke bagian **"Environment Variables"**, tambahkan:
   ```
   APP_NAME=Skaduta E-Permit
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://skaduta-epermit.onrender.com
   APP_KEY=(akan di-generate otomatis)
   
   DB_CONNECTION=pgsql
   DB_HOST=(dari database yang dibuat)
   DB_PORT=5432
   DB_DATABASE=(dari database yang dibuat)
   DB_USERNAME=(dari database yang dibuat)
   DB_PASSWORD=(dari database yang dibuat)
   
   LOG_CHANNEL=stderr
   LOG_LEVEL=error
   
   CACHE_DRIVER=file
   SESSION_DRIVER=database
   QUEUE_CONNECTION=sync
   ```
7. Klik **"Create Web Service"**

### Langkah 4: Setup Database
1. Setelah web service berjalan, buka **Shell** di dashboard Render
2. Jalankan migrasi:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```

### Langkah 5: Setup Storage Link
Di Shell, jalankan:
```bash
php artisan storage:link
```

### Catatan Penting Render.com:
- ⚠️ **Free tier akan sleep setelah 15 menit tidak aktif**
- ⚠️ **Build pertama mungkin lama (5-10 menit)**
- ⚠️ **Ganti APP_URL dengan URL yang diberikan Render**

---

## 🚂 Deployment dengan Railway.app

### Langkah 1: Daftar
1. Kunjungi https://railway.app
2. Login dengan GitHub

### Langkah 2: Buat Project
1. Klik **"New Project"**
2. Pilih **"Deploy from GitHub repo"**
3. Pilih repository Anda

### Langkah 3: Tambah Database
1. Di project, klik **"+ New"**
2. Pilih **"Database"** → **"Add PostgreSQL"**
3. Database akan dibuat otomatis

### Langkah 4: Setup Environment Variables
1. Klik service web Anda
2. Buka tab **"Variables"**
3. Tambahkan variabel yang sama seperti di Render.com
4. Railway akan otomatis inject `DATABASE_URL`, gunakan:
   ```
   DB_CONNECTION=pgsql
   DB_URL=${{Postgres.DATABASE_URL}}
   ```

### Langkah 5: Deploy
Railway akan otomatis deploy. Setelah selesai:
1. Buka **"Settings"** → **"Generate Domain"** untuk dapat URL gratis
2. Update `APP_URL` dengan URL tersebut
3. Di tab **"Deployments"**, buka shell dan jalankan:
   ```bash
   php artisan migrate --force
   php artisan storage:link
   ```

---

## 🔧 Konfigurasi Database

Aplikasi ini default menggunakan SQLite, tapi untuk production sebaiknya gunakan PostgreSQL.

### Update config/database.php
File sudah support PostgreSQL, tinggal set environment variable:
```
DB_CONNECTION=pgsql
```

### Migrasi dari SQLite ke PostgreSQL
Jika Anda punya data di SQLite lokal:
1. Export data dari SQLite
2. Import ke PostgreSQL (atau jalankan seeder lagi)

---

## 📝 Checklist Environment Variables

Pastikan semua variabel ini di-set di platform deployment:

```env
# App
APP_NAME=Skaduta E-Permit
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-app-url.com
APP_KEY=(generate dengan: php artisan key:generate)

# Database
DB_CONNECTION=pgsql
DB_HOST=your-db-host
DB_PORT=5432
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password

# Logging
LOG_CHANNEL=stderr
LOG_LEVEL=error

# Cache & Session
CACHE_DRIVER=file
SESSION_DRIVER=database
QUEUE_CONNECTION=sync

# Mail (opsional, jika perlu)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
```

---

## 🐛 Troubleshooting

### Error: "No application encryption key"
**Solusi**: Pastikan `APP_KEY` sudah di-set. Generate dengan:
```bash
php artisan key:generate --force
```

### Error: "SQLSTATE[HY000] [2002] Connection refused"
**Solusi**: 
- Pastikan database sudah running
- Cek `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD` benar
- Untuk Render/Railway, pastikan database dan web service dalam project yang sama

### Error: "The stream or file could not be opened"
**Solusi**: 
- Pastikan folder `storage` dan `bootstrap/cache` writable
- Jalankan: `php artisan storage:link`

### Build gagal
**Solusi**:
- Pastikan `composer.json` dan `package.json` valid
- Cek log build untuk error spesifik
- Pastikan PHP version 8.2+ didukung

### Aplikasi lambat di free tier
**Solusi**:
- Normal untuk free tier (resource terbatas)
- Pertimbangkan upgrade ke paid plan untuk production
- Optimasi dengan cache: `php artisan config:cache`, `php artisan route:cache`

---

## 🔒 Keamanan

1. **Jangan commit `.env`** - sudah ada di `.gitignore`
2. **Set `APP_DEBUG=false`** di production
3. **Gunakan HTTPS** - Render/Railway sudah include SSL gratis
4. **Update dependencies** secara berkala
5. **Backup database** secara rutin

---

## 📚 Referensi

- [Laravel Deployment Documentation](https://laravel.com/docs/deployment)
- [Render.com Documentation](https://render.com/docs)
- [Railway.app Documentation](https://docs.railway.app)

---

## 💡 Tips

1. **Gunakan Custom Domain** (opsional): Render/Railway support custom domain gratis
2. **Setup Auto-deploy**: Setiap push ke `main` branch akan auto-deploy
3. **Monitor Logs**: Gunakan dashboard untuk monitor error dan performance
4. **Database Backup**: Render/Railway punya fitur backup otomatis

---

**Selamat! Aplikasi Anda sudah online! 🎉**

Jika ada pertanyaan atau masalah, cek dokumentasi platform atau buka issue di repository.

