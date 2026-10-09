<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Service Booking System</title>
    <link rel="stylesheet" href="asstes/css/style.css">
    <link rel="stylesheet" href="asstes/css/mobile.css">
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
            <a href="index.php" class="active">Home</a>
            <a href="pages/service.php">Services</a>
            <a href="pages/about.php">About</a>
            <a href="pages/contact.php">Contact</a>
            <a href="pages/Order.php">Order</a>
        </nav>
        <div class="nav-buttons">
            <a href="pages/login.php" class="btn btn-outline">Login</a>
            <a href="pages/sign.php" class="btn btn-primary">Sign In</a>
        </div>
    </div>
</header>
 <!-- hero section -->
<section class="hero">
    <div class="container hero-container">
        <div class="hero-content">
            <span class="hero-badge">
                ✦ Trusted Home Service
            </span>
            <h1>
                Reliable Home Services,
                <span>Right At Your Home.</span>
            </h1>
            <p>
                Book trusted professionals for cleaning, plumbing,
                electrical work, repairs and more — all in just one click.
            </p>
            <div class="search-box">
                <input type="text" placeholder="Search for a service..."class="search-input">
                <a href="search.php" class="search-btn">
                    Search
                </a>
            </div>
            <div class="hero-stats">
                <div>
                    <strong>10K+</strong>
                    <span>Happy Customers</span>
                </div>
                <div>
                    <strong>500+</strong>
                    <span>Professionals</span>
                </div>
                <div>
                    <strong>24/7</strong>
                    <span>Support</span>
                </div>
            </div>
        </div>
        <div class="hero-image-wrapper">
            <div class="hero-image-card">
                <img src="https://images.unsplash.com/photo-1621905251189-08b45d6a269e?w=900" alt="Professional Home Service Worker" class="hero-image">
                <div class="floating-card floating-card-top">
                    <span class="floating-icon">✓</span>
                    <div>
                        <strong>Verified</strong>
                        <small>Professionals</small>
                    </div>
                </div>
                <div class="floating-card floating-card-bottom">
                    <span class="rating">★</span>
                    <div>
                        <strong>4.9 / 5</strong>
                        <small>Customer Rating</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

 <!-- trust section -->
<section class="trust-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-label">WHY CHOOSE US</span>
            <h2>
                Trusted By Thousands Of People.
            </h2>
            <p>
                For years, we've been helping families take care of their
                homes by providing reliable, professional services that
                make life easier and more convenient.
            </p>
        </div>
        <div class="trust-grid">
            <div class="trust-card">
                <div class="trust-icon">✓</div>
                <h3>Trusted Professionals</h3>
                <p>
                    Every professional is verified and selected
                    for quality service.
                </p>
            </div>
            <div class="trust-card">
                <div class="trust-icon">★</div>
                <h3>Quality Service</h3>
                <p>
                    We focus on providing reliable and professional
                    home services.
                </p>
            </div>
            <div class="trust-card">
                <div class="trust-icon">24</div>
                <h3>24/7 Support</h3>
                <p>
                    Our support team is available whenever
                    you need assistance.
                </p>
            </div>
            <div class="trust-card">
                <div class="trust-icon">₹</div>
                <h3>Transparent Pricing</h3>
                <p>
                    Clear pricing with no hidden costs or
                    unexpected charges.
                </p>
            </div>
        </div>
    </div>
</section>

 <!-- read section -->
<section class="reasons-section">
    <div class="container reasons-container">
        <div class="reasons-image">
            <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=900" alt="Professional Home Cleaning">
            <div class="image-badge">
                <strong>10K+</strong>
                <span>Homes Served</span>
            </div>
        </div>
        <div class="reasons-content">
            <span class="section-label">WHY PEOPLE CHOOSE US</span>
            <h2>
                The Reasons People
                <span>Count On Us.</span>
            </h2>
            <p>
                We're more than just a home service platform.
                We're your reliable partner for cleaning, repairs,
                maintenance and other household needs.
            </p>
            <ul class="feature-list">
                <li>
                    <span class="check">✓</span>
                    <div>
                        <strong>Verified & Skilled Professionals</strong>
                        <p>Experienced professionals for every service.</p>
                    </div>
                </li>
                <li>
                    <span class="check">✓</span>
                    <div>
                        <strong>Transparent Pricing</strong>
                        <p>No hidden costs or unexpected charges.</p>
                    </div>
                </li>
                <li>
                    <span class="check">✓</span>
                    <div>
                        <strong>On-Time Service Guarantee</strong>
                        <p>Professionals arrive according to your booking.</p>
                    </div>
                </li>
                <li>
                    <span class="check">✓</span>
                    <div>
                        <strong>24/7 Customer Support</strong>
                        <p>We're available whenever you need help.</p>
                    </div>
                </li>
            </ul>
            <a href="pages/service.php" class="btn btn-primary">
                Explore Services
            </a>
        </div>
    </div>
</section>

 <!-- customer reviews -->
<section class="testimonial-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-label">CUSTOMER REVIEWS</span>
            <h2>
                Loved By Thousands Of
                <span>Happy Homeowners.</span>
            </h2>
            <p>
                Every day, families rely on us to handle their cleaning,
                repairs, and home maintenance needs with care and
                professionalism.
            </p>
        </div>
        <div class="testimonial-grid">
            <!-- Review 1 -->
            <article class="testimonial-card">
                <div class="stars">
                    ★★★★★
                </div>
                <p>
                    "Quick, reliable, and professional! I booked an
                    AC repair online and within 30 minutes the technician
                    arrived, identified the issue, and fixed it right away."
                </p>
                <div class="customer">
                    <img src="asstes/image/p5.jpeg"alt="Daniel K.">
                    <div>
                        <strong>Daniel K.</strong>
                        <span>Verified Customer</span>
                    </div>
                </div>
            </article>
            <!-- Review 2 -->
            <article class="testimonial-card">
                <div class="stars">
                    ★★★★★
                </div>
                <p>
                    "The cleaning team exceeded my expectations.
                    They arrived on time, worked with attention to detail,
                    and left my entire home sparkling clean."
                </p>
                <div class="customer">
                    <img src="asstes/image/p6.jpeg"alt="Sarah M.">
                    <div>
                        <strong>Sarah M.</strong>
                        <span>Verified Customer</span>
                    </div>
                </div>
            </article>
            <!-- Review 3 -->
            <article class="testimonial-card">
                <div class="stars">
                    ★★★★★
                </div>
                <p>
                    "What I appreciate most is the combination of
                    affordable pricing and trustworthy professionals.
                    They explained everything clearly and charged
                    exactly what was promised."
                </p>
                <div class="customer">
                    <img src="asstes/image/p7.jpeg"alt="Priya S.">
                    <div>
                        <strong>Priya S.</strong>
                        <span>Verified Customer</span>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>
 <!-- service -->
<section class="services-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-label">WHAT WE OFFER</span>
            <h2>
                Our <span>Services</span>
            </h2>
            <p>
                Professional home services delivered by trusted
                and skilled professionals.
            </p>
        </div>
        <div class="services-grid">
            <!-- Cleaning -->
            <article class="service-card">
                <div class="service-icon icon-yellow">
                    🧹
                </div>
                <h3>Cleaning</h3>
                <span class="service-subtitle">
                    Home Cleaning Service
                </span>
                <p>
                    Regular upkeep, deep cleaning, and sanitizing
                    services to keep your home spotless.
                </p>
                <a href="pages/service.php">
                    View Service →
                </a>
            </article>
            <!-- Plumbing -->
            <article class="service-card">
                <div class="service-icon icon-pink">
                    🚿
                </div>
                <h3>Plumbing</h3>
                <span class="service-subtitle">
                    Pipe Repair
                </span>
                <p>
                    Fast leak fixes, pipe installations, and
                    bathroom repairs by certified experts.
                </p>
                <a href="pages/service.php">
                    View Service →
                </a>
            </article>
            <!-- Electrician -->
            <article class="service-card">
                <div class="service-icon icon-blue">
                    ⚡
                </div>
                <h3>Electrician</h3>
                <span class="service-subtitle">
                    Electrical Work
                </span>
                <p>
                    Wiring, fixture installation, and appliance
                    setup to keep your home powered safely.
                </p>
                <a href="pages/service.php">
                    View Service →
                </a>
            </article>
            <!-- Painting -->
            <article class="service-card">
                <div class="service-icon icon-beige">
                    🎨
                </div>
                <h3>Painting & Renovation</h3>
                <span class="service-subtitle">
                    Home Renovation
                </span>
                <p>
                    Transform your space with professional interior
                    and exterior painting solutions.
                </p>
                <a href="pages/service.php">
                    View Service →
                </a>
            </article>
            <!-- Handyman -->
            <article class="service-card">
                <div class="service-icon icon-cyan">
                    🔧
                </div>
                <h3>Handyman Services</h3>
                <span class="service-subtitle">
                    Home Repairs
                </span>
                <p>
                    Small repairs, furniture assembly, and odd jobs
                    done quickly and reliably.
                </p>
                <a href="pages/service.php">
                    View Service →
                </a>
            </article>
            <!-- Gardening -->
            <article class="service-card">
                <div class="service-icon icon-green">
                    🌿
                </div>
                <h3>Landscaping & Gardening</h3>
                <span class="service-subtitle">
                    Outdoor Services
                </span>
                <p>
                    Lawn care, garden maintenance, and landscape
                    design for a beautiful outdoor space.
                </p>
                <a href="pages/service.php">
                    View Service →
                </a>
            </article>
        </div>
    </div>
</section>

 <!-- cta -->
<section class="cta-section">
    <div class="container cta-container">
        <div>
            <span class="section-label">
                NEED HELP?
            </span>
            <h2>
                Need Help Today?
                <span>We're Just A Click Away.</span>
            </h2>
            <p>
                Book your service today and experience home service
                the way it should be — fast, safe and simple.
            </p>
        </div>
        <a href="Order.php" class="btn btn-dark">
            Book A Service Now →
        </a>
    </div>
</section>
</main>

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
                <a href="pages/about.php">About Us</a> 
                <a href="pages/trem & condition.php">Terms & Conditions</a> 
                <a href="pages/Privacy & Policy.php">Privacy Policy</a> 
                <a href="pages/Cancellation Policy.php">Cancellation Policy</a> 
                <a href="pages/Refund Policy.php">Refund Policy</a> 
                <a href="pages/Career.php">Career</a> 
            </div>
            <div class="footer-column">
                <h3>For Customers</h3>
                <a href="pages/Blog.php">Blog</a> 
                <a href="pages/contact.php">Contact Us</a>
                <a href="pages/Order.php">Book Service</a>
                <a href="pages/service.php">Services</a> 
            </div>
            <div class="footer-column">
                <h3>For Partners</h3>
                <a href="pages/Partner With Us.php">Partner With Us</a> 
                <a href="pages/Privacy Policy.php">Privacy Policy</a> 
                <a href="pages/Agreement Policy.php">Agreement Policy</a> 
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

