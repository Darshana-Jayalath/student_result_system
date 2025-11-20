<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // plaintext

    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username','$email','$password','student')";
    if ($conn->query($sql)) {
        header("Location: teacher_dashboard.php");
        exit;
    } else {
        echo "Error: ".$conn->error;
    }}
?>
