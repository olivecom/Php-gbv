<?php
// public/whatsapp_webhook.php

require_once '../includes/config.php';
require_once '../includes/db_connect.php';

/**
 * Log message for debugging
 */
function log_whatsapp($message) {
    if (!is_dir(dirname(LOG_PATH))) {
        mkdir(dirname(LOG_PATH), 0777, true);
    }
    file_put_contents(LOG_PATH, "[" . date('Y-m-d H:i:s') . "] " . $message . PHP_EOL, FILE_APPEND);
}

// Handle Incoming Notifications (POST) from Whapi.cloud
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    log_whatsapp("Received data: " . $input);

    $payload = json_decode($input, true);

    // Whapi.cloud format check
    // If messages are present in the payload
    if (isset($payload['messages']) && is_array($payload['messages'])) {
        foreach ($payload['messages'] as $message) {
            // Forward relevant message to n8n if URL is provided
            if (!empty(N8N_WEBHOOK_URL)) {
                $ch = curl_init(N8N_WEBHOOK_URL);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $result = curl_exec($ch);
                curl_close($ch);
                log_whatsapp("Forwarded message to n8n. Response: " . $result);
            }
        }
    }

    http_response_code(200);
    echo json_encode(["status" => "success"]);
} else {
    // GET request (optional for Whapi, but good to have)
    echo "Whapi.cloud Webhook Bridge Active.";
}
?>
