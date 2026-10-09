<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> AGREEMENT POLICY</title>
    <link rel="stylesheet" href="../assets/css/agreement-policy.css">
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
                0 12px 0 rgba(15, 23, 42, 0.08),
                0 25px 40px rgba(15, 23, 42, 0.12);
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

 /* navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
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

 /* button */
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
            color: white;
            background: var(--primary);
            box-shadow:
                0 7px 0 #1744a0,
                0 14px 25px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            background: var(--primary-dark);
            box-shadow:
                0 10px 0 #1744a0,
                0 20px 30px rgba(37, 99, 235, 0.3);
        }

        .btn-outline {
            color: var(--primary);
            background: white;
            border: 1px solid var(--primary);
        }

        .btn-outline:hover {
            color: white;
            background: var(--primary);
        }

 /* page haeder */
        .page-header {
            padding: 65px 0 55px;
            text-align: center;
            background:
                radial-gradient( circle at 80% 20%, rgba(37, 99, 235, 0.15), transparent 30%),
                linear-gradient( 135deg, #f8fafc, #eef5ff);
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
            box-shadow:
                0 5px 15px rgba(15, 23, 42, 0.06);
        }

 /* main section */
        .agreement-section {
            padding: 65px 0;
        }

        .agreement-layout {
            display: grid;
            grid-template-columns: 270px minmax(0, 1fr);
            gap: 30px;
            align-items: start;
        }

 /* side bar */
        .agreement-sidebar {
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

 /* hel card */
        .help-card {
            padding: 22px;
            background: var(--secondary);
            color: white;
            border-color: var(--secondary);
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

 /* content */
        .agreement-content {
            display: grid;
            gap: 20px;
        }

 /* intro card */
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

 /* sgreement card */
        .agreement-card {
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

        .agreement-card:hover {
            transform: translateY(-5px);
            box-shadow:
                0 12px 0 #dbeafe,
                0 25px 40px rgba(15, 23, 42, 0.12);
        }

        .agreement-number {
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

        .agreement-card h2 {
            color: var(--secondary);
            font-size: 23px;
            margin-bottom: 10px;
        }

        .agreement-card p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 12px;
        }

        .agreement-card p:last-child {
            margin-bottom: 0;
        }

        .agreement-card ul {
            list-style: none;
            display: grid;
            gap: 9px;
            margin-top: 14px;
        }

        .agreement-card li {
            position: relative;
            padding-left: 22px;
            color: var(--muted);
            font-size: 13px;
        }

        .agreement-card li::before {
            content: "✓";
            position: absolute;
            left: 0;
        color: var(--primary);
            font-weight: 900;
        }

 /* info box */
        .info-box {
            margin: 18px 0;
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

 /* payment */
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

 /* contact button */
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

 /* final card */
        .final-card {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 28px;
            border-radius: 22px;
            background:linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            box-shadow: 0 10px 0 #1744a0,0 25px 45px rgba(37, 99, 235, 0.25);
        }

        .final-icon {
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

        .final-card h2 {
            font-size: 22px;
            margin-bottom: 4px;
        }

        .final-card p {
            color: #dbeafe;
            font-size: 13px;
        }

 /* footer */
        .footer {
            background: var(--secondary);
            color: white;
            padding: 45px 0 20px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns:
                1.4fr 1fr 1fr 1fr;
            gap: 35px;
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
            margin-bottom: 5px;
            font-size: 15px;
            color: white;
        }

        .footer-column a {
            color: #94a3b8;
            font-size: 12px;
            transition: 0.3s;
        }

        .footer-column a:hover {
            color: #60a5fa;
        }

        .footer-bottom {
            margin-top: 35px;
            padding-top: 18px;
            border-top: 1px solid #1e293b;
            text-align: center;
        }

        .footer-bottom p {
            color: #64748b;
            font-size: 11px;
        }

 /* table */
        @media (max-width: 950px) {
            .nav-menu {
                gap: 14px;
            }

            .agreement-layout {
                grid-template-columns: 1fr;
            }

            .agreement-sidebar {
                position: static;
                grid-template-columns: 1fr 1fr;
            }

            .sidebar-card {
                grid-column: 1 / -1;
            }

            .footer-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }
        }

 /* mobile */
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

            .agreement-section {
                padding: 45px 0;
            }

            .agreement-sidebar {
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

            .agreement-card {
                grid-template-columns: 1fr;
                padding: 23px;
                gap: 14px;
            }

            .agreement-card h2 {
                font-size: 21px;
            }

            .payment-list {
                grid-template-columns: 1fr;
            }

            .final-card {
                align-items: flex-start;
                padding: 23px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
        }

 /* small mobile */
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
            .agreement-card {
                padding: 20px;
            }
            .agreement-card h2 {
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
 <!-- page header -->
<section class="page-header">
    <div class="container">
        <span class="page-badge">
            PARTNER INFORMATION
        </span>
        <h1>
            Partner <span>Agreement Policy</span>
        </h1>
        <p>
            Please read these agreement terms carefully
            before joining Home Service as a service partner.
        </p>
    </div>
</section>
 <!-- main content -->
<section class="agreement-section">
    <div class="container agreement-layout">
 <!-- side bar -->
        <aside class="agreement-sidebar">
            <div class="sidebar-card">
                <span class="section-label">
                    QUICK NAVIGATION
                </span>
                <h3>
                    Agreement Overview
                </h3>
                <a href="#introduction">
                    01. Introduction
                </a>
                <a href="#eligibility">
                    02. Partner Eligibility
                </a>
                <a href="#registration">
                    03. Registration
                </a>
                <a href="#services">
                    04. Service Responsibilities
                </a>
                <a href="#customer">
                    05. Customer Interaction
                </a>
                <a href="#payment">
                    06. Payment & Earnings
                </a>
                <a href="#quality">
                    07. Quality Standards
                </a>
                <a href="#conduct">
                    08. Partner Conduct
                </a>
                <a href="#privacy">
                    09. Privacy & Data
                </a>
                <a href="#cancellation">
                    10. Cancellation
                </a>
                <a href="#termination">
                    11. Termination
                </a>
                <a href="#agreement">
                    12. Agreement
                </a>
            </div>
            <div class="help-card">
                <div class="help-icon">
                    ?
                </div>
                <h3>
                    Partner Support
                </h3>
                <p>
                    Need help understanding the partner
                    agreement or platform rules?
                </p>
                <a href="contact.php">
                    Contact Support →
                </a>
            </div>
        </aside>
 <!-- agreement comtent -->
        <main class="agreement-content">
            <!-- INTRO -->
            <div class="intro-card">
                <div class="intro-icon">
                    ✓
                </div>
                <div>
                    <h2>
                        Welcome to Home Service Partners
                    </h2>
                    <p>
                        This Agreement Policy explains the
                        responsibilities, expectations, and
                        general terms for professionals who
                        provide services through the Home Service
                        Booking System.
                    </p>
                </div>
            </div>
            <!-- 01 -->
            <article class="agreement-card" id="introduction">
                <div class="agreement-number">
                    01
                </div>
                <div>
                    <h2>
                        Introduction
                    </h2>
                    <p>
                        Home Service provides an online platform
                        that helps customers connect with
                        professionals for household services.
                    </p>
                    <p>
                        By registering or providing services
                        through the platform, a partner agrees to
                        follow this Agreement Policy and other
                        applicable platform rules.
                    </p>
                </div>
            </article>

            <!-- 02 -->
            <article class="agreement-card" id="eligibility">
                <div class="agreement-number">
                    02
                </div>
                <div>
                    <h2>
                        Partner Eligibility
                    </h2>
                    <p>
                        Partners should have the appropriate
                        skills, experience, and ability to provide
                        the services they select on the platform.
                    </p>
                    <ul>
                        <li>
                            Provide accurate personal information.
                        </li>
                        <li>
                            Provide correct professional details.
                        </li>
                        <li>
                            Have the required skills for selected
                            services.
                        </li>
                        <li>
                            Follow applicable local requirements.
                        </li>
                        <li>
                            Maintain professional behavior.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 03 -->
            <article class="agreement-card"
                     id="registration">
                <div class="agreement-number">
                    03
                </div>
                <div>
                    <h2>
                        Partner Registration
                    </h2>
                    <p>
                        Partners may be required to create an
                        account and provide information during
                        registration.
                    </p>
                    <div class="info-box">
                        <strong>
                            Important:
                        </strong>
                        All information submitted during partner
                        registration should be accurate, complete,
                        and kept up to date.
                    </div>
                    <p>
                        Home Service may request additional
                        information when required to verify a
                        partner account or service profile.
                    </p>
                </div>
            </article>

            <!-- 04 -->
            <article class="agreement-card"
                     id="services">
                <div class="agreement-number">
                    04
                </div>
                <div>
                    <h2>
                        Service Responsibilities
                    </h2>
                    <p>
                        Partners are responsible for completing
                        accepted service requests professionally
                        and according to the customer's confirmed
                        requirements.
                    </p>
                    <ul>
                        <li>
                            Arrive at the agreed location on time.
                        </li>
                        <li>
                            Perform the requested service
                            professionally.
                        </li>
                        <li>
                            Use appropriate tools and equipment.
                        </li>
                        <li>
                            Communicate clearly with customers.
                        </li>
                        <li>
                            Inform the customer about relevant
                            service requirements.
                        </li>
                    </ul>
                </div>
            </article>

            <!-- 05 -->
            <article class="agreement-card"
                     id="customer">
                <div class="agreement-number">
                    05
                </div>
                <div>
                    <h2>
                        Customer Interaction
                    </h2>
                    <p>
                        Partners must communicate respectfully
                        and professionally with customers.
                    </p>
                    <p>
                        Partners should not use abusive, offensive,
                        threatening, or inappropriate language
                        while communicating with customers.
                    </p>
                    <ul>
                        <li>
                            Respect customer privacy.
                        </li>
                        <li>
                            Respect customer property.
                        </li>
                        <li>
                            Explain service requirements clearly.
                        </li>
                        <li>
                            Avoid unnecessary disputes.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 06 -->
            <article class="agreement-card" id="payment">
                <div class="agreement-number">
                    06
                </div>
                <div>
                    <h2>
                        Payment & Partner Earnings
                    </h2>
                    <p>
                        Partner earnings may depend on the service
                        performed, applicable pricing, platform
                        rules, and payment arrangements.
                    </p>
                    <div class="payment-list">
                        <div>
                            <span>
                                ₹
                            </span>
                            Service Earnings
                        </div>
                        <div>
                            <span>
                                P
                            </span>
                            Platform Payment
                        </div>
                        <div>
                            <span>
                                ✓
                            </span>
                            Completed Service
                        </div>
                    </div>
                    <p>
                        Partners should follow the payment
                        procedures provided by Home Service and
                        should not misrepresent service charges to
                        customers.
                    </p>
                </div>
            </article>
            <!-- 07 -->
            <article class="agreement-card" id="quality">
                <div class="agreement-number">
                    07
                </div>
                <div>
                    <h2>
                        Quality Standards
                    </h2>
                    <p>
                        Partners are expected to maintain a
                        professional standard of service.
                    </p>
                    <ul>
                        <li>
                            Complete work carefully.
                        </li>
                        <li>
                            Maintain appropriate hygiene and
                            cleanliness.
                        </li>
                        <li>
                            Use suitable tools and materials.
                        </li>
                        <li>
                            Follow customer instructions where
                            reasonably possible.
                        </li>
                        <li>
                            Maintain good professional behavior.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 08 -->
            <article class="agreement-card" id="conduct">
                <div class="agreement-number">
                    08
                </div>
                <div>
                    <h2>
                        Partner Conduct
                    </h2>
                    <p>
                        Partners must use the Home Service
                        platform responsibly and honestly.
                    </p>
                    <ul>
                        <li>
                            Do not provide false information.
                        </li>
                        <li>
                            Do not misuse customer information.
                        </li>
                        <li>
                            Do not attempt unauthorized access.
                        </li>
                        <li>
                            Do not manipulate bookings or ratings.
                        </li>
                        <li>
                            Do not harass customers or other
                            partners.
                        </li>
                        <li>
                            Do not engage in unlawful activities
                            through the platform.
                        </li>
                    </ul>
                </div>
            </article>

            <!-- 09 -->
            <article class="agreement-card"
                     id="privacy">
                <div class="agreement-number">
                    09
                </div>
                <div>
                    <h2>
                        Privacy & Customer Data
                    </h2>
                    <p>
                        Partners may receive customer information
                        that is necessary to complete a service.
                    </p>
                    <p>
                        Customer information should only be used
                        for legitimate service-related purposes.
                    </p>
                    <div class="info-box">
                        <strong>
                            Privacy Rule:
                        </strong>
                        Partners must not sell, share, publish,
                        or misuse customer personal information.
                    </div>
                </div>
            </article>
            <!-- 10 -->
            <article class="agreement-card" id="cancellation">
                <div class="agreement-number">
                    10
                </div>
                <div>
                    <h2>
                        Booking Cancellation
                    </h2>
                    <p>
                        Partners should accept bookings only when
                        they are reasonably able to complete the
                        requested service.
                    </p>
                    <ul>
                        <li>
                            Avoid unnecessary booking
                            cancellations.
                        </li>
                        <li>
                            Inform the platform as early as
                            possible when unable to attend.
                        </li>
                        <li>
                            Do not repeatedly cancel confirmed
                            bookings without reasonable cause.
                        </li>
                    </ul>
                    <p>
                        Repeated cancellations or inappropriate
                        booking behavior may affect a partner's
                        platform access.
                    </p>
                </div>
            </article>

            <!-- 11 -->
            <article class="agreement-card"
                     id="termination">
                <div class="agreement-number">
                    11
                </div>
                <div>
                    <h2>
                        Suspension & Termination
                    </h2>
                    <p>
                        Home Service may review, suspend, or
                        terminate a partner account when there is
                        a serious violation of platform rules or
                        this agreement.
                    </p>
                    <ul>
                        <li>
                            Fraudulent activity.
                        </li>
                        <li>
                            Repeated customer complaints.
                        </li>
                        <li>
                            Misuse of customer information.
                        </li>
                        <li>
                            False registration information.
                        </li>
                        <li>
                            Serious misconduct.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 12 -->
            <article class="agreement-card" id="agreement">
                <div class="agreement-number">
                    12
                </div>
                <div>
                    <h2>
                        Agreement Confirmation
                    </h2>
                    <p>
                        By joining Home Service as a partner, you
                        acknowledge that you have read and
                        understood the general terms described in
                        this Agreement Policy.
                    </p>
                    <p>
                        Partners are expected to follow these rules
                        while using the platform and providing
                    services to customers.
                    </p>
                    <a href="contact.php"
                       class="contact-button">
                        Contact Partner Support →
                    </a>
                </div>
            </article>
            <!-- FINAL -->
            <div class="final-card">
                <div class="final-icon">
                    ✓
                </div>
                <div>
                    <h2>
                        Let's Work Together
                    </h2>
                    <p>
                        Thank you for your interest in becoming a
                        Home Service partner. We look forward to
                        building a reliable and professional service
                        network together.
                    </p>
                </div>
            </div>
        </main>
    </div>
</section>

<!-- footer -->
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
                <a href="service.php">Book Service</a>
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