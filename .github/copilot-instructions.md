<!-- Use this file to provide workspace-specific custom instructions to Copilot. -->

## Sistem Kehadiran Mahasiswa - PHP Fullstack Version

**Project Type**: PHP Fullstack Web Application with MySQL Database
**Framework**: Vanilla PHP 7.4+ (No framework, pure OOP)
**Frontend**: HTML5 + CSS3 + Vanilla JavaScript
**Database**: MySQL 5.7+ (sistem_kehadiran)
**Authentication**: JWT (JSON Web Token)

## Project Structure

```
soa-kehadiran-php/
├── app/                    # Application code
│   ├── controllers/        # HTTP request handlers
│   ├── models/            # Database models (PDO)
│   └── views/             # HTML templates
├── config/                # Configuration files
│   ├── Config.php         # Environment loader
│   ├── Database.php       # PDO connection
│   ├── Auth.php           # JWT authentication
│   └── Router.php         # URL router
├── public/                # Web root
│   ├── index.php          # Main entry point
│   ├── api.php            # API entry point
│   ├── css/               # Stylesheets
│   └── js/                # JavaScript files
├── database/              # Database scripts
├── middleware/            # Custom middleware
├── .env.example           # Environment template
├── composer.json          # PHP dependencies
└── README.md              # Documentation
```

## Key Architecture Decisions

1. **Database**: Same MySQL database as Node.js version (`sistem_kehadiran`)
2. **Authentication**: JWT stored in localStorage (client-side)
3. **API**: RESTful endpoints return JSON
4. **Frontend**: Server-side rendered HTML with JavaScript interactivity
5. **Routing**: Custom router class handling URL rewriting
6. **MVC Pattern**: Separation of concerns between controllers, models, views

## Core Components

### Models (app/models/)
- `User.php` - User authentication & profile
- `Lecturer.php` - Lecturer data & courses
- `Student.php` - Student data & courses
- `Course.php` - Course management
- `Attendance.php` - Attendance sessions & records

### Controllers (app/controllers/)
- `BaseController.php` - Base class with auth & utilities
- `AuthController.php` - Login/logout
- `LecturerController.php` - Lecturer endpoints
- `StudentController.php` - Student endpoints
- `AttendanceController.php` - Attendance endpoints

### Views (app/views/)
- `login.html` - Login page (role selection)
- `lecturer_dashboard.html` - Dosen dashboard
- `student_dashboard.html` - Mahasiswa dashboard

### Configuration
- `config/Database.php` - PDO singleton connection
- `config/Auth.php` - JWT generation & verification
- `config/Router.php` - URL routing dispatcher
- `config/Config.php` - Environment variable loader

## API Endpoints

### Authentication
```
POST /api/otentikasi/login      - User login
POST /api/otentikasi/logout     - User logout
```

### Lecturer Routes
```
GET /api/dosen/courses          - Get lecturer's courses
GET /api/dosen/profile          - Get lecturer profile
```

### Student Routes
```
GET /api/mahasiswa/profile      - Get student profile & QR code
GET /api/mahasiswa/courses      - Get enrolled courses
GET /api/mahasiswa/qrcode       - Get QR code details
```

### Attendance Routes
```
POST /api/kehadiran/start-session      - Start attendance session
POST /api/kehadiran/record             - Record attendance (scan QR)
GET /api/kehadiran/session             - Get session attendance list
POST /api/kehadiran/end-session        - End session
GET /api/kehadiran/student             - Get student attendance history
GET /api/kehadiran/stats               - Get attendance statistics
```

## Development Guidelines

### Coding Standards
- PSR-4 autoloading with namespaces
- Classes use proper namespaces: `App\`, `Config\`, etc.
- Use PDO prepared statements (prevent SQL injection)
- JSON responses with appropriate HTTP status codes

### Database Operations
- Use `Database` singleton instance via `Database::getInstance()`
- Use parameterized queries: `$db->fetch($sql, $params)`
- Methods: `fetch()`, `fetchAll()`, `execute()`, `query()`

### Authentication Flow
1. Client POST username/password to `/api/otentikasi/login`
2. Server verify credentials & generate JWT token
3. Client store token in localStorage
4. Client include `Authorization: Bearer <token>` in API requests
5. Server verify token in `verifyAuth()` method

### Frontend JavaScript
- Include `utils.js` for API utilities
- Use `apiCall()` function for API requests
- Use `showAlert()` for notifications
- Check auth with `checkAuth()` before accessing restricted pages

### Error Handling
- Controllers return JSON with appropriate HTTP status codes
- 401: Unauthorized (invalid/missing token)
- 403: Forbidden (insufficient permissions)
- 404: Not found (resource doesn't exist)
- 500: Server error

## Database Connection

Connection details from `.env`:
```
DB_HOST=localhost
DB_PORT=3306
DB_NAME=sistem_kehadiran
DB_USER=root
DB_PASS=
```

Same database schema as Node.js version:
- Tables: pengguna, dosen, mahasiswa, matakuliah, sesi_kehadiran, catatan_kehadiran
- Relationships: Foreign keys linking all tables
- Indexes: On frequently searched columns (npm, nip, kode_qr)

## Development Workflow

1. **Setup**: 
   - Copy `.env.example` to `.env`
   - Run `composer install`
   - Test with `php database/migrate.php`

2. **Development**:
   - Edit controller logic in `app/controllers/`
   - Modify database queries in `app/models/`
   - Update views in `app/views/`
   - Test API endpoints via browser/Postman

3. **Testing**:
   - Test API responses with demo credentials
   - Check browser console for JavaScript errors
   - Verify database changes

4. **Deployment**:
   - Update `JWT_SECRET` in `.env`
   - Set `APP_DEBUG=false`
   - Configure proper database user with limited permissions

## Testing Demo Credentials

**Dosen:**
- Username: dosen1
- Password: lecturer123

**Mahasiswa:**
- Username: 2024001  
- Password: student123

Create test credentials in database if needed via insert script.

## Common Tasks

### Add New API Endpoint
1. Create method in controller (e.g., `AdminController@getUsers`)
2. Add route in `public/api.php`: `$router->get('/path', 'ControllerName@methodName')`
3. Implement authentication check with `verifyAuth()`
4. Return JSON response with appropriate status code

### Create New Model
1. Create class in `app/models/`
2. Extend database operations from Database class
3. Implement CRUD methods
4. Use parameterized queries

### Add New Page/View
1. Create HTML file in `app/views/`
2. Include CSS from `public/css/style.css`
3. Include JavaScript from `public/js/`
4. Load via `public/index.php` routing

## Important Notes

- Same database as Node.js version - backward compatible
- JWT tokens stored client-side, no session management
- CORS headers enabled for API access
- Input validation should be done server-side
- Passwords hashed with password_hash() in PHP
- QR codes generated client-side with qrcodejs library
- QR code scanning with jsQR library

## Troubleshooting

- **404 on API calls**: Check `.htaccess` in public folder
- **Database error**: Verify `.env` credentials and MySQL running
- **JWT error**: Clear localStorage and re-login
- **Class not found**: Check PSR-4 autoloading in `composer.json`

---

**Workspace**: `d:\Project\laragon\www\soa-kehadiran-php`  
**Access**: `http://localhost/soa-kehadiran-php`  
**API**: `http://localhost/soa-kehadiran-php/api`  
**Status**: ✅ Ready for development
