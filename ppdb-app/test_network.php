<?php
echo "<h2>🌐 Network Connection Test</h2>";

function testConnection($host, $port = 443) {
    $start = microtime(true);
    $connected = @fsockopen($host, $port, $errno, $errstr, 10);
    $time = round((microtime(true) - $start) * 1000, 2);
    
    if ($connected) {
        fclose($connected);
        return ["status" => "✅ CONNECTED", "time" => "{$time}ms", "error" => ""];
    } else {
        return ["status" => "❌ FAILED", "time" => "{$time}ms", "error" => "$errstr ($errno)"];
    }
}

// Test berbagai service untuk diagnosa
$services = [
    'Google DNS' => ['8.8.8.8', 53],
    'Google HTTPS' => ['google.com', 443],
    'Cloudflare DNS' => ['1.1.1.1', 53],
    'Fonte Domain' => ['api.fonte.id', 443],
    'Fonte IP 1' => ['157.245.205.147', 443],
    'Fonte IP 2' => ['167.71.207.11', 443],
];

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Service</th><th>Host:Port</th><th>Status</th><th>Time</th><th>Error</th></tr>";

foreach ($services as $name => $service) {
    list($host, $port) = $service;
    $result = testConnection($host, $port);
    
    echo "<tr>";
    echo "<td>{$name}</td>";
    echo "<td>{$host}:{$port}</td>";
    echo "<td>{$result['status']}</td>";
    echo "<td>{$result['time']}</td>";
    echo "<td>{$result['error']}</td>";
    echo "</tr>";
}

echo "</table>";

// Test DNS Resolution
echo "<h3>DNS Resolution Test</h3>";
$hosts = ['api.fonte.id', 'google.com', 'fonte.id'];

foreach ($hosts as $host) {
    $ip = gethostbyname($host);
    echo "<p><strong>{$host}:</strong> {$ip} " . 
         (($ip === $host) ? "❌ (Cannot resolve)" : "✅ (Resolved)") . "</p>";
}

// Test Curl to Fonte
echo "<h3>CURL Test to Fonte</h3>";
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => 'https://api.fonte.id/v1/messages',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_NOBODY => true,
    CURLOPT_SSL_VERIFYPEER => false
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "<p>CURL to Fonte API: HTTP {$http_code} - " . 
     ($http_code > 0 ? "✅ Reachable" : "❌ Unreachable") . "</p>";
echo "<p>Error: " . ($error ?: 'None') . "</p>";

echo "<br><a href='fonte_dashboard.php'>Back to Fonte Dashboard</a>";
?>