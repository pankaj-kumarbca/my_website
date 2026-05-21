<?php
/**
 * Admin Sidebar Component
 */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar d-flex flex-column">
    <div class="p-4 border-bottom border-light border-opacity-25">
        <a href="index.php" class="text-white text-decoration-none d-flex align-items-center gap-2">
            <i class="bi bi-megaphone-fill fs-4"></i>
            <span class="fw-bold">CVS Admin</span>
        </a>
    </div>
    <nav class="nav flex-column flex-grow-1 mt-3">
        <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        <a class="nav-link <?= $currentPage === 'complaints.php' ? 'active' : '' ?>" href="complaints.php">
            <i class="bi bi-clipboard-data me-2"></i> Complaints
        </a>
        <a class="nav-link <?= $currentPage === 'users.php' ? 'active' : '' ?>" href="users.php">
            <i class="bi bi-people me-2"></i> Users
        </a>
        <a class="nav-link <?= $currentPage === 'departments.php' ? 'active' : '' ?>" href="departments.php">
            <i class="bi bi-building me-2"></i> Departments
        </a>
        <a class="nav-link <?= $currentPage === 'ideas.php' ? 'active' : '' ?>" href="ideas.php">
            <i class="bi bi-lightbulb me-2"></i> Ideas
        </a>
        <a class="nav-link <?= $currentPage === 'budget.php' ? 'active' : '' ?>" href="budget.php">
            <i class="bi bi-bar-chart me-2"></i> Budget
        </a>
    </nav>
    <div class="p-3 border-top border-light border-opacity-25">
        <div class="small text-white-50 mb-2">
            <i class="bi bi-person-circle"></i> <?= clean($_SESSION['user_name'] ?? 'Admin') ?>
        </div>
        <a href="../logout.php" class="btn btn-outline-light btn-sm w-100">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</aside>
