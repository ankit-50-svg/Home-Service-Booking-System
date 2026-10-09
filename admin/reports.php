<?php

require_once "includes/admin-auth.php";
require_once "../includes/db.php";

/* =========================================================
   SUMMARY
========================================================= */

$totalUsers = 0;
$totalProviders = 0;
$totalBookings = 0;
$totalPayments = 0;
$todayPayments = 0;
$totalReviews = 0;
$todayRevenue = 0;
$totalRevenue = 0;


/* TOTAL USERS */
try {
    $stmt = $conn->query("SELECT COUNT(*) FROM users");
    $totalUsers = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    $totalUsers = 0;
}


/* TOTAL PROVIDERS */
try {
    $stmt = $conn->query("SELECT COUNT(*) FROM providers");
    $totalProviders = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    $totalProviders = 0;
}


/* TOTAL BOOKINGS */
try {
    $stmt = $conn->query("SELECT COUNT(*) FROM bookings");
    $totalBookings = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    $totalBookings = 0;
}


/* TOTAL PAYMENT RECORDS */
try {
    $stmt = $conn->query("SELECT COUNT(*) FROM payments");
    $totalPayments = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    $totalPayments = 0;
}


/* TODAY'S PAYMENTS */
try {
    $stmt = $conn->query("
        SELECT COUNT(*)
        FROM payments
        WHERE DATE(created_at) = CURDATE()
    ");

    $todayPayments = (int) $stmt->fetchColumn();

} catch (PDOException $e) {
    $todayPayments = 0;
}


/* TOTAL REVIEWS */
try {
    $stmt = $conn->query("SELECT COUNT(*) FROM reviews");
    $totalReviews = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    $totalReviews = 0;
}


/* TODAY'S REVENUE */
try {
    $stmt = $conn->query("
        SELECT COALESCE(SUM(amount), 0)
        FROM payments
        WHERE status = 'Paid'
        AND DATE(created_at) = CURDATE()
    ");

    $todayRevenue = (float) $stmt->fetchColumn();

} catch (PDOException $e) {
    $todayRevenue = 0;
}


/* TOTAL REVENUE */
try {
    $stmt = $conn->query("
        SELECT COALESCE(SUM(amount), 0)
        FROM payments
        WHERE status = 'Paid'
    ");

    $totalRevenue = (float) $stmt->fetchColumn();

} catch (PDOException $e) {
    $totalRevenue = 0;
}


/* =========================================================
   BOOKING STATUS
========================================================= */

$bookingStatus = [];

try {

    $stmt = $conn->query("
        SELECT
            status,
            COUNT(*) AS total
        FROM bookings
        GROUP BY status
        ORDER BY status ASC
    ");

    $bookingStatus = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $bookingStatus = [];
}


/* =========================================================
   PAYMENT STATUS
========================================================= */

$paymentStatus = [];

try {

    $stmt = $conn->query("
        SELECT
            status,
            COUNT(*) AS total,
            COALESCE(SUM(amount), 0) AS amount
        FROM payments
        GROUP BY status
        ORDER BY status ASC
    ");

    $paymentStatus = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $paymentStatus = [];
}


/* =========================================================
   SERVICE REPORT
========================================================= */

$serviceReport = [];

try {

    $stmt = $conn->query("
        SELECT
            s.name AS service_name,
            COUNT(b.id) AS total_bookings,
            COALESCE(SUM(b.amount), 0) AS total_amount
        FROM services s
        LEFT JOIN bookings b
            ON s.id = b.service_id
        GROUP BY s.id, s.name
        ORDER BY total_bookings DESC
    ");

    $serviceReport = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $serviceReport = [];
}


/* =========================================================
   MONTHLY REPORT
========================================================= */

$monthlyReport = [];

try {

    $stmt = $conn->query("
        SELECT
            DATE_FORMAT(created_at, '%Y-%m') AS month,
            COUNT(*) AS total_bookings,
            COALESCE(SUM(amount), 0) AS booking_amount
        FROM bookings
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY month DESC
        LIMIT 12
    ");

    $monthlyReport = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $monthlyReport = [];
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
    Reports | Home Service Booking System
</title>


<style>

/* =========================================================
   RESET
========================================================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}


body {

    font-family:
        Arial,
        Helvetica,
        sans-serif;

    background: #f1f5f9;

    color: #0f172a;

    min-height: 100vh;
}


/* =========================================================
   SIDEBAR
========================================================= */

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

/* =========================================================
   MAIN
========================================================= */

.main {

    margin-left: 250px;

    width: calc(100% - 250px);

    min-height: 100vh;

    padding: 25px 30px;
}


/* =========================================================
   HEADER
========================================================= */

.top-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    background: white;

    padding: 18px 22px;

    border-radius: 12px;

    margin-bottom: 25px;

    box-shadow:
        0 2px 10px rgba(15, 23, 42, 0.05);
}


.page-title h1 {

    font-size: 25px;

    margin-bottom: 5px;
}


.page-title p {

    font-size: 13px;

    color: #64748b;
}


.admin-profile {

    display: flex;

    align-items: center;

    gap: 10px;
}


.admin-avatar {

    width: 38px;

    height: 38px;

    border-radius: 50%;

    background: #2563eb;

    color: white;

    display: flex;

    align-items: center;

    justify-content: center;

    font-weight: bold;
}


.admin-info strong {

    display: block;

    font-size: 14px;
}


.admin-info span {

    font-size: 12px;

    color: #64748b;
}


/* =========================================================
   STAT GRID
========================================================= */

.stats-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 18px;

    margin-bottom: 25px;
}


.stat-card {

    background: white;

    border-radius: 12px;

    padding: 20px;

    box-shadow:
        0 2px 10px rgba(15, 23, 42, 0.05);
}


.stat-top {

    display: flex;

    justify-content: space-between;

    align-items: center;
}


.stat-title {

    font-size: 13px;

    color: #64748b;
}


.stat-icon {

    width: 42px;

    height: 42px;

    border-radius: 10px;

    background: #eff6ff;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 20px;
}


.stat-value {

    margin-top: 12px;

    font-size: 27px;

    font-weight: 700;

    color: #0f172a;
}


/* =========================================================
   REPORT GRID
========================================================= */

.report-grid {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 20px;

    margin-bottom: 25px;
}


.report-card {

    background: white;

    border-radius: 12px;

    overflow: hidden;

    box-shadow:
        0 2px 10px rgba(15, 23, 42, 0.05);

    margin-bottom: 25px;
}


.report-header {

    padding: 18px 20px;

    border-bottom:
        1px solid #e2e8f0;
}


.report-header h2 {

    font-size: 17px;

    color: #0f172a;
}


.report-body {

    padding: 20px;
}


/* =========================================================
   TABLE
========================================================= */

.table-wrapper {

    width: 100%;

    overflow-x: auto;
}


table {

    width: 100%;

    border-collapse: collapse;
}


th {

    background: #f8fafc;

    padding: 12px;

    text-align: left;

    font-size: 12px;

    color: #64748b;

    text-transform: uppercase;

    white-space: nowrap;
}


td {

    padding: 13px 12px;

    border-top:
        1px solid #f1f5f9;

    font-size: 13px;
}


tbody tr:hover {

    background: #f8fafc;
}


/* =========================================================
   STATUS
========================================================= */

.status {

    display: inline-block;

    padding: 5px 9px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: 600;
}


.status-pending {

    background: #fef3c7;

    color: #92400e;
}


.status-confirmed {

    background: #dbeafe;

    color: #1d4ed8;
}


.status-completed {

    background: #dcfce7;

    color: #166534;
}


.status-cancelled {

    background: #fee2e2;

    color: #991b1b;
}


.status-paid {

    background: #dcfce7;

    color: #166534;
}


.status-failed {

    background: #fee2e2;

    color: #991b1b;
}


.status-refunded {

    background: #e0e7ff;

    color: #3730a3;
}


/* =========================================================
   EMPTY
========================================================= */

.empty {

    text-align: center;

    padding: 30px;

    color: #94a3b8;

    font-size: 13px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1100px) {

    .stats-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }
}


@media (max-width: 850px) {

    .report-grid {

        grid-template-columns: 1fr;
    }
}


@media (max-width: 650px) {

    .sidebar {

        position: relative;

        width: 100%;

        height: auto;
    }

    .main {

        margin-left: 0;

        width: 100%;

        padding: 15px;
    }

    .stats-grid {

        grid-template-columns: 1fr;
    }

    .top-header {

        flex-direction: column;

        align-items: flex-start;

        gap: 15px;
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


<!-- =========================================================
     SIDEBAR
========================================================= -->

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

                <a href="users.php" ">
                    👥 &nbsp; Users
                </a>

                <a href="providers.php">
                    🛠️ &nbsp; Providers
                </a>

                <a href="bookings.php">
                    ▣ &nbsp; Bookings
                </a>

                <a href="services.php" >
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

                <a href="reports.php" class="active">
                    ▤ &nbsp; Reports
                </a>

                <a href="login-activity.php">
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

<!-- =========================================================
     MAIN CONTENT
========================================================= -->

<main class="main">


    <!-- HEADER -->

    <div class="top-header">


        <div class="page-title">

            <h1>
                Reports
            </h1>

            <p>
                View complete booking and payment reports
            </p>

        </div>


        <div class="admin-profile">


            <div class="admin-avatar">
                A
            </div>


            <div class="admin-info">

                <strong>
                    Admin
                </strong>

                <span>
                    Administrator
                </span>

            </div>


        </div>


    </div>


    <!-- =====================================================
         STAT CARDS
    ====================================================== -->

    <div class="stats-grid">


        <!-- TOTAL USERS -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-title">
                    Total Users
                </div>

                <div class="stat-icon">
                    👥
                </div>

            </div>

            <div class="stat-value">
                <?= $totalUsers ?>
            </div>

        </div>


        <!-- TOTAL PROVIDERS -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-title">
                    Total Providers
                </div>

                <div class="stat-icon">
                    🔧
                </div>

            </div>

            <div class="stat-value">
                <?= $totalProviders ?>
            </div>

        </div>


        <!-- TOTAL BOOKINGS -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-title">
                    Total Bookings
                </div>

                <div class="stat-icon">
                    📅
                </div>

            </div>

            <div class="stat-value">
                <?= $totalBookings ?>
            </div>

        </div>


        <!-- TOTAL PAYMENTS -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-title">
                    Total Payments
                </div>

                <div class="stat-icon">
                    💳
                </div>

            </div>

            <div class="stat-value">
                <?= $totalPayments ?>
            </div>

        </div>


        <!-- TODAY PAYMENTS -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-title">
                    Today's Payments
                </div>

                <div class="stat-icon">
                    💳
                </div>

            </div>

            <div class="stat-value">
                <?= $todayPayments ?>
            </div>

        </div>


        <!-- TOTAL REVIEWS -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-title">
                    Total Reviews
                </div>

                <div class="stat-icon">
                    ⭐
                </div>

            </div>

            <div class="stat-value">
                <?= $totalReviews ?>
            </div>

        </div>


        <!-- TODAY REVENUE -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-title">
                    Today's Revenue
                </div>

                <div class="stat-icon">
                    💰
                </div>

            </div>

            <div class="stat-value">

                ₹<?= number_format(
                    $todayRevenue,
                    2
                ) ?>

            </div>

        </div>


        <!-- TOTAL REVENUE -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-title">
                    Total Revenue
                </div>

                <div class="stat-icon">
                    📈
                </div>

            </div>

            <div class="stat-value">

                ₹<?= number_format(
                    $totalRevenue,
                    2
                ) ?>

            </div>

        </div>


    </div>


    <!-- =====================================================
         BOOKING + PAYMENT REPORT
    ====================================================== -->

    <div class="report-grid">


        <!-- BOOKING STATUS -->

        <div class="report-card">


            <div class="report-header">

                <h2>
                    Booking Status Report
                </h2>

            </div>


            <div class="report-body">


                <?php if (
                    count($bookingStatus) > 0
                ): ?>


                    <div class="table-wrapper">

                        <table>

                            <thead>

                                <tr>

                                    <th>
                                        Status
                                    </th>

                                    <th>
                                        Bookings
                                    </th>

                                </tr>

                            </thead>


                            <tbody>


                                <?php foreach (
                                    $bookingStatus
                                    as $row
                                ): ?>


                                    <?php

                                    $statusClass =
                                        strtolower(
                                            $row['status']
                                        );

                                    ?>


                                    <tr>

                                        <td>

                                            <span
                                                class="status status-<?= htmlspecialchars($statusClass) ?>"
                                            >

                                                <?= htmlspecialchars(
                                                    $row['status']
                                                ) ?>

                                            </span>

                                        </td>


                                        <td>

                                            <strong>

                                                <?= $row['total'] ?>

                                            </strong>

                                        </td>

                                    </tr>


                                <?php endforeach; ?>


                            </tbody>

                        </table>

                    </div>


                <?php else: ?>


                    <div class="empty">
                        No booking data available.
                    </div>


                <?php endif; ?>


            </div>


        </div>


        <!-- PAYMENT STATUS -->

        <div class="report-card">


            <div class="report-header">

                <h2>
                    Payment Status Report
                </h2>

            </div>


            <div class="report-body">


                <?php if (
                    count($paymentStatus) > 0
                ): ?>


                    <div class="table-wrapper">

                        <table>

                            <thead>

                                <tr>

                                    <th>
                                        Status
                                    </th>

                                    <th>
                                        Payments
                                    </th>

                                    <th>
                                        Amount
                                    </th>

                                </tr>

                            </thead>


                            <tbody>


                                <?php foreach (
                                    $paymentStatus
                                    as $row
                                ): ?>


                                    <?php

                                    $paymentClass =
                                        strtolower(
                                            $row['status']
                                        );

                                    ?>


                                    <tr>

                                        <td>

                                            <span
                                                class="status status-<?= htmlspecialchars($paymentClass) ?>"
                                            >

                                                <?= htmlspecialchars(
                                                    $row['status']
                                                ) ?>

                                            </span>

                                        </td>


                                        <td>

                                            <?= $row['total'] ?>

                                        </td>


                                        <td>

                                            ₹<?= number_format(
                                                (float)
                                                $row['amount'],
                                                2
                                            ) ?>

                                        </td>

                                    </tr>


                                <?php endforeach; ?>


                            </tbody>

                        </table>

                    </div>


                <?php else: ?>


                    <div class="empty">
                        No payment data available.
                    </div>


                <?php endif; ?>


            </div>


        </div>


    </div>


    <!-- =====================================================
         SERVICE REPORT
    ====================================================== -->

    <div class="report-card">


        <div class="report-header">

            <h2>
                Service Booking Report
            </h2>

        </div>


        <div class="report-body">


            <?php if (
                count($serviceReport) > 0
            ): ?>


                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    Service
                                </th>

                                <th>
                                    Total Bookings
                                </th>

                                <th>
                                    Booking Amount
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach (
                                $serviceReport
                                as $row
                            ): ?>


                                <tr>

                                    <td>

                                        <strong>

                                            <?= htmlspecialchars(
                                                $row['service_name']
                                            ) ?>

                                        </strong>

                                    </td>


                                    <td>

                                        <?= $row['total_bookings'] ?>

                                    </td>


                                    <td>

                                        ₹<?= number_format(
                                            (float)
                                            $row['total_amount'],
                                            2
                                        ) ?>

                                    </td>

                                </tr>


                            <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>


            <?php else: ?>


                <div class="empty">
                    No service data available.
                </div>


            <?php endif; ?>


        </div>


    </div>


    <!-- =====================================================
         MONTHLY REPORT
    ====================================================== -->

    <div class="report-card">


        <div class="report-header">

            <h2>
                Monthly Booking Report
            </h2>

        </div>


        <div class="report-body">


            <?php if (
                count($monthlyReport) > 0
            ): ?>


                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    Month
                                </th>

                                <th>
                                    Total Bookings
                                </th>

                                <th>
                                    Booking Amount
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach (
                                $monthlyReport
                                as $row
                            ): ?>


                                <tr>

                                    <td>

                                        <strong>

                                            <?= htmlspecialchars(
                                                $row['month']
                                            ) ?>

                                        </strong>

                                    </td>


                                    <td>

                                        <?= $row['total_bookings'] ?>

                                    </td>


                                    <td>

                                        ₹<?= number_format(
                                            (float)
                                            $row['booking_amount'],
                                            2
                                        ) ?>

                                    </td>

                                </tr>


                            <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>


            <?php else: ?>


                <div class="empty">
                    No monthly booking data available.
                </div>


            <?php endif; ?>


        </div>


    </div>


</main>


</body>

</html>