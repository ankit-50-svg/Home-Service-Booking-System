<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"
          href="assets/css/term-condition.css">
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
                    --shadow:
                        0 20px 45px rgba(15, 23, 42, 0.12);
                    --shadow-3d:
                        0 14px 0 rgba(15, 23, 42, 0.08),
                        0 28px 45px rgba(15, 23, 42, 0.15);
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
                /* =========================================================
                NAVBAR
                ========================================================= */
                .navbar {
                    position: sticky;
                    top: 0;
                    z-index: 1000;
                    background:
                        rgba(255, 255, 255, 0.94);
                    backdrop-filter: blur(15px);
                    border-bottom:
                        1px solid var(--border);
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
                /* =========================================================
                BUTTONS
                ========================================================= */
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
                    box-shadow:
                        0 8px 0 #1744a0,
                        0 14px 25px
                        rgba(37, 99, 235, 0.25);
                }
                .btn-primary:hover {
                    transform: translateY(-3px);
                    background: var(--primary-dark);
                    box-shadow:
                        0 11px 0 #1744a0,
                        0 20px 30px
                        rgba(37, 99, 235, 0.3);
                }
                .btn-outline {
                    color: var(--primary);
                    border:
                        1px solid var(--primary);
                    background: white;
                }
                .btn-outline:hover {
                    color: white;
                    background: var(--primary);
                }
                /* =========================================================
                PAGE HEADER
                ========================================================= */
                .page-header {
                    padding: 65px 0 55px;
                    text-align: center;
                    background:
                        radial-gradient(
                            circle at 80% 20%,
                            rgba(37, 99, 235, 0.15),
                            transparent 30%
                        ),
                        linear-gradient(
                            135deg,
                            #f8fafc,
                            #eef5ff
                        );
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
                    font-size:
                        clamp(40px, 5vw, 64px);
                    line-height: 1.05;
                    margin-bottom: 18px;
                }
                .page-header h1 span {
                    color: var(--primary);
                }
                .page-header p {
                    max-width: 650px;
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
                    box-shadow:
                        0 5px 15px
                        rgba(15, 23, 42, 0.06);
                }
                /* =========================================================
                TERMS SECTION
                ========================================================= */
                .terms-section {
                    padding: 65px 0;
                    background: var(--light);
                }
                .terms-layout {
                    display: grid;
                    grid-template-columns:
                        270px minmax(0, 1fr);
                    gap: 30px;
                    align-items: start;
                }
                /* =========================================================
                SIDEBAR
                ========================================================= */
                .terms-sidebar {
                    position: sticky;
                    top: 105px;
                    display: grid;
                    gap: 20px;
                }
                .sidebar-card,
                .help-card {
                    background: white;
                    border:
                        1px solid var(--border);
                    border-radius: 20px;
                    box-shadow:
                        0 8px 0 #e2e8f0,
                        0 18px 35px
                        rgba(15, 23, 42, 0.08);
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
                    border-bottom:
                        1px solid #f1f5f9;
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
                    box-shadow:
                        0 8px 0 #020617,
                        0 18px 35px
                        rgba(15, 23, 42, 0.18);
                }
                .help-icon {
                    width: 42px;
                    height: 42px;
                    display: grid;
                    place-items: center;
                    border-radius: 13px;
                    background:
                        rgba(255, 255, 255, 0.12);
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
                /* =========================================================
                CONTENT
                ========================================================= */
                .terms-content {
                    display: grid;
                    gap: 20px;
                }
                /* =========================================================
                INTRO
                ========================================================= */
                .intro-card {
                    display: flex;
                    gap: 18px;
                    padding: 28px;
                    background: #eff6ff;
                    border:
                        1px solid #bfdbfe;
                    border-radius: 22px;
                    box-shadow:
                        0 8px 0 #dbeafe,
                        0 18px 35px
                        rgba(37, 99, 235, 0.08);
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
                /* =========================================================
                TERM CARD
                ========================================================= */
                .term-card {
                    display: grid;
                    grid-template-columns: 58px 1fr;
                    gap: 20px;
                    padding: 30px;
                    background: white;
                    border:
                        1px solid var(--border);
                    border-radius: 22px;
                    box-shadow:
                        0 8px 0 #e2e8f0,
                        0 18px 35px
                        rgba(15, 23, 42, 0.08);
                    transition: 0.3s;
                    scroll-margin-top: 100px;
                }
                .term-card:hover {
                    transform: translateY(-5px);
                    box-shadow:
                        0 12px 0 #dbeafe,
                        0 25px 40px
                        rgba(15, 23, 42, 0.12);
                }
                .term-number {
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
                .term-card h2 {
                    color: var(--secondary);
                    font-size: 23px;
                    margin-bottom: 10px;
                }
                .term-card p {
                    color: var(--muted);
                    font-size: 14px;
                    margin-bottom: 12px;
                }
                .term-card p:last-child {
                    margin-bottom: 0;
                }
                .term-card ul {
                    list-style: none;
                    display: grid;
                    gap: 9px;
                    margin-top: 14px;
                }
                .term-card li {
                    position: relative;
                    padding-left: 22px;
                    color: var(--muted);
                    font-size: 13px;
                }
                .term-card li::before {
                    content: "✓";
                    position: absolute;
                    left: 0;
                    color: var(--primary);
                    font-weight: 900;
                }
                /* =========================================================
                INFO BOX
                ========================================================= */
                .info-box {
                    margin-top: 18px;
                    padding: 15px 18px;
                    border-left:
                        4px solid var(--primary);
                    border-radius: 10px;
                    background: #eff6ff;
                    color: var(--muted);
                    font-size: 13px;
                }
                .info-box strong {
                    color: var(--primary);
                }
                /* =========================================================
                PAYMENT
                ========================================================= */
                .payment-list {
                    display: grid;
                    grid-template-columns:
                        repeat(3, 1fr);
                    gap: 12px;
                    margin: 20px 0;
                }
                .payment-list div {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    padding: 12px;
                    border:
                        1px solid var(--border);
                    border-radius: 12px;
                    color: var(--secondary);
                    font-size: 12px;
                    font-weight: 700;
                }
                .payment-list span {
                    width: 32px;
                    height: 32px;
                    display: grid;
                    place-items: center;
                    border-radius: 9px;
                    background: #dbeafe;
                    color: var(--primary);
                    font-weight: 900;
                }
                /* =========================================================
                CONTACT BUTTON
                ========================================================= */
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
                    box-shadow:
                        0 7px 0 #1744a0,
                        0 12px 22px
                        rgba(37, 99, 235, 0.2);
                    transition: 0.3s;
                }
                .contact-button:hover {
                    transform: translateY(-3px);
                }
                /* =========================================================
                FINAL AGREEMENT
                ========================================================= */
                .agreement-card {
                    display: flex;
                    align-items: center;
                    gap: 18px;
                    padding: 28px;
                    border-radius: 22px;
                    background:
                        linear-gradient(
                            135deg,
                            #2563eb,
                            #1d4ed8
                        );
                    color: white;
                    box-shadow:
                        0 10px 0 #1744a0,
                        0 25px 45px
                        rgba(37, 99, 235, 0.25);
                }
                .agreement-icon {
                    width: 50px;
                    height: 50px;
                    display: grid;
                    place-items: center;
                    flex-shrink: 0;
                    border-radius: 15px;
                    background:
                        rgba(255, 255, 255, 0.15);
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
                /* ==========================FOOTER=============================== */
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
                /* =========================================================
                TABLET
                ========================================================= */
                @media (max-width: 950px) {
                    .nav-menu {
                        gap: 14px;
                    }
                    .terms-layout {
                        grid-template-columns: 1fr;
                    }
                    .terms-sidebar {
                        position: static;
                        grid-template-columns:
                            1fr 1fr;
                    }
                    .sidebar-card {
                        grid-column: 1 / -1;
                    }
                }
                /* =========================================================
                MOBILE
                ========================================================= */
                @media (max-width: 650px) {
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
                    .terms-section {
                        padding: 45px 0;
                    }
                    .terms-sidebar {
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
                    .term-card {
                        grid-template-columns: 1fr;
                        padding: 23px;
                        gap: 14px;
                    }
                    .term-card h2 {
                        font-size: 21px;
                    }
                    .payment-list {
                        grid-template-columns: 1fr;
                    }
                    .agreement-card {
                        align-items: flex-start;
                        padding: 23px;
                    }
                    .footer-container {
                        flex-direction: column;
                    }
                    .footer-links {
                        gap: 12px;
                    }
                }
                /* =========================================================
                SMALL MOBILE
                ========================================================= */
                @media (max-width: 400px) {
                    .logo span {
                        font-size: 17px;
                    }
                    .logo small {
                        font-size: 8px;
                    }
                    .page-header h1 {
                        font-size: 32px;
                    }
                    .term-card {
                        padding: 20px;
                    }
                    .term-card h2 {
                        font-size: 19px;
                    }
                }
          </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
</head>
<body>
<!-- nav -->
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
<!-- =====================================================
     PAGE HEADER
===================================================== -->
<section class="page-header">
    <div class="container">
        <span class="page-badge">
            LEGAL INFORMATION
        </span>
        <h1>
            Terms & <span>Conditions</span>
        </h1>
        <p>
            Please read these terms carefully before using
            the Home Service Booking System.
        </p>
    </div>
</section>
<!-- =====================================================
     MAIN CONTENT
===================================================== -->
<section class="terms-section">
    <div class="container terms-layout">
        <!-- =================================================
             SIDEBAR
        ================================================== -->
        <aside class="terms-sidebar">
            <div class="sidebar-card">
                <span class="section-label">
                    QUICK NAVIGATION
                </span>
                <h3>
                    Terms Overview
                </h3>
                <a href="#acceptance">
                    01. Acceptance
                </a>
                <a href="#services">
                    02. Services
                </a>
                <a href="#account">
                    03. User Account
                </a>
                <a href="#booking">
                    04. Booking
                </a>
                <a href="#payment">
                    05. Payment
                </a>
                <a href="#cancellation">
                    06. Cancellation
                </a>
                <a href="#provider">
                    07. Service Provider
                </a>
                <a href="#responsibility">
                    08. User Responsibility
                </a>
                <a href="#privacy">
                    09. Privacy
                </a>
                <a href="#liability">
                    10. Liability
                </a>
                <a href="#changes">
                    11. Changes
                </a>
                <a href="#contact">
                    12. Contact
                </a>
            </div>
            <div class="help-card">
                <div class="help-icon">
                    ?
                </div>
                <h3>
                    Need Help?
                </h3>
                <p>
                    If you have questions about these terms,
                    our support team can help you.
                </p>
                <a href="contact.php">
                    Contact Support →
                </a>
            </div>
        </aside>
        <!-- =================================================
             TERMS CONTENT
        ================================================== -->
        <main class="terms-content">
            <!-- INTRO -->
            <div class="intro-card">
                <div class="intro-icon">
                    ✓
                </div>
                <div>
                    <h2>
                        Welcome to Home Service
                    </h2>
                    <p>
                        These Terms & Conditions explain the
                        rules for using our home service booking
                        platform. By registering, browsing,
                        booking, or using our services, you agree
                        to follow these terms.
                    </p>
                </div>
            </div>
            <!-- 01 -->
            <article class="term-card"
                     id="acceptance">
                <div class="term-number">
                    01
                </div>
                <div>
                    <h2>
                        Acceptance of Terms
                    </h2>
                    <p>
                        By accessing or using the Home Service
                        Booking System, you confirm that you have
                        read, understood, and agreed to these
                        Terms & Conditions.
                    </p>
                    <p>
                        If you do not agree with any part of
                        these terms, please do not use the
                        platform or book a service.
                    </p>
                </div>
            </article>
            <!-- 02 -->
            <article class="term-card"
                     id="services">
                <div class="term-number">
                    02
                </div>
                <div>
                    <h2>
                        Our Services
                    </h2>
                    <p>
                        Home Service provides an online platform
                        that allows customers to discover and
                        request household services from available
                        service professionals.
                    </p>
                    <ul>
                        <li>
                            Electrician services
                        </li>
                        <li>
                            Plumbing services
                        </li>
                        <li>
                            Carpenter services
                        </li>
                        <li>
                            Cleaning services
                        </li>
                        <li>
                            AC and appliance repair
                        </li>
                        <li>
                            Other home maintenance services
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 03 -->
            <article class="term-card"
                     id="account">
                <div class="term-number">
                    03
                </div>
                <div>
                    <h2>
                        User Account
                    </h2>
                    <p>
                        Some features require you to create an
                        account. You are responsible for providing
                        accurate and updated information.
                    </p>
                    <ul>
                        <li>
                            Keep your login information secure.
                        </li>
                        <li>
                            Do not share your password with others.
                        </li>
                        <li>
                            Provide correct contact information.
                        </li>
                        <li>
                            Notify us if you suspect unauthorized
                            access to your account.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 04 -->
            <article class="term-card"
                     id="booking">
                <div class="term-number">
                    04
                </div>
                <div>
                    <h2>
                        Service Booking
                    </h2>
                    <p>
                        When making a booking, customers must
                        provide accurate service details, address,
                        preferred date, preferred time, and any
                        relevant information about the required
                        service.
                    </p>
                    <div class="info-box">
                        <strong>
                            Important:
                        </strong>
                        Service availability may depend on the
                        location, provider availability, date,
                        time, and type of service requested.
                    </div>
                </div>
            </article>
            <!-- 05 -->
            <article class="term-card"
                     id="payment">
                <div class="term-number">
                    05
                </div>
                <div>
                    <h2>
                        Payment
                    </h2>
                    <p>
                        Customers may be provided with different
                        payment options depending on the service
                        and system configuration.
                    </p>
                    <div class="payment-list">
                        <div>
                            <span>₹</span>
                            Cash Payment
                        </div>
                        <div>
                            <span>U</span>
                            UPI Payment
                        </div>
                        <div>
                            <span>C</span>
                            Card Payment
                        </div>
                    </div>
                    <p>
                        The final service amount may depend on the
                        actual work performed and any applicable
                        additional charges communicated during the
                        service.
                    </p>
                </div>
            </article>
            <!-- 06 -->
            <article class="term-card"
                     id="cancellation">
                <div class="term-number">
                    06
                </div>
                <div>
                    <h2>
                        Cancellation & Rescheduling
                    </h2>
                    <p>
                        Customers may cancel or request
                        rescheduling of a booking according to the
                        cancellation rules applicable to that
                        service.
                    </p>
                    <ul>
                        <li>
                            Cancellation should be made as early
                            as possible.
                        </li>
                        <li>
                            Repeated cancellations may affect
                            future booking availability.
                        </li>
                        <li>
                            A provider may also be unable to accept
                            a booking due to availability or
                            unforeseen circumstances.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 07 -->
            <article class="term-card"
                     id="provider">
                <div class="term-number">
                    07
                </div>
                <div>
                    <h2>
                        Service Providers
                    </h2>
                    <p>
                        Home Service may connect customers with
                        independent service professionals.
                    </p>
                    <p>
                        Providers are expected to perform services
                        professionally and follow applicable
                        platform rules.
                    </p>
                    <p>
                        Customers should provide the provider with
                        reasonable access to the location and
                        accurate information necessary to perform
                        the requested service.
                    </p>
                </div>
            </article>
            <!-- 08 -->
            <article class="term-card"
                     id="responsibility">
                <div class="term-number">
                    08
                </div>
                <div>
                    <h2>
                        User Responsibilities
                    </h2>
                    <p>
                        Users agree to use the platform
                        responsibly and only for lawful purposes.
                    </p>
                    <ul>
                        <li>
                            Do not provide false information.
                        </li>
                        <li>
                            Do not misuse the booking system.
                        </li>
                        <li>
                            Do not harass service providers.
                        </li>
                        <li>
                            Do not attempt unauthorized access.
                        </li>
                        <li>
                            Do not upload harmful or illegal
                            content.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 09 -->
            <article class="term-card"
                     id="privacy">
                <div class="term-number">
                    09
                </div>
                <div>
                    <h2>
                        Privacy & Personal Information
                    </h2>
                    <p>
                        Information provided during registration
                        and booking may be used to provide and
                        manage services, communicate with users,
                        process bookings, and improve the platform.
                    </p>
                    <p>
                        Users should review the platform's Privacy
                        Policy for additional information about
                        how personal information is handled.
                    </p>
                </div>
            </article>
            <!-- 10 -->
            <article class="term-card"
                     id="liability">
                <div class="term-number">
                    10
                </div>
                <div>
                    <h2>
                        Limitation of Liability
                    </h2>
                    <p>
                        Home Service acts as a platform for
                        connecting customers and service
                        professionals. While reasonable efforts may
                        be made to maintain service quality, we
                        cannot guarantee that every service will
                        meet every customer's expectations.
                    </p>
                    <p>
                        Users should communicate clearly with the
                        service provider regarding the work,
                        estimated price, timing, and other service
                        requirements.
                    </p>
                </div>
            </article>
            <!-- 11 -->
            <article class="term-card"
                     id="changes">
                <div class="term-number">
                    11
                </div>
                <div>
                    <h2>
                        Changes to These Terms
                    </h2>
                    <p>
                        We may update these Terms & Conditions
                        when necessary to reflect changes to our
                        platform, services, features, or policies.
                    </p>
                    <p>
                        Updated terms will be displayed on this
                        page along with the latest update date.
                    </p>
                </div>
            </article>
            <!-- 12 -->
            <article class="term-card"
                     id="contact">
                <div class="term-number">
                    12
                </div>
                <div>
                    <h2>
                        Contact Us
                    </h2>
                    <p>
                        If you have questions, complaints, or need
                        clarification about these Terms & Conditions,
                        please contact our support team.
                    </p>
                    <a href="contact.php"
                       class="contact-button">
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
                        Thank You
                    </h2>
                    <p>
                        Thank you for choosing Home Service.
                        We aim to make booking reliable home
                        services simple, convenient, and transparent.
                    </p>
                </div>
            </div>
        </main>
    </div>
</section>
<!-- ========================FOOTER============================= -->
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
