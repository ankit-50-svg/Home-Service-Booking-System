<?php
require_once "../includes/db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || $email === "" || $password === "") {

        $message = "All fields are required.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 6) {

        $message = "Password must be at least 6 characters.";
        $messageType = "error";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM admins WHERE email = :email"
        );

        $check->execute([
            ":email" => $email
        ]);

        if ($check->fetch()) {

            $message = "An admin with this email already exists.";
            $messageType = "error";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO admins (name, email, password)
                 VALUES (:name, :email, :password)"
            );

            $stmt->execute([
                ":name" => $name,
                ":email" => $email,
                ":password" => $hashedPassword
            ]);

            $message = "Admin account created successfully.";
            $messageType = "success";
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

    <title>Admin Setup | Home Service Booking</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            background: #f8fafc;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .setup-container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 45% 55%;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.12);
        }

        /* LEFT SIDE */

        .left-panel {
            background: linear-gradient(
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
            font-size: 22px;
            font-weight: bold;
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

        .left-content .tag {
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
            font-size: 15px;
            line-height: 1.7;
            color: rgba(255,255,255,0.78);
            max-width: 390px;
        }

        .security-box {
            margin-top: 35px;
            padding: 18px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 14px;
        }

        .security-box strong {
            display: block;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .security-box span {
            font-size: 12px;
            line-height: 1.5;
            color: rgba(255,255,255,0.7);
        }

        .copyright {
            font-size: 12px;
            color: rgba(255,255,255,0.5);
        }

        /* RIGHT SIDE */

        .right-panel {
            padding: 55px 60px;
            display: flex;
            align-items: center;
        }

        .form-container {
            width: 100%;
            max-width: 440px;
            margin: auto;
        }

        .form-header {
            margin-bottom: 30px;
        }

        .form-header .small-title {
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

        /* MESSAGE */

        .message {
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .message.success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .message.error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* FORM */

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
            background: #fff;
            transition: 0.2s;
        }

        .input-wrapper input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.10);
        }

        .password-input {
            padding-right: 48px !important;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            cursor: pointer;
            color: #64748b;
            font-size: 13px;
        }

        .password-note {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 7px;
        }

        .create-btn {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 5px;
        }

        .create-btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37,99,235,0.20);
        }

        .setup-note {
            margin-top: 20px;
            padding: 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 11px;
            line-height: 1.6;
            text-align: center;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {

            .setup-container {
                grid-template-columns: 1fr;
                max-width: 550px;
            }

            .left-panel {
                padding: 35px;
                min-height: 350px;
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

<div class="setup-container">

    <!-- LEFT PANEL -->

    <div class="left-panel">

        <div>

            <div class="brand">

                <div class="brand-icon">
                    HS
                </div>

                <div class="brand-name">
                    Home Service Booking
                    <span>Management System</span>
                </div>

            </div>

            <div class="left-content">

                <span class="tag">
                    ADMINISTRATION
                </span>

                <h1>
                    Manage your service platform with confidence.
                </h1>

                <p>
                    Create the administrator account that will be
                    used to securely manage customers, providers,
                    bookings, services, payments and reports.
                </p>

                <div class="security-box">

                    <strong>
                        🔒 Secure Administrator Setup
                    </strong>

                    <span>
                        Your password is securely encrypted before
                        it is stored in the database.
                    </span>

                </div>

            </div>

        </div>

        <div class="copyright">
            © 2026 Home Service Booking System
        </div>

    </div>


    <!-- RIGHT PANEL -->

    <div class="right-panel">

        <div class="form-container">

            <div class="form-header">

                <div class="small-title">
                    Initial Setup
                </div>

                <h2>
                    Create Administrator
                </h2>

                <p>
                    Set up the first administrator account for
                    your Home Service Booking System.
                </p>

            </div>


            <?php if ($message !== ""): ?>

                <div class="message <?= $messageType ?>">

                    <?= htmlspecialchars($message) ?>

                </div>

            <?php endif; ?>


            <form method="POST">

                <div class="form-group">

                    <label for="name">
                        Administrator Name
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter administrator name"
                            required
                        >

                    </div>

                </div>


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
                            placeholder="Create a secure password"
                            minlength="6"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            id="toggleBtn"
                        >
                            Show
                        </button>

                    </div>

                    <div class="password-note">
                        Minimum 6 characters
                    </div>

                </div>


                <button
                    type="submit"
                    class="create-btn"
                >
                    Create Administrator Account
                </button>

            </form>


            <div class="setup-note">

                This page is intended for the initial
                administrator setup. After creating the account,
                use the Admin Login page to access the dashboard.

            </div>

        </div>

    </div>

</div>


<script>

function togglePassword() {

    const password = document.getElementById("password");
    const button = document.getElementById("toggleBtn");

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