<?php
header('Content-Type: application/json');
require_once '../model/slotModel.php';

$slots = getAllSlots();

echo json_encode($slots);
?>
