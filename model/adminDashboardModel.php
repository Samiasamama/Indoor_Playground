<?php
require_once "database.php";

function getDashboardData() {
    $conn = getConnection();

    // Total Earn
    $query1 = "SELECT SUM(amount) AS total_earn FROM payment";
    $stmt1 = oci_parse($conn, $query1);
    oci_execute($stmt1);
    $row1 = oci_fetch_assoc($stmt1);
    $totalEarn = $row1['TOTAL_EARN'] ?? 0;

    // Maintenance Expense
    $query2 = "SELECT SUM(REPAIR_COST) AS maintenance_expense FROM maintenance";
    $stmt2 = oci_parse($conn, $query2);
    oci_execute($stmt2);
    $row2 = oci_fetch_assoc($stmt2);
    $maintenanceExpense = $row2['MAINTENANCE_EXPENSE'] ?? 0;

    // Staff Salary Expense
    $query3 = "SELECT SUM(salary) AS salary_expense FROM staff";
    $stmt3 = oci_parse($conn, $query3);
    oci_execute($stmt3);
    $row3 = oci_fetch_assoc($stmt3);
    $salaryExpense = $row3['SALARY_EXPENSE'] ?? 0;

    $totalExpense = $maintenanceExpense + $salaryExpense;

    // Total Staff Count
    $query4 = "SELECT COUNT(*) AS total_staff FROM staff";
    $stmt4 = oci_parse($conn, $query4);
    oci_execute($stmt4);
    $row4 = oci_fetch_assoc($stmt4);
    $totalStaff = $row4['TOTAL_STAFF'] ?? 0;

    // Total Card Payments
    $query5 = "
        SELECT SUM(p.amount) AS card_payment
        FROM payment p
        JOIN payment_method pm ON p.method_id = pm.method_id
        WHERE LOWER(pm.card) = 'yes'
    ";
    $stmt5 = oci_parse($conn, $query5);
    oci_execute($stmt5);
    $row5 = oci_fetch_assoc($stmt5);
    $cardPayment = $row5['CARD_PAYMENT'] ?? 0;

    // Total Mobile Payments
    $query6 = "
        SELECT SUM(p.amount) AS mobile_payment
        FROM payment p
        JOIN payment_method pm ON p.method_id = pm.method_id
        WHERE LOWER(pm.mobile) = 'yes'
    ";
    $stmt6 = oci_parse($conn, $query6);
    oci_execute($stmt6);
    $row6 = oci_fetch_assoc($stmt6);
    $mobilePayment = $row6['MOBILE_PAYMENT'] ?? 0;

    return [
        'total_earn'     => $totalEarn,
        'total_expense'  => $totalExpense,
        'total_staff'    => $totalStaff,
        'card_payment'   => $cardPayment,
        'mobile_payment' => $mobilePayment
    ];
}
?>
