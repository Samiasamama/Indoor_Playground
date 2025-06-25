<?php
session_start();
require_once '../model/managerDashboardModel.php';

if (!isset($_SESSION['user_id'])) {
    die("Access denied. Login first.");
}

$user_id = $_SESSION['user_id'];

// Handle send notification form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_notification'])) {
    $content = $_POST['notification_content'];
    $nottype_id = 1; // You can modify as per your logic
    insertNotification($content, $nottype_id);
    header("Location: managerDashboardController.php?sent=1");
    exit;
}

// Handle popup data via AJAX if needed later
$userEmails = getAllUserEmails();
$staffEmails = getAllStaffEmails();

$data = getManagerDashboardData($user_id);
$overtime = $data['overtime'];
$deduction = $data['deduction'];
$reviews = $data['reviews'];
$incidents = $data['incidents'];

include '../view/managerDashboard.php';
