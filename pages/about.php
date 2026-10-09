<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Home Service Booking System</title>
    <link rel="stylesheet" href="../asstes/css/style.css">
    <style>
        .about-hero {
            width: min(1180px, 92%);
            min-height: 430px;
            margin: 70px auto 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            border-radius: 35px;
            background:
                radial-gradient(circle at 20% 20%,rgba(37, 99, 235, .16),transparent 30% ),
                radial-gradient(circle at 80% 70%, rgba(96, 165, 250, .18),transparent 30%), #ffffff;
            border: 1px solid #e8edf5;
            box-shadow:18px 22px 0 #e9edf3,28px 35px 50px rgba(0,0,0,.10);
            overflow: hidden;
            position: relative;
        }

        .about-hero::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(37,99,235,.08);
            top: -80px;
            left: -70px;
        }

        .about-hero::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(96,165,250,.10);
            right: -50px;
            bottom: -50px;
        }

        .about-hero-content {
            width: min(850px, 90%);
            padding: 60px;
            position: relative;
            z-index: 2;
        }

        .section-tag {
            display: inline-block;
            color: #2563eb;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .about-hero h1 {
            font-size: clamp(42px, 6vw, 72px);
            line-height: 1.05;
            letter-spacing: -3px;
            margin-bottom: 25px;
            color: #101828;
        }

        .about-hero h1 span {
            display: block;
            color: #2563eb;
        }

        .about-hero p {
            max-width: 650px;
            margin: auto;
            color: #667085;
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        /* button */
        .main-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 14px 22px;
            border-radius: 14px;
            color: white;
            background:linear-gradient(145deg, #2563eb, #1745a3);
            font-weight: 800;
            box-shadow:0 7px 0 #123d91,0 15px 30px rgba(37,99,235,.25);
            transition: .3s;
        }

        .main-btn:hover {
            transform: translateY(-5px);
            box-shadow:0 11px 0 #123d91,0 20px 35px rgba(37,99,235,.30);
        }

        .main-btn span {
            font-size: 20px;
        }

        .dark-btn {
            background: #ffffff;
            color: #101828;
            box-shadow:0 7px 0 #d8dee8,0 15px 30px rgba(0,0,0,.15);
        }

        /* welcome to section */
        .about-section {
            width: min(1180px, 92%);
            margin: 100px auto;
            display: grid;
            grid-template-columns:.9fr1.1fr;
            gap: 70px;
            align-items: center;
        }

        .about-image-card {
            height: 500px;
            position: relative;
            padding: 15px;
            background: white;
            border-radius: 30px;
            border: 1px solid #eeeeee;
            box-shadow:25px 30px 0 #e9edf3,35px 40px 55px rgba(0,0,0,.18);
            transform:rotateY(-7deg)rotateX(4deg);
            transition: .5s;
        transform-style: preserve-3d;
        }

        .about-image-card:hover {
            transform:rotateY(0)rotateX(0)translateY(-12px);
        }

        .about-image-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 22px;
        }

        .about-floating-card {
            position: absolute;
            left: -25px;
            bottom: 35px;
            padding: 16px 20px;
            display: flex;
            flex-direction: column;
            background: white;
            border-radius: 15px;
            box-shadow:0 15px 30px rgba(0,0,0,.15),0 5px 0 #e5e5e5;
        }

        .about-floating-card strong {
            font-size: 25px;
            color: #2563eb;
        }

        .about-floating-card span {
            color: #777;
            font-size: 12px;
        }

        .about-content h2 {
            font-size: clamp(38px, 5vw, 58px);
            line-height: 1.1;
            letter-spacing: -2px;
            margin-bottom: 25px;
        }

        .about-content h2 span {
            color: #2563eb;
        }

        .about-content p {
            color: #667085;
            line-height: 1.8;
            margin-bottom: 18px;
        }

        /* why choose us  */
        .why-section {
            width: min(1180px, 92%);
            margin: 120px auto;
        }

        .section-heading {
            text-align: center;
            max-width: 750px;
            margin: 0 auto 50px;
        }

        .section-heading h2 {
            font-size: clamp(38px, 5vw, 58px);
            line-height: 1.1;
            margin-bottom: 15px;
            letter-spacing: -2px;
        }

        .section-heading h2 span {
            color: #2563eb;
        }

        .section-heading p {
            color: #667085;
            line-height: 1.7;
        }

        .feature-grid {
            display: grid;
            grid-template-columns:repeat(3, 1fr);
            gap: 25px;
        }

        .feature-card {
            min-height: 240px;
            padding: 30px;
            background: #ffffff;
            border: 1px solid #eeeeee;
            border-radius: 25px;
            box-shadow:12px 15px 0 #edf0f4,20px 25px 35px rgba(0,0,0,.08);
            transition: .4s;
            transform-style: preserve-3d;
        }

        .feature-card:hover {
            transform:translateY(-12px)rotateX(4deg)rotateY(-4deg);
            box-shadow:18px 22px 0 #e4e9ef,25px 35px 45px rgba(0,0,0,.13);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            display: grid;
            place-items: center;
            margin-bottom: 20px;
            border-radius: 18px;
            color: white;
            background:linear-gradient(145deg, #2563eb, #1745a3);
            font-size: 25px;
            font-weight: bold;
            box-shadow:0 8px 0 #1745a3,0 15px 25px rgba(37,99,235,.20);
        }

        .feature-card h3 {
            font-size: 21px;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #667085;
            line-height: 1.7;
        }

        /* mission vision */
        .mission-section {
            width: min(1180px, 92%);
            margin: 100px auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .mission-card {
            padding: 35px;
            display: flex;
            gap: 25px;
            align-items: flex-start;
            background: white;
            border-radius: 25px;
            border: 1px solid #eeeeee;
            box-shadow:12px 15px 0 #edf0f4,20px 25px 35px rgba(0,0,0,.08);
            transition: .4s;
        }

        .mission-card:hover {
            transform:translateY(-10px)rotateX(3deg);
            box-shadow:18px 22px 0 #e4e9ef,25px 35px 45px rgba(0,0,0,.13);
        }


        .mission-icon {
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 18px;
            background: #eef5ff;
            font-size: 30px;
            box-shadow:inset 4px 4px 10px rgba(255,255,255,.8),0 8px 20px rgba(37,99,235,.12);
        }

        .mission-card h2 {
            font-size: 26px;
            margin-bottom: 12px;
        }

        .mission-card p {
            color: #667085;
            line-height: 1.7;
        }
        /* service */
        .services-section {
            width: min(1180px, 92%);
            margin: 120px auto;
        }

        .service-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }

        .service-pill {
            padding: 15px 25px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 30px;
            color: #334155;
            font-weight: 700;
            box-shadow:0 7px 0 #e9edf3,0 12px 25px rgba(0,0,0,.08);
            transition: .3s;
        }

        .service-pill:hover {
            color: white;
            background:linear-gradient(145deg, #2563eb, #1745a3);
            transform:translateY(-6px);
            box-shadow:0 10px 0 #123d91,0 18px 30px rgba(37,99,235,.20);
        }

        /* promise */
        .promise-section {
            width: min(1180px, 92%);
            margin: 120px auto;
            padding: 80px 30px;
            text-align: center;
            border-radius: 35px;
            background:
            radial-gradient( circle at 20% 20%, rgba(96,165,250,.25),transparent 25%),
            linear-gradient(145deg, #1d4ed8, #102a6b);
            box-shadow:20px 25px 55px rgba(0,0,0,.20);
            color: white;
        }

        .promise-content {
            max-width: 700px;
            margin: auto;
        }

        .promise-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: white;
            color: #2563eb;
            font-size: 32px;
            box-shadow:0 12px 25px rgba(0,0,0,.20);
        }

        .promise-section .section-tag {
            color: #bfdbfe;
        }

        .promise-section h2 {
            color: white;
            font-size: clamp(38px, 5vw, 58px);
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .promise-section h2 span {
            color: #93c5fd;
        }

        .promise-section p {
            color: #dbeafe;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        /* footer */
        footer {
            margin-top: 80px;
            padding: 80px 20px 25px;
            color: white;
            background:
            radial-gradient(circle at 20% 20%, rgba(96,165,250,.25),transparent 25%),
            linear-gradient(145deg, #101828, #0b1220);
        }

        .footer-top {
            width: min(1180px, 100%);
            margin: auto;
        }

        .footer-cta {
            text-align: center;
            padding: 60px 25px;
            border-radius: 35px;
            background:
            linear-gradient(145deg, #1d4ed8, #102a6b);
            box-shadow:20px 25px 55px rgba(0,0,0,.25);
            margin-bottom: 65px;
        }

        .footer-cta h2 {
            font-size: clamp(35px, 5vw, 55px);
            letter-spacing: -2px;
            margin-bottom: 15px;
        }

        .footer-cta p {
            color: #dbeafe;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .footer-btn {
            display: inline-block;
            padding: 15px 24px;
            color: #101828;
            background: white;
            border-radius: 14px;
            font-weight: 800;
            box-shadow:
                0 12px 25px rgba(0,0,0,.2);
            transition: .25s;
        }

        .footer-btn:hover {
            transform: translateY(-4px);
        }

        .footer-links {
            display: grid;
            grid-template-columns:
                2fr 1fr 1fr;
            gap: 40px;
            padding-bottom: 35px;
        }

        .footer-links > div {
            display: grid;
            gap: 12px;
            align-content: start;
        }

        .footer-links h3 {
            color: white;
            font-size: 17px;
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #98a2b3;
            font-size: 14px;
            transition: .2s;
        }

        .footer-links a:hover {
            color: white;
            transform: translateX(4px);
        }


        .footer-bottom {
            text-align: center;
            color: #98a2b3;
            border-top: 1px solid rgba(255,255,255,.10);
            padding-top: 25px;
            font-size: 14px;
        }


        /* reponsive */

        @media (max-width: 1000px) {
            .about-section {
                grid-template-columns: 1fr;
                gap: 60px;
            }

            .about-image-card {
                max-width: 650px;
                width: 100%;
                margin: auto;
            }

            .feature-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .mission-section {
                grid-template-columns: 1fr;
            }

            .footer-links {
                grid-template-columns: 1fr;
            }
        }


        @media (max-width: 700px) {
            header {
                width: calc(100% - 20px);
                margin: 10px auto;
                flex-wrap: wrap;
                padding: 10px;
                gap: 12px;
            }

            .logo {
                width: 48px;
                height: 48px;
            }

            nav {
                order: 3;
                width: 100%;
                overflow-x: auto;
                justify-content: flex-start;
            }

            nav a {
                font-size: 12px;
                padding: 9px 10px;
                white-space: nowrap;
            }

            .auth-buttons {
                margin-left: auto;
            }

            .auth-buttons button {
                padding: 9px 11px;
                font-size: 12px;
            }

            .about-hero {
                width: calc(100% - 20px);
                min-height: 380px;
                margin-top: 40px;
                margin-bottom: 70px;
                box-shadow:
                    10px 12px 0 #e9edf3,
                    15px 20px 30px rgba(0,0,0,.12);
            }

            .about-hero-content {
                padding: 35px 20px;
            }

            .about-hero h1 {
                font-size: 42px;
                letter-spacing: -2px;
            }

            .about-hero p {
                font-size: 15px;
            }

            .about-section,
            .why-section,
            .mission-section,
            .services-section {
                width: calc(100% - 30px);
                margin-top: 70px;
                margin-bottom: 70px;
            }

            .about-image-card {
                height: 350px;
                transform:rotateY(-3deg) rotateX(2deg);
                box-shadow:
                    10px 12px 0 #e9edf3,
                    15px 20px 25px rgba(0,0,0,.15);
            }

            .about-floating-card {
                left: 10px;
                bottom: 20px;
            }

            .about-content h2 {
                font-size: 38px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .feature-card {
                min-height: auto;
            }
            .mission-card {
                flex-direction: column;
            }

            .promise-section {
                width: calc(100% - 20px);
                padding: 55px 20px;
                margin-top: 70px;
                margin-bottom: 70px;
            }

            .promise-section h2 {
                font-size: 38px;
            }

            .footer-cta {
                padding: 40px 20px;
            }

            .footer-cta h2 {
                font-size: 32px;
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
            <a href="../index.php">Home</a>
            <a href="service.php">Services</a>
            <a href="about.php" class="active">About</a>
            <a href="contact.php">Contact</a>
            <a href="Order.php">Order</a>
        </nav>
        <div class="nav-buttons">
            <a href="login.php" class="btn btn-outline">Login</a>
            <a href="sign.php" class="btn btn-primary">Sign In</a>
        </div>
    </div>
</header>

 <!-- about hero -->
<section class="about-hero">
    <div class="about-hero-content">
        <span class="section-tag">ABOUT HOME SERVICE</span>
        <h1>
            Your Trusted Partner
            <span>For Every Home.</span>
        </h1>
        <p>
            We connect customers with trusted professionals
            for reliable, affordable and professional home
            services at your doorstep.
        </p>
        <a href="service.php" class="main-btn">
            Explore Our Services
            <span>→</span>
        </a>
    </div>
</section>

 <!-- welcome section -->
<section class="about-section">
    <div class="about-image-card">
        <img
            src="../asstes/image/p9.jpeg" alt="Home Service Professional">
        <div class="about-floating-card">
            <strong>10K+</strong>
            <span>Happy Customers</span>
        </div>
    </div>
    <div class="about-content">
        <span class="section-tag">WHO WE ARE</span>
        <h2>
            Welcome To
            <span>Home Service.</span>
        </h2>
        <p>
            Home Service is a trusted platform that connects
            customers with skilled professionals for all
            household needs.
        </p>
        <p>
            From plumbing and electrical repairs to home
            cleaning, painting, appliance servicing and more,
            we provide reliable, affordable and high-quality
            services.
        </p>
        <p>
            Our goal is to provide fast, reliable and affordable
            solutions while ensuring customer satisfaction
            through quality service and easy online booking.
        </p>
        <a href="service.php" class="main-btn">
            View Services
            <span>→</span>
        </a>
    </div>
</section>

 <!-- why choode us  -->
<section class="why-section">
    <div class="section-heading">
        <span class="section-tag">WHY US</span>
        <h2>
            Why Choose
            <span>Us?</span>
        </h2>
        <p>
            We make home maintenance simple, reliable
            and convenient.
        </p>
    </div>
    <div class="feature-grid">
        <div class="feature-card">
            <div class="feature-icon">✓</div>
            <h3>Verified Professionals</h3>
            <p>
                Skilled and trusted professionals are available
                for your home service needs.
            </p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">₹</div>
            <h3>Affordable Pricing</h3>
            <p>
                Get transparent and reasonable pricing without
                unnecessary hidden costs.
            </p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h3>Fast Service</h3>
            <p>
                Quick booking and professional service at your
                preferred time.
            </p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📅</div>
            <h3>Easy Booking</h3>
            <p>
                Book your required home service with just a few
                simple steps.
            </p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🛡</div>
            <h3>Safe & Secure</h3>
            <p>
                Your booking information and service experience
                are handled with care.
            </p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📞</div>
            <h3>24/7 Support</h3>
            <p>
                Our support system is available whenever you
                need assistance.
            </p>
        </div>
    </div>
</section>

 <!-- mission vision -->
<section class="mission-section">
    <div class="mission-card">
        <div class="mission-icon">🎯</div>
        <div>
            <span class="section-tag">OUR MISSION</span>
            <h2>
                Making Home Services Simple
            </h2>
            <p>
                Provide reliable, affordable and quality home
                services to every customer while making the
                complete booking experience simple and convenient.
            </p>
        </div>
    </div>
    <div class="mission-card">
        <div class="mission-icon">👁</div>
        <div>
            <span class="section-tag">OUR VISION</span>
            <h2>
                Building Customer Trust
            </h2>
            <p>
                Become India's most trusted Home Service Booking
                Platform by providing professional services,
                transparent pricing and excellent customer support.
            </p>
        </div>
    </div>
</section>

 <!-- our service -->
<section class="services-section">
    <div class="section-heading">
        <span class="section-tag">WHAT WE OFFER</span>
        <h2>
            Our
            <span>Services.</span>
        </h2>
        <p>
            Professional solutions for all your home
            maintenance needs.
        </p>
    </div>
    <div class="service-list">
        <div class="service-pill">⚡ Electrician</div>
        <div class="service-pill">🚿 Plumbing</div>
        <div class="service-pill">🧹 Home Cleaning</div>
        <div class="service-pill">❄ AC Repair</div>
        <div class="service-pill">🪚 Carpenter</div>
        <div class="service-pill">🎨 Painter</div>
        <div class="service-pill">📺 TV Repair</div>
        <div class="service-pill">💻 Laptop Repair</div>
        <div class="service-pill">📱 Mobile Repair</div>
        <div class="service-pill">💧 RO Service</div>
        <div class="service-pill">🌿 Gardening</div>
        <div class="service-pill">🐜 Pest Control</div>
    </div>
</section>

<!-- promise -->
<section class="promise-section">
    <div class="promise-content">
        <div class="promise-icon">❤</div>
        <span class="section-tag">OUR PROMISE</span>
        <h2>
            Service You Can
            <span>Trust.</span>
        </h2>
        <p>
            We are committed to providing safe, trusted and
            professional services at your doorstep. Customer
            satisfaction is always our highest priority.
        </p>
        <a href="Order.php" class="main-btn dark-btn">
            Book A Service
            <span>→</span>
        </a>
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
