# Security Documentation - Textile Haven

## Overview
This document outlines the comprehensive security measures implemented in the Textile Haven e-commerce application.

## 🔒 Security Features Implemented

### 1. **Input Validation & Sanitization**
- **Input Sanitization**: All user inputs are sanitized using `htmlspecialchars()` and `filter_var()`
- **Validation Rules**: Comprehensive validation for emails, numbers, strings, and file uploads
- **Length Limits**: Maximum length restrictions on all input fields
- **Type Checking**: Strict type validation for numeric inputs

### 2. **SQL Injection Prevention**
- **Prepared Statements**: All database queries use PDO prepared statements
- **Parameter Binding**: User inputs are bound as parameters, never concatenated
- **PDO Configuration**: `ATTR_EMULATE_PREPARES` set to false for native prepared statements

### 3. **Cross-Site Scripting (XSS) Protection**
- **Output Encoding**: All dynamic content is HTML-encoded using `htmlspecialchars()`
- **Content Security Policy**: Strict CSP headers prevent inline script execution
- **XSS Protection Headers**: Browser XSS protection enabled

### 4. **Cross-Site Request Forgery (CSRF) Protection**
- **CSRF Tokens**: All forms include cryptographically secure CSRF tokens
- **Token Validation**: Server-side validation of all form submissions
- **Token Regeneration**: Tokens are regenerated on login and periodically

### 5. **Session Security**
- **Secure Session Configuration**:
  - `session.cookie_httponly = 1` (prevents XSS access to cookies)
  - `session.cookie_secure = 0` (set to 1 in production with HTTPS)
  - `session.cookie_samesite = 'Strict'` (prevents CSRF)
  - `session.use_strict_mode = 1` (prevents session fixation)
- **Session Regeneration**: Session IDs regenerated every 5 minutes
- **Session Timeout**: Automatic logout after 1 hour of inactivity
- **Login Session**: Session ID regenerated on successful login

### 6. **Authentication & Authorization**
- **Password Hashing**: Uses Argon2id with high memory cost for secure hashing
- **Rate Limiting**: Maximum 5 login attempts per 5 minutes per IP/username
- **Admin Access Control**: Strict admin-only access to admin pages
- **Session Validation**: Continuous validation of user permissions

### 7. **File Upload Security**
- **File Type Validation**: Only allows specific image types (JPEG, PNG, GIF)
- **File Size Limits**: Maximum 2MB file size
- **Malicious Content Detection**: Scans for PHP code and executable content
- **Secure Filenames**: Sanitized filenames to prevent path traversal
- **Upload Directory**: Restricted to specific upload directory

### 8. **Security Headers**
```http
X-Frame-Options: DENY
X-Content-Type-Options: nosniff
X-XSS-Protection: 1; mode=block
Referrer-Policy: strict-origin-when-cross-origin
Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com; style-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com; img-src 'self' data: blob:; font-src 'self' https://cdn.tailwindcss.com; connect-src 'self'; frame-ancestors 'none';
```

### 9. **Security Logging**
- **Comprehensive Logging**: All security events are logged
- **Log Rotation**: Automatic log file size management
- **Event Types Logged**:
  - Failed login attempts
  - Unauthorized admin access
  - CSRF token violations
  - File upload violations
  - Session timeouts
  - Database errors

### 10. **Error Handling**
- **Generic Error Messages**: No sensitive information in error messages
- **Error Logging**: All errors logged for monitoring
- **Graceful Degradation**: Application continues to function on non-critical errors

## 🛡️ Admin Security

### Admin Access Control
- **Admin-Only Pages**: All admin pages require admin privileges
- **Session Validation**: Continuous validation of admin status
- **Automatic Redirect**: Non-admin users redirected to main site
- **Activity Logging**: All admin actions logged for audit trail

### Admin Interface Simplification
- **Removed "View Store"**: Admin users cannot access customer-facing pages
- **Focused Interface**: Admin interface only shows product management
- **Clean Navigation**: Simplified admin navigation

## 🔧 Configuration

### Security Settings (`config/security.php`)
```php
// Session settings
'session' => [
    'lifetime' => 3600, // 1 hour
    'regeneration_interval' => 300, // 5 minutes
    'secure_cookies' => false, // Set to true in production
    'http_only' => true,
    'same_site' => 'Strict'
],

// Rate limiting
'rate_limiting' => [
    'login_attempts' => 5,
    'login_time_window' => 300, // 5 minutes
],

// File upload settings
'file_upload' => [
    'max_size' => 2097152, // 2MB
    'allowed_types' => ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'],
],
```

## 🚀 Production Deployment Checklist

### Before Going Live:
1. **Enable HTTPS**: Set `secure_cookies` to true in security config
2. **Database Security**: Use strong database passwords
3. **File Permissions**: Set proper file permissions (755 for directories, 644 for files)
4. **Error Reporting**: Disable error display in production
5. **Log Monitoring**: Set up log monitoring and alerting
6. **Backup Strategy**: Implement regular database and file backups
7. **SSL Certificate**: Install valid SSL certificate
8. **Server Security**: Configure server-level security (firewall, etc.)

### Security Headers for Production:
```apache
# .htaccess or server config
Header always set X-Frame-Options DENY
Header always set X-Content-Type-Options nosniff
Header always set X-XSS-Protection "1; mode=block"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
Header always set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com; style-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com; img-src 'self' data: blob:; font-src 'self' https://cdn.tailwindcss.com; connect-src 'self'; frame-ancestors 'none';"
```

## 📊 Security Monitoring

### Log Files to Monitor:
- `logs/security.log` - Security events and violations
- `logs/error.log` - Application errors
- Server access logs
- Database query logs (if enabled)

### Key Metrics to Track:
- Failed login attempts
- Unauthorized access attempts
- CSRF token violations
- File upload violations
- Session timeouts
- Database connection errors

## 🔍 Security Testing

### Recommended Tests:
1. **SQL Injection Tests**: Try SQL injection in all input fields
2. **XSS Tests**: Test for XSS vulnerabilities in all output fields
3. **CSRF Tests**: Verify CSRF protection on all forms
4. **File Upload Tests**: Test with malicious files
5. **Authentication Tests**: Test admin access controls
6. **Session Tests**: Test session security and timeout
7. **Rate Limiting Tests**: Test login rate limiting

### Tools for Testing:
- OWASP ZAP (Zed Attack Proxy)
- Burp Suite
- SQLMap (for SQL injection testing)
- XSS Hunter

## 📞 Security Contact

For security issues or questions:
- Review the security logs in `logs/security.log`
- Check the security configuration in `config/security.php`
- Monitor the application for unusual activity

## 🔄 Security Updates

### Regular Maintenance:
1. **Keep Dependencies Updated**: Regularly update PHP and libraries
2. **Monitor Security Logs**: Review logs for suspicious activity
3. **Update Security Config**: Adjust settings based on threat landscape
4. **Backup Security**: Regular backups of security logs and configurations
5. **Penetration Testing**: Regular security assessments

---

**Note**: This security implementation follows OWASP Top 10 guidelines and industry best practices. Regular security audits and updates are recommended to maintain the highest level of protection. 