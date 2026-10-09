<?php

require_once "../includes/db.php";

header("Content-Type: application/json");

$stmt = $conn->prepare("
    SELECT id, name, service_type, city
    FROM providers
    WHERE status = 'active'
    ORDER BY name ASC
");

$stmt->execute();

$providers = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($providers);