<?php
/**
 * Patient Controller
 * Handles all patient-related operations
 */

namespace App\Controllers;

require_once SRC_PATH . '/models/Patient.php';
require_once SRC_PATH . '/helpers/Auth.php';

use App\Models\Patient;
use App\Helpers\Auth;

class PatientController {
    private $patientModel;
    private $auth;
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
        $this->patientModel = new Patient($database);
        $this->auth = new Auth($database);
    }
    
    /**
     * List all patients with search and pagination
     */
    public function index() {
        // Check if user is logged in and is admin/staff
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        // Get search and page parameters
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $page = isset($_GET['page_num']) ? max(1, intval($_GET['page_num'])) : 1;
        
        // Get paginated patients
        $patients = $this->patientModel->getAllPaginated($page, ITEMS_PER_PAGE, $search);
        $totalCount = $this->patientModel->getTotalCount($search);
        $totalPages = ceil($totalCount / ITEMS_PER_PAGE);
        
        // Get statistics
        $stats = $this->patientModel->getStatistics();
        
        require_once VIEWS_PATH . '/patients/index.php';
    }
    
    /**
     * Show create patient form
     */
    public function create() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        $errors = [];
        $formData = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate form data
            $errors = $this->validatePatientData($_POST);
            
            if (empty($errors)) {
                // Check if email already exists
                if ($this->patientModel->getByEmail($_POST['email'])) {
                    $errors[] = 'Email already registered';
                } else {
                    // Create patient
                    $data = [
                        'email' => $_POST['email'],
                        'password' => $_POST['password'],
                        'first_name' => $_POST['first_name'],
                        'last_name' => $_POST['last_name'],
                        'phone' => $_POST['phone'] ?? '',
                        'date_of_birth' => $_POST['date_of_birth'] ?? null,
                        'gender' => $_POST['gender'] ?? null,
                        'address' => $_POST['address'] ?? '',
                        'city' => $_POST['city'] ?? '',
                        'state' => $_POST['state'] ?? '',
                        'postal_code' => $_POST['postal_code'] ?? '',
                        'medical_history' => $_POST['medical_history'] ?? '',
                        'allergies' => $_POST['allergies'] ?? '',
                        'emergency_contact' => $_POST['emergency_contact'] ?? '',
                        'emergency_phone' => $_POST['emergency_phone'] ?? ''
                    ];
                    
                    $patientId = $this->patientModel->create($data);
                    
                    if ($patientId) {
                        $_GET['id'] = $patientId;
                        $successMessage = 'Patient created successfully!';
                        require_once VIEWS_PATH . '/patients/view.php';
                        return;
                    }
                }
            }
            
            $formData = $_POST;
        }
        
        require_once VIEWS_PATH . '/patients/form.php';
    }
    
    /**
     * Show edit patient form
     */
    public function edit() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        $patientId = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $patient = $this->patientModel->getById($patientId);
        
        if (!$patient) {
            $_GET['error'] = 'Patient not found';
            $this->index();
            return;
        }
        
        $errors = [];
        $formData = $patient;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $this->validatePatientData($_POST, true);
            
            if (empty($errors)) {
                $data = [
                    'first_name' => $_POST['first_name'],
                    'last_name' => $_POST['last_name'],
                    'phone' => $_POST['phone'] ?? '',
                    'date_of_birth' => $_POST['date_of_birth'] ?? null,
                    'gender' => $_POST['gender'] ?? null,
                    'address' => $_POST['address'] ?? '',
                    'city' => $_POST['city'] ?? '',
                    'state' => $_POST['state'] ?? '',
                    'postal_code' => $_POST['postal_code'] ?? '',
                    'medical_history' => $_POST['medical_history'] ?? '',
                    'allergies' => $_POST['allergies'] ?? '',
                    'emergency_contact' => $_POST['emergency_contact'] ?? '',
                    'emergency_phone' => $_POST['emergency_phone'] ?? ''
                ];
                
                $this->patientModel->update($patientId, $data);
                
                // Refresh patient data
                $patient = $this->patientModel->getById($patientId);
                $formData = $patient;
                $successMessage = 'Patient updated successfully!';
            } else {
                $formData = $_POST;
            }
        }
        
        $isEdit = true;
        require_once VIEWS_PATH . '/patients/form.php';
    }
    
    /**
     * View patient details
     */
    public function view() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        $patientId = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $patient = $this->patientModel->getById($patientId);
        
        if (!$patient) {
            $_GET['error'] = 'Patient not found';
            header('Location: ' . BASE_URL . '?page=patients');
            exit();
        }
        
        require_once VIEWS_PATH . '/patients/view.php';
    }
    
    /**
     * Delete patient (soft delete)
     */
    public function delete() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?page=patients');
            exit();
        }
        
        $patientId = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        if ($this->patientModel->delete($patientId)) {
            header('Location: ' . BASE_URL . '?page=patients&deleted=1');
        } else {
            header('Location: ' . BASE_URL . '?page=patients&error=delete_failed');
        }
        exit();
    }
    
    /**
     * Validate patient data
     */
    private function validatePatientData($data, $isEdit = false) {
        $errors = [];
        
        if (!$isEdit) {
            // Email validation
            if (empty($data['email'])) {
                $errors[] = 'Email is required';
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format';
            }
            
            // Password validation
            if (empty($data['password'])) {
                $errors[] = 'Password is required';
            } elseif (strlen($data['password']) < 8) {
                $errors[] = 'Password must be at least 8 characters';
            }
            
            if (($data['password'] ?? '') !== ($data['password_confirm'] ?? '')) {
                $errors[] = 'Passwords do not match';
            }
        }
        
        // First name validation
        if (empty($data['first_name'])) {
            $errors[] = 'First name is required';
        }
        
        // Last name validation
        if (empty($data['last_name'])) {
            $errors[] = 'Last name is required';
        }
        
        return $errors;
    }
}
