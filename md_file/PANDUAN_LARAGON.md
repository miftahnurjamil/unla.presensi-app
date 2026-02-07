# Panduan Setup Laragon untuk Aplikasi PHP Fullstack

## Step 1: Konfigurasi Laragon

### Virtual Host Setup

Laragon sudah otomatis membuat virtual host untuk folder di `www/`, jadi `soa-kehadiran-php` sudah accessible di:

```
http://localhost/soa-kehadiran-php/
```

### Konfigurasi Apache .htaccess

Buat file `.htaccess` di folder `public/`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /soa-kehadiran-php/
    
    # Redirect to api.php for API requests
    RewriteCond %{REQUEST_URI} ^/soa-kehadiran-php/api/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ api.php/$1 [QSA,L]
    
    # Other files and directories
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php/$1 [QSA,L]
</IfModule>
```

## Step 2: Database Setup

### Ensure Database Exists

```sql
-- Jika belum ada, buat database
CREATE DATABASE IF NOT EXISTS sistem_kehadiran CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Gunakan database
USE sistem_kehadiran;
```

### Import Schema (Jika Diperlukan)

Jika database belum ada data, import dari `backend/database/schema.sql`:

```bash
mysql -u root sistem_kehadiran < D:\Project\laragon\www\soa-kehadiran\backend\database\schema.sql
```

### Seed Sample Data (Optional)

Jalankan migration dari Node.js version untuk menambah sample data.

## Step 3: Composer Installation

```bash
cd d:\Project\laragon\www\soa-kehadiran-php

# Install dependencies
composer install

# Or update
composer update
```

Dependencies yang diinstall:
- `firebase/php-jwt` - JWT authentication
- `phpmailer/phpmailer` - Email functionality

## Step 4: Environment Configuration

```bash
# Copy example env
copy .env.example .env

# Edit .env dengan editor favorit
```

**Penting**: Set database credentials yang sesuai:

```
DB_HOST=localhost
DB_PORT=3306
DB_NAME=sistem_kehadiran
DB_USER=root
DB_PASS=

JWT_SECRET=your_super_secret_jwt_key_please_change_this_in_production
```

## Step 5: Test Installation

### Test Database Connection

```bash
php database/migrate.php
```

Expected output:
```
Starting database migration...

✓ Database connection successful
✓ Table 'pengguna' exists
✓ Table 'dosen' exists
✓ Table 'mahasiswa' exists
✓ Table 'matakuliah' exists
✓ Table 'sesi_kehadiran' exists
✓ Table 'catatan_kehadiran' exists

Migration check completed!
```

### Test API Health

Open browser:
```
http://localhost/soa-kehadiran-php/api/health
```

Expected response:
```json
{
  "status": "API is running",
  "timestamp": "2026-02-06T10:30:00+07:00"
}
```

### Test Frontend

Open browser:
```
http://localhost/soa-kehadiran-php/
```

Should show login page.

## Step 6: Access Application

### Login Page
```
http://localhost/soa-kehadiran-php/
```

### API Documentation
```
http://localhost/soa-kehadiran-php/api/health
```

## Demo Credentials

**Dosen:**
- Username: dosen1
- Password: lecturer123

**Mahasiswa:**
- Username: 2024001
- Password: student123

Jika credentials belum ada di database, buat melalui admin panel atau jalankan seed script.

## Troubleshooting

### 1. Composer Not Found

Pastikan Laragon sudah include PHP di PATH:

```bash
# Test PHP
php -v

# Test Composer
composer -v
```

Jika tidak, tambahkan Laragon bin folder ke PATH:
```
C:\laragon\bin\php\php7.4.19-nts
C:\laragon\bin\composer
```

### 2. 404 Not Found di API

- Check `.htaccess` sudah ada di `public/` folder
- Enable `mod_rewrite` di Apache (biasanya sudah aktif di Laragon)
- Clear browser cache

### 3. Database Connection Error

```
Fatal error: Uncaught PDOException: SQLSTATE[HY000]
```

Solusi:
- Check MySQL running: Start Laragon services
- Verify `DB_HOST`, `DB_USER`, `DB_PASS` di `.env`
- Test dengan MySQL client: `mysql -u root`

### 4. Blank Page

Check Laragon error logs:
```
C:\laragon\logs\
```

Atau enable debug di `.env`:
```
APP_DEBUG=true
```

## Important Notes

1. **PHP Version**: Minimal PHP 7.4 (Laragon default 7.4+)
2. **Extensions**: PDO dan JSON extension harus aktif
3. **Database**: MySQL 5.7+ atau MariaDB
4. **Ports**: Default 80/443 (Laragon automatic)
5. **SSL**: Laragon support self-signed SSL certificates

## Development Workflow

```bash
# 1. Start Laragon
# 2. Edit files
# 3. Refresh browser
# 4. Check logs jika ada error
# 5. Test API dengan Postman atau browser
```

## File Structure Quick Reference

```
d:\Project\laragon\www\soa-kehadiran-php\
│
├── public/                 # Web root
│   ├── index.php          # Main entry point
│   ├── api.php            # API entry point
│   ├── css/               # Stylesheets
│   └── js/                # JavaScript
│
├── app/                    # Application code
│   ├── controllers/        # Request handlers
│   ├── models/            # Database models
│   └── views/             # HTML templates
│
├── config/                 # Configuration
│   ├── Config.php         # App config loader
│   ├── Database.php       # Database connection
│   ├── Auth.php           # Authentication
│   └── Router.php         # Route dispatcher
│
├── database/              # Database files
│   └── migrate.php        # Migration script
│
└── vendor/                # Composer dependencies
```

## Next: Development

Sekarang aplikasi siap untuk development. Referensi:
- [README.md](README.md) - Main documentation
- Controllers di `app/controllers/` untuk business logic
- Models di `app/models/` untuk database operations
- Views di `app/views/` untuk templates

---

Happy Coding! 🚀
