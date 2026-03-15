<?php
$page_title = 'Contact Messages';
require_once '../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

// Handle mark as read
if (isset($_GET['mark_read'])) {
    $message_id = (int)$_GET['mark_read'];
    $update_sql = "UPDATE contact_messages SET is_read = 1 WHERE id = $message_id";
    mysqli_query($conn, $update_sql);
    logActivity($_SESSION['user_id'], "Marked message #$message_id as read");
    $_SESSION['success'] = 'Message marked as read';
    redirect('contact-messages.php');
}

// Handle mark all as read
if (isset($_GET['mark_all_read'])) {
    $update_sql = "UPDATE contact_messages SET is_read = 1 WHERE is_read = 0";
    mysqli_query($conn, $update_sql);
    logActivity($_SESSION['user_id'], "Marked all messages as read");
    $_SESSION['success'] = 'All messages marked as read';
    redirect('contact-messages.php');
}

// Handle delete message
if (isset($_GET['delete'])) {
    $message_id = (int)$_GET['delete'];
    $delete_sql = "DELETE FROM contact_messages WHERE id = $message_id";
    if (mysqli_query($conn, $delete_sql)) {
        logActivity($_SESSION['user_id'], "Deleted message #$message_id");
        $_SESSION['success'] = 'Message deleted successfully';
    } else {
        $_SESSION['error'] = 'Failed to delete message';
    }
    redirect('contact-messages.php');
}

// Handle reply (simulated - in real system would send email)
if (isset($_POST['reply'])) {
    $message_id = (int)$_POST['message_id'];
    $reply_message = sanitize($_POST['reply_message']);
    
    // In a real system, you would send an email here
    // For demo, we just mark as replied
    $update_sql = "UPDATE contact_messages SET replied = 1, is_read = 1 WHERE id = $message_id";
    
    if (mysqli_query($conn, $update_sql)) {
        logActivity($_SESSION['user_id'], "Replied to message #$message_id");
        $_SESSION['success'] = 'Reply sent successfully';
    } else {
        $_SESSION['error'] = 'Failed to send reply';
    }
    redirect('contact-messages.php');
}

// Get filter
$filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : 'all';

// Build query
$sql = "SELECT * FROM contact_messages WHERE 1=1";

if ($filter == 'unread') {
    $sql .= " AND is_read = 0";
} elseif ($filter == 'read') {
    $sql .= " AND is_read = 1";
} elseif ($filter == 'replied') {
    $sql .= " AND replied = 1";
}

$sql .= " ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

// Get counts
$count_sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) as unread,
                SUM(CASE WHEN replied = 1 THEN 1 ELSE 0 END) as replied
              FROM contact_messages";
$count_result = mysqli_query($conn, $count_sql);
$counts = mysqli_fetch_assoc($count_result);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<style>
:root {
    --primary: #4361ee;
    --primary-dark: #3a56d4;
    --secondary: #6c757d;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --info: #3b82f6;
    --light: #f8fafc;
    --dark: #1e293b;
}

.messages-page {
    padding: 20px;
    background: #f1f5f9;
    min-height: 100vh;
}

/* Page Header */
.page-header {
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    border-left: 5px solid var(--primary);
}

.page-title {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--dark);
    display: flex;
    align-items: center;
    gap: 15px;
}

.page-title i {
    color: var(--primary);
    background: rgba(67, 97, 238, 0.1);
    padding: 12px;
    border-radius: 12px;
}

.unread-badge {
    background: var(--danger);
    color: white;
    font-size: 0.8rem;
    padding: 5px 12px;
    border-radius: 30px;
    margin-left: 10px;
}

/* Stats Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    transition: all 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 15px -3px rgba(67, 97, 238, 0.2);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-icon.primary { background: var(--primary); }
.stat-icon.success { background: var(--success); }
.stat-icon.warning { background: var(--warning); }

.stat-info h3 {
    margin: 0 0 5px 0;
    font-size: 0.85rem;
    color: var(--secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-number {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--dark);
    line-height: 1.2;
}

/* Filter Tabs */
.filter-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
    background: white;
    padding: 10px;
    border-radius: 50px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    flex-wrap: wrap;
}

.filter-tab {
    padding: 10px 25px;
    border-radius: 40px;
    text-decoration: none;
    color: var(--secondary);
    font-weight: 500;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-tab .count {
    background: #e9ecef;
    color: var(--secondary);
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 0.7rem;
}

.filter-tab:hover {
    background: #f8f9fa;
    color: var(--primary);
}

.filter-tab.active {
    background: var(--primary);
    color: white;
}

.filter-tab.active .count {
    background: rgba(255,255,255,0.2);
    color: white;
}

/* Action Bar */
.action-bar {
    background: white;
    border-radius: 16px;
    padding: 15px 20px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    flex-wrap: wrap;
    gap: 15px;
}

.action-buttons {
    display: flex;
    gap: 10px;
}

.btn-primary {
    background: var(--primary);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

.btn-secondary {
    background: white;
    color: var(--secondary);
    border: 2px solid #e9ecef;
    padding: 8px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.btn-secondary:hover {
    background: #f8f9fa;
    border-color: var(--primary);
    color: var(--primary);
}

.search-box {
    display: flex;
    align-items: center;
    gap: 10px;
}

.search-box input {
    padding: 8px 15px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    width: 250px;
    transition: all 0.3s;
}

.search-box input:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
}

/* Messages Grid */
.messages-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.message-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: all 0.3s;
    border: 1px solid #e9ecef;
}

.message-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 25px -5px rgba(67, 97, 238, 0.2);
}

.message-card.unread {
    border-left: 4px solid var(--primary);
    background: #f0f9ff;
}

.message-card.read {
    opacity: 0.9;
}

.message-card.replied {
    border-left: 4px solid var(--success);
}

.message-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.sender-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.sender-avatar {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.3rem;
    font-weight: bold;
}

.sender-details h4 {
    margin: 0 0 5px 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--dark);
}

.sender-details .email {
    margin: 0;
    color: var(--secondary);
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

.sender-details .email i {
    font-size: 0.8rem;
    color: var(--primary);
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 30px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-badge.unread {
    background: var(--primary);
    color: white;
}

.status-badge.read {
    background: #e9ecef;
    color: var(--secondary);
}

.status-badge.replied {
    background: #d1fae5;
    color: #065f46;
}

.message-body {
    padding: 20px;
}

.message-subject {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 10px;
}

.message-content {
    color: var(--secondary);
    line-height: 1.6;
    margin-bottom: 15px;
    max-height: 100px;
    overflow: hidden;
    position: relative;
}

.message-content.expanded {
    max-height: none;
}

.read-more-btn {
    background: none;
    border: none;
    color: var(--primary);
    cursor: pointer;
    font-size: 0.85rem;
    font-weight: 500;
    padding: 0;
    margin-bottom: 10px;
}

.read-more-btn:hover {
    text-decoration: underline;
}

.message-meta {
    display: flex;
    gap: 15px;
    font-size: 0.8rem;
    color: var(--secondary);
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #e9ecef;
}

.message-meta i {
    color: var(--primary);
    margin-right: 5px;
}

.message-footer {
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.action-group {
    display: flex;
    gap: 8px;
}

.btn-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.btn-icon.mark-read {
    background: var(--primary);
    color: white;
}

.btn-icon.mark-read:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

.btn-icon.reply {
    background: var(--success);
    color: white;
}

.btn-icon.reply:hover {
    background: #0d9488;
    transform: translateY(-2px);
}

.btn-icon.delete {
    background: var(--danger);
    color: white;
}

.btn-icon.delete:hover {
    background: #dc2626;
    transform: translateY(-2px);
}

.reply-form {
    margin-top: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
    display: none;
}

.reply-form.show {
    display: block;
}

.reply-form textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    margin-bottom: 10px;
    resize: vertical;
    min-height: 100px;
}

.reply-form textarea:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
}

.reply-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.btn-send {
    background: var(--success);
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-send:hover {
    background: #0d9488;
}

.btn-cancel {
    background: #e9ecef;
    color: var(--secondary);
    border: none;
    padding: 8px 20px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-cancel:hover {
    background: #dee2e6;
}

/* Empty State */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 16px;
}

.empty-state i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h3 {
    color: var(--dark);
    margin-bottom: 10px;
}

.empty-state p {
    color: var(--secondary);
    margin-bottom: 20px;
}

/* Modal */
.modal-content {
    border-radius: 16px;
    border: none;
}

.modal-header {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    padding: 20px;
    border-radius: 16px 16px 0 0;
}

.modal-header .btn-close {
    filter: brightness(0) invert(1);
}

.modal-body {
    padding: 25px;
}

.message-detail {
    margin-bottom: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
}

.message-detail-label {
    font-weight: 600;
    color: var(--primary);
    margin-bottom: 5px;
    font-size: 0.9rem;
}

.message-detail-value {
    color: var(--dark);
    line-height: 1.6;
}

.modal-footer {
    padding: 15px 20px;
    border-top: 1px solid #e9ecef;
}

/* Responsive */
@media (max-width: 992px) {
    .messages-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .action-bar {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .search-box {
        width: 100%;
    }
    
    .search-box input {
        width: 100%;
    }
    
    .filter-tabs {
        border-radius: 16px;
    }
    
    .filter-tab {
        flex: 1;
        text-align: center;
        padding: 10px;
    }
    
    .message-footer {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .action-group {
        width: 100%;
        justify-content: space-between;
    }
}
</style>

<div class="messages-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-envelope"></i>
            Contact Messages
            <?php if ($counts['unread'] > 0): ?>
                <span class="unread-badge"><?php echo $counts['unread']; ?> New</span>
            <?php endif; ?>
        </h1>
        <div class="header-actions">
            <?php if ($counts['unread'] > 0): ?>
                <a href="?mark_all_read=1" class="btn-primary" onclick="return confirm('Mark all messages as read?')">
                    <i class="fas fa-check-double"></i> Mark All Read
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-info">
                <h3>Total Messages</h3>
                <div class="stat-number"><?php echo $counts['total'] ?? 0; ?></div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-envelope-open"></i>
            </div>
            <div class="stat-info">
                <h3>Unread</h3>
                <div class="stat-number"><?php echo $counts['unread'] ?? 0; ?></div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-reply-all"></i>
            </div>
            <div class="stat-info">
                <h3>Replied</h3>
                <div class="stat-number"><?php echo $counts['replied'] ?? 0; ?></div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <a href="?filter=all" class="filter-tab <?php echo $filter == 'all' ? 'active' : ''; ?>">
            All Messages
            <span class="count"><?php echo $counts['total']; ?></span>
        </a>
        <a href="?filter=unread" class="filter-tab <?php echo $filter == 'unread' ? 'active' : ''; ?>">
            <i class="fas fa-circle"></i> Unread
            <span class="count"><?php echo $counts['unread']; ?></span>
        </a>
        <a href="?filter=read" class="filter-tab <?php echo $filter == 'read' ? 'active' : ''; ?>">
            <i class="fas fa-check-circle"></i> Read
        </a>
        <a href="?filter=replied" class="filter-tab <?php echo $filter == 'replied' ? 'active' : ''; ?>">
            <i class="fas fa-reply"></i> Replied
            <span class="count"><?php echo $counts['replied']; ?></span>
        </a>
    </div>

    <!-- Action Bar -->
    <div class="action-bar">
        <div class="action-buttons">
            <a href="contact-messages.php" class="btn-secondary">
                <i class="fas fa-sync-alt"></i> Refresh
            </a>
        </div>
        <div class="search-box">
            <i class="fas fa-search" style="color: var(--secondary);"></i>
            <input type="text" id="searchMessages" placeholder="Search messages..." onkeyup="searchMessages()">
        </div>
    </div>

    <!-- Messages Grid -->
    <div class="messages-grid" id="messagesGrid">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while($message = mysqli_fetch_assoc($result)): 
                $status_class = $message['is_read'] ? ($message['replied'] ? 'replied' : 'read') : 'unread';
                $initials = strtoupper(substr($message['name'], 0, 1));
                if (strpos($message['name'], ' ') !== false) {
                    $names = explode(' ', $message['name']);
                    $initials = strtoupper(substr($names[0], 0, 1) . substr($names[1], 0, 1));
                }
            ?>
                <div class="message-card <?php echo $status_class; ?>" data-message-id="<?php echo $message['id']; ?>">
                    <div class="message-header">
                        <div class="sender-info">
                            <div class="sender-avatar">
                                <?php echo $initials; ?>
                            </div>
                            <div class="sender-details">
                                <h4><?php echo $message['name']; ?></h4>
                                <p class="email">
                                    <i class="fas fa-envelope"></i> 
                                    <?php echo $message['email']; ?>
                                    <?php if ($message['phone']): ?>
                                        | <i class="fas fa-phone"></i> <?php echo $message['phone']; ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div>
                            <?php if ($message['is_read'] == 0): ?>
                                <span class="status-badge unread">New</span>
                            <?php elseif ($message['replied'] == 1): ?>
                                <span class="status-badge replied">Replied</span>
                            <?php else: ?>
                                <span class="status-badge read">Read</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="message-body">
                        <?php if ($message['subject']): ?>
                            <div class="message-subject">
                                <i class="fas fa-tag" style="color: var(--primary); font-size: 0.8rem;"></i>
                                <?php echo $message['subject']; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="message-content" id="content-<?php echo $message['id']; ?>">
                            <?php echo nl2br($message['message']); ?>
                        </div>
                        
                        <?php if (strlen($message['message']) > 200): ?>
                            <button class="read-more-btn" onclick="toggleMessage(<?php echo $message['id']; ?>)">
                                <span id="btn-text-<?php echo $message['id']; ?>">Read More</span>
                                <i class="fas fa-chevron-down" id="btn-icon-<?php echo $message['id']; ?>"></i>
                            </button>
                        <?php endif; ?>
                        
                        <div class="message-meta">
                            <span><i class="far fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($message['created_at'])); ?></span>
                            <span><i class="far fa-clock"></i> <?php echo date('h:i A', strtotime($message['created_at'])); ?></span>
                        </div>
                    </div>

                    <div class="message-footer">
                        <div class="action-group">
                            <?php if ($message['is_read'] == 0): ?>
                                <a href="?mark_read=<?php echo $message['id']; ?>" class="btn-icon mark-read" title="Mark as Read">
                                    <i class="fas fa-check"></i>
                                </a>
                            <?php endif; ?>
                            
                            <button class="btn-icon reply" title="Reply" onclick="showReplyForm(<?php echo $message['id']; ?>)">
                                <i class="fas fa-reply"></i>
                            </button>
                            
                            <a href="?delete=<?php echo $message['id']; ?>" class="btn-icon delete" title="Delete" 
                               onclick="return confirm('Are you sure you want to delete this message?')">
                                <i class="fas fa-trash"></i>
                            </a>
                            
                            <button class="btn-icon" style="background: var(--info);" title="View Details" 
                                    onclick="viewMessage(<?php echo $message['id']; ?>, '<?php echo addslashes($message['name']); ?>', '<?php echo $message['email']; ?>', '<?php echo $message['phone'] ?? ''; ?>', '<?php echo addslashes($message['subject'] ?? ''); ?>', '<?php echo addslashes($message['message']); ?>', '<?php echo $message['created_at']; ?>')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        
                        <!-- Reply Form (Hidden by default) -->
                        <div class="reply-form" id="reply-form-<?php echo $message['id']; ?>">
                            <form method="POST" action="">
                                <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                <textarea name="reply_message" placeholder="Type your reply here..." required></textarea>
                                <div class="reply-actions">
                                    <button type="button" class="btn-cancel" onclick="hideReplyForm(<?php echo $message['id']; ?>)">Cancel</button>
                                    <button type="submit" name="reply" class="btn-send">
                                        <i class="fas fa-paper-plane"></i> Send Reply
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-envelope-open"></i>
                <h3>No Messages Found</h3>
                <p>There are no contact messages in this category.</p>
                <a href="?filter=all" class="btn-primary">
                    <i class="fas fa-sync-alt"></i> View All Messages
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Message Details Modal -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-envelope-open-text me-2"></i>
                    Message Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="message-detail">
                    <div class="message-detail-label">From:</div>
                    <div class="message-detail-value" id="modal-name"></div>
                </div>
                <div class="message-detail">
                    <div class="message-detail-label">Email:</div>
                    <div class="message-detail-value" id="modal-email"></div>
                </div>
                <div class="message-detail" id="modal-phone-container" style="display: none;">
                    <div class="message-detail-label">Phone:</div>
                    <div class="message-detail-value" id="modal-phone"></div>
                </div>
                <div class="message-detail" id="modal-subject-container" style="display: none;">
                    <div class="message-detail-label">Subject:</div>
                    <div class="message-detail-value" id="modal-subject"></div>
                </div>
                <div class="message-detail">
                    <div class="message-detail-label">Date:</div>
                    <div class="message-detail-value" id="modal-date"></div>
                </div>
                <div class="message-detail">
                    <div class="message-detail-label">Message:</div>
                    <div class="message-detail-value" id="modal-message" style="white-space: pre-line;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="modal-reply-btn">
                    <i class="fas fa-reply"></i> Reply
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle message content (read more/less)
function toggleMessage(id) {
    const content = document.getElementById(`content-${id}`);
    const btnText = document.getElementById(`btn-text-${id}`);
    const btnIcon = document.getElementById(`btn-icon-${id}`);
    
    if (content.classList.contains('expanded')) {
        content.classList.remove('expanded');
        btnText.textContent = 'Read More';
        btnIcon.className = 'fas fa-chevron-down';
    } else {
        content.classList.add('expanded');
        btnText.textContent = 'Show Less';
        btnIcon.className = 'fas fa-chevron-up';
    }
}

// Show reply form
function showReplyForm(id) {
    // Hide all other reply forms first
    document.querySelectorAll('.reply-form').forEach(form => {
        form.classList.remove('show');
    });
    
    const replyForm = document.getElementById(`reply-form-${id}`);
    replyForm.classList.add('show');
}

// Hide reply form
function hideReplyForm(id) {
    const replyForm = document.getElementById(`reply-form-${id}`);
    replyForm.classList.remove('show');
}

// View message details in modal
function viewMessage(id, name, email, phone, subject, message, date) {
    document.getElementById('modal-name').textContent = name;
    document.getElementById('modal-email').textContent = email;
    document.getElementById('modal-message').textContent = message;
    document.getElementById('modal-date').textContent = new Date(date).toLocaleString();
    
    if (phone) {
        document.getElementById('modal-phone').textContent = phone;
        document.getElementById('modal-phone-container').style.display = 'block';
    } else {
        document.getElementById('modal-phone-container').style.display = 'none';
    }
    
    if (subject) {
        document.getElementById('modal-subject').textContent = subject;
        document.getElementById('modal-subject-container').style.display = 'block';
    } else {
        document.getElementById('modal-subject-container').style.display = 'none';
    }
    
    // Set up reply button in modal
    document.getElementById('modal-reply-btn').onclick = function() {
        $('#messageModal').modal('hide');
        showReplyForm(id);
    };
    
    // Show modal
    $('#messageModal').modal('show');
    
    // Mark as read if unread
    <?php if ($counts['unread'] > 0): ?>
        // You could add AJAX call here to mark as read
    <?php endif; ?>
}

// Search messages
function searchMessages() {
    const searchTerm = document.getElementById('searchMessages').value.toLowerCase();
    const messages = document.querySelectorAll('.message-card');
    
    messages.forEach(message => {
        const text = message.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            message.style.display = 'block';
        } else {
            message.style.display = 'none';
        }
    });
}

// Auto-refresh (optional)
setTimeout(function() {
    // Could add AJAX refresh here
}, 30000);
</script>

<?php include '../includes/footer.php'; ?>