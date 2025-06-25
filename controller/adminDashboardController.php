<?php
require_once '../model/adminDashboardModel.php';

$data = getDashboardData();

$totalEarn = $data['total_earn'];
$totalExpenses = $data['total_expense'];
$totalProfit = $totalEarn - $totalExpenses;
$totalStaff = $data['total_staff'];
$totalCard = $data['card_payment'];
$totalMobile = $data['mobile_payment'];

include '../view/adminDashboard.php';
?>
