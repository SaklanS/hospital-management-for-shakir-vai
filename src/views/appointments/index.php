<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>📅 Appointment Management</h1>
        <a href="<?php echo BASE_URL; ?>?page=appointments&action=create" class="btn btn-primary">
            ➕ New Appointment
        </a>
    </div>

    <?php if (isset($_GET['cancelled'])): ?>
        <div class="alert alert-success">
            ✓ Appointment cancelled successfully
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">
            ✓ Appointment deleted successfully
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            ✗ Error: <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <!-- Filter Bar -->
    <div class="search-section" style="margin-bottom: 2rem;">
        <form method="GET" style="display: grid; grid-template-columns: 1fr auto auto auto auto; gap: 1rem;">
            <input type="hidden" name="page" value="appointments">
            <select name="status" class="input-field">
                <option value="">All Status</option>
                <option value="scheduled" <?php echo $status === 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                <option value="completed" <?php echo $status === 'completed' ? 'selected' : ''; ?>>Completed</option>
                <option value="cancelled" <?php echo $status === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                <option value="no-show" <?php echo $status === 'no-show' ? 'selected' : ''; ?>>No-Show</option>
            </select>
            <input 
                type="date" 
                name="date_from"
                value="<?php echo htmlspecialchars($dateFrom); ?>"
                class="input-field"
            >
            <input 
                type="date"
                name="date_to"
                value="<?php echo htmlspecialchars($dateTo); ?>"
                class="input-field"
            >
            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if ($status || $dateFrom || $dateTo): ?>
                <a href="<?php echo BASE_URL; ?>?page=appointments" class="btn">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1.5rem;">
            <div style="font-size: 0.9rem; opacity: 0.9;">Scheduled</div>
            <div style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem;"><?php echo $stats['scheduled']; ?></div>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 1.5rem;">
            <div style="font-size: 0.9rem; opacity: 0.9;">Completed</div>
            <div style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem;"><?php echo $stats['completed']; ?></div>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 1.5rem;">
            <div style="font-size: 0.9rem; opacity: 0.9;">Upcoming (7 days)</div>
            <div style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem;"><?php echo $stats['upcoming']; ?></div>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 1.5rem;">
            <div style="font-size: 0.9rem; opacity: 0.9;">Cancelled</div>
            <div style="font-size: 2rem; font-weight: bold; margin-top: 0.5rem;"><?php echo $stats['cancelled']; ?></div>
        </div>
    </div>

    <!-- Today's Appointments -->
    <?php if (!empty($todayAppointments)): ?>
        <div class="card" style="margin-bottom: 2rem;">
            <div style="border-bottom: 2px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1rem;">
                <h3 style="margin: 0; color: var(--primary);">📅 Today's Appointments (<?php echo count($todayAppointments); ?>)</h3>
            </div>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: var(--bg-secondary);">
                        <th style="padding: 0.75rem; text-align: left; font-size: 0.9rem;">Time</th>
                        <th style="padding: 0.75rem; text-align: left; font-size: 0.9rem;">Patient</th>
                        <th style="padding: 0.75rem; text-align: left; font-size: 0.9rem;">Doctor</th>
                        <th style="padding: 0.75rem; text-align: left; font-size: 0.9rem;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($todayAppointments as $apt): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 0.75rem;"><?php echo date('H:i', strtotime($apt['appointment_date'])); ?></td>
                            <td style="padding: 0.75rem;"><?php echo htmlspecialchars($apt['patient_first_name'] . ' ' . $apt['patient_last_name']); ?></td>
                            <td style="padding: 0.75rem;">Dr. <?php echo htmlspecialchars($apt['doctor_first_name'] . ' ' . $apt['doctor_last_name']); ?></td>
                            <td style="padding: 0.75rem;">
                                <span class="badge badge-<?php echo $apt['status'] === 'scheduled' ? 'success' : ($apt['status'] === 'completed' ? 'info' : 'warning'); ?>">
                                    <?php echo ucfirst($apt['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Appointments Table -->
    <div class="card" style="overflow: auto;">
        <?php if (empty($appointments)): ?>
            <div style="padding: 2rem; text-align: center; color: var(--text-secondary);">
                <p>No appointments found. <a href="<?php echo BASE_URL; ?>?page=appointments&action=create">Book one now</a></p>
            </div>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: var(--bg-secondary); border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 1rem; text-align: left;">Date & Time</th>
                        <th style="padding: 1rem; text-align: left;">Patient</th>
                        <th style="padding: 1rem; text-align: left;">Doctor</th>
                        <th style="padding: 1rem; text-align: left;">Reason</th>
                        <th style="padding: 1rem; text-align: left;">Status</th>
                        <th style="padding: 1rem; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $apt): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 1rem;">
                                <strong><?php echo date('M d, Y H:i', strtotime($apt['appointment_date'])); ?></strong>
                            </td>
                            <td style="padding: 1rem;">
                                <?php echo htmlspecialchars($apt['patient_first_name'] . ' ' . $apt['patient_last_name']); ?>
                            </td>
                            <td style="padding: 1rem;">
                                Dr. <?php echo htmlspecialchars($apt['doctor_first_name'] . ' ' . $apt['doctor_last_name']); ?>
                            </td>
                            <td style="padding: 1rem;">
                                <?php echo htmlspecialchars(substr($apt['reason_for_visit'], 0, 40)); ?>...
                            </td>
                            <td style="padding: 1rem;">
                                <span class="badge badge-<?php 
                                    echo $apt['status'] === 'scheduled' ? 'success' : 
                                        ($apt['status'] === 'completed' ? 'info' : 
                                        ($apt['status'] === 'cancelled' ? 'danger' : 'warning'));
                                ?>">
                                    <?php echo ucfirst($apt['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                    <a href="<?php echo BASE_URL; ?>?page=appointments&action=view&id=<?php echo $apt['id']; ?>" 
                                       class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">👁️ View</a>
                                    <a href="<?php echo BASE_URL; ?>?page=appointments&action=edit&id=<?php echo $apt['id']; ?>" 
                                       class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">✏️ Edit</a>
                                    <?php if ($apt['status'] === 'scheduled'): ?>
                                        <form method="POST" action="<?php echo BASE_URL; ?>?page=appointments&action=cancel" style="display: inline;">
                                            <input type="hidden" name="id" value="<?php echo $apt['id']; ?>">
                                            <button type="submit" class="btn btn-warning" style="padding: 0.5rem 1rem; font-size: 0.9rem;" 
                                                    onclick="return confirm('Cancel this appointment?');">🚫 Cancel</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <div style="padding: 1.5rem; display: flex; justify-content: center; gap: 0.5rem; border-top: 1px solid var(--border-color);">
                <?php if ($page > 1): ?>
                    <a href="<?php echo BASE_URL; ?>?page=appointments&page_num=1&status=<?php echo urlencode($status); ?>&date_from=<?php echo urlencode($dateFrom); ?>&date_to=<?php echo urlencode($dateTo); ?>" class="btn">First</a>
                    <a href="<?php echo BASE_URL; ?>?page=appointments&page_num=<?php echo $page - 1; ?>&status=<?php echo urlencode($status); ?>&date_from=<?php echo urlencode($dateFrom); ?>&date_to=<?php echo urlencode($dateTo); ?>" class="btn">Previous</a>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <?php if ($i === $page): ?>
                        <button class="btn" style="background-color: var(--primary); color: white; cursor: default;"><?php echo $i; ?></button>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>?page=appointments&page_num=<?php echo $i; ?>&status=<?php echo urlencode($status); ?>&date_from=<?php echo urlencode($dateFrom); ?>&date_to=<?php echo urlencode($dateTo); ?>" class="btn"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?php echo BASE_URL; ?>?page=appointments&page_num=<?php echo $page + 1; ?>&status=<?php echo urlencode($status); ?>&date_from=<?php echo urlencode($dateFrom); ?>&date_to=<?php echo urlencode($dateTo); ?>" class="btn">Next</a>
                    <a href="<?php echo BASE_URL; ?>?page=appointments&page_num=<?php echo $totalPages; ?>&status=<?php echo urlencode($status); ?>&date_from=<?php echo urlencode($dateFrom); ?>&date_to=<?php echo urlencode($dateTo); ?>" class="btn">Last</a>
                <?php endif; ?>
            </div>

            <div style="padding: 0.5rem 1.5rem; text-align: center; color: var(--text-secondary); font-size: 0.9rem;">
                Showing page <?php echo $page; ?> of <?php echo $totalPages; ?> (<?php echo $totalCount; ?> total)
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
