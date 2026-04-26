<?php
/**
 * Dashboard View - Modern Responsive Design
 * Main dashboard for authenticated users
 */
include VIEWS_PATH . '/layouts/header.php';

// Load models for statistics
require_once SRC_PATH . '/models/Patient.php';
require_once SRC_PATH . '/models/Doctor.php';
require_once SRC_PATH . '/models/Appointment.php';
require_once SRC_PATH . '/models/Billing.php';

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Billing;

// Initialize models and get statistics
$patientModel = new Patient($db);
$doctorModel = new Doctor($db);
$appointmentModel = new Appointment($db);
$billingModel = new Billing($db);

$totalPatients = $patientModel->getTotalCount();
$totalDoctors = $doctorModel->getTotalCount();
$todayAppointments = count($appointmentModel->getTodayAppointments());
$pendingBills = $billingModel->getTotalCount(['status' => 'pending']);

// Get statistics
$patientStats = $patientModel->getStatistics();
$doctorStats = $doctorModel->getStatistics();
?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        
        <!-- Welcome Section -->
        <div class="mb-8 sm:mb-10">
            <div class="flex items-center justify-between mb-2">
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white">
                    👋 Welcome back, <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                        <?php echo htmlspecialchars(explode(' ', $user['full_name'] ?? 'User')[0]); ?>
                    </span>
                </h1>
            </div>
            <p class="text-gray-600 dark:text-gray-400 flex items-center gap-2">
                <span class="inline-block w-2 h-2 bg-green-500 rounded-full"></span>
                <?php echo date('l, F j, Y'); ?> • System Status: <span class="text-green-600 font-semibold">Operational</span>
            </p>
        </div>

        <!-- Main Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
            
            <!-- Patients Card -->
            <div class="group relative overflow-hidden rounded-xl bg-white dark:bg-gray-800 shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-blue-500">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-2">👥 Total Patients</p>
                        <p class="text-4xl font-bold text-gray-900 dark:text-white"><?php echo $totalPatients; ?></p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">
                            <span class="text-green-600 font-semibold">↑ <?php echo $patientStats['active']; ?></span> active
                        </p>
                    </div>
                    <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-lg text-2xl">👥</div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>

            <!-- Doctors Card -->
            <div class="group relative overflow-hidden rounded-xl bg-white dark:bg-gray-800 shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-purple-500">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-2">🩺 Total Doctors</p>
                        <p class="text-4xl font-bold text-gray-900 dark:text-white"><?php echo $totalDoctors; ?></p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">
                            <span class="text-green-600 font-semibold">↑ <?php echo $doctorStats['active'] ?? 0; ?></span> available
                        </p>
                    </div>
                    <div class="p-3 bg-purple-100 dark:bg-purple-900/30 rounded-lg text-2xl">🩺</div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>

            <!-- Appointments Card -->
            <div class="group relative overflow-hidden rounded-xl bg-white dark:bg-gray-800 shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-cyan-500">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-2">📅 Today's Appointments</p>
                        <p class="text-4xl font-bold text-gray-900 dark:text-white"><?php echo $todayAppointments; ?></p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">
                            <span class="text-orange-600 font-semibold">→ Manage</span>
                        </p>
                    </div>
                    <div class="p-3 bg-cyan-100 dark:bg-cyan-900/30 rounded-lg text-2xl">📅</div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-r from-cyan-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>

            <!-- Billing Card -->
            <div class="group relative overflow-hidden rounded-xl bg-white dark:bg-gray-800 shadow-md hover:shadow-xl transition-all duration-300 p-6 border-l-4 border-emerald-500">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-2">💳 Pending Bills</p>
                        <p class="text-4xl font-bold text-gray-900 dark:text-white"><?php echo $pendingBills; ?></p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">
                            <span class="text-red-600 font-semibold">⚡ Action needed</span>
                        </p>
                    </div>
                    <div class="p-3 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg text-2xl">💳</div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>
        </div>

        <!-- Quick Actions & Info Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            
            <!-- Quick Actions -->
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    ⚡ Quick Actions
                </h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <a href="<?php echo BASE_URL; ?>?page=patients&action=create" class="flex flex-col items-center gap-2 p-4 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 hover:shadow-md transition-all duration-300 group">
                        <span class="text-2xl group-hover:scale-110 transition-transform">➕</span>
                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300 text-center">New Patient</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=doctors&action=create" class="flex flex-col items-center gap-2 p-4 rounded-lg bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 hover:shadow-md transition-all duration-300 group">
                        <span class="text-2xl group-hover:scale-110 transition-transform">🩺</span>
                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300 text-center">Add Doctor</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=appointments&action=create" class="flex flex-col items-center gap-2 p-4 rounded-lg bg-gradient-to-br from-cyan-50 to-cyan-100 dark:from-cyan-900/20 dark:to-cyan-800/20 hover:shadow-md transition-all duration-300 group">
                        <span class="text-2xl group-hover:scale-110 transition-transform">📅</span>
                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300 text-center">Book Appointment</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=patients" class="flex flex-col items-center gap-2 p-4 rounded-lg bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-800/20 hover:shadow-md transition-all duration-300 group">
                        <span class="text-2xl group-hover:scale-110 transition-transform">👥</span>
                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300 text-center">View Patients</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=billing" class="flex flex-col items-center gap-2 p-4 rounded-lg bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 hover:shadow-md transition-all duration-300 group">
                        <span class="text-2xl group-hover:scale-110 transition-transform">💰</span>
                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300 text-center">Billing</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=lab" class="flex flex-col items-center gap-2 p-4 rounded-lg bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 hover:shadow-md transition-all duration-300 group">
                        <span class="text-2xl group-hover:scale-110 transition-transform">🔬</span>
                        <span class="text-xs font-medium text-gray-700 dark:text-gray-300 text-center">Lab Tests</span>
                    </a>
                </div>
            </div>

            <!-- User Profile Card -->
            <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl shadow-md p-6 text-white">
                <h2 class="text-lg font-bold mb-4">Your Account</h2>
                <div class="space-y-3">
                    <div class="bg-white/10 rounded-lg p-3 backdrop-blur-sm">
                        <p class="text-xs opacity-80 mb-1">Name</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?></p>
                    </div>
                    <div class="bg-white/10 rounded-lg p-3 backdrop-blur-sm">
                        <p class="text-xs opacity-80 mb-1">Email</p>
                        <p class="font-semibold text-sm break-all"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    <div class="bg-white/10 rounded-lg p-3 backdrop-blur-sm">
                        <p class="text-xs opacity-80 mb-1">Role</p>
                        <div class="flex items-center gap-2">
                            <span class="inline-block w-2 h-2 bg-green-400 rounded-full"></span>
                            <p class="font-semibold"><?php echo ucfirst($user['user_type'] ?? 'user'); ?></p>
                        </div>
                    </div>
                </div>
                <button onclick="window.location.href='<?php echo BASE_URL; ?>?page=logout'" class="w-full mt-4 bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg font-medium transition-colors duration-300">
                    Logout
                </button>
            </div>
        </div>

        <!-- Information Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- System Status -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    🔧 System Status
                </h2>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <span class="text-gray-700 dark:text-gray-300">Database Connection</span>
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-semibold rounded">
                            ✓ Active
                        </span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <span class="text-gray-700 dark:text-gray-300">API Services</span>
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-semibold rounded">
                            ✓ Running
                        </span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <span class="text-gray-700 dark:text-gray-300">Session Security</span>
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-semibold rounded">
                            ✓ Secure
                        </span>
                    </div>
                </div>
            </div>

            <!-- Help & Support -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    📞 Need Help?
                </h2>
                <div class="space-y-2">
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Contact us for assistance with the system</p>
                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-blue-900/20 dark:to-purple-900/20 rounded-lg p-4 mt-3">
                        <p class="text-sm font-medium text-gray-900 dark:text-white mb-2">📧 Support Email</p>
                        <p class="text-gray-700 dark:text-gray-300 text-sm">support@hospital.local</p>
                    </div>
                    <div class="bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20 rounded-lg p-4 mt-2">
                        <p class="text-sm font-medium text-gray-900 dark:text-white mb-2">📚 Documentation</p>
                        <p class="text-gray-700 dark:text-gray-300 text-sm">Check the help center for guides</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
include VIEWS_PATH . '/layouts/footer.php';
?>
