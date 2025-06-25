<?php
require_once 'database.php'; // your DB connection file

function getAllSlots() {
    $conn = getConnection();

    $sql = "SELECT SLOT_ID, TO_CHAR(START_TIME, 'YYYY-MM-DD HH24:MI') AS START_TIME, TO_CHAR(END_TIME, 'YYYY-MM-DD HH24:MI') AS END_TIME FROM SLOT";
    $stmt = oci_parse($conn, $sql);
    oci_execute($stmt);

    $slots = [];
    while ($row = oci_fetch_assoc($stmt)) {
        $slots[] = $row;
    }

    oci_free_statement($stmt);
    oci_close($conn);

    return $slots;
}
?>
