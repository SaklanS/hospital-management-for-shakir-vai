<?php
/**
 * Appointment Model
 * Handles all appointment-related database operations
 */

namespace App\Models;

class Appointment {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Get all appointments with pagination
     */
    public function getAllPaginated($page = 1, $limit = ITEMS_PER_PAGE, $filters = []) {
        $page = intval($page) ?: 1;
        $limit = intval($limit) ?: ITEMS_PER_PAGE;
        $filters = (array) $filters;
        $offset = ($page - 1) * $limit;
        
        $query = "
            SELECT a.id, a.appointment_date, a.reason_for_visit, a.status, a.notes,
                   p.first_name as patient_first_name, p.last_name as patient_last_name, p.email as patient_email,
                   d.first_name as doctor_first_name, d.last_name as doctor_last_name, d.specialization,
                   a.created_at
            FROM appointment a
            JOIN patient p ON a.patient_id = p.id
            JOIN doctor d ON a.doctor_id = d.id
            WHERE 1=1
        ";
        $params = [];
        
        // Filter by patient
        if (!empty($filters['patient_id'])) {
            $query .= " AND a.patient_id = ?";
            $params[] = $filters['patient_id'];
        }
        
        // Filter by doctor
        if (!empty($filters['doctor_id'])) {
            $query .= " AND a.doctor_id = ?";
            $params[] = $filters['doctor_id'];
        }
        
        // Filter by status
        if (!empty($filters['status'])) {
            $query .= " AND a.status = ?";
            $params[] = $filters['status'];
        }
        
        // Filter by date range
        if (!empty($filters['date_from'])) {
            $query .= " AND DATE(a.appointment_date) >= ?";
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $query .= " AND DATE(a.appointment_date) <= ?";
            $params[] = $filters['date_to'];
        }
        
        $query .= " ORDER BY a.appointment_date DESC LIMIT " . intval($limit) . " OFFSET " . intval($offset);
        
        $result = $this->db->query($query, $params);
        return $result ? $result->fetchAll() : [];
    }
    
    /**
     * Get total appointment count
     */
    public function getTotalCount($filters = []) {
        $query = "
            SELECT COUNT(*) as total FROM appointment a
            JOIN patient p ON a.patient_id = p.id
            JOIN doctor d ON a.doctor_id = d.id
            WHERE 1=1
        ";
        $params = [];
        
        if (!empty($filters['patient_id'])) {
            $query .= " AND a.patient_id = ?";
            $params[] = $filters['patient_id'];
        }
        
        if (!empty($filters['doctor_id'])) {
            $query .= " AND a.doctor_id = ?";
            $params[] = $filters['doctor_id'];
        }
        
        if (!empty($filters['status'])) {
            $query .= " AND a.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['date_from'])) {
            $query .= " AND DATE(a.appointment_date) >= ?";
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $query .= " AND DATE(a.appointment_date) <= ?";
            $params[] = $filters['date_to'];
        }
        
        $result = $this->db->query($query, $params);
        if (!$result) return 0;
        $row = $result->fetch();
        return $row['total'] ?? 0;
    }
    
    /**
     * Get appointment by ID
     */
    public function getById($id) {
        $query = "
            SELECT a.*, 
                   p.first_name as patient_first_name, p.last_name as patient_last_name, 
                   p.email as patient_email, p.phone as patient_phone,
                   d.first_name as doctor_first_name, d.last_name as doctor_last_name, 
                   d.email as doctor_email, d.phone as doctor_phone, d.specialization
            FROM appointment a
            JOIN patient p ON a.patient_id = p.id
            JOIN doctor d ON a.doctor_id = d.id
            WHERE a.id = ?
        ";
        $result = $this->db->query($query, [$id]);
        return $result ? $result->fetch() : null;
    }
    
    /**
     * Get all patients for dropdown
     */
    public function getAllPatients() {
        $query = "SELECT id, CONCAT(first_name, ' ', last_name) as name FROM patient WHERE status = 'active' ORDER BY first_name";
        $result = $this->db->query($query);
        return $result ? $result->fetchAll() : [];
    }
    
    /**
     * Get all doctors for dropdown
     */
    public function getAllDoctors() {
        $query = "SELECT id, CONCAT(first_name, ' ', last_name) as name, specialization FROM doctor WHERE status = 'active' ORDER BY first_name";
        $result = $this->db->query($query);
        return $result ? $result->fetchAll() : [];
    }
    
    /**
     * Check if doctor is available at the requested time
     */
    public function isDoctorAvailable($doctorId, $appointmentDate, $excludeAppointmentId = null) {
        // Parse the appointment date
        $date = date('Y-m-d', strtotime($appointmentDate));
        $time = date('H:i', strtotime($appointmentDate));
        
        // Get doctor's availability
        $doctorQuery = "SELECT available_from, available_to FROM doctor WHERE id = ?";
        $doctorResult = $this->db->query($doctorQuery, [$doctorId]);
        if (!$doctorResult) {
            return false;
        }
        $doctor = $doctorResult->fetch();
        
        if (!$doctor) {
            return false;
        }
        
        // Check if time is within doctor's available hours
        $availFrom = $doctor['available_from'];
        $availTo = $doctor['available_to'];
        
        if ($time < $availFrom || $time >= $availTo) {
            return false;
        }
        
        // Check for conflicting appointments
        $query = "
            SELECT COUNT(*) as count FROM appointment
            WHERE doctor_id = ?
            AND DATE(appointment_date) = ?
            AND HOUR(appointment_date) = ?
            AND status NOT IN ('cancelled', 'no-show')
        ";
        
        $params = [$doctorId, $date, date('H', strtotime($appointmentDate))];
        
        if ($excludeAppointmentId) {
            $query .= " AND id != ?";
            $params[] = $excludeAppointmentId;
        }
        
        $queryResult = $this->db->query($query, $params);
        if (!$queryResult) {
            return true; // Assume available if query fails
        }
        $result = $queryResult->fetch();
        return $result['count'] == 0;
    }
    
    /**
     * Create new appointment
     */
    public function create($data) {
        $query = "
            INSERT INTO appointment (
                patient_id, doctor_id, appointment_date, reason_for_visit, status, notes
            ) VALUES (?, ?, ?, ?, ?, ?)
        ";
        
        $params = [
            $data['patient_id'],
            $data['doctor_id'],
            $data['appointment_date'],
            $data['reason_for_visit'] ?? '',
            $data['status'] ?? 'scheduled',
            $data['notes'] ?? ''
        ];
        
        $this->db->query($query, $params);
        return $this->db->lastInsertId();
    }
    
    /**
     * Update appointment
     */
    public function update($id, $data) {
        $updateFields = [];
        $params = [];
        
        $allowedFields = [
            'patient_id', 'doctor_id', 'appointment_date', 'reason_for_visit', 'status', 'notes'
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
            UPDATE appointment
            SET " . implode(', ', $updateFields) . "
            WHERE id = ?
        ";
        
        $this->db->query($query, $params);
        return $this->db->rowCount();
    }
    
    /**
     * Update appointment status
     */
    public function updateStatus($id, $status) {
        $query = "UPDATE appointment SET status = ? WHERE id = ?";
        $this->db->query($query, [$status, $id]);
        return $this->db->rowCount();
    }
    
    /**
     * Delete appointment
     */
    public function delete($id) {
        $query = "DELETE FROM appointment WHERE id = ?";
        $this->db->query($query, [$id]);
        return $this->db->rowCount();
    }
    
    /**
     * Get appointment statistics
     */
    public function getStatistics() {
        $stats = [];
        
        // Total scheduled
        $query = "SELECT COUNT(*) as count FROM appointment WHERE status = 'scheduled'";
        $result = $this->db->query($query);
        $stats['scheduled'] = ($result ? $result->fetch()['count'] : 0);
        
        // Total completed
        $query = "SELECT COUNT(*) as count FROM appointment WHERE status = 'completed'";
        $result = $this->db->query($query);
        $stats['completed'] = ($result ? $result->fetch()['count'] : 0);
        
        // Total cancelled
        $query = "SELECT COUNT(*) as count FROM appointment WHERE status = 'cancelled'";
        $result = $this->db->query($query);
        $stats['cancelled'] = ($result ? $result->fetch()['count'] : 0);
        
        // No-shows
        $query = "SELECT COUNT(*) as count FROM appointment WHERE status = 'no-show'";
        $result = $this->db->query($query);
        $stats['no_show'] = ($result ? $result->fetch()['count'] : 0);
        
        // Upcoming appointments (next 7 days)
        $query = "SELECT COUNT(*) as count FROM appointment WHERE status = 'scheduled' AND appointment_date BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)";
        $result = $this->db->query($query);
        $stats['upcoming'] = ($result ? $result->fetch()['count'] : 0);
        
        return $stats;
    }
    
    /**
     * Get today's appointments
     */
    public function getTodayAppointments() {
        $query = "
            SELECT a.id, a.appointment_date, a.status,
                   p.first_name as patient_first_name, p.last_name as patient_last_name,
                   d.first_name as doctor_first_name, d.last_name as doctor_last_name
            FROM appointment a
            JOIN patient p ON a.patient_id = p.id
            JOIN doctor d ON a.doctor_id = d.id
            WHERE DATE(a.appointment_date) = CURDATE()
            ORDER BY a.appointment_date ASC
        ";
        $result = $this->db->query($query);
        return $result ? $result->fetchAll() : [];
    }
}
