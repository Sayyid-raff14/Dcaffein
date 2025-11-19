# 🚀 Quick Start Guide - AdenCoffe

## Langkah Cepat (5 Menit)

### 1️⃣ Install Dependencies
```bash
composer install
npm install
```

### 2️⃣ Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3️⃣ Konfigurasi Database
Edit file `.env`:
```env
DB_DATABASE=adencoffe
DB_USERNAME=root
DB_PASSWORD=
```

Buat database:
```sql
CREATE DATABASE adencoffe;
```

### 4️⃣ Run Migrations & Seeders
```bash
php artisan migrate
php artisan db:seed
```

### 5️⃣ Setup Storage
```bash
php artisan storage:link
```

### 6️⃣ Build Assets
```bash
npm run build
```

### 7️⃣ Run Server
```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## 🔑 Login Credentials

### Admin (Full Access)
- **Email:** admin@adencoffe.com
- **Password:** password

### Kasir (POS & Orders)
- **Email:** kasir@adencoffe.com
- **Password:** password

### Manager (Reports)
- **Email:** manager@adencoffe.com
- **Password:** password

### Chef (Kitchen)
- **Email:** chef@adencoffe.com
- **Password:** password

---

## 📱 Fitur Utama

### 🏠 Landing Page
- Tampilan menu untuk customer
- Kategori terorganisir
- Tombol login untuk staff

### 👨‍💼 Admin Panel
- Kelola Categories
- Kelola Menu (+ upload gambar)
- Kelola Users
- Lihat Activity Logs

### 💰 Kasir
- Buat pesanan baru
- Update status pesanan
- Proses pembayaran
- Cetak struk PDF

### 📊 Manager
- Dashboard statistik
- Laporan penjualan
- Laporan keuangan
- Export PDF

### 🍳 Chef
- Lihat pesanan masuk
- Update status penyiapan

---

## 🎯 Workflow

1. **Customer** → Lihat menu di landing page
2. **Kasir** → Login → Buat pesanan (status: ordered)
3. **Chef** → Lihat pesanan → Siapkan → Mark as done
4. **Kasir** → Terima pembayaran → Mark as paid → Cetak struk
5. **Manager** → Lihat laporan → Export PDF
6. **Admin** → Kelola data master

---

## 🐛 Troubleshooting

### Error: Class not found
```bash
composer dump-autoload
```

### Error: Storage link
```bash
php artisan storage:link
```

### Error: Permission denied (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

### Error: npm run build gagal
```bash
npm install
npm run build
```

---

## 📚 Dokumentasi Lengkap

- **README_ADENCOFFE.md** - Overview lengkap
- **INSTALLATION.md** - Panduan instalasi detail
- **PROJECT_SUMMARY.md** - Technical summary
- **COMPLETED_FEATURES.md** - Daftar fitur lengkap
- **workflow.md** - Spesifikasi original

---

## ✅ Checklist Sebelum Deploy Production

- [ ] Ubah `APP_ENV=production` di `.env`
- [ ] Set `APP_DEBUG=false` di `.env`
- [ ] Generate app key baru
- [ ] Ganti semua password default
- [ ] Setup proper database credentials
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Run `npm run build` (bukan dev)
- [ ] Setup SSL certificate
- [ ] Configure proper file permissions
- [ ] Setup backup database
- [ ] Configure email settings (jika ada)

---

## 🎉 Selamat!

Aplikasi AdenCoffe siap digunakan!

Jika ada pertanyaan atau butuh bantuan, lihat dokumentasi lengkap di file-file markdown lainnya.

**Happy Coding! ☕**
