<?php
require_once "database.php";

function checkEmail($email) {
    $conn = getConnection();
    $sql = "SELECT COUNT(*) AS EMAIL_COUNT FROM user_email WHERE EMAIL = :email";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':email', $email);
    oci_execute($stmt);
    $data = oci_fetch_assoc($stmt);
    return $data['EMAIL_COUNT'] > 0;
}

function updateUser($user_id, $fname, $mname, $lname, $city, $pscode, $streetNo, $streetName, $apartmentName, $email, $phn, $pass) {
    $conn = getConnection();
    
    // Begin transaction
    oci_execute(oci_parse($conn, "BEGIN"));

    try {
        // 1. Update Name
        $sql_name = "UPDATE name SET FIRST_NAME = :fname, MIDDLE_NAME = :mname, LAST_NAME = :lname WHERE NA_ID = :id";
        $stmt_name = oci_parse($conn, $sql_name);
        oci_bind_by_name($stmt_name, ':id', $user_id);
        oci_bind_by_name($stmt_name, ':fname', $fname);
        oci_bind_by_name($stmt_name, ':mname', $mname);
        oci_bind_by_name($stmt_name, ':lname', $lname);
        oci_execute($stmt_name);

        // 2. Update Street
        $sql_street = "UPDATE street SET STREET_NO = :streetNo, STREET_NAME = :streetName, APARTMENT_NAME = :apartmentName WHERE ST_ID = :id";
        $stmt_street = oci_parse($conn, $sql_street);
        oci_bind_by_name($stmt_street, ':id', $user_id);
        oci_bind_by_name($stmt_street, ':streetNo', $streetNo);
        oci_bind_by_name($stmt_street, ':streetName', $streetName);
        oci_bind_by_name($stmt_street, ':apartmentName', $apartmentName);
        oci_execute($stmt_street);

        // 3. Update Address
        $sql_address = "UPDATE address SET CITY = :city, POSTAL_CODE = :pscode WHERE AD_ID = :id";
        $stmt_address = oci_parse($conn, $sql_address);
        oci_bind_by_name($stmt_address, ':id', $user_id);
        oci_bind_by_name($stmt_address, ':city', $city);
        oci_bind_by_name($stmt_address, ':pscode', $pscode);
        oci_execute($stmt_address);

        // 4. Update Credentials
        $sql_credential = "UPDATE CREDENTIALS SET USERNAME = :username, PASSWORD = :pass WHERE CREDID = :id";
        $stmt_credential = oci_parse($conn, $sql_credential);
        oci_bind_by_name($stmt_credential, ':id', $user_id);
        $uname = $fname . $user_id;
        oci_bind_by_name($stmt_credential, ':username', $uname);
        oci_bind_by_name($stmt_credential, ':pass', $pass);
        oci_execute($stmt_credential);

        // 5. Update Email
        $sql_email = "UPDATE user_email SET EMAIL = :email WHERE USER_ID = :id";
        $stmt_email = oci_parse($conn, $sql_email);
        oci_bind_by_name($stmt_email, ':id', $user_id);
        oci_bind_by_name($stmt_email, ':email', $email);
        oci_execute($stmt_email);

        // 6. Update Phone
        $sql_phn = "UPDATE user_phone SET PHONE = :phn WHERE USER_ID = :id";
        $stmt_phn = oci_parse($conn, $sql_phn);
        oci_bind_by_name($stmt_phn, ':id', $user_id);
        oci_bind_by_name($stmt_phn, ':phn', $phn);
        oci_execute($stmt_phn);

        // 7. Update Notification Type
        $stmt = oci_parse($conn, "UPDATE Notification_Type SET promotion = 'Yes', reminder = 'Yes' WHERE nottype_id = :id");
        oci_bind_by_name($stmt, ':id', $user_id);
        oci_execute($stmt);

        // 8. Update Profile
        oci_execute(oci_parse($conn, "UPDATE Profile SET loyality_points = 100, achivement = 'None' WHERE profile_id = $user_id"));

        // Commit transaction
        oci_execute(oci_parse($conn, "COMMIT"));
        return true;
    } catch (Exception $e) {
        // Rollback on error
        oci_execute(oci_parse($conn, "ROLLBACK"));
        error_log("Update failed: " . $e->getMessage());
        return false;
    }
}

