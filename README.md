# Hospital Management System

A comprehensive PHP/MySQL-based hospital management platform designed for solo developers and small healthcare facilities.

## Features

- **👥 Patient Management**: Registration, medical history, appointments, and health records
- **🩺 Doctor/Staff Management**: Profiles, specializations, scheduling, and credentials
- **📅 Appointment System**: Booking, scheduling, reminders, and calendar management
- **💳 Billing & Payments**: Invoicing, payment tracking, and financial reporting
- **🔬 Lab/Diagnostics**: Test orders, result management, and tracking

## Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Server**: Apache (via XAMPP)
- **Frontend**: HTML/CSS/JavaScript
- **Architecture**: MVC (Model-View-Controller)

## Quick Start

### Prerequisites
- XAMPP installed and running
- MySQL/MariaDB service started
- PHP 7.4 or higher

### Installation

1. **Clone/Download** the project to `C:\xampp\htdocs\hospital`

2. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Click "Start" for Apache
   - Click "Start" for MySQL

3. **Initialize Database**
   ```bash
   # Open phpMyAdmin at http://localhost/phpmyadmin
   # Create database: hospital_db
   # Import: sql/schema.sql
   # (Optional) Import: sql/seed_data.sql for test data
   ```

4. **Configure Application**
   - Edit `config/config.php` with your database credentials
   - Default XAMPP: `root` user, no password

5. **Access Application**
   ```
   http://localhost/hospital
   ```

## Project Structure

See [`.github/copilot-instructions.md`](.github/copilot-instructions.md) for detailed structure and conventions.

```
hospital/
├── .github/copilot-instructions.md  ← AI Development Guide
├── config/                          ← Database & app config
├── src/
│   ├── controllers/                 ← Business logic
│   ├── models/                      ← Data access layer
│   ├── middleware/                  ← Auth, validation
│   ├── helpers/                     ← Utility functions
│   └── views/                       ← UI templates
├── public/                          ← Entry points
├── assets/                          ← CSS, JS, images
├── sql/                             ← Database schemas
├── tests/                           ← Unit & integration tests
└── README.md                        ← This file
```

## Development

### Creating a New Feature

1. **Database Schema** → Update `sql/schema.sql`
2. **Model** → Create class in `src/models/`
3. **Controller** → Add logic in `src/controllers/`
4. **View** → Build UI in `src/views/`
5. **Route** → Connect in `public/index.php`

### Code Style

- Follow **PSR-12** coding standards
- Use **PascalCase** for classes: `PatientController`
- Use **camelCase** for methods: `getPatientById()`
- Use **UPPER_SNAKE_CASE** for constants: `MAX_LOGIN_ATTEMPTS`

See `.github/copilot-instructions.md` for full conventions.

## Security

⚠️ **This is a healthcare application handling patient data (PHI)**

### Critical Security Measures
- ✅ All SQL queries use prepared statements (no string concatenation)
- ✅ Password hashing with `password_hash()` / `password_verify()`
- ✅ Role-based access control for all patient data
- ✅ Session security: `session_regenerate_id()` on login
- ✅ Input validation and sanitization on all forms
- ✅ HTTPS recommended for production

See `.github/copilot-instructions.md` → **Security & Healthcare Compliance** for details.

## Database

### Connection
```php
require_once 'config/database.php';
$db = new Database();
$result = $db->query('SELECT * FROM patient WHERE id = ?', [1]);
```

### Query Patterns
Always use prepared statements with bound parameters:
```php
// ✅ CORRECT
$db->query('SELECT * FROM patient WHERE email = ?', [$email]);

// ❌ WRONG - SQL Injection Risk
$db->query("SELECT * FROM patient WHERE email = '$email'");
```

### Reset Database
```bash
# MySQL CLI
mysql -u root hospital_db < sql/schema.sql
```

## Modules Overview

### Patient Management
- Registration and profile management
- Medical history tracking
- Appointment scheduling
- Health records and notes
- Emergency contact information

### Doctor/Staff Management
- Doctor profiles and specializations
- License and certification tracking
- Schedule availability
- Staff role assignments

### Appointment System
- Schedule appointments with doctors
- Automated reminders
- Cancellation and rescheduling
- Calendar views

### Billing & Payments
- Invoice generation
- Payment method tracking
- Payment status management
- Financial reporting

### Lab/Diagnostics
- Lab test ordering
- Result tracking
- Document attachment
- Test history

## Testing

```bash
# Add unit tests in tests/unit/
# Add integration tests in tests/integration/
# Run tests with your preferred PHP testing framework
```

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Can't access http://localhost/hospital | Ensure Apache is running in XAMPP |
| Database connection error | Check MySQL is running; verify credentials in `config/config.php` |
| 404 errors on routes | Check `.htaccess` for rewrite rules; verify Apache mod_rewrite enabled |
| Permission denied errors | Check file/folder permissions; ensure Apache user can read/write |
| Blank page | Enable PHP error displaying in `config/config.php` for debugging |

## Best Practices

- 📝 **Commit frequently** with clear commit messages
- 🔍 **Test thoroughly** before pushing changes
- 🔐 **Never commit passwords** or sensitive config
- 📚 **Document** complex functions and database changes
- ♻️ **DRY principle** - Don't Repeat Yourself
- 🚫 **Avoid N+1 queries** - Use JOINs efficiently

## AI Development Instructions

This workspace includes detailed AI development guidelines:

👉 **[`.github/copilot-instructions.md`](.github/copilot-instructions.md)** - Comprehensive guide for GitHub Copilot to assist development with:
- Project structure and standards
- Database schema conventions
- Code style guidelines
- Security best practices
- Development workflow
- Anti-patterns to avoid

## Support & Documentation

- [MySQL Documentation](https://dev.mysql.com/doc/)
- [PHP Documentation](https://www.php.net/docs.php)
- [Apache Documentation](https://httpd.apache.org/docs/)
- XAMPP: Open XAMPP Control Panel for local documentation

## License

[Add your license here]

## Author

Solo Developer - Hospital Management System Project

---

**Last Updated**: March 29, 2026
