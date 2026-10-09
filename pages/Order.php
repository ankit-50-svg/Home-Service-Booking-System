<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Service | Home Service</title>
    <link rel="stylesheet" href="assets/css/order.css">
    <style>
                *{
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
            background: #f8fafc;
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }
        a {
            text-decoration: none;
            color: inherit;
        }
        button,
        input,
        select,
        textarea {
            font-family: inherit;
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
            color: #475569;
            font-size: 15px;
            font-weight: 600;
            position: relative;
            transition: 0.3s;
        }
        .nav-menu a:hover {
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
        .nav-menu a:hover::after {
            width: 100%;
        }
        .nav-buttons {
            display: flex;
            gap: 10px;
        }
        /* =========================================================
        BUTTON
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
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-primary {
            color: var(--white);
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
            text-align: center;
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
            margin-bottom: 14px;
        }
        .page-header h1 {
            font-size: clamp(38px, 5vw, 60px);
            line-height: 1.05;
            color: var(--secondary);
            margin-bottom: 15px;
        }
        .page-header h1 span {
            color: var(--primary);
        }
        .page-header p {
            max-width: 650px;
            margin: auto;
            color: var(--muted);
            font-size: 16px;
        }
        /* =========================================================
        ORDER SECTION
        ========================================================= */
        .order-section {
            padding: 65px 0;
            background: #f8fafc;
        }
        .order-container {
            display: grid;
            grid-template-columns:
                minmax(0, 1.55fr)
                minmax(320px, 0.75fr);
            gap: 30px;
            align-items: start;
        }
        /* =========================================================
        FORM CARD
        ========================================================= */
        .order-form-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 25px;
            padding: 35px;
            box-shadow: var(--shadow-3d);
        }
        .card-heading {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding-bottom: 28px;
            border-bottom: 1px solid var(--border);
        }
        .card-heading h2 {
            color: var(--secondary);
            font-size: 32px;
            line-height: 1.1;
            margin-bottom: 6px;
        }
        .card-heading p {
            color: var(--muted);
            font-size: 14px;
        }
        .booking-id {
            min-width: 130px;
            padding: 14px;
            height: fit-content;
            border-radius: 15px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            text-align: center;
        }
        .booking-id small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .booking-id strong {
            display: block;
            color: var(--primary);
            font-size: 15px;
            margin-top: 3px;
        }
        /* =========================================================
        FORM SECTION
        ========================================================= */
        .form-section {
            padding: 28px 0;
            border-bottom: 1px solid var(--border);
        }
        .form-section:last-of-type {
            border-bottom: none;
        }
        .form-section h3 {
            color: var(--secondary);
            font-size: 18px;
            margin-bottom: 20px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }
        .form-group label {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid var(--border);
            background: #f8fafc;
            color: var(--text);
            border-radius: 12px;
            outline: none;
            padding: 12px 14px;
            font-size: 14px;
            transition: 0.3s;
        }
        .form-group input,
        .form-group select {
            height: 48px;
        }
        .form-group textarea {
            resize: vertical;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary);
            background: white;
            box-shadow:
                0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        /* =========================================================
        PROVIDER
        ========================================================= */
        .provider-select {
            display: grid;
            gap: 12px;
        }
        .provider-option {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: white;
            cursor: pointer;
            transition: 0.3s;
        }
        .provider-option:hover {
            transform: translateY(-3px);
            border-color: #93c5fd;
            box-shadow:
                0 8px 20px rgba(37, 99, 235, 0.1);
        }
        .provider-option input {
            accent-color: var(--primary);
        }
        .provider-avatar {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 14px;
            background: #dbeafe;
            color: var(--primary);
            font-weight: 900;
        }
        .provider-info {
            flex: 1;
        }
        .provider-info strong,
        .provider-info span {
            display: block;
        }
        .provider-info strong {
            color: var(--secondary);
            font-size: 14px;
        }
        .provider-info span {
            color: var(--muted);
            font-size: 11px;
        }
        .provider-rating {
            color: #d97706;
            font-size: 12px;
            margin-top: 3px;
        }
        .provider-price {
            color: var(--primary);
            background: #eff6ff;
            padding: 6px 9px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
        }
        /* =========================================================
        UPLOAD
        ========================================================= */
        .upload-box {
            margin-top: 18px;
            border: 2px dashed #bfdbfe;
            border-radius: 16px;
            background: #eff6ff;
            transition: 0.3s;
        }
        .upload-box:hover {
            border-color: var(--primary);
            background: #dbeafe;
        }
        .upload-box input {
            display: none;
        }
        .upload-box label {
            min-height: 135px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-align: center;
        }
        .upload-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            font-size: 25px;
            margin-bottom: 8px;
        }
        .upload-box strong {
            color: var(--secondary);
            font-size: 14px;
        }
        .upload-box small {
            color: var(--muted);
            font-size: 11px;
        }
        /* =========================================================
        PAYMENT
        ========================================================= */
        .payment-grid {
            display: grid;
            grid-template-columns:
                repeat(3, 1fr);
            gap: 12px;
        }
        .payment-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 15px;
            cursor: pointer;
            transition: 0.3s;
        }
        .payment-option:hover {
            border-color: #93c5fd;
            transform: translateY(-3px);
        }
        .payment-option input {
            accent-color: var(--primary);
        }
        .payment-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #dbeafe;
            color: var(--primary);
            font-weight: 900;
        }
        .payment-option strong,
        .payment-option small {
            display: block;
        }
        .payment-option strong {
            color: var(--secondary);
            font-size: 13px;
        }
        .payment-option small {
            color: var(--muted);
            font-size: 9px;
        }
        /* =========================================================
        SUBMIT
        ========================================================= */
        .form-submit {
            padding-top: 25px;
        }
        .terms {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            color: var(--muted);
            font-size: 12px;
        }
        .terms input {
            accent-color: var(--primary);
        }
        .submit-btn {
            width: 100%;
            min-height: 52px;
            font-size: 15px;
        }
        /* =========================================================
        RIGHT SUMMARY
        ========================================================= */
        .order-summary {
            position: sticky;
            top: 100px;
            display: grid;
            gap: 20px;
        }
        .summary-card,
        .benefits-card,
        .support-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow:
                0 8px 0 #e2e8f0,
                0 18px 35px rgba(15, 23, 42, 0.08);
        }
        /* =========================================================
        SUMMARY
        ========================================================= */
        .summary-card {
            padding: 25px;
        }
        .summary-card h2 {
            color: var(--secondary);
            font-size: 27px;
            margin-bottom: 22px;
        }
        .service-preview {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 15px;
            margin-bottom: 22px;
        }
        .service-preview-icon {
            width: 50px;
            height: 50px;
            display: grid;
            place-items: center;
            background: #dbeafe;
            color: var(--primary);
            border-radius: 14px;
            font-size: 22px;
        }
        .service-preview strong,
        .service-preview span {
            display: block;
        }
        .service-preview strong {
            color: var(--secondary);
            font-size: 14px;
        }
        .service-preview span {
            color: var(--muted);
            font-size: 11px;
        }
        .summary-line {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            color: var(--muted);
            font-size: 13px;
        }
        .summary-line strong {
            color: var(--secondary);
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
        }
        .summary-total span {
            color: var(--secondary);
            font-weight: 800;
        }
        .summary-total strong {
            color: var(--primary);
            font-size: 25px;
        }
        .price-note {
            margin-top: 15px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
        }
        /* =========================================================
        BENEFITS
        ========================================================= */
        .benefits-card {
            padding: 25px;
        }
        .benefits-card h3 {
            color: var(--secondary);
            margin-bottom: 20px;
        }
        .benefit {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .benefit:last-child {
            border-bottom: none;
        }
        .benefit-icon {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            background: #dcfce7;
            color: #16a34a;
            font-weight: 900;
        }
        .benefit strong,
        .benefit span {
            display: block;
        }
        .benefit strong {
            color: var(--secondary);
            font-size: 12px;
        }
        .benefit span {
            color: var(--muted);
            font-size: 10px;
        }
        /* =========================================================
        SUPPORT
        ========================================================= */
        .support-card {
            display: flex;
            gap: 14px;
            padding: 20px;
            background: var(--secondary);
            border-color: var(--secondary);
            color: white;
            box-shadow:
                0 8px 0 #020617,
                0 18px 35px rgba(15, 23, 42, 0.18);
        }
        .support-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.12);
            font-weight: 900;
        }
        .support-card strong,
        .support-card span {
            display: block;
        }
        .support-card strong {
            font-size: 14px;
        }
        .support-card span {
            color: #94a3b8;
            font-size: 10px;
            margin: 3px 0 8px;
        }
        .support-card a {
            color: #60a5fa;
            font-size: 11px;
            font-weight: 800;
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
            .order-container {
                grid-template-columns: 1fr;
            }
            .order-summary {
                position: static;
                grid-template-columns:
                    repeat(2, 1fr);
            }
            .summary-card {
                grid-row: span 2;
            }
            .support-card {
                align-self: start;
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
            .order-section {
                padding: 45px 0;
            }
            .order-form-card {
                padding: 22px;
                border-radius: 20px;
            }
            .card-heading {
                flex-direction: column;
            }
            .booking-id {
                width: 100%;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .payment-grid {
                grid-template-columns: 1fr;
            }
            .provider-option {
                align-items: flex-start;
                flex-wrap: wrap;
            }
            .provider-price {
                margin-left: 62px;
            }
            .order-summary {
                grid-template-columns: 1fr;
            }
            .summary-card {
                grid-row: auto;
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
            .card-heading h2 {
                font-size: 27px;
            }
            .order-form-card {
                padding: 18px;
            }
            .provider-info {
                max-width: 180px;
            }
        }
    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
</head>
<body>
<!-- ================= NAVBAR ================= -->
<header class="navbar">
    <div class="container nav-container">
        <a href="index.php" class="logo">
            <span>HOME</span>
            <small>SERVICE</small>
        </a>
        <nav class="nav-menu">
            <a href="../index.php">Home</a>
            <a href="service.php">Services</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="Order.php" class="active">Order</a>
        </nav>
        <div class="nav-buttons">
            <a href="login.php" class="btn btn-outline">Login</a>
            <a href="sign.php" class="btn btn-primary">Sign In</a>
        </div>
    </div>
</header>
<!-- ================= PAGE HEADER ================= -->
<section class="page-header">
    <div class="container">
        <span class="page-badge">
            BOOK SERVICE
        </span>
        <h1>
            Book Your <span>Home Service</span>
        </h1>
        <p>
            Select your service, preferred date and time,
            and provide your location details.
        </p>
    </div>
</section>
<!-- ================= ORDER SECTION ================= -->
<section class="order-section">
    <div class="container order-container">
        <!-- ================= LEFT SIDE ================= -->
        <div class="order-form-card">
            <div class="card-heading">
                <div>
                    <span class="section-label">
                        SERVICE DETAILS
                    </span>
                    <h2>
                        Book a Service
                    </h2>
                    <p>
                        Fill in the details below to confirm your booking.
                    </p>
                </div>
                <div class="booking-id">
                    <small>Booking ID</small>
                    <strong><?php echo $booking_id; ?></strong>
                </div>
            </div>
            <form action="process_order.php" method="POST" enctype="multipart/form-data">
                <!-- Hidden Values -->
                <input type="hidden"
                       name="booking_id"
                       value="<?php echo $booking_id; ?>">
                <input type="hidden"
                       name="service"
                       value="<?php echo htmlspecialchars($service); ?>">
                <input type="hidden"
                       name="price"
                       value="<?php echo htmlspecialchars($price); ?>">
                <!-- SERVICE -->
                <div class="form-section">
                    <h3>
                        01. Service Information
                    </h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>
                                Service Category
                            </label>
                            <select name="category" required>
                                <option value="">
                                    Select Category
                                </option>
                                <option <?php echo ($category == 'Electrician') ? 'selected' : ''; ?>>
                                    Electrician
                                </option>
                                <option <?php echo ($category == 'Plumber') ? 'selected' : ''; ?>>
                                    Plumber
                                </option>
                                <option <?php echo ($category == 'Carpenter') ? 'selected' : ''; ?>>
                                    Carpenter
                                </option>
                                <option <?php echo ($category == 'Cleaner') ? 'selected' : ''; ?>>
                                    Cleaning
                                </option>
                                <option <?php echo ($category == 'Home Appliance') ? 'selected' : ''; ?>>
                                    Home Appliance
                                </option>
                                <option>
                                    AC Repair
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>
                                Select Service
                            </label>
                            <select name="service" required>
                                <option>
                                    <?php echo htmlspecialchars($service); ?>
                                </option>
                                <option>Electrician</option>
                                <option>Plumbing</option>
                                <option>Carpenter</option>
                                <option>Home Cleaning</option>
                                <option>AC Repair</option>
                                <option>Washing Machine Repair</option>
                                <option>Refrigerator Repair</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- PROVIDER -->
                <div class="form-section">
                    <h3>
                        02. Select Provider
                    </h3>
                    <div class="provider-select">
                        <label class="provider-option">
                            <input
                                type="radio"
                                name="provider"
                                value="auto"
                                checked
                            >
                            <div class="provider-avatar">
                                AK
                            </div>
                            <div class="provider-info">
                                <strong>
                                    Auto Assign Provider
                                </strong>
                                <span>
                                    Best available professional
                                </span>
                                <div class="provider-rating">
                                    ★ 4.9
                                </div>
                            </div>
                            <div class="provider-price">
                                Recommended
                            </div>
                        </label>
                        <label class="provider-option">
                            <input
                                type="radio"
                                name="provider"
                                value="professional"
                            >
                            <div class="provider-avatar">
                                PS
                            </div>
                            <div class="provider-info">
                                <strong>
                                    Professional Service Expert
                                </strong>
                                <span>
                                    Experienced technician
                                </span>
                                <div class="provider-rating">
                                    ★ 4.8
                                </div>
                            </div>
                            <div class="provider-price">
                                Top Rated
                            </div>
                        </label>
                    </div>
                </div>
                <!-- DATE & TIME -->
                <div class="form-section">
                    <h3>
                        03. Schedule Service
                    </h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>
                                Service Date
                            </label>
                            <input
                                type="date"
                                name="service_date"
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label>
                                Preferred Time
                            </label>
                            <select name="service_time" required>
                                <option value="">
                                    Select Time
                                </option>
                                <option>
                                    09:00 AM - 11:00 AM
                                </option>
                                <option>
                                    11:00 AM - 01:00 PM
                                </option>
                                <option>
                                    02:00 PM - 04:00 PM
                                </option>
                                <option>
                                    04:00 PM - 06:00 PM
                                </option>
                                <option>
                                    06:00 PM - 08:00 PM
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- LOCATION -->
                <div class="form-section">
                    <h3>
                        04. Service Location
                    </h3>
                    <div class="form-group">
                        <label>
                            Full Address
                        </label>
                        <textarea
                            name="address"
                            rows="3"
                            placeholder="Enter your complete home address..."
                            required
                        ></textarea>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>
                                City
                            </label>
                            <input
                                type="text"
                                name="city"
                                placeholder="Enter city"
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label>
                                Pincode
                            </label>
                            <input
                                type="text"
                                name="pincode"
                                placeholder="Enter pincode"
                                maxlength="6"
                                required
                            >
                        </div>
                    </div>
                </div>
                <!-- DESCRIPTION -->
                <div class="form-section">
                    <h3>
                        05. Problem Description
                    </h3>
                    <div class="form-group">
                        <label>
                            Describe Your Problem
                        </label>
                        <textarea
                            name="description"
                            rows="4"
                            placeholder="Example: My AC is running but not cooling properly..."
                        ></textarea>
                    </div>
                    <div class="upload-box">
                        <input
                            type="file"
                            name="service_image"
                            id="service_image"
                            accept="image/*"
                        >
                        <label for="service_image">
                            <span class="upload-icon">
                                +
                            </span>
                            <strong>
                                Upload Problem Image
                            </strong>
                            <small>
                                JPG, PNG or WEBP
                            </small>
                        </label>
                    </div>
                </div>
                <!-- PAYMENT -->
                <div class="form-section">
                    <h3>
                        06. Payment Method
                    </h3>
                    <div class="payment-grid">
                        <label class="payment-option">
                            <input
                                type="radio"
                                name="payment_method"
                                value="cash"
                                checked
                            >
                            <span class="payment-icon">
                                ₹
                            </span>
                            <div>
                                <strong>Cash</strong>
                                <small>Pay after service</small>
                            </div>
                        </label>
                        <label class="payment-option">
                            <input
                                type="radio"
                                name="payment_method"
                                value="upi"
                            >
                            <span class="payment-icon">
                                U
                            </span>
                            <div>
                                <strong>UPI</strong>
                                <small>Google Pay / PhonePe</small>
                            </div>
                        </label>
                        <label class="payment-option">
                            <input
                                type="radio"
                                name="payment_method"
                                value="card"
                            >
                            <span class="payment-icon">
                                C
                            </span>
                            <div>
                                <strong>Card</strong>
                                <small>Credit / Debit Card</small>
                            </div>
                        </label>
                    </div>
                </div>
                <!-- CONFIRM -->
                <div class="form-submit">
                    <label class="terms">
                        <input
                            type="checkbox"
                            required
                        >
                        <span>
                            I agree to the service terms and booking policy.
                        </span>
                    </label>
                    <button
                        type="submit"
                        class="btn btn-primary submit-btn"
                    >
                        Confirm Booking →
                    </button>
                </div>
            </form>
        </div>
        <!-- ================= RIGHT SIDE ================= -->
        <aside class="order-summary">
            <!-- SUMMARY -->
            <div class="summary-card">
                <span class="section-label">
                    ORDER SUMMARY
                </span>
                <h2>
                    Your Booking
                </h2>
                <div class="service-preview">
                    <div class="service-preview-icon">
                        ⚙
                    </div>
                    <div>
                        <strong>
                            <?php echo htmlspecialchars($service); ?>
                        </strong>
                        <span>
                            Professional Home Service
                        </span>
                    </div>
                </div>
                <div class="summary-line">
                    <span>
                        Service Charge
                    </span>
                    <strong>
                        ₹<?php echo htmlspecialchars($price); ?>
                    </strong>
                </div>
                <div class="summary-line">
                    <span>
                        Visit Charge
                    </span>
                    <strong>
                        ₹0
                    </strong>
                </div>
                <div class="summary-line">
                    <span>
                        Taxes
                    </span>
                    <strong>
                        ₹<?php echo round($price * 0.05); ?>
                    </strong>
                </div>
                <div class="summary-total">
                    <span>
                        Estimated Total
                    </span>
                    <strong>
                        ₹<?php echo $price + round($price * 0.05); ?>
                    </strong>
                </div>
                <p class="price-note">
                    Final price may vary depending on the actual
                    work required by the professional.
                </p>
            </div>
            <!-- WHY BOOK -->
            <div class="benefits-card">
                <h3>
                    Why Book With Us?
                </h3>
                <div class="benefit">
                    <div class="benefit-icon">
                        ✓
                    </div>
                    <div>
                        <strong>
                            Verified Professionals
                        </strong>
                        <span>
                            Trusted and experienced service providers.
                        </span>
                    </div>
                </div>
                <div class="benefit">
                    <div class="benefit-icon">
                        ✓
                    </div>
                    <div>
                        <strong>
                            Transparent Pricing
                        </strong>
                        <span>
                            No hidden booking charges.
                        </span>
                    </div>
                </div>
                <div class="benefit">
                    <div class="benefit-icon">
                        ✓
                    </div>
                    <div>
                        <strong>
                            Easy Booking
                        </strong>
                        <span>
                            Book your service in just a few steps.
                        </span>
                    </div>
                </div>
                <div class="benefit">
                    <div class="benefit-icon">
                        ✓
                    </div>
                    <div>
                        <strong>
                            Secure Payment
                        </strong>
                        <span>
                            Multiple payment options available.
                        </span>
                    </div>
                </div>
            </div>
            <!-- SUPPORT -->
            <div class="support-card">
                <div class="support-icon">
                    ?
                </div>
                <div>
                    <strong>
                        Need Help?
                    </strong>
                    <span>
                        Our support team is here to help you.
                    </span>
                    <a href="contact.php">
                        Contact Support →
                    </a>
                </div>
            </div>
        </aside>
    </div>
</section>
<!-- ================= FOOTER ================= -->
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
<script>
/* Set minimum booking date to today */
const dateInput = document.querySelector(
    'input[name="service_date"]'
);
if (dateInput) {
    const today = new Date();
    const year = today.getFullYear();
    const month = String(
        today.getMonth() + 1
    ).padStart(2, '0');
    const day = String(
        today.getDate()
    ).padStart(2, '0');
    dateInput.min =
        `${year}-${month}-${day}`;
}
</script>
</body>
</html>
