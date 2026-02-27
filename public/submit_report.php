<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = get_db_connection();
    

    $incident_type = sanitize_input($_POST['incident_type'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $location = sanitize_input($_POST['location'] ?? '');
    $gps_lat = !empty($_POST['gps_lat']) ? $_POST['gps_lat'] : null;
    $gps_long = !empty($_POST['gps_long']) ? $_POST['gps_long'] : null;
    $is_anonymous = isset($_POST['is_anonymous']) ? 1 : 0;
    $survivor_contact = sanitize_input($_POST['survivor_contact'] ?? '');

    if (empty($incident_type) || empty($description)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit;
    }

    // Generate Unique Tracking Code (6-char alphanumeric)
    $tracking_code = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));


    $stmt = mysqli_prepare($conn, "INSERT INTO reports (tracking_code, incident_type, description, location, gps_lat, gps_long, is_anonymous, survivor_contact) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssdids", $tracking_code, $incident_type, $description, $location, $gps_lat, $gps_long, $is_anonymous, $survivor_contact);

    if (mysqli_stmt_execute($stmt)) {
        $report_id = mysqli_insert_id($conn);
        

        if (isset($_FILES['attachments'])) {
            $upload_dir = '../uploads/';
            

            $files = $_FILES['attachments'];
            $count = count($files['name']);
            
            for ($i = 0; $i < $count; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK) {
                    $tmp_name = $files['tmp_name'][$i];
                    $name = basename($files['name'][$i]);
                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    

                    $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'mp3', 'wav', 'm4a'];
                    if (in_array($ext, $allowed)) {
                        $new_name = uniqid() . "_report_" . $report_id . "." . $ext;
                        $dest = $upload_dir . $new_name;
                        
                        if (move_uploaded_file($tmp_name, $dest)) {

                            $db_path = 'uploads/' . $new_name;
                            $file_stmt = mysqli_prepare($conn, "INSERT INTO report_attachments (report_id, file_path, file_type) VALUES (?, ?, ?)");
                            mysqli_stmt_bind_param($file_stmt, "iss", $report_id, $db_path, $ext);
                            mysqli_stmt_execute($file_stmt);
                        }
                    }
                }
            }
        }

        // Send Email Notification
        send_report_notification($report_id, $incident_type, $location, $tracking_code);

        echo json_encode([
            'status' => 'success', 
            'message' => 'Report submitted successfully', 
            'report_id' => $report_id,
            'tracking_code' => $tracking_code
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
    mysqli_close($conn);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
