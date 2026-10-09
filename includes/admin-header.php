<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$adminName = $_SESSION['admin_name'] ?? 'Admin';

$currentPage = basename($_SERVER['PHP_SELF']);

$pageTitles = [
    'dashboard.php'       => 'Dashboard',
    'users.php'           => 'Users',
    'providers.php'       => 'Providers',
    'bookings.php'        => 'Bookings',
    'services.php'        => 'Services',
    'categories.php'      => 'Categories',
    'payments.php'        => 'Payments',
    'reviews.php'         => 'Reviews',
    'reports.php'         => 'Reports',
    'login-activity.php'  => 'Login Activity',
    'settings.php'        => 'Settings',
    'profile.php'         => 'Profile'
];

$pageTitle = $pageTitles[$currentPage] ?? 'Admin Panel';

$adminInitial = strtoupper(substr($adminName, 0, 1));
?>

<header class="admin-header">

    <!-- Page Title -->
    <div class="header-left">

        <div class="header-title">
            <?= htmlspecialchars($pageTitle); ?>
        </div>

    </div>


    <!-- Header Right -->
    <div class="header-actions">

        <!-- Notification -->
        <button class="notification-btn"
                type="button"
                title="Notifications">

            <svg width="18"
                 height="18"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2">

                <path d="M18 8
                         A6 6 0 0 0 6 8
                         c0 7-3 7-3 9h18
                         c0-2-3-2-3-9">
                </path>

                <path d="M13.73 21
                         a2 2 0 0 1-3.46 0">
                </path>

            </svg>

        </button>


        <!-- Admin -->
        <div class="header-admin">

            <div class="header-avatar">
                <?= htmlspecialchars($adminInitial); ?>
            </div>

            <div>

                <div class="header-admin-name">
                    <?= htmlspecialchars($adminName); ?>
                </div>

                <div class="header-admin-role">
                    Administrator
                </div>

            </div>

        </div>

    </div>

</header>