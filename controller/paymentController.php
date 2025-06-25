<?php
session_start();
require_once '../model/paymentModel.php';

header('Content-Type: application/json');

// Retrieve payment data from session
$amount = $_SESSION['payment_amount'] ?? null;
$method_id = $_SESSION['payment_method_id'] ?? null;
$status_id = $_SESSION['payment_status_id'] ?? null;

// Retrieve other required session data
$slot_id = $_SESSION['slot_id'] ?? null;
$activity_id = $_SESSION['activity_id'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;

if (!$amount || !$method_id || !$status_id || !$slot_id || !$activity_id || !$user_id) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing input or session data',
        'debug' => compact('amount', 'method_id', 'status_id', 'slot_id', 'activity_id', 'user_id')
    ]);
    exit;
}

// Insert payment and booking
$paymentInserted = insertPayment($amount, $method_id, $status_id);

if (!$paymentInserted) {
    echo json_encode(['status' => 'error', 'message' => 'Payment insertion failed']);
    exit;
}

// Get payment ID after insert
$payment_id = getLastPaymentId();  // Implement this in your paymentModel.php

$bookingInserted = insertBooking($slot_id, $activity_id, $payment_id, $user_id);

if ($bookingInserted) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Booking insertion failed']);
}
