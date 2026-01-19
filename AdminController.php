<?php
session_start();
include_once '../config/Database.php';
include_once '../models/User.php';

// Security Check: Ensure only Admins can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../views/login.php");
    exit();
}

$database = Database::getInstance();
$db = $database->getConnection();
$user = new User($db);

// --- HANDLE ACTIONS ---
// ERROR WAS HERE: This check starts the block. You must close it later.
if (isset($_GET['action']) && isset($_GET['id'])) { 
    $id = $_GET['id'];
    $action = $_GET['action'];

    // 1. Promote to Admin
    if ($action == 'promote') {
        $user->updateRole($id, 'admin');
        header("Location: ../views/admin_users.php?msg=promoted");
        exit();
    }
    // 2. Demote to User
    elseif ($action == 'demote') {
        $user->updateRole($id, 'user');
        header("Location: ../views/admin_users.php?msg=demoted");
        exit();
    }
    // 3. Ban User
    elseif ($action == 'ban') {
        $user->updateStatus($id, 'banned');
        header("Location: ../views/admin_users.php?msg=banned");
        exit();
    } 
    // 4. Activate User
    elseif ($action == 'activate') {
        $user->updateStatus($id, 'active');
        header("Location: ../views/admin_users.php?msg=activated");
        exit();
    } 
    // 5. Delete User
    elseif ($action == 'delete') {
        $user->deleteUser($id);
        header("Location: ../views/admin_users.php?msg=deleted");
        exit();
    }

} // <--- THIS WAS LIKELY MISSING (The closing brace for the first IF)

// Prepare Dashboard Data
$total_users = $user->getUserCount();
$total_ads = $user->getAdCount();
$total_reports = $user->getReportCount();
$result = $user->getAllUsers();
?>