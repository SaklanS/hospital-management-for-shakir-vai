<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1><?php echo isset($isEdit) && $isEdit ? '✏️ Edit Doctor' : '➕ Add New Doctor'; ?></h1>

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
            <!-- Professional Information -->
            <fieldset style="border: none; padding: 0; margin-bottom: 2rem;">
                <legend style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: var(--primary);">
                    🩺 Professional Information
                </legend>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label class="form-label">First Name *</label>
                        <input 
                            type="text" 
                            name="first_name" 
                            value="<?php echo htmlspecialchars($formData['first_name'] ?? ''); ?>"
                            required
                            class="input-field"
                            style="width: 100%;"
                        >
                    </div>
                    <div>
                        <label class="form-label">Last Name *</label>
                        <input 
                            type="text" 
                            name="last_name" 
                            value="<?php echo htmlspecialchars($formData['last_name'] ?? ''); ?>"
                            required
                            class="input-field"
                            style="width: 100%;"
                        >
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                    <div>
                        <label class="form-label">Specialization *</label>
                        <select name="specialization" class="input-field" style="width: 100%;" required>
                            <option value="">Select Specialization</option>
                            <option value="General Practice" <?php echo ($formData['specialization'] ?? '') === 'General Practice' ? 'selected' : ''; ?>>General Practice</option>
                            <option value="Cardiology" <?php echo ($formData['specialization'] ?? '') === 'Cardiology' ? 'selected' : ''; ?>>Cardiology</option>
                            <option value="Neurology" <?php echo ($formData['specialization'] ?? '') === 'Neurology' ? 'selected' : ''; ?>>Neurology</option>
                            <option value="Orthopedics" <?php echo ($formData['specialization'] ?? '') === 'Orthopedics' ? 'selected' : ''; ?>>Orthopedics</option>
                            <option value="Pediatrics" <?php echo ($formData['specialization'] ?? '') === 'Pediatrics' ? 'selected' : ''; ?>>Pediatrics</option>
                            <option value="Surgery" <?php echo ($formData['specialization'] ?? '') === 'Surgery' ? 'selected' : ''; ?>>Surgery</option>
                            <option value="Oncology" <?php echo ($formData['specialization'] ?? '') === 'Oncology' ? 'selected' : ''; ?>>Oncology</option>
                            <option value="Dermatology" <?php echo ($formData['specialization'] ?? '') === 'Dermatology' ? 'selected' : ''; ?>>Dermatology</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Medical License Number *</label>
                        <input 
                            type="text" 
                            name="license_number" 
                            value="<?php echo htmlspecialchars($formData['license_number'] ?? ''); ?>"
                            required
                            class="input-field"
                            style="width: 100%;"
                            placeholder="e.g., MD-12345678"
                        >
                    </div>
                </div>

                <div style="margin-top: 1rem;">
                    <label class="form-label">Qualifications & Education</label>
                    <textarea 
                        name="qualification" 
                        class="input-field"
                        rows="3"
                        style="width: 100%;"
                    ><?php echo htmlspecialchars($formData['qualification'] ?? ''); ?></textarea>
                    <small style="color: var(--text-secondary);">Degrees, certifications, etc.</small>
                </div>
            </fieldset>

            <!-- Contact Information -->
            <fieldset style="border: none; padding: 0; margin-bottom: 2rem;">
                <legend style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: var(--primary);">
                    📞 Contact Information
                </legend>

                <?php if (!isset($isEdit)): ?>
                    <div style="margin-bottom: 1rem;">
                        <label class="form-label">Email *</label>
                        <input 
                            type="email" 
                            name="email" 
                            value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>"
                            required
                            class="input-field"
                            style="width: 100%;"
                        >
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label class="form-label">Password *</label>
                            <input 
                                type="password" 
                                name="password" 
                                required
                                class="input-field"
                                style="width: 100%;"
                            >
                            <small style="color: var(--text-secondary);">Minimum 8 characters</small>
                        </div>
                        <div>
                            <label class="form-label">Confirm Password *</label>
                            <input 
                                type="password" 
                                name="password_confirm" 
                                required
                                class="input-field"
                                style="width: 100%;"
                            >
                        </div>
                    </div>
                <?php endif; ?>

                <div>
                    <label class="form-label">Phone Number</label>
                    <input 
                        type="tel" 
                        name="phone" 
                        value="<?php echo htmlspecialchars($formData['phone'] ?? ''); ?>"
                        class="input-field"
                        style="width: 100%;"
                    >
                </div>
            </fieldset>

            <!-- Availability -->
            <fieldset style="border: none; padding: 0; margin-bottom: 2rem;">
                <legend style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: var(--primary);">
                    ⏰ Availability
                </legend>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label class="form-label">Available From</label>
                        <input 
                            type="time" 
                            name="available_from" 
                            value="<?php echo htmlspecialchars($formData['available_from'] ?? '09:00'); ?>"
                            class="input-field"
                            style="width: 100%;"
                        >
                    </div>
                    <div>
                        <label class="form-label">Available To</label>
                        <input 
                            type="time" 
                            name="available_to" 
                            value="<?php echo htmlspecialchars($formData['available_to'] ?? '17:00'); ?>"
                            class="input-field"
                            style="width: 100%;"
                        >
                    </div>
                </div>
            </fieldset>

            <!-- Form Actions -->
            <div style="display: flex; gap: 1rem; margin-top: 2rem; border-top: 1px solid var(--border-color); padding-top: 2rem;">
                <button type="submit" class="btn btn-primary">
                    <?php echo isset($isEdit) && $isEdit ? '💾 Update Doctor' : '✅ Add Doctor'; ?>
                </button>
                <a href="<?php echo BASE_URL; ?>?page=doctors" class="btn">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
