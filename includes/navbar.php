<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';
?>
<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= BASE_URL ?>">
            <img src="<?= BASE_URL ?>assets/images/logo.png" alt="Admiraty Hotel" class="site-logo me-2">
            <span>Admiraty Hotel</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>#rooms">Rooms</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>#contact">Contact</a></li>
                
                <?php if (is_logged_in()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> Dashboard
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>user/dashboard.php">My Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>user/bookings.php">My Bookings</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>user/profile.php">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link btn btn-outline-light btn-sm ms-2" href="<?= BASE_URL ?>login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-light btn-sm ms-2" href="<?= BASE_URL ?>register.php">Sign Up</a></li>
                <?php endif; ?>
                
                <?php if (is_admin()): ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-warning btn-sm ms-2" href="<?= BASE_URL ?>admin/dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Admin
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>admin/logout.php">Admin Logout</a></li>
                <?php endif; ?>
                <?php
                    // Customer service / messages icon with unread badge
                    if (is_logged_in()) {
                        $unread = getUnreadCount($pdo, 'user', $_SESSION['user_id']);
                        echo '<li class="nav-item ms-2"><a class="nav-link position-relative" href="'.BASE_URL.'user/messages.php"><i class="fas fa-headset chat-icon"></i>';
                        if ($unread > 0) {
                            echo ' <span class="badge bg-danger unread-badge">'.htmlspecialchars($unread).'</span>';
                        }
                        echo '</a></li>';
                    }
                    if (is_admin()) {
                        $adminUnread = getUnreadCount($pdo, 'admin');
                        echo '<li class="nav-item ms-2"><a class="nav-link position-relative" href="'.BASE_URL.'admin/messages.php"><i class="fas fa-headset chat-icon text-warning"></i>';
                        if ($adminUnread > 0) {
                            echo ' <span class="badge bg-danger unread-badge">'.htmlspecialchars($adminUnread).'</span>';
                        }
                        echo '</a></li>';
                    }
                ?>
                
                <!-- Theme Toggle -->
                <li class="nav-item ms-2">
                    <button class="btn btn-sm btn-outline-light" id="themeToggle" onclick="toggleTheme()">
                        <i class="fas fa-palette"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>
