<?php
require_once "database.php";

function login($email, $password) {
    $conn = getConnection();
    
    $query = "SELECT u.user_id
              FROM users u
              JOIN user_email ue ON u.user_id = ue.user_id
              JOIN credentials c ON u.user_id = c.credid
              WHERE ue.email = :email AND c.password = :password";

    $stmt = oci_parse($conn, $query);

    oci_bind_by_name($stmt, ":email", $email);
    oci_bind_by_name($stmt, ":password", $password);
    oci_execute($stmt);

    if ($row = oci_fetch_assoc($stmt)) {
        return $row['USER_ID']; // Return the user_id
    } else {
        return false;
    }
}


?>
