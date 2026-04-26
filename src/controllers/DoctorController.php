<?php
/**
 * Doctor Controller
 * Handles all doctor-related operations
 */

namespace App\Controllers;

require_once SRC_PATH . '/models/Doctor.php';
require_once SRC_PATH . '/helpers/Auth.php';

use App\Models\Doctor;
use App\Helpers\Auth;

class DoctorController {
    private $doctorModel;
    private $auth;
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
        $this->doctorModel = new Doctor($database);
        $this->auth = new Auth($database);
    }
    
    /**
     * List all doctors with search and pagination
     */
    public function index() {
        // Check if user is logged in
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        // Get search, specialization, and page parameters
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $specialization = isset($_GET['specialization']) ? trim($_GET['specialization']) : '';
        $page = isset($_GET['page_num']) ? max(1, intval($_GET['page_num'])) : 1;
        
        // Get paginated doctors
        $doctors = $this->doctorModel->getAllPaginated($page, ITEMS_PER_PAGE, $search, $specialization);
        $totalCount = $this->doctorModel->getTotalCount($search, $specialization);
        $totalPages = ceil($totalCount / ITEMS_PER_PAGE);
        
        // Get statistics and specializations
        $stats = $this->doctorModel->getStatistics();
        $specializations = $this->doctorModel->getSpecializations();
        
        require_once VIEWS_PATH . '/doctors/index.php';
    }
    
    /**
     * Show create doctor form
     */
    public function create() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        $errors = [];
        $formData = [];
        $specializations = $this->doctorModel->getSpecializations();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate form data
            $errors = $this->validateDoctorData($_POST);
            
            if (empty($errors)) {
                // Check if email already exists
                if ($this->doctorModel->getByEmail($_POST['email'])) {
                    $errors[] = 'Email already registered';
                } else {
                    // Create doctor
                    $data = [
                        'email' => $_POST['email'],
                        'password' => $_POST['password'],
                        'first_name' => $_POST['first_name'],
                        'last_name' => $_POST['last_name'],
                        'phone' => $_POST['phone'] ?? '',
                        'specialization' => $_POST['specialization'] ?? null,
                        'license_number' => $_POST['license_number'] ?? '',
                        'qualification' => $_POST['qualification'] ?? '',
                        'available_from' => $_POST['available_from'] ?? '09:00',
                        'available_to' => $_POST['available_to'] ?? '17:00'
                    ];
                    
                    $doctorId = $this->doctorModel->create($data);
                    
                    if ($doctorId) {
                        $_GET['id'] = $doctorId;
                        $successMessage = 'Doctor created successfully!';
                        require_once VIEWS_PATH . '/doctors/view.php';
                        return;
                    }
                }
            }
            
            $formData = $_POST;
        }
        
        require_once VIEWS_PATH . '/doctors/form.php';
    }
    
    /**
     * Show edit doctor form
     */
    public function edit() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        $doctorId = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $doctor = $this->doctorModel->getById($doctorId);
        
        if (!$doctor) {
            $_GET['error'] = 'Doctor not found';
            $this->index();
            return;
        }
        
        $errors = [];
        $formData = $doctor;
        $specializations = $this->doctorModel->getSpecializations();
        $isEdit = true;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $this->validateDoctorData($_POST, true);
            
            if (empty($errors)) {
                $data = [
                    'first_name' => $_POST['first_name'],
                    'last_name' => $_POST['last_name'],
                    'phone' => $_POST['phone'] ?? '',
                    'specialization' => $_POST['specialization'] ?? null,
                    'license_number' => $_POST['license_number'] ?? '',
                    'qualification' => $_POST['qualification'] ?? '',
                    'available_from' => $_POST['available_from'] ?? '09:00',
                    'available_to' => $_POST['available_to'] ?? '17:00'
                ];
                
                $this->doctorModel->update($doctorId, $data);
                
                // Refresh doctor data
                $doctor = $this->doctorModel->getById($doctorId);
                $formData = $doctor;
                $successMessage = 'Doctor updated successfully!';
            } else {
                $formData = $_POST;
            }
        }
        
        require_once VIEWS_PATH . '/doctors/form.php';
    }
    
    /**
     * View doctor details
     */
    public function view() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        $doctorId = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $doctor = $this->doctorModel->getById($doctorId);
        
        if (!$doctor) {
            $_GET['error'] = 'Doctor not found';
            header('Location: ' . BASE_URL . '?page=doctors');
            exit();
        }
        
        require_once VIEWS_PATH . '/doctors/view.php';
    }
    
    /**
     * Delete doctor
     */
    public function delete() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?page=doctors');
            exit();
        }
        
        $doctorId = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        if ($this->doctorModel->delete($doctorId)) {
            header('Location: ' . BASE_URL . '?page=doctors&deleted=1');
        } else {
            header('Location: ' . BASE_URL . '?page=doctors&error=delete_failed');
        }
        exit();
    }
    
    /**
     * Validate doctor data
     */
    private function validateDoctorData($data, $isEdit = false) {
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
        
        // License number validation
        if (empty($data['license_number'] ?? '')) {
            $errors[] = 'Medical license number is required';
        }
        
        // Specialization validation
        if (empty($data['specialization'] ?? '')) {
            $errors[] = 'Specialization is required';
        }
        
        return $errors;
    }
}
