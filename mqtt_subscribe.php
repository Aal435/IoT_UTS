<?php
require 'vendor/autoload.php';

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\Exceptions\MqttClientException;

$server = 'broker.hivemq.com';
$port = 1883;
$clientId = 'PHPSubscriber_' . rand();

try {
    $mqtt = new MqttClient($server, $port, $clientId);
    $mqtt->connect();

    echo "Connected to MQTT broker at $server:$port\n";
    echo "Subscribing to topic: iot/data\n";

    $mqtt->subscribe('iot/data', function ($topic, $message) {
        echo "📨 Message received on [$topic]: $message\n";

        $data = json_decode($message, true);
        if ($data) {
            $conn = new mysqli('localhost', 'root', '', 'sensor_db');
            if ($conn->connect_error) {
                echo "DB Error: " . $conn->connect_error . "\n";
                return;
            }
            $sql = "INSERT INTO data_sensor (suhu, humidity, lux)
                    VALUES ({$data['suhu']}, {$data['humidity']}, {$data['lux']})";
            $conn->query($sql);
            $conn->close();
            echo "Data inserted into database!\n";
        } else {
            echo "Invalid JSON received\n";
        }
    }, 0);

    $mqtt->loop(true);
} catch (MqttClientException $e) {
    echo "MQTT Error: " . $e->getMessage() . "\n";
}
