<?php
$token = getenv('REPLICATE_API_TOKEN') ?: '';
$version = '0513734a452173b8173e907e3a59d19a36266e55b48528559432bd21c7d7e985';

$url = 'https://api.replicate.com/v1/models/cuuupid/idm-vton/versions/' . $version;
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP: $code" . PHP_EOL;
$data = json_decode($resp, true);

// Print input schema
if (isset($data['openapi_schema']['components']['schemas']['Input']['properties'])) {
    echo "=== INPUT PARAMS ===" . PHP_EOL;
    foreach ($data['openapi_schema']['components']['schemas']['Input']['properties'] as $name => $prop) {
        echo "  $name: " . ($prop['type'] ?? $prop['allOf'][0]['type'] ?? '?') . " — " . ($prop['description'] ?? '') . PHP_EOL;
    }
}

if (isset($data['openapi_schema']['components']['schemas']['Output'])) {
    echo PHP_EOL . "=== OUTPUT ===" . PHP_EOL;
    echo json_encode($data['openapi_schema']['components']['schemas']['Output'], JSON_PRETTY_PRINT) . PHP_EOL;
}

echo PHP_EOL . "Full response snippet: " . substr($resp, 0, 1000) . PHP_EOL;
