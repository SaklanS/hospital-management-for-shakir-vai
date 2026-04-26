# Hospital Management System - Copilot Instructions

## Project Overview

A PHP/MySQL-based hospital management system built on XAMPP (Apache, MySQL). Core modules include:
- Patient Management (registration, medical history)
- Doctor/Staff Management (profiles, credentials, scheduling)
- Appointment System (booking, scheduling, reminders)
- Billing & Payments (invoicing, payment tracking)
- Lab/Diagnostics (test orders, results management)

**Development Environment**: Solo developer, local XAMPP setup

---

## Development Environment & Setup

### Prerequisites
- XAMPP (Apache + MySQL)
- PHP 7.4+ (adjust versions in XAMPP control panel)
- MySQL/MariaDB running on localhost:3306
- Text editor/IDE: VS Code recommended

### Local Development
1. **Start XAMPP services**: Open XAMPP Control Panel, start Apache and MySQL
2. **Project location**: `C:\xampp\htdocs\hospital`
3. **Access application**: http://localhost/hospital/ (adjust based on folder structure)
4. **Database**: Connect to `localhost:3306` with default XAMPP credentials (root, no password)

### Initial Database Setup
```sql
-- Create primary database
CREATE DATABASE hospital_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Core tables follow this pattern:
-- - id (INT, PRIMARY KEY, AUTO_INCREMENT)
-- - created_at/updated_at (TIMESTAMP)
-- - Soft deletes where applicable
```

---

## Project Structure

Use this directory layout:

```
hospital/
├── .github/
│   └── copilot-instructions.md (this file)
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── config/
│   ├── config.php (database credentials, settings)
│   ├── database.php (DB connection)
│   └── constants.php
├── public/
│   ├── index.php (entry point)
│   ├── login.php
│   └── dashboard.php
├── src/
│   ├── controllers/
│   │   ├── PatientController.php
│   │   ├── DoctorController.php
│   │   ├── AppointmentController.php
│   │   ├── BillingController.php
│   │   └── LabController.php
│   ├── models/
│   │   ├── Patient.php
│   │   ├── Doctor.php
│   │   ├── Appointment.php
│   │   ├── Billing.php
│   │   └── Lab.php
│   ├── middleware/
│   │   ├── AuthMiddleware.php
│   │   └── ValidationMiddleware.php
│   ├── helpers/
│   │   ├── Database.php (wrapper for PDO)
│   │   ├── Auth.php
│   │   └── Utils.php
│   └── views/
│       ├── layouts/
│       ├── patients/
│       ├── doctors/
│       ├── appointments/
│       ├── billing/
│       └── lab/
├── sql/
│   ├── schema.sql (all table definitions)
│   ├── seed_data.sql (test data)
│   └── migrations/ (for future use)
├── tests/
│   ├── unit/
│   └── integration/
├── .gitignore
├── README.md
└── Mim Project Proposal.pdf
```

---

## Database Schema & Conventions

### Table Naming
- Use **singular nouns** with underscores: `patient`, `doctor`, `appointment`, `billing`, `lab_test`
- Not: `patients`, `doctorProfile`, etc.

### Column Naming
- **Primary Key**: `id` (INT, AUTO_INCREMENT)
- **Foreign Keys**: `{entity}_id` (e.g., `patient_id`, `doctor_id`)
- **Timestamps**: `created_at`, `updated_at` (TIMESTAMP DEFAULT CURRENT_TIMESTAMP)
- **Soft deletes**: `deleted_at` (TIMESTAMP NULL) for non-permanent deletions

### Core Tables Structure

**Patient Table**
```sql
CREATE TABLE patient (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  date_of_birth DATE,
  gender ENUM('M', 'F', 'Other'),
  phone VARCHAR(20),
  address TEXT,
  city VARCHAR(100),
  state VARCHAR(100),
  postal_code VARCHAR(20),
  medical_history LONGTEXT,
  allergies TEXT,
  emergency_contact VARCHAR(255),
  emergency_phone VARCHAR(20),
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at TIMESTAMP NULL
);
```

**Doctor Table**
```sql
CREATE TABLE doctor (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  specialization VARCHAR(255),
  license_number VARCHAR(100) UNIQUE,
  phone VARCHAR(20),
  qualification TEXT,
  available_from TIME,
  available_to TIME,
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Appointment Table**
```sql
CREATE TABLE appointment (
  id INT PRIMARY KEY AUTO_INCREMENT,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  appointment_date DATETIME NOT NULL,
  reason_for_visit TEXT,
  status ENUM('scheduled', 'completed', 'cancelled', 'no-show') DEFAULT 'scheduled',
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES patient(id) ON DELETE CASCADE,
  FOREIGN KEY (doctor_id) REFERENCES doctor(id) ON DELETE RESTRICT
);
```

**Billing Table**
```sql
CREATE TABLE billing (
  id INT PRIMARY KEY AUTO_INCREMENT,
  patient_id INT NOT NULL,
  appointment_id INT,
  amount DECIMAL(10, 2) NOT NULL,
  description TEXT,
  payment_status ENUM('pending', 'paid', 'partial', 'cancelled') DEFAULT 'pending',
  payment_method ENUM('cash', 'card', 'check', 'insurance') DEFAULT 'cash',
  paid_date DATE,
  due_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES patient(id) ON DELETE CASCADE,
  FOREIGN KEY (appointment_id) REFERENCES appointment(id) ON DELETE SET NULL
);
```

**Lab Test Table**
```sql
CREATE TABLE lab_test (
  id INT PRIMARY KEY AUTO_INCREMENT,
  patient_id INT NOT NULL,
  doctor_id INT,
  test_name VARCHAR(255) NOT NULL,
  test_date DATE NOT NULL,
  result LONGTEXT,
  result_status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
  lab_reference VARCHAR(100),
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES patient(id) ON DELETE CASCADE,
  FOREIGN KEY (doctor_id) REFERENCES doctor(id) ON DELETE SET NULL
);
```

---

## Code Conventions

### PHP Coding Standards
- **PSR-12** compliant code style (PSR-4 for namespaces)
- Classes: `PascalCase` (e.g., `PatientController`)
- Functions/methods: `camelCase` (e.g., `getPatientById()`)
- Constants: `UPPER_SNAKE_CASE` (e.g., `MAX_LOGIN_ATTEMPTS`)
- Properties: `camelCase`

### Controller Pattern
```php
<?php
namespace App\Controllers;

class PatientController {
    private $database;
    
    public function __construct($db) {
        $this->database = $db;
    }
    
    public function getAll() {
        // List all patients
    }
    
    public function getById($id) {
        // Get single patient with validation
    }
    
    public function create($data) {
        // Validate input, create patient
    }
    
    public function update($id, $data) {
        // Validate and update
    }
    
    public function delete($id) {
        // Soft delete
    }
}
```

### Model Pattern
```php
<?php
namespace App\Models;

class Patient {
    private $database;
    
    public function __construct($db) {
        $this->database = $db;
    }
    
    public function findById($id) {
        // Database query
    }
    
    public function save($data) {
        // Insert or update
    }
}
```

### Database Helper
```php
<?php
// config/database.php
class Database {
    private $pdo;
    
    public function __construct() {
        $dsn = 'mysql:host=localhost;dbname=hospital_db;charset=utf8mb4';
        $this->pdo = new PDO($dsn, 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }
    
    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
```

---

## Security & Healthcare Compliance

### Critical: HIPAA Considerations
- **Patient Privacy**: All patient data is Protected Health Information (PHI). Treat as sensitive.
- **Access Control**: Implement role-based access (patient, doctor, admin, staff)
- **Audit Logging**: Log all patient data access for compliance
- **Data Encryption**: Hash passwords with `password_hash()` and `password_verify()`
- **Default**: Deny access, then explicitly grant via roles

### Authentication & Authorization
```php
// Implement in AuthMiddleware
public function authenticate() {
    // Session or token-based authentication
    if (!isset($_SESSION['user_id'])) {
        redirect('/login');
    }
}

public function authorize($requiredRole) {
    // Role-based authorization
    if ($_SESSION['user_role'] !== $requiredRole) {
        http_response_code(403);
        exit('Unauthorized');
    }
}
```

### Input Validation & SQL Injection Prevention
- **Always use prepared statements** with bound parameters
- Validate and sanitize all user inputs
- Use `filter_var()` for email, integers, etc.

### Best Practices
- Store passwords: `password_hash($password, PASSWORD_BCRYPT)`
- Verify passwords: `password_verify($input, $hash)`
- Session security: `session_regenerate_id()` after login
- HTTPS only in production
- No sensitive data in URLs (use POST + sessions)

---

## API Conventions (if building REST endpoints)

### Response Format
```json
{
  "success": true,
  "status_code": 200,
  "message": "Operation successful",
  "data": { "id": 1, "name": "John" },
  "errors": null
}
```

### HTTP Methods
- `GET /patients` - List all
- `GET /patients/{id}` - Get single
- `POST /patients` - Create
- `PUT /patients/{id}` - Update
- `DELETE /patients/{id}` - Delete

### Status Codes
- `200 OK` - Success
- `201 Created` - Resource created
- `400 Bad Request` - Invalid input
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Insufficient permissions
- `404 Not Found` - Resource not found
- `500 Internal Server Error` - Server error

---

## Development Workflow

### For New Features
1. **Plan**: Understand requirements from proposal
2. **Database**: Create/update schema in `sql/schema.sql`
3. **Model**: Build data access layer in `src/models/`
4. **Controller**: Implement business logic in `src/controllers/`
5. **View**: Create UI in `src/views/`
6. **Test**: Add tests in `tests/`
7. **Security**: Audit input validation and permissions

### Testing Locally
- Use XAMPP's MySQL admin (phpMyAdmin at http://localhost/phpmyadmin)
- Add test data to `sql/seed_data.sql`
- Test each controller method directly or via views

### Version Control
- Commit frequently with clear messages
- Branch naming: `feature/module-name`, `bugfix/issue-name`
- Never commit database passwords or `.env` files (use `.gitignore`)

---

## Performance & Optimization Notes

- **Indexing**: Add indexes on frequently queried columns (`email`, `patient_id`, `doctor_id`)
- **N+1 Queries**: Avoid in loops; use JOINs when possible
- **Caching**: Cache frequently accessed data (doctor list, etc.)
- **Pagination**: Implement for large result sets (patients, appointments)

---

## Useful Commands & Maintenance

### Access Database
```bash
# MySQL CLI
mysql -u root -p hospital_db

# or use phpMyAdmin
# http://localhost/phpmyadmin
```

### Reset Local Database
```sql
DROP DATABASE hospital_db;
CREATE DATABASE hospital_db DEFAULT CHARACTER SET utf8mb4;
-- Run sql/schema.sql and sql/seed_data.sql
```

### File Permissions (if needed)
- Ensure `config/` files are readable by Apache
- Ensure temporary directories are writable

---

## Quick Reference

| Task | Command/Location |
|------|------------------|
| Start dev | Open XAMPP → Start Apache & MySQL → http://localhost/hospital |
| Database setup | Run `sql/schema.sql` in phpMyAdmin |
| Add feature | Create file in `src/controllers/`, `src/models/`, `src/views/` |
| Database query | Use `Database::query()` with prepared statements |
| User authentication | Check `AuthMiddleware` and session handling |
| Patient data access | Verify role-based authorization in controller |
| Add database table | Update `sql/schema.sql`, then run migration |

---

## Anti-Patterns to Avoid

❌ **Don't**:
- Execute raw SQL with string concatenation (`"SELECT * FROM patient WHERE id = " . $_GET['id']`)
- Store sensitive data in URL parameters
- Access `$_GET`/`$_POST` directly without validation
- Use weak password hashing (MD5, SHA1)
- Leave patient data unencrypted in logs
- Hardcode database credentials in PHP files
- Role checks scattered throughout code (centralize in middleware)

✅ **Do**:
- Use `Database::query($sql, $params)` with bound parameters
- Validate/sanitize all input first
- Use established auth patterns (sessions, tokens)
- Use `password_hash()`/`password_verify()`
- Mask sensitive data in logs
- Store credentials in `config/config.php` with `.gitignore`
- Implement middleware for centralized authorization

---

## Next Steps

1. **Set up project structure** - Create directories and core files
2. **Create database schema** - Run `sql/schema.sql` to initialize tables
3. **Build authentication** - Implement login/registration for patients and doctors
4. **Implement Patient CRUD** - Start with patient management module
5. **Add Doctor Management** - Doctor profiles and scheduling
6. **Build Appointment System** - Core feature for hospital operations
7. **Add Billing Module** - Payment tracking and invoicing
8. **Implement Lab System** - Test order and result management

---

**Last Updated**: March 2026  
**Project**: Hospital Management System (XAMPP/PHP/MySQL)  
**Maintainer**: Solo Developer
