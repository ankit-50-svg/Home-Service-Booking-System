<?php if (!empty($message)): ?>
    <div class="error-message">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>
<?php
session_start();
require_once "../includes/db.php";
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    if (empty($email) || empty($password)) {
        $message = "Please enter email and password.";
    } else {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"];

            // Save user login activity
            $ipAddress = $_SERVER["REMOTE_ADDR"] ?? "Unknown";

            $activityStmt = $conn->prepare("
        INSERT INTO login_activity
        (user_id, email, ip_address, status)
        VALUES (?, ?, ?, 'Success')
    ");

            $activityStmt->execute([
                $user["id"],
                $user["email"],
                $ipAddress
            ]);

            header("Location: ../customer/dashboard.php");
            exit;

        } else {
            $message = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Home Service</title>
    <link rel="stylesheet" href="assets/css/login.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #dbeafe;
            --secondary: #0f172a;
            --text: #1e293b;
            --muted: #64748b;
            --light: #f8fafc;
            --white: #ffffff;
            --border: #e2e8f0;
            --blue-bg: #eff6ff;
            --shadow:
                0 25px 60px rgba(15, 23, 42, 0.15);
            --shadow-3d:
                0 10px 0 rgba(15, 23, 42, 0.08),
                0 25px 50px rgba(15, 23, 42, 0.15);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family:
                Arial,
                Helvetica,
                sans-serif;
            background:
                radial-gradient(circle at 10% 10%,
                    rgba(37, 99, 235, 0.15),
                    transparent 30%),
                radial-gradient(circle at 90% 90%,
                    rgba(37, 99, 235, 0.12),
                    transparent 30%),
                #eef4ff;
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* =========================================================
        PAGE
        ========================================================= */
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 20px;
        }

        /* =========================================================
        MAIN CONTAINER
        ========================================================= */
        .login-container {
            width: min(1150px, 100%);
            min-height: 690px;
            display: grid;
            grid-template-columns:
                1fr 1fr;
            background: var(--white);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--shadow);
            border:
                1px solid rgba(255, 255, 255, 0.8);
            position: relative;
        }

        /* =========================================================
        LEFT SIDE
        ========================================================= */
        .login-left {
            position: relative;
            padding: 45px;
            background:
                radial-gradient(circle at 90% 10%,
                    rgba(37, 99, 235, 0.18),
                    transparent 35%),
                linear-gradient(145deg,
                    #f8fbff,
                    #eaf3ff);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        /* Decorative circle */
        .login-left::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            border:
                45px solid rgba(37, 99, 235, 0.05);
            right: -120px;
            bottom: -80px;
        }

        .login-left::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 25px;
            background:
                rgba(37, 99, 235, 0.06);
            transform: rotate(25deg);
            left: -45px;
            top: 45%;
        }

        /* =========================================================
        BRAND
        ========================================================= */
        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            position: relative;
            z-index: 2;
        }

        .brand-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: var(--primary);
            font-size: 25px;
            box-shadow:
                0 7px 0 #1744a0,
                0 15px 25px rgba(37, 99, 235, 0.25);
        }

        .brand-name {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .brand-name span {
            color: var(--secondary);
            font-size: 23px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .brand-name small {
            color: var(--primary);
            font-size: 10px;
            letter-spacing: 4px;
            font-weight: 800;
            margin-top: 5px;
        }

        /* =========================================================
        LEFT CONTENT
        ========================================================= */
        .left-content {
            position: relative;
            z-index: 2;
            max-width: 470px;
        }

        .welcome-badge {
            display: inline-block;
            padding: 7px 13px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 18px;
        }

        .left-content h1 {
            color: var(--secondary);
            font-size:
                clamp(42px, 5vw, 62px);
            line-height: 1.02;
            margin-bottom: 20px;
        }

        .left-content h1 span {
            color: var(--primary);
        }

        .left-content>p {
            color: var(--muted);
            font-size: 16px;
            line-height: 1.7;
            max-width: 420px;
            margin-bottom: 28px;
        }

        /* =========================================================
        SERVICE LIST
        ========================================================= */
        .service-list {
            display: grid;
            gap: 12px;
        }

        .service-item {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            max-width: 390px;
            padding: 12px 15px;
            background:
                rgba(255, 255, 255, 0.85);
            border:
                1px solid rgba(226, 232, 240, 0.9);
            border-radius: 15px;
            box-shadow:
                0 5px 0 rgba(15, 23, 42, 0.04),
                0 10px 20px rgba(15, 23, 42, 0.05);
        }

        .service-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--primary-light);
            font-size: 19px;
        }

        .service-item div:last-child {
            display: flex;
            flex-direction: column;
        }

        .service-item strong {
            color: var(--secondary);
            font-size: 13px;
            margin-bottom: 2px;
        }

        .service-item small {
            color: var(--muted);
            font-size: 10px;
        }

        /* =========================================================
        LEFT BOTTOM
        ========================================================= */
        .left-bottom {
            position: relative;
            z-index: 2;
            display: flex;
            flex-wrap: wrap;
            gap: 10px 18px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
        }

        .left-bottom span::first-letter {
            color: var(--primary);
        }

        /* =========================================================
        RIGHT SIDE
        ========================================================= */
        .login-right {
            background: var(--white);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .login-form-container {
            width: min(420px, 100%);
            margin: auto;
        }

        /* =========================================================
        FORM HEADER
        ========================================================= */
        .form-header {
            margin-bottom: 30px;
        }

        .form-badge {
            color: var(--primary);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.5px;
            display: inline-block;
            margin-bottom: 10px;
        }

        .form-header h2 {
            color: var(--secondary);
            font-size: 36px;
            line-height: 1.1;
            margin-bottom: 10px;
        }

        .form-header h2 span {
            color: var(--primary);
        }

        .form-header p {
            color: var(--muted);
            font-size: 13px;
        }

        /* =========================================================
        ERROR / SUCCESS
        ========================================================= */
        .error-message {
            padding: 12px 15px;
            background: #fef2f2;
            color: #dc2626;
            border:
                1px solid #fecaca;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .success-message {
            padding: 12px 15px;
            background: #f0fdf4;
            color: #16a34a;
            border:
                1px solid #bbf7d0;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        /* =========================================================
        FORM
        ========================================================= */
        .login-form {
            display: grid;
            gap: 18px;
        }

        .form-group {
            display: grid;
            gap: 8px;
        }

        .form-group label {
            color: var(--secondary);
            font-size: 12px;
            font-weight: 700;
        }

        .password-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .password-label a {
            color: var(--primary);
            font-size: 11px;
            font-weight: 700;
        }

        /* =========================================================
        INPUT
        ========================================================= */
        .input-box {
            height: 52px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 15px;
            background: #f8fafc;
            border:
                1px solid var(--border);
            border-radius: 13px;
            transition: 0.25s;
        }

        .input-box:focus-within {
            background: white;
            border-color:
                var(--primary);
            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.10);
        }

        .input-icon {
            font-size: 15px;
            color: var(--primary);
            width: 20px;
            text-align: center;
        }

        .input-box input {
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: var(--secondary);
            font-size: 13px;
        }

        .input-box input::placeholder {
            color: #94a3b8;
        }

        .show-password {
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 14px;
            opacity: 0.6;
        }

        /* =========================================================
        REMEMBER
        ========================================================= */
        .remember-row {
            margin-top: -5px;
        }

        .remember-row label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 11px;
            cursor: pointer;
        }

        .remember-row input {
            accent-color: var(--primary);
            width: 14px;
            height: 14px;
        }

        /* =========================================================
        LOGIN BUTTON
        ========================================================= */
        .login-button {
            height: 53px;
            border: none;
            border-radius: 13px;
            background: var(--primary);
            color: white;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow:
                0 7px 0 #1744a0,
                0 14px 25px rgba(37, 99, 235, 0.25);
            transition: 0.25s;
        }

        .login-button:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow:
                0 10px 0 #1744a0,
                0 18px 30px rgba(37, 99, 235, 0.28);
        }

        .login-button:active {
            transform: translateY(3px);
            box-shadow:
                0 3px 0 #1744a0;
        }

        /* =========================================================
        DIVIDER
        ========================================================= */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 3px 0;
        }

        .divider span {
            height: 1px;
            flex: 1;
            background: var(--border);
        }

        .divider p {
            color: #94a3b8;
            font-size: 9px;
            font-weight: 800;
        }

        /* =========================================================
        SOCIAL BUTTONS
        ========================================================= */
        .social-buttons {
            display: grid;
            grid-template-columns:
                1fr 1fr;
            gap: 10px;
        }

        .social-button {
            height: 45px;
            border:
                1px solid var(--border);
            border-radius: 11px;
            background: white;
            color: var(--secondary);
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: 0.25s;
        }

        .social-button:hover {
            border-color: var(--primary);
            background: var(--blue-bg);
            transform: translateY(-2px);
        }

        .social-button span {
            font-size: 14px;
            font-weight: 900;
            color: var(--primary);
        }

        /* =========================================================
        REGISTER
        ========================================================= */
        .register-text {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .register-text a {
            color: var(--primary);
            font-weight: 800;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        /* =========================================================
        FORM FOOTER
        ========================================================= */
        .form-footer {
            width: min(420px, 100%);
            margin: 25px auto 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            font-size: 10px;
        }

        .form-footer a {
            color: var(--muted);
            transition: 0.2s;
        }

        .form-footer a:hover {
            color: var(--primary);
        }

        .form-footer div {
            display: flex;
            gap: 8px;
        }

        .form-footer span {
            color: #cbd5e1;
        }

        /* =========================================================
        TABLET
        ========================================================= */
        @media (max-width: 900px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 600px;
            }

            .login-left {
                min-height: 480px;
                padding: 35px;
            }

            .login-right {
                padding: 40px;
            }

            .left-content h1 {
                font-size: 48px;
            }
        }

        /* =========================================================
        MOBILE
        ========================================================= */
        @media (max-width: 600px) {
            .login-page {
                padding: 15px;
            }

            .login-container {
                border-radius: 22px;
            }

            .login-left {
                min-height: auto;
                padding: 28px 23px;
            }

            .brand-icon {
                width: 45px;
                height: 45px;
                font-size: 21px;
            }

            .brand-name span {
                font-size: 19px;
            }

            .left-content {
                margin-top: 45px;
            }

            .left-content h1 {
                font-size: 40px;
            }

            .left-content>p {
                font-size: 13px;
            }

            .service-item {
                max-width: 100%;
            }

            .left-bottom {
                margin-top: 30px;
            }

            .login-right {
                padding: 30px 23px;
            }

            .form-header h2 {
                font-size: 30px;
            }

            .social-buttons {
                grid-template-columns: 1fr;
            }

            .form-footer {
                flex-direction: column;
                justify-content: center;
            }
        }

        /* =========================================================
        SMALL MOBILE
        ========================================================= */
        @media (max-width: 380px) {
            .left-content h1 {
                font-size: 34px;
            }

            .login-right {
                padding: 25px 18px;
            }

            .form-header h2 {
                font-size: 27px;
            }
        }
    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
</head>

<body>
    <div class="login-page">
        <!-- =================================================
         MAIN LOGIN BOX
    ================================================== -->
        <div class="login-container">
            <!-- =================================================
             LEFT SIDE - HOME SERVICE
        ================================================== -->
            <section class="login-left">
                <div class="brand">
                    <div class="brand-icon">
                        🏠
                    </div>
                    <div class="brand-name">
                        <span>HOME</span>
                        <small>SERVICE</small>
                    </div>
                </div>
                <div class="left-content">
                    <span class="welcome-badge">
                        WELCOME BACK
                    </span>
                    <h1>
                        Your Home,
                        <br>
                        <span>Our Service.</span>
                    </h1>
                    <p>
                        Book trusted professionals for your
                        everyday home service needs.
                    </p>
                    <!-- SERVICE CARDS -->
                    <div class="service-list">
                        <div class="service-item">
                            <div class="service-icon">
                                ⚡
                            </div>
                            <div>
                                <strong>Electrician</strong>
                                <small>
                                    Electrical repair & installation
                                </small>
                            </div>
                        </div>
                        <div class="service-item">
                            <div class="service-icon">
                                🔧
                            </div>
                            <div>
                                <strong>Plumber</strong>
                                <small>
                                    Plumbing & maintenance
                                </small>
                            </div>
                        </div>
                        <div class="service-item">
                            <div class="service-icon">
                                🧹
                            </div>
                            <div>
                                <strong>Cleaning</strong>
                                <small>
                                    Professional home cleaning
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="left-bottom">
                    <span>
                        ✓ Trusted Professionals
                    </span>
                    <span>
                        ✓ Easy Booking
                    </span>
                    <span>
                        ✓ Reliable Service
                    </span>
                </div>
            </section>
            <!-- =================================================
             RIGHT SIDE - LOGIN FORM
        ================================================== -->
            <section class="login-right">
                <div class="login-form-container">
                    <div class="form-header">
                        <span class="form-badge">
                            ACCOUNT LOGIN
                        </span>
                        <h2>
                            Welcome <span>Back!</span>
                        </h2>
                        <p>
                            Login to manage your bookings
                            and home services.
                        </p>
                    </div>
                    <!-- LOGIN FORM -->
                    <form action="" method="POST" class="login-form">
                        <!-- EMAIL -->
                        <div class="form-group">
                            <label for="email">
                                Email Address
                            </label>
                            <div class="input-box">
                                <span class="input-icon">
                                    ✉
                                </span>
                                <input type="email" id="email" name="email" placeholder="Enter your email" required>
                            </div>
                        </div>
                        <!-- PASSWORD -->
                        <div class="form-group">
                            <div class="password-label">
                                <label for="password">
                                    Password
                                </label>
                                <a href="#">
                                    Forgot Password?
                                </a>
                            </div>
                            <div class="input-box">
                                <span class="input-icon">
                                    🔒
                                </span>
                                <input type="password" id="password" name="password" placeholder="Enter your password"
                                    required>
                                <button type="button" class="show-password" onclick="showPassword()">
                                    👁
                                </button>
                            </div>
                        </div>
                        <!-- REMEMBER -->
                        <div class="remember-row">
                            <label>
                                <input type="checkbox" name="remember">
                                <span>
                                    Remember me
                                </span>
                            </label>
                        </div>
                        <!-- LOGIN BUTTON -->
                        <button type="submit" class="login-button" <a href="../pages/index.php"></a>Login to Account
                            <span>→</span>
                        </button>
                        <!-- DIVIDER -->
                        <div class="divider">
                            <span></span>
                            <p>OR</p>
                            <span></span>
                        </div>
                        <!-- SOCIAL LOGIN -->
                        <div class="social-buttons">
                            <button type="button" class="social-button">
                                <span>G</span>
                                Continue with Google
                            </button>
                            <button type="button" class="social-button">
                                <span>f</span>
                                Continue with Facebook
                            </button>
                        </div>
                        <!-- REGISTER -->
                        <div class="register-text">
                            Don't have an account?
                            <a href="sign.php">
                                Sign Up
                            </a>
                        </div>
                    </form>
                </div>
                <!-- FORM FOOTER -->
                <div class="form-footer">
                    <a href="../index.php">
                        ← Back to Home
                    </a>
                    <div>
                        <a href="trem & condition.php">
                            Terms
                        </a>
                        <span>•</span>
                        <a href="Privacy & Policy.php">
                            Privacy
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <script>
        function showPassword() {
            const password =
                document.getElementById("password");
            if (password.type === "password") {
                password.type = "text";
            } else {
                password.type = "password";
            }
        }
    </script>
</body>

</html>