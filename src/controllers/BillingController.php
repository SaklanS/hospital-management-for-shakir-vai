<?php
/**
 * Billing Controller
 * Handles billing management operations
 */

namespace App\Controllers;

require_once SRC_PATH . '/models/Billing.php';
require_once SRC_PATH . '/models/Patient.php';
require_once SRC_PATH . '/helpers/Auth.php';

use App\Models\Billing;
use App\Models\Patient;
use App\Helpers\Auth;

class BillingController {
    private $database;
    private $billingModel;
    private $patientModel;
    private $auth;

    public function __construct($db) {
        $this->database = $db;
        $this->billingModel = new Billing($db);
        $this->patientModel = new Patient($db);
        $this->auth = new Auth($db);
    }

    /**
     * List all billings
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

        $billings = $this->billingModel->getAllPaginated($page, $filters);
        $totalCount = $this->billingModel->getTotalCount($filters);
        $totalPages = ceil($totalCount / ITEMS_PER_PAGE);
        $stats = $this->billingModel->getStatistics();
        $patients = $this->patientModel->getAll();

        include VIEWS_PATH . '/layouts/header.php';
        include VIEWS_PATH . '/billing/index.php';
    }

    /**
     * Create new billing
     */
    public function create() {
        $user = $this->auth->getCurrentUser();
        if (!$user) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }

        $patients = $this->patientModel->getAll();
        $errors = [];
        $formData = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate input
            if (empty($_POST['patient_id'])) {
                $errors[] = 'Patient is required';
            }
            if (empty($_POST['amount'])) {
                $errors[] = 'Amount is required';
            } elseif (!is_numeric($_POST['amount']) || $_POST['amount'] <= 0) {
                $errors[] = 'Amount must be a positive number';
            }

            if (empty($errors)) {
                // Create billing
                $id = $this->billingModel->create([
                    'patient_id' => $_POST['patient_id'],
                    'appointment_id' => $_POST['appointment_id'] ?? null,
                    'amount' => $_POST['amount'],
                    'description' => $_POST['description'] ?? null,
                    'payment_status' => $_POST['payment_status'] ?? 'pending',
                    'payment_method' => $_POST['payment_method'] ?? 'cash',
                    'due_date' => $_POST['due_date'] ?? null
                ]);

                header('Location: ' . BASE_URL . '?page=billing&success=created');
                exit();
            } else {
                $formData = $_POST;
            }
        }

        include VIEWS_PATH . '/layouts/header.php';
        include VIEWS_PATH . '/billing/form.php';
    }

    /**
     * View single billing
     */
    public function view() {
        $user = $this->auth->getCurrentUser();
        if (!$user) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=billing&error=Invalid%20billing');
            exit();
        }

        $billing = $this->billingModel->getById($id);
        if (!$billing) {
            header('Location: ' . BASE_URL . '?page=billing&error=Billing%20not%20found');
            exit();
        }

        include VIEWS_PATH . '/layouts/header.php';
        include VIEWS_PATH . '/billing/view.php';
    }

    /**
     * Edit billing
     */
    public function edit() {
        $user = $this->auth->getCurrentUser();
        if (!$user) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=billing&error=Invalid%20billing');
            exit();
        }

        $billing = $this->billingModel->getById($id);
        if (!$billing) {
            header('Location: ' . BASE_URL . '?page=billing&error=Billing%20not%20found');
            exit();
        }

        $patients = $this->patientModel->getAll();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['amount'])) {
                $errors[] = 'Amount is required';
            } elseif (!is_numeric($_POST['amount']) || $_POST['amount'] <= 0) {
                $errors[] = 'Amount must be a positive number';
            }

            if (empty($errors)) {
                $this->billingModel->update($id, [
                    'amount' => $_POST['amount'],
                    'description' => $_POST['description'] ?? null,
                    'payment_status' => $_POST['payment_status'] ?? 'pending',
                    'payment_method' => $_POST['payment_method'] ?? 'cash',
                    'due_date' => $_POST['due_date'] ?? null
                ]);

                header('Location: ' . BASE_URL . '?page=billing&action=view&id=' . $id . '&success=updated');
                exit();
            }
        }

        include VIEWS_PATH . '/layouts/header.php';
        include VIEWS_PATH . '/billing/form.php';
    }

    /**
     * Delete billing
     */
    public function delete() {
        $user = $this->auth->getCurrentUser();
        if (!$user) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->billingModel->delete($id);
        }

        header('Location: ' . BASE_URL . '?page=billing&deleted=1');
        exit();
    }

    /**
     * Record payment
     */
    public function pay() {
        $user = $this->auth->getCurrentUser();
        if (!$user) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ' . BASE_URL . '?page=billing&error=Invalid%20billing');
            exit();
        }

        $billing = $this->billingModel->getById($id);
        if (!$billing) {
            header('Location: ' . BASE_URL . '?page=billing&error=Billing%20not%20found');
            exit();
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['amount'])) {
                $errors[] = 'Payment amount is required';
            } elseif (!is_numeric($_POST['amount']) || $_POST['amount'] <= 0) {
                $errors[] = 'Payment amount must be positive';
            }

            if (empty($errors)) {
                $this->billingModel->recordPayment($id, $_POST['amount'], $_POST['payment_method'] ?? 'cash');
                header('Location: ' . BASE_URL . '?page=billing&action=view&id=' . $id . '&success=payment_recorded');
                exit();
            }
        }

        include VIEWS_PATH . '/layouts/header.php';
        include VIEWS_PATH . '/billing/pay.php';
    }
}
