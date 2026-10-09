<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="admin-sidebar">

    <!-- Logo -->
    <div class="sidebar-logo">

        <div class="logo-icon">
            HS
        </div>

        <div>
            <div class="logo-text">HomeService</div>
            <div class="logo-subtitle">ADMINISTRATION</div>
        </div>

    </div>


    <!-- Navigation -->
    <nav class="sidebar-nav">

        <!-- Overview -->
        <div class="nav-section">

            <div class="nav-title">
                OVERVIEW
            </div>

            <a href="dashboard.php"
               class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">

                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"
                              rx="1"></rect>
                        <rect x="14" y="3" width="7" height="7"
                              rx="1"></rect>
                        <rect x="3" y="14" width="7" height="7"
                              rx="1"></rect>
                        <rect x="14" y="14" width="7" height="7"
                              rx="1"></rect>
                    </svg>
                </span>

                <span>Dashboard</span>

            </a>

        </div>


        <!-- Management -->
        <div class="nav-section">

            <div class="nav-title">
                MANAGEMENT
            </div>


            <!-- Users -->
            <a href="users.php"
               class="nav-link <?= $currentPage === 'users.php' ? 'active' : '' ?>">

                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">

                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>

                        <circle cx="9" cy="7" r="4"></circle>

                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>

                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>

                    </svg>
                </span>

                <span>Users</span>

            </a>


            <!-- Providers -->
            <a href="providers.php"
               class="nav-link <?= $currentPage === 'providers.php' ? 'active' : '' ?>">

                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">

                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>

                        <circle cx="12" cy="7" r="4"></circle>

                    </svg>
                </span>

                <span>Providers</span>

            </a>


            <!-- Bookings -->
            <a href="bookings.php"
               class="nav-link <?= $currentPage === 'bookings.php' ? 'active' : '' ?>">

                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">

                        <rect x="3" y="4" width="18" height="17"
                              rx="2"></rect>

                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>

                        <line x1="3" y1="10" x2="21" y2="10"></line>

                    </svg>
                </span>

                <span>Bookings</span>

            </a>


            <!-- Services -->
            <a href="services.php"
               class="nav-link <?= $currentPage === 'services.php' ? 'active' : '' ?>">

                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">

                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6
                                 a1 1 0 0 0 1.4 0l3.5-3.5
                                 a6 6 0 0 1-7.9 7.9l-6.1 6.1
                                 a2.1 2.1 0 0 1-3-3l6.1-6.1
                                 a6 6 0 0 1 7.9-7.9z">
                        </path>

                    </svg>
                </span>

                <span>Services</span>

            </a>


            <!-- Categories -->
            <a href="categories.php"
               class="nav-link <?= $currentPage === 'categories.php' ? 'active' : '' ?>">

                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">

                        <rect x="3" y="3" width="7" height="7"
                              rx="1"></rect>

                        <rect x="14" y="3" width="7" height="7"
                              rx="1"></rect>

                        <rect x="3" y="14" width="7" height="7"
                              rx="1"></rect>

                        <rect x="14" y="14" width="7" height="7"
                              rx="1"></rect>

                    </svg>
                </span>

                <span>Categories</span>

            </a>


            <!-- Payments -->
            <a href="payments.php"
               class="nav-link <?= $currentPage === 'payments.php' ? 'active' : '' ?>">

                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">

                        <rect x="2" y="5" width="20" height="14"
                              rx="2"></rect>

                        <line x1="2" y1="10" x2="22" y2="10"></line>

                    </svg>
                </span>

                <span>Payments</span>

            </a>


            <!-- Reviews -->
            <a href="reviews.php"
               class="nav-link <?= $currentPage === 'reviews.php' ? 'active' : '' ?>">

                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">

                        <polygon points="12 2 15.1 8.3 22 9.3
                                         17 14.2 18.2 21
                                         12 17.8 5.8 21
                                         7 14.2 2 9.3
                                         8.9 8.3 12 2">
                        </polygon>

                    </svg>
                </span>

                <span>Reviews</span>

            </a>

        </div>


        <!-- System -->
        <div class="nav-section">

            <div class="nav-title">
                SYSTEM
            </div>


            <!-- Reports -->
            <a href="reports.php"
               class="nav-link <?= $currentPage === 'reports.php' ? 'active' : '' ?>">

                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">

                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>

                    </svg>
                </span>

                <span>Reports</span>

            </a>


            <!-- Login Activity -->
            <a href="login-activity.php"
               class="nav-link <?= $currentPage === 'login-activity.php' ? 'active' : '' ?>">

                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">

                        <circle cx="12" cy="12" r="9"></circle>

                        <polyline points="12 7 12 12 15 14"></polyline>

                    </svg>
                </span>

                <span>Login Activity</span>

            </a>


            <!-- Settings -->
            <a href="settings.php"
               class="nav-link <?= $currentPage === 'settings.php' ? 'active' : '' ?>">

                <span class="nav-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2">

                        <circle cx="12" cy="12" r="3"></circle>

                        <path d="M19.4 15a1.65 1.65 0 0 0
                                 .33 1.82l.06.06a2 2 0 1 1-2.83
                                 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33
                                 1.65 1.65 0 0 0-1 1.51V21
                                 a2 2 0 1 1-4 0v-.09
                                 a1.65 1.65 0 0 0-1-1.51
                                 1.65 1.65 0 0 0-1.82.33l-.06.06
                                 a2 2 0 1 1-2.83-2.83l.06-.06
                                 A1.65 1.65 0 0 0 4.6 15
                                 a1.65 1.65 0 0 0-1.51-1H3
                                 a2 2 0 1 1 0-4h.09
                                 a1.65 1.65 0 0 0 1.51-1
                                 1.65 1.65 0 0 0-.33-1.82
                                 l-.06-.06a2 2 0 1 1 2.83-2.83
                                 l.06.06a1.65 1.65 0 0 0 1.82.33h.08
                                 A1.65 1.65 0 0 0 10 3.09V3
                                 a2 2 0 1 1 4 0v.09
                                 a1.65 1.65 0 0 0 1 1.51
                                 1.65 1.65 0 0 0 1.82-.33l.06-.06
                                 a2 2 0 1 1 2.83 2.83l-.06.06
                                 A1.65 1.65 0 0 0 19.4 9
                                 c.14.61.7 1.05 1.33 1.05H21
                                 a2 2 0 1 1 0 4h-.09
                                 A1.65 1.65 0 0 0 19.4 15z">
                        </path>

                    </svg>
                </span>

                <span>Settings</span>

            </a>

        </div>

    </nav>


    <!-- Bottom Admin Area -->
    <div class="sidebar-bottom">

        <div class="admin-mini-profile">

            <div class="admin-mini-avatar">
                <?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)); ?>
            </div>

            <div class="admin-mini-info">

                <div class="admin-mini-name">
                    <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>
                </div>

                <div class="admin-mini-role">
                    Administrator
                </div>

            </div>

        </div>


        <!-- Profile -->
        <a href="profile.php"
           class="nav-link <?= $currentPage === 'profile.php' ? 'active' : '' ?>">

            <span class="nav-icon">

                <svg width="18" height="18" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="2">

                    <circle cx="12" cy="8" r="4"></circle>

                    <path d="M4 21a8 8 0 0 1 16 0"></path>

                </svg>

            </span>

            <span>Profile</span>

        </a>


        <!-- Logout -->
        <a href="logout.php" class="nav-link">

            <span class="nav-icon">

                <svg width="18" height="18" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="2">

                    <path d="M9 21H5a2 2 0 0 1-2-2V5
                             a2 2 0 0 1 2-2h4">
                    </path>

                    <polyline points="16 17 21 12 16 7"></polyline>

                    <line x1="21" y1="12" x2="9" y2="12"></line>

                </svg>

            </span>

            <span>Logout</span>

        </a>

    </div>

</aside>