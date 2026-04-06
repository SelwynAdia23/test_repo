<?php
require_once('dbcon.php');

$fname = $_POST['fname'];
$lname = $_POST['lname'];
$email = $_POST['email'];
$password = $_POST['password'];

$check = $conn->prepare("SELECT * FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "Email already exists!";
} else {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT); //encryption 
    $insert = $conn->prepare("INSERT INTO users (fname, lname, email, password) VALUES (?, ?, ?, ?)");
    $insert->bind_param("ssss", $fname, $lname, $email, $hashedPassword);
    echo $insert->execute() ? "success" : "Error: " . $conn->error;
}
?>
