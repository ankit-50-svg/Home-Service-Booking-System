<?php
require_once __DIR__ . "/includes/admin-auth.php";
require_once __DIR__ . "/../includes/db.php";

$message = "";
$messageType = "";

/* =========================
   DELETE SERVICE
========================= */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    try {
        $check = $conn->prepare(
            "SELECT COUNT(*) FROM bookings WHERE service_id = :id"
        );
        $check->execute([':id' => $id]);
        $bookingCount = $check->fetchColumn();

        if ($bookingCount > 0) {
            $message = "This service cannot be deleted because booking records exist.";
            $messageType = "error";
        } else {
            $stmt = $conn->prepare(
                "DELETE FROM services WHERE id = :id"
            );
            $stmt->execute([':id' => $id]);

            $message = "Service deleted successfully.";
            $messageType = "success";
        }

    } catch (PDOException $e) {
        $message = "Error deleting service.";
        $messageType = "error";
    }
}


/* =========================
   ADD / UPDATE SERVICE
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? "");
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? "");
    $price = (float) ($_POST['price'] ?? 0);

    if ($name === "" || $category_id <= 0) {

        $message = "Service name and category are required.";
        $messageType = "error";

    } elseif ($price < 0) {

        $message = "Price cannot be negative.";
        $messageType = "error";

    } else {

        try {

            /* UPDATE */
            if (isset($_POST['update_service'])) {

                $id = (int) $_POST['id'];

                $stmt = $conn->prepare("
                    UPDATE services
                    SET category_id = :category_id,
                        name = :name,
                        description = :description,
                        price = :price
                    WHERE id = :id
                ");

                $stmt->execute([
                    ':category_id' => $category_id,
                    ':name' => $name,
                    ':description' => $description,
                    ':price' => $price,
                    ':id' => $id
                ]);

                $message = "Service updated successfully.";
                $messageType = "success";

            }

            /* ADD */ else {

                $stmt = $conn->prepare("
                    INSERT INTO services
                    (category_id, name, description, price)
                    VALUES
                    (:category_id, :name, :description, :price)
                ");

                $stmt->execute([
                    ':category_id' => $category_id,
                    ':name' => $name,
                    ':description' => $description,
                    ':price' => $price
                ]);

                $message = "Service added successfully.";
                $messageType = "success";
            }

        } catch (PDOException $e) {

            $message = "Database error.";
            $messageType = "error";
        }
    }
}


/* =========================
   EDIT SERVICE
========================= */

$editService = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT * FROM services WHERE id = :id"
    );

    $stmt->execute([':id' => $id]);

    $editService = $stmt->fetch(PDO::FETCH_ASSOC);
}


/* =========================
   GET CATEGORIES
========================= */

$categoryStmt = $conn->query("
    SELECT id, name
    FROM categories
    ORDER BY id ASC
");

$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================
   GET SERVICES
========================= */

$stmt = $conn->query("
    SELECT
        s.*,
        c.name AS category_name
    FROM services s
    INNER JOIN categories c
        ON s.category_id = c.id
    ORDER BY s.id ASC
");

$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Services | Home Service</title>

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

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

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

        /* MAIN */

        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        .header {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }

        .header h2 {
            font-size: 20px;
        }

        .admin {
            color: #475569;
        }

        .content {
            padding: 30px;
        }

        /* MESSAGE */

        .message {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        /* CARD */

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }

        .card h3 {
            margin-bottom: 20px;
        }

        /* FORM */

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #334155;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            outline: none;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #2563eb;
        }

        /* BUTTONS */

        .btn {
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        .btn-cancel {
            background: #64748b;
            color: white;
        }

        /* TABLE */

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #f1f5f9;
            color: #334155;
        }

        tr:hover {
            background: #f8fafc;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .price {
            font-weight: bold;
            color: #16a34a;
        }

        /* RESPONSIVE */

        @media(max-width: 800px) {

            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                width: calc(100% - 200px);
            }

            .content {
                padding: 20px;
            }
        }

        /* chatbot */
        .chatbot-btn {
            position: fixed;
            right: 25px;
            bottom: 25px;

            width: 60px;
            height: 60px;

            border: none;
            border-radius: 50%;

            background: #2563eb;
            color: white;

            font-size: 25px;

            cursor: pointer;

            z-index: 999999;
        }
    </style>
    <link rel="stylesheet" href="../asstes/css/mobile.css">
    <link rel="stylesheet" href="../asstes/css/admin-mobile.css">

</head>
<!-- CHATBOT BUTTON -->
<button class="chatbot-btn" onclick="openChatbot()">
    🤖
</button>
<?php include "chatbot.php"; ?>
<body>

    <div class="layout">

        <!-- SIDEBAR -->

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

                <a href="dashboard.php">
                    ▦ &nbsp; Dashboard
                </a>

                <a href="users.php" ">
                    👥 &nbsp; Users
                </a>

                <a href="providers.php">
                    🛠️ &nbsp; Providers
                </a>

                <a href="bookings.php">
                    ▣ &nbsp; Bookings
                </a>

                <a href="services.php" class="active">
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


        <!-- MAIN -->

        <main class="main">

            <header class="header">

                <h2>Manage Services</h2>

                <div class="admin">
                    Admin
                </div>

            </header>


            <section class="content">


                <?php if ($message): ?>

                    <div class="message <?= $messageType ?>">
                        <?= htmlspecialchars($message) ?>
                    </div>

                <?php endif; ?>


                <!-- ADD / EDIT FORM -->

                <div class="card">

                    <h3>
                        <?= $editService
                            ? "Edit Service"
                            : "Add New Service"
                            ?>
                    </h3>

                    <form method="POST">

                        <?php if ($editService): ?>

                            <input type="hidden" name="id" value="<?= $editService['id'] ?>">

                        <?php endif; ?>


                        <div class="form-group">

                            <label>Category</label>

                            <select name="category_id" required>

                                <option value="">Select Category</option>

                                <?php foreach ($categories as $category): ?>

                                    <option value="<?= $category['id'] ?>" <?= (
                                          $editService &&
                                          $editService['category_id'] == $category['id']
                                      ) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['name']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="form-group">

                            <label>Service Name</label>

                            <input type="text" name="name" placeholder="Enter service name" value="<?= htmlspecialchars(
                                $editService['name'] ?? ''
                            ) ?>" required>

                        </div>


                        <div class="form-group">

                            <label>Description</label>

                            <textarea name="description" placeholder="Enter service description"><?= htmlspecialchars(
                                $editService['description'] ?? ''
                            ) ?></textarea>

                        </div>


                        <div class="form-group">

                            <label>Price (₹)</label>

                            <input type="number" name="price" min="0" step="0.01" placeholder="Enter service price"
                                value="<?= htmlspecialchars(
                                    $editService['price'] ?? ''
                                ) ?>" required>

                        </div>


                        <?php if ($editService): ?>

                            <button type="submit" name="update_service" class="btn btn-primary">
                                Update Service
                            </button>

                            <a href="services.php" class="btn btn-cancel">
                                Cancel
                            </a>

                        <?php else: ?>

                            <button type="submit" class="btn btn-primary">
                                + Add Service
                            </button>

                        <?php endif; ?>

                    </form>

                </div>


                <!-- SERVICES TABLE -->

                <div class="card">

                    <h3>All Services</h3>

                    <div class="table-container">

                        <table>

                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>Category</th>
                                    <th>Service Name</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php if (count($services) > 0): ?>

                                    <?php foreach ($services as $service): ?>

                                        <tr>

                                            <td>
                                                <?= $service['id'] ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $service['category_name']
                                                ) ?>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?= htmlspecialchars(
                                                        $service['name']
                                                    ) ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $service['description'] ?? ''
                                                ) ?>
                                            </td>

                                            <td class="price">
                                                ₹
                                                <?= number_format(
                                                    $service['price'],
                                                    2
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $service['created_at']
                                                ) ?>
                                            </td>

                                            <td>

                                                <div class="actions">

                                                    <a href="services.php?edit=<?= $service['id'] ?>" class="btn btn-edit">
                                                        Edit
                                                    </a>

                                                    <a href="services.php?delete=<?= $service['id'] ?>" class="btn btn-delete"
                                                        onclick="return confirm('Are you sure you want to delete this service?');">
                                                        Delete
                                                    </a>

                                                </div>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>

                                        <td colspan="7">
                                            No services found.
                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>