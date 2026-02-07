# Sistem Kehadiran Mahasiswa Berbasis QR-Code
## PHP Fullstack Version - Complete Setup

---

## 📖 Documentation Index

### 🚀 Quick Start (Start Here!)
- **[QUICK_START_PHP.md](QUICK_START_PHP.md)** - Setup dalam 10 menit
  - Persiapan
  - Install dependencies
  - Verify database
  - Test login

### 📚 Main Documentation
- **[README.md](README.md)** - Project overview & features
  - Setup instructions
  - API documentation
  - Technologies used
  - Troubleshooting

### 💻 Setup Guides
- **[PANDUAN_LARAGON.md](PANDUAN_LARAGON.md)** - Laragon configuration
  - Virtual host setup
  - Database configuration
  - Environment variables
  - Testing procedures
- **[WORKSPACE_SUMMARY.md](WORKSPACE_SUMMARY.md)** - Project overview
  - Folder structure
  - Architecture overview
  - File purposes
  - Development guide

### 👨‍💻 Development
- **[.github/copilot-instructions.md](.github/copilot-instructions.md)** - Development guidelines
  - Code standards
  - Architecture patterns
  - Common tasks
  - API endpoints

---

## 🎯 Quick Navigation by Role

### 👨‍🏫 Untuk Dosen (Lecturer)
1. Login: Username `dosen1`, Password `lecturer123`
2. Lihat daftar matakuliah
3. Mulai sesi kehadiran
4. Scan QR-code mahasiswa
5. Lihat daftar kehadiran real-time

**Endpoints**:
- `GET /api/dosen/courses` - Daftar matakuliah
- `GET /api/dosen/profile` - Profil dosen
- `POST /api/kehadiran/start-session` - Mulai sesi
- `POST /api/kehadiran/record` - Rekam kehadiran
- `GET /api/kehadiran/session` - Daftar kehadiran

### 👨‍🎓 Untuk Mahasiswa (Student)
1. Login: Username `2024001`, Password `student123`
2. Lihat profil dan QR-code pribadi
3. Lihat daftar matakuliah
4. Lihat riwayat kehadiran

**Endpoints**:
- `GET /api/mahasiswa/profile` - Profil & QR
- `GET /api/mahasiswa/courses` - Daftar matakuliah
- `GET /api/mahasiswa/qrcode` - QR-code detail
- `GET /api/kehadiran/student` - Riwayat kehadiran
- `GET /api/kehadiran/stats` - Statistik kehadiran

### 👨‍💼 Untuk Admin
1. Login (setelah terdaftar dengan role admin)
2. Manage users (dosen & mahasiswa)
3. Manage courses
4. Generate reports

**Endpoints**:
- `GET /api/admin/users` - Semua users
- `GET /api/admin/lecturers` - Semua dosen
- `GET /api/admin/students` - Semua mahasiswa
- `GET /api/admin/courses` - Semua courses

---

## 🏗️ Project Structure at a Glance

```
soa-kehadiran-php/
├── app/                    ← Business logic
│   ├── controllers/        ← HTTP handlers
│   ├── models/             ← Database operations
│   └── views/              ← HTML templates
├── public/                 ← Web root
│   ├── api.php            ← API entry point
│   ├── index.php          ← Frontend entry point
│   ├── css/               ← Styling
│   └── js/                ← Client JavaScript
├── config/                ← Configuration
│   ├── Database.php       ← MySQL connection
│   ├── Auth.php           ← JWT handling
│   └── Router.php         ← URL routing
├── database/              ← DB scripts
└── docs/                  ← Documentation
```

---

## 🔗 Important Links

| Link | Purpose |
|------|---------|
| `http://localhost/soa-kehadiran-php/` | Frontend login page |
| `http://localhost/soa-kehadiran-php/api/health` | API status check |
| `d:\Project\laragon\www\soa-kehadiran-php` | Project folder |
| `C:\laragon\laragon.exe` | Start Laragon |

---

## 🛠️ Development Workflow

### 1. Setup (First Time Only)
```bash
composer install
cp .env.example .env
php database/migrate.php
```

### 2. Development
- Edit controllers in `app/controllers/`
- Modify models in `app/models/`
- Update views in `app/views/`
- Test API with browser DevTools

### 3. Testing
```
Login: http://localhost/soa-kehadiran-php/
API: http://localhost/soa-kehadiran-php/api/
```

### 4. Deployment
- Change `JWT_SECRET` in `.env`
- Set `APP_DEBUG=false`
- Configure production database
- Deploy to server

---

## 🔐 Authentication

### Login
```javascript
POST /api/otentikasi/login
{
  "username": "dosen1",
  "password": "lecturer123"
}

Response:
{
  "token": "eyJhbGc...",
  "user": { "id": 1, "role": "dosen", ... }
}
```

### API Authorization
```javascript
// Include in all API requests:
Authorization: Bearer <token>
```

### Token Storage
```javascript
// Client-side (localStorage)
localStorage.setItem('token', response.token);
localStorage.setItem('user', JSON.stringify(response.user));
```

---

## 📱 Features

| Feature | Status | Role |
|---------|--------|------|
| User Authentication | ✅ Done | All |
| QR Code Generation | ✅ Done | Student |
| QR Code Scanning | ✅ Done | Lecturer |
| Real-time Attendance | ✅ Done | Lecturer |
| Attendance History | ✅ Done | Student |
| Course Management | ✅ Done | Admin |
| User Management | ✅ Done | Admin |
| Attendance Stats | ✅ Done | Student |
| Session Management | ✅ Done | Lecturer |

---

## 📚 File Descriptions

### Configuration Files
- **`.env.example`** - Environment template (copy to .env)
- **`composer.json`** - PHP dependencies
- **`public/.htaccess`** - Apache URL rewriting

### Controllers (`app/controllers/`)
- **`BaseController.php`** - Base class with utilities
- **`AuthController.php`** - Login/logout
- **`LecturerController.php`** - Dosen endpoints
- **`StudentController.php`** - Mahasiswa endpoints
- **`AttendanceController.php`** - Kehadiran endpoints
- **`AdminController.php`** - Admin endpoints

### Models (`app/models/`)
- **`User.php`** - User database operations
- **`Lecturer.php`** - Lecturer operations
- **`Student.php`** - Student operations
- **`Course.php`** - Course operations
- **`Attendance.php`** - Attendance operations

### Views (`app/views/`)
- **`login.html`** - Login page
- **`lecturer_dashboard.html`** - Dosen dashboard
- **`student_dashboard.html`** - Mahasiswa dashboard

### Frontend JavaScript (`public/js/`)
- **`utils.js`** - API utility functions
- **`login.js`** - Login logic
- **`lecturer.js`** - Lecturer dashboard
- **`student.js`** - Student dashboard

### Configuration (`config/`)
- **`Config.php`** - Environment loader
- **`Database.php`** - PDO connection
- **`Auth.php`** - JWT authentication
- **`Router.php`** - URL routing

---

## 🐛 Troubleshooting Quick Links

| Problem | Solution |
|---------|----------|
| `Composer not found` | [PANDUAN_LARAGON.md](PANDUAN_LARAGON.md#composer-not-found) |
| `Database error` | [PANDUAN_LARAGON.md](PANDUAN_LARAGON.md#database-connection-error) |
| `404 API` | [PANDUAN_LARAGON.md](PANDUAN_LARAGON.md#404-not-found-di-api) |
| `Blank page` | [PANDUAN_LARAGON.md](PANDUAN_LARAGON.md#blank-page) |

---

## 📋 Setup Checklist

- [ ] Laragon installed & running
- [ ] `composer install` completed
- [ ] `.env` file created & configured
- [ ] `php database/migrate.php` passed
- [ ] Frontend accessible at `/soa-kehadiran-php/`
- [ ] API health check working
- [ ] Demo login successful (dosen)
- [ ] Demo login successful (mahasiswa)
- [ ] QR code generation working
- [ ] Attendance recording working

---

## 🎓 Learning Resources

### Understanding the Architecture
1. Read [README.md](README.md) - Project overview
2. Review [.github/copilot-instructions.md](.github/copilot-instructions.md) - Architecture details
3. Check folder structure in [WORKSPACE_SUMMARY.md](WORKSPACE_SUMMARY.md)

### Development
1. Start with [QUICK_START_PHP.md](QUICK_START_PHP.md) - Setup
2. Review controllers in `app/controllers/`
3. Study models in `app/models/`
4. Examine JavaScript in `public/js/`

### Deployment
1. Follow production checklist in [PANDUAN_LARAGON.md](PANDUAN_LARAGON.md)
2. Update configuration for production
3. Run final tests before deployment

---

## 📞 Support & Help

### Common Questions

**Q: Di mana letak aplikasi?**  
A: `d:\Project\laragon\www\soa-kehadiran-php`

**Q: Bagaimana login pertama kali?**  
A: Username: `dosen1`, Password: `lecturer123` (untuk dosen)

**Q: Apa itu JWT?**  
A: Token untuk autentikasi API requests. Lihat [.github/copilot-instructions.md](.github/copilot-instructions.md)

**Q: Bagaimana add user baru?**  
A: Gunakan admin panel atau direct SQL query ke database

**Q: Database dari mana?**  
A: Menggunakan database MySQL yang sama dari versi Node.js (`sistem_kehadiran`)

---

## 📊 Technology Stack

- **Backend**: PHP 7.4+
- **Frontend**: HTML5, CSS3, JavaScript
- **Database**: MySQL 5.7+
- **Authentication**: JWT
- **QR Code**: qrcodejs, jsQR
- **Server**: Apache 2.4+ (Laragon)

---

## 🚀 Next Steps

1. **First Time Setup**
   - Follow [QUICK_START_PHP.md](QUICK_START_PHP.md)

2. **Understand Project**
   - Read [WORKSPACE_SUMMARY.md](WORKSPACE_SUMMARY.md)
   - Review [.github/copilot-instructions.md](.github/copilot-instructions.md)

3. **Start Development**
   - Edit controllers in `app/controllers/`
   - Modify database queries in `app/models/`
   - Update frontend in `public/js/`

4. **Test & Deploy**
   - Test all endpoints
   - Fix any issues
   - Deploy to production

---

## ✨ Version Information

- **Project**: Sistem Kehadiran Mahasiswa Berbasis QR-Code
- **Type**: PHP Fullstack Web Application
- **Version**: 1.0
- **Created**: 2026-02-06
- **Status**: ✅ Ready for Development
- **Database**: MySQL (sistem_kehadiran)

---

## 📝 Document Map

```
📄 README.md                          ← Main documentation
📄 QUICK_START_PHP.md                ← Fast setup (10 min)
📄 PANDUAN_LARAGON.md                ← Laragon guide
📄 WORKSPACE_SUMMARY.md              ← Project overview
📄 .github/copilot-instructions.md   ← Development guide
📄 index.md                           ← This file (navigation)
```

---

**Welcome to Sistem Kehadiran Mahasiswa PHP Fullstack! 🎉**

Start with [QUICK_START_PHP.md](QUICK_START_PHP.md) and you'll be running in 10 minutes!

---

*Last Updated: 2026-02-06*
