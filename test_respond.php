<?php
// Test doctor_respond.php
$data = json_encode([
    'id' => 11,
    'decision' => 'accepted',
    'note' => 'Test response'
]);

$ch = curl_init('http://localhost/hospital-dashboard/doctor_respond.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $http_code\n";
echo "Response: $response\n";
