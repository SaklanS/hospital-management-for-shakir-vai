<?php
/**
 * Billing Payment Recording View
 */
?>

<div class="form-wrapper">
    <h2>Record Payment - Invoice #<?php echo $billing['id']; ?></h2>

    <div class="card" style="margin-bottom: 2rem;">
        <p><strong>Patient:</strong> <?php echo htmlspecialchars($billing['first_name'] . ' ' . $billing['last_name']); ?></p>
        <p><strong>Outstanding Amount:</strong> <span style="font-size: 1.3rem; color: var(--danger);">$<?php echo number_format($billing['amount'], 2); ?></span></p>
    </div>

    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <div class="alert alert-danger">
                ✗ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="amount">Payment Amount ($) *</label>
            <input 
                type="number" 
                id="amount" 
                name="amount" 
                step="0.01" 
                min="0" 
                placeholder="0.00" 
                value="<?php echo $billing['amount']; ?>"
                required
            >
            <small style="color: var(--text-secondary);">Enter the amount being paid</small>
        </div>

        <div class="form-group">
            <label for="payment_method">Payment Method</label>
            <select id="payment_method" name="payment_method">
                <option value="cash">Cash</option>
                <option value="card">Card</option>
                <option value="check">Check</option>
                <option value="insurance">Insurance</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-success">✓ Record Payment</button>
            <a href="<?php echo BASE_URL; ?>?page=billing&action=view&id=<?php echo $billing['id']; ?>" class="btn btn-danger" style="text-decoration: none; text-align: center;">Cancel</a>
        </div>
    </form>
</div>
