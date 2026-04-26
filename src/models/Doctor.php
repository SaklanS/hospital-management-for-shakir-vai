<?php
/**
 * Doctor Model
 * Handles all doctor-related database operations
 */

namespace App\Models;

class Doctor {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Get all doctors with pagination
     */
    public function getAllPaginated($page = 1, $limit = ITEMS_PER_PAGE, $search = '', $specialization = '') {
        $page = intval($page) ?: 1;
        $limit = intval($limit) ?: ITEMS_PER_PAGE;
        $search = strval($search) ?? '';
        $specialization = strval($specialization) ?? '';
        $offset = ($page - 1) * $limit;
        
        $query = "
            SELECT id, first_name, last_name, email, phone, specialization, 
                   license_number, available_from, available_to, status
            FROM doctor
            WHERE 1=1
        ";
        $params = [];
        
        if ($search) {
            $search = "%{$search}%";
            $query .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ? OR license_number LIKE ?)";
            $params = array_merge($params, [$search, $search, $search, $search, $search]);
        }
        
        if ($specialization && $specialization !== 'all') {
            $query .= " AND specialization = ?";
            $params[] = $specialization;
        }
        
        $query .= " ORDER BY created_at DESC LIMIT " . intval($limit) . " OFFSET " . intval($offset);
        
        $result = $this->db->query($query, $params);
        return $result ? $result->fetchAll() : [];
    }
    
    /**
     * Get total doctor count
     */
    public function getTotalCount($search = '', $specialization = '') {
        $query = "SELECT COUNT(*) as total FROM doctor WHERE 1=1";
        $params = [];
        
        if ($search) {
            $search = "%{$search}%";
            $query .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ? OR license_number LIKE ?)";
            $params = array_merge($params, [$search, $search, $search, $search, $search]);
        }
        
        if ($specialization && $specialization !== 'all') {
            $query .= " AND specialization = ?";
            $params[] = $specialization;
        }
        
        $queryResult = $this->db->query($query, $params);
        $result = $queryResult ? $queryResult->fetch() : null;
        return $result['total'] ?? 0;
    }
    
    /**
     * Get doctor by ID
     */
    public function getById($id) {
        $query = "SELECT * FROM doctor WHERE id = ?";
        $result = $this->db->query($query, [$id]);
        return $result ? $result->fetch() : null;
    }
    
    /**
     * Get doctor by email
     */
    public function getByEmail($email) {
        $query = "SELECT * FROM doctor WHERE email = ?";
        $result = $this->db->query($query, [$email]);
        return $result ? $result->fetch() : null;
    }
    
    /**
     * Get all unique specializations
     */
    public function getSpecializations() {
        $query = "SELECT DISTINCT specialization FROM doctor WHERE specialization IS NOT NULL ORDER BY specialization";
        $result = $this->db->query($query);
        return $result ? $result->fetchAll() : [];
    }
    
    /**
     * Create new doctor
     */
    public function create($data) {
        $query = "
            INSERT INTO doctor (
                email, password_hash, first_name, last_name, specialization,
                license_number, phone, qualification, available_from, available_to, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";
        
        $params = [
            $data['email'],
            $data['password_hash'] ?? password_hash($data['password'], PASSWORD_BCRYPT),
            $data['first_name'],
            $data['last_name'],
            $data['specialization'] ?? null,
            $data['license_number'] ?? null,
            $data['phone'] ?? null,
            $data['qualification'] ?? null,
            $data['available_from'] ?? '09:00',
            $data['available_to'] ?? '17:00',
            $data['status'] ?? 'active'
        ];
        
        $this->db->query($query, $params);
        return $this->db->lastInsertId();
    }
    
    /**
     * Update doctor
     */
    public function update($id, $data) {
        // Build dynamic update query
        $updateFields = [];
        $params = [];
        
        $allowedFields = [
            'first_name', 'last_name', 'phone', 'specialization',
            'license_number', 'qualification', 'available_from',
            'available_to', 'status'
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
            UPDATE doctor
            SET " . implode(', ', $updateFields) . "
            WHERE id = ?
        ";
        
        $this->db->query($query, $params);
        return $this->db->rowCount();
    }
    
    /**
     * Update doctor password
     */
    public function updatePassword($id, $newPassword) {
        $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $query = "UPDATE doctor SET password_hash = ? WHERE id = ?";
        $this->db->query($query, [$passwordHash, $id]);
        return $this->db->rowCount();
    }
    
    /**
     * Delete doctor
     */
    public function delete($id) {
        $query = "DELETE FROM doctor WHERE id = ?";
        $this->db->query($query, [$id]);
        return $this->db->rowCount();
    }
    
    /**
     * Get doctor statistics
     */
    public function getStatistics() {
        $stats = [];
        
        // Total active doctors
        $query = "SELECT COUNT(*) as count FROM doctor WHERE status = 'active'";
        $result = $this->db->query($query);
        $stats['active'] = ($result ? $result->fetch()['count'] : 0);
        
        // Total inactive doctors
        $query = "SELECT COUNT(*) as count FROM doctor WHERE status = 'inactive'";
        $result = $this->db->query($query);
        $stats['inactive'] = ($result ? $result->fetch()['count'] : 0);
        
        // Doctors by specialization (top 5)
        $query = "SELECT specialization, COUNT(*) as count FROM doctor GROUP BY specialization ORDER BY count DESC LIMIT 5";
        $result = $this->db->query($query);
        $stats['by_specialization'] = ($result ? $result->fetchAll() : []);
        
        // Total appointments
        $query = "SELECT COUNT(*) as count FROM appointment WHERE doctor_id IN (SELECT id FROM doctor)";
        $result = $this->db->query($query);
        $stats['appointments'] = ($result ? $result->fetch()['count'] : 0);
        
        return $stats;
    }
}
