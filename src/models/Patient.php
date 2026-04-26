<?php
/**
 * Patient Model
 * Handles all patient-related database operations
 */

namespace App\Models;

class Patient {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Get all patients with pagination
     */
    public function getAllPaginated($page = 1, $limit = ITEMS_PER_PAGE, $search = '') {
        $page = intval($page) ?: 1;
        $limit = intval($limit) ?: ITEMS_PER_PAGE;
        $search = strval($search) ?? '';
        $offset = ($page - 1) * $limit;
        
        if ($search) {
            $search = "%{$search}%";
            $sql = "SELECT id, first_name, last_name, email, phone, gender, date_of_birth, status
                FROM patient
                WHERE (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ?)
                AND deleted_at IS NULL
                ORDER BY created_at DESC
                LIMIT " . intval($limit) . " OFFSET " . intval($offset);
            $result = $this->db->query($sql, [$search, $search, $search, $search]);
            return $result ? $result->fetchAll() : [];
        }
        
        $sql = "SELECT id, first_name, last_name, email, phone, gender, date_of_birth, status
            FROM patient
            WHERE deleted_at IS NULL
            ORDER BY created_at DESC
            LIMIT " . intval($limit) . " OFFSET " . intval($offset);
        $result = $this->db->query($sql);
        return $result ? $result->fetchAll() : [];
    }
    
    /**
     * Get total patient count
     */
    public function getTotalCount($search = '') {
        if ($search) {
            $search = "%{$search}%";
            $query = "
                SELECT COUNT(*) as total FROM patient
                WHERE (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ?)
                AND deleted_at IS NULL
            ";
            $queryResult = $this->db->query($query, [$search, $search, $search, $search]);
            $result = $queryResult ? $queryResult->fetch() : null;
        } else {
            $query = "SELECT COUNT(*) as total FROM patient WHERE deleted_at IS NULL";
            $queryResult = $this->db->query($query);
            $result = $queryResult ? $queryResult->fetch() : null;
        }
        
        return $result['total'] ?? 0;
    }
    
    /**
     * Get patient by ID
     */
    public function getById($id) {
        $query = "
            SELECT * FROM patient
            WHERE id = ? AND deleted_at IS NULL
        ";
        $result = $this->db->query($query, [$id]);
        return $result ? $result->fetch() : null;
    }
    
    /**
     * Get patient by email
     */
    public function getByEmail($email) {
        $query = "
            SELECT * FROM patient
            WHERE email = ? AND deleted_at IS NULL
        ";
        $result = $this->db->query($query, [$email]);
        return $result ? $result->fetch() : null;
    }
    
    /**
     * Create new patient
     */
    public function create($data) {
        $query = "
            INSERT INTO patient (
                email, password_hash, first_name, last_name, date_of_birth,
                gender, phone, address, city, state, postal_code,
                medical_history, allergies, emergency_contact, emergency_phone, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";
        
        $params = [
            $data['email'],
            $data['password_hash'] ?? password_hash($data['password'], PASSWORD_BCRYPT),
            $data['first_name'],
            $data['last_name'],
            $data['date_of_birth'] ?? null,
            $data['gender'] ?? null,
            $data['phone'] ?? null,
            $data['address'] ?? null,
            $data['city'] ?? null,
            $data['state'] ?? null,
            $data['postal_code'] ?? null,
            $data['medical_history'] ?? null,
            $data['allergies'] ?? null,
            $data['emergency_contact'] ?? null,
            $data['emergency_phone'] ?? null,
            $data['status'] ?? 'active'
        ];
        
        $this->db->query($query, $params);
        return $this->db->lastInsertId();
    }
    
    /**
     * Update patient
     */
    public function update($id, $data) {
        // Build dynamic update query
        $updateFields = [];
        $params = [];
        
        $allowedFields = [
            'first_name', 'last_name', 'phone', 'date_of_birth', 'gender',
            'address', 'city', 'state', 'postal_code', 'medical_history',
            'allergies', 'emergency_contact', 'emergency_phone', 'status'
        ];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateFields[] = "$field = ?";
                $params[] = $data[$field];
            }
        }
        
        if (empty($updateFields)) {
            return false;
        }
        
        $params[] = $id;
        
        $query = "
            UPDATE patient
            SET " . implode(', ', $updateFields) . "
            WHERE id = ? AND deleted_at IS NULL
        ";
        
        $this->db->query($query, $params);
        return $this->db->rowCount();
    }
    
    /**
     * Update patient password
     */
    public function updatePassword($id, $newPassword) {
        $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $query = "
            UPDATE patient
            SET password_hash = ?
            WHERE id = ? AND deleted_at IS NULL
        ";
        $this->db->query($query, [$passwordHash, $id]);
        return $this->db->rowCount();
    }
    
    /**
     * Soft delete patient
     */
    public function delete($id) {
        $query = "
            UPDATE patient
            SET deleted_at = NOW()
            WHERE id = ? AND deleted_at IS NULL
        ";
        $this->db->query($query, [$id]);
        return $this->db->rowCount();
    }
    
    /**
     * Restore deleted patient
     */
    public function restore($id) {
        $query = "
            UPDATE patient
            SET deleted_at = NULL
            WHERE id = ?
        ";
        $this->db->query($query, [$id]);
        return $this->db->rowCount();
    }
    
    /**
     * Get patient statistics
     */
    public function getStatistics() {
        $stats = [];
        
        // Total active patients
        $query = "SELECT COUNT(*) as count FROM patient WHERE status = 'active' AND deleted_at IS NULL";
        $result = $this->db->query($query);
        $stats['active'] = ($result ? $result->fetch()['count'] : 0);
        
        // Total inactive patients
        $query = "SELECT COUNT(*) as count FROM patient WHERE status = 'inactive' AND deleted_at IS NULL";
        $result = $this->db->query($query);
        $stats['inactive'] = ($result ? $result->fetch()['count'] : 0);
        
        // Total appointments
        $query = "SELECT COUNT(*) as count FROM appointment WHERE patient_id IN (SELECT id FROM patient WHERE deleted_at IS NULL)";
        $result = $this->db->query($query);
        $stats['appointments'] = ($result ? $result->fetch()['count'] : 0);
        
        // Pending bills
        $query = "SELECT COUNT(*) as count FROM billing WHERE patient_id IN (SELECT id FROM patient WHERE deleted_at IS NULL) AND payment_status = 'pending'";
        $result = $this->db->query($query);
        $stats['pending_bills'] = ($result ? $result->fetch()['count'] : 0);
        
        return $stats;
    }
}
