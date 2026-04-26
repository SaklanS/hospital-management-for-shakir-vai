<?php
/**
 * Lab Tests - List View
 * Displays all lab tests with filtering and pagination
 */
?>

<main class="container">
    <div class="page-header">
        <h1>Lab Tests & Diagnostics</h1>
        <a href="<?php echo BASE_URL . '?page=lab&action=create'; ?>" class="btn btn-primary">
            + Order New Test
        </a>
    </div>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        Test <?php echo htmlspecialchars($_GET['success']); ?>! You can now manage it.
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">
        Lab test has been deleted successfully.
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error">
        Error: <?php echo htmlspecialchars($_GET['error']); ?>
    </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Tests</div>
            <div class="stat-value"><?php echo $stats['total_tests']; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pending Results</div>
            <div class="stat-value pending"><?php echo $stats['pending_count']; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Completed</div>
            <div class="stat-value success"><?php echo $stats['completed_count']; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Cancelled</div>
            <div class="stat-value cancelled"><?php echo $stats['cancelled_count']; ?></div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-section">
        <form method="GET" class="filter-form">
            <input type="hidden" name="page" value="lab">
            
            <div class="filter-group">
                <label for="status-filter">Status:</label>
                <select id="status-filter" name="status">
                    <option value="">All Statuses</option>
                    <option value="pending" <?php echo $_GET['status'] === 'pending' ? 'selected' : ''; ?>>
                        Pending
                    </option>
                    <option value="completed" <?php echo $_GET['status'] === 'completed' ? 'selected' : ''; ?>>
                        Completed
                    </option>
                    <option value="cancelled" <?php echo $_GET['status'] === 'cancelled' ? 'selected' : ''; ?>>
                        Cancelled
                    </option>
                </select>
            </div>

            <div class="filter-group">
                <label for="patient-filter">Patient:</label>
                <select id="patient-filter" name="patient_id">
                    <option value="">All Patients</option>
                    <?php foreach ($patients as $patient): ?>
                    <option value="<?php echo $patient['id']; ?>"
                        <?php echo $_GET['patient_id'] === (string)$patient['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-sm">Apply Filters</button>
        </form>
    </div>

    <!-- Tests Table -->
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Test Name</th>
                    <th>Test Date</th>
                    <th>Status</th>
                    <th>Lab Reference</th>
                    <th>Created Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tests as $test): ?>
                <tr>
                    <td>#<?php echo $test['id']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($test['first_name'] . ' ' . $test['last_name']); ?></strong><br>
                        <small><?php echo htmlspecialchars($test['email']); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($test['test_name']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($test['test_date'])); ?></td>
                    <td>
                        <span class="badge badge-<?php 
                            echo $test['result_status'] === 'completed' ? 'success' : 
                                 ($test['result_status'] === 'pending' ? 'warning' : 'danger'); 
                        ?>">
                            <?php echo ucfirst($test['result_status']); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($test['lab_reference'] ?? '-'); ?></td>
                    <td><?php echo date('M d, Y', strtotime($test['created_at'])); ?></td>
                    <td>
                        <div class="action-buttons">
                            <a href="<?php echo BASE_URL . '?page=lab&action=view&id=' . $test['id']; ?>" 
                               class="btn btn-sm btn-info">View</a>
                            <a href="<?php echo BASE_URL . '?page=lab&action=edit&id=' . $test['id']; ?>" 
                               class="btn btn-sm btn-warning">Edit</a>
                            <a href="<?php echo BASE_URL . '?page=lab&action=delete&id=' . $test['id']; ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this test?');">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if (empty($tests)): ?>
        <div class="empty-state">
            <p>No lab tests found. <a href="<?php echo BASE_URL . '?page=lab&action=create'; ?>">Order a new test</a></p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="<?php echo BASE_URL . '?page=lab&page_num=' . $i; ?>" 
               class="page-link <?php echo $i === $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</main>

<?php include VIEWS_PATH . '/layouts/footer.php'; ?>
