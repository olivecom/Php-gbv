<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gbv_db";

function get_db_connection() {
    global $servername, $username, $password, $dbname;
    
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    mysqli_set_charset($conn, "utf8mb4");
    date_default_timezone_set("GMT");
    
    return $conn;
}

function db_error($conn) {

    return mysqli_error($conn);
}
?>
