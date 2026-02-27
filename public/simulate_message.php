<?php
// public/simulate_message.php

require_once '../includes/config.php';

echo "<h2>n8n Webhook Test Tool</h2>";
echo "Sending test message to: <b>" . N8N_WEBHOOK_URL . "</b><br><br>";

// 1. Create a dummy Whapi.cloud payload
$test_payload = [
    "messages" => [
        [
            "id" => "test_msg_" . time(),
            "from" => "23278733386",
            "type" => "text",
            "text" => [
                "body" => "Hello, this is a test message to verify the n8n connection."
            ],
            "timestamp" => time()
        ]
    ],
    "source" => "simulation"
];

$json_data = json_encode($test_payload);

// 2. Send the request to n8n
$ch = curl_init(N8N_WEBHOOK_URL);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true); // Include headers in output to see 404/200

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

// 3. Display Results
echo "<h3>Result:</h3>";
if ($error) {
    echo "<p style='color:red;'><b>CURL Error:</b> $error</p>";
} else {
    echo "<p><b>HTTP Status Code:</b> $http_code</p>";
    
    if ($http_code == 200) {
        echo "<p style='color:green;'>✅ Success! n8n received the message.</p>";
    } elseif ($http_code == 404) {
        echo "<p style='color:red;'>❌ 404 Not Found - n8n workflow is NOT ACTIVE or the URL path is wrong.</p>";
    } else {
        echo "<p style='color:orange;'>⚠️ Received code $http_code. Check n8n execution logs.</p>";
    }
    
    echo "<b>Raw Response:</b><pre>" . htmlspecialchars($response) . "</pre>";
}

echo "<hr>";
echo "<p><i>Note: If you get a 404, go to n8n and make sure your workflow is toggled to 'Active'.</i></p>";
?>
