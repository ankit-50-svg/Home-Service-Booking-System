<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

function sanitizeBookingDisplay($value)
{
    if ($value === null) {
        return '';
    }

    $value = (string) $value;
    $value = preg_replace('/<\?(?:php)?[\s\S]*?\?>/i', ' ', $value);
    $value = preg_replace('/<script[\s\S]*?<\/script>/i', ' ', $value);
    $value = strip_tags($value);
    $value = preg_replace('/\s+/', ' ', trim($value));

    return $value;
}

function normalizeBookingLocation($value)
{
    $value = sanitizeBookingDisplay($value);

    $value = preg_replace('/\s*,\s*,+/', ', ', $value);
    $value = preg_replace('/\s*,\s*[-–—]\s*/', ', ', $value);
    $value = preg_replace('/\s{2,}/', ' ', $value);
    $value = trim($value, ", . ");

    return $value !== '' ? $value : 'Not Provided';
}

$user_id = $_SESSION['user_id'];
$booking_id = isset($_GET['booking_id']) ? (int) $_GET['booking_id'] : 0;

$selected_service = 'Service';
$selected_provider = 'Provider';
$booking_date = 'Not Selected';
$booking_time = 'Not Selected';
$location = 'Not Provided';
$payment_method = 'Not Available';
$description = 'No problem description has been added yet.';
$status = 'Pending';

if ($booking_id > 0) {
    $stmt = $conn->prepare(
        "SELECT
            b.id,
            b.booking_date,
            b.booking_time,
            b.location,
            b.description,
            b.status,
            b.amount,
            b.user_id,
            s.name AS service_name,
            p.name AS provider_name
        FROM bookings b
        LEFT JOIN services s ON b.service_id = s.id
        LEFT JOIN providers p ON b.provider_id = p.id
        WHERE b.id = :booking_id AND b.user_id = :user_id"
    );

    $stmt->execute([
        ':booking_id' => $booking_id,
        ':user_id' => $user_id,
    ]);

    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($booking) {
        $selected_service = $booking['service_name'] ?? 'Service';
        $selected_provider = $booking['provider_name'] ?? 'Provider';
        $booking_date = $booking['booking_date'] ?: 'Not Selected';
        $booking_time = $booking['booking_time'] ?: 'Not Selected';
        $location = !empty($booking['location']) ? normalizeBookingLocation($booking['location']) : 'Not Provided';
        $description = !empty($booking['description']) ? sanitizeBookingDisplay($booking['description']) : 'No problem description has been added yet.';
        if ($location === '') {
            $location = 'Not Provided';
        }
        if ($description === '') {
            $description = 'No problem description has been added yet.';
        }
        $status = $booking['status'] ?? 'Pending';

        $paymentStmt = $conn->prepare(
            "SELECT payment_method
             FROM payments
             WHERE booking_id = :booking_id
             ORDER BY id DESC
             LIMIT 1"
        );
        $paymentStmt->execute([':booking_id' => $booking_id]);
        $payment = $paymentStmt->fetch(PDO::FETCH_ASSOC);

        if ($payment && !empty($payment['payment_method'])) {
            $payment_method = $payment['payment_method'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking Details - HomeService</title>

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
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }

        .page-title {
            font-size: 22px;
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
            align-items: center;
            justify-content: center;
        }

        .user-name {
            font-weight: 600;
        }

        /* CONTENT */
        .content {
            padding: 30px;
        }

        .container-box {
            max-width: 1000px;
            margin: auto;
        }

        .back-link {
            display: inline-block;
            text-decoration: none;
            color: #2563eb;
            font-weight: 500;
            margin-bottom: 20px;
        }

        /* HEADER CARD */
        .booking-header {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .service-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .service-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .service-name {
            font-size: 22px;
            font-weight: 600;
        }

        .booking-id {
            color: #64748b;
            font-size: 14px;
            margin-top: 4px;
        }

        .status {
            background: #fef3c7;
            color: #92400e;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        /* CARD */
        .details-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 19px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .card-title i {
            color: #2563eb;
            margin-right: 8px;
        }

        /* DETAILS */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .detail-item {
            background: #f8fafc;
            padding: 15px;
            border-radius: 9px;
        }

        .detail-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .detail-value {
            font-weight: 600;
        }

        /* PROVIDER */
        .provider-box {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .provider-avatar {
            width: 60px;
            height: 60px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .provider-name {
            font-size: 18px;
            font-weight: 600;
        }

        .rating {
            color: #f59e0b;
            margin-top: 4px;
        }

        .experience {
            color: #64748b;
            font-size: 13px;
            margin-left: 8px;
        }

        /* DESCRIPTION */
        .description {
            background: #f8fafc;
            padding: 16px;
            border-radius: 9px;
            color: #475569;
            line-height: 1.6;
        }

        /* PRICE */
        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 11px 0;
            color: #475569;
        }

        .total-row {
            border-top: 1px solid #cbd5e1;
            margin-top: 8px;
            padding-top: 16px;
            font-size: 19px;
            font-weight: bold;
            color: #0f172a;
        }

        /* ACTIONS */
        .actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .btn-primary-custom {
            background: #2563eb;
            color: white;
            text-decoration: none;
            border: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-primary-custom:hover {
            background: #1d4ed8;
            color: white;
        }

        .btn-secondary-custom {
            background: white;
            color: #2563eb;
            border: 1px solid #2563eb;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-secondary-custom:hover {
            background: #eff6ff;
        }

        .notice {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            padding: 14px 16px;
            border-radius: 9px;
            margin-top: 20px;
        }

        .notice i {
            margin-right: 7px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {

            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .logo {
                font-size: 0;
                text-align: center;
            }

            .logo i {
                font-size: 22px;
                margin: 0;
            }

            .sidebar a {
                text-align: center;
                padding: 12px 5px;
            }

            .sidebar a i {
                width: auto;
                font-size: 18px;
            }

            .sidebar a span,
            .menu-title {
                display: none;
            }

            .main {
                margin-left: 70px;
            }

            .topbar {
                padding: 0 15px;
            }

            .content {
                padding: 20px 15px;
            }

            .user-name {
                display: none;
            }

            .booking-header {
                display: block;
            }

            .status {
                display: inline-block;
                margin-top: 15px;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }

            .actions a {
                text-align: center;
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

    <div class="menu-title">Menu</div>

    <a href="dashboard.php" class="nav-link active">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="servicec.php" class="nav-link ">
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


<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">

        <div class="page-title">
            Booking Details
        </div>

        <div class="user-box">

            <div class="user-icon">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="user-name">
                <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Customer'); ?>
            </div>

        </div>

    </div>


    <!-- CONTENT -->
    <div class="content">

        <div class="container-box">

            <a href="bookings.php" class="back-link">
                <i class="fa-solid fa-arrow-left"></i>
                Back to My Bookings
            </a>


            <!-- BOOKING HEADER -->
            <div class="booking-header">

                <div class="service-info">

                    <div class="service-icon">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>

                    <div>

                        <div class="service-name">
                            <?php echo htmlspecialchars($selected_service); ?>
                        </div>

                        <div class="booking-id">
                            Booking ID:
                            <?php echo htmlspecialchars($booking_id); ?>
                        </div>

                    </div>

                </div>

                <div class="status">
                    <i class="fa-solid fa-clock"></i>
                    <?= htmlspecialchars($status) ?>
                </div>

            </div>


            <div class="row">

                <!-- LEFT -->
                <div class="col-lg-7">

                    <!-- BOOKING INFORMATION -->
                    <div class="details-card">

                        <div class="card-title">
                            <i class="fa-solid fa-calendar-check"></i>
                            Booking Information
                        </div>

                        <div class="details-grid">

                            <div class="detail-item">

                                <div class="detail-label">
                                    Service
                                </div>

                                <div class="detail-value">
                                    <?php echo htmlspecialchars($selected_service); ?>
                                </div>

                            </div>


                            <div class="detail-item">

                                <div class="detail-label">
                                    Provider
                                </div>

                                <div class="detail-value">
                                    <?php echo htmlspecialchars($selected_provider); ?>
                                </div>

                            </div>


                            <div class="detail-item">

                                <div class="detail-label">
                                    Booking Date
                                </div>

                                <div class="detail-value">
                                    <?= htmlspecialchars($booking_date) ?>
                                </div>

                            </div>


                            <div class="detail-item">

                                <div class="detail-label">
                                    Booking Time
                                </div>

                                <div class="detail-value">
                                    <?= htmlspecialchars($booking_time) ?>
                                </div>

                            </div>


                            <div class="detail-item">

                                <div class="detail-label">
                                    Location
                                </div>

                                <div class="detail-value">
                                    <?= htmlspecialchars($location) ?>
                                </div>

                            </div>


                            <div class="detail-item">

                                <div class="detail-label">
                                    Payment Method
                                </div>

                                <div class="detail-value">
                                    <?= htmlspecialchars($payment_method) ?>
                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- PROBLEM DESCRIPTION -->
                    <div class="details-card">

                        <div class="card-title">
                            <i class="fa-solid fa-file-lines"></i>
                            Problem Description
                        </div>

                        <div class="description">

                            <?= htmlspecialchars($description) ?>

                        </div>

                    </div>

                </div>


                <!-- RIGHT -->
                <div class="col-lg-5">

                    <!-- PROVIDER -->
                    <div class="details-card">

                        <div class="card-title">
                            <i class="fa-solid fa-user-tie"></i>
                            Service Provider
                        </div>

                        <div class="provider-box">

                            <div class="provider-avatar">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <div>

                                <div class="provider-name">
                                    <?php echo htmlspecialchars($selected_provider); ?>
                                </div>

                                <div class="rating">

                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>

                                    <span class="experience">
                                        4.9 Rating
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- PRICE -->
                    <div class="details-card">

                        <div class="card-title">
                            <i class="fa-solid fa-receipt"></i>
                            Price Details
                        </div>

                        <div class="price-row">
                            <span>Service Charge</span>
                            <span>₹499</span>
                        </div>

                        <div class="price-row">
                            <span>Platform Fee</span>
                            <span>₹30</span>
                        </div>

                        <div class="price-row">
                            <span>GST</span>
                            <span>₹95</span>
                        </div>

                        <div class="price-row total-row">
                            <span>Total Amount</span>
                            <span>₹624</span>
                        </div>

                    </div>

                </div>

            </div>


            <!-- ACTIONS -->
            <div class="actions">

                <?php if (strtolower($status) === 'completed' || strtolower($status) === 'paid'): ?>
                    <a href="invoice.php?booking_id=<?php echo urlencode($booking_id); ?>"
                       class="btn-primary-custom">

                        <i class="fa-solid fa-file-invoice"></i>
                        View Invoice

                    </a>
                <?php endif; ?>

                <a href="feedback.php?booking_id=<?php echo urlencode($booking_id); ?>"
                   class="btn-secondary-custom">

                    <i class="fa-solid fa-star"></i>
                    Give Feedback

                </a>


                <a href="bookings.php"
                   class="btn-secondary-custom">

                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Bookings

                </a>

            </div>

        </div>

    </div>

</div>

<script src="../asstes/js/dark-mode.js"></script>
</body>
</html>