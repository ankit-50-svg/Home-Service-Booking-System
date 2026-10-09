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

$user_id = $_SESSION['user_id'];
$booking_id = isset($_GET['booking_id']) ? (int) $_GET['booking_id'] : 0;
$payment_method = 'UPI';

$customer_name = $_SESSION['user_name'] ?? 'Customer';
$customer_email = $_SESSION['user_email'] ?? 'customer@example.com';

$selected_service = 'Service';
$selected_provider = 'Provider';
$booking_date = 'Not Selected';
$booking_time = 'Not Selected';
$location = 'Not Provided';
$service_charge = 499;
$platform_fee = 30;
$gst = 95;
$total_amount = $service_charge + $platform_fee + $gst;
$payment_status = 'Paid';
$invoice_date = date('d M Y');

if ($booking_id > 0) {
    $bookingStmt = $conn->prepare(
        "SELECT
            b.id,
            b.booking_date,
            b.booking_time,
            b.location,
            b.status,
            b.amount,
            s.name AS service_name,
            p.name AS provider_name
        FROM bookings b
        LEFT JOIN services s ON b.service_id = s.id
        LEFT JOIN providers p ON b.provider_id = p.id
        WHERE b.id = :booking_id AND b.user_id = :user_id"
    );
    $bookingStmt->execute([
        ':booking_id' => $booking_id,
        ':user_id' => $user_id,
    ]);

    $booking = $bookingStmt->fetch(PDO::FETCH_ASSOC);

    if ($booking) {
        $selected_service = sanitizeBookingDisplay($booking['service_name'] ?? 'Service');
        $selected_provider = sanitizeBookingDisplay($booking['provider_name'] ?? 'Provider');
        $booking_date = $booking['booking_date'] ?: 'Not Selected';
        $booking_time = $booking['booking_time'] ?: 'Not Selected';
        $location = !empty($booking['location']) ? sanitizeBookingDisplay($booking['location']) : 'Not Provided';
        if ($location === '') {
            $location = 'Not Provided';
        }
        $total_amount = (float) ($booking['amount'] ?? $total_amount);

        $paymentStmt = $conn->prepare(
            "SELECT payment_method, amount, status
             FROM payments
             WHERE booking_id = :booking_id AND status = 'Paid'
             ORDER BY id DESC
             LIMIT 1"
        );
        $paymentStmt->execute([':booking_id' => $booking_id]);
        $payment = $paymentStmt->fetch(PDO::FETCH_ASSOC);

        if (!$payment) {
            header('Location: payment.php?booking_id=' . $booking_id);
            exit();
        }

        $payment_method = $payment['payment_method'] ?? 'UPI';
        $payment_status = $payment['status'];
        $total_amount = (float) ($payment['amount'] ?? $total_amount);
    } else {
        header('Location: bookings.php');
        exit();
    }
} else {
    header('Location: bookings.php');
    exit();
}

$invoice_date = date('d M Y');
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Invoice - HomeService</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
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
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 35px;
            padding-left: 10px;
        }

        .logo i {
            color: #2563eb;
            margin-right: 8px;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 12px;
            margin: 20px 10px 10px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #cbd5e1;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar a i {
            width: 25px;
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

        .invoice-container {
            max-width: 900px;
            margin: auto;
        }

        .back-link {
            display: inline-block;
            text-decoration: none;
            color: #2563eb;
            font-weight: 500;
            margin-bottom: 20px;
        }

        /* INVOICE */

        .invoice-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 40px;
        }

        /* HEADER */

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;

            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 25px;
            margin-bottom: 25px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
        }

        .brand i {
            color: #2563eb;
            margin-right: 7px;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h2 {
            font-size: 28px;
            margin: 0;
            font-weight: 700;
        }

        .invoice-number {
            color: #64748b;
            margin-top: 6px;
        }

        /* STATUS */

        .paid-status {
            display: inline-block;

            background: #dcfce7;
            color: #166534;

            padding: 7px 14px;
            border-radius: 20px;

            font-size: 13px;
            font-weight: 600;

            margin-top: 10px;
        }

        /* INFORMATION */

        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;

            margin-bottom: 30px;
        }

        .info-box {
            background: #f8fafc;
            border-radius: 10px;
            padding: 18px;
        }

        .info-title {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .info-value {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .info-small {
            color: #64748b;
            font-size: 14px;
        }

        /* SERVICE */

        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .section-title i {
            color: #2563eb;
            margin-right: 7px;
        }

        .service-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .service-table th {
            background: #f1f5f9;
            padding: 13px;
            text-align: left;
            font-size: 14px;
        }

        .service-table td {
            padding: 15px 13px;
            border-bottom: 1px solid #e2e8f0;
        }

        .service-table th:last-child,
        .service-table td:last-child {
            text-align: right;
        }

        /* DETAILS */

        .booking-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;

            margin-bottom: 30px;
        }

        .detail-box {
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 14px;
        }

        .detail-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: 600;
        }

        /* TOTAL */

        .amount-section {
            max-width: 400px;
            margin-left: auto;
        }

        .amount-row {
            display: flex;
            justify-content: space-between;
            padding: 9px 0;
            color: #475569;
        }

        .total-row {
            border-top: 1px solid #cbd5e1;
            margin-top: 8px;
            padding-top: 15px;

            font-size: 20px;
            font-weight: bold;

            color: #0f172a;
        }

        /* FOOTER */

        .invoice-footer {
            border-top: 1px solid #e2e8f0;
            margin-top: 30px;
            padding-top: 20px;

            text-align: center;
            color: #64748b;
            font-size: 13px;
        }

        /* BUTTONS */

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 12px;

            margin-top: 25px;
        }

        .btn-primary-custom {
            background: #2563eb;
            color: white;

            border: none;
            padding: 11px 20px;

            border-radius: 8px;

            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary-custom:hover {
            background: #1d4ed8;
            color: white;
        }

        .btn-secondary-custom {
            background: white;
            color: #2563eb;

            border: 1px solid #2563eb;

            padding: 11px 20px;

            border-radius: 8px;

            text-decoration: none;
            font-weight: 600;
        }

        .btn-secondary-custom:hover {
            background: #eff6ff;
        }

        /* PRINT */

        @media print {

            body {
                background: white;
            }

            .sidebar,
            .topbar,
            .back-link,
            .action-buttons {
                display: none !important;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 0;
            }

            .invoice-card {
                border: none;
                padding: 20px;
            }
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

            .invoice-card {
                padding: 25px 18px;
            }

            .invoice-header {
                display: block;
            }

            .invoice-title {
                text-align: left;
                margin-top: 20px;
            }

            .info-section {
                grid-template-columns: 1fr;
            }

            .booking-details {
                grid-template-columns: 1fr;
            }

            .service-table {
                font-size: 14px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-buttons a,
            .action-buttons button {
                width: 100%;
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
        <i class="fa-solid fa-house"></i>
        <span>HomeService</span>
    </div>

    <div class="menu-title">
        Menu
    </div>

    <a href="dashboard.php">
        <i class="fa-solid fa-chart-line"></i>
        <span>Dashboard</span>
    </a>

    <a href="servicec.php">
        <i class="fa-solid fa-screwdriver-wrench"></i>
        <span>Services</span>
    </a>

    <a href="bookings.php" class="active">
        <i class="fa-solid fa-calendar-check"></i>
        <span>My Booking</span>
    </a>

    <div class="menu-title">
        Account
    </div>

    <a href="profile.php">
        <i class="fa-solid fa-user"></i>
        <span>Profile</span>
    </a>

    <a href="settings.php">
        <i class="fa-solid fa-gear"></i>
        <span>Settings</span>
    </a>

    <a href="help.php">
        <i class="fa-solid fa-circle-question"></i>
        <span>Help & Support</span>
    </a>

    <a href="logout.php">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Logout</span>
    </a>

</div>


<!-- MAIN -->

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="page-title">
            Invoice
        </div>

        <div class="user-box">

            <div class="user-icon">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="user-name">
                <?php
                echo htmlspecialchars($customer_name);
                ?>
            </div>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">

        <div class="invoice-container">

            <a
                href="booking-details.php?booking_id=<?php echo urlencode($booking_id); ?>&service=<?php echo urlencode($selected_service); ?>&provider=<?php echo urlencode($selected_provider); ?>"
                class="back-link">

                <i class="fa-solid fa-arrow-left"></i>

                Back to Booking Details

            </a>


            <!-- INVOICE CARD -->

            <div class="invoice-card"
                 id="invoice">


                <!-- HEADER -->

                <div class="invoice-header">

                    <div>

                        <div class="brand">

                            <i class="fa-solid fa-house"></i>

                            HomeService

                        </div>

                        <div class="info-small">
                            Home Service Booking System
                        </div>

                    </div>


                    <div class="invoice-title">

                        <h2>
                            INVOICE
                        </h2>

                        <div class="invoice-number">

                            Invoice #<?php
                            echo htmlspecialchars($booking_id);
                            ?>

                        </div>

                        <div class="paid-status">

                            <i class="fa-solid fa-circle-check"></i>

                            <?php
                            echo htmlspecialchars($payment_status);
                            ?>

                        </div>

                    </div>

                </div>


                <!-- CUSTOMER / PROVIDER -->

                <div class="info-section">

                    <div class="info-box">

                        <div class="info-title">
                            BILLED TO
                        </div>

                        <div class="info-value">

                            <?php
                            echo htmlspecialchars($customer_name);
                            ?>

                        </div>

                        <div class="info-small">

                            <?php
                            echo htmlspecialchars($customer_email);
                            ?>

                        </div>

                    </div>


                    <div class="info-box">

                        <div class="info-title">
                            SERVICE PROVIDER
                        </div>

                        <div class="info-value">

                            <?php
                            echo htmlspecialchars($selected_provider);
                            ?>

                        </div>

                        <div class="info-small">

                            Professional Service Provider

                        </div>

                    </div>

                </div>


                <!-- BOOKING DETAILS -->

                <div class="section-title">

                    <i class="fa-solid fa-calendar-check"></i>

                    Booking Information

                </div>


                <div class="booking-details">

                    <div class="detail-box">

                        <div class="detail-label">
                            Booking ID
                        </div>

                        <div class="detail-value">

                            <?php
                            echo htmlspecialchars($booking_id);
                            ?>

                        </div>

                    </div>


                    <div class="detail-box">

                        <div class="detail-label">
                            Invoice Date
                        </div>

                        <div class="detail-value">

                            <?php
                            echo htmlspecialchars($invoice_date);
                            ?>

                        </div>

                    </div>


                    <div class="detail-box">

                        <div class="detail-label">
                            Service Date
                        </div>

                        <div class="detail-value">

                            <?php
                            echo htmlspecialchars($booking_date);
                            ?>

                        </div>

                    </div>


                    <div class="detail-box">

                        <div class="detail-label">
                            Service Time
                        </div>

                        <div class="detail-value">

                            <?php
                            echo htmlspecialchars($booking_time);
                            ?>

                        </div>

                    </div>


                    <div class="detail-box">

                        <div class="detail-label">
                            Location
                        </div>

                        <div class="detail-value">

                            <?php
                            echo htmlspecialchars($location);
                            ?>

                        </div>

                    </div>


                    <div class="detail-box">

                        <div class="detail-label">
                            Payment Status
                        </div>

                        <div class="detail-value">

                            <?php
                            echo htmlspecialchars($payment_status);
                            ?>

                        </div>

                    </div>

                </div>


                <!-- SERVICE -->

                <div class="section-title">

                    <i class="fa-solid fa-screwdriver-wrench"></i>

                    Service Details

                </div>


                <table class="service-table">

                    <thead>

                        <tr>

                            <th>
                                Service
                            </th>

                            <th>
                                Amount
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>

                                <strong>
                                    <?php
                                    echo htmlspecialchars($selected_service);
                                    ?>
                                </strong>

                                <br>

                                <span class="info-small">
                                    Home Service
                                </span>

                            </td>

                            <td>

                                ₹<?php
                                echo number_format(
                                    $service_charge,
                                    2
                                );
                                ?>

                            </td>

                        </tr>

                    </tbody>

                </table>


                <!-- AMOUNT -->

                <div class="amount-section">

                    <div class="amount-row">

                        <span>
                            Service Charge
                        </span>

                        <span>
                            ₹<?php
                            echo number_format(
                                $service_charge,
                                2
                            );
                            ?>
                        </span>

                    </div>


                    <div class="amount-row">

                        <span>
                            Platform Fee
                        </span>

                        <span>
                            ₹<?php
                            echo number_format(
                                $platform_fee,
                                2
                            );
                            ?>
                        </span>

                    </div>


                    <div class="amount-row">

                        <span>
                            GST
                        </span>

                        <span>
                            ₹<?php
                            echo number_format(
                                $gst,
                                2
                            );
                            ?>
                        </span>

                    </div>


                    <div class="amount-row total-row">

                        <span>
                            Total Amount
                        </span>

                        <span>
                            ₹<?php
                            echo number_format(
                                $total_amount,
                                2
                            );
                            ?>
                        </span>

                    </div>

                </div>


                <!-- FOOTER -->

                <div class="invoice-footer">

                    <strong>
                        Thank you for choosing HomeService!
                    </strong>

                    <br>

                    This is a temporary invoice.
                    Final invoice information will be loaded
                    from the database after backend integration.

                </div>

            </div>


            <!-- ACTION BUTTONS -->

            <div class="action-buttons">

                <button
                    type="button"
                    class="btn-primary-custom"
                    onclick="window.print()">

                    <i class="fa-solid fa-print"></i>

                    Print / Save PDF

                </button>


                <a
                    href="bookings.php"
                    class="btn-secondary-custom">

                    <i class="fa-solid fa-calendar-check"></i>

                    My Bookings

                </a>


                <a
                    href="dashboard.php"
                    class="btn-secondary-custom">

                    <i class="fa-solid fa-house"></i>

                    Dashboard

                </a>

            </div>

        </div>

    </div>

</div>

<script src="../asstes/js/dark-mode.js"></script>
</body>
</html>