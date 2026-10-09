<?php
require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../includes/db.php";

$message = "";
$messageType = "";

function sanitizeBookingText($value)
{
    if ($value === null) {
        return '';
    }

    $value = (string) $value;
    $value = preg_replace('/<\?(?:php)?[\s\S]*?\?>/i', '', $value);
    $value = preg_replace('/<script[\s\S]*?<\/script>/i', '', $value);
    $value = strip_tags($value);
    $value = preg_replace('/\s+/', ' ', trim($value));

    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/* =========================
   DELETE BOOKING
========================= */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    try {

        // Delete related payment records first
        $paymentStmt = $conn->prepare(
            "DELETE FROM payments WHERE booking_id = :id"
        );
        $paymentStmt->execute([':id' => $id]);

        // Delete related review records
        $reviewStmt = $conn->prepare(
            "DELETE FROM reviews WHERE booking_id = :id"
        );
        $reviewStmt->execute([':id' => $id]);

        // Delete booking
        $stmt = $conn->prepare(
            "DELETE FROM bookings WHERE id = :id"
        );
        $stmt->execute([':id' => $id]);

        $message = "Booking deleted successfully.";
        $messageType = "success";

    } catch (PDOException $e) {

        $message = "Error deleting booking.";
        $messageType = "error";
    }
}


/* =========================
   UPDATE BOOKING STATUS
========================= */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['update_status'])
) {

    $id = (int) $_POST['id'];
    $status = trim($_POST['status'] ?? "");

    $allowedStatuses = [
        "Pending",
        "Confirmed",
        "Completed",
        "Cancelled"
    ];

    if (!in_array($status, $allowedStatuses, true)) {

        $message = "Invalid booking status.";
        $messageType = "error";

    } else {

        try {

            $stmt = $conn->prepare("
                UPDATE bookings
                SET status = :status
                WHERE id = :id
            ");

            $stmt->execute([
                ':status' => $status,
                ':id' => $id
            ]);

            $message = "Booking status updated successfully.";
            $messageType = "success";

        } catch (PDOException $e) {

            $message = "Error updating booking status.";
            $messageType = "error";
        }
    }
}


/* =========================
   GET BOOKINGS
========================= */

$stmt = $conn->query("
    SELECT
        b.id,
        u.name AS customer_name,
        u.email AS customer_email,
        s.name AS service_name,
        c.name AS category_name,
        b.booking_date,
        b.booking_time,
        b.location,
        b.description,
        b.status,
        b.amount,
        b.created_at
    FROM bookings b
    INNER JOIN users u
        ON b.user_id = u.id
    INNER JOIN services s
        ON b.service_id = s.id
    INNER JOIN categories c
        ON s.category_id = c.id
    ORDER BY b.id ASC
");

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Bookings | Home Service</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f8fafc;
            color: #0f172a;
        }

        .layout {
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

        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        .header {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }

        .header h2 {
            font-size: 20px;
        }

        .admin {
            color: #475569;
        }

        .content {
            padding: 30px;
        }

        /* =========================
   MESSAGE
========================= */

        .message {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        /* =========================
   CARD
========================= */

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .card h3 {
            margin-bottom: 20px;
        }

        /* =========================
   TABLE
========================= */

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #f1f5f9;
            color: #334155;
            white-space: nowrap;
        }

        tr:hover {
            background: #f8fafc;
        }

        /* =========================
   STATUS
========================= */

        .status-form {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .status-form select {
            padding: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: white;
        }

        .status-btn {
            border: none;
            padding: 8px 10px;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }

        .status-btn:hover {
            background: #1d4ed8;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-confirmed {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        /* =========================
   DELETE BUTTON
========================= */

        .btn-delete {
            display: inline-block;
            padding: 8px 12px;
            background: #dc2626;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn-delete:hover {
            background: #b91c1c;
        }

        /* =========================
   PRICE
========================= */

        .price {
            font-weight: bold;
            color: #16a34a;
        }

        /* =========================
   DESCRIPTION
========================= */

        .description {
            max-width: 220px;
            white-space: normal;
            color: #475569;
        }

        /* =========================
   RESPONSIVE
========================= */

        @media(max-width: 800px) {

            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                width: calc(100% - 200px);
            }

            .content {
                padding: 20px;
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

    <div class="layout">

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

                <a href="bookings.php" class="active">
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
     MAIN
========================= -->

        <main class="main">

            <header class="header">

                <h2>Manage Bookings</h2>

                <div class="admin">
                    Admin
                </div>

            </header>


            <section class="content">

                <?php if ($message): ?>

                    <div class="message <?= $messageType ?>">
                        <?= htmlspecialchars($message) ?>
                    </div>

                <?php endif; ?>


                <div class="card">

                    <h3>All Bookings</h3>

                    <div class="table-container">

                        <table>

                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Category</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Location</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php if (count($bookings) > 0): ?>

                                    <?php foreach ($bookings as $booking): ?>

                                        <?php

                                        $statusClass = "status-pending";

                                        if ($booking['status'] === "Confirmed") {
                                            $statusClass = "status-confirmed";
                                        }

                                        if ($booking['status'] === "Completed") {
                                            $statusClass = "status-completed";
                                        }

                                        if ($booking['status'] === "Cancelled") {
                                            $statusClass = "status-cancelled";
                                        }

                                        ?>

                                        <tr>

                                            <td>
                                                <?= $booking['id'] ?>
                                            </td>

                                            <td>

                                                <strong>
                                                    <?= htmlspecialchars(
                                                        $booking['customer_name']
                                                    ) ?>
                                                </strong>

                                                <br>

                                                <small>
                                                    <?= htmlspecialchars(
                                                        $booking['customer_email']
                                                    ) ?>
                                                </small>

                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $booking['service_name']
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $booking['category_name']
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $booking['booking_date']
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $booking['booking_time']
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= sanitizeBookingText(
                                                    $booking['location']
                                                ) ?>
                                            </td>

                                            <td class="description">
                                                <?= sanitizeBookingText(
                                                    $booking['description'] ?? ''
                                                ) ?>
                                            </td>

                                            <td class="price">
                                                ₹<?= number_format(
                                                    $booking['amount'],
                                                    2
                                                ) ?>
                                            </td>

                                            <td>

                                                <form method="POST" class="status-form">

                                                    <input type="hidden" name="id" value="<?= $booking['id'] ?>">

                                                    <select name="status">

                                                        <option value="Pending" <?= $booking['status'] === 'Pending'
                                                            ? 'selected'
                                                            : '' ?>>
                                                            Pending
                                                        </option>

                                                        <option value="Confirmed" <?= $booking['status'] === 'Confirmed'
                                                            ? 'selected'
                                                            : '' ?>>
                                                            Confirmed
                                                        </option>

                                                        <option value="Completed" <?= $booking['status'] === 'Completed'
                                                            ? 'selected'
                                                            : '' ?>>
                                                            Completed
                                                        </option>

                                                        <option value="Cancelled" <?= $booking['status'] === 'Cancelled'
                                                            ? 'selected'
                                                            : '' ?>>
                                                            Cancelled
                                                        </option>

                                                    </select>

                                                    <button type="submit" name="update_status" class="status-btn">
                                                        Update
                                                    </button>

                                                </form>

                                            </td>

                                            <td>

                                                <a href="bookings.php?delete=<?= $booking['id'] ?>" class="btn-delete"
                                                    onclick="return confirm('Are you sure you want to delete this booking?');">
                                                    Delete
                                                </a>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>

                                        <td colspan="11">
                                            No bookings found.
                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>