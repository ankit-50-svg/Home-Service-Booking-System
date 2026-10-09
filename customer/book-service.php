<?php

session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Customer';

function sanitizeBookingField($value)
{
    if ($value === null) {
        return '';
    }

    $value = (string) $value;
    $value = preg_replace('/<\?(?:php)?[\s\S]*?\?>/i', '', $value);
    $value = preg_replace('/<script[\s\S]*?<\/script>/i', '', $value);
    $value = strip_tags($value);
    $value = preg_replace('/\s+/', ' ', trim($value));

    return $value;
}

function buildBookingLocation($address, $city, $state, $pincode)
{
    $parts = [];

    foreach ([$address, $city, $state, $pincode] as $part) {
        $cleanPart = trim((string) $part);

        if ($cleanPart !== '') {
            $parts[] = $cleanPart;
        }
    }

    if (empty($parts)) {
        return 'Not Provided';
    }

    $location = implode(', ', $parts);

    $location = preg_replace('/\s*,\s*,+/', ', ', $location);
    $location = preg_replace('/\s{2,}/', ' ', $location);

    return trim($location, ", . ");
}

/* Confirm Booking */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_booking'])) {

    $service_id = $_POST['service_id'] ?? '';
    $provider_id = $_POST['provider_id'] ?? '';
    $booking_date = $_POST['booking_date'] ?? '';
    $booking_time = $_POST['booking_time'] ?? '';

    $address = sanitizeBookingField($_POST['address'] ?? '');
    $pincode = sanitizeBookingField($_POST['pincode'] ?? '');
    $city = sanitizeBookingField($_POST['city'] ?? '');
    $state = sanitizeBookingField($_POST['state'] ?? '');
    $description = sanitizeBookingField($_POST['description'] ?? '');

    $location = buildBookingLocation($address, $city, $state, $pincode);

    if (preg_match('/<\?(?:php)?|<script\b|javascript:|on\w+\s*=/i', $address . ' ' . $city . ' ' . $state . ' ' . $description)) {
        $error = "Invalid characters found in address or description.";
    } elseif (
        empty($service_id) ||
        empty($provider_id) ||
        empty($booking_date) ||
        empty($booking_time) ||
        empty($address) ||
        empty($pincode) ||
        empty($city) ||
        empty($state) ||
        empty($description)
    ) {
        $error = "Please fill all required fields.";
    } else {

        try {

            /* Get service price from database */
            $priceStmt = $conn->prepare(
                "SELECT price FROM services WHERE id = ?"
            );

            $priceStmt->execute([$service_id]);

            $service = $priceStmt->fetch(PDO::FETCH_ASSOC);

            if (!$service) {
                $error = "Selected service not found.";
            } else {

                $amount = $service['price'];

                /* Insert booking */
                $stmt = $conn->prepare("
                    INSERT INTO bookings
                    (
                        user_id,
                        service_id,
                        provider_id,
                        booking_date,
                        booking_time,
                        location,
                        description,
                        status,
                        amount
                    )
                    VALUES
                    (?, ?, ?, ?, ?, ?, ?, 'Pending', ?)
                ");

                $stmt->execute([
                    $user_id,
                    $service_id,
                    $provider_id,
                    $booking_date,
                    $booking_time,
                    $location,
                    $description,
                    $amount
                ]);

                $booking_id = $conn->lastInsertId();

                /* Redirect after successful booking */
                header("Location: payment.php?booking_id=" . $booking_id);
                exit();
            }

        } catch (PDOException $e) {

            $error = "Booking failed. Please try again.";

        }
    }
}

/* Service coming from servicec.php */
$selected_service = $_GET['service'] ?? '';

/* Fetch categories */
$categories = [];

$stmt = $conn->query(
    "SELECT id, name FROM categories ORDER BY name ASC"
);

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Service - HomeService</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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

        .page-heading {
            margin-bottom: 5px;
            font-weight: 700;
        }

        .page-description {
            color: #64748b;
            margin-bottom: 30px;
        }

        /* BOOKING CARD */

        .booking-card {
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

        .form-label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            padding: 12px 13px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        /* SERVICE BOX */

        .selected-service {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 30px;
        }

        .service-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .service-name {
            font-size: 17px;
            font-weight: 700;
        }

        .service-change {
            margin-left: auto;
            text-decoration: none;
            color: #2563eb;
            font-size: 14px;
            font-weight: 600;
        }

        /* UPLOAD */

        .upload-box {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .upload-box:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .upload-box i {
            font-size: 30px;
            color: #2563eb;
            margin-bottom: 10px;
        }

        .upload-box p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        /* SUMMARY */

        .summary-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            margin-top: 25px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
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
        }

        /* BUTTON */

        .confirm-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 13px 28px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 15px;
        }

        .confirm-btn:hover {
            background: #1d4ed8;
        }

        .cancel-btn {
            background: white;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 13px 25px;
            border-radius: 9px;
            font-weight: 600;
            text-decoration: none;
        }

        .cancel-btn:hover {
            background: #f1f5f9;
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

            .booking-card {
                padding: 20px;
            }

            .service-change {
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
                Book a Service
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


            <h2 class="page-heading">
                Book Your Service
            </h2>

            <p class="page-description">
                Fill in the details below to schedule your home service.
            </p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>


            <div class="booking-card">


                <!-- SELECTED SERVICE -->

                <div class="selected-service">

                    <div class="service-icon">

                        <i class="fa-solid fa-screwdriver-wrench"></i>

                    </div>


                    <div>

                        <div class="service-name">

                            <?php

                            if ($selected_service != '') {

                                echo htmlspecialchars($selected_service);

                            } else {

                                echo "Select a Service";

                            }

                            ?>

                        </div>

                        <small class="text-muted">
                            Selected Service
                        </small>

                    </div>


                    <a href="servicec.php" class="service-change">
                        Change Service
                    </a>

                </div>


                <form id="bookingForm" method="POST" enctype="multipart/form-data">


                    <!-- SERVICE DETAILS -->

                    <h4 class="section-heading">
                        Service Details
                    </h4>


                    <div class="row g-4">


                        <!-- CATEGORY -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Category
                            </label>
                            <select class="form-select" name="category_id" id="category" required>
                                <option value="">Select Category</option>

                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= htmlspecialchars($category['id']) ?>">
                                        <?= htmlspecialchars($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- SERVICE -->

                        <div class="col-md-6">

                            <label class="form-label">
                                Service
                            </label>

                            <select class="form-select" name="service_id" id="service" required>
                                <option value="">Select Service</option>
                            </select>

                        </div>


                        <!-- PROVIDER -->

                        <div class="col-md-12">

                            <label class="form-label">
                                Select Provider
                            </label>
                            <!-- <select class="form-select" id="provider" required></select> -->
                            <select class="form-select" name="provider_id" id="provider" required>
                                <option value="">Select Service Provider</option>
                            </select>
                        </div>


                    </div>


                    <hr class="my-4">


                    <!-- DATE & TIME -->

                    <h4 class="section-heading">
                        Date & Time
                    </h4>


                    <div class="row g-4">


                        <div class="col-md-6">

                            <label class="form-label">
                                Select Date
                            </label>

                            <input type="date" class="form-control" id="bookingDate" name="booking_date" required>
                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Select Time
                            </label>

                            <select name="booking_time" class="form-select" required>
                                <option value="">Select Time</option>
                                <option value="09:00:00">09:00 AM - 10:00 AM</option>
                                <option value="10:00:00">10:00 AM - 11:00 AM</option>
                                <option value="11:00:00">11:00 AM - 12:00 PM</option>
                                <option value="14:00:00">02:00 PM - 03:00 PM</option>
                                <option value="15:00:00">03:00 PM - 04:00 PM</option>
                                <option value="16:00:00">04:00 PM - 05:00 PM</option>
                            </select>

                        </div>


                    </div>


                    <hr class="my-4">


                    <!-- LOCATION -->

                    <h4 class="section-heading">
                        Service Location
                    </h4>


                    <div class="row g-4">


                        <div class="col-md-8">

                            <label class="form-label">
                                Address
                            </label>

                            <input type="text" class="form-control" name="address"
                                placeholder="Enter your complete address" required>
                        </div>


                        <div class="col-md-4">

                            <label class="form-label">
                                Pincode
                            </label>

                            <input type="text" class="form-control" name="pincode" id="pincode"
                                placeholder="Enter 6-digit pincode" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                                required>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                City
                            </label>

                            <input type="text" class="form-control" name="city" placeholder="Enter city" required>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                State
                            </label>

                            <input type="text" class="form-control" name="state" placeholder="Enter state" required>

                        </div>


                    </div>


                    <hr class="my-4">


                    <!-- DESCRIPTION -->

                    <h4 class="section-heading">
                        Problem Description
                    </h4>


                    <div class="mb-4">

                        <label class="form-label">
                            Describe your problem
                        </label>

                        <textarea class="form-control" name="description" placeholder="Explain what service you need..."
                            required></textarea>

                    </div>


                    <!-- IMAGE -->

                    <!-- <h4 class="section-heading">
                        Upload Image
                    </h4>


                    <div class="mb-4">

                        <label for="problemImage" class="upload-box d-block">

                            <i class="fa-solid fa-cloud-arrow-up d-block"></i>

                            <strong>
                                Upload Problem Image
                            </strong>

                            <p>
                                JPG, PNG or JPEG
                            </p>

                        </label>

                        <input type="file" id="problemImage" name="problem_image" accept="image/png,image/jpeg" hidden>

                    </div> -->


                    <!-- SUMMARY -->

                    <h4 class="section-heading">
                        Booking Summary
                    </h4>


                    <div class="summary-card">


                        <div class="summary-row">

                            <span class="summary-label">
                                Service
                            </span>

                            <span class="summary-value" id="summaryService">

                                <?php

                                echo $selected_service != ''
                                    ? htmlspecialchars($selected_service)
                                    : "Not Selected";

                                ?>

                            </span>

                        </div>


                        <div class="summary-row">

                            <span class="summary-label">
                                Provider
                            </span>

                            <span class="summary-value" id="summaryProvider">

                                Not Selected

                            </span>

                        </div>


                        <div class="summary-row">

                            <span class="summary-label">
                                Date
                            </span>

                            <span class="summary-value" id="summaryDate">

                                Not Selected

                            </span>

                        </div>


                        <div class="summary-row">

                            <span class="summary-label">
                                Time
                            </span>

                            <span class="summary-value" id="summaryTime">

                                Not Selected

                            </span>

                        </div>


                    </div>


                    <!-- BUTTONS -->

                    <div class="d-flex justify-content-end gap-3 mt-4">

                        <a href="servicec.php" class="cancel-btn">

                            Cancel

                        </a>
                        <!-- 
                        <button type="submit" name="confirm_booking" class="confirm-btn">
                            <i class="fa-solid fa-calendar-check"></i>
                            Confirm Booking
                        </button> -->
                        <button type="submit" name="confirm_booking" class="confirm-btn">
                            Confirm Booking
                        </button>

                    </div>


                </form>

            </div>

        </div>

    </div>


    <script>
        document.getElementById("category").addEventListener("change", function () {

            const categoryId = this.value;
            const serviceDropdown = document.getElementById("service");

            if (categoryId === "") {
                serviceDropdown.innerHTML =
                    '<option value="">Select Service</option>';
                return;
            }

            serviceDropdown.innerHTML =
                '<option value="">Loading services...</option>';

            fetch("get-services.php?category_id=" + categoryId)
                .then(response => response.json())
                .then(data => {

                    serviceDropdown.innerHTML =
                        '<option value="">Select Service</option>';

                    data.forEach(service => {

                        const option = document.createElement("option");

                        option.value = service.id;
                        option.textContent =
                            service.name + " - ₹" + service.price;

                        serviceDropdown.appendChild(option);
                    });
                })
                .catch(error => {

                    console.error(error);

                    serviceDropdown.innerHTML =
                        '<option value="">Unable to load services</option>';
                });
        });
    </script>
    <script>
        document.getElementById("service").addEventListener("change", function () {

            const serviceId = this.value;
            const providerDropdown = document.getElementById("provider");

            if (serviceId === "") {
                providerDropdown.innerHTML =
                    '<option value="">Select Service Provider</option>';
                return;
            }

            providerDropdown.innerHTML =
                '<option value="">Loading providers...</option>';

            fetch("get-providers.php?service_id=" + serviceId)
                .then(response => response.json())
                .then(data => {

                    providerDropdown.innerHTML =
                        '<option value="">Select Service Provider</option>';

                    data.forEach(provider => {

                        const option = document.createElement("option");

                        option.value = provider.id;

                        option.textContent =
                            provider.name +
                            " - " +
                            provider.service_type +
                            " (" +
                            provider.city +
                            ")";

                        providerDropdown.appendChild(option);
                    });
                })
                .catch(error => {

                    console.error(error);

                    providerDropdown.innerHTML =
                        '<option value="">Unable to load providers</option>';
                });
        });
    </script>
    <script>
        // Pincode: allow numbers only
        const pincode = document.getElementById("pincode");

        pincode.addEventListener("input", function () {
            this.value = this.value.replace(/[^0-9]/g, "");
        });


        // Booking date: Today to next 30 days only
        const bookingDate = document.getElementById("bookingDate");

        const today = new Date();

        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, "0");
        const day = String(today.getDate()).padStart(2, "0");

        const todayString = `${year}-${month}-${day}`;

        // Maximum date = Today + 30 days
        const maxDateObj = new Date(today);
        maxDateObj.setDate(maxDateObj.getDate() + 30);

        const maxYear = maxDateObj.getFullYear();
        const maxMonth = String(maxDateObj.getMonth() + 1).padStart(2, "0");
        const maxDay = String(maxDateObj.getDate()).padStart(2, "0");

        const maxDateString = `${maxYear}-${maxMonth}-${maxDay}`;

        bookingDate.min = todayString;
        bookingDate.max = maxDateString;
    </script>
    <script>
    // ==============================
    // BOOKING SUMMARY UPDATE
    // ==============================

    const serviceDropdown = document.getElementById("service");
    const providerDropdown = document.getElementById("provider");
    const bookingDate = document.getElementById("bookingDate");

    // Service Summary
    serviceDropdown.addEventListener("change", function () {

        const selectedOption = this.options[this.selectedIndex];

        if (this.value === "") {
            document.getElementById("summaryService").textContent = "Not Selected";
        } else {
            document.getElementById("summaryService").textContent =
                selectedOption.textContent;
        }
    });


    // Provider Summary
    providerDropdown.addEventListener("change", function () {

        const selectedOption = this.options[this.selectedIndex];

        if (this.value === "") {
            document.getElementById("summaryProvider").textContent =
                "Not Selected";
        } else {
            document.getElementById("summaryProvider").textContent =
                selectedOption.textContent;
        }
    });


    // Date Summary
    bookingDate.addEventListener("change", function () {

        if (this.value === "") {
            document.getElementById("summaryDate").textContent =
                "Not Selected";
        } else {

            const date = new Date(this.value + "T00:00:00");

            const formattedDate = date.toLocaleDateString("en-IN", {
                day: "2-digit",
                month: "short",
                year: "numeric"
            });

            document.getElementById("summaryDate").textContent =
                formattedDate;
        }
    });


    // Time Summary
    const bookingTime = document.querySelector(
        'select[name="booking_time"]'
    );

    bookingTime.addEventListener("change", function () {

        const selectedOption = this.options[this.selectedIndex];

        if (this.value === "") {
            document.getElementById("summaryTime").textContent =
                "Not Selected";
        } else {
            document.getElementById("summaryTime").textContent =
                selectedOption.textContent;
        }
    });
</script>

<script src="../asstes/js/dark-mode.js"></script>
</body>

</html>