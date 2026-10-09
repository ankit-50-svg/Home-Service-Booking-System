<?php

session_start();

require_once "../includes/dbs.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("error");
}

$service = $_POST['service'] ?? '';
$booking_date = $_POST['booking_date'] ?? '';
$booking_time = $_POST['booking_time'] ?? '';
$address = $_POST['address'] ?? '';
$problem = $_POST['problem'] ?? '';
$payment_method = $_POST['payment_method'] ?? '';

$user_id = $_SESSION['user_id'] ?? null;

if (
    empty($service) ||
    empty($booking_date) ||
    empty($booking_time) ||
    empty($address) ||
    empty($problem) ||
    empty($payment_method)
) {
    exit("error");
}

try {

    $sql = "INSERT INTO bookings
            (
                user_id,
                service,
                booking_date,
                booking_time,
                address,
                problem,
                payment_method,
                payment_status,
                status
            )
            VALUES
            (
                :user_id,
                :service,
                :booking_date,
                :booking_time,
                :address,
                :problem,
                :payment_method,
                :payment_status,
                :status
            )";

    $stmt = $conn->prepare($sql);

    $payment_status = ($payment_method === "COD")
        ? "Pending"
        : "Unpaid";

    $status = "Pending";

    $stmt->execute([
        ':user_id' => $user_id,
        ':service' => $service,
        ':booking_date' => $booking_date,
        ':booking_time' => $booking_time,
        ':address' => $address,
        ':problem' => $problem,
        ':payment_method' => $payment_method,
        ':payment_status' => $payment_status,
        ':status' => $status
    ]);

    $booking_id = $conn->lastInsertId();

    header("Location: payment.php?booking_id=" . $booking_id);
    exit;

} catch (PDOException $e) {

    die("Database connection failed: " . $e->getMessage());


}

?>