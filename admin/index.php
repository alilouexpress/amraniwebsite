<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';
require_once '../config/config.php';

// Get statistics
try {
    $stats = [
        'total_appointments' => getRow($pdo, "SELECT COUNT(*) as count FROM appointments")['count'],
        'pending_appointments' => getRow($pdo, "SELECT COUNT(*) as count FROM appointments WHERE status = 'pending'")['count'],
        'total_services' => getRow($pdo, "SELECT COUNT(*) as count FROM services WHERE is_active = 1")['count'],
        'total_cases' => getRow($pdo, "SELECT COUNT(*) as count FROM before_after_cases WHERE is_visible = 1")['count']
    ];
    
    // Get recent appointments
    $recentAppointments = getRows($pdo, "
        SELECT a.*, s.service_name 
        FROM appointments a 
        LEFT JOIN services s ON a.service_id = s.id 
        ORDER BY a.created_at DESC 
        LIMIT 5
    ");
    
} catch (Exception $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $stats = ['total_appointments' => 0, 'pending_appointments' => 0, 'total_services' => 0, 'total_cases' => 0];
    $recentAppointments = [];
}

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <div class="stat-value"><?php echo $stats['total_appointments']; ?></div>
        <div class="stat-label">Total Appointments</div>
    </div>
    
    <div class="stat-card warning">
        <div class="stat-icon">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-value"><?php echo $stats['pending_appointments']; ?></div>
        <div class="stat-label">Pending Appointments</div>
    </div>
    
    <div class="stat-card success">
        <div class="stat-icon">
            <i class="fas fa-tooth"></i>
        </div>
        <div class="stat-value"><?php echo $stats['total_services']; ?></div>
        <div class="stat-label">Active Services</div>
    </div>
    
    <div class="stat-card danger">
        <div class="stat-icon">
            <i class="fas fa-images"></i>
        </div>
        <div class="stat-value"><?php echo $stats['total_cases']; ?></div>
        <div class="stat-label">Before/After Cases</div>
    </div>
</div>

<!-- Recent Appointments -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Recent Appointments</h3>
        <a href="appointments.php" class="btn btn-primary btn-sm">
            <i class="fas fa-eye"></i> View All
        </a>
    </div>
    
    <?php if (empty($recentAppointments)): ?>
        <p class="text-muted">No appointments yet.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>Service</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentAppointments as $appointment): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['service_name'] ?? 'N/A'); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($appointment['preferred_date'] . ' ' . $appointment['preferred_time'])); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $appointment['status']; ?>">
                                <?php echo ucfirst($appointment['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="appointments.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Quick Actions</h3>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <a href="theme.php" class="btn btn-primary">
            <i class="fas fa-palette"></i> Customize Theme
        </a>
        <a href="content.php" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit Content
        </a>
        <a href="media.php" class="btn btn-primary">
            <i class="fas fa-upload"></i> Upload Media
        </a>
        <a href="services.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Service
        </a>
    </div>
</div>

<style>
.badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    font-size: 0.85rem;
    font-weight: 500;
}
.badge-pending { background-color: #ffc107; color: #000; }
.badge-confirmed { background-color: #28a745; color: #fff; }
.badge-cancelled { background-color: #dc3545; color: #fff; }
.badge-completed { background-color: #6c757d; color: #fff; }
</style>

<?php include 'includes/footer.php'; ?>
