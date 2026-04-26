<?php
/**
 * Database Seeding Script
 * Populates the hospital database with dummy data for testing
 */

// Load configuration
require_once dirname(__FILE__) . '/config/config.php';
require_once SRC_PATH . '/helpers/Database.php';

use App\Helpers\Database;

try {
    $db = new Database();
    
    echo "<h2>🏥 Hospital Management System - Database Seeding</h2>";
    echo "<hr>";
    
    // Clear existing data
    echo "<p><strong>Clearing existing data...</strong></p>";
    $db->query("SET FOREIGN_KEY_CHECKS = 0");
    $db->query("TRUNCATE TABLE audit_log");
    $db->query("TRUNCATE TABLE lab_test");
    $db->query("TRUNCATE TABLE billing");
    $db->query("TRUNCATE TABLE appointment");
    $db->query("TRUNCATE TABLE patient");
    $db->query("TRUNCATE TABLE doctor");
    $db->query("SET FOREIGN_KEY_CHECKS = 1");
    echo "<p style='color: green;'>✓ Data cleared</p>";
    
    // Hash password once
    $hashedPassword = password_hash('password123', PASSWORD_BCRYPT);
    
    // ========== INSERT PATIENTS ==========
    echo "<p><strong>Inserting patient data...</strong></p>";
    
    $patients = [
        [
            'email' => 'patient1@hospital.com',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'date_of_birth' => '1985-05-15',
            'gender' => 'M',
            'phone' => '01712345678',
            'address' => '123 Main Street, Dhaka',
            'city' => 'Dhaka',
            'state' => 'Dhaka',
            'postal_code' => '1000',
            'allergies' => 'Penicillin, Peanuts',
            'emergency_contact' => 'Jane Doe',
            'emergency_phone' => '01712345679'
        ],
        [
            'email' => 'patient2@hospital.com',
            'first_name' => 'Maria',
            'last_name' => 'Garcia',
            'date_of_birth' => '1990-08-22',
            'gender' => 'F',
            'phone' => '01798765432',
            'address' => '456 Oak Avenue, Chittagong',
            'city' => 'Chittagong',
            'state' => 'Chittagong',
            'postal_code' => '4000',
            'allergies' => 'Latex',
            'emergency_contact' => 'Carlos Garcia',
            'emergency_phone' => '01798765431'
        ],
        [
            'email' => 'patient3@hospital.com',
            'first_name' => 'Ahmed',
            'last_name' => 'Khan',
            'date_of_birth' => '1980-12-10',
            'gender' => 'M',
            'phone' => '01611111111',
            'address' => '789 Pine Road, Sylhet',
            'city' => 'Sylhet',
            'state' => 'Sylhet',
            'postal_code' => '3100',
            'allergies' => 'Sulfa drugs',
            'emergency_contact' => 'Fatima Khan',
            'emergency_phone' => '01611111112'
        ],
        [
            'email' => 'patient4@hospital.com',
            'first_name' => 'Sarah',
            'last_name' => 'Smith',
            'date_of_birth' => '1992-03-28',
            'gender' => 'F',
            'phone' => '01722222222',
            'address' => '321 Elm Street, Khulna',
            'city' => 'Khulna',
            'state' => 'Khulna',
            'postal_code' => '9000',
            'allergies' => 'None',
            'emergency_contact' => 'Michael Smith',
            'emergency_phone' => '01722222223'
        ],
        [
            'email' => 'patient5@hospital.com',
            'first_name' => 'Rahim',
            'last_name' => 'Hassan',
            'date_of_birth' => '1988-07-14',
            'gender' => 'M',
            'phone' => '01633333333',
            'address' => '654 Maple Drive, Rajshahi',
            'city' => 'Rajshahi',
            'state' => 'Rajshahi',
            'postal_code' => '6000',
            'allergies' => 'Aspirin',
            'emergency_contact' => 'Amina Hassan',
            'emergency_phone' => '01633333334'
        ]
    ];
    
    $patientIds = [];
    foreach ($patients as $patient) {
        $sql = "INSERT INTO patient (
                    email, password_hash, first_name, last_name, date_of_birth, gender,
                    phone, address, city, state, postal_code, allergies, 
                    emergency_contact, emergency_phone, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $db->query($sql, [
            $patient['email'],
            $hashedPassword,
            $patient['first_name'],
            $patient['last_name'],
            $patient['date_of_birth'],
            $patient['gender'],
            $patient['phone'],
            $patient['address'],
            $patient['city'],
            $patient['state'],
            $patient['postal_code'],
            $patient['allergies'],
            $patient['emergency_contact'],
            $patient['emergency_phone'],
            'active'
        ]);
        
        // Get the inserted ID
        $result = $db->query("SELECT LAST_INSERT_ID() as id");
        $row = $result->fetch();
        $patientIds[] = $row['id'];
    }
    
    echo "<p style='color: green;'>✓ Inserted " . count($patients) . " patients</p>";
    
    // ========== INSERT DOCTORS ==========
    echo "<p><strong>Inserting doctor data...</strong></p>";
    
    $doctors = [
        [
            'email' => 'dr.ahmed@hospital.com',
            'first_name' => 'Dr. Ahmed',
            'last_name' => 'Ali',
            'specialization' => 'Cardiology',
            'license_number' => 'BD-CARD-2020-001',
            'phone' => '01912345678',
            'qualification' => 'MBBS, MD Cardiology',
            'available_from' => '09:00:00',
            'available_to' => '17:00:00'
        ],
        [
            'email' => 'dr.fatima@hospital.com',
            'first_name' => 'Dr. Fatima',
            'last_name' => 'Rahman',
            'specialization' => 'Pediatrics',
            'license_number' => 'BD-PED-2019-002',
            'phone' => '01987654321',
            'qualification' => 'MBBS, DCH Pediatrics',
            'available_from' => '10:00:00',
            'available_to' => '18:00:00'
        ],
        [
            'email' => 'dr.karim@hospital.com',
            'first_name' => 'Dr. Karim',
            'last_name' => 'Hassan',
            'specialization' => 'General Surgery',
            'license_number' => 'BD-SURG-2018-003',
            'phone' => '01956789012',
            'qualification' => 'MBBS, MS Surgery',
            'available_from' => '08:00:00',
            'available_to' => '16:00:00'
        ],
        [
            'email' => 'dr.sophia@hospital.com',
            'first_name' => 'Dr. Sophia',
            'last_name' => 'Begum',
            'specialization' => 'Neurology',
            'license_number' => 'BD-NEUR-2021-004',
            'phone' => '01834567890',
            'qualification' => 'MBBS, MD Neurology',
            'available_from' => '09:30:00',
            'available_to' => '17:30:00'
        ],
        [
            'email' => 'dr.hasan@hospital.com',
            'first_name' => 'Dr. Hasan',
            'last_name' => 'Mahmud',
            'specialization' => 'Orthopedics',
            'license_number' => 'BD-ORTHO-2020-005',
            'phone' => '01723456789',
            'qualification' => 'MBBS, MS Orthopedics',
            'available_from' => '10:00:00',
            'available_to' => '18:00:00'
        ]
    ];
    
    $doctorIds = [];
    foreach ($doctors as $doctor) {
        $sql = "INSERT INTO doctor (
                    email, password_hash, first_name, last_name, specialization,
                    license_number, phone, qualification, available_from, 
                    available_to, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $db->query($sql, [
            $doctor['email'],
            $hashedPassword,
            $doctor['first_name'],
            $doctor['last_name'],
            $doctor['specialization'],
            $doctor['license_number'],
            $doctor['phone'],
            $doctor['qualification'],
            $doctor['available_from'],
            $doctor['available_to'],
            'active'
        ]);
        
        $result = $db->query("SELECT LAST_INSERT_ID() as id");
        $row = $result->fetch();
        $doctorIds[] = $row['id'];
    }
    
    echo "<p style='color: green;'>✓ Inserted " . count($doctors) . " doctors</p>";
    
    // ========== INSERT APPOINTMENTS ==========
    echo "<p><strong>Inserting appointment data...</strong></p>";
    
    $appointments = [
        [
            'patient_id' => $patientIds[0],
            'doctor_id' => $doctorIds[0],
            'appointment_date' => date('Y-m-d H:i:s', strtotime('+3 days 10:00')),
            'reason_for_visit' => 'Regular checkup and heart examination',
            'status' => 'scheduled',
            'notes' => 'Patient has history of high blood pressure'
        ],
        [
            'patient_id' => $patientIds[1],
            'doctor_id' => $doctorIds[1],
            'appointment_date' => date('Y-m-d H:i:s', strtotime('+2 days 14:00')),
            'reason_for_visit' => 'Child vaccination',
            'status' => 'scheduled',
            'notes' => 'First vaccination for newborn'
        ],
        [
            'patient_id' => $patientIds[2],
            'doctor_id' => $doctorIds[2],
            'appointment_date' => date('Y-m-d H:i:s', strtotime('+5 days 11:00')),
            'reason_for_visit' => 'Pre-surgery consultation',
            'status' => 'scheduled',
            'notes' => 'Scheduled for appendix surgery next week'
        ],
        [
            'patient_id' => $patientIds[3],
            'doctor_id' => $doctorIds[3],
            'appointment_date' => date('Y-m-d H:i:s', strtotime('+4 days 15:30')),
            'reason_for_visit' => 'Headache and neurological examination',
            'status' => 'scheduled',
            'notes' => 'Migraine treatment follow-up'
        ],
        [
            'patient_id' => $patientIds[4],
            'doctor_id' => $doctorIds[4],
            'appointment_date' => date('Y-m-d H:i:s', strtotime('+1 days 09:00')),
            'reason_for_visit' => 'Knee pain consultation',
            'status' => 'scheduled',
            'notes' => 'Sports injury - needs X-ray'
        ],
        [
            'patient_id' => $patientIds[0],
            'doctor_id' => $doctorIds[1],
            'appointment_date' => date('Y-m-d H:i:s', strtotime('-2 days')),
            'reason_for_visit' => 'General check-up',
            'status' => 'completed',
            'notes' => 'Patient is healthy'
        ]
    ];
    
    $appointmentIds = [];
    foreach ($appointments as $appt) {
        $sql = "INSERT INTO appointment (
                    patient_id, doctor_id, appointment_date, reason_for_visit, status, notes
                ) VALUES (?, ?, ?, ?, ?, ?)";
        
        $db->query($sql, [
            $appt['patient_id'],
            $appt['doctor_id'],
            $appt['appointment_date'],
            $appt['reason_for_visit'],
            $appt['status'],
            $appt['notes']
        ]);
        
        $result = $db->query("SELECT LAST_INSERT_ID() as id");
        $row = $result->fetch();
        $appointmentIds[] = $row['id'];
    }
    
    echo "<p style='color: green;'>✓ Inserted " . count($appointments) . " appointments</p>";
    
    // ========== INSERT BILLING ==========
    echo "<p><strong>Inserting billing data...</strong></p>";
    
    $billings = [
        [
            'patient_id' => $patientIds[0],
            'appointment_id' => $appointmentIds[5],
            'amount' => 2500.00,
            'description' => 'Cardiology consultation and examination',
            'payment_status' => 'paid',
            'payment_method' => 'card',
            'paid_date' => date('Y-m-d', strtotime('-2 days')),
            'due_date' => date('Y-m-d', strtotime('-2 days'))
        ],
        [
            'patient_id' => $patientIds[1],
            'appointment_id' => null,
            'amount' => 1500.00,
            'description' => 'Lab test fees',
            'payment_status' => 'pending',
            'payment_method' => 'cash',
            'paid_date' => null,
            'due_date' => date('Y-m-d', strtotime('+7 days'))
        ],
        [
            'patient_id' => $patientIds[2],
            'appointment_id' => null,
            'amount' => 5000.00,
            'description' => 'Pre-surgery consultation and fees',
            'payment_status' => 'partial',
            'payment_method' => 'insurance',
            'paid_date' => date('Y-m-d', strtotime('-1 days')),
            'due_date' => date('Y-m-d', strtotime('+3 days'))
        ],
        [
            'patient_id' => $patientIds[3],
            'appointment_id' => null,
            'amount' => 3000.00,
            'description' => 'MRI scan and consultation',
            'payment_status' => 'paid',
            'payment_method' => 'check',
            'paid_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d')
        ],
        [
            'patient_id' => $patientIds[4],
            'appointment_id' => null,
            'amount' => 2000.00,
            'description' => 'X-ray and orthopedic examination',
            'payment_status' => 'pending',
            'payment_method' => 'cash',
            'paid_date' => null,
            'due_date' => date('Y-m-d', strtotime('+5 days'))
        ]
    ];
    
    foreach ($billings as $billing) {
        $sql = "INSERT INTO billing (
                    patient_id, appointment_id, amount, description, payment_status, 
                    payment_method, paid_date, due_date
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $db->query($sql, [
            $billing['patient_id'],
            $billing['appointment_id'],
            $billing['amount'],
            $billing['description'],
            $billing['payment_status'],
            $billing['payment_method'],
            $billing['paid_date'],
            $billing['due_date']
        ]);
    }
    
    echo "<p style='color: green;'>✓ Inserted " . count($billings) . " billing records</p>";
    
    // ========== INSERT LAB TESTS ==========
    echo "<p><strong>Inserting lab test data...</strong></p>";
    
    $labTests = [
        [
            'patient_id' => $patientIds[0],
            'doctor_id' => $doctorIds[0],
            'test_name' => 'Complete Blood Count (CBC)',
            'test_date' => date('Y-m-d', strtotime('-5 days')),
            'result' => 'RBC: 4.5M, WBC: 7000, Hemoglobin: 13.5 g/dL - All normal',
            'result_status' => 'completed',
            'lab_reference' => 'LAB-2024-00001'
        ],
        [
            'patient_id' => $patientIds[1],
            'doctor_id' => $doctorIds[1],
            'test_name' => 'Lipid Profile',
            'test_date' => date('Y-m-d', strtotime('-3 days')),
            'result' => null,
            'result_status' => 'pending',
            'lab_reference' => 'LAB-2024-00002'
        ],
        [
            'patient_id' => $patientIds[2],
            'doctor_id' => $doctorIds[2],
            'test_name' => 'Liver Function Test (LFT)',
            'test_date' => date('Y-m-d', strtotime('-1 days')),
            'result' => 'ALT: 25, AST: 30, Bilirubin: 0.8 - Normal',
            'result_status' => 'completed',
            'lab_reference' => 'LAB-2024-00003'
        ],
        [
            'patient_id' => $patientIds[3],
            'doctor_id' => $doctorIds[3],
            'test_name' => 'MRI Brain Scan',
            'test_date' => date('Y-m-d'),
            'result' => null,
            'result_status' => 'pending',
            'lab_reference' => 'LAB-2024-00004'
        ],
        [
            'patient_id' => $patientIds[4],
            'doctor_id' => $doctorIds[4],
            'test_name' => 'X-ray Knee',
            'test_date' => date('Y-m-d'),
            'result' => null,
            'result_status' => 'pending',
            'lab_reference' => 'LAB-2024-00005'
        ]
    ];
    
    foreach ($labTests as $test) {
        $sql = "INSERT INTO lab_test (
                    patient_id, doctor_id, test_name, test_date, result, result_status, lab_reference
                ) VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $db->query($sql, [
            $test['patient_id'],
            $test['doctor_id'],
            $test['test_name'],
            $test['test_date'],
            $test['result'],
            $test['result_status'],
            $test['lab_reference']
        ]);
    }
    
    echo "<p style='color: green;'>✓ Inserted " . count($labTests) . " lab tests</p>";
    
    // ========== SUMMARY ==========
    echo "<hr>";
    echo "<div style='background-color: #e8f5e9; padding: 15px; border-radius: 5px;'>";
    echo "<h3>✓ Database Seeding Completed Successfully!</h3>";
    echo "<p><strong>Test Credentials:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Patient Login:</strong> patient1@hospital.com / password123</li>";
    echo "<li><strong>Doctor Login:</strong> dr.ahmed@hospital.com / password123</li>";
    echo "</ul>";
    echo "<p><strong>Data Summary:</strong></p>";
    echo "<ul>";
    echo "<li>Patients: " . count($patients) . "</li>";
    echo "<li>Doctors: " . count($doctors) . "</li>";
    echo "<li>Appointments: " . count($appointments) . "</li>";
    echo "<li>Billing Records: " . count($billings) . "</li>";
    echo "<li>Lab Tests: " . count($labTests) . "</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background-color: #ffebee; padding: 15px; border-radius: 5px; color: red;'>";
    echo "<h3>❌ Error during seeding:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}
?>
