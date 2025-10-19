# PHP Login & Registration System

A simple and modern login and registration system built with PHP, MySQL, and vanilla JavaScript.

## 📋 Features

- User registration with validation
- Secure login system
- Password hashing with BCRYPT
- SQL injection protection using prepared statements
- Real-time form validation
- Responsive design
- Modern UI with gradient backgrounds
- Session management

## 🛠️ Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Font**: Google Fonts (Inter)

## 📦 Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Laragon (recommended) or XAMPP/WAMP/MAMP for local development

### Setup Steps

1. **Clone or download the project**
   ```bash
   git clone <repository-url>
   cd login-registration-system
   ```

2. **Create the database**
   ```sql
   CREATE DATABASE db_login_register;
   USE db_login_register;

   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(100) NOT NULL,
       email VARCHAR(100) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```

3. **Configure database connection**

   Edit `config.php` with your database credentials:
   ```php
   <?php
   $host = "127.0.0.1";
   $user = "root";
   $pass = "your_password";
   $db = "db_login_register";
   $conn = new mysqli($host, $user, $pass, $db);
   if ($conn->connect_error) {
       die("Connection failed: " . $conn->connect_error);
   }
   ```

4. **Place files in web server directory**
    - For XAMPP: `C:\xampp\htdocs\your-project\`
    - For WAMP: `C:\wamp64\www\your-project\`
    - For MAMP: `/Applications/MAMP/htdocs/your-project/`

5. **Start your web server**
    - Start Apache and MySQL from your control panel

6. **Access the application**
   ```
   http://localhost/your-project/register.php
   ```

## 📁 Project Structure

```
project/
│
├── config.php          # Database configuration
├── login.php           # Login page and logic
├── register.php        # Registration page and logic
└── README.md          # Project documentation
```

## 🔐 Security Features

### Current Implementation

✅ Password hashing with BCRYPT
✅ SQL injection protection (prepared statements)
✅ Password verification
✅ Basic input validation

### ⚠️ Known Security Limitations

This is a basic implementation for learning purposes. For production use, consider adding:

- CSRF token protection
- Rate limiting on login attempts
- Email verification
- Password reset functionality
- Session security enhancements
- Input sanitization improvements
- HTTPS enforcement
- Security headers
- Account lockout after failed attempts
- Password strength requirements (server-side)

## 🎨 UI Features

- Clean, modern interface
- Gradient purple background
- Smooth transitions and hover effects
- Responsive design for mobile devices
- Real-time form validation
- User-friendly error messages

## 📝 Usage

### Registration

1. Navigate to `register.php`
2. Fill in:
    - Name (minimum 2 characters)
    - Email (valid email format)
    - Password (minimum 8 characters)
3. Click "Register"
4. You'll be redirected to login page on success

### Login

1. Navigate to `login.php`
2. Enter your registered email and password
3. Click "Login"
4. Session will be created on successful login

## 🐛 Known Issues

- Login redirects to `register.php` instead of a dashboard (needs update)
- No "Remember Me" functionality
- No password recovery option
- Error messages reveal whether email exists (information disclosure)

## 🔄 Future Enhancements

- [ ] Add dashboard page
- [ ] Implement logout functionality
- [ ] Add profile management
- [ ] Email verification system
- [ ] Password reset feature
- [ ] Remember me functionality
- [ ] Admin panel
- [ ] User roles and permissions
- [ ] Activity logging
- [ ] Two-factor authentication

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## ⚠️ Disclaimer

This is a learning project and should not be used in production without significant security enhancements. Always follow security best practices when handling user authentication and sensitive data.

## 📧 Support

For issues or questions, please open an issue in the repository.

## 🙏 Acknowledgments

- Design inspired by modern web design trends
- Inter font family by Google Fonts
- PHP community for best practices documentation

---

**Note**: Always ensure you're using HTTPS in production and follow OWASP security guidelines for web applications.