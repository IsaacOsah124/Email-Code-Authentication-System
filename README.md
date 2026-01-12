# Email-Code-Authentication-System

# Email Verification Authentication System

A complete PHP-based authentication system with email verification using SMTP. Users can sign up, receive a 6-digit verification code via email, and login after verification.

## Features

- ✅ User registration with email validation
- ✅ 6-digit email verification codes
- ✅ SMTP email sending (Gmail configured)
- ✅ Secure password hashing
- ✅ Session-based authentication
- ✅ Responsive design
- ✅ Success/error message feedback
- ✅ Resend verification code functionality
- ✅ Protected dashboard
- ✅ Logout system

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer (for PHPMailer)
- XAMPP/WAMP/LAMP stack
- Gmail account (for SMTP)

## Installation

### 1. Clone or Download the Project
Place the files in your web server directory (e.g., `C:\xampp\htdocs\auth-system\`)

### 2. Install Dependencies
```bash
cd auth-system
composer require phpmailer/phpmailer
```

### 3. Database Setup
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `auth_system`
3. Run this SQL query:
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    verification_code VARCHAR(6),
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 4. Configuration
Edit `config.php` with your credentials:

```php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Your MySQL username
define('DB_PASS', '');              // Your MySQL password
define('DB_NAME', 'auth_system');

// Email configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'your-email@gmail.com');  // Your Gmail
define('SMTP_PASS', 'your-app-password');     // Gmail App Password
define('SMTP_SECURE', 'tls');
define('SMTP_PORT', 587);
```

### 5. Gmail Setup
For Gmail SMTP to work:

1. **Enable 2-Factor Authentication** on your Google account
2. **Generate an App Password**:
   - Go to Google Account → Security
   - Under "Signing in to Google", select "App passwords"
   - Generate a new app password for "Mail"
   - Use this 16-character password in `config.php`

3. **Alternatively, enable "Less secure app access"** (not recommended for security):
   - Go to: https://myaccount.google.com/lesssecureapps
   - Turn ON (if available)

## File Structure

```
auth-system/
├── config.php              # Configuration & database connection
├── signup.php             # User registration page
├── verify.php             # Email verification page
├── login.php              # User login page
├── dashboard.php          # Protected user dashboard
├── logout.php             # Logout script
├── resend.php             # Resend verification code
├── vendor/                # Composer dependencies (PHPMailer)
├── composer.json          # Composer configuration
└── README.md              # This file
```

## Usage

### 1. User Registration
1. Navigate to `http://localhost/auth-system/signup.php`
2. Enter email and password (minimum 6 characters)
3. Click "Sign Up"
4. Check email for verification code

### 2. Email Verification
1. After registration, you'll be redirected to verification page
2. Enter the 6-digit code from your email
3. Click "Verify Account"
4. Success message will show before redirecting to login

### 3. User Login
1. Go to `http://localhost/auth-system/login.php`
2. Enter verified email and password
3. Click "Login"
4. Success message will show before redirecting to dashboard

### 4. Resend Verification Code
If you didn't receive the code or it expired:
1. Go to `http://localhost/auth-system/resend.php`
2. Click "Send New Verification Code"
3. Check email for new code

## Troubleshooting

### Common Issues

#### 1. PHPMailer Not Found
**Error:** `Class 'PHPMailer\PHPMailer\PHPMailer' not found`
**Solution:** Run `composer install` in the project directory

#### 2. SMTP Connection Failed
**Error:** `SMTP Error: Could not connect to SMTP host`
**Solutions:**
- Check if Gmail credentials are correct
- Ensure App Password is generated properly
- Try enabling "Less secure app access"
- Check if your firewall allows port 587

#### 3. Email Not Received
**Check:**
- Spam/Junk folder
- Email address is correct
- Gmail hasn't blocked the login attempt
- SMTP settings in `config.php`

#### 4. Database Connection Error
**Check:**
- MySQL server is running
- Database credentials in `config.php`
- Database `auth_system` exists

### Debug Mode
To debug email sending, add this to `config.php` after line 45:
```php
$mail->SMTPDebug = 2; // Enable verbose debug output
```

## Security Notes

⚠️ **Important Security Considerations:**

1. **Never commit sensitive data** to version control
2. Use environment variables for credentials in production
3. Implement HTTPS in production
4. Add CSRF protection tokens
5. Implement rate limiting for login attempts
6. Use prepared statements (already implemented)
7. Store passwords with `password_hash()` (already implemented)

## Customization

### Changing Email Template
Edit the HTML in `sendVerificationEmail()` function in `config.php`:

```php
$mail->Body = "
    <h2>Custom Email Title</h2>
    <p>Your code: <strong>$code</strong></p>
    <!-- Custom content here -->
";
```

### Changing SMTP Provider
Update these lines in `config.php`:
```php
define('SMTP_HOST', 'smtp.your-provider.com');
define('SMTP_PORT', 465); // SSL port
define('SMTP_SECURE', 'ssl'); // Change to ssl if needed
```

### Adding More User Fields
1. Add columns to `users` table
2. Update `signup.php` form
3. Modify the INSERT query in `signup.php`
4. Update dashboard to show new fields

## API Reference (if applicable)

### Session Variables Used
- `$_SESSION['temp_email']` - Stores email during verification
- `$_SESSION['user_id']` - Authenticated user ID
- `$_SESSION['user_email']` - Authenticated user email
- `$_SESSION['verification_success']` - Verification success message
- `$_SESSION['login_success']` - Login success message

### Database Schema
```sql
users
├── id (INT, PRIMARY KEY, AUTO_INCREMENT)
├── email (VARCHAR 255, UNIQUE, NOT NULL)
├── password (VARCHAR 255, NOT NULL)
├── verification_code (VARCHAR 6)
├── is_verified (BOOLEAN, DEFAULT FALSE)
└── created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
```

## Development

### Adding New Features
1. **Password Reset:**
   - Add `password_reset_token` and `reset_expires` columns
   - Create `forgot-password.php` and `reset-password.php`
   - Send password reset email

2. **Remember Me:**
   - Implement secure cookies with tokens
   - Add `remember_token` column to users table

3. **Profile Management:**
   - Create `profile.php` for editing user info
   - Add profile picture upload

### Testing
1. **Manual Testing:**
   - Test registration with valid/invalid emails
   - Test verification with correct/wrong codes
   - Test login with verified/unverified accounts
   - Test session timeout

2. **Automated Testing (Optional):**
   ```bash
   # Install PHPUnit
   composer require --dev phpunit/phpunit
   ```

## License

This project is open source and available under the MIT License.

## Support

For issues and questions:
1. Check the Troubleshooting section above
2. Verify all requirements are met
3. Check PHP error logs in XAMPP
4. Enable PHP error reporting:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```

## Credits

- **PHPMailer** for email functionality
- **Bootstrap-inspired** CSS for styling
- **PHP** for server-side processing
- **MySQL** for data storage

---

**Note:** This is a development system. For production use, implement additional security measures and follow best practices for web application security.
