<?php
$token = getenv('REPLICATE_API_TOKEN') ?: '';

// Search VTON models
$searches = ['virtual try on', 'vton', 'garment', 'tryon', 'outfit'];

foreach ($searches as $q) {
    $url = 'https://api.replicate.com/v1/models?query=' . urlencode($q);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json',
    ]);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "=== Search: '$q' (HTTP $code) ===" . PHP_EOL;
    $data = json_decode($resp, true);
    if (isset($data['results'])) {
        foreach ($data['results'] as $m) {
            echo "  " . $m['owner'] . "/" . $m['name'] . PHP_EOL;
            echo "    " . substr($m['description'] ?? '', 0, 80) . PHP_EOL;
        }
    } else {
        echo "  " . substr($resp, 0, 200) . PHP_EOL;
    }
    echo PHP_EOL;
}

// Also check specific known models
echo "=== Checking specific models ===" . PHP_EOL;
$models = [
    'levihsu/ootdiffusion',
    'zhengchong/catvton',
    'kolors-virtual-try-on',
    'cuuupid/idm-vton',
];
foreach ($models as $model) {
    $url = 'https://api.replicate.com/v1/models/' . $model;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $d = json_decode($resp, true);
    $status = ($code === 200) ? "✅ FOUND" : "❌ $code";
    echo "  $model — $status" . PHP_EOL;
    if ($code === 200) {
        echo "    Latest version: " . ($d['latest_version']['id'] ?? 'N/A') . PHP_EOL;
        echo "    Desc: " . substr($d['description'] ?? '', 0, 100) . PHP_EOL;
    }
}
