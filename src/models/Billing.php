<?php
/**
 * Billing Model
 * Handles all billing and invoice operations
 */

namespace App\Models;

class Billing {
    private $database;

    public function __construct($db) {
        $this->database = $db;
    }

    /**
     * Get all billings with pagination
     */
    public function getAllPaginated($page = 1, $filters = []) {
        $page = intval($page) ?: 1;
        $filters = (array) $filters;
        $offset = ($page - 1) * ITEMS_PER_PAGE;
        
        $query = "
            SELECT 
                b.id,
                b.patient_id,
                b.appointment_id,
                b.amount,
                b.description,
                b.payment_status,
                b.payment_method,
                b.paid_date,
                b.due_date,
                b.created_at,
                p.first_name,
                p.last_name,
                p.email
            FROM billing b
            LEFT JOIN patient p ON b.patient_id = p.id
            WHERE 1=1
        ";

        $params = [];

        // Filter by status
        if (!empty($filters['status'])) {
            $query .= " AND b.payment_status = ?";
            $params[] = $filters['status'];
        }

        // Filter by patient
        if (!empty($filters['patient_id'])) {
            $query .= " AND b.patient_id = ?";
            $params[] = $filters['patient_id'];
        }

        $query .= " ORDER BY b.created_at DESC LIMIT " . intval(ITEMS_PER_PAGE) . " OFFSET " . intval($offset);

        $result = $this->database->query($query, $params);
        return $result ? $result->fetchAll() : [];
    }

    /**
     * Get total count
     */
    public function getTotalCount($filters = []) {
        $query = "SELECT COUNT(*) as count FROM billing WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $query .= " AND payment_status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['patient_id'])) {
            $query .= " AND patient_id = ?";
            $params[] = $filters['patient_id'];
        }

        $result = $this->database->query($query, $params);
        $row = $result->fetch();
        return $row['count'] ?? 0;
    }

    /**
     * Get single billing record
     */
    public function getById($id) {
        $query = "
            SELECT 
                b.*,
                p.first_name,
                p.last_name,
                p.email,
                p.phone,
                a.appointment_date,
                a.reason_for_visit
            FROM billing b
            LEFT JOIN patient p ON b.patient_id = p.id
            LEFT JOIN appointment a ON b.appointment_id = a.id
            WHERE b.id = ?
        ";
        
        $result = $this->database->query($query, [$id]);
        return $result ? $result->fetch() : null;
    }

    /**
     * Create new billing record
     */
    public function create($data) {
        $query = "
            INSERT INTO billing 
            (patient_id, appointment_id, amount, description, payment_status, payment_method, due_date, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ";

        $params = [
            $data['patient_id'],
            $data['appointment_id'] ?? null,
            $data['amount'],
            $data['description'] ?? null,
            $data['payment_status'] ?? 'pending',
            $data['payment_method'] ?? 'cash',
            $data['due_date'] ?? null
        ];

        $result = $this->database->query($query, $params);
        return $this->database->getConnection()->lastInsertId();
    }

    /**
     * Update billing record
     */
    public function update($id, $data) {
        $updates = [];
        $params = [];

        if (isset($data['amount'])) {
            $updates[] = "amount = ?";
            $params[] = $data['amount'];
        }
        if (isset($data['description'])) {
            $updates[] = "description = ?";
            $params[] = $data['description'];
        }
        if (isset($data['payment_status'])) {
            $updates[] = "payment_status = ?";
            $params[] = $data['payment_status'];
        }
        if (isset($data['payment_method'])) {
            $updates[] = "payment_method = ?";
            $params[] = $data['payment_method'];
        }
        if (isset($data['paid_date'])) {
            $updates[] = "paid_date = ?";
            $params[] = $data['paid_date'];
        }
        if (isset($data['due_date'])) {
            $updates[] = "due_date = ?";
            $params[] = $data['due_date'];
        }

        if (empty($updates)) {
            return false;
        }

        $updates[] = "updated_at = NOW()";
        $query = "UPDATE billing SET " . implode(", ", $updates) . " WHERE id = ?";
        $params[] = $id;

        $this->database->query($query, $params);
        return true;
    }

    /**
     * Delete billing record
     */
    public function delete($id) {
        $query = "DELETE FROM billing WHERE id = ?";
        $this->database->query($query, [$id]);
        return true;
    }

    /**
     * Get statistics
     */
    public function getStatistics() {
        $query = "
            SELECT
                COUNT(*) as total_invoices,
                SUM(CASE WHEN payment_status = 'paid' THEN 1 ELSE 0 END) as paid_count,
                SUM(CASE WHEN payment_status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                SUM(CASE WHEN payment_status = 'partial' THEN 1 ELSE 0 END) as partial_count,
                SUM(CASE WHEN payment_status = 'paid' THEN amount ELSE 0 END) as total_paid,
                SUM(CASE WHEN payment_status = 'pending' THEN amount ELSE 0 END) as total_pending,
                SUM(amount) as total_amount
            FROM billing
        ";
        
        $result = $this->database->query($query);
        return $result ? $result->fetchAll() : [];
    }

    /**
     * Get billings by patient
     */
    public function getByPatientId($patientId) {
        $query = "
            SELECT * FROM billing 
            WHERE patient_id = ? 
            ORDER BY created_at DESC
        ";
        
        $result = $this->database->query($query, [$patientId]);
        return $result->fetchAll();
    }

    /**
     * Record payment
     */
    public function recordPayment($id, $amount, $method = 'cash') {
        $billing = $this->getById($id);
        
        if (!$billing) {
            return false;
        }

        $newStatus = 'pending';
        if ($amount >= $billing['amount']) {
            $newStatus = 'paid';
        } elseif ($amount > 0) {
            $newStatus = 'partial';
        }

        $query = "
            UPDATE billing 
            SET 
                payment_status = ?,
                payment_method = ?,
                paid_date = NOW(),
                updated_at = NOW()
            WHERE id = ?
        ";

        $this->database->query($query, [$newStatus, $method, $id]);
        return true;
    }
}
