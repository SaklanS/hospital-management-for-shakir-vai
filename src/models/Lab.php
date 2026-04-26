<?php
/**
 * Lab Model
 * Handles all lab test and diagnostics operations
 */

namespace App\Models;

class Lab {
    private $database;

    public function __construct($db) {
        $this->database = $db;
    }

    /**
     * Get all lab tests with pagination
     */
    public function getAllPaginated($page = 1, $filters = []) {
        $page = intval($page) ?: 1;
        $filters = (array) $filters;
        $offset = ($page - 1) * ITEMS_PER_PAGE;
        
        $query = "
            SELECT 
                lt.id,
                lt.patient_id,
                lt.doctor_id,
                lt.test_name,
                lt.test_date,
                lt.result_status,
                lt.lab_reference,
                lt.created_at,
                p.first_name,
                p.last_name,
                p.email
            FROM lab_test lt
            LEFT JOIN patient p ON lt.patient_id = p.id
            WHERE 1=1
        ";

        $params = [];

        // Filter by status
        if (!empty($filters['status'])) {
            $query .= " AND lt.result_status = ?";
            $params[] = $filters['status'];
        }

        // Filter by patient
        if (!empty($filters['patient_id'])) {
            $query .= " AND lt.patient_id = ?";
            $params[] = $filters['patient_id'];
        }

        $query .= " ORDER BY lt.test_date DESC LIMIT " . intval(ITEMS_PER_PAGE) . " OFFSET " . intval($offset);

        $result = $this->database->query($query, $params);
        return $result ? $result->fetchAll() : [];
    }

    /**
     * Get total count
     */
    public function getTotalCount($filters = []) {
        $query = "SELECT COUNT(*) as count FROM lab_test WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $query .= " AND result_status = ?";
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
     * Get single lab test
     */
    public function getById($id) {
        $query = "
            SELECT 
                lt.*,
                p.first_name,
                p.last_name,
                p.email,
                p.phone,
                p.date_of_birth,
                p.gender,
                d.first_name as doctor_first_name,
                d.last_name as doctor_last_name,
                d.email as doctor_email,
                d.specialization,
                d.license_number
            FROM lab_test lt
            LEFT JOIN patient p ON lt.patient_id = p.id
            LEFT JOIN doctor d ON lt.doctor_id = d.id
            WHERE lt.id = ?
        ";
        
        $result = $this->database->query($query, [$id]);
        return $result ? $result->fetch() : null;
    }

    /**
     * Create new lab test
     */
    public function create($data) {
        $query = "
            INSERT INTO lab_test 
            (patient_id, doctor_id, test_name, test_date, result_status, lab_reference, notes, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ";

        $params = [
            $data['patient_id'],
            $data['doctor_id'] ?? null,
            $data['test_name'],
            $data['test_date'],
            $data['result_status'] ?? 'pending',
            $data['lab_reference'] ?? null,
            $data['notes'] ?? null
        ];

        $result = $this->database->query($query, $params);
        return $this->database->getConnection()->lastInsertId();
    }

    /**
     * Update lab test
     */
    public function update($id, $data) {
        $updates = [];
        $params = [];

        if (isset($data['test_name'])) {
            $updates[] = "test_name = ?";
            $params[] = $data['test_name'];
        }
        if (isset($data['test_date'])) {
            $updates[] = "test_date = ?";
            $params[] = $data['test_date'];
        }
        if (isset($data['result_status'])) {
            $updates[] = "result_status = ?";
            $params[] = $data['result_status'];
        }
        if (isset($data['result'])) {
            $updates[] = "result = ?";
            $params[] = $data['result'];
        }
        if (isset($data['lab_reference'])) {
            $updates[] = "lab_reference = ?";
            $params[] = $data['lab_reference'];
        }
        if (isset($data['notes'])) {
            $updates[] = "notes = ?";
            $params[] = $data['notes'];
        }

        if (empty($updates)) {
            return false;
        }

        $updates[] = "updated_at = NOW()";
        $query = "UPDATE lab_test SET " . implode(", ", $updates) . " WHERE id = ?";
        $params[] = $id;

        $this->database->query($query, $params);
        return true;
    }

    /**
     * Delete lab test
     */
    public function delete($id) {
        $query = "DELETE FROM lab_test WHERE id = ?";
        $this->database->query($query, [$id]);
        return true;
    }

    /**
     * Get statistics
     */
    public function getStatistics() {
        $query = "
            SELECT
                COUNT(*) as total_tests,
                SUM(CASE WHEN result_status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                SUM(CASE WHEN result_status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                SUM(CASE WHEN result_status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count
            FROM lab_test
        ";
        
        $result = $this->database->query($query);
        return $result->fetch();
    }

    /**
     * Get tests by patient
     */
    public function getByPatientId($patientId) {
        $query = "
            SELECT * FROM lab_test 
            WHERE patient_id = ? 
            ORDER BY test_date DESC
        ";
        
        $result = $this->database->query($query, [$patientId]);
        return $result->fetchAll();
    }

    /**
     * Submit test results
     */
    public function submitResults($id, $result) {
        $query = "
            UPDATE lab_test 
            SET 
                result = ?,
                result_status = 'completed',
                updated_at = NOW()
            WHERE id = ?
        ";

        $this->database->query($query, [$result, $id]);
        return true;
    }
}
