<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1><?php echo isset($isEdit) && $isEdit ? '✏️ Edit Patient' : '➕ Create New Patient'; ?></h1>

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
            <!-- Personal Information -->
            <fieldset style="border: none; padding: 0; margin-bottom: 2rem;">
                <legend style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: var(--primary);">
                    📋 Personal Information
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

                <?php if (!isset($isEdit)): ?>
                    <div style="margin-top: 1rem;">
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

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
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
            </fieldset>

            <!-- Contact Information -->
            <fieldset style="border: none; padding: 0; margin-bottom: 2rem;">
                <legend style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: var(--primary);">
                    📞 Contact Information
                </legend>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label class="form-label">Phone</label>
                        <input 
                            type="tel" 
                            name="phone" 
                            value="<?php echo htmlspecialchars($formData['phone'] ?? ''); ?>"
                            class="input-field"
                            style="width: 100%;"
                        >
                    </div>
                    <div>
                        <label class="form-label">Date of Birth</label>
                        <input 
                            type="date" 
                            name="date_of_birth" 
                            value="<?php echo htmlspecialchars($formData['date_of_birth'] ?? ''); ?>"
                            class="input-field"
                            style="width: 100%;"
                        >
                    </div>
                </div>

                <div style="margin-top: 1rem;">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="input-field" style="width: 100%;">
                        <option value="">Select Gender</option>
                        <option value="M" <?php echo ($formData['gender'] ?? '') === 'M' ? 'selected' : ''; ?>>👨 Male</option>
                        <option value="F" <?php echo ($formData['gender'] ?? '') === 'F' ? 'selected' : ''; ?>>👩 Female</option>
                        <option value="Other" <?php echo ($formData['gender'] ?? '') === 'Other' ? 'selected' : ''; ?>>🧑 Other</option>
                    </select>
                </div>
            </fieldset>

            <!-- Address Information -->
            <fieldset style="border: none; padding: 0; margin-bottom: 2rem;">
                <legend style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: var(--primary);">
                    🏠 Address Information
                </legend>

                <div style="margin-bottom: 1rem;">
                    <label class="form-label">Street Address</label>
                    <input 
                        type="text" 
                        name="address" 
                        value="<?php echo htmlspecialchars($formData['address'] ?? ''); ?>"
                        class="input-field"
                        style="width: 100%;"
                    >
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label class="form-label">City</label>
                        <input 
                            type="text" 
                            name="city" 
                            value="<?php echo htmlspecialchars($formData['city'] ?? ''); ?>"
                            class="input-field"
                            style="width: 100%;"
                        >
                    </div>
                    <div>
                        <label class="form-label">State/Province</label>
                        <input 
                            type="text" 
                            name="state" 
                            value="<?php echo htmlspecialchars($formData['state'] ?? ''); ?>"
                            class="input-field"
                            style="width: 100%;"
                        >
                    </div>
                </div>

                <div style="margin-top: 1rem;">
                    <label class="form-label">Postal Code</label>
                    <input 
                        type="text" 
                        name="postal_code" 
                        value="<?php echo htmlspecialchars($formData['postal_code'] ?? ''); ?>"
                        class="input-field"
                        style="width: 100%;"
                    >
                </div>
            </fieldset>

            <!-- Medical Information -->
            <fieldset style="border: none; padding: 0; margin-bottom: 2rem;">
                <legend style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: var(--primary);">
                    ⚕️ Medical Information
                </legend>

                <div style="margin-bottom: 1rem;">
                    <label class="form-label">Medical History</label>
                    <textarea 
                        name="medical_history" 
                        class="input-field"
                        rows="4"
                        style="width: 100%;"
                    ><?php echo htmlspecialchars($formData['medical_history'] ?? ''); ?></textarea>
                    <small style="color: var(--text-secondary);">Previous surgeries, chronic conditions, etc.</small>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label class="form-label">Allergies</label>
                    <textarea 
                        name="allergies" 
                        class="input-field"
                        rows="3"
                        style="width: 100%;"
                    ><?php echo htmlspecialchars($formData['allergies'] ?? ''); ?></textarea>
                    <small style="color: var(--text-secondary);">Medication, food, or environmental allergies</small>
                </div>
            </fieldset>

            <!-- Emergency Contact -->
            <fieldset style="border: none; padding: 0; margin-bottom: 2rem;">
                <legend style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: var(--primary);">
                    🚨 Emergency Contact
                </legend>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label class="form-label">Contact Name</label>
                        <input 
                            type="text" 
                            name="emergency_contact" 
                            value="<?php echo htmlspecialchars($formData['emergency_contact'] ?? ''); ?>"
                            class="input-field"
                            style="width: 100%;"
                        >
                    </div>
                    <div>
                        <label class="form-label">Contact Phone</label>
                        <input 
                            type="tel" 
                            name="emergency_phone" 
                            value="<?php echo htmlspecialchars($formData['emergency_phone'] ?? ''); ?>"
                            class="input-field"
                            style="width: 100%;"
                        >
                    </div>
                </div>
            </fieldset>

            <!-- Form Actions -->
            <div style="display: flex; gap: 1rem; margin-top: 2rem; border-top: 1px solid var(--border-color); padding-top: 2rem;">
                <button type="submit" class="btn btn-primary">
                    <?php echo isset($isEdit) && $isEdit ? '💾 Update Patient' : '✅ Create Patient'; ?>
                </button>
                <a href="<?php echo BASE_URL; ?>?page=patients" class="btn">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
