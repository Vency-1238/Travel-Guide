# Travel Guide Project - Complete Full-Stack Application

A complete travel booking system with PHP MVC REST API backend and HTML/CSS/JavaScript frontend.

## 🎯 Features

### User Features
- User registration and authentication (JWT-based)
- Browse travel packages with search functionality
- View detailed package information with image galleries
- Book travel packages
- View booking history and status
- Responsive design with Bootstrap 5

### Admin Features
- Admin authentication
- Dashboard with statistics
- Full CRUD for travel packages
- Manage all user bookings
- Update booking status

## 📁 Project Structure

```
Travel-Guide/
├── backend/
│   ├── public/
│   │   ├── assets/
│   │   ├── .htaccess
│   │   └── index.php
│   └── src/
│       ├── Controllers/
│       ├── Core/
│       ├── Models/
│       └── config.php
├── frontend/
│   ├── assets/
│   │   ├── css/style.css
│   │   └── js/main.js
│   └── pages/
│       ├── admin/
│       ├── auth/
│       ├── booking/
│       ├── dashboard/
│       └── packages/
├── database_schema.sql
└── README.md
```

## 🚀 Installation Instructions

### Prerequisites
- XAMPP (or LAMP/WAMP) with PHP 7.4+ and MySQL 5.7+
- Apache with mod_rewrite enabled
- Modern web browser

### Step 1: Clone the Project
```bash
cd D:/GitHub
git clone <your-repo-url> Travel-Guide
```

### Step 2: Setup Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database or use the SQL file:
   - Click "Import"
   - Select `database_schema.sql` from the project root
   - Click "Go"

This will create the `travel_guide_db` database with sample data.

### Step 3: Configure Backend
1. Edit `backend/src/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'travel_guide_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // Your MySQL password
```

2. Update the JWT secret (recommended for production):
```php
define('JWT_SECRET', 'your-unique-secret-key');
```

### Step 4: Setup Apache Virtual Host (Recommended)
Add to your Apache `httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    ServerName travel-guide.local
    DocumentRoot "D:/GitHub/Travel-Guide"
    
    <Directory "D:/GitHub/Travel-Guide">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Add to your `hosts` file (C:\Windows\System32\drivers\etc\hosts):
```
127.0.0.1 travel-guide.local
```

### Step 5: Alternative - Place in XAMPP htdocs
If not using virtual host:
```bash
# Copy project to htdocs
cp -r Travel-Guide C:/xampp/htdocs/
```

Access via: `http://localhost/Travel-Guide/frontend/index.html`

### Step 6: Update API URL in Frontend
Edit `frontend/assets/js/main.js`:
```javascript
// If using virtual host
const API_URL = 'http://travel-guide.local/backend/public/api';

// If using localhost
const API_URL = 'http://localhost/Travel-Guide/backend/public/api';
```

## 🔐 Default Credentials

### Admin Login
- **Username**: `admin`
- **Password**: `admin123`
- Check "Login as Admin" checkbox

### Test User Accounts
**User 1:**
- **Email**: `john@example.com`
- **Password**: `password123`

**User 2:**
- **Email**: `jane@example.com`
- **Password**: `password123`

## 📡 API Endpoints

### Public Endpoints
```
POST   /api/auth/register       - Register new user
POST   /api/auth/login          - Login (user or admin)
GET    /api/auth/me             - Get current user info
GET    /api/packages            - Get all packages
GET    /api/packages/featured   - Get featured packages
GET    /api/packages/{id}       - Get package by ID
```

### Protected Endpoints (Requires JWT Token)
```
POST   /api/bookings                - Create booking
GET    /api/bookings/my-bookings    - Get user's bookings
GET    /api/bookings/{id}           - Get booking by ID
```

### Admin Endpoints (Requires Admin JWT Token)
```
GET    /api/admin/stats                      - Dashboard statistics
POST   /api/admin/packages                   - Create package
PUT    /api/admin/packages/{id}              - Update package
DELETE /api/admin/packages/{id}              - Delete package
GET    /api/admin/bookings                   - Get all bookings
PUT    /api/admin/bookings/{id}/status       - Update booking status
```

## 🧪 Testing the Application

### 1. Test User Registration
1. Go to `http://travel-guide.local/frontend/pages/auth/register.html`
2. Register a new account
3. You should be automatically logged in and redirected to dashboard

### 2. Test Package Browsing
1. Go to `http://travel-guide.local/frontend/pages/packages/packages.html`
2. Browse available packages
3. Use search functionality
4. Click "View Details" to see package information

### 3. Test Booking
1. Login as a user
2. Select a package
3. Click "Book Now"
4. Fill in travel date and number of travelers
5. Submit booking

### 4. Test Admin Panel
1. Logout from user account
2. Login with admin credentials (check the admin checkbox)
3. Access admin dashboard
4. Try creating, editing, and deleting packages
5. View and update booking statuses

## 🛠️ Development Notes

### Security Features
- JWT-based authentication
- Password hashing with PHP password_hash()
- Prepared statements to prevent SQL injection
- CORS headers configured
- Input validation on both frontend and backend

### Tech Stack
**Backend:**
- PHP 7.4+ (MVC Pattern)
- MySQL with PDO
- JWT for authentication
- RESTful API architecture

**Frontend:**
- HTML5
- CSS3 with Bootstrap 5
- Vanilla JavaScript (ES6+)
- Fetch API for AJAX requests

## 📝 Sample Data

The database includes:
- 1 Admin user
- 2 Test users
- 4 Sample packages (Paris, Tokyo, Bali, Swiss Alps)
- Gallery images for each package
- 3 Sample bookings

## 🐛 Troubleshooting

### Issue: API returns 404
**Solution**: Ensure `.htaccess` is in `backend/public/` and mod_rewrite is enabled in Apache.

### Issue: CORS errors
**Solution**: Check that CORS headers are set in `backend/public/index.php` and `.htaccess`.

### Issue: Database connection failed
**Solution**: Verify database credentials in `backend/src/config.php`.

### Issue: JWT token invalid
**Solution**: Clear browser localStorage and login again.

## 📂 File Upload Notes

For production, you'll want to implement file upload functionality for package images:
1. Update admin forms to use `FormData`
2. Handle file uploads in `AdminController.php`
3. Store uploaded files in `backend/public/assets/uploads/`

## 🔒 Security Recommendations for Production

1. Change JWT secret key
2. Disable error display in config.php
3. Use HTTPS
4. Add rate limiting
5. Implement CSRF protection
6. Add input sanitization
7. Use environment variables for sensitive data

## 📖 Additional Resources

- [PHP Manual](https://www.php.net/manual/en/)
- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.3/)
- [JWT Introduction](https://jwt.io/introduction)

## 👨‍💻 Developer

Created as a complete full-stack travel booking system demonstration.

---

**Note**: This is a development/learning project. For production use, implement additional security measures and error handling.
