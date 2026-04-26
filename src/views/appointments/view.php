<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <div style="max-width: 900px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>📅 Appointment Details</h1>
            <div style="display: flex; gap: 1rem;">
                <a href="<?php echo BASE_URL; ?>?page=appointments&action=edit&id=<?php echo $appointment['id']; ?>" class="btn btn-primary">✏️ Edit</a>
                <a href="<?php echo BASE_URL; ?>?page=appointments" class="btn">Back to List</a>
            </div>
        </div>

        <?php if (isset($successMessage)): ?>
            <div class="alert alert-success">
                ✓ <?php echo htmlspecialchars($successMessage); ?>
            </div>
        <?php endif; ?>

        <!-- Main Appointment Card -->
        <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; margin-bottom: 2rem;">
            <div style="display: grid; grid-template-columns: auto 1fr; gap: 2rem; align-items: center;">
                <div style="font-size: 3rem;">📅</div>
                <div>
                    <h2 style="margin: 0; font-size: 1.8rem;">
                        <?php echo date('l, M d, Y H:i', strtotime($appointment['appointment_date'])); ?>
                    </h2>
                    <p style="margin: 0.5rem 0; opacity: 0.9;">
                        <span class="badge" style="background: rgba(255, 255, 255, 0.3); color: white; padding: 0.35rem 0.85rem; border-radius: 20px; font-weight: bold;">
                            <?php echo ucfirst($appointment['status']); ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Patient Information -->
        <div class="card" style="margin-bottom: 2rem;">
            <div style="border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                <h3 style="margin: 0; color: var(--primary);">👤 Patient Information</h3>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Full Name</label>
                    <p style="margin: 0.5rem 0; font-weight: 500; font-size: 1.1rem;">
                        <?php echo htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']); ?>
                    </p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Email</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <a href="mailto:<?php echo htmlspecialchars($appointment['patient_email']); ?>" style="color: var(--primary); text-decoration: none;">
                            <?php echo htmlspecialchars($appointment['patient_email']); ?>
                        </a>
                    </p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Phone</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <?php echo htmlspecialchars($appointment['patient_phone'] ?? 'N/A'); ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Doctor Information -->
        <div class="card" style="margin-bottom: 2rem;">
            <div style="border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                <h3 style="margin: 0; color: var(--primary);">🩺 Doctor Information</h3>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Full Name</label>
                    <p style="margin: 0.5rem 0; font-weight: 500; font-size: 1.1rem;">
                        Dr. <?php echo htmlspecialchars($appointment['doctor_first_name'] . ' ' . $appointment['doctor_last_name']); ?>
                    </p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Specialization</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <span class="badge badge-info">
                            <?php echo htmlspecialchars($appointment['specialization']); ?>
                        </span>
                    </p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Email</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <a href="mailto:<?php echo htmlspecialchars($appointment['doctor_email']); ?>" style="color: var(--primary); text-decoration: none;">
                            <?php echo htmlspecialchars($appointment['doctor_email']); ?>
                        </a>
                    </p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Phone</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <?php echo htmlspecialchars($appointment['doctor_phone'] ?? 'N/A'); ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Appointment Details -->
        <div class="card" style="margin-bottom: 2rem;">
            <div style="border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                <h3 style="margin: 0; color: var(--primary);">📋 Appointment Details</h3>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase; display: block;">Date & Time</label>
                <p style="margin: 0.5rem 0; padding: 1rem; background: var(--bg-secondary); border-radius: 8px; border-left: 4px solid var(--primary); font-weight: 500;">
                    📅 <?php echo date('l, F d, Y', strtotime($appointment['appointment_date'])); ?><br>
                    🕐 <?php echo date('H:i', strtotime($appointment['appointment_date'])); ?>
                </p>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase; display: block;">Reason for Visit</label>
                <p style="margin: 0.5rem 0; padding: 1rem; background: var(--bg-secondary); border-radius: 8px; border-left: 4px solid var(--primary);">
                    <?php echo nl2br(htmlspecialchars($appointment['reason_for_visit'])); ?>
                </p>
            </div>
            <?php if ($appointment['notes']): ?>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase; display: block;">Additional Notes</label>
                    <p style="margin: 0.5rem 0; padding: 1rem; background: var(--bg-secondary); border-radius: 8px; border-left: 4px solid var(--info);">
                        <?php echo nl2br(htmlspecialchars($appointment['notes'])); ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Metadata -->
        <div class="card" style="background: var(--bg-secondary);">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Status</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <span class="badge badge-<?php 
                            echo $appointment['status'] === 'scheduled' ? 'success' : 
                                ($appointment['status'] === 'completed' ? 'info' : 
                                ($appointment['status'] === 'cancelled' ? 'danger' : 'warning'));
                        ?>">
                            <?php echo ucfirst($appointment['status']); ?>
                        </span>
                    </p>
                </div>
                <div>
                    <label style="color: var(--text-secondary); font-size: 0.9rem; text-transform: uppercase;">Created</label>
                    <p style="margin: 0.5rem 0; font-weight: 500;">
                        <?php echo date('M d, Y H:i', strtotime($appointment['created_at'])); ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <a href="<?php echo BASE_URL; ?>?page=appointments&action=edit&id=<?php echo $appointment['id']; ?>" class="btn btn-primary">
                ✏️ Edit Appointment
            </a>
            <?php if ($appointment['status'] === 'scheduled'): ?>
                <form method="POST" action="<?php echo BASE_URL; ?>?page=appointments&action=cancel" style="display: inline;">
                    <input type="hidden" name="id" value="<?php echo $appointment['id']; ?>">
                    <button type="submit" class="btn btn-warning" onclick="return confirm('Cancel this appointment?');">
                        🚫 Cancel Appointment
                    </button>
                </form>
            <?php endif; ?>
            <a href="<?php echo BASE_URL; ?>?page=appointments" class="btn">Back to List</a>
        </div>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
