<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-2">
                    👥 Patient Management
                </h1>
                <p class="text-gray-600 dark:text-gray-400">Manage and track all patient records</p>
            </div>
            <a href="<?php echo BASE_URL; ?>?page=patients&action=create" class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg smooth-transition flex items-center justify-center gap-2">
                <span>➕</span> New Patient
            </a>
        </div>

        <!-- Alerts -->
        <?php if (isset($_GET['deleted'])): ?>
            <div class="mb-6 p-4 bg-green-100 dark:bg-green-900/30 border border-green-300 dark:border-green-700 text-green-800 dark:text-green-300 rounded-lg">
                ✓ Patient deleted successfully
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="mb-6 p-4 bg-red-100 dark:bg-red-900/30 border border-red-300 dark:border-red-700 text-red-800 dark:text-red-300 rounded-lg">
                ✗ <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-2">Active Patients</p>
                <p class="text-4xl font-bold text-gray-900 dark:text-white"><?php echo $stats['active']; ?></p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-purple-500">
                <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-2">Inactive Patients</p>
                <p class="text-4xl font-bold text-gray-900 dark:text-white"><?php echo $stats['inactive']; ?></p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-cyan-500">
                <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-2">Total Appointments</p>
                <p class="text-4xl font-bold text-gray-900 dark:text-white"><?php echo $stats['appointments']; ?></p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border-l-4 border-orange-500">
                <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-2">Pending Bills</p>
                <p class="text-4xl font-bold text-gray-900 dark:text-white"><?php echo $stats['pending_bills']; ?></p>
            </div>
        </div>

        <!-- Search Section -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 mb-8">
            <form method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="hidden" name="page" value="patients">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Search by name, email, or phone..." 
                    value="<?php echo htmlspecialchars($search); ?>"
                    class="flex-1 px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg smooth-transition flex items-center justify-center gap-2 whitespace-nowrap">
                    🔍 Search
                </button>
                <?php if ($search): ?>
                    <a href="<?php echo BASE_URL; ?>?page=patients" class="px-6 py-2.5 bg-gray-300 dark:bg-gray-600 hover:bg-gray-400 dark:hover:bg-gray-500 text-gray-900 dark:text-white font-medium rounded-lg smooth-transition whitespace-nowrap">
                        Clear
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Patients Table (Responsive) -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
            <?php if (empty($patients)): ?>
                <div class="p-8 text-center">
                    <p class="text-gray-600 dark:text-gray-400 mb-4">No patients found.</p>
                    <a href="<?php echo BASE_URL; ?>?page=patients&action=create" class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg smooth-transition">
                        Create your first patient
                    </a>
                </div>
            <?php else: ?>
                <!-- Desktop Table View -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Name</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Email</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Phone</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Gender</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">DOB</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900 dark:text-white">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($patients as $patient): ?>
                                <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 smooth-transition">
                                    <td class="px-6 py-4 text-gray-900 dark:text-white font-medium">
                                        <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400 text-sm">
                                        <?php echo htmlspecialchars($patient['email']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                        <?php echo htmlspecialchars($patient['phone'] ?? 'N/A'); ?>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                        <?php 
                                            $genders = ['M' => '👨 Male', 'F' => '👩 Female', 'Other' => '🧑 Other'];
                                            echo $genders[$patient['gender']] ?? 'N/A';
                                        ?>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                        <?php echo $patient['date_of_birth'] ? date('M d, Y', strtotime($patient['date_of_birth'])) : 'N/A'; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo $patient['status'] === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-400'; ?>">
                                            <?php echo $patient['status'] === 'active' ? '✓ Active' : '○ Inactive'; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="<?php echo BASE_URL; ?>?page=patients&action=view&id=<?php echo $patient['id']; ?>" class="px-3 py-1 text-sm bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-900/50 rounded smooth-transition">
                                                View
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>?page=patients&action=edit&id=<?php echo $patient['id']; ?>" class="px-3 py-1 text-sm bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 hover:bg-purple-200 dark:hover:bg-purple-900/50 rounded smooth-transition">
                                                Edit
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>?page=patients&action=delete&id=<?php echo $patient['id']; ?>" onclick="return confirm('Are you sure?')" class="px-3 py-1 text-sm bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-900/50 rounded smooth-transition">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="sm:hidden space-y-4 p-4">
                    <?php foreach ($patients as $patient): ?>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-600">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <p class="font-bold text-gray-900 dark:text-white">
                                        <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                                    </p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                        <?php echo htmlspecialchars($patient['email']); ?>
                                    </p>
                                </div>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?php echo $patient['status'] === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300'; ?>">
                                    <?php echo $patient['status'] === 'active' ? '✓ Active' : '○ Inactive'; ?>
                                </span>
                            </div>
                            <div class="grid grid-cols-2 gap-2 mb-4 text-sm">
                                <div>
                                    <p class="text-gray-600 dark:text-gray-400">Phone</p>
                                    <p class="font-medium text-gray-900 dark:text-white"><?php echo $patient['phone'] ?? 'N/A'; ?></p>
                                </div>
                                <div>
                                    <p class="text-gray-600 dark:text-gray-400">DOB</p>
                                    <p class="font-medium text-gray-900 dark:text-white"><?php echo $patient['date_of_birth'] ? date('M d, Y', strtotime($patient['date_of_birth'])) : 'N/A'; ?></p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <a href="<?php echo BASE_URL; ?>?page=patients&action=view&id=<?php echo $patient['id']; ?>" class="flex-1 px-3 py-2 text-center text-sm bg-blue-600 hover:bg-blue-700 text-white rounded smooth-transition">View</a>
                                <a href="<?php echo BASE_URL; ?>?page=patients&action=edit&id=<?php echo $patient['id']; ?>" class="flex-1 px-3 py-2 text-center text-sm bg-purple-600 hover:bg-purple-700 text-white rounded smooth-transition">Edit</a>
                                <a href="<?php echo BASE_URL; ?>?page=patients&action=delete&id=<?php echo $patient['id']; ?>" onclick="return confirm('Are you sure?')" class="flex-1 px-3 py-2 text-center text-sm bg-red-600 hover:bg-red-700 text-white rounded smooth-transition">Delete</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="mt-8 flex justify-center gap-2 flex-wrap">
                <?php 
                    $start = max(1, $page - 2);
                    $end = min($totalPages, $page + 2);
                    
                    if ($page > 1): ?>
                        <a href="<?php echo BASE_URL; ?>?page=patients&page_num=1<?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 smooth-transition">
                            First
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = $start; $i <= $end; $i++): ?>
                        <a href="<?php echo BASE_URL; ?>?page=patients&page_num=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="px-4 py-2 rounded-lg smooth-transition <?php echo $i === $page ? 'bg-blue-600 text-white font-medium' : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-600'; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="<?php echo BASE_URL; ?>?page=patients&page_num=<?php echo $totalPages; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 smooth-transition">
                            Last
                        </a>
                    <?php endif; ?>
                </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
