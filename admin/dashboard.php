<?php
require_once "includes/admin-auth.php";
require_once "../includes/db.php";

$adminName = $_SESSION["admin_name"] ?? "Administrator";
$adminEmail = $_SESSION["admin_email"] ?? "";

/*
|--------------------------------------------------------------------------
| Dashboard Statistics
|--------------------------------------------------------------------------
*/

$totalUsers = 0;
$totalBookings = 0;
$totalProviders = 0;
$totalServices = 0;

try {

    $stmt = $conn->query("SELECT COUNT(*) FROM users");
    $totalUsers = $stmt->fetchColumn();

} catch (PDOException $e) {
    $totalUsers = 0;
}

try {

    $stmt = $conn->query("SELECT COUNT(*) FROM bookings");
    $totalBookings = $stmt->fetchColumn();

} catch (PDOException $e) {
    $totalBookings = 0;
}

try {

    $stmt = $conn->query("SELECT COUNT(*) FROM providers");
    $totalProviders = $stmt->fetchColumn();

} catch (PDOException $e) {
    $totalProviders = 0;
}

try {

    $stmt = $conn->query("SELECT COUNT(*) FROM services");
    $totalServices = $stmt->fetchColumn();

} catch (PDOException $e) {
    $totalServices = 0;
}
$recentBookings = [];

try {
    $stmt = $conn->query("
        SELECT
            b.id,
            u.name AS customer_name,
            s.name AS service_name,
            b.booking_date,
            b.booking_time,
            b.amount,
            b.status
        FROM bookings b
        INNER JOIN users u ON b.user_id = u.id
        INNER JOIN services s ON b.service_id = s.id
        ORDER BY b.created_at DESC
        LIMIT 5
    ");

    $recentBookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $recentBookings = [];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Home Service Booking</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }

        /* =========================
           LAYOUT
        ========================= */

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 225px;
            height: 100vh;
            background: #0f172a;
            color: white;
            display: flex;
            flex-direction: column;
        }

        .logo-area {
            height: 70px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #1e293b;
        }

        .logo {
            width: 36px;
            height: 36px;
            background: #2563eb;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .logo-text strong {
            display: block;
            font-size: 14px;
        }

        .logo-text small {
            color: #94a3b8;
            font-size: 10px;
        }


        .menu-title {
            color: #64748b;
            font-size: 10px;
            font-weight: bold;
            margin: 20px 16px 8px;
            letter-spacing: 1px;
        }

        .menu {
            padding: 0 6px;
        }

        .menu a {
            display: block;
            padding: 11px 14px;
            margin-bottom: 3px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
        }

        .menu a:hover {
            background: #1e293b;
            color: white;
        }

        .menu a.active {
            background: #2563eb;
            color: white;
        }


        .admin-bottom {
            margin-top: auto;
            padding: 16px;
            border-top: 1px solid #1e293b;
        }

        .admin-circle {
            width: 34px;
            height: 34px;
            background: #2563eb;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 8px;
        }

        .admin-info {
            display: inline-block;
            vertical-align: middle;
        }

        .admin-info strong {
            font-size: 12px;
        }

        .admin-info small {
            display: block;
            color: #94a3b8;
            font-size: 9px;
        }

        .logout {
            display: block;
            margin-top: 18px;
            text-align: center;
            color: #fca5a5;
            text-decoration: none;
            font-size: 12px;
        }

        /* =========================
           MAIN
        ========================= */

        .main-content {
            margin-left: 250px;

            width: calc(100% - 250px);

            min-height: 100vh;
        }

        /* =========================
           HEADER
        ========================= */

        .top-header {
            height: 75px;

            background: white;

            border-bottom: 1px solid #e2e8f0;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 30px;

            position: sticky;
            top: 0;

            z-index: 50;
        }

        .page-title h1 {
            font-size: 20px;

            margin-bottom: 4px;
        }

        .page-title p {
            font-size: 11px;

            color: #64748b;
        }

        .header-right {
            display: flex;
            align-items: center;

            gap: 12px;
        }

        .notification {
            width: 38px;
            height: 38px;

            border: 1px solid #e2e8f0;

            border-radius: 9px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #64748b;
        }

        .header-avatar {
            width: 38px;
            height: 38px;

            border-radius: 50%;

            background: #2563eb;

            color: white;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 12px;
            font-weight: 700;
        }

        /* =========================
           CONTENT
        ========================= */

        .content {
            padding: 30px;
        }

        .welcome-box {
            background: linear-gradient(135deg,
                    #2563eb,
                    #1d4ed8);

            color: white;

            border-radius: 16px;

            padding: 25px 28px;

            margin-bottom: 25px;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .welcome-box h2 {
            font-size: 22px;

            margin-bottom: 7px;
        }

        .welcome-box p {
            font-size: 12px;

            color: rgba(255, 255, 255, 0.78);
        }

        .welcome-icon {
            font-size: 50px;

            opacity: 0.18;
        }

        /* =========================
           STAT CARDS
        ========================= */

        .stats-grid {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 18px;

            margin-bottom: 25px;
        }

        .stat-card {
            background: white;

            border: 1px solid #e2e8f0;

            border-radius: 14px;

            padding: 20px;

            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);

            box-shadow:
                0 8px 25px rgba(15, 23, 42, 0.07);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 15px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;

            border-radius: 10px;

            background: #eff6ff;

            color: #2563eb;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 17px;
        }

        .stat-label {
            color: #64748b;

            font-size: 11px;
        }

        .stat-number {
            font-size: 26px;

            font-weight: 700;

            color: #0f172a;
        }

        /* =========================
           BOTTOM GRID
        ========================= */

        .bottom-grid {
            display: grid;

            grid-template-columns: 2fr 1fr;

            gap: 20px;
        }

        .panel {
            background: white;

            border: 1px solid #e2e8f0;

            border-radius: 14px;

            padding: 22px;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 20px;
        }

        .panel-header h3 {
            font-size: 15px;
        }

        .panel-header a {
            color: #2563eb;

            font-size: 11px;

            text-decoration: none;
        }

        .empty-state {
            min-height: 180px;

            display: flex;
            flex-direction: column;

            align-items: center;
            justify-content: center;

            text-align: center;
        }

        .empty-icon {
            width: 48px;
            height: 48px;

            border-radius: 12px;

            background: #f1f5f9;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 12px;

            font-size: 20px;
        }

        .empty-state strong {
            font-size: 13px;

            margin-bottom: 5px;
        }

        .empty-state p {
            font-size: 11px;

            color: #94a3b8;
        }

        .quick-links {
            display: flex;
            flex-direction: column;

            gap: 9px;
        }

        .quick-link {
            display: flex;
            align-items: center;

            gap: 10px;

            padding: 11px;

            background: #f8fafc;

            border: 1px solid #e2e8f0;

            border-radius: 9px;

            text-decoration: none;

            color: #334155;

            font-size: 12px;

            transition: 0.2s;
        }

        .quick-link:hover {
            border-color: #bfdbfe;

            background: #eff6ff;

            color: #2563eb;
        }

        .quick-icon {
            width: 28px;
            height: 28px;

            border-radius: 7px;

            background: #dbeafe;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #2563eb;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1100px) {

            .stats-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 750px) {

            .sidebar {
                width: 70px;
            }

            .brand-text,
            .menu-title,
            .menu-item span,
            .admin-info,
            .logout-link {
                display: none;
            }

            .sidebar-brand {
                justify-content: center;
                padding: 0;
            }

            .brand-icon {
                margin: 0;
            }

            .menu-item {
                justify-content: center;
                padding: 12px;
            }

            .admin-mini {
                justify-content: center;
            }

            .main-content {
                margin-left: 70px;

                width: calc(100% - 70px);
            }

            .content {
                padding: 20px;
            }

            .welcome-box {
                padding: 20px;
            }
        }

        @media (max-width: 550px) {

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .top-header {
                padding: 0 15px;
            }

            .page-title h1 {
                font-size: 17px;
            }

            .welcome-box h2 {
                font-size: 18px;
            }

            .welcome-icon {
                display: none;
            }
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .booking-table {
            width: 100%;
            border-collapse: collapse;
        }

        .booking-table th,
        .booking-table td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .booking-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
        }

        .booking-table td {
            color: #334155;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #fef3c7;
            color: #92400e;
            font-size: 12px;
            font-weight: 600;
        }

        /* chatbot */
        .chatbot-btn {
            position: fixed;
            right: 25px;
            bottom: 25px;

            width: 60px;
            height: 60px;

            border: none;
            border-radius: 50%;

            background: #2563eb;
            color: white;

            font-size: 25px;

            cursor: pointer;

            z-index: 999999;
        }
    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
    <link rel="stylesheet" href="../asstes/css/admin-mobile.css">

</head>
<!-- CHATBOT BUTTON -->
<button class="chatbot-btn" onclick="openChatbot()">
    🤖
</button>
<?php include "chatbot.php"; ?>

<body>

    <div class="admin-layout">

        <!-- =========================
         SIDEBAR
    ========================== -->

        <aside class="sidebar">

            <div class="logo-area">

                <div class="logo">
                    HS
                </div>

                <div class="logo-text">

                    <strong>Home Service</strong>

                    <small>Admin Panel</small>

                </div>

            </div>


            <div class="menu-title">
                MAIN MENU
            </div>


            <nav class="menu">

                <a href="dashboard.php" class="active">
                    ▦ &nbsp; Dashboard
                </a>

                <a href="users.php" ">
                    👥 &nbsp; Users
                </a>

                <a href=" providers.php">
                    🛠️ &nbsp; Providers
                </a>

                <a href="bookings.php">
                    ▣ &nbsp; Bookings
                </a>

                <a href="services.php">
                    🔧 &nbsp; Services
                </a>

                <a href="categories.php">
                    ◈ &nbsp; Categories
                </a>

            </nav>


            <div class="menu-title">
                MANAGEMENT
            </div>


            <nav class="menu">

                <a href="payments.php">
                    ₹ &nbsp; Payments
                </a>

                <a href="reviews.php">
                    ★ &nbsp; Reviews
                </a>

                <a href="reports.php">
                    ▤ &nbsp; Reports
                </a>

                <a href="login-activity.php">
                    ◷ &nbsp; Login Activity
                </a>
                <a href="notifications.php">
                    ◷ &nbsp; notifications
                </a>

                <a href="ai-logs.php">
                    🤖 &nbsp; AI Logs</a>


            </nav>


            <div class="menu-title">
                SYSTEM
            </div>


            <nav class="menu">

                <a href="settings.php">
                    ⚙ &nbsp; Settings
                </a>

            </nav>


            <div class="admin-bottom">

                <span class="admin-circle">
                    A
                </span>

                <span class="admin-info">

                    <strong>
                        <?= htmlspecialchars($_SESSION["admin_name"] ?? "Admin") ?>
                    </strong>

                    <small>
                        <?= htmlspecialchars($_SESSION["admin_email"] ?? "") ?>
                    </small>

                </span>


                <a href="logout.php" class="logout">
                    Logout
                </a>

            </div>

        </aside>

        <!-- =========================
         MAIN CONTENT
    ========================== -->

        <main class="main-content">

            <!-- HEADER -->

            <header class="top-header">

                <div class="page-title">

                    <h1>
                        Dashboard
                    </h1>

                    <p>
                        Home Service Booking Management
                    </p>

                </div>


                <div class="header-right">

                    <div class="notification">
                        🔔
                    </div>

                    <div class="header-avatar">

                        <?= strtoupper(
                            substr($adminName, 0, 1)
                        ) ?>

                    </div>

                </div>

            </header>


            <!-- CONTENT -->

            <section class="content">


                <!-- WELCOME -->

                <div class="welcome-box">

                    <div>

                        <h2>
                            Welcome back,
                            <?= htmlspecialchars($adminName) ?>!
                        </h2>

                        <p>
                            Here's what's happening with your
                            service booking platform today.
                        </p>

                    </div>

                    <div class="welcome-icon">
                        ⚙
                    </div>

                </div>


                <!-- STATISTICS -->

                <div class="stats-grid">


                    <div class="stat-card">

                        <div class="stat-top">

                            <div class="stat-label">
                                Total Users
                            </div>

                            <div class="stat-icon">
                                👥
                            </div>

                        </div>

                        <div class="stat-number">
                            <?= $totalUsers ?>
                        </div>

                    </div>


                    <div class="stat-card">

                        <div class="stat-top">

                            <div class="stat-label">
                                Total Bookings
                            </div>

                            <div class="stat-icon">
                                📅
                            </div>

                        </div>

                        <div class="stat-number">
                            <?= $totalBookings ?>
                        </div>

                    </div>


                    <div class="stat-card">

                        <div class="stat-top">

                            <div class="stat-label">
                                Providers
                            </div>

                            <div class="stat-icon">
                                🛠
                            </div>

                        </div>

                        <div class="stat-number">
                            <?= $totalProviders ?>
                        </div>

                    </div>


                    <div class="stat-card">

                        <div class="stat-top">

                            <div class="stat-label">
                                Services
                            </div>

                            <div class="stat-icon">
                                🔧
                            </div>

                        </div>

                        <div class="stat-number">
                            <?= $totalServices ?>
                        </div>

                    </div>

                </div>


                <!-- BOTTOM -->

                <div class="bottom-grid">


                    <!-- RECENT BOOKINGS -->

                    <div class="panel">

                        <div class="panel-header">

                            <h3>
                                Recent Bookings
                            </h3>

                            <a href="bookings.php">
                                View All
                            </a>

                        </div>


                        <?php if (!empty($recentBookings)): ?>

                            <div class="table-container">

                                <table class="booking-table">

                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Customer</th>
                                            <th>Service</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php foreach ($recentBookings as $booking): ?>

                                            <tr>

                                                <td>
                                                    #
                                                    <?= htmlspecialchars($booking['id']) ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($booking['customer_name']) ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($booking['service_name']) ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($booking['booking_date']) ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($booking['booking_time']) ?>
                                                </td>

                                                <td>
                                                    ₹
                                                    <?= number_format($booking['amount'], 2) ?>
                                                </td>

                                                <td>
                                                    <span class="status-badge">
                                                        <?= htmlspecialchars($booking['status']) ?>
                                                    </span>
                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    </tbody>

                                </table>

                            </div>

                        <?php else: ?>

                            <div class="empty-state">

                                <div class="empty-icon">
                                    📅
                                </div>

                                <strong>
                                    Booking activity
                                </strong>

                                <p>
                                    Recent bookings will appear here.
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>


                    <!-- QUICK ACTIONS -->

                    <div class="panel">

                        <div class="panel-header">

                            <h3>
                                Quick Actions
                            </h3>

                        </div>


                        <div class="quick-links">

                            <a href="users.php" class="quick-link">

                                <div class="quick-icon">
                                    👥
                                </div>

                                Manage Users

                            </a>


                            <a href="providers.php" class="quick-link">

                                <div class="quick-icon">
                                    🛠
                                </div>

                                Manage Providers

                            </a>


                            <a href="bookings.php" class="quick-link">

                                <div class="quick-icon">
                                    📅
                                </div>

                                Manage Bookings

                            </a>


                            <a href="services.php" class="quick-link">

                                <div class="quick-icon">
                                    🔧
                                </div>

                                Manage Services

                            </a>


                            <a href="reports.php" class="quick-link">

                                <div class="quick-icon">
                                    ▥
                                </div>

                                View Reports

                            </a>

                        </div>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>