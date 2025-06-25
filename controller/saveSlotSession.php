<?php
session_start();

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['slot_id'])) {
    $_SESSION['slot_id'] = $data['slot_id'];
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No slot_id received']);
}
