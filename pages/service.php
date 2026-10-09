<?php
$icon_colors = ["icon-yellow", "icon-pink", "icon-blue", "icon-beige", "icon-cyan", "icon-green"];
$services = [
    ["icon" => "⚡", "title" => "Electrician",        "tag" => "Certified Pros",   "desc" => "Wiring repairs, switchboard fixes and safety inspections at home.", "price" => "₹299"],
    ["icon" => "🚿", "title" => "Plumber",            "tag" => "Same-Day Fix",     "desc" => "Leak repairs, pipe fitting and kitchen or bathroom plumbing work.", "price" => "₹249"],
    ["icon" => "❄️", "title" => "AC Repair",          "tag" => "Quick Response",   "desc" => "Gas refill, servicing and repair for split and window ACs.",        "price" => "₹399"],
    ["icon" => "🧹", "title" => "Home Cleaning",      "tag" => "Deep Clean",       "desc" => "Full home or apartment cleaning by trained cleaning professionals.", "price" => "₹599"],
    ["icon" => "🪚", "title" => "Carpenter",          "tag" => "Custom Work",      "desc" => "Furniture repair, assembly and custom woodwork for your home.",     "price" => "₹349"],
    ["icon" => "🎨", "title" => "Painter",            "tag" => "Neat Finish",      "desc" => "Interior and exterior wall painting with premium finish options.",  "price" => "₹15/sqft"],
    ["icon" => "💻", "title" => "Laptop Repair",      "tag" => "Doorstep Service", "desc" => "Hardware and software troubleshooting for laptops at your home.",   "price" => "₹399"],
    ["icon" => "📱", "title" => "Mobile Repair",      "tag" => "Genuine Parts",    "desc" => "Screen, battery and software repair for all smartphone brands.",    "price" => "₹299"],
    ["icon" => "📺", "title" => "TV Repair",          "tag" => "Expert Techs",     "desc" => "Diagnosis and repair for LED, LCD and smart TVs of all sizes.",     "price" => "₹349"],
    ["icon" => "🐜", "title" => "Pest Control",       "tag" => "Family Safe",      "desc" => "Safe and effective treatment for termites, roaches and rodents.",   "price" => "₹899"],
    ["icon" => "🌿", "title" => "Gardening",          "tag" => "Regular Care",     "desc" => "Lawn mowing, trimming and plant care for gardens and terraces.",    "price" => "₹449"],
    ["icon" => "🚗", "title" => "Car Wash",           "tag" => "At Your Doorstep", "desc" => "Exterior wash and interior detailing done right outside your home.", "price" => "₹299"],
    ["icon" => "💧", "title" => "RO Service",         "tag" => "Filter Care",      "desc" => "Installation, filter change and servicing for water purifiers.",    "price" => "₹399"],
    ["icon" => "📦", "title" => "Packers & Movers",   "tag" => "Safe Relocation",  "desc" => "End-to-end packing, loading and moving for home relocation.",       "price" => "On Quote"],
    ["icon" => "📹", "title" => "CCTV Installation",  "tag" => "Home Security",    "desc" => "Camera setup, wiring and configuration for home surveillance.",     "price" => "₹699"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Services - HomeServe Booking System</title>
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
        .breadcrumb {
            margin-top: 20px;
            font-size: 13px;
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .breadcrumb a {
            color: var(--primary);
            font-weight: 700;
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
            <a href="../index.php" >Home</a>
            <a href="service.php" class="active">Services</a>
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
<!-- ================= PAGE HEADER ================= -->
<section class="page-header">
    <div class="container">
        <span class="hero-badge">15+ HOME SERVICES</span>
        <h1>All the help your home <span>needs</span>, in one place</h1>
        <p>Verified professionals for repairs, cleaning and maintenance — booked online and at your door within hours.</p>
    </div>
</section>
<!-- ================= SERVICES ================= -->
<section class="services-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-label">WHAT WE OFFER</span>
            <h2>Browse our <span>service</span> categories</h2>
            <p>Every professional is background-verified and rated by real customers. Pick a service and book a slot that works for you.</p>
        </div>
        <div class="services-grid">
            <?php foreach ($services as $i => $service): ?>
                <div class="service-card">
                    <div class="service-icon <?php echo $icon_colors[$i % count($icon_colors)]; ?>">
                        <?php echo $service['icon']; ?>
                    </div>
                    <span class="service-subtitle"><?php echo htmlspecialchars($service['tag']); ?></span>
                    <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                    <p><?php echo htmlspecialchars($service['desc']); ?></p>
                    <div class="service-footer">
                        <div class="service-price">
                            <strong><?php echo htmlspecialchars($service['price']); ?></strong>
                            <span>Starting price</span>
                        </div>
                        <a href="Order.php?service=<?php echo urlencode($service['title']); ?>" class="service-btn">
                            Book Now
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- ================= CTA ================= -->
<section class="cta-section">
    <div class="container">
        <div class="cta-container">
            <div>
                <span class="section-label">NEED SOMETHING ELSE?</span>
                <h2>Can't find the <span>right</span> service?</h2>
                <p>Tell us what you need and we'll match you with a verified professional near you.</p>
            </div>
            <a href="contact.php" class="btn btn-dark">Request a Service</a>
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
