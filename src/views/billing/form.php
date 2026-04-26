<?php
/**
 * Billing Form View
 */
?>

<div class="form-wrapper">
    <h2><?php echo isset($billing) ? 'Edit Invoice' : 'Create Invoice'; ?></h2>

    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <div class="alert alert-danger">
                ✗ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="patient_id">Patient *</label>
            <select id="patient_id" name="patient_id" required>
                <option value="">Select a patient</option>
                <?php foreach ($patients as $patient): ?>
                    <option value="<?php echo $patient['id']; ?>" 
                        <?php echo (isset($billing) && $billing['patient_id'] === $patient['id']) || ($formData['patient_id'] ?? '') === $patient['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="amount">Amount ($) *</label>
            <input 
                type="number" 
                id="amount" 
                name="amount" 
                step="0.01" 
                min="0" 
                placeholder="0.00" 
                value="<?php echo isset($billing) ? $billing['amount'] : ($formData['amount'] ?? ''); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea 
                id="description" 
                name="description" 
                placeholder="Invoice description"
            ><?php echo isset($billing) ? htmlspecialchars($billing['description']) : ($formData['description'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label for="payment_status">Payment Status</label>
            <select id="payment_status" name="payment_status">
                <option value="pending" <?php echo (isset($billing) ? $billing['payment_status'] === 'pending' : true) ? 'selected' : ''; ?>>Pending</option>
                <option value="partial" <?php echo (isset($billing) && $billing['payment_status'] === 'partial') ? 'selected' : ''; ?>>Partial</option>
                <option value="paid" <?php echo (isset($billing) && $billing['payment_status'] === 'paid') ? 'selected' : ''; ?>>Paid</option>
                <option value="cancelled" <?php echo (isset($billing) && $billing['payment_status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
            </select>
        </div>

        <div class="form-group">
            <label for="payment_method">Payment Method</label>
            <select id="payment_method" name="payment_method">
                <option value="cash" <?php echo (isset($billing) ? $billing['payment_method'] === 'cash' : true) ? 'selected' : ''; ?>>Cash</option>
                <option value="card" <?php echo (isset($billing) && $billing['payment_method'] === 'card') ? 'selected' : ''; ?>>Card</option>
                <option value="check" <?php echo (isset($billing) && $billing['payment_method'] === 'check') ? 'selected' : ''; ?>>Check</option>
                <option value="insurance" <?php echo (isset($billing) && $billing['payment_method'] === 'insurance') ? 'selected' : ''; ?>>Insurance</option>
            </select>
        </div>

        <div class="form-group">
            <label for="due_date">Due Date</label>
            <input 
                type="date" 
                id="due_date" 
                name="due_date" 
                value="<?php echo isset($billing) && $billing['due_date'] ? date('Y-m-d', strtotime($billing['due_date'])) : ''; ?>"
            >
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-success">
                <?php echo isset($billing) ? '✓ Update Invoice' : '✓ Create Invoice'; ?>
            </button>
            <a href="<?php echo BASE_URL; ?>?page=billing" class="btn btn-danger" style="text-decoration: none; text-align: center;">Cancel</a>
        </div>
    </form>
</div>
