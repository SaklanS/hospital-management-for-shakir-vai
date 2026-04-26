<?php
/**
 * Billing Detail View
 */
?>

<div class="content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Invoice #<?php echo $billing['id']; ?></h2>
        <div style="display: flex; gap: 1rem;">
            <a href="<?php echo BASE_URL; ?>?page=billing&action=edit&id=<?php echo $billing['id']; ?>" class="btn">✏️ Edit</a>
            <a href="<?php echo BASE_URL; ?>?page=billing&action=pay&id=<?php echo $billing['id']; ?>" class="btn btn-success">💰 Record Payment</a>
            <a href="<?php echo BASE_URL; ?>?page=billing" class="btn btn-danger">← Back</a>
        </div>
    </div>

    <?php if (isset($_GET['success']) && $_GET['success'] === 'updated'): ?>
        <div class="alert alert-success">
            ✓ Invoice updated successfully
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['success']) && $_GET['success'] === 'payment_recorded'): ?>
        <div class="alert alert-success">
            ✓ Payment recorded successfully
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
        <!-- Invoice Info -->
        <div class="card">
            <h3>Invoice Information</h3>
            <div style="margin-top: 1rem;">
                <div style="margin-bottom: 1rem;">
                    <label style="font-size: 0.9rem; color: var(--text-secondary);">Invoice ID</label>
                    <p>#<?php echo $billing['id']; ?></p>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="font-size: 0.9rem; color: var(--text-secondary);">Created</label>
                    <p><?php echo date('M d, Y', strtotime($billing['created_at'])); ?></p>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="font-size: 0.9rem; color: var(--text-secondary);">Due Date</label>
                    <p><?php echo $billing['due_date'] ? date('M d, Y', strtotime($billing['due_date'])) : 'Not set'; ?></p>
                </div>
                <div>
                    <label style="font-size: 0.9rem; color: var(--text-secondary);">Status</label>
                    <p>
                        <span class="badge badge-<?php 
                            echo ($billing['payment_status'] === 'paid') ? 'success' : 
                                 (($billing['payment_status'] === 'pending') ? 'warning' : 'primary');
                        ?>">
                            <?php echo ucfirst($billing['payment_status']); ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Patient Info -->
        <div class="card">
            <h3>Patient Information</h3>
            <div style="margin-top: 1rem;">
                <div style="margin-bottom: 1rem;">
                    <label style="font-size: 0.9rem; color: var(--text-secondary);">Name</label>
                    <p><?php echo htmlspecialchars($billing['first_name'] . ' ' . $billing['last_name']); ?></p>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="font-size: 0.9rem; color: var(--text-secondary);">Email</label>
                    <p><?php echo htmlspecialchars($billing['email']); ?></p>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="font-size: 0.9rem; color: var(--text-secondary);">Phone</label>
                    <p><?php echo htmlspecialchars($billing['phone'] ?? 'N/A'); ?></p>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="card">
            <h3>Payment Information</h3>
            <div style="margin-top: 1rem;">
                <div style="margin-bottom: 1rem;">
                    <label style="font-size: 0.9rem; color: var(--text-secondary);">Amount</label>
                    <p style="font-size: 1.5rem; font-weight: bold; color: var(--primary);">
                        $<?php echo number_format($billing['amount'], 2); ?>
                    </p>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="font-size: 0.9rem; color: var(--text-secondary);">Payment Method</label>
                    <p><?php echo ucfirst($billing['payment_method']); ?></p>
                </div>
                <div>
                    <label style="font-size: 0.9rem; color: var(--text-secondary);">Paid Date</label>
                    <p><?php echo $billing['paid_date'] ? date('M d, Y', strtotime($billing['paid_date'])) : 'Not paid'; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Description -->
    <?php if ($billing['description']): ?>
        <div class="card">
            <h3>Description</h3>
            <p><?php echo nl2br(htmlspecialchars($billing['description'])); ?></p>
        </div>
    {% endif; %}
</div>
