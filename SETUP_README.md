# SmartFarmer — Setup Guide

## 📁 File Structure (Place ALL files in same folder e.g. htdocs/smartfarmer/)

```
smartfarmer/
├── header.php              ← Shared header + navbar (mobile responsive)
├── footer.php              ← Shared footer
├── home.php                ← Homepage with hero, crop table, schemes
├── index.php               ← Smart Crop Advisor tool
├── blog.php                ← Community blog + discussion feed
├── contact.php             ← Contact form
├── login.php               ← Login page (username/email/phone)
├── register.php            ← Registration with password strength
├── logout.php              ← Session destroy & redirect
├── profile.php             ← User profile (edit, activity, posts, security)
├── forgot_password.php     ← OTP email password reset (3-step)
├── admin.php               ← Admin dashboard (users, moderation)
│
├── PHPMailer/              ← ⚠️ CREATE THIS FOLDER
│   ├── PHPMailer.php       ← (rename from PHPMailer.php upload)
│   ├── SMTP.php            ← (rename from SMTP.php upload)
│   └── Exception.php       ← (rename from Exception.php upload)
│
├── uploads/                ← ⚠️ CREATE THIS FOLDER (chmod 775)
│
├── users.txt               ← User data (auto-created)
├── comments.txt            ← Blog posts (auto-created)
├── logs.txt                ← Activity logs (auto-created)
└── blocked_users.txt       ← Blocked users list (auto-created)
```

## ⚙️ Setup Steps

### 1. XAMPP / Local Server
- Place entire folder in `C:/xampp/htdocs/smartfarmer/`
- Start Apache in XAMPP
- Visit: `http://localhost/smartfarmer/home.php`

### 2. PHPMailer Setup
Move the 3 PHP files into a `PHPMailer/` subfolder:
```
smartfarmer/PHPMailer/PHPMailer.php
smartfarmer/PHPMailer/SMTP.php
smartfarmer/PHPMailer/Exception.php
```

### 3. Gmail OTP Config (forgot_password.php)
Edit lines 17-18 in `forgot_password.php`:
```php
$mail->Username = 'your-gmail@gmail.com';
$mail->Password = 'xxxx xxxx xxxx xxxx';  // 16-digit App Password
```
To get App Password: Gmail → Settings → Security → 2-Step Verification → App Passwords

### 4. Admin Login
- Username: `admin`
- Password: `Admin@123`

### 5. Folder Permissions
```
chmod 775 uploads/
chmod 664 users.txt comments.txt logs.txt blocked_users.txt
```

## 🔑 Default Test User
```
Username: sai
Password: Sai@123
Email:    smedhara164@rku.ac.in
```
