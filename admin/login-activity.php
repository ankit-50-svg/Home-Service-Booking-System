<?php

session_start();

require_once "../includes/db.php";

/*
|--------------------------------------------------------------------------
| LOGIN ACTIVITY DATA
|--------------------------------------------------------------------------
*/

// Total login activities
$totalStmt = $conn->query("
    SELECT COUNT(*) 
    FROM login_activity
");

$totalActivities = $totalStmt->fetchColumn();


// Successful logins
$successStmt = $conn->query("
    SELECT COUNT(*) 
    FROM login_activity
    WHERE status = 'Success'
");

$successfulLogins = $successStmt->fetchColumn();


// Logout count
$logoutStmt = $conn->query("
    SELECT COUNT(*) 
    FROM login_activity
    WHERE status = 'Logout'
");

$logoutCount = $logoutStmt->fetchColumn();


// Failed login count
$failedStmt = $conn->query("
    SELECT COUNT(*) 
    FROM login_activity
    WHERE status = 'Failed'
");

$failedLogins = $failedStmt->fetchColumn();


// Get login activity records
$stmt = $conn->query("
    SELECT 
        id,
        user_id,
        email,
        login_time,
        ip_address,
        status
    FROM login_activity
    ORDER BY login_time DESC
");

$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login Activity | HomeService Admin</title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family: "Segoe UI", Arial, sans-serif;

            background: #f5f7fb;

            color: #0f172a;

        }


                /* SIDEBAR */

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

        .main {

            margin-left: 250px;

            min-height: 100vh;

        }


        /* =========================
           TOPBAR
        ========================= */

        .topbar {

            height: 75px;

            background: white;

            border-bottom: 1px solid #e2e8f0;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 35px;

        }


        .page-title h3 {

            margin: 0;

            font-size: 22px;

            font-weight: 700;

        }


        .page-title p {

            margin: 3px 0 0;

            color: #64748b;

            font-size: 13px;

        }


        .admin-profile {

            display: flex;

            align-items: center;

            gap: 12px;

        }


        .admin-avatar {

            width: 42px;

            height: 42px;

            background: #dbeafe;

            color: #2563eb;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: 700;

        }


        .admin-info strong {

            display: block;

            font-size: 14px;

        }


        .admin-info span {

            color: #64748b;

            font-size: 12px;

        }


        /* =========================
           CONTENT
        ========================= */

        .content {

            padding: 30px 35px;

        }


        .breadcrumb-box {

            margin-bottom: 25px;

        }


        .breadcrumb-box a {

            color: #2563eb;

            text-decoration: none;

            font-size: 13px;

        }


        .breadcrumb-box span {

            color: #94a3b8;

            margin: 0 8px;

        }


        /* =========================
           STAT CARDS
        ========================= */

        .stat-card {

            background: white;

            border: 1px solid #e2e8f0;

            border-radius: 15px;

            padding: 20px;

            height: 100%;

            box-shadow: 0 3px 12px rgba(15,23,42,.03);

        }


        .stat-icon {

            width: 45px;

            height: 45px;

            border-radius: 12px;

            display: flex;

            align-items: center;

            justify-content: center;

            margin-bottom: 14px;

            font-size: 18px;

        }


        .blue {

            background: #dbeafe;

            color: #2563eb;

        }


        .green {

            background: #dcfce7;

            color: #16a34a;

        }


        .red {

            background: #fee2e2;

            color: #dc2626;

        }


        .orange {

            background: #ffedd5;

            color: #ea580c;

        }


        .stat-card h4 {

            font-size: 25px;

            font-weight: 700;

            margin-bottom: 3px;

        }


        .stat-card p {

            color: #64748b;

            margin: 0;

            font-size: 13px;

        }


        /* =========================
           ACTIVITY CARD
        ========================= */

        .activity-card {

            background: white;

            border: 1px solid #e2e8f0;

            border-radius: 15px;

            margin-top: 28px;

            overflow: hidden;

            box-shadow: 0 3px 12px rgba(15,23,42,.03);

        }


        .activity-header {

            padding: 20px 24px;

            border-bottom: 1px solid #e2e8f0;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .activity-header h5 {

            margin: 0;

            font-size: 17px;

            font-weight: 700;

        }


        .activity-header p {

            margin: 4px 0 0;

            color: #64748b;

            font-size: 12px;

        }


        .refresh-btn {

            border: 1px solid #dbe2ea;

            background: white;

            padding: 8px 13px;

            border-radius: 8px;

            font-size: 13px;

            color: #475569;

            text-decoration: none;

        }


        .refresh-btn:hover {

            background: #f8fafc;

        }


        /* =========================
           TABLE
        ========================= */

        table {

            margin: 0 !important;

        }


        th {

            background: #f8fafc !important;

            color: #64748b !important;

            font-size: 12px !important;

            text-transform: uppercase;

            letter-spacing: .4px;

            font-weight: 700 !important;

            padding: 15px 20px !important;

            white-space: nowrap;

        }


        td {

            padding: 17px 20px !important;

            vertical-align: middle;

            font-size: 13px;

            color: #334155;

            white-space: nowrap;

        }


        tbody tr:hover {

            background: #f8fafc;

        }


        .user-cell {

            display: flex;

            align-items: center;

            gap: 11px;

        }


        .user-icon {

            width: 37px;

            height: 37px;

            border-radius: 50%;

            background: #dbeafe;

            color: #2563eb;

            display: flex;

            align-items: center;

            justify-content: center;

        }


        .user-cell strong {

            display: block;

            color: #0f172a;

            font-size: 13px;

        }


        .user-cell small {

            color: #64748b;

            font-size: 11px;

        }


        .ip {

            font-family: monospace;

            color: #475569;

        }


        .time {

            color: #475569;

        }


        .status {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 5px 10px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: 600;

        }


        .status-success {

            color: #15803d;

            background: #dcfce7;

        }


        .status-logout {

            color: #92400e;

            background: #fef3c7;

        }


        .status-failed {

            color: #b91c1c;

            background: #fee2e2;

        }


        .status-dot {

            width: 6px;

            height: 6px;

            border-radius: 50%;

            background: currentColor;

        }


        .empty-state {

            text-align: center;

            padding: 60px 20px;

            color: #94a3b8;

        }


        .empty-state i {

            font-size: 40px;

            margin-bottom: 15px;

        }


        /* =========================
           FOOTER
        ========================= */

        .footer {

            text-align: center;

            padding: 25px;

            color: #94a3b8;

            font-size: 12px;

        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .sidebar {

                width: 75px;

                padding: 20px 10px;

            }


            .logo {

                justify-content: center;

                padding: 0 0 20px;

            }


            .logo-text,
            .menu-title,
            .nav-link span {

                display: none;

            }


            .nav-link {

                justify-content: center;

            }


            .logout {

                left: 10px;

                right: 10px;

            }


            .main {

                margin-left: 75px;

            }


            .topbar {

                padding: 0 20px;

            }


            .content {

                padding: 25px 20px;

            }


            .admin-info {

                display: none;

            }

        }


        @media (max-width: 600px) {

            .topbar {

                height: 65px;

            }


            .page-title h3 {

                font-size: 18px;

            }


            .page-title p {

                display: none;

            }


            .content {

                padding: 20px 15px;

            }


            .activity-header {

                align-items: flex-start;

                gap: 15px;

                flex-direction: column;

            }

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


<!-- =========================
     SIDEBAR
========================= -->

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

        <a href="dashboard.php">
            ▦ &nbsp; Dashboard
        </a>

        <a href="users.php">
            👥 &nbsp; Users
        </a>

        <a href="providers.php">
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

        <a href="login-activity.php"  class="active">
            ◷ &nbsp; Login Activity
        </a>

        <a href="notifications.php">
                    ◷ &nbsp; notifications
                </a>

        <a href="ai-logs.php" >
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
     MAIN
========================= -->

<main class="main">


    <!-- TOPBAR -->

    <header class="topbar">


        <div class="page-title">

            <h3>Login Activity</h3>

            <p>
                Monitor administrator login activities
            </p>

        </div>


        <div class="admin-profile">


            <div class="admin-avatar">
                A
            </div>


            <div class="admin-info">

                <strong>Admin</strong>

                <span>Administrator</span>

            </div>


        </div>


    </header>



    <!-- CONTENT -->

    <section class="content">


        <!-- BREADCRUMB -->

        <div class="breadcrumb-box">

            <a href="dashboard.php">
                Dashboard
            </a>

            <span>/</span>

            <span>Login Activity</span>

        </div>



        <!-- =========================
             STATISTICS
        ========================= -->

        <div class="row g-4">


            <!-- TOTAL -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-icon blue">

                        <i class="fa-solid fa-list"></i>

                    </div>


                    <h4>
                        <?= $totalActivities ?>
                    </h4>


                    <p>
                        Total Activities
                    </p>


                </div>

            </div>



            <!-- SUCCESS -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-icon green">

                        <i class="fa-solid fa-circle-check"></i>

                    </div>


                    <h4>
                        <?= $successfulLogins ?>
                    </h4>


                    <p>
                        Successful Logins
                    </p>


                </div>

            </div>



            <!-- FAILED -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-icon red">

                        <i class="fa-solid fa-circle-xmark"></i>

                    </div>


                    <h4>
                        <?= $failedLogins ?>
                    </h4>


                    <p>
                        Failed Attempts
                    </p>


                </div>

            </div>



            <!-- LOGOUT -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-icon orange">

                        <i class="fa-solid fa-right-from-bracket"></i>

                    </div>


                    <h4>
                        <?= $logoutCount ?>
                    </h4>


                    <p>
                        Logout Activities
                    </p>


                </div>

            </div>


        </div>



        <!-- =========================
             LOGIN ACTIVITY TABLE
        ========================= -->

        <div class="activity-card">


            <div class="activity-header">


                <div>

                    <h5>
                        Recent Login Activity
                    </h5>


                    <p>
                        All login and logout activities from database
                    </p>

                </div>


                <a
                    href="login-activity.php"
                    class="refresh-btn"
                >

                    <i class="fa-solid fa-rotate-right me-1"></i>

                    Refresh

                </a>


            </div>



            <div class="table-responsive">


                <?php if (count($activities) > 0): ?>


                <table class="table align-middle">


                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>User</th>

                            <th>IP Address</th>

                            <th>Login Time</th>

                            <th>Status</th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php foreach ($activities as $activity): ?>


                        <tr>


                            <!-- ID -->

                            <td>

                                #<?= htmlspecialchars($activity['id']) ?>

                            </td>



                            <!-- USER -->

                            <td>


                                <div class="user-cell">


                                    <div class="user-icon">

                                        <i class="fa-solid fa-user"></i>

                                    </div>


                                    <div>


                                        <strong>

                                            <?= htmlspecialchars(
                                                $activity['email']
                                            ) ?>

                                        </strong>


                                        <small>

                                            User ID:
                                            <?= htmlspecialchars(
                                                $activity['user_id']
                                            ) ?>

                                        </small>


                                    </div>


                                </div>


                            </td>



                            <!-- IP -->

                            <td>


                                <span class="ip">

                                    <?= htmlspecialchars(
                                        $activity['ip_address']
                                    ) ?>

                                </span>


                            </td>



                            <!-- TIME -->

                            <td>


                                <span class="time">

                                    <i class="fa-regular fa-clock me-1"></i>

                                    <?= date(
                                        "d M Y, h:i A",
                                        strtotime(
                                            $activity['login_time']
                                        )
                                    ) ?>

                                </span>


                            </td>



                            <!-- STATUS -->

                            <td>


                                <?php

                                $status = $activity['status'];

                                if ($status === "Success"):

                                ?>

                                    <span class="status status-success">

                                        <span class="status-dot"></span>

                                        Success

                                    </span>


                                <?php elseif ($status === "Logout"): ?>


                                    <span class="status status-logout">

                                        <span class="status-dot"></span>

                                        Logout

                                    </span>


                                <?php else: ?>


                                    <span class="status status-failed">

                                        <span class="status-dot"></span>

                                        <?= htmlspecialchars($status) ?>

                                    </span>


                                <?php endif; ?>


                            </td>


                        </tr>


                    <?php endforeach; ?>


                    </tbody>


                </table>


                <?php else: ?>


                    <div class="empty-state">


                        <i class="fa-solid fa-clock-rotate-left"></i>


                        <h5>
                            No Login Activity Found
                        </h5>


                        <p>
                            There are no login activity records yet.
                        </p>


                    </div>


                <?php endif; ?>


            </div>


        </div>



        <div class="footer">

            © 2026 HomeService Booking System.
            Admin Panel.

        </div>


    </section>


</main>


</body>

</html>