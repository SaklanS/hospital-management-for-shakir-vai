<?php
/**
 * Registration View - Doctor Registration
 */

// Load Auth helper
require_once SRC_PATH . '/helpers/Auth.php';
use App\Helpers\Auth;

$errors = [];
$success = '';
$formData = [];

// Get current values
foreach (['email', 'first_name', 'last_name', 'phone', 'specialization', 'license_number', 'qualification'] as $field) {
    $formData[$field] = $_POST[$field] ?? '';
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new Auth($db);
    
    // Validate form
    if (empty($_POST['email'])) {
        $errors[] = 'Email is required';
    }
    if (empty($_POST['password'])) {
        $errors[] = 'Password is required';
    } elseif ($_POST['password'] !== ($_POST['password_confirm'] ?? '')) {
        $errors[] = 'Passwords do not match';
    }
    if (empty($_POST['first_name'])) {
        $errors[] = 'First name is required';
    }
    if (empty($_POST['last_name'])) {
        $errors[] = 'Last name is required';
    }
    if (empty($_POST['license_number'])) {
        $errors[] = 'License number is required';
    }
    if (empty($_POST['specialization'])) {
        $errors[] = 'Specialization is required';
    }
    
    // If no validation errors, try to register
    if (empty($errors)) {
        $result = $auth->register([
            'email' => $_POST['email'],
            'password' => $_POST['password'],
            'first_name' => $_POST['first_name'],
            'last_name' => $_POST['last_name'],
            'phone' => $_POST['phone'] ?? null,
            'specialization' => $_POST['specialization'],
            'license_number' => $_POST['license_number'],
            'qualification' => $_POST['qualification'] ?? null,
        ], 'doctor');
        
        if ($result['success']) {
            $success = 'Registration successful! You can now <a href="' . BASE_URL . '?page=login">log in here</a>';
            $formData = [];
        } else {
            $errors[] = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Registration - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo ASSET_URL; ?>css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box" style="max-width: 600px;">
            <h1>🏥 Doctor Registration</h1>
            <p class="subtitle">Create your doctor account</p>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <span>✓</span>
                    <span><?php echo $success; ?></span>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger">
                        <span>✗</span>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <form method="POST" action="" class="registration-form">
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input 
                            type="text" 
                            id="first_name" 
                            name="first_name" 
                            value="<?php echo htmlspecialchars($formData['first_name']); ?>" 
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input 
                            type="text" 
                            id="last_name" 
                            name="last_name" 
                            value="<?php echo htmlspecialchars($formData['last_name']); ?>" 
                            required
                        >
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo htmlspecialchars($formData['email']); ?>" 
                        placeholder="doctor@example.com" 
                        required
                    >
                </div>
                
                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Min. 8 characters" 
                            required
                        >
                        <small style="color: var(--text-secondary);">Must be at least 8 characters</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="password_confirm">Confirm Password *</label>
                        <input 
                            type="password" 
                            id="password_confirm" 
                            name="password_confirm" 
                            placeholder="Confirm password" 
                            required
                        >
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input 
                        type="text" 
                        id="phone" 
                        name="phone" 
                        value="<?php echo htmlspecialchars($formData['phone']); ?>" 
                        placeholder="+1 (555) 000-0000"
                    >
                </div>
                
                <div class="form-group">
                    <label for="specialization">Specialization *</label>
                    <select id="specialization" name="specialization" required>
                        <option value="">Select specialization</option>
                        <option value="General Practice" <?php echo isset($_POST['specialization']) && $_POST['specialization'] === 'General Practice' ? 'selected' : ''; ?>>General Practice</option>
                        <option value="Cardiology" <?php echo isset($_POST['specialization']) && $_POST['specialization'] === 'Cardiology' ? 'selected' : ''; ?>>Cardiology</option>
                        <option value="Neurology" <?php echo isset($_POST['specialization']) && $_POST['specialization'] === 'Neurology' ? 'selected' : ''; ?>>Neurology</option>
                        <option value="Orthopedics" <?php echo isset($_POST['specialization']) && $_POST['specialization'] === 'Orthopedics' ? 'selected' : ''; ?>>Orthopedics</option>
                        <option value="Pediatrics" <?php echo isset($_POST['specialization']) && $_POST['specialization'] === 'Pediatrics' ? 'selected' : ''; ?>>Pediatrics</option>
                        <option value="Surgery" <?php echo isset($_POST['specialization']) && $_POST['specialization'] === 'Surgery' ? 'selected' : ''; ?>>Surgery</option>
                        <option value="Oncology" <?php echo isset($_POST['specialization']) && $_POST['specialization'] === 'Oncology' ? 'selected' : ''; ?>>Oncology</option>
                        <option value="Dermatology" <?php echo isset($_POST['specialization']) && $_POST['specialization'] === 'Dermatology' ? 'selected' : ''; ?>>Dermatology</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="license_number">Medical License Number *</label>
                    <input 
                        type="text" 
                        id="license_number" 
                        name="license_number" 
                        value="<?php echo htmlspecialchars($formData['license_number']); ?>" 
                        placeholder="e.g., MD-12345678" 
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="qualification">Qualifications & Education</label>
                    <textarea 
                        id="qualification" 
                        name="qualification" 
                        placeholder="List your qualifications, degrees, and certifications..."
                    ><?php echo htmlspecialchars($formData['qualification']); ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-signup" style="width: 100%; margin-top: 1.5rem;">Create Doctor Account</button>
            </form>
            
            <div class="login-footer">
                Already have an account? 
                <a href="<?php echo BASE_URL; ?>?page=login">Sign in here</a>
            </div>
        </div>
    </div>
    
    <button class="theme-toggle" id="themeToggle" title="Toggle Dark Mode">🌙</button>
    <script src="<?php echo ASSET_URL; ?>js/main.js"></script>
</body>
</html>
