# Travel Guide - Quick Setup Guide

## ✅ Pre-Setup Checklist

- [ ] XAMPP installed (PHP 7.4+ and MySQL 5.7+)
- [ ] Apache and MySQL services running
- [ ] mod_rewrite enabled in Apache

## 🚀 Quick Setup (5 Minutes)

### 1. Import Database
```
1. Open http://localhost/phpmyadmin
2. Click "Import" tab
3. Choose database_schema.sql from project root
4. Click "Go"
```

### 2. Configure API URL
Edit `frontend/assets/js/main.js` (Line 2):
```javascript
const API_URL = 'http://localhost/Travel-Guide/backend/public/api';
```

### 3. Start Application
```
http://localhost/Travel-Guide/frontend/index.html
```

## 🔑 Test Credentials

### Admin
- Username: `admin`
- Password: `admin123`
- ✅ Check "Login as Admin"

### User
- Email: `john@example.com`
- Password: `password123`

## 📋 Test Workflow

### Test User Flow:
1. ✅ Register new account → `pages/auth/register.html`
2. ✅ View packages → `pages/packages/packages.html`
3. ✅ View package details → Click any package
4. ✅ Create booking → Login required
5. ✅ View bookings → `pages/dashboard/my_bookings.html`

### Test Admin Flow:
1. ✅ Login as admin
2. ✅ View dashboard → `pages/admin/dashboard.html`
3. ✅ Manage packages → `pages/admin/manage_packages.html`
4. ✅ Manage bookings → `pages/admin/manage_bookings.html`

## 🐛 Common Issues & Fixes

### Issue 1: 404 on API calls
**Cause**: .htaccess not working
**Fix**: 
```apache
# In httpd.conf, ensure:
LoadModule rewrite_module modules/mod_rewrite.so

# And AllowOverride All is set
<Directory "C:/xampp/htdocs">
    AllowOverride All
</Directory>
```

### Issue 2: Database connection failed
**Cause**: Wrong credentials
**Fix**: Edit `backend/src/config.php`:
```php
define('DB_PASS', ''); // Add your MySQL password
```

### Issue 3: CORS errors
**Cause**: Wrong API URL
**Fix**: Update API_URL in `frontend/assets/js/main.js`

### Issue 4: Token invalid/expired
**Fix**: 
```javascript
// In browser console:
localStorage.clear();
// Then login again
```

## 📁 Project Structure Quick Reference

```
backend/public/index.php     ← API Entry Point
backend/src/config.php       ← Database Config
backend/src/Controllers/     ← Business Logic
backend/src/Models/          ← Database Operations
backend/src/Core/            ← Core Classes

frontend/index.html          ← Home Page
frontend/assets/js/main.js   ← API Functions
frontend/assets/css/style.css ← Styles
frontend/pages/auth/         ← Login/Register
frontend/pages/admin/        ← Admin Panel
```

## 🧪 API Testing with Browser Console

```javascript
// Test registration
fetch('http://localhost/Travel-Guide/backend/public/api/auth/register', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'Test User',
    email: 'test@test.com',
    password: 'password123'
  })
}).then(r => r.json()).then(console.log);

// Test getting packages
fetch('http://localhost/Travel-Guide/backend/public/api/packages')
  .then(r => r.json())
  .then(console.log);
```

## 📝 Sample Package Creation (Admin)

After logging in as admin:
```json
{
  "title": "Rome Adventure",
  "destination": "Rome, Italy",
  "description": "Explore ancient Rome",
  "price": 1599.99,
  "duration_days": 7,
  "main_image_url": "rome.jpg",
  "is_featured": 1
}
```

## 🎯 Feature Checklist

### Backend API ✅
- [x] JWT Authentication
- [x] User Registration/Login
- [x] Admin Login
- [x] Package CRUD
- [x] Booking System
- [x] Admin Dashboard Stats

### Frontend ✅
- [x] Responsive Design (Bootstrap 5)
- [x] User Authentication
- [x] Package Browsing
- [x] Booking System
- [x] Admin Dashboard
- [x] Package Management
- [x] Booking Management

## 🔒 Security Features

✅ Password Hashing (password_hash)
✅ JWT Token Authentication
✅ Prepared Statements (SQL Injection Prevention)
✅ CORS Configuration
✅ Input Validation
✅ Role-Based Access Control

## 📞 Support

If you encounter issues:
1. Check console errors (F12 in browser)
2. Check Apache error logs (xampp/apache/logs/error.log)
3. Verify database connection
4. Clear browser cache and localStorage

## 🎉 Success Indicators

You're all set when you can:
- ✅ See featured packages on homepage
- ✅ Register and login as user
- ✅ Login as admin
- ✅ Create a booking
- ✅ Admin can see dashboard statistics

---

**Estimated Setup Time**: 5-10 minutes
**Difficulty Level**: Beginner-Friendly

Enjoy your Travel Guide application! 🌍✈️
