<?php
// Get current page name for active state
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <i class="fas fa-shield-alt me-2"></i>
            <span>Admin Panel</span>
        </div>
        <button class="sidebar-toggle d-lg-none" type="button">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <div class="sidebar-body">
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="user-details">
                <h6 class="user-name"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></h6>
                <small class="user-role">Administrator</small>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (in_array($current_page, ['products.php', 'add_product.php', 'edit_product.php'])) ? 'active' : ''; ?>" href="products.php">
                        <i class="fas fa-box me-2"></i>
                        <span>Products</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'users.php') ? 'active' : ''; ?>" href="users.php">
                        <i class="fas fa-users me-2"></i>
                        <span>Users</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    
    <div class="sidebar-footer">
        <a href="?logout=1" class="nav-link logout-link">
            <i class="fas fa-sign-out-alt me-2"></i>
            <span>Logout</span>
        </a>
    </div>
</div>
