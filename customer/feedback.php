<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$booking_id = $_GET['booking_id'] ?? 'HS10001';
$selected_service = $_GET['service'] ?? 'Electrician';
$selected_provider = $_GET['provider'] ?? 'Rahul Sharma';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Feedback - HomeService</title>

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

        .feedback-container {
            max-width: 750px;
            margin: auto;
        }

        .back-link {
            display: inline-block;
            text-decoration: none;
            color: #2563eb;
            font-weight: 500;
            margin-bottom: 20px;
        }

        /* FEEDBACK CARD */
        .feedback-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 35px;
        }

        .feedback-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .feedback-icon {
            width: 70px;
            height: 70px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 28px;
        }

        .feedback-header h2 {
            font-size: 25px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .feedback-header p {
            color: #64748b;
            margin: 0;
        }

        /* BOOKING INFO */
        .booking-info {
            background: #f8fafc;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 30px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 7px 0;
        }

        .info-label {
            color: #64748b;
        }

        .info-value {
            font-weight: 600;
        }

        /* RATING */
        .rating-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .rating-section h5 {
            font-size: 17px;
            margin-bottom: 15px;
        }

        .stars {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .star {
            font-size: 35px;
            color: #cbd5e1;
            cursor: pointer;
            transition: 0.2s;
        }

        .star:hover,
        .star.active {
            color: #f59e0b;
        }

        .rating-text {
            color: #64748b;
            font-size: 14px;
            margin-top: 10px;
        }

        /* FORM */
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }

        textarea {
            width: 100%;
            min-height: 130px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            padding: 13px;
            resize: vertical;
            outline: none;
        }

        textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #dbeafe;
        }

        /* BUTTON */
        .submit-btn {
            width: 100%;
            border: none;
            background: #2563eb;
            color: white;
            padding: 13px;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 600;
            margin-top: 20px;
        }

        .submit-btn:hover {
            background: #1d4ed8;
        }

        .cancel-btn {
            display: block;
            text-align: center;
            text-decoration: none;
            color: #64748b;
            margin-top: 15px;
            font-size: 14px;
        }

        .cancel-btn:hover {
            color: #2563eb;
        }

        .notice {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            border-radius: 9px;
            padding: 13px 15px;
            margin-top: 20px;
            font-size: 14px;
        }

        .notice i {
            margin-right: 6px;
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

            .feedback-card {
                padding: 25px 20px;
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

    <a href="bookings.php" class="active">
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
            Feedback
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

        <div class="feedback-container">

            <a href="booking-details.php?booking_id=<?php echo urlencode($booking_id); ?>&service=<?php echo urlencode($selected_service); ?>&provider=<?php echo urlencode($selected_provider); ?>"
               class="back-link">

                <i class="fa-solid fa-arrow-left"></i>
                Back to Booking Details

            </a>


            <div class="feedback-card">

                <!-- HEADER -->
                <div class="feedback-header">

                    <div class="feedback-icon">
                        <i class="fa-solid fa-star"></i>
                    </div>

                    <h2>Rate Your Service</h2>

                    <p>
                        How was your experience with our service?
                    </p>

                </div>


                <!-- BOOKING INFO -->
                <div class="booking-info">

                    <div class="info-row">

                        <span class="info-label">
                            Booking ID
                        </span>

                        <span class="info-value">
                            <?php echo htmlspecialchars($booking_id); ?>
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Service
                        </span>

                        <span class="info-value">
                            <?php echo htmlspecialchars($selected_service); ?>
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Provider
                        </span>

                        <span class="info-value">
                            <?php echo htmlspecialchars($selected_provider); ?>
                        </span>

                    </div>

                </div>


                <!-- RATING -->
                <div class="rating-section">

                    <h5>
                        Give your rating
                    </h5>

                    <div class="stars">

                        <i class="fa-solid fa-star star"
                           data-rating="1"></i>

                        <i class="fa-solid fa-star star"
                           data-rating="2"></i>

                        <i class="fa-solid fa-star star"
                           data-rating="3"></i>

                        <i class="fa-solid fa-star star"
                           data-rating="4"></i>

                        <i class="fa-solid fa-star star"
                           data-rating="5"></i>

                    </div>

                    <div class="rating-text" id="ratingText">
                        Select a rating
                    </div>

                </div>


                <!-- REVIEW -->
                <div>

                    <label class="form-label">
                        Your Review
                    </label>

                    <textarea id="review"
                              placeholder="Write your experience about the service..."></textarea>

                </div>


                <!-- NOTICE -->
                <div class="notice">

                    <i class="fa-solid fa-circle-info"></i>

                    Your feedback helps us improve our services
                    and helps other customers.

                </div>


                <!-- SUBMIT -->
                <button type="button"
                        class="submit-btn"
                        onclick="submitFeedback()">

                    <i class="fa-solid fa-paper-plane"></i>
                    Submit Feedback

                </button>


                <a href="booking-details.php?booking_id=<?php echo urlencode($booking_id); ?>&service=<?php echo urlencode($selected_service); ?>&provider=<?php echo urlencode($selected_provider); ?>"
                   class="cancel-btn">

                    Cancel

                </a>

            </div>

        </div>

    </div>

</div>


<script>

    let selectedRating = 0;

    const stars = document.querySelectorAll(".star");

    const ratingText = document.getElementById("ratingText");


    stars.forEach(function(star) {

        star.addEventListener("click", function() {

            selectedRating = parseInt(
                this.getAttribute("data-rating")
            );

            stars.forEach(function(item) {

                const rating = parseInt(
                    item.getAttribute("data-rating")
                );

                if (rating <= selectedRating) {
                    item.classList.add("active");
                } else {
                    item.classList.remove("active");
                }

            });


            const messages = {
                1: "Very Poor",
                2: "Poor",
                3: "Average",
                4: "Good",
                5: "Excellent"
            };

            ratingText.innerText =
                messages[selectedRating];

        });

    });


    function submitFeedback() {

        const review = document
            .getElementById("review")
            .value
            .trim();


        if (selectedRating === 0) {

            alert("Please select a rating.");

            return;
        }


        if (review === "") {

            alert("Please write your review.");

            return;
        }


        alert(
            "Thank you for your feedback!\n\n" +
            "Rating: " + selectedRating + " Stars"
        );


        window.location.href =
            "invoice.php?booking_id=<?php echo urlencode($booking_id); ?>";

    }

</script>

<script src="../asstes/js/dark-mode.js"></script>
</body>
</html>