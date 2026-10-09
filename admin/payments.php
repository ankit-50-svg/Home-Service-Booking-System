<?php
require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../includes/db.php";

$message = "";
$messageType = "";

/* =========================
   DELETE PAYMENT
========================= */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    try {

        $stmt = $conn->prepare(
            "DELETE FROM payments WHERE id = :id"
        );

        $stmt->execute([
            ':id' => $id
        ]);

        $message = "Payment deleted successfully.";
        $messageType = "success";

    } catch (PDOException $e) {

        $message = "Error deleting payment.";
        $messageType = "error";
    }
}


/* =========================
   UPDATE PAYMENT STATUS
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['update_status'])) {

    $id = (int) $_POST['id'];
    $status = trim($_POST['status'] ?? "");

    $allowedStatuses = [
        "Pending",
        "Paid",
        "Failed",
        "Refunded"
    ];

    if (!in_array($status, $allowedStatuses, true)) {

        $message = "Invalid payment status.";
        $messageType = "error";

    } else {

        try {

            $stmt = $conn->prepare("
                UPDATE payments
                SET status = :status
                WHERE id = :id
            ");

            $stmt->execute([
                ':status' => $status,
                ':id' => $id
            ]);

            $message = "Payment status updated successfully.";
            $messageType = "success";

        } catch (PDOException $e) {

            $message = "Error updating payment status.";
            $messageType = "error";
        }
    }
}


/* =========================
   GET PAYMENTS
========================= */

$stmt = $conn->query("
    SELECT
        p.id,
        p.booking_id,
        p.payment_method,
        p.amount,
        p.status,
        p.transaction_id,
        p.created_at,

        b.booking_date,
        b.booking_time,

        u.name AS customer_name,
        u.email AS customer_email,

        s.name AS service_name

    FROM payments p

    INNER JOIN bookings b
        ON p.booking_id = b.id

    INNER JOIN users u
        ON b.user_id = u.id

    INNER JOIN services s
        ON b.service_id = s.id

    ORDER BY p.id ASC
");

$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Manage Payments | Home Service</title>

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

    box-shadow:
        0 2px 10px rgba(0,0,0,0.05);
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

    border-bottom:
        1px solid #e2e8f0;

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
   CUSTOMER
========================= */

.customer-name {
    font-weight: bold;
}

.customer-email {
    color: #64748b;
    font-size: 12px;
}


/* =========================
   PRICE
========================= */

.price {
    font-weight: bold;
    color: #16a34a;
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

    border:
        1px solid #cbd5e1;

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


/* =========================
   DELETE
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
   TRANSACTION
========================= */

.transaction {
    font-family: monospace;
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

                <a href="payments.php" class="active">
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

    <h2>
        Manage Payments
    </h2>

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

    <h3>
        All Payments
    </h3>


    <div class="table-container">

    <table>

    <thead>

    <tr>

        <th>ID</th>

        <th>Booking ID</th>

        <th>Customer</th>

        <th>Service</th>

        <th>Booking Date</th>

        <th>Payment Method</th>

        <th>Amount</th>

        <th>Transaction ID</th>

        <th>Status</th>

        <th>Created At</th>

        <th>Action</th>

    </tr>

    </thead>


    <tbody>


    <?php if (count($payments) > 0): ?>


        <?php foreach ($payments as $payment): ?>


        <tr>


            <td>
                <?= $payment['id'] ?>
            </td>


            <td>
                #<?= $payment['booking_id'] ?>
            </td>


            <td>

                <div class="customer-name">

                    <?= htmlspecialchars(
                        $payment['customer_name']
                    ) ?>

                </div>

                <div class="customer-email">

                    <?= htmlspecialchars(
                        $payment['customer_email']
                    ) ?>

                </div>

            </td>


            <td>

                <?= htmlspecialchars(
                    $payment['service_name']
                ) ?>

            </td>


            <td>

                <?= htmlspecialchars(
                    $payment['booking_date']
                ) ?>

                <br>

                <small>

                    <?= htmlspecialchars(
                        $payment['booking_time']
                    ) ?>

                </small>

            </td>


            <td>

                <?= htmlspecialchars(
                    $payment['payment_method']
                ) ?>

            </td>


            <td class="price">

                ₹<?= number_format(
                    $payment['amount'],
                    2
                ) ?>

            </td>


            <td class="transaction">

                <?= htmlspecialchars(
                    $payment['transaction_id']
                ) ?>

            </td>


            <td>


                <form
                    method="POST"
                    class="status-form"
                >

                    <input
                        type="hidden"
                        name="id"
                        value="<?= $payment['id'] ?>"
                    >


                    <select name="status">

                        <option
                            value="Pending"
                            <?= $payment['status'] === 'Pending'
                                ? 'selected'
                                : '' ?>
                        >
                            Pending
                        </option>


                        <option
                            value="Paid"
                            <?= $payment['status'] === 'Paid'
                                ? 'selected'
                                : '' ?>
                        >
                            Paid
                        </option>


                        <option
                            value="Failed"
                            <?= $payment['status'] === 'Failed'
                                ? 'selected'
                                : '' ?>
                        >
                            Failed
                        </option>


                        <option
                            value="Refunded"
                            <?= $payment['status'] === 'Refunded'
                                ? 'selected'
                                : '' ?>
                        >
                            Refunded
                        </option>

                    </select>


                    <button
                        type="submit"
                        name="update_status"
                        class="status-btn"
                    >
                        Update
                    </button>

                </form>


            </td>


            <td>

                <?= htmlspecialchars(
                    $payment['created_at']
                ) ?>

            </td>


            <td>

                <a
                    href="payments.php?delete=<?= $payment['id'] ?>"
                    class="btn-delete"

                    onclick="return confirm(
                        'Are you sure you want to delete this payment?'
                    );"
                >
                    Delete
                </a>

            </td>


        </tr>


        <?php endforeach; ?>


    <?php else: ?>


        <tr>

            <td colspan="11">

                No payments found.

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