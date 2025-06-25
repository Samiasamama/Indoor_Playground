<?php
require_once "../model/profileModel.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $_POST['ufname'];
    $mname = $_POST['umname'];
    $lname = $_POST['ulname'];
    $city = $_POST['ucity'];
    $pscode = $_POST['upostalCode'];
    $streetNo = $_POST['ustreetNo'];
    $streetName = $_POST['ustreetName'];
    $apartmentName = $_POST['uapartmentName'];
    $email = $_POST['uemail'];
    $phn = $_POST['uphn'];
    $pass=$_POST['upass'];
    $cpass=$_POST['ucpass'];
    $user_id = $_SESSION['user_id'];
    if($pass!=$cpass)
    {
      header("Location: ../view/HTML/index.html?error=password+doesn't+match!");
    }

    if (checkEmail($email)) {
         header("Location: ../view/HTML/index.html?error=Email+already+exists!");
    exit();
    } else {
        if (updateUser($user_id,$ufname, $umname, $ulname, $ucity, $upscode, $ustreetNo, $ustreetName, $uapartmentName, $uemail, $uphn, $upass)) {
              echo "<script>
            alert('User added successfully');
            window.location.href = '../view/HTML/login.html';
          </script>";
        } else {
             header("Location: ../view/HTML/index.html?error=Error+in+registration");
    exit();
        }
    }
}


