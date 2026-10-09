<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="asstes/pages/career.css">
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
            cursor: pointer;
        }
        .btn-primary {
            color: var(--white);
            background: var(--primary);
            border: none;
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
            background: var(--white);
        }
        .btn-outline:hover {
            color: var(--white);
            background: var(--primary);
        }
        .btn-light {
            color: var(--primary);
            background: var(--white);
            border: none;
            box-shadow:
                0 8px 0 #dbeafe,
                0 15px 30px rgba(15, 23, 42, 0.15);
        }
        .btn-light:hover {
            transform: translateY(-3px);
        }
        /* =========================================================
        CAREER HEADER
        ========================================================= */
        .career-header {
            padding: 75px 0 70px;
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
        .page-badge {
            display: inline-block;
            color: var(--primary);
            background: #dbeafe;
            border-radius: 30px;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 18px;
        }
        .career-header h1 {
            color: var(--secondary);
            font-size:
                clamp(42px, 5vw, 68px);
            line-height: 1.05;
            margin-bottom: 20px;
        }
        .career-header h1 span {
            color: var(--primary);
        }
        .career-header p {
            max-width: 700px;
            margin: 0 auto 30px;
            color: var(--muted);
            font-size: 17px;
        }
        /* =========================================================
        SECTION HEADING
        ========================================================= */
        .why-section,
        .jobs-section {
            padding: 65px 0;
        }
        .why-section {
            background: white;
        }
        .jobs-section {
            background: var(--light);
        }
        .section-heading {
            max-width: 760px;
            margin: 0 auto 42px;
            text-align: center;
        }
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
        .section-heading h2 {
            color: var(--secondary);
            font-size:
                clamp(32px, 4vw, 48px);
            line-height: 1.15;
            margin-bottom: 15px;
        }
        .section-heading h2 span {
            color: var(--primary);
        }
        .section-heading p {
            max-width: 680px;
            margin: auto;
            color: var(--muted);
        }
        /* =========================================================
        BENEFITS
        ========================================================= */
        .benefits-grid {
            display: grid;
            grid-template-columns:
                repeat(4, 1fr);
            gap: 20px;
        }
        .benefit-card {
            padding: 28px 22px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow:
                0 8px 0 #e2e8f0,
                0 18px 35px rgba(15, 23, 42, 0.08);
            transition: 0.3s;
        }
        .benefit-card:hover {
            transform: translateY(-8px);
            box-shadow:
                0 14px 0 #dbeafe,
                0 25px 40px rgba(15, 23, 42, 0.13);
        }
        .benefit-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            background: #dbeafe;
            font-size: 25px;
            margin-bottom: 18px;
        }
        .benefit-card h3 {
            color: var(--secondary);
            margin-bottom: 8px;
        }
        .benefit-card p {
            color: var(--muted);
            font-size: 13px;
        }
        /* =========================================================
        JOBS
        ========================================================= */
        .jobs-grid {
            display: grid;
            grid-template-columns:
                repeat(2, 1fr);
            gap: 22px;
        }
        .job-card {
            padding: 28px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow:
                0 9px 0 #e2e8f0,
                0 18px 35px rgba(15, 23, 42, 0.08);
            transition: 0.35s;
        }
        .job-card:hover {
            transform:
                translateY(-8px)
                rotateX(1deg);
            box-shadow:
                0 15px 0 #cbd5e1,
                0 28px 45px rgba(15, 23, 42, 0.15);
        }
        .job-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .job-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            background: #dbeafe;
            font-size: 25px;
        }
        .job-type {
            padding: 6px 12px;
            border-radius: 20px;
            background: #eff6ff;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
        }
        .job-card h3 {
            color: var(--secondary);
            font-size: 22px;
            margin-bottom: 6px;
        }
        .job-location {
            color: var(--primary) !important;
            font-size: 12px !important;
            font-weight: 700;
        }
        .job-card > p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 15px;
        }
        .job-skills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 22px;
        }
        .job-skills span {
            padding: 6px 10px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
        }
        .job-button {
            display: inline-flex;
            align-items: center;
            min-height: 42px;
            padding: 0 17px;
            border-radius: 11px;
            background: var(--primary);
            color: white;
            font-size: 12px;
            font-weight: 800;
            box-shadow:
                0 6px 0 #1744a0;
            transition: 0.3s;
        }
        .job-button:hover {
            transform: translateY(-3px);
        }
        /* =========================================================
        APPLICATION
        ========================================================= */
        .apply-section {
            padding: 70px 0;
            background: white;
        }
        .apply-container {
            display: grid;
            grid-template-columns:
                0.9fr 1.1fr;
            gap: 60px;
            align-items: center;
        }
        .apply-content h2 {
            color: var(--secondary);
            font-size:
                clamp(35px, 4vw, 50px);
            line-height: 1.1;
            margin-bottom: 18px;
        }
        .apply-content h2 span {
            color: var(--primary);
        }
        .apply-content > p {
            max-width: 560px;
            color: var(--muted);
            margin-bottom: 25px;
        }
        .apply-points {
            display: grid;
            gap: 13px;
        }
        .apply-points div {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
        }
        .apply-points strong {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--primary);
            color: white;
        }
        /* =========================================================
        APPLICATION FORM
        ========================================================= */
        .application-card {
            padding: 32px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow:
                var(--shadow-3d);
        }
        .application-card h2 {
            color: var(--secondary);
            font-size: 25px;
            margin-bottom: 6px;
        }
        .application-card > p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 23px;
        }
        .form-group {
            margin-bottom: 17px;
        }
        .form-group label {
            display: block;
            color: var(--secondary);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 7px;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: #f8fafc;
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            outline: none;
            padding: 12px 13px;
            transition: 0.3s;
        }
        .form-group input,
        .form-group select {
            height: 45px;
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
                0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .apply-button {
            width: 100%;
        }
        /* =========================================================
        CTA
        ========================================================= */
        .cta-section {
            padding: 40px 0;
            background: var(--light);
        }
        .cta-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            padding: 45px;
            border-radius: 25px;
            background:
                radial-gradient(
                    circle at 90% 20%,
                    rgba(96, 165, 250, 0.2),
                    transparent 30%
                ),
                var(--primary);
            color: white;
            box-shadow:
                0 12px 0 #1744a0,
                0 25px 45px rgba(37, 99, 235, 0.25);
        }
        .cta-container .section-label {
            color: white;
            background:
                rgba(255, 255, 255, 0.15);
        }
        .cta-container h2 {
            max-width: 700px;
            font-size:
                clamp(30px, 4vw, 45px);
            line-height: 1.1;
            margin-bottom: 12px;
        }
        .cta-container h2 span {
            color: #bfdbfe;
        }
        .cta-container p {
            color: #dbeafe;
            max-width: 650px;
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
            .benefits-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }
            .apply-container {
                grid-template-columns: 1fr;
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
            .career-header {
                padding: 50px 0;
            }
            .career-header h1 {
                font-size: 38px;
            }
            .career-header p {
                font-size: 14px;
            }
            .why-section,
            .jobs-section,
            .apply-section {
                padding: 45px 0;
            }
            .benefits-grid,
            .jobs-grid {
                grid-template-columns: 1fr;
            }
            .section-heading {
                margin-bottom: 30px;
            }
            .section-heading h2 {
                font-size: 32px;
            }
            .application-card {
                padding: 24px;
            }
            .cta-container {
                flex-direction: column;
                align-items: flex-start;
                padding: 30px 25px;
            }
            .cta-container h2 {
                font-size: 32px;
            }
            .cta-container .btn {
                width: 100%;
            }
            .footer-grid {
                grid-template-columns:
                    1fr 1fr;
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
            .career-header h1 {
                font-size: 33px;
            }
            .job-card {
                padding: 22px;
            }
            .application-card {
                padding: 20px;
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
            <a href="login.php" class="btn btn-outline">Login</a>
            <a href="sign.php" class="btn btn-primary">Sign In</a>
        </div>
    </div>
</header>
<!-- =====================================================
     PAGE HEADER
===================================================== -->
<section class="career-header">
    <div class="container">
        <span class="page-badge">
            JOIN OUR TEAM
        </span>
        <h1>
            Build Your <span>Career</span>
            With Us
        </h1>
        <p>
            Join Home Service and become part of a growing team
            working to make professional home services simple,
            reliable, and convenient.
        </p>
        <a href="#jobs" class="btn btn-primary">
            View Open Positions
        </a>
    </div>
</section>
<!-- =====================================================
     WHY JOIN US
===================================================== -->
<section class="why-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-label">
                WHY HOME SERVICE
            </span>
            <h2>
                Grow With <span>Our Team</span>
            </h2>
            <p>
                We believe great services are built by great people.
                Join us and work in an environment where your ideas,
                skills, and growth matter.
            </p>
        </div>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    🚀
                </div>
                <h3>
                    Career Growth
                </h3>
                <p>
                    Develop your skills and explore opportunities
                    to grow professionally with our organization.
                </p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    💡
                </div>
                <h3>
                    New Ideas
                </h3>
                <p>
                    Share your ideas and contribute to improving
                    the way customers book home services.
                </p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    🤝
                </div>
                <h3>
                    Great Team
                </h3>
                <p>
                    Work with a supportive team that values
                    collaboration and professional development.
                </p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    🏆
                </div>
                <h3>
                    Recognition
                </h3>
                <p>
                    We appreciate hard work and recognize
                    contributions that help our company grow.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- =====================================================
     OPEN POSITIONS
===================================================== -->
<section class="jobs-section" id="jobs">
    <div class="container">
        <div class="section-heading">
            <span class="section-label">
                CURRENT OPENINGS
            </span>
            <h2>
                Find Your <span>Opportunity</span>
            </h2>
            <p>
                Explore our current career opportunities and
                choose a role that matches your skills and interests.
            </p>
        </div>
        <div class="jobs-grid">
            <!-- JOB 1 -->
            <div class="job-card">
                <div class="job-top">
                    <div class="job-icon">
                        💻
                    </div>
                    <span class="job-type">
                        Full Time
                    </span>
                </div>
                <h3>
                    PHP Developer
                </h3>
                <p class="job-location">
                    📍 Office / On-site
                </p>
                <p>
                    Work on our Home Service Booking System,
                    develop backend functionality, APIs,
                    database features, and booking modules.
                </p>
                <div class="job-skills">
                    <span>PHP</span>
                    <span>MySQL</span>
                    <span>HTML</span>
                    <span>CSS</span>
                </div>
                <a href="#apply"
                   class="job-button">
                    Apply Now →
                </a>
            </div>
            <!-- JOB 2 -->
            <div class="job-card">
                <div class="job-top">
                    <div class="job-icon">
                        🎨
                    </div>
                    <span class="job-type">
                        Full Time
                    </span>
                </div>
                <h3>
                    Frontend Developer
                </h3>
                <p class="job-location">
                    📍 Office / On-site
                </p>
                <p>
                    Create modern, responsive, and user-friendly
                    interfaces for our customers and service
                    professionals.
                </p>
                <div class="job-skills">
                    <span>HTML</span>
                    <span>CSS</span>
                    <span>JavaScript</span>
                    <span>Bootstrap</span>
                </div>
                <a href="#apply"
                   class="job-button">
                    Apply Now →
                </a>
            </div>
            <!-- JOB 3 -->
            <div class="job-card">
                <div class="job-top">
                    <div class="job-icon">
                        📱
                    </div>
                    <span class="job-type">
                        Internship
                    </span>
                </div>
                <h3>
                    Web Development Intern
                </h3>
                <p class="job-location">
                    📍 Office / On-site
                </p>
                <p>
                    Learn and work on real-world web development
                    projects while gaining practical experience
                    with our development team.
                </p>
                <div class="job-skills">
                    <span>PHP</span>
                    <span>HTML</span>
                    <span>CSS</span>
                    <span>JavaScript</span>
                </div>
                <a href="#apply"
                   class="job-button">
                    Apply Now →
                </a>
            </div>
            <!-- JOB 4 -->
            <div class="job-card">
                <div class="job-top">
                    <div class="job-icon">
                        📊
                    </div>
                    <span class="job-type">
                        Full Time
                    </span>
                </div>
                <h3>
                    Digital Marketing Executive
                </h3>
                <p class="job-location">
                    📍 Office / On-site
                </p>
                <p>
                    Help grow our online presence through content,
                    social media, digital campaigns, and customer
                    engagement.
                </p>
                <div class="job-skills">
                    <span>Marketing</span>
                    <span>SEO</span>
                    <span>Social Media</span>
                </div>
                <a href="#apply"
                   class="job-button">
                    Apply Now →
                </a>
            </div>
        </div>
    </div>
</section>
<!-- =====================================================
     APPLICATION SECTION
===================================================== -->
<section class="apply-section" id="apply">
    <div class="container apply-container">
        <div class="apply-content">
            <span class="section-label">
                WORK WITH US
            </span>
            <h2>
                Don't See Your <span>Role?</span>
            </h2>
            <p>
                We are always interested in meeting talented,
                motivated people. Send us your details and tell
                us how you can contribute to Home Service.
            </p>
            <div class="apply-points">
                <div>
                    <strong>✓</strong>
                    Skilled professionals
                </div>
                <div>
                    <strong>✓</strong>
                    Creative thinkers
                </div>
                <div>
                    <strong>✓</strong>
                    Fresh graduates
                </div>
                <div>
                    <strong>✓</strong>
                    Internship applicants
                </div>
            </div>
        </div>
        <div class="application-card">
            <h2>
                Send Your Application
            </h2>
            <p>
                Fill in your details and our team can contact
                you regarding suitable opportunities.
            </p>
            <form action="#" method="post">
                <div class="form-group">
                    <label>
                        Full Name
                    </label>
                    <input type="text"
                           name="name"
                           placeholder="Enter your full name"
                           required>
                </div>
                <div class="form-group">
                    <label>
                        Email Address
                    </label>
                    <input type="email"
                           name="email"
                           placeholder="Enter your email"
                           required>
                </div>
                <div class="form-group">
                    <label>
                        Position
                    </label>
                    <select name="position">
                        <option value="">
                            Select Position
                        </option>
                        <option>
                            PHP Developer
                        </option>
                        <option>
                            Frontend Developer
                        </option>
                        <option>
                            Web Development Intern
                        </option>
                        <option>
                            Digital Marketing Executive
                        </option>
                        <option>
                            Other
                        </option>
                    </select>
                </div>
                <div class="form-group">
                    <label>
                        Message
                    </label>
                    <textarea name="message"
                              rows="4"
                              placeholder="Tell us about yourself"></textarea>
                </div>
                <button type="submit"
                        class="btn btn-primary apply-button">
                    Submit Application
                </button>
            </form>
        </div>
    </div>
</section>
<!-- =====================================================
     CTA
===================================================== -->
<section class="cta-section">
    <div class="container">
        <div class="cta-container">
            <div>
                <span class="section-label">
                    START YOUR JOURNEY
                </span>
                <h2>
                    Ready to Build Your
                    <span>Future?</span>
                </h2>
                <p>
                    Join Home Service and help us create better
                    experiences for customers and professionals.
                </p>
            </div>
            <a href="#jobs"
               class="btn btn-light">
                Explore Jobs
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
