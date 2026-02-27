<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

$conn = get_db_connection();

$status_filter = isset($_GET['status']) ? sanitize_input($_GET['status']) : '';
$type_filter = isset($_GET['type']) ? sanitize_input($_GET['type']) : '';

$query = "SELECT r.*, a.username as assigned_to_name FROM reports r LEFT JOIN admins a ON r.assigned_admin_id = a.id WHERE 1=1";
$params = [];
$types = "";

if ($status_filter == 'my_cases' && $_SESSION['admin_role'] == 'moderator') {
    $query .= " AND r.assigned_admin_id = ?";
    $params[] = $_SESSION['admin_id'];
    $types .= "i";
} elseif ($status_filter) {
    $query .= " AND r.status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

if ($type_filter) {
    $query .= " AND r.incident_type = ?";
    $params[] = $type_filter;
    $types .= "s";
}

$query .= " ORDER BY r.created_at DESC";

$stmt = mysqli_prepare($conn, $query);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Stats for Summary Cards
$total_new = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports WHERE status = 'New'"))['count'];
$total_progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports WHERE status = 'In Progress' OR status = 'Assigned'"))['count'];
$total_closed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM reports WHERE status = 'Closed'"))['count'];

// Stats for Charts (Incident Types)
$type_stats_query = mysqli_query($conn, "SELECT incident_type, COUNT(*) as count FROM reports GROUP BY incident_type");
$type_labels = [];
$type_counts = [];
while ($row = mysqli_fetch_assoc($type_stats_query)) {
    $type_labels[] = $row['incident_type'];
    $type_counts[] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: sans-serif; margin: 0; background: #f4f4f9; }
        .sidebar { width: 250px; background: #2c3e50; color: white; height: 100vh; position: fixed; padding-top: 20px; }
        .sidebar .logo-container { text-align: center; margin-bottom: 20px; padding: 0 20px; }
        .sidebar img.logo { max-width: 80px; height: auto; border-radius: 8px; margin-bottom: 10px; }
        .sidebar a { display: block; padding: 15px 20px; color: #ecf0f1; text-decoration: none; }
        .sidebar a:hover { background: #34495e; }
        .content { margin-left: 250px; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; color: #333; }
        tr:hover { background-color: #f1f1f1; }
        .status-badge { padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; }
        .status-New { background: #e7f3ff; color: #0056b3; }
        .status-Assigned { background: #fff3cd; color: #856404; }
        .status-In { background: #d4edda; color: #155724; }
        .status-Closed { background: #e2e3e5; color: #383d41; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 0.9rem; }
        .btn-view { background: #007bff; color: white; }

        /* Dashboard Stats Styling */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-left: 5px solid #007bff; }
        .stat-card.progress { border-left-color: #ffc107; }
        .stat-card.closed { border-left-color: #28a745; }
        .stat-card h3 { margin: 0; font-size: 0.9rem; color: #666; text-transform: uppercase; }
        .stat-card .number { font-size: 2rem; font-weight: bold; margin-top: 10px; color: #333; }
        
        .charts-section { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 30px; }
        .chart-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        
        .whatsapp-icon {
            color: #25D366;
            text-decoration: none;
            font-size: 1.1rem;
            transition: transform 0.2s;
            display: inline-block;
        }
        .whatsapp-icon:hover {
            transform: scale(1.2);
            color: #128C7E;
        }
    </style>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="sidebar">
    <div class="logo-container">
        <img src="../public/assets/images/001.png" alt="Logo" class="logo">
        <h3 style="margin: 0;">GBV Admin</h3>
    </div>
    <a href="dashboard.php">Dashboard</a>
    <?php if ($_SESSION['admin_role'] == 'super_admin'): ?>
        <a href="register.php">Register Admin</a>
    <?php endif; ?>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
    <div class="header">
        <h1>Reports Dashboard</h1>
        <div>Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong></div>
    </div>

    <!-- Summary Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3>New Reports</h3>
            <div class="number"><?php echo $total_new; ?></div>
        </div>
        <div class="stat-card progress">
            <h3>In Progress / Assigned</h3>
            <div class="number"><?php echo $total_progress; ?></div>
        </div>
        <div class="stat-card closed">
            <h3>Closed Cases</h3>
            <div class="number"><?php echo $total_closed; ?></div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-section">
        <div class="chart-container">
            <h3 style="margin-top: 0;">Incident Types Breakdown</h3>
            <canvas id="typeChart"></canvas>
        </div>
        <div class="chart-container">
            <h3 style="margin-top: 0;">Status Distribution</h3>
            <canvas id="statusChart"></canvas>
        </div>
    </div>

    <div class="header" style="margin-top: 40px; border-bottom: none; box-shadow: none; background: transparent; padding: 0;">
        <h2>Recent Submissions</h2>
        <form method="GET" style="display: flex; gap: 10px;">
            <select name="status" onchange="this.form.submit()" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;">
                <option value="">All Statuses</option>
                <?php if ($_SESSION['admin_role'] == 'moderator'): ?>
                    <option value="my_cases" <?php if($status_filter == 'my_cases') echo 'selected'; ?>>Assigned to Me</option>
                <?php endif; ?>
                <option value="New" <?php if($status_filter == 'New') echo 'selected'; ?>>New</option>
                <option value="Assigned" <?php if($status_filter == 'Assigned') echo 'selected'; ?>>Assigned</option>
                <option value="In Progress" <?php if($status_filter == 'In Progress') echo 'selected'; ?>>In Progress</option>
                <option value="Closed" <?php if($status_filter == 'Closed') echo 'selected'; ?>>Closed</option>
            </select>
            <a href="dashboard.php" style="padding: 8px; text-decoration: none; color: #666; font-size: 0.9rem; align-self: center;">Reset</a>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Date</th>
                <th>Location</th>
                <th>Status</th>
                <th>Contact</th>
                <th>Assigned To</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['incident_type']); ?></td>
                <td><?php echo format_date($row['created_at']); ?></td>
                <td><?php echo htmlspecialchars($row['location']); ?></td>
                <td>
                    <span class="status-badge status-<?php echo explode(' ', $row['status'])[0]; ?>">
                        <?php echo htmlspecialchars($row['status']); ?>
                    </span>
                </td>
                <td>
                    <?php if ($row['is_anonymous']): ?>
                        <span style="color: #999; font-size: 0.8rem;">Anonymous</span>
                    <?php else: ?>
                        <?php if (!empty($row['survivor_contact'])): 
                            $wa_msg = "Hello,\n\nGBV report submitted. Tracking Code: " . $row['tracking_code'] . ".\n\nThank you for trusting your system to handle this matter accordingly..";
                            $wa_url = "https://wa.me/" . preg_replace('/[^0-9]/', '', $row['survivor_contact']) . "?text=" . urlencode($wa_msg);
                        ?>
                            <a href="<?php echo $wa_url; ?>" target="_blank" class="whatsapp-icon" title="WhatsApp: <?php echo htmlspecialchars($row['survivor_contact']); ?>">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        <?php else: ?>
                            <span style="color: #999;">-</span>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['assigned_to_name'] ?? 'Unassigned'); ?>
                </td>
                <td>
                    <a href="view_report.php?id=<?php echo $row['id']; ?>" class="btn btn-view">View</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div>

<script>
    // Incident Type Chart
    const typeCtx = document.getElementById('typeChart').getContext('2d');
    new Chart(typeCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($type_labels); ?>,
            datasets: [{
                label: '# of Reports',
                data: <?php echo json_encode($type_counts); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['New', 'In Progress', 'Closed'],
            datasets: [{
                data: [<?php echo "$total_new, $total_progress, $total_closed"; ?>],
                backgroundColor: ['#e7f3ff', '#fff3cd', '#d4edda'],
                borderColor: ['#007bff', '#ffc107', '#28a745'],
                borderWidth: 2
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
</script>
</body>
</html>
<?php mysqli_close($conn); ?>
