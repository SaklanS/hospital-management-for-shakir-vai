<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <div style="max-width: 900px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>👤 Patient Details</h1>
            <div style="display: flex; gap: 1rem;">
                <a href="<?php echo BASE_URL; ?>?page=patients&action=edit&id=<?php echo $patient['id']; ?>" class="btn btn-primary">✏️ Edit</a>
                <a href="<?php echo BASE_URL; ?>?page=patients" class="btn">Back to List</a>
            </div>
        </div>

        <?php if (isset($successMessage)): ?>
            <div class="alert alert-success">
                ✓ <?php echo htmlspecialchars($successMessage); ?>
            </div>
        <?php endif; ?>

        <!-- Patient Header Card -->
        <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; margin-bottom: 2rem;">
            <div style="display: grid; grid-template-columns: auto 1fr; gap: 2rem; align-items: center;">
                <div style="font-size: 4rem;">👤</div>
                <div>
                    <h2 style="margin: 0; font-size: 2rem;"><?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></h2>
                    <p style="margin: 0.5rem 0; opacity: 0.9;">
                        <strong>Email:</strong> <?php echo htmlspecialchars($patient['email']); ?>
                    </p>
                    <p style="margin: 0.5rem 0; opacity: 0.9;">
                        <span class="badge" style="background: rgba(255, 255, 255, 0.3); color: white; padding: 0.25rem 0.75rem; border-radius: 20px;">
                            <?php echo ucfirst($patient['status']); ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Personal Information -->
        <div class="card" style="margin-bottom: 2rem;">
            <div style="border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                <h3 style="margin: 0; color: var(--primary);">📋 Personal Information</h3>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Email</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;"><?php echo htmlspecialchars($patient['email']); ?></p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Phone</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;"><?php echo htmlspecialchars($patient['phone'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Date of Birth</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <?php 
                            echo $patient['date_of_birth'] ? 
                            date('M d, Y (l)', strtotime($patient['date_of_birth'])) : 
                            'N/A'; 
                        ?>
                    </p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Gender</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <?php 
                            $genderLabel = [
                                'M' => '👨 Male',
                                'F' => '👩 Female',
                                'Other' => '🧑 Other'
                            ];
                            echo $genderLabel[$patient['gender']] ?? 'N/A';
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Address Information -->
        <div class="card" style="margin-bottom: 2rem;">
            <div style="border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                <h3 style="margin: 0; color: var(--primary);">🏠 Address Information</h3>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Street Address</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;"><?php echo htmlspecialchars($patient['address'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">City</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;"><?php echo htmlspecialchars($patient['city'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">State/Province</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;"><?php echo htmlspecialchars($patient['state'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Postal Code</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;"><?php echo htmlspecialchars($patient['postal_code'] ?? 'N/A'); ?></p>
                </div>
            </div>
        </div>

        <!-- Medical Information -->
        <?php if ($patient['medical_history'] || $patient['allergies']): ?>
            <div class="card" style="margin-bottom: 2rem;">
                <div style="border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                    <h3 style="margin: 0; color: var(--primary);">⚕️ Medical Information</h3>
                </div>
                <?php if ($patient['medical_history']): ?>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase; display: block;">Medical History</label>
                        <p style="margin: 0.5rem 0; padding: 1rem; background: var(--bg-secondary); border-radius: 8px; border-left: 4px solid var(--primary);">
                            <?php echo nl2br(htmlspecialchars($patient['medical_history'])); ?>
                        </p>
                    </div>
                <?php endif; ?>
                <?php if ($patient['allergies']): ?>
                    <div>
                        <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase; display: block;">Allergies</label>
                        <p style="margin: 0.5rem 0; padding: 1rem; background: var(--bg-secondary); border-radius: 8px; border-left: 4px solid var(--danger);">
                            <?php echo nl2br(htmlspecialchars($patient['allergies'])); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Emergency Contact -->
        <?php if ($patient['emergency_contact'] || $patient['emergency_phone']): ?>
            <div class="card" style="margin-bottom: 2rem;">
                <div style="border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                    <h3 style="margin: 0; color: var(--primary);">🚨 Emergency Contact</h3>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div>
                        <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Contact Name</label>
                        <p style="margin: 0.5rem 0; font-weight: 500;"><?php echo htmlspecialchars($patient['emergency_contact'] ?? 'N/A'); ?></p>
                    </div>
                    <div>
                        <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Contact Phone</label>
                        <p style="margin: 0.5rem 0; font-weight: 500;"><?php echo htmlspecialchars($patient['emergency_phone'] ?? 'N/A'); ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Metadata -->
        <div class="card" style="background: var(--bg-secondary);">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Member Since</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <?php echo date('M d, Y', strtotime($patient['created_at'])); ?>
                    </p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Last Updated</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <?php echo date('M d, Y H:i', strtotime($patient['updated_at'])); ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <a href="<?php echo BASE_URL; ?>?page=patients&action=edit&id=<?php echo $patient['id']; ?>" class="btn btn-primary">
                ✏️ Edit Patient
            </a>
            <form method="POST" action="<?php echo BASE_URL; ?>?page=patients&action=delete" style="display: inline;">
                <input type="hidden" name="id" value="<?php echo $patient['id']; ?>">
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this patient?');">
                    🗑️ Delete Patient
                </button>
            </form>
            <a href="<?php echo BASE_URL; ?>?page=patients" class="btn">Back to List</a>
        </div>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
