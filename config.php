<?php
$host = "127.0.0.1:3307"; 
$user = "root";
$pass = "";               
$db = "school_portal_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
