<?php
/**
 * Lab Test - Detail View
 */
?>

<main class="container">
    <div class="page-header">
        <h1>Lab Test #<?php echo $test['id']; ?></h1>
        <a href="<?php echo BASE_URL . '?page=lab'; ?>" class="btn btn-secondary">← Back to Tests</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($_GET['success']); ?>! Changes saved.
    </div>
    <?php endif; ?>

    <div class="details-grid">
        <!-- Test Information Card -->
        <div class="info-card">
            <div class="card-header">
                <h3>Test Information</h3>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <label>Test Name:</label>
                    <span><?php echo htmlspecialchars($test['test_name']); ?></span>
                </div>
                <div class="info-row">
                    <label>Test Date:</label>
                    <span><?php echo date('F d, Y', strtotime($test['test_date'])); ?></span>
                </div>
                <div class="info-row">
                    <label>Status:</label>
                    <span>
                        <span class="badge badge-<?php 
                            echo $test['result_status'] === 'completed' ? 'success' : 
                                 ($test['result_status'] === 'pending' ? 'warning' : 'danger'); 
                        ?>">
                            <?php echo ucfirst($test['result_status']); ?>
                        </span>
                    </span>
                </div>
                <div class="info-row">
                    <label>Lab Reference:</label>
                    <span><?php echo htmlspecialchars($test['lab_reference'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-row">
                    <label>Created:</label>
                    <span><?php echo date('F d, Y h:i A', strtotime($test['created_at'])); ?></span>
                </div>
            </div>
        </div>

        <!-- Patient Information Card -->
        <div class="info-card">
            <div class="card-header">
                <h3>Patient Information</h3>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <label>Name:</label>
                    <span><?php echo htmlspecialchars($test['first_name'] . ' ' . $test['last_name']); ?></span>
                </div>
                <div class="info-row">
                    <label>Email:</label>
                    <span><?php echo htmlspecialchars($test['email']); ?></span>
                </div>
                <div class="info-row">
                    <label>Phone:</label>
                    <span><?php echo htmlspecialchars($test['phone'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-row">
                    <label>DOB:</label>
                    <span><?php echo $test['date_of_birth'] ? date('F d, Y', strtotime($test['date_of_birth'])) : 'N/A'; ?></span>
                </div>
                <div class="info-row">
                    <label>Gender:</label>
                    <span><?php echo htmlspecialchars($test['gender'] ?? 'N/A'); ?></span>
                </div>
            </div>
        </div>

        <!-- Doctor Information Card -->
        <?php if ($test['doctor_id']): ?>
        <div class="info-card">
            <div class="card-header">
                <h3>Ordered By (Doctor)</h3>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <label>Name:</label>
                    <span><?php echo htmlspecialchars($test['doctor_first_name'] . ' ' . $test['doctor_last_name']); ?></span>
                </div>
                <div class="info-row">
                    <label>Specialization:</label>
                    <span><?php echo htmlspecialchars($test['specialization'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-row">
                    <label>License:</label>
                    <span><?php echo htmlspecialchars($test['license_number'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-row">
                    <label>Email:</label>
                    <span><?php echo htmlspecialchars($test['doctor_email']); ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Test Results Section -->
    <div class="form-card" style="margin-top: 2rem;">
        <div class="card-header">
            <h3>Test Results</h3>
        </div>
        <div class="card-body">
            <?php if ($test['result_status'] === 'completed' && $test['result']): ?>
            <div class="result-content">
                <p><?php echo nl2br(htmlspecialchars($test['result'])); ?></p>
            </div>
            <div class="info-row" style="margin-top: 1rem; border-top: 1px solid var(--border-color); padding-top: 1rem;">
                <label>Updated:</label>
                <span><?php echo date('F d, Y h:i A', strtotime($test['updated_at'])); ?></span>
            </div>
            <?php elseif ($test['result_status'] === 'completed'): ?>
            <p style="color: var(--text-secondary);">No results recorded yet.</p>
            <?php else: ?>
            <p style="color: var(--text-secondary);">Test is still pending. Results will appear here when completed.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Notes Section -->
    <?php if ($test['notes']): ?>
    <div class="form-card" style="margin-top: 2rem;">
        <div class="card-header">
            <h3>Notes</h3>
        </div>
        <div class="card-body">
            <p><?php echo nl2br(htmlspecialchars($test['notes'])); ?></p>
        </div>
    </div>
    <?php endif; ?>

    <!-- Action Buttons -->
    <div class="form-actions" style="margin-top: 2rem;">
        <a href="<?php echo BASE_URL . '?page=lab&action=edit&id=' . $test['id']; ?>" class="btn btn-primary">
            Edit Test
        </a>
        <?php if ($test['result_status'] === 'pending'): ?>
        <a href="<?php echo BASE_URL . '?page=lab&action=edit&id=' . $test['id']; ?>" class="btn btn-warning">
            Submit Results
        </a>
        <?php endif; ?>
        <a href="<?php echo BASE_URL . '?page=lab&action=delete&id=' . $test['id']; ?>" class="btn btn-danger"
           onclick="return confirm('Delete this test?');">
            Delete Test
        </a>
    </div>
</main>

<?php include VIEWS_PATH . '/layouts/footer.php'; ?>
