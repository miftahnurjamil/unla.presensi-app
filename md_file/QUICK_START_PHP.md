# QUICK START - Panduan Cepat Setup PHP Fullstack Kehadiran

## 1️⃣ Persiapan (5 menit)

### Ensure Laragon Running
```
Start Laragon from:
C:\laragon\laragon.exe
```

### Copy .env File
```bash
cd d:\Project\laragon\www\soa-kehadiran-php
copy .env.example .env
```

## 2️⃣ Install Dependencies (3 menit)

```bash
cd d:\Project\laragon\www\soa-kehadiran-php
composer install
```

Jika tidak ada composer, gunakan Laragon terminal:
- Klik "Laragon" > "Terminal"
- Kemudian jalankan command di atas

## 3️⃣ Verify Database (2 menit)

```bash
php database/migrate.php
```

Expected output:
```
✓ Database connection successful
✓ Table 'pengguna' exists
✓ Table 'dosen' exists
✓ Table 'mahasiswa' exists
✓ Table 'matakuliah' exists
✓ Table 'sesi_kehadiran' exists
✓ Table 'catatan_kehadiran' exists

Migration check completed!
```

## 4️⃣ Access Application (1 menit)

Buka browser dan akses:

### Login Page
```
http://localhost/soa-kehadiran-php/
```

### API Health Check
```
http://localhost/soa-kehadiran-php/api/health
```

Response:
```json
{
  "status": "API is running",
  "timestamp": "2026-02-06T10:30:00+07:00"
}
```

## 5️⃣ Test Login

### Demo Credentials - Dosen

1. Go to: `http://localhost/soa-kehadiran-php/`
2. Select Role: **Dosen**
3. Username: `dosen1`
4. Password: `lecturer123`
5. Click Login

Expected: Redirect ke lecturer dashboard dengan daftar matakuliah

### Demo Credentials - Mahasiswa

1. Go to: `http://localhost/soa-kehadiran-php/`
2. Select Role: **Mahasiswa**
3. Username: `2024001`
4. Password: `student123`
5. Click Login

Expected: Redirect ke student dashboard dengan QR code

## 📂 Folder Structure

```
soa-kehadiran-php/
├── app/                    # Application code
│   ├── controllers/        # Business logic
│   ├── models/            # Database operations
│   └── views/             # HTML templates
├── public/                # Web root
│   ├── index.php          # Main entry
│   ├── api.php            # API entry
│   ├── css/style.css      # Styling
│   └── js/                # JavaScript
├── config/                # Configuration
└── database/              # Database scripts
```

## 🔌 API Endpoints

### Authentication
```
POST /api/otentikasi/login
{
  "username": "dosen1",
  "password": "lecturer123"
}

Response:
{
  "token": "eyJhbGc...",
  "user": {
    "id": 1,
    "username": "dosen1",
    "role": "dosen",
    "email": "dosen@univ.id"
  }
}
```

### Get Lecturer Courses
```
GET /api/dosen/courses
Headers: Authorization: Bearer <token>
```

### Get Student Profile
```
GET /api/mahasiswa/profile
Headers: Authorization: Bearer <token>
```

### Record Attendance
```
POST /api/kehadiran/record
{
  "session_id": 1,
  "npm": "2024001"
}
```

## 📝 File Penting

- **`.env`** - Konfigurasi database dan JWT
- **`composer.json`** - PHP dependencies
- **`public/api.php`** - API routing
- **`public/index.php`** - Frontend routing
- **`app/models/`** - Database operations
- **`app/controllers/`** - Business logic

## ⚙️ Configuration

Default `.env`:
```
DB_HOST=localhost
DB_PORT=3306
DB_NAME=sistem_kehadiran
DB_USER=root
DB_PASS=

JWT_SECRET=your_super_secret_jwt_key_change_this
TIMEZONE=Asia/Jakarta
```

## 🧪 Testing

### Test API dengan Browser
```
GET /api/health
```

### Test API dengan cURL
```bash
curl -X GET http://localhost/soa-kehadiran-php/api/health
```

### Test dengan Postman
1. Import endpoints
2. Set Authorization header: `Bearer <token>`
3. Test setiap endpoint

## 🐛 Troubleshooting

### Problem: "No such file or directory" - composer
**Solution**: Add PHP ke PATH atau gunakan full path
```bash
C:\laragon\bin\php\php7.4.19-nts\php composer.phar install
```

### Problem: "Access Denied" - database
**Solution**: Check MySQL running dan credentials di `.env`
```bash
mysql -u root -h localhost
```

### Problem: "404 Not Found" - API
**Solution**: Check `.htaccess` di public folder, enable mod_rewrite
```bash
# Test URL rewriting
http://localhost/soa-kehadiran-php/api/health
```

### Problem: "Token invalid" - JWT
**Solution**: Clear localStorage dan login kembali
```javascript
localStorage.clear();
// Refresh page
```

## 📚 Dokumentasi

- [README.md](README.md) - Project documentation
- [PANDUAN_LARAGON.md](PANDUAN_LARAGON.md) - Laragon setup
- [.github/copilot-instructions.md](.github/copilot-instructions.md) - Development guide

## ✅ Checklist Setup

- [ ] Laragon running
- [ ] .env file copied dan configured
- [ ] composer install sukses
- [ ] Database migration check passed
- [ ] Login page accessible
- [ ] API health check working
- [ ] Demo login successful (dosen)
- [ ] Demo login successful (mahasiswa)

## 🚀 Next Steps

1. ✅ Setup complete
2. 📝 Review code di `app/controllers/` dan `app/models/`
3. 🧪 Test setiap endpoint
4. 🔨 Implement additional features if needed
5. 📦 Deploy to production

## 💡 Tips

- Use Laragon terminal untuk menjalankan commands
- Keep `.env` aman, jangan commit ke git
- Test API dengan browser DevTools (F12) Console
- Check Laragon logs: `C:\laragon\logs\`
- Use Postman untuk testing API endpoints

## ❓ FAQ

**Q: Database sudah ada dari Node.js version?**  
A: Ya, gunakan database yang sama `sistem_kehadiran`

**Q: Bisa akses dari device lain?**  
A: Ya, ganti localhost dengan IP komputer host

**Q: Bagaimana add data baru?**  
A: Gunakan admin panel atau direct SQL query

**Q: Bisa offline?**  
A: Tidak, butuh koneksi ke MySQL server

## 📞 Support

- Lihat error logs di terminal
- Check database connection di `.env`
- Read full documentation di README.md

---

**Status**: ✅ Ready to use  
**Last Updated**: 2026-02-06  
**Version**: PHP Fullstack 1.0
