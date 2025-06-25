<?php
session_start();
header('Content-Type: application/json');

$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);

if (!$data || !isset($data['amount'], $data['method_id'], $data['status_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing payment data']);
    exit;
}

$_SESSION['payment_amount'] = $data['amount'];
$_SESSION['payment_method_id'] = $data['method_id'];
$_SESSION['payment_status_id'] = $data['status_id'];

echo json_encode(['status' => 'success']);
?>
