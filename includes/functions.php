<?php



require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}


function json_response($status, $message, $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}


function format_date($date_string) {
    return date("F j, Y, g:i a", strtotime($date_string));
}


function is_ajax_request() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}


/**
 * Send WhatsApp Message using Whapi.cloud API
 */
function send_whatsapp_message($to, $message_body) {
    if (empty(WHAPI_TOKEN)) {
        return false;
    }

    $url = WHAPI_API_URL . "messages/text";
    
    $data = [
        "typing_time" => 0,
        "to" => $to,
        "body" => $message_body
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . WHAPI_TOKEN,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return $http_code === 200 || $http_code === 201;
}



function send_report_notification($report_id, $type, $location, $tracking_code = 'N/A') {
    $mail = new PHPMailer(true);

    try {
        // Mail Settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; 
        $mail->SMTPAuth   = true;
        $mail->Username   = 'group2dissertation@gmail.com'; // User's email from code
        $mail->Password   = ''; // User must set this (App Password recommended)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('no-reply@gbv-reporting.sl', 'GBV Platform SL');
        $mail->addAddress('group2dissertation@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = "New GBV Report Submitted (#$report_id)";
        $mail->Body    = "
            <h2>New Incident Report</h2>
            <p><strong>Report ID:</strong> #$report_id</p>
            <p><strong>Tracking Code:</strong> $tracking_code</p>
            <p><strong>Type:</strong> $type</p>
            <p><strong>Location:</strong> $location</p>
            <p><strong>Date:</strong> " . date("Y-m-d H:i:s") . "</p>
            <hr>
            <p>Please login to the admin dashboard to view full details.</p>";

        $mail->send();

        // Log locally for verification with structured format
        $log_entry = "Report ID: #$report_id\n";
        $log_entry .= "Tracking Code: $tracking_code\n";
        $log_entry .= "Incident Type: $type\n";
        $log_entry .= "Location: $location\n";
        $log_entry .= "Date: " . date("Y-m-d H:i:s") . "\n\n";
        $log_entry .= "Status: Success (PHPMailer sent notification)\n";
        $log_entry .= "------------------------------\n";
        
        file_put_contents(__DIR__ . '/../logs/emails.log', $log_entry, FILE_APPEND);

        return true;
    } catch (Exception $e) {
        $log_entry = "Report ID: #$report_id\n";
        $log_entry .= "Date: " . date("Y-m-d H:i:s") . "\n";
        $log_entry .= "Status: Failed (PHPMailer Error: {$mail->ErrorInfo})\n";
        $log_entry .= "------------------------------\n";
        
        file_put_contents(__DIR__ . '/../logs/emails.log', $log_entry, FILE_APPEND);
        return false;
    }
}

?>
