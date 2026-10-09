<?php

require_once "../includes/db.php";

header("Content-Type: application/json");

$category_id = $_GET['category_id'] ?? '';

if ($category_id === '') {
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare("
    SELECT id, name, price
    FROM services
    WHERE category_id = ?
    ORDER BY name ASC
");

$stmt->execute([$category_id]);

$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($services);