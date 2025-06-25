<?php
header('Content-Type: application/json');
require_once '../model/userDashboardModel.php';

$activities = getAllActivities();
echo json_encode($activities);
