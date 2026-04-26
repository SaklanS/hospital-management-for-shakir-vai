<?php
/**
 * Base Layout Template - Modern Responsive Header
 * Used by all views to maintain consistent HTML structure
 */

// Load Auth helper for session management
require_once SRC_PATH . '/helpers/Auth.php';
use App\Helpers\Auth;

// Check if user is logged in
$auth = new Auth($db);
$user = $auth->getCurrentUser();

// Redirect to login if not authenticated
if (!$user) {
    header('Location: ' . BASE_URL . '?page=login');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Hospital Management System</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for Icons (optional) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?php echo ASSET_URL; ?>css/style.css">
    <style>
        [x-cloak] { display: none; }
        .smooth-transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    
    <!-- Modern Responsive Navbar -->
    <nav class="sticky top-0 z-50 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                
                <!-- Logo/Brand -->
                <div class="flex items-center gap-3">
                    <div class="text-2xl">🏥</div>
                    <div>
                        <h1 class="text-lg sm:text-xl font-bold text-white">Hospital MS</h1>
                        <p class="text-xs text-gray-400 hidden sm:block">Management System</p>
                    </div>
                </div>

                <!-- Desktop Menu (hidden on mobile) -->
                <div class="hidden lg:flex items-center gap-1">
                    <a href="<?php echo BASE_URL; ?>?page=dashboard" class="px-3 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition flex items-center gap-2">
                        <span>📊</span> Dashboard
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=patients" class="px-3 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition flex items-center gap-2">
                        <span>👥</span> Patients
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=doctors" class="px-3 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition flex items-center gap-2">
                        <span>🩺</span> Doctors
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=appointments" class="px-3 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition flex items-center gap-2">
                        <span>📅</span> Appointments
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=billing" class="px-3 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition flex items-center gap-2">
                        <span>💳</span> Billing
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=lab" class="px-3 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition flex items-center gap-2">
                        <span>🔬</span> Lab
                    </a>
                </div>

                <!-- Right Side: User Profile & Actions -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Theme Toggle -->
                    <button 
                        id="themeToggle" 
                        class="p-2 text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition"
                        title="Toggle Dark Mode"
                    >
                        🌙
                    </button>

                    <!-- User Dropdown (hidden on very small screens) -->
                    <div class="hidden sm:flex items-center gap-3 pl-3 sm:pl-4 border-l border-gray-700">
                        <div class="text-right">
                            <p class="text-sm font-semibold text-white">
                                <?php echo htmlspecialchars(explode(' ', $user['full_name'] ?? 'User')[0]); ?>
                            </p>
                            <p class="text-xs text-gray-400">
                                <?php echo ucfirst($user['user_type'] ?? 'user'); ?>
                            </p>
                        </div>
                        <a href="<?php echo BASE_URL; ?>?page=logout" class="px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium smooth-transition whitespace-nowrap">
                            Logout
                        </a>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <button 
                        id="mobileMenuToggle" 
                        class="lg:hidden p-2 text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition"
                        title="Toggle Menu"
                    >
                        ☰
                    </button>
                </div>
            </div>

            <!-- Mobile Menu (shown when toggled) -->
            <div id="mobileMenu" class="hidden lg:hidden pb-4 border-t border-gray-700">
                <div class="space-y-2 pt-4">
                    <a href="<?php echo BASE_URL; ?>?page=dashboard" class="block px-4 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition">
                        📊 Dashboard
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=patients" class="block px-4 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition">
                        👥 Patients
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=doctors" class="block px-4 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition">
                        🩺 Doctors
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=appointments" class="block px-4 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition">
                        📅 Appointments
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=billing" class="block px-4 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition">
                        💳 Billing
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=lab" class="block px-4 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg smooth-transition">
                        🔬 Lab
                    </a>
                    <hr class="border-gray-700 my-2">
                    <div class="px-4 py-2 text-sm font-semibold text-gray-300">
                        <?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?>
                    </div>
                    <a href="<?php echo BASE_URL; ?>?page=logout" class="block w-full px-4 py-2 text-sm font-medium text-center bg-red-600 hover:bg-red-700 text-white rounded-lg smooth-transition">
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1">

    <main>
        <div class="container">
            <?php if (isset($content)): ?>
                <?php echo $content; ?>
            <?php endif; ?>
        </div>
    </main>
    
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
    </footer>
    
    <script src="<?php echo ASSET_URL; ?>js/main.js"></script>
</body>
</html>
