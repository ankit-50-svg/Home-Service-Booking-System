<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'Customer';

$selected_service = $_GET['service'] ?? 'Service';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Select Provider - HomeService</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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

        /* SIDEBAR */

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #0f172a;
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

        /* MAIN */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* TOPBAR */

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .page-title {
            font-size: 23px;
            font-weight: bold;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* CONTENT */

        .content {
            padding: 35px;
        }

        .page-heading {
            margin-bottom: 5px;
            font-weight: 700;
        }

        .page-description {
            color: #64748b;
            margin-bottom: 30px;
        }

        /* SERVICE INFO */

        .service-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .service-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .service-info strong {
            font-size: 16px;
        }

        .service-info small {
            display: block;
            color: #64748b;
            margin-top: 3px;
        }

        /* PROVIDER GRID */

        .provider-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 25px;
            height: 100%;
            transition: 0.3s;
        }

        .provider-card:hover {
            transform: translateY(-4px);
            border-color: #93c5fd;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }

        .provider-top {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .provider-image {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        .provider-name {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .provider-service {
            color: #64748b;
            font-size: 14px;
        }

        /* RATING */

        .rating {
            color: #f59e0b;
            font-size: 14px;
        }

        .rating-number {
            color: #334155;
            margin-left: 5px;
            font-weight: 600;
        }

        /* DETAILS */

        .provider-details {
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 0;
            margin: 18px 0;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 7px 0;
            font-size: 14px;
        }

        .detail-label {
            color: #64748b;
        }

        .detail-value {
            font-weight: 600;
        }

        .available {
            color: #16a34a;
        }

        /* BUTTON */

        .select-btn {
            width: 100%;
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: 0.3s;
        }

        .select-btn:hover {
            background: #1d4ed8;
            color: white;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #475569;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .back-btn:hover {
            color: #2563eb;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .logo span,
            .menu-title,
            .nav-link span {
                display: none;
            }

            .nav-link {
                justify-content: center;
            }

            .logout {
                left: 10px;
                right: 10px;
            }

            .main {
                margin-left: 70px;
            }

            .content {
                padding: 20px;
            }

            .service-info {
                align-items: flex-start;
            }
        }

    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
    <link rel="stylesheet" href="../asstes/css/customer-mobile.css">

</head>

<body>


<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">

        <div class="logo-icon">
            <i class="fa-solid fa-house"></i>
        </div>

        <span>HomeService</span>

    </div>


    <div class="menu-title">
        Menu
    </div>


    <a href="dashboard.php" class="nav-link">

        <i class="fa-solid fa-house"></i>

        <span>Dashboard</span>

    </a>


    <a href="servicec.php" class="nav-link active">

        <i class="fa-solid fa-screwdriver-wrench"></i>

        <span>Services</span>

    </a>


    <a href="bookings.php" class="nav-link">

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


    <a href="help.php" class="nav-link">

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


<!-- MAIN -->

<div class="main">


    <!-- TOPBAR -->

    <div class="topbar">

        <div class="page-title">
            Select Provider
        </div>


        <div class="user-box">

            <strong>
                <?php echo htmlspecialchars($user_name); ?>
            </strong>

            <div class="user-icon">

                <i class="fa-solid fa-user"></i>

            </div>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">


        <a href="book-service.php?service=<?php echo urlencode($selected_service); ?>"
           class="back-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Booking

        </a>


        <h2 class="page-heading">
            Choose Your Service Provider
        </h2>

        <p class="page-description">
            Select a trusted provider for your selected service.
        </p>


        <!-- SELECTED SERVICE -->

        <div class="service-info">

            <div class="service-icon">

                <i class="fa-solid fa-screwdriver-wrench"></i>

            </div>

            <div>

                <strong>
                    <?php echo htmlspecialchars($selected_service); ?>
                </strong>

                <small>
                    Selected Service
                </small>

            </div>

        </div>


        <!-- PROVIDERS -->

        <div class="row g-4">


            <!-- PROVIDER 1 -->

            <div class="col-lg-4 col-md-6">

                <div class="provider-card">

                    <div class="provider-top">

                        <div class="provider-image">

                            <i class="fa-solid fa-user"></i>

                        </div>

                        <div>

                            <div class="provider-name">
                                Rahul Sharma
                            </div>

                            <div class="provider-service">
                                Professional Service Provider
                            </div>

                        </div>

                    </div>


                    <div class="rating">

                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>

                        <span class="rating-number">
                            4.9
                        </span>

                    </div>


                    <div class="provider-details">

                        <div class="detail-row">

                            <span class="detail-label">
                                Experience
                            </span>

                            <span class="detail-value">
                                5 Years
                            </span>

                        </div>


                        <div class="detail-row">

                            <span class="detail-label">
                                Starting Price
                            </span>

                            <span class="detail-value">
                                ₹499
                            </span>

                        </div>


                        <div class="detail-row">

                            <span class="detail-label">
                                Availability
                            </span>

                            <span class="detail-value available">
                                Available
                            </span>

                        </div>

                    </div>


                    <a href="booking-confirm.php?service=<?php echo urlencode($selected_service); ?>&provider=Rahul%20Sharma"
                       class="select-btn">

                        Select Provider

                    </a>

                </div>

            </div>


            <!-- PROVIDER 2 -->

            <div class="col-lg-4 col-md-6">

                <div class="provider-card">

                    <div class="provider-top">

                        <div class="provider-image">

                            <i class="fa-solid fa-user"></i>

                        </div>

                        <div>

                            <div class="provider-name">
                                Amit Patel
                            </div>

                            <div class="provider-service">
                                Verified Service Provider
                            </div>

                        </div>

                    </div>


                    <div class="rating">

                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>

                        <span class="rating-number">
                            4.7
                        </span>

                    </div>


                    <div class="provider-details">

                        <div class="detail-row">

                            <span class="detail-label">
                                Experience
                            </span>

                            <span class="detail-value">
                                4 Years
                            </span>

                        </div>


                        <div class="detail-row">

                            <span class="detail-label">
                                Starting Price
                            </span>

                            <span class="detail-value">
                                ₹549
                            </span>

                        </div>


                        <div class="detail-row">

                            <span class="detail-label">
                                Availability
                            </span>

                            <span class="detail-value available">
                                Available
                            </span>

                        </div>

                    </div>


                    <a href="booking-confirm.php?service=<?php echo urlencode($selected_service); ?>&provider=Amit%20Patel"
                       class="select-btn">

                        Select Provider

                    </a>

                </div>

            </div>


            <!-- PROVIDER 3 -->

            <div class="col-lg-4 col-md-6">

                <div class="provider-card">

                    <div class="provider-top">

                        <div class="provider-image">

                            <i class="fa-solid fa-user"></i>

                        </div>

                        <div>

                            <div class="provider-name">
                                Vijay Kumar
                            </div>

                            <div class="provider-service">
                                Experienced Provider
                            </div>

                        </div>

                    </div>


                    <div class="rating">

                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-regular fa-star"></i>

                        <span class="rating-number">
                            4.5
                        </span>

                    </div>


                    <div class="provider-details">

                        <div class="detail-row">

                            <span class="detail-label">
                                Experience
                            </span>

                            <span class="detail-value">
                                3 Years
                            </span>

                        </div>


                        <div class="detail-row">

                            <span class="detail-label">
                                Starting Price
                            </span>

                            <span class="detail-value">
                                ₹449
                            </span>

                        </div>


                        <div class="detail-row">

                            <span class="detail-label">
                                Availability
                            </span>

                            <span class="detail-value available">
                                Available
                            </span>

                        </div>

                    </div>


                    <a href="booking-confirm.php?service=<?php echo urlencode($selected_service); ?>&provider=Vijay%20Kumar"
                       class="select-btn">

                        Select Provider

                    </a>

                </div>

            </div>


        </div>

    </div>

</div>


<script src="../asstes/js/dark-mode.js"></script>
</body>

</html>