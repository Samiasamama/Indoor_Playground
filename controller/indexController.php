<?php
require_once "../model/indexModel.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $city = $_POST['city'];
    $pscode = $_POST['postalCode'];
    $streetNo = $_POST['streetNo'];
    $streetName = $_POST['streetName'];
    $apartmentName = $_POST['apartmentName'];
    $email = $_POST['email'];
    $phn = $_POST['phn'];
    $pass=$_POST['pass'];
    $cpass=$_POST['cpass'];

    if($pass!=$cpass)
    {
      header("Location: ../view/HTML/index.html?error=password+doesn't+match!");
    }

    if (checkEmail($email)) {
         header("Location: ../view/HTML/index.html?error=Email+already+exists!");
    exit();
    } else {
        if (addUser($fname, $mname, $lname, $city, $pscode, $streetNo, $streetName, $apartmentName, $email, $phn, $pass)) {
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


