<?php
require_once "includes/admin-auth.php";
require_once "../includes/db.php";

$message = "";
$error = "";

/* DELETE */
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    try {
        $stmt = $conn->prepare("DELETE FROM notifications WHERE id = ?");
        $stmt->execute([$id]);

        $message = "Notification deleted successfully.";
    } catch (PDOException $e) {
        $error = "Unable to delete notification.";
    }
}

/* ADD */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_notification'])) {

    $user_id = !empty($_POST['user_id']) ? (int)$_POST['user_id'] : null;
    $title = trim($_POST['title']);
    $notification_message = trim($_POST['message']);
    $type = trim($_POST['type']);

    if ($title === "" || $notification_message === "") {

        $error = "Title and message are required.";

    } else {

        try {
            $stmt = $conn->prepare("
                INSERT INTO notifications
                (user_id, title, message, type)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $user_id,
                $title,
                $notification_message,
                $type
            ]);

            $message = "Notification added successfully.";

        } catch (PDOException $e) {
            $error = "Unable to add notification.";
        }
    }
}

/* MARK AS READ */
if (isset($_GET['read'])) {

    $id = (int)$_GET['read'];

    try {
        $stmt = $conn->prepare("
            UPDATE notifications
            SET is_read = 1
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        $message = "Notification marked as read.";

    } catch (PDOException $e) {
        $error = "Unable to update notification.";
    }
}

/* USERS */
$users = $conn->query("
    SELECT id, name, email
    FROM users
    ORDER BY id ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* NOTIFICATIONS */
$notifications = $conn->query("
    SELECT
        n.id,
        n.user_id,
        n.title,
        n.message,
        n.type,
        n.is_read,
        n.created_at,
        u.name AS user_name
    FROM notifications n
    LEFT JOIN users u ON n.user_id = u.id
    ORDER BY n.id ASC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Notifications - Admin</title>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: #f8fafc;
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
/* MAIN */

.main {
    margin-left: 250px;
    width: calc(100% - 250px);
    min-height: 100vh;
}

/* HEADER */

.header {
    height: 70px;
    background: white;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
}

.header h2 {
    font-size: 22px;
}

.admin {
    font-weight: bold;
}

/* CONTENT */

.content {
    padding: 30px;
}

.card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.card h3 {
    margin-bottom: 20px;
}

/* FORM */

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full {
    grid-column: 1 / -1;
}

label {
    margin-bottom: 7px;
    font-weight: bold;
}

input,
select,
textarea {
    padding: 11px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font-size: 14px;
}

textarea {
    min-height: 100px;
    resize: vertical;
}

.btn {
    border: none;
    padding: 11px 18px;
    border-radius: 7px;
    cursor: pointer;
    font-weight: bold;
}

.btn-primary {
    background: #2563eb;
    color: white;
}

.btn-primary:hover {
    background: #1d4ed8;
}

/* ALERT */

.success {
    background: #dcfce7;
    color: #166534;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 20px;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 20px;
}

/* TABLE */

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th,
td {
    padding: 13px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
}

th {
    background: #f1f5f9;
}

.badge {
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.read {
    background: #dcfce7;
    color: #166534;
}

.unread {
    background: #fef3c7;
    color: #92400e;
}

.action {
    text-decoration: none;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 13px;
    margin-right: 4px;
}

.mark {
    background: #dbeafe;
    color: #1d4ed8;
}

.delete {
    background: #fee2e2;
    color: #dc2626;
}

/* RESPONSIVE */

@media (max-width: 800px) {

    .sidebar {
        width: 200px;
    }

    .main {
        margin-left: 200px;
        width: calc(100% - 200px);
    }

    .form-grid {
        grid-template-columns: 1fr;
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

<!-- SIDEBAR -->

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

                <a href="reports.php">
                    ▤ &nbsp; Reports
                </a>

                <a href="login-activity.php">
                    ◷ &nbsp; Login Activity
                </a>
                
                <a href="notifications.php" class="active">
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

<!-- MAIN -->

<div class="main">

    <div class="header">

        <h2>Notifications</h2>

        <div class="admin">
            Admin
        </div>

    </div>


    <div class="content">

        <?php if ($message): ?>

            <div class="success">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>


        <?php if ($error): ?>

            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>


        <!-- ADD NOTIFICATION -->

        <div class="card">

            <h3>Send Notification</h3>

            <form method="POST">

                <div class="form-grid">

                    <div class="form-group">

                        <label>User</label>

                        <select name="user_id">

                            <option value="">All Users</option>

                            <?php foreach ($users as $user): ?>

                                <option value="<?= $user['id'] ?>">

                                    <?= htmlspecialchars($user['name']) ?>
                                    -
                                    <?= htmlspecialchars($user['email']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <div class="form-group">

                        <label>Type</label>

                        <select name="type">

                            <option value="general">General</option>
                            <option value="booking">Booking</option>
                            <option value="payment">Payment</option>
                            <option value="service">Service</option>

                        </select>

                    </div>


                    <div class="form-group full">

                        <label>Title</label>

                        <input
                            type="text"
                            name="title"
                            placeholder="Enter notification title"
                            required
                        >

                    </div>


                    <div class="form-group full">

                        <label>Message</label>

                        <textarea
                            name="message"
                            placeholder="Enter notification message"
                            required
                        ></textarea>

                    </div>


                    <div>

                        <button
                            type="submit"
                            name="add_notification"
                            class="btn btn-primary"
                        >
                            Send Notification
                        </button>

                    </div>

                </div>

            </form>

        </div>


        <!-- NOTIFICATION LIST -->

        <div class="card">

            <h3>All Notifications</h3>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>User</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if (count($notifications) > 0): ?>

                        <?php foreach ($notifications as $notification): ?>

                            <tr>

                                <td>
                                    <?= $notification['id'] ?>
                                </td>

                                <td>

                                    <?=
                                    $notification['user_name']
                                    ? htmlspecialchars($notification['user_name'])
                                    : "All Users"
                                    ?>

                                </td>

                                <td>

                                    <strong>
                                        <?= htmlspecialchars($notification['title']) ?>
                                    </strong>

                                    <br>

                                    <small>
                                        <?= htmlspecialchars($notification['message']) ?>
                                    </small>

                                </td>

                                <td>
                                    <?= htmlspecialchars($notification['type']) ?>
                                </td>

                                <td>

                                    <?php if ($notification['is_read']): ?>

                                        <span class="badge read">
                                            Read
                                        </span>

                                    <?php else: ?>

                                        <span class="badge unread">
                                            Unread
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?= htmlspecialchars($notification['created_at']) ?>
                                </td>

                                <td>

                                    <?php if (!$notification['is_read']): ?>

                                        <a
                                            class="action mark"
                                            href="?read=<?= $notification['id'] ?>"
                                        >
                                            Mark Read
                                        </a>

                                    <?php endif; ?>


                                    <a
                                        class="action delete"
                                        href="?delete=<?= $notification['id'] ?>"
                                        onclick="return confirm('Delete this notification?')"
                                    >
                                        Delete
                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="7" style="text-align:center;">
                                No notifications found.
                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>