<?php

require_once "includes/admin-auth.php";
require_once "../includes/db.php";

$message = "";
$messageType = "";

/* =========================
   ADMIN DATA
========================= */

$adminId = $_SESSION['admin_id'] ?? 0;

$admin = [
    "name" => "",
    "email" => ""
];

try {

    $stmt = $conn->prepare("
        SELECT id, name, email
        FROM admins
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$adminId]);

    $adminData = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($adminData) {
        $admin = $adminData;
    }

} catch (PDOException $e) {

    $message = "Unable to load admin information.";
    $messageType = "error";
}


/* =========================
   UPDATE ADMIN PROFILE
========================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['update_profile'])
) {

    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");

    if ($name === "" || $email === "") {

        $message = "Name and email are required.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } else {

        try {

            /* Check duplicate email */

            $stmt = $conn->prepare("
                SELECT id
                FROM admins
                WHERE email = ?
                AND id != ?
                LIMIT 1
            ");

            $stmt->execute([
                $email,
                $adminId
            ]);

            if ($stmt->fetch()) {

                $message = "This email is already used by another admin.";
                $messageType = "error";

            } else {

                $stmt = $conn->prepare("
                    UPDATE admins
                    SET name = ?, email = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $name,
                    $email,
                    $adminId
                ]);

                $admin['name'] = $name;
                $admin['email'] = $email;

                $_SESSION['admin_name'] = $name;
                $_SESSION['admin_email'] = $email;

                $message = "Profile updated successfully.";
                $messageType = "success";
            }

        } catch (PDOException $e) {

            $message = "Unable to update profile.";
            $messageType = "error";
        }
    }
}


/* =========================
   CHANGE PASSWORD
========================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['change_password'])
) {

    $currentPassword =
        $_POST['current_password'] ?? "";

    $newPassword =
        $_POST['new_password'] ?? "";

    $confirmPassword =
        $_POST['confirm_password'] ?? "";


    if (
        $currentPassword === "" ||
        $newPassword === "" ||
        $confirmPassword === ""
    ) {

        $message =
            "All password fields are required.";

        $messageType = "error";

    } elseif (
        strlen($newPassword) < 6
    ) {

        $message =
            "New password must be at least 6 characters.";

        $messageType = "error";

    } elseif (
        $newPassword !== $confirmPassword
    ) {

        $message =
            "New password and confirm password do not match.";

        $messageType = "error";

    } else {

        try {

            $stmt = $conn->prepare("
                SELECT password
                FROM admins
                WHERE id = ?
                LIMIT 1
            ");

            $stmt->execute([$adminId]);

            $adminPassword =
                $stmt->fetchColumn();


            if (
                !$adminPassword ||
                !password_verify(
                    $currentPassword,
                    $adminPassword
                )
            ) {

                $message =
                    "Current password is incorrect.";

                $messageType = "error";

            } else {

                $hashedPassword =
                    password_hash(
                        $newPassword,
                        PASSWORD_DEFAULT
                    );

                $stmt = $conn->prepare("
                    UPDATE admins
                    SET password = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $hashedPassword,
                    $adminId
                ]);

                $message =
                    "Password changed successfully.";

                $messageType = "success";
            }

        } catch (PDOException $e) {

            $message =
                "Unable to change password.";

            $messageType = "error";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
    Settings | Home Service Booking System
</title>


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
   MAIN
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
   MESSAGE
========================= */

.message {

    padding: 13px 16px;

    border-radius: 8px;

    margin-bottom: 20px;

    font-size: 14px;
}


.message.success {

    background: #dcfce7;

    color: #166534;

    border: 1px solid #bbf7d0;
}


.message.error {

    background: #fee2e2;

    color: #991b1b;

    border: 1px solid #fecaca;
}


/* =========================
   SETTINGS GRID
========================= */

.settings-grid {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 20px;
}


/* =========================
   CARD
========================= */

.settings-card {

    background: white;

    border-radius: 12px;

    padding: 24px;

    box-shadow:
        0 2px 10px rgba(15, 23, 42, 0.05);
}


.settings-card.full {

    grid-column: 1 / -1;
}


.card-title {

    margin-bottom: 20px;

    padding-bottom: 15px;

    border-bottom:
        1px solid #e2e8f0;
}


.card-title h2 {

    font-size: 18px;

    margin-bottom: 5px;
}


.card-title p {

    color: #64748b;

    font-size: 13px;
}


/* =========================
   FORM
========================= */

.form-group {

    margin-bottom: 18px;
}


.form-group label {

    display: block;

    margin-bottom: 7px;

    font-size: 13px;

    font-weight: 600;

    color: #334155;
}


.form-group input {

    width: 100%;

    padding: 11px 13px;

    border: 1px solid #cbd5e1;

    border-radius: 7px;

    outline: none;

    font-size: 14px;

    transition: 0.2s;
}


.form-group input:focus {

    border-color: #2563eb;

    box-shadow:
        0 0 0 3px rgba(37, 99, 235, 0.1);
}


.form-group small {

    display: block;

    margin-top: 6px;

    color: #94a3b8;

    font-size: 11px;
}


/* =========================
   BUTTON
========================= */

.btn {

    border: none;

    padding: 11px 18px;

    border-radius: 7px;

    font-size: 13px;

    font-weight: 600;

    cursor: pointer;

    transition: 0.2s;
}


.btn-primary {

    background: #2563eb;

    color: white;
}


.btn-primary:hover {

    background: #1d4ed8;
}


/* =========================
   WEBSITE INFO
========================= */

.info-row {

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 15px 0;

    border-bottom:
        1px solid #f1f5f9;
}


.info-row:last-child {

    border-bottom: none;
}


.info-label {

    font-size: 13px;

    color: #64748b;
}


.info-value {

    font-size: 14px;

    font-weight: 600;

    color: #334155;
}


/* =========================
   RESPONSIVE
========================= */

@media (max-width: 850px) {

    .settings-grid {

        grid-template-columns: 1fr;
    }

    .settings-card.full {

        grid-column: auto;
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

                <a href="settings.php" class="active">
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


    <!-- HEADER -->

    <div class="top-header">


        <div class="page-title">

            <h1>
                Settings
            </h1>

            <p>
                Manage your admin account settings
            </p>

        </div>


        <div class="admin-profile">


            <div class="admin-avatar">
                A
            </div>


            <div class="admin-info">

                <strong>
                    <?= htmlspecialchars(
                        $admin['name'] ?: 'Admin'
                    ) ?>
                </strong>

                <span>
                    Administrator
                </span>

            </div>


        </div>


    </div>


    <!-- MESSAGE -->

    <?php if ($message !== ""): ?>

        <div class="message <?= $messageType ?>">

            <?= htmlspecialchars($message) ?>

        </div>

    <?php endif; ?>


    <!-- SETTINGS -->

    <div class="settings-grid">


        <!-- =========================
             PROFILE
        ========================== -->

        <div class="settings-card">


            <div class="card-title">

                <h2>
                    👤 Admin Profile
                </h2>

                <p>
                    Update your administrator information.
                </p>

            </div>


            <form method="POST">


                <div class="form-group">

                    <label>
                        Admin Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="<?= htmlspecialchars(
                            $admin['name']
                        ) ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars(
                            $admin['email']
                        ) ?>"
                        required
                    >

                </div>


                <button
                    type="submit"
                    name="update_profile"
                    class="btn btn-primary"
                >
                    Save Profile
                </button>


            </form>


        </div>


        <!-- =========================
             PASSWORD
        ========================== -->

        <div class="settings-card">


            <div class="card-title">

                <h2>
                    🔐 Change Password
                </h2>

                <p>
                    Update your admin account password.
                </p>

            </div>


            <form method="POST">


                <div class="form-group">

                    <label>
                        Current Password
                    </label>

                    <input
                        type="password"
                        name="current_password"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        New Password
                    </label>

                    <input
                        type="password"
                        name="new_password"
                        minlength="6"
                        required
                    >

                    <small>
                        Minimum 6 characters.
                    </small>

                </div>


                <div class="form-group">

                    <label>
                        Confirm New Password
                    </label>

                    <input
                        type="password"
                        name="confirm_password"
                        minlength="6"
                        required
                    >

                </div>


                <button
                    type="submit"
                    name="change_password"
                    class="btn btn-primary"
                >
                    Change Password
                </button>


            </form>


        </div>


        <!-- =========================
             WEBSITE INFORMATION
        ========================== -->

        <div class="settings-card full">


            <div class="card-title">

                <h2>
                    🌐 Website Information
                </h2>

                <p>
                    Current Home Service Booking System information.
                </p>

            </div>


            <div class="info-row">

                <span class="info-label">
                    Website Name
                </span>

                <span class="info-value">
                    Home Service Booking System
                </span>

            </div>


            <div class="info-row">

                <span class="info-label">
                    Database
                </span>

                <span class="info-value">
                    home_service
                </span>

            </div>


            <div class="info-row">

                <span class="info-label">
                    System
                </span>

                <span class="info-value">
                    PHP + MySQL
                </span>

            </div>


            <div class="info-row">

                <span class="info-label">
                    Admin Panel
                </span>

                <span class="info-value">
                    Active
                </span>

            </div>


        </div>


    </div>


</main>


</body>

</html>