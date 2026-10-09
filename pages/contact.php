<?php
$success = false;
$errors  = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name === '') {
        $errors[] = "Please enter your name.";
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if ($message === '') {
        $errors[] = "Please enter a message.";
    }
    if (empty($errors)) {
        // TODO: send email / save to database here
        $success = true;
        $name = $email = $phone = $message = '';
        $service = '';
    }
}
$services_list = [
    "Electrician", "Plumber", "AC Repair", "Home Cleaning", "Carpenter",
    "Painter", "Laptop Repair", "Mobile Repair", "TV Repair", "Pest Control",
    "Gardening", "Car Wash", "RO Service", "Packers & Movers", "CCTV Installation"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - HomeServe Booking System</title>
<link rel="stylesheet" href="style.css">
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
            --shadow-3d: 0 18px 0 rgba(15, 23, 42, 0.08),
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
        img {
            display: block;
            max-width: 100%;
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
            color: var(--white);
            background: var(--primary);
            box-shadow: 0 8px 0 #1744a0,
                        0 14px 25px rgba(37, 99, 235, 0.25);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            background: var(--primary-dark);
            box-shadow: 0 11px 0 #1744a0,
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
        .btn-dark {
            color: white;
            background: var(--secondary);
            box-shadow: 0 8px 0 #020617,
                        0 15px 30px rgba(15, 23, 42, 0.25);
        }
        .btn-dark:hover {
            transform: translateY(-3px);
        }
        /* =========================================================
        PAGE HEADER (used on inner pages like Services)
        ========================================================= */
        .page-header {
            padding: 60px 0 55px;
            text-align: center;
            background:
                radial-gradient(circle at 80% 20%, rgba(37, 99, 235, 0.15), transparent 30%),
                linear-gradient(135deg, #f8fafc, #eef5ff);
        }
        .page-header h1 {
            font-size: clamp(38px, 5vw, 58px);
            line-height: 1.1;
            color: var(--secondary);
            margin-bottom: 14px;
        }
        .page-header h1 span {
            color: var(--primary);
        }
        .page-header p {
            color: var(--muted);
            max-width: 600px;
            margin: 0 auto;
            font-size: 17px;
        }
        /* =========================================================
        SECTION HEADING
        ========================================================= */
        .hero-badge,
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
        .section-heading {
            max-width: 760px;
            margin: 0 auto 40px;
            text-align: center;
        }
        .section-heading h2 {
            font-size: clamp(32px, 4vw, 48px);
            line-height: 1.15;
            color: var(--secondary);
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
        /* =========================================================
        SERVICES
        ========================================================= */
        .services-section {
            padding: 60px 0 70px;
            background: #f8fafc;
        }
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }
        .service-card {
            display: flex;
            flex-direction: column;
            padding: 28px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: 0 9px 0 #e2e8f0,
                        0 18px 35px rgba(15, 23, 42, 0.08);
            transition: 0.35s;
        }
        .service-card:hover {
            transform: translateY(-10px) rotateX(2deg);
            box-shadow: 0 15px 0 #cbd5e1,
                        0 28px 45px rgba(15, 23, 42, 0.15);
        }
        .service-icon {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            border-radius: 18px;
            font-size: 29px;
            margin-bottom: 20px;
            box-shadow: inset 0 -5px 0 rgba(0, 0, 0, 0.08);
        }
        .icon-yellow {
            background: #fef3c7;
        }
        .icon-pink {
            background: #fce7f3;
        }
        .icon-blue {
            background: #dbeafe;
        }
        .icon-beige {
            background: #fef3c7;
        }
        .icon-cyan {
            background: #cffafe;
        }
        .icon-green {
            background: #dcfce7;
        }
        .service-card h3 {
            color: var(--secondary);
            font-size: 21px;
            margin-bottom: 5px;
        }
        .service-subtitle {
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .service-card p {
            color: var(--muted);
            font-size: 14px;
            margin: 15px 0 20px;
            min-height: 55px;
        }
        .service-footer {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }
        .service-price {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }
        .service-price strong {
            color: var(--secondary);
            font-size: 16px;
        }
        .service-price span {
            color: var(--muted);
            font-size: 11px;
        }
        .service-card a.service-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 18px;
            border-radius: 10px;
            background: var(--primary);
            color: white;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 6px 0 #1744a0;
            transition: 0.3s;
        }
        .service-card a.service-btn:hover {
            transform: translateY(-2px);
            background: var(--primary-dark);
        }
        /* =========================================================
        CTA
        ========================================================= */
        .cta-section {
            padding: 10px 0 70px;
            background: #f8fafc;
        }
        .cta-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            padding: 45px;
            border-radius: 25px;
            background:
                radial-gradient(circle at 90% 20%, rgba(96, 165, 250, 0.2), transparent 30%),
                var(--primary);
            color: white;
            box-shadow: 0 12px 0 #1744a0,
                        0 25px 45px rgba(37, 99, 235, 0.25);
        }
        .cta-container .section-label {
            color: white;
            background: rgba(255, 255, 255, 0.15);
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
        /* =========================================================
        CONTACT PAGE
        ========================================================= */
        .contact-section {
            padding: 60px 0 70px;
            background: #f8fafc;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: 30px;
            align-items: start;
        }
        /* ---- info column ---- */
        .contact-info-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
            margin-bottom: 25px;
        }
        .contact-info-card {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 22px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 7px 0 #e2e8f0,
                        0 14px 28px rgba(15, 23, 42, 0.07);
            transition: 0.3s;
        }
        .contact-info-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 0 #dbeafe,
                        0 22px 35px rgba(15, 23, 42, 0.12);
        }
        .contact-icon {
            flex: 0 0 52px;
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: #dbeafe;
            color: var(--primary);
            font-size: 20px;
            font-weight: 900;
        }
        .contact-info-card h3 {
            font-size: 16px;
            color: var(--secondary);
            margin-bottom: 4px;
        }
        .contact-info-card p,
        .contact-info-card a {
            color: var(--muted);
            font-size: 13.5px;
            display: block;
        }
        .contact-info-card a:hover {
            color: var(--primary);
        }
        .social-row {
            display: flex;
            gap: 10px;
        }
        .social-row a {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: white;
            border: 1px solid var(--border);
            color: var(--primary);
            font-weight: 800;
            font-size: 13px;
            transition: 0.3s;
        }
        .social-row a:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }
        /* ---- form column ---- */
        .contact-form-card {
            padding: 34px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: var(--shadow-3d);
        }
        .contact-form-card h2 {
            font-size: 26px;
            color: var(--secondary);
            margin-bottom: 6px;
        }
        .contact-form-card > p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 26px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 18px;
        }
        .form-group label {
            font-size: 13px;
            font-weight: 700;
            color: var(--secondary);
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 13px 15px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text);
            outline: none;
            transition: 0.25s;
            background: var(--light);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }
        .contact-form-card .btn {
            width: 100%;
            margin-top: 5px;
        }
        .form-note {
            margin-top: 14px;
            font-size: 12px;
            color: var(--muted);
            text-align: center;
        }
        .form-success {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 18px;
            border-radius: 14px;
            background: #dcfce7;
            color: #15803d;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 22px;
        }
        /* ---- map ---- */
        .map-wrapper {
            margin-top: 45px;
            padding: 10px;
            background: white;
            border-radius: 22px;
            box-shadow: var(--shadow-3d);
        }
        .map-frame {
            width: 100%;
            height: 340px;
            border: 0;
            border-radius: 16px;
            display: block;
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
        RESPONSIVE TABLET
        ========================================================= */
        @media (max-width: 950px) {
            .nav-menu {
                gap: 14px;
            }
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .contact-grid {
                grid-template-columns: 1fr;
            }
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        /* =========================================================
        RESPONSIVE MOBILE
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
                padding: 40px 0;
            }
            .page-header h1 {
                font-size: 34px;
            }
            .page-header p {
                font-size: 15px;
            }
            .services-grid {
                grid-template-columns: 1fr;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .contact-form-card {
                padding: 24px;
            }
            .map-frame {
                height: 260px;
            }
            .services-section {
                padding: 45px 0;
            }
            .section-heading {
                margin-bottom: 28px;
            }
            .section-heading h2 {
                font-size: 32px;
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
            .nav-buttons .btn-outline {
                display: none;
            }
            .page-header h1 {
                font-size: 30px;
            }
            .footer-grid {
                grid-template-columns: 1fr;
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
            <a href="contact.php" class="active">Contact</a>
            <a href="Order.php">Order</a>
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
        <span class="hero-badge">WE'D LOVE TO HEAR FROM YOU</span>
        <h1>Get in <span>touch</span> with us</h1>
        <p>Questions about a booking, a service, or a partnership? Send us a message and our team will get back to you shortly.</p>
    </div>
</section>
<!-- ================= CONTACT ================= -->
<section class="contact-section">
    <div class="container">
        <div class="contact-grid">
            <!-- ---- INFO COLUMN ---- -->
            <div>
                <div class="contact-info-list">
                    <div class="contact-info-card">
                        <div class="contact-icon">📍</div>
                        <div>
                            <h3>Our Office</h3>
                            <p>4th Floor, Sunrise Business Park, Andheri East, Mumbai, Maharashtra 400069</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="contact-icon">📞</div>
                        <div>
                            <h3>Call Us</h3>
                            <a href="tel:+911234567890">+91 12345 67890</a>
                            <a href="tel:+918000112233">+91 80001 12233</a>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="contact-icon">✉️</div>
                        <div>
                            <h3>Email Us</h3>
                            <a href="mailto:support@homeserve.com">support@homeserve.com</a>
                            <a href="mailto:bookings@homeserve.com">bookings@homeserve.com</a>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="contact-icon">🕒</div>
                        <div>
                            <h3>Working Hours</h3>
                            <p>Mon – Sat: 8:00 AM – 9:00 PM</p>
                            <p>Sunday: 9:00 AM – 6:00 PM</p>
                        </div>
                    </div>
                </div>
                <div class="social-row">
                    <a href="#" aria-label="Facebook">FB</a>
                    <a href="#" aria-label="Instagram">IG</a>
                    <a href="#" aria-label="Twitter / X">X</a>
                    <a href="#" aria-label="LinkedIn">IN</a>
                </div>
            </div>
            <!-- ---- FORM COLUMN ---- -->
            <div class="contact-form-card">
                <h2>Send us a message</h2>
                <p>Fill in the form below and we'll respond within 24 hours.</p>
                <?php if ($success): ?>
                    <div class="form-success">✅ Thanks! Your message has been sent — we'll be in touch soon.</div>
                <?php endif; ?>
                <?php if (!empty($errors)): ?>
                    <div class="form-success" style="background:#fee2e2; color:#b91c1c;">
                        ⚠️ <?php echo implode(' ', array_map('htmlspecialchars', $errors)); ?>
                    </div>
                <?php endif; ?>
                <form action="contact.php" method="post" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" placeholder="John Doe"
                                   value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="+91 98765 43210"
                                   value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="you@example.com"
                               value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="service">Service You're Interested In</label>
                        <select id="service" name="service">
                            <option value="">Select a service (optional)</option>
                            <?php foreach ($services_list as $s): ?>
                                <option value="<?php echo htmlspecialchars($s); ?>"
                                    <?php echo (isset($service) && $service === $s) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($s); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" placeholder="Tell us a bit about what you need..."
                                  required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                    <p class="form-note">We typically reply within a few hours during working hours.</p>
                </form>
            </div>
        </div>
        <!-- ---- MAP ---- -->
        <div class="map-wrapper">
            <iframe
                class="map-frame"
                src="https://www.google.com/maps?q=Andheri%20East%2C%20Mumbai&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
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
</body>
</html>
