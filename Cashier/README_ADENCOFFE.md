# AdenCoffe - Cafe Management System

Sistem manajemen cafe berbasis web dengan Laravel 12 yang lengkap dengan fitur POS, manajemen menu, laporan penjualan, dan role-based access control.

## 🚀 Features

### 👨‍💼 Admin Panel
- ✅ CRUD Categories (Makanan, Minuman, Cemilan)
- ✅ CRUD Menu dengan upload gambar
- ✅ User Management (Admin, Kasir, Manager, Chef)
- ✅ Activity Logs untuk audit trail

### 💰 Kasir Interface
- ✅ Input pesanan baru dengan interface yang mudah
- ✅ Daftar pesanan dengan filter status
- ✅ Update status pesanan (ordered → done → paid)
- ✅ Proses pembayaran (Cash, Card, QRIS)
- ✅ Cetak struk pembayaran (PDF)

### 📊 Manager Dashboard
- ✅ Statistik penjualan real-time
- ✅ Top selling items
- ✅ Laporan penjualan dengan filter periode
- ✅ Laporan keuangan per metode pembayaran
- ✅ Export laporan ke PDF

### 🍳 Chef Interface
- ✅ Melihat pesanan yang perlu disiapkan
- ✅ Update status penyiapan pesanan

### 🌐 Landing Page
- ✅ Tampilan menu cafe untuk customer
- ✅ Kategori menu yang terorganisir
- ✅ Tombol login untuk staff

## 📋 Requirements

- PHP 8.2+
- Composer
- MySQL/MariaDB
- Node.js & NPM

## 🔧 Installation

### 1. Clone & Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 2. Environment Setup

```bash
# Copy .env file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 3. Database Configuration

Edit file `.env` dan sesuaikan dengan database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=adencoffe
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Run Migrations & Seeders

```bash
# Jalankan migrations
php artisan migrate

# Jalankan seeders untuk data awal
php artisan db:seed
```

### 5. Storage Link

```bash
# Create symbolic link untuk storage
php artisan storage:link
```

### 6. Build Assets

```bash
# Build frontend assets
npm run build

# Atau untuk development dengan hot reload
npm run dev
```

### 7. Run Application

```bash
# Jalankan development server
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 👥 Demo Accounts

Setelah menjalankan seeder, gunakan akun berikut untuk login:

| Role    | Email                    | Password | Access                                    |
|---------|--------------------------|----------|-------------------------------------------|
| Admin   | admin@adencoffe.com      | password | Full access ke semua fitur                |
| Kasir   | kasir@adencoffe.com      | password | Manajemen pesanan dan pembayaran          |
| Manager | manager@adencoffe.com    | password | Laporan penjualan dan keuangan            |
| Chef    | chef@adencoffe.com       | password | Melihat dan update status pesanan         |

## 📊 Database Structure

- **users** - Data user dengan role (admin, kasir, manager, chef)
- **categories** - Kategori menu (makanan, minuman, cemilan)
- **menus** - Data menu dengan harga dan gambar
- **orders** - Data pesanan dengan status (ordered, done, paid)
- **order_items** - Detail item pesanan
- **payments** - Data pembayaran
- **activity_logs** - Log aktivitas user

## 🎨 Tech Stack

- **Backend**: Laravel 12
- **Frontend**: Bootstrap 5.3 + Bootstrap Icons
- **Database**: MySQL
- **PDF Generation**: DomPDF
- **Image Processing**: Intervention Image

## 📱 Workflow Aplikasi

1. **Customer** melihat menu di landing page
2. **Kasir** login → input pesanan (status: ordered)
3. **Chef** melihat pesanan → siapkan → update status (done)
4. **Kasir** terima pembayaran → update status (paid) → cetak struk
5. **Manager** lihat laporan penjualan & keuangan → export PDF
6. **Admin** kelola data master (categories, menus, users) & lihat activity logs

## 🔐 Security Features

- Role-based access control (RBAC)
- Middleware protection untuk setiap route
- CSRF protection
- Password hashing dengan bcrypt
- Activity logging untuk audit trail

## 📝 Additional Documentation

- **INSTALLATION.md** - Panduan instalasi lengkap
- **PROJECT_SUMMARY.md** - Summary detail project

## 🐛 Troubleshooting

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

## 🚀 Production Deployment

```bash
# Optimize aplikasi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build assets untuk production
npm run build
```

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Developer

Built with ❤️ for AdenCoffe Management System
