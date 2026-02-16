# NEXORA Backend - Installation & Setup Guide

## Overview
This is the complete backend system for the NEXORA Real Estate & Decoration platform. It provides secure admin authentication, property management, registration handling, and API endpoints.

## Features
- 🔐 Secure admin authentication with bcrypt password hashing
- 🏠 Property management (CRUD operations)
- 📝 Registration handling and management
- 📊 Dashboard with statistics and analytics
- 📁 File upload system for images and videos
- 🔌 RESTful API endpoints
- 🛡️ SQL injection protection with prepared statements
- ✅ Input validation and sanitization
- 📧 Email notification system (placeholder)

## Database Setup

### 1. Import Database Schema
```bash
mysql -u root -p < database_setup.sql
```

### 2. Update Database Credentials
Edit `config.php` and update these lines:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'nexora_db');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### 3. Default Admin Account
- **Username:** admin
- **Password:** admin123

⚠️ **Important:** Change the default admin password after first login!

## Directory Structure
```
nexora/
├── admin/
│   ├── login.php          # Admin login page
│   ├── dashboard.php      # Admin dashboard
│   ├── logout.php         # Logout handler
│   └── manage_properties.php # Property management
├── api/
│   ├── get_properties.php  # Get properties API
│   ├── register.php        # Registration API
│   └── get_registrations.php # Admin registrations API
├── uploads/
│   ├── images/            # Uploaded images
│   ├── videos/            # Uploaded videos
│   └── temp/              # Temporary files
├── config.php             # Configuration file
├── functions.php          # Reusable functions
└── database_setup.sql     # Database schema
```

## File Permissions
Ensure the following directories are writable:
```bash
chmod 755 uploads/
chmod 755 uploads/images/
chmod 755 uploads/videos/
chmod 755 uploads/temp/
```

## API Endpoints

### Get Properties
```
GET /api/get_properties.php
```

**Parameters:**
- `type` (optional): Filter by property type (sale, rent, decoration)
- `id` (optional): Get specific property by ID
- `limit` (optional): Limit number of results
- `offset` (optional): Offset for pagination

**Examples:**
```bash
# Get all properties
curl "http://localhost/nexora/api/get_properties.php"

# Get properties by type
curl "http://localhost/nexora/api/get_properties.php?type=sale"

# Get specific property
curl "http://localhost/nexora/api/get_properties.php?id=1"

# Get with pagination
curl "http://localhost/nexora/api/get_properties.php?limit=5&offset=0"
```

### Submit Registration
```
POST /api/register.php
```

**Request Body:**
```json
{
    "type": "visitor",
    "fullname": "John Doe",
    "email": "john@example.com",
    "phone": "+1234567890",
    "property_id": "1",
    "message": "Interested in this property"
}
```

### Get Registrations (Admin Only)
```
GET /api/get_registrations.php
```

**Parameters:**
- `status` (optional): Filter by status (pending, contacted, completed)
- `property_id` (optional): Filter by property ID
- `date_from` (optional): Filter by date (Y-m-d format)
- `date_to` (optional): Filter by date (Y-m-d format)
- `limit` (optional): Limit number of results
- `offset` (optional): Offset for pagination

**Headers:**
- Session authentication required (admin must be logged in)

## Security Features

### 1. Authentication
- Bcrypt password hashing
- Session-based authentication
- Login attempt limiting
- Session expiration
- CSRF protection

### 2. Input Validation
- All inputs are sanitized and validated
- SQL injection protection with prepared statements
- File upload validation
- Email format validation
- Phone number validation

### 3. File Upload Security
- File type validation
- File size limits (10MB)
- Secure file naming with unique IDs
- Restricted directory access with .htaccess

### 4. API Security
- CORS headers configured
- Method validation
- Rate limiting for registrations
- Admin-only endpoints

## Configuration Options

### In `config.php`:

```php
// Security
define('HASH_COST', 12);              // bcrypt cost factor
define('SESSION_LIFETIME', 3600);      // 1 hour session
define('MAX_LOGIN_ATTEMPTS', 5);      // Max login attempts
define('LOGIN_LOCKOUT_TIME', 900);    // 15 minutes lockout

// File Upload
define('MAX_FILE_SIZE', 10485760);    // 10MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_VIDEO_TYPES', ['mp4', 'avi', 'mov', 'wmv', 'flv']);

// Email (configure for actual use)
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
```

## Admin Dashboard Features

### Dashboard Overview
- Total registrations count
- Registrations by status
- Properties by type
- Recent registrations list

### Registration Management
- View all registrations
- Filter by status and property
- Update registration status
- Delete registrations
- View registration details

### Property Management
- Add new properties
- Edit existing properties
- Delete properties
- Upload multiple images/videos
- File preview and management

## Error Handling

### Database Errors
- All database errors are logged
- User-friendly error messages
- Graceful error handling

### API Errors
- Standardized JSON error responses
- Proper HTTP status codes
- Detailed error logging

### File Upload Errors
- File type validation
- Size limit enforcement
- Upload failure handling

## Frontend Integration

### JavaScript Integration
```javascript
// Get properties
fetch('/api/get_properties.php?type=sale')
    .then(response => response.json())
    .then(data => {
        console.log(data.properties);
    });

// Submit registration
fetch('/api/register.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify({
        fullname: 'John Doe',
        email: 'john@example.com',
        phone: '+1234567890',
        property_id: '1',
        message: 'Interested in this property'
    })
})
.then(response => response.json())
.then(data => {
    console.log(data);
});
```

## Production Deployment

### 1. Security Checklist
- [ ] Change default admin password
- [ ] Update database credentials
- [ ] Set DEBUG to false in config.php
- [ ] Configure HTTPS
- [ ] Set proper file permissions
- [ ] Configure email settings
- [ ] Set up regular backups

### 2. Performance Optimization
- [ ] Enable database indexing
- [ ] Configure caching headers
- [ ] Optimize image sizes
- [ ] Monitor server resources

### 3. Monitoring
- [ ] Set up error logging
- [ ] Monitor database performance
- [ ] Track API usage
- [ ] Set up alerts for errors

## Troubleshooting

### Common Issues

#### 1. Database Connection Failed
- Check database credentials in config.php
- Ensure MySQL server is running
- Verify database exists

#### 2. File Upload Not Working
- Check directory permissions
- Verify upload directory exists
- Check file size limits

#### 3. Admin Login Not Working
- Clear browser cookies
- Check session settings
- Verify password hash

#### 4. API Not Responding
- Check CORS headers
- Verify endpoint URLs
- Check error logs

### Debug Mode
Set `DEBUG` to `true` in `config.php` to see detailed error messages during development.

## Support

For issues and questions:
1. Check error logs
2. Verify configuration
3. Test with sample data
4. Review this documentation

---

**Version:** 1.0.0  
**Last Updated:** 2024  
**PHP Version:** 8+  
**MySQL Version:** 5.7+
