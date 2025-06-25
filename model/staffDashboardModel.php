<?php
require_once 'database.php';

function getStaffDashboardData($user_id) {
    $conn = getConnection();
    $user_id = (int)$user_id;
    // Get overtime & deduction from staff table
    $query1 = "SELECT overtime, deduction FROM staff WHERE staff_id = :id";
    $stmt1 = oci_parse($conn, $query1);
    oci_bind_by_name($stmt1, ":id", $user_id);
    oci_execute($stmt1);
    $staffRow = oci_fetch_assoc($stmt1);

    $overtime = $staffRow['OVERTIME'] ?? 0;
    $deduction = $staffRow['DEDUCTION'] ?? 0;

    // Get all shifts
    $query2 = "SELECT TO_CHAR(start_time, 'HH:MI AM') AS start_time, TO_CHAR(end_time, 'HH:MI AM') AS end_time FROM shift";
    $stmt2 = oci_parse($conn, $query2);
    oci_execute($stmt2);

    $shifts = [];
    while ($row = oci_fetch_assoc($stmt2)) {
        $shifts[] = [
            'START_TIME' => $row['START_TIME'],
            'END_TIME' => $row['END_TIME']
        ];
    }

    return [
        'overtime'  => $overtime,
        'deduction' => $deduction,
        'shifts'    => $shifts
    ];
}

function reportIncident($user_id, $description) {
    $conn = getConnection();

    $query = "INSERT INTO incident (user_id, description) VALUES (:uid, :desc)";
    $stmt = oci_parse($conn, $query);
    oci_bind_by_name($stmt, ":uid", $user_id);
    oci_bind_by_name($stmt, ":desc", $description);
    oci_execute($stmt);
}
