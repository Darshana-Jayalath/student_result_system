<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $marks = intval($_POST['marks']);
    $grade = mysqli_real_escape_string($conn, $_POST['grade']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);

    $sql = "INSERT INTO results (student_id, subject, marks, grade, semester) VALUES ($student_id,'$subject',$marks,'$grade','$semester')";
    if ($conn->query($sql)) {
        header("Location: teacher_dashboard.php");
        exit;
    } else {
        echo "Error: ".$conn->error;
    }
}
?>
