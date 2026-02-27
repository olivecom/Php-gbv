<?php
// includes/config.php

// Whapi.cloud Configuration
define('WHAPI_API_URL', 'https://gate.whapi.cloud/');
define('WHAPI_TOKEN', '1kcxQISq7W7a0VyCnlpXaNqmUpECtWp8');
define('WHATSAPP_CONTACT_NUMBER', '078733386'); // Default WhatsApp contact

// n8n Configuration
define('N8N_WEBHOOK_URL', 'https://lawn.app.n8n.cloud/webhook/whatsapp'); // Your n8n workflow webhook URL

// Logging
define('LOG_PATH', __DIR__ . '/../logs/whatsapp.log');
?>
