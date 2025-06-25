<?php
require_once 'database.php';

function getNextPaymentId()
{
    $conn = getConnection();
    $sql = "SELECT COUNT(*) AS CNT FROM PAYMENT";
    $stmt = oci_parse($conn, $sql);
    oci_execute($stmt);
    $row = oci_fetch_assoc($stmt);
    oci_free_statement($stmt);
    oci_close($conn);

    return ($row['CNT'] ?? 0) + 1;
}

function insertPayment($amount, $methodId, $statusId)
{
    $conn = getConnection();
    $paymentId = getNextPaymentId();

    $sql = "INSERT INTO PAYMENT (PAYMENT_ID, AMOUNT, METHOD_ID, STATUS_ID) VALUES (:pid, :amount, :method, :status)";
    $stmt = oci_parse($conn, $sql);

    oci_bind_by_name($stmt, ':pid', $paymentId);
    oci_bind_by_name($stmt, ':amount', $amount);
    oci_bind_by_name($stmt, ':method', $methodId);
    oci_bind_by_name($stmt, ':status', $statusId);

    $result = oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);

    oci_free_statement($stmt);
    oci_close($conn);

    return $result;
}

function getLastPaymentId()
{
    // Returns the highest PAYMENT_ID from PAYMENT table
    $conn = getConnection();
    $sql = "SELECT MAX(PAYMENT_ID) AS MAXID FROM PAYMENT";
    $stmt = oci_parse($conn, $sql);
    oci_execute($stmt);
    $row = oci_fetch_assoc($stmt);
    oci_free_statement($stmt);
    oci_close($conn);

    return $row['MAXID'] ?? null;
}


function insertBooking(  $slotId, $activityId, $paymentId, $userId) {
    $conn = getConnection();

    $dates=null;
     $fineId=null;
      $cuponId=null;
       $activityType="regular";
    // Generate next booking id (similar logic as payment id)
    $sqlCount = "SELECT COUNT(*) AS CNT FROM BOOKING";
    $stmtCount = oci_parse($conn, $sqlCount);
    oci_execute($stmtCount);
    $row = oci_fetch_assoc($stmtCount);
    $bookingId = ($row['CNT'] ?? 0) + 1;
    oci_free_statement($stmtCount);

    $sql = "INSERT INTO BOOKING (BOOKING_ID, DATES, ACTIVITY_TYPE, SLOT_ID, FINE_ID, CUPON_ID, ACTIVITY_ID, PAYMENT_ID, USER_ID)
            VALUES (:booking_id, TO_DATE(:dates, 'YYYY-MM-DD'), :activity_type, :slot_id, :fine_id, :cupon_id, :activity_id, :payment_id, :user_id)";
    
    $stmt = oci_parse($conn, $sql);

    oci_bind_by_name($stmt, 'booking_id', $bookingId);
    oci_bind_by_name($stmt, 'dates', $dates);
    oci_bind_by_name($stmt, 'activity_type', $activityType);
    oci_bind_by_name($stmt, 'slot_id', $slotId);
    oci_bind_by_name($stmt, 'fine_id', $fineId);
    oci_bind_by_name($stmt, 'cupon_id', $cuponId);
    oci_bind_by_name($stmt, 'activity_id', $activityId);
    oci_bind_by_name($stmt, 'payment_id', $paymentId);
    oci_bind_by_name($stmt, 'user_id', $userId);

    $result = oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);
    oci_free_statement($stmt);
    oci_close($conn);

    return $result;
}


function getNextBookingId()
{
    $conn = getConnection();
    $sql = "SELECT COUNT(*) AS CNT FROM BOOKING";
    $stmt = oci_parse($conn, $sql);
    oci_execute($stmt);
    $row = oci_fetch_assoc($stmt);
    oci_free_statement($stmt);
    oci_close($conn);

    return ($row['CNT'] ?? 0) + 1;
}
