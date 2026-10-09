```php
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'Customer';
$user_email = $_SESSION['user_email'] ?? 'customer@example.com';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Settings - HomeService</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

          <link rel="stylesheet" href="../asstes/css/dark-mode.css">
    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            transition: background 0.3s, color 0.3s;
        }

        /* Sidebar */

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #0f172a;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 15px;
            color: white;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px 30px;
            font-size: 21px;
            font-weight: bold;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: #2563eb;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 12px;
            margin: 10px 12px;
            text-transform: uppercase;
        }

        .nav-link {
            color: #cbd5e1;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 13px;
            text-decoration: none;
            transition: 0.3s;
        }

        .nav-link i {
            width: 20px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #2563eb;
            color: white;
        }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 15px;
            right: 15px;
        }

        /* Main */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* Topbar */

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            transition: background 0.3s, border-color 0.3s;
        }

        .topbar h4 {
            margin: 0;
            font-weight: 600;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Content */

        .content {
            padding: 30px;
            max-width: 1000px;
        }

        .page-title {
            font-weight: 700;
            margin-bottom: 7px;
        }

        .page-subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        /* Settings Card */

        .settings-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            margin-bottom: 20px;
            overflow: hidden;
            transition: background 0.3s, border-color 0.3s;
        }

        .settings-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e2e8f0;
        }

        .settings-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .settings-header p {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        .settings-body {
            padding: 20px 25px;
        }

        /* Setting Row */

        .setting-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 16px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .setting-row:last-child {
            border-bottom: none;
        }

        .setting-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .setting-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .setting-title {
            font-weight: 600;
            margin-bottom: 3px;
        }

        .setting-description {
            color: #64748b;
            font-size: 13px;
        }

        /* Toggle */

        .switch {
            position: relative;
            width: 48px;
            height: 26px;
            flex-shrink: 0;
        }

        .switch input {
            display: none;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background: #cbd5e1;
            border-radius: 30px;
            transition: 0.3s;
        }

        .slider:before {
            content: "";
            position: absolute;
            height: 20px;
            width: 20px;
            left: 3px;
            top: 3px;
            background: white;
            border-radius: 50%;
            transition: 0.3s;
        }

        input:checked + .slider {
            background: #2563eb;
        }

        input:checked + .slider:before {
            transform: translateX(22px);
        }

        /* Buttons */

        .save-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 11px 25px;
            border-radius: 9px;
            font-weight: 600;
            cursor: pointer;
        }

        .save-btn:hover {
            background: #1d4ed8;
        }

        .danger-btn {
            background: #fee2e2;
            color: #b91c1c;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .danger-btn:hover {
            background: #fecaca;
        }

        /* Dark Mode */

        body.dark-mode {
            background: #111827;
            color: #f8fafc;
        }

        body.dark-mode .topbar,
        body.dark-mode .settings-card {
            background: #1f2937;
            border-color: #374151;
        }

        body.dark-mode .settings-header,
        body.dark-mode .setting-row {
            border-color: #374151;
        }

        body.dark-mode .page-subtitle,
        body.dark-mode .settings-header p,
        body.dark-mode .setting-description {
            color: #9ca3af;
        }

        body.dark-mode .user-icon {
            background: #374151;
            color: #60a5fa;
        }

        body.dark-mode .setting-icon {
            background: #374151;
            color: #60a5fa;
        }

        /* Mobile */

        @media (max-width: 768px) {

            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .logo span,
            .menu-title,
            .nav-link span {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }

            .nav-link i {
                width: auto;
            }

            .main {
                margin-left: 70px;
            }

            .content {
                padding: 20px;
            }

        }

        @media (max-width: 500px) {

            .setting-row {
                align-items: flex-start;
            }

            .setting-info {
                align-items: flex-start;
            }

        }

    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
    <link rel="stylesheet" href="../asstes/css/customer-mobile.css">

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <div class="logo">
        <div class="logo-icon">
            <i class="fa-solid fa-house"></i>
        </div>
        <span>HomeService</span>
    </div>

    <div class="menu-title">Menu</div>

    <a href="dashboard.php" class="nav-link">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="servicec.php" class="nav-link">
        <i class="fa-solid fa-screwdriver-wrench"></i>
        <span>Services</span>
    </a>

    <a href="bookings.php" class="nav-link">
        <i class="fa-solid fa-calendar-check"></i>
        <span>My Booking</span>
    </a>

    <a href="profile.php" class="nav-link">
        <i class="fa-solid fa-user"></i>
        <span>Profile</span>
    </a>

    <a href="settings.php" class="nav-link active">
        <i class="fa-solid fa-gear"></i>
        <span>Settings</span>
    </a>

    <a href="help.php" class="nav-link">
        <i class="fa-solid fa-circle-question"></i>
        <span>Help & Support</span>
    </a>

    <div class="logout">
        <a href="logout.php" class="nav-link">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>
    </div>

</div>


<!-- Main -->

<div class="main">

    <!-- Topbar -->

    <div class="topbar">

        <h4>Settings</h4>

        <div class="user-box">

            <span>
                <?php echo htmlspecialchars($user_name); ?>
            </span>

            <div class="user-icon">
                <i class="fa-solid fa-user"></i>
            </div>

        </div>

    </div>


    <!-- Content -->

    <div class="content">

        <h2 class="page-title">
            Settings
        </h2>

        <p class="page-subtitle">
            Manage your account preferences and notifications.
        </p>


        <!-- General Settings -->

        <div class="settings-card">

            <div class="settings-header">

                <h5>
                    General Settings
                </h5>

                <p>
                    Customize your HomeService experience.
                </p>

            </div>


            <div class="settings-body">

                <!-- Dark Mode -->

                <div class="setting-row">

                    <div class="setting-info">

                        <div class="setting-icon">
                            <i class="fa-solid fa-moon"></i>
                        </div>

                        <div>

                            <div class="setting-title">
                                Dark Mode
                            </div>

                            <div class="setting-description">
                                Use dark appearance across the website.
                            </div>

                        </div>

                    </div>


                    <label class="switch">

                        <input type="checkbox" id="darkMode">

                        <span class="slider"></span>

                    </label>

                </div>


                <!-- Email Notification -->

                <div class="setting-row">

                    <div class="setting-info">

                        <div class="setting-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>

                        <div>

                            <div class="setting-title">
                                Email Notifications
                            </div>

                            <div class="setting-description">
                                Receive booking updates by email.
                            </div>

                        </div>

                    </div>


                    <label class="switch">

                        <input type="checkbox" checked>

                        <span class="slider"></span>

                    </label>

                </div>


                <!-- Booking Notification -->

                <div class="setting-row">

                    <div class="setting-info">

                        <div class="setting-icon">
                            <i class="fa-solid fa-bell"></i>
                        </div>

                        <div>

                            <div class="setting-title">
                                Booking Notifications
                            </div>

                            <div class="setting-description">
                                Get notifications about your bookings.
                            </div>

                        </div>

                    </div>


                    <label class="switch">

                        <input type="checkbox" checked>

                        <span class="slider"></span>

                    </label>

                </div>

            </div>

        </div>


        <!-- Privacy -->

        <div class="settings-card">

            <div class="settings-header">

                <h5>
                    Privacy & Security
                </h5>

                <p>
                    Manage your account security and privacy.
                </p>

            </div>


            <div class="settings-body">

                <!-- Profile Visibility -->

                <div class="setting-row">

                    <div class="setting-info">

                        <div class="setting-icon">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>

                        <div>

                            <div class="setting-title">
                                Profile Visibility
                            </div>

                            <div class="setting-description">
                                Allow service providers to view your profile.
                            </div>

                        </div>

                    </div>


                    <label class="switch">

                        <input type="checkbox" checked>

                        <span class="slider"></span>

                    </label>

                </div>


                <!-- Security -->

                <div class="setting-row">

                    <div class="setting-info">

                        <div class="setting-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <div>

                            <div class="setting-title">
                                Account Security
                            </div>

                            <div class="setting-description">
                                Your account is protected with password authentication.
                            </div>

                        </div>

                    </div>


                    <a href="profile.php"
                       class="btn btn-outline-primary btn-sm">

                        Manage

                    </a>

                </div>

            </div>

        </div>


        <!-- Save -->

        <div class="mb-4">

            <button class="save-btn" onclick="saveSettings()">

                <i class="fa-solid fa-floppy-disk"></i>

                Save Settings

            </button>

        </div>


        <!-- Danger Zone -->

        <div class="settings-card">

            <div class="settings-header">

                <h5 class="text-danger">
                    Danger Zone
                </h5>

                <p>
                    These actions can affect your account.
                </p>

            </div>


            <div class="settings-body">

                <div class="setting-row">

                    <div class="setting-info">

                        <div class="setting-icon">

                            <i class="fa-solid fa-user-xmark"></i>

                        </div>

                        <div>

                            <div class="setting-title">
                                Delete Account
                            </div>

                            <div class="setting-description">
                                Permanently delete your HomeService account.
                            </div>

                        </div>

                    </div>


                    <button class="danger-btn"
                            onclick="deleteAccount()">

                        Delete Account

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>


<script>
    function saveSettings() {

        const darkMode =
            document.getElementById("darkMode");

        if (darkMode.checked) {
            localStorage.setItem(
                "homeServiceDarkMode",
                "enabled"
            );
        } else {
            localStorage.setItem(
                "homeServiceDarkMode",
                "disabled"
            );
        }

        alert("Settings saved successfully!");
    }


    function deleteAccount() {

        const confirmDelete =
            confirm("Are you sure you want to delete your account?");

        if (confirmDelete) {

            alert(
                "Account deletion will be connected to the database later."
            );

        }
    }
</script>

<script src="../asstes/js/dark-mode.js"></script>

</body>

</html>
