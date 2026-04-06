<?php
require_once('dbcon.php');

$id = $_POST['id'];
$fname = $_POST['fname'];
$mname = $_POST['mname'];
$lname = $_POST['lname'];
$sex = $_POST['sex'];
$age = $_POST['age'];
$birthdate = $_POST['birthdate'];

if (empty($id)) {
    //create new student
    $stmt = $conn->prepare("INSERT INTO students (fname, mname , lname, sex, age, birthdate) VALUES
    (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $fname, $mname, $lname, $sex, $age, $birthdate );
    echo $stmt->execute() ? "created" : "error";
}
else{
// update
$stmt = $conn->prepare("UPDATE students SET fname=?, mname=?, lname=?, sex=?, age=?, birthdate=?
WHERE id=?");
$stmt->bind_param("ssssssi", $fname, $mname, $lname, $sex, $age, $birthdate, $id);
echo $stmt->execute() ? "updated" : "error";
}

$stmt->close();
$conn->close();
?>