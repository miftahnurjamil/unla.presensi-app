# Setup Laragon untuk Development

## Status

✅ Database sudah berhasil dikonfigurasi
✅ PHP Composer dependencies installed  
✅ Migration script sudah berjalan

## Opsi Akses Aplikasi

### Opsi 1: Gunakan PHP Built-in Server (Recommended untuk dev)

```bash
php -S localhost:8080 -t public
```

Akses: http://localhost:8080

### Opsi 2: Gunakan Laragon Apache

1. Pastikan Laragon Apache sudah berjalan
2. Akses: http://localhost/soa-kehadiran-php

**Jika masih 403 Forbidden:**

- Edit file `D:\Project\laragon\etc\apache2\conf.d\vhosts.conf`
- Tambahkan:

```apache
<VirtualHost *:80>
    ServerName localhost
    DocumentRoot "D:\Project\laragon\www"
    <Directory "D:\Project\laragon\www">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

- Restart Apache di Laragon

## Test Credentials

**Dosen:**

- Username: dosen1
- Password: lecturer123

**Mahasiswa:**

- Username: 2024001
- Password: student123

## File Penting

- `public/index.php` - Main entry point
- `public/api.php` - API endpoint
- `.env` - Configuration (sudah setup)
- `database/migrate.php` - Database check

## Database Tables

✓ pengguna
✓ dosen
✓ mahasiswa  
✓ matakuliah
✓ sesi_kehadiran
✓ catatan_kehadiran

Semua table sudah ada dan siap digunakan!
