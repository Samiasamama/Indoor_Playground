<?php
session_start();
require_once '../model/staffDashboardModel.php';

if (!isset($_SESSION['user_id'])) {
    die("Access denied. Please login.");
}

$user_id = $_SESSION['user_id'];

// Handle incident report form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_incident'])) {
    $description = $_POST['description'];
    reportIncident($user_id, $description);
    header("Location: staffDashboardController.php?success=1");
    exit;
}

// Fetch all data
$data = getStaffDashboardData($user_id);

$overtime = $data['overtime'];
$deduction = $data['deduction'];
$shifts = $data['shifts'];

include '../view/staffDashboard.php';
