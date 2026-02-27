<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

$conn = get_db_connection();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';

// Fetch report data early to avoid "undefined variable" warnings in POST handling
$stmt = mysqli_prepare($conn, "SELECT * FROM reports WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$report = mysqli_fetch_assoc($result);

if (!$report) {
    die("Report not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_report'])) {
    $new_status = $_POST['status'] ?? $report['status'];
    $investigating_org = sanitize_input($_POST['investigating_org'] ?? '');
    $investigation_summary = sanitize_input($_POST['investigation_summary'] ?? '');
    $progress_percent = isset($_POST['progress_percent']) ? (int)$_POST['progress_percent'] : 0;

    if ($_SESSION['admin_role'] == 'super_admin') {
        $assigned_to = isset($_POST['assigned_to']) && $_POST['assigned_to'] !== '' ? (int)$_POST['assigned_to'] : null;

        $update_stmt = mysqli_prepare($conn, "UPDATE reports SET status = ?, assigned_admin_id = ?, investigating_org = ?, investigation_summary = ?, progress_percent = ? WHERE id = ?");
        mysqli_stmt_bind_param($update_stmt, "siisii", $new_status, $assigned_to, $investigating_org, $investigation_summary, $progress_percent, $id);
        if (mysqli_stmt_execute($update_stmt)) {
            $message = "Report updated successfully.";
            // Refresh report data
            $stmt = mysqli_prepare($conn, "SELECT * FROM reports WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $report = mysqli_fetch_assoc($result);
        } else {
            $message = "Error updating report.";
        }
    } elseif ($_SESSION['admin_role'] == 'moderator' && $report['assigned_admin_id'] == $_SESSION['admin_id']) {
        $update_stmt = mysqli_prepare($conn, "UPDATE reports SET status = ?, investigating_org = ?, investigation_summary = ?, progress_percent = ? WHERE id = ?");
        mysqli_stmt_bind_param($update_stmt, "sisii", $new_status, $investigating_org, $investigation_summary, $progress_percent, $id);
        if (mysqli_stmt_execute($update_stmt)) {
            $message = "Progress updated successfully.";
            // Refresh report data
            $stmt = mysqli_prepare($conn, "SELECT * FROM reports WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $report = mysqli_fetch_assoc($result);
        } else {
            $message = "Error updating status.";
        }
    } else {
        $message = "You do not have permission to update this report.";
    }
}

// Handle New Internal Note
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_note'])) {
    $note_text = sanitize_input($_POST['note_text']);
    if (!empty($note_text)) {
        $note_stmt = mysqli_prepare($conn, "INSERT INTO internal_notes (report_id, admin_id, note) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($note_stmt, "iis", $id, $_SESSION['admin_id'], $note_text);
        if (mysqli_stmt_execute($note_stmt)) {
            $message = "Note added successfully.";
        }
    }
}


$att_stmt = mysqli_prepare($conn, "SELECT * FROM report_attachments WHERE report_id = ?");
mysqli_stmt_bind_param($att_stmt, "i", $id);
mysqli_stmt_execute($att_stmt);
$attachments = mysqli_stmt_get_result($att_stmt);

// Fetch all moderators for assignment
$moderators = mysqli_query($conn, "SELECT id, username FROM admins WHERE role = 'moderator' OR role = 'super_admin' ORDER BY username ASC");

// Fetch Internal Notes
$notes_stmt = mysqli_prepare($conn, "SELECT n.*, a.username FROM internal_notes n JOIN admins a ON n.admin_id = a.id WHERE n.report_id = ? ORDER BY n.created_at DESC");
mysqli_stmt_bind_param($notes_stmt, "i", $id);
mysqli_stmt_execute($notes_stmt);
$notes = mysqli_stmt_get_result($notes_stmt);

// Fetch Email Logs for this report
$email_logs = [];
$log_file = __DIR__ . '/../logs/emails.log';
if (file_exists($log_file)) {
    $log_content = file_get_contents($log_file);
    // Split by separator
    $entries = explode('------------------------------', $log_content);
    foreach ($entries as $entry) {
        if (strpos($entry, "Report ID: #$id") !== false) {
            $email_logs[] = trim($entry);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Report #<?php echo $report['id']; ?></title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f9; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #555; display: block; margin-bottom: 5px; }
        .value { background: #f9f9f9; padding: 10px; border-radius: 4px; }
        .btn-back { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #555; }
        .status-form { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; }
        select { padding: 8px; }
        button { padding: 8px 16px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        
        /* Attachment Styling */
        .attachment-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; margin-top: 10px; }
        .attachment-item { background: #f8f9fa; border: 1px solid #eee; border-radius: 8px; padding: 10px; text-align: center; }
        .preview-img { max-width: 100%; max-height: 150px; border-radius: 4px; object-fit: cover; cursor: pointer; transition: transform 0.2s; }
        .preview-img:hover { transform: scale(1.05); }
        .audio-container { text-align: left; }
        .audio-container span { display: block; font-size: 0.8rem; margin-bottom: 5px; color: #666; }
        audio { width: 100%; height: 35px; }
        .file-link { padding: 10px; text-align: left; font-size: 0.9rem; }

        /* Notes Styling */
        .notes-section { margin-top: 30px; border-top: 2px solid #eee; padding-top: 20px; }
        .note-card { background: #fff; border: 1px solid #e1e4e8; border-radius: 6px; padding: 12px; margin-bottom: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .note-header { font-size: 0.85rem; color: #586069; margin-bottom: 8px; border-bottom: 1px solid #f1f8ff; padding-bottom: 5px; }
        .note-body { font-size: 0.95rem; line-height: 1.5; color: #24292e; }
        .note-form textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; resize: vertical; margin-bottom: 10px; }

        /* Email Log Styling */
        .email-log-section { margin-top: 30px; border-top: 2px solid #eee; padding-top: 20px; }
        .email-log-card { background: #fdfdfe; border: 1px solid #d1d5da; border-left: 4px solid #0366d6; border-radius: 6px; padding: 12px; margin-bottom: 10px; font-family: monospace; font-size: 0.85rem; white-space: pre-wrap; }
        
        .whatsapp-link {
            display: inline-flex;
            align-items: center;
            color: #25D366;
            text-decoration: none;
            margin-left: 10px;
            font-weight: bold;
            transition: transform 0.2s;
        }
        .whatsapp-link:hover {
            transform: scale(1.1);
            color: #128C7E;
        }
        .whatsapp-link i {
            font-size: 1.2rem;
            margin-right: 4px;
        }
    </style>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn-back">&larr; Back to Dashboard</a>
        
        <div class="header">
            <h1>Report #<?php echo $report['id']; ?></h1>
            <div><?php echo format_date($report['created_at']); ?></div>
        </div>

        <?php if($message) echo "<p style='color:green; font-weight:bold;'>$message</p>"; ?>

        <div class="details-grid">
            <div class="field">
                <span class="label">Incident Type</span>
                <div class="value"><?php echo htmlspecialchars($report['incident_type']); ?></div>
            </div>
            <div class="field">
                <span class="label">Location</span>
                <div class="value"><?php echo htmlspecialchars($report['location']); ?></div>
            </div>
            <div class="field">
                <span class="label">Anonymous?</span>
                <div class="value"><?php echo $report['is_anonymous'] ? 'Yes' : 'No'; ?></div>
            </div>
            <div class="field">
                <span class="label">Contact Info</span>
                <div class="value">
                    <?php if ($report['is_anonymous']): ?>
                        Hidden/None
                    <?php else: ?>
                        <?php echo htmlspecialchars($report['survivor_contact']); ?>
                        <?php if (!empty($report['survivor_contact'])): 
                            $wa_msg = "Hello,\n\nGBV report submitted. Tracking Code: " . $report['tracking_code'] . ".\n\nThank you for trusting your system to handle this matter accordingly..";
                            $wa_url = "https://wa.me/" . preg_replace('/[^0-9]/', '', $report['survivor_contact']) . "?text=" . urlencode($wa_msg);
                        ?>
                            <a href="<?php echo $wa_url; ?>" target="_blank" class="whatsapp-link" title="Send WhatsApp Message">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="field">
            <span class="label">Description</span>
            <div class="value" style="min-height: 100px;"><?php echo nl2br(htmlspecialchars($report['description'])); ?></div>
        </div>

        <?php if ($report['gps_lat']): ?>
        <div class="field">
            <span class="label">GPS Coordinates</span>
            <div class="value">
                <a href="https://www.google.com/maps?q=<?php echo $report['gps_lat']; ?>,<?php echo $report['gps_long']; ?>" target="_blank">
                    <?php echo $report['gps_lat']; ?>, <?php echo $report['gps_long']; ?> (Open in Maps)
                </a>
            </div>
        </div>
        <?php endif; ?>

        <div class="field">
            <span class="label">Attachments</span>
            <?php if (mysqli_num_rows($attachments) > 0): ?>
                <div class="attachment-grid">
                <?php while ($att = mysqli_fetch_assoc($attachments)): ?>
                    <div class="attachment-item">
                        <?php 
                        $ext = strtolower(pathinfo($att['file_path'], PATHINFO_EXTENSION));
                        $is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
                        $is_audio = in_array($ext, ['mp3', 'wav', 'm4a']);
                        ?>

                        <?php if ($is_image): ?>
                            <a href="../<?php echo htmlspecialchars($att['file_path']); ?>" target="_blank">
                                <img src="../<?php echo htmlspecialchars($att['file_path']); ?>" alt="Attachment" class="preview-img">
                            </a>
                        <?php elseif ($is_audio): ?>
                            <div class="audio-container">
                                <span>🎵 Audio Attachment</span>
                                <audio controls>
                                    <source src="../<?php echo htmlspecialchars($att['file_path']); ?>" type="audio/<?php echo ($ext == 'm4a' ? 'mp4' : $ext); ?>">
                                    Your browser does not support the audio element.
                                </audio>
                            </div>
                        <?php else: ?>
                            <div class="file-link">
                                📄 <a href="../<?php echo htmlspecialchars($att['file_path']); ?>" target="_blank">View Document (<?php echo strtoupper($ext); ?>)</a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="value">No attachments.</div>
            <?php endif; ?>
        </div>

        <div class="status-form">
            <?php if ($_SESSION['admin_role'] == 'super_admin'): ?>
                <h3>Update Status & Assignment</h3>
                <form method="POST">
                    <input type="hidden" name="update_report" value="1">
                    <div class="field">
                        <label class="label">Status</label>
                        <select name="status">
                            <option value="New" <?php if($report['status']=='New') echo 'selected'; ?>>New</option>
                            <option value="Assigned" <?php if($report['status']=='Assigned') echo 'selected'; ?>>Assigned</option>
                            <option value="In Progress" <?php if($report['status']=='In Progress') echo 'selected'; ?>>In Progress</option>
                            <option value="Closed" <?php if($report['status']=='Closed') echo 'selected'; ?>>Closed</option>
                        </select>
                    </div>
                    
                    <div class="field">
                        <label class="label">Assign to Moderator</label>
                        <select name="assigned_to">
                            <option value="">-- Unassigned --</option>
                            <?php while ($mod = mysqli_fetch_assoc($moderators)): ?>
                                <option value="<?php echo $mod['id']; ?>" <?php if($report['assigned_admin_id'] == $mod['id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($mod['username']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div style="background: #f1f8ff; padding: 15px; border-radius: 6px; margin-top: 20px;">
                        <h4>Public Progress Updates (Visible to Survivor)</h4>
                        <div class="field">
                            <label class="label">Investigating Organisation</label>
                            <input type="text" name="investigating_org" value="<?php echo htmlspecialchars($report['investigating_org'] ?? ''); ?>" style="width: 100%; padding: 8px;" placeholder="e.g. Police Department, NGO Name">
                        </div>
                        <div class="field">
                            <label class="label">Investigation Summary</label>
                            <textarea name="investigation_summary" rows="3" style="width: 100%; padding: 8px;" placeholder="Summary of progress for the survivor..."><?php echo htmlspecialchars($report['investigation_summary'] ?? ''); ?></textarea>
                        </div>
                        <div class="field">
                            <label class="label">Progress Percentage (%)</label>
                            <input type="number" name="progress_percent" value="<?php echo $report['progress_percent'] ?? 0; ?>" min="0" max="100" style="width: 80px; padding: 8px;">
                        </div>
                    </div>

                    <button type="submit" style="margin-top: 20px;">Save All Changes</button>
                </form>
            <?php elseif ($_SESSION['admin_role'] == 'moderator' && $report['assigned_admin_id'] == $_SESSION['admin_id']): ?>
                <h3>Update Status</h3>
                <form method="POST">
                    <input type="hidden" name="update_report" value="1">
                    <div class="field">
                        <label class="label">Status</label>
                        <select name="status">
                            <option value="Assigned" <?php if($report['status']=='Assigned') echo 'selected'; ?>>Assigned</option>
                            <option value="In Progress" <?php if($report['status']=='In Progress') echo 'selected'; ?>>In Progress</option>
                            <option value="Closed" <?php if($report['status']=='Closed') echo 'selected'; ?>>Closed</option>
                        </select>
                    </div>
                    <button type="submit">Update Status</button>
                </form>

                <form method="POST" style="margin-top: 20px; background: #f1f8ff; padding: 15px; border-radius: 6px;">
                    <input type="hidden" name="update_report" value="1">
                    <input type="hidden" name="status" value="<?php echo $report['status']; ?>">
                    <h4>Public Progress Updates (Visible to Survivor)</h4>
                    <div class="field">
                        <label class="label">Investigating Organisation</label>
                        <input type="text" name="investigating_org" value="<?php echo htmlspecialchars($report['investigating_org'] ?? ''); ?>" style="width: 100%; padding: 8px;" placeholder="e.g. Police Department, NGO Name">
                    </div>
                    <div class="field">
                        <label class="label">Investigation Summary</label>
                        <textarea name="investigation_summary" rows="3" style="width: 100%; padding: 8px;" placeholder="Summary of progress for the survivor..."><?php echo htmlspecialchars($report['investigation_summary'] ?? ''); ?></textarea>
                    </div>
                    <div class="field">
                        <label class="label">Progress Percentage (%)</label>
                        <input type="number" name="progress_percent" value="<?php echo $report['progress_percent'] ?? 0; ?>" min="0" max="100" style="width: 80px; padding: 8px;">
                    </div>
                    <button type="submit" style="background: #17a2b8;">Update Progress</button>
                </form>

                <div class="value" style="margin-top: 10px;">
                    <strong>Assigned to:</strong> You
                </div>
            <?php else: ?>
                <h3>Report Status</h3>
                <div class="value"><strong>Status:</strong> <?php echo htmlspecialchars($report['status']); ?></div>
                <div class="value" style="margin-top: 10px;">
                    <strong>Assigned to:</strong> 
                    <?php 
                    if ($report['assigned_admin_id']) {
                        $aid = $report['assigned_admin_id'];
                        $ares = mysqli_query($conn, "SELECT username FROM admins WHERE id = $aid");
                        $admin_data = mysqli_fetch_assoc($ares);
                        echo htmlspecialchars($admin_data['username'] ?? 'Unknown');
                    } else {
                        echo "Unassigned";
                    }
                    ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Internal Case Notes Section -->
        <div class="notes-section">
            <h3>Internal Case Notes</h3>
            
            <div class="note-form">
                <form method="POST">
                    <textarea name="note_text" rows="3" placeholder="Add a private note about this case..." required></textarea>
                    <button type="submit" name="add_note" style="background: #28a745;">Add Note</button>
                </form>
            </div>

            <div class="notes-list" style="margin-top: 20px;">
                <?php if (mysqli_num_rows($notes) > 0): ?>
                    <?php while ($note = mysqli_fetch_assoc($notes)): ?>
                        <div class="note-card">
                            <div class="note-header">
                                <strong><?php echo htmlspecialchars($note['username']); ?></strong> 
                                added at <?php echo format_date($note['created_at']); ?>
                            </div>
                            <div class="note-body">
                                <?php echo nl2br(htmlspecialchars($note['note'])); ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: #666; font-style: italic;">No internal notes yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Activity & Email Log Section -->
        <div class="email-log-section">
            <h3>Automated Email Notifications</h3>
            <div class="email-logs-list">
                <?php if (!empty($email_logs)): ?>
                    <?php foreach ($email_logs as $log): ?>
                        <div class="email-log-card">
                            <?php echo htmlspecialchars($log); ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #666; font-style: italic;">No automated notifications logged for this case.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</body>
</html>
