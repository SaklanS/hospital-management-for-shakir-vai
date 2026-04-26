<?php
/**
 * Lab Test - Create/Edit Form View
 */
?>

<main class="container">
    <div class="page-header">
        <h1><?php echo isset($test) ? 'Edit Lab Test' : 'Order New Lab Test'; ?></h1>
        <a href="<?php echo BASE_URL . '?page=lab'; ?>" class="btn btn-secondary">← Back to Tests</a>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" class="form-group">
            <div class="form-row">
                <div class="form-col">
                    <label for="patient_id">Patient *</label>
                    <select id="patient_id" name="patient_id" required>
                        <option value="">Select Patient</option>
                        <?php foreach ($patients as $patient): ?>
                        <option value="<?php echo $patient['id']; ?>"
                            <?php echo (isset($test) && $test['patient_id'] == $patient['id']) || 
                                      (!isset($test) && isset($formData['patient_id']) && $formData['patient_id'] == $patient['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name'] . ' (' . $patient['email'] . ')'); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-col">
                    <label for="doctor_id">Ordered By (Doctor)</label>
                    <select id="doctor_id" name="doctor_id">
                        <option value="">Select Doctor (Optional)</option>
                        <?php foreach ($doctors as $doctor): ?>
                        <option value="<?php echo $doctor['id']; ?>"
                            <?php echo (isset($test) && $test['doctor_id'] == $doctor['id']) || 
                                      (!isset($test) && isset($formData['doctor_id']) && $formData['doctor_id'] == $doctor['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name'] . ' - ' . $doctor['specialization']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label for="test_name">Test Name *</label>
                    <input type="text" id="test_name" name="test_name" required
                        value="<?php echo htmlspecialchars($test['test_name'] ?? $formData['test_name'] ?? ''); ?>"
                        placeholder="e.g., Blood Test, X-Ray, Ultrasound">
                </div>

                <div class="form-col">
                    <label for="test_date">Test Date *</label>
                    <input type="date" id="test_date" name="test_date" required
                        value="<?php echo htmlspecialchars($test['test_date'] ?? $formData['test_date'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <label for="result_status">Status</label>
                    <select id="result_status" name="result_status">
                        <option value="pending" <?php echo (isset($test) && $test['result_status'] === 'pending') || 
                                                           (!isset($test) && (!isset($formData['result_status']) || $formData['result_status'] === 'pending')) ? 'selected' : ''; ?>>
                            Pending
                        </option>
                        <option value="completed" <?php echo isset($test) && $test['result_status'] === 'completed' ? 'selected' : ''; ?>>
                            Completed
                        </option>
                        <option value="cancelled" <?php echo isset($test) && $test['result_status'] === 'cancelled' ? 'selected' : ''; ?>>
                            Cancelled
                        </option>
                    </select>
                </div>

                <div class="form-col">
                    <label for="lab_reference">Lab Reference Code</label>
                    <input type="text" id="lab_reference" name="lab_reference"
                        value="<?php echo htmlspecialchars($test['lab_reference'] ?? $formData['lab_reference'] ?? ''); ?>"
                        placeholder="e.g., LAB-2026-001234">
                </div>
            </div>

            <?php if (isset($test) && $test['result_status'] === 'completed'): ?>
            <div class="form-row">
                <div class="form-col">
                    <label for="result">Test Result</label>
                    <textarea id="result" name="result" rows="4" 
                        placeholder="Enter detailed test results here..."><?php echo htmlspecialchars($test['result'] ?? ''); ?></textarea>
                </div>
            </div>
            <?php endif; ?>

            <div class="form-row">
                <div class="form-col">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3"
                        placeholder="Additional notes or observations..."><?php echo htmlspecialchars($test['notes'] ?? $formData['notes'] ?? ''); ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?php echo isset($test) ? 'Update Test' : 'Order Test'; ?>
                </button>
                <a href="<?php echo BASE_URL . '?page=lab'; ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</main>

<?php include VIEWS_PATH . '/layouts/footer.php'; ?>
