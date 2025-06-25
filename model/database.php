<?php
  function getConnection(){

    static $conn;
    if(!$conn)
    {
        $username='indoor_playground';
        $password='Indoor#123';
        $sid='XE';
        $host='localhost';

        $conn= oci_connect($username,$password,"$host/$sid");
        if(!$conn)
        {
            $erorr= oci_error();
            die("Connection failed:" . $erorr['message']);
        }
    }

    return $conn;
  }
  ?>