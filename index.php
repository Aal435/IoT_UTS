<?php
$conn = new mysqli('localhost', 'root', '', 'sensor_db');
$result = $conn->query("SELECT * FROM data_sensor ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html>
<head>
  <title>IoT Monitoring</title>
  <style>
    body { font-family: Arial; text-align: center; background: #f7f7f7; }
    table { border-collapse: collapse; width: 80%; margin: 20px auto; background: white; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    button {
      padding: 10px 20px;
      margin: 10px;
      border: none;
      cursor: pointer;
      border-radius: 6px;
      color: white;
      font-weight: bold;
    }
    .on { background: #4CAF50; }
    .off { background: #f44336; }
  </style>
</head>
<body>
  <h2>Monitoring Sensor IoT</h2>

  <div>
    <a href="mqtt_publish_relay.php?state=ON"><button class="on">Relay ON</button></a>
    <a href="mqtt_publish_relay.php?state=OFF"><button class="off">Relay OFF</button></a>
  </div>

  <table>
    <tr><th>ID</th><th>Suhu</th><th>Kelembapan</th><th>Lux</th><th>Timestamp</th></tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['suhu'] ?></td>
      <td><?= $row['humidity'] ?></td>
      <td><?= $row['lux'] ?></td>
      <td><?= $row['timestamp'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
