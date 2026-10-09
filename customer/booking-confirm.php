<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'Customer';

$selected_service = $_GET['service'] ?? 'Service';
$selected_provider = $_GET['provider'] ?? 'Provider';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Confirm Booking - HomeService</title>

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
            max-width: 1100px;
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

        .page-heading {
            margin-bottom: 5px;
            font-weight: 700;
        }

        .page-description {
            color: #64748b;
            margin-bottom: 30px;
        }

        /* CONFIRM CARD */

        .confirm-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 30px;
        }

        .section-heading {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        /* SUMMARY */

        .summary-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 13px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-label {
            color: #64748b;
        }

        .summary-value {
            font-weight: 600;
            text-align: right;
        }

        /* PROVIDER */

        .provider-box {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 25px;
        }

        .provider-image {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .provider-name {
            font-size: 17px;
            font-weight: 700;
        }

        .provider-rating {
            color: #f59e0b;
            font-size: 13px;
            margin-top: 4px;
        }

        /* PRICE */

        .price-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            margin-top: 25px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
        }

        .total-row {
            border-top: 1px solid #cbd5e1;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 18px;
            font-weight: 700;
        }

        /* NOTE */

        .notice {
            display: flex;
            gap: 12px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 12px;
            padding: 15px;
            margin-top: 25px;
            color: #92400e;
            font-size: 14px;
        }

        .notice i {
            margin-top: 2px;
        }

        /* BUTTONS */

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
        }

        .back-action {
            background: white;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 13px 25px;
            border-radius: 9px;
            font-weight: 600;
            text-decoration: none;
        }

        .back-action:hover {
            background: #f1f5f9;
            color: #334155;
        }

        .payment-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 9px;
            font-weight: 600;
            text-decoration: none;
        }

        .payment-btn:hover {
            background: #1d4ed8;
            color: white;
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

            .confirm-card {
                padding: 20px;
            }

            .summary-row {
                flex-direction: column;
                gap: 5px;
            }

            .summary-value {
                text-align: left;
            }

            .action-buttons {
                flex-direction: column;
            }

            .back-action,
            .payment-btn {
                text-align: center;
                width: 100%;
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
            Confirm Booking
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


        <a href="select-provider.php?service=<?php echo urlencode($selected_service); ?>"
           class="back-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Providers

        </a>


        <h2 class="page-heading">
            Confirm Your Booking
        </h2>

        <p class="page-description">
            Please review your booking details before proceeding to payment.
        </p>


        <div class="confirm-card">


            <!-- PROVIDER -->

            <h4 class="section-heading">
                Selected Provider
            </h4>


            <div class="provider-box">

                <div class="provider-image">

                    <i class="fa-solid fa-user"></i>

                </div>

                <div>

                    <div class="provider-name">

                        <?php echo htmlspecialchars($selected_provider); ?>

                    </div>

                    <div class="provider-rating">

                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>

                        <span class="text-dark ms-1">
                            4.9 Rating
                        </span>

                    </div>

                </div>

            </div>


            <!-- BOOKING DETAILS -->

            <h4 class="section-heading">
                Booking Details
            </h4>


            <div class="summary-box">

                <div class="summary-row">

                    <span class="summary-label">
                        Service
                    </span>

                    <span class="summary-value">
                        <?php echo htmlspecialchars($selected_service); ?>
                    </span>

                </div>


                <div class="summary-row">

                    <span class="summary-label">
                        Provider
                    </span>

                    <span class="summary-value">
                        <?php echo htmlspecialchars($selected_provider); ?>
                    </span>

                </div>


                <div class="summary-row">

                    <span class="summary-label">
                        Date
                    </span>

                    <span class="summary-value">
                        Not Selected
                    </span>

                </div>


                <div class="summary-row">

                    <span class="summary-label">
                        Time
                    </span>

                    <span class="summary-value">
                        Not Selected
                    </span>

                </div>


                <div class="summary-row">

                    <span class="summary-label">
                        Service Location
                    </span>

                    <span class="summary-value">
                        Will be provided
                    </span>

                </div>

            </div>


            <!-- PRICE -->

            <h4 class="section-heading mt-4">
                Price Details
            </h4>


            <div class="price-box">

                <div class="price-row">

                    <span>
                        Service Charge
                    </span>

                    <span>
                        ₹499
                    </span>

                </div>


                <div class="price-row">

                    <span>
                        Platform Fee
                    </span>

                    <span>
                        ₹30
                    </span>

                </div>


                <div class="price-row">

                    <span>
                        GST
                    </span>

                    <span>
                        ₹95
                    </span>

                </div>


                <div class="price-row total-row">

                    <span>
                        Total Amount
                    </span>

                    <span>
                        ₹624
                    </span>

                </div>

            </div>


            <!-- NOTICE -->

            <div class="notice">

                <i class="fa-solid fa-circle-info"></i>

                <div>

                    <strong>Important:</strong>

                    The final amount may vary depending on the actual
                    service requirements and additional work.

                </div>

            </div>


            <!-- ACTIONS -->

            <div class="action-buttons">

                <a href="select-provider.php?service=<?php echo urlencode($selected_service); ?>"
                   class="back-action">

                    <i class="fa-solid fa-arrow-left"></i>

                    Change Provider

                </a>


                <a href="payment.php?service=<?php echo urlencode($selected_service); ?>&provider=<?php echo urlencode($selected_provider); ?>"
                   class="payment-btn">

                    Proceed to Payment

                    <i class="fa-solid fa-arrow-right ms-1"></i>

                </a>

            </div>


        </div>

    </div>

</div>


<script src="../asstes/js/dark-mode.js"></script>
</body>

</html>