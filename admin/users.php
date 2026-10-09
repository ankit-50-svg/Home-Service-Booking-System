<?php

require_once "includes/admin-auth.php";
require_once "../includes/db.php";

$message = "";
$messageType = "";

/*
|--------------------------------------------------------------------------
| DELETE USER
|--------------------------------------------------------------------------
*/

if (isset($_GET["delete"])) {

    $userId = (int) $_GET["delete"];

    try {

        // Check whether user has bookings
        $check = $conn->prepare("
            SELECT COUNT(*)
            FROM bookings
            WHERE user_id = :user_id
        ");

        $check->execute([
            ":user_id" => $userId
        ]);

        $bookingCount = $check->fetchColumn();

        if ($bookingCount > 0) {

            $message = "This user cannot be deleted because booking records exist.";
            $messageType = "error";

        } else {

            $stmt = $conn->prepare("
                DELETE FROM users
                WHERE id = :id
            ");

            $stmt->execute([
                ":id" => $userId
            ]);

            if ($stmt->rowCount() > 0) {

                $message = "User deleted successfully.";
                $messageType = "success";

            } else {

                $message = "User not found.";
                $messageType = "error";
            }
        }

    } catch (PDOException $e) {

        $message = "Unable to delete user.";
        $messageType = "error";
    }
}


/*
|--------------------------------------------------------------------------
| UPDATE USER
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_user"])) {

    $userId = (int) ($_POST["user_id"] ?? 0);

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $state = trim($_POST["state"] ?? "");
    $pincode = trim($_POST["pincode"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if (
        $userId <= 0 ||
        $name === "" ||
        $email === ""
    ) {

        $message = "Name and email are required.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } else {

        try {

            // Check duplicate email
            $check = $conn->prepare("
                SELECT id
                FROM users
                WHERE email = :email
                AND id != :id
                LIMIT 1
            ");

            $check->execute([
                ":email" => $email,
                ":id" => $userId
            ]);

            if ($check->fetch()) {

                $message = "This email is already used by another user.";
                $messageType = "error";

            } else {

                $stmt = $conn->prepare("
                    UPDATE users
                    SET
                        name = :name,
                        email = :email,
                        phone = :phone,
                        address = :address,
                        city = :city,
                        state = :state,
                        pincode = :pincode
                    WHERE id = :id
                ");

                $stmt->execute([
                    ":name" => $name,
                    ":email" => $email,
                    ":phone" => $phone,
                    ":address" => $address,
                    ":city" => $city,
                    ":state" => $state,
                    ":pincode" => $pincode,
                    ":id" => $userId
                ]);

                $message = "User updated successfully.";
                $messageType = "success";
            }

        } catch (PDOException $e) {

            $message = "Unable to update user.";
            $messageType = "error";
        }
    }
}


/*
|--------------------------------------------------------------------------
| GET USERS
|--------------------------------------------------------------------------
*/

$users = [];

try {

    $stmt = $conn->query("
        SELECT
            id,
            name,
            email,
            phone,
            address,
            city,
            state,
            pincode,
            created_at
        FROM users
        ORDER BY created_at DESC
    ");

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $users = [];

}


/*
|--------------------------------------------------------------------------
| EDIT USER
|--------------------------------------------------------------------------
*/

$editUser = null;

if (isset($_GET["edit"])) {

    $editId = (int) $_GET["edit"];

    try {

        $stmt = $conn->prepare("
            SELECT
                id,
                name,
                email,
                phone,
                address,
                city,
                state,
                pincode
            FROM users
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute([
            ":id" => $editId
        ]);

        $editUser = $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {

        $editUser = null;
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users | Home Service Admin</title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
            margin-left: 225px;
            min-height: 100vh;
        }


        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .topbar h1 {
            font-size: 22px;
        }

        .topbar p {
            font-size: 11px;
            color: #64748b;
            margin-top: 3px;
        }

        .admin-top {
            width: 36px;
            height: 36px;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }


        .content {
            padding: 28px;
        }


        /* MESSAGE */

        .message {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }


        /* CARD */

        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .card-header h2 {
            font-size: 18px;
        }

        .count {
            color: #64748b;
            font-size: 12px;
        }


        /* TABLE */

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th {
            background: #f1f5f9;
            padding: 13px;
            text-align: left;
            font-size: 12px;
            color: #475569;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        tr:hover {
            background: #f8fafc;
        }


        .user-name {
            font-weight: 600;
        }

        .email {
            color: #64748b;
        }


        /* BUTTONS */

        .btn {
            border: none;
            border-radius: 7px;
            padding: 7px 11px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            display: inline-block;
        }

        .edit-btn {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .delete-btn {
            background: #fee2e2;
            color: #dc2626;
            margin-left: 5px;
        }

        .edit-btn:hover {
            background: #bfdbfe;
        }

        .delete-btn:hover {
            background: #fecaca;
        }


        /* EDIT FORM */

        .edit-card {
            margin-bottom: 22px;
            border: 1px solid #bfdbfe;
        }

        .edit-card h2 {
            margin-bottom: 20px;
            font-size: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
            color: #475569;
        }

        .form-group input,
        .form-group textarea {
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 13px;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #2563eb;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }

        .update-btn {
            background: #2563eb;
            color: white;
            padding: 10px 18px;
        }

        .cancel-btn {
            background: #e2e8f0;
            color: #334155;
            padding: 10px 18px;
        }

        .update-btn:hover {
            background: #1d4ed8;
        }


        .empty {
            text-align: center;
            padding: 45px;
            color: #64748b;
        }


        @media (max-width: 900px) {

            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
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

        <a href="users.php" class="active">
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

<main class="main">


    <!-- TOPBAR -->

    <header class="topbar">

        <div>

            <h1>
                Manage Users
            </h1>

            <p>
                Home Service Booking Management
            </p>

        </div>


        <div class="admin-top">
            A
        </div>

    </header>


    <!-- CONTENT -->

    <section class="content">


        <!-- MESSAGE -->

        <?php if ($message !== ""): ?>

            <div class="message <?= $messageType ?>">

                <?= htmlspecialchars($message) ?>

            </div>

        <?php endif; ?>


        <!-- EDIT FORM -->

        <?php if ($editUser): ?>

            <div class="card edit-card">

                <h2>
                    ✏️ Edit User
                </h2>


                <form method="POST" action="users.php">

                    <input
                        type="hidden"
                        name="user_id"
                        value="<?= htmlspecialchars($editUser['id']) ?>"
                    >


                    <div class="form-grid">


                        <div class="form-group">

                            <label>
                                Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="<?= htmlspecialchars($editUser['name']) ?>"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="<?= htmlspecialchars($editUser['email']) ?>"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Phone
                            </label>

                            <input
                                type="text"
                                name="phone"
                                value="<?= htmlspecialchars($editUser['phone'] ?? '') ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                City
                            </label>

                            <input
                                type="text"
                                name="city"
                                value="<?= htmlspecialchars($editUser['city'] ?? '') ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                State
                            </label>

                            <input
                                type="text"
                                name="state"
                                value="<?= htmlspecialchars($editUser['state'] ?? '') ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Pincode
                            </label>

                            <input
                                type="text"
                                name="pincode"
                                value="<?= htmlspecialchars($editUser['pincode'] ?? '') ?>"
                            >

                        </div>


                        <div class="form-group full">

                            <label>
                                Address
                            </label>

                            <textarea name="address"><?= htmlspecialchars($editUser['address'] ?? '') ?></textarea>

                        </div>


                    </div>


                    <div class="form-actions">

                        <button
                            type="submit"
                            name="update_user"
                            class="btn update-btn"
                        >
                            🔄 Update User
                        </button>


                        <a
                            href="users.php"
                            class="btn cancel-btn"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        <?php endif; ?>


        <!-- USERS TABLE -->

        <div class="card">


            <div class="card-header">

                <h2>
                    Registered Customers
                </h2>

                <span class="count">
                    Total Users: <?= count($users) ?>
                </span>

            </div>


            <?php if (!empty($users)): ?>


                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Registered</th>
                                <th>Actions</th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach ($users as $user): ?>

                                <tr>


                                    <td>
                                        #<?= htmlspecialchars($user['id']) ?>
                                    </td>


                                    <td class="user-name">
                                        <?= htmlspecialchars($user['name']) ?>
                                    </td>


                                    <td class="email">
                                        <?= htmlspecialchars($user['email']) ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars($user['phone'] ?? '-') ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars($user['city'] ?? '-') ?>
                                    </td>


                                    <td>
                                        <?= htmlspecialchars($user['state'] ?? '-') ?>
                                    </td>


                                    <td>
                                        <?= date(
                                            'd M Y',
                                            strtotime($user['created_at'])
                                        ) ?>
                                    </td>


                                    <td>

                                        <a
                                            href="users.php?edit=<?= $user['id'] ?>"
                                            class="btn edit-btn"
                                        >
                                            ✏️ Edit
                                        </a>


                                        <a
                                            href="users.php?delete=<?= $user['id'] ?>"
                                            class="btn delete-btn"
                                            onclick="return confirm('Are you sure you want to delete this user?');"
                                        >
                                            🗑️ Delete
                                        </a>

                                    </td>


                                </tr>

                            <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>


            <?php else: ?>


                <div class="empty">

                    <h3>
                        No Users Found
                    </h3>

                    <p>
                        No registered customers are available.
                    </p>

                </div>


            <?php endif; ?>


        </div>


    </section>


</main>


</body>

</html>