<?php
require_once 'database.php';

function getAllActivities() {
    $conn = getConnection();
    $sql = "SELECT ACTIVITY_ID, NAME FROM ACTIVITY WHERE ACTIVITY_ID >= 101";
    $stmt = oci_parse($conn, $sql);
    oci_execute($stmt);

    $activities = [];
    while ($row = oci_fetch_assoc($stmt)) {
        $activities[] = $row;
    }

    oci_free_statement($stmt);
    oci_close($conn);
    return $activities;
}
