<?php
/**
 * Lab Controller
 * Handles lab testing and diagnostics operations
 */

namespace App\Controllers;

require_once SRC_PATH . '/models/Lab.php';
require_once SRC_PATH . '/models/Patient.php';
require_once SRC_PATH . '/models/Doctor.php';
require_once SRC_PATH . '/helpers/Auth.php';

use App\Models\Lab;
use App\Models\Patient;
use App\Models\Doctor;
use App\Helpers\Auth;

class LabController {
    private $database;
    private $labModel;
    private $patientModel;
    private $doctorModel;
    private $auth;

    public function __construct($db) {
        $this->database = $db;
        $this->labModel = new Lab($db);
        $this->patientModel = new Patient($db);
        $this->doctorModel = new Doctor($db);
        $this->auth = new Auth($db);
    }

    /**
     * List all lab tests
     */
    public function index() {
        // Check authentication
        if (!$this->auth->isLoggedIn()) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }

        $page = isset($_GET['page_num']) ? (int)$_GET['page_num'] : 1;
        $filters = [
            'status' => $_GET['status'] ?? '',
            'patient_id' => $_GET['patient_id'] ?? ''
        ];

        $tests = $this->labModel->getAllPaginated($page, $filters);
        $totalCount = $this->labModel->getTotalCount($filters);
        $totalPages = ceil($totalCount / ITEMS_PER_PAGE);
        $stats = $this->labModel->getStatistics();
        $patients = $this->patientModel->getAll();

        include VIEWS_PATH . '/layouts/header.php';
        include VIEWS_PATH . '/lab/index.php';
    }

    /**
     * Create new lab test
     */
    public function create() {
        $user = $this->auth->getCurrentUser();
        if (!$user) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }

        $patients = $this->patientModel->getAll();
        $doctors = $this->doctorModel->getAll();
        $errors = [];
        $formData = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate input
            if (empty($_POST['patient_id'])) {
                $errors[] = 'Patient is required';
            }
            if (empty($_POST['test_name'])) {
                $errors[] = 'Test name is required';
            }
            if (empty($_POST['test_date'])) {
                $errors[] = 'Test date is required';
            }

            if (empty($errors)) {
                // Create lab test
                $id = $this->labModel->create([
                    'patient_id' => $_POST['patient_id'],
                    'doctor_id' => $_POST['doctor_id'] ?? null,
                    'test_name' => $_POST['test_name'],
                    'test_date' => $_POST['test_date'],
                    'result_status' => $_POST['result_status'] ?? 'pending',
                    'lab_reference' => $_POST['lab_reference'] ?? null,
                    'notes' => $_POST['notes'] ?? null
                ]);

                header('Location: ' . BASE_URL . '?page=lab&success=created');
                exit();
            } else {
                $formData = $_POST;
            }
        }

        include VIEWS_PATH . '/layouts/header.php';
        include VIEWS_PATH . '/lab/form.php';
    }

    /**
     * View single lab test
     */
    public function view() {
        $user = $this->auth->getCurrentUser();
        if (!$user) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=lab&error=Invalid%20test');
            exit();
        }

        $test = $this->labModel->getById($id);
        if (!$test) {
            header('Location: ' . BASE_URL . '?page=lab&error=Test%20not%20found');
            exit();
        }

        include VIEWS_PATH . '/layouts/header.php';
        include VIEWS_PATH . '/lab/view.php';
    }

    /**
     * Edit lab test
     */
    public function edit() {
        $user = $this->auth->getCurrentUser();
        if (!$user) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=lab&error=Invalid%20test');
            exit();
        }

        $test = $this->labModel->getById($id);
        if (!$test) {
            header('Location: ' . BASE_URL . '?page=lab&error=Test%20not%20found');
            exit();
        }

        $patients = $this->patientModel->getAll();
        $doctors = $this->doctorModel->getAll();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($errors)) {
                $this->labModel->update($id, [
                    'test_name' => $_POST['test_name'] ?? null,
                    'test_date' => $_POST['test_date'] ?? null,
                    'result_status' => $_POST['result_status'] ?? null,
                    'result' => $_POST['result'] ?? null,
                    'lab_reference' => $_POST['lab_reference'] ?? null,
                    'notes' => $_POST['notes'] ?? null
                ]);

                header('Location: ' . BASE_URL . '?page=lab&action=view&id=' . $id . '&success=updated');
                exit();
            }
        }

        include VIEWS_PATH . '/layouts/header.php';
        include VIEWS_PATH . '/lab/form.php';
    }

    /**
     * Delete lab test
     */
    public function delete() {
        $user = $this->auth->getCurrentUser();
        if (!$user) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->labModel->delete($id);
        }

        header('Location: ' . BASE_URL . '?page=lab&deleted=1');
        exit();
    }
}
