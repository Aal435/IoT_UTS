<?php
include 'db.php';

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
  echo "Invalid JSON: " . $raw;
  exit;
}

$suhu = isset($data["suhu"]) ? $data["suhu"] : 0;
$humidity = isset($data["humidity"]) ? $data["humidity"] : 0;
$lux = isset($data["lux"]) ? $data["lux"] : 0;

$sql = "INSERT INTO data_sensor (suhu, humidity, lux, timestamp)
        VALUES ('$suhu', '$humidity', '$lux', NOW())";

if ($conn->query($sql) === TRUE) {
  echo "OK";
} else {
  echo "Error: " . $conn->error;
}
?>
