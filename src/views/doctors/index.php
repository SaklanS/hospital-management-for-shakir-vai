<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>🩺 Doctor Management</h1>
        <a href="<?php echo BASE_URL; ?>?page=doctors&action=create" class="btn btn-primary">
            ➕ Add Doctor
        </a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">
            ✓ Doctor deleted successfully
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            ✗ <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <!-- Search and Filter Bar -->
    <div class="search-section" style="margin-bottom: 2rem;">
        <form method="GET" style="display: grid; grid-template-columns: 1fr auto auto auto; gap: 1rem; margin-bottom: 1rem;">
            <input type="hidden" name="page" value="doctors">
            <input 
                type="text" 
                name="search" 
                placeholder="Search by name, email, or license..." 
                value="<?php echo htmlspecialchars($search); ?>"
                class="input-field"
            >
            <select name="specialization" class="input-field">
                <option value="">All Specializations</option>
                <?php foreach ($specializations as $spec): ?>
                    <option value="<?php echo htmlspecialchars($spec['specialization']); ?>" 
                            <?php echo $specialization === $spec['specialization'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($spec['specialization']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">🔍 Search</button>
            <?php if ($search || $specialization): ?>
                <a href="<?php echo BASE_URL; ?>?page=doctors" class="btn">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1.5rem;">
            <div style="font-size: 0.9rem; opacity: 0.9;">Active Doctors</div>
            <div style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem;"><?php echo $stats['active']; ?></div>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 1.5rem;">
            <div style="font-size: 0.9rem; opacity: 0.9;">Total Doctors</div>
            <div style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem;"><?php echo $stats['active'] + $stats['inactive']; ?></div>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 1.5rem;">
            <div style="font-size: 0.9rem; opacity: 0.9;">Total Appointments</div>
            <div style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem;"><?php echo $stats['appointments']; ?></div>
        </div>
    </div>

    <!-- Doctors Table -->
    <div class="card" style="overflow: auto;">
        <?php if (empty($doctors)): ?>
            <div style="padding: 2rem; text-align: center; color: var(--text-secondary);">
                <p>No doctors found. <a href="<?php echo BASE_URL; ?>?page=doctors&action=create">Add one now</a></p>
            </div>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: var(--bg-secondary); border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 1rem; text-align: left;">Name</th>
                        <th style="padding: 1rem; text-align: left;">Email</th>
                        <th style="padding: 1rem; text-align: left;">Specialization</th>
                        <th style="padding: 1rem; text-align: left;">License</th>
                        <th style="padding: 1rem; text-align: left;">Availability</th>
                        <th style="padding: 1rem; text-align: left;">Status</th>
                        <th style="padding: 1rem; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($doctors as $doctor): ?>
                        <tr style="border-bottom: 1px solid var(--border-color); transition: background-color 0.2s;">
                            <td style="padding: 1rem;">
                                <strong><?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?></strong>
                            </td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($doctor['email']); ?></td>
                            <td style="padding: 1rem;">
                                <span class="badge badge-info">
                                    <?php echo htmlspecialchars($doctor['specialization'] ?? 'Not Specified'); ?>
                                </span>
                            </td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($doctor['license_number'] ?? 'N/A'); ?></td>
                            <td style="padding: 1rem;">
                                <?php 
                                    $from = $doctor['available_from'] ? date('H:i', strtotime($doctor['available_from'])) : 'N/A';
                                    $to = $doctor['available_to'] ? date('H:i', strtotime($doctor['available_to'])) : 'N/A';
                                    echo $from . ' - ' . $to;
                                ?>
                            </td>
                            <td style="padding: 1rem;">
                                <span class="badge <?php echo $doctor['status'] === 'active' ? 'badge-success' : 'badge-warning'; ?>">
                                    <?php echo ucfirst($doctor['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                    <a href="<?php echo BASE_URL; ?>?page=doctors&action=view&id=<?php echo $doctor['id']; ?>" 
                                       class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">👁️ View</a>
                                    <a href="<?php echo BASE_URL; ?>?page=doctors&action=edit&id=<?php echo $doctor['id']; ?>" 
                                       class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">✏️ Edit</a>
                                    <form method="POST" action="<?php echo BASE_URL; ?>?page=doctors&action=delete" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $doctor['id']; ?>">
                                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.9rem;" 
                                                onclick="return confirm('Delete this doctor?');">🗑️ Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <div style="padding: 1.5rem; display: flex; justify-content: center; gap: 0.5rem; border-top: 1px solid var(--border-color);">
                <?php if ($page > 1): ?>
                    <a href="<?php echo BASE_URL; ?>?page=doctors&page_num=1&search=<?php echo urlencode($search); ?>&specialization=<?php echo urlencode($specialization); ?>" class="btn">First</a>
                    <a href="<?php echo BASE_URL; ?>?page=doctors&page_num=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&specialization=<?php echo urlencode($specialization); ?>" class="btn">Previous</a>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <?php if ($i === $page): ?>
                        <button class="btn" style="background-color: var(--primary); color: white; cursor: default;"><?php echo $i; ?></button>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>?page=doctors&page_num=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&specialization=<?php echo urlencode($specialization); ?>" class="btn"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?php echo BASE_URL; ?>?page=doctors&page_num=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&specialization=<?php echo urlencode($specialization); ?>" class="btn">Next</a>
                    <a href="<?php echo BASE_URL; ?>?page=doctors&page_num=<?php echo $totalPages; ?>&search=<?php echo urlencode($search); ?>&specialization=<?php echo urlencode($specialization); ?>" class="btn">Last</a>
                <?php endif; ?>
            </div>

            <div style="padding: 0.5rem 1.5rem; text-align: center; color: var(--text-secondary); font-size: 0.9rem;">
                Showing page <?php echo $page; ?> of <?php echo $totalPages; ?> 
                (<?php echo $totalCount; ?> total doctor<?php echo $totalCount !== 1 ? 's' : ''; ?>)
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
