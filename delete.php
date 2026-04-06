<?php
require_once('dbcon.php');

if (isset ($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM students WHERE id=$id");
}

$conn->close();
?>