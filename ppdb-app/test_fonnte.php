<?php
require_once 'config/fonnte.php';

$wa = new FonteWA();

echo "Testing Fonnte Connection...\n";
echo "API Key: " . substr($wa->getApiKey(), 0, 10) . "...\n\n";

// Test device status
$device = $wa->checkDevice();
echo "Device Status:\n";
print_r($device);

echo "\n\n";

// Test send message
$test = $wa->testConnection();
echo "Connection Test:\n";
print_r($test);
?>