<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>BLOG</title>
    <link rel="stylesheet" href="Blog.css">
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
                background: var(--primary)
            }

 /* blog hero */
            .blog-hero {
                padding: 70px 0 60px;
                text-align: center;
                background: radial-gradient( circle at 80% 20%, rgba(37, 99, 235, 0.15), transparent 30% ), linear-gradient( 135deg,  #f8fafc,  #eef5ff);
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
                margin-bottom: 16px;
            }

            .blog-hero h1 {
                color: var(--secondary);
                font-size: clamp(40px, 5vw, 65px);
                line-height: 1.05;
                margin-bottom: 20px;
            }

            .blog-hero h1 span {
                color: var(--primary);
            }

            .blog-hero p {
                max-width: 700px;
                margin: auto;
                color: var(--muted);
                font-size: 17px;
            }

 /* blog section */
            .blog-section {
                padding: 65px 0;
                background: var(--light);
            }

            .section-heading {
                max-width: 760px;
                margin: 0 auto 42px;
                text-align: center;
            }

            .section-heading h2 {
                color: var(--secondary);
                font-size: clamp(32px, 4vw, 48px);
                line-height: 1.15;
                margin-bottom: 15px;
            }

            .section-heading h2 span {
                color: var(--primary);
            }

            .section-heading p {
                color: var(--muted);
                max-width: 680px;
                margin: auto;
            }

 /* blog grid */
            .blog-grid {
                display: grid;
                grid-template-columns:
                    repeat(3, 1fr);
                gap: 24px;
            }

 /* blog card */
            .blog-card {
                overflow: hidden;
                background: white;
                border: 1px solid var(--border);
                border-radius: 22px;
                box-shadow:
                    0 9px 0 #e2e8f0,
                    0 18px 35px rgba(15, 23, 42, 0.08);
                transition: 0.35s;
            }

            .blog-card:hover {
                transform:
                    translateY(-9px)
                    rotateX(2deg);
                box-shadow:
                    0 15px 0 #cbd5e1,
                    0 28px 45px rgba(15, 23, 42, 0.15);
            }

 /* blog image area */
            .blog-image {
                height: 190px;
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                background: radial-gradient( circle at 80% 20%,  rgba(37, 99, 235, 0.2),transparent 35% ),linear-gradient( 135deg, #eff6ff, #dbeafe );
            }

            .blog-icon {
                width: 85px;
                height: 85px;
                display: grid;
                place-items: center;
                border-radius: 25px;
                background: white;
                font-size: 42px;
                box-shadow:
                    0 10px 0 #bfdbfe,
                    0 20px 30px rgba(37, 99, 235, 0.15);
            }

            .blog-category {
                position: absolute;
                left: 18px;
                top: 18px;
                padding: 6px 11px;
                border-radius: 20px;
                background: var(--primary);
                color: white;
                font-size: 10px;
                font-weight: 800;
                letter-spacing: 1px;
            }

 /* blog content */
            .blog-content {
                padding: 25px;
            }

            .blog-date {
                color: var(--primary);
                font-size: 11px;
                font-weight: 700;
                margin-bottom: 8px;
            }

            .blog-content h2 {
                color: var(--secondary);
                font-size: 20px;
                line-height: 1.3;
                margin-bottom: 12px;
            }

            .blog-content p {
                color: var(--muted);
                font-size: 13px;
                margin-bottom: 18px;
            }

            .read-more {
                color: var(--primary);
                font-size: 13px;
                font-weight: 800;
                transition: 0.3s;
            }

            .read-more:hover {
                color: var(--primary-dark);
                padding-left: 5px;
            }

 /* benefit section */
            .blog-benefits {
                padding: 70px 0;
                background: white;
            }

            .benefits-container {
                display: grid;
                grid-template-columns:
                    1.1fr 0.9fr;
                align-items: center;
                gap: 70px;
            }

            .benefits-content h2 {
                color: var(--secondary);
                font-size: clamp(35px, 4vw, 50px);
                line-height: 1.1;
                margin-bottom: 18px;
            }

            .benefits-content h2 span {
                color: var(--primary);
            }

            .benefits-content > p {
                color: var(--muted);
                max-width: 600px;
                margin-bottom: 25px;
            }

            .benefit-list {
                list-style: none;
                display: grid;
                gap: 16px;
                margin-bottom: 28px;
            }

            .benefit-list li {
                display: flex;
                align-items: flex-start;
                gap: 13px;
            }

            .check {
                flex: 0 0 30px;
                width: 30px;
                height: 30px;
                display: grid;
                place-items: center;
                border-radius: 50%;
                color: white;
                background: var(--primary);
                font-weight: bold;
            }

            .benefit-list strong {
                display: block;
                margin-bottom: 2px;
            }

            .benefit-list p {
                color: var(--muted);
                font-size: 13px;
            }

            .book-btn {
                margin-top: 5px;
            }

 /* benfit card */
            .benefit-card {
                padding: 45px 35px;
                background: linear-gradient( 145deg, #2563eb, #1d4ed8);
                color: white;
                border-radius: 28px;
                box-shadow: 0 14px 0 #1744a0, 0 28px 45px rgba(37, 99, 235, 0.25);
                transform: rotateY(-4deg) rotateX(2deg);
                transition: 0.4s;
            }

            .benefit-card:hover {
                transform: rotateY(0) rotateX(0) translateY(-8px);
            }

            .benefit-card-icon {
                width: 65px;
                height: 65px;
                display: grid;
                place-items: center;
                border-radius: 18px;
                background: rgba(255, 255, 255, 0.15);
                font-size: 30px;
                margin-bottom: 20px;
            }

            .benefit-card h3 {
                font-size: 28px;
                margin-bottom: 10px;
            }

            .benefit-card > p {
                color: #dbeafe;
                font-size: 14px;
                margin-bottom: 30px;
            }

            .benefit-stat {
                display: flex;
                flex-direction: column;
                padding-top: 20px;
                border-top: 1px solid rgba(255, 255, 255, 0.2);
            }

            .benefit-stat strong {
                font-size: 32px;
            }

            .benefit-stat span {
                color: #bfdbfe;
                font-size: 12px;
            }

 /* cta */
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
                background:radial-gradient(circle at 90% 20%, rgba(96, 165, 250, 0.2),  transparent 30% ), var(--primary);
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
                font-size: clamp(30px, 4vw, 45px);
                line-height: 1.1;
                max-width: 700px;
                margin-bottom: 12px;
            }

            .cta-container h2 span {
                color: #bfdbfe;
            }

            .cta-container p {
                color: #dbeafe;
                max-width: 650px;
            }

            .cta-container .btn {
                flex-shrink: 0;
            }

            .btn-white {
                color: var(--primary);
                background: white;
                box-shadow:
                    0 8px 0 #dbeafe,
                    0 15px 25px rgba(15, 23, 42, 0.15);
            }

            .btn-white:hover {
                transform: translateY(-3px);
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
                border-top:
                    1px solid #1e293b;
                text-align: center;
            }

            .footer-bottom p {
                color: #64748b;
                font-size: 12px;
            }

 /* table */
            @media (max-width: 950px) {
                .nav-menu {
                    gap: 14px;
                }

                .blog-grid {
                    grid-template-columns:
                        repeat(2, 1fr);
                }

                .benefits-container {
                    grid-template-columns: 1fr;
                }

                .benefit-card {
                    max-width: 650px;
                    width: 100%;
                  margin: auto;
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


                .blog-hero {
                    padding: 45px 0;
                }

                .blog-hero h1 {
                    font-size: 38px;
                }

                .blog-hero p {
                    font-size: 14px;
                }


                .blog-section {
                    padding: 45px 0;
                }

                .section-heading {
                    margin-bottom: 30px;
                }

                .section-heading h2 {
                    font-size: 32px;
                }

                .blog-grid {
                    grid-template-columns: 1fr;
                }

                .blog-image {
                    height: 180px;
                }

                .blog-benefits {
                    padding: 50px 0;
                }

                .benefits-content h2 {
                    font-size: 34px;
                }

                .benefit-card {
                    padding: 32px 25px;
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

                .footer {
                    padding-top: 40px;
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

 /* small mobile */
            @media (max-width: 400px) {
                .logo span {
                    font-size: 17px;
                }

                .logo small {
                    font-size: 8px;
                }

                .blog-hero h1 {
                    font-size: 32px;
                }

                .blog-content {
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

 <!-- navbar -->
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

 <!-- blog hero -->
<section class="blog-hero">
    <div class="container">
        <span class="page-badge">
            HOME SERVICE BLOG
        </span>
        <h1>
            Tips & Ideas for a
            <span>Better Home</span>
        </h1>
        <p>
            Discover useful home maintenance tips,
            service guides, cleaning ideas, and expert
            advice to keep your home comfortable and safe.
        </p>
    </div>
</section>

 <!-- blog section -->
<section class="blog-section">
    <div class="container">
        <!-- SECTION HEADING -->
        <div class="section-heading">
            <span class="section-label">
                LATEST ARTICLES
            </span>
            <h2>
                Helpful Tips for
                <span>Every Home</span>
            </h2>
            <p>
                Explore our latest articles and learn simple
                ways to maintain, clean, repair, and improve
                your home.
            </p>
        </div>

        <!-- BLOG GRID -->
        <div class="blog-grid">
            <!-- BLOG 01 -->
            <article class="blog-card">
                <div class="blog-image">
                    <div class="blog-icon">
                        ⚡
                    </div>
                    <span class="blog-category">
                        ELECTRICAL
                    </span>
                </div>
                <div class="blog-content">
                    <div class="blog-date">
                        August 10, 2026
                    </div>
                    <h2>
                        7 Important Electrical Safety
                        Tips for Your Home
                    </h2>
                    <p>
                        Learn simple electrical safety practices
                        that can help protect your family and
                        prevent common electrical problems.
                    </p>
                    <a href="#electrical"
                       class="read-more">
                        Read Article →
                    </a>
                </div>
            </article>

            <!-- BLOG 02 -->
            <article class="blog-card">
                <div class="blog-image">
                    <div class="blog-icon">
                        🚿
                    </div>
                    <span class="blog-category">
                        PLUMBING
                    </span>
                </div>
                <div class="blog-content">
                    <div class="blog-date">
                        August 08, 2026
                    </div>
                    <h2>
                        How to Prevent Common
                        Plumbing Problems
                    </h2>
                    <p>
                        Small plumbing issues can become expensive
                        problems. Discover easy maintenance tips
                        that every homeowner should know.
                    </p>
                    <a href="#plumbing"
                       class="read-more">
                        Read Article →
                    </a>
                </div>
            </article>

            <!-- BLOG 03 -->
            <article class="blog-card">
                <div class="blog-image">
                    <div class="blog-icon">
                        🧹
                    </div>
                    <span class="blog-category">
                        CLEANING
                    </span>
                </div>
                <div class="blog-content">
                    <div class="blog-date">
                        August 05, 2026
                    </div>
                    <h2>
                        Simple Home Cleaning Tips
                        That Save Your Time
                    </h2>
                    <p>
                        Make your cleaning routine easier with
                        practical tips for kitchens, bedrooms,
                        bathrooms, and other areas of your home.
                    </p>
                    <a href="#cleaning"
                       class="read-more">
                        Read Article →
                    </a>
                </div>
            </article>

            <!-- BLOG 04 -->
            <article class="blog-card">
                <div class="blog-image">
                    <div class="blog-icon">
                        ❄️
                    </div>

                    <span class="blog-category">
                        APPLIANCE
                    </span>
                </div>
                <div class="blog-content">
                    <div class="blog-date">
                        August 02, 2026
                    </div>
                    <h2>
                        How to Maintain Your
                        Air Conditioner
                    </h2>
                    <p>
                        Proper AC maintenance can improve cooling
                        performance and help your appliance work
                        efficiently throughout the season.
                    </p>
                    <a href="#ac"
                       class="read-more">
                        Read Article →
                    </a>
                </div>
            </article>
            <!-- BLOG 05 -->
            <article class="blog-card">
                <div class="blog-image">
                    <div class="blog-icon">
                        🪚
                    </div>
                    <span class="blog-category">
                        CARPENTRY
                    </span>
                </div>
                <div class="blog-content">
                    <div class="blog-date">
                        July 30, 2026
                    </div>
                    <h2>
                        Easy Ways to Take Care
                        of Wooden Furniture
                    </h2>
                    <p>
                        Follow these simple furniture-care tips
                        to keep your wooden tables, chairs, doors,
                        and cabinets looking better for longer.
                    </p>
                    <a href="#carpentry"
                       class="read-more">
                        Read Article →
                    </a>
                </div>
            </article>

            <!-- BLOG 06 -->
            <article class="blog-card">
                <div class="blog-image">
                    <div class="blog-icon">
                        🏠
                    </div>
                    <span class="blog-category">
                        HOME CARE
                    </span>
                </div>
                <div class="blog-content">
                    <div class="blog-date">
                        July 27, 2026
                    </div>
                    <h2>
                        Complete Home Maintenance
                        Checklist
                    </h2>
                    <p>
                        Use this simple checklist to regularly
                        inspect important areas of your home and
                        identify problems before they become bigger.
                    </p>
                    <a href="#maintenance"
                       class="read-more">
                        Read Article →
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

 <!-- why read our blog -->
<section class="blog-benefits">
    <div class="container benefits-container">
        <div class="benefits-content">
            <span class="section-label">
                HOME SERVICE GUIDE
            </span>
            <h2>
                Make Your Home
                <span>Better Every Day</span>
            </h2>
            <p>
                Our blog is designed to provide useful and
                easy-to-understand information for homeowners.
                Learn maintenance basics and discover when it
                is better to contact a professional.
            </p>
            <ul class="benefit-list">
                <li>
                    <span class="check">✓</span>
                    <div>
                        <strong>
                            Easy-to-understand tips
                        </strong>
                        <p>
                            Simple information that anyone
                            can follow.
                        </p>
                    </div>
                </li>
                <li>
                    <span class="check">✓</span>
                    <div>
                        <strong>
                            Home maintenance ideas
                        </strong>
                        <p>
                            Helpful ideas for keeping your
                            home in good condition.
                        </p>
                    </div>
                </li>
                <li>
                    <span class="check">✓</span>
                    <div>
                        <strong>
                            Professional service guidance
                        </strong>
                        <p>
                            Know when a home problem requires
                            professional assistance.
                        </p>
                    </div>
                </li>
            </ul>
            <a href="service.php"
               class="btn btn-primary book-btn">
                Book a Service
            </a>
        </div>
        <div class="benefit-card">
            <div class="benefit-card-icon">
                💡
            </div>
            <h3>
                Smart Home Care
            </h3>
            <p>
                Regular maintenance can help you identify
                small problems before they become expensive
                repairs.
            </p>
            <div class="benefit-stat">
                <strong>
                    24/7
                </strong>
                <span>
                    Home Service Support
                </span>
            </div>
        </div>
    </div>
</section>

 <!-- cta -->
<section class="cta-section">
    <div class="container cta-container">
        <div>
            <span class="section-label">
                NEED PROFESSIONAL HELP?
            </span>
            <h2>
                Don't Just Read About It.
                <span>Get It Done.</span>
            </h2>
            <p>
                Book a trusted home service professional
                whenever you need help.
            </p>
        </div>
        <a href="Order.php"class="btn btn-white">
            Book Service →
        </a>
    </div>
</section>

 <!-- footer -->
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
                <a href="service.php">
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