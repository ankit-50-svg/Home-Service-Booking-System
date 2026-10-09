<?php
session_start();

require_once "../includes/db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $message = "Please enter your email and password.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, name, email, password, status
             FROM admins
             WHERE email = :email
             LIMIT 1"
        );

        $stmt->execute([
            ":email" => $email
        ]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$admin) {

            $message = "Invalid email or password.";
            $messageType = "error";

        } elseif ($admin["status"] !== "active") {

            $message = "Your admin account is inactive.";
            $messageType = "error";

        } elseif (!password_verify($password, $admin["password"])) {

            $message = "Invalid email or password.";
            $messageType = "error";

        } else {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_name"] = $admin["name"];
            $_SESSION["admin_email"] = $admin["email"];

            header("Location: dashboard.php");
            exit;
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

    <title>Admin Login | Home Service Booking</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #f8fafc;
            color: #0f172a;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 30px;
        }

        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;

            background: #ffffff;

            border-radius: 24px;
            overflow: hidden;

            display: grid;
            grid-template-columns: 45% 55%;

            box-shadow:
                0 20px 60px rgba(15, 23, 42, 0.12);
        }

        /* =========================
           LEFT PANEL
        ========================= */

        .left-panel {
            background:
                linear-gradient(
                    145deg,
                    #2563eb,
                    #1d4ed8,
                    #0f172a
                );

            color: white;

            padding: 55px;

            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;

            background: rgba(255,255,255,0.15);

            border: 1px solid rgba(255,255,255,0.25);

            border-radius: 14px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 21px;
            font-weight: 700;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.3;
        }

        .brand-name span {
            display: block;

            font-size: 12px;
            font-weight: 400;

            opacity: 0.75;

            margin-top: 3px;
        }

        .left-content {
            margin-top: 50px;
        }

        .tag {
            display: inline-block;

            padding: 7px 12px;

            background: rgba(255,255,255,0.12);

            border: 1px solid rgba(255,255,255,0.18);

            border-radius: 20px;

            font-size: 12px;

            margin-bottom: 20px;
        }

        .left-content h1 {
            font-size: 38px;
            line-height: 1.15;

            margin-bottom: 18px;
        }

        .left-content p {
            max-width: 390px;

            font-size: 15px;
            line-height: 1.7;

            color: rgba(255,255,255,0.78);
        }

        .feature-list {
            margin-top: 32px;

            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;

            font-size: 13px;

            color: rgba(255,255,255,0.82);
        }

        .feature-icon {
            width: 28px;
            height: 28px;

            border-radius: 8px;

            background: rgba(255,255,255,0.12);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 13px;
        }

        .copyright {
            font-size: 12px;

            color: rgba(255,255,255,0.5);
        }

        /* =========================
           RIGHT PANEL
        ========================= */

        .right-panel {
            padding: 55px 60px;

            display: flex;
            align-items: center;
        }

        .form-container {
            width: 100%;
            max-width: 430px;

            margin: auto;
        }

        .form-header {
            margin-bottom: 30px;
        }

        .small-title {
            color: #2563eb;

            font-size: 12px;
            font-weight: 700;

            text-transform: uppercase;
            letter-spacing: 1px;

            margin-bottom: 10px;
        }

        .form-header h2 {
            font-size: 30px;

            margin-bottom: 9px;
        }

        .form-header p {
            color: #64748b;

            font-size: 14px;
            line-height: 1.6;
        }

        /* =========================
           MESSAGE
        ========================= */

        .message {
            padding: 13px 15px;

            border-radius: 10px;

            font-size: 13px;

            margin-bottom: 20px;
        }

        .message.error {
            background: #fef2f2;

            color: #b91c1c;

            border: 1px solid #fecaca;
        }

        .message.success {
            background: #ecfdf5;

            color: #047857;

            border: 1px solid #a7f3d0;
        }

        /* =========================
           FORM
        ========================= */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;

            font-size: 13px;
            font-weight: 600;

            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            height: 50px;

            padding: 0 15px;

            border: 1px solid #dbe1ea;

            border-radius: 10px;

            outline: none;

            font-size: 14px;

            color: #0f172a;

            background: white;

            transition: 0.2s;
        }

        .input-wrapper input:focus {
            border-color: #2563eb;

            box-shadow:
                0 0 0 3px rgba(37,99,235,0.10);
        }

        .password-input {
            padding-right: 60px !important;
        }

        .toggle-password {
            position: absolute;

            right: 14px;
            top: 50%;

            transform: translateY(-50%);

            border: none;
            background: none;

            color: #64748b;

            font-size: 12px;
            font-weight: 600;

            cursor: pointer;
        }

        .toggle-password:hover {
            color: #2563eb;
        }

        /* =========================
           LOGIN BUTTON
        ========================= */

        .login-btn {
            width: 100%;
            height: 52px;

            margin-top: 5px;

            border: none;
            border-radius: 10px;

            background: #2563eb;

            color: white;

            font-size: 14px;
            font-weight: 700;

            cursor: pointer;

            transition: 0.2s;
        }

        .login-btn:hover {
            background: #1d4ed8;

            transform: translateY(-1px);

            box-shadow:
                0 8px 20px rgba(37,99,235,0.20);
        }

        .security-note {
            margin-top: 22px;

            padding: 14px;

            background: #f8fafc;

            border: 1px solid #e2e8f0;

            border-radius: 10px;

            text-align: center;

            color: #64748b;

            font-size: 11px;

            line-height: 1.6;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 850px) {

            .login-container {
                grid-template-columns: 1fr;

                max-width: 550px;
            }

            .left-panel {
                padding: 35px;

                min-height: 390px;
            }

            .left-content {
                margin-top: 35px;
            }

            .left-content h1 {
                font-size: 30px;
            }

            .copyright {
                margin-top: 35px;
            }

            .right-panel {
                padding: 40px 35px;
            }
        }

        @media (max-width: 500px) {

            body {
                padding: 15px;
            }

            .left-panel,
            .right-panel {
                padding: 30px 22px;
            }

            .left-content h1 {
                font-size: 27px;
            }

            .form-header h2 {
                font-size: 25px;
            }
        }

    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
    <link rel="stylesheet" href="../asstes/css/admin-mobile.css">

</head>

<body>

<div class="login-container">

    <!-- LEFT SIDE -->

    <div class="left-panel">

        <div>

            <div class="brand">

                <div class="brand-icon">
                    HS
                </div>

                <div class="brand-name">

                    Home Service Booking

                    <span>
                        Management System
                    </span>

                </div>

            </div>


            <div class="left-content">

                <span class="tag">
                    ADMIN PORTAL
                </span>

                <h1>
                    Welcome back, Administrator.
                </h1>

                <p>
                    Access your management dashboard and
                    control customers, providers, bookings,
                    services and platform activity from one place.
                </p>


                <div class="feature-list">

                    <div class="feature">

                        <div class="feature-icon">
                            ✓
                        </div>

                        Secure administrator access

                    </div>


                    <div class="feature">

                        <div class="feature-icon">
                            ✓
                        </div>

                        Manage bookings and services

                    </div>


                    <div class="feature">

                        <div class="feature-icon">
                            ✓
                        </div>

                        Monitor platform activity

                    </div>

                </div>

            </div>

        </div>


        <div class="copyright">

            © 2026 Home Service Booking System

        </div>

    </div>


    <!-- RIGHT SIDE -->

    <div class="right-panel">

        <div class="form-container">

            <div class="form-header">

                <div class="small-title">
                    Administrator Login
                </div>

                <h2>
                    Sign in to Admin Panel
                </h2>

                <p>
                    Enter your administrator credentials
                    to continue to the dashboard.
                </p>

            </div>


            <?php if ($message !== ""): ?>

                <div class="message <?= $messageType ?>">

                    <?= htmlspecialchars($message) ?>

                </div>

            <?php endif; ?>


            <form method="POST">

                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="admin@example.com"
                            autocomplete="email"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="password-input"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="toggleBtn"
                            onclick="togglePassword()"
                        >
                            Show
                        </button>

                    </div>

                </div>


                <button
                    type="submit"
                    class="login-btn"
                >
                    Sign In to Admin Panel
                </button>

            </form>


            <div class="security-note">

                🔒 Your administrator credentials are
                protected using secure password verification.

            </div>

        </div>

    </div>

</div>


<script>

function togglePassword() {

    const password =
        document.getElementById("password");

    const button =
        document.getElementById("toggleBtn");


    if (password.type === "password") {

        password.type = "text";

        button.textContent = "Hide";

    } else {

        password.type = "password";

        button.textContent = "Show";

    }

}

</script>

</body>

</html>