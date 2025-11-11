<?php
header('Content-Type: application/json');
$conn = new mysqli('localhost', 'root', '', 'sensor_db');

if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$result = $conn->query("SELECT * FROM data_sensor ORDER BY id DESC LIMIT 10");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data, JSON_PRETTY_PRINT);
$conn->close();
?>
