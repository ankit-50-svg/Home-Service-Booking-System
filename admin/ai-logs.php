<?php
require_once "includes/admin-auth.php";
require_once "../includes/db.php";

$message = "";
$error = "";

/* DELETE AI LOG */
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    try {
        $stmt = $conn->prepare("DELETE FROM ai_logs WHERE id = ?");
        $stmt->execute([$id]);

        $message = "AI log deleted successfully.";
    } catch (PDOException $e) {
        $error = "Unable to delete AI log.";
    }
}

/* DELETE ALL LOGS */
if (isset($_GET['delete_all'])) {

    try {
        $conn->exec("DELETE FROM ai_logs");
        $message = "All AI logs deleted successfully.";
    } catch (PDOException $e) {
        $error = "Unable to delete AI logs.";
    }
}

/* GET AI LOGS */
$logs = [];

try {

    $stmt = $conn->query("
        SELECT
            a.id,
            a.user_id,
            a.question,
            a.response,
            a.created_at,
            u.name AS user_name,
            u.email AS user_email
        FROM ai_logs a
        LEFT JOIN users u ON a.user_id = u.id
        ORDER BY a.id ASC
    ");

    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $error = "Unable to load AI logs.";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AI Logs - Admin</title>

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

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.card h3 {
    margin-bottom: 0;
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

/* BUTTON */

.delete-all {
    background: #dc2626;
    color: white;
    text-decoration: none;
    padding: 9px 14px;
    border-radius: 7px;
    font-size: 13px;
}

.delete-all:hover {
    background: #b91c1c;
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
    vertical-align: top;
}

th {
    background: #f1f5f9;
}

.question {
    max-width: 300px;
    white-space: normal;
}

.response {
    max-width: 400px;
    white-space: normal;
}

.user-badge {
    background: #dbeafe;
    color: #1d4ed8;
    padding: 5px 8px;
    border-radius: 6px;
    font-size: 12px;
}

.action {
    text-decoration: none;
    background: #fee2e2;
    color: #dc2626;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 13px;
}

.action:hover {
    background: #fecaca;
}

/* EMPTY */

.empty {
    text-align: center;
    padding: 30px;
    color: #64748b;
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

}

</style>

    <link rel="stylesheet" href="../asstes/css/mobile.css">
    <link rel="stylesheet" href="../asstes/css/admin-mobile.css">
</head>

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

                <a href="ai-logs.php" class="active">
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

        <h2>AI Logs</h2>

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


        <div class="card">

            <div class="card-header">

                <h3>AI Chat History</h3>

                <?php if (count($logs) > 0): ?>

                    <a
                        href="?delete_all=1"
                        class="delete-all"
                        onclick="return confirm('Delete ALL AI logs?')"
                    >
                        Delete All
                    </a>

                <?php endif; ?>

            </div>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Question</th>
                            <th>AI Response</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (count($logs) > 0): ?>

                        <?php foreach ($logs as $log): ?>

                            <tr>

                                <td>
                                    <?= $log['id'] ?>
                                </td>

                                <td>

                                    <?php if ($log['user_name']): ?>

                                        <span class="user-badge">
                                            <?= htmlspecialchars($log['user_name']) ?>
                                        </span>

                                        <br>

                                        <small>
                                            <?= htmlspecialchars($log['user_email']) ?>
                                        </small>

                                    <?php else: ?>

                                        Guest

                                    <?php endif; ?>

                                </td>

                                <td class="question">

                                    <?= nl2br(
                                        htmlspecialchars($log['question'])
                                    ) ?>

                                </td>

                                <td class="response">

                                    <?= nl2br(
                                        htmlspecialchars($log['response'])
                                    ) ?>

                                </td>

                                <td>
                                    <?= htmlspecialchars($log['created_at']) ?>
                                </td>

                                <td>

                                    <a
                                        href="?delete=<?= $log['id'] ?>"
                                        class="action"
                                        onclick="return confirm('Delete this AI log?')"
                                    >
                                        Delete
                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6" class="empty">
                                No AI logs found.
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