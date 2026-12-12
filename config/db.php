<?php

$host = "localhost";
$username = "root";
$password = "Mysql@123";
$database = "emergency_portal";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}


?>