<?php
/**
 * Authentication Helper Class
 * Handles login, logout, password hashing, and session management
 */

namespace App\Helpers;

class Auth {
    private $db;
    const SESSION_TIMEOUT = 30; // minutes
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Register a new user (patient or doctor)
     * 
     * @param array $data User data (email, password, first_name, last_name, user_type)
     * @param string $userType 'patient' or 'doctor'
     * @return array Response array with success status and message
     */
    public function register($data, $userType = 'patient') {
        // Validation
        if (!isset($data['email']) || !isset($data['password']) || !isset($data['first_name']) || !isset($data['last_name'])) {
            return ['success' => false, 'message' => 'All fields are required'];
        }
        
        // Validate email
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }
        
        // Validate password strength
        if (strlen($data['password']) < 8) {
            return ['success' => false, 'message' => 'Password must be at least 8 characters'];
        }
        
        // Check if email already exists
        $table = ($userType === 'doctor') ? 'doctor' : 'patient';
        $this->db->query("SELECT id FROM {$table} WHERE email = ?", [$data['email']]);
        if ($this->db->rowCount() > 0) {
            return ['success' => false, 'message' => 'Email already registered'];
        }
        
        // Hash password
        $passwordHash = password_hash($data['password'], PASSWORD_BCRYPT);
        
        // Prepare insert data
        $insertData = [
            'email' => $data['email'],
            'password_hash' => $passwordHash,
            'first_name' => trim($data['first_name']),
            'last_name' => trim($data['last_name']),
            'status' => 'active'
        ];
        
        // Add doctor-specific fields
        if ($userType === 'doctor') {
            if (isset($data['specialization'])) {
                $insertData['specialization'] = $data['specialization'];
            }
            if (isset($data['license_number'])) {
                $insertData['license_number'] = $data['license_number'];
            }
        }
        
        // Insert into database
        $columns = implode(', ', array_keys($insertData));
        $placeholders = implode(', ', array_fill(0, count($insertData), '?'));
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        
        if ($this->db->query($sql, array_values($insertData))) {
            $userId = $this->db->lastInsertId();
            return [
                'success' => true,
                'message' => 'Registration successful',
                'user_id' => $userId,
                'user_type' => $userType
            ];
        } else {
            return ['success' => false, 'message' => 'Registration failed. Please try again.'];
        }
    }
    
    /**
     * Login user
     * 
     * @param string $email User email
     * @param string $password User password
     * @param string $userType 'patient' or 'doctor' - if specified, only that type can login
     * @return array Response array with success status and message
     */
    public function login($email, $password, $userType = null) {
        // Validate inputs
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Email and password are required'];
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }
        
        // Check login attempts (simple rate limiting)
        if ($this->checkLoginAttempts($email)) {
            return ['success' => false, 'message' => 'Too many login attempts. Please try again later.'];
        }
        
        // Try patient login first
        $user = null;
        $type = null;
        
        if ($userType === null || $userType === 'patient') {
            $this->db->query("SELECT id, email, password_hash, first_name, last_name, status FROM patient WHERE email = ? AND status = 'active'", [$email]);
            if ($this->db->rowCount() > 0) {
                $user = $this->db->fetch();
                $type = 'patient';
            }
        }
        
        // If not found, try doctor login
        if ($user === null && ($userType === null || $userType === 'doctor')) {
            $this->db->query("SELECT id, email, password_hash, first_name, last_name, status FROM doctor WHERE email = ? AND status = 'active'", [$email]);
            if ($this->db->rowCount() > 0) {
                $user = $this->db->fetch();
                $type = 'doctor';
            }
        }
        
        // User not found
        if ($user === null) {
            $this->recordLoginAttempt($email, false);
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            $this->recordLoginAttempt($email, false);
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        // Regenerate session to prevent session fixation
        session_regenerate_id(true);
        
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['user_type'] = $type;
        $_SESSION['login_time'] = time();
        $_SESSION['ip_address'] = $this->getClientIp();
        $_SESSION['user_agent'] = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);
        
        // Clear login attempts
        $this->clearLoginAttempts($email);
        
        // Log audit
        $this->auditLog($user['id'], $type, 'login', $type, $user['id']);
        
        return [
            'success' => true,
            'message' => 'Login successful',
            'user_id' => $user['id'],
            'user_type' => $type
        ];
    }
    
    /**
     * Check if user is logged in
     * 
     * @return bool
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && $this->validateSession();
    }
    
    /**
     * Validate current session
     * 
     * @return bool
     */
    private function validateSession() {
        // Check if session has expired
        if (isset($_SESSION['login_time'])) {
            if (time() - $_SESSION['login_time'] > (self::SESSION_TIMEOUT * 60)) {
                $this->logout();
                return false;
            }
        }
        
        // Check IP address (basic security)
        if (isset($_SESSION['ip_address'])) {
            if ($_SESSION['ip_address'] !== $this->getClientIp()) {
                $this->logout();
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Logout user
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            // Log audit
            $this->auditLog(
                $_SESSION['user_id'],
                $_SESSION['user_type'] ?? 'unknown',
                'logout',
                $_SESSION['user_type'] ?? 'unknown',
                $_SESSION['user_id']
            );
        }
        
        // Destroy session
        session_destroy();
        return true;
    }
    
    /**
     * Get current logged-in user
     * 
     * @return array|null
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'email' => $_SESSION['email'],
            'first_name' => $_SESSION['first_name'],
            'last_name' => $_SESSION['last_name'],
            'user_type' => $_SESSION['user_type'],
            'full_name' => $_SESSION['first_name'] . ' ' . $_SESSION['last_name']
        ];
    }
    
    /**
     * Check login attempts for rate limiting
     * 
     * @param string $email
     * @return bool True if too many attempts
     */
    private function checkLoginAttempts($email) {
        $key = 'login_attempts_' . md5($email);
        if (!isset($_SESSION[$key])) {
            return false;
        }
        
        $attempts = $_SESSION[$key]['count'] ?? 0;
        $timestamp = $_SESSION[$key]['time'] ?? time();
        
        // Reset after 15 minutes
        if (time() - $timestamp > 900) {
            unset($_SESSION[$key]);
            return false;
        }
        
        return $attempts >= MAX_LOGIN_ATTEMPTS;
    }
    
    /**
     * Record login attempt
     * 
     * @param string $email
     * @param bool $success
     */
    private function recordLoginAttempt($email, $success = false) {
        if ($success) {
            $key = 'login_attempts_' . md5($email);
            unset($_SESSION[$key]);
            return;
        }
        
        $key = 'login_attempts_' . md5($email);
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 0, 'time' => time()];
        }
        
        $_SESSION[$key]['count']++;
    }
    
    /**
     * Clear login attempts
     * 
     * @param string $email
     */
    private function clearLoginAttempts($email) {
        $key = 'login_attempts_' . md5($email);
        unset($_SESSION[$key]);
    }
    
    /**
     * Get client IP address
     * 
     * @return string
     */
    private function getClientIp() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        }
        return $_SERVER['REMOTE_ADDR'] ?? '';
    }
    
    /**
     * Audit log for HIPAA compliance
     * 
     * @param int $userId
     * @param string $userType
     * @param string $action
     * @param string $entityType
     * @param int $entityId
     */
    private function auditLog($userId, $userType, $action, $entityType, $entityId) {
        $sql = "INSERT INTO audit_log (user_id, user_type, action, entity_type, entity_id, ip_address, user_agent, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $this->db->query($sql, [
            $userId,
            $userType,
            $action,
            $entityType,
            $entityId,
            $this->getClientIp(),
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)
        ]);
    }
    
    /**
     * Check if user has specific role
     * 
     * @param string $role 'patient' or 'doctor'
     * @return bool
     */
    public function hasRole($role) {
        return $this->isLoggedIn() && $_SESSION['user_type'] === $role;
    }
    
    /**
     * Require user to be logged in
     * Redirects to login if not authenticated
     */
    public static function requireLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
    }
    
    /**
     * Require specific role
     * Redirects to home if user doesn't have required role
     * 
     * @param string $role
     */
    public function requireRole($role) {
        if (!$this->hasRole($role)) {
            header('Location: ' . BASE_URL . '?page=dashboard');
            exit();
        }
    }
}
