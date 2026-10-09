<?php

session_start();

require_once "../includes/db.php";

header("Content-Type: application/json");

// ADMIN SECURITY
if (!isset($_SESSION["admin_id"])) {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Unauthorized. Admin login required."
    ]);

    exit;
}

/* =====================================================
   REQUEST METHOD
===================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);

    exit;
}


/* =====================================================
   GET JSON DATA
===================================================== */

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$question = trim($data["question"] ?? "");


if ($question === "") {

    echo json_encode([
        "success" => false,
        "message" => "Please enter a question."
    ]);

    exit;
}


$q = strtolower($question);

$response = "";

/* =====================================================
   CANCEL BOOKING CONFIRMATION
===================================================== */

if (
    isset($_SESSION['cancel_booking_id']) &&
    in_array($q, ['yes', 'y', 'confirm'])
) {

    $bookingId = (int)$_SESSION['cancel_booking_id'];

    $stmt = $conn->prepare("
        SELECT id, status
        FROM bookings
        WHERE id = ?
    ");

    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {

        $response = "❌ Booking #$bookingId not found.";

    } elseif (strtolower($booking['status']) === 'cancelled') {

        $response = "⚠️ Booking #$bookingId is already cancelled.";

    } else {

        $stmt = $conn->prepare("
            UPDATE bookings
            SET status = 'Cancelled'
            WHERE id = ?
        ");

        $stmt->execute([$bookingId]);

        $response =
            "✅ Booking #$bookingId cancelled successfully.\n\n" .
            "Previous Status: {$booking['status']}\n" .
            "New Status: Cancelled";
    }

    unset($_SESSION['cancel_booking_id']);
}

elseif (
    isset($_SESSION['cancel_booking_id']) &&
    in_array($q, ['no', 'n', 'cancel'])
) {

    unset($_SESSION['cancel_booking_id']);

    $response =
        "❌ Cancellation cancelled.\n\n" .
        "The booking has not been cancelled.";
}


/* =====================================================
   TOTAL USERS
===================================================== */

if (
    strpos($q, "total user") !== false ||
    strpos($q, "users kitne") !== false ||
    strpos($q, "user kitne") !== false
) {

    $stmt = $conn->query(
        "SELECT COUNT(*) FROM users"
    );

    $count = $stmt->fetchColumn();

    $response =
        "There are currently $count registered users.";
}


/* =====================================================
   DELETE USER - REQUEST
===================================================== */

elseif (
    preg_match('/delete\s+user\s+#?\s*(\d+)/i', $question, $match)
) {

    $userId = (int)$match[1];

    // Check user
    $stmt = $conn->prepare("
        SELECT id, name, email
        FROM users
        WHERE id = ?
    ");

    $stmt->execute([$userId]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {

        $response = "User #$userId was not found.";

    } else {

        // Check bookings
        $stmt = $conn->prepare("
            SELECT COUNT(*)
            FROM bookings
            WHERE user_id = ?
        ");

        $stmt->execute([$userId]);

        $bookingCount = $stmt->fetchColumn();


        if ($bookingCount > 0) {

            // Store delete request
            $_SESSION["delete_user_id"] = $userId;
            $_SESSION["delete_user_with_bookings"] = true;

            $response =
                "⚠️ User has bookings.\n\n" .
                "User #{$user['id']}\n" .
                "Name: {$user['name']}\n" .
                "Email: {$user['email']}\n\n" .
                "Bookings: $bookingCount\n\n" .
                "If you continue, the following will be deleted:\n" .
                "• User\n" .
                "• Related bookings\n" .
                "• Related payments\n" .
                "• Related reviews\n\n" .
                "Are you sure?\n" .
                "Reply YES to confirm or NO to cancel.";

        } else {

            $_SESSION["delete_user_id"] = $userId;
            $_SESSION["delete_user_with_bookings"] = false;

            $response =
                "⚠️ Delete confirmation required.\n\n" .
                "User #{$user['id']}\n" .
                "Name: {$user['name']}\n" .
                "Email: {$user['email']}\n\n" .
                "This user has no bookings.\n\n" .
                "Reply YES to confirm or NO to cancel.";
        }
    }
}

/* =====================================================
   DELETE USER - CONFIRM YES
===================================================== */

elseif (
    preg_match('/^\s*yes\s*$/i', $question)
) {

    if (!isset($_SESSION["delete_user_id"])) {

        $response =
            "There is no pending delete request.";

    } else {

        $userId =
            (int)$_SESSION["delete_user_id"];


        // Check user again
        $stmt = $conn->prepare("
            SELECT id, name, email
            FROM users
            WHERE id = ?
        ");

        $stmt->execute([$userId]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);


        if (!$user) {

            unset($_SESSION["delete_user_id"]);

            $response =
                "User #$userId was not found.";

        } else {

            // Check bookings again
            $stmt = $conn->prepare("
                SELECT COUNT(*)
                FROM bookings
                WHERE user_id = ?
            ");

            $stmt->execute([$userId]);

            $bookingCount =
                $stmt->fetchColumn();


            if ($bookingCount > 0) {

                unset($_SESSION["delete_user_id"]);

                $response =
                    "User cannot be deleted because this user has " .
                    "$bookingCount booking(s).";

            } else {

                // Delete user
                $stmt = $conn->prepare("
                    DELETE FROM users
                    WHERE id = ?
                ");

                $stmt->execute([$userId]);


                unset($_SESSION["delete_user_id"]);


                $response =
                    "✅ User deleted successfully.\n\n" .
                    "User ID: #{$user['id']}\n" .
                    "Name: {$user['name']}\n" .
                    "Email: {$user['email']}";
            }
        }
    }
}


/* =====================================================
   DELETE USER - CANCEL NO
===================================================== */

elseif (
    preg_match('/^\s*no\s*$/i', $question)
) {

    if (isset($_SESSION["delete_user_id"])) {

        unset($_SESSION["delete_user_id"]);


        $response =
            "❌ Delete request cancelled.\n\n" .
            "The user has not been deleted.";

    } else {

        $response =
            "There is no pending delete request.";
    }
}

/* =====================================================
   SEARCH USER
===================================================== */

elseif (
    preg_match('/(?:find|search)\s+user\s+(.+)/i', $question, $match)
) {

    $search = trim($match[1]);

    $stmt = $conn->prepare("
        SELECT id, name, email, phone, city
        FROM users
        WHERE name LIKE ?
           OR email LIKE ?
           OR phone LIKE ?
        ORDER BY id ASC
        LIMIT 10
    ");

    $likeSearch = "%$search%";

    $stmt->execute([
        $likeSearch,
        $likeSearch,
        $likeSearch
    ]);

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$users) {

        $response = "❌ No user found matching: $search";

    } else {

        $response = "👤 User search results:\n\n";

        foreach ($users as $user) {

            $response .=
                "User #{$user['id']}\n" .
                "Name: {$user['name']}\n" .
                "Email: {$user['email']}\n" .
                "Phone: " . ($user['phone'] ?: "Not available") . "\n" .
                "City: " . ($user['city'] ?: "Not available") . "\n\n";
        }
    }
}

/* =====================================================
   USER DETAILS
===================================================== */

elseif (
    strpos($q, "user details") !== false ||
    strpos($q, "users details") !== false ||
    strpos($q, "show users") !== false ||
    strpos($q, "list users") !== false
) {

    $stmt = $conn->query("
        SELECT
            id,
            name,
            email,
            phone,
            city
        FROM users
        ORDER BY id ASC
        LIMIT 10
    ");

    $users =
        $stmt->fetchAll(PDO::FETCH_ASSOC);


    if (!$users) {

        $response =
            "No users found.";

    } else {

        $response =
            "Here are the users:\n\n";


        foreach ($users as $user) {

            $response .=
                "User #{$user['id']} - {$user['name']}\n" .
                "Email: {$user['email']}\n" .
                "Phone: " .
                ($user['phone'] ?: "Not available") .
                "\n" .
                "City: " .
                ($user['city'] ?: "Not available") .
                "\n\n";
        }
    }
}


/* =====================================================
   TOTAL PROVIDERS
===================================================== */

elseif (
    strpos($q, "total provider") !== false ||
    strpos($q, "providers kitne") !== false ||
    strpos($q, "provider kitne") !== false
) {

    $stmt = $conn->query(
        "SELECT COUNT(*) FROM providers"
    );

    $count =
        $stmt->fetchColumn();


    $response =
        "There are currently $count service providers.";
}

/* =====================================================
   CHANGE PROVIDER STATUS
===================================================== */

elseif (
    preg_match(
        '/change\s+provider\s+#?\s*(\d+)\s+status\s+to\s+(active|inactive)/i',
        $question,
        $match
    )
) {

    $providerId = (int)$match[1];
    $newStatus = strtolower($match[2]);

    // Check provider exists
    $stmt = $conn->prepare("
        SELECT id, name, status
        FROM providers
        WHERE id = ?
    ");

    $stmt->execute([$providerId]);

    $provider = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$provider) {

        $response = "Provider #$providerId was not found.";

    } else {

        // Update provider status
        $stmt = $conn->prepare("
            UPDATE providers
            SET status = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $newStatus,
            $providerId
        ]);

        $response =
            "✅ Provider #$providerId status updated successfully.\n\n" .
            "Provider: {$provider['name']}\n" .
            "Previous Status: {$provider['status']}\n" .
            "New Status: $newStatus";
    }
}

/* =====================================================
   SEARCH PROVIDER
===================================================== */

elseif (
    preg_match('/(?:find|search)\s+provider\s+(.+)/i', $question, $match)
) {

    $search = trim($match[1]);

    $stmt = $conn->prepare("
        SELECT
            id,
            name,
            email,
            phone,
            service_type,
            city,
            status
        FROM providers
        WHERE name LIKE ?
           OR email LIKE ?
           OR phone LIKE ?
           OR service_type LIKE ?
        ORDER BY id ASC
        LIMIT 10
    ");

    $likeSearch = "%" . $search . "%";

    $stmt->execute([
        $likeSearch,
        $likeSearch,
        $likeSearch,
        $likeSearch
    ]);

    $providers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$providers) {

        $response = "❌ No providers found for: $search";

    } else {

        $response = "👨‍🔧 Provider Search Results:\n\n";

        foreach ($providers as $provider) {

            $response .=
                "Provider #{$provider['id']}\n" .
                "Name: {$provider['name']}\n" .
                "Email: {$provider['email']}\n" .
                "Phone: " . ($provider['phone'] ?: "Not available") . "\n" .
                "Service: {$provider['service_type']}\n" .
                "City: {$provider['city']}\n" .
                "Status: {$provider['status']}\n\n";
        }
    }
}

/* =====================================================
   PROVIDER DETAILS
===================================================== */

elseif (
    strpos($q, "provider details") !== false ||
    strpos($q, "providers details") !== false ||
    strpos($q, "show providers") !== false ||
    strpos($q, "list providers") !== false
) {

    $stmt = $conn->query("
        SELECT
            id,
            name,
            email,
            phone,
            service_type,
            city,
            status
        FROM providers
        ORDER BY id ASC
        LIMIT 10
    ");

    $providers =
        $stmt->fetchAll(PDO::FETCH_ASSOC);


    if (!$providers) {

        $response =
            "No providers found.";

    } else {

        $response =
            "Here are the providers:\n\n";


        foreach ($providers as $provider) {

            $response .=
                "Provider #{$provider['id']} - {$provider['name']}\n" .
                "Service: {$provider['service_type']}\n" .
                "Phone: " .
                ($provider['phone'] ?: "Not available") .
                "\n" .
                "City: " .
                ($provider['city'] ?: "Not available") .
                "\n" .
                "Status: {$provider['status']}\n\n";
        }
    }
}


/* =====================================================
   TOTAL BOOKINGS
===================================================== */

elseif (
    strpos($q, "total booking") !== false ||
    strpos($q, "bookings kitni") !== false ||
    strpos($q, "booking kitni") !== false
) {

    $stmt =
        $conn->query(
            "SELECT COUNT(*) FROM bookings"
        );

    $count =
        $stmt->fetchColumn();


    $response =
        "There are $count total bookings.";
}

/* =====================================================
   SEARCH USER BOOKINGS
===================================================== */

elseif (
    preg_match('/(?:show|find|search)\s+(.+?)(?:\'s|s)\s+bookings/i', $question, $match)
) {

    $customerName = trim($match[1]);

    $stmt = $conn->prepare("
        SELECT
            b.id,
            u.name AS customer,
            s.name AS service,
            b.booking_date,
            b.booking_time,
            b.status,
            b.amount
        FROM bookings b
        INNER JOIN users u
            ON b.user_id = u.id
        INNER JOIN services s
            ON b.service_id = s.id
        WHERE u.name LIKE ?
        ORDER BY b.id ASC
    ");

    $stmt->execute([
        "%$customerName%"
    ]);

    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$bookings) {

        $response =
            "❌ No bookings found for: " .
            $customerName;

    } else {

        $response =
            "📅 Bookings for {$customerName}:\n\n";

        foreach ($bookings as $booking) {

            $response .=
                "Booking #{$booking['id']}\n" .
                "Service: {$booking['service']}\n" .
                "Date: {$booking['booking_date']}\n" .
                "Time: {$booking['booking_time']}\n" .
                "Status: {$booking['status']}\n" .
                "Amount: ₹{$booking['amount']}\n\n";
        }
    }
}

/* =====================================================
   PENDING BOOKING DETAILS
===================================================== */

elseif (
    strpos($q, "pending booking") !== false ||
    strpos($q, "pending bookings") !== false
) {

    $stmt = $conn->query("
        SELECT
            b.id,
            u.name AS customer,
            s.name AS service,
            b.booking_date,
            b.booking_time,
            b.amount,
            b.status
        FROM bookings b
        INNER JOIN users u
            ON b.user_id = u.id
        INNER JOIN services s
            ON b.service_id = s.id
        WHERE b.status = 'Pending'
        ORDER BY b.id ASC
    ");

    $bookings =
        $stmt->fetchAll(PDO::FETCH_ASSOC);


    if (!$bookings) {

        $response =
            "There are no pending bookings.";

    } else {

        $response =
            "Pending bookings: " .
            count($bookings) .
            "\n\n";


        foreach ($bookings as $booking) {

            $response .=
                "Booking #{$booking['id']}\n" .
                "Customer: {$booking['customer']}\n" .
                "Service: {$booking['service']}\n" .
                "Date: {$booking['booking_date']}\n" .
                "Time: {$booking['booking_time']}\n" .
                "Amount: ₹{$booking['amount']}\n\n";
        }
    }
}


/* =====================================================
   COMPLETED BOOKINGS
===================================================== */

elseif (
    strpos($q, "completed booking") !== false ||
    strpos($q, "complete booking") !== false
) {

    $stmt = $conn->query("
        SELECT
            b.id,
            u.name AS customer,
            s.name AS service,
            b.booking_date,
            b.amount
        FROM bookings b
        INNER JOIN users u
            ON b.user_id = u.id
        INNER JOIN services s
            ON b.service_id = s.id
        WHERE b.status = 'Completed'
        ORDER BY b.id ASC
    ");

    $bookings =
        $stmt->fetchAll(PDO::FETCH_ASSOC);


    if (!$bookings) {

        $response =
            "There are no completed bookings.";

    } else {

        $response =
            "Completed bookings: " .
            count($bookings) .
            "\n\n";


        foreach ($bookings as $booking) {

            $response .=
                "Booking #{$booking['id']}\n" .
                "Customer: {$booking['customer']}\n" .
                "Service: {$booking['service']}\n" .
                "Date: {$booking['booking_date']}\n" .
                "Amount: ₹{$booking['amount']}\n\n";
        }
    }
}

/* =====================================================
   CHANGE BOOKING STATUS
===================================================== */

elseif (
    preg_match(
        '/change\s+booking\s+#?\s*(\d+)\s+status\s+to\s+(pending|confirmed|completed|cancelled)/i',
        $question,
        $match
    )
) {

    $bookingId = (int)$match[1];
    $newStatus = ucfirst(strtolower($match[2]));

    // Check booking exists
    $stmt = $conn->prepare("
        SELECT id, status
        FROM bookings
        WHERE id = ?
    ");

    $stmt->execute([$bookingId]);

    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {

        $response = "Booking #$bookingId was not found.";

    } else {

        // Update status
        $stmt = $conn->prepare("
            UPDATE bookings
            SET status = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $newStatus,
            $bookingId
        ]);

        $response =
            "✅ Booking #$bookingId status updated successfully.\n\n" .
            "Previous Status: {$booking['status']}\n" .
            "New Status: $newStatus";
    }
}

/* =====================================================
   CANCEL BOOKING
===================================================== */

elseif (
    preg_match('/cancel\s+booking\s+#?\s*(\d+)/i', $question, $match)
) {

    $bookingId = (int)$match[1];

    $stmt = $conn->prepare("
        SELECT
            b.id,
            b.status,
            u.name AS customer,
            s.name AS service
        FROM bookings b
        INNER JOIN users u ON b.user_id = u.id
        INNER JOIN services s ON b.service_id = s.id
        WHERE b.id = ?
    ");

    $stmt->execute([$bookingId]);

    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {

        $response = "❌ Booking #$bookingId not found.";

    } elseif (strtolower($booking['status']) === 'cancelled') {

        $response = "⚠️ Booking #$bookingId is already cancelled.";

    } else {

        $_SESSION['cancel_booking_id'] = $bookingId;

        $response =
            "⚠️ Cancellation Confirmation\n\n" .
            "Booking: #{$booking['id']}\n" .
            "Customer: {$booking['customer']}\n" .
            "Service: {$booking['service']}\n" .
            "Current Status: {$booking['status']}\n\n" .
            "Are you sure you want to cancel this booking?\n" .
            "Type YES to confirm or NO to cancel.";
    }
}

// PAYMENT FOR BOOKING
elseif (
    preg_match('/(?:payment|payment details)\s+(?:for\s+)?booking\s*#?\s*(\d+)/i', $question, $match)
) {
    $bookingId = (int)$match[1];

    $stmt = $conn->prepare("
        SELECT
            p.id,
            p.booking_id,
            u.name AS customer,
            s.name AS service,
            p.amount,
            p.payment_method,
            p.status,
            p.transaction_id,
            p.created_at
        FROM payments p
        INNER JOIN bookings b ON p.booking_id = b.id
        INNER JOIN users u ON b.user_id = u.id
        INNER JOIN services s ON b.service_id = s.id
        WHERE p.booking_id = ?
        ORDER BY p.id DESC
        LIMIT 1
    ");

    $stmt->execute([$bookingId]);
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$payment) {
        $response = "❌ No payment found for Booking #$bookingId.";
    } else {
        $response =
            "💳 Payment Details:\n\n" .
            "Payment ID: #" . $payment['id'] . "\n" .
            "Booking ID: #" . $payment['booking_id'] . "\n" .
            "Customer: " . $payment['customer'] . "\n" .
            "Service: " . $payment['service'] . "\n" .
            "Amount: ₹" . number_format($payment['amount'], 2) . "\n" .
            "Payment Method: " . $payment['payment_method'] . "\n" .
            "Status: " . $payment['status'] . "\n" .
            "Transaction ID: " . $payment['transaction_id'] . "\n" .
            "Date: " . $payment['created_at'];
    }
}

// BOOKING + PAYMENT DETAILS
elseif (
    preg_match('/(?:booking|booking details)\s+#?\s*(\d+)\s+(?:with|and)\s+payment/i', $question, $match)
) {
    $bookingId = (int)$match[1];

    $stmt = $conn->prepare("
        SELECT
            b.id AS booking_id,
            u.name AS customer,
            u.email,
            s.name AS service,
            b.booking_date,
            b.booking_time,
            b.location,
            b.status AS booking_status,
            b.amount AS booking_amount,
            p.id AS payment_id,
            p.payment_method,
            p.amount AS payment_amount,
            p.status AS payment_status,
            p.transaction_id
        FROM bookings b
        INNER JOIN users u ON b.user_id = u.id
        INNER JOIN services s ON b.service_id = s.id
        LEFT JOIN payments p ON b.id = p.booking_id
        WHERE b.id = ?
        ORDER BY p.id DESC
        LIMIT 1
    ");

    $stmt->execute([$bookingId]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        $response = "❌ Booking #$bookingId not found.";
    } else {
        $response =
            "📋 Booking + Payment Details:\n\n" .
            "Booking ID: #" . $data['booking_id'] . "\n" .
            "Customer: " . $data['customer'] . "\n" .
            "Email: " . $data['email'] . "\n" .
            "Service: " . $data['service'] . "\n" .
            "Date: " . $data['booking_date'] . "\n" .
            "Time: " . $data['booking_time'] . "\n" .
            "Location: " . $data['location'] . "\n" .
            "Booking Status: " . $data['booking_status'] . "\n" .
            "Booking Amount: ₹" . number_format($data['booking_amount'], 2) . "\n\n" .
            "💳 Payment:\n" .
            "Payment ID: #" . ($data['payment_id'] ?? 'N/A') . "\n" .
            "Payment Method: " . ($data['payment_method'] ?? 'N/A') . "\n" .
            "Payment Amount: ₹" . number_format($data['payment_amount'] ?? 0, 2) . "\n" .
            "Payment Status: " . ($data['payment_status'] ?? 'N/A') . "\n" .
            "Transaction ID: " . ($data['transaction_id'] ?? 'N/A');
    }
}

/* =====================================================
   BOOKING DETAILS BY ID
===================================================== */

elseif (
    preg_match(
        '/booking\s*#?\s*(\d+)/i',
        $question,
        $match
    )
) {

    $bookingId =
        (int)$match[1];


    $stmt = $conn->prepare("
        SELECT
            b.id,
            u.name AS customer,
            u.email,
            u.phone,
            s.name AS service,
            b.booking_date,
            b.booking_time,
            b.location,
            b.description,
            b.status,
            b.amount
        FROM bookings b
        INNER JOIN users u
            ON b.user_id = u.id
        INNER JOIN services s
            ON b.service_id = s.id
        WHERE b.id = ?
    ");


    $stmt->execute([
        $bookingId
    ]);


    $booking =
        $stmt->fetch(PDO::FETCH_ASSOC);


    if (!$booking) {

        $response =
            "Booking #$bookingId was not found.";

    } else {

        $response =
            "Booking #{$booking['id']} details:\n\n" .
            "Customer: {$booking['customer']}\n" .
            "Email: {$booking['email']}\n" .
            "Phone: {$booking['phone']}\n" .
            "Service: {$booking['service']}\n" .
            "Date: {$booking['booking_date']}\n" .
            "Time: {$booking['booking_time']}\n" .
            "Location: {$booking['location']}\n" .
            "Status: {$booking['status']}\n" .
            "Amount: ₹{$booking['amount']}";
    }
}


/* =====================================================
   TOTAL SERVICES
===================================================== */

elseif (
    strpos($q, "total service") !== false ||
    strpos($q, "services kitni") !== false ||
    strpos($q, "service kitni") !== false
) {

    $stmt =
        $conn->query(
            "SELECT COUNT(*) FROM services"
        );

    $count =
        $stmt->fetchColumn();


    $response =
        "There are $count services available.";
}

/* =====================================================
   SEARCH SERVICE
===================================================== */

elseif (
    preg_match('/(?:find|search)\s+service\s+(.+)/i', $question, $match)
) {

    $search = trim($match[1]);

    $stmt = $conn->prepare("
        SELECT
            s.id,
            s.name,
            c.name AS category,
            s.price
        FROM services s
        INNER JOIN categories c
        ON s.category_id = c.id
        WHERE s.name LIKE ?
           OR c.name LIKE ?
        ORDER BY s.id ASC
        LIMIT 10
    ");

    $likeSearch = "%$search%";

    $stmt->execute([
        $likeSearch,
        $likeSearch
    ]);

    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$services) {

        $response = "❌ No service found matching: $search";

    } else {

        $response = "🔧 Service search results:\n\n";

        foreach ($services as $service) {

            $response .=
                "Service #{$service['id']}\n" .
                "Name: {$service['name']}\n" .
                "Category: {$service['category']}\n" .
                "Price: ₹{$service['price']}\n\n";
        }
    }
}

/* =====================================================
   SEARCH CATEGORY
===================================================== */

elseif (
    preg_match('/(?:find|search)\s+category\s+(.+)/i', $question, $match)
) {

    $search = trim($match[1]);

    $stmt = $conn->prepare("
        SELECT
            id,
            name,
            description
        FROM categories
        WHERE name LIKE ?
        ORDER BY id ASC
        LIMIT 10
    ");

    $likeSearch = "%" . $search . "%";

    $stmt->execute([$likeSearch]);

    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$categories) {

        $response = "❌ No categories found for: $search";

    } else {

        $response = "📂 Category Search Results:\n\n";

        foreach ($categories as $category) {

            $response .=
                "Category #{$category['id']}\n" .
                "Name: {$category['name']}\n" .
                "Description: " .
                ($category['description'] ?: "Not available") .
                "\n\n";
        }
    }
}

/* =====================================================
   SERVICE DETAILS
===================================================== */

elseif (
    strpos($q, "service details") !== false ||
    strpos($q, "show services") !== false ||
    strpos($q, "list services") !== false
) {

    $stmt = $conn->query("
        SELECT
            s.id,
            s.name,
            c.name AS category,
            s.price
        FROM services s
        INNER JOIN categories c
            ON s.category_id = c.id
        ORDER BY s.id ASC
    ");

    $services =
        $stmt->fetchAll(PDO::FETCH_ASSOC);


    if (!$services) {

        $response =
            "No services found.";

    } else {

        $response =
            "Available services:\n\n";


        foreach ($services as $service) {

            $response .=
                "#{$service['id']} - {$service['name']}\n" .
                "Category: {$service['category']}\n" .
                "Price: ₹{$service['price']}\n\n";
        }
    }
}

/* =====================================================
   SEARCH REVIEWS BY CUSTOMER
===================================================== */

elseif (
    preg_match('/(?:find|search|show)\s+reviews?\s+(?:for\s+)?(.+)/i', $question, $match)
) {

    $search = trim($match[1]);

    $stmt = $conn->prepare("
        SELECT
            r.id,
            u.name AS customer,
            s.name AS service,
            r.rating,
            r.review,
            r.created_at
        FROM reviews r
        INNER JOIN users u
            ON r.user_id = u.id
        INNER JOIN bookings b
            ON r.booking_id = b.id
        INNER JOIN services s
            ON b.service_id = s.id
        WHERE u.name LIKE ?
           OR u.email LIKE ?
        ORDER BY r.id ASC
        LIMIT 10
    ");

    $likeSearch = "%" . $search . "%";

    $stmt->execute([
        $likeSearch,
        $likeSearch
    ]);

    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$reviews) {

        $response = "❌ No reviews found for: $search";

    } else {

        $response = "⭐ Reviews for {$search}:\n\n";

        foreach ($reviews as $review) {

            $stars = str_repeat("⭐", (int)$review['rating']);

            $response .=
                "Review #{$review['id']}\n" .
                "Customer: {$review['customer']}\n" .
                "Service: {$review['service']}\n" .
                "Rating: {$stars} ({$review['rating']}/5)\n" .
                "Review: " . ($review['review'] ?: "No comment") . "\n\n";
        }
    }
}

/* =====================================================
   SHOW REVIEWS
===================================================== */

elseif (
    strpos($q, "show reviews") !== false ||
    strpos($q, "list reviews") !== false ||
    strpos($q, "customer reviews") !== false
) {

    $stmt = $conn->query("
        SELECT
            r.id,
            u.name AS customer,
            s.name AS service,
            r.rating,
            r.review,
            r.created_at
        FROM reviews r
        INNER JOIN users u
            ON r.user_id = u.id
        INNER JOIN bookings b
            ON r.booking_id = b.id
        INNER JOIN services s
            ON b.service_id = s.id
        ORDER BY r.id ASC
        LIMIT 10
    ");

    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$reviews) {

        $response = "❌ No customer reviews found.";

    } else {

        $response = "⭐ Customer Reviews:\n\n";

        foreach ($reviews as $review) {

            $stars = str_repeat("⭐", (int)$review['rating']);

            $response .=
                "Review #{$review['id']}\n" .
                "Customer: {$review['customer']}\n" .
                "Service: {$review['service']}\n" .
                "Rating: {$stars} ({$review['rating']}/5)\n" .
                "Review: " . ($review['review'] ?: "No comment") . "\n" .
                "Date: {$review['created_at']}\n\n";
        }
    }
}
/* =====================================================
   CHANGE PAYMENT STATUS
===================================================== */

elseif (
    preg_match(
        '/change\s+payment\s+#?\s*(\d+)\s+status\s+to\s+(pending|paid|failed|refunded)/i',
        $question,
        $match
    )
) {

    $paymentId = (int)$match[1];
    $newStatus = ucfirst(strtolower($match[2]));

    // Check payment exists
    $stmt = $conn->prepare("
        SELECT id, status
        FROM payments
        WHERE id = ?
    ");

    $stmt->execute([$paymentId]);

    $payment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$payment) {

        $response = "Payment #$paymentId was not found.";

    } else {

        // Update payment status
        $stmt = $conn->prepare("
            UPDATE payments
            SET status = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $newStatus,
            $paymentId
        ]);

        $response =
            "✅ Payment #$paymentId status updated successfully.\n\n" .
            "Previous Status: {$payment['status']}\n" .
            "New Status: $newStatus";
    }
}

/* =====================================================
   TOTAL PAYMENTS
===================================================== */

elseif (
    strpos($q, "total payment") !== false ||
    strpos($q, "payments kitni") !== false
) {

    $stmt =
        $conn->query(
            "SELECT COUNT(*) FROM payments"
        );

    $count =
        $stmt->fetchColumn();


    $response =
        "There are $count payment records.";
}

/* =====================================================
   PAYMENT FOR BOOKING
===================================================== */

elseif (
    preg_match('/(?:payment|payment details)\s+(?:for\s+)?booking\s+#?\s*(\d+)/i', $question, $match)
) {

    $bookingId = (int)$match[1];

    $stmt = $conn->prepare("
        SELECT
            p.id,
            p.booking_id,
            u.name AS customer,
            s.name AS service,
            p.amount,
            p.payment_method,
            p.status,
            p.transaction_id,
            p.created_at
        FROM payments p
        INNER JOIN bookings b
            ON p.booking_id = b.id
        INNER JOIN users u
            ON b.user_id = u.id
        INNER JOIN services s
            ON b.service_id = s.id
        WHERE p.booking_id = ?
        ORDER BY p.id DESC
        LIMIT 1
    ");

    $stmt->execute([$bookingId]);

    $payment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$payment) {

        $response =
            "❌ No payment found for Booking #$bookingId.";

    } else {

        $response =
            "💳 Payment for Booking #{$payment['booking_id']}\n\n" .
            "Customer: {$payment['customer']}\n" .
            "Service: {$payment['service']}\n" .
            "Amount: ₹{$payment['amount']}\n" .
            "Method: {$payment['payment_method']}\n" .
            "Status: {$payment['status']}\n" .
            "Transaction ID: {$payment['transaction_id']}\n" .
            "Date: {$payment['created_at']}";
    }
}

// SEARCH PAYMENT
elseif (
    preg_match('/(?:find|search)\s+payment\s+(.+)/i', $question, $match)
) {
    $search = trim($match[1]);

    $stmt = $conn->prepare("
        SELECT
            p.id,
            p.booking_id,
            u.name AS customer,
            s.name AS service,
            p.amount,
            p.payment_method,
            p.status,
            p.transaction_id
        FROM payments p
        INNER JOIN bookings b ON p.booking_id = b.id
        INNER JOIN users u ON b.user_id = u.id
        INNER JOIN services s ON b.service_id = s.id
        WHERE
            p.transaction_id LIKE ?
            OR u.name LIKE ?
            OR p.status LIKE ?
        ORDER BY p.id ASC
        LIMIT 10
    ");

    $like = "%$search%";

    $stmt->execute([
        $like,
        $like,
        $like
    ]);

    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$payments) {
        $response = "❌ No payment found for: $search";
    } else {
        $response = "💳 Payment Search Results:\n\n";

        foreach ($payments as $payment) {
            $response .=
                "Payment #" . $payment['id'] . "\n" .
                "Booking: #" . $payment['booking_id'] . "\n" .
                "Customer: " . $payment['customer'] . "\n" .
                "Service: " . $payment['service'] . "\n" .
                "Amount: ₹" . number_format($payment['amount'], 2) . "\n" .
                "Method: " . $payment['payment_method'] . "\n" .
                "Status: " . $payment['status'] . "\n" .
                "Transaction: " . $payment['transaction_id'] . "\n\n";
        }
    }
}

/* =====================================================
   PAYMENT DETAILS
===================================================== */

elseif (
    strpos($q, "payment details") !== false ||
    strpos($q, "show payments") !== false ||
    strpos($q, "list payments") !== false
) {

    $stmt = $conn->query("
        SELECT
            p.id,
            p.booking_id,
            u.name AS customer,
            p.amount,
            p.payment_method,
            p.status,
            p.transaction_id
        FROM payments p
        INNER JOIN bookings b
            ON p.booking_id = b.id
        INNER JOIN users u
            ON b.user_id = u.id
        ORDER BY p.id ASC
        LIMIT 10
    ");

    $payments =
        $stmt->fetchAll(PDO::FETCH_ASSOC);


    if (!$payments) {

        $response =
            "No payment records found.";

    } else {

        $response =
            "Payment records:\n\n";


        foreach ($payments as $payment) {

            $response .=
                "Payment #{$payment['id']}\n" .
                "Booking: #{$payment['booking_id']}\n" .
                "Customer: {$payment['customer']}\n" .
                "Amount: ₹{$payment['amount']}\n" .
                "Method: {$payment['payment_method']}\n" .
                "Status: {$payment['status']}\n" .
                "Transaction: {$payment['transaction_id']}\n\n";
        }
    }
}


/* =====================================================
   TOTAL REVENUE
===================================================== */

elseif (
    strpos($q, "total revenue") !== false ||
    strpos($q, "revenue kitna") !== false
) {

    $stmt = $conn->query("
        SELECT COALESCE(SUM(amount), 0)
        FROM payments
        WHERE status = 'Paid'
    ");

    $revenue =
        $stmt->fetchColumn();


    $response =
        "Total paid revenue is ₹" .
        number_format($revenue, 2);
}


/* =====================================================
   TODAY'S BOOKINGS
===================================================== */

elseif (
    strpos($q, "today booking") !== false ||
    strpos($q, "aaj booking") !== false
) {

    $stmt = $conn->query("
        SELECT COUNT(*)
        FROM bookings
        WHERE booking_date = CURDATE()
    ");

    $count =
        $stmt->fetchColumn();


    $response =
        "There are $count bookings scheduled for today.";
}


/* =====================================================
   TODAY'S REVENUE
===================================================== */

elseif (
    strpos($q, "today revenue") !== false ||
    strpos($q, "aaj revenue") !== false
) {

    $stmt = $conn->query("
        SELECT COALESCE(SUM(amount), 0)
        FROM payments
        WHERE status = 'Paid'
        AND DATE(created_at) = CURDATE()
    ");

    $revenue =
        $stmt->fetchColumn();


    $response =
        "Today's paid revenue is ₹" .
        number_format($revenue, 2);
}


// HELP
elseif (
    $q === "help" ||
    $q === "commands" ||
    $q === "what can you do" ||
    strpos($q, "help me") !== false
) {
    $response =
        "🤖 Chatbot Commands\n\n" .

        "👥 USERS\n" .
        "• Total users\n" .
        "• Find user Rahul\n" .
        "• User details 1\n\n" .

        "👨‍🔧 PROVIDERS\n" .
        "• Total providers\n" .
        "• Find provider Rahul\n" .
        "• Provider details 1\n" .
        "• Change provider 1 status to active\n\n" .

        "📋 BOOKINGS\n" .
        "• Total bookings\n" .
        "• Show pending bookings\n" .
        "• Show completed bookings\n" .
        "• Booking 3\n" .
        "• Show Rahul's bookings\n" .
        "• Change booking 3 status to Confirmed\n" .
        "• Cancel booking 3\n\n" .

        "💳 PAYMENTS\n" .
        "• Total payments\n" .
        "• Payment details 2\n" .
        "• Payment for booking 3\n" .
        "• Find payment TXN003\n" .
        "• Change payment 2 status to Paid\n\n" .

        "🛠️ SERVICES & CATEGORIES\n" .
        "• Total services\n" .
        "• Find service Electrical\n" .
        "• Find category Electrician\n\n" .

        "⭐ REVIEWS\n" .
        "• Show reviews\n" .
        "• Find reviews Rahul\n\n" .

        "📊 REPORTS\n" .
        "• Total revenue\n" .
        "• Today's bookings\n" .
        "• Today's revenue";
}

/* =====================================================
   UNKNOWN
===================================================== */

else {

    $response =
        "I couldn't understand that question yet.\n\n" .
        "Try asking:\n" .
        "• Total users?\n" .
        "• Show users\n" .
        "• Pending bookings?\n" .
        "• Booking #3 details\n" .
        "• Show services\n" .
        "• Show payments\n" .
        "• Total revenue?\n" .
        "• Delete user 1";
}


/* =====================================================
   SAVE AI LOG
===================================================== */

try {

    $stmt = $conn->prepare("
        INSERT INTO ai_logs
        (user_id, question, response)
        VALUES (NULL, ?, ?)
    ");

    $stmt->execute([
        $question,
        $response
    ]);

} catch (PDOException $e) {

    // Do not stop chatbot if logging fails.
}


/* =====================================================
   JSON RESPONSE
===================================================== */

echo json_encode([
    "success" => true,
    "question" => $question,
    "response" => $response
]);

?>