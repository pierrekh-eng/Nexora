# NEXORA Troubleshooting Guide

## Issues: Admin Login & Contact Form Not Working

### Quick Diagnosis Steps

#### 1. Test Database Connection
**Visit:** `http://localhost/nexora/test_connection.php`

This will check:
- ✅ Database connection
- ✅ Database tables exist
- ✅ Admin user exists
- ✅ Password verification works
- ✅ Upload directories are writable

#### 2. Test API Endpoints
**Visit:** `http://localhost/nexora/test_api.php`

This will check:
- ✅ get_properties API works
- ✅ register API works
- ✅ JSON responses are valid
- ✅ Frontend can load data

---

## Common Issues & Solutions

### Issue 1: Admin Login Fails

**Symptoms:**
- Login page loads but credentials don't work
- No error message or "Invalid credentials"

**Causes & Solutions:**

#### A. Database Not Imported
```bash
# In phpMyAdmin:
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create database "nexora_db" if not exists
3. Import the file: database_setup.sql
4. Verify tables: admin_users, properties, registrations
```

#### B. Wrong Database Credentials
**Check `config.php`:**
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'nexora_db');
define('DB_USER', 'root');     // Your MySQL username
define('DB_PASS', '');         // Your MySQL password
```

**XAMPP Default:**
- Username: `root`
- Password: `(empty)`
- Host: `localhost`

#### C. Session Issues
**Check PHP session settings:**
- Ensure `session.save_path` is writable
- Check browser cookies are enabled
- Try clearing browser cache

### Issue 2: Contact Form Not Submitting

**Symptoms:**
- Form submission shows loading but never completes
- No success/error message
- Data not saved in database

**Causes & Solutions:**

#### A. API Endpoint Not Accessible
**Check URL in JavaScript:**
```javascript
// In assets/js/script.js line 6:
const API_BASE_URL = 'api';  // Should be correct
```

**Test API directly:**
```bash
# Test with curl or visit:
http://localhost/nexora/api/register.php
```

#### B. JSON Parsing Error
**Check if JSON is being sent correctly:**
```javascript
// In submitContactForm function:
body: JSON.stringify({
    type: 'visitor',
    fullname: name,
    email: email,
    phone: phone,
    property_id: propertyId || '',
    message: message
})
```

#### C. Database Insert Error
**Check error logs:**
```php
// In config.php, ensure DEBUG is true:
define('DEBUG', true);
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

---

## Step-by-Step Fix Process

### Step 1: Verify XAMPP Services
1. Open XAMPP Control Panel
2. Start Apache service
3. Start MySQL service
4. Both should show "Running" in green

### Step 2: Setup Database
1. Open browser: `http://localhost/phpmyadmin`
2. Click "Databases" tab
3. Create database named: `nexora_db`
4. Select `nexora_db` database
5. Click "Import" tab
6. Choose file: `database_setup.sql`
7. Click "Go" button
8. Verify 3 tables were created

### Step 3: Test Configuration
1. Visit: `http://localhost/nexora/test_connection.php`
2. Look for green checkmarks ✅
3. Fix any red ✗ issues shown

### Step 4: Test API
1. Visit: `http://localhost/nexora/test_api.php`
2. Check API responses are successful
3. Verify JSON is valid

### Step 5: Test Frontend
1. Visit: `http://localhost/nexora`
2. Check if properties load
3. Try admin login: `admin/admin123`
4. Test contact form submission

---

## File Permissions Check

### Windows/XAMPP
```bash
# Check if directories are writable:
uploads/          - Should be writable
uploads/images/     - Should be writable  
uploads/videos/     - Should be writable
uploads/temp/       - Should be writable
```

**If not writable:**
1. Right-click folder → Properties
2. Security tab → Edit permissions
3. Add "Everyone" with "Full control"
4. Apply to all subfolders

---

## Browser Console Debugging

### Check for JavaScript Errors
1. Open NEXORA in browser
2. Press F12 (Developer Tools)
3. Click "Console" tab
4. Look for red error messages
5. Common errors:
   - `Failed to fetch` - API not reachable
   - `Unexpected token` - JSON parsing error
   - `404 Not Found` - Wrong API URL

### Check Network Requests
1. In Developer Tools → "Network" tab
2. Submit contact form
3. Look for `register.php` request
4. Check:
   - Status: Should be 200
   - Response: Should be JSON
   - Headers: Content-Type should be application/json

---

## Database Verification Queries

### Check Admin User
```sql
SELECT * FROM admin_users WHERE username = 'admin';
```

### Check Properties
```sql
SELECT COUNT(*) as total FROM properties;
SELECT * FROM properties LIMIT 3;
```

### Check Registrations
```sql
SELECT COUNT(*) as total FROM registrations;
SELECT * FROM registrations ORDER BY created_at DESC LIMIT 5;
```

---

## Emergency Fixes

### Quick Database Reset
```sql
-- Drop and recreate everything
DROP DATABASE IF EXISTS nexora_db;
CREATE DATABASE nexora_db;
-- Then import database_setup.sql again
```

### Config File Reset
```php
// Replace config.php database section with:
define('DB_HOST', 'localhost');
define('DB_NAME', 'nexora_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### API Test Script
Create `test_simple.php`:
```php
<?php
// Simple test
try {
    $pdo = new PDO('mysql:host=localhost;dbname=nexora_db', 'root', '');
    echo "Database connection: SUCCESS";
} catch (PDOException $e) {
    echo "Database connection: FAILED - " . $e->getMessage();
}
?>
```

---

## Contact Support

If issues persist:
1. Run `test_connection.php` and screenshot results
2. Run `test_api.php` and screenshot results  
3. Check browser console for errors
4. Verify XAMPP services are running
5. Check phpMyAdmin database exists

**Default Credentials:**
- Admin Username: `admin`
- Admin Password: `admin123`
- Database: `nexora_db`
- DB User: `root`
- DB Pass: `(empty)`
