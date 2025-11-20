<?php
session_start();
include 'db_connect.php'; // Make sure this file has your DB connection

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login'])) {
    
    $gmail = trim($_POST['gmail']);
    $password = trim($_POST['password']);

    if (empty($gmail) || empty($password)) {
        $_SESSION['login_error'] = "Please enter both Gmail and Password.";
        header("Location: teacher_login.html");
        exit();
    }

    // Prepare and execute secure query
    $stmt = $conn->prepare("SELECT * FROM teachers WHERE gmail = ? LIMIT 1");
    $stmt->bind_param("s", $gmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $teacher = $result->fetch_assoc();

        // If passwords are stored as plain text in DB, use direct comparison.
        // Otherwise, use password_verify if hashed.
        if ($password === $teacher['password'] || password_verify($password, $teacher['password'])) {
            $_SESSION['teacher_gmail'] = $teacher['gmail'];
            $_SESSION['teacher_name'] = $teacher['name'];
            header("Location: teacher_dashboard.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid Gmail or Password!";
            header("Location: teacher_login.html");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "No account found with this Gmail!";
        header("Location: teacher_login.html");
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: teacher_login.html");
    exit();
}
?>
