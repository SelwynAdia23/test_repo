<?php
    session_start();
    require_once('dbcon.php');

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) { //DECREPTION OF THE PASSWORD
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fname'] = $row['fname'];
            $_SESSION['lname'] = $row['lname'];
            echo "success";
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "Email not found!";
    }
?>
