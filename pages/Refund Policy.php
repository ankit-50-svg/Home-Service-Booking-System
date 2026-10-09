<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet"
          href="assets/css/refund-policy.css">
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
                    0 14px 25px rgba(37, 99, 235, 0.25);
            }
            .btn-primary:hover {
                transform: translateY(-3px);
                background: var(--primary-dark);
                box-shadow:
                    0 11px 0 #1744a0,
                    0 20px 30px rgba(37, 99, 235, 0.3);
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
                font-size: clamp(40px, 5vw, 64px);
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
                    0 5px 15px rgba(15, 23, 42, 0.06);
            }
            /* =========================================================
            REFUND SECTION
            ========================================================= */
            .refund-section {
                padding: 65px 0;
                background: var(--light);
            }
            .refund-layout {
                display: grid;
                grid-template-columns: 270px minmax(0, 1fr);
                gap: 30px;
                align-items: start;
            }
            /* =========================================================
            SIDEBAR
            ========================================================= */
            .refund-sidebar {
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
                box-shadow:
                    0 8px 0 #e2e8f0,
                    0 18px 35px rgba(15, 23, 42, 0.08);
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
                box-shadow:
                    0 8px 0 #020617,
                    0 18px 35px rgba(15, 23, 42, 0.18);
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
            /* =========================================================
            CONTENT
            ========================================================= */
            .refund-content {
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
                border: 1px solid #bfdbfe;
                border-radius: 22px;
                box-shadow:
                    0 8px 0 #dbeafe,
                    0 18px 35px rgba(37, 99, 235, 0.08);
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
            REFUND CARD
            ========================================================= */
            .refund-card {
                display: grid;
                grid-template-columns: 58px 1fr;
                gap: 20px;
                padding: 30px;
                background: white;
                border: 1px solid var(--border);
                border-radius: 22px;
                box-shadow:
                    0 8px 0 #e2e8f0,
                    0 18px 35px rgba(15, 23, 42, 0.08);
                transition: 0.3s;
                scroll-margin-top: 100px;
            }
            .refund-card:hover {
                transform: translateY(-5px);
                box-shadow:
                    0 12px 0 #dbeafe,
                    0 25px 40px rgba(15, 23, 42, 0.12);
            }
            .refund-number {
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
            .refund-card h2 {
                color: var(--secondary);
                font-size: 23px;
                margin-bottom: 10px;
            }
            .refund-card p {
                color: var(--muted);
                font-size: 14px;
                margin-bottom: 12px;
            }
            .refund-card p:last-child {
                margin-bottom: 0;
            }
            .refund-card ul {
                list-style: none;
                display: grid;
                gap: 9px;
                margin-top: 14px;
            }
            .refund-card li {
                position: relative;
                padding-left: 22px;
                color: var(--muted);
                font-size: 13px;
            }
            .refund-card li::before {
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
                border-left: 4px solid var(--primary);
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
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
                margin: 20px 0;
            }
            .payment-list div {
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
            PROCESS BOX
            ========================================================= */
            .process-box {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 12px;
                margin-top: 20px;
            }
            .process-box div {
                padding: 15px 10px;
                text-align: center;
                background: #f8fafc;
                border: 1px solid var(--border);
                border-radius: 14px;
            }
            .process-box strong {
                display: grid;
                place-items: center;
                width: 32px;
                height: 32px;
                margin: 0 auto 7px;
                border-radius: 50%;
                background: var(--primary);
                color: white;
                font-size: 11px;
            }
            .process-box span {
                color: var(--muted);
                font-size: 11px;
                font-weight: 700;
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
                    0 12px 22px rgba(37, 99, 235, 0.2);
                transition: 0.3s;
            }
            .contact-button:hover {
                transform: translateY(-3px);
            }
            /* =========================================================
            FINAL CARD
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
                    0 25px 45px rgba(37, 99, 235, 0.25);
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
            /* =========================================================
            FOOTER
            ========================================================= */
            .footer {
                background: var(--secondary);
                color: white;
                padding: 55px 0 20px;
            }
            .footer-grid {
                display: grid;
                grid-template-columns:
                    1.5fr repeat(3, 1fr);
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
                .refund-layout {
                    grid-template-columns: 1fr;
                }
                .refund-sidebar {
                    position: static;
                    grid-template-columns: 1fr 1fr;
                }
                .sidebar-card {
                    grid-column: 1 / -1;
                }
                .footer-grid {
                    grid-template-columns: repeat(2, 1fr);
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
                .refund-section {
                    padding: 45px 0;
                }
                .refund-sidebar {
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
                .refund-card {
                    grid-template-columns: 1fr;
                    padding: 23px;
                    gap: 14px;
                }
                .refund-card h2 {
                    font-size: 21px;
                }
                .payment-list {
                    grid-template-columns: 1fr;
                }
                .process-box {
                    grid-template-columns: repeat(2, 1fr);
                }
                .agreement-card {
                    align-items: flex-start;
                    padding: 23px;
                }
                .footer-grid {
                    grid-template-columns: 1fr 1fr;
                    gap: 30px 20px;
                }
                .footer-brand {
                    grid-column: 1 / -1;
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
                .refund-card {
                    padding: 20px;
                }
                .refund-card h2 {
                    font-size: 19px;
                }
                .process-box {
                    grid-template-columns: 1fr;
                }
                .footer-grid {
                    grid-template-columns: 1fr;
                }
            }
          </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
</head>
<body>
<!-- =====================================================
     NAVBAR
===================================================== -->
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
            <a href="login.php"
               class="btn btn-outline">
                Login
            </a>
            <a href="sign.php"
               class="btn btn-primary">
                Sign In
            </a>
        </div>
    </div>
</header>
<!-- =====================================================
     PAGE HEADER
===================================================== -->
<section class="page-header">
    <div class="container">
        <span class="page-badge">
            COMPANY POLICY
        </span>
        <h1>
            Refund <span>Policy</span>
        </h1>
        <p>
            Please read our refund policy carefully before
            booking or using a home service.
        </p>
    </div>
</section>
<!-- =====================================================
     MAIN REFUND CONTENT
===================================================== -->
<section class="refund-section">
    <div class="container refund-layout">
        <!-- =================================================
             SIDEBAR
        ================================================== -->
        <aside class="refund-sidebar">
            <div class="sidebar-card">
                <span class="section-label">
                    QUICK NAVIGATION
                </span>
                <h3>
                    Refund Overview
                </h3>
                <a href="#introduction">
                    01. Introduction
                </a>
                <a href="#eligibility">
                    02. Refund Eligibility
                </a>
                <a href="#cancellation">
                    03. Cancellation Refund
                </a>
                <a href="#service">
                    04. Service Issue
                </a>
                <a href="#payment">
                    05. Payment Refund
                </a>
                <a href="#processing">
                    06. Refund Processing
                </a>
                <a href="#nonrefund">
                    07. Non-Refundable Cases
                </a>
                <a href="#provider">
                    08. Provider Cancellation
                </a>
                <a href="#dispute">
                    09. Refund Disputes
                </a>
                <a href="#changes">
                    10. Policy Changes
                </a>
                <a href="#contact">
                    11. Contact Us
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
                    If you have questions about a refund,
                    our support team can help you.
                </p>
                <a href="contact.php">
                    Contact Support →
                </a>
            </div>
        </aside>
        <!-- =================================================
             REFUND CONTENT
        ================================================== -->
        <main class="refund-content">
            <!-- INTRODUCTION -->
            <div class="intro-card"
                 id="introduction">
                <div class="intro-icon">
                    ₹
                </div>
                <div>
                    <h2>
                        Home Service Refund Policy
                    </h2>
                    <p>
                        This Refund Policy explains how refunds
                        may be handled for bookings and payments
                        made through the Home Service Booking
                        System.
                    </p>
                </div>
            </div>
            <!-- 01 -->
            <article class="refund-card">
                <div class="refund-number">
                    01
                </div>
                <div>
                    <h2>
                        Introduction
                    </h2>
                    <p>
                        Home Service aims to provide customers
                        with a simple, reliable, and transparent
                        booking experience.
                    </p>
                    <p>
                        If a customer is eligible for a refund,
                        the refund will be processed according
                        to the applicable booking and payment
                        conditions.
                    </p>
                </div>
            </article>
            <!-- 02 -->
            <article class="refund-card"
                     id="eligibility">
                <div class="refund-number">
                    02
                </div>
                <div>
                    <h2>
                        Refund Eligibility
                    </h2>
                    <p>
                        A customer may be eligible for a refund
                        in situations such as:
                    </p>
                    <ul>
                        <li>
                            A booking is cancelled according to
                            the applicable cancellation rules.
                        </li>
                        <li>
                            The service provider is unable to
                            complete the confirmed booking.
                        </li>
                        <li>
                            A payment was successfully deducted
                            but the booking was not created.
                        </li>
                        <li>
                            A technical or payment-related issue
                            resulted in an incorrect charge.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 03 -->
            <article class="refund-card"
                     id="cancellation">
                <div class="refund-number">
                    03
                </div>
                <div>
                    <h2>
                        Refund for Cancellation
                    </h2>
                    <p>
                        If a customer cancels a booking, the
                        refund amount may depend on the timing
                        of the cancellation and the applicable
                        cancellation policy.
                    </p>
                    <div class="info-box">
                        <strong>
                            Important:
                        </strong>
                        Cancellation charges, if applicable,
                        may be deducted before the remaining
                        amount is refunded.
                    </div>
                </div>
            </article>
            <!-- 04 -->
            <article class="refund-card"
                     id="service">
                <div class="refund-number">
                    04
                </div>
                <div>
                    <h2>
                        Refund Due to Service Issues
                    </h2>
                    <p>
                        If a customer experiences a significant
                        issue with a booked service, the customer
                        may contact Home Service support for
                        assistance.
                    </p>
                    <p>
                        The request may be reviewed based on the
                        booking details, payment information,
                        service status, and information provided
                        by the customer and service professional.
                    </p>
                </div>
            </article>
            <!-- 05 -->
            <article class="refund-card"
                     id="payment">
                <div class="refund-number">
                    05
                </div>
                <div>
                    <h2>
                        Payment Refunds
                    </h2>
                    <p>
                        Refunds may apply to payments made through
                        supported payment methods.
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
                        The refund method may depend on the
                        original payment method and the payment
                        system used for the transaction.
                    </p>
                </div>
            </article>
            <!-- 06 -->
            <article class="refund-card"
                     id="processing">
                <div class="refund-number">
                    06
                </div>
                <div>
                    <h2>
                        Refund Processing Time
                    </h2>
                    <p>
                        Once a refund is approved, the processing
                        time may depend on the payment method,
                        bank, payment provider, or other financial
                        institution.
                    </p>
                    <div class="process-box">
                        <div>
                            <strong>
                                01
                            </strong>
                            <span>
                                Refund Request
                            </span>
                        </div>
                        <div>
                            <strong>
                                02
                            </strong>
                            <span>
                                Review
                            </span>
                        </div>
                        <div>
                            <strong>
                                03
                            </strong>
                            <span>
                                Approval
                            </span>
                        </div>
                        <div>
                            <strong>
                                04
                            </strong>
                            <span>
                                Refund
                            </span>
                        </div>
                    </div>
                </div>
            </article>
            <!-- 07 -->
            <article class="refund-card"
                     id="nonrefund">
                <div class="refund-number">
                    07
                </div>
                <div>
                    <h2>
                        Non-Refundable Situations
                    </h2>
                    <p>
                        A refund may not be available in every
                        situation.
                    </p>
                    <ul>
                        <li>
                            The customer provided incorrect
                            booking information.
                        </li>
                        <li>
                            The customer was unavailable at the
                            scheduled service location.
                        </li>
                        <li>
                            The service was completed as agreed.
                        </li>
                        <li>
                            The customer cancelled outside the
                            applicable refund conditions.
                        </li>
                        <li>
                            Additional charges were accepted
                            during the service.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 08 -->
            <article class="refund-card"
                     id="provider">
                <div class="refund-number">
                    08
                </div>
                <div>
                    <h2>
                        Provider Cancellation
                    </h2>
                    <p>
                        If a service professional cancels a
                        confirmed booking and the customer has
                        already made an eligible online payment,
                        Home Service may initiate a refund
                        according to the applicable payment rules.
                    </p>
                    <p>
                        Customers may also be offered an option
                        to reschedule the service where available.
                    </p>
                </div>
            </article>
            <!-- 09 -->
            <article class="refund-card"
                     id="dispute">
                <div class="refund-number">
                    09
                </div>
                <div>
                    <h2>
                        Refund Disputes
                    </h2>
                    <p>
                        If you believe you are eligible for a
                        refund but have not received it, please
                        contact our support team with your booking
                        and payment details.
                    </p>
                    <ul>
                        <li>
                            Booking ID
                        </li>
                        <li>
                            Registered mobile number
                        </li>
                        <li>
                            Payment reference number
                        </li>
                        <li>
                            Date of booking
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 10 -->
            <article class="refund-card"
                     id="changes">
                <div class="refund-number">
                    10
                </div>
                <div>
                    <h2>
                        Changes to Refund Policy
                    </h2>
                    <p>
                        Home Service may update this Refund
                        Policy when required to reflect changes
                        in our services, payment systems,
                        cancellation rules, or business policies.
                    </p>
                    <p>
                        The latest version will be published on
                        this page with the updated date.
                    </p>
                </div>
            </article>
            <!-- 11 -->
            <article class="refund-card"
                     id="contact">
                <div class="refund-number">
                    11
                </div>
                <div>
                    <h2>
                        Contact Us
                    </h2>
                    <p>
                        If you have questions about a refund,
                        payment, or booking cancellation, please
                        contact our support team.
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
                        Our Commitment
                    </h2>
                    <p>
                        We aim to make our refund process clear,
                        fair, and easy to understand for our
                        customers.
                    </p>
                </div>
            </div>
        </main>
    </div>
</section>
<!-- =====================================================
     FOOTER
===================================================== -->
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
                <a href="about.php">
                    About Us
                </a>
                <a href="trem & condition.php">
                    Terms & Conditions
                </a>
                <a href="Privacy & Policy.php">
                    Privacy Policy
                </a>
                <a href="Cancellation Policy.php">
                    Cancellation Policy
                </a>
                <a href="Refund Policy.php">
                    Refund Policy
                </a>
                <a href="Career.php">
                    Career
                </a>
            </div>
            <div class="footer-column">
                <h3>For Customers</h3>
                <a href="Blog.php">
                    Blog
                </a>
                <a href="contact.php">
                    Contact Us
                </a>
                <a href="Order.php">
                    Book Service
                </a>
                <a href="service.php">
                    Services
                </a>
            </div>
            <div class="footer-column">
                <h3>For Partners</h3>
                <a href="Partner With Us.php">
                    Partner With Us
                </a>
                <a href="Privacy Policy.php">
                    Privacy Policy
                </a>
                <a href="Agreement Policy.php">
                    Agreement Policy
                </a>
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
