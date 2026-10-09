<?php

session_start();

require_once "../includes/db.php";


/* =========================================================
   CUSTOMER SESSION
========================================================= */

if (!isset($_SESSION['user_id'])) {

    header("Location: ../login.php");
    exit;

}

$user_id = $_SESSION['user_id'];

$user_name = $_SESSION['user_name'] ?? "Customer";

$user_email = $_SESSION['user_email'] ?? "";


/* =========================================================
   TOTAL BOOKINGS
========================================================= */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM bookings
    WHERE user_id = ?
");

$stmt->execute([$user_id]);

$total_bookings = $stmt->fetchColumn();


/* =========================================================
   PENDING BOOKINGS
========================================================= */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM bookings
    WHERE user_id = ?
    AND status = 'Pending'
");

$stmt->execute([$user_id]);

$pending_bookings = $stmt->fetchColumn();


/* =========================================================
   COMPLETED BOOKINGS
========================================================= */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM bookings
    WHERE user_id = ?
    AND status = 'Completed'
");

$stmt->execute([$user_id]);

$completed_bookings = $stmt->fetchColumn();


/* =========================================================
   CANCELLED BOOKINGS
========================================================= */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM bookings
    WHERE user_id = ?
    AND status = 'Cancelled'
");

$stmt->execute([$user_id]);

$cancelled_bookings = $stmt->fetchColumn();


/* =========================================================
   UPCOMING BOOKINGS
========================================================= */

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM bookings
    WHERE user_id = ?
    AND booking_date >= CURDATE()
    AND status NOT IN ('Completed', 'Cancelled')
");

$stmt->execute([$user_id]);

$upcoming_bookings = $stmt->fetchColumn();


/* =========================================================
   RECENT BOOKINGS

   IMPORTANT:
   bookings table has service_id.
   Service name comes from services table.
========================================================= */

$stmt = $conn->prepare("
    SELECT
        b.id,
        s.name AS service_name,
        b.booking_date,
        b.booking_time,
        b.amount,
        b.status
    FROM bookings b

    LEFT JOIN services s
        ON b.service_id = s.id

    WHERE b.user_id = ?

    ORDER BY b.id DESC

    LIMIT 5
");

$stmt->execute([$user_id]);

$recent_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Customer Dashboard | HomeService
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <link rel="stylesheet" href="../asstes/css/dark-mode.css">


<style>

/* =========================================================
   GLOBAL
========================================================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {

    font-family: "Segoe UI", Arial, sans-serif;

    background: #f5f7fb;

    color: #0f172a;

}


/* =========================================================
   SIDEBAR
========================================================= */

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

/* =========================================================
   MAIN
========================================================= */

.main {

    margin-left: 250px;

    min-height: 100vh;

}


/* =========================================================
   TOPBAR
========================================================= */

.topbar {

    height: 75px;

    background: white;

    border-bottom: 1px solid #e2e8f0;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 35px;

}


.top-title h3 {

    margin: 0;

    font-size: 21px;

    font-weight: 700;

}


.top-title p {

    margin: 3px 0 0;

    color: #64748b;

    font-size: 13px;

}


.profile {

    display: flex;

    align-items: center;

    gap: 11px;

}


.avatar {

    width: 42px;

    height: 42px;

    border-radius: 50%;

    background: #dbeafe;

    color: #2563eb;

    display: flex;

    align-items: center;

    justify-content: center;

    font-weight: 700;

}


.profile-info strong {

    display: block;

    font-size: 14px;

}


.profile-info span {

    color: #64748b;

    font-size: 12px;

}


/* =========================================================
   CONTENT
========================================================= */

.content {

    padding: 30px 35px;

}


/* =========================================================
   WELCOME
========================================================= */

.welcome {

    background: linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );

    border-radius: 18px;

    padding: 30px;

    color: white;

    margin-bottom: 25px;

    display: flex;

    align-items: center;

    justify-content: space-between;

}


.welcome h2 {

    font-size: 25px;

    font-weight: 700;

    margin-bottom: 7px;

}


.welcome p {

    margin: 0;

    color: #dbeafe;

    font-size: 14px;

}


.welcome-icon {

    width: 90px;

    height: 90px;

    border-radius: 50%;

    background: rgba(255,255,255,.12);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 38px;

}


/* =========================================================
   STAT CARDS
========================================================= */

.stat-card {

    background: white;

    border: 1px solid #e2e8f0;

    border-radius: 15px;

    padding: 20px;

    height: 100%;

    box-shadow: 0 3px 12px rgba(15,23,42,.03);

}


.stat-icon {

    width: 45px;

    height: 45px;

    border-radius: 12px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 14px;

    font-size: 18px;

}


.blue {

    background: #dbeafe;

    color: #2563eb;

}


.orange {

    background: #ffedd5;

    color: #ea580c;

}


.green {

    background: #dcfce7;

    color: #16a34a;

}


.purple {

    background: #ede9fe;

    color: #7c3aed;

}


.red {

    background: #fee2e2;

    color: #dc2626;

}


.stat-card h3 {

    font-size: 26px;

    font-weight: 700;

    margin-bottom: 3px;

}


.stat-card p {

    margin: 0;

    color: #64748b;

    font-size: 13px;

}


/* =========================================================
   SECTION TITLE
========================================================= */

.section-title {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin: 30px 0 15px;

}


.section-title h5 {

    margin: 0;

    font-size: 17px;

    font-weight: 700;

}


.section-title a {

    color: #2563eb;

    font-size: 13px;

    text-decoration: none;

}


/* =========================================================
   QUICK ACTIONS
========================================================= */

.quick-card {

    background: white;

    border: 1px solid #e2e8f0;

    border-radius: 14px;

    padding: 20px;

    text-decoration: none;

    color: #0f172a;

    display: block;

    height: 100%;

    transition: .2s;

}


.quick-card:hover {

    transform: translateY(-3px);

    border-color: #2563eb;

    box-shadow: 0 8px 20px rgba(37,99,235,.08);

    color: #0f172a;

}


.quick-icon {

    width: 43px;

    height: 43px;

    background: #eff6ff;

    color: #2563eb;

    border-radius: 11px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 12px;

}


.quick-card strong {

    display: block;

    font-size: 14px;

}


.quick-card span {

    color: #64748b;

    font-size: 12px;

}


/* =========================================================
   BOOKING TABLE
========================================================= */

.booking-card {

    background: white;

    border: 1px solid #e2e8f0;

    border-radius: 15px;

    overflow: hidden;

    box-shadow: 0 3px 12px rgba(15,23,42,.03);

}


.table {

    margin: 0;

}


.table th {

    background: #f8fafc;

    color: #64748b;

    font-size: 11px;

    text-transform: uppercase;

    letter-spacing: .4px;

    padding: 15px 20px;

    white-space: nowrap;

}


.table td {

    padding: 16px 20px;

    vertical-align: middle;

    font-size: 13px;

    white-space: nowrap;

}


.service-name {

    display: flex;

    align-items: center;

    gap: 10px;

}


.service-icon {

    width: 36px;

    height: 36px;

    border-radius: 9px;

    background: #eff6ff;

    color: #2563eb;

    display: flex;

    align-items: center;

    justify-content: center;

}


.service-name strong {

    display: block;

    font-size: 13px;

}


.service-name small {

    color: #94a3b8;

    font-size: 11px;

}


.status {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 5px 10px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: 600;

}


.status-dot {

    width: 6px;

    height: 6px;

    border-radius: 50%;

    background: currentColor;

}


.status-pending {

    color: #b45309;

    background: #fef3c7;

}


.status-completed {

    color: #15803d;

    background: #dcfce7;

}


.status-cancelled {

    color: #b91c1c;

    background: #fee2e2;

}


.status-accepted {

    color: #2563eb;

    background: #dbeafe;

}


.status-working {

    color: #7c3aed;

    background: #ede9fe;

}


.status-on-the-way {

    color: #0369a1;

    background: #e0f2fe;

}


.empty {

    text-align: center;

    padding: 55px 20px;

    color: #94a3b8;

}


.empty i {

    font-size: 38px;

    margin-bottom: 12px;

}


/* =========================================================
   FOOTER
========================================================= */

.footer {

    text-align: center;

    padding: 25px;

    color: #94a3b8;

    font-size: 12px;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .sidebar {

        width: 75px;

        padding: 20px 10px;

    }


    .logo {

        justify-content: center;

        padding: 0 0 20px;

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

        margin-left: 75px;

    }


    .topbar {

        padding: 0 20px;

    }


    .content {

        padding: 25px 20px;

    }


    .profile-info {

        display: none;

    }

}


@media (max-width: 600px) {

    .content {

        padding: 20px 15px;

    }


    .welcome {

        padding: 23px;

    }


    .welcome h2 {

        font-size: 20px;

    }


    .welcome-icon {

        display: none;

    }


    .top-title h3 {

        font-size: 18px;

    }


    .top-title p {

        display: none;

    }

}

</style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
    <link rel="stylesheet" href="../asstes/css/customer-mobile.css">

</head>
<script src="../asstes/js/dark-mode.js"></script>

<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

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

<!-- =====================================================
     MAIN
===================================================== -->

<main class="main">


    <!-- =================================================
         TOPBAR
    ================================================= -->

    <header class="topbar">


        <div class="top-title">

            <h3>
                Dashboard
            </h3>


            <p>
                Manage your home services
            </p>

        </div>



        <div class="profile">


            <div class="avatar">

                <?= htmlspecialchars(
                    strtoupper(
                        substr($user_name, 0, 1)
                    )
                ) ?>

            </div>


            <div class="profile-info">

                <strong>

                    <?= htmlspecialchars($user_name) ?>

                </strong>


                <span>
                    Customer
                </span>

            </div>


        </div>


    </header>



    <!-- =================================================
         CONTENT
    ================================================= -->

    <section class="content">


        <!-- =================================================
             WELCOME
        ================================================= -->

        <div class="welcome">


            <div>

                <h2>

                    Welcome back,
                    <?= htmlspecialchars($user_name) ?> 👋

                </h2>


                <p>

                    Book reliable home services whenever you need them.

                </p>

            </div>


            <div class="welcome-icon">

                <i class="fa-solid fa-house"></i>

            </div>


        </div>



        <!-- =================================================
             STATISTICS
        ================================================= -->

        <div class="row g-4">


            <!-- TOTAL -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-icon blue">

                        <i class="fa-solid fa-calendar-check"></i>

                    </div>


                    <h3>

                        <?= $total_bookings ?>

                    </h3>


                    <p>
                        Total Bookings
                    </p>


                </div>

            </div>



            <!-- UPCOMING -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-icon purple">

                        <i class="fa-solid fa-calendar-days"></i>

                    </div>


                    <h3>

                        <?= $upcoming_bookings ?>

                    </h3>


                    <p>
                        Upcoming Bookings
                    </p>


                </div>

            </div>



            <!-- PENDING -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-icon orange">

                        <i class="fa-solid fa-clock"></i>

                    </div>


                    <h3>

                        <?= $pending_bookings ?>

                    </h3>


                    <p>
                        Pending Bookings
                    </p>


                </div>

            </div>



            <!-- COMPLETED -->

            <div class="col-xl-3 col-md-6">

                <div class="stat-card">


                    <div class="stat-icon green">

                        <i class="fa-solid fa-circle-check"></i>

                    </div>


                    <h3>

                        <?= $completed_bookings ?>

                    </h3>


                    <p>
                        Completed Bookings
                    </p>


                </div>

            </div>


        </div>



        <!-- =================================================
             QUICK ACTIONS
        ================================================= -->

        <div class="section-title">


            <h5>
                Quick Actions
            </h5>


        </div>



        <div class="row g-4">


            <div class="col-lg-3 col-md-6">


                <a
                    href="booking.php"
                    class="quick-card"
                >


                    <div class="quick-icon">

                        <i class="fa-solid fa-plus"></i>

                    </div>


                    <strong>
                        Book a Service
                    </strong>


                    <span>
                        Find and book a service
                    </span>


                </a>


            </div>



            <div class="col-lg-3 col-md-6">


                <a
                    href="bookings.php"
                    class="quick-card"
                >


                    <div class="quick-icon">

                        <i class="fa-solid fa-calendar"></i>

                    </div>


                    <strong>
                        My Bookings
                    </strong>


                    <span>
                        View all your bookings
                    </span>


                </a>


            </div>



            <div class="col-lg-3 col-md-6">


                <a
                    href="payment.php"
                    class="quick-card"
                >


                    <div class="quick-icon">

                        <i class="fa-solid fa-wallet"></i>

                    </div>


                    <strong>
                        Payments
                    </strong>


                    <span>
                        Check payment status
                    </span>


                </a>


            </div>



            <div class="col-lg-3 col-md-6">


                <a
                    href="profile.php"
                    class="quick-card"
                >


                    <div class="quick-icon">

                        <i class="fa-solid fa-user"></i>

                    </div>


                    <strong>
                        My Profile
                    </strong>


                    <span>
                        Manage your profile
                    </span>


                </a>


            </div>


        </div>



        <!-- =================================================
             RECENT BOOKINGS
        ================================================= -->

        <div class="section-title">


            <h5>
                Recent Bookings
            </h5>


            <a href="bookings.php">

                View All

                <i class="fa-solid fa-arrow-right ms-1"></i>

            </a>


        </div>



        <div class="booking-card">


            <?php if (count($recent_bookings) > 0): ?>


                <div class="table-responsive">


                    <table class="table align-middle">


                        <thead>

                            <tr>

                                <th>
                                    Service
                                </th>

                                <th>
                                    Date
                                </th>

                                <th>
                                    Time
                                </th>

                                <th>
                                    Amount
                                </th>

                                <th>
                                    Status
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                        <?php foreach (
                            $recent_bookings
                            as $booking
                        ): ?>


                            <tr>


                                <!-- SERVICE -->

                                <td>


                                    <div class="service-name">


                                        <div class="service-icon">

                                            <i class="fa-solid fa-screwdriver-wrench"></i>

                                        </div>


                                        <div>


                                            <strong>


                                                <?= htmlspecialchars(
                                                    $booking['service_name']
                                                    ?? 'Service'
                                                ) ?>


                                            </strong>


                                            <small>


                                                Booking #

                                                <?= htmlspecialchars(
                                                    $booking['id']
                                                ) ?>


                                            </small>


                                        </div>


                                    </div>


                                </td>



                                <!-- DATE -->

                                <td>


                                    <?php

                                    if (
                                        !empty(
                                            $booking['booking_date']
                                        )
                                    ) {

                                        echo date(
                                            "d M Y",
                                            strtotime(
                                                $booking['booking_date']
                                            )
                                        );

                                    } else {

                                        echo "-";

                                    }

                                    ?>


                                </td>



                                <!-- TIME -->

                                <td>


                                    <?php

                                    if (
                                        !empty(
                                            $booking['booking_time']
                                        )
                                    ) {

                                        echo date(
                                            "h:i A",
                                            strtotime(
                                                $booking['booking_time']
                                            )
                                        );

                                    } else {

                                        echo "-";

                                    }

                                    ?>


                                </td>



                                <!-- AMOUNT -->

                                <td>


                                    ₹<?= number_format(
                                        (float)(
                                            $booking['amount'] ?? 0
                                        ),
                                        2
                                    ) ?>


                                </td>



                                <!-- STATUS -->

                                <td>


                                    <?php

                                    $booking_status =
                                        $booking['status']
                                        ?? 'Pending';


                                    $status =
                                        strtolower(
                                            trim(
                                                $booking_status
                                            )
                                        );


                                    $statusClass =
                                        "status-pending";


                                    if (
                                        $status === "completed"
                                    ) {

                                        $statusClass =
                                            "status-completed";

                                    } elseif (
                                        $status === "cancelled"
                                        ||
                                        $status === "canceled"
                                    ) {

                                        $statusClass =
                                            "status-cancelled";

                                    } elseif (
                                        $status === "accepted"
                                    ) {

                                        $statusClass =
                                            "status-accepted";

                                    } elseif (
                                        $status === "working"
                                    ) {

                                        $statusClass =
                                            "status-working";

                                    } elseif (
                                        $status === "on the way"
                                        ||
                                        $status === "on_the_way"
                                    ) {

                                        $statusClass =
                                            "status-on-the-way";

                                    }

                                    ?>


                                    <span
                                        class="status
                                        <?= $statusClass ?>"
                                    >


                                        <span
                                            class="status-dot"
                                        ></span>


                                        <?= htmlspecialchars(
                                            $booking_status
                                        ) ?>


                                    </span>


                                </td>


                            </tr>


                        <?php endforeach; ?>


                        </tbody>


                    </table>


                </div>


            <?php else: ?>


                <div class="empty">


                    <i class="fa-solid fa-calendar-xmark"></i>


                    <h5>
                        No Bookings Yet
                    </h5>


                    <p>
                        You haven't booked any home service yet.
                    </p>


                    <a
                        href="booking.php"
                        class="btn btn-primary btn-sm"
                    >

                        <i class="fa-solid fa-plus me-1"></i>

                        Book Your First Service

                    </a>


                </div>


            <?php endif; ?>


        </div>



        <!-- =================================================
             FOOTER
        ================================================= -->

        <div class="footer">

            © 2026 HomeService Booking System.
            All rights reserved.

        </div>


    </section>


</main>


</body>

</html>