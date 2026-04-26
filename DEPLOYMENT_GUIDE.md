# 🏥 Hospital Management System - Deployment & Setup Guide

## Quick Start

### Prerequisites
- XAMPP (with Apache and MySQL)
- PHP 7.4 or higher
- Windows OS

### Installation Steps

#### 1. Start XAMPP Services
```
1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Click "Start" next to MySQL
4. Wait for both to show as running
```

#### 2. Access the Application

- **Main Application**: http://localhost/hospital/
- **Database Seeding**: http://localhost/hospital/seed_database.php
- **Run Tests**: http://localhost/hospital/test_comprehensive.php
- **Verify System**: http://localhost/hospital/verify.php

#### 3. Database Setup

The database is automatically created and populated with dummy data.

**Database Name**: `hospital`  
**Host**: `localhost`  
**User**: `root`  
**Password**: (empty)

#### 4. Test Login Credentials

##### Patient Account
- **Email**: patient1@hospital.com
- **Password**: password123

##### Doctor Account
- **Email**: dr.ahmed@hospital.com
- **Password**: password123

---

## Project Structure

```
hospital/
├── config/                  # Configuration files
│   ├── config.php          # Main configuration
├── public/                 # Public entry point
│   └── index.php           # Main router
├── src/
│   ├── controllers/        # Business logic
│   ├── models/            # Database operations
│   ├── helpers/           # Utility classes
│   ├── middleware/        # Middleware components
│   └── views/             # UI templates
├── sql/                   # Database schema
│   └── schema.sql
├── assets/
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   └── images/
├── seed_database.php     # Database seeding script
├── test_comprehensive.php # Full test suite
└── verify.php           # System verification
```

---

## Database Schema Overview

### Tables

1. **patient** - Patient records and profiles
2. **doctor** - Doctor information and specializations
3. **appointment** - Appointment scheduling
4. **billing** - Invoice and payment tracking
5. **lab_test** - Lab test orders and results
6. **audit_log** - Activity logging

### Sample Data Included

- **5 Patients** with complete profiles
- **5 Doctors** with specializations
- **6 Appointments** (scheduled and completed)
- **5 Billing Records** with various payment statuses
- **5 Lab Tests** with results

---

## Features

### 👥 Patient Management
- Create, Read, Update, Delete patient profiles
- Track medical history and allergies
- Emergency contact information
- Search and filter capabilities
- Appointment scheduling

### 🩺 Doctor Management
- Doctor registration and profiles
- Specialization tracking
- License number management
- Availability scheduling
- Search by specialization

### 📅 Appointment System
- Schedule appointments
- Track appointment status (scheduled, completed, cancelled, no-show)
- View doctor availability
- Appointment notes and follow-ups

### 💳 Billing System
- Invoice generation
- Payment status tracking (pending, paid, partial, cancelled)
- Payment method recording
- Due date management
- Revenue reports

### 🧪 Lab System
- Lab test ordering
- Test result management
- Status tracking (pending, completed, cancelled)
- Lab reference numbering
- Result documentation

---

## Testing

### Run Full Test Suite
```
Access: http://localhost/hospital/test_comprehensive.php
```

This tests:
- Database connection
- All tables exist
- Data retrieval from all models
- CRUD operations
- Data integrity
- Password hashing
- Foreign key relationships

### Database Seeding
```
Access: http://localhost/hospital/seed_database.php
```

This populates the database with sample data:
- 5 test patients
- 5 test doctors
- 6 appointments
- 5 billing records
- 5 lab tests

### System Verification
```
Access: http://localhost/hospital/verify.php
```

Checks:
- All required files exist
- Database connectivity
- All tables created
- System readiness

---

## Configuration

### Main Settings
File: `config/config.php`

```php
// Database
DB_HOST: localhost
DB_PORT: 3306
DB_NAME: hospital
DB_USER: root
DB_PASSWORD: (empty)

// Application
APP_NAME: Hospital Management System
APP_VERSION: 1.0.0
APP_ENV: development
APP_DEBUG: true
```

### Adjust for Production

1. Set `APP_ENV` to `production`
2. Set `APP_DEBUG` to `false`
3. Use proper database credentials
4. Update `BASE_URL` if hosting on different domain
5. Enable HTTPS

---

## Common Tasks

### Reseed Database
```
1. Access http://localhost/hospital/seed_database.php
2. Script will clear and repopulate with fresh data
3. Login credentials remain: patient1@hospital.com / password123
```

### Add New Test Patient
```
1. Login with patient account
2. Go to Patients → New Patient
3. Fill form and submit
4. Patient added to database
```

### Add New Doctor
```
1. Login with admin/doctor account
2. Go to Doctors → New Doctor
3. Fill specialization and credentials
4. Doctor available for appointment assignment
```

### Check Audit Logs
```
Database table: audit_log
Tracks: User actions, IP addresses, timestamps
```

---

## Troubleshooting

### Database Connection Failed
1. Verify MySQL is running in XAMPP
2. Check database credentials in config.php
3. Run: http://localhost/hospital/verify.php

### Tables Not Found
1. Run http://localhost/hospital/seed_database.php
2. This creates schema and populates data

### Login Not Working
1. Verify credentials: patient1@hospital.com / password123
2. Check User Type dropdown (Patient or Doctor)
3. Ensure session is not expired

### Views Not Loading
1. Verify `VIEWS_PATH` in config.php
2. Check file permissions on view files
3. Run verification script

---

## Security Notes

- All passwords are hashed with BCrypt
- Session-based authentication
- Prepared statements prevent SQL injection
- Input validation on all forms
- Role-based access control

### For Production Deployment
1. Implement HTTPS
2. Use environment variables for credentials
3. Add rate limiting
4. Enable error logging
5. Implement CSRF token validation
6. Regular security audits

---

## API Endpoints

### Patients
- `GET /hospital/?page=patients` - List all
- `GET /hospital/?page=patients&action=create` - Create form
- `POST /hospital/?page=patients&action=store` - Store new
- `GET /hospital/?page=patients&action=view&id=X` - View details
- `GET /hospital/?page=patients&action=edit&id=X` - Edit form
- `POST /hospital/?page=patients&action=update&id=X` - Update
- `GET /hospital/?page=patients&action=delete&id=X` - Delete

### Doctors
- `GET /hospital/?page=doctors` - List all
- `GET /hospital/?page=doctors&action=create` - Create form
- `POST /hospital/?page=doctors&action=store` - Store new
- `GET /hospital/?page=doctors&action=view&id=X` - View details

### Appointments
- `GET /hospital/?page=appointments` - List all
- `GET /hospital/?page=appointments&action=create` - Create form
- `POST /hospital/?page=appointments&action=store` - Store new

### Billing
- `GET /hospital/?page=billing` - List invoices
- `GET /hospital/?page=billing&action=view&id=X` - View invoice

### Lab
- `GET /hospital/?page=lab` - List all tests
- `GET /hospital/?page=lab&action=view&id=X` - View test results

---

## Support

### Test Account Credentials
- **Patient**: patient1@hospital.com / password123
- **Doctor**: dr.ahmed@hospital.com / password123

### Available Test Data
- Patients: John Doe, Maria Garcia, Ahmed Khan, Sarah Smith, Rahim Hassan
- Doctors: Dr. Ahmed Ali (Cardiology), Dr. Fatima Rahman (Pediatrics), Dr. Karim Hassan (Surgery), Dr. Sophia Begum (Neurology), Dr. Hasan Mahmud (Orthopedics)

### Database Access
- **phpMyAdmin**: http://localhost/phpmyadmin
- Database: `hospital`
- Tables: patient, doctor, appointment, billing, lab_test, audit_log

---

## Performance Tips

1. **Caching**: Implement caching for frequently accessed data
2. **Indexing**: Database indexes are already in place
3. **Pagination**: Implemented for large datasets
4. **Images**: Optimize medical images before upload
5. **Database**: Regular maintenance and optimization

---

## Version Information

- **Version**: 1.0.0
- **Created**: March 2026
- **Last Updated**: April 22, 2026
- **PHP Version**: 7.4+
- **Database**: MySQL/MariaDB
- **Server**: Apache (XAMPP)

---

## License & Notes

This is a university project for CSE-06132212 course.
**Developed by**: Shara Islam Mim (05624205101005)

For questions or issues, refer to the test scripts and verification tools included in the project.
