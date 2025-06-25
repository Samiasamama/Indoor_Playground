<?php
require_once 'database.php'; // Adjust if needed

$conn = getConnection();

$query = "SELECT content FROM notification";
$stmt = oci_parse($conn, $query);
oci_execute($stmt);

$notifications = [];
while ($row = oci_fetch_assoc($stmt)) {
    $notifications[] = $row;
}

oci_free_statement($stmt);
oci_close($conn);

header('Content-Type: application/json');
echo json_encode($notifications);
?>
