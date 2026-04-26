<?php
/**
 * Login View
 */

require_once SRC_PATH . '/helpers/Auth.php';
use App\Helpers\Auth;

// Don't require login for this page
$errors = [];
$email = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $auth = new Auth($db);
    $userType = $_POST['user_type'] ?? 'patient';
    
    $result = $auth->login($_POST['email'] ?? '', $_POST['password'] ?? '', $userType);
    
    if ($result['success']) {
        header('Location: ' . BASE_URL . '?page=dashboard');
        exit();
    } else {
        $errors[] = $result['message'];
        $email = $_POST['email'] ?? '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo ASSET_URL; ?>css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>🏥 Hospital MS</h1>
            <p class="subtitle">Welcome to Hospital Management System</p>
            
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger">
                        <span>⚠</span>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <form method="POST" action="" class="login-form">
                <div class="form-group login-group">
                    <label for="user_type">Login As</label>
                    <select id="user_type" name="user_type" required>
                        <option value="patient">👤 Patient</option>
                        <option value="doctor">🩺 Doctor</option>
                    </select>
                </div>
                
                <div class="form-group login-group">
                    <label for="email">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo htmlspecialchars($email); ?>" 
                        placeholder="you@example.com" 
                        required
                    >
                </div>
                
                <div class="form-group login-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••" 
                        required
                    >
                </div>
                
                <button type="submit" class="btn btn-login">Sign In</button>
            </form>
            
            <div class="login-footer">
                Don't have an account? 
                <a href="<?php echo BASE_URL; ?>?page=register">Create an account</a>
                <br><br>
                <small>Make sure to select the correct login type above</small>
            </div>
        </div>
    </div>
    
    <button class="theme-toggle" id="themeToggle" title="Toggle Dark Mode">🌙</button>
    <script src="<?php echo ASSET_URL; ?>js/main.js"></script>
</body>
</html>
