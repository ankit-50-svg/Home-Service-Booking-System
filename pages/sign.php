<?php
require_once "../includes/db.php";
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    if (empty($name) || empty($email) || empty($password)) {
        $message = "Please fill all required fields.";
    } else {
        // Check existing email
        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $check->execute([$email]);
        if ($check->rowCount() > 0) {
            $message = "Email already registered.";
        } else {
            // Password hashing
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
            $sql = "INSERT INTO users
                    (name, email, phone, password)
                    VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $name,
                $email,
                $phone,
                $hashedPassword
            ]);
            header("Location: login.php?registered=1");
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
    <title>Sign Up | Home Service</title>
    <link rel="stylesheet"
          href="assets/css/sign.css">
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
                0 25px 60px
                rgba(15, 23, 42, 0.15);
        }
        /* =========================================================
        BODY
        ========================================================= */
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family:
                Arial,
                Helvetica,
                sans-serif;
            color: var(--text);
            min-height: 100vh;
            background:
                radial-gradient(
                    circle at 10% 10%,
                    rgba(37, 99, 235, 0.15),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 90% 90%,
                    rgba(37, 99, 235, 0.12),
                    transparent 30%
                ),
                #eef4ff;
            overflow-x: hidden;
        }
        a {
            text-decoration: none;
        }
        /* =========================================================
        PAGE
        ========================================================= */
        .signup-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        /* =========================================================
        MAIN CONTAINER
        ========================================================= */
        .signup-container {
            width: min(1180px, 100%);
            min-height: 700px;
            display: grid;
            grid-template-columns:
                0.95fr 1.05fr;
            background: white;
            border-radius: 32px;
            overflow: hidden;
            box-shadow:
                0 25px 60px
                rgba(15, 23, 42, 0.16);
            border:
                1px solid
                rgba(255, 255, 255, 0.8);
        }
        /* =========================================================
        LEFT
        ========================================================= */
        .signup-left {
            position: relative;
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            background:
                radial-gradient(
                    circle at 90% 10%,
                    rgba(37, 99, 235, 0.18),
                    transparent 35%
                ),
                linear-gradient(
                    145deg,
                    #f8fbff,
                    #eaf3ff
                );
        }
        .signup-left::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            border:
                45px solid
                rgba(37, 99, 235, 0.05);
            right: -130px;
            bottom: -100px;
        }
        .signup-left::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 25px;
            background:
                rgba(37, 99, 235, 0.05);
            transform: rotate(25deg);
            left: -45px;
            top: 50%;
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
                0 15px 25px
                rgba(37, 99, 235, 0.25);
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
            font-weight: 800;
            letter-spacing: 4px;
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
            color: var(--primary);
            background: var(--primary-light);
            border-radius: 30px;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.2px;
            margin-bottom: 18px;
        }
        .left-content h1 {
            color: var(--secondary);
            font-size:
                clamp(40px, 5vw, 60px);
            line-height: 1.02;
            margin-bottom: 20px;
        }
        .left-content h1 span {
            color: var(--primary);
        }
        .left-content > p {
            max-width: 410px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 28px;
        }
        /* =========================================================
        BENEFITS
        ========================================================= */
        .benefits {
            display: grid;
            gap: 13px;
        }
        .benefit-item {
            display: flex;
            align-items: center;
            gap: 13px;
            max-width: 410px;
            padding: 13px 15px;
            background:
                rgba(255, 255, 255, 0.82);
            border:
                1px solid
                rgba(226, 232, 240, 0.9);
            border-radius: 15px;
            box-shadow:
                0 5px 0
                rgba(15, 23, 42, 0.04),
                0 10px 20px
                rgba(15, 23, 42, 0.05);
        }
        .benefit-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            font-size: 15px;
            font-weight: 900;
        }
        .benefit-item div:last-child {
            display: flex;
            flex-direction: column;
        }
        .benefit-item strong {
            color: var(--secondary);
            font-size: 12px;
            margin-bottom: 3px;
        }
        .benefit-item small {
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
            gap: 10px 15px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
        }
        /* =========================================================
        RIGHT SIDE
        ========================================================= */
        .signup-right {
            padding: 45px 50px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .signup-form-container {
            width: min(480px, 100%);
            margin: auto;
        }
        /* =========================================================
        FORM HEADER
        ========================================================= */
        .form-header {
            margin-bottom: 24px;
        }
        .form-badge {
            display: inline-block;
            color: var(--primary);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.5px;
            margin-bottom: 9px;
        }
        .form-header h2 {
            color: var(--secondary);
            font-size: 34px;
            line-height: 1.1;
            margin-bottom: 8px;
        }
        .form-header h2 span {
            color: var(--primary);
        }
        .form-header p {
            color: var(--muted);
            font-size: 12px;
        }
        /* =========================================================
        FORM
        ========================================================= */
        .signup-form {
            display: grid;
            gap: 14px;
        }
        .two-inputs {
            display: grid;
            grid-template-columns:
                1fr 1fr;
            gap: 12px;
        }
        .form-group {
            display: grid;
            gap: 7px;
        }
        .form-group label {
            color: var(--secondary);
            font-size: 11px;
            font-weight: 700;
        }
        /* =========================================================
        INPUT
        ========================================================= */
        .input-box {
            height: 48px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 12px;
            background: #f8fafc;
            border:
                1px solid
                var(--border);
            border-radius: 11px;
            transition: 0.25s;
        }
        .input-box:focus-within {
            background: white;
            border-color: var(--primary);
            box-shadow:
                0 0 0 4px
                rgba(37, 99, 235, 0.10);
        }
        .input-icon {
            width: 19px;
            color: var(--primary);
            font-size: 13px;
            text-align: center;
        }
        .input-box input {
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: var(--secondary);
            font-size: 11px;
        }
        .input-box input::placeholder {
            color: #94a3b8;
        }
        .show-password {
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 12px;
            opacity: 0.6;
        }
        /* =========================================================
        TERMS
        ========================================================= */
        .terms-row {
            margin-top: 1px;
        }
        .terms-row label {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            color: var(--muted);
            font-size: 9px;
            line-height: 1.5;
            cursor: pointer;
        }
        .terms-row input {
            width: 13px;
            height: 13px;
            margin-top: 1px;
            flex-shrink: 0;
            accent-color: var(--primary);
        }
        .terms-row a {
            color: var(--primary);
            font-weight: 700;
        }
        /* =========================================================
        SIGNUP BUTTON
        ========================================================= */
        .signup-button {
            height: 51px;
            border: none;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            cursor: pointer;
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow:
                0 7px 0 #1744a0,
                0 14px 25px
                rgba(37, 99, 235, 0.24);
            transition: 0.25s;
        }
        .signup-button:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow:
                0 10px 0 #1744a0,
                0 18px 30px
                rgba(37, 99, 235, 0.28);
        }
        .signup-button:active {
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
            gap: 10px;
            margin: 2px 0;
        }
        .divider span {
            flex: 1;
            height: 1px;
            background: var(--border);
        }
        .divider p {
            color: #94a3b8;
            font-size: 8px;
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
            height: 43px;
            border:
                1px solid var(--border);
            border-radius: 10px;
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
            background: var(--blue-bg);
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        .social-button span {
            color: var(--primary);
            font-size: 14px;
            font-weight: 900;
        }
        /* =========================================================
        LOGIN TEXT
        ========================================================= */
        .login-text {
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            margin-top: 2px;
        }
        .login-text a {
            color: var(--primary);
            font-weight: 800;
        }
        .login-text a:hover {
            text-decoration: underline;
        }
        /* =========================================================
        ERROR / SUCCESS
        ========================================================= */
        .error-message {
            padding: 10px 13px;
            background: #fef2f2;
            color: #dc2626;
            border:
                1px solid #fecaca;
            border-radius: 9px;
            font-size: 10px;
            margin-bottom: 15px;
        }
        .success-message {
            padding: 10px 13px;
            background: #f0fdf4;
            color: #16a34a;
            border:
                1px solid #bbf7d0;
            border-radius: 9px;
            font-size: 10px;
            margin-bottom: 15px;
        }
        /* =========================================================
        FOOTER
        ========================================================= */
        .form-footer {
            width: min(480px, 100%);
            margin: 22px auto 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 9px;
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
            align-items: center;
            gap: 8px;
        }
        .form-footer span {
            color: #cbd5e1;
        }
        /* =========================================================
        TABLET
        ========================================================= */
        @media (max-width: 950px) {
            .signup-container {
                grid-template-columns: 1fr;
                max-width: 650px;
            }
            .signup-left {
                min-height: 480px;
                padding: 35px;
            }
            .signup-right {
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
            .signup-page {
                padding: 15px;
            }
            .signup-container {
                border-radius: 22px;
            }
            .signup-left {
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
                font-size: 39px;
            }
            .left-content > p {
                font-size: 13px;
            }
            .signup-right {
                padding: 30px 22px;
            }
            .form-header h2 {
                font-size: 29px;
            }
            .two-inputs {
                grid-template-columns: 1fr;
            }
            .social-buttons {
                grid-template-columns: 1fr;
            }
            .form-footer {
                flex-direction: column;
                gap: 10px;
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
            .signup-right {
                padding: 25px 18px;
            }
            .form-header h2 {
                font-size: 26px;
            }
        }
    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
</head>
<body>
<div class="signup-page">
    <!-- =================================================
         MAIN SIGNUP CONTAINER
    ================================================== -->
    <div class="signup-container">
        <!-- =================================================
             LEFT SIDE
        ================================================== -->
        <section class="signup-left">
            <!-- BRAND -->
            <div class="brand">
                <div class="brand-icon">
                    🏠
                </div>
                <div class="brand-name">
                    <span>HOME</span>
                    <small>SERVICE</small>
                </div>
            </div>
            <!-- LEFT CONTENT -->
            <div class="left-content">
                <span class="welcome-badge">
                    JOIN HOME SERVICE
                </span>
                <h1>
                    Make Your Home
                    <br>
                    <span>Better & Easier.</span>
                </h1>
                <p>
                    Create your Home Service account
                    and book trusted professionals
                    whenever you need them.
                </p>
                <!-- BENEFITS -->
                <div class="benefits">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            ✓
                        </div>
                        <div>
                            <strong>
                                Trusted Professionals
                            </strong>
                            <small>
                                Skilled service providers
                                for your home.
                            </small>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            ✓
                        </div>
                        <div>
                            <strong>
                                Easy Booking
                            </strong>
                            <small>
                                Book your required service
                                in just a few steps.
                            </small>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            ✓
                        </div>
                        <div>
                            <strong>
                                Reliable Service
                            </strong>
                            <small>
                                Convenient and professional
                                home services.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- LEFT FOOTER -->
            <div class="left-bottom">
                <span>
                    ⚡ Electrician
                </span>
                <span>
                    🔧 Plumber
                </span>
                <span>
                    🧹 Cleaning
                </span>
                <span>
                    ❄ AC Service
                </span>
            </div>
        </section>
        <!-- =================================================
             RIGHT SIDE
        ================================================== -->
        <section class="signup-right">
            <div class="signup-form-container">
                <!-- HEADER -->
                <div class="form-header">
                    <span class="form-badge"><a href="login.php"></a>CREATE ACCOUNT</span>
                    <h2>Get Started<span>Today!</span></h2>
                    <p>
                        Create your account to book
                        home services easily.
                    </p>
                </div>
                <!-- =================================================
                     SIGNUP FORM
                ================================================== -->
                <form
                    action=""
                    method="POST"
                    class="signup-form">
                    <!-- NAME + PHONE -->
                    <div class="two-inputs">
                        <div class="form-group">
                            <label for="name">
                                Full Name
                            </label>
                            <div class="input-box">
                                <span class="input-icon">
                                    👤
                                </span>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    placeholder="Your name"
                                    required
                                >
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone">
                                Phone Number
                            </label>
                            <div class="input-box">
                                <span class="input-icon">
                                    📱
                                </span>
                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    placeholder="Phone number"
                                    required
                                >
                            </div>
                        </div>
                    </div>
                    <!-- EMAIL -->
                    <div class="form-group">
                        <label for="email">
                            Email Address
                        </label>
                        <div class="input-box">
                            <span class="input-icon">
                                ✉
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Enter your email"
                                required
                            >
                        </div>
                    </div>
                    <!-- PASSWORD -->
                    <div class="two-inputs">
                        <div class="form-group">
                            <label for="password">
                                Password
                            </label>
                            <div class="input-box">
                                <span class="input-icon">
                                    🔒
                                </span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Create password"
                                    required
                                >
                                <button
                                    type="button"
                                    class="show-password"
                                    onclick="showPassword('password')">
                                    👁
                                </button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">
                                Confirm Password
                            </label>
                            <div class="input-box">
                                <span class="input-icon">
                                    🔒
                                </span>
                                <input
                                    type="password"
                                    id="confirm_password"
                                    name="confirm_password"
                                    placeholder="Confirm password"
                                    required
                                >
                                <button
                                    type="button"
                                    class="show-password"
                                    onclick="showPassword('confirm_password')">
                                    👁
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- TERMS -->
                    <div class="terms-row">
                        <label>
                            <input
                                type="checkbox"
                                name="terms"
                                required
                            >
                            <span>
                                I agree to the
                                <a href="trem & condition.php">
                                    Terms & Conditions
                                </a>
                                and
                                <a href="Privacy & Policy.php">
                                    Privacy Policy
                                </a>
                            </span>
                        </label>
                    </div>
                    <!-- SIGNUP BUTTON -->
                    <button
                        type="submit"
                        class="signup-button">
                        Create Account
                        <span>
                            →
                        </span>
                    </button>
                    <!-- DIVIDER -->
                    <div class="divider">
                        <span></span>
                        <p>OR</p>
                        <span></span>
                    </div>
                    <!-- SOCIAL BUTTONS -->
                    <div class="social-buttons">
                        <button
                            type="button"
                            class="social-button">
                            <span>
                                G
                            </span>
                            Google
                        </button>
                        <button
                            type="button"
                            class="social-button">
                            <span>
                                f
                            </span>
                            Facebook
                        </button>
                    </div>
                    <!-- LOGIN -->
                    <div class="login-text">
                        Already have an account?
                        <a href="login.php">
                            Login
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
function showPassword(id) {
    const password =
        document.getElementById(id);
    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }
}
</script>
</body>
</html>
