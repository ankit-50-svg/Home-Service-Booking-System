<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

$user_id = $_SESSION['user_id'];

$success_message = "";
$error_message = "";

// ==============================
// SAVE PROFILE
// ==============================
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $emergency_phone = trim($_POST['emergency_phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $pincode = trim($_POST['pincode'] ?? '');

    $stmt = $conn->prepare("
        UPDATE users
        SET
            name = ?,
            phone = ?,
            emergency_phone = ?,
            address = ?,
            city = ?,
            pincode = ?
        WHERE id = ?
    ");

    if (
        $stmt->execute([
            $name,
            $phone,
            $emergency_phone,
            $address,
            $city,
            $pincode,
            $user_id
        ])
    ) {

        $success_message = "Profile updated successfully!";

        // Session name update
        $_SESSION['user_name'] = $name;

    } else {

        $error_message = "Failed to update profile.";
    }
}



// ==============================
// GET CURRENT USER DATA
// ==============================
$stmt = $conn->prepare("
    SELECT
        name,
        email,
        phone,
        emergency_phone,
        address,
        city,
        pincode
    FROM users
    WHERE id = ?
");



$stmt->execute([$user_id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);
$user_name = $user['name'] ?? 'Customer';
$user_email = $user['email'] ?? '';


// If user not found
if (!$user) {
    die("User not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profile - HomeService</title>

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

        /* Sidebar */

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


        /* Main */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* Topbar */

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar h4 {
            margin: 0;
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

        /* Content */

        .content {
            padding: 30px;
        }

        .page-title {
            font-weight: 700;
            margin-bottom: 7px;
        }

        .page-subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        /* Profile Card */

        .profile-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 25px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 25px;
        }

        .profile-photo {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
        }

        .profile-name {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .profile-email {
            color: #64748b;
        }

        .change-photo {
            margin-top: 10px;
            border: none;
            background: none;
            color: #2563eb;
            font-size: 13px;
            cursor: pointer;
        }

        /* Form */

        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .save-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 11px 25px;
            border-radius: 9px;
            font-weight: 600;
        }

        .save-btn:hover {
            background: #1d4ed8;
        }

        /* Password */

        .password-section {
            margin-top: 25px;
        }

        .password-btn {
            background: #0f172a;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 9px;
        }

        .password-btn:hover {
            background: #1e293b;
        }

        /* Responsive */

        @media (max-width: 768px) {

            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .logo span,
            .menu-title,
            .nav-link span {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }

            .nav-link i {
                width: auto;
            }

            .main {
                margin-left: 70px;
            }

            .content {
                padding: 20px;
            }

        }

        @media (max-width: 500px) {

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

        }
    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
    <link rel="stylesheet" href="../asstes/css/customer-mobile.css">

</head>
<script src="../asstes/js/dark-mode.js"></script>
<body>


    <!-- Sidebar -->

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

        <a href="profile.php" class="nav-link active">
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



    <!-- Main -->

    <div class="main">


        <!-- Topbar -->

        <div class="topbar">

            <h4>My Profile</h4>


            <div class="user-box">

                <span>
                    <?php echo htmlspecialchars($user_name); ?>
                </span>


                <div class="user-icon">

                    <i class="fa-solid fa-user"></i>

                </div>

            </div>

        </div>


        <!-- Content -->

        <div class="content">

            <h2 class="page-title">
                Profile
            </h2>

            <p class="page-subtitle">
                Manage your personal information and account details.
            </p>


            <!-- Profile Card -->

            <div class="profile-card">


                <div class="profile-header">

                    <div>

                        <div class="profile-photo">

                            <i class="fa-solid fa-user"></i>

                        </div>

                        <button class="change-photo">

                            <i class="fa-solid fa-camera"></i>

                            Change Photo

                        </button>

                    </div>


                    <div>

                        <div class="profile-name">

                            <?php echo htmlspecialchars($user_name); ?>

                        </div>


                        <div class="profile-email">

                            <?php echo htmlspecialchars($user_email); ?>

                        </div>

                    </div>

                </div>


                <!-- Personal Information -->

                <h5 class="section-title">

                    Personal Information

                </h5>

                <?php if ($success_message !== ""): ?>

                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i>
                        <?= htmlspecialchars($success_message) ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert">
                        </button>
                    </div>

                <?php endif; ?>


                <?php if ($error_message !== ""): ?>

                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= htmlspecialchars($error_message) ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert">
                        </button>
                    </div>

                <?php endif; ?>


                <form method="POST" action="">

                    <div class="row g-4">


                        <div class="col-md-6">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input type="text" class="form-control" name="name"
                                value="<?= htmlspecialchars($user['name'] ?? '') ?>">

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Email Address
                            </label>

                            <input type="email" class="form-control" name="email"
                                value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Phone Number
                            </label>

                            <input type="text" name="phone" class="form-control"
                                value="<?= htmlspecialchars($user['phone'] ?? '') ?>" inputmode="numeric"
                                pattern="[0-9]*" maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'')">

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Emergency Contact
                            </label>

                            <input type="text" name="emergency_phone" class="form-control"
                                value="<?= htmlspecialchars($user['emergency_phone'] ?? '') ?>" inputmode="numeric"
                                pattern="[0-9]*" maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'')">

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Address
                            </label>

                            <input type="text" class="form-control" name="address"
                                value="<?= htmlspecialchars($user['address'] ?? '') ?>">

                        </div>


                        <div class="col-md-3">

                            <label class="form-label">
                                City
                            </label>

                            <input type="text" name="city" class="form-control"
                                value="<?= htmlspecialchars($user['city'] ?? '') ?>" pattern="[A-Za-z ]+"
                                oninput="this.value=this.value.replace(/[^A-Za-z ]/g,'')" placeholder="Enter city">

                        </div>


                        <div class="col-md-3">

                            <label class="form-label">
                                Pincode
                            </label>

                            <input type="text" name="pincode" class="form-control"
                                value="<?= htmlspecialchars($user['pincode'] ?? '') ?>" inputmode="numeric"
                                pattern="[0-9]*" maxlength="6" oninput="this.value=this.value.replace(/[^0-9]/g,'')">

                        </div>


                    </div>


                    <div class="mt-4">

                        <button type="submit" class="save-btn">
                            <i class="fas fa-save"></i>
                            Save Changes
                        </button>

                    </div>

                </form>


                <!-- Password -->

                <div class="password-section">

                    <h5 class="section-title">

                        Security

                    </h5>


                    <p class="text-muted">

                        Change your account password regularly
                        to keep your account secure.

                    </p>


                    <button class="password-btn" data-bs-toggle="modal" data-bs-target="#passwordModal">

                        <i class="fa-solid fa-lock"></i>

                        Change Password

                    </button>

                </div>

            </div>

        </div>

    </div>


    <!-- Change Password Modal -->

    <div class="modal fade" id="passwordModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Change Password
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>


                <div class="modal-body">

                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <?= htmlspecialchars($success_message) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <?= htmlspecialchars($error_message) ?>
                        </div>
                    <?php endif; ?>
                    <form>


                        <div class="mb-3">

                            <label class="form-label">
                                Current Password
                            </label>

                            <input type="password" class="form-control" placeholder="Current password">

                        </div>


                        <div class="mb-3">

                            <label class="form-label">
                                New Password
                            </label>

                            <input type="password" class="form-control" placeholder="New password">

                        </div>


                        <div class="mb-3">

                            <label class="form-label">
                                Confirm Password
                            </label>

                            <input type="password" class="form-control" placeholder="Confirm password">

                        </div>


                        <button type="button" class="save-btn w-100">

                            Update Password

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>
```