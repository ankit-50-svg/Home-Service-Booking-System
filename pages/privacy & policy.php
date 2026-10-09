<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/privacy-policy.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #0f172a;
            --text: #1e293b;
            --muted: #64748b;
            --light: #f8fafc;
            --white: #ffffff;
            --border: #e2e8f0;
            --shadow: 0 20px 45px rgba(15, 23, 42, 0.12);
            --shadow-3d: 0 14px 0 rgba(15, 23, 42, 0.08), 0 28px 45px rgba(15, 23, 42, 0.15);
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--light);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }
        a {
            text-decoration: none;
            color: inherit;
        }
        .container {
            width: min(1180px, 92%);
            margin: auto;
        }
        /* NAVBAR */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border);
        }
        .nav-container {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }
        .logo {
            display: flex;
            flex-direction: column;
            line-height: 1;
            font-weight: 900;
            color: var(--secondary);
            letter-spacing: 1px;
        }
        .logo span {
            font-size: 22px;
        }
        .logo small {
            font-size: 10px;
            color: var(--primary);
            letter-spacing: 3px;
            margin-top: 4px;
        }
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 25px;
        }
        .nav-menu a {
            position: relative;
            color: #475569;
            font-size: 15px;
            font-weight: 600;
            transition: 0.3s;
        }
        .nav-menu a:hover,
        .nav-menu a.active {
            color: var(--primary);
        }
        .nav-menu a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -8px;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: 0.3s;
        }
        .nav-menu a:hover::after,
        .nav-menu a.active::after {
            width: 100%;
        }
        .nav-buttons {
            display: flex;
            gap: 10px;
        }
        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 20px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-primary {
            color: white;
            background: var(--primary);
            box-shadow: 0 8px 0 #1744a0, 0 14px 25px rgba(37, 99, 235, 0.25);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            background: var(--primary-dark);
            box-shadow: 0 11px 0 #1744a0, 0 20px 30px rgba(37, 99, 235, 0.3);
        }
        .btn-outline {
            color: var(--primary);
            border: 1px solid var(--primary);
            background: white;
        }
        .btn-outline:hover {
            color: white;
            background: var(--primary);
        }
        /* PAGE HEADER */
        .page-header {
            padding: 65px 0 55px;
            text-align: center;
            background: radial-gradient(circle at 80% 20%, rgba(37, 99, 235, 0.15), transparent 30%), linear-gradient(135deg, #f8fafc, #eef5ff);
        }
        .page-badge,
        .section-label {
            display: inline-block;
            color: var(--primary);
            background: #dbeafe;
            border-radius: 30px;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }
        .page-header h1 {
            color: var(--secondary);
            font-size: clamp(40px, 5vw, 64px);
            line-height: 1.05;
            margin-bottom: 18px;
        }
        .page-header h1 span {
            color: var(--primary);
        }
        .page-header p {
            max-width: 680px;
            margin: auto;
            color: var(--muted);
            font-size: 17px;
        }
        .updated {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 15px;
            border-radius: 20px;
            background: white;
            border: 1px solid var(--border);
            color: var(--muted);
            font-size: 12px;
            box-shadow: 0 5px 15px rgba(15, 23, 42, 0.06);
        }
        /* PRIVACY SECTION */
        .privacy-section {
            padding: 55px 0;
            background: var(--light);
        }
        .privacy-layout {
            display: grid;
            grid-template-columns: 270px minmax(0, 1fr);
            gap: 30px;
            align-items: start;
        }
        /* SIDEBAR */
        .privacy-sidebar {
            position: sticky;
            top: 105px;
            display: grid;
            gap: 20px;
        }
        .sidebar-card,
        .help-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 8px 0 #e2e8f0, 0 18px 35px rgba(15, 23, 42, 0.08);
        }
        .sidebar-card {
            padding: 25px;
        }
        .sidebar-card h3 {
            color: var(--secondary);
            font-size: 20px;
            margin-bottom: 18px;
        }
        .sidebar-card a {
            display: block;
            padding: 9px 0;
            color: var(--muted);
            font-size: 12px;
            border-bottom: 1px solid #f1f5f9;
            transition: 0.3s;
        }
        .sidebar-card a:hover {
            color: var(--primary);
            padding-left: 5px;
        }
        .help-card {
            padding: 22px;
            background: var(--secondary);
            color: white;
            box-shadow: 0 8px 0 #020617, 0 18px 35px rgba(15, 23, 42, 0.18);
        }
        .help-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.12);
            color: #60a5fa;
            font-size: 20px;
            font-weight: 900;
            margin-bottom: 15px;
        }
        .help-card h3 {
            margin-bottom: 6px;
        }
        .help-card p {
            color: #94a3b8;
            font-size: 11px;
            margin-bottom: 14px;
        }
        .help-card a {
            color: #60a5fa;
            font-size: 12px;
            font-weight: 800;
        }
        /* CONTENT */
        .privacy-content {
            display: grid;
            gap: 16px;
        }
        /* INTRO */
        .intro-card {
            display: flex;
            gap: 18px;
            padding: 25px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 22px;
            box-shadow: 0 8px 0 #dbeafe, 0 18px 35px rgba(37, 99, 235, 0.08);
        }
        .intro-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: var(--primary);
            color: white;
            font-size: 20px;
            font-weight: 900;
        }
        .intro-card h2 {
            color: var(--secondary);
            font-size: 24px;
            margin-bottom: 5px;
        }
        .intro-card p {
            color: var(--muted);
            font-size: 14px;
        }
        /* PRIVACY CARD */
        .privacy-card {
            display: grid;
            grid-template-columns: 58px 1fr;
            gap: 20px;
            padding: 25px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: 0 8px 0 #e2e8f0, 0 18px 35px rgba(15, 23, 42, 0.08);
            transition: 0.3s;
            scroll-margin-top: 100px;
        }
        .privacy-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 0 #dbeafe, 0 25px 40px rgba(15, 23, 42, 0.12);
        }
        .privacy-number {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: #dbeafe;
            color: var(--primary);
            font-weight: 900;
            font-size: 14px;
        }
        .privacy-card h2 {
            color: var(--secondary);
            font-size: 23px;
            margin-bottom: 10px;
        }
        .privacy-card p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 12px;
        }
        .privacy-card p:last-child {
            margin-bottom: 0;
        }
        .privacy-card ul {
            list-style: none;
            display: grid;
            gap: 9px;
            margin-top: 14px;
        }
        .privacy-card li {
            position: relative;
            padding-left: 22px;
            color: var(--muted);
            font-size: 13px;
        }
        .privacy-card li::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: var(--primary);
            font-weight: 900;
        }
        /* INFO BOX */
        .info-box {
            margin-top: 18px;
            padding: 15px 18px;
            border-left: 4px solid var(--primary);
            border-radius: 10px;
            background: #eff6ff;
            color: var(--muted);
            font-size: 13px;
        }
        .info-box strong {
            color: var(--primary);
        }
        /* COOKIE LIST */
        .cookie-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin: 20px 0;
        }
        .cookie-list div {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--secondary);
            font-size: 12px;
            font-weight: 700;
        }
        .cookie-list span {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: #dbeafe;
            color: var(--primary);
            font-weight: 900;
        }
        /* SECURITY */
        .security-box {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 18px;
            padding: 18px;
            border-radius: 15px;
            background: #f8fafc;
            border: 1px solid var(--border);
        }
        .security-icon {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: #dbeafe;
            font-size: 20px;
        }
        .security-box strong {
            display: block;
            color: var(--secondary);
            margin-bottom: 3px;
        }
        .security-box p {
            margin: 0;
            font-size: 12px;
        }
        /* CONTACT BUTTON */
        .contact-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 45px;
            margin-top: 8px;
            padding: 0 20px;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 7px 0 #1744a0, 0 12px 22px rgba(37, 99, 235, 0.2);
            transition: 0.3s;
        }
        .contact-button:hover {
            transform: translateY(-3px);
        }
        /* FINAL CARD */
        .agreement-card {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 25px;
            border-radius: 22px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            box-shadow: 0 10px 0 #1744a0, 0 25px 45px rgba(37, 99, 235, 0.25);
        }
        .agreement-icon {
            width: 50px;
            height: 50px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.15);
            font-size: 20px;
            font-weight: 900;
        }
        .agreement-card h2 {
            font-size: 22px;
            margin-bottom: 4px;
        }
        .agreement-card p {
            color: #dbeafe;
            font-size: 13px;
        }
        /* FOOTER */
        .footer {
            background: var(--secondary);
            color: white;
            padding: 55px 0 20px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr repeat(3, 1fr);
            gap: 45px;
        }
        .footer-logo {
            color: white;
            margin-bottom: 18px;
        }
        .footer-brand p {
            color: #94a3b8;
            max-width: 280px;
            font-size: 14px;
        }
        .footer-column {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .footer-column h3 {
            color: white;
            margin-bottom: 8px;
        }
        .footer-column a {
            color: #94a3b8;
            font-size: 13px;
            transition: 0.3s;
        }
        .footer-column a:hover {
            color: #60a5fa;
            transform: translateX(4px);
        }
        .footer-bottom {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #1e293b;
            text-align: center;
        }
        .footer-bottom p {
            color: #64748b;
            font-size: 12px;
        }
        /* MOBILE */
        @media(max-width:650px) {
            .container {
                width: 92%;
            }
            .nav-container {
                min-height: 70px;
                flex-wrap: wrap;
                padding: 12px 0;
            }
            .nav-menu {
                order: 3;
                width: 100%;
                overflow-x: auto;
                justify-content: flex-start;
                padding-bottom: 5px;
            }
            .nav-menu a {
                white-space: nowrap;
                font-size: 13px;
            }
            .nav-buttons {
                margin-left: auto;
            }
            .nav-buttons .btn {
                min-height: 38px;
                padding: 0 12px;
                font-size: 12px;
            }
            .page-header {
                padding: 45px 0;
            }
            .page-header h1 {
                font-size: 38px;
            }
            .page-header p {
                font-size: 14px;
            }
            .privacy-section {
                padding: 40px 0;
            }
            .privacy-sidebar {
                grid-template-columns: 1fr;
            }
            .sidebar-card {
                grid-column: auto;
            }
            .intro-card {
                padding: 22px;
                flex-direction: column;
            }
            .intro-card h2 {
                font-size: 21px;
            }
            .privacy-card {
                grid-template-columns: 1fr;
                padding: 22px;
                gap: 14px;
            }
            .privacy-card h2 {
                font-size: 21px;
            }
            .cookie-list {
                grid-template-columns: 1fr;
            }
            .security-box {
                align-items: flex-start;
            }
            .agreement-card {
                align-items: flex-start;
                padding: 22px;
            }
            .footer-container {
                flex-direction: column;
            }
            .footer-links {
                gap: 12px;
            }
        }
        /* SMALL MOBILE */
        @media(max-width:400px) {
            .logo span {
                font-size: 17px;
            }
            .logo small {
                font-size: 8px;
            }
            .page-header h1 {
                font-size: 32px;
            }
            .privacy-card {
                padding: 19px;
            }
            .privacy-card h2 {
                font-size: 19px;
            }
        }
    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
</head>
<body>
    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <span>HOME</span>
                <small>SERVICE</small>
            </a>
            <nav class="nav-menu">
                <a href="../index.php" class="active">Home</a>
                <a href="service.php">Services</a>
                <a href="about.php">About</a>
                <a href="contact.php">Contact</a>
                <a href="Order.php">Order</a>
            </nav>
            <div class="nav-buttons">
                <a href="login.php" class="btn btn-outline">Login</a>
                <a href="sign.php" class="btn btn-primary">Sign In</a>
            </div>
        </div>
    </header>
    <!-- PAGE HEADER -->
    <section class="page-header">
        <div class="container">
            <span class="page-badge">PRIVACY INFORMATION</span>
            <h1>
                Privacy <span>Policy</span>
            </h1>
            <p>
                Learn how Home Service collects, uses, protects,
                and manages your information when you use our platform.
            </p>
        </div>
    </section>
    <!-- MAIN CONTENT -->
    <section class="privacy-section">
        <div class="container privacy-layout">
            <!-- SIDEBAR -->
            <aside class="privacy-sidebar">
                <div class="sidebar-card">
                    <span class="section-label">
                        QUICK NAVIGATION
                    </span>
                    <h3>
                        Privacy Overview
                    </h3>
                    <a href="#introduction">01. Introduction</a>
                    <a href="#information">02. Information We Collect</a>
                    <a href="#usage">03. How We Use Information</a>
                    <a href="#booking">04. Booking Information</a>
                    <a href="#cookies">05. Cookies</a>
                    <a href="#sharing">06. Information Sharing</a>
                    <a href="#security">07. Data Security</a>
                    <a href="#retention">08. Data Retention</a>
                    <a href="#rights">09. Your Rights</a>
                    <a href="#children">10. Children's Privacy</a>
                    <a href="#changes">11. Policy Changes</a>
                    <a href="#contact">12. Contact Us</a>
                </div>
                <div class="help-card">
                    <div class="help-icon">
                        ?
                    </div>
                    <h3>
                        Privacy Questions?
                    </h3>
                    <p>
                        If you have questions about how your information
                        is handled, our support team can help.
                    </p>
                    <a href="contact.php">
                        Contact Support →
                    </a>
                </div>
            </aside>
            <!-- PRIVACY CONTENT -->
            <main class="privacy-content">
                <!-- INTRO -->
                <div class="intro-card">
                    <div class="intro-icon">
                        ✓
                    </div>
                    <div>
                        <h2>
                            Your Privacy Matters
                        </h2>
                        <p>
                            At Home Service, we respect your privacy and are
                            committed to protecting the information you provide
                            when using our home service booking platform.
                        </p>
                    </div>
                </div>
                <!-- 01 -->
                <article class="privacy-card" id="introduction">
                    <div class="privacy-number">
                        01
                    </div>
                    <div>
                        <h2>
                            Introduction
                        </h2>
                        <p>
                            This Privacy Policy explains how Home Service collects,
                            uses, stores, and protects information when users visit
                            our website, create an account, book services, or
                            communicate with our platform.
                        </p>
                        <p>
                            By using our platform, you acknowledge that you have
                            read and understood this Privacy Policy.
                        </p>
                    </div>
                </article>
                <!-- 02 -->
                <article class="privacy-card" id="information">
                    <div class="privacy-number">
                        02
                    </div>
                    <div>
                        <h2>
                            Information We Collect
                        </h2>
                        <p>
                            We may collect information that is necessary to provide
                            our services and manage your account.
                        </p>
                        <ul>
                            <li>Name and contact information.</li>
                            <li>Email address and phone number.</li>
                            <li>Login and account information.</li>
                            <li>Service booking details.</li>
                            <li>Service address and location information.</li>
                            <li>Payment-related information.</li>
                            <li>Feedback, ratings, and support messages.</li>
                        </ul>
                    </div>
                </article>
                <!-- 03 -->
                <article class="privacy-card" id="usage">
                    <div class="privacy-number">
                        03
                    </div>
                    <div>
                        <h2>
                            How We Use Your Information
                        </h2>
                        <p>
                            The information collected may be used for the following
                            purposes:
                        </p>
                        <ul>
                            <li>Create and manage your user account.</li>
                            <li>Process service bookings.</li>
                            <li>Connect customers with service providers.</li>
                            <li>Send booking confirmations and updates.</li>
                            <li>Respond to customer support requests.</li>
                            <li>Improve website functionality and services.</li>
                            <li>Prevent fraud, misuse, and unauthorized activity.</li>
                        </ul>
                    </div>
                </article>
                <!-- 04 -->
                <article class="privacy-card" id="booking">
                    <div class="privacy-number">
                        04
                    </div>
                    <div>
                        <h2>
                            Booking Information
                        </h2>
                        <p>
                            When you book a home service, we may collect information
                            such as the selected service, booking date, preferred
                            time, service address, and additional instructions.
                        </p>
                        <div class="info-box">
                            <strong>Important:</strong>
                            Only provide information that is necessary for
                            successfully completing your requested service.
                        </div>
                    </div>
                </article>
                <!-- 05 -->
                <article class="privacy-card" id="cookies">
                    <div class="privacy-number">
                        05
                    </div>
                    <div>
                        <h2>
                            Cookies & Similar Technologies
                        </h2>
                        <p>
                            Our website may use cookies or similar technologies to
                            help improve website performance and user experience.
                        </p>
                        <div class="cookie-list">
                            <div>
                                <span>✓</span>
                                Remember user preferences
                            </div>
                            <div>
                                <span>✓</span>
                                Improve website performance
                            </div>
                            <div>
                                <span>✓</span>
                                Understand website usage
                            </div>
                        </div>
                        <p>
                            You may be able to manage cookies through your browser
                            settings.
                        </p>
                    </div>
                </article>
                <!-- 06 -->
                <article class="privacy-card" id="sharing">
                    <div class="privacy-number">
                        06
                    </div>
                    <div>
                        <h2>
                            Information Sharing
                        </h2>
                        <p>
                            We do not use your personal information for purposes
                            unrelated to providing and improving our services.
                        </p>
                        <p>
                            Information may be shared with service providers when
                            necessary to complete a booking or provide the requested
                            service.
                        </p>
                        <ul>
                            <li>Service professionals involved in your booking.</li>
                            <li>Payment service providers when required.</li>
                            <li>Technical service providers supporting the platform.</li>
                            <li>Authorities when required by applicable law.</li>
                        </ul>
                    </div>
                </article>
                <!-- 07 -->
                <article class="privacy-card" id="security">
                    <div class="privacy-number">
                        07
                    </div>
                    <div>
                        <h2>
                            Data Security
                        </h2>
                        <p>
                            We take reasonable technical and organizational measures
                            to protect user information from unauthorized access,
                            loss, misuse, alteration, or disclosure.
                        </p>
                        <div class="security-box">
                            <div class="security-icon">
                                🔒
                            </div>
                            <div>
                                <strong>
                                    Your Information Is Important
                                </strong>
                                <p>
                                    Users should also protect their account by keeping
                                    their password and login information confidential.
                                </p>
                            </div>
                        </div>
                    </div>
                </article>
                <!-- 08 -->
                <article class="privacy-card" id="retention">
                    <div class="privacy-number">
                        08
                    </div>
                    <div>
                        <h2>
                            Data Retention
                        </h2>
                        <p>
                            We may retain information for as long as reasonably
                            necessary to provide services, maintain account records,
                            complete transactions, resolve disputes, maintain
                            security, and comply with applicable legal requirements.
                        </p>
                        <p>
                            When information is no longer required, it may be
                            deleted or securely disposed of according to applicable
                            procedures.
                        </p>
                    </div>
                </article>
                <!-- 09 -->
                <article class="privacy-card" id="rights">
                    <div class="privacy-number">
                        09
                    </div>
                    <div>
                        <h2>
                            Your Privacy Rights
                        </h2>
                        <p>
                            Depending on applicable laws and circumstances, you may
                            have rights relating to your personal information.
                        </p>
                        <ul>
                            <li>Request access to information associated with your account.</li>
                            <li>Request correction of inaccurate information.</li>
                            <li>Request deletion where applicable.</li>
                            <li>Ask questions about how your information is used.</li>
                            <li>Withdraw certain permissions where applicable.</li>
                        </ul>
                    </div>
                </article>
                <!-- 10 -->
                <article class="privacy-card" id="children">
                    <div class="privacy-number">
                        10
                    </div>
                    <div>
                        <h2>
                            Children's Privacy
                        </h2>
                        <p>
                            Our platform is intended for users who are legally
                            permitted to use online services and make home service
                            bookings.
                        </p>
                        <p>
                            We do not knowingly request unnecessary personal
                            information from children. If you believe that a child
                            has provided personal information to us, please contact
                            our support team.
                        </p>
                    </div>
                </article>
                <!-- 11 -->
                <article class="privacy-card" id="changes">
                    <div class="privacy-number">
                        11
                    </div>
                    <div>
                        <h2>
                            Changes to This Privacy Policy
                        </h2>
                        <p>
                            We may update this Privacy Policy from time to time to
                            reflect changes in our services, technology, legal
                            requirements, or business practices.
                        </p>
                        <p>
                            When changes are made, the updated policy will be
                            published on this page along with the latest update date.
                        </p>
                    </div>
                </article>
                <!-- 12 -->
                <article class="privacy-card" id="contact">
                    <div class="privacy-number">
                        12
                    </div>
                    <div>
                        <h2>
                            Contact Us
                        </h2>
                        <p>
                            If you have questions, concerns, or requests regarding
                            this Privacy Policy or the handling of your information,
                            please contact our support team.
                        </p>
                        <a href="contact.php" class="contact-button">
                            Contact Home Service →
                        </a>
                    </div>
                </article>
                <!-- FINAL -->
                <div class="agreement-card">
                    <div class="agreement-icon">
                        ✓
                    </div>
                    <div>
                        <h2>
                            Privacy & Trust
                        </h2>
                        <p>
                            We are committed to making your Home Service experience
                            safe, reliable, transparent, and convenient.
                        </p>
                    </div>
                </div>
            </main>
        </div>
    </section>
    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="index.php" class="logo footer-logo">
                        <span>HOME</span>
                        <small>SERVICE</small>
                    </a>
                    <p>
                        Reliable and professional home services
                        whenever you need them.
                    </p>
                </div>
                <div class="footer-column">
                    <h3>Company</h3>
                    <a href="about.php">About Us</a>
                    <a href="trem & condition.php">Terms & Conditions</a>
                    <a href="Privacy & Policy.php">Privacy Policy</a>
                    <a href="Cancellation Policy.php">Cancellation Policy</a>
                    <a href="Refund Policy.php">Refund Policy</a>
                    <a href="Career.php">Career</a>
                </div>
                <div class="footer-column">
                    <h3>For Customers</h3>
                    <a href="Blog.php">Blog</a>
                    <a href="contact.php">Contact Us</a>
                    <a href="Order.php">Book Service</a>
                    <a href="service.php">Services</a>
                </div>
                <div class="footer-column">
                    <h3>For Partners</h3>
                    <a href="Partner With Us.php">Partner With Us</a>
                    <a href="Privacy Policy.php">Privacy Policy</a>
                    <a href="Agreement Policy.php">Agreement Policy</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>
                    © 2026 Home Service Booking System.
                    All Rights Reserved.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
