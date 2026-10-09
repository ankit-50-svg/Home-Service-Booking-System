<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/pages/Partner With Us.css">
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
            --shadow:
                0 18px 40px rgba(15, 23, 42, 0.08);
            --shadow-3d:
                0 8px 0 #dbeafe,
                0 20px 40px rgba(15, 23, 42, 0.10);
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
                rgba(255, 255, 255, 0.96);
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
        HERO
        ========================================================= */
        .partner-hero {
            padding: 90px 0;
            text-align: center;
            background:
                radial-gradient(
                    circle at 15% 30%,
                    rgba(37, 99, 235, 0.14),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 85% 20%,
                    rgba(37, 99, 235, 0.12),
                    transparent 28%
                ),
                linear-gradient(
                    135deg,
                    #f8fafc,
                    #eef5ff
                );
        }
        .hero-content {
            max-width: 850px;
        }
        .hero-badge,
        .section-badge {
            display: inline-block;
            padding: 7px 15px;
            margin-bottom: 17px;
            border-radius: 30px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .partner-hero h1 {
            color: var(--secondary);
            font-size:
                clamp(40px, 6vw, 68px);
            line-height: 1.05;
            margin-bottom: 20px;
        }
        .partner-hero h1 span {
            color: var(--primary);
        }
        .partner-hero p {
            max-width: 680px;
            margin: auto;
            color: var(--muted);
            font-size: 17px;
        }
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }
        .hero-btn {
            min-height: 50px;
        }
        .hero-outline {
            min-height: 50px;
        }
        /* =========================================================
        SECTION HEADING
        ========================================================= */
        .section-heading {
            max-width: 700px;
            margin: 0 auto 45px;
            text-align: center;
        }
        .section-heading h2 {
            color: var(--secondary);
            font-size:
                clamp(30px, 4vw, 45px);
            line-height: 1.15;
            margin-bottom: 12px;
        }
        .section-heading h2 span {
            color: var(--primary);
        }
        .section-heading p {
            color: var(--muted);
            font-size: 15px;
        }
        /* =========================================================
        BENEFITS
        ========================================================= */
        .benefits-section {
            padding: 75px 0;
            background: white;
        }
        .benefits-grid {
            display: grid;
            grid-template-columns:
                repeat(4, 1fr);
            gap: 20px;
        }
        .benefit-card {
            padding: 28px 23px;
            background: white;
            border:
                1px solid var(--border);
            border-radius: 20px;
            box-shadow:
                0 7px 0 #e2e8f0,
                0 18px 35px
                rgba(15, 23, 42, 0.07);
            transition: 0.3s;
        }
        .benefit-card:hover {
            transform: translateY(-7px);
            box-shadow:
                0 10px 0 #bfdbfe,
                0 25px 40px
                rgba(37, 99, 235, 0.12);
        }
        .benefit-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            margin-bottom: 18px;
            border-radius: 15px;
            background: var(--primary-light);
            font-size: 24px;
        }
        .benefit-card h3 {
            color: var(--secondary);
            font-size: 18px;
            margin-bottom: 8px;
        }
        .benefit-card p {
            color: var(--muted);
            font-size: 13px;
        }
        /* =========================================================
        SERVICES
        ========================================================= */
        .services-section {
            padding: 75px 0;
            background: var(--light);
        }
        .service-list {
            display: grid;
            grid-template-columns:
                repeat(2, 1fr);
            gap: 18px;
        }
        .service-item {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 22px;
            background: white;
            border:
                1px solid var(--border);
            border-radius: 17px;
            box-shadow:
                0 6px 0 #e2e8f0,
                0 15px 30px
                rgba(15, 23, 42, 0.06);
            transition: 0.3s;
        }
        .service-item:hover {
            transform: translateY(-4px);
        }
        .service-item > span {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: var(--primary-light);
            font-size: 23px;
        }
        .service-item h3 {
            color: var(--secondary);
            font-size: 17px;
            margin-bottom: 4px;
        }
        .service-item p {
            color: var(--muted);
            font-size: 12px;
        }
        /* =========================================================
        STEPS
        ========================================================= */
        .steps-section {
            padding: 75px 0;
            background: white;
        }
        .steps-grid {
            display: grid;
            grid-template-columns:
                repeat(4, 1fr);
            gap: 20px;
        }
        .step-card {
            position: relative;
            padding: 28px 23px;
            background: white;
            border:
                1px solid var(--border);
            border-radius: 20px;
            box-shadow:
                0 7px 0 #e2e8f0,
                0 18px 35px
                rgba(15, 23, 42, 0.07);
        }
        .step-number {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            margin-bottom: 18px;
            border-radius: 14px;
            background: var(--primary);
            color: white;
            font-size: 13px;
            font-weight: 900;
            box-shadow:
                0 5px 0 #1744a0;
        }
        .step-card h3 {
            color: var(--secondary);
            font-size: 18px;
            margin-bottom: 7px;
        }
        .step-card p {
            color: var(--muted);
            font-size: 13px;
        }
        /* =========================================================
        FORM SECTION
        ========================================================= */
        .form-section {
            padding: 80px 0;
            background:
                linear-gradient(
                    135deg,
                    #eff6ff,
                    #f8fafc
                );
        }
        .form-layout {
            display: grid;
            grid-template-columns:
                0.8fr 1.2fr;
            gap: 50px;
            align-items: center;
        }
        .form-info h2 {
            color: var(--secondary);
            font-size:
                clamp(32px, 4vw, 48px);
            line-height: 1.1;
            margin-bottom: 15px;
        }
        .form-info h2 span {
            color: var(--primary);
        }
        .form-info > p {
            color: var(--muted);
            font-size: 14px;
            max-width: 500px;
            margin-bottom: 25px;
        }
        .form-info-list {
            display: grid;
            gap: 12px;
        }
        .form-info-list div {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--secondary);
            font-size: 13px;
            font-weight: 600;
        }
        .form-info-list span {
            width: 25px;
            height: 25px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: var(--primary-light);
            color: var(--primary);
            font-weight: 900;
        }
        /* =========================================================
        PARTNER FORM
        ========================================================= */
        .partner-form-card {
            padding: 32px;
            background: white;
            border:
                1px solid var(--border);
            border-radius: 22px;
            box-shadow:
                0 9px 0 #dbeafe,
                0 25px 50px
                rgba(15, 23, 42, 0.10);
        }
        .form-row {
            display: grid;
            grid-template-columns:
                1fr 1fr;
            gap: 15px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: var(--secondary);
            font-size: 12px;
            font-weight: 800;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 13px 14px;
            border:
                1px solid var(--border);
            border-radius: 11px;
            outline: none;
            background: #f8fafc;
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            transition: 0.3s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary);
            background: white;
            box-shadow:
                0 0 0 3px
                rgba(37, 99, 235, 0.10);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 110px;
        }
        .submit-btn {
            width: 100%;
            min-height: 50px;
            border: none;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            box-shadow:
                0 7px 0 #1744a0,
                0 15px 25px
                rgba(37, 99, 235, 0.22);
            transition: 0.3s;
        }
        .submit-btn:hover {
            transform: translateY(-3px);
            background: var(--primary-dark);
        }
        .form-note {
            margin-top: 15px;
            color: var(--muted);
            text-align: center;
            font-size: 10px;
        }
        /* =========================================================
        CTA
        ========================================================= */
        .partner-cta {
            padding: 75px 0;
            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #1d4ed8
                );
            color: white;
            text-align: center;
        }
        .cta-content {
            max-width: 700px;
            margin: auto;
        }
        .cta-content > span {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #dbeafe;
        }
        .cta-content h2 {
            margin: 10px 0;
            font-size:
                clamp(32px, 5vw, 50px);
        }
        .cta-content p {
            color: #dbeafe;
            font-size: 14px;
            margin-bottom: 25px;
        }
        .cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 0 22px;
            border-radius: 12px;
            background: white;
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
            box-shadow:
                0 7px 0 #bfdbfe;
            transition: 0.3s;
        }
        .cta-btn:hover {
            transform: translateY(-3px);
        }
        /* =========================================================
        FOOTER
        ========================================================= */
        .footer {
            background: var(--secondary);
            color: white;
            padding: 50px 0 20px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns:
                1.4fr 1fr 1fr 1fr;
            gap: 40px;
        }
        .footer-logo {
            color: white;
            margin-bottom: 15px;
        }
        .footer-brand p {
            max-width: 280px;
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
            color: white;
            font-size: 15px;
        }
        .footer-column a {
            color: #94a3b8;
            font-size: 12px;
            transition: 0.3s;
        }
        .footer-column a:hover {
            color: #60a5fa;
            padding-left: 3px;
        }
        .footer-bottom {
            margin-top: 40px;
            padding-top: 20px;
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
            .benefits-grid,
            .steps-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }
            .form-layout {
                grid-template-columns: 1fr;
            }
            .form-info {
                text-align: center;
            }
            .form-info > p {
                margin-left: auto;
                margin-right: auto;
            }
            .form-info-list {
                width: fit-content;
                margin: auto;
                text-align: left;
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
            .partner-hero {
                padding: 60px 0;
            }
            .partner-hero h1 {
                font-size: 39px;
            }
            .partner-hero p {
                font-size: 14px;
            }
            .hero-buttons {
                flex-direction: column;
                width: 100%;
                max-width: 300px;
                margin-left: auto;
                margin-right: auto;
            }
            .benefits-section,
            .services-section,
            .steps-section,
            .form-section {
                padding: 55px 0;
            }
            .benefits-grid,
            .steps-grid,
            .service-list {
                grid-template-columns: 1fr;
            }
            .section-heading {
                margin-bottom: 32px;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .partner-form-card {
                padding: 22px;
            }
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
        /* =========================================================
        SMALL MOBILE
        ========================================================= */
        @media (max-width: 400px) {
            .logo span {
                font-size: 18px;
            }
            .logo small {
                font-size: 8px;
            }
            .partner-hero h1 {
                font-size: 32px;
            }
            .partner-form-card {
                padding: 18px;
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
     HERO SECTION
===================================================== -->
<section class="partner-hero">
    <div class="container hero-content">
        <span class="hero-badge">
            PARTNER WITH US
        </span>
        <h1>
            Grow Your Business With
            <span>Home Service</span>
        </h1>
        <p>
            Join our growing network of trusted professionals
            and connect with customers who need reliable home
            services.
        </p>
        <div class="hero-buttons">
            <a href="#partner-form"
               class="btn btn-primary hero-btn">
                Become a Partner →
            </a>
            <a href="#benefits"
               class="btn btn-outline hero-outline">
                Explore Benefits
            </a>
        </div>
    </div>
</section>
<!-- =====================================================
     WHY PARTNER
===================================================== -->
<section class="benefits-section"
         id="benefits">
    <div class="container">
        <div class="section-heading">
            <span class="section-badge">
                WHY JOIN US
            </span>
            <h2>
                Build Your Business With
                <span>Home Service</span>
            </h2>
            <p>
                We help skilled professionals find more customers,
                manage bookings and grow their service business.
            </p>
        </div>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    👥
                </div>
                <h3>
                    Get More Customers
                </h3>
                <p>
                    Connect with customers looking for
                    professional home services in their area.
                </p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    📅
                </div>
                <h3>
                    Manage Bookings
                </h3>
                <p>
                    Receive and manage service requests
                    through our simple booking system.
                </p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    💰
                </div>
                <h3>
                    Grow Your Income
                </h3>
                <p>
                    Take on more service opportunities and
                    build a stronger customer base.
                </p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    ⭐
                </div>
                <h3>
                    Build Your Reputation
                </h3>
                <p>
                    Earn customer ratings and reviews by
                    delivering quality service.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- =====================================================
     SERVICES
===================================================== -->
<section class="services-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-badge">
                PARTNER SERVICES
            </span>
            <h2>
                What Services Can You
                <span>Offer?</span>
            </h2>
        </div>
        <div class="service-list">
            <div class="service-item">
                <span>⚡</span>
                <div>
                    <h3>
                        Electrician
                    </h3>
                    <p>
                        Electrical installation, repair and
                        maintenance services.
                    </p>
                </div>
            </div>
            <div class="service-item">
                <span>🚿</span>
                <div>
                    <h3>
                        Plumber
                    </h3>
                    <p>
                        Plumbing installation, leakage repair
                        and maintenance services.
                    </p>
                </div>
            </div>
            <div class="service-item">
                <span>🪚</span>
                <div>
                    <h3>
                        Carpenter
                    </h3>
                    <p>
                        Furniture repair, installation and
                        carpentry services.
                    </p>
                </div>
            </div>
            <div class="service-item">
                <span>🧹</span>
                <div>
                    <h3>
                        Cleaning
                    </h3>
                    <p>
                        Home cleaning and maintenance services
                        for customers.
                    </p>
                </div>
            </div>
            <div class="service-item">
                <span>❄️</span>
                <div>
                    <h3>
                        AC & Appliance Repair
                    </h3>
                    <p>
                        AC, refrigerator and household appliance
                        repair services.
                    </p>
                </div>
            </div>
            <div class="service-item">
                <span>🔧</span>
                <div>
                    <h3>
                        Other Home Services
                    </h3>
                    <p>
                        Offer other professional home maintenance
                        services according to your skills.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =====================================================
     HOW IT WORKS
===================================================== -->
<section class="steps-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-badge">
                SIMPLE PROCESS
            </span>
            <h2>
                How Partnering
                <span>Works</span>
            </h2>
        </div>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">
                    01
                </div>
                <h3>
                    Apply
                </h3>
                <p>
                    Submit your basic information and
                    professional service details.
                </p>
            </div>
            <div class="step-card">
                <div class="step-number">
                    02
                </div>
                <h3>
                    Verification
                </h3>
                <p>
                    Our team reviews the information provided
                    during your partner application.
                </p>
            </div>
            <div class="step-card">
                <div class="step-number">
                    03
                </div>
                <h3>
                    Get Approved
                </h3>
                <p>
                    Once approved, your services can become
                    available to customers.
                </p>
            </div>
            <div class="step-card">
                <div class="step-number">
                    04
                </div>
                <h3>
                    Start Working
                </h3>
                <p>
                    Receive service requests and provide
                    professional services to customers.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- =====================================================
     PARTNER FORM
===================================================== -->
<section class="form-section"
         id="partner-form">
    <div class="container form-layout">
        <div class="form-info">
            <span class="section-badge">
                JOIN OUR NETWORK
            </span>
            <h2>
                Ready to Become a
                <span>Partner?</span>
            </h2>
            <p>
                Fill out the form and tell us about your
                professional services. Our team can review
                your application and contact you.
            </p>
            <div class="form-info-list">
                <div>
                    <span>✓</span>
                    Flexible service opportunities
                </div>
                <div>
                    <span>✓</span>
                    Connect with local customers
                </div>
                <div>
                    <span>✓</span>
                    Easy booking management
                </div>
                <div>
                    <span>✓</span>
                    Professional growth opportunities
                </div>
            </div>
        </div>
        <div class="partner-form-card">
            <form action="#"
                  method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>
                            Full Name
                        </label>
                        <input type="text"
                               name="name"
                               placeholder="Enter your name"
                               required>
                    </div>
                    <div class="form-group">
                        <label>
                            Phone Number
                        </label>
                        <input type="tel"
                               name="phone"
                               placeholder="Enter phone number"
                               required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>
                            Email Address
                        </label>
                        <input type="email"
                               name="email"
                               placeholder="Enter email address"
                               required>
                    </div>
                    <div class="form-group">
                        <label>
                            Service Type
                        </label>
                        <select name="service"
                                required>
                            <option value="">
                                Select Service
                            </option>
                            <option value="electrician">
                                Electrician
                            </option>
                            <option value="plumber">
                                Plumber
                            </option>
                            <option value="carpenter">
                                Carpenter
                            </option>
                            <option value="cleaning">
                                Cleaning
                            </option>
                            <option value="ac-repair">
                                AC & Appliance Repair
                            </option>
                            <option value="other">
                                Other
                            </option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>
                        Experience
                    </label>
                    <select name="experience"
                            required>
                        <option value="">
                            Select Experience
                        </option>
                        <option value="less-than-1">
                            Less than 1 Year
                        </option>
                        <option value="1-3">
                            1 - 3 Years
                        </option>
                        <option value="3-5">
                            3 - 5 Years
                        </option>
                        <option value="5-plus">
                            5+ Years
                        </option>
                    </select>
                </div>
                <div class="form-group">
                    <label>
                        Service Location
                    </label>
                    <input type="text"
                           name="location"
                           placeholder="Enter your service area"
                           required>
                </div>
                <div class="form-group">
                    <label>
                        Tell Us About Your Services
                    </label>
                    <textarea name="message"
                              rows="5"
                              placeholder="Describe your skills and services..."
                              required></textarea>
                </div>
                <button type="submit"
                        class="submit-btn">
                    Submit Partner Application →
                </button>
                <p class="form-note">
                    By submitting this form, you agree to provide
                    accurate information for partner verification.
                </p>
            </form>
        </div>
    </div>
</section>
<!-- =====================================================
     CTA
===================================================== -->
<section class="partner-cta">
    <div class="container">
        <div class="cta-content">
            <span>
                HOME SERVICE PARTNERS
            </span>
            <h2>
                Let's Grow Together
            </h2>
            <p>
                Join our professional service network and
                connect with customers who need your skills.
            </p>
            <a href="#partner-form"
               class="cta-btn">
                Become a Partner →
            </a>
        </div>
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
