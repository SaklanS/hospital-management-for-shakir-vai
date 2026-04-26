<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1><?php echo isset($isEdit) && $isEdit ? '✏️ Edit Appointment' : '➕ Book New Appointment'; ?></h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul style="margin-top: 0.5rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (isset($successMessage)): ?>
            <div class="alert alert-success">
                ✓ <?php echo htmlspecialchars($successMessage); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="card" style="padding: 2rem;">
            <!-- Appointment Details -->
            <fieldset style="border: none; padding: 0; margin-bottom: 2rem;">
                <legend style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: var(--primary);">
                    📅 Appointment Details
                </legend>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label class="form-label">Select Patient *</label>
                        <select name="patient_id" class="input-field" style="width: 100%;" required>
                            <option value="">Choose a patient...</option>
                            <?php foreach ($patients as $patient): ?>
                                <option value="<?php echo $patient['id']; ?>" 
                                        <?php echo ($formData['patient_id'] ?? '') == $patient['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($patient['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Select Doctor *</label>
                        <select name="doctor_id" class="input-field" style="width: 100%;" required>
                            <option value="">Choose a doctor...</option>
                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?php echo $doctor['id']; ?>" 
                                        <?php echo ($formData['doctor_id'] ?? '') == $doctor['id'] ? 'selected' : ''; ?>>
                                    Dr. <?php echo htmlspecialchars($doctor['name']); ?> (<?php echo htmlspecialchars($doctor['specialization']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="margin-top: 1rem;">
                    <label class="form-label">Appointment Date & Time *</label>
                    <input 
                        type="datetime-local" 
                        name="appointment_date" 
                        value="<?php echo isset($formData['appointment_date']) ? date('Y-m-d\TH:i', strtotime($formData['appointment_date'])) : ''; ?>"
                        required
                        class="input-field"
                        style="width: 100%;"
                    >
                    <small style="color: var(--text-secondary);">Pick a date and time within doctor's availability hours</small>
                </div>

                <div style="margin-top: 1rem;">
                    <label class="form-label">Reason for Visit *</label>
                    <textarea 
                        name="reason_for_visit" 
                        class="input-field"
                        rows="3"
                        style="width: 100%;"
                        required
                    ><?php echo htmlspecialchars($formData['reason_for_visit'] ?? ''); ?></textarea>
                    <small style="color: var(--text-secondary);">Chief complaint or reason for the appointment</small>
                </div>

                <div style="margin-top: 1rem;">
                    <label class="form-label">Additional Notes</label>
                    <textarea 
                        name="notes" 
                        class="input-field"
                        rows="2"
                        style="width: 100%;"
                    ><?php echo htmlspecialchars($formData['notes'] ?? ''); ?></textarea>
                </div>
            </fieldset>

            <!-- Status (for edit only) -->
            <?php if (isset($isEdit) && $isEdit): ?>
                <fieldset style="border: none; padding: 0; margin-bottom: 2rem;">
                    <legend style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: var(--primary);">
                        Status
                    </legend>
                    <select name="status" class="input-field" style="width: 100%;">
                        <option value="scheduled" <?php echo ($formData['status'] ?? '') === 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                        <option value="completed" <?php echo ($formData['status'] ?? '') === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="cancelled" <?php echo ($formData['status'] ?? '') === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        <option value="no-show" <?php echo ($formData['status'] ?? '') === 'no-show' ? 'selected' : ''; ?>>No-Show</option>
                    </select>
                </fieldset>
            <?php endif; ?>

            <!-- Form Actions -->
            <div style="display: flex; gap: 1rem; margin-top: 2rem; border-top: 1px solid var(--border-color); padding-top: 2rem;">
                <button type="submit" class="btn btn-primary">
                    <?php echo isset($isEdit) && $isEdit ? '💾 Update Appointment' : '✅ Book Appointment'; ?>
                </button>
                <a href="<?php echo BASE_URL; ?>?page=appointments" class="btn">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
