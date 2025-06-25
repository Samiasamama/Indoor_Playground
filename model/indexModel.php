<?php
require_once "database.php";

$conn = getConnection();
$query = "SELECT COUNT(user_id) AS total_count FROM users";
$statement = oci_parse($conn, $query);

$count = 0;
global $update_count;
$update_count = 0;

if (oci_execute($statement)) {
    $row = oci_fetch_assoc($statement);
    $count = $row['TOTAL_COUNT'];
    $update_count = $count + 1;
} else {
    $e = oci_error($statement);
    echo "Query Error: " . $e['message'];
}

function checkEmail($email)
{
    $conn = getConnection();
    $sql = "SELECT COUNT(*) AS EMAIL_COUNT FROM user_email WHERE EMAIL = :email";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ':email', $email);
    oci_execute($stmt);
    $data = oci_fetch_assoc($stmt);
    return $data['EMAIL_COUNT'] > 0;
}

function addUser($fname, $mname, $lname, $city, $pscode, $streetNo, $streetName, $apartmentName, $email, $phn, $pass)
{
    global $update_count;
    $conn = getConnection();
 // insert primary key of 
    

    // 1. Notification Setup
    $stmt = oci_parse($conn, "INSERT INTO Notification_Type (nottype_id, promotion, reminder) VALUES (:id, 'Yes', 'Yes')");
    oci_bind_by_name($stmt, ':id', $update_count);
    oci_execute($stmt);

    $stmt = oci_parse($conn, "INSERT INTO Notification (notification_id, content, nottype_id) VALUES (:id, 'Welcome!', :id)");
    oci_bind_by_name($stmt, ':id', $update_count);
    oci_execute($stmt);

    // 2. Review, Waiver, Profile
    oci_execute(oci_parse($conn, "INSERT INTO Review (review_id, rating, comments) VALUES ($update_count, 5, 'Good')"));
    oci_execute(oci_parse($conn, "INSERT INTO Waiver (waiver_id, emergency_contact, medical_condition) VALUES ($update_count, '1234567890', 'None')"));
    oci_execute(oci_parse($conn, "INSERT INTO Profile (profile_id, loyality_points, achivement) VALUES ($update_count, 100, 'None')"));

    // 3. Credentials, Plan, Membership
    oci_execute(oci_parse($conn, "INSERT INTO Plan_Type (ptype_id, premium, basic) VALUES ($update_count, 'Yes', 'No')"));
    oci_execute(oci_parse($conn, "INSERT INTO Membership (membership_id, benefits, ptype_id) VALUES ($update_count, 'Full Access', $update_count)"));

    // 4. Slot, Fine, Coupon
    oci_execute(oci_parse($conn, "INSERT INTO Slot (slot_id, start_time, pass, end_time) VALUES ($update_count, SYSDATE, 'Yes', SYSDATE + 1/24)"));
    oci_execute(oci_parse($conn, "INSERT INTO Fine_Type (finetype_id, amount, damage) VALUES ($update_count, 100, 'None')"));
    oci_execute(oci_parse($conn, "INSERT INTO Fine (fine_id, overtime, finetype_id) VALUES ($update_count, 0, $update_count)"));
    oci_execute(oci_parse($conn, "INSERT INTO Coupon (cupon_id, code, discount_type, max_usage, valid_from, valid_until) VALUES ($update_count, 'NEW$update_count', 'Percent', 5, SYSDATE, SYSDATE + 30)"));

    // 5. Location, Category, Room, Activity
    oci_execute(oci_parse($conn, "INSERT INTO Location (location_id, zone, floor) VALUES ($update_count, 'Zone A', '1')"));
    oci_execute(oci_parse($conn, "INSERT INTO Category (cat_id, cat_name) VALUES ($update_count, 'Games')"));
    oci_execute(oci_parse($conn, "INSERT INTO Room (room_id, name, capacity, rate) VALUES ($update_count, 'Room A', 10, 500)"));
   
  // Insert into Payment_Method
oci_execute(oci_parse($conn, "INSERT INTO Payment_Method (method_id, card, mobile) VALUES ($update_count, 'Yes', 'No')"));

// Insert into Payment_Status (fixing the column name from 'status' to 'paid')
oci_execute(oci_parse($conn, "INSERT INTO Payment_Status (status_id, paid, refund) VALUES ($update_count, 'Yes', 'No')"));

// Insert into Payment with correct foreign keys (method_id and status_id)
oci_execute(oci_parse($conn, "INSERT INTO Payment (payment_id, amount, method_id, status_id) VALUES ($update_count, 1000, $update_count, $update_count)"));

    // 7. Booking
    oci_execute(oci_parse($conn, "INSERT INTO Booking (booking_id, dates, activity_type, slot_id, fine_id, cupon_id, activity_id, payment_id) VALUES ($update_count, SYSDATE, 'Kids', $update_count, $update_count, $update_count, $update_count, $update_count)"));
    oci_execute(oci_parse($conn, "INSERT INTO Waitlist (waitlist_id,request_date , priority) VALUES ($update_count, SYSDATE, 'Pending')"));
    // 8. Name
    $sql_name = "INSERT INTO name (NA_ID, FIRST_NAME, MIDDLE_NAME, LAST_NAME) VALUES (:id, :fname, :mname, :lname)";
    $stmt_name = oci_parse($conn, $sql_name);
    oci_bind_by_name($stmt_name, ':id', $update_count);
    oci_bind_by_name($stmt_name, ':fname', $fname);
    oci_bind_by_name($stmt_name, ':mname', $mname);
    oci_bind_by_name($stmt_name, ':lname', $lname);
    oci_execute($stmt_name);

    // 9. Street
    $sql_street = "INSERT INTO street (ST_ID, STREET_NO, STREET_NAME, APARTMENT_NAME) VALUES (:id, :streetNo, :streetName, :apartmentName)";
    $stmt_street = oci_parse($conn, $sql_street);
    oci_bind_by_name($stmt_street, ':id', $update_count);
    oci_bind_by_name($stmt_street, ':streetNo', $streetNo);
    oci_bind_by_name($stmt_street, ':streetName', $streetName);
    oci_bind_by_name($stmt_street, ':apartmentName', $apartmentName);
    oci_execute($stmt_street);

    // 10. Address
    $sql_address = "INSERT INTO address (AD_ID, CITY, POSTAL_CODE, ST_ID) VALUES (:id, :city, :pscode, :st_id)";
    $stmt_address = oci_parse($conn, $sql_address);
    oci_bind_by_name($stmt_address, ':id', $update_count);
    oci_bind_by_name($stmt_address, ':city', $city);
    oci_bind_by_name($stmt_address, ':pscode', $pscode);
    oci_bind_by_name($stmt_address, ':st_id', $update_count);
    oci_execute($stmt_address);



    $sql_cedential="INSERT INTO CREDENTIALS (CREDID,USERNAME,PASSWORD) VALUES (:id,:username,:pass)";
    $stmt_cedential=oci_parse($conn, $sql_cedential);
    oci_bind_by_name($stmt_cedential, ':id', $update_count);
    $uname=$fname.(string)$update_count;
    oci_bind_by_name($stmt_cedential,':username' ,$uname);
    oci_bind_by_name($stmt_cedential,':pass', $pass);
    oci_execute($stmt_cedential);

   

    // 13. Final user insert
    $sql_user = "INSERT INTO users ( USER_ID,NA_ID, AD_ID, BOOKING_ID, NOTIFICATION_ID, REVIEW_ID, WAITLIST_ID, WAIVER_ID, PROFILE_ID, CREDID, MEMBERSHIP_ID)
                 VALUES (:user_id,$update_count,$update_count,$update_count, $update_count, $update_count, $update_count,$update_count, $update_count, $update_count,$update_count)";
    $stmt_user = oci_parse($conn, $sql_user);
    oci_bind_by_name($stmt_user, ':user_id', $update_count);
  
    oci_execute($stmt_user);

     // 11. Email
    $sql_email = "INSERT INTO user_email (USER_ID, EMAIL) VALUES (:id, :email)";
    $stmt_email = oci_parse($conn, $sql_email);
    oci_bind_by_name($stmt_email, ':id', $update_count);
    oci_bind_by_name($stmt_email, ':email', $email);
    oci_execute($stmt_email);

    // 12. Phone
    $sql_phn = "INSERT INTO user_phone (USER_ID, PHONE) VALUES (:id, :phn)";
    $stmt_phn = oci_parse($conn, $sql_phn);
    oci_bind_by_name($stmt_phn, ':id', $update_count);
    oci_bind_by_name($stmt_phn, ':phn', $phn);
    oci_execute($stmt_phn);
     
    

    return true;
}
