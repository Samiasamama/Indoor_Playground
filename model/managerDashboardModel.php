<?php
require_once 'database.php';

function getManagerDashboardData($user_id) {
    $conn = getConnection();

    // Reuse overtime and deduction from staff table
    $query1 = "SELECT overtime, deduction FROM staff WHERE staff_id = :id";
    $stmt1 = oci_parse($conn, $query1);
    oci_bind_by_name($stmt1, ":id", $user_id);
    oci_execute($stmt1);
    $staffRow = oci_fetch_assoc($stmt1);

    $overtime = $staffRow['OVERTIME'] ?? 0;
    $deduction = $staffRow['DEDUCTION'] ?? 0;

    // Fetch reviews from users
    $reviewQuery = "SELECT comments FROM review";
    $reviewStmt = oci_parse($conn, $reviewQuery);
    oci_execute($reviewStmt);
    $reviews = [];
    while ($row = oci_fetch_assoc($reviewStmt)) {
        $reviews[] = $row['COMMENTS'];
    }

    // Fetch incidents from staff
    $incidentQuery = "SELECT description, resolution FROM incident";
    $incidentStmt = oci_parse($conn, $incidentQuery);
    oci_execute($incidentStmt);
    $incidents = [];
    while ($row = oci_fetch_assoc($incidentStmt)) {
        $incidents[] = [
            'description' => $row['DESCRIPTION'],
            'resolution'  => $row['RESOLUTION']
        ];
    }

    return [
        'overtime'  => $overtime,
        'deduction' => $deduction,
        'reviews'   => $reviews,
        'incidents' => $incidents
    ];
}

// Insert notification
function insertNotification($content, $nottype_id) {
    $conn = getConnection();
    $query = "INSERT INTO notification (CONTENT, NOTTYPE_ID) VALUES (:c, :n)";
    $stmt = oci_parse($conn, $query);
    oci_bind_by_name($stmt, ":c", $content);
    oci_bind_by_name($stmt, ":n", $nottype_id);
    oci_execute($stmt);
}

// Fetch user email list
function getAllUserEmails() {
    $conn = getConnection();
    $query = "SELECT email FROM user_email";
    $stmt = oci_parse($conn, $query);
    oci_execute($stmt);

    $emails = [];
    while ($row = oci_fetch_assoc($stmt)) {
        $emails[] = $row['EMAIL'];
    }
    return $emails;
}

// Fetch staff email list
function getAllStaffEmails() {
    $conn = getConnection();
    $query = "SELECT email FROM staff_email";
    $stmt = oci_parse($conn, $query);
    oci_execute($stmt);

    $emails = [];
    while ($row = oci_fetch_assoc($stmt)) {
        $emails[] = $row['EMAIL'];
    }
    return $emails;
}
