<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $page_title; ?>
    </title>
    <link rel="stylesheet" href="partner-privacy.css">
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
            --blue-light: #eff6ff;
            --blue-border: #bfdbfe;
            --shadow:
                0 18px 40px rgba(15, 23, 42, 0.08);
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family:
                Arial,
                Helvetica,
                sans-serif;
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
                rgba(255, 255, 255, 0.95);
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
        /* LOGO */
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
        /* NAV MENU */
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
        /* =========================================================
        BUTTONS
        ========================================================= */
        .nav-buttons {
            display: flex;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow:
                0 7px 0 #1744a0,
                0 14px 25px
                rgba(37, 99, 235, 0.22);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            background: var(--primary-dark);
            box-shadow:
                0 10px 0 #1744a0,
                0 20px 30px
                rgba(37, 99, 235, 0.28);
        }
        .btn-outline {
            background: white;
            color: var(--primary);
            border:
                1px solid var(--primary);
        }
        .btn-outline:hover {
            color: white;
            background: var(--primary);
        }
        /* =========================================================
        HERO
        ========================================================= */
        .privacy-hero {
            padding: 70px 0 60px;
            text-align: center;
            background:
                radial-gradient(
                    circle at 15% 20%,
                    rgba(37, 99, 235, 0.14),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 85% 30%,
                    rgba(37, 99, 235, 0.12),
                    transparent 30%
                ),
                linear-gradient(
                    135deg,
                    #f8fafc,
                    #eef5ff
                );
        }
        .hero-badge {
            display: inline-block;
            padding: 7px 15px;
            margin-bottom: 15px;
            border-radius: 30px;
            background: #dbeafe;
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .privacy-hero h1 {
            color: var(--secondary);
            font-size:
                clamp(42px, 5vw, 64px);
            line-height: 1.05;
            margin-bottom: 18px;
        }
        .privacy-hero h1 span {
            color: var(--primary);
        }
        .privacy-hero p {
            max-width: 680px;
            margin: auto;
            color: var(--muted);
            font-size: 17px;
        }
        .updated {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 15px;
            background: white;
            border:
                1px solid var(--border);
            border-radius: 20px;
            color: var(--muted);
            font-size: 12px;
            box-shadow:
                0 5px 15px
                rgba(15, 23, 42, 0.06);
        }
        /* =========================================================
        PRIVACY SECTION
        ========================================================= */
        .privacy-section {
            padding: 65px 0;
            background: var(--light);
        }
        .privacy-layout {
            display: grid;
            grid-template-columns:
                270px minmax(0, 1fr);
            gap: 30px;
            align-items: start;
        }
        /* =========================================================
        SIDEBAR
        ========================================================= */
        .privacy-sidebar {
            position: sticky;
            top: 105px;
            display: grid;
            gap: 20px;
        }
        .sidebar-card,
        .help-card {
            border-radius: 20px;
            border:
                1px solid var(--border);
            box-shadow:
                0 8px 0 #e2e8f0,
                0 18px 35px
                rgba(15, 23, 42, 0.08);
        }
        .sidebar-card {
            padding: 25px;
            background: white;
        }
        .section-label {
            display: inline-block;
            padding: 7px 12px;
            margin-bottom: 12px;
            border-radius: 20px;
            background: #dbeafe;
            color: var(--primary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .sidebar-card h3 {
            color: var(--secondary);
            font-size: 20px;
            margin-bottom: 16px;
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
        /* HELP CARD */
        .help-card {
            padding: 23px;
            background: var(--secondary);
            color: white;
            border-color: var(--secondary);
            box-shadow:
                0 8px 0 #020617,
                0 18px 35px
                rgba(15, 23, 42, 0.18);
        }
        .help-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            margin-bottom: 14px;
            border-radius: 13px;
            background:
                rgba(255, 255, 255, 0.12);
            color: #60a5fa;
            font-size: 20px;
            font-weight: 900;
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
        .privacy-content {
            display: grid;
            gap: 20px;
        }
        /* =========================================================
        INTRO CARD
        ========================================================= */
        .intro-card {
            display: flex;
            gap: 18px;
            padding: 28px;
            background: var(--blue-light);
            border:
                1px solid var(--blue-border);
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
        PRIVACY CARD
        ========================================================= */
        .privacy-card {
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
        .privacy-card:hover {
            transform: translateY(-4px);
            box-shadow:
                0 11px 0 #dbeafe,
                0 25px 40px
                rgba(15, 23, 42, 0.11);
        }
        .privacy-number {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: #dbeafe;
            color: var(--primary);
            font-size: 14px;
            font-weight: 900;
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
        /* =========================================================
        LIST
        ========================================================= */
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
        /* =========================================================
        INFO BOX
        ========================================================= */
        .info-box {
            margin: 18px 0;
            padding: 15px 18px;
            border-left:
                4px solid var(--primary);
            border-radius: 10px;
            background: var(--blue-light);
            color: var(--muted);
            font-size: 13px;
        }
        .info-box strong {
            color: var(--primary);
        }
        /* =========================================================
        SECURITY GRID
        ========================================================= */
        .security-grid {
            display: grid;
            grid-template-columns:
                repeat(2, 1fr);
            gap: 12px;
            margin: 20px 0;
        }
        .security-grid div {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px;
            border:
                1px solid var(--border);
            border-radius: 12px;
            color: var(--secondary);
            font-size: 12px;
            font-weight: 700;
        }
        .security-grid span {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            border-radius: 8px;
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
        /* =========================================================
        FOOTER
        ========================================================= */
        .footer {
            background: var(--secondary);
            color: white;
            padding: 45px 0 20px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns:
                1.5fr 1fr 1fr 1fr;
            gap: 40px;
        }
        .footer-logo {
            color: white;
            margin-bottom: 15px;
        }
        .footer-brand p {
            max-width: 300px;
            color: #94a3b8;
            font-size: 13px;
        }
        .footer-column {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .footer-column h3 {
            color: white;
            font-size: 15px;
            margin-bottom: 6px;
        }
        .footer-column a {
            color: #94a3b8;
            font-size: 12px;
            transition: 0.3s;
        }
        .footer-column a:hover {
            color: #60a5fa;
            transform: translateX(3px);
        }
        .footer-bottom {
            margin-top: 35px;
            padding-top: 18px;
            border-top:
                1px solid #1e293b;
            text-align: center;
        }
        .footer-bottom p {
            color: #64748b;
            font-size: 11px;
        }
        /* =========================================================
        TABLET
        ========================================================= */
        @media (max-width: 950px) {
            .nav-menu {
                gap: 14px;
            }
            .privacy-layout {
                grid-template-columns: 1fr;
            }
            .privacy-sidebar {
                position: static;
                grid-template-columns:
                    1fr 1fr;
            }
            .sidebar-card {
                grid-column: 1 / -1;
            }
            .footer-grid {
                grid-template-columns:
                    repeat(2, 1fr);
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
            .privacy-hero {
                padding: 45px 0;
            }
            .privacy-hero h1 {
                font-size: 38px;
            }
            .privacy-hero p {
                font-size: 14px;
            }
            .privacy-section {
                padding: 45px 0;
            }
            .privacy-sidebar {
                grid-template-columns: 1fr;
            }
            .sidebar-card {
                grid-column: auto;
            }
            .intro-card {
                flex-direction: column;
                padding: 22px;
            }
            .intro-card h2 {
                font-size: 21px;
            }
            .privacy-card {
                grid-template-columns: 1fr;
                padding: 23px;
                gap: 14px;
            }
            .privacy-card h2 {
                font-size: 21px;
            }
            .security-grid {
                grid-template-columns: 1fr;
            }
            .agreement-card {
                align-items: flex-start;
                padding: 23px;
            }
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 28px;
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
            .privacy-hero h1 {
                font-size: 32px;
            }
            .privacy-card {
                padding: 20px;
            }
            .privacy-card h2 {
                font-size: 19px;
            }
        }
    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
</head>
<body>
<!-- =====================================================
     NAV
===================================================== -->
<header class="navbar">
    <div class="container nav-container">
        <a href="index.php" class="logo">
            <span>HOME</span>
            <small>SERVICE</small>
        </a>
        <nav class="nav-menu">
            <a href="../index.php" class="active">
                Home
            </a>
            <a href="service.php">
                Services
            </a>
            <a href="about.php">
                About
            </a>
            <a href="contact.php">
                Contact
            </a>
            <a href="Order.php">
                Order
            </a>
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
<section class="privacy-hero">
    <div class="container">
        <span class="hero-badge">
            PARTNER PRIVACY
        </span>
        <h1>
            Privacy <span>Policy</span>
        </h1>
        <p>
            We respect your privacy and are committed to
            protecting the information provided by our
            service partners.
        </p>
    </div>
</section>
<!-- =====================================================
     MAIN CONTENT
===================================================== -->
<section class="privacy-section">
    <div class="container privacy-layout">
        <!-- =================================================
             SIDEBAR
        ================================================== -->
        <aside class="privacy-sidebar">
            <div class="sidebar-card">
                <span class="section-label">
                    QUICK NAVIGATION
                </span>
                <h3>
                    Privacy Overview
                </h3>
                <a href="#introduction">
                    01. Introduction
                </a>
                <a href="#information">
                    02. Information We Collect
                </a>
                <a href="#use">
                    03. How We Use Information
                </a>
                <a href="#booking">
                    04. Partner & Booking Information
                </a>
                <a href="#sharing">
                    05. Information Sharing
                </a>
                <a href="#security">
                    06. Data Security
                </a>
                <a href="#retention">
                    07. Data Retention
                </a>
                <a href="#rights">
                    08. Partner Rights
                </a>
                <a href="#cookies">
                    09. Cookies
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
                    If you have questions about your partner
                    information or privacy, contact our team.
                </p>
                <a href="contact.php">
                    Contact Support →
                </a>
            </div>
        </aside>
        <!-- =================================================
             PRIVACY CONTENT
        ================================================== -->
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
                        This Privacy Policy explains how Home
                        Service may collect, use, store, and
                        protect information provided by service
                        partners using our platform.
                    </p>
                </div>
            </div>
            <!-- 01 -->
            <article class="privacy-card"
                     id="introduction">
                <div class="privacy-number">
                    01
                </div>
                <div>
                    <h2>
                        Introduction
                    </h2>
                    <p>
                        Home Service provides a platform that
                        connects customers with professionals
                        offering home-related services.
                    </p>
                    <p>
                        This Privacy Policy applies to
                        information provided by professionals
                        who register, apply, communicate, or
                        provide services through the platform.
                    </p>
                </div>
            </article>
            <!-- 02 -->
            <article class="privacy-card"
                     id="information">
                <div class="privacy-number">
                    02
                </div>
                <div>
                    <h2>
                        Information We Collect
                    </h2>
                    <p>
                        When you apply or register as a partner,
                        we may collect information necessary to
                        manage your professional profile and
                        service activities.
                    </p>
                    <ul>
                        <li>
                            Full name
                        </li>
                        <li>
                            Phone number
                        </li>
                        <li>
                            Email address
                        </li>
                        <li>
                            Service category
                        </li>
                        <li>
                            Professional experience
                        </li>
                        <li>
                            Service-related information
                        </li>
                        <li>
                            Communication and support information
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 03 -->
            <article class="privacy-card"
                     id="use">
                <div class="privacy-number">
                    03
                </div>
                <div>
                    <h2>
                        How We Use Your Information
                    </h2>
                    <p>
                        Partner information may be used to
                        operate and improve the Home Service
                        platform.
                    </p>
                    <ul>
                        <li>
                            Create and manage your partner profile.
                        </li>
                        <li>
                            Review partner applications.
                        </li>
                        <li>
                            Connect you with suitable customers.
                        </li>
                        <li>
                            Manage service requests and bookings.
                        </li>
                        <li>
                            Communicate important service updates.
                        </li>
                        <li>
                            Provide customer and partner support.
                        </li>
                        <li>
                            Improve platform functionality.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 04 -->
            <article class="privacy-card"
                     id="booking">
                <div class="privacy-number">
                    04
                </div>
                <div>
                    <h2>
                        Partner & Booking Information
                    </h2>
                    <p>
                        When a partner accepts or performs a
                        service, information related to the
                        booking may be processed to help manage
                        the service.
                    </p>
                    <div class="info-box">
                        <strong>
                            Important:
                        </strong>
                        Only information reasonably necessary
                        for operating the service platform should
                        be provided through your partner account.
                    </div>
                    <p>
                        Partners should avoid submitting
                        unnecessary personal or confidential
                        information about customers through
                        the platform.
                    </p>
                </div>
            </article>
            <!-- 05 -->
            <article class="privacy-card"
                     id="sharing">
                <div class="privacy-number">
                    05
                </div>
                <div>
                    <h2>
                        Information Sharing
                    </h2>
                    <p>
                        Home Service may share relevant
                        information when necessary to provide
                        and manage services through the platform.
                    </p>
                    <ul>
                        <li>
                            Information may be shared with customers
                            when required to arrange a service.
                        </li>
                        <li>
                            Information may be shared with service
                            partners involved in a booking.
                        </li>
                        <li>
                            Information may be processed by
                            technology or service providers supporting
                            the platform.
                        </li>
                        <li>
                            Information may be disclosed where
                            required by applicable law.
                        </li>
                    </ul>
                    <p>
                        We do not intend to share partner
                        information for unrelated purposes without
                        an appropriate reason or permission where
                        required.
                    </p>
                </div>
            </article>
            <!-- 06 -->
            <article class="privacy-card"
                     id="security">
                <div class="privacy-number">
                    06
                </div>
                <div>
                    <h2>
                        Data Security
                    </h2>
                    <p>
                        We take reasonable measures to protect
                        partner information from unauthorized
                        access, misuse, alteration, or disclosure.
                    </p>
                    <div class="security-grid">
                        <div>
                            <span>
                                ✓
                            </span>
                            Account Protection
                        </div>
                        <div>
                            <span>
                                ✓
                            </span>
                            Secure Data Handling
                        </div>
                        <div>
                            <span>
                                ✓
                            </span>
                            Access Control
                        </div>
                        <div>
                            <span>
                                ✓
                            </span>
                            Platform Monitoring
                        </div>
                    </div>
                    <p>
                        Partners are also responsible for keeping
                        their account credentials secure and
                        should immediately report suspected
                        unauthorized access.
                    </p>
                </div>
            </article>
            <!-- 07 -->
            <article class="privacy-card"
                     id="retention">
                <div class="privacy-number">
                    07
                </div>
                <div>
                    <h2>
                        Data Retention
                    </h2>
                    <p>
                        Partner information may be retained for
                        as long as reasonably necessary to operate
                        the platform, maintain service records,
                        resolve disputes, meet legal requirements,
                        and protect the interests of the platform
                        and its users.
                    </p>
                    <p>
                        When information is no longer required,
                        appropriate steps may be taken to delete
                        or securely dispose of it, subject to
                        applicable requirements.
                    </p>
                </div>
            </article>
            <!-- 08 -->
            <article class="privacy-card"
                     id="rights">
                <div class="privacy-number">
                    08
                </div>
                <div>
                    <h2>
                        Partner Privacy Rights
                    </h2>
                    <p>
                        Depending on applicable law, partners may
                        have rights regarding their personal
                        information.
                    </p>
                    <ul>
                        <li>
                            Request information about stored data.
                        </li>
                        <li>
                            Request correction of inaccurate
                            information.
                        </li>
                        <li>
                            Request deletion where applicable.
                        </li>
                        <li>
                            Ask questions about how information
                            is used.
                        </li>
                        <li>
                            Contact us regarding privacy concerns.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 09 -->
            <article class="privacy-card"
                     id="cookies">
                <div class="privacy-number">
                    09
                </div>
                <div>
                    <h2>
                        Cookies & Technology
                    </h2>
                    <p>
                        The Home Service website may use cookies
                        or similar technologies to support
                        essential website functionality, improve
                        user experience, and understand how the
                        platform is used.
                    </p>
                    <p>
                        Browser settings may provide options to
                        manage or restrict cookies. Some website
                        features may not work correctly if certain
                        technologies are disabled.
                    </p>
                </div>
            </article>
            <!-- 10 -->
            <article class="privacy-card"
                     id="changes">
                <div class="privacy-number">
                    10
                </div>
                <div>
                    <h2>
                        Changes to This Privacy Policy
                    </h2>
                    <p>
                        Home Service may update this Privacy
                        Policy when changes are made to the
                        platform, services, technology, or
                        applicable requirements.
                    </p>
                    <p>
                        The latest update date will be displayed
                        at the top of this page.
                    </p>
                </div>
            </article>
            <!-- 11 -->
            <article class="privacy-card"
                     id="contact">
                <div class="privacy-number">
                    11
                </div>
                <div>
                    <h2>
                        Contact Us
                    </h2>
                    <p>
                        If you have questions about this Privacy
                        Policy or how your partner information is
                        handled, please contact the Home Service
                        support team.
                    </p>
                    <a href="contact.php"
                       class="contact-button">
                        Contact Support →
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
                        Thank you for being part of the Home
                        Service partner network. We are committed
                        to handling partner information responsibly
                        and transparently.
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
                <a href="index.php"
                   class="logo footer-logo">
                    <span>HOME</span>
                    <small>SERVICE</small>
                </a>
                <p>
                    Reliable and professional home services
                    whenever you need them.
                </p>
            </div>
            <div class="footer-column">
                <h3>
                    Company
                </h3>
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
                <h3>
                    For Customers
                </h3>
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
                <h3>
                    For Partners
                </h3>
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
