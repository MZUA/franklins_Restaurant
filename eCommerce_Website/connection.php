<?php
    //connection is established 
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "22151725_22156788_";

    $conn = new mysqli($servername,$username,$password,$dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    

?>

