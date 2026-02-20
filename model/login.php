<?php
session_start();
include '../config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM residents WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){

        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        if(password_verify($password, $hashed_password)){

            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;

            header("Location: ../dashboard.php");
            exit();

        } else {
            echo "<script>alert('Incorrect Password!'); window.location='../login.php';</script>";
        }

    } else {
        echo "<script>alert('User not found!'); window.location='../login.php';</script>";
    }

    $stmt->close();
}
?>