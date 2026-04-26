<?php
/**
 * Database Initialization Script
 * Creates all necessary tables if they don't exist
 * Run once on first setup
 */

require_once dirname(__FILE__) . '/config/config.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ':' . DB_PORT . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // Switch to the database
    $pdo->exec("USE " . DB_NAME);
    
    echo "✅ Database created/selected successfully\n";

    // Patient Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS patient (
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
        deleted_at TIMESTAMP NULL,
        INDEX idx_email (email),
        INDEX idx_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "✅ Patient table ready\n";

    // Doctor Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS doctor (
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
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_status (status),
        INDEX idx_license (license_number)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "✅ Doctor table ready\n";

    // Appointment Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS appointment (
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
        FOREIGN KEY (doctor_id) REFERENCES doctor(id) ON DELETE RESTRICT,
        INDEX idx_patient (patient_id),
        INDEX idx_doctor (doctor_id),
        INDEX idx_status (status),
        INDEX idx_date (appointment_date)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "✅ Appointment table ready\n";

    // Billing Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS billing (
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
        FOREIGN KEY (appointment_id) REFERENCES appointment(id) ON DELETE SET NULL,
        INDEX idx_patient (patient_id),
        INDEX idx_status (payment_status),
        INDEX idx_date (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "✅ Billing table ready\n";

    // Lab Test Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS lab_test (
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
        FOREIGN KEY (doctor_id) REFERENCES doctor(id) ON DELETE SET NULL,
        INDEX idx_patient (patient_id),
        INDEX idx_status (result_status),
        INDEX idx_date (test_date)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "✅ Lab Test table ready\n";

    // Audit Log Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS audit_log (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT,
        action VARCHAR(255),
        table_name VARCHAR(100),
        record_id INT,
        old_values JSON,
        new_values JSON,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user (user_id),
        INDEX idx_date (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "✅ Audit Log table ready\n";

    echo "\n✅ All tables created/verified successfully!\n";
    echo "🎉 Database initialization complete!\n";

} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
