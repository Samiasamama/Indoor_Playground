<?php
session_start();

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['activity_id'])) {
    $_SESSION['activity_id'] = $data['activity_id'];
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No activity_id received']);
}
?>
