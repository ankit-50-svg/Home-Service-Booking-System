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
    <title>Help & Support - Home Service</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../asstes/css/dark-mode.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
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
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .page-title {
            font-size: 24px;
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

        .welcome-box {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border-radius: 18px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.15);
        }

        .welcome-box h2 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .welcome-box p {
            margin: 0;
            color: #dbeafe;
        }

        /* SEARCH */
        .search-box {
            background: white;
            padding: 18px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }

        .search-input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 15px;
        }

        /* CARDS */
        .help-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            border: 1px solid #e2e8f0;
            height: 100%;
            transition: 0.3s;
        }

        .help-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }

        .help-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 18px;
        }

        .help-card h5 {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .help-card p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 0;
        }

        /* FAQ */
        .section-title {
            font-size: 21px;
            font-weight: bold;
            margin: 35px 0 18px;
        }

        .faq-box {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
        }

        .accordion-button {
            font-weight: 600;
            padding: 18px 20px;
        }

        .accordion-button:not(.collapsed) {
            color: #2563eb;
            background: #eff6ff;
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: none;
        }

        .accordion-body {
            color: #64748b;
            line-height: 1.6;
        }

        /* SUPPORT */
        .support-box {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            margin-top: 30px;
        }

        .support-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .support-item i {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .support-item strong {
            display: block;
            margin-bottom: 3px;
        }

        .support-item span {
            color: #64748b;
            font-size: 14px;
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

            .topbar {
                padding: 0 20px;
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

<!-- SIDEBAR -->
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

    <a href="servicec.php" class="nav-link">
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

    <a href="help.php" class="nav-link active">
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
            Help & Support
        </div>

        <div class="user-box">
            <div>
                <strong><?php echo htmlspecialchars($user_name); ?></strong>
            </div>

            <div class="user-icon">
                <i class="fa-solid fa-user"></i>
            </div>
        </div>

    </div>


    <!-- CONTENT -->
    <div class="content">

        <!-- WELCOME -->
        <div class="welcome-box">
            <h2>How can we help you?</h2>
            <p>
                Find answers to common questions or contact our support team.
            </p>
        </div>


        <!-- SEARCH -->
        <div class="search-box">
            <div class="d-flex align-items-center gap-3">
                <i class="fa-solid fa-magnifying-glass text-primary"></i>

                <input
                    type="text"
                    id="helpSearch"
                    class="search-input"
                    placeholder="Search for help..."
                >
            </div>
        </div>


        <!-- HELP CATEGORIES -->
        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="help-card help-search-item">
                    <div class="help-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <h5>Booking Help</h5>

                    <p>
                        Learn how to book a service, select a provider,
                        and check your booking status.
                    </p>
                </div>
            </div>


            <div class="col-md-6 col-lg-3">
                <div class="help-card help-search-item">
                    <div class="help-icon">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>

                    <h5>Payment Help</h5>

                    <p>
                        Get information about payment methods,
                        payment status, and invoices.
                    </p>
                </div>
            </div>


            <div class="col-md-6 col-lg-3">
                <div class="help-card help-search-item">
                    <div class="help-icon">
                        <i class="fa-solid fa-ban"></i>
                    </div>

                    <h5>Cancellation</h5>

                    <p>
                        Find information about cancelling a booking
                        and checking your booking status.
                    </p>
                </div>
            </div>


            <div class="col-md-6 col-lg-3">
                <div class="help-card help-search-item">
                    <div class="help-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <h5>Account Help</h5>

                    <p>
                        Manage your profile, password, account details,
                        and settings.
                    </p>
                </div>
            </div>

        </div>


        <!-- FAQ -->
        <h3 class="section-title">
            Frequently Asked Questions
        </h3>

        <div class="faq-box">

            <div class="accordion" id="faqAccordion">

                <div class="accordion-item border-0">
                    <h2 class="accordion-header">
                        <button class="accordion-button"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq1">
                            How can I book a service?
                        </button>
                    </h2>

                    <div id="faq1"
                         class="accordion-collapse collapse show"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Go to the Services page, select the service
                            you need, choose the available provider,
                            select your date and time, and confirm your booking.
                        </div>

                    </div>
                </div>


                <div class="accordion-item border-0 border-top">

                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq2">
                            How can I check my booking?
                        </button>
                    </h2>

                    <div id="faq2"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Open the My Booking section from the sidebar.
                            You can view your booking details and current status there.
                        </div>

                    </div>
                </div>


                <div class="accordion-item border-0 border-top">

                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq3">
                            What payment methods are available?
                        </button>
                    </h2>

                    <div id="faq3"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Payment options can include Cash, UPI, Card,
                            and Wallet depending on the service and system configuration.
                        </div>

                    </div>
                </div>


                <div class="accordion-item border-0 border-top">

                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq4">
                            Can I cancel my booking?
                        </button>
                    </h2>

                    <div id="faq4"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Booking cancellation depends on the booking status
                            and the cancellation rules configured in the system.
                        </div>

                    </div>
                </div>


                <div class="accordion-item border-0 border-top">

                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq5">
                            How can I change my profile information?
                        </button>
                    </h2>

                    <div id="faq5"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Open Profile from the sidebar and update your
                            personal information. Click Save Changes after editing.
                        </div>

                    </div>
                </div>

            </div>

        </div>


        <!-- CONTACT SUPPORT -->
        <div class="support-box">

            <h3 class="section-title mt-0">
                Contact Support
            </h3>

            <p class="text-muted mb-4">
                Still need help? Contact our support team.
            </p>


            <div class="row">

                <div class="col-md-4">

                    <div class="support-item">

                        <i class="fa-solid fa-envelope"></i>

                        <div>
                            <strong>Email Support</strong>
                            <span>support@homeservice.com</span>
                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="support-item">

                        <i class="fa-solid fa-phone"></i>

                        <div>
                            <strong>Call Support</strong>
                            <span>+91 98765 43210</span>
                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="support-item">

                        <i class="fa-solid fa-clock"></i>

                        <div>
                            <strong>Support Hours</strong>
                            <span>9:00 AM - 8:00 PM</span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

    // HELP SEARCH
    document.getElementById("helpSearch").addEventListener("keyup", function () {

        let search = this.value.toLowerCase();

        let items = document.querySelectorAll(".help-search-item");

        items.forEach(function (item) {

            let text = item.innerText.toLowerCase();

            if (text.includes(search)) {
                item.parentElement.style.display = "";
            } else {
                item.parentElement.style.display = "none";
            }

        });

    });

</script>

</body>
</html>