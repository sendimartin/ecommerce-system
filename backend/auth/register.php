<?php
session_start();
include "../config/db.php";

$name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
$email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
$phone = isset($_POST['phone']) ? $conn->real_escape_string($_POST['phone']) : '';
$password = isset($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : '';
$role = isset($_POST['role']) ? $conn->real_escape_string($_POST['role']) : 'buyer';

// Check if email exists
$sql = "SELECT * FROM users WHERE email='$email'";
$res = $conn->query($sql);
if($res->num_rows > 0){
    echo "Email already exists";
    exit;
}

// Insert user (created_at uses default timestamp)
$sql = "INSERT INTO users (name,email,phone,password,role) 
        VALUES ('$name','$email','$phone','$password','$role')";

if($conn->query($sql)){
    echo "success";  // <-- this triggers the JS alert
}else{
    echo "Error inserting user: " . $conn->error;
}
?>