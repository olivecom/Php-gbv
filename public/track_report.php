<?php 
$pageTitle = "Track Report";
include '../includes/header.php'; 
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

$tracking_code = isset($_GET['code']) ? strtoupper(sanitize_input($_GET['code'])) : '';
$report = null;
$error = '';

if ($tracking_code) {
    if (strlen($tracking_code) < 6) {
        $error = "Invalid tracking code format.";
    } else {
        $conn = get_db_connection();
        $stmt = mysqli_prepare($conn, "SELECT status, created_at, investigating_org, investigation_summary, progress_percent FROM reports WHERE tracking_code = ?");
        mysqli_stmt_bind_param($stmt, "s", $tracking_code);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $report = mysqli_fetch_assoc($result);
        
        if (!$report) {
            $error = "No report found with that tracking code.";
        }
        mysqli_close($conn);
    }
}
?>

<div class="container">
    <div class="card slide-up">
        <h2 data-i18n="track_title">Track Your Report</h2>
        <p data-i18n="track_desc">Enter the 6-character code you received after submitting your report to check its current status.</p>
        
        <form method="GET" action="" style="margin-top: 1.5rem;">
            <div class="form-group">
                <label data-i18n="lbl_track_code">Tracking Code</label>
                <input type="text" name="code" value="<?php echo htmlspecialchars($tracking_code); ?>" placeholder="e.g. A1B2C3" maxlength="10" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Check Status</button>
        </form>

        <?php if ($error): ?>
            <div class="status-result error" style="margin-top: 2rem; padding: 1rem; background: #fff5f5; border-radius: 8px; border-left: 4px solid #fc8181; color: #c53030;">
                <p><strong>Error:</strong> <?php echo $error; ?></p>
            </div>
        <?php endif; ?>

        <?php if ($report): ?>
            <div class="status-result success" style="margin-top: 2rem; padding: 1.5rem; background: #f0fff4; border-radius: 8px; border-left: 4px solid #68d391;">
                <h3 style="margin-top: 0; color: #2f855a;">Report Found!</h3>
                <p><strong>Current Status:</strong> 
                    <span class="status-badge status-<?php echo explode(' ', $report['status'])[0]; ?>" style="padding: 4px 10px; border-radius: 12px; background: #c6f6d5; color: #22543d; font-weight: bold;">
                        <?php echo htmlspecialchars($report['status']); ?>
                    </span>
                </p>
                <p><strong>Submitted On:</strong> <?php echo format_date($report['created_at']); ?></p>
                
                <hr style="border: 0; border-top: 1px solid #c6f6d5; margin: 1.5rem 0;">

                <div class="progress-section">
                    <h4 style="margin-bottom: 0.5rem; color: #2d3748;">Investigation Progress</h4>
                    <div style="background: #e2e8f0; border-radius: 20px; height: 1.5rem; width: 100%; overflow: hidden; margin-bottom: 0.5rem;">
                        <div style="background: #48bb78; height: 100%; width: <?php echo $report['progress_percent']; ?>%; transition: width 0.5s ease-in-out; text-align: center; color: white; line-height: 1.5rem; font-size: 0.8rem; font-weight: bold;">
                            <?php echo $report['progress_percent']; ?>%
                        </div>
                    </div>
                </div>

                <p><strong>Investigating Organisation:</strong> 
                    <span style="color: #2d3748;">
                        <?php echo $report['investigating_org'] ? htmlspecialchars($report['investigating_org']) : '<i style="color: #718096;">Awaiting Assignment...</i>'; ?>
                    </span>
                </p>

                <?php if ($report['investigation_summary']): ?>
                    <div style="margin-top: 1rem; background: #fff; padding: 1rem; border-radius: 6px; border: 1px solid #e2e8f0;">
                        <strong>Investigation Summary:</strong><br>
                        <p style="margin: 0.5rem 0 0 0; color: #4a5568; line-height: 1.5;"><?php echo nl2br(htmlspecialchars($report['investigation_summary'])); ?></p>
                    </div>
                <?php endif; ?>

                <p style="font-size: 0.85rem; color: #718096; margin-top: 1.5rem; font-style: italic;">
                    * This information is updated regularly by our moderators. Keep your tracking code safe to view future updates.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
