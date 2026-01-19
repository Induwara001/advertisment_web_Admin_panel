<?php
session_start();
include_once '../config/Database.php';
include_once '../models/Report.php';

// Security Check: Admins Only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../views/login.php");
    exit();
}

$database = Database::getInstance();
$db = $database->getConnection();
$report = new Report($db);

// --- HANDLE ACTIONS ---

if (isset($_GET['action'])) {
    
    // Action 1: Delete the Ad (Valid Report)
    if ($_GET['action'] == 'delete_ad' && isset($_GET['ad_id'])) {
        $ad_id = $_GET['ad_id'];
        if ($report->deleteAd($ad_id)) {
            header("Location: ../views/admin_reports.php?msg=ad_deleted");
        }
    } 
    
    // Action 2: Dismiss the Report (Invalid Report)
    elseif ($_GET['action'] == 'dismiss' && isset($_GET['report_id'])) {
        $report_id = $_GET['report_id'];
        if ($report->dismissReport($report_id)) {
            header("Location: ../views/admin_reports.php?msg=report_dismissed");
        }
    }
}
?>