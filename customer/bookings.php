<?php
session_start();

function sanitizeBookingText($value)
{
    if ($value === null) {
        return '';
    }

    $value = (string) $value;
    $value = preg_replace('/<\?(?:php)?[\s\S]*?\?>/i', '', $value);
    $value = preg_replace('/<script[\s\S]*?<\/script>/i', '', $value);
    $value = strip_tags($value);
    $value = preg_replace('/\s+/', ' ', trim($value));

    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function normalizeBookingLocation($value)
{
    $value = sanitizeBookingText($value);

    $value = preg_replace('/\s*,\s*,+/', ', ', $value);
    $value = preg_replace('/\s*,\s*[-–—]\s*/', ', ', $value);
    $value = preg_replace('/\s{2,}/', ' ', $value);
    $value = trim($value, ", . ");

    return $value !== '' ? $value : 'Not Provided';
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

$user_id = $_SESSION['user_id'];
$cancel_message = '';
$cancel_message_type = 'success';

if (empty($_SESSION['booking_cancel_token'])) {
    $_SESSION['booking_cancel_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking_id'])) {
    $booking_id = filter_input(INPUT_POST, 'cancel_booking_id', FILTER_VALIDATE_INT);
    $submitted_token = $_POST['csrf_token'] ?? '';

    if (!$booking_id || !hash_equals($_SESSION['booking_cancel_token'], $submitted_token)) {
        $cancel_message = 'Invalid cancellation request. Please refresh and try again.';
        $cancel_message_type = 'danger';
    } else {
        $cancelStmt = $conn->prepare(
            "UPDATE bookings
             SET status = 'Cancelled'
             WHERE id = :booking_id
               AND user_id = :user_id
               AND status = 'Pending'
               AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)"
        );
        $cancelStmt->execute([
            ':booking_id' => $booking_id,
            ':user_id' => $user_id,
        ]);

        if ($cancelStmt->rowCount() === 1) {
            $cancel_message = 'Booking cancelled successfully.';
        } else {
            $cancel_message = 'This booking can no longer be cancelled. Cancellation is available only within 1 hour of booking.';
            $cancel_message_type = 'danger';
        }
    }
}

// Fetch all bookings of logged-in customer
$sql = "
    SELECT
        b.id,
        b.booking_date,
        b.booking_time,
        b.location,
        b.description,
        b.status,
        b.amount,
        b.created_at,
        (b.created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)) AS cancellation_allowed,
        s.name AS service_name,
        p.name AS provider_name
    FROM bookings b
    LEFT JOIN services s ON b.service_id = s.id
    LEFT JOIN providers p ON b.provider_id = p.id
    WHERE b.user_id = ?
    ORDER BY b.id ASC
";

$stmt = $conn->prepare($sql);
$stmt->execute([$user_id]);

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Bookings - HomeService</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .content-header h2 {
            font-size: 25px;
            margin: 0;
            font-weight: 600;
        }

        .content-header p {
            color: #64748b;
            margin: 6px 0 0;
        }

        .book-service-btn {
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: 600;
        }

        .book-service-btn:hover {
            background: #1d4ed8;
            color: white;
        }

        /* BOOKING CARD */
        .booking-card {
            background: #ffffff;
            border: 1px solid #dfe7ef;
            border-radius: 14px;
            padding: 24px 28px 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }

        .booking-header {
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf2f7;
        }

        .booking-header h3 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.2;
            color: #0f172a;
        }

        .booking-header small {
            display: inline-block;
            margin-top: 6px;
            font-size: 14px;
            color: #64748b;
        }

        .booking-status {
            display: inline-block;
            margin-top: 12px;
            padding: 6px 12px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 999px;
            background: #f8fafc;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .booking-status.pending {
            background: #fef3c7;
            border-color: #f9d77a;
            color: #92400e;
        }

        .booking-status.confirmed {
            background: #dcfce7;
            border-color: #86efac;
            color: #166534;
        }

        .booking-details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px 24px;
            padding: 18px 0 8px;
        }

        .booking-info-item {
            min-height: 80px;
        }

        .booking-info-item strong {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #0f172a;
            font-weight: 700;
        }

        .booking-info-item p,
        .detail-value {
            margin: 0;
            font-size: 16px;
            font-weight: 500;
            color: #0f172a;
            line-height: 1.5;
        }

        .booking-description {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #edf2f7;
            font-size: 15px;
            color: #334155;
            line-height: 1.6;
        }

        .booking-description strong {
            color: #0f172a;
        }

        .booking-actions {
            display: flex;
            gap: 12px;
            margin-top: 18px;
            align-items: center;
        }

        .view-btn,
        .cancel-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 38px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .view-btn {
            border: 1px solid #2563eb;
            background: white;
            color: #2563eb;
        }

        .view-btn:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .cancel-btn {
            border: 1px solid #d1d5db;
            background: white;
            color: #374151;
        }

        .cancel-btn:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        /* EMPTY INFO */
        .info-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            border-radius: 10px;
            padding: 15px 18px;
            margin-bottom: 20px;
        }

        .info-box i {
            margin-right: 8px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .booking-details {
                grid-template-columns: repeat(2, 1fr);
            }
        }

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

            .content-header {
                display: block;
            }

            .book-service-btn {
                display: inline-block;
                margin-top: 15px;
            }

            .booking-top {
                display: block;
            }

            .status {
                display: inline-block;
                margin-top: 15px;
            }

            .booking-details {
                grid-template-columns: 1fr;
            }

            .booking-bottom {
                display: block;
            }

            .action-buttons {
                margin-top: 15px;
            }
        }
    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
    <link rel="stylesheet" href="../asstes/css/customer-mobile.css">
</head>
<script src="../asstes/js/dark-mode.js"></script>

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

        <a href="dashboard.php" class="nav-link ">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        <a href="servicec.php" class="nav-link ">
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <span>Services</span>
        </a>

        <a href="bookings.php" class="nav-link active">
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
                My Bookings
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

            <div class="content-header">

                <div>
                    <h2>My Bookings</h2>
                    <p>View and manage your home service bookings.</p>
                </div>

                <a href="servicec.php" class="book-service-btn">
                    <i class="fa-solid fa-plus"></i>
                    Book New Service
                </a>

            </div>

            <?php if ($cancel_message !== ''): ?>
                <div class="alert alert-<?= htmlspecialchars($cancel_message_type, ENT_QUOTES, 'UTF-8') ?>" role="alert">
                    <?= htmlspecialchars($cancel_message, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>





            <!-- BOOKING CARD -->
            <?php if (!empty($bookings)): ?>

                <?php foreach ($bookings as $booking): ?>

                    <div class="booking-card">

                        <div class="booking-header">
                            <div>
                                <h3>
                                    <?= htmlspecialchars($booking['service_name'] ?? 'Service') ?>
                                </h3>

                                <small>
                                    Booking ID: #<?= (int) $booking['id'] ?>
                                </small>

                                <div class="booking-status <?= strtolower(htmlspecialchars($booking['status'] ?? 'Pending')) ?>">
                                    <?= htmlspecialchars($booking['status'] ?? 'Pending') ?>
                                </div>
                            </div>
                        </div>


                        <div class="booking-details">

                            <div class="booking-info-item">
                                <strong>Provider</strong>
                                <p>
                                    <?= htmlspecialchars($booking['provider_name'] ?? 'Not Assigned') ?>
                                </p>
                            </div>


                            <div class="booking-info-item">
                                <strong>Date</strong>
                                <p>
                                    <?= htmlspecialchars($booking['booking_date'] ?? 'Not Selected') ?>
                                </p>
                            </div>


                            <div class="booking-info-item">
                                <strong>Time</strong>
                                <p>
                                    <?= htmlspecialchars($booking['booking_time'] ?? 'Not Selected') ?>
                                </p>
                            </div>


                            <div class="booking-info-item">
                                <strong>Location</strong>
                                <div class="detail-value">
                                    <?= !empty($booking['location'])
                                        ? normalizeBookingLocation($booking['location'])
                                        : 'Not Provided' ?>
                                </div>
                            </div>


                            <div class="booking-info-item">
                                <strong>Amount</strong>
                                <p>
                                    ₹<?= number_format((float) $booking['amount'], 2) ?>
                                </p>
                            </div>

                        </div>


                        <?php if (!empty($booking['description'])): ?>

                            <div class="booking-description">
                                <strong>Description:</strong>
                                <?= sanitizeBookingText($booking['description']) ?>
                            </div>

                        <?php endif; ?>


                        <div class="booking-actions">

                            <a href="booking-details.php?booking_id=<?= (int) $booking['id'] ?>" class="view-btn">
                                <i class="fa-solid fa-eye"></i>
                                View Details
                            </a>

                            <?php if (strtolower($booking['status'] ?? '') === 'completed' || strtolower($booking['status'] ?? '') === 'paid'): ?>

                                <a href="invoice.php?booking_id=<?= (int) $booking['id'] ?>" class="view-btn">
                                    <i class="fa-solid fa-file-invoice"></i>
                                    View Invoice
                                </a>

                            <?php endif; ?>

                            <?php if (strtolower($booking['status'] ?? '') === 'pending' && (int) $booking['cancellation_allowed'] === 1): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['booking_cancel_token'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="cancel_booking_id" value="<?= (int) $booking['id'] ?>">
                                    <button type="submit" class="cancel-btn" onclick="return confirm('Are you sure you want to cancel this booking?')">
                                        Cancel
                                    </button>
                                </form>
                            <?php elseif (strtolower($booking['status'] ?? '') === 'pending'): ?>
                                <span class="text-muted small">Cancellation window expired</span>
                            <?php endif; ?>

                        </div>

                    </div>

                <?php endforeach; ?>


            <?php else: ?>

                <div class="no-bookings">

                    <h3>No Bookings Found</h3>

                    <p>
                        You have not booked any service yet.
                    </p>

                </div>

            <?php endif; ?>


            <!-- DETAILS -->

        </div>

    </div>


</body>

</html>