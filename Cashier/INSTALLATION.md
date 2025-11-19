# AdenCoffe - Instalasi dan Setup

## Prerequisites
- PHP 8.2+
- Composer
- MySQL/MariaDB
- Node.js & NPM

## Langkah Instalasi

### 1. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 2. Install Package Tambahan

```bash
# Install DomPDF untuk generate PDF
composer require barryvdh/laravel-dompdf

# Install Intervention Image untuk processing gambar
composer require intervention/image
```

### 3. Setup Environment

```bash
# Copy .env file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan dengan database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=adencoffe
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan Migration dan Seeder

```bash
# Jalankan migrations
php artisan migrate

# Jalankan seeders untuk data awal
php artisan db:seed
```

### 6. Setup Storage

```bash
# Create symbolic link untuk storage
php artisan storage:link
```

### 7. Build Assets

```bash
# Build frontend assets
npm run build

# Atau untuk development
npm run dev
```

### 8. Jalankan Aplikasi

```bash
# Jalankan development server
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## Akun Demo

Setelah menjalankan seeder, Anda dapat login dengan akun berikut:

### Admin
- Email: `admin@adencoffe.com`
- Password: `password`
- Akses: Full access ke semua fitur

### Kasir
- Email: `kasir@adencoffe.com`
- Password: `password`
- Akses: Manajemen pesanan dan pembayaran

### Manager
- Email: `manager@adencoffe.com`
- Password: `password`
- Akses: Laporan penjualan dan keuangan

### Chef
- Email: `chef@adencoffe.com`
- Password: `password`
- Akses: Melihat dan update status pesanan

## Fitur Aplikasi

### Admin Panel
- ✅ CRUD Categories
- ✅ CRUD Menu (dengan upload gambar)
- ✅ User Management
- ✅ Activity Log

### Kasir Interface
- ✅ Input pesanan baru
- ✅ Daftar pesanan dengan filter status
- ✅ Update status pesanan (ordered → done → paid)
- ✅ Proses pembayaran
- ✅ Cetak struk (PDF)

### Manager Dashboard
- ✅ Statistik penjualan (harian, mingguan, bulanan, tahunan)
- ✅ Laporan keuangan
- ✅ Top selling items
- ✅ Export laporan ke PDF

### Landing Page
- ✅ Tampilan menu cafe untuk customer
- ✅ Tombol login untuk staff

## Struktur Database

- `users` - Data user dengan role (admin, kasir, manager, chef)
- `categories` - Kategori menu (makanan, minuman, cemilan)
- `menus` - Data menu dengan harga dan gambar
- `orders` - Data pesanan dengan status (ordered, done, paid)
- `order_items` - Detail item pesanan
- `payments` - Data pembayaran
- `activity_logs` - Log aktivitas user

## Troubleshooting

### Error: Class not found
```bash
composer dump-autoload
```

### Error: Storage link
```bash
php artisan storage:link
```

### Error: Permission denied
```bash
chmod -R 775 storage bootstrap/cache
```

## Development

Untuk development, jalankan:

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server (jika menggunakan Vite)
npm run dev
```

## Production

Untuk production:

```bash
# Optimize aplikasi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build assets
npm run build
```
