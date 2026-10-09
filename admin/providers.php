<?php
require_once "includes/admin-auth.php";
require_once "../includes/db.php";

$message = "";
$messageType = "";

/* =========================================================
   SUCCESS MESSAGE AFTER ADD
========================================================= */
if (isset($_GET["added"]) && $_GET["added"] == "1") {
    $message = "Provider added successfully!";
    $messageType = "success";
}


/* =========================================================
   ADD PROVIDER
========================================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_provider"])) {

    $name        = trim($_POST["name"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $phone       = trim($_POST["phone"] ?? "");
    $password    = $_POST["password"] ?? "";
    $serviceId   = (int)($_POST["service_id"] ?? 0);
    $address     = trim($_POST["address"] ?? "");
    $city        = trim($_POST["city"] ?? "");
    $status      = $_POST["status"] ?? "active";

    /* ---------- Validation ---------- */

    /* ---------- Validation ---------- */

if ($name === "" || $email === "" || $password === "" || $serviceId <= 0) {

    $message = "Please fill all required fields.";
    $messageType = "error";

} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $message = "Please enter a valid email address.";
    $messageType = "error";

} elseif ($phone !== "" && !preg_match('/^[0-9]+$/', $phone)) {

    $message = "Phone number must contain numbers only.";
    $messageType = "error";

} elseif ($city !== "" && !preg_match('/^[A-Za-z ]+$/', $city)) {

    $message = "City must contain text only.";
    $messageType = "error";

} elseif (!in_array($status, ["active", "inactive"])) {

    $message = "Invalid provider status.";
    $messageType = "error";

} else {

        try {

            /* ---------- Check Duplicate Email ---------- */

            $checkEmail = $conn->prepare("
                SELECT id 
                FROM providers 
                WHERE email = :email 
                LIMIT 1
            ");

            $checkEmail->execute([
                ":email" => $email
            ]);

            if ($checkEmail->fetch()) {

                $message = "A provider with this email already exists.";
                $messageType = "error";

            } else {

                /* ---------- Get Selected Service ---------- */

                $serviceStmt = $conn->prepare("
                    SELECT id, name
                    FROM services
                    WHERE id = :id
                    LIMIT 1
                ");

                $serviceStmt->execute([
                    ":id" => $serviceId
                ]);

                $service = $serviceStmt->fetch(PDO::FETCH_ASSOC);

                if (!$service) {

                    $message = "Selected service does not exist.";
                    $messageType = "error";

                } else {

                    /*
                     * provider_id is NOT AUTO_INCREMENT
                     * So we generate the next provider_id manually.
                     */
                    $providerIdStmt = $conn->query("
                        SELECT COALESCE(MAX(provider_id), 0) + 1 AS next_provider_id
                        FROM providers
                    ");

                    $providerIdData = $providerIdStmt->fetch(PDO::FETCH_ASSOC);

                    $providerId = (int)$providerIdData["next_provider_id"];

                    /* ---------- Hash Password ---------- */

                    $hashedPassword = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    /* ---------- Insert Provider ---------- */

                    $insert = $conn->prepare("
                        INSERT INTO providers
                        (
                            name,
                            email,
                            phone,
                            password,
                            service_type,
                            service_id,
                            address,
                            city,
                            status,
                            provider_id
                        )
                        VALUES
                        (
                            :name,
                            :email,
                            :phone,
                            :password,
                            :service_type,
                            :service_id,
                            :address,
                            :city,
                            :status,
                            :provider_id
                        )
                    ");

                    $insert->execute([
                        ":name"        => $name,
                        ":email"       => $email,
                        ":phone"       => $phone,
                        ":password"    => $hashedPassword,
                        ":service_type" => $service["name"],
                        ":service_id"   => $serviceId,
                        ":address"     => $address,
                        ":city"        => $city,
                        ":status"      => $status,
                        ":provider_id" => $providerId
                    ]);

                    /*
                     * Redirect prevents duplicate form submission
                     */
                    header("Location: providers.php?added=1");
                    exit;
                }
            }

        } catch (PDOException $e) {

            $message = "Database error: " . $e->getMessage();
            $messageType = "error";
        }
    }
}


/* =========================================================
   DELETE PROVIDER
========================================================= */

if (isset($_GET["delete"])) {

    $id = (int)$_GET["delete"];

    if ($id > 0) {

        try {

            $stmt = $conn->prepare("
                DELETE FROM providers
                WHERE id = :id
            ");

            $stmt->execute([
                ":id" => $id
            ]);

            $message = "Provider deleted successfully.";
            $messageType = "success";

        } catch (PDOException $e) {

            $message = "Unable to delete provider.";
            $messageType = "error";
        }
    }
}


/* =========================================================
   UPDATE PROVIDER
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_provider"])) {

    $id          = (int)($_POST["id"] ?? 0);
    $name        = trim($_POST["name"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $phone       = trim($_POST["phone"] ?? "");
    $serviceType = trim($_POST["service_type"] ?? "");
    $address     = trim($_POST["address"] ?? "");
    $city        = trim($_POST["city"] ?? "");
    $status      = $_POST["status"] ?? "active";

    if ($id <= 0 || $name === "" || $email === "") {

        $message = "Name and email are required.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } else {

        try {

            /* Check duplicate email except current provider */

            $checkEmail = $conn->prepare("
                SELECT id
                FROM providers
                WHERE email = :email
                AND id != :id
                LIMIT 1
            ");

            $checkEmail->execute([
                ":email" => $email,
                ":id"    => $id
            ]);

            if ($checkEmail->fetch()) {

                $message = "Another provider already uses this email.";
                $messageType = "error";

            } else {

                $update = $conn->prepare("
                    UPDATE providers
                    SET
                        name = :name,
                        email = :email,
                        phone = :phone,
                        service_type = :service_type,
                        address = :address,
                        city = :city,
                        status = :status
                    WHERE id = :id
                ");

                $update->execute([
                    ":name"         => $name,
                    ":email"        => $email,
                    ":phone"        => $phone,
                    ":service_type" => $serviceType,
                    ":address"      => $address,
                    ":city"         => $city,
                    ":status"       => $status,
                    ":id"           => $id
                ]);

                $message = "Provider updated successfully.";
                $messageType = "success";
            }

        } catch (PDOException $e) {

            $message = "Database error: " . $e->getMessage();
            $messageType = "error";
        }
    }
}


/* =========================================================
   GET ALL SERVICES
========================================================= */

$services = [];

try {

    $serviceList = $conn->query("
        SELECT id, name
        FROM services
        ORDER BY name ASC
    ");

    $services = $serviceList->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $services = [];
}


/* =========================================================
   GET ALL PROVIDERS
========================================================= */

$providers = [];

try {

    $stmt = $conn->query("
        SELECT
            id,
            provider_id,
            name,
            email,
            phone,
            service_type,
            service_id,
            address,
            city,
            status,
            created_at
        FROM providers
        ORDER BY id ASC
    ");

    $providers = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $providers = [];
}


/* =========================================================
   GET PROVIDER FOR EDIT
========================================================= */

$editProvider = null;

if (isset($_GET["edit"])) {

    $editId = (int)$_GET["edit"];

    if ($editId > 0) {

        $stmt = $conn->prepare("
            SELECT *
            FROM providers
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute([
            ":id" => $editId
        ]);

        $editProvider = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Providers - Admin</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f8fafc;
            color: #0f172a;
        }
        
.sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 225px;
            height: 100vh;
            background: #0f172a;
            color: white;
            display: flex;
            flex-direction: column;
        }

        .logo-area {
            height: 70px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #1e293b;
        }

        .logo {
            width: 36px;
            height: 36px;
            background: #2563eb;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .logo-text strong {
            display: block;
            font-size: 14px;
        }

        .logo-text small {
            color: #94a3b8;
            font-size: 10px;
        }


        .menu-title {
            color: #64748b;
            font-size: 10px;
            font-weight: bold;
            margin: 20px 16px 8px;
            letter-spacing: 1px;
        }

        .menu {
            padding: 0 6px;
        }

        .menu a {
            display: block;
            padding: 11px 14px;
            margin-bottom: 3px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
        }

        .menu a:hover {
            background: #1e293b;
            color: white;
        }

        .menu a.active {
            background: #2563eb;
            color: white;
        }


        .admin-bottom {
            margin-top: auto;
            padding: 16px;
            border-top: 1px solid #1e293b;
        }

        .admin-circle {
            width: 34px;
            height: 34px;
            background: #2563eb;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 8px;
        }

        .admin-info {
            display: inline-block;
            vertical-align: middle;
        }

        .admin-info strong {
            font-size: 12px;
        }

        .admin-info small {
            display: block;
            color: #94a3b8;
            font-size: 9px;
        }

        .logout {
            display: block;
            margin-top: 18px;
            text-align: center;
            color: #fca5a5;
            text-decoration: none;
            font-size: 12px;
        }

        .main {
            margin-left: 240px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .topbar h2 {
            font-size: 22px;
        }

        .admin-name {
            font-size: 14px;
            color: #475569;
        }

        .content {
            padding: 30px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 26px;
        }

        .page-header p {
            color: #64748b;
            margin-top: 5px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .add-btn {
            background: #2563eb;
            color: white;
        }

        .add-btn:hover {
            background: #1d4ed8;
        }

        .edit-btn {
            background: #f59e0b;
            color: white;
        }

        .delete-btn {
            background: #ef4444;
            color: white;
        }

        .cancel-btn {
            background: #64748b;
            color: white;
        }

        .save-btn {
            background: #2563eb;
            color: white;
        }

        .message {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .message.success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .message.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-header h3 {
            font-size: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            font-size: 13px;
            text-align: left;
            padding: 13px;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status.active {
            background: #dcfce7;
            color: #166534;
        }

        .status.inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .actions .btn {
            padding: 7px 11px;
            font-size: 12px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 7px;
            color: #334155;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .form-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }

        .required {
            color: #ef4444;
        }

        .no-data {
            text-align: center;
            color: #64748b;
            padding: 30px;
        }

        @media (max-width: 900px) {

            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 700px) {

            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 15px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

        }

    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
    <link rel="stylesheet" href="../asstes/css/admin-mobile.css">

</head>

<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->


        <aside class="sidebar">

            <div class="logo-area">

                <div class="logo">
                    HS
                </div>

                <div class="logo-text">

                    <strong>Home Service</strong>

                    <small>Admin Panel</small>

                </div>

            </div>


            <div class="menu-title">
                MAIN MENU
            </div>


            <nav class="menu">

                <a href="dashboard.php" >
                    ▦ &nbsp; Dashboard
                </a>

                <a href="users.php" ">
                    👥 &nbsp; Users
                </a>

                <a href=" providers.php" class="active">
                    🛠️ &nbsp; Providers
                </a>

                <a href="bookings.php">
                    ▣ &nbsp; Bookings
                </a>

                <a href="services.php">
                    🔧 &nbsp; Services
                </a>

                <a href="categories.php">
                    ◈ &nbsp; Categories
                </a>

            </nav>


            <div class="menu-title">
                MANAGEMENT
            </div>


            <nav class="menu">

                <a href="payments.php">
                    ₹ &nbsp; Payments
                </a>

                <a href="reviews.php">
                    ★ &nbsp; Reviews
                </a>

                <a href="reports.php">
                    ▤ &nbsp; Reports
                </a>

                <a href="login-activity.php">
                    ◷ &nbsp; Login Activity
                </a>
                <a href="notifications.php">
                    ◷ &nbsp; notifications
                </a>

                <a href="ai-logs.php">
                    🤖 &nbsp; AI Logs</a>


            </nav>


            <div class="menu-title">
                SYSTEM
            </div>


            <nav class="menu">

                <a href="settings.php">
                    ⚙ &nbsp; Settings
                </a>

            </nav>


            <div class="admin-bottom">

                <span class="admin-circle">
                    A
                </span>

                <span class="admin-info">

                    <strong>
                        <?= htmlspecialchars($_SESSION["admin_name"] ?? "Admin") ?>
                    </strong>

                    <small>
                        <?= htmlspecialchars($_SESSION["admin_email"] ?? "") ?>
                    </small>

                </span>


                <a href="logout.php" class="logout">
                    Logout
                </a>

            </div>

        </aside>

<!-- =====================================================
     MAIN
===================================================== -->

<div class="main">


    <!-- TOPBAR -->

    <div class="topbar">

        <h2>Manage Providers</h2>

        <div class="admin-name">
            Admin Panel
        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">


        <!-- PAGE HEADER -->

        <div class="page-header">

            <div>

                <h1>Providers</h1>

                <p>
                    Manage registered service providers
                </p>

            </div>


            <a
                href="providers.php?add=1"
                class="btn add-btn"
            >
                + Add Provider
            </a>

        </div>


        <!-- MESSAGE -->

        <?php if ($message !== ""): ?>

            <div class="message <?= htmlspecialchars($messageType) ?>">

                <?= htmlspecialchars($message) ?>

            </div>

        <?php endif; ?>


        <!-- =================================================
             ADD PROVIDER FORM
        ================================================== -->

        <?php if (isset($_GET["add"])): ?>

            <div class="card">

                <div class="card-header">

                    <h3>Add New Provider</h3>

                </div>


                <?php if (empty($services)): ?>

                    <div class="message error">
                        No services found. Please create a service first from the Services section.
                    </div>

                <?php endif; ?>


                <form method="POST" action="providers.php">

                    <div class="form-grid">


                        <!-- NAME -->

                        <div class="form-group">

                            <label>
                                Provider Name
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                placeholder="Enter provider name"
                                required
                            >

                        </div>


                        <!-- EMAIL -->

                        <div class="form-group">

                            <label>
                                Email
                                <span class="required">*</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                placeholder="provider@example.com"
                                required
                            >

                        </div>


                        <!-- PHONE -->

                        <div class="form-group">

    <label>
        Phone
    </label>

    <input
        type="text"
        name="phone"
        placeholder="Enter phone number"
        maxlength="15"
        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
    >

</div>


                        <!-- PASSWORD -->

                        <div class="form-group">

                            <label>
                                Password
                                <span class="required">*</span>
                            </label>

                            <input
                                type="password"
                                name="password"
                                placeholder="Enter provider password"
                                required
                            >

                        </div>


                        <!-- SERVICE -->

                        <div class="form-group">

                            <label>
                                Service
                                <span class="required">*</span>
                            </label>

                            <select
                                name="service_id"
                                required
                            >

                                <option value="">
                                    -- Select Service --
                                </option>

                                <?php foreach ($services as $service): ?>

                                    <option
                                        value="<?= (int)$service["id"] ?>"
                                    >
                                        <?= htmlspecialchars($service["name"]) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- CITY -->

                        <div class="form-group">

    <label>
        City
    </label>

    <input
        type="text"
        name="city"
        placeholder="Enter city"
        oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '')"
    >

</div>


                        <!-- ADDRESS -->

                        <div class="form-group full">

                            <label>
                                Address
                            </label>

                            <textarea
                                name="address"
                                placeholder="Enter provider address"
                            ></textarea>

                        </div>


                        <!-- STATUS -->

                        <div class="form-group">

                            <label>
                                Status
                            </label>

                            <select name="status">

                                <option value="active">
                                    Active
                                </option>

                                <option value="inactive">
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>


                    <!-- FORM ACTIONS -->

                    <div class="form-actions">

                        <button
                            type="submit"
                            name="add_provider"
                            class="btn save-btn"
                            <?= empty($services) ? "disabled" : "" ?>
                        >
                            Add Provider
                        </button>

                        <a
                            href="providers.php"
                            class="btn cancel-btn"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        <?php endif; ?>


        <!-- =================================================
             EDIT PROVIDER FORM
        ================================================== -->

        <?php if ($editProvider): ?>

            <div class="card">

                <div class="card-header">

                    <h3>Edit Provider</h3>

                </div>


                <form method="POST" action="providers.php">

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int)$editProvider["id"] ?>"
                    >


                    <div class="form-grid">


                        <!-- NAME -->

                        <div class="form-group">

                            <label>
                                Provider Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="<?= htmlspecialchars($editProvider["name"] ?? "") ?>"
                                required
                            >

                        </div>


                        <!-- EMAIL -->

                        <div class="form-group">

                            <label>
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="<?= htmlspecialchars($editProvider["email"] ?? "") ?>"
                                required
                            >

                        </div>


                        <!-- PHONE -->

                        <div class="form-group">

    <label>
        Phone
    </label>

    <input
    type="text"
    name="phone"
    value="<?= htmlspecialchars($editProvider["phone"] ?? "") ?>"
    maxlength="15"
    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
>

</div>


                        <!-- SERVICE TYPE -->

                        <div class="form-group">

                            <label>
                                Service
                            </label>

                            <input
                                type="text"
                                name="service_type"
                                value="<?= htmlspecialchars($editProvider["service_type"] ?? "") ?>"
                            >

                        </div>


                        <!-- CITY -->

                        <div class="form-group">

                            <label>
                                City
                            </label>

                            <input
    type="text"
    name="city"
    value="<?= htmlspecialchars($editProvider["city"] ?? "") ?>"
    oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '')"
>

                        </div>


                        <!-- STATUS -->

                        <div class="form-group">

                            <label>
                                Status
                            </label>

                            <select name="status">

                                <option
                                    value="active"
                                    <?= (($editProvider["status"] ?? "") === "active") ? "selected" : "" ?>
                                >
                                    Active
                                </option>

                                <option
                                    value="inactive"
                                    <?= (($editProvider["status"] ?? "") === "inactive") ? "selected" : "" ?>
                                >
                                    Inactive
                                </option>

                            </select>

                        </div>


                        <!-- ADDRESS -->

                        <div class="form-group full">

                            <label>
                                Address
                            </label>

                            <textarea name="address"><?= htmlspecialchars($editProvider["address"] ?? "") ?></textarea>

                        </div>

                    </div>


                    <div class="form-actions">

                        <button
                            type="submit"
                            name="update_provider"
                            class="btn save-btn"
                        >
                            Update Provider
                        </button>

                        <a
                            href="providers.php"
                            class="btn cancel-btn"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        <?php endif; ?>


        <!-- =================================================
             PROVIDERS TABLE
        ================================================== -->

        <div class="card">

            <div class="card-header">

                <h3>Registered Providers</h3>

                <span>
                    <?= count($providers) ?> Providers
                </span>

            </div>


            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Provider ID</th>

                            <th>Name</th>

                            <th>Email</th>

                            <th>Phone</th>

                            <th>Service</th>

                            <th>City</th>

                            <th>Status</th>

                            <th>Registered</th>

                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php if (empty($providers)): ?>

                        <tr>

                            <td
                                colspan="10"
                                class="no-data"
                            >
                                No providers found.
                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($providers as $provider): ?>

                            <tr>

                                <td>
                                    <?= (int)$provider["id"] ?>
                                </td>

                                <td>
                                    <?= (int)$provider["provider_id"] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($provider["name"] ?? "") ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($provider["email"] ?? "") ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($provider["phone"] ?? "-") ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($provider["service_type"] ?? "-") ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($provider["city"] ?? "-") ?>
                                </td>

                                <td>

                                    <?php
                                    $providerStatus = strtolower(
                                        $provider["status"] ?? "active"
                                    );
                                    ?>

                                    <span
                                        class="status <?= htmlspecialchars($providerStatus) ?>"
                                    >
                                        <?= ucfirst(htmlspecialchars($providerStatus)) ?>
                                    </span>

                                </td>

                                <td>
                                    <?= htmlspecialchars($provider["created_at"] ?? "-") ?>
                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="providers.php?edit=<?= (int)$provider["id"] ?>"
                                            class="btn edit-btn"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            href="providers.php?delete=<?= (int)$provider["id"] ?>"
                                            class="btn delete-btn"
                                            onclick="return confirm('Are you sure you want to delete this provider?');"
                                        >
                                            Delete
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>


    </div>

</div>


</body>

</html>