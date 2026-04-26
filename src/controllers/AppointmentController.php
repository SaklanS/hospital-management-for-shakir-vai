<?php
/**
 * Appointment Controller
 * Handles all appointment-related operations
 */

namespace App\Controllers;

require_once SRC_PATH . '/models/Appointment.php';
require_once SRC_PATH . '/helpers/Auth.php';

use App\Models\Appointment;
use App\Helpers\Auth;

class AppointmentController {
    private $appointmentModel;
    private $auth;
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
        $this->appointmentModel = new Appointment($database);
        $this->auth = new Auth($database);
    }
    
    /**
     * List all appointments with filters
     */
    public function index() {
        // Check if user is logged in
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        // Get filter parameters
        $filters = [];
        $status = isset($_GET['status']) ? trim($_GET['status']) : '';
        $dateFrom = isset($_GET['date_from']) ? trim($_GET['date_from']) : '';
        $dateTo = isset($_GET['date_to']) ? trim($_GET['date_to']) : '';
        $page = isset($_GET['page_num']) ? max(1, intval($_GET['page_num'])) : 1;
        
        if ($status) $filters['status'] = $status;
        if ($dateFrom) $filters['date_from'] = $dateFrom;
        if ($dateTo) $filters['date_to'] = $dateTo;
        
        // Get paginated appointments
        $appointments = $this->appointmentModel->getAllPaginated($page, ITEMS_PER_PAGE, $filters);
        $totalCount = $this->appointmentModel->getTotalCount($filters);
        $totalPages = ceil($totalCount / ITEMS_PER_PAGE);
        
        // Get statistics
        $stats = $this->appointmentModel->getStatistics();
        $todayAppointments = $this->appointmentModel->getTodayAppointments();
        
        require_once VIEWS_PATH . '/appointments/index.php';
    }
    
    /**
     * Show create appointment form
     */
    public function create() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        $errors = [];
        $formData = [];
        $patients = $this->appointmentModel->getAllPatients();
        $doctors = $this->appointmentModel->getAllDoctors();
        $successMessage = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate form data
            $errors = $this->validateAppointmentData($_POST);
            
            if (empty($errors)) {
                // Check doctor availability
                if (!$this->appointmentModel->isDoctorAvailable($_POST['doctor_id'], $_POST['appointment_date'])) {
                    $errors[] = 'Doctor is not available at the selected time';
                } else {
                    // Create appointment
                    $data = [
                        'patient_id' => $_POST['patient_id'],
                        'doctor_id' => $_POST['doctor_id'],
                        'appointment_date' => $_POST['appointment_date'],
                        'reason_for_visit' => $_POST['reason_for_visit'] ?? '',
                        'notes' => $_POST['notes'] ?? '',
                        'status' => 'scheduled'
                    ];
                    
                    $appointmentId = $this->appointmentModel->create($data);
                    
                    if ($appointmentId) {
                        $_GET['id'] = $appointmentId;
                        $successMessage = 'Appointment booked successfully!';
                        require_once VIEWS_PATH . '/appointments/view.php';
                        return;
                    }
                }
            }
            
            $formData = $_POST;
        }
        
        require_once VIEWS_PATH . '/appointments/form.php';
    }
    
    /**
     * Show edit appointment form
     */
    public function edit() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        $appointmentId = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $appointment = $this->appointmentModel->getById($appointmentId);
        
        if (!$appointment) {
            $_GET['error'] = 'Appointment not found';
            $this->index();
            return;
        }
        
        $errors = [];
        $formData = $appointment;
        $patients = $this->appointmentModel->getAllPatients();
        $doctors = $this->appointmentModel->getAllDoctors();
        $isEdit = true;
        $successMessage = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $this->validateAppointmentData($_POST, true);
            
            if (empty($errors)) {
                // Check doctor availability (exclude current appointment)
                if (!$this->appointmentModel->isDoctorAvailable($_POST['doctor_id'], $_POST['appointment_date'], $appointmentId)) {
                    $errors[] = 'Doctor is not available at the selected time';
                } else {
                    $data = [
                        'patient_id' => $_POST['patient_id'],
                        'doctor_id' => $_POST['doctor_id'],
                        'appointment_date' => $_POST['appointment_date'],
                        'reason_for_visit' => $_POST['reason_for_visit'] ?? '',
                        'notes' => $_POST['notes'] ?? '',
                        'status' => $_POST['status'] ?? 'scheduled'
                    ];
                    
                    $this->appointmentModel->update($appointmentId, $data);
                    
                    // Refresh appointment data
                    $appointment = $this->appointmentModel->getById($appointmentId);
                    $formData = $appointment;
                    $successMessage = 'Appointment updated successfully!';
                }
            } else {
                $formData = $_POST;
            }
        }
        
        require_once VIEWS_PATH . '/appointments/form.php';
    }
    
    /**
     * View appointment details
     */
    public function view() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        $appointmentId = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $appointment = $this->appointmentModel->getById($appointmentId);
        
        if (!$appointment) {
            $_GET['error'] = 'Appointment not found';
            header('Location: ' . BASE_URL . '?page=appointments');
            exit();
        }
        
        require_once VIEWS_PATH . '/appointments/view.php';
    }
    
    /**
     * Cancel appointment
     */
    public function cancel() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?page=appointments');
            exit();
        }
        
        $appointmentId = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        if ($this->appointmentModel->updateStatus($appointmentId, 'cancelled')) {
            header('Location: ' . BASE_URL . '?page=appointments&cancelled=1');
        } else {
            header('Location: ' . BASE_URL . '?page=appointments&error=cancel_failed');
        }
        exit();
    }
    
    /**
     * Delete appointment
     */
    public function delete() {
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '?page=appointments');
            exit();
        }
        
        $appointmentId = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        if ($this->appointmentModel->delete($appointmentId)) {
            header('Location: ' . BASE_URL . '?page=appointments&deleted=1');
        } else {
            header('Location: ' . BASE_URL . '?page=appointments&error=delete_failed');
        }
        exit();
    }
    
    /**
     * Validate appointment data
     */
    private function validateAppointmentData($data, $isEdit = false) {
        $errors = [];
        
        // Patient validation
        if (empty($data['patient_id'])) {
            $errors[] = 'Patient is required';
        }
        
        // Doctor validation
        if (empty($data['doctor_id'])) {
            $errors[] = 'Doctor is required';
        }
        
        // Appointment date validation
        if (empty($data['appointment_date'])) {
            $errors[] = 'Appointment date and time are required';
        } else {
            $appointmentTime = strtotime($data['appointment_date']);
            $now = time();
            
            if ($appointmentTime < $now) {
                $errors[] = 'Appointment cannot be scheduled in the past';
            }
        }
        
        // Reason validation
        if (empty($data['reason_for_visit'])) {
            $errors[] = 'Reason for visit is required';
        }
        
        return $errors;
    }
}
