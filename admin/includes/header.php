<?php
// admin/includes/header.php
require_once __DIR__ . '/auth.php';
checkAuth();

// Current request path for active link detection
$current_uri = $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>We Feast Admin - <?php echo $page_title ?? 'Dashboard'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/admin-style.css?v=1.0">
    <!-- <style>
        :root { --sidebar-width: 250px; --header-height: 60px; --primary-color: #ff6b35; --secondary-color: #2c3e50; }
        body { background-color: #f8f9fa; overflow-x: hidden; }
        #sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; left: 0; background-color: var(--secondary-color); color: white; transition: all 0.3s; z-index: 1000; }
        #content { margin-left: var(--sidebar-width); padding: 20px; transition: all 0.3s; }
        #header { height: var(--header-height); background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 999; }
        .sidebar-logo { padding: 20px 15px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-menu { padding: 15px 0; }
        .sidebar-menu .nav-link { color: rgba(255,255,255,0.8); padding: 12px 20px; border-left: 3px solid transparent; transition: all 0.3s; display:flex; align-items:center; }
        .sidebar-menu .nav-link:hover, .sidebar-menu .nav-link.active { color: white; background-color: rgba(255,255,255,0.1); border-left-color: var(--primary-color); }
        .sidebar-menu .nav-link i { margin-right: 10px; width: 20px; text-align: center; }
        .card-dashboard { border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .card-dashboard:hover { transform: translateY(-5px); }
        .stats-icon { font-size: 2rem; opacity: 0.7; }
        
        /* Mobile first approach - sidebar hidden by default */
        @media (max-width: 768px) {
            #sidebar { 
                transform: translateX(-100%);
                margin-left: 0;
            }
            #content { 
                margin-left: 0;
                width: 100%;
            }
            #sidebar.active { 
                transform: translateX(0);
            }
            #sidebarCollapse span { display: none; }
            
            /* Overlay for mobile when sidebar is open */
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0,0,0,0.5);
                z-index: 999;
            }
            .sidebar-overlay.active {
                display: block;
            }
        }
        
        /* Desktop styles */
        @media (min-width: 769px) {
            #sidebar { 
                transform: translateX(0);
            }
            #content { 
                margin-left: var(--sidebar-width); 
            }
            #sidebarCollapse span { display: inline; }
            
            /* Desktop toggled state */
            #sidebar.toggled {
                transform: translateX(-100%);
                margin-left: 0;
            }
            #content.toggled {
                margin-left: 0;
            }
        }
    </style> -->
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-logo">
                <span style="font-size:22px;color:#ff6b35;">⬤</span>
                <span>We Feast Admin</span>
            </div>

            <ul class="nav flex-column sidebar-menu">
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo (strpos($current_uri, '/menu/') !== false || strpos($current_uri, '/menu') !== false) ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>menu/index.php">
                        <i class="fas fa-utensils"></i> Menu Management
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo (strpos($current_uri, '/orders/') !== false || strpos($current_uri, '/orders') !== false) ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>orders/index.php">
                        <i class="fas fa-shopping-cart"></i> Orders
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo (strpos($current_uri, '/reservations/') !== false || strpos($current_uri, '/reservations') !== false) ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>reservations/index.php">
                        <i class="fas fa-calendar-alt"></i> Reservations
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo (strpos($current_uri, '/messages/') !== false || strpos($current_uri, '/messages') !== false) ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>messages/index.php">
                        <i class="fas fa-envelope"></i> Messages
                    </a>
                </li>

                <?php if (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'superadmin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo (strpos($current_uri, '/users/') !== false || strpos($current_uri, '/users') !== false) ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>users/index.php">
                        <i class="fas fa-users"></i> Admin Users
                    </a>
                </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>
        
        <!-- Overlay for mobile when sidebar is open -->
        <div class="sidebar-overlay"></div>

        <!-- Page Content -->
        <div id="content">
            <!-- Header -->
            <nav id="header" class="navbar navbar-expand-lg navbar-light bg-white px-3">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-primary">
                        <i class="fas fa-bars"></i> <span>Menu</span>
                    </button>

                    <div class="d-flex align-items-center">
                        <span class="me-3">Welcome, <?php echo htmlspecialchars($_SESSION['admin_full_name'] ?? $_SESSION['admin_name'] ?? 'Admin'); ?></span>
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="container-fluid mt-4">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    const sidebarCollapse = document.getElementById('sidebarCollapse');
    const overlay = document.querySelector('.sidebar-overlay');
    
    // Set initial state based on screen size
    if (window.innerWidth <= 768) {
        // Mobile - sidebar starts closed
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    } else {
        // Desktop - sidebar starts open
        sidebar.classList.remove('toggled');
        content.classList.remove('toggled');
    }
    
    // Toggle sidebar on button click
    sidebarCollapse.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
            // Mobile behavior
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            
            // Prevent body scrolling when sidebar is open
            if (sidebar.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = 'auto';
            }
        } else {
            // Desktop behavior
            sidebar.classList.toggle('toggled');
            content.classList.toggle('toggled');
        }
    });
    
    // Close sidebar when clicking on overlay (mobile only)
    overlay.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });
    
    // Close sidebar when clicking on a link (mobile only)
    const navLinks = document.querySelectorAll('.sidebar-menu .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth <= 768) {
            // Switched to mobile view
            sidebar.classList.remove('toggled');
            content.classList.remove('toggled');
            
            // Ensure sidebar is closed on mobile unless active
            if (!sidebar.classList.contains('active')) {
                sidebar.style.transform = 'translateX(-100%)';
            }
        } else {
            // Switched to desktop view
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = 'auto';
            
            // Ensure sidebar is open on desktop unless toggled
            if (!sidebar.classList.contains('toggled')) {
                sidebar.style.transform = 'translateX(0)';
                content.style.marginLeft = '250px';
            }
        }
    });
});
</script>