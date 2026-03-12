    </main>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Custom JS -->
<script src="../assets/js/main.js"></script>
<script src="../assets/js/admin.js"></script>
<?php if (isset($extra_js)): ?>
    <?php echo $extra_js; ?>
<?php endif; ?>

<script>
// Sidebar toggle for mobile
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    document.querySelector('.admin-sidebar').classList.toggle('show');
});

// Profile dropdown toggle
document.getElementById('profileToggle')?.addEventListener('click', function(e) {
    e.stopPropagation();
    var menu = document.getElementById('profileMenu');
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
});

// Notifications dropdown toggle
document.getElementById('notificationToggle')?.addEventListener('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    var menu = document.getElementById('notificationsMenu');
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
});

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('.profile-dropdown')) {
        document.getElementById('profileMenu').style.display = 'none';
    }
    if (!event.target.closest('.notifications-dropdown')) {
        document.getElementById('notificationsMenu').style.display = 'none';
    }
});

// Auto-expand active submenu on page load
document.addEventListener('DOMContentLoaded', function() {
    var activeSubLinks = document.querySelectorAll('.submenu a.active');
    activeSubLinks.forEach(function(link) {
        var parentMenu = link.closest('.submenu');
        if (parentMenu) {
            parentMenu.classList.add('show');
            var parentArrow = document.querySelector('[onclick="toggleSubmenu(\'' + parentMenu.id + '\')"] .arrow');
            if (parentArrow) parentArrow.style.transform = 'rotate(90deg)';
        }
    });
});
</script>

<style>
/* Admin Navbar Styles */
.admin-navbar {
    background: linear-gradient(135deg, #1e293b, #0f172a);
    height: 70px;
    position: fixed;
    top: 0;
    right: 0;
    left: 280px;
    z-index: 900;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 25px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    color: white;
    transition: left 0.3s ease;
}

.navbar-left {
    display: flex;
    align-items: center;
    gap: 20px;
}

.sidebar-toggle {
    background: rgba(255,255,255,0.1);
    border: none;
    color: white;
    font-size: 1.3rem;
    width: 40px;
    height: 40px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
    display: none;
}

.sidebar-toggle:hover {
    background: rgba(255,255,255,0.2);
}

.hospital-brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.hospital-brand i {
    font-size: 2rem;
    color: #3b82f6;
}

.brand-text h4 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
}

.brand-text span {
    font-size: 0.7rem;
    color: #94a3b8;
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.quick-actions {
    display: flex;
    gap: 8px;
}

.action-btn {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background: rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s;
}

.action-btn:hover {
    background: #3b82f6;
    transform: translateY(-2px);
}

.notifications-dropdown {
    position: relative;
}

.notification-btn {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background: rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    position: relative;
    transition: all 0.3s;
}

.notification-btn:hover {
    background: #3b82f6;
}

.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ef4444;
    color: white;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    font-size: 0.6rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

.notifications-menu {
    position: absolute;
    top: 50px;
    right: 0;
    width: 320px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    display: none;
    z-index: 1001;
    color: #333;
}

.notifications-header {
    padding: 15px 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.notifications-header h6 {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 600;
}

.notifications-header a {
    color: #3b82f6;
    text-decoration: none;
    font-size: 0.8rem;
}

.notifications-list {
    max-height: 300px;
    overflow-y: auto;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 20px;
    border-bottom: 1px solid #f1f3f5;
    text-decoration: none;
    color: #333;
    transition: background 0.3s;
}

.notification-item:hover {
    background: #f8f9fa;
}

.notification-item.unread {
    background: #ebf5ff;
}

.notification-item i {
    width: 30px;
    height: 30px;
    background: #e9ecef;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #3b82f6;
}

.notification-content {
    flex: 1;
}

.notification-content p {
    margin: 0 0 4px 0;
    font-size: 0.85rem;
}

.notification-content small {
    color: #6c757d;
    font-size: 0.7rem;
}

.no-notifications {
    padding: 30px;
    text-align: center;
    color: #6c757d;
}

.profile-dropdown {
    position: relative;
}

.profile-info {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 5px 10px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
}

.profile-info:hover {
    background: rgba(255,255,255,0.1);
}

.profile-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 1.1rem;
}

.profile-details {
    line-height: 1.3;
}

.profile-name {
    font-weight: 600;
    font-size: 0.9rem;
    display: block;
}

.profile-role {
    font-size: 0.7rem;
    color: #94a3b8;
}

.profile-menu {
    position: absolute;
    top: 50px;
    right: 0;
    width: 220px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    padding: 8px 0;
    display: none;
    z-index: 1001;
}

.profile-menu a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 20px;
    color: #333;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.profile-menu a i {
    width: 20px;
    color: #3b82f6;
}

.profile-menu a:hover {
    background: #f8f9fa;
    padding-left: 25px;
}

.dropdown-divider {
    height: 1px;
    background: #e9ecef;
    margin: 8px 0;
}

.text-danger {
    color: #dc3545 !important;
}

.text-danger i {
    color: #dc3545 !important;
}

.admin-wrapper {
    display: flex;
    min-height: 100vh;
    background: #f1f5f9;
}

.admin-main-content {
    flex: 1;
    margin-left: 280px;
    margin-top: 70px;
    padding: 25px;
    transition: margin-left 0.3s ease;
    min-height: calc(100vh - 70px);
}

@media (max-width: 992px) {
    .admin-navbar {
        left: 0;
    }
    .sidebar-toggle {
        display: block;
    }
    .admin-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s;
    }
    .admin-sidebar.show {
        transform: translateX(0);
    }
    .admin-main-content {
        margin-left: 0;
    }
}

@media (max-width: 768px) {
    .brand-text {
        display: none;
    }
    .quick-actions {
        display: none;
    }
    .profile-details {
        display: none;
    }
}
</style>

</body>
</html>