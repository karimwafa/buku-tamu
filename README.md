# Buku Tamu - Visitor Management System

Sistem manajemen pengunjung berbasis web untuk mencatat dan mengelola data tamu.

## Features

- ✅ Form pendaftaran pengunjung dengan data lengkap
- ✅ Dashboard admin untuk monitoring
- ✅ Statistik real-time (Total, Hari ini, Check-in)
- ✅ Integrasi WhatsApp
- ✅ System check-in pengunjung
- ✅ Search & Filter data
- ✅ Background animasi neon
- ✅ Modern flat design

## Requirements

- PHP 7.4+
- MySQL/MariaDB 5.7+
- Apache/Nginx
- mod_rewrite enabled

## Installation

### Metode 1: Web Installer (Recommended)

1. Upload semua file ke web server
2. Akses `http://your-domain/install.php`
3. Isi konfigurasi database dan admin
4. Selesai!

### Metode 2: Manual SQL Import

1. Import file `schema.sql` ke MySQL:
```bash
mysql -u root -p < schema.sql
```

2. Edit `config.php` (buat file baru):
```php
<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'visitor_db');
?>
```

3. Default login credentials:
   - Username: `admin`
   - Password: `secret`

## File Structure

```
buku-tamu/
├── index.php              # Form pengunjung
├── admin.php              # Dashboard admin
├── login.php              # Login admin
├── install.php            # Web installer
├── style.css              # Main stylesheet
├── flatpickr-custom.css   # Custom date picker
├── schema.sql             # Database schema
└── README.md              # Documentation
```

## Usage

### Untuk Pengunjung
1. Buka `index.php`
2. Isi form data pengunjung
3. Submit

### Untuk Admin
1. Login di `login.php`
2. Lihat & kelola data di dashboard
3. Gunakan fitur search/filter
4. Check-in tamu yang datang
5. Hubungi via WhatsApp

## Security Notes

- Password di-hash menggunakan bcrypt
- Form menggunakan `autocomplete="off"` untuk privacy
- Session-based authentication
- Prepared statements untuk SQL injection protection

## Credits

Developed with ❤️ using PHP & Modern Web Technologies
