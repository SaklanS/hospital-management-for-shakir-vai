<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <div style="max-width: 900px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>🩺 Doctor Profile</h1>
            <div style="display: flex; gap: 1rem;">
                <a href="<?php echo BASE_URL; ?>?page=doctors&action=edit&id=<?php echo $doctor['id']; ?>" class="btn btn-primary">✏️ Edit</a>
                <a href="<?php echo BASE_URL; ?>?page=doctors" class="btn">Back to List</a>
            </div>
        </div>

        <?php if (isset($successMessage)): ?>
            <div class="alert alert-success">
                ✓ <?php echo htmlspecialchars($successMessage); ?>
            </div>
        <?php endif; ?>

        <!-- Doctor Header Card -->
        <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; margin-bottom: 2rem;">
            <div style="display: grid; grid-template-columns: auto 1fr; gap: 2rem; align-items: center;">
                <div style="font-size: 4rem;">🩺</div>
                <div>
                    <h2 style="margin: 0; font-size: 2rem;">Dr. <?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?></h2>
                    <p style="margin: 0.5rem 0; opacity: 0.9;">
                        <strong>Specialization:</strong> <?php echo htmlspecialchars($doctor['specialization'] ?? 'Not Specified'); ?>
                    </p>
                    <p style="margin: 0.5rem 0; opacity: 0.9;">
                        <span class="badge" style="background: rgba(255, 255, 255, 0.3); color: white; padding: 0.25rem 0.75rem; border-radius: 20px;">
                            <?php echo ucfirst($doctor['status']); ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Professional Information -->
        <div class="card" style="margin-bottom: 2rem;">
            <div style="border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                <h3 style="margin: 0; color: var(--primary);">🩺 Professional Information</h3>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Specialization</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;"><?php echo htmlspecialchars($doctor['specialization'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">License Number</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;"><?php echo htmlspecialchars($doctor['license_number'] ?? 'N/A'); ?></p>
                </div>
            </div>
            <?php if ($doctor['qualification']): ?>
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase; display: block;">Qualifications & Education</label>
                    <p style="margin: 0.5rem 0; padding: 1rem; background: var(--bg-secondary); border-radius: 8px; border-left: 4px solid var(--primary);">
                        <?php echo nl2br(htmlspecialchars($doctor['qualification'])); ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Contact Information -->
        <div class="card" style="margin-bottom: 2rem;">
            <div style="border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                <h3 style="margin: 0; color: var(--primary);">📞 Contact Information</h3>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Email</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <a href="mailto:<?php echo htmlspecialchars($doctor['email']); ?>" style="color: var(--primary); text-decoration: none;">
                            <?php echo htmlspecialchars($doctor['email']); ?>
                        </a>
                    </p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Phone</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;"><?php echo htmlspecialchars($doctor['phone'] ?? 'N/A'); ?></p>
                </div>
            </div>
        </div>

        <!-- Availability -->
        <div class="card" style="margin-bottom: 2rem;">
            <div style="border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                <h3 style="margin: 0; color: var(--primary);">⏰ Availability</h3>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Available From</label>
                    <p style="margin: 0.5rem 0; font-weight: 500; font-size: 1.2rem;">
                        <?php echo $doctor['available_from'] ? date('H:i', strtotime($doctor['available_from'])) : 'N/A'; ?>
                    </p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Available To</label>
                    <p style="margin: 0.5rem 0; font-weight: 500; font-size: 1.2rem;">
                        <?php echo $doctor['available_to'] ? date('H:i', strtotime($doctor['available_to'])) : 'N/A'; ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Metadata -->
        <div class="card" style="background: var(--bg-secondary);">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Registered</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <?php echo date('M d, Y', strtotime($doctor['created_at'])); ?>
                    </p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Last Updated</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <?php echo date('M d, Y H:i', strtotime($doctor['updated_at'])); ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <a href="<?php echo BASE_URL; ?>?page=doctors&action=edit&id=<?php echo $doctor['id']; ?>" class="btn btn-primary">
                ✏️ Edit Doctor
            </a>
            <form method="POST" action="<?php echo BASE_URL; ?>?page=doctors&action=delete" style="display: inline;">
                <input type="hidden" name="id" value="<?php echo $doctor['id']; ?>">
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this doctor?');">
                    🗑️ Delete Doctor
                </button>
            </form>
            <a href="<?php echo BASE_URL; ?>?page=doctors" class="btn">Back to List</a>
        </div>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
