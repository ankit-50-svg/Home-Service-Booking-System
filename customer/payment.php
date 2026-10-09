<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

$booking_id = isset($_GET['booking_id']) ? (int) $_GET['booking_id'] : 0;
$user_id = (int) $_SESSION['user_id'];
$selected_service = 'Service';
$selected_provider = 'Provider';
$booking_amount = 0.0;
$payment_error = '';

if (empty($_SESSION['payment_csrf_token'])) {
    $_SESSION['payment_csrf_token'] = bin2hex(random_bytes(32));
}

$bookingStmt = $conn->prepare(
    "SELECT b.id, b.amount, b.booking_date, b.booking_time,
            s.name AS service_name, p.name AS provider_name
     FROM bookings b
     LEFT JOIN services s ON b.service_id = s.id
     LEFT JOIN providers p ON b.provider_id = p.id
     WHERE b.id = :booking_id AND b.user_id = :user_id
     LIMIT 1"
);
$bookingStmt->execute([
    ':booking_id' => $booking_id,
    ':user_id' => $user_id,
]);
$booking = $bookingStmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header("Location: bookings.php");
    exit();
}

$selected_service = $booking['service_name'] ?? 'Service';
$selected_provider = $booking['provider_name'] ?? 'Provider';
$booking_amount = (float) ($booking['amount'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_upi_payment'])) {
    $submittedToken = $_POST['csrf_token'] ?? '';
    $paymentMode = $_POST['upi_mode'] ?? '';
    $payerUpiId = trim($_POST['payer_upi_id'] ?? '');
    $qrConfirmed = ($_POST['qr_confirmed'] ?? '') === '1';

    if (!hash_equals($_SESSION['payment_csrf_token'], $submittedToken)) {
        $payment_error = 'Invalid request. Please refresh and try again.';
    } elseif ($paymentMode === 'upi_id' && !preg_match('/^[A-Za-z0-9._-]{2,256}@[A-Za-z0-9.-]{2,64}$/', $payerUpiId)) {
        $payment_error = 'Enter a valid UPI ID.';
    } elseif ($paymentMode === 'qr' && !$qrConfirmed) {
        $payment_error = 'Please confirm that you scanned the demo QR code.';
    } elseif (!in_array($paymentMode, ['upi_id', 'qr'], true)) {
        $payment_error = 'Choose a UPI payment option.';
    } else {
        try {
            $conn->beginTransaction();

            $paidStmt = $conn->prepare(
                "SELECT id FROM payments
                 WHERE booking_id = :booking_id AND status = 'Paid'
                 LIMIT 1"
            );
            $paidStmt->execute([':booking_id' => $booking_id]);

            if (!$paidStmt->fetch()) {
                $paymentStmt = $conn->prepare(
                    "INSERT INTO payments (booking_id, payment_method, amount, status, transaction_id, created_at)
                     VALUES (:booking_id, :payment_method, :amount, 'Paid', :transaction_id, NOW())"
                );
                $paymentStmt->execute([
                    ':booking_id' => $booking_id,
                    ':payment_method' => $paymentMode === 'qr' ? 'UPI Demo QR' : 'UPI Demo ID',
                    ':amount' => $booking_amount,
                    ':transaction_id' => 'DEMO-' . strtoupper(bin2hex(random_bytes(6))),
                ]);
            }

            $conn->prepare(
                "UPDATE bookings SET status = 'Completed'
                 WHERE id = :booking_id AND user_id = :user_id"
            )->execute([
                ':booking_id' => $booking_id,
                ':user_id' => $user_id,
            ]);

            $conn->commit();
            header('Location: invoice.php?booking_id=' . $booking_id);
            exit();
        } catch (PDOException $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            $payment_error = 'Unable to complete the demo payment. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment - HomeService</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

        .back-link {
            text-decoration: none;
            color: #2563eb;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 20px;
        }

        .payment-container {
            max-width: 1000px;
            margin: auto;
        }

        .payment-card {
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

        /* BOOKING SUMMARY */
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-label {
            color: #64748b;
        }

        .summary-value {
            font-weight: 600;
        }

        /* PAYMENT METHODS */
        .payment-method {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .payment-method:hover {
            border-color: #2563eb;
            background: #f8fbff;
        }

        .payment-method.selected {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .payment-method input {
            width: 18px;
            height: 18px;
        }

        .method-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .method-name {
            font-weight: 600;
            margin-bottom: 3px;
        }

        .method-description {
            color: #64748b;
            font-size: 14px;
        }

        .upi-options {
            border: 1px solid #dbe4ef;
            border-radius: 10px;
            padding: 16px;
            margin-top: 14px;
        }

        .upi-choice {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 8px 0 14px;
        }

        .demo-qr {
            min-height: 190px;
            display: grid;
            place-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin: 12px 0;
            padding: 12px;
        }

        .demo-qr canvas,
        .demo-qr img {
            max-width: 100%;
        }

        .demo-warning {
            color: #9a3412;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 13px;
        }

        /* PRICE */
        .price-box {
            background: #f8fafc;
            border-radius: 10px;
            padding: 18px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            color: #475569;
        }

        .total-row {
            border-top: 1px solid #cbd5e1;
            padding-top: 15px;
            margin-top: 10px;
            font-size: 18px;
            font-weight: bold;
            color: #0f172a;
        }

        /* BUTTON */
        .pay-btn {
            width: 100%;
            border: none;
            background: #2563eb;
            color: white;
            padding: 14px;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 600;
            margin-top: 10px;
            transition: 0.2s;
        }

        .pay-btn:hover {
            background: #1d4ed8;
        }

        .security-note {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-top: 15px;
        }

        .security-note i {
            color: #16a34a;
            margin-right: 5px;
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

    <div class="menu-title">Menu</div>

    <a href="dashboard.php">
        <i class="fa-solid fa-chart-line"></i>
        <span>Dashboard</span>
    </a>

    <a href="servicec.php">
        <i class="fa-solid fa-screwdriver-wrench"></i>
        <span>Services</span>
    </a>

    <a href="bookings.php">
        <i class="fa-solid fa-calendar-check"></i>
        <span>My Booking</span>
    </a>

    <div class="menu-title">Account</div>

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
            Payment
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

        <div class="payment-container">

            <a href="booking-confirm.php?service=<?php echo urlencode($selected_service); ?>&provider=<?php echo urlencode($selected_provider); ?>"
               class="back-link">

                <i class="fa-solid fa-arrow-left"></i>
                Back to Booking Confirmation

            </a>

            <?php if ($payment_error !== ''): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($payment_error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="upiPaymentForm" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['payment_csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="payment_method" value="UPI">
                <input type="hidden" name="confirm_upi_payment" value="1">
            <div class="row">

                <!-- LEFT -->
                <div class="col-lg-7">

                    <!-- BOOKING SUMMARY -->
                    <div class="payment-card">

                        <div class="card-title">
                            <i class="fa-solid fa-calendar-check text-primary"></i>
                            Booking Summary
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Service</span>
                            <span class="summary-value">
                                <?php echo htmlspecialchars($selected_service); ?>
                            </span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Provider</span>
                            <span class="summary-value">
                                <?php echo htmlspecialchars($selected_provider); ?>
                            </span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Date</span>
                            <span class="summary-value"><?= htmlspecialchars($booking['booking_date'] ?? 'Not Selected', ENT_QUOTES, 'UTF-8') ?></span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Time</span>
                            <span class="summary-value"><?= htmlspecialchars($booking['booking_time'] ?? 'Not Selected', ENT_QUOTES, 'UTF-8') ?></span>
                        </div>

                    </div>


                    <!-- PAYMENT METHOD -->
                    <div class="payment-card">

                        <div class="card-title">
                            <i class="fa-solid fa-credit-card text-primary"></i>
                            Select Payment Method
                        </div>


                        <!-- CASH -->
                        <label class="payment-method">

                            <input type="radio"
                                name="payment_choice"
                                   value="Cash">

                            <div class="method-icon">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>

                            <div>
                                <div class="method-name">
                                    Cash
                                </div>

                                <div class="method-description">
                                    Pay after service is completed
                                </div>
                            </div>

                        </label>


                        <!-- UPI -->
                        <label class="payment-method">

                            <input type="radio"
                                name="payment_choice"
                                   value="UPI">

                            <div class="method-icon">
                                <i class="fa-solid fa-mobile-screen-button"></i>
                            </div>

                            <div>
                                <div class="method-name">
                                    UPI
                                </div>

                                <div class="method-description">
                                    Pay using Google Pay, PhonePe or Paytm
                                </div>
                            </div>

                        </label>

                        <div class="upi-options" id="upiOptions" hidden>
                            <strong>Choose a UPI demo option</strong>
                            <label class="upi-choice">
                                <input type="radio" name="upi_mode" value="qr">
                                Scan demo QR
                            </label>
                            <label class="upi-choice">
                                <input type="radio" name="upi_mode" value="upi_id">
                                Enter UPI ID
                            </label>

                            <div id="qrPanel" hidden>
                                <div class="demo-qr" id="demoQr" aria-label="Demo QR code"></div>
                                <label class="upi-choice">
                                    <input type="checkbox" name="qr_confirmed" value="1">
                                    I scanned the demo QR code
                                </label>
                            </div>

                            <div id="upiIdPanel" hidden>
                                <label for="payerUpiId" class="form-label">Your UPI ID</label>
                                <input type="text" class="form-control" id="payerUpiId" name="payer_upi_id"
                                       placeholder="name@bank" autocomplete="off">
                            </div>

                            <p class="demo-warning mt-3 mb-0">
                                Demo only: no real UPI payment is initiated. Invoice opens after you confirm this demo payment.
                            </p>
                        </div>


                        <!-- CARD -->
                        <!-- <label class="payment-method">

                            <input type="radio"
                                   name="payment_method"
                                   value="Card">

                            <div class="method-icon">
                                <i class="fa-solid fa-credit-card"></i>
                            </div>

                            <div>
                                <div class="method-name">
                                    Credit / Debit Card
                                </div>

                                <div class="method-description">
                                    Secure card payment
                                </div>
                            </div>

                        </label> -->


                        <!-- WALLET -->
                        <!-- <label class="payment-method">

                            <input type="radio"
                                   name="payment_method"
                                   value="Wallet">

                            <div class="method-icon">
                                <i class="fa-solid fa-wallet"></i>
                            </div>

                            <div>
                                <div class="method-name">
                                    Wallet
                                </div>

                                <div class="method-description">
                                    Pay using your digital wallet
                                </div>
                            </div>

                        </label> -->

                    </div>

                </div>


                <!-- RIGHT -->
                <div class="col-lg-5">

                    <div class="payment-card">

                        <div class="card-title">
                            Payment Details
                        </div>

                        <div class="price-box">

                            <div class="price-row">
                                <span>Service Charge</span>
                                <span>₹<?= number_format($booking_amount, 2) ?></span>
                            </div>

                            <div class="price-row">
                                <span>Platform Fee</span>
                                <span>₹0.00</span>
                            </div>

                            <div class="price-row">
                                <span>GST</span>
                                <span>₹0.00</span>
                            </div>

                            <div class="price-row total-row">
                                <span>Total</span>
                                <span>₹<?= number_format($booking_amount, 2) ?></span>
                            </div>

                        </div>


                        <button type="submit"
                                class="pay-btn"
                                id="confirmPaymentButton">

                            <i class="fa-solid fa-lock"></i>
                            Confirm Demo Payment & View Invoice

                        </button>


                        <div class="security-note">

                            <i class="fa-solid fa-shield-halved"></i>
                            Demo transaction only; no money is transferred

                        </div>

                    </div>

                </div>

            </div>
            </form>

        </div>

    </div>

</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const paymentMethods = document.querySelectorAll(".payment-method");
    const upiOptions = document.getElementById("upiOptions");
    const qrPanel = document.getElementById("qrPanel");
    const upiIdPanel = document.getElementById("upiIdPanel");
    const upiForm = document.getElementById("upiPaymentForm");
    const payerUpiId = document.getElementById("payerUpiId");
    const qrConfirmation = document.querySelector('input[name="qr_confirmed"]');
    const upiIdPattern = /^[A-Za-z0-9._-]{2,256}@[A-Za-z0-9.-]{2,64}$/;

    paymentMethods.forEach(function(method) {
        method.addEventListener("click", function() {
            paymentMethods.forEach(function(item) {
                item.classList.remove("selected");
            });
            method.classList.add("selected");
            const radio = method.querySelector("input");
            radio.checked = true;
            upiOptions.hidden = radio.value !== "UPI";
        });
    });

    document.querySelectorAll('input[name="upi_mode"]').forEach(function(option) {
        option.addEventListener("change", function() {
            qrPanel.hidden = this.value !== "qr";
            upiIdPanel.hidden = this.value !== "upi_id";
            payerUpiId.required = this.value === "upi_id";
            qrConfirmation.required = this.value === "qr";
        });
    });

    const qrPayload = "HomeService DEMO payment | Booking #<?= (int) $booking_id ?> | Amount INR <?= number_format($booking_amount, 2, '.', '') ?> | No real payment";
    if (window.QRCode) {
        new QRCode(document.getElementById("demoQr"), {
            text: qrPayload,
            width: 160,
            height: 160,
            correctLevel: QRCode.CorrectLevel.M
        });
    } else {
        document.getElementById("demoQr").textContent = "Demo QR could not load. Choose Enter UPI ID instead.";
    }

    upiForm.addEventListener("submit", function(event) {
        const selectedMethod = document.querySelector('input[name="payment_choice"]:checked');
        const selectedUpiMode = document.querySelector('input[name="upi_mode"]:checked');

        if (!selectedMethod) {
            event.preventDefault();
            alert("Please select a payment method.");
            return;
        }
        if (selectedMethod.value !== "UPI") {
            event.preventDefault();
            alert("Cash payment is not part of this demo payment flow. Your booking remains pending.");
            return;
        }
        if (!selectedUpiMode) {
            event.preventDefault();
            alert("Choose Scan demo QR or Enter UPI ID.");
            return;
        }
        if (selectedUpiMode.value === "upi_id" && !upiIdPattern.test(payerUpiId.value.trim())) {
            event.preventDefault();
            alert("Enter a valid UPI ID, such as name@bank.");
            payerUpiId.focus();
            return;
        }
        if (selectedUpiMode.value === "qr" && !qrConfirmation.checked) {
            event.preventDefault();
            alert("Confirm that you scanned the demo QR code.");
        }
    });
</script>

<script src="../asstes/js/dark-mode.js"></script>
</body>
</html>