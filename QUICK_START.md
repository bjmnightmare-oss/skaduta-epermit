# 🚀 Quick Start Deployment

Panduan cepat deploy aplikasi Skaduta E-Permit secara gratis.

## ⚡ Pilihan Tercepat: Render.com

### 1. Siapkan Repository
```bash
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/username/skaduta-epermit.git
git push -u origin main
```

### 2. Deploy di Render.com

1. **Daftar**: https://render.com (login dengan GitHub)

2. **Buat Database PostgreSQL**:
   - Klik "New +" → "PostgreSQL"
   - Name: `skaduta-db`
   - Plan: **Free**
   - Klik "Create Database"
   - **Catat** informasi koneksi (host, database, username, password)

3. **Deploy Web Service**:
   - Klik "New +" → "Web Service"
   - Connect repository GitHub Anda
   - Pilih repository `skaduta-epermit`
   - Konfigurasi:
     - **Name**: `skaduta-epermit`
     - **Region**: Singapore (atau terdekat)
     - **Runtime**: PHP
     - **Build Command**: (biarkan kosong, akan pakai render.yaml)
     - **Start Command**: `php artisan serve --host=0.0.0.0 --port=$PORT`
   
4. **Set Environment Variables**:
   ```
   APP_NAME=Skaduta E-Permit
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://skaduta-epermit.onrender.com
   
   DB_CONNECTION=pgsql
   DB_HOST=(dari database)
   DB_PORT=5432
   DB_DATABASE=(dari database)
   DB_USERNAME=(dari database)
   DB_PASSWORD=(dari database)
   
   LOG_CHANNEL=stderr
   LOG_LEVEL=error
   ```

5. **Deploy & Setup**:
   - Klik "Create Web Service"
   - Tunggu build selesai (5-10 menit pertama)
   - Setelah deploy, buka **Shell** di dashboard
   - Jalankan:
     ```bash
     php artisan migrate --force
     php artisan db:seed --force
     ```

6. **Selesai!** 🎉
   - Aplikasi akan tersedia di: `https://skaduta-epermit.onrender.com`
   - Update `APP_URL` dengan URL yang diberikan Render

---

## ⚠️ Catatan Penting

- **Free tier akan sleep** setelah 15 menit tidak aktif (wake up butuh 30 detik)
- **Build pertama** mungkin lama (5-10 menit)
- **Database gratis** terbatas 1GB (cukup untuk aplikasi kecil)
- **Storage** untuk file PDF akan tersimpan di disk Render

---

## 🔄 Auto-Deploy

Setiap kali push ke branch `main`, Render akan otomatis deploy ulang.

---

## 📖 Panduan Lengkap

Lihat [DEPLOYMENT.md](./DEPLOYMENT.md) untuk panduan detail dan troubleshooting.

---

## 🆘 Butuh Bantuan?

1. Cek log di dashboard Render
2. Pastikan semua environment variables sudah di-set
3. Pastikan database sudah running
4. Lihat bagian Troubleshooting di DEPLOYMENT.md

