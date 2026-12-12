<?php
require_once '../config/db.php';

$email = "chinmayeesahoo490@gmail.com";
$password = "Chinu@2007";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO admins (email, password) VALUES (?, ?)"
);

$stmt->bind_param("ss", $email, $hashed_password);

if ($stmt->execute()) {
    echo "Admin account created successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
?>