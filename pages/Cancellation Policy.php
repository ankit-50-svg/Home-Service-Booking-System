 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title> CANCELLATION POLICY</title>
    <link rel="stylesheet" href="assets/css/cancellation-policy.css">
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

 /* navbar */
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

 /* button */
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

 /* page header */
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

 /* policy section */
            .policy-section {
                padding: 65px 0;
                background: var(--light);
            }

            .policy-layout {
                display: grid;
                grid-template-columns: 270px minmax(0, 1fr);
                gap: 30px;
                align-items: start;
            }

 /* sidebar */
            .policy-sidebar {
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

 /* content */
            .policy-content {
                display: grid;
                gap: 20px;
            }

 /* intro  */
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

 /* policy card */
            .policy-card {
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

            .policy-card:hover {
                transform: translateY(-5px);
                box-shadow:
                    0 12px 0 #dbeafe,
                    0 25px 40px rgba(15, 23, 42, 0.12);
            }

            .policy-number {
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

            .policy-card h2 {
                color: var(--secondary);
                font-size: 23px;
                margin-bottom: 10px;
            }

            .policy-card p {
                color: var(--muted);
                font-size: 14px;
                margin-bottom: 12px;
            }

            .policy-card p:last-child {
                margin-bottom: 0;
            }

            .policy-card ul {
                list-style: none;
                display: grid;
                gap: 9px;
                margin-top: 14px;
            }

            .policy-card li {
                position: relative;
                padding-left: 22px;
                color: var(--muted);
                font-size: 13px;
            }

            .policy-card li::before {
                content: "✓";
                position: absolute;
                left: 0;
                color: var(--primary);
            font-weight: 900;
            }

 /* info box */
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

 /* resecdule step */
            .steps {
                display: grid;
                gap: 12px;
                margin-top: 18px;
            }

            .step {
                display: flex;
                align-items: flex-start;
                gap: 12px;
                padding: 14px;
                border: 1px solid var(--border);
                border-radius: 14px;
                background: #ffffff;
            }

            .step > span {
                width: 32px;
                height: 32px;
                flex-shrink: 0;
                display: grid;
                place-items: center;
                border-radius: 10px;
                background: #dbeafe;
                color: var(--primary);
                font-weight: 900;
                font-size: 13px;
            }

            .step strong {
                display: block;
                color: var(--secondary);
                font-size: 14px;
                margin-bottom: 2px;
            }

            .step p {
                margin: 0;
                font-size: 12px;
            }

 /* refund grid */
            .refund-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
                margin: 20px 0;
            }

            .refund-item {
                padding: 18px;
                border: 1px solid var(--border);
                border-radius: 15px;
                background: white;
                box-shadow:
                    0 5px 0 #f1f5f9;
            }

            .refund-item > span {
                width: 38px;
                height: 38px;
                display: grid;
                place-items: center;
                border-radius: 11px;
                background: #dbeafe;
                color: var(--primary);
                font-weight: 900;
                margin-bottom: 12px;
            }

            .refund-item strong {
                display: block;
                color: var(--secondary);
                font-size: 14px;
                margin-bottom: 5px;
            }

            .refund-item p {
                color: var(--muted);
                font-size: 12px;
                margin: 0;
            }

 /* warinig box */
            .warning-box {
                margin-top: 18px;
                padding: 16px 18px;
                border-left: 4px solid var(--primary);
                border-radius: 10px;
                background: #eff6ff;
            }

            .warning-box strong {
                display: block;
                color: var(--primary);
                margin-bottom: 4px;
            }

            .warning-box p {
                color: var(--muted);
                font-size: 13px;
                margin: 0;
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
                box-shadow:
                    0 7px 0 #1744a0,
                    0 12px 22px rgba(37, 99, 235, 0.2);
                transition: 0.3s;
            }

            .contact-button:hover {
                transform: translateY(-3px);
            }

/* final agreement  */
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

 /* footer */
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

            .footer-brand p {
                color: #94a3b8;
                max-width: 280px;
                font-size: 14px;
            }

            .footer-logo {
                color: white;
                margin-bottom: 18px;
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

 /* tablet */
            @media (max-width: 950px) {
                .nav-menu {
                    gap: 14px;
                }

                .policy-layout {
                    grid-template-columns: 1fr;
                }

                .policy-sidebar {
                    position: static;
                    grid-template-columns: 1fr 1fr;
                }

                .sidebar-card {
                    grid-column: 1 / -1;
                }

                .refund-grid {
                    grid-template-columns: 1fr 1fr;
                }
            }

 /* moblie */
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


                .policy-section {
                    padding: 45px 0;
                }

                .policy-sidebar {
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

                .policy-card {
                    grid-template-columns: 1fr;
                    padding: 23px;
                    gap: 14px;
                }

                .policy-card h2 {
                    font-size: 21px;
                }

                .refund-grid {
                    grid-template-columns: 1fr;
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

                .policy-card {
                    padding: 20px;
                }

                .policy-card h2 {
                    font-size: 19px;
                }
            }
          </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
</head>
<body>
 <!-- navbar -->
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
            BOOKING INFORMATION
        </span>
        <h1>
            Cancellation <span>Policy</span>
        </h1>
        <p>
            Please read our cancellation and rescheduling
            policy before booking a home service.
        </p>
    </div>
</section>

 <!-- main content -->
<section class="policy-section">
    <div class="container policy-layout">
 <!-- side bar -->
        <aside class="policy-sidebar">
            <div class="sidebar-card">
                <span class="section-label">
                    QUICK NAVIGATION
                </span>
                <h3>
                    Policy Overview
                </h3>
                <a href="#overview">
                    01. Overview
                </a>
                <a href="#customer">
                    02. Customer Cancellation
                </a>
                <a href="#reschedule">
                    03. Rescheduling
                </a>
                <a href="#provider">
                    04. Provider Cancellation
                </a>
                <a href="#late">
                    05. Late Cancellation
                </a>
                <a href="#refund">
                    06. Refund Policy
                </a>
                <a href="#emergency">
                    07. Emergency Cancellation
                </a>
                <a href="#contact">
                    08. Contact Us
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
                    If you have any questions about cancelling
                    or changing your booking, contact us.
                </p>
                <a href="pages/contact.php">
                    Contact Support →
                </a>
            </div>
        </aside>

 <!-- policy content  -->
        <main class="policy-content">
            <!-- INTRO -->
            <div class="intro-card">
                <div class="intro-icon">
                    ✓
                </div>
                <div>
                    <h2>
                        Simple & Transparent Cancellation
                    </h2>
                    <p>
                        We understand that plans can change.
                        Our cancellation policy is designed to
                        make booking changes simple and
                        transparent for customers and service
                        providers.
                    </p>
                </div>
            </div>
            <!-- 01 -->
            <article class="policy-card"
                     id="overview">
                <div class="policy-number">
                    01
                </div>
                <div>
                    <h2>
                        Policy Overview
                    </h2>
                    <p>
                        Customers can cancel or reschedule a
                        service booking depending on the booking
                        status and applicable service rules.
                    </p>
                    <div class="info-box">
                        <strong>
                            Important:
                        </strong>
                        Please cancel your booking as early as
                        possible so that the service provider
                        can manage their schedule.
                    </div>
                </div>
            </article>
            <!-- 02 -->
            <article class="policy-card"
                     id="customer">
                <div class="policy-number">
                    02
                </div>
                <div>
                    <h2>
                        Customer Cancellation
                    </h2>
                    <p>
                        Customers may request cancellation of a
                        booking before the scheduled service
                        time.
                    </p>
                    <ul>
                        <li>
                            Cancel the booking from the available
                            booking section.
                        </li>
                        <li>
                            Provide the correct booking details
                            when requesting cancellation.
                        </li>
                        <li>
                            Cancellation may depend on the current
                            status of the booking.
                        </li>
                        <li>
                            Repeated unnecessary cancellations
                            may affect future booking availability.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 03 -->
            <article class="policy-card"
                     id="reschedule">
                <div class="policy-number">
                    03
                </div>
                <div>
                    <h2>
                        Rescheduling a Booking
                    </h2>
                    <p>
                        If you cannot attend your scheduled
                        service, you may request a different
                        date or time when rescheduling is
                        available.
                    </p>
                    <div class="steps">
                        <div class="step">
                            <span>1</span>
                            <div>
                                <strong>
                                    Open Your Booking
                                </strong>
                                <p>
                                    Select the booking that you
                                    want to change.
                                </p>
                            </div>
                        </div>
                        <div class="step">
                            <span>2</span>
                            <div>
                                <strong>
                                    Select Reschedule
                                </strong>
                                <p>
                                    Choose an available date and
                                    time.
                                </p>
                            </div>
                        </div>
                        <div class="step">
                            <span>3</span>
                            <div>
                                <strong>
                                    Confirm Changes
                                </strong>
                                <p>
                                    Confirm the new booking
                                    schedule.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <!-- 04 -->
            <article class="policy-card"
                     id="provider">
                <div class="policy-number">
                    04
                </div>
                <div>
                    <h2>
                        Service Provider Cancellation
                    </h2>
                    <p>
                        In some situations, a service provider
                        may be unable to complete a booking due
                        to availability, emergency situations,
                        technical problems, or other unforeseen
                        circumstances.
                    </p>
                    <p>
                        When possible, customers may be informed
                        about the cancellation and alternative
                        arrangements may be offered.
                    </p>
                </div>
            </article>
            <!-- 05 -->
            <article class="policy-card"
                     id="late">
                <div class="policy-number">
                    05
                </div>
                <div>
                    <h2>
                        Late Cancellation
                    </h2>
                    <p>
                        A cancellation made very close to the
                        scheduled service time may be considered
                        a late cancellation.
                    </p>
                    <ul>
                        <li>
                            Late cancellation may affect the
                            availability of future bookings.
                        </li>
                        <li>
                            Any applicable cancellation charge
                            will depend on the service rules.
                        </li>
                        <li>
                            Customers should contact support if
                            a genuine emergency prevents them
                            from attending.
                        </li>
                    </ul>
                </div>
            </article>
            <!-- 06 -->
            <article class="policy-card"
                     id="refund">

                <div class="policy-number">
                    06
                </div>
                <div>
                    <h2>
                        Refund Policy
                    </h2>
                    <p>
                        If a payment has already been completed,
                        the refund process may depend on the
                        payment method, booking status, service
                        status, and applicable refund rules.
                    </p>
                    <div class="refund-grid">
                        <div class="refund-item">
                            <span>₹</span>
                            <strong>
                                Payment Review
                            </strong>
                            <p>
                                Payment details may be reviewed
                                before processing a refund.
                            </p>
                        </div>
                        <div class="refund-item">
                            <span>✓</span>
                            <strong>
                                Eligible Refund
                            </strong>
                            <p>
                                Eligible refunds may be processed
                                according to applicable rules.
                            </p>
                        </div>
                        <div class="refund-item">
                            <span>↻</span>
                            <strong>
                                Processing Time
                            </strong>
                            <p>
                                Refund processing time may vary
                                depending on the payment method.
                            </p>
                        </div>
                    </div>
                </div>
            </article>
            <!-- 07 -->
            <article class="policy-card"
                     id="emergency">
                <div class="policy-number">
                    07
                </div>
                <div>
                    <h2>
                        Emergency Cancellation
                    </h2>
                    <p>
                        We understand that unexpected situations
                        can occur. Customers should contact the
                        support team as soon as possible when an
                        emergency prevents them from using the
                        scheduled service.
                    </p>
                    <div class="warning-box">
                        <strong>
                            Emergency Notice
                        </strong>
                        <p>
                            Please contact support immediately
                            instead of simply ignoring a scheduled
                            booking.
                        </p>
                    </div>
                </div>
            </article>
            <!-- 08 -->
            <article class="policy-card" id="contact">
                <div class="policy-number">
                    08
                </div>
                <div>
                    <h2>
                        Contact Us
                    </h2>
                    <p>
                        If you have questions about cancellation,
                        rescheduling, payments, or refunds, our
                        support team can assist you.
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
                        Thank you for using Home Service.
                        We aim to provide a convenient,
                        transparent, and reliable booking
                        experience.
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
                <a href="about.php">
                    About Us
                </a>
                <a href="trem & condition.php">
                    Terms & Conditions
                </a>
                <a href="privacy & policy.php">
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