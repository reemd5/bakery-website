<?php
    $dbhost = "localhost";
    $dbuser = "root";
    $dbpass = "";
    $dbname = "thebakery";

    $conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname);

    if ($conn -> connect_error){
        echo json_encode(["success"=>false,"message"=>"Database connection failed"]);
        exit;
    }
?>