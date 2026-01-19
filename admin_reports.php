<?php
session_start();
include_once '../config/Database.php';
include_once '../models/Report.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

$database = Database::getInstance();
$db = $database->getConnection();
$reportModel = new Report($db);
$result = $reportModel->getAllReports();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Moderation</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #dc3545; color: white; } /* Red header for "Alert" feel */
        
        .btn { padding: 8px 12px; text-decoration: none; color: white; border-radius: 4px; font-size: 14px; margin-right: 5px; }
        .btn-delete { background-color: #dc3545; } /* Red for Delete Ad */
        .btn-dismiss { background-color: #6c757d; } /* Grey for Ignore */
        
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #007bff; font-weight: bold; }
    </style>
</head>
<body>

    <div class="nav">
        <h2>⚠️ Moderation Center</h2>
        <a href="admin_users.php">← Back to Dashboard</a>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'ad_deleted'): ?>
        <p style="color: green; font-weight: bold;">✅ Advertisement deleted successfully.</p>
    <?php endif; ?>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'report_dismissed'): ?>
        <p style="color: grey; font-weight: bold;">ℹ️ Report dismissed.</p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Report ID</th>
                <th>Ad Title</th>
                <th>Reported By</th>
                <th>Reason</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result->rowCount() > 0): ?>
                <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?php echo $row['report_id']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($row['ad_title']); ?></strong>
                        <br>
                        <small>(ID: <?php echo $row['ad_id']; ?>)</small>
                    </td>
                    <td><?php echo htmlspecialchars($row['reporter_name']); ?></td>
                    <td style="color: #d9534f;"><?php echo htmlspecialchars($row['reason']); ?></td>
                    <td><?php echo $row['report_date']; ?></td>
                    <td>
                        <a href="../controllers/ReportController.php?action=delete_ad&ad_id=<?php echo $row['ad_id']; ?>" 
                           class="btn btn-delete" 
                           onclick="return confirm('WARNING: This will delete the Advertisement permanently. Are you sure?');">
                           Delete Ad
                        </a>

                        <a href="../controllers/ReportController.php?action=dismiss&report_id=<?php echo $row['report_id']; ?>" 
                           class="btn btn-dismiss"
                           onclick="return confirm('Dismiss this report?');">
                           Ignore
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding: 20px;">
                        No reports found. Good job! 🎉
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>