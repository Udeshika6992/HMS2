<?php
$page_title = 'Notifications';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Mark notification as read if ID is provided
if (isset($_GET['mark_read'])) {
    $notif_id = (int)$_GET['mark_read'];
    $update_sql = "UPDATE notifications SET is_read = 1 WHERE id = $notif_id AND user_id = $patient_id";
    mysqli_query($conn, $update_sql);
    redirect('notifications.php');
}

// Mark all as read
if (isset($_GET['mark_all_read'])) {
    $update_sql = "UPDATE notifications SET is_read = 1 WHERE user_id = $patient_id AND is_read = 0";
    mysqli_query($conn, $update_sql);
    logActivity($patient_id, "Marked all notifications as read");
    redirect('notifications.php');
}

// Get filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// Build query
$sql = "SELECT * FROM notifications 
        WHERE user_id = $patient_id";

if ($filter == 'unread') {
    $sql .= " AND is_read = 0";
} elseif ($filter == 'read') {
    $sql .= " AND is_read = 1";
}

$sql .= " ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

// Get counts
$count_sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) as unread
              FROM notifications 
              WHERE user_id = $patient_id";
$count_result = mysqli_query($conn, $count_sql);
$counts = mysqli_fetch_assoc($count_result);
?>
<?php include '../includes/patient-header.php'; ?>

<div class="notifications-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-bell"></i>
            Notifications
            <?php if ($counts['unread'] > 0): ?>
                <span class="unread-badge"><?php echo $counts['unread']; ?> new</span>
            <?php endif; ?>
        </h1>
        <div class="header-actions">
            <?php if ($counts['unread'] > 0): ?>
                <a href="?mark_all_read=1" class="btn btn-outline-primary" 
                   onclick="return confirm('Mark all notifications as read?')">
                    <i class="fas fa-check-double"></i> Mark All Read
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <a href="?filter=all" class="filter-tab <?php echo $filter == 'all' ? 'active' : ''; ?>">
            All <span class="count"><?php echo $counts['total']; ?></span>
        </a>
        <a href="?filter=unread" class="filter-tab <?php echo $filter == 'unread' ? 'active' : ''; ?>">
            Unread <span class="count"><?php echo $counts['unread']; ?></span>
        </a>
        <a href="?filter=read" class="filter-tab <?php echo $filter == 'read' ? 'active' : ''; ?>">
            Read
        </a>
    </div>

    <!-- Notifications List -->
    <div class="notifications-list">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while($notif = mysqli_fetch_assoc($result)): ?>
                <div class="notification-item <?php echo $notif['is_read'] ? 'read' : 'unread'; ?>">
                    <div class="notification-icon type-<?php echo $notif['type']; ?>">
                        <?php 
                        $icon = 'fa-bell';
                        switch($notif['type']) {
                            case 'appointment': $icon = 'fa-calendar-check'; break;
                            case 'medical': $icon = 'fa-notes-medical'; break;
                            case 'prescription': $icon = 'fa-prescription'; break;
                            case 'system': $icon = 'fa-cog'; break;
                        }
                        ?>
                        <i class="fas <?php echo $icon; ?>"></i>
                    </div>
                    
                    <div class="notification-content">
                        <h4><?php echo $notif['title']; ?></h4>
                        <p><?php echo $notif['message']; ?></p>
                        <div class="notification-meta">
                            <span class="time">
                                <i class="far fa-clock"></i> <?php echo timeAgo($notif['created_at']); ?>
                            </span>
                            <?php if ($notif['type'] != 'system'): ?>
                                <span class="type-badge type-<?php echo $notif['type']; ?>">
                                    <?php echo ucfirst($notif['type']); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if (!$notif['is_read']): ?>
                        <a href="?mark_read=<?php echo $notif['id']; ?>" class="mark-read" title="Mark as read">
                            <i class="fas fa-check-circle"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-bell-slash"></i>
                <h3>No Notifications</h3>
                <p>You don't have any notifications at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.notifications-page {
    padding: 20px;
}

/* Page Header */
.page-header {
    background: white;
    border-radius: 16px;
    padding: 20px 25px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.unread-badge {
    background: #10b981;
    color: white;
    font-size: 0.7rem;
    padding: 3px 8px;
    border-radius: 20px;
    margin-left: 10px;
    vertical-align: middle;
}

/* Filter Tabs */
.filter-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
    background: white;
    padding: 10px;
    border-radius: 12px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.filter-tab {
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    color: #6c757d;
    font-weight: 500;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-tab .count {
    background: #e9ecef;
    color: #495057;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 0.7rem;
}

.filter-tab:hover {
    background: #f8f9fa;
    color: #10b981;
}

.filter-tab.active {
    background: #10b981;
    color: white;
}

.filter-tab.active .count {
    background: rgba(255,255,255,0.2);
    color: white;
}

/* Notifications List */
.notifications-list {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    transition: all 0.3s;
    position: relative;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item.unread {
    background: #f8f9fa;
}

.notification-item:hover {
    background: #f1f3f5;
}

.notification-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: white;
    flex-shrink: 0;
}

.notification-icon.type-appointment { background: #10b981; }
.notification-icon.type-medical { background: #3b82f6; }
.notification-icon.type-prescription { background: #8b5cf6; }
.notification-icon.type-system { background: #6c757d; }

.notification-content {
    flex: 1;
}

.notification-content h4 {
    margin: 0 0 8px 0;
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
}

.notification-content p {
    margin: 0 0 10px 0;
    color: #4b5563;
    font-size: 0.9rem;
    line-height: 1.5;
}

.notification-meta {
    display: flex;
    align-items: center;
    gap: 15px;
    font-size: 0.8rem;
}

.notification-meta .time {
    color: #6c757d;
    display: flex;
    align-items: center;
    gap: 4px;
}

.notification-meta .time i {
    font-size: 0.7rem;
}

.type-badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 500;
}

.type-badge.type-appointment { background: #d1e7dd; color: #0f5132; }
.type-badge.type-medical { background: #cfe2ff; color: #0a58ca; }
.type-badge.type-prescription { background: #e2d9f3; color: #5a3e8a; }

.mark-read {
    color: #10b981;
    font-size: 1.2rem;
    opacity: 0.5;
    transition: all 0.3s;
    text-decoration: none;
}

.mark-read:hover {
    opacity: 1;
    transform: scale(1.1);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h3 {
    margin-bottom: 10px;
    color: #1f2937;
}

.empty-state p {
    color: #6c757d;
}

/* Responsive */
@media (max-width: 768px) {
    .filter-tabs {
        flex-direction: column;
    }
    
    .notification-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .mark-read {
        position: absolute;
        top: 20px;
        right: 20px;
    }
}
</style>

<?php include '../includes/patient-footer.php'; ?>