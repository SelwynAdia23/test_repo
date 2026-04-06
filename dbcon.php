<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dbderubioregistration";

$conn = new mysqli ($host,  $user, $pass, $dbname);

if ($conn-> connect_error) {
    die ("Connection failed: " . $conn->connect__error);
}

?>