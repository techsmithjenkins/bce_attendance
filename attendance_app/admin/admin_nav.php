<?php
// This file is included at the top of all admin pages
// It checks for a valid session.
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Get the current page name (e.g., "index.php") to highlight the active link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="header-bar">
    <h1>Admin Panel</h1>

    <button id="mobile-menu-toggle" class="mobile-menu-button">&#9776;</button>

    <nav class="admin-nav">
        <a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Dashboard</a>
        <a href="manage_students.php" class="<?php echo ($current_page == 'manage_students.php') ? 'active' : ''; ?>">Manage Students</a>
        <a href="manage_courses.php" class="<?php echo ($current_page == 'manage_courses.php') ? 'active' : ''; ?>">Manage Courses</a>
        <a href="reports.php" class="<?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">Reports</a>
        <a href="index.php?logout=1" class="logout-btn">Logout</a>
    </nav>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const menuButton = document.getElementById('mobile-menu-toggle');
        const navMenu = document.querySelector('.admin-nav');

        menuButton.addEventListener('click', () => {
            navMenu.classList.toggle('is-open');
        });
    });
</script>