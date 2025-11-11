<?php
require 'vendor/autoload.php';
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\Exceptions\MqttClientException;

if (isset($_GET['state'])) {
    $state = $_GET['state'];

    $server = 'broker.hivemq.com';
    $port = 1883;
    $clientId = 'PHPRelayPublisher_' . rand();

    try {
        $mqtt = new MqttClient($server, $port, $clientId);
        $mqtt->connect();

        $topic = 'iot/relay';

        $mqtt->publish($topic, $state, 0);
        $mqtt->disconnect();

        echo "Relay command [$state] sent to topic [$topic]";
    } catch (MqttClientException $e) {
        echo "MQTT error: " . $e->getMessage();
    }
} else {
    echo "No state parameter provided.";
}
?>
