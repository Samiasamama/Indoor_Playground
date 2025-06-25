<?php
require_once("../model/loginModel.php");

session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['pass'];
    $domain = substr(strrchr($email, "@"), 1);

     if ($domain === "admin.com" && $password === "12345") 
     {
            header("Location: adminDashboardController.php");
            exit;
     }


     if ($domain === "manager.com" && $password === "12345") {
        $conn = getConnection();

        // Prepare query to fetch staff_id
        $query = "SELECT staff_id FROM staff_email WHERE email = :email";
        $stmt = oci_parse($conn, $query);
        oci_bind_by_name($stmt, ":email", $email);
        oci_execute($stmt);

        if ($row = oci_fetch_assoc($stmt)) {
            $_SESSION['user_id'] = $row['STAFF_ID']; // Store staff_id in session

            header("Location: managerDashboardController.php");
            exit;
        } else {
            echo "Invalid email. Staff not found.";
        }
    } 
    else {
        echo "Invalid credentials.";
    }

    if ($domain === "example.com" && $password === "12345") {
        $conn = getConnection();

        // Prepare query to fetch staff_id
        $query = "SELECT staff_id FROM staff_email WHERE email = :email";
        $stmt = oci_parse($conn, $query);
        oci_bind_by_name($stmt, ":email", $email);
        oci_execute($stmt);

        if ($row = oci_fetch_assoc($stmt)) {
            $_SESSION['user_id'] = $row['STAFF_ID']; // Store staff_id in session

            header("Location: staffDashboardController.php");
            exit;
        } else {
            echo "Invalid email. Staff not found.";
        }
    } 
    else {
        echo "Invalid credentials.";
    }

    $userId = login($email, $password); // Expect this to return user_id

    if ($userId) {
        $_SESSION['user_id'] = $userId; // Store user_id in session
        header("Location:../view/HTML/userDashborad.html");
        exit;
    } else {
        echo "Invalid email or password";
    }
}
