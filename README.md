# Sistem Kehadiran Mahasiswa Berbasis QR-Code - PHP Fullstack Version

Konversi dari Node.js/React ke PHP Fullstack dengan database MySQL yang sama (`sistem_kehadiran`).

## Project Structure

```
soa-kehadiran-php/
├── app/
│   ├── controllers/     # Business logic (PHP Classes)
│   ├── models/          # Database models
│   └── views/           # HTML templates
├── config/
│   ├── Config.php       # Configuration loader
│   ├── Database.php     # PDO database connection
│   ├── Auth.php         # JWT authentication
│   └── Router.php       # Route dispatcher
├── database/            # Database scripts
├── middleware/          # Custom middleware
├── public/
│   ├── api.php          # API entry point
│   ├── index.php        # Main entry point
│   ├── css/             # Stylesheets
│   └── js/              # JavaScript files
├── .env.example         # Environment variables example
├── composer.json        # PHP dependencies
└── .gitignore
```

## Setup Instructions

### 1. Prerequisites

- PHP 7.4+
- MySQL 5.7+
- Composer
- Web Server (Apache/Nginx via Laragon)

### 2. Clone/Copy Project

```bash
cd d:\Project\laragon\www\
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Configure Environment

```bash
copy .env.example .env
```

Edit `.env` dengan konfigurasi database:

```
DB_HOST=localhost
DB_PORT=3306
DB_NAME=sistem_kehadiran
DB_USER=root
DB_PASS=

JWT_SECRET=your_super_secret_jwt_key
```

### 5. Database Setup

Database sudah ada dari versi Node.js. Pastikan database `sistem_kehadiran` sudah dibuat dengan schema yang sesuai.

Jika perlu reset:

```sql
USE sistem_kehadiran;
-- Schema sudah ada dari migrasi Node.js
```

### 6. Start Application

Gunakan Laragon built-in server:

- Frontend: `http://localhost/soa-kehadiran-php/`
- API: `http://localhost/soa-kehadiran-php/api/`

## API Endpoints

### Authentication
- `POST /api/otentikasi/login` - Login user
- `POST /api/otentikasi/logout` - Logout user

### Lecturer
- `GET /api/dosen/courses` - Get lecturer courses
- `GET /api/dosen/profile` - Get lecturer profile

### Student
- `GET /api/mahasiswa/profile` - Get student profile
- `GET /api/mahasiswa/courses` - Get student courses
- `GET /api/mahasiswa/qrcode` - Get student QR code

### Attendance
- `POST /api/kehadiran/start-session` - Start attendance session
- `POST /api/kehadiran/record` - Record attendance
- `GET /api/kehadiran/session` - Get session attendance
- `POST /api/kehadiran/end-session` - End session
- `GET /api/kehadiran/student` - Get student attendance
- `GET /api/kehadiran/stats` - Get attendance statistics

## Authentication

Sistem menggunakan JWT (JSON Web Token) untuk autentikasi:

1. User login dengan username dan password
2. Server return token dan user data
3. Client store token di localStorage
4. Setiap API request include `Authorization: Bearer <token>` header
5. Server verify token dan return data jika valid

## Database Schema

Schema sama dengan versi Node.js:

- `pengguna` - User accounts
- `dosen` - Lecturer data
- `mahasiswa` - Student data
- `matakuliah` - Courses
- `kontrak_matakuliah` - Course enrollments
- `sesi_kehadiran` - Attendance sessions
- `catatan_kehadiran` - Attendance records

## Features

✅ User Authentication (Dosen/Mahasiswa)
✅ Role-based Access Control
✅ QR Code Generation & Scanning
✅ Real-time Attendance Recording
✅ Attendance History & Statistics
✅ Responsive Design
✅ JWT Security
✅ Same MySQL Database

## Demo Credentials

**Dosen:**
- Username: dosen1
- Password: lecturer123

**Mahasiswa:**
- Username: 2024001
- Password: student123

## Technologies Used

- **Backend**: PHP 7.4+
- **Frontend**: HTML5, CSS3, JavaScript
- **Database**: MySQL
- **Authentication**: JWT
- **QR Code**: 
  - Generation: qrcodejs library
  - Scanning: jsQR library
- **HTTP Client**: Fetch API
- **Dependency Manager**: Composer

## Development

### Folder Structure

- Controllers: Handle HTTP requests and business logic
- Models: Database operations (PDO)
- Views: HTML templates
- Config: Configuration and utilities
- Public: Web-accessible files

### Coding Standards

- PSR-4 autoloading
- Namespaces for all classes
- Object-Oriented Programming
- MVC pattern
- JSON API responses

## Important Notes

1. **Database**: Menggunakan database MySQL yang sama dari versi Node.js
2. **JWT Secret**: Ubah `JWT_SECRET` di `.env` untuk production
3. **CORS**: API sudah di-set untuk allow cross-origin requests
4. **Security**: Passwords di-hash dengan bcryptjs library equivalent

## Troubleshooting

### 404 Not Found

Pastikan `.htaccess` di `public/` folder sudah configured untuk URL rewriting.

### Database Connection Error

- Check database credentials di `.env`
- Pastikan MySQL service running
- Verify database `sistem_kehadiran` exists

### JWT Token Error

- Clear localStorage dan login kembali
- Check JWT_SECRET di `.env`
- Verify token format di Authorization header

## Next Steps

1. ✅ Setup PHP project structure
2. ✅ Create models and controllers
3. ✅ Implement API endpoints
4. ✅ Create frontend views
5. ✅ Setup authentication
6. 🔄 Test all endpoints
7. 🔄 Deploy to production

## Version Info

- **Original**: Node.js + React + Vite
- **Current**: PHP Fullstack
- **Database**: MySQL (sistem_kehadiran)
- **Last Updated**: 2026-02-06

## License

Same as original project

---

**Untuk bantuan lebih lanjut, lihat dokumentasi di `../LAPORAN_APLIKASI.md`**
