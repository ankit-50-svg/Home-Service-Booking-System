<?php
require_once "includes/admin-auth.php";
require_once "../includes/db.php";

/* =========================
   DELETE REVIEW
========================= */

if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    try {

        $stmt = $conn->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: reviews.php?success=deleted");
        exit;

    } catch (PDOException $e) {

        header("Location: reviews.php?error=delete");
        exit;
    }
}


/* =========================
   FETCH REVIEWS
========================= */

$reviews = [];

try {

    $stmt = $conn->query("
        SELECT
            r.id,
            r.booking_id,
            r.user_id,
            r.rating,
            r.review,
            r.created_at,

            u.name AS customer_name,
            u.email AS customer_email,

            s.name AS service_name

        FROM reviews r

        INNER JOIN users u
            ON r.user_id = u.id

        INNER JOIN bookings b
            ON r.booking_id = b.id

        INNER JOIN services s
            ON b.service_id = s.id

        ORDER BY r.id ASC
    ");

    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $reviews = [];
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Reviews | Home Service Booking System</title>


    <style>

        /* =========================
           RESET
        ========================= */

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
           MAIN CONTENT
        ========================= */

        .main {

            margin-left: 250px;

            width: calc(100% - 250px);

            min-height: 100vh;

            padding: 25px 30px;

        }


        /* =========================
           HEADER
        ========================= */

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


        /* =========================
           ALERT
        ========================= */

        .alert {

            padding: 13px 16px;

            border-radius: 8px;

            margin-bottom: 20px;

            font-size: 14px;

        }


        .alert-success {

            background: #dcfce7;

            color: #166534;

            border: 1px solid #bbf7d0;

        }


        .alert-error {

            background: #fee2e2;

            color: #991b1b;

            border: 1px solid #fecaca;

        }


        /* =========================
           CONTENT CARD
        ========================= */

        .content-card {

            background: white;

            border-radius: 12px;

            box-shadow:
                0 2px 10px rgba(15, 23, 42, 0.05);

            overflow: hidden;

        }


        .card-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 20px 22px;

            border-bottom: 1px solid #e2e8f0;

        }


        .card-header h2 {

            font-size: 18px;

            color: #0f172a;

        }


        .review-count {

            background: #eff6ff;

            color: #2563eb;

            padding: 7px 12px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: 600;

        }


        /* =========================
           TABLE
        ========================= */

        .table-wrapper {

            width: 100%;

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 950px;

        }


        thead {

            background: #f8fafc;

        }


        th {

            padding: 14px 18px;

            text-align: left;

            font-size: 12px;

            text-transform: uppercase;

            letter-spacing: 0.4px;

            color: #64748b;

            border-bottom: 1px solid #e2e8f0;

            white-space: nowrap;

        }


        td {

            padding: 15px 18px;

            border-bottom: 1px solid #f1f5f9;

            font-size: 14px;

            vertical-align: middle;

        }


        tbody tr:hover {

            background: #f8fafc;

        }


        .customer-name {

            font-weight: 600;

            color: #0f172a;

            margin-bottom: 4px;

        }


        .customer-email {

            font-size: 12px;

            color: #64748b;

        }


        .service-name {

            font-weight: 500;

            color: #334155;

        }


        .booking-id {

            color: #2563eb;

            font-weight: 600;

        }


        /* =========================
           STAR RATING
        ========================= */

        .stars {

            color: #f59e0b;

            font-size: 17px;

            letter-spacing: 1px;

            white-space: nowrap;

        }


        .rating-number {

            display: block;

            color: #64748b;

            font-size: 11px;

            margin-top: 3px;

        }


        /* =========================
           REVIEW TEXT
        ========================= */

        .review-text {

            max-width: 300px;

            color: #475569;

            line-height: 1.5;

        }


        .no-review {

            color: #94a3b8;

            font-style: italic;

        }


        /* =========================
           DATE
        ========================= */

        .date {

            color: #64748b;

            white-space: nowrap;

            font-size: 13px;

        }


        /* =========================
           DELETE BUTTON
        ========================= */

        .delete-btn {

            display: inline-block;

            text-decoration: none;

            background: #fee2e2;

            color: #dc2626;

            border: 1px solid #fecaca;

            padding: 7px 12px;

            border-radius: 6px;

            font-size: 12px;

            font-weight: 600;

            transition: 0.2s;

        }


        .delete-btn:hover {

            background: #dc2626;

            color: white;

        }


        /* =========================
           EMPTY STATE
        ========================= */

        .empty-state {

            text-align: center;

            padding: 60px 20px;

        }


        .empty-icon {

            font-size: 45px;

            margin-bottom: 15px;

        }


        .empty-state h3 {

            font-size: 18px;

            margin-bottom: 8px;

        }


        .empty-state p {

            color: #64748b;

            font-size: 14px;

        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .sidebar {

                width: 210px;

            }

            .main {

                margin-left: 210px;

                width: calc(100% - 210px);

                padding: 20px;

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

                <a href="users.php" ">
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

                <a href="reviews.php" class="active">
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
     MAIN CONTENT
========================= -->

<main class="main">


    <!-- HEADER -->

    <div class="top-header">

        <div class="page-title">

            <h1>Reviews</h1>

            <p>
                Manage customer reviews and ratings
            </p>

        </div>


        <div class="admin-profile">

            <div class="admin-avatar">
                A
            </div>

            <div class="admin-info">

                <strong>Admin</strong>

                <span>
                    Administrator
                </span>

            </div>

        </div>

    </div>


    <!-- SUCCESS MESSAGE -->

    <?php if (
        isset($_GET['success']) &&
        $_GET['success'] === 'deleted'
    ): ?>

        <div class="alert alert-success">

            ✓ Review deleted successfully.

        </div>

    <?php endif; ?>


    <!-- ERROR MESSAGE -->

    <?php if (
        isset($_GET['error']) &&
        $_GET['error'] === 'delete'
    ): ?>

        <div class="alert alert-error">

            ✕ Unable to delete review.

        </div>

    <?php endif; ?>


    <!-- REVIEWS CARD -->

    <section class="content-card">


        <div class="card-header">

            <h2>
                Customer Reviews
            </h2>

            <div class="review-count">

                Total Reviews:
                <?= count($reviews) ?>

            </div>

        </div>


        <?php if (count($reviews) > 0): ?>


            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Customer</th>

                            <th>Service</th>

                            <th>Booking</th>

                            <th>Rating</th>

                            <th>Review</th>

                            <th>Date</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php foreach (
                            $reviews as $review
                        ): ?>


                            <tr>


                                <!-- ID -->

                                <td>

                                    #<?= htmlspecialchars(
                                        $review['id']
                                    ) ?>

                                </td>


                                <!-- CUSTOMER -->

                                <td>

                                    <div class="customer-name">

                                        <?= htmlspecialchars(
                                            $review['customer_name']
                                        ) ?>

                                    </div>

                                    <div class="customer-email">

                                        <?= htmlspecialchars(
                                            $review['customer_email']
                                        ) ?>

                                    </div>

                                </td>


                                <!-- SERVICE -->

                                <td>

                                    <div class="service-name">

                                        <?= htmlspecialchars(
                                            $review['service_name']
                                        ) ?>

                                    </div>

                                </td>


                                <!-- BOOKING -->

                                <td>

                                    <span class="booking-id">

                                        #<?= htmlspecialchars(
                                            $review['booking_id']
                                        ) ?>

                                    </span>

                                </td>


                                <!-- RATING -->

                                <td>

                                    <div class="stars">

                                        <?php

                                        $rating =
                                            (int) $review['rating'];

                                        for (
                                            $i = 1;
                                            $i <= 5;
                                            $i++
                                        ) {

                                            echo
                                                $i <= $rating
                                                ? "★"
                                                : "☆";
                                        }

                                        ?>

                                    </div>

                                    <span class="rating-number">

                                        <?= $rating ?>/5

                                    </span>

                                </td>


                                <!-- REVIEW -->

                                <td>

                                    <?php if (
                                        !empty(
                                            $review['review']
                                        )
                                    ): ?>

                                        <div class="review-text">

                                            <?= nl2br(
                                                htmlspecialchars(
                                                    $review['review']
                                                )
                                            ) ?>

                                        </div>

                                    <?php else: ?>

                                        <span class="no-review">

                                            No review written

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- DATE -->

                                <td>

                                    <span class="date">

                                        <?= htmlspecialchars(
                                            $review['created_at']
                                        ) ?>

                                    </span>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <a
                                        href="reviews.php?delete=<?= $review['id'] ?>"
                                        class="delete-btn"
                                        onclick="return confirm('Are you sure you want to delete this review?');"
                                    >

                                        Delete

                                    </a>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    </tbody>

                </table>

            </div>


        <?php else: ?>


            <div class="empty-state">

                <div class="empty-icon">
                    ⭐
                </div>

                <h3>
                    No Reviews Found
                </h3>

                <p>
                    Customer reviews will appear here
                    after customers submit their ratings.
                </p>

            </div>


        <?php endif; ?>


    </section>


</main>


</body>

</html>