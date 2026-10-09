<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'Customer';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Services - Home Service Booking</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

          <link rel="stylesheet" href="../asstes/css/dark-mode.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #0f172a;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 15px;
            color: white;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px 30px;
            font-size: 21px;
            font-weight: bold;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: #2563eb;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 12px;
            margin: 10px 12px;
            text-transform: uppercase;
        }

        .nav-link {
            color: #cbd5e1;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 13px;
            text-decoration: none;
            transition: 0.3s;
        }

        .nav-link i {
            width: 20px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #2563eb;
            color: white;
        }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 15px;
            right: 15px;
        }

        /* Main */
        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar h4 {
            margin: 0;
            font-weight: 600;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Content */
        .content {
            padding: 30px;
        }

        .page-title {
            margin-bottom: 8px;
            font-weight: 700;
        }

        .page-subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        /* Search */
        .search-box {
            background: white;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }

        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 15px;
        }

        /* Service Card */
        .service-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px;
            height: 100%;
            transition: 0.3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }

        .service-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
            margin-bottom: 18px;
        }

        .service-card h5 {
            font-weight: 600;
            margin-bottom: 8px;
        }

        .service-card p {
            color: #64748b;
            font-size: 14px;
            min-height: 42px;
        }

        .price {
            font-weight: bold;
            margin: 15px 0;
        }

        .book-btn {
            width: 100%;
            border: none;
            background: #2563eb;
            color: white;
            padding: 10px;
            border-radius: 9px;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .book-btn:hover {
            background: #1d4ed8;
            color: white;
        }

        /* Mobile */
        @media (max-width: 768px) {

            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .logo span,
            .menu-title,
            .nav-link span {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }

            .nav-link i {
                width: auto;
            }

            .logout {
                left: 8px;
                right: 8px;
            }

            .main {
                margin-left: 70px;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
    <link rel="stylesheet" href="../asstes/css/customer-mobile.css">
</head>
<script src="../asstes/js/dark-mode.js"></script>
<body>

<!-- Sidebar -->
<div class="sidebar">

    <div class="logo">
        <div class="logo-icon">
            <i class="fa-solid fa-house"></i>
        </div>
        <span>HomeService</span>
    </div>

    <div class="menu-title">Menu</div>

    <a href="dashboard.php" class="nav-link">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="servicec.php" class="nav-link active">
        <i class="fa-solid fa-screwdriver-wrench"></i>
        <span>Services</span>
    </a>

    <a href="bookings.php" class="nav-link ">
        <i class="fa-solid fa-calendar-check"></i>
        <span>My Booking</span>
    </a>

    <a href="profile.php" class="nav-link">
        <i class="fa-solid fa-user"></i>
        <span>Profile</span>
    </a>

    <a href="settings.php" class="nav-link">
        <i class="fa-solid fa-gear"></i>
        <span>Settings</span>
    </a>

    <a href="help.php" class="nav-link ">
        <i class="fa-solid fa-circle-question"></i>
        <span>Help & Support</span>
    </a>

    <div class="logout">
        <a href="logout.php" class="nav-link">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>
    </div>

</div>



<!-- Main Content -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar">

        <h4>Services</h4>

        <div class="user-box">

            <span><?php echo htmlspecialchars($user_name); ?></span>

            <div class="user-icon">
                <i class="fa-solid fa-user"></i>
            </div>

        </div>

    </div>


    <!-- Content -->
    <div class="content">

        <h2 class="page-title">Home Services</h2>

        <p class="page-subtitle">
            Choose the service you need for your home.
        </p>


        <!-- Search -->
        <div class="search-box">
            <div class="input-group">
                <span class="input-group-text bg-white border-0">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>

                <input type="text"
                       id="serviceSearch"
                       placeholder="Search for a service...">
            </div>
        </div>


        <!-- Services -->
        <div class="row g-4" id="serviceList">


            <!-- Electrician -->
            <div class="col-lg-4 col-md-6 service-item">

                <div class="service-card">

                    <div class="service-icon">
                        <i class="fa-solid fa-bolt"></i>
                    </div>

                    <h5>Electrician</h5>

                    <p>
                        Electrical repair, wiring and installation services.
                    </p>

                    <div class="price">
                        Starting from ₹299
                    </div>

                    <a href="book-service.php?service=Electrician"
                       class="book-btn">
                        Book Now
                    </a>

                </div>

            </div>


            <!-- Plumber -->
            <div class="col-lg-4 col-md-6 service-item">

                <div class="service-card">

                    <div class="service-icon">
                        <i class="fa-solid fa-faucet-drip"></i>
                    </div>

                    <h5>Plumber</h5>

                    <p>
                        Pipe leakage, tap repair and plumbing services.
                    </p>

                    <div class="price">
                        Starting from ₹249
                    </div>

                    <a href="book-service.php?service=Plumber"
                       class="book-btn">
                        Book Now
                    </a>

                </div>

            </div>


            <!-- Carpenter -->
            <div class="col-lg-4 col-md-6 service-item">

                <div class="service-card">

                    <div class="service-icon">
                        <i class="fa-solid fa-hammer"></i>
                    </div>

                    <h5>Carpenter</h5>

                    <p>
                        Furniture repair, installation and woodwork.
                    </p>

                    <div class="price">
                        Starting from ₹399
                    </div>

                    <a href="book-service.php?service=Carpenter"
                       class="book-btn">
                        Book Now
                    </a>

                </div>

            </div>


            <!-- Cleaning -->
            <div class="col-lg-4 col-md-6 service-item">

                <div class="service-card">

                    <div class="service-icon">
                        <i class="fa-solid fa-broom"></i>
                    </div>

                    <h5>Home Cleaning</h5>

                    <p>
                        Professional home and deep cleaning services.
                    </p>

                    <div class="price">
                        Starting from ₹599
                    </div>

                    <a href="book-service.php?service=Home Cleaning"
                       class="book-btn">
                        Book Now
                    </a>

                </div>

            </div>


            <!-- AC Repair -->
            <div class="col-lg-4 col-md-6 service-item">

                <div class="service-card">

                    <div class="service-icon">
                        <i class="fa-solid fa-snowflake"></i>
                    </div>

                    <h5>AC Repair</h5>

                    <p>
                        AC repair, servicing and installation.
                    </p>

                    <div class="price">
                        Starting from ₹699
                    </div>

                    <a href="book-service.php?service=AC Repair"
                       class="book-btn">
                        Book Now
                    </a>

                </div>

            </div>


            <!-- Washing Machine -->
            <div class="col-lg-4 col-md-6 service-item">

                <div class="service-card">

                    <div class="service-icon">
                        <i class="fa-solid fa-shirt"></i>
                    </div>

                    <h5>Washing Machine Repair</h5>

                    <p>
                        Washing machine repair and maintenance.
                    </p>

                    <div class="price">
                        Starting from ₹399
                    </div>

                    <a href="book-service.php?service=Washing Machine Repair"
                       class="book-btn">
                        Book Now
                    </a>

                </div>

            </div>


            <!-- Refrigerator -->
            <div class="col-lg-4 col-md-6 service-item">

                <div class="service-card">

                    <div class="service-icon">
                        <i class="fa-solid fa-temperature-low"></i>
                    </div>

                    <h5>Refrigerator Repair</h5>

                    <p>
                        Refrigerator repair and maintenance service.
                    </p>

                    <div class="price">
                        Starting from ₹399
                    </div>

                    <a href="book-service.php?service=Refrigerator Repair"
                       class="book-btn">
                        Book Now
                    </a>

                </div>

            </div>


            <!-- Laptop -->
            <div class="col-lg-4 col-md-6 service-item">

                <div class="service-card">

                    <div class="service-icon">
                        <i class="fa-solid fa-laptop"></i>
                    </div>

                    <h5>Laptop Repair</h5>

                    <p>
                        Laptop hardware and software repair services.
                    </p>

                    <div class="price">
                        Starting from ₹499
                    </div>

                    <a href="book-service.php?service=Laptop Repair"
                       class="book-btn">
                        Book Now
                    </a>

                </div>

            </div>


            <!-- Mobile -->
            <div class="col-lg-4 col-md-6 service-item">

                <div class="service-card">

                    <div class="service-icon">
                        <i class="fa-solid fa-mobile-screen"></i>
                    </div>

                    <h5>Mobile Repair</h5>

                    <p>
                        Mobile repair and troubleshooting services.
                    </p>

                    <div class="price">
                        Starting from ₹299
                    </div>

                    <a href="book-service.php?service=Mobile Repair"
                       class="book-btn">
                        Book Now
                    </a>

                </div>

            </div>


        </div>

    </div>

</div>


<!-- Search JavaScript -->
<script>

const searchInput = document.getElementById("serviceSearch");
const services = document.querySelectorAll(".service-item");

searchInput.addEventListener("keyup", function () {

    const searchText = this.value.toLowerCase();

    services.forEach(function (service) {

        const serviceName =
            service.querySelector("h5").textContent.toLowerCase();

        if (serviceName.includes(searchText)) {
            service.style.display = "";
        } else {
            service.style.display = "none";
        }

    });

});

</script>

</body>
</html>