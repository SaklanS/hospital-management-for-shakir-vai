<?php
/**
 * Billing List View
 */

// Don't include header, it's already included by controller
?>

<div class="content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>💳 Billing & Invoices</h2>
        <a href="<?php echo BASE_URL; ?>?page=billing&action=create" class="btn btn-success">➕ New Invoice</a>
    </div>

    <?php if (isset($_GET['success']) && $_GET['success'] === 'created'): ?>
        <div class="alert alert-success">
            ✓ Invoice created successfully
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">
            ✓ Invoice deleted successfully
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            ✗ <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="stats-grid" style="margin-bottom: 2rem;">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <h3>Total Invoices</h3>
            <p class="stat-number"><?php echo $stats['total_invoices'] ?? 0; ?></p>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <h3>Paid</h3>
            <p class="stat-number">$<?php echo number_format($stats['total_paid'] ?? 0, 2); ?></p>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h3>Pending</h3>
            <p class="stat-number">$<?php echo number_format($stats['total_pending'] ?? 0, 2); ?></p>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <h3>Total Amount</h3>
            <p class="stat-number">$<?php echo number_format($stats['total_amount'] ?? 0, 2); ?></p>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card" style="margin-bottom: 2rem; padding: 1.5rem;">
        <form method="GET" action="" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <input type="hidden" name="page" value="billing">
            
            <select name="status" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="pending" <?php echo ($filters['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="partial" <?php echo ($filters['status'] === 'partial') ? 'selected' : ''; ?>>Partial</option>
                <option value="paid" <?php echo ($filters['status'] === 'paid') ? 'selected' : ''; ?>>Paid</option>
                <option value="cancelled" <?php echo ($filters['status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
            </select>

            <select name="patient_id" onchange="this.form.submit()">
                <option value="">All Patients</option>
                <?php foreach ($patients as $patient): ?>
                    <option value="<?php echo $patient['id']; ?>" <?php echo ($filters['patient_id'] === $patient['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <!-- Invoices Table -->
    <div class="card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Invoice ID</th>
                    <th>Patient</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Method</th>
                    <th>Due Date</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($billings)): ?>
                    <?php foreach ($billings as $billing): ?>
                        <tr>
                            <td>#<?php echo $billing['id']; ?></td>
                            <td><?php echo htmlspecialchars($billing['first_name'] . ' ' . $billing['last_name']); ?></td>
                            <td>$<?php echo number_format($billing['amount'], 2); ?></td>
                            <td>
                                <span class="badge badge-<?php 
                                    echo ($billing['payment_status'] === 'paid') ? 'success' : 
                                         (($billing['payment_status'] === 'pending') ? 'warning' : 'primary');
                                ?>">
                                    <?php echo ucfirst($billing['payment_status']); ?>
                                </span>
                            </td>
                            <td><?php echo ucfirst($billing['payment_method']); ?></td>
                            <td><?php echo $billing['due_date'] ? date('M d, Y', strtotime($billing['due_date'])) : '-'; ?></td>
                            <td><?php echo date('M d, Y', strtotime($billing['created_at'])); ?></td>
                            <td>
                                <a href="<?php echo BASE_URL; ?>?page=billing&action=view&id=<?php echo $billing['id']; ?>" class="btn" style="padding: 0.25rem 0.75rem; font-size: 0.85rem;">View</a>
                                <a href="<?php echo BASE_URL; ?>?page=billing&action=delete&id=<?php echo $billing['id']; ?>" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.85rem;" onclick="return confirm('Delete this invoice?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 2rem; color: var(--text-secondary);">
                            No invoices found. <a href="<?php echo BASE_URL; ?>?page=billing&action=create">Create one</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <div style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 2rem;">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="<?php echo BASE_URL; ?>?page=billing&page_num=<?php echo $i; ?>" 
                   class="btn" style="padding: 0.5rem 1rem; <?php echo ($i === $page) ? 'opacity: 0.6;' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>
